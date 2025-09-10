@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Mentoring Management</h1>
    <div class="row">
        <div class="col-md-2">
            <label for="termyearSelect">Semester</label>
        </div>
        <div class="col-md-3">
            <select id="termyearSelect" class="form-control">
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-2">
            <label for="angkatanSelect">Angkatan</label>
        </div>
        <div class="col-md-3">
            <select id="angkatanSelect" class="form-control">
            </select>
        </div>
    </div>
    <hr class="sidebar-divider">
    <div id="dataCourse"></div>

    <script id="template" type="text/x-kendo-template">
                    <span class="k-textbox k-grid-search k-display-flex">
                        <input autocomplete="off" placeholder="Search..." title="Search..." class="k-input">
                        <span class="k-input-icon"></span>
                    </span>
    </script>
    <script type="text/x-kendo-template" id="detailTemplate">
        <div class="detailTabstrip">
            <ul>
                <li class="k-state-active">Program</li>
            </ul>
            <div>
                <div class="programGrid"></div>
            </div>
        </div>
    </script>
@endsection

@push('js')
    <script type="text/x-kendo-template" id="editPopupTemplate">
        <div class="k-edit-label">
            <label for="Pembinaan_Id">Pembinaan</label>
        </div>
        <div data-container-for="Pembinaan_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Pembinaan_Id" data-bind="value:Pembinaan_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Pembinaan_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="semester_id">Semester</label>
        </div>
        <div data-container-for="semester_id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="semester_id" data-bind="value:semester_id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="semester_id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Angkatan_Id">Angkatan</label>
        </div>
        <div data-container-for="Angkatan_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Angkatan_Id" data-bind="value:Angkatan_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Angkatan_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Nama">Nama Program</label>
        </div>
        <div data-container-for="Nama" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Nama" data-bind="value:Nama_Pembinaan" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Nama"></span>
        </div>
        <div class="k-edit-label">
            <label for="Gender">Gender Program</label>
        </div>
        <div data-container-for="Gender" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Gender" data-bind="value:Gender" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Gender"></span>
        </div>
        <div class="k-edit-label">
            <label for="Jumlah_Pertemuan">Jumlah Pertemuan</label>
        </div>
        <div data-container-for="Jumlah_Pertemuan" class="k-edit-field">
            <input type="number" class="k-input k-textbox" style="width:80%" name="Jumlah_Pertemuan" data-bind="value:Jumlah_Pertemuan" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Jumlah_Pertemuan"></span>
        </div>
    </script>
    <script type="text/x-kendo-template" id="editPopupTemplateDetail">
        <div class="k-edit-label">
            <label for="Nama">Pembinaan</label>
        </div>
        <div data-container-for="Nama" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Nama" data-bind="value:Nama" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Nama"></span>
        </div>
        <div class="k-edit-label">
            <label for="Tanggal">Pelaksanaan</label>
        </div>
        <div data-container-for="Tanggal" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Tanggal" data-bind="value:Tanggal" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Tanggal"></span>
        </div>
        <div class="k-edit-label">
            <label for="Materi">Materi</label>
        </div>
        <div data-container-for="Materi" class="k-edit-field">
            <textarea class="k-textarea" style="width:80%; height:100px; resize:vertical;" name="Materi" data-bind="value:Materi" validationMessage="Field tidak boleh kosong" required placeholder="Masukkan materi pembinaan..."></textarea>
            <span class="k-invalid-msg" data-for="Materi"></span>
        </div>
        
        <div class="k-edit-label">
            <label for="Narasi">Narasi</label>
        </div>
        <div data-container-for="Narasi" class="k-edit-field">
            <textarea class="k-textarea" style="width:80%; height:120px; resize:vertical;" name="Narasi" data-bind="value:Narasi" validationMessage="Field tidak boleh kosong" required placeholder="Masukkan narasi/deskripsi..."></textarea>
            <span class="k-invalid-msg" data-for="Narasi"></span>
        </div>
    </script>
    <script>
        $("#termyearSelect").kendoDropDownList({
            filter: "contains",
            optionLabel: "Select Semester",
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
                            }
                        })
                    },
                },
            },
            index: 0,
            change: function() {
                $("#angkatanSelect").kendoDropDownList({
                    filter: "contains",
                    optionLabel: "Select Angkatan",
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
                                    }
                                })
                            },
                        },
                    },
                    index: 0,
                    change: function() {
                        onChangeSearchParameter();
                    }
                })
            }
        });
        var getDataCourse = new kendo.data.DataSource({
            transport: {
                read: function(options) {
                    var termyearDropdown = $("#termyearSelect").data("kendoDropDownList");
                    var angkatanDropdown = $("#angkatanSelect").data("kendoDropDownList");
                    var termyearValue = termyearDropdown ? termyearDropdown.value() : null;
                    var angkatanValue = angkatanDropdown ? angkatanDropdown.value() : null;
                    if (!termyearValue && !angkatanValue) {
                        options.success({
                            data: [],
                            recordsTotal: 0
                        });
                        return;
                    }

                    options.data.termyear = termyearValue;
                    options.data.angkatan_id = angkatanValue;
                    $.ajax({
                        url: "{{ route('program.mentoring.dataMentoring') }}",
                        type: "GET",
                        data: options.data,
                        dataType: "json",
                        success: function(res) {
                            console.log(res);
                            options.success(res);
                        },
                        error: function(xhr, status, error) {
                            options.error(xhr, status, error);
                        }
                    });
                },
                create: function(options) {
                    var semesterDropdown = $("input[name='semester_id']").data("kendoDropDownList").value();
                    var angkatanDropdown = $("input[name='Angkatan_Id']").data("kendoDropDownList").value();
                    var genderDropdown = $("input[name='Gender']").data("kendoDropDownList").value();
                    var pembinaanDropdown = $("input[name='Pembinaan_Id']").data("kendoDropDownList").value();
                    $.ajax({
                        url: "{{ route('program.mentoring.createMentoring') }}",
                        type: "POST",
                        data: {
                            Angkatan_Id: angkatanDropdown,
                            Semester_Id: semesterDropdown,
                            Gender: genderDropdown,
                            Nama: options.data.Nama_Pembinaan,
                            Jumlah_Pertemuan: options.data.Jumlah_Pertemuan,
                            Pembinaan_Id: pembinaanDropdown,
                            _token: "{{ csrf_token() }}"
                        },
                        dataType: "json",
                        success: function(res) {
                            if (res.success) {
                                options.success(res.data);
                                showToast('success', res.message || 'Data berhasil ditambahkan!');
                                onChangeSearchParameter();
                            } else {
                                options.success({});
                                showToast('error', res.message || "Gagal menambah data");
                                onChangeSearchParameter();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Create error:', xhr.responseText);
                            options.error(xhr, status, error);
                            try {
                                var errorResponse = JSON.parse(xhr.responseText);
                                var errorMsg = "Gagal menambah data:\n";
                                if (errorResponse.errors) {
                                    Object.keys(errorResponse.errors).forEach(function(key) {
                                        errorMsg += "- " + errorResponse.errors[key][0] +
                                            "\n";
                                    });
                                } else {
                                    errorMsg += errorResponse.message || error;
                                }
                                options.success({});
                                showToast('error', errorMsg);
                            } catch (e) {
                                options.success({});
                                showToast('error', "Gagal menambah data: " + error);
                            }
                        }
                    });
                },
                update: function(options) {
                    var semesterDropdown = $("input[name='semester_id']").data("kendoDropDownList").value();
                    var angkatanDropdown = $("input[name='Angkatan_Id']").data("kendoDropDownList").value();
                    var genderDropdown = $("input[name='Gender']").data("kendoDropDownList").value();
                    var pembinaanDropdown = $("input[name='Pembinaan_Id']").data("kendoDropDownList").value();
                    $.ajax({
                        url: "{{ route('program.mentoring.updateMentoring') }}",
                        type: "POST",
                        data: {
                            Angkatan_Id: angkatanDropdown,
                            Semester_Id: semesterDropdown,
                            Gender: genderDropdown,
                            Nama: options.data.Nama_Pembinaan,
                            Jumlah_Pertemuan: options.data.Jumlah_Pertemuan,
                            Pembinaan_Id: pembinaanDropdown,
                            Pembinaan_Offered_Id: options.data.Pembinaan_Offered_Id,
                            _token: "{{ csrf_token() }}"
                        },
                        dataType: "json",
                        success: function(res) {
                            if (res.success) {
                                options.success(res.data);
                                showToast('success', res.message || 'Data berhasil diupdate!');
                                onChangeSearchParameter();
                            } else {
                                options.success({}); // Tutup modal
                                showToast('error', res.message || "Gagal update data");
                                onChangeSearchParameter();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Update error:', xhr.responseText);

                            try {
                                var errorResponse = JSON.parse(xhr.responseText);
                                var errorMsg = "";

                                if (errorResponse.errors) {
                                    var errors = [];
                                    Object.keys(errorResponse.errors).forEach(function(key) {
                                        errors.push(errorResponse.errors[key][0]);
                                    });
                                    errorMsg = errors.join(', ');
                                } else {
                                    errorMsg = errorResponse.message || error;
                                }

                                options.success({}); // Tutup modal
                                showToast('error', errorMsg);
                                onChangeSearchParameter();

                            } catch (e) {
                                options.success({});
                                showToast('error', "Gagal update data: " + error);
                                onChangeSearchParameter();
                            }
                        }
                    });
                }
            },
            schema: {
                data: "data",
                total: "recordsTotal",
                model: {
                    id: "Pembinaan_Offered_Id",
                }
            },
            pageSize: 10,
        });
        $('#dataCourse').kendoGrid({
            dataSource: getDataCourse,
            columns: [{
                    field: "no",
                    title: "No",
                    width: 45
                },
                {
                    field: "Jenis_Pembinaan",
                    title: "Jenis Program",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Nama_Pembinaan",
                    title: "Nama Program",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Name_Gender",
                    title: "Gender",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Jumlah_Pertemuan",
                    title: "Jumlah Pertemuan",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    headerTemplate: "<span class='k-icon k-i-gear'></span>",
                    headerAttributes: {
                        class: "table-header-cell",
                        style: "text-align: center"
                    },
                    attributes: {
                        class: "table-cell k-command-cell",
                        style: "text-align: center; padding: 3px;"
                    },
                    width: "100px",
                    command: [{
                        name: "edit",
                        text: {
                            edit: "",
                            update: "Simpan",
                            cancel: "Batal"
                        },
                        iconClass: "k-icon k-i-edit",
                        attributes: {
                            title: "Edit Data"
                        }
                    }, {
                        name: "customDelete",
                        iconClass: "k-icon k-i-close",
                        text: "",
                        click: hapusData,
                        attributes: {
                            title: "Hapus Data" // Tooltip
                        }
                    }]
                }
            ],
            toolbar: [{
                name: "create",
                text: "Tambah Data"
            }, {
                template: kendo.template($("#template").html())
            }],
            edit: function(e) {
                e.container.parent().find('.k-window-title')
                    .text(e.model.isNew() ? "Tambah Data" : "Edit Data");


                e.container.find('input[name="Pembinaan_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Nama",
                    dataValueField: "Pembinaan_Id",
                    optionLabel: "--- Pilih Pembinaan ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.getPembinaan') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }
                });

                e.container.find('input[name="semester_id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "label",
                    dataValueField: "value",
                    optionLabel: "--- Pilih Semester ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.get-thajaran-term') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }
                });

                e.container.find('input[name="Angkatan_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "tahun_ajaran",
                    dataValueField: "id",
                    optionLabel: "--- Pilih Angkatan ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.get-angkatan') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }
                });

                e.container.find('input[name="Gender"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Name_Gender",
                    dataValueField: "Gender",
                    optionLabel: "--- Pilih Gender ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.get-gender') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }
                });

                if (!e.model.isNew()) {
                    setTimeout(() => {
                        Promise.all([
                            e.container.find('input[name="semester_id"]').data(
                                "kendoDropDownList").dataSource.read(),
                        ]).then(function() {
                            if (e.model.Thajaran_Id && e.model.Term_Id) {
                                var semesterValue = e.model.Thajaran_Id + '/' + e.model
                                    .Term_Id;
                                var semesterDdl = e.container.find('input[name="semester_id"]')
                                    .data("kendoDropDownList");
                                semesterDdl.value(semesterValue);
                            }
                        });
                    }, 1000);
                }


            },
            dataBinding: function() {
                record = (this.dataSource.page() - 1) * this.dataSource.pageSize();
            },
            detailTemplate: kendo.template($("#detailTemplate").html()),
            detailInit: detailInit,
            noRecords: true,
            sortable: true,
            pageable: {
                numeric: false,
                input: true,
                refresh: true,
                pageSizes: true,
            },
            editable: {
                mode: "popup",
                template: $("#editPopupTemplate").html(),
            },
        });

        function hapusData(e) {
            e.preventDefault();

            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
            var id = dataItem.Pembinaan_Offered_Id;
            confirmIt(`Yakin ingin hapus Program ${dataItem.Nama_Pembinaan}?`, () => {
                $.ajax({
                    url: "{{ route('program.mentoring.deleteMentoring') }}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(res) {
                        if (res.success) {
                            showToast('success', res.message || 'Data berhasil dihapus!');
                            onChangeSearchParameter();
                        } else {
                            showToast('error', res.message || "Gagal hapus data");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Delete error:', xhr.responseText);
                        showToast('error', "Gagal hapus data: " + error);
                    }
                });
            });
        }

        function onChangeSearchParameter() {
            var grid = $("#dataCourse").data("kendoGrid");
            grid.dataSource.read();
        }

        var detailRow;

        function detailInit(e) {
            detailRow = e.detailRow;
            detailRow.find(".detailTabstrip").kendoTabStrip({});
            var programDetail = new kendo.data.DataSource({
                transport: {
                    read: function(options) {
                        options.data.Pembinaan_Offered_Id = e.data.Pembinaan_Offered_Id;
                        $.ajax({
                            url: "{{ route('program.mentoring.getDetailMentoring') }}",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                options.success(res);
                            }
                        })
                    },
                    update: function(options) {
                        options.data._token = "{{ csrf_token() }}";
                        options.data.Tanggal = kendo.toString(options.data.Tanggal, "yyyy-MM-dd");
                        $.ajax({
                            url: "{{ route('program.mentoring.updateDetailMentoring') }}",
                            type: "POST",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil diupdate!');
                                    detailRow.find(".programGrid").data("kendoGrid")
                                        .dataSource.read();
                                } else {
                                    options.success({}); // Tutup modal
                                    showToast('error', res.message ||
                                        "Gagal update data");
                                    detailRow.find(".programGrid").data("kendoGrid")
                                        .dataSource.read();
                                }

                            },
                            error: function(xhr, status, error) {
                                try {
                                    var errorResponse = JSON.parse(xhr.responseText);
                                    var errorMsg = "";

                                    if (errorResponse.errors) {
                                        var errors = [];
                                        Object.keys(errorResponse.errors).forEach(
                                            function(key) {
                                                errors.push(errorResponse.errors[
                                                    key][0]);
                                            });
                                        errorMsg = errors.join(', ');
                                    } else {
                                        errorMsg = errorResponse.message || error;
                                    }

                                    options.success({}); // Tutup modal
                                    showToast('error', errorMsg);
                                    detailRow.find(".programGrid").data("kendoGrid")
                                        .dataSource.read();

                                } catch (e) {
                                    options.success({});
                                    showToast('error', "Gagal update data: " + error);
                                    detailRow.find(".programGrid").data("kendoGrid")
                                        .dataSource.read();
                                }
                            }
                        })
                    }
                },
                schema: {
                    data: "data",
                    total: "recordsTotal",
                    model: {
                        id: "Pembinaan_Offered_Detail_Id",
                    }
                },
                pageSize: 10,
                serverPaging: true,
                serverSorting: true
            })
            detailRow.find(".programGrid").kendoGrid({
                dataSource: programDetail,
                columns: [{
                        field: "no",
                        title: "No",
                        width: 45
                    },
                    {
                        field: "Nama",
                        title: "Target Program",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Tanggal",
                        title: "Pelaksanaan",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        headerTemplate: "<span class='k-icon k-i-gear'></span>",
                        headerAttributes: {
                            class: "table-header-cell",
                            style: "text-align: center"
                        },
                        attributes: {
                            class: "table-cell",
                            style: "text-align: center"
                        },
                        width: "200px",
                        command: [{
                            name: "edit",
                            text: {
                                edit: "",
                                update: "Simpan",
                                cancel: "Batal"
                            },
                            iconClass: "k-icon k-i-edit",
                            attributes: {
                                title: "Edit Data",
                                class: "btn-edit k-button"
                            }
                        }, {
                            name: "customProgram",
                            iconClass: "k-icon k-i-user",
                            text: "Program", // Text lebih pendek agar muat
                            attributes: {
                                title: "Kelola Program Mentoring",
                                class: "btn-program-mentoring k-button"
                            },
                            click: function(e) {
                                var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
                                openProgramMentoring(dataItem);
                            }
                        }]
                    }
                ],
                dataBinding: function() {
                    record = (this.dataSource.page() - 1) * this.dataSource.pageSize();
                },
                edit: function(e) {
                    e.container.find("input[name=Tanggal]").kendoDatePicker({
                        start: "date",
                        depth: "date",
                        format: "yyyy-MM-dd", // hasil ke server
                        parseFormats: ["dd-MM-yyyy", "yyyy-MM-dd"], // support parsing input manual
                        dateInput: true
                    });
                    $("textarea[name=Materi]").kendoTextArea({
                        rows: 4,
                        maxLength: 1000,
                        placeholder: "Masukkan materi pembinaan..."
                    });

                    $("textarea[name=Narasi]").kendoTextArea({
                        rows: 5,
                        maxLength: 2000,
                        placeholder: "Masukkan narasi/deskripsi pembinaan..."
                    });
                },
                pageSize: 10,
                noRecords: true,
                sortable: true,
                pageable: {
                    numeric: false,
                    input: true,
                    refresh: true,
                    pageSizes: true,
                },
                editable: {
                    mode: "popup",
                    template: $("#editPopupTemplateDetail").html(),
                }
            })
        }

        function openProgramMentoring(dataItem) {
            var Pembinaan_Offered_Detail_Id = dataItem.Pembinaan_Offered_Detail_Id;
            var Pembinaan_Offered_Id = dataItem.Pembinaan_Offered_Id;
            var Nama = dataItem.Nama;

            var url = "{{ route('program.mentoring.pageUserMentoring') }}" +
                "?pembinaan_offered_detail_id=" + Pembinaan_Offered_Detail_Id +
                "&pembinaan_offered_id=" + Pembinaan_Offered_Id;

            window.location.href = url;

        }
    </script>
@endpush
