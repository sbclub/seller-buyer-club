<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ProductInquiry;
use App\Models\ReturnRequest;
use App\Models\SampleRequest;
use App\Models\User;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Ownership, internal notes and archiving for every kind of customer case.
 */
class CaseWorkflowController extends Controller
{
    /** @var array<string, array{model: class-string<Model>, permission: string}> */
    public const TYPES = [
        'contact-messages' => ['model' => ContactMessage::class, 'permission' => 'contact_message.update'],
        'return-requests' => ['model' => ReturnRequest::class, 'permission' => 'return_request.update'],
        'inquiries' => ['model' => ProductInquiry::class, 'permission' => 'inquiry.update'],
        'sample-requests' => ['model' => SampleRequest::class, 'permission' => 'sample_request.update'],
    ];

    public function update(Request $request, string $type, string $case): RedirectResponse
    {
        $record = $this->find($type, $case);

        $record->update($request->validate([
            'assigned_to' => ['nullable', 'integer', Rule::in(self::staffFor($type)->pluck('id'))],
            'staff_notes' => ['nullable', 'string', 'max:5000'],
        ], ['assigned_to.in' => 'Choose a staff member who is allowed to handle this queue.']));

        return redirect()->route("admin.{$type}.show", $record)->with('status', 'Owner and notes saved.');
    }

    public function destroy(string $type, string $case): RedirectResponse
    {
        $this->find($type, $case)->delete();

        return redirect()->route("admin.{$type}.index")->with('status', 'Archived. It no longer appears in this queue or in the dashboard counts.');
    }

    /**
     * Active people whose role lets them work on this queue.
     *
     * @return Collection<int, User>
     */
    public static function staffFor(string $type): Collection
    {
        return User::permission(self::TYPES[$type]['permission'])
            ->where('status', UserStatus::ACTIVE->value)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function find(string $type, string $case): Model
    {
        $record = self::TYPES[$type]['model']::query()->findOrFail($case);
        $this->authorize('update', $record);

        return $record;
    }
}
