@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Dosen Management</h1>
    <hr class="sidebar-divider">
    <div id="dataDosen"></div>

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
            <label for="Nama">Nama Lengkap</label>
        </div>
        <div data-container-for="Nama" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Nama" data-bind="value:Nama" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Nama"></span>
        </div>
        <div class="k-edit-label">
            <label for="NoHp">NoHp</label>
        </div>
        <div data-container-for="NoHp" class="k-edit-field">
            <input type="number" class="k-input k-textbox" style="width:80%" name="NoHp" data-bind="value:NoHp" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="NoHp"></span>
        </div>
        <div class="k-edit-label">
            <label for="Gender">Gender</label>
        </div>
        <div data-container-for="Gender" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Gender" data-bind="value:Gender" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Gender"></span>
        </div>
        <div class="k-edit-label">
            <label for="Is_Umy">Dosen</label>
        </div>
        <div data-container-for="Is_Umy" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Is_Umy" data-bind="value:Is_Umy" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Is_Umy"></span>
        </div>
        <div class="k-edit-label">
            <label for="Email">Email</label>
        </div>
        <div data-container-for="Email" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:80%" name="Email" data-bind="value:Email" validationMessage="Field tidak boleh kosong" required>
            <span class="k-invalid-msg" data-for="Email"></span>
            <small class="form-text text-muted">Jika dosen umy, pastikan menggunakan email umy</small>
        </div>
    </script>
    <script>
        var getdataDosen = new kendo.data.DataSource({
            transport: {
                read: function(options) {
                    $.ajax({
                        url: "{{ route('master.dosen.data') }}",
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
                    var TypeDosen = $('input[name="Is_Umy"]').val();
                    $.ajax({
                        url: "{{ route('master.dosen.store') }}",
                        type: "POST",
                        data: {
                            Gender: gender,
                            Nama: options.data.Nama,
                            NoHp: options.data.NoHp,
                            Is_Umy: TypeDosen,
                            Email: options.data.Email,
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
                    var gender = $('input[name="Gender"]').val();
                    var TypeDosen = $('input[name="Is_Umy"]').val();
                    $.ajax({
                        url: "{{ route('master.dosen.update') }}",
                        type: "POST",
                        data: {
                            Dosen_Id: options.data.Dosen_Id,
                            Gender: gender,
                            Nama: options.data.Nama,
                            NoHp: options.data.NoHp,
                            Is_Umy: TypeDosen,
                            Email: options.data.Email,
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
                    id: "Dosen_Id",
                }
            },
            pageSize: 10,
            requestStart: function() {
                kendo.ui.progress($("#dataDosen"), true);
            },
            requestEnd: function() {
                kendo.ui.progress($("#dataDosen"), false);
            }
        });
        $('#dataDosen').kendoGrid({
            dataSource: getdataDosen,
            columns: [{
                    field: "no",
                    title: "No",
                    width: 45
                },
                {
                    field: "Nama",
                    title: "Nama",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "NoHp",
                    title: "NoHp",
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
                    field: "Email",
                    title: "Email",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Username",
                    title: "Username",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Password",
                    title: "Password",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "Dosen_Moodle_Id",
                    title: "Moodle Id",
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
                    }, {
                        name: "customSync",
                        text: "Sync", // Kosongkan text untuk icon-only
                        click: SyncDosen,
                        attributes: {
                            title: "Sync" // Tooltip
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

                e.container.find('input[name="Is_Umy"]').kendoDropDownList({
                    filter: "contains",
                    dataTextField: "label",
                    dataValueField: "value",
                    optionLabel: "--- Pilih Type ---",
                    dataSource: {
                        transport: {
                            read: function(options) {
                                $.ajax({
                                    url: "{{ route('master.type-dosen') }}",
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
            var id = dataItem.Dosen_Id;
            confirmIt(`Yakin ingin hapus Dosen ${dataItem.Nama}?`, () => {
                $.ajax({
                    url: "{{ route('master.dosen.delete') }}",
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
            var grid = $("#dataDosen").data("kendoGrid");
            grid.dataSource.read();
        }


        function SyncDosen(e) {
            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));
            console.log(dataItem);
            var Email = dataItem.Email;
            var Dosen_Id = dataItem.Dosen_Id;
            if (Email == null) {
                showSwal(
                    'error',
                    'Sync Gagal',
                    'Sync gagal dilakukan karena email masih kosong'
                );
                return;
            }
            performSyncDosen(Dosen_Id);
        }

        function performSyncDosen(Dosen_Id) {
            Swal.fire({
                title: 'Konfirmasi Sinkronisasi',
                html: `
                    <div class="confirm-sync-content">
                        <p>Apakah Anda yakin ingin melakukan sinkronisasi ?</p>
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
                    performSyncDosen(Dosen_Id);
                }
            });
        }

        function performSyncDosen(Dosen_Id) {
            showLoading('Memulai proses sinkronisasi...');
            $.ajax({
                url: "{{ route('master.dosen.syncdosen') }}",
                type: "GET",
                data: {
                    Dosen_Id: Dosen_Id,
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
    </script>
@endpush
