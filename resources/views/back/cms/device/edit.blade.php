@extends('layouts.admin.app')

@section('header')
<header class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Edit Perangkat Service</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.cms.devices.index') }}">Perangkat</a></li>
                <li class="breadcrumb-item active">Edit Perangkat</li>
            </ol>
        </div>
    </div>
</header>
@endsection

@section('content')
<section class="card">
    <article class="card-header">
        <h3 class="card-title">Form Edit Perangkat Service</h3>
    </article>
    <form method="POST" action="{{ route('admin.cms.devices.update', $device) }}">
        @csrf
        @method('PUT')
        <article class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="customer_id">Pelanggan <span class="text-danger">*</span></label>
                    <select name="customer_id" id="customer_id" class="form-control @error('customer_id') is-invalid @enderror" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id', $device->customer_id) == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} - {{ $customer->phone }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="brand_id">Brand <span class="text-danger">*</span></label>
                    <select name="brand_id" id="brand_id" class="form-control @error('brand_id') is-invalid @enderror" required>
                        <option value="">Pilih Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $device->brand_id) == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="series">Series/Model <span class="text-danger">*</span></label>
                    <input type="text" name="series" id="series" value="{{ old('series', $device->series) }}" 
                           class="form-control @error('series') is-invalid @enderror" 
                           placeholder="Contoh: ROG Strix G15, ThinkPad X1" required>
                    @error('series')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="serial_number">Serial Number <span class="text-danger">*</span></label>
                    <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $device->serial_number) }}" 
                           class="form-control @error('serial_number') is-invalid @enderror" 
                           placeholder="Serial number perangkat" required>
                    @error('serial_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="date_received">Tanggal Masuk <span class="text-danger">*</span></label>
                    <input type="date" name="date_received" id="date_received" 
                           value="{{ old('date_received', $device->date_received->format('Y-m-d')) }}" 
                           class="form-control @error('date_received') is-invalid @enderror" required>
                    @error('date_received')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="estimated_completion">Estimasi Selesai</label>
                    <input type="date" name="estimated_completion" id="estimated_completion" 
                           value="{{ old('estimated_completion', $device->estimated_completion?->format('Y-m-d')) }}" 
                           class="form-control @error('estimated_completion') is-invalid @enderror">
                    @error('estimated_completion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="estimated_cost">Estimasi Biaya</label>
                    <input type="number" name="estimated_cost" id="estimated_cost" 
                           value="{{ old('estimated_cost', $device->estimated_cost) }}" 
                           class="form-control @error('estimated_cost') is-invalid @enderror" 
                           step="0.01" min="0" placeholder="0">
                    @error('estimated_cost')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="baru_masuk" {{ old('status', $device->status) == 'baru_masuk' ? 'selected' : '' }}>Perangkat Baru Masuk</option>
                        <option value="sedang_dikerjakan" {{ old('status', $device->status) == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                        <option value="selesai" {{ old('status', $device->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="reported_issue">Kerusakan yang Dilaporkan <span class="text-danger">*</span></label>
                <textarea name="reported_issue" id="reported_issue" rows="4" 
                          class="form-control @error('reported_issue') is-invalid @enderror" 
                          placeholder="Jelaskan kerusakan yang dilaporkan pelanggan..." required>{{ old('reported_issue', $device->reported_issue) }}</textarea>
                @error('reported_issue')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="technician_notes">Catatan Teknisi</label>
                <textarea name="technician_notes" id="technician_notes" rows="4" 
                          class="form-control @error('technician_notes') is-invalid @enderror" 
                          placeholder="Catatan untuk teknisi (opsional)...">{{ old('technician_notes', $device->technician_notes) }}</textarea>
                @error('technician_notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </article>

        <div class="card-footer">
            <button type="submit" class="btn btn-success float-right">
                <i class="fa fa-save"></i> Update
            </button>
            <a href="{{ route('admin.cms.devices.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</section>
@endsection
