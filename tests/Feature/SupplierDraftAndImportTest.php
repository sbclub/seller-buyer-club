<?php

namespace Tests\Feature;

use App\Enums\ManufacturerApprovalStatus;
use App\Models\Manufacturer;
use App\Models\ManufacturerImportBatch;
use App\Models\User;
use App\Notifications\AccountInvitation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;
use ZipArchive;

/** QA-06, QA-07, QA-08, QA-09. */
class SupplierDraftAndImportTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    private const HEADINGS = ['Company Name', 'Brand', 'Owner Name', 'Contact Person', 'Mobile No', 'Email', 'Business Type', 'Address', 'PIN Code', 'Factory Address', 'Factory PIN', 'GST Number'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'admin@sbc.com')->firstOrFail());
        Notification::fake();
    }

    public function test_draft_saves_only_what_is_known_and_can_be_reopened(): void
    {
        $users = User::count();
        $this->post(route('admin.manufacturers.store'), ['save_as_draft' => '1', 'company_name' => 'Half Known Works', 'approval_status' => 'approved'])
            ->assertSessionHasNoErrors()->assertRedirect();

        $draft = Manufacturer::where('company_name', 'Half Known Works')->firstOrFail();
        $this->assertSame(ManufacturerApprovalStatus::Draft, $draft->approval_status);
        $this->assertNull($draft->phone);
        $this->assertNull($draft->is_product_customizable);
        $this->assertSame($users, User::count());
        Notification::assertNothingSent();

        $this->get(route('admin.manufacturers.edit', $draft))->assertOk()->assertSee('Half Known Works')->assertSee('Save as private draft');
        $this->get(route('admin.manufacturers.show', $draft))->assertOk()->assertSee('private draft')->assertSee('Needed before approval')->assertSee('GST number');

        $this->put(route('admin.manufacturers.update', $draft), ['save_as_draft' => '1', 'company_name' => 'Half Known Works', 'owner_name' => 'R. Singh', 'contact_person_name' => 'Asha', 'phone' => '98765 43210'])
            ->assertSessionHasNoErrors();
        $draft->refresh();
        $this->assertSame(['R. Singh', 'Asha', '9876543210'], [$draft->owner_name, $draft->contact_person_name, $draft->phone]);
        $this->assertTrue($draft->isDraft());
    }

    public function test_drafts_are_never_public(): void
    {
        $draft = $this->supplier(['company_name' => 'Hidden Draft Works', 'approval_status' => 'draft']);
        $this->product(['name' => 'Hidden Bat', 'manufacturer_id' => $draft->id]);
        auth()->logout();

        $this->get(route('manufacturers.index'))->assertDontSee('Hidden Draft Works');
        $this->get(route('manufacturers.show', $draft))->assertNotFound();
        $this->get(route('products.index', ['search' => 'Hidden Bat']))->assertDontSee('Hidden Draft Works')->assertSee('0 products');
    }

    public function test_incomplete_supplier_cannot_be_approved_even_through_a_suspension(): void
    {
        $draft = Manufacturer::create(['company_name' => 'Skip Works', 'company_slug' => 'skip-works', 'approval_status' => 'draft']);

        foreach (['approved', 'pending', 'under_review'] as $status) {
            $this->patch(route('admin.manufacturers.update-status', $draft), ['approval_status' => $status])->assertSessionHasErrors('approval_status');
        }
        $this->patch(route('admin.manufacturers.update-status', $draft), ['approval_status' => 'suspended', 'remarks' => 'x']);
        $this->patch(route('admin.manufacturers.update-status', $draft), ['approval_status' => 'approved'])->assertSessionHasErrors('approval_status');
        $this->assertFalse($draft->refresh()->isApproved());
    }

    public function test_invitation_is_sent_only_when_staff_ask_for_it(): void
    {
        $draft = Manufacturer::create(['company_name' => 'Invite Works', 'company_slug' => 'invite-works', 'contact_person_name' => 'Asha', 'email' => 'invite@works.test', 'approval_status' => 'draft']);
        Notification::assertNothingSent();

        $this->post(route('admin.manufacturers.invite', $draft))->assertSessionHasNoErrors();
        $user = User::where('email', 'invite@works.test')->firstOrFail();
        Notification::assertSentTo($user, AccountInvitation::class);
        $this->assertTrue($draft->refresh()->isDraft());
        $this->assertNotNull($draft->invitation_sent_at);
    }

    public function test_unbranded_supplier_is_accepted_in_admin_and_self_registration(): void
    {
        $data = $this->completeSupplierData(['brand_name' => null, 'is_unbranded' => '1', 'registered_address' => $this->addressData()]);

        $this->post(route('admin.manufacturers.store'), [...$data, 'manage_user_account' => 1, 'password' => 'Password@123', 'password_confirmation' => 'Password@123', 'approval_status' => 'approved'])
            ->assertSessionHasNoErrors();
        $supplier = Manufacturer::where('email', $data['email'])->firstOrFail();
        $this->assertTrue($supplier->isApproved());
        $this->assertSame('Unbranded', $supplier->brandLabel());

        auth()->logout();
        $self = [...$data, 'company_name' => 'Self Works', 'email' => 'self@sbc.test', 'phone' => '9876500001', 'gst_number' => '27AABCU9604A1Z5', 'pan_number' => 'AABCU9604A', 'aadhar_number' => '123456789013'];
        $this->get(route('register.manufacturer'))->assertOk()->assertSee('is_unbranded', false);
        $this->post(route('register.manufacturer.store'), [...$self, 'is_unbranded' => '0', 'password' => 'Password@123', 'password_confirmation' => 'Password@123', 'terms_accepted' => '1', 'declaration_accepted' => '1'])
            ->assertSessionHasErrors('brand_name');
        $this->post(route('register.manufacturer.store'), [...$self, 'password' => 'Password@123', 'password_confirmation' => 'Password@123', 'terms_accepted' => '1', 'declaration_accepted' => '1'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Manufacturer::where('email', 'self@sbc.test')->firstOrFail()->is_unbranded);
    }

    public function test_placeholder_phone_numbers_are_rejected_and_country_codes_kept(): void
    {
        foreach (['0000000000', '+910000000000', '+91 00000-00000', '000000000000', '12345'] as $phone) {
            $this->post(route('admin.manufacturers.store'), ['save_as_draft' => '1', 'company_name' => 'Phone Works', 'phone' => $phone])->assertSessionHasErrors('phone');
            $this->assertDoesNotMatchRegularExpression('/^(?:'.\App\Rules\PhoneNumber::HTML_PATTERN.')$/', $phone);
        }

        foreach (['+91 98765-43210' => '+919876543210', '9000000000' => '9000000000', '+971 50 123 4567' => '+971501234567'] as $typed => $saved) {
            $name = 'Phone Works '.md5($typed);
            $this->post(route('admin.manufacturers.store'), ['save_as_draft' => '1', 'company_name' => $name, 'phone' => (string) $typed])->assertSessionHasNoErrors();
            $this->assertSame($saved, Manufacturer::where('company_name', $name)->value('phone'));
            $this->assertMatchesRegularExpression('/^(?:'.\App\Rules\PhoneNumber::HTML_PATTERN.')$/', (string) $typed);
        }
    }

    public function test_import_previews_then_creates_private_drafts_and_a_second_import_creates_none(): void
    {
        $rows = [
            self::HEADINGS,
            ['Meerut Bat House', 'MBH', 'R. Singh', 'Asha Verma', '09876543210', 'mbh@works.test', 'Solo Pro.', '12 Office Road', '011001', '4 Factory Lane', '025001', '27AABCU9603A1Z5'],
            ['Plain Goods', 'Unbranded', '', '', '9876500002', '', 'Pvt Ltd', '', '', '', '', ''],
            ['Bad Phone Works', '', '', '', '0000000000', '', '', '', '', '', '', ''],
            ['', '', '', 'Nobody', '9876500003', '', '', '', '', '', '', ''],
        ];
        $before = Manufacturer::count();

        $batch = $this->upload($this->workbook($rows));
        $this->assertSame($before, Manufacturer::count());
        $this->assertStringNotContainsString('27AABCU9603A1Z5', json_encode($batch->getAttributes()));
        $this->get(route('admin.manufacturer-imports.show', $batch))->assertOk()
            ->assertSee('2 ready')->assertSee('2 with errors')->assertSee('Not imported (sensitive)')->assertSee('Sole Proprietorship');

        $this->post(route('admin.manufacturer-imports.import', $batch))->assertRedirect();
        $this->assertSame($before + 2, Manufacturer::count());

        $supplier = Manufacturer::where('company_name', 'Meerut Bat House')->firstOrFail();
        $this->assertTrue($supplier->isDraft());
        $this->assertSame(['R. Singh', 'Asha Verma', '09876543210'], [$supplier->owner_name, $supplier->contact_person_name, $supplier->phone]);
        $this->assertNull($supplier->business_type, '“Solo Pro.” must not be guessed.');
        $this->assertStringContainsString('Solo Pro.', $supplier->intake_notes);
        $addresses = $supplier->addresses()->get()->keyBy('type');
        $this->assertSame(['12 Office Road', '011001'], [$addresses['operating']->address_line_1, $addresses['operating']->postal_code]);
        $this->assertSame(['4 Factory Lane', '025001'], [$addresses['factory']->address_line_1, $addresses['factory']->postal_code]);
        $this->assertNull($supplier->gst_number);

        $plain = Manufacturer::where('company_name', 'Plain Goods')->firstOrFail();
        $this->assertTrue($plain->is_unbranded);
        $this->assertNull($plain->contact_person_name);
        $this->assertNull($plain->email);

        $again = $this->upload($this->workbook($rows));
        $this->post(route('admin.manufacturer-imports.import', $again));
        $this->assertSame($before + 2, Manufacturer::count());
        $this->assertSame(0, $again->refresh()->created_count);
        $this->get(route('admin.manufacturer-imports.show', $batch->refresh()))->assertOk()->assertSee($supplier->id)->assertSee('Bad Phone Works');
        Notification::assertNothingSent();
    }

    public function test_confirmed_solo_pro_and_rollback_by_batch(): void
    {
        $file = UploadedFile::fake()->createWithContent('suppliers.csv', "Company Name,Business Type,Mobile No\nOne Works,Solo Pro.,9876500011\nTwo Works,Solo Pro.,9876500012\n");
        $batch = $this->upload($file);
        $this->post(route('admin.manufacturer-imports.import', $batch), ['solo_is_sole_proprietorship' => '1']);

        $one = Manufacturer::where('company_name', 'One Works')->firstOrFail();
        $two = Manufacturer::where('company_name', 'Two Works')->firstOrFail();
        $this->assertSame('solo_proprietorship', $one->business_type);

        $this->travel(5)->minutes();
        $this->put(route('admin.manufacturers.update', $two), ['save_as_draft' => '1', 'company_name' => 'Two Works', 'owner_name' => 'Edited by staff']);
        $this->post(route('admin.manufacturer-imports.rollback', $batch))->assertRedirect();

        $this->assertNull(Manufacturer::find($one->id));
        $this->assertNotNull(Manufacturer::find($two->id), 'A draft that staff edited is kept.');
        $this->get(route('admin.manufacturer-imports.show', $batch))->assertOk();
        $this->get(route('admin.manufacturer-imports.index'))->assertOk()->assertSee('suppliers.csv');
    }

    public function test_older_identity_documents_move_to_private_storage(): void
    {
        $supplier = $this->supplier();
        foreach (['pan_card' => 'docs/pan.pdf', 'factory_image' => 'docs/factory.jpg', 'gst_certificate' => 'docs/lost.pdf'] as $type => $path) {
            $supplier->documents()->create(['document_type' => $type, 'file_path' => $path, 'original_file_name' => basename($path), 'disk' => 'public']);
        }
        Storage::disk('public')->put('docs/pan.pdf', 'identity');
        Storage::disk('public')->put('docs/factory.jpg', 'photo');

        $this->artisan('manufacturers:secure-documents', ['--dry-run' => true])->expectsOutputToContain('To move: 1')->assertSuccessful();
        Storage::disk('public')->assertExists('docs/pan.pdf');

        $this->artisan('manufacturers:secure-documents')->expectsOutputToContain('Moved: 1. Missing: 1. Failed: 0.')->assertSuccessful();
        Storage::disk('public')->assertMissing('docs/pan.pdf');
        Storage::disk('public')->assertExists('docs/factory.jpg');
        $this->assertSame('identity', Storage::disk('local')->get('docs/pan.pdf'));
        $this->assertSame('local', $supplier->documents()->where('document_type', 'pan_card')->value('disk'));

        $this->artisan('manufacturers:secure-documents')->expectsOutputToContain('Moved: 0.')->assertSuccessful();
    }

    private function upload(UploadedFile $file): ManufacturerImportBatch
    {
        $this->post(route('admin.manufacturer-imports.store'), ['file' => $file])->assertSessionHasNoErrors();

        return ManufacturerImportBatch::query()->latest()->latest('id')->get()->sortByDesc('created_at')->firstWhere('status', ManufacturerImportBatch::PREVIEW);
    }

    /** A small real .xlsx with a cover sheet first, so the "Manufacturers" sheet has to be found by name. */
    private function workbook(array $rows): UploadedFile
    {
        $sheet = fn (array $rows) => '<?xml version="1.0"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'
            .collect($rows)->map(fn ($row, $r) => '<row r="'.($r + 1).'">'.collect($row)->map(fn ($value, $c) => $value === '' ? '' : '<c r="'.chr(65 + $c).($r + 1).'" t="inlineStr"><is><t>'.e($value).'</t></is></c>')->join('').'</row>')->join('')
            .'</sheetData></worksheet>';
        $path = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="xml" ContentType="application/xml"/></Types>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Read me" sheetId="1" r:id="rId1"/><sheet name="Manufacturers" sheetId="2" r:id="rId2"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="t" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="t" Target="worksheets/sheet2.xml"/></Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet([['Notes']]));
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet($rows));
        $zip->close();

        return new UploadedFile($path, 'suppliers.xlsx', null, null, true);
    }
}
