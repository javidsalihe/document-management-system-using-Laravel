@extends('layouts.master')
@section('header')
        <link href="{{ asset("template/src/plugins/src/apex/apexcharts.css") }}" rel="stylesheet" type="text/css">
        <link href="{{ asset("template/src/assets/css/light/components/list-group.css") }}" rel="stylesheet" type="text/css">
        <link href="{{ asset("template/src/assets/css/light/dashboard/dash_2.css") }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset("template/src/assets/css/light/dashboard/dash_1.css") }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')

    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12 layout-spacing">
        <div class="widget-one widget">
            <div class="widget-content">
                <div class="w-numeric-value">
                    <div class="w-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="feather feather-file">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <div class="w-content">
                        <span class="w-value" style="font-weight: bold;font-size: 50px;">{{ $documentCount }}</span>
                        <span class="w-numeric-title">Gesamtdokument</span>
                    </div>
                </div>
                <div class="w-chart">
                    <div id="total-orders"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-two">
            <div class="widget-heading">
                <h5 class="">Dokumente nach Empfänger</h5>
            </div>
            <div class="widget-content">
                <div id="receiver_chart" class=""></div>
            </div>
        </div>
    </div>


    <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-two">
            <div class="widget-heading">
                <h5 class="">Dokumente nach Status</h5>
            </div>
            <div class="widget-content">
                <div id="status_chart" class=""></div>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing">
        <div class="widget widget-chart-two">
            <div class="widget-heading">
                <h5 class="">Dokumente nach Absender</h5>
            </div>
            <div class="widget-content">
                <div id="chart-sender-bar" style="min-height: 400px;"></div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset("template/src/plugins/src/apex/apexcharts.min.js") }}"></script>
    <script src="{{ asset("template/src/assets/js/dashboard/dash_2.js") }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                chart: {
                    type: 'donut',
                    width: 370,
                    height: 430
                },
                colors: ['#622bd7', '#e2a03f', '#e7515a', '#e2a89A'],
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center',
                    fontSize: '14px',
                    markers: {
                        width: 10,
                        height: 10,
                        offsetX: -5,
                        offsetY: 0
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 30
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            background: 'transparent',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '29px',
                                    fontFamily: 'Nunito, sans-serif',
                                    offsetY: -10
                                },
                                value: {
                                    show: true,
                                    fontSize: '26px',
                                    fontFamily: 'Nunito, sans-serif',
                                    color: '#bfc9d4',
                                    offsetY: 16,
                                    formatter: function (val) {
                                        return val
                                    }
                                },
                                total: {
                                    show: true,
                                    showAlways: true,
                                    label: 'Total',
                                    color: '#888ea8',
                                    fontSize: '30px',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce(function (a, b) {
                                            return a + b
                                        }, 0)
                                    }
                                }
                            }
                        }
                    }
                },
                stroke: {
                    show: true,
                    width: 3,
                    colors: ['#0e1726']
                },
                series: @json($data),
                labels: @json($labels),
                responsive: [
                    {
                        breakpoint: 1440,
                        options: { chart: { width: 325 } },
                    },
                    {
                        breakpoint: 1199,
                        options: { chart: { width: 380 } },
                    },
                    {
                        breakpoint: 575,
                        options: { chart: { width: 320 } },
                    },
                ]
            };

            var chart = new ApexCharts(document.querySelector("#receiver_chart"), options);
            chart.render();
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                chart: {
                    type: 'donut',
                    width: 370,
                    height: 430
                },
                colors: ['#622bd7', '#e2a03f', '#e7515a', '#e2a89A'],
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center',
                    fontSize: '14px',
                    markers: {
                        width: 10,
                        height: 10,
                        offsetX: -5,
                        offsetY: 0
                    },
                    itemMargin: {
                        horizontal: 10,
                        vertical: 30
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            background: 'transparent',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '29px',
                                    fontFamily: 'Nunito, sans-serif',
                                    offsetY: -10
                                },
                                value: {
                                    show: true,
                                    fontSize: '26px',
                                    fontFamily: 'Nunito, sans-serif',
                                    color: '#bfc9d4',
                                    offsetY: 16,
                                    formatter: function (val) {
                                        return val
                                    }
                                },
                                total: {
                                    show: true,
                                    showAlways: true,
                                    label: 'Total',
                                    color: '#888ea8',
                                    fontSize: '30px',
                                    formatter: function (w) {
                                        return w.globals.seriesTotals.reduce(function (a, b) {
                                            return a + b
                                        }, 0)
                                    }
                                }
                            }
                        }
                    }
                },
                stroke: {
                    show: true,
                    width: 3,
                    colors: ['#0e1726']
                },
                series: @json($status_data),
                labels: @json($status_labels),
                responsive: [
                    {
                        breakpoint: 1440,
                        options: { chart: { width: 325 } },
                    },
                    {
                        breakpoint: 1199,
                        options: { chart: { width: 380 } },
                    },
                    {
                        breakpoint: 575,
                        options: { chart: { width: 320 } },
                    },
                ]
            };

            var chart = new ApexCharts(document.querySelector("#status_chart"), options);
            chart.render();
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Dein Donut-Chart (Empfänger) ist hier schon

            // ✅ Bar Chart für Absender
            var senderOptions = {
                chart: {
                    type: 'bar',
                    height: 400
                },
                series: [{
                    name: 'Dokumente',
                    data: @json($senderData)
                }],
                xaxis: {
                    categories: @json($senderLabels),
                    labels: {
                        rotate: -45
                    }
                },
                colors: ['#1abc9c'],
                dataLabels: {
                    enabled: true
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                            return val + " Dokumente";
                        }
                    }
                }
            };

            var senderChart = new ApexCharts(document.querySelector("#chart-sender-bar"), senderOptions);
            senderChart.render();
        });
    </script>
@endsection
