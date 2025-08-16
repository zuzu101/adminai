<?php

namespace App\Http\Controllers\Back\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\BrandRequest;
use App\Models\Cms\Brand;
use App\Services\Cms\BrandService;

class BrandController extends Controller
{
    protected $brandService;
    
    public function __construct(BrandService $brandService)
    {
        $this->brandService = $brandService;
    }

    public function index()
    {
        return view('back.cms.brand.index');
    }

    public function create()
    {
        return view('back.cms.brand.create');
    }

    public function store(BrandRequest $brandRequest)
    {
        $this->brandService->store($brandRequest);

        return redirect()->route('admin.cms.brands.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function show(Brand $brand)
    {
        return view('back.cms.brand.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        return view('back.cms.brand.edit', compact('brand'));
    }

    public function update(BrandRequest $brandRequest, Brand $brand)
    {
        $this->brandService->update($brandRequest, $brand);

        return redirect()->route('admin.cms.brands.index')->with('success', 'Data Berhasil Diperbaharui');
    }

    public function destroy(Brand $brand)
    {
        $this->brandService->destroy($brand);

        return response()->json(['message' => "Data berhasil dihapus"],200);
    }

    public function data(Brand $brand)
    {
        return $this->brandService->data($brand);
    }
}
