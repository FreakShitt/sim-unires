@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Mata Kuliah Tersedia Management</h1>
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
@endsection

@push('js')
    <script type="text/x-kendo-template" id="editPopupTemplate">
        <div class="k-edit-label">
            <label for="semester_id">Semester</label>
        </div>
        <div data-container-for="semester_id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="semester_id" data-bind="value:semester_id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="semester_id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Course_Id">Mata Kuliah</label>
        </div>
        <div data-container-for="Course_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Course_Id" data-bind="value:Course_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Course_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Gender">Gender</label>
        </div>
        <div data-container-for="Gender" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Gender" data-bind="value:Gender" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Gender"></span>
        </div>
        <div class="k-edit-label">
            <label for="Index_Class_Id">Kelas</label>
        </div>
        <div data-container-for="Index_Class_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Index_Class_Id" data-bind="value:Index_Class_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Index_Class_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Angkatan_Id">Angkatan</label>
        </div>
        <div data-container-for="Angkatan_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Angkatan_Id" data-bind="value:Angkatan_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Angkatan_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Jml_Pertemuan">Jumlah Pertemuan</label>
        </div>
        <div data-container-for="Jml_Pertemuan" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Jml_Pertemuan" data-bind="value:Jml_Pertemuan" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Jml_Pertemuan"></span>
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
                        url: "{{ route('master.course.data') }}",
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
                    var classDropdown = $("input[name='Index_Class_Id']").data("kendoDropDownList").value();
                    var courseDropdown = $("input[name='Course_Id']").data("kendoDropDownList").value();
                    var angkatanDropdown = $("input[name='Angkatan_Id']").data("kendoDropDownList").value();
                    $.ajax({
                        url: "{{ route('master.course.store') }}",
                        type: "POST",
                        data: {
                            angkatan_id: angkatanDropdown,
                            termyear: semesterDropdown,
                            Index_Class_Id: classDropdown,
                            Course_Id: courseDropdown,
                            Jml_Pertemuan: options.data.Jml_Pertemuan,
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
                    var classDropdown = $("input[name='Index_Class_Id']").data("kendoDropDownList").value();
                    var courseDropdown = $("input[name='Course_Id']").data("kendoDropDownList").value();
                    var angkatanDropdown = $("input[name='Angkatan_Id']").data("kendoDropDownList").value();
                    $.ajax({
                        url: "{{ route('master.course.update') }}",
                        type: "POST",
                        data: {
                            id: options.data.Course_Offered_Id,
                            angkatan_id: angkatanDropdown,
                            termyear: semesterDropdown,
                            Index_Class_Id: classDropdown,
                            Course_Id: courseDropdown,
                            Jml_Pertemuan: options.data.Jml_Pertemuan,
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
                    title: "Nama Kelas",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Name_Gender",
                    title: "Jenis Kelas",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Jml_Pertemuan",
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
                    width: "100px", // Lebih kecil lagi
                    command: [{
                        name: "edit",
                        text: {
                            edit: "", // Kosongkan text untuk icon-only
                            update: "Simpan",
                            cancel: "Batal"
                        },
                        iconClass: "k-icon k-i-edit",
                        attributes: {
                            title: "Edit Data" // Tooltip
                        }
                    }, {
                        name: "customDelete",
                        iconClass: "k-icon k-i-close",
                        text: "", // Kosongkan text untuk icon-only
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

                e.container.find('input[name="Course_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Name_Of_Course",
                    dataValueField: "Course_Id",
                    optionLabel: "--- Pilih Course ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.get-course') }}",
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
                    },
                    change: function() {
                        updateClassDropdown(this.value());
                    }
                });

                e.container.find('input[name="Index_Class_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Name_Class",
                    dataValueField: "Index_Class_Id",
                    optionLabel: "--- Pilih Kelas ---",
                    enabled: false,
                    dataSource: []
                });

                function updateClassDropdown(genderValue) {
                    var classDropdown = e.container.find('input[name="Index_Class_Id"]').data(
                        "kendoDropDownList");

                    if (genderValue) {
                        classDropdown.enable(true);
                        classDropdown.setDataSource(new kendo.data.DataSource({
                            transport: {
                                read: function(options) {
                                    $.ajax({
                                        url: "{{ route('master.get-kelas') }}",
                                        dataType: "json",
                                        data: {
                                            Gender: genderValue
                                        },
                                        success: function(res) {
                                            options.success(res);
                                        }
                                    })
                                }
                            }
                        }));
                    } else {
                        classDropdown.enable(false);
                        classDropdown.value("");
                        classDropdown.setDataSource([]);
                    }
                }

                // Set values untuk edit mode
                if (!e.model.isNew()) {
                    setTimeout(function() {
                        Promise.all([
                            e.container.find('input[name="semester_id"]').data(
                                "kendoDropDownList").dataSource.read(),
                            e.container.find('input[name="Course_Id"]').data(
                                "kendoDropDownList").dataSource.read(),
                            e.container.find('input[name="Gender"]').data("kendoDropDownList")
                            .dataSource.read()
                        ]).then(function() {

                            // Set semester - gabungkan Thajaran_Id dan Term_Id
                            if (e.model.Thajaran_Id && e.model.Term_Id) {
                                var semesterValue = e.model.Thajaran_Id + '/' + e.model.Term_Id;
                                var semesterDdl = e.container.find('input[name="semester_id"]')
                                    .data("kendoDropDownList");
                                semesterDdl.value(semesterValue);
                                console.log("Semester set:", semesterValue, "Text:", semesterDdl
                                    .text());
                            }

                            // Set course
                            if (e.model.Course_Id) {
                                e.container.find('input[name="Course_Id"]').data(
                                    "kendoDropDownList").value(e.model.Course_Id);
                            }

                            // Set gender dan trigger change untuk kelas
                            if (e.model.Gender) {
                                var genderDdl = e.container.find('input[name="Gender"]').data(
                                    "kendoDropDownList");
                                genderDdl.value(e.model.Gender);
                                genderDdl.trigger('change');

                                setTimeout(function() {
                                    if (e.model.Index_Class_Id) {
                                        e.container.find('input[name="Index_Class_Id"]')
                                            .data("kendoDropDownList").value(e.model
                                                .Index_Class_Id);
                                    }
                                }, 1000);
                            }
                        });
                    }, 500);
                }
            },
            dataBinding: function() {
                record = (this.dataSource.page() - 1) * this.dataSource.pageSize();
            },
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
            var id = dataItem.Course_Offered_Id;
            confirmIt(`Yakin ingin hapus Course, Akan menghapus semua data yang berkaitan ${dataItem.Course_Code}?`, () => {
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
                        showToast('error', "Gagal hapus data: check apakah ada data yang berkaitan ");
                    }
                });
            });
        }

        function onChangeSearchParameter() {
            var grid = $("#dataCourse").data("kendoGrid");
            grid.dataSource.read();
        }
    </script>
@endpush
