<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TodoRequest extends FormRequest
{
    public function rules()
    {
        return [
            'content' => 'required|max:255',
            'category_id' => 'required'
        ];
    }
}
