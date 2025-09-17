@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users mr-2"></i>User - Mentoring
        </h1>
        <button type="button" class="btn btn-secondary" onclick="window.history.back()">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </button>
    </div>

    {{-- Keterangan Program, Angkatan, dan Semester --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Informasi Program</h5>
        </div>
        <div class="card-body" style="font-size: 1.1rem;">
            <div class="row mb-2">
                <div class="col-md-3">
                    <strong>Nama Program</strong>
                </div>
                <div class="col-md-9">
                    : {{ $mentoring_offered_detail->Nama ?? 'Data Program Tidak Tersedia' }}
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3">
                    <strong>Angkatan</strong>
                </div>
                <div class="col-md-9">
                    : {{ $mentoring_offered->tahun_ajaran ?? 'Data Angkatan Tidak Tersedia' }}
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3">
                    <strong>Semester</strong>
                </div>
                <div class="col-md-9">
                    :
                    {{ $mentoring_offered->Thajaran_Id . '/' . $mentoring_offered->Name ?? 'Data Semester Tidak Tersedia' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>Tanggal Pelaksanaan</strong>
                </div>
                <div class="col-md-9">
                    :
                    {{ $mentoring_offered_detail->Tanggal ? \Carbon\Carbon::parse($mentoring_offered_detail->Tanggal)->format('d F Y') : 'Belum ditentukan' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3">
                    <strong>Materi</strong>
                </div>
                <div class="col-md-9">
                    <div class="border rounded p-3 bg-light" style="min-height: 80px;">
                        {{ $mentoring_offered_detail->Materi ?? 'Materi belum tersedia' }}
                    </div>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-3">
                    <strong>Narasi</strong>
                </div>
                <div class="col-md-9">
                    <div class="border rounded p-3 bg-light" style="min-height: 100px;">
                        {{ $mentoring_offered_detail->Narasi ?? 'Narasi belum tersedia' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Usroh Selector --}}
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-search mr-2"></i>Pilih Usroh</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <label for="usrohSelect"><strong>Pilih Usroh</strong></label>
                </div>
                <div class="col-md-4">
                    <select id="usrohSelect" class="form-control"></select>
                </div>
                <div class="col-md-5">
                    <div id="loadingUsroh" class="d-none">
                        <i class="fas fa-spinner fa-spin mr-2"></i>Loading data usroh...
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Resident --}}
    <div class="card">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-table mr-2"></i>Data Peserta</h5>
            <div id="gridInfo" class="text-sm"></div>
        </div>
        <div class="card-body">
            <div id="loadingGrid" class="text-center py-4 d-none">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-2">Loading data peserta...</p>
            </div>
            <div id="gridResident"></div>

            <div class="mt-3 d-flex justify-content-between">
                <div>
                    <button id="btnSelectAll" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-check-square mr-1"></i>Pilih Semua
                    </button>
                    <button id="btnDeselectAll" class="btn btn-outline-secondary btn-sm ml-2">
                        <i class="far fa-square mr-1"></i>Hapus Semua
                    </button>
                </div>
                <button id="btnSave" class="btn btn-primary" disabled>
                    <i class="fas fa-save mr-1"></i>Save Kehadiran
                </button>
            </div>
        </div>
    </div>


    {{-- Loading Overlay --}}
    <div id="loadingOverlay" class="d-none"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="bg-white p-4 rounded text-center">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-2 mb-0">Menyimpan data...</p>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: 1px solid #e3e6f0;
        }

        .k-grid .k-checkbox {
            margin: 0;
        }

        .grid-checkbox-cell {
            text-align: center;
            vertical-align: middle;
        }

        .attendance-summary {
            font-size: 0.875rem;
            font-weight: 500;
        }

        .btn-sm {
            font-size: 0.875rem;
        }
    </style>
@endpush

@push('js')
    <script>
        $(document).ready(function() {
            var Angkatan_Id = "{{ $mentoring_offered->Angkatan_Id }}";
            var Gender = "{{ $mentoring_offered->Gender }}";
            var pembinaan_offered_detail_id = "{{ $pembinaan_offered_detail_id }}";
            var currentGrid = null;

            // Inisialisasi dropdown usroh
            initializeUsrohDropdown();

            // Event handlers
            setupEventHandlers();

            function initializeUsrohDropdown() {
                $("#loadingUsroh").removeClass("d-none");

                $("#usrohSelect").kendoDropDownList({
                    filter: "contains",
                    dataTextField: "usroh",
                    dataValueField: "id",
                    optionLabel: "--- Pilih Usroh ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.usroh') }}",
                                    dataType: 'json',
                                    data: {
                                        Angkatan_Id: Angkatan_Id,
                                        Gender: Gender
                                    },
                                    success: function(res) {
                                        $("#loadingUsroh").addClass("d-none");
                                        options.success(res);
                                    },
                                    error: function(xhr, status, error) {
                                        $("#loadingUsroh").addClass("d-none");
                                        showAlert("Error loading usroh data: " + error,
                                            "danger");
                                        options.error(xhr, status, error);
                                    }
                                });
                            }
                        }
                    },
                    change: function(e) {
                        var usrohId = this.value();
                        if (usrohId) {
                            loadResident(usrohId);
                            $("#btnSave").prop("disabled", false);
                        } else {
                            $("#gridResident").empty();
                            $("#btnSave").prop("disabled", true);
                            $("#gridInfo").text("");
                        }
                    }
                });
            }

            function loadResident(usrohId) {
                $("#loadingGrid").removeClass("d-none");
                $("#gridResident").empty();

                // Destroy existing grid if exists
                if (currentGrid) {
                    currentGrid.destroy();
                    currentGrid = null;
                }

                currentGrid = $("#gridResident").kendoGrid({
                    dataSource: {
                        transport: {
                            read: {
                                url: "{{ route('program.mentoring.getDataUserMentoring') }}",
                                dataType: "json",
                                data: {
                                    usroh_id: usrohId,
                                    pembinaan_offered_detail_id: pembinaan_offered_detail_id
                                }
                            }
                        },
                        schema: {
                            data: "data",
                            total: "recordsTotal",
                            model: {
                                id: "nim",
                                fields: {
                                    nim: {
                                        type: "string"
                                    },
                                    nama: {
                                        type: "string"
                                    },
                                    hadir: {
                                        type: "boolean",
                                        defaultValue: false
                                    },
                                    tanggal: {
                                        type: "datetime",
                                        defaultValue: ""
                                    },
                                    catatan: {
                                        type: "string",
                                        defaultValue: ""
                                    }
                                },
                            },
                            parse: function(response) {
                                if (response.data) {
                                    response.data.forEach(function(item) {
                                        item.hadir = item.hadir === "1" || item.hadir ===
                                            1 || item.hadir === true;
                                    });
                                }
                                return response;
                            }
                        },
                        requestEnd: function(e) {
                            $("#loadingGrid").addClass("d-none");
                            if (e.type === "read") {
                                updateGridInfo();
                            }
                        },
                        error: function(e) {
                            $("#loadingGrid").addClass("d-none");
                            showAlert("Error loading resident data", "danger");
                        }
                    },
                    pageable: false,
                    editable: true,
                    sortable: true,
                    columns: [{
                            field: "nim",
                            title: "NIM",
                            width: "120px",
                            sortable: true
                        },
                        {
                            field: "nama",
                            title: "Nama",
                            width: "200px",
                            sortable: true
                        },
                        {
                            field: "hadir",
                            title: "Selesai",
                            width: "80px",
                            template: function(dataItem) {
                                console.log(dataItem.hadir);
                                var isChecked = dataItem.hadir === true;
                                return '<div class="grid-checkbox-cell">' +
                                    '<input type="checkbox" class="chkHadir k-checkbox" ' +
                                    'data-nim="' + dataItem.nim + '" ' +
                                    (isChecked ? 'checked' : '') + ' />' +
                                    '</div>';
                            },
                            sortable: false
                        },
                        {
                            field: "tanggal",
                            title: "Tanggal",
                            width: "200px",
                            editor: dateTimeBoxEditor,
                            template: function(dataItem) {
                                if (dataItem.tanggal) {
                                    var date = new Date(dataItem.tanggal);
                                    return date.toLocaleDateString('id-ID', {
                                        year: 'numeric',
                                        month: '2-digit',
                                        day: '2-digit',
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    });
                                }
                                return "";
                            },
                            sortable: false
                        }, {
                            field: "catatan",
                            title: "Catatan",
                            width: "250px",
                            editor: textBoxEditor,
                            sortable: false
                        }
                    ],
                    dataBound: function() {
                        bindCheckboxEvents();
                        updateGridInfo();
                    }
                }).data("kendoGrid");
            }

            function bindCheckboxEvents() {
                // Bind langsung ke document untuk memastikan event tetap jalan
                $(document).off("change", "#gridResident .chkHadir").on("change", "#gridResident .chkHadir",
                    function() {
                        var $checkbox = $(this);
                        var nim = $checkbox.data("nim");
                        var isChecked = $checkbox.is(":checked");

                        // Update data di grid
                        var grid = $("#gridResident").data("kendoGrid");
                        if (grid) {
                            var data = grid.dataSource.data();
                            for (var i = 0; i < data.length; i++) {
                                if (data[i].nim == nim) {
                                    data[i].set("hadir", isChecked);
                                    break;
                                }
                            }
                        }

                        updateGridInfo();
                        console.log("Checkbox changed for NIM:", nim, "Hadir:", isChecked);
                    });
            }

            function updateGridInfo() {
                var grid = $("#gridResident").data("kendoGrid");
                if (grid) {
                    var data = grid.dataSource.data();
                    var total = data.length;
                    var hadir = data.filter(function(item) {
                        return item.hadir === true;
                    }).length;
                    var tidak_hadir = total - hadir;

                    $("#gridInfo").html(
                        '<span class="attendance-summary">' +
                        'Total: <span class="badge badge-info">' + total + '</span> | ' +
                        'Selesai: <span class="badge badge-success">' + hadir + '</span> | ' +
                        'Belum Selesai: <span class="badge badge-danger">' + tidak_hadir + '</span>' +
                        '</span>'
                    );
                }
            }

            function textBoxEditor(container, options) {
                $('<input type="text" class="k-input k-textbox form-control" placeholder="Tambahkan catatan..." />')
                    .attr("name", options.field)
                    .appendTo(container);
            }

            function dateTimeBoxEditor(container, options) {
                $('<input type="datetime-local" class="k-input k-textbox form-control" />')
                    .attr("name", options.field)
                    .appendTo(container);
            }

            function setupEventHandlers() {
                // Select All button
                $("#btnSelectAll").click(function() {
                    var grid = $("#gridResident").data("kendoGrid");
                    if (!grid) {
                        showAlert("Silakan pilih usroh terlebih dahulu!", "warning");
                        return;
                    }

                    grid.dataSource.data().forEach(function(item) {
                        item.set("hadir", true);
                    });

                    $("#gridResident .chkHadir").prop("checked", true);
                    updateGridInfo();
                });

                // Deselect All button  
                $("#btnDeselectAll").click(function() {
                    var grid = $("#gridResident").data("kendoGrid");
                    if (!grid) {
                        showAlert("Silakan pilih usroh terlebih dahulu!", "warning");
                        return;
                    }

                    grid.dataSource.data().forEach(function(item) {
                        item.set("hadir", false);
                    });

                    $("#gridResident .chkHadir").prop("checked", false);
                    updateGridInfo();
                });

                // Save button
                $("#btnSave").click(function() {
                    saveKehadiran();
                });
            }

            function saveKehadiran() {
                var grid = $("#gridResident").data("kendoGrid");
                if (!grid) {
                    showAlert("Silakan pilih usroh terlebih dahulu!", "warning");
                    return;
                }

                var usrohId = $("#usrohSelect").val();
                if (!usrohId) {
                    showAlert("Silakan pilih usroh terlebih dahulu!", "warning");
                    return;
                }

                var result = [];

                // Ambil langsung dari semua checkbox yang ada
                $("#gridResident .chkHadir").each(function() {
                    var $checkbox = $(this);
                    var nim = $checkbox.data("nim");
                    var isChecked = $checkbox.is(":checked");

                    // Cari data nama dan catatan dari grid
                    var grid = $("#gridResident").data("kendoGrid");
                    var data = grid.dataSource.data();
                    var nama = "";
                    var catatan = "";
                    var tanggal = "";

                    for (var i = 0; i < data.length; i++) {
                        if (data[i].nim == nim) {
                            nama = data[i].nama;
                            catatan = data[i].catatan || "";
                            if (data[i].tanggal) {
                                var dateObj = new Date(data[i].tanggal);
                                tanggal = dateObj.toISOString();
                            } else {
                                tanggal = "";
                            }
                            break;
                        }
                    }

                    result.push({
                        nim: nim,
                        nama: nama,
                        hadir: isChecked,
                        catatan: catatan,
                        tanggal: tanggal
                    });

                    console.log("Saving NIM:", nim, "Hadir:", isChecked);
                });

                console.log("Final result to save:", result);

                // Show loading
                $("#loadingOverlay").removeClass("d-none");
                $("#btnSave").prop("disabled", true);

                $.ajax({
                    url: "{{ route('program.mentoring.saveKehadiran') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        usroh_id: usrohId,
                        pembinaan_offered_detail_id: pembinaan_offered_detail_id,
                        data: result
                    },
                    success: function(res) {
                        $("#loadingOverlay").addClass("d-none");
                        $("#btnSave").prop("disabled", false);

                        if (res.success) {
                            showAlert("Data kehadiran berhasil disimpan!", "success");
                        } else {
                            showAlert(res.message || "Terjadi kesalahan saat menyimpan data", "danger");
                        }
                    },
                    error: function(xhr, status, error) {
                        $("#loadingOverlay").addClass("d-none");
                        $("#btnSave").prop("disabled", false);

                        var errorMessage = "Terjadi kesalahan saat menyimpan data";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        showAlert(errorMessage, "danger");
                        console.error("Save error:", error);
                    }
                });
            }

            function showAlert(message, type) {
                var alertClass = "alert-" + type;
                var iconClass = type === "success" ? "fa-check-circle" :
                    type === "warning" ? "fa-exclamation-triangle" : "fa-times-circle";

                var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                    '<i class="fas ' + iconClass + ' mr-2"></i>' + message +
                    '<button type="button" class="close" data-dismiss="alert">' +
                    '<span>&times;</span></button></div>';

                // Remove existing alerts
                $(".alert").remove();

                // Add new alert at top of container
                $(".container-fluid").prepend(alertHtml);

                // Auto dismiss after 5 seconds
                setTimeout(function() {
                    $(".alert").fadeOut();
                }, 5000);
            }
        });
    </script>
@endpush
