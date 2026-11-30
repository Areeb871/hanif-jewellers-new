<?php

namespace App\Services;

use App\Models\Products;
use App\Models\Subcategory;
use Illuminate\Support\Str;

class ProductSearchService
{
    public function itemsForCurrentPage(): array
    {
        $context = $this->resolveContext();
        $forStore = $context === 'store';

        $collections = Subcategory::query()
            ->whereIn('status', $this->publishedCollectionStatuses())
            ->select('id', 'name', 'slug', 'description', 'image', 'status')
            ->orderBy('name')
            ->get()
            ->map(fn (Subcategory $subcategory) => $this->mapCollection($subcategory));

<<<<<<< HEAD
        $products = Products::with(['images', 'category:id,name,slug'])
=======
        $products = Products::with(['images', 'category'])
>>>>>>> origin/main
            ->where('status', 'published')
            ->select(
                'id',
                'category_id',
                'name',
                'online_store_name',
                'uae_online_store_name',
                'slug',
                'image',
                'hover_image',
                'description',
                'online_store_description',
<<<<<<< HEAD
                'uae_online_store_description',
=======
                'category_id',
>>>>>>> origin/main
                'subcategory_id'
            )
            ->orderBy('name')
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
        $description = $isStoreProduct ? $product->storefrontDescription() : ($product->description ?? '');

        $searchParts = [
            $product->name,
            $product->uae_name,
            $product->online_store_name,
            $product->uae_online_store_name,
            $product->slug,
            strip_tags($product->description ?? ''),
            strip_tags($product->uae_description ?? ''),
            strip_tags($product->online_store_description ?? ''),
            strip_tags($product->uae_online_store_description ?? ''),
        ];

        $url = route('product.details', ['slug' => $product->slug]);
<<<<<<< HEAD
        if ($isStoreProduct) {
=======
        if ($forStore && !$product->isWatchProduct()) {
>>>>>>> origin/main
            $url .= '?store=1';
        }

        return [
            'label' => $label,
            'slug' => $product->slug,
            'image' => $imagePath ? asset($imagePath) : asset('assets/f_assets/image/logo.png'),
            'subtitle' => Str::limit(strip_tags($description), 60, '...'),
            'url' => $url,
            'searchText' => strtolower(implode(' ', array_filter($searchParts))),
            'type' => 'product',
        ];
    }

    private function mapCollection(Subcategory $subcategory): array
    {
        $description = strip_tags($subcategory->description ?? '');
        $imagePath = $subcategory->image;

        return [
            'label' => $subcategory->name ?? '',
            'slug' => $subcategory->slug,
            'image' => $imagePath ? asset($imagePath) : asset('assets/f_assets/image/logo.png'),
            'subtitle' => Str::limit($description, 60, '...'),
            'url' => route('subcategory', ['subcategory' => $subcategory->slug]),
            'searchText' => strtolower(implode(' ', array_filter([
                $subcategory->name,
                $subcategory->slug,
                $description,
            ]))),
            'type' => 'collection',
        ];
    }
    
}
