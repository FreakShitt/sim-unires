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
    <h1 class="h3 mb-4 text-gray-800">Kelas Management</h1>
    <hr class="sidebar-divider">
    <div id="dataKelas"></div>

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
            <label for="Name_Class">Kelas</label>
        </div>
        <div data-container-for="Name_Class" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Name_Class" data-bind="value:Name_Class" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Name_Class"></span>
        </div>
        <div class="k-edit-label">
            <label for="Angkatan_Id">Angkatan</label>
        </div>
        <div data-container-for="Angkatan_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Angkatan_Id" data-bind="value:Angkatan_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Angkatan_Id"></span>
        </div>
        <div class="k-edit-label">
            <label for="Gedung">Gedung</label>
        </div>
        <div data-container-for="Gedung" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Gedung" data-bind="value:Gedung" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Gedung"></span>
        </div>
        <div class="k-edit-label">
            <label for="Lantai">Lantai</label>
        </div>
        <div data-container-for="Lantai" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Lantai" data-bind="value:Lantai" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Lantai"></span>
        </div>
        <div class="k-edit-label">
            <label for="Gender">Gender</label>
        </div>
        <div data-container-for="Gender" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Gender" data-bind="value:Gender" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Gender"></span>
        </div>
    </script>
    <script type="text/x-kendo-template" id="editUsrohPopupTemplate">
        <div class="k-edit-label">
            <label for="Usroh_Id">Usroh</label>
        </div>
        <div data-container-for="Usroh_Id" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Usroh_Id" data-bind="value:Usroh_Id" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Usroh_Id"></span>
        </div>
    </script>
    <script>
        $(function() {
            var getDataKelas = new kendo.data.DataSource({
                transport: {
                    read: function(options) {
                        $.ajax({
                            url: "{{ route('master.kelas.data') }}",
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
                        var gender = $('input[name="Gender"]').val();
                        var angkatan = $('input[name="Angkatan_Id"]').val();
                        var gedung = $('input[name="Gedung"]').val();
                        var lantai = $('input[name="Lantai"]').val();
                        $.ajax({
                            url: "{{ route('master.kelas.store') }}",
                            type: "POST",
                            data: {
                                Gender: gender,
                                Name_Class: options.data.Name_Class,
                                Gedung: gedung,
                                Lantai: lantai,
                                Angkatan_Id: angkatan,
                                _token: "{{ csrf_token() }}"
                            },
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil ditambahkan!');
                                    onChangeSearchParameter();
                                } else {
                                    options.success({});
                                    showToast('error', res.message ||
                                        "Gagal menambah data");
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
                                        Object.keys(errorResponse.errors).forEach(function(
                                            key) {
                                            errorMsg += "- " + errorResponse.errors[
                                                    key][0] +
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
                        var gender = $('input[name="Gender"]').val();
                        var angkatan = $('input[name="Angkatan_Id"]').val();
                        var gedung = $('input[name="Gedung"]').val();
                        var lantai = $('input[name="Lantai"]').val();
                        $.ajax({
                            url: "{{ route('master.kelas.update') }}",
                            type: "POST",
                            data: {
                                id: options.data.Index_Class_Id,
                                Gender: gender,
                                Name_Class: options.data.Name_Class,
                                Gedung: gedung,
                                Lantai: lantai,
                                Angkatan_Id: angkatan,
                                _token: "{{ csrf_token() }}"
                            },
                            dataType: "json",
                            success: function(res) {
                                if (res.success) {
                                    options.success(res.data);
                                    showToast('success', res.message ||
                                        'Data berhasil diupdate!');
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
                                        Object.keys(errorResponse.errors).forEach(function(
                                            key) {
                                            errors.push(errorResponse.errors[key][
                                                0
                                            ]);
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
                        id: "Index_Class_Id",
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
            $('#dataKelas').kendoGrid({
                dataSource: getDataKelas,
                columns: [{
                        field: "no",
                        title: "No",
                        width: 45
                    },
                    {
                        field: "Name_Class",
                        title: "Nama Kelas",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "nomor",
                        title: "Lantai",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "gedung",
                        title: "Gedung",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "GenderName",
                        title: "Gender",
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
                            updateGedungDropdown(this.value());
                        }
                    });

                    e.container.find('input[name="Gedung"]').kendoDropDownList({
                        filter: "contains",
                        dataTextField: "gedung",
                        dataValueField: "id",
                        optionLabel: "--- Pilih Gedung ---",
                        enabled: false,
                        dataSource: [],
                        change: function() {
                            updateLantaiDropdown(this.value());
                        }
                    });

                    e.container.find('input[name="Lantai"]').kendoDropDownList({
                        filter: "contains",
                        dataTextField: "nomor",
                        dataValueField: "id",
                        optionLabel: "--- Pilih Lantai ---", // Fixed: was "Pilih lantai"
                        enabled: false,
                        dataSource: []
                    });

                    function updateGedungDropdown(angkatanId) {
                        var gedungDropdown = e.container.find('input[name="Gedung"]').data(
                            "kendoDropDownList");
                        var lantaiDropdown = e.container.find('input[name="Lantai"]').data(
                            "kendoDropDownList");

                        // Reset lantai dropdown when angkatan changes
                        lantaiDropdown.enable(false);
                        lantaiDropdown.value("");
                        lantaiDropdown.setDataSource([]);

                        if (angkatanId) {
                            gedungDropdown.enable(true);
                            gedungDropdown.value(""); // Reset gedung value
                            gedungDropdown.setDataSource(new kendo.data.DataSource({
                                transport: {
                                    read: function(options) {
                                        $.ajax({
                                            url: "{{ route('master.gedung') }}",
                                            dataType: "json",
                                            data: {
                                                angkatan_id: angkatanId
                                            },
                                            success: function(res) {
                                                options.success(res);
                                                console.log(res);
                                            },
                                            error: function(xhr, status,
                                                error) {
                                                console.error('Error:',
                                                    xhr);
                                            }
                                        })
                                    }
                                }
                            }));
                        } else {
                            gedungDropdown.enable(false);
                            gedungDropdown.value("");
                            gedungDropdown.setDataSource([]);
                        }
                    }

                    function updateLantaiDropdown(gedungId) {
                        var lantaiDropdown = e.container.find('input[name="Lantai"]').data(
                            "kendoDropDownList");

                        if (gedungId) {
                            lantaiDropdown.enable(true);
                            lantaiDropdown.value(""); // Reset lantai value when gedung changes
                            lantaiDropdown.setDataSource(new kendo.data.DataSource({
                                transport: {
                                    read: function(options) {
                                        $.ajax({
                                            url: "{{ route('master.lantai') }}",
                                            dataType: "json",
                                            data: {
                                                gedung_id: gedungId
                                            },
                                            success: function(res) {
                                                options.success(res);
                                                console.log(
                                                    res
                                                ); // Added for debugging
                                            }
                                        })
                                    }
                                }
                            }));
                        } else {
                            // Important: Reset lantai when gedung is cleared
                            lantaiDropdown.enable(false);
                            lantaiDropdown.value("");
                            lantaiDropdown.setDataSource([]);
                        }
                    }

                    if (!e.model.isNew()) {
                        console.log('Edit mode - Model data:', e.model);

                        setTimeout(() => {
                            var genderDdl = e.container.find('input[name="Gender"]').data(
                                "kendoDropDownList");
                            var angkatanDdl = e.container.find('input[name="Angkatan_Id"]')
                                .data(
                                    "kendoDropDownList");

                            Promise.all([
                                genderDdl.dataSource.read(),
                                angkatanDdl.dataSource.read()
                            ]).then(() => {
                                if (e.model.Gender) {
                                    genderDdl.value(e.model.Gender);
                                }
                                if (e.model.Angkatan_Id) {
                                    angkatanDdl.value(e.model.Angkatan_Id);
                                    updateGedungDropdown(e.model.Angkatan_Id);
                                    setTimeout(() => {
                                        var gedungDdl = e.container.find(
                                            'input[name="Gedung"]').data(
                                            "kendoDropDownList");

                                        if (e.model.Gedung) {
                                            gedungDdl.value(e.model.Gedung);
                                            updateLantaiDropdown(e.model
                                                .Gedung);
                                            setTimeout(() => {
                                                var lantaiDdl = e
                                                    .container.find(
                                                        'input[name="Lantai"]'
                                                    )
                                                    .data(
                                                        "kendoDropDownList"
                                                    );

                                                if (e.model.Lantai) {
                                                    lantaiDdl.value(e
                                                        .model
                                                        .Lantai);
                                                }
                                            }, 500);
                                        }
                                    }, 500);
                                }
                            }).catch((error) => {
                                console.error('Error loading edit data:', error);
                            });

                        }, 300);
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
                var id = dataItem.Index_Class_Id;
                confirmIt(`Yakin ingin hapus kelas ${dataItem.Name_Class}?`, () => {
                    $.ajax({
                        url: "{{ route('master.kelas.delete') }}",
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

            var detailRow;

            function detailInit(e) {
                detailRow = e.detailRow;
                detailRow.find(".detailTabstrip").kendoTabStrip({});
                var parentData = e.data;
                var usrohDetail = new kendo.data.DataSource({
                    transport: {
                        read: function(options) {
                            options.data.Index_Class_Id = e.data.Index_Class_Id;
                            console.log(options.data);
                            $.ajax({
                                url: "{{ route('master.kelas.usroh.data') }}",
                                type: "GET",
                                data: options.data,
                                dataType: "json",
                                success: function(res) {
                                    options.success(res);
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
                            id: "Usroh_Offered_Class_Id"
                        },
                    },
                    pageSize: 10, // PERBAIKAN: Set default page size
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
                            field: "usroh",
                            title: "Usroh",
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
                                name: "memberInDelete",
                                iconClass: "k-icon k-i-close",
                                text: "Hapus",
                                click: hapusUsroh,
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
                    edit: function(e) {
                        var angkatanId = parentData.Angkatan_Id;
                        var gender = parentData.Gender;
                        console.log(angkatanId, gender);
                        e.container.find('input[name="Usroh_Id"]').kendoDropDownList({
                            filter: "contains",
                            dataTextField: "usroh",
                            dataValueField: "id",
                            optionLabel: "--- Pilih Usroh ---",
                            dataSource: {
                                transport: {
                                    read: function(options) {
                                        $.ajax({
                                            url: "{{ route('master.usroh') }}",
                                            dataType: "json",
                                            data: {
                                                Angkatan_Id: angkatanId,
                                                Gender: gender
                                            },
                                            success: function(res) {
                                                options.success(res);
                                            }
                                        })
                                    }
                                }
                            }
                        });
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
                        template: $("#editUsrohPopupTemplate").html(),
                    }
                })
            }

            function onChangeSearchParameter() {
                var grid = $("#dataKelas").data("kendoGrid");
                grid.dataSource.read();
            }

            function hapusUsroh(e) {
                e.preventDefault();

                var grid = $(e.currentTarget).closest(".k-grid").data("kendoGrid");
                var dataItem = grid.dataItem($(e.currentTarget).closest("tr"));
                var id = dataItem.Usroh_Offered_Class_Id;

                confirmIt(`Yakin ingin hapus usroh ${dataItem.usroh}?`, () => {
                    $.ajax({
                        url: "{{ route('master.kelas.usroh.delete') }}",
                        type: "POST",
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
                        dataType: "json",
                        success: function(res) {
                            if (res.success) {
                                showToast('success', res.message || 'Data berhasil dihapus!');
                                detailRow.find(".usrohGrid").data("kendoGrid")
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

        })
    </script>
@endpush
