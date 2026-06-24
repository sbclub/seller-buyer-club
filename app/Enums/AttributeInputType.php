<?php

namespace App\Enums;

enum AttributeInputType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Number = 'number';
    case Select = 'select';
    case MultiSelect = 'multi_select';
    case Radio = 'radio';
    case Checkbox = 'checkbox';
    case Color = 'color';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Text',
            self::Textarea => 'Textarea',
            self::Number => 'Number',
            self::Select => 'Select',
            self::MultiSelect => 'Multi Select',
            self::Radio => 'Radio',
            self::Checkbox => 'Checkbox',
            self::Color => 'Color',
        };
    }

    public function requiresOptions(): bool
    {
        return in_array($this, [
            self::Select,
            self::MultiSelect,
            self::Radio,
            self::Checkbox,
            self::Color,
        ], true);
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
