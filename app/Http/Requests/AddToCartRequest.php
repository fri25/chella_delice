<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function rules(): array
    {
        $maxKb = config('shop.images.max_upload_kb');

        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'options' => ['array'],
            'options.*' => ['integer', 'exists:options,id'],
            'message' => ['nullable', 'string', 'max:120'],
            'theme' => ['nullable', 'string', 'max:500'],
            'inspiration_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', "max:{$maxKb}"],
        ];
    }

    public function attributes(): array
    {
        return [
            'variant_id' => 'taille',
            'message' => 'texte sur le gâteau',
            'theme' => 'thème ou couleurs',
            'inspiration_photo' => 'photo d’inspiration',
        ];
    }
}
