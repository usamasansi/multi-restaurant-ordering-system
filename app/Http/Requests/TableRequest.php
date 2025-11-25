<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class TableRequest extends FormRequest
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
            'name' => 'required|string|max:15|unique:tables,name,NULL,id,restaurant_id,' . Auth::id(),
        ];
        if ($this->isMethod('put') || $this->isMethod('patch')) {

            $rules['name'] = 'sometimes|required|string|max:5|unique:tables,name,' . $this->route('table')->id . ',id,restaurant_id,' . Auth::id();
            $rules['status'] = 'sometimes|required|in:active,inactive';
        }


        return $rules;
    }
}
