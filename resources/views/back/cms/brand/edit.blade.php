@extends('layouts.admin.app')

@section('header')
<header class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Edit Brand</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.cms.brands.index') }}">Brand</a></li>
                <li class="breadcrumb-item active">Edit Brand</li>
            </ol>
        </div>
    </div>
</header>
@endsection

@section('content')
<section class="card">
    <article class="card-header">
        <h3 class="card-title">Form Edit Brand</h3>
    </article>
    <form method="POST" action="{{ route('admin.cms.brands.update', $brand) }}">
        @csrf
        @method('PUT')
        <article class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="name">Nama Brand <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $brand->name) }}" 
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="1" {{ old('status', $brand->status) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status', $brand->status) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-12">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" 
                              class="form-control @error('description') is-invalid @enderror" 
                              placeholder="Contoh: Seri gaming dan ultrabook...">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </article>

        <div class="card-footer">
            <button type="submit" class="btn btn-success float-right">
                <i class="fa fa-save"></i> Update
            </button>
        </div>
    </form>
</section>
@endsection
