<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize()
    {
        return true; // you can add admin check here later
    }

    public function rules()
    {
        return [
            'status' => 'required|string|in:pending,completed,cancelled,processing',
        ];
    }
}
