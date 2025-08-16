<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

class DeviceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'customer_id' => 'required|exists:pelanggan,id',
            'brand_id' => 'required|exists:brands,id',
            'series' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:devices,serial_number,' . $this->route('device'),
            'reported_issue' => 'required|string',
            'technician_notes' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:baru_masuk,sedang_dikerjakan,selesai',
            'date_received' => 'required|date',
            'estimated_completion' => 'nullable|date|after:date_received',
        ];
    }
}
