<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public const MAX_IMAGES = 5;

    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product
            ? $this->user()->can('manage', $product)
            : $this->user()->can('create', Product::class);
    }

    /** Penjual selalu menjual atas namanya sendiri. Hanya admin yang boleh memilih penjual. */
    protected function prepareForValidation(): void
    {
        if (! $this->user()->isAdmin()) {
            $this->merge(['owner_id' => $this->user()->id]);
        }
    }

    public function rules(): array
    {
        return [
            'owner_id' => ['required', Rule::exists('users', 'id')->where('role', 'owner')],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:3000'],
            'price' => ['required', 'integer', 'min:1000', 'max:9999999999'],
            'condition' => ['required', Rule::in(Product::CONDITIONS)],
            'images' => ['nullable', 'array', 'max:'.self::MAX_IMAGES],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'primary_image' => ['nullable', 'integer'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            $product = $this->route('product');
            if (! $product) {
                return;
            }

            $kept = ProductImage::where('product_id', $product->id)
                ->whereNotIn('id', (array) $this->input('remove_images', []))
                ->count();

            if ($kept + count((array) $this->file('images', [])) > self::MAX_IMAGES) {
                $validator->errors()->add('images', 'Foto maksimal '.self::MAX_IMAGES.' buah untuk setiap barang.');
            }
        }];
    }

    /** Kolom tabel products saja, tanpa data foto. */
    public function productData(): array
    {
        return $this->safe()->only(['owner_id', 'category_id', 'name', 'description', 'price', 'condition']);
    }
}
