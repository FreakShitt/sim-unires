@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Resident Management</h1>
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
    <div id="dataMahasiswa"></div>

    <script id="template" type="text/x-kendo-template">
                    <span class="k-textbox k-grid-search k-display-flex">
                        <input autocomplete="off" placeholder="Search..." title="Search..." class="k-input">
                        <span class="k-input-icon"></span>
                    </span>
    </script>
    <script id="syncMahasiswa" type="text/x-kendo-template">
    <button type="button" class="k-button k-primary" id="syncMahasiswaBtn">
        Sync Mahasiswa
    </button>
    </script>
@endsection

@push('js')
    <script type="text/x-kendo-template" id="editPopupTemplate">
        <div class="k-edit-label">
            <label for="email">Email UMY</label>
        </div>
        <div data-container-for="email" class="k-edit-field">
            <input type="text" class="k-input k-textbox" style="width:100%" name="email" data-bind="value:email" validationMessage="Field tidak boleh kosong" required>
            <small class="form-text text-muted">Pastikan Email UMY benar</small>
            <span class="k-invalid-msg" data-for="email"></span>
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
        var getdataMahasiswa = new kendo.data.DataSource({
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
                        url: "{{ route('resident.mahasiswa.data') }}",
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
                update: function(options) {
                    $.ajax({
                        url: "{{ route('resident.mahasiswa.update') }}",
                        type: "POST",
                        data: {
                            id: options.data.id,
                            email: options.data.email,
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
                            options.error(xhr, status, error);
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
        $('#dataMahasiswa').kendoGrid({
            dataSource: getdataMahasiswa,
            columns: [{
                    field: "no",
                    title: "No",
                    width: 60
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
                template: kendo.template($("#syncMahasiswa").html())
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
            var grid = $("#dataMahasiswa").data("kendoGrid");
            grid.dataSource.read();
        }


        $(document).on('click', '#syncMahasiswaBtn', function(e) {
            e.preventDefault();

            var angkatan_id = $('#angkatanSelect').val();
            if (angkatan_id == '') {
                showSwal(
                    'error',
                    'Sinkronisasi Gagal',
                    'Silahkan pilih angkatan terlebih dahulu'
                );
                return;
            }
            syncMahasiswaAll(angkatan_id);

        });

        function syncMahasiswaAll(angkatan_id) {
            Swal.fire({
                title: 'Konfirmasi Sinkronisasi',
                html: `
            <div class="confirm-sync-content">
                <p>Apakah Anda yakin ingin melakukan sinkronisasi data mahasiswa?</p>
                <small class="text-muted mt-2 d-block">
                    Proses ini akan berjalan di background dan memperbarui data moodle mahasiswa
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
                    performSyncAll(angkatan_id);
                }
            });
        }

        function performSyncAll(angkatan_id) {
            showLoading('Memulai proses sinkronisasi...');

            $.ajax({
                url: "{{ route('resident.mahasiswa.syncmahasiswaall') }}",
                type: "GET",
                data: {
                    angkatan_id: angkatan_id,
                    _token: "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(res) {
                    if (res.success && res.job_id) {
                        // Start polling for job status
                        pollJobStatus(res.job_id);
                    } else {
                        hideLoading();
                        showSwal('error', 'Gagal', res.message || 'Terjadi kesalahan');
                    }
                },
                error: function(xhr, status, error) {
                    hideLoading();
                    showSwal('error', 'Gagal', 'Terjadi kesalahan saat memulai sinkronisasi');
                }
            });
        }

        let syncPollingInterval = null;

        function pollJobStatus(jobId) {
            // Clear any existing polling
            if (syncPollingInterval) {
                clearInterval(syncPollingInterval);
            }

            // Update loading message
            showLoading('Proses sinkronisasi sedang berjalan di background...');

            // Poll every 3 seconds
            syncPollingInterval = setInterval(function() {
                $.ajax({
                    url: "{{ route('resident.mahasiswa.checksyncstatus') }}", // Tambahkan route ini
                    type: "GET",
                    data: {
                        job_id: jobId,
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: "json",
                    success: function(res) {
                        if (res.status === 'completed') {
                            // Job completed
                            clearInterval(syncPollingInterval);
                            hideLoading();

                            if (res.success && res.result) {
                                showSuccessResult(res.result);
                            } else {
                                showSwal('error', 'Gagal', 'Proses selesai tapi ada kesalahan');
                            }

                        } else if (res.status === 'failed') {
                            // Job failed
                            clearInterval(syncPollingInterval);
                            hideLoading();
                            showSwal('error', 'Sinkronisasi Gagal', res.message || 'Terjadi kesalahan');

                        } else if (res.status === 'running') {
                            // Still running, continue polling
                            console.log('Job masih berjalan...');
                        }
                    },
                    error: function() {
                        clearInterval(syncPollingInterval);
                        hideLoading();
                        showSwal('error', 'Error', 'Terjadi kesalahan saat mengecek status');
                    }
                });
            }, 3000); // Poll every 3 seconds
        }

        function showSuccessResult(result) {
            let detailsHtml = '';

            if (result.total) {
                detailsHtml += `<div class="sync-result-details">
            <div class="alert alert-info mt-3">
                <strong>Total data yang disinkronkan:</strong> ${result.total} record
            </div>`;
            }

            if (result.log) {
                let logHtml = "";
                Object.keys(result.log).forEach(key => {
                    if (result.log[key] && result.log[key].length > 0) {
                        logHtml += `<div class="mb-2">
                    <strong>${key}</strong> :
                    <pre class="small">${Array.isArray(result.log[key]) ? result.log[key].join(', ') : result.log[key]}</pre>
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
                result.message || 'Data mahasiswa berhasil disinkronkan',
                detailsHtml
            ).then(() => {
                if (typeof onChangeSearchParameter === 'function') {
                    onChangeSearchParameter();
                }
            });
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
                url: "{{ route('resident.mahasiswa.syncmahasiswa1') }}",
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
