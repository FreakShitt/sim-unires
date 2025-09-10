@extends('layouts.app')
@section('content')
    <style>
        ul {
            list-style-type: none;
        }

        .k-grid {
            font-size: 11px;
        }

        .detail label {
            width: 150px;
            padding-right: 10px;
            font-style: normal;
            font-weight: bold;
        }
    </style>
    <h1 class="h3 mb-4 text-gray-800">Enroll - Course</h1>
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
                <li class="k-state-active">Usroh</li>
            </ul>
            <div>
                <div class="usrohGrid"></div>
            </div>
        </div>
    </script>
@endsection

@push('js')
    <script type="text/x-kendo-template" id="editPopupTemplate">
        <div class="k-edit-label">
            <label for="Short_Name_Moodle">Shortname</label>
        </div>
        <div data-container-for="Short_Name_Moodle" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Short_Name_Moodle" data-bind="value:Short_Name_Moodle" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Short_Name_Moodle"></span>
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
                        url: "{{ route('program.klasikal.data') }}",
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
                update: function(options) {
                    var Short_Name_Moodle = options.data.Short_Name_Moodle;
                    $.ajax({
                        url: "{{ route('program.klasikal.update-shortname') }}",
                        type: "POST",
                        data: {
                            Course_Offered_Id: options.data.Course_Offered_Id,
                            Index_Class_Id: options.data.Index_Class_Id,
                            Short_Name_Moodle: Short_Name_Moodle,
                            _token: "{{ csrf_token() }}"
                        },
                        dataType: "json",
                        success: function(res) {
                            console.log(res);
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
                    id: "Course_Offered_Id",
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
                    field: "Course_Code",
                    title: "Kode Course",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Name_Of_Course",
                    title: "Nama Course",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Name_Class",
                    title: "Kelas",
                    width: 70,
                },
                {
                    field: "Name_Gender",
                    title: "Jenis Kelas",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Dosen",
                    title: "Dosen",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Short_Name_Moodle",
                    title: "Shortname",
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
                    width: "100px", // Lebih kecil lagi
                    command: [{
                        name: "edit",
                        text: {
                            edit: "Shortname",
                            update: "Simpan",
                            cancel: "Batal"
                        },
                        iconClass: "k-icon k-i-edit",
                        attributes: {
                            title: "Update" // Tooltip
                        }
                    }, {
                        name: "customEnroll",
                        text: "Enroll",
                        click: EnrollMahasiswaAll,
                    }]
                }
            ],
            toolbar: [{
                template: kendo.template($("#template").html())
            }],
            edit: function(e) {
                e.container.parent().find('.k-window-title')
                    .text(e.model.isNew() ? "Tambah Data" : "Edit Data");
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

        var detailRow;

        function detailInit(e) {
            detailRow = e.detailRow;
            detailRow.find(".detailTabstrip").kendoTabStrip({});
            var parentData = e.data;
            var usrohDetail = new kendo.data.DataSource({
                transport: {
                    read: function(options) {
                        options.data.Course_Offered_Id = e.data.Course_Offered_Id;
                        options.data.Angkatan_Id = e.data.Angkatan_Id;
                        console.log(options.data);
                        $.ajax({
                            url: "{{ route('program.klasikal.data-resident') }}",
                            type: "GET",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                options.success(res);
                                console.log(res);
                            },
                            error: function(xhr, status, error) {
                                options.error(xhr, status, error);
                            }
                        })
                    },
                    create: function(options) {
                        options.data.Index_Class_Id = e.data.Index_Class_Id;
                        options.data._token = "{{ csrf_token() }}";
                        options.data.Usroh_Id = $('[name="Usroh_Id"]').data("kendoDropDownList")
                            .value();
                        $.ajax({
                            url: "{{ route('master.kelas.usroh.store') }}",
                            type: "POST",
                            data: options.data,
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil diupdate!');
                                    detailRow.find(".usrohGrid").data("kendoGrid")
                                        .dataSource.read();
                                } else {
                                    options.success({}); // Tutup modal
                                    showToast('error', res.message ||
                                        "Gagal update data");
                                    detailRow.find(".usrohGrid").data("kendoGrid")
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
                                    detailRow.find(".usrohGrid").data("kendoGrid")
                                        .dataSource.read();

                                } catch (e) {
                                    options.success({});
                                    showToast('error', "Gagal update data: " + error);
                                    detailRow.find(".usrohGrid").data("kendoGrid")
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
                        id: "id",
                    },
                },
                pageSize: 10,
                serverPaging: true,
                serverSorting: true
            });

            detailRow.find(".usrohGrid").kendoGrid({
                dataSource: usrohDetail,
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
                        field: "nama",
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
                        width: "165px",
                        command: [{
                            name: "myklass",
                            iconClass: "k-icon k-i-download",
                            text: "Enroll Siswa",
                            click: EnrollMahasiswa,
                            visible: function(dataItem) {
                                console.log(dataItem.is_enrolled);
                                if (dataItem.is_enrolled == false) {
                                    return true;
                                } else {
                                    return false;
                                }
                            },
                        }]
                    }
                ],
                dataBinding: function() {
                    record = (this.dataSource.page() - 1) * this.dataSource.pageSize();
                },
                toolbar: [{
                    name: "create",
                    text: "Tambah Data",
                }],
                noRecords: true,
                sortable: true,
                pageable: {
                    numeric: false,
                    input: true,
                    refresh: true,
                    pageSizes: true,
                }
            });
        }

        function hapusData(e) {
            e.preventDefault();

            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
            var id = dataItem.Course_Offered_Id;
            confirmIt(`Yakin ingin hapus Course ${dataItem.Course_Code}?`, () => {
                $.ajax({
                    url: "{{ route('master.course.delete') }}",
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



        // Enroll All Mahasiswa
        function EnrollMahasiswaAll(e) {
            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
            var Course_Moodle_Id = dataItem.Course_Moodle_Id;
            var Index_Class_Id = dataItem.Index_Class_Id;
            var Course_Offered_Id = dataItem.Course_Offered_Id;
            var Angkatan_Id = dataItem.Angkatan_Id;
            var Term_Id = dataItem.Term_Id;
            var Thajaran_Id = dataItem.Thajaran_Id;
            var persiswa = false;
            if (Course_Moodle_Id == '') {
                showSwal(
                    'error',
                    'Enroll Gagal',
                    'Enroll gagal dilakukan karena shortname masih kosong'
                );
                return;
            }
            enrollMahasiswaAllConfirm(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id, Term_Id,
                Thajaran_Id, persiswa);
        }

        function enrollMahasiswaAllConfirm(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id, Term_Id,
            Thajaran_Id, persiswa) {
            Swal.fire({
                title: 'Konfirmasi Enroll Mahasiswa',
                html: `
                    <div class="confirm-sync-content">
                        <p>Apakah Anda yakin ingin melakukan enroll mahasiswa ?</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Sinkronkan!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-confirm-popup',
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    performEnrollMahasiswaAll(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id,
                        Term_Id,
                        Thajaran_Id, persiswa);
                }
            });
        }

        function performEnrollMahasiswaAll(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id, Term_Id,
            Thajaran_Id, persiswa) {
            showLoading('Memulai proses sinkronisasi...');
            $.ajax({
                url: "{{ route('program.klasikal.enroll-mahasiswa') }}",
                type: "GET",
                data: {
                    persiswa: persiswa,
                    Course_Moodle_Id: Course_Moodle_Id,
                    Index_Class_Id: Index_Class_Id,
                    Course_Offered_Id: Course_Offered_Id,
                    Angkatan_Id: Angkatan_Id,
                    Term_Id: Term_Id,
                    Thajaran_Id: Thajaran_Id,
                    _token: "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(res) {
                    if (res.success) {
                        onChangeSearchParameter();
                        showSwal(
                            'success',
                            'Berhasil',
                            res.message || 'Data berhasil dienroll',
                        )
                    } else {
                        onChangeSearchParameter();
                        hideLoading();
                        showSwal(
                            'error',
                            'Gagal',
                            res.message || 'Terjadi Kesalahan Server',
                        )
                    }
                },
                error: function(xhr, status, error) {
                    hideLoading();
                    showSwal('error', 'Gagal', 'Terjadi kesalahan server');
                    onChangeSearchParameter();
                }
            })

        }

        // Enroll Mahasiswa satuan
        function EnrollMahasiswa(e) {
            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
            var Course_Moodle_Id = dataItem.Course_Moodle_Id;
            var Index_Class_Id = dataItem.Index_Class_Id;
            var Course_Offered_Id = dataItem.Course_Offered_Id;
            var Angkatan_Id = dataItem.Angkatan_Id;
            var Term_Id = dataItem.Term_Id;
            var Thajaran_Id = dataItem.Thajaran_Id;
            var persiswa = true;
            var nim = dataItem.nim;
            if (Course_Moodle_Id == '') {
                showSwal(
                    'error',
                    'Enroll Gagal',
                    'Enroll gagal dilakukan karena shortname masih kosong'
                );
                return;
            }
            enrollMahasiswaConfirm(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id, Term_Id,
                Thajaran_Id, persiswa, nim);
        }

        function enrollMahasiswaConfirm(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id, Term_Id,
            Thajaran_Id, persiswa, nim) {

            Swal.fire({
                title: 'Konfirmasi Enroll Mahasiswa',
                html: `
                    <div class="confirm-sync-content">
                        <p>Apakah Anda yakin ingin melakukan enroll mahasiswa ?</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Sinkronkan!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-confirm-popup',
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    performEnrollMahasiswa(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id,
                        Term_Id,
                        Thajaran_Id, persiswa, nim)
                }
            });

        }

        function performEnrollMahasiswa(Course_Moodle_Id, Index_Class_Id, Course_Offered_Id, Angkatan_Id, Term_Id,
            Thajaran_Id, persiswa, nim) {

            showLoading('Memulai proses sinkronisasi...');
            $.ajax({
                url: "{{ route('program.klasikal.enroll-mahasiswa') }}",
                type: "GET",
                data: {
                    persiswa: persiswa,
                    Course_Moodle_Id: Course_Moodle_Id,
                    Index_Class_Id: Index_Class_Id,
                    Course_Offered_Id: Course_Offered_Id,
                    Angkatan_Id: Angkatan_Id,
                    Term_Id: Term_Id,
                    Thajaran_Id: Thajaran_Id,
                    nim: nim,
                    _token: "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(res) {
                    if (res.success) {
                        hideLoading();
                        showSwal(
                            'success',
                            'Berhasil',
                            res.message || 'Data berhasil dienroll',
                        )
                        detailRow.find(".usrohGrid").data("kendoGrid")
                            .dataSource.read();
                    } else {
                        hideLoading();
                        showSwal(
                            'error',
                            'Gagal',
                            res.message || 'Terjadi Kesalahan Server',
                        )
                        detailRow.find(".usrohGrid").data("kendoGrid")
                            .dataSource.read();
                    }
                },
                error: function(xhr, status, error) {
                    hideLoading();
                    showSwal('error', 'Gagal', 'Terjadi kesalahan server');
                    detailRow.find(".usrohGrid").data("kendoGrid")
                        .dataSource.read();
                }
            })

        }
    </script>
@endpush
