<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => ['required','max:255'],
            'description' => ['required'],
            'price' => ['required', 'integer'],
        ];
    }

    public function authorize()
    {
        return true;
    }
}
