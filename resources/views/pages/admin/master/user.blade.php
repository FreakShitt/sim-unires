@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">User Management</h1>

    <div id="dataUser"></div>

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
            <label for="staff_id">Staff</label>
        </div>
        <div data-container-for="staff_id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="staff_id" data-bind="value:staff_id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="staff_id"></span>
        </div>
        <div class="k-edit-label">
            <label for="role_id">Role</label>
        </div>
        <div data-container-for="role_id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="role_id" data-bind="value:role_id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="role_id"></span>
        </div>
    </script>
    <script>
        var getDataUser = new kendo.data.DataSource({
            transport: {
                read: function(options) {
                    $.ajax({
                        url: "{{ route('master.user.data') }}",
                        type: "GET",
                        data: options.data,
                        dataType: "json",
                        success: function(res) {
                            options.success(res);
                        }
                    });
                },
                create: function(options) {
                    $.ajax({
                        url: "{{ route('master.user.store') }}",
                        type: "POST",
                        data: {
                            staff_id: options.data.staff_id,
                            role_id: options.data.role_id,
                            _token: "{{ csrf_token() }}"
                        },
                        dataType: "json",
                        success: function(res) {
                            if (res.success) {
                                options.success(res.data);
                                showToast('success', res.message || 'Data berhasil ditambahkan!');
                                $("#dataUser").data("kendoGrid").dataSource.read();
                            } else {
                                options.error(res);
                                showToast('error', res.message || "Gagal menambah data");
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
                                showToast('error', errorMsg);
                            } catch (e) {
                                showToast('error', "Gagal menambah data: " + error);
                            }
                        }
                    });
                },
            },
            schema: {
                data: "data",
                total: "recordsTotal",
                model: {
                    id: "user_role_id",
                    fields: {
                        user_role_id: {
                            editable: false,
                            nullable: true
                        },
                        staff_id: {
                            field: "staff_id",
                            type: "string",
                            validation: {
                                required: true
                            }
                        },
                        role_id: {
                            field: "role_id",
                            type: "string",
                            validation: {
                                required: true
                            }
                        }
                    }
                }
            },
            pageSize: 10,
            requestStart: function() {
                kendo.ui.progress($("#dataUser"), true);
            },
            requestEnd: function() {
                kendo.ui.progress($("#dataUser"), false);
            }
        });
        $('#dataUser').kendoGrid({
            dataSource: getDataUser,
            columns: [{
                    field: "no",
                    title: "No",
                    width: 45
                },
                {
                    field: "name",
                    title: "Name",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "role_name",
                    title: "Role",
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
                        name: "customDelete",
                        iconClass: "k-icon k-i-close",
                        text: "Hapus",
                        click: hapusData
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

                e.container.find('input[name="staff_id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "name",
                    dataValueField: "id",
                    optionLabel: "--- Pilih Staff ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.user.data-staff') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }
                });

                e.container.find('input[name="role_id"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "Name",
                    dataValueField: "Role_Id",
                    optionLabel: "--- Pilih Role ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.user.data-role') }}",
                                    dataType: "json",
                                    success: function(res) {
                                        options.success(res);
                                    }
                                })
                            }
                        }
                    }

                });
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
            var id = dataItem.user_role_id;
            confirmIt(`Yakin ingin hapus user ${dataItem.name}?`, () => {
                $.ajax({
                    url: "{{ route('master.user.delete') }}",
                    type: "POST",
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(res) {
                        if (res.success) {
                            showToast('success', res.message || 'Data berhasil dihapus!');
                            $("#dataUser").data("kendoGrid").dataSource.read();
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
    </script>
@endpush
