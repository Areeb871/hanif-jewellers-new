<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('solitaire_products')->orderBy('id')->get()->each(function ($product) {
            $carats = array_values(array_filter(json_decode($product->diamond_carats, true) ?: [], function ($carat) {
                return !$this->isRemovedCarat($carat['value'] ?? $carat['label'] ?? null);
            }));

            $variants = array_values(array_filter(json_decode($product->variants, true) ?: [], function ($variant) {
                return !$this->isRemovedCarat($variant['diamond_carat'] ?? null);
            }));

            $defaultCarat = $this->isRemovedCarat($product->default_diamond_carat)
                ? ($carats[0]['value'] ?? '0.50')
                : $product->default_diamond_carat;

            DB::table('solitaire_products')->where('id', $product->id)->update([
                'diamond_carats' => json_encode($carats),
                'variants' => json_encode($variants),
                'default_diamond_carat' => $defaultCarat,
            ]);
        });
    }

    public function down(): void
    {
        // Removed carat steps are not restored.
    }

    private function isRemovedCarat($value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return in_array(number_format((float) $value, 2, '.', ''), ['0.60', '0.75'], true);
    }
};
