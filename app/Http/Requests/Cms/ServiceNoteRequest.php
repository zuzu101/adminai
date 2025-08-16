<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

class ServiceNoteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'device_id' => 'required|exists:devices,id',
            'final_cost' => 'required|numeric|min:0',
            'additional_notes' => 'nullable|string',
        ];
    }
}
