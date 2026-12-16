<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $guarded = [];

    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    public const IMAGE_PATH = 'products';

    final public function storeProduct(Request $request): self
    {
        return self::query()->create($this->prepareData($request));
    }

    public function updateProduct(Request $request, self $product): bool
    {
        return $product->update($this->prepareData($request, $product));
    }

    final public function deleteProduct(self $product): void
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
    }

    private function prepareData(Request $request, ?self $product = null): array
    {
        $data         = [
            'name'        => $request->input('name'),
            'stock'       => $request->input('stock', 0),
            'price'       => $request->input('price'),
            'description' => $request->input('description'),
            'status'      => $request->input('status') == self::STATUS_ACTIVE ? self::STATUS_ACTIVE : self::STATUS_INACTIVE,
        ];

        if ($request->hasFile('image')) {
            if ($product && $product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store(self::IMAGE_PATH, 'public');
        }

        return $data;
    }
}
