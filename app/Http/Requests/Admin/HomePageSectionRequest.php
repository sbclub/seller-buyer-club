<?php

namespace App\Http\Requests\Admin;

use App\Support\HomePageSections;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Rules for one home page section, built from its field list in HomePageSections.
 */
class HomePageSectionRequest extends FormRequest
{
    public const MAX_IMAGE_KB = 4096;

    public function authorize(): bool
    {
        return $this->user()->can('home_page.update');
    }

    public function rules(): array
    {
        $definition = $this->definition();
        $rules = ['is_visible' => ['sometimes', 'boolean']];

        foreach ($definition['fields'] as $name => $field) {
            $rules += match ($field['type']) {
                'lines' => [
                    $name => ['required', 'array', 'max:'.$field['maxLines']],
                    "{$name}.*" => ['string', 'max:'.$field['max']],
                ],
                'items' => $this->itemRules($name, $field),
                default => [$name => $this->textRules($field)],
            };
        }

        if ($image = $definition['image']) {
            $rules['image'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_IMAGE_KB, Rule::dimensions()->minWidth($image['min_width'])->minHeight($image['min_height'])];
            $rules['remove_image'] = ['sometimes', 'boolean'];
        }

        return $rules;
    }

    public function messages(): array
    {
        $image = $this->definition()['image'];

        return [
            'required' => 'Please fill in “:attribute”.',
            'max' => [
                'string' => '“:attribute” is too long. Use at most :max characters.',
                'array' => '“:attribute” can have at most :max entries.',
                'file' => 'The picture must not be larger than 4 MB.',
            ],
            'min' => ['array' => 'Keep at least :min entry in “:attribute”.'],
            'required_with' => 'Please fill in “:attribute”, or clear the other half of the link.',
            'image.mimes' => 'The picture must be a JPG, PNG or WEBP file.',
            'image.file' => 'The picture must be a JPG, PNG or WEBP file.',
            'image.uploaded' => 'The picture could not be uploaded. It may be larger than the server allows.',
            'image.dimensions' => $image ? "The picture is too small and would look blurred. Use one at least {$image['min_width']} × {$image['min_height']} pixels." : '',
        ];
    }

    public function attributes(): array
    {
        $names = [];

        foreach ($this->definition()['fields'] as $name => $field) {
            $names[$name] = $field['label'];

            if ($field['type'] === 'lines') {
                $names["{$name}.*"] = $field['label'].', line :position';
            }

            foreach ($field['fields'] ?? [] as $child => $childField) {
                $names["{$name}.*.{$child}"] = "{$field['label']} :position – {$childField['label']}";
            }
        }

        return $names;
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        foreach ($this->definition()['fields'] as $name => $field) {
            $value = $this->input($name);

            if ($field['type'] === 'lines' && is_string($value)) {
                $merge[$name] = collect(preg_split('/\R/u', $value))->map(fn (string $line) => trim($line))->filter()->values()->all();
            } elseif (is_string($value) || is_array($value)) {
                // Browsers count a line break as one character but send two.
                $merge[$name] = $this->normaliseBreaks($value);
            }
        }

        $this->merge($merge);
    }

    private function definition(): array
    {
        return HomePageSections::all()[$this->route('section')];
    }

    private function textRules(array $field): array
    {
        return $field['type'] === 'page'
            ? ['nullable', Rule::in(array_keys(HomePageSections::PAGES))]
            : [$field['required'] ? 'required' : 'nullable', 'string', 'max:'.$field['max']];
    }

    private function itemRules(string $name, array $field): array
    {
        $rules = [$name => ['required', 'array', 'min:'.$field['min'], 'max:'.$field['max']], "{$name}.*" => ['array:'.implode(',', array_keys($field['fields']))]];

        foreach ($field['fields'] as $child => $childField) {
            $rules["{$name}.*.{$child}"] = $this->textRules($childField);
        }

        // Link text and link target only work together.
        if (isset($field['fields']['link_page'])) {
            array_unshift($rules["{$name}.*.link_page"], "required_with:{$name}.*.link_label");
            array_unshift($rules["{$name}.*.link_label"], "required_with:{$name}.*.link_page");
        }

        return $rules;
    }

    private function normaliseBreaks(string|array $value): string|array
    {
        return is_array($value)
            ? array_map(fn ($item) => is_string($item) || is_array($item) ? $this->normaliseBreaks($item) : $item, $value)
            : str_replace("\r\n", "\n", $value);
    }
}
