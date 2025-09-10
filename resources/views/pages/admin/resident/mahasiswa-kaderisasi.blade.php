@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-4 text-gray-800">Resident Kaderisasi</h1>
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
    <div id="dataMahasiswaOffered"></div>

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
            </ul>
            <div>
                <div class="detailGrid"></div>
            </div>
        </div>
    </script>
@endsection

@push('js')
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
        var getdataMahasiswaOffered = new kendo.data.DataSource({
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
                        url: "{{ route('resident.mahasiswa.ringkasanKaderisasiResident') }}",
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
            },
            schema: {
                data: "data",
                total: "recordsTotal",
                model: {
                    id: "nim",
                }
            },
            pageSize: 10,
        });
        $('#dataMahasiswaOffered').kendoGrid({
            dataSource: getdataMahasiswaOffered,
            columns: [{
                    field: "no",
                    title: "No",
                    width: 60
                },
                {
                    field: "nim",
                    title: "NIM",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "nama_mahasiswa",
                    title: "Nama",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "total_kegiatan",
                    title: "Total Kegiatan",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "total_sesi_hadir",
                    title: "Total Sesi Hadir",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
                {
                    field: "persen_kehadiran",
                    title: "Persen Kehadiran",
                    headerAttributes: {
                        style: "text-align: center"
                    }
                },
            ],
            toolbar: [{
                template: kendo.template($("#template").html())
            }],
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


        function onChangeSearchParameter() {
            var grid = $("#dataMahasiswaOffered").data("kendoGrid");
            grid.dataSource.read();
        }

        var detailRow;

        function detailInit(e) {
            detailRow = e.detailRow;
            detailRow.find(".detailTabstrip").kendoTabStrip({});
            var programDetail = new kendo.data.DataSource({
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
                        options.data.nim = e.data.nim;
                        $.ajax({
                            url: "{{ route('resident.mahasiswa.detailKaderisasiResident') }}",
                            data: {
                                nim: e.data.nim,
                                termyear: termyearValue,
                                angkatan_id: angkatanValue
                            },
                            dataType: "json",
                            success: function(res) {
                                options.success(res);
                            }
                        })
                    },
                },
                schema: {
                    data: "data",
                    total: "recordsTotal",
                    model: {
                        id: "nim",
                    }
                },
                pageSize: 10,
                serverPaging: true,
                serverSorting: true
            });


            detailRow.find(".detailGrid").kendoGrid({
                dataSource: programDetail,
                columns: [{
                        field: "no",
                        title: "No",
                        width: 45
                    },
                    {
                        field: "kegiatan",
                        title: "Nama Program",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "nama_sesi",
                        title: "Sesi",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Jam",
                        title: "Jam Kegiatan",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                    {
                        field: "Is_Hadir",
                        title: "Hadir",
                        headerAttributes: {
                            style: "text-align: center"
                        },
                        attributes: {
                            style: "text-align: center"
                        },
                        template: function(dataItem) {
                            if (dataItem.Is_Hadir == 1) {
                                return '<span class="badge badge-success">Hadir</span>';
                            } else {
                                return '<span class="badge badge-danger">Tidak Hadir</span>';
                            }
                        }
                    }, {
                        field: "Catatan",
                        title: "Catatan",
                        headerAttributes: {
                            style: "text-align: center"
                        }
                    },
                ],
                pageSize: 10,
                noRecords: true,
                sortable: true,
                pageable: {
                    numeric: false,
                    input: true,
                    refresh: true,
                    pageSizes: true,
                },
            })
        }
    </script>
@endpush
