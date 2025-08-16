<?php

namespace App\Http\Controllers\Back\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\DeviceRequest;
use App\Models\Cms\Device;
use App\Models\Cms\Brand;
use App\Models\Cms\pelanggan;
use App\Services\Cms\DeviceService;

class DeviceController extends Controller
{
    protected $deviceService;
    
    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    public function index()
    {
        return view('back.cms.device.index');
    }

    public function create()
    {
        $customers = pelanggan::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        
        return view('back.cms.device.create', compact('customers', 'brands'));
    }

    public function store(DeviceRequest $deviceRequest)
    {
        $this->deviceService->store($deviceRequest);

        return redirect()->route('admin.cms.devices.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function show(Device $device)
    {
        $device->load(['customer', 'brand', 'serviceNote']);
        return view('back.cms.device.show', compact('device'));
    }

    public function edit(Device $device)
    {
        $customers = pelanggan::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();
        
        return view('back.cms.device.edit', compact('device', 'customers', 'brands'));
    }

    public function update(DeviceRequest $deviceRequest, Device $device)
    {
        $this->deviceService->update($deviceRequest, $device);

        return redirect()->route('admin.cms.devices.index')->with('success', 'Data Berhasil Diperbaharui');
    }

    public function destroy(Device $device)
    {
        $this->deviceService->destroy($device);

        return response()->json(['message' => "Data berhasil dihapus"],200);
    }

    public function data(Device $device)
    {
        return $this->deviceService->data($device);
    }

    public function updateStatus(Device $device, $status)
    {
        $this->deviceService->updateStatus($device->id, $status);

        return response()->json(['message' => "Status berhasil diubah"],200);
    }
}
