<?php

namespace App\Http\Requests\Product;

use App\Enums\Category;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'name'=>['sometimes','string','max:255'],
            'price'=>['sometimes','numeric'],
            'category'=>['sometimes','in:Electronics,Clothes,Accessories'],
           // 'category'=>['sometimes',new Enum(Category::class)],
            'description'=>['sometimes','string'],
        ];
    }
}
