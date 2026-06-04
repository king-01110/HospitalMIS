@extends('layouts.master')

@section('content')


    <div class="row gx-3">
        <!-- Weekly Sales -->
        <div class="col-md-4 col-sm-12">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Weekly Sales</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="me-2" id="weeklySalesValue">0</h2><span class="badge bg-success" id="weeklySalesChange">0.0%</span>
                    </div>
                    <div class="graph-body-sm">
                        <div id="sparklineLine1"></div>
                    </div>
                    <small class="lh-sm">Total conversion value divided by the number of eligible clicks.</small>
                </div>
            </div>
        </div>

        <!-- Weekly Income -->
        <div class="col-md-4 col-sm-12">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Weekly Income</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="me-2" id="weeklyIncomeValue">0</h2><span class="badge bg-danger" id="weeklyIncomeChange">0.0%</span>
                    </div>
                    <div class="graph-body-sm">
                        <div id="sparklineLine2"></div>
                    </div>
                    <small class="lh-sm">A good conversion rate is between 2 percent and 5 percent views.</small>
                </div>
            </div>
        </div>

        <!-- Weekly Revenue -->
        <div class="col-md-4 col-sm-12">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="mb-3">Weekly Revenue</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="me-2" id="weeklyRevenueValue">0</h2><span class="badge bg-info" id="weeklyRevenueChange">0.0%</span>
                    </div>
                    <div class="graph-body-sm">
                        <div id="sparklineLine3"></div>
                    </div>
                    <small class="lh-sm">The number of conversions divided by the total number of visits.</small>
                </div>
            </div>
        </div>
    </div>





    <div class="row gx-3">
        <!-- Example for total patients -->
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center py-2">
                            <div class="icon-box lg border border-danger rounded-5">
                                <i class="bi bi-check-circle text-white fs-3 lh-1"></i>
                            </div>
                            <div class="mx-3">
                                <h3 class="m-0 text-white">10</h3>
                                <p class="m-0">Total Patients</p>
                            </div>
                        </div>
                        <div id="sparklineLine1" class="ms-auto"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Example for total doctors -->
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center py-2">
                            <div class="icon-box lg border border-info rounded-5">
                                <i class="bi bi-check-circle text-white fs-3 lh-1"></i>
                            </div>
                            <div class="mx-3">
                                <h3 class="m-0 text-white">34</h3>
                                <p class="m-0">Total Doctors</p>
                            </div>
                        </div>
                        <div id="sparklineLine2" class="ms-auto"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Example for total appointments -->
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center py-2">
                            <div class="icon-box lg border border-success rounded-5">
                                <i class="bi bi-check-circle text-white fs-3 lh-1"></i>
                            </div>
                            <div class="mx-3">
                                <h3 class="m-0 text-white">20</h3>
                                <p class="m-0">Total Appointments</p>
                            </div>
                        </div>
                        <div id="sparklineLine3" class="ms-auto"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Example for total prescriptions -->
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center py-2">
                            <div class="icon-box lg border border-warning rounded-5">
                                <i class="bi bi-check-circle text-white fs-3 lh-1"></i>
                            </div>
                            <div class="mx-3">
                                <h3 class="m-0 text-white">10</h3>
                                <p class="m-0">Total Prescriptions</p>
                            </div>
                        </div>
                        <div id="sparklineLine4" class="ms-auto"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Row end -->

    <!-- Row start -->
    <div class="row gx-3">
        <div class="col-xl-8 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title">Hospital Income</h5>
                </div>
                <div class="card-body">
                    <div class="card-h-400">
                        <div id="traffic"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-sm-12 col-12">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title">Active Staff</h5>
                </div>
                <div class="card-body">
                    <div class="card-h-400">
                        <div id="device-sessions"></div>
                        <!-- Row start -->
                        <div class="row g-2">
                            @foreach ($chartData['series'] as $index => $count)
                                <div class="col-sm-4 col-4">
                                    <div class="bg-{{ $index % 2 == 0 ? 'danger' : ($index % 3 == 0 ? 'info' : 'success') }} p-2 rounded-3 text-center text-white">
                                        <h3 class="m-0">{{ $count }}</h3>
                                        <p class="m-0">{{ $chartData['labels'][$index] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- Row end -->
                    </div>
                </div>
            </div>
        </div>
    </div>







    <!-- Row end -->

    <!-- Additional Rows... -->

@endsection
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var options = {
            chart: {
                height: 310,
                type: "radialBar",
                toolbar: {
                    show: false,
                },
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        size: "40%",
                    },
                    dataLabels: {
                        name: {
                            fontSize: "12px",
                            fontColor: "black",
                        },
                        value: {
                            fontSize: "21px",
                        },
                        total: {
                            show: true,
                            label: "Total",
                            formatter: function (w) {
                                return "{{ $chartData['total'] }}"; // Display the total count
                            },
                        },
                    },
                    track: {
                        background: "#2b3048",
                    },
                },
            },
            series: {!! json_encode($chartData['series']) !!},
            labels: {!! json_encode($chartData['labels']) !!},
            colors: {!! json_encode($chartData['colors']) !!},
        };

        var chart = new ApexCharts(document.querySelector("#device-sessions"), options);
        chart.render();
    });


    document.addEventListener('DOMContentLoaded', function () {
        fetch('{{ route('api.income') }}?period=weekly')
            .then(response => response.json())
            .then(data => {
                if (data && data.data) {
                    const weeklySalesValue = data.data.reduce((a, b) => a + b, 0);
                    const weeklyIncomeValue = weeklySalesValue * 0.9; // Example calculation
                    const weeklyRevenueValue = weeklySalesValue * 0.85; // Example calculation

                    // Update HTML values
                    document.getElementById('weekly-sales-value').textContent = weeklySalesValue.toLocaleString();
                    document.getElementById('weekly-income-value').textContent = weeklyIncomeValue.toLocaleString();
                    document.getElementById('weekly-revenue-value').textContent = weeklyRevenueValue.toLocaleString();

                    // Assume some logic to calculate percent change
                    document.getElementById('weekly-sales-percent').textContent = calculatePercentChange(weeklySalesValue) + '%';
                    document.getElementById('weekly-income-percent').textContent = calculatePercentChange(weeklyIncomeValue) + '%';
                    document.getElementById('weekly-revenue-percent').textContent = calculatePercentChange(weeklyRevenueValue) + '%';

                    // Render charts
                    renderChart('#sparklineLine1', data.data, '#2472c9');
                    renderChart('#sparklineLine2', data.data, '#119c47');
                    renderChart('#sparklineLine3', data.data, '#ef1843');
                }
            })
            .catch(error => {
                console.error('Error fetching income data:', error);
            });
    });

    function renderChart(selector, data, color) {
        const options = {
            series: [{
                data: data
            }],
            chart: {
                type: 'area',
                height: 120,
                sparkline: {
                    enabled: true
                }
            },
            colors: [color],
            stroke: {
                curve: 'straight',
                width: 2,
            },
            fill: {
                type: "gradient",
                gradient: {
                    type: "vertical",
                    shadeIntensity: 1,
                    inverseColors: false,
                    opacityFrom: 0.3,
                    opacityTo: 0.07,
                    stops: [15, 90]
                }
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "$" + val + "k";
                    }
                }
            },
        };

        const chart = new ApexCharts(document.querySelector(selector), options);
        chart.render();
    }

    function calculatePercentChange(value) {
        // Placeholder for percent change calculation logic
        return (Math.random() * 5).toFixed(2); // Random percentage for example
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Fetch income data from the API
        fetch('{{ route('api.income.data') }}')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                // Check if data is valid
                if (!data || !data.data || !data.categories) {
                    throw new Error('Invalid data format');
                }

                // Define chart options
                var options = {
                    chart: {
                        height: 380,
                        type: "line",
                        toolbar: {
                            show: false,
                        },
                    },
                    dataLabels: {
                        enabled: false,
                    },
                    stroke: {
                        curve: "smooth",
                        width: 5,
                    },
                    series: [
                        {
                            name: "Income",
                            data: data.data,
                        },
                    ],
                    grid: {
                        borderColor: "#575e6d",
                        strokeDashArray: 5,
                        xaxis: {
                            lines: {
                                show: true,
                            },
                        },
                        yaxis: {
                            lines: {
                                show: true,
                            },
                        },
                        padding: {
                            top: 0,
                            right: 20,
                            bottom: 0,
                            left: 20,
                        },
                    },
                    xaxis: {
                        categories: data.categories,
                    },
                    yaxis: {
                        labels: {
                            show: true,
                        },
                    },
                    colors: ["#3c92b1"],
                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            colorStops: [
                                {
                                    offset: 0,
                                    color: "#f03b59",
                                    opacity: 1,
                                },
                                {
                                    offset: 20,
                                    color: "#3975f9",
                                    opacity: 1,
                                },
                                {
                                    offset: 60,
                                    color: "#0fc079",
                                    opacity: 1,
                                },
                                {
                                    offset: 100,
                                    color: "#e4bc2d",
                                    opacity: 1,
                                },
                            ],
                        },
                    },
                    markers: {
                        size: 0,
                        opacity: 0.3,
                        colors: ["#3c92b1"],
                        strokeColor: "#ffffff",
                        strokeWidth: 2,
                        hover: {
                            size: 7,
                        },
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " AFN"; // Adjust currency as needed
                            },
                        },
                    },
                };

                // Initialize and render chart
                var chart = new ApexCharts(document.querySelector("#traffic"), options);
                chart.render();
            })
            .catch(error => {
                console.error('Error fetching income data:', error);
            });
    });

</script>
