<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';
    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'quantity',
        'size',
        'solitaire_product_id',
        'metal_code',
        'metal_name',
        'diamond_carat',
        'diamond_color',
        'diamond_clarity',
        'solitaire_shape',
        'inscription_text',
        'variant_price',
        'old_price',
        'discount_percent',
        'cart_type',
        'solitaire_ring_size',
        'selected_image',
    ];

    public function product() {
        return $this->belongsTo(Products::class, 'product_id');
    }
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function solitaireProduct()
{
    return $this->belongsTo(SolitaireProduct::class, 'solitaire_product_id');
}

    public function applySolitaireDefaults(): void
    {
        $isSolitaire = ($this->cart_type ?? 'normal') === 'solitaire' || !empty($this->solitaire_product_id);
        $product = $this->solitaireProduct;

        if (!$isSolitaire || !$product) {
            return;
        }

        $metals = collect($product->metals ?? [])->values();
        if (!filled($this->metal_code)) {
            $code = $product->default_metal_code ?: data_get($metals->first(), 'code');
            $metal = $metals->first(function ($row) use ($code) {
                return data_get($row, 'code') === $code || data_get($row, 'metal_code') === $code;
            }) ?: $metals->first();

            if ($metal) {
                $this->metal_code = data_get($metal, 'code') ?: data_get($metal, 'metal_code');
                $this->metal_name = data_get($metal, 'name') ?: data_get($metal, 'metal_name') ?: $this->metal_code;
            }
        }

        if (!filled($this->diamond_carat)) {
            $carat = $product->default_diamond_carat ?: data_get(collect($product->diamond_carats ?? [])->first(), 'value');
            if (filled($carat)) {
                $this->diamond_carat = number_format((float) $carat, 2, '.', '');
            }
        }

        if (!filled($this->diamond_color)) {
            $code = data_get($product->diamondColorOptions(), '0.code');
            if (filled($code)) {
                $this->diamond_color = strtoupper(trim((string) $code));
            }
        }

        if (!filled($this->diamond_clarity)) {
            $code = data_get($product->diamondClarityOptions(), '0.code');
            if (filled($code)) {
                $this->diamond_clarity = strtoupper(trim((string) $code));
            }
        }

        $shape = strtolower((string) ($product->shape ?: 'oval'));
        if (!array_key_exists($shape, SolitaireProduct::shapeOptions())) {
            $shape = 'oval';
        }

        if ($this->solitaire_shape !== $shape) {
            $this->solitaire_shape = $shape;
        }

        if ($this->isDirty()) {
            $this->save();
        }
    }
}
