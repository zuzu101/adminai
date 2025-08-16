<?php

namespace App\Services\Cms;

use App\Helpers\ErrorHandling;
use App\Http\Requests\Cms\BrandRequest;
use App\Models\Cms\Brand;
use Yajra\DataTables\Facades\DataTables;

class BrandService
{
    public function store(BrandRequest $request) {
        $request->validated();

        try {
            Brand::create($request->all());
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function update(BrandRequest $request, Brand $brand)
    {
        $request->validated();

        try {
            $brand->update($request->all());
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function destroy(Brand $brand) {
        try {
            $brand->delete();
        } catch (\Error $e) {
            ErrorHandling::environmentErrorHandling($e->getMessage());
        }
    }

    public function data(object $brand)
    {
        $array = $brand->get(['id', 'name', 'description', 'status']);

        $data = [];
        $no = 0;

        foreach ($array as $item) {
            $no++;
            $nestedData['no'] = $no;
            $nestedData['name'] = $item->name;
            $nestedData['description'] = $item->description;
            $nestedData['status'] = $item->status ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Tidak Aktif</span>';
            $nestedData['actions'] = '
                <div class="btn-group">
                    <a href="' . route('admin.cms.brands.edit', $item) . '" class="btn btn-outline-warning btn-sm"><i class="fa fa-edit"></i></a>
                    <a href="' . route('admin.cms.brands.destroy', $item) . '" class="btn btn-outline-danger btn-delete btn-sm"><i class="fa fa-trash"></i></a>
                </div>
            ';

            $data[] = $nestedData;
        }

        return DataTables::of($data)->rawColumns(["actions", "status"])->toJson();
    }
}
