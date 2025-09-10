@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Dosen - Course Management</h1>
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
    <div class="row">
        <div class="col-md-2">
            <label for="genderSelect">Gender</label>
        </div>
        <div class="col-md-3">
            <select id="genderSelect" class="form-control">
            </select>
        </div>
    </div>
    <hr class="sidebar-divider">
    <div id="dataDosenCourse"></div>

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
            <label for="termyear">Semester</label>
        </div>
        <div data-container-for="termyear" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="termyear" data-bind="value:termyear" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="termyear"></span>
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
            <label for="Index_Class_Id">Kelas</label>
        </div>
        <div data-container-for="Index_Class_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Index_Class_Id" data-bind="value:Index_Class_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Index_Class_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Dosen_Id">Dosen</label>
        </div>
        <div data-container-for="Dosen_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Dosen_Id" data-bind="value:Dosen_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Dosen_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Course_Offered_Id">Mata Kuliah</label>
        </div>
        <div data-container-for="Course_Offered_Id" class="k-edit-field">
            <input type="number" class="k-input k-textbox" style="width:80%" name="Course_Offered_Id" data-bind="value:Course_Offered_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Course_Offered_Id"></span>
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
                        $('#genderSelect').kendoDropDownList({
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
                                onChangeSearchParameter();
                            }
                        });

                    }
                })
            }
        });
        var getdataDosenCourse = new kendo.data.DataSource({
            transport: {
                read: function(options) {
                    var termyearDropdown = $("#termyearSelect").data("kendoDropDownList");
                    var angkatanDropdown = $("#angkatanSelect").data("kendoDropDownList");
                    var genderDropdown = $("#genderSelect").data("kendoDropDownList");
                    var termyearValue = termyearDropdown ? termyearDropdown.value() : null;
                    var angkatanValue = angkatanDropdown ? angkatanDropdown.value() : null;
                    var genderValue = genderDropdown ? genderDropdown.value() : null;
                    if (!termyearValue && !angkatanValue && !genderValue) {
                        options.success({
                            data: [],
                            recordsTotal: 0
                        });
                        return;
                    }

                    options.data.termyear = termyearValue;
                    options.data.angkatan_id = angkatanValue;
                    options.data.gender = genderValue;
                    $.ajax({
                        url: "{{ route('master.course-dosen.data') }}",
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
                    });
                },
                create: function(options) {
                    var dosen = $('input[name="Dosen_Id"]').val();
                    var course = $('input[name="Course_Offered_Id"]').val();
                    $.ajax({
                        url: "{{ route('master.course-dosen.store') }}",
                        type: "POST",
                        data: {
                            Dosen_Id: dosen,
                            Course_Offered_Id: course,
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
                // non aktif
                update: function(options) {
                    var gender = $('input[name="Gender"]').val();
                    $.ajax({
                        url: "{{ route('master.dosen.update') }}",
                        type: "POST",
                        data: {
                            Dosen_Id: options.data.Dosen_Id,
                            Gender: gender,
                            Nama: options.data.Nama,
                            NoHp: options.data.NoHp,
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
                    id: "Dosen_Course_Id",
                }
            },
            pageSize: 10
        });
        $('#dataDosenCourse').kendoGrid({
            dataSource: getdataDosenCourse,
            columns: [{
                    field: "no",
                    title: "No",
                    width: 45
                },
                {
                    field: "CourseName",
                    title: "Course",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Nama",
                    title: "Nama Dosen",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Name_Class",
                    title: "Kelas",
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
                        name: "customDelete",
                        iconClass: "k-icon k-i-close",
                        text: "", // Kosongkan text untuk icon-only
                        click: hapusData,
                        attributes: {
                            title: "Hapus Data" // Tooltip
                        }
                    }, {
                        name: "customEnroll",
                        text: "Enroll",
                        click: enrollDosen,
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

                e.container.find('input[name="termyear"]').kendoDropDownList({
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
                    },
                    change: function() {
                        checkAndUpdateCourse();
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
                    },
                    change: function() {
                        checkAndUpdateCourse();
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
                        checkAndUpdateCourse();
                    }
                });

                e.container.find('input[name="Index_Class_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Name_Class",
                    dataValueField: "Index_Class_Id",
                    optionLabel: "--- Pilih Kelas ---",
                    enabled: false,
                    dataSource: [],
                    change: function() {
                        checkAndUpdateCourse();
                    }
                });

                e.container.find('input[name="Dosen_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Nama",
                    dataValueField: "Dosen_Id",
                    optionLabel: "--- Pilih Kelas ---",
                    enabled: false,
                    dataSource: []
                });

                e.container.find('input[name="Course_Offered_Id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Name_Of_Course",
                    dataValueField: "Course_Offered_Id",
                    optionLabel: "--- Pilih Mata Kuliah ---",
                    enabled: false,
                    dataSource: []
                });

                function checkAndUpdateCourse() {
                    var termYear = e.container.find('input[name="termyear"]').data("kendoDropDownList").value();
                    var angkatan = e.container.find('input[name="Angkatan_Id"]').data("kendoDropDownList")
                        .value();
                    var indexClass = e.container.find('input[name="Index_Class_Id"]').data("kendoDropDownList")
                        .value();
                    var gender = e.container.find('input[name="Gender"]').data("kendoDropDownList").value();

                    // Check if all 4 required values are filled
                    if (termYear && angkatan && indexClass && gender) {
                        updateCourseDropdown(termYear, angkatan, indexClass, gender);
                    } else {
                        // Reset course dropdown if any required value is missing
                        var courseDropdown = e.container.find('input[name="Course_Offered_Id"]').data(
                            "kendoDropDownList");
                        courseDropdown.enable(false);
                        courseDropdown.value("");
                        courseDropdown.setDataSource([]);
                    }
                }

                function updateClassDropdown(genderValue) {
                    var classDropdown = e.container.find('input[name="Index_Class_Id"]').data(
                        "kendoDropDownList");
                    var dosenDropdown = e.container.find('input[name="Dosen_Id"]').data(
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

                        dosenDropdown.enable(true);
                        dosenDropdown.setDataSource(new kendo.data.DataSource({
                            transport: {
                                read: function(options) {
                                    $.ajax({
                                        url: "{{ route('master.get-dosen') }}",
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

                        dosenDropdown.enable(false);
                        dosenDropdown.value("");
                        dosenDropdown.setDataSource([]);
                    }
                }

                function updateCourseDropdown(termYear, angkatan, indexClass, gender) {
                    var courseDropdown = e.container.find('input[name="Course_Offered_Id"]').data(
                        "kendoDropDownList");
                    courseDropdown.enable(true);
                    courseDropdown.setDataSource(new kendo.data.DataSource({
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.get-course-offered') }}",
                                    dataType: "json",
                                    data: {
                                        termyear: termYear,
                                        Angkatan_Id: angkatan,
                                        Index_Class_Id: indexClass,
                                        Gender: gender
                                    },
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }));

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
            var id = dataItem.Dosen_Course_Id;
            confirmIt(`Yakin ingin hapus Dosen ${dataItem.Nama} Mata Kuliah ${dataItem.CourseName} ?`, () => {
                $.ajax({
                    url: "{{ route('master.course-dosen.delete') }}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(res) {
                        if (res.success) {
                            showToast('success', res.message || 'Data berhasil dihapus!');
                            onChangeSearchParameter()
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
            var grid = $("#dataDosenCourse").data("kendoGrid");
            grid.dataSource.read();
        }

        function enrollDosen(e) {
            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
            var Course_Offered_Id = dataItem.Course_Offered_Id;
            var Dosen_Id = dataItem.Dosen_Id;
            var Short_Name_Moodle = dataItem.Short_Name_Moodle;
            var Index_Class_Id = dataItem.Index_Class_Id;
            var Course_Moodle_Id = dataItem.Course_Moodle_Id;

            if (Course_Moodle_Id == null) {
                showSwal(
                    'error',
                    'Enroll Gagal',
                    'Enroll gagal dilakukan karena shortname masih kosong'
                );
                return;
            }

            confirmEnrollDosen(Course_Offered_Id, Dosen_Id, Short_Name_Moodle, Index_Class_Id, Course_Moodle_Id);
        }

        function confirmEnrollDosen(Course_Offered_Id, Dosen_Id, Short_Name_Moodle, Index_Class_Id, Course_Moodle_Id) {
            Swal.fire({
                title: 'Konfirmasi Enroll',
                html: `<div class="confirm-sync-content"><p>Apakah Anda yakin ingin melakukan enroll ?</p></div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Sinkronkan!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    performEnrollDosen(Course_Offered_Id, Dosen_Id, Short_Name_Moodle, Index_Class_Id,
                        Course_Moodle_Id);
                }
            })
        }

        function performEnrollDosen(Course_Offered_Id, Dosen_Id, Short_Name_Moodle, Index_Class_Id, Course_Moodle_Id) {
            showLoading('Memulai proses sinkronisasi...');
            $.ajax({
                url: "{{ route('master.dosen.enrollDosen') }}",
                type: "GET",
                data: {
                    Dosen_Id: Dosen_Id,
                    Course_Offered_Id: Course_Offered_Id,
                    Short_Name_Moodle: Short_Name_Moodle,
                    Index_Class_Id: Index_Class_Id,
                    Course_Moodle_Id: Course_Moodle_Id,
                    _token: "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(res) {
                    hideLoading();
                    if (res.success) {
                        onChangeSearchParameter();
                        showSwal('success', 'Berhasil', res.message || 'Data berhasil dienroll')
                    } else {
                        onChangeSearchParameter();
                        showSwal('error', 'Gagal', res.message || 'Terjadi Kesalahan Server')
                    }
                },
                error: function() {
                    hideLoading();
                    showSwal('error', 'Gagal', 'Terjadi kesalahan server');
                    onChangeSearchParameter();
                }
            })
        }
    </script>
@endpush
