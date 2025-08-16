@extends('layouts.admin.app')

@section('content')
  <div id="root">
    <div id="containerCOunting" class="row row row-cols-1 row row-cols-md-4">
      <div class="col mb-3">
        <div class="card-counting">
          <h1>{{ $totalCustomers }}</h1>
          <p>Total Pelanggan</p>
          <a class="btn btn-primary mt-2" href="{{ route('admin.cms.pelanggan.index') }}">Kunjungi Halaman</a>
        </div>
      </div>
      <div class="col mb-3">
        <div class="card-counting">
          <h1>{{ $totalBrands }}</h1>
          <p>Total Brand</p>
          <a class="btn btn-primary mt-2" href="{{ route('admin.cms.brands.index') }}">Kunjungi Halaman</a>
        </div>
      </div>
      <div class="col mb-3">
        <div class="card-counting">
          <h1>{{ $totalDevices }}</h1>
          <p>Total Perangkat Service</p>
          <a class="btn btn-primary mt-2" href="{{ route('admin.cms.devices.index') }}">Kunjungi Halaman</a>
        </div>
      </div>
      <div class="col">
        <div class="card-counting">
          <h1>{{ $completedServices }}</h1>
          <p>Service Selesai</p>
          <a class="btn btn-success mt-2" href="{{ route('admin.cms.devices.index') }}">Lihat Semua</a>
        </div>
      </div>
    </div>

    <br>
    
    <div class="row">
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Status Service</h5>
            <div>
              <canvas id="statusChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Distribusi Brand</h5>
            <div>
              <canvas id="brandChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <div class="d-flex w-100 justify-content-between align-items-center mb-4">
              <span>Perangkat Service Terbaru</span>
              <a class="btn btn-primary" href="{{ route('admin.cms.devices.index') }}">Lihat Semua</a>
            </div>
    
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Nota</th>
                    <th>Pelanggan</th>
                    <th>Brand</th>
                    <th>Perangkat</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($recentDevices as $device)
                  <tr>
                    <td><strong>{{ $device->service_number }}</strong></td>
                    <td>{{ $device->customer->name }}</td>
                    <td>{{ $device->brand->name }}</td>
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
                    <td>{{ $device->date_received->format('d/m/Y') }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center">Belum ada data perangkat service</td>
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
@endsection

@push('css')
  <style>
    .card-counting {
      background-color: white;
      border-radius: 10px;
      padding: 20px;
      border: 1px solid lightgray;
    }

    .card-counting h1,
    .card-counting p {
      margin: 0;
    }

    .card-counting h1 {
      font-weight: bold;
      font-size: 2.5em;
    }

    .card-counting p {
      font-size: 1.2em;
    }

    canvas {
      max-height: 50vh;
    }
  </style>
@endpush

@push('js')
  <script>
    // Status Chart
    const statusChart = document.getElementById("statusChart").getContext('2d');
    const statusData = {
      labels: ['Baru Masuk', 'Sedang Dikerjakan', 'Selesai'],
      datasets: [{
        data: [{{ $statusStats['baru_masuk'] }}, {{ $statusStats['sedang_dikerjakan'] }}, {{ $statusStats['selesai'] }}],
        backgroundColor: [
          'rgb(54, 162, 235)',
          'rgb(255, 193, 7)',
          'rgb(40, 167, 69)',
        ],
        hoverOffset: 4
      }]
    };

    new Chart(statusChart, {
      type: 'doughnut',
      data: statusData,
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
          }
        }
      }
    });

    // Brand Chart
    const brandChart = document.getElementById("brandChart").getContext('2d');
    const brandData = {
      labels: {!! json_encode($brandStats->pluck('name')) !!},
      datasets: [{
        label: 'Jumlah Perangkat',
        data: {!! json_encode($brandStats->pluck('devices_count')) !!},
        backgroundColor: 'rgba(54, 162, 235, 0.8)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    };

    new Chart(brandChart, {
      type: 'bar',
      data: brandData,
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              stepSize: 1
            }
          }
        }
      }
    });
  </script>
@endpush
