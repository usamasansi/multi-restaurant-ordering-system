<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Auth;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            //
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'table_id' => 'required|exists:tables,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',


        ];

        if ($this->isMethod('put') || $this->isMethod('post')) {
            $rules['name'] = 'sometimes|required|string|max:255';
            $rules['description'] = 'nullable|string|max:100';
            $rules['price'] = 'sometimes|required|numeric|min:0';
            $rules['table_id'] = 'sometimes|required|exists:tables,id';
            $rules['status'] = 'sometimes|required|in:active,inactive';
            $rules['image'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048';
        }


        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Menu name is required.',
            'name.string' => 'Menu name must be a string.',
            'name.max' => 'Menu name cannot exceed 255 characters.',

            'description.string' => 'Description must be a string.',
            'description.max' => 'Description cannot exceed 1000 characters.',

            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
            'price.min' => 'Price must be at least 0.',

            'table_id.required' => 'Table selection is required.',
            'table_id.exists' => 'Selected table does not exist.',

            'image.image' => 'Uploaded file must be an image.',
            'image.mimes' => 'Image must be a file of type: jpg, jpeg, png, webp.',
            'image.max' => 'Image size cannot exceed 2MB.',

            'status.in' => 'Status must be either active or inactive.',
        ];
    }
}
