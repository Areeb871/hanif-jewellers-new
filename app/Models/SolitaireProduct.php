<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SolitaireProduct extends Model
{
    use SoftDeletes;

    protected $table = 'solitaire_products';

    protected $fillable = [
        'name',
        'uae_name',
        'slug',
        'sku',
        'tag_label',
        'uae_tag_label',
        'short_description',
        'uae_short_description',
        'currency',
        'gallery_images',
        'metals',
        'diamond_carats',
        'metal_images',
        'variants',
        'default_metal_code',
        'default_diamond_carat',
        'status',
        'shape',
        'diamond_color',
        'diamond_clarity',
        'diamond_colors',
        'diamond_clarities',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'metals' => 'array',
        'diamond_carats' => 'array',
        'metal_images' => 'array',
        'variants' => 'array',
        'diamond_colors' => 'array',
        'diamond_clarities' => 'array',
        'status' => 'boolean',
    ];

    public function isUaeStorefront(): bool
    {
        return Products::currentMarket() === 'uae';
    }

    public function usesArabicCopy(): bool
    {
        return app()->getLocale() === 'ar';
    }

    public function displayName(): string
    {
        if ($this->usesArabicCopy() && filled($this->uae_name)) {
            return $this->uae_name;
        }

        return (string) ($this->name ?? '');
    }

    public function displayTag(): string
    {
        if ($this->usesArabicCopy() && filled($this->uae_tag_label)) {
            return $this->uae_tag_label;
        }

        return (string) ($this->tag_label ?: 'Lab Created');
    }

    public function displayDescription(): string
    {
        if ($this->usesArabicCopy() && filled($this->uae_short_description)) {
            return $this->uae_short_description;
        }

        return (string) ($this->short_description ?? '');
    }

    public function displayCurrency(): string
    {
        return $this->isUaeStorefront() ? 'AED' : (string) ($this->currency ?: 'PKR');
    }

    public static function diamondColors(): array
    {
        return [
            'G' => ['title' => 'Rare White', 'note' => 'Near Colourless'],
            'H' => ['title' => 'White', 'note' => 'Near Colourless'],
            'I' => ['title' => 'Slightly Tinted White+', 'note' => 'Near Colourless'],
            'J' => ['title' => 'Slightly Tinted White', 'note' => 'Near Colourless'],
        ];
    }

    public static function diamondClarities(): array
    {
        return [
            'VVS1' => 'Very Very Small Inclusions 1',
            'VVS2' => 'Very Very Small Inclusions 2',
            'VS1' => 'Very Small Inclusions 1',
            'VS2' => 'Very Small Inclusions 2',
        ];
    }

    public function diamondColorOptions(): array
    {
        $rows = $this->gradeRows($this->diamond_colors, self::diamondColors(), true);

        if ($rows !== []) {
            return $rows;
        }

        if (!filled($this->diamond_color)) {
            return [];
        }

        $code = strtoupper((string) $this->diamond_color);
        $known = self::diamondColors()[$code] ?? ['title' => '', 'note' => ''];

        return [[
            'code' => $code,
            'title' => $known['title'],
            'note' => $known['note'],
            'title_ar' => '',
            'note_ar' => '',
        ]];
    }

    public function diamondClarityOptions(): array
    {
        $rows = $this->gradeRows($this->diamond_clarities, self::diamondClarities(), false);

        if ($rows !== []) {
            return $rows;
        }

        if (!filled($this->diamond_clarity)) {
            return [];
        }

        $code = strtoupper((string) $this->diamond_clarity);

        return [[
            'code' => $code,
            'note' => self::diamondClarities()[$code] ?? '',
            'note_ar' => '',
        ]];
    }

    private function gradeRows($saved, array $catalog, bool $isColor): array
    {
        if (!is_array($saved) || $saved === []) {
            return [];
        }

        return collect($saved)
            ->map(function ($row) use ($catalog, $isColor) {
                if (is_string($row)) {
                    $code = strtoupper(trim($row));
                    $known = $catalog[$code] ?? null;

                    return $isColor
                        ? [
                            'code' => $code,
                            'title' => is_array($known) ? ($known['title'] ?? '') : '',
                            'note' => is_array($known) ? ($known['note'] ?? '') : '',
                            'title_ar' => '',
                            'note_ar' => '',
                        ]
                        : [
                            'code' => $code,
                            'note' => is_string($known) ? $known : '',
                            'note_ar' => '',
                        ];
                }

                if (!is_array($row) || !filled($row['code'] ?? null)) {
                    return null;
                }

                $code = strtoupper(trim((string) $row['code']));

                return $isColor
                    ? [
                        'code' => $code,
                        'title' => (string) ($row['title'] ?? ''),
                        'note' => (string) ($row['note'] ?? ''),
                        'title_ar' => (string) ($row['title_ar'] ?? ''),
                        'note_ar' => (string) ($row['note_ar'] ?? ''),
                    ]
                    : [
                        'code' => $code,
                        'note' => (string) ($row['note'] ?? ''),
                        'note_ar' => (string) ($row['note_ar'] ?? ''),
                    ];
            })
            ->filter()
            ->values()
            ->all();
    }

    public static function shapeOptions(): array
    {
        return [
            'oval' => 'Oval',
            'round' => 'Round',
            'princess' => 'Princess',
        ];
    }

    public function displayShape(): string
    {
        $shape = strtolower((string) ($this->shape ?: 'oval'));
        $key = 'site.shape_'.$shape;

        return __($key) !== $key ? __($key) : ucfirst($shape);
    }

    public function displayMetalName(array $metal): string
    {
        if ($this->usesArabicCopy() && filled($metal['name_ar'] ?? null)) {
            return (string) $metal['name_ar'];
        }

        return (string) ($metal['name'] ?? ($metal['short_label'] ?? ''));
    }

    public function marketAmount(array $variant, string $field): ?float
    {
        if ($this->isUaeStorefront()) {
            $aed = $variant[$field.'_aed'] ?? null;
            if ($aed !== null && $aed !== '') {
                return (float) $aed;
            }
        }

        $amount = $variant[$field] ?? null;

        return ($amount === null || $amount === '') ? null : (float) $amount;
    }

    public function presentVariant(array $variant): array
    {
        $variant['price'] = $this->marketAmount($variant, 'price');
        $variant['old_price'] = $this->marketAmount($variant, 'old_price');

        return $variant;
    }

    public function presentMetal(array $metal): array
    {
        $metal['name'] = $this->displayMetalName($metal);

        return $metal;
    }
}