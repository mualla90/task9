<?php

namespace App\Http\Requests\Product;

use App\Enums\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'name'=>['required','string','max:255'],
            'price'=>['required','numeric'],
                        'category'=>['sometimes','in:Electronics,Clothes,Accessories'],

            // 'category'=>['required','in:in:Electronics,Clothes,Accessories'],
            'description'=>['nullable','string'],
        ];
    }
}
