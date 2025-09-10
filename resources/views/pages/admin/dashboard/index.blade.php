@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Analitik Resident</h1>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="form-group">
                <label for="semesterFilter"><strong>Filter Semester</strong></label>
                <select class="form-control" id="termyearSelect">

                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="angkatanFilter"><strong>Filter Angkatan</strong></label>
                <select class="form-control" id="angkatanSelect">

                </select>
            </div>
        </div>
    </div>
    <hr>

    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">📊 Presentase Resident (Gender)</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="genderPieChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        <span class="mr-2"><i class="fas fa-circle text-primary"></i> Putra</span>
                        <span class="mr-2"><i class="fas fa-circle text-success"></i> Putri</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">📈 Partisipasi Kegiatan Monitoring</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-bar">
                                <canvas id="monitoringBarChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">📈 Partisipasi Kegiatan Kaderisasi</h6>
                        </div>
                        <div class="card-body">
                            <div class="chart-bar">
                                <canvas id="kaderisasiBarChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <h2 class="h4 mb-3 text-gray-800">Analisis Kegiatan Klasikal (Course)</h2>


    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">🎓 Rata-rata Nilai Akhir per Course</h6>
                </div>
                <div class="card-body">
                    <canvas id="nilaiCourseChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">📊 Detail Nilai Mahasiswa per Course</h6>
                </div>
                <div class="card-body">
                    <div id="tableKlasikal"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let genderPieChart, monitoringBarChart, kaderisasiBarChart, nilaiCourseChart, tableContainer;

        // Initialize dropdowns when document is ready
        $(document).ready(function() {
            initializeDropdowns();
            initializeCharts();
            initializeTable();
        });

        function initializeDropdowns() {
            // Initialize Term Year dropdown
            $("#termyearSelect").kendoDropDownList({
                filter: "contains",
                dataTextField: "label",
                dataValueField: "value",
                dataSource: {
                    transport: {
                        read: function(options) {
                            $.ajax({
                                url: "{{ route('master.get-thajaran-term') }}",
                                dataType: 'json',
                                type: 'GET',
                                success: function(res) {
                                    options.success(res);
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error loading term year data:', error);
                                }
                            })
                        },
                    },
                },
                dataBound: function() {
                    // Auto select first item when data is loaded
                    if (this.dataSource.data().length > 0) {
                        this.select(0);
                        setTimeout(() => {
                            this.trigger('change');
                        }, 50);
                    }
                },
                change: function() {
                    loadAngkatanDropdown();
                }
            });

            // Initialize Angkatan dropdown
            $("#angkatanSelect").kendoDropDownList({
                filter: "contains",
                dataTextField: "tahun_ajaran",
                dataValueField: "id",
                dataSource: {
                    transport: {
                        read: function(options) {
                            $.ajax({
                                url: "{{ route('master.get-angkatan') }}",
                                dataType: 'json',
                                type: 'GET',
                                success: function(res) {
                                    options.success(res);
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error loading angkatan data:', error);
                                }
                            })
                        },
                    },
                },
                dataBound: function() {
                    // Auto select first item when data is loaded
                    if (this.dataSource.data().length > 0) {
                        this.select(0);
                        setTimeout(() => {
                            this.trigger('change');
                        }, 50);
                    }
                },
                change: function() {
                    // Load all charts and table when angkatan changes
                    loadGenderChart();
                    loadMonitoringChart();
                    loadKaderisasiChart();
                    loadNilaiCourseChart();
                    loadTableKlasikal(); // Tambahan: load table
                }
            });
        }

        function loadAngkatanDropdown() {
            // Refresh angkatan dropdown when term year changes
            const angkatanDropdown = $("#angkatanSelect").data("kendoDropDownList");
            if (angkatanDropdown) {
                angkatanDropdown.dataSource.read();
            }
        }

        function loadGenderChart() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();

            if (!angkatanId) {
                return;
            }

            $.ajax({
                url: "{{ route('data.resident') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateGenderChart(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading gender chart data:', error);
                }
            });
        }

        function loadMonitoringChart() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            $.ajax({
                url: "{{ route('data.monitoring') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateMonitoringChart(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading monitoring chart data:', error);
                }
            });
        }

        function loadKaderisasiChart() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            $.ajax({
                url: "{{ route('data.kaderisasi') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateKaderisasiChart(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading kaderisasi chart data:', error);
                }
            });
        }

        function loadNilaiCourseChart() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            $.ajax({
                url: "{{ route('data.klasikal') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateNilaiCourseChart(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading nilai course chart data:', error);
                }
            });
        }

        function loadTableKlasikal() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            // Refresh table data source
            if (tableContainer) {
                tableContainer.dataSource.read();
            }
        }

        // All update functions remain the same...
        function updateGenderChart(data) {
            const ctxPie = document.getElementById('genderPieChart').getContext('2d');

            // Destroy existing chart if it exists
            if (genderPieChart) {
                genderPieChart.destroy();
            }

            genderPieChart = new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Resident Putra', 'Resident Putri'],
                    datasets: [{
                        data: [data.putra || 0, data.putri || 0],
                        backgroundColor: ['#4e73df', '#1cc88a'],
                        hoverBackgroundColor: ['#2e59d9', '#17a673'],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        displayColors: false,
                        callbacks: {
                            label: function(tooltipItem, chartData) {
                                const dataset = chartData.datasets[tooltipItem.datasetIndex];
                                const total = dataset.data.reduce((sum, value) => sum + value, 0);
                                const currentValue = dataset.data[tooltipItem.index];
                                const percentage = total > 0 ? ((currentValue / total) * 100).toFixed(1) : 0;
                                return chartData.labels[tooltipItem.index] + ': ' + currentValue + ' (' +
                                    percentage + '%)';
                            }
                        }
                    },
                    legend: {
                        display: false
                    },
                    cutoutPercentage: 80,
                },
            });
        }

        function updateMonitoringChart(data) {
            const ctxBarMonitoring = document.getElementById('monitoringBarChart').getContext('2d');

            // Destroy existing chart if it exists
            if (monitoringBarChart) {
                monitoringBarChart.destroy();
            }

            monitoringBarChart = new Chart(ctxBarMonitoring, {
                type: 'bar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: "Hadir",
                        backgroundColor: "#1cc88a",
                        data: data.hadir || [],
                    }, {
                        label: "Tidak Hadir",
                        backgroundColor: "#e74a3b",
                        data: data.tidak_hadir || [],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }],
                    },
                    tooltips: {
                        callbacks: {
                            afterLabel: function(tooltipItem, chartData) {
                                const itemIndex = tooltipItem.index;
                                const hadirData = chartData.datasets[0].data[itemIndex] || 0;
                                const tidakHadirData = chartData.datasets[1].data[itemIndex] || 0;
                                const total = hadirData + tidakHadirData;
                                const percentage = total > 0 ? ((tooltipItem.value / total) * 100).toFixed(1) :
                                    0;
                                return `Persentase: ${percentage}%`;
                            }
                        }
                    }
                },
            });
        }

        function updateKaderisasiChart(data) {
            const ctxBarKaderisasi = document.getElementById('kaderisasiBarChart').getContext('2d');

            // Destroy existing chart if it exists
            if (kaderisasiBarChart) {
                kaderisasiBarChart.destroy();
            }

            kaderisasiBarChart = new Chart(ctxBarKaderisasi, {
                type: 'bar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: "Hadir",
                        backgroundColor: "#4e73df",
                        data: data.hadir || [],
                    }, {
                        label: "Tidak Hadir",
                        backgroundColor: "#e74a3b",
                        data: data.tidak_hadir || [],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                stepSize: 1
                            }
                        }],
                    },
                    tooltips: {
                        callbacks: {
                            afterLabel: function(tooltipItem, chartData) {
                                const itemIndex = tooltipItem.index;
                                const hadirData = chartData.datasets[0].data[itemIndex] || 0;
                                const tidakHadirData = chartData.datasets[1].data[itemIndex] || 0;
                                const total = hadirData + tidakHadirData;
                                const percentage = total > 0 ? ((tooltipItem.value / total) * 100).toFixed(1) :
                                    0;
                                return `Persentase: ${percentage}%`;
                            }
                        }
                    }
                },
            });
        }

        function updateNilaiCourseChart(data) {
            const ctxNilaiCourse = document.getElementById('nilaiCourseChart').getContext('2d');

            // Destroy existing chart if it exists
            if (nilaiCourseChart) {
                nilaiCourseChart.destroy();
            }

            nilaiCourseChart = new Chart(ctxNilaiCourse, {
                type: 'bar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: "Rata-rata Nilai",
                        backgroundColor: data.colors || '#4e73df',
                        borderColor: '#4e73df',
                        data: data.nilai || [],
                        borderWidth: 1
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 0
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                max: 100,
                                stepSize: 10
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'Rata-rata Nilai'
                            }
                        }],
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, chartData) {
                                return 'Rata-rata Nilai: ' + tooltipItem.value;
                            }
                        }
                    }
                },
            });
        }

        function initializeCharts() {
            // Initialize Gender Chart
            const ctxPie = document.getElementById('genderPieChart').getContext('2d');
            genderPieChart = new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Resident Putra', 'Resident Putri'],
                    datasets: [{
                        data: [0, 0],
                        backgroundColor: ['#4e73df', '#1cc88a'],
                        hoverBackgroundColor: ['#2e59d9', '#17a673'],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        displayColors: false
                    },
                    legend: {
                        display: false
                    },
                    cutoutPercentage: 80,
                },
            });

            // Initialize Monitoring Chart
            const ctxBarMonitoring = document.getElementById('monitoringBarChart').getContext('2d');
            monitoringBarChart = new Chart(ctxBarMonitoring, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: "Hadir",
                        backgroundColor: "#1cc88a",
                        data: [],
                    }, {
                        label: "Tidak Hadir",
                        backgroundColor: "#e74a3b",
                        data: [],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }],
                    },
                },
            });

            // Initialize Kaderisasi Chart
            const ctxBarKaderisasi = document.getElementById('kaderisasiBarChart').getContext('2d');
            kaderisasiBarChart = new Chart(ctxBarKaderisasi, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: "Hadir",
                        backgroundColor: "#4e73df",
                        data: [],
                    }, {
                        label: "Tidak Hadir",
                        backgroundColor: "#e74a3b",
                        data: [],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }],
                    },
                },
            });

            // Initialize Nilai Course Chart
            const ctxNilaiCourse = document.getElementById('nilaiCourseChart').getContext('2d');
            nilaiCourseChart = new Chart(ctxNilaiCourse, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: "Rata-rata Nilai",
                        backgroundColor: '#4e73df',
                        data: [],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                max: 100
                            }
                        }],
                    },
                },
            });
        }

        function initializeTable() {
            tableContainer = $("#tableKlasikal").kendoGrid({
                dataSource: {
                    transport: {
                        read: function(options) {
                            const angkatanId = $("#angkatanSelect").data("kendoDropDownList")?.value();
                            const termyear = $("#termyearSelect").data("kendoDropDownList")?.value();

                            if (!angkatanId || !termyear) {
                                options.success({
                                    data: [],
                                    recordsTotal: 0
                                });
                                return;
                            }

                            $.ajax({
                                url: "{{ route('data.klasikal.table') }}",
                                type: 'GET',
                                data: {
                                    angkatan_id: angkatanId,
                                    termyear: termyear
                                },
                                dataType: 'json',
                                success: function(response) {
                                    options.success(response);
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error loading table data:', error);
                                    options.error(xhr, status, error);
                                }
                            });
                        }
                    },
                    schema: {
                        data: "data",
                        total: "recordsTotal"
                    },
                    pageSize: 20
                },
                height: 500,
                scrollable: true,
                sortable: true,
                filterable: true,
                pageable: {
                    refresh: true,
                    pageSizes: true,
                    buttonCount: 5
                },
                columns: [{
                        field: "no",
                        title: "No",
                        width: "60px",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "course_name",
                        title: "Mata Kuliah",
                        width: "200px"
                    },
                    {
                        field: "kelas",
                        title: "Kelas",
                        width: "80px",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "jenis_kelas",
                        title: "Jenis",
                        width: "100px",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "nim",
                        title: "NIM",
                        width: "120px",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "nama_mahasiswa",
                        title: "Nama Mahasiswa",
                        width: "200px"
                    },
                    {
                        field: "nilai_akhir",
                        title: "Nilai Akhir",
                        width: "100px",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            const nilai = dataItem.nilai_akhir;
                            let className = '';
                            if (nilai >= 85) className = 'text-success font-weight-bold';
                            else if (nilai >= 70) className = 'text-primary';
                            else if (nilai >= 60) className = 'text-warning';
                            else className = 'text-danger font-weight-bold';

                            return `<span class="${className}">${nilai}</span>`;
                        }
                    },
                    {
                        field: "presensi",
                        title: "Presensi",
                        width: "120px",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            const presensi = dataItem.presensi;
                            const percentage = parseInt(presensi.match(/\d+/)[0]);
                            let className = '';
                            if (percentage >= 80) className = 'text-success';
                            else if (percentage >= 60) className = 'text-warning';
                            else className = 'text-danger';

                            return `<span class="${className}">${presensi}</span>`;
                        }
                    }
                ]
            }).data("kendoGrid");
        }
    </script>
@endpush
