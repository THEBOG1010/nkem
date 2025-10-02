<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $productId = $this->route('product')->id ?? null;

        return [
            'brand_id'   => 'required|exists:brands,id',
            'name'       => 'required|string|max:191',
            'sku'        => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'price'      => 'nullable|numeric|min:0',
            'stock'      => 'nullable|integer|min:0',
            'description'=> 'nullable|string',
            'active'     => 'nullable|boolean',
        ];
    }
}
