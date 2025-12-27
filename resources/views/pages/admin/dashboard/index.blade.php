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

    <!-- Data Umum (Combined Card) -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">📊 Data Umum</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Chart Resident -->
                        <div class="col-md-4">
                            <h6 class="text-center font-weight-bold text-primary mb-3">Jumlah Resident</h6>
                            <small class="d-block text-center text-muted mb-2">(Role: Resident)</small>
                            <div class="position-relative" style="height: 250px;">
                                <canvas id="genderPieChart"></canvas>
                                <div class="position-absolute" style="top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                                    <div id="residentCenterText">
                                        <h4 class="mb-0 font-weight-bold" id="residentTotal">0</h4>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 text-center small">
                                <div><i class="fas fa-circle" style="color: #1cc88a;"></i> Putra: <strong id="residentPutraInfo">0 (0%)</strong></div>
                                <div><i class="fas fa-circle" style="color: #f6c23e;"></i> Putri: <strong id="residentPutriInfo">0 (0%)</strong></div>
                            </div>
                        </div>

                        <!-- Chart Senior -->
                        <div class="col-md-4">
                            <h6 class="text-center font-weight-bold text-success mb-3">Asisten Musyrifah</h6>
                            <small class="d-block text-center text-muted mb-2">(Role: Senior)</small>
                            <div class="position-relative" style="height: 250px;">
                                <canvas id="seniorPieChart"></canvas>
                                <div class="position-absolute" style="top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                                    <div id="seniorCenterText">
                                        <h4 class="mb-0 font-weight-bold" id="seniorTotal">0</h4>
                                        <small class="text-muted">Total</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 text-center small">
                                <div><i class="fas fa-circle" style="color: #1cc88a;"></i> Putra: <strong id="seniorPutraInfo">0 (0%)</strong></div>
                                <div><i class="fas fa-circle" style="color: #f6c23e;"></i> Putri: <strong id="seniorPutriInfo">0 (0%)</strong></div>
                            </div>
                        </div>

                        <!-- Rasio Pembinaan -->
                        <div class="col-md-4">
                            <h6 class="text-center font-weight-bold text-info mb-4">Rasio Pembinaan</h6>
                            <div class="d-flex flex-column justify-content-center align-items-center" style="height: 250px;">
                                <!-- Putra Section -->
                                <div class="text-center w-100 mb-3">
                                    <h5 class="font-weight-bold" style="color: #1cc88a;">Putra</h5>
                                    <h1 class="display-4 font-weight-bold" style="color: #1cc88a;">1:14</h1>
                                </div>
                                
                                <hr class="w-75 my-2">
                                
                                <!-- Putri Section -->
                                <div class="text-center w-100 mt-3">
                                    <h5 class="font-weight-bold" style="color: #f6c23e;">Putri</h5>
                                    <h1 class="display-4 font-weight-bold" style="color: #f6c23e;">1:14</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Partisipasi Kegiatan -->
    <div class="row">
        <div class="col-lg-6 mb-4">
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

        <div class="col-lg-6 mb-4">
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

    <hr>
    <h2 class="h4 mb-3 text-gray-800">Analisis Kegiatan Klasikal (Course)</h2>

    <!-- Data Residen per Fakultas -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">🏛️ Data Residen per Fakultas</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm" id="fakultasTable">
                            <thead class="thead-light">
                                <tr>
                                    <th rowspan="2" class="text-center align-middle" style="background-color: #f8f9fc;">NO</th>
                                    <th rowspan="2" class="text-center align-middle" style="background-color: #f8f9fc;">FAKULTAS</th>
                                    <th colspan="3" class="text-center" style="background-color: #e3f2fd;">PUTRA</th>
                                    <th colspan="3" class="text-center" style="background-color: #fce4ec;">PUTRI</th>
                                    <th colspan="3" class="text-center" style="background-color: #f1f8e9;">SELURUH RESIDEN</th>
                                </tr>
                                <tr>
                                    <th class="text-center" style="background-color: #e3f2fd;">Masuk</th>
                                    <th class="text-center" style="background-color: #e3f2fd;">Keluar</th>
                                    <th class="text-center" style="background-color: #e3f2fd;">Lulus</th>
                                    <th class="text-center" style="background-color: #fce4ec;">Masuk</th>
                                    <th class="text-center" style="background-color: #fce4ec;">Keluar</th>
                                    <th class="text-center" style="background-color: #fce4ec;">Lulus</th>
                                    <th class="text-center" style="background-color: #f1f8e9;">Masuk</th>
                                    <th class="text-center" style="background-color: #f1f8e9;">Keluar</th>
                                    <th class="text-center" style="background-color: #f1f8e9;">Lulus</th>
                                </tr>
                            </thead>
                            <tbody id="fakultasTableBody">
                                <tr>
                                    <td colspan="11" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

        <!-- Analisis Kegiatan Taklim -->
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-info text-white">
                    <h6 class="m-0 font-weight-bold">📚 ANALISIS KEGIATAN TAKLIM</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Rerata Kehadiran per Mata Kuliah -->
                        <div class="col-lg-6 mb-4">
                            <h6 class="text-center font-weight-bold mb-3">RERATA KEHADIRAN PER MATA KULIAH</h6>
                            <div style="height: 350px;">
                                <canvas id="analisisKehadiranChart"></canvas>
                            </div>
                            <div class="mt-3 text-center small">
                                <div class="d-inline-block mr-3">
                                    <span class="badge badge-primary" style="width: 20px; height: 10px;"></span>
                                    <strong>HADIR</strong>
                                </div>
                                <div class="d-inline-block">
                                    <span class="badge badge-light" style="width: 20px; height: 10px; border: 1px solid #ccc;"></span>
                                    <strong>TIDAK HADIR</strong>
                                </div>
                            </div>
                            <div class="mt-2 text-right small text-muted">
                                <div>% DARI:</div>
                                <div>RATA2 HADIR & TIDAK HADIR</div>
                                <div class="mt-1">
                                    <strong>H:</strong> JUMLAH HADIR<br>
                                    <strong>TH:</strong> JUMLAH TIDAK HADIR<br>
                                    <strong>P:</strong> JUMLAH PERTEMUAN
                                </div>
                            </div>
                        </div>

                        <!-- Rerata Nilai per Mata Kuliah -->
                        <div class="col-lg-6 mb-4">
                            <h6 class="text-center font-weight-bold mb-3">RERATA NILAI PER MATA KULIAH</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="tableAnalisisNilai">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="text-center">MATA KULIAH</th>
                                            <th class="text-center">RATA-RATA</th>
                                            <th class="text-center">MAHASISWA</th>
                                        </tr>
                                    </thead>
                                    <tbody id="analisisNilaiBody">
                                        <tr>
                                            <td colspan="3" class="text-center">
                                                <i class="fas fa-spinner fa-spin"></i> Loading...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Capaian Mentoring -->
        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold">📖 CAPAIAN MENTORING</h6>
                </div>
                <div class="card-body">
                    <div class="row" id="mentoringChartsContainer">
                        <div class="col-md-12 text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">📊 DETAIL NILAI DAN KEHADIRAN PER MAHASISWA</h6>
                </div>
                <div class="card-body">
                    <div id="tableKlasikal"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Kehadiran -->
    <div class="modal fade" id="modalDetailKehadiran" tabindex="-1" role="dialog" aria-labelledby="modalDetailKehadiranLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold" id="modalDetailKehadiranLabel">
                        📋 DETAIL KEHADIRAN INDIVIDUAL MAHASISWA
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Loading State -->
                    <div id="modalLoading" class="text-center py-5">
                        <div class="spinner-border text-success" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Memuat data...</p>
                    </div>

                    <!-- Content -->
                    <div id="modalContent" style="display: none;">
                        <!-- Info Mahasiswa -->
                        <div class="card mb-3">
                            <div class="card-body bg-light">
                                <div class="row small">
                                    <div class="col-md-12">
                                        <strong>NAMA:</strong> <span id="detailNama" class="text-primary"></span> | 
                                        <strong>NIU:</strong> <span id="detailNiu"></span> | 
                                        <strong>GENDER:</strong> <span id="detailGender"></span> | 
                                        <strong>KELAS:</strong> <span id="detailKelas"></span> | 
                                        <strong>USROH:</strong> <span id="detailUsroh"></span> | 
                                        <strong>NILAI AKHIR:</strong> <span id="detailNilai" class="badge badge-success"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Kehadiran -->
                        <div class="alert alert-info">
                            <strong>TOTAL KEHADIRAN:</strong> <span id="detailTotalKehadiran"></span> 
                            (<span id="detailPersentase"></span>%) | 
                            (<span class="text-success">✓: HADIR</span> | <span class="text-danger">✗: TIDAK HADIR</span>)
                        </div>

                        <!-- Tabel Kehadiran Per Pertemuan -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="text-center" width="10%">NO</th>
                                        <th class="text-center" width="60%">PERTEMUAN</th>
                                        <th class="text-center" width="30%">KEHADIRAN</th>
                                    </tr>
                                </thead>
                                <tbody id="detailKehadiranBody">
                                    <!-- Data will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Error State -->
                    <div id="modalError" style="display: none;">
                        <div class="alert alert-danger">
                            <strong>Error:</strong> <span id="errorMessage"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let genderPieChart, seniorPieChart, monitoringBarChart, kaderisasiBarChart, nilaiCourseChart, tableContainer;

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
                    loadFakultasTable(); // Tambahan: load tabel fakultas
                    loadAnalisisKehadiran(); // Load analisis kehadiran
                    loadAnalisisNilai(); // Load analisis nilai
                    loadCapaianMentoring(); // Load capaian mentoring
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

        function loadAnalisisKehadiran() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            $.ajax({
                url: "{{ route('data.analisis.kehadiran') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateAnalisisKehadiranChart(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading analisis kehadiran data:', error);
                }
            });
        }

        function loadAnalisisNilai() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            $.ajax({
                url: "{{ route('data.analisis.nilai') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateAnalisisNilaiTable(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading analisis nilai data:', error);
                }
            });
        }

        function loadCapaianMentoring() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList").value();
            const termyear = $("#termyearSelect").data("kendoDropDownList").value();

            if (!angkatanId || !termyear) {
                return;
            }

            $.ajax({
                url: "{{ route('data.capaian.mentoring') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateCapaianMentoring(response.data);
                    } else {
                        console.error('Error: ', response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading capaian mentoring data:', error);
                }
            });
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
                        backgroundColor: ['#1cc88a', '#f6c23e'],
                        hoverBackgroundColor: ['#17a673', '#dda20a'],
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

            // Update Senior Chart based on 1:14 ratio
            updateSeniorChart(data);
        }

        function updateSeniorChart(residentData) {
            const residentPutra = residentData.putra || 0;
            const residentPutri = residentData.putri || 0;
            const seniorPutra = Math.ceil(residentPutra / 14);
            const seniorPutri = Math.ceil(residentPutri / 14);
            const totalResident = residentPutra + residentPutri;
            const totalSenior = seniorPutra + seniorPutri;

            // Calculate percentages
            const percentPutraResident = totalResident > 0 ? ((residentPutra / totalResident) * 100).toFixed(1) : 0;
            const percentPutriResident = totalResident > 0 ? ((residentPutri / totalResident) * 100).toFixed(1) : 0;
            const percentPutraSenior = totalSenior > 0 ? ((seniorPutra / totalSenior) * 100).toFixed(1) : 0;
            const percentPutriSenior = totalSenior > 0 ? ((seniorPutri / totalSenior) * 100).toFixed(1) : 0;

            // Update Resident Info
            $('#residentTotal').text(totalResident);
            $('#residentPutraInfo').text(residentPutra + ' (' + percentPutraResident + '%)');
            $('#residentPutriInfo').text(residentPutri + ' (' + percentPutriResident + '%)');

            // Update Senior Info
            $('#seniorTotal').text(totalSenior);
            $('#seniorPutraInfo').text(seniorPutra + ' (' + percentPutraSenior + '%)');
            $('#seniorPutriInfo').text(seniorPutri + ' (' + percentPutriSenior + '%)');

            // Keep ratio fixed at 1:14
            $('#ratioPutra').text('1:14');
            $('#ratioPutri').text('1:14');

            const ctxSenior = document.getElementById('seniorPieChart').getContext('2d');

            // Destroy existing chart if it exists
            if (seniorPieChart) {
                seniorPieChart.destroy();
            }

            seniorPieChart = new Chart(ctxSenior, {
                type: 'doughnut',
                data: {
                    labels: ['Senior Putra', 'Senior Putri'],
                    datasets: [{
                        data: [seniorPutra, seniorPutri],
                        backgroundColor: ['#1cc88a', '#f6c23e'],
                        hoverBackgroundColor: ['#17a673', '#dda20a'],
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

        function updateAnalisisKehadiranChart(data) {
            const ctx = document.getElementById('analisisKehadiranChart').getContext('2d');

            // Destroy existing chart if it exists
            if (window.analisisKehadiranChart) {
                window.analisisKehadiranChart.destroy();
            }

            window.analisisKehadiranChart = new Chart(ctx, {
                type: 'horizontalBar',
                data: {
                    labels: data.labels || [],
                    datasets: [{
                        label: "Hadir",
                        backgroundColor: "#4e73df",
                        data: data.hadir || [],
                    }, {
                        label: "Tidak Hadir",
                        backgroundColor: "#e0e0e0",
                        data: data.tidak_hadir || [],
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        xAxes: [{
                            stacked: true,
                            ticks: {
                                beginAtZero: true,
                                max: 100,
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }],
                        yAxes: [{
                            stacked: true
                        }],
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, chartData) {
                                const datasetLabel = chartData.datasets[tooltipItem.datasetIndex].label;
                                const value = tooltipItem.xLabel;
                                return datasetLabel + ': ' + value.toFixed(2) + '%';
                            }
                        }
                    }
                },
            });
        }

        function updateAnalisisNilaiTable(data) {
            const tbody = $('#analisisNilaiBody');
            tbody.empty();

            if (data && data.length > 0) {
                data.forEach(function(item) {
                    const row = `
                        <tr>
                            <td>${item.course_name}</td>
                            <td class="text-center"><strong>${item.rata_rata_nilai}</strong></td>
                            <td class="text-center">${item.jumlah_mahasiswa}</td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            } else {
                tbody.html(`
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            <i class="fas fa-info-circle"></i> Tidak ada data
                        </td>
                    </tr>
                `);
            }
        }

        function updateCapaianMentoring(data) {
            const container = $('#mentoringChartsContainer');
            container.empty();

            if (data && data.length > 0) {
                // Membuat kolom untuk setiap mentoring
                const colClass = data.length === 3 ? 'col-md-4' : (data.length === 2 ? 'col-md-6' : 'col-md-12');
                
                data.forEach(function(item, index) {
                    const chartId = 'mentoringChart' + index;
                    const chartHtml = `
                        <div class="${colClass} mb-4">
                            <h6 class="text-center font-weight-bold mb-3 text-uppercase">${item.nama}</h6>
                            <div style="height: 300px; position: relative;">
                                <canvas id="${chartId}"></canvas>
                            </div>
                            <div class="mt-3 text-center small">
                                <div class="d-inline-block mr-3">
                                    <i class="fas fa-square" style="color: #1cc88a;"></i>
                                    <strong>${item.tercapai}%</strong>
                                </div>
                                <div class="d-inline-block">
                                    <i class="fas fa-square" style="color: #f6c23e;"></i>
                                    <strong>${item.belum}%</strong>
                                </div>
                            </div>
                            <div class="mt-2 text-center small">
                                <div><span class="badge badge-success">${item.label_tercapai}</span></div>
                                <div class="mt-1"><span class="badge badge-warning">${item.label_belum}</span></div>
                            </div>
                        </div>
                    `;
                    container.append(chartHtml);

                    // Create pie chart
                    setTimeout(function() {
                        const ctx = document.getElementById(chartId);
                        if (ctx) {
                            new Chart(ctx.getContext('2d'), {
                                type: 'pie',
                                data: {
                                    labels: ['Tercapai', 'Belum'],
                                    datasets: [{
                                        data: [item.tercapai, item.belum],
                                        backgroundColor: ['#1cc88a', '#f6c23e'],
                                        hoverBackgroundColor: ['#17a673', '#dda20a'],
                                        borderWidth: 2,
                                        borderColor: '#fff'
                                    }]
                                },
                                options: {
                                    maintainAspectRatio: false,
                                    responsive: true,
                                    legend: {
                                        display: false
                                    },
                                    tooltips: {
                                        callbacks: {
                                            label: function(tooltipItem, chartData) {
                                                const label = chartData.labels[tooltipItem.index];
                                                const value = chartData.datasets[0].data[tooltipItem.index];
                                                return label + ': ' + value + '%';
                                            }
                                        }
                                    },
                                    plugins: {
                                        datalabels: {
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 16
                                            },
                                            formatter: function(value, context) {
                                                return value + '%';
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    }, 100);
                });
            } else {
                container.html(`
                    <div class="col-md-12 text-center text-muted">
                        <i class="fas fa-info-circle"></i> Tidak ada data mentoring
                    </div>
                `);
            }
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
                        backgroundColor: ['#1cc88a', '#f6c23e'],
                        hoverBackgroundColor: ['#17a673', '#dda20a'],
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

            // Initialize Senior Chart
            const ctxSenior = document.getElementById('seniorPieChart').getContext('2d');
            seniorPieChart = new Chart(ctxSenior, {
                type: 'doughnut',
                data: {
                    labels: ['Senior Putra', 'Senior Putri'],
                    datasets: [{
                        data: [0, 0],
                        backgroundColor: ['#1cc88a', '#f6c23e'],
                        hoverBackgroundColor: ['#17a673', '#dda20a'],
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
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "course_name",
                        title: "MATA KULIAH",
                        width: "180px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        }
                    },
                    {
                        field: "kelas",
                        title: "KELAS",
                        width: "80px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "gender",
                        title: "GENDER",
                        width: "90px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            return dataItem.gender === 'M' ? 'Putra' : 'Putri';
                        }
                    },
                    {
                        field: "nim",
                        title: "NIU",
                        width: "120px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "nama_mahasiswa",
                        title: "NAMA RESIDENT",
                        width: "200px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        }
                    },
                    {
                        field: "usroh",
                        title: "USROH",
                        width: "120px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            return dataItem.usroh || '-';
                        }
                    },
                    {
                        field: "nilai_akhir",
                        title: "NILAI AKHIR",
                        width: "100px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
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
                        field: "total_hadir",
                        title: "TOTAL HADIR",
                        width: "100px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            return `${dataItem.total_hadir}/${dataItem.total_pertemuan}`;
                        }
                    },
                    {
                        field: "presensi",
                        title: "PRESENSI",
                        width: "100px",
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            const presensi = dataItem.presensi;
                            const percentage = parseInt(presensi.match(/\d+/)[0]);
                            let className = '';
                            if (percentage >= 80) className = 'badge badge-success';
                            else if (percentage >= 60) className = 'badge badge-warning';
                            else className = 'badge badge-danger';

                            return `<span class="${className}">${presensi}</span>`;
                        }
                    },
                    {
                        title: "DETAIL",
                        width: "100px",
                        filterable: false,
                        sortable: false,
                        headerAttributes: {
                            style: "text-align: center; font-weight: bold;"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            return `<button class="btn btn-sm btn-outline-primary btn-detail" 
                                        data-nim="${dataItem.nim}" 
                                        data-course="${dataItem.course_name}" 
                                        title="Lihat Detail">
                                        <i class="fas fa-file-alt"></i> DETAIL
                                    </button>`;
                        }
                    }
                ]
            }).data("kendoGrid");

            // Add event handler for detail button
            $("#tableKlasikal").on("click", ".btn-detail", function() {
                const nim = $(this).data("nim");
                const course = $(this).data("course");
                showDetailKehadiran(nim, course);
            });
        }

        // Function to show detail kehadiran modal
        function showDetailKehadiran(nim, course) {
            // Reset modal state
            $("#modalLoading").show();
            $("#modalContent").hide();
            $("#modalError").hide();

            // Show modal
            $("#modalDetailKehadiran").modal('show');

            const angkatanId = $("#angkatanSelect").data("kendoDropDownList")?.value();
            const termyear = $("#termyearSelect").data("kendoDropDownList")?.value();

            if (!angkatanId || !termyear) {
                showModalError("Silakan pilih Angkatan dan Tahun Ajaran terlebih dahulu");
                return;
            }

            // AJAX call to get detail
            $.ajax({
                url: "{{ route('data.detail.kehadiran') }}",
                type: "GET",
                data: {
                    nim: nim,
                    course_name: course,
                    angkatan_id: angkatanId,
                    termyear: termyear
                },
                success: function(response) {
                    if (response.success) {
                        populateModalData(response.data);
                    } else {
                        showModalError(response.message || "Gagal memuat data");
                    }
                },
                error: function(xhr) {
                    const errorMsg = xhr.responseJSON?.message || "Terjadi kesalahan saat memuat data";
                    showModalError(errorMsg);
                }
            });
        }

        // Function to populate modal with data
        function populateModalData(data) {
            const mhs = data.mahasiswa;
            const kehadiran = data.kehadiran;

            // Populate info mahasiswa
            $("#detailNama").text(mhs.nama_mahasiswa || '-');
            $("#detailNiu").text(mhs.nim || '-');
            $("#detailGender").text(mhs.gender || '-');
            $("#detailKelas").text(mhs.kelas || '-');
            $("#detailUsroh").text(mhs.usroh || '-');
            $("#detailNilai").text(mhs.nilai_akhir || '-');

            // Populate summary
            $("#detailTotalKehadiran").text(`${data.total_hadir}/${mhs.total_pertemuan}`);
            $("#detailPersentase").text(data.persentase);

            // Populate table
            let tableHtml = '';
            if (kehadiran && kehadiran.length > 0) {
                kehadiran.forEach((item, index) => {
                    const statusHtml = item.is_hadir == 1 
                        ? '<span class="text-success font-weight-bold" style="font-size: 18px;">✓</span> <small class="text-success">HADIR</small>'
                        : '<span class="text-danger font-weight-bold" style="font-size: 18px;">✗</span> <small class="text-danger">TIDAK HADIR</small>';
                    
                    const tanggal = item.tanggal ? new Date(item.tanggal).toLocaleDateString('id-ID') : '-';
                    const pertemuanText = item.pertemuan_ke || `Pertemuan ${index + 1}`;
                    
                    tableHtml += `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td>${pertemuanText} <small class="text-muted">(${tanggal})</small></td>
                            <td class="text-center">${statusHtml}</td>
                        </tr>
                    `;
                });
            } else {
                tableHtml = '<tr><td colspan="3" class="text-center text-muted">Tidak ada data kehadiran</td></tr>';
            }
            
            $("#detailKehadiranBody").html(tableHtml);

            // Show content
            $("#modalLoading").hide();
            $("#modalContent").show();
        }

        // Function to show error in modal
        function showModalError(message) {
            $("#errorMessage").text(message);
            $("#modalLoading").hide();
            $("#modalContent").hide();
            $("#modalError").show();
        }

        // Function to load fakultas table
        function loadFakultasTable() {
            const angkatanId = $("#angkatanSelect").data("kendoDropDownList")?.value();

            if (!angkatanId) {
                $('#fakultasTableBody').html('<tr><td colspan="11" class="text-center">Silakan pilih angkatan</td></tr>');
                return;
            }

            // Show loading
            $('#fakultasTableBody').html('<tr><td colspan="11" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>');

            $.ajax({
                url: "{{ route('data.fakultas') }}",
                type: 'GET',
                data: {
                    angkatan_id: angkatanId
                },
                dataType: 'json',
                success: function(response) {
                    console.log('Fakultas response:', response);
                    if (response.success && response.data && response.data.length > 0) {
                        renderFakultasTable(response.data);
                    } else {
                        $('#fakultasTableBody').html('<tr><td colspan="11" class="text-center">Tidak ada data</td></tr>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error loading fakultas data:', error);
                    console.error('Response:', xhr.responseText);
                    const errorMsg = xhr.responseJSON?.message || error || 'Unknown error';
                    $('#fakultasTableBody').html('<tr><td colspan="11" class="text-center text-danger">Error: ' + errorMsg + '</td></tr>');
                }
            });
        }

        function renderFakultasTable(data) {
            let html = '';
            let no = 1;

            data.forEach(function(row) {
                const isTotal = row.fakultas === 'TOTAL';
                const rowClass = isTotal ? 'font-weight-bold bg-light' : '';
                const totalPutra = row.putra_masuk + row.putra_keluar + row.putra_lulus;
                const totalPutri = row.putri_masuk + row.putri_keluar + row.putri_lulus;
                const totalAll = totalPutra + totalPutri;

                // Style untuk kolom Lulus (hijau)
                const lulusStyle = 'background-color: #d4edda;';

                html += '<tr class="' + rowClass + '">';
                html += '<td class="text-center">' + (isTotal ? '' : no++) + '</td>';
                html += '<td>' + row.fakultas + '</td>';
                
                // Putra columns
                html += '<td class="text-center">' + row.putra_masuk + '</td>';
                html += '<td class="text-center">' + row.putra_keluar + '</td>';
                html += '<td class="text-center" style="' + lulusStyle + '">' + row.putra_lulus + '</td>';
                
                // Putri columns
                html += '<td class="text-center">' + row.putri_masuk + '</td>';
                html += '<td class="text-center">' + row.putri_keluar + '</td>';
                html += '<td class="text-center" style="' + lulusStyle + '">' + row.putri_lulus + '</td>';
                
                // Total columns
                html += '<td class="text-center">' + (row.putra_masuk + row.putri_masuk) + '</td>';
                html += '<td class="text-center">' + (row.putra_keluar + row.putri_keluar) + '</td>';
                html += '<td class="text-center" style="' + lulusStyle + '">' + (row.putra_lulus + row.putri_lulus) + '</td>';
                
                html += '</tr>';
            });

            $('#fakultasTableBody').html(html);
        }
    </script>
@endpush
