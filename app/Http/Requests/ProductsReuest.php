<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductsReuest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => 'required',
            'sku' => 'required|unique:products',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0'
        ];
    }
}
