<?php

namespace App\Services;

use App\Models\Products;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Cache;

class ProductSearchService
{
    public function itemsForCurrentPage(): array
    {
        $context = $this->resolveContext();
        $locale = app()->getLocale();
        $cacheKey = "nav_search_items_v8:{$context}:{$locale}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($context) {
            return $this->buildItems($context === 'store');
        });
    }

    private function buildItems(bool $forStore): array
    {
        $collections = Subcategory::query()
            ->whereIn('status', $this->publishedCollectionStatuses())
            ->select('id', 'name', 'slug', 'image', 'status')
            ->orderBy('name')
            ->get()
            ->map(fn (Subcategory $subcategory) => $this->mapCollection($subcategory));

        $products = Products::with([
                'images',
                'category:id,name,slug',
                'subcategory:id,name,slug',
            ])
            ->where('status', 'published')
            ->select(
                'id',
                'category_id',
                'subcategory_id',
                'name',
                'online_store_name',
                'uae_online_store_name',
                'sku',
                'slug',
                'image',
                'hover_image',
                'created_at'
            )
            ->orderByDesc('id')
            ->get()
            ->map(fn (Products $product) => $this->mapProduct($product, $forStore))
            ->values();

        return array_merge($collections->all(), $products->all());
    }

    private function publishedCollectionStatuses(): array
    {
        return ['published', 'active'];
    }

    private function resolveContext(): string
    {
        if (request()->boolean('store') || request()->is('collections/online-shopping-store*')) {
            return 'store';
        }

        if (request()->is('collections/*')) {
            return 'collection';
        }

        return 'general';
    }

    private function mapProduct(Products $product, bool $forStore): array
    {
        $isStoreProduct = $forStore
            || strtolower((string) $product->category?->slug) === 'jewellery';
        $relatedImage = optional($product->images)->firstWhere('image', '!=', null)->image ?? null;
        $imagePath = $relatedImage ?: $product->hover_image ?: $product->image;
        $label = $isStoreProduct ? $product->storefrontName() : ($product->name ?? '');
        if ($label === '') {
            $label = $product->name ?? '';
        }

        $brand = $product->subcategory?->name ?? '';
        $categoryName = $product->category?->name ?? '';
        $sku = $this->extractSku($product->sku, $label, $product->slug);
        $metals = $this->detectMetals($label);
        $jewelryType = $this->detectJewelryType($label);

        $searchParts = [
            $product->name,
            $product->online_store_name,
            $product->uae_online_store_name,
            $label,
            $product->slug,
            $sku,
            $brand,
            $categoryName,
        ];

        $url = route('product.details', ['slug' => $product->slug]);
        if ($isStoreProduct && ! $product->isWatchProduct()) {
            $url .= '?store=1';
        }

        return [
            'id' => $product->id,
            'label' => $label,
            'slug' => $product->slug,
            'sku' => $sku,
            'brand' => $brand,
            'category' => $categoryName,
            'image' => $imagePath ? asset($imagePath) : asset('assets/f_assets/image/logo.png'),
            'url' => $url,
            'searchText' => $this->normalizeSearchText($searchParts),
            'type' => 'product',
            'jewelryType' => $jewelryType,
            'metals' => $metals,
            'collection' => $brand,
            'collectionSlug' => $product->subcategory?->slug ?? '',
        ];
    }

    private function mapCollection(Subcategory $subcategory): array
    {
        $imagePath = $subcategory->image;
        $name = $subcategory->name ?? '';

        return [
            'id' => $subcategory->id,
            'label' => $name,
            'slug' => $subcategory->slug,
            'sku' => '',
            'brand' => $name,
            'category' => 'Collection',
            'image' => $imagePath ? asset($imagePath) : asset('assets/f_assets/image/logo.png'),
            'url' => route('subcategory', ['subcategory' => $subcategory->slug]),
            'searchText' => $this->normalizeSearchText([
                $name,
                $subcategory->slug,
            ]),
            'type' => 'collection',
            'jewelryType' => $this->detectJewelryType($name),
            'metals' => $this->detectMetals($name),
            'collection' => $name,
            'collectionSlug' => $subcategory->slug,
        ];
    }

    private function extractSku(?string $sku, string $label, ?string $slug): string
    {
        $sku = strtoupper(trim((string) $sku));
        if ($sku !== '') {
            return $sku;
        }

        if (preg_match('/\b([A-Z]{1,4}\d{3,})\b/i', $label, $m)) {
            return strtoupper($m[1]);
        }

        if (preg_match('/\b([A-Z]{1,4}\d{3,})\b/i', (string) $slug, $m)) {
            return strtoupper($m[1]);
        }

        return '';
    }

    private function detectMetals(string $label): array
    {
        $text = strtolower($label);
        $metals = [];

        foreach (['diamond', 'gold', 'rose gold', 'white gold', 'yellow gold', 'platinum', 'silver'] as $metal) {
            if (str_contains($text, $metal)) {
                $metals[] = str_replace(' ', '-', $metal);
            }
        }

        return array_values(array_unique($metals));
    }

    private function detectJewelryType(string $label): string
    {
        $text = strtolower(trim($label));
        if ($text === '') {
            return 'other';
        }

        if (preg_match('/\bearrings?\b/', $text)) {
            return 'earring';
        }

        $withoutEarrings = preg_replace('/earrings?/', ' ', $text) ?? $text;
        if (preg_match('/\brings?\b/', $withoutEarrings)) {
            return 'ring';
        }

        if (preg_match('/\b(necklace|pendant)s?\b/', $text)) {
            return 'necklace';
        }

        if (preg_match('/\b(bracelet|bangle)s?\b/', $text)) {
            return 'bracelet';
        }

        if (preg_match('/\bchains?\b/', $text)) {
            return 'chain';
        }

        if (preg_match('/\bwatch(es)?\b/', $text)) {
            return 'watch';
        }

        return 'other';
    }

    private function normalizeSearchText(array $parts): string
    {
        $tokens = [];

        foreach ($parts as $part) {
            $value = strtolower(trim((string) $part));
            if ($value === '') {
                continue;
            }

            foreach (preg_split('/[^a-z0-9]+/', $value, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $token) {
                $tokens[$token] = true;
            }
        }

        return implode(' ', array_keys($tokens));
    }
}
