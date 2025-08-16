<?php

namespace App\Services\Cms;

use App\Helpers\ErrorHandling;
use App\Http\Requests\Cms\ServiceNoteRequest;
use App\Models\Cms\ServiceNote;
use App\Models\Cms\Device;

class ServiceNoteService
{
    public function store(ServiceNoteRequest $request) {
        $request->validated();

        try {
            $data = $request->all();
            $data['note_number'] = ServiceNote::generateNoteNumber();
            
            return ServiceNote::create($data);
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function update(ServiceNoteRequest $request, ServiceNote $serviceNote)
    {
        $request->validated();

        try {
            $serviceNote->update($request->all());
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function destroy(ServiceNote $serviceNote) {
        try {
            $serviceNote->delete();
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function generateNotePDF($deviceId)
    {
        $device = Device::with(['customer', 'brand', 'serviceNote'])->findOrFail($deviceId);
        
        return [
            'device' => $device,
            'customer' => $device->customer,
            'brand' => $device->brand,
            'serviceNote' => $device->serviceNote,
            'printDate' => now()->format('d/m/Y H:i')
        ];
    }
}
