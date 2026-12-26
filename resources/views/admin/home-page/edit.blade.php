@extends('admin.layouts.app')

@section('title', 'Home Page: '.$definition['label'])

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.home-page.index') }}">Home Page</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $definition['label'] }}</li>
    </x-admin.breadcrumb>

    <x-admin.page-header :title="$definition['label']" :description="$definition['description']">
        <x-slot:actions>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-light border"><i class="bi bi-box-arrow-up-right me-1"></i> View home page</a>
            @if($row->isEdited() || ! $row->is_visible)
                <form method="POST" action="{{ route('admin.home-page.reset', $section) }}" onsubmit="return confirm('Go back to the original text and picture? Your changes to this section will be deleted.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset to original</button>
                </form>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.home-page.update', $section) }}" enctype="multipart/form-data" data-home-page-form>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-xl-8">
                @php($plain = array_filter($definition['fields'], fn ($field) => $field['type'] !== 'items'))
                <x-admin.form-card title="Text" description="Saving puts the change on the home page right away.">
                    @foreach($plain as $name => $field)
                        @include('admin.home-page._field', ['field' => $field, 'name' => $name, 'value' => $content[$name]])
                    @endforeach
                </x-admin.form-card>

                @foreach(array_diff_key($definition['fields'], $plain) as $name => $field)
                    @if($field['min'] === $field['max'])
                        @foreach($content[$name] as $index => $item)
                            <x-admin.form-card :title="$field['label'].' '.$loop->iteration">
                                @foreach($field['fields'] as $child => $childField)
                                    @include('admin.home-page._field', ['field' => $childField, 'name' => "{$name}[{$index}][{$child}]", 'value' => $item[$child]])
                                @endforeach
                            </x-admin.form-card>
                        @endforeach
                    @else
                        @include('admin.home-page._item-list', ['field' => $field, 'name' => $name, 'items' => $content[$name]])
                    @endif
                @endforeach
            </div>

            <div class="col-xl-4">
                @if($definition['hideable'])
                    <x-admin.form-card title="Visibility">
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="is_visible" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_visible" name="is_visible" value="1" @checked(old('is_visible', $row->is_visible))>
                            <label class="form-check-label" for="is_visible">Show this section on the home page</label>
                        </div>
                    </x-admin.form-card>
                @endif

                @if($definition['image'])
                    <x-admin.form-card title="Picture">
                        <p class="small text-muted mb-2">{{ $row->image ? 'Your picture, shown now:' : 'The original illustration, shown now:' }}</p>
                        <img src="{{ $imageUrl }}" alt="Current picture" class="rounded border w-100 mb-3" style="max-height: 280px; object-fit: contain; background: #f8fafc;">
                        <x-admin.file-upload name="image" label="Replace the picture" accept=".jpg,.jpeg,.png,.webp" :max-size="\App\Http\Requests\Admin\HomePageSectionRequest::MAX_IMAGE_KB * 1024" :help="$definition['image']['help']" />
                        @if($row->image)
                            <div class="form-check mb-0">
                                <input type="hidden" name="remove_image" value="0">
                                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1" @checked(old('remove_image'))>
                                <label class="form-check-label small" for="remove_image">Remove my picture and use the original illustration</label>
                            </div>
                            @if(($content['image_alt'] ?? null) === '')
                                <div class="alert alert-warning small mt-3 mb-0">Your picture has no description yet. Add one under “Picture description”.</div>
                            @endif
                        @endif
                    </x-admin.form-card>
                @endif

                @if($definition['note'])
                    <x-admin.form-card title="Good to know">
                        <p class="small text-muted mb-0">{{ $definition['note'] }}</p>
                    </x-admin.form-card>
                @endif
            </div>
        </div>

        <div class="position-sticky bottom-0 z-3 d-flex justify-content-end gap-2 bg-white border rounded shadow-sm px-4 py-3">
            <a href="{{ route('admin.home-page.index') }}" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-primary fw-medium px-4" data-submit-button>Save changes</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        // Prevent double submits (e.g. slow image uploads).
        document.querySelector('form[data-home-page-form]').addEventListener('submit', (event) => {
            const button = event.target.querySelector('[data-submit-button]');
            button.disabled = true;
            button.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm me-2"></span>');
        });
    </script>
@endpush
