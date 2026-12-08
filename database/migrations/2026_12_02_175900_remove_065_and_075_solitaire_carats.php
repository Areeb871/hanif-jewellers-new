<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('solitaire_products')->orderBy('id')->get()->each(function ($product) {
            $carats = $this->withoutRemovedCarats(json_decode($product->diamond_carats, true) ?: []);
            $variants = array_values(array_filter(json_decode($product->variants, true) ?: [], function ($variant) {
                return !$this->isRemovedCarat($variant['diamond_carat'] ?? null);
            }));

            $defaultCarat = $this->isRemovedCarat($product->default_diamond_carat)
                ? ($carats[0]['value'] ?? '0.50')
                : $product->default_diamond_carat;

            DB::table('solitaire_products')->where('id', $product->id)->update([
                'diamond_carats' => json_encode(array_values($carats)),
                'variants' => json_encode($variants),
                'default_diamond_carat' => $defaultCarat,
            ]);
        });
    }

    public function down(): void
    {
        // Removed carat steps are not restored.
    }

    private function withoutRemovedCarats(array $carats): array
    {
        return array_values(array_filter($carats, function ($carat) {
            return !$this->isRemovedCarat($carat['value'] ?? $carat['label'] ?? null);
        }));
    }

    private function isRemovedCarat($value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }

        return in_array(number_format((float) $value, 2, '.', ''), ['0.65', '0.75'], true);
    }
};
