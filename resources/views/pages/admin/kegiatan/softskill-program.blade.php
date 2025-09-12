@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Kaderisasi Management</h1>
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
                # if (Presensi == "panitia") { #
                <li>Panitia</li>
                # } #
            </ul>
            <div>
                <div class="programGrid"></div>
            </div>
            <div>
                <div class="panitiaGrid"></div>
            </div>
            
        </div>
    </script>
@endsection

@push('js')
    <script type="text/x-kendo-template" id="editPopupTemplate">
        <div class="k-edit-label">
            <label for="Kegiatan_Id">Type Kegiatan</label>
        </div>
        <div data-container-for="Kegiatan_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Kegiatan_Id" data-bind="value:Kegiatan_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Kegiatan_Id"></span>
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
            <label for="Gender">Gender</label>
        </div>
        <div data-container-for="Gender" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Gender" data-bind="value:Gender" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Gender"></span>
        </div>
        <div class="k-edit-label">
            <label for="Nama_Kegiatan">Nama Kegiatan</label>
        </div>
        <div data-container-for="Nama_Kegiatan" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Nama_Kegiatan" data-bind="value:Nama_Kegiatan" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Nama_Kegiatan"></span>
        </div>
        <div class="k-edit-label">
            <label for="Tempat_Kegiatan">Tempat Kegiatan</label>
        </div>
        <div data-container-for="Tempat_Kegiatan" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Tempat_Kegiatan" data-bind="value:Tempat_Kegiatan" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Tempat_Kegiatan"></span>
        </div>
        <div class="k-edit-label">
            <label for="Deskripsi_Kegiatan">Deskripsi</label>
        </div>
        <div data-container-for="Deskripsi_Kegiatan" class="k-edit-field">
            <textarea class="k-textarea" style="width:80%; height:120px; resize:vertical;" name="Deskripsi_Kegiatan" data-bind="value:Deskripsi_Kegiatan" validationMessage="Field tidak boleh kosong" required placeholder="Masukkan Deskripsi_Kegiatan/deskripsi..."></textarea>
            <span class="k-invalid-msg" data-for="Deskripsi_Kegiatan"></span>
        </div>
        <div class="k-edit-label">
            <label for="Waktu_Kegiatan">Waktu</label>
        </div>
        <div data-container-for="Waktu_Kegiatan" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Waktu_Kegiatan" data-bind="value:Waktu_Kegiatan" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Waktu_Kegiatan"></span>
        </div>
        <div class="k-edit-label">
            <label for="Presensi">Presensi Oleh</label>
        </div>
        <div data-container-for="Presensi" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Presensi" data-bind="value:Presensi" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Presensi"></span>
        </div>
        <div class="k-edit-label">
            <label for="Jumlah_Sesi">Jumlah Sesi</label>
        </div>
        <div data-container-for="Jumlah_Sesi" class="k-edit-field">
            <input type="number" class="k-input k-textbox" style="width:80%" name="Jumlah_Sesi" data-bind="value:Jumlah_Sesi" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Jumlah_Sesi"></span>
        </div>
    </script>
    <script type="text/x-kendo-template" id="editPopupTemplateDetail">
        <div class="k-edit-label">
            <label for="Nama_Sesi">Nama Sesi</label>
        </div>
        <div data-container-for="Nama_Sesi" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Nama_Sesi" data-bind="value:Nama_Sesi" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Nama_Sesi"></span>
        </div>
        <div class="k-edit-label">
            <label for="Jam">Jam</label>
        </div>
        <div data-container-for="Jam" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Jam" data-bind="value:Jam" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Jam"></span>
        </div>
        <div class="k-edit-label">
            <label for="Pemateri">Pemateri</label>
        </div>
        <div data-container-for="Pemateri" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Pemateri" data-bind="value:Pemateri" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Pemateri"></span>
        </div>
        <div class="k-edit-label">
            <label for="Moderator">Moderator</label>
        </div>
        <div data-container-for="Moderator" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Moderator" data-bind="value:Moderator" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Moderator"></span>
        </div>
        <div class="k-edit-label">
            <label for="Materi">Materi</label>
        </div>
        <div data-container-for="Materi" class="k-edit-field">
            <textarea class="k-textarea" style="width:80%; height:100px; resize:vertical;" name="Materi" data-bind="value:Materi" validationMessage="Field tidak boleh kosong" required placeholder="Masukkan materi..."></textarea>
            <span class="k-invalid-msg" data-for="Materi"></span>
        </div>
    </script>
    <script type="text/x-kendo-template" id="editPopupTemplatePanitia">
        <div class="k-edit-label">
            <label for="Angkatan_Id">Angkatan</label>
        </div>
        <div data-container-for="Angkatan_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Angkatan_Id" data-bind="value:Angkatan_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Angkatan_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Type">Type</label>
        </div>
        <div data-container-for="Type" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Type" data-bind="value:Type" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Type"></span>
        </div>
        <div class="k-edit-label">
            <label for="Resident_Id">Nama</label>
        </div>
        <div data-container-for="Resident_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Resident_Id" data-bind="value:Resident_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Resident_Id"></span>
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
                        url: "{{ route('program.kegiatan.dataKegiatan') }}",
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
                    var waktuDropdown = kendo.toString(options.data.Waktu_Kegiatan, "yyyy-MM-dd HH:mm:ss");
                    var presensiDropdown = $("input[name='Presensi']").data("kendoDropDownList").value();
                    var kegiatanDropdown = $("input[name='Kegiatan_Id']").data("kendoDropDownList").value();
                    $.ajax({
                        url: "{{ route('program.kegiatan.createKegiatan') }}",
                        type: "POST",
                        data: {
                            Angkatan_Id: angkatanDropdown,
                            Semester_Id: semesterDropdown,
                            Gender: genderDropdown,
                            Nama_Kegiatan: options.data.Nama_Kegiatan,
                            Tempat_Kegiatan: options.data.Tempat_Kegiatan,
                            Deskripsi_Kegiatan: options.data.Deskripsi_Kegiatan,
                            Waktu_Kegiatan: waktuDropdown,
                            Presensi: presensiDropdown,
                            Jumlah_Sesi: options.data.Jumlah_Sesi,
                            Kegiatan_Id: kegiatanDropdown,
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
                    var waktuDropdown = kendo.toString(options.data.Waktu_Kegiatan, "yyyy-MM-dd HH:mm:ss");
                    var presensiDropdown = $("input[name='Presensi']").data("kendoDropDownList").value();
                    var kegiatanDropdown = $("input[name='Kegiatan_Id']").data("kendoDropDownList").value();
                    $.ajax({
                        url: "{{ route('program.kegiatan.updateKegiatan') }}",
                        type: "POST",
                        data: {
                            Pembinaan_Softskill_Id: options.data.Pembinaan_Softskill_Id,
                            Angkatan_Id: angkatanDropdown,
                            Semester_Id: semesterDropdown,
                            Gender: genderDropdown,
                            Nama_Kegiatan: options.data.Nama_Kegiatan,
                            Tempat_Kegiatan: options.data.Tempat_Kegiatan,
                            Deskripsi_Kegiatan: options.data.Deskripsi_Kegiatan,
                            Waktu_Kegiatan: waktuDropdown,
                            Presensi: presensiDropdown,
                            Jumlah_Sesi: options.data.Jumlah_Sesi,
                            Kegiatan_Id: kegiatanDropdown,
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
                    id: "Pembinaan_Softskill_Id",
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
                    field: "TypeKegiatan",
                    title: "Type Kegiatan",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Nama_Kegiatan",
                    title: "Nama Kegiatan",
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
                    field: "Tempat_Kegiatan",
                    title: "Tempat Kegiatan",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Deskripsi_Kegiatan",
                    title: "Deskripsi Kegiatan",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Jumlah_Sesi",
                    title: "Jumlah Sesi",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Presensi",
                    title: "Panitia",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Waktu_Kegiatan",
                    title: "Waktu Kegiatan",
                    headerAttributes: {
                        style: "text-align: center"
                    },
                    template: function(dataItem) {
                        if (dataItem.Waktu_Kegiatan) {
                            var date = new Date(dataItem.Waktu_Kegiatan);
                            var day = String(date.getDate()).padStart(2, '0');
                            var month = String(date.getMonth() + 1).padStart(2, '0');
                            var year = date.getFullYear();
                            var hours = String(date.getHours()).padStart(2, '0');
                            var minutes = String(date.getMinutes()).padStart(2, '0');

                            return day + '/' + month + '/' + year + ' ' + hours + ':' + minutes;
                        }
                        return '';
                    },
                    attributes: {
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


                e.container.find('input[name="Kegiatan_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Nama",
                    dataValueField: "Kegiatan_Id",
                    optionLabel: "--- Pilih Type ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.getKegiatan') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }
                });
                e.container.find('input[name="Presensi"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "label",
                    dataValueField: "value",
                    optionLabel: "--- Pilih Presensi ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.getPresensiBy') }}",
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

                e.container.find("input[name=Waktu_Kegiatan]").kendoDateTimePicker({
                    format: "yyyy-MM-dd HH:mm:ss",
                    parseFormats: [
                        "dd-MM-yyyy HH:mm",
                        "yyyy-MM-dd HH:mm:ss",
                        "yyyy-MM-ddTHH:mm"
                    ],
                    dateInput: true,
                    timeFormat: "HH:mm"
                });

                $("textarea[name=Deskripsi_Kegiatan]").kendoTextArea({
                    rows: 5,
                    maxLength: 2000,
                    placeholder: "Masukkan deskripsi kegiatan..."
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
            var id = dataItem.Pembinaan_Softskill_Id;
            confirmIt(`Yakin ingin hapus Program ${dataItem.Nama_Kegiatan}?`, () => {
                $.ajax({
                    url: "{{ route('program.kegiatan.deleteKegiatan') }}",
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
                        options.data.Pembinaan_Softskill_Id = e.data.Pembinaan_Softskill_Id;
                        $.ajax({
                            url: "{{ route('program.kegiatan.dataKegiatanSesi') }}",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                options.success(res);
                            }
                        })
                    },
                    create: function(options) {
                        options.data._token = "{{ csrf_token() }}";
                        options.data.Jam = kendo.toString(options.data.Jam, "HH:mm:ss");
                        options.data.Pembinaan_Softskill_Id = e.data.Pembinaan_Softskill_Id;
                        $.ajax({
                            url: "{{ route('program.kegiatan.createKegiatanSesi') }}",
                            type: "POST",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil disimpan!');
                                    detailRow.find(".programGrid").data("kendoGrid")
                                        .dataSource.read();
                                } else {
                                    options.success({}); // Tutup modal
                                    showToast('error', res.message ||
                                        "Gagal simpan data");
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
                                } catch (e) {
                                    console.error('Error parsing error response:',
                                        xhr.responseText);
                                    options.success({}); // Tutup modal
                                    showToast('error', error);
                                }
                            }
                        });
                    },
                    update: function(options) {
                        options.data._token = "{{ csrf_token() }}";
                        options.data.Jam = kendo.toString(options.data.Jam, "HH:mm:ss");
                        $.ajax({
                            url: "{{ route('program.kegiatan.updateKegiatanSesi') }}",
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
                        id: "Pembinaan_Softskill_Sesi_Id",
                    }
                },
                pageSize: 10,
            })
            detailRow.find(".programGrid").kendoGrid({
                dataSource: programDetail,
                columns: [{
                        field: "no",
                        title: "No",
                        width: 45
                    },
                    {
                        field: "Sesi",
                        title: "Sessi",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Nama_Sesi",
                        title: "Nama Sessi",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Jam",
                        title: "Jam",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Pemateri",
                        title: "Pemateri",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Moderator",
                        title: "Moderator",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Materi",
                        title: "Materi",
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
                            name: "customDeleteDetail",
                            iconClass: "k-icon k-i-close",
                            text: "",
                            click: hapusDataDetail,
                            attributes: {
                                title: "Hapus Data" // Tooltip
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
                toolbar: [{
                    name: "create",
                    text: "Tambah Data"
                }],
                dataBinding: function() {
                    record = (this.dataSource.page() - 1) * this.dataSource.pageSize();
                },
                edit: function(e) {
                    e.container.parent().find('.k-window-title')
                        .text(e.model.isNew() ? "Tambah Data" : "Edit Data");
                    e.container.find("input[name=Jam]").kendoTimePicker({
                        format: "HH:mm",
                        format: "HH:mm",
                        timeFormat: "HH:mm",
                        timeInputs: false
                    });
                    $("textarea[name=Materi]").kendoTextArea({
                        rows: 4,
                        maxLength: 1000,
                        placeholder: "Masukkan materi pembinaan..."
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








            var panitiaDetail = new kendo.data.DataSource({
                transport: {
                    read: function(options) {
                        options.data.Pembinaan_Softskill_Id = e.data.Pembinaan_Softskill_Id;
                        $.ajax({
                            url: "{{ route('program.kegiatan.getDataPanitiaSoftSkill') }}",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                options.success(res);
                            }
                        })
                    },
                    create: function(options) {
                        var Resident_Id = $("input[name='Resident_Id']").data("kendoDropDownList").value();
                        $.ajax({
                            url: "{{ route('program.kegiatan.createdPanitiaSoftSkill') }}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                Resident_Id: Resident_Id,
                                Pembinaan_Softskill_Id: e.data.Pembinaan_Softskill_Id
                            },
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil disimpan!');
                                    detailRow.find(".panitiaGrid").data("kendoGrid")
                                        .dataSource.read();
                                } else {
                                    options.success({}); // Tutup modal
                                    showToast('error', res.message ||
                                        "Gagal simpan data");
                                    detailRow.find(".panitiaGrid").data("kendoGrid")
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
                                } catch (e) {
                                    console.error('Error parsing error response:',
                                        xhr.responseText);
                                    options.success({}); // Tutup modal
                                    showToast('error', error);
                                }
                            }
                        });
                    },
                    update: function(options) {
                        options.data._token = "{{ csrf_token() }}";
                        options.data.Jam = kendo.toString(options.data.Jam, "HH:mm:ss");
                        $.ajax({
                            url: "{{ route('program.kegiatan.updateKegiatanSesi') }}",
                            type: "POST",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil diupdate!');
                                    detailRow.find(".panitiaGrid").data("kendoGrid")
                                        .dataSource.read();
                                } else {
                                    options.success({}); // Tutup modal
                                    showToast('error', res.message ||
                                        "Gagal update data");
                                    detailRow.find(".panitiaGrid").data("kendoGrid")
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
                                    detailRow.find(".panitiaGrid").data("kendoGrid")
                                        .dataSource.read();

                                } catch (e) {
                                    options.success({});
                                    showToast('error', "Gagal update data: " + error);
                                    detailRow.find(".panitiaGrid").data("kendoGrid")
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
                        id: "Pembinaan_Softskill_Panitia_Id",
                    }
                },
                pageSize: 10,
                serverPaging: true,
                serverSorting: true
            })
            detailRow.find(".panitiaGrid").kendoGrid({
                dataSource: panitiaDetail,
                columns: [{
                        field: "no",
                        title: "No",
                        width: 45
                    },
                    {
                        field: "nim",
                        title: "NIM",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Nama",
                        title: "Nama",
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
                            name: "customDeletePanitia",
                            iconClass: "k-icon k-i-close",
                            text: "",
                            click: hapusDataPanitia,
                            attributes: {
                                title: "Hapus Data" // Tooltip
                            }
                        }]
                    }
                ],
                toolbar: [{
                    name: "create",
                    text: "Tambah Data"
                }],
                dataBinding: function() {
                    record = (this.dataSource.page() - 1) * this.dataSource.pageSize();
                },
                edit: function(e) {
                    var container = e.container; // simpan referensi container editor

                    // Dropdown Angkatan
                    container.find('input[name="Angkatan_Id"]').kendoDropDownList({
                        filter: "contains",
                        dataTextField: "tahun_ajaran",
                        dataValueField: "tahun_ajaran",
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

                    // Dropdown Type
                    container.find('input[name="Type"]').kendoDropDownList({
                        filter: "contains",
                        dataTextField: "label",
                        dataValueField: "value",
                        optionLabel: "--- Pilih Type ---",
                        dataSource: {
                            transport: {
                                read: function(options) {
                                    $.ajax({
                                        url: "{{ route('master.getTypeResident') }}",
                                        dataType: "json",
                                        success: function(res) {
                                            options.success(res);
                                        }
                                    })
                                }
                            }
                        },
                        change: function() {
                            var type = this.value(); // ambil value Type
                            console.log(type);
                            var angkatan = container.find('input[name="Angkatan_Id"]').data(
                                "kendoDropDownList").value();

                            // Refresh dropdown Resident
                            container.find('input[name="Resident_Id"]').kendoDropDownList({
                                filter: "contains",
                                dataTextField: "nama",
                                dataValueField: "id",
                                optionLabel: "--- Pilih Type ---",
                                dataSource: {
                                    transport: {
                                        read: function(options) {
                                            $.ajax({
                                                url: "{{ route('master.getResident') }}",
                                                data: {
                                                    type: type,
                                                    angkatan: angkatan
                                                },
                                                dataType: "json",
                                                success: function(res) {
                                                    options.success(res);
                                                }
                                            })
                                        }
                                    }
                                },
                            })
                        }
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
                    template: $("#editPopupTemplatePanitia").html(),
                }
            })
        }

        function hapusDataDetail(e) {
            e.preventDefault();

            var grid = $(e.currentTarget).closest(".k-grid").data("kendoGrid");
            var dataItem = grid.dataItem($(e.currentTarget).closest("tr"));

            var id = dataItem.Pembinaan_Softskill_Sesi_Id;
            console.log(dataItem.Nama_Sesi);
            confirmIt(`Yakin ingin hapus ${dataItem.Nama_Sesi} ?`, () => {
                $.ajax({
                    url: "{{ route('program.kegiatan.deleteKegiatanSesi') }}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(res) {
                        if (res.success) {
                            showToast('success', res.message || 'Data berhasil dihapus!');
                            detailRow.find(".programGrid").data("kendoGrid")
                                .dataSource.read();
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

        function hapusDataPanitia(e) {
            e.preventDefault();

            var grid = $(e.currentTarget).closest(".k-grid").data("kendoGrid");
            var dataItem = grid.dataItem($(e.currentTarget).closest("tr"));

            var id = dataItem.Pembinaan_Softskill_Panitia_Id;
            console.log(dataItem);
            confirmIt(`Yakin ingin hapus panitia ${dataItem.Nama} ?`, () => {
                $.ajax({
                    url: "{{ route('program.kegiatan.deletePanitiaSoftSkill') }}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(res) {
                        if (res.success) {
                            showToast('success', res.message || 'Data berhasil dihapus!');
                            detailRow.find(".panitiaGrid").data("kendoGrid")
                                .dataSource.read();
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

        function openProgramMentoring(dataItem) {
            var Pembinaan_Softskill_Sesi_Id = dataItem.Pembinaan_Softskill_Sesi_Id;
            var Pembinaan_Softskill_Id = dataItem.Pembinaan_Softskill_Id;

            var url = "{{ route('program.kegiatan.pageUserMentoringKegiatan') }}" +
                "?pembinaan_softskill_sesi_id=" + Pembinaan_Softskill_Sesi_Id +
                "&pembinaan_softskill_id=" + Pembinaan_Softskill_Id;

            window.location.href = url;

        }
    </script>
@endpush
