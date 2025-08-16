@extends('layouts.admin.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Detail Brand: {{ $brand->name }}</h4>
                    <div>
                        <a href="{{ route('admin.cms.brands.edit', $brand->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.cms.brands.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Nama Brand</strong></td>
                                    <td width="5%">:</td>
                                    <td>{{ $brand->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Deskripsi</strong></td>
                                    <td>:</td>
                                    <td>{{ $brand->description ?: 'Tidak ada deskripsi' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>:</td>
                                    <td>
                                        @if($brand->status == 1)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Total Perangkat</strong></td>
                                    <td>:</td>
                                    <td>{{ $brand->devices->count() }} perangkat</td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat Tanggal</strong></td>
                                    <td>:</td>
                                    <td>{{ $brand->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Terakhir Diupdate</strong></td>
                                    <td>:</td>
                                    <td>{{ $brand->updated_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Statistik Perangkat</h5>
                            <div class="row">
                                <div class="col-6">
                                    <div class="card bg-info text-white">
                                        <div class="card-body text-center">
                                            <h4>{{ $brand->devices->where('status', 'baru_masuk')->count() }}</h4>
                                            <small>Baru Masuk</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card bg-warning text-white">
                                        <div class="card-body text-center">
                                            <h4>{{ $brand->devices->where('status', 'sedang_dikerjakan')->count() }}</h4>
                                            <small>Sedang Dikerjakan</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h4>{{ $brand->devices->where('status', 'selesai')->count() }}</h4>
                                            <small>Selesai</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <h4>{{ $brand->devices->count() }}</h4>
                                            <small>Total</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($brand->devices->count() > 0)
                    <hr>
                    <div class="row">
                        <div class="col-12">
                            <h5>Perangkat Terbaru dari Brand Ini</h5>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Nota Service</th>
                                            <th>Pelanggan</th>
                                            <th>Perangkat</th>
                                            <th>Keluhan</th>
                                            <th>Status</th>
                                            <th>Tanggal Masuk</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($brand->devices->take(10) as $device)
                                        <tr>
                                            <td><strong>{{ $device->service_number }}</strong></td>
                                            <td>{{ $device->customer->name ?? 'N/A' }}</td>
                                            <td>{{ $device->device_name }}</td>
                                            <td>{{ Str::limit($device->complaint, 50) }}</td>
                                            <td>
                                                @if($device->status == 'baru_masuk')
                                                    <span class="badge bg-info">Baru Masuk</span>
                                                @elseif($device->status == 'sedang_dikerjakan')
                                                    <span class="badge bg-warning">Sedang Dikerjakan</span>
                                                @else
                                                    <span class="badge bg-success">Selesai</span>
                                                @endif
                                            </td>
                                            <td>{{ $device->date_received->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('admin.cms.devices.show', $device->id) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($brand->devices->count() > 10)
                            <div class="text-center">
                                <a href="{{ route('admin.cms.devices.index', ['brand' => $brand->id]) }}" 
                                   class="btn btn-primary">
                                    Lihat Semua Perangkat ({{ $brand->devices->count() }})
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .card {
        margin-bottom: 20px;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-size: 12px;
    }
</style>
@endpush
