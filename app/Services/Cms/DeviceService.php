<?php

namespace App\Services\Cms;

use App\Helpers\ErrorHandling;
use App\Http\Requests\Cms\DeviceRequest;
use App\Models\Cms\Device;
use Yajra\DataTables\Facades\DataTables;

class DeviceService
{
    public function store(DeviceRequest $request) {
        $request->validated();

        try {
            Device::create($request->all());
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function update(DeviceRequest $request, Device $device)
    {
        $request->validated();

        try {
            $device->update($request->all());
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function destroy(Device $device) {
        try {
            $device->delete();
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function data(object $device)
    {
        $array = $device->with(['customer', 'brand'])->get();

        $data = [];
        $no = 0;

        foreach ($array as $item) {
            $no++;
            $nestedData['no'] = $no;
            $nestedData['customer'] = $item->customer->name ?? '';
            $nestedData['brand'] = $item->brand->name ?? '';
            $nestedData['series'] = $item->series;
            $nestedData['serial_number'] = $item->serial_number;
            $nestedData['status'] = $this->getStatusBadge($item->status);
            $nestedData['date_received'] = $item->date_received->format('d/m/Y');
            $nestedData['actions'] = '
                <div class="btn-group">
                    <a href="' . route('admin.cms.devices.show', $item) . '" class="btn btn-outline-info btn-sm"><i class="fa fa-eye"></i></a>
                    <a href="' . route('admin.cms.devices.edit', $item) . '" class="btn btn-outline-warning btn-sm"><i class="fa fa-edit"></i></a>
                    <a href="' . route('admin.cms.devices.destroy', $item) . '" class="btn btn-outline-danger btn-delete btn-sm"><i class="fa fa-trash"></i></a>
                </div>
            ';

            $data[] = $nestedData;
        }

        return DataTables::of($data)->rawColumns(["actions", "status"])->toJson();
    }

    public function updateStatus($deviceId, $status)
    {
        try {
            $device = Device::findOrFail($deviceId);
            $device->update(['status' => $status]);
            
            if ($status === 'selesai') {
                $device->update(['actual_completion' => now()]);
            }
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    private function getStatusBadge($status)
    {
        $badges = [
            'baru_masuk' => '<span class="badge badge-primary">Baru Masuk</span>',
            'sedang_dikerjakan' => '<span class="badge badge-warning">Sedang Dikerjakan</span>',
            'selesai' => '<span class="badge badge-success">Selesai</span>'
        ];

        return $badges[$status] ?? '<span class="badge badge-secondary">' . $status . '</span>';
    }
}
