@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mt-4 mb-5">
        <div class="border rounded-3 p-3 bg-white">
            <h5>Jumlah Karyawan per Posisi</h5>
            <canvas id="employeeChart"></canvas>
        </div>

        <div class="border rounded-3 p-3 bg-white mt-4">
            <h5>Jumlah Karyawan per Kelompok Umur</h5>
            <div class="mx-auto" style="max-width: 400px;">
                <canvas id="ageChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module">
        fetch('/chart-data')
            .then(response => response.json())
            .then(data => {
                // Grafik 1: batang, jumlah karyawan per posisi
                new Chart(document.getElementById('employeeChart'), {
                    type: 'bar',
                    data: {
                        labels: data.position.labels,
                        datasets: [{
                            label: 'Jumlah Karyawan',
                            data: data.position.counts,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });

                // Grafik 2: doughnut, jumlah karyawan per kelompok umur
                new Chart(document.getElementById('ageChart'), {
                    type: 'doughnut',
                    data: {
                        labels: data.age.labels,
                        datasets: [{
                            label: 'Jumlah Karyawan',
                            data: data.age.counts,
                        }]
                    },
                });
            });
    </script>
@endpush
