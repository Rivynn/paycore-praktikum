@extends('adminlte::page')

@section('title', 'Grafik Jabatan')
@section('plugins.Chartjs', true)

@section('content_header')
    <h1 class="m-0 text-dark">Grafik Pendapatan per Jabatan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h3 class="card-title">
                        <strong>Grafik Gaji Pokok per Jabatan</strong>
                    </h3>
                </div>

                <div class="card-body">
                    <div style="max-width: 900px; margin: 0 auto;">
                        <canvas id="salaryChart"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>
@stop

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            fetch("{{ route('admin.positions.chart.data') }}")
                .then(response => response.json())
                .then(result => {

                    const labels = result.labels;
                    const values = result.values;

                    const ctx = document.getElementById('salaryChart').getContext('2d');

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Gaji Pokok',
                                data: values,
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1,
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function (value) {
                                            return 'Rp ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error(error);
                });

        });
    </script>
@endpush
