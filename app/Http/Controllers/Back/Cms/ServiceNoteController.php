<?php

namespace App\Http\Controllers\Back\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\ServiceNoteRequest;
use App\Models\Cms\ServiceNote;
use App\Models\Cms\Device;
use App\Services\Cms\ServiceNoteService;

class ServiceNoteController extends Controller
{
    protected $serviceNoteService;
    
    public function __construct(ServiceNoteService $serviceNoteService)
    {
        $this->serviceNoteService = $serviceNoteService;
    }

    public function store(ServiceNoteRequest $serviceNoteRequest)
    {
        $serviceNote = $this->serviceNoteService->store($serviceNoteRequest);
        
        // Auto update device status to 'selesai'
        $device = Device::find($serviceNoteRequest->device_id);
        $device->update(['status' => 'selesai', 'actual_completion' => now()]);

        return redirect()->route('admin.cms.devices.show', $device)
                        ->with('success', 'Nota service berhasil dibuat');
    }

    public function print(Device $device)
    {
        $data = $this->serviceNoteService->generateNotePDF($device->id);
        
        // Mark as printed
        if($device->serviceNote) {
            $device->serviceNote->update(['is_printed' => true]);
        }
        
        return view('back.cms.device.print', $data);
    }

    public function destroy(ServiceNote $serviceNote)
    {
        $device = $serviceNote->device;
        $this->serviceNoteService->destroy($serviceNote);

        return redirect()->route('admin.cms.devices.show', $device)
                        ->with('success', 'Nota service berhasil dihapus');
    }
}
