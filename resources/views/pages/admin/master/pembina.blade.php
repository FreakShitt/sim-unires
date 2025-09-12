@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Pembina Management</h1>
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

        var getDataCourse = new kendo.data.DataSource({
            transport: {
                read: function(options) {
                    var angkatanDropdown = $("#angkatanSelect").data("kendoDropDownList");
                    var angkatanValue = angkatanDropdown ? angkatanDropdown.value() : null;
                    if (!angkatanValue) {
                        options.success({
                            data: [],
                            recordsTotal: 0
                        });
                        return;
                    }
                    options.data.angkatan_id = angkatanValue;
                    $.ajax({
                        url: "{{ route('master.pembinaan.data') }}",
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
                    id: "id",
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
                    field: "nama",
                    title: "Nama",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "email",
                    title: "Email",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "usroh",
                    title: "Usroh",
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
                    field: "user_moodle_id",
                    title: "User Moodle id",
                    headerAttributes: {
                        style: "text-align: center"
                    },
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
                            edit: "email",
                            update: "Simpan",
                            cancel: "Batal"
                        },
                        iconClass: "k-icon k-i-edit",
                        attributes: {
                            title: "Edit Data" // Tooltip
                        }
                    }, {
                        name: "customSync",
                        iconClass: "k-icon k-i-refresh",
                        text: "Sync",
                        click: syncMahasiswa1,
                    }]
                }
            ],
            toolbar: [{
                template: kendo.template($("#template").html())
            }],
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

        function syncMahasiswa1(e) {
            var dataItem = this.dataItem($(e.currentTarget).closest("tr"));

            if (!dataItem || !dataItem.nim) {
                showSwal('error', 'Error', 'Data mahasiswa tidak ditemukan atau NIM kosong');
                return;
            }

            // SWEETALERT CONFIRM DIALOG
            Swal.fire({
                title: 'Konfirmasi Sinkronisasi',
                html: `
                    <div class="confirm-sync-content">
                        <p>Apakah Anda yakin ingin melakukan sinkronisasi data mahasiswa?</p>
                        <div class="student-info mt-3 p-3 bg-light rounded">
                            <strong>NIM:</strong> ${dataItem.nim}<br>
                            <strong>Nama:</strong> ${dataItem.nama || 'N/A'}
                        </div>
                        <small class="text-muted mt-2 d-block">
                            Proses ini akan memperbarui data moodle mahasiswa dari sistem utama
                        </small>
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
                    // User confirmed, proceed with sync
                    performSync(dataItem.nim);
                }
            });
        }

        function performSync(nim) {
            // SHOW LOADING
            showLoading('Melakukan sinkronisasi data mahasiswa...');

            $.ajax({
                url: "{{ route('master.pembinaan.syncMahasiswa1') }}",
                type: "GET",
                data: {
                    nim: nim,
                },
                dataType: "json",
                success: function(res) {
                    hideLoading();
                    console.log(res);
                    if (res.success) {
                        let detailsHtml = '';

                        if (res.total) {
                            detailsHtml += `<div class="sync-result-details">
                        <div class="alert alert-info mt-3">
                            <strong>Total data yang disinkronkan:</strong> ${res.total} record
                        </div>`;
                        }

                        if (res.log) {
                            let logHtml = "";
                            Object.keys(res.log).forEach(key => {
                                if (res.log[key] && res.log[key].length > 0) {
                                    logHtml += `<div class="mb-2">
                                        <strong>${key}</strong> :
                                        <pre class="small">${Array.isArray(res.log[key]) ? res.log[key].join(', ') : res.log[key]}</pre>
                                    </div>`;
                                }
                            });

                            detailsHtml += `
                                <div class="sync-log mt-2">
                                    <details>
                                        <summary class="btn btn-sm btn-outline-secondary">Lihat detail log</summary>
                                        <div class="mt-2 p-2 bg-light rounded">
                                            ${logHtml}
                                        </div>
                                    </details>
                                </div>
                            `;
                        }

                        if (detailsHtml) {
                            detailsHtml += '</div>';
                        }

                        showSwal(
                            'success',
                            'Sinkronisasi Berhasil!',
                            res.message || 'Data mahasiswa berhasil disinkronkan',
                            detailsHtml
                        ).then(() => {
                            // Refresh data setelah user tutup alert
                            if (typeof onChangeSearchParameter === 'function') {
                                onChangeSearchParameter();
                            }
                        });

                    } else {
                        // ERROR RESPONSE (success: false)
                        let errorDetails = '';

                        if (res.code) {
                            errorDetails = `<div class="error-details mt-3">
                            <small class="text-muted">Error Code: ${res.code}</small>
                        </div>`;
                        }

                        showSwal(
                            'error',
                            'Sinkronisasi Gagal',
                            res.message || 'Terjadi kesalahan saat melakukan sinkronisasi',
                            errorDetails
                        );
                    }
                },
                error: function(xhr, status, error) {
                    // HIDE LOADING
                    hideLoading();

                    // AJAX ERROR
                    console.error('Sync error:', xhr.responseText);

                    let errorMessage = "Gagal melakukan sinkronisasi data";
                    let errorDetails = '';

                    try {
                        const errorResponse = JSON.parse(xhr.responseText);
                        if (errorResponse.message) {
                            errorMessage = errorResponse.message;
                        }

                        errorDetails = `<div class="error-details mt-3">
                            <small class="text-muted">
                                Status: ${xhr.status}<br>
                                Error: ${error}
                            </small>
                        </div>`;

                    } catch (e) {
                        errorDetails = `<div class="error-details mt-3">
                            <small class="text-muted">
                                HTTP ${xhr.status}: ${error}
                            </small>
                        </div>`;
                    }

                    showSwal('error', 'Error Sistem', errorMessage, errorDetails);
                }
            });
        }
    </script>
@endpush
