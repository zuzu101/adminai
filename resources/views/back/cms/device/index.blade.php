@extends('layouts.admin.app')

@section('header')
<header class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Manajemen Perangkat</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Perangkat</li>
            </ol>
        </div>
    </div>
</header>
@endsection

@section('content')
<section class="card">
    <article class="card-header">
        <div class="float-left">
            <div class="btn-group">
                <button class="btn btn-primary btn-sm" onclick="filterByStatus('all')">Semua</button>
                <button class="btn btn-info btn-sm" onclick="filterByStatus('baru_masuk')">Baru Masuk</button>
                <button class="btn btn-warning btn-sm" onclick="filterByStatus('sedang_dikerjakan')">Dikerjakan</button>
                <button class="btn btn-success btn-sm" onclick="filterByStatus('selesai')">Selesai</button>
            </div>
        </div>
        <div class="float-right">
            <div class="btn-group">
                <a href="{{ route('admin.cms.devices.create') }}" class="btn btn-success"><i class="fa fa-plus"></i></a>
            </div>
        </div>
    </article>
    <article class="card-body">
        <table class="table table-striped table-bordered" id="datatable">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pelanggan</th>
                    <th>Brand</th>
                    <th>Seri</th>
                    <th>Serial Number</th>
                    <th>Status</th>
                    <th>Tanggal Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </article>
</section>
@endsection

@push('js')
<script>
    let currentStatus = 'all';

    $(function() {
        $('#datatable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            autoWidth: false,
            pageLength: 10,
            pagingType: "simple_numbers",
            ajax: {
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                url: "{{ route('admin.cms.devices.data') }}",
                dataType: "json",
                type: "POST",
                data: function(d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'no', name: 'no', className: "text-center align-middle"},
                { data: 'customer', name: 'customer', className: "align-middle" },
                { data: 'brand', name: 'brand', className: "align-middle" },
                { data: 'series', name: 'series', className: "align-middle" },
                { data: 'serial_number', name: 'serial_number', className: "align-middle" },
                { data: 'status', name: 'status', className: "text-center align-middle" },
                { data: 'date_received', name: 'date_received', className: "text-center align-middle" },
                { data: 'actions', name: 'actions', className: "text-center align-middle", sortable: false },
            ]
        });
    });

    function filterByStatus(status) {
        currentStatus = status;
        $('#datatable').DataTable().ajax.reload();
    }

    function updateStatus(deviceId, status) {
        $.ajax({
            url: "{{ url('admin/cms/devices') }}/" + deviceId + "/status/" + status,
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            success: function(response) {
                alert('Status berhasil diubah');
                $('#datatable').DataTable().ajax.reload();
            }
        });
    }
</script>
@endpush
