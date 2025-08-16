@extends('layouts.admin.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Laporan Service Center</h4>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('admin.reports') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="start_date">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" 
                                       value="{{ $startDate }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="end_date">Tanggal Akhir</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" 
                                       value="{{ $endDate }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="period">Periode</label>
                                <select name="period" id="period" class="form-control">
                                    <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Harian</option>
                                    <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                                    <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">Filter</button>
                                <button type="button" class="btn btn-success" onclick="exportReport()">Export Excel</button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>Total Perangkat</h5>
                                    <h3>{{ $totalDevices }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Service Selesai</h5>
                                    <h3>{{ $completedDevices }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>Total Revenue</h5>
                                    <h3>Rp {{ number_format($totalRevenue) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>Completion Rate</h5>
                                    <h3>{{ $totalDevices > 0 ? round(($completedDevices / $totalDevices) * 100, 1) : 0 }}%</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Brand Reports -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Laporan per Brand</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Brand</th>
                                                    <th>Total Perangkat</th>
                                                    <th>Selesai</th>
                                                    <th>Revenue</th>
                                                    <th>Completion Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($brandReports as $brand => $data)
                                                <tr>
                                                    <td><strong>{{ $brand ?: 'Unknown' }}</strong></td>
                                                    <td>{{ $data['count'] }}</td>
                                                    <td>{{ $data['completed'] }}</td>
                                                    <td>Rp {{ number_format($data['revenue']) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $data['count'] > 0 && ($data['completed'] / $data['count']) > 0.8 ? 'success' : 'warning' }}">
                                                            {{ $data['count'] > 0 ? round(($data['completed'] / $data['count']) * 100, 1) : 0 }}%
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Report -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Detail Laporan Service</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="reportsTable">
                                            <thead>
                                                <tr>
                                                    <th>Nota</th>
                                                    <th>Tanggal</th>
                                                    <th>Pelanggan</th>
                                                    <th>Brand</th>
                                                    <th>Perangkat</th>
                                                    <th>Status</th>
                                                    <th>Biaya</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($devices as $device)
                                                <tr>
                                                    <td><strong>{{ $device->service_number }}</strong></td>
                                                    <td>{{ $device->date_received->format('d/m/Y') }}</td>
                                                    <td>{{ $device->customer->name ?? 'N/A' }}</td>
                                                    <td>{{ $device->brand->name ?? 'N/A' }}</td>
                                                    <td>{{ $device->device_name }}</td>
                                                    <td>
                                                        @if($device->status == 'baru_masuk')
                                                            <span class="badge bg-info">Baru Masuk</span>
                                                        @elseif($device->status == 'sedang_dikerjakan')
                                                            <span class="badge bg-warning">Sedang Dikerjakan</span>
                                                        @else
                                                            <span class="badge bg-success">Selesai</span>
                                                        @endif
                                                    </td>
                                                    <td>Rp {{ number_format($device->serviceNote->final_cost ?? 0) }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.cms.devices.show', $device->id) }}" 
                                                           class="btn btn-sm btn-info">Detail</a>
                                                        @if($device->status == 'selesai')
                                                        <a href="{{ route('admin.cms.devices.print', $device->id) }}" 
                                                           class="btn btn-sm btn-success" target="_blank">Print</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">Tidak ada data untuk periode yang dipilih</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
    
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .badge {
        font-size: 12px;
    }
</style>
@endpush

@push('js')
<script>
    // Initialize DataTable
    $(document).ready(function() {
        // Check if table has data before initializing DataTables
        const tableBody = $('#reportsTable tbody tr');
        const hasData = tableBody.length > 0 && !tableBody.first().find('td[colspan]').length;
        
        if (hasData) {
            $('#reportsTable').DataTable({
                "pageLength": 25,
                "order": [[ 1, "desc" ]],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "columnDefs": [
                    { "orderable": false, "targets": 7 } // Disable sorting on action column
                ]
            });
        } else {
            // If no data, just hide the pagination controls
            $('#reportsTable_wrapper .dataTables_info, #reportsTable_wrapper .dataTables_paginate').hide();
        }
    });

    function exportReport() {
        const params = new URLSearchParams(window.location.search);
        params.set('export', 'excel');
        window.open(window.location.pathname + '?' + params.toString(), '_blank');
    }
</script>
@endpush
