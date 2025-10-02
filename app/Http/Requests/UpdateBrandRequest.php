<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        $brandId = $this->route('brand')->id ?? null;

        return [
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('brands', 'name')->ignore($brandId),
            ],
            'slug' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('brands', 'slug')->ignore($brandId),
            ],
            'description' => 'nullable|string',
        ];
    }
}
