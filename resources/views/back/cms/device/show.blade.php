@extends('layouts.admin.app')

@section('header')
<header class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Detail Perangkat Service</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('admin.cms.devices.index') }}">Perangkat</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </div>
    </div>
</header>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <section class="card">
            <article class="card-header">
                <h3 class="card-title">Informasi Perangkat</h3>
                <div class="card-tools">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-primary" onclick="updateStatus('baru_masuk')">Baru Masuk</button>
                        <button type="button" class="btn btn-sm btn-warning" onclick="updateStatus('sedang_dikerjakan')">Sedang Dikerjakan</button>
                        <button type="button" class="btn btn-sm btn-success" onclick="updateStatus('selesai')">Selesai</button>
                    </div>
                </div>
            </article>
            <article class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <td width="200"><strong>Pelanggan</strong></td>
                        <td>{{ $device->customer->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>No. HP</strong></td>
                        <td>{{ $device->customer->phone }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>{{ $device->customer->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Brand</strong></td>
                        <td>{{ $device->brand->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Series/Model</strong></td>
                        <td>{{ $device->series }}</td>
                    </tr>
                    <tr>
                        <td><strong>Serial Number</strong></td>
                        <td><code>{{ $device->serial_number }}</code></td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>{!! $device->status_badge !!}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Masuk</strong></td>
                        <td>{{ $device->date_received->format('d/m/Y') }}</td>
                    </tr>
                    @if($device->estimated_completion)
                    <tr>
                        <td><strong>Estimasi Selesai</strong></td>
                        <td>{{ $device->estimated_completion->format('d/m/Y') }}</td>
                    </tr>
                    @endif
                    @if($device->estimated_cost)
                    <tr>
                        <td><strong>Estimasi Biaya</strong></td>
                        <td>Rp {{ number_format($device->estimated_cost, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </table>

                <div class="mt-4">
                    <h5>Kerusakan yang Dilaporkan</h5>
                    <div class="alert alert-info">
                        {{ $device->reported_issue }}
                    </div>
                </div>

                @if($device->technician_notes)
                <div class="mt-3">
                    <h5>Catatan Teknisi</h5>
                    <div class="alert alert-warning">
                        {{ $device->technician_notes }}
                    </div>
                </div>
                @endif
            </article>
            <div class="card-footer">
                <a href="{{ route('admin.cms.devices.edit', $device) }}" class="btn btn-warning">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.cms.devices.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>
        </section>
    </div>

    <div class="col-md-4">
        <section class="card">
            <article class="card-header">
                <h3 class="card-title">Cetak Nota Service</h3>
            </article>
            <article class="card-body">
                @if($device->serviceNote)
                    <div class="alert alert-success">
                        <strong>Nota sudah dibuat!</strong><br>
                        <small>Nomor: {{ $device->serviceNote->note_number }}</small>
                    </div>
                    <a href="{{ route('admin.cms.devices.print', $device) }}" class="btn btn-primary btn-block" target="_blank">
                        <i class="fa fa-print"></i> Print Ulang Nota
                    </a>
                @else
                    <form action="{{ route('admin.cms.service-notes.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="device_id" value="{{ $device->id }}">
                        
                        <div class="form-group">
                            <label for="final_cost">Biaya Final <span class="text-danger">*</span></label>
                            <input type="number" name="final_cost" id="final_cost" 
                                   class="form-control" step="0.01" min="0" 
                                   value="{{ $device->estimated_cost }}" required>
                        </div>

                        <div class="form-group">
                            <label for="additional_notes">Catatan Tambahan</label>
                            <textarea name="additional_notes" id="additional_notes" rows="3" 
                                      class="form-control" placeholder="Catatan untuk nota..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fa fa-plus"></i> Buat Nota Service
                        </button>
                    </form>
                @endif
            </article>
        </section>
    </div>
</div>
@endsection

@push('js')
<script>
    function updateStatus(status) {
        if (confirm('Apakah Anda yakin ingin mengubah status?')) {
            $.ajax({
                url: "{{ route('admin.cms.devices.update_status', [$device->id, 'STATUS']) }}".replace('STATUS', status),
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                success: function(response) {
                    alert('Status berhasil diubah');
                    location.reload();
                }
            });
        }
    }
</script>
@endpush
