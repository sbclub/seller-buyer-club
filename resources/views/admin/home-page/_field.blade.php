{{-- One field of a home page section. Expects $field, $name and $value. --}}
@switch($field['type'])
    @case('text')
        <x-admin.input :name="$name" :label="$field['label']" :value="$value" :required="$field['required']" :help="$field['help']" :maxlength="$field['max']" />
        @break

    @case('page')
        <x-admin.select :name="$name" :label="$field['label']" :options="\App\Support\HomePageSections::PAGES" :selected="$value" placeholder="No link" />
        @break

    @case('lines')
        @php($text = implode("\n", $value))
        <x-admin.textarea :name="$name" :label="$field['label']" :value="$text" :required="$field['required']" :help="$field['help']" :rows="$field['maxLines']" />
        @foreach($errors->get($name.'.*') as $messages)
            <div class="text-danger small mt-n2 mb-2">{{ $messages[0] }}</div>
        @endforeach
        @break

    @default
        <x-admin.textarea :name="$name" :label="$field['label']" :value="$value" :required="$field['required']" :help="$field['help']" :maxlength="$field['max']" :rows="$field['type'] === 'heading' ? 2 : 3" />
@endswitch
