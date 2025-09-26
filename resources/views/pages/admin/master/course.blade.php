@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Mata Kuliah Management</h1>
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
            <label for="Course_Code">Kode Matakuliah</label>
        </div>
        <div data-container-for="Course_Code" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Course_Code" data-bind="value:Course_Code" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Course_Code"></span>
        </div>
        <div class="k-edit-label">
            <label for="Name_Of_Course">Nama Matakuliah</label>
        </div>
        <div data-container-for="Name_Of_Course" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Name_Of_Course" data-bind="value:Name_Of_Course" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Name_Of_Course"></span>
        </div>
        <div class="k-edit-label">
            <label for="Name_Of_English">Mata Kuliah Inggris</label>
        </div>
        <div data-container-for="Name_Of_English" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Name_Of_English" data-bind="value:Name_Of_English" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Name_Of_English"></span>
        </div>
    </script>
    <script>

        var getDataCourse = new kendo.data.DataSource({
            transport: {
                read: function(options) {
                    $.ajax({
                        url: "{{ route('master.course-mstr.data') }}",
                        type: "GET",
                        data: options.data,
                        dataType: "json",
                        success: function(res) {
                            options.success(res);
                        },
                        error: function(xhr, status, error) {
                            options.error(xhr, status, error);
                        }
                    });
                },
                create: function(options) {
                    $.ajax({
                        url: "{{ route('master.course-mstr.store') }}",
                        type: "POST",
                        data: {
                            Course_Code: options.data.Course_Code,
                            Name_Of_Course: options.data.Name_Of_Course,
                            Name_Of_English: options.data.Name_Of_English,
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
                    $.ajax({
                        url: "{{ route('master.course-mstr.update') }}",
                        type: "POST",
                        data: {
                            Course_Id: options.data.Course_Id,
                            Course_Code: options.data.Course_Code,
                            Name_Of_Course: options.data.Name_Of_Course,
                            Name_Of_English: options.data.Name_Of_English,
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
                    id: "Course_Id",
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
                    field: "Name_Of_English",
                    title: "Nama Course Inggris",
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
            var id = dataItem.Course_Id;
            confirmIt(`Yakin ingin hapus Course ${dataItem.Course_Code}?`, () => {
                $.ajax({
                    url: "{{ route('master.course-mstr.delete') }}",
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
                            showToast('error', res.message || "Gagal hapus data: check apakah ada data yang berkaitan");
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
