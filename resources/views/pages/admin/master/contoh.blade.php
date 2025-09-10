@extends('layouts._layout')
@section('pageTitle', 'Commttee Conference')
@section('content')

<style>
.modalloading {
    display:    none;
    position:   fixed;
    z-index:    1000;
    top:        0;
    left:       0;
    height:     100%;
    width:      100%;
    background: rgba( 255, 255, 255, .8 ) 
                url('http://i.stack.imgur.com/FhHRx.gif') 
                50% 50% 
                no-repeat;
}

/* When the body has the loading class, we turn
   the scrollbar off with overflow:hidden */
body.loading .modalloading {
    overflow: hidden;   
}

/* Anytime the body has the loading class, our
   modal element will be visible */
body.loading .modalloading {
    display: block;
}
    body {
        background: #ececec;
    }
    /*Hidden class for adding and removing*/
    .lds-dual-ring.hidden {
        display: none;
    }

    /*Add an overlay to the entire page blocking any further presses to buttons or other elements.*/
    .overlay {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 100vh;
        background: rgba(0,0,0,.8);
        z-index: 999;
        opacity: 1;
        transition: all 0.5s;
    }
    
    /*Spinner Styles*/
    .lds-dual-ring {
        display: inline-block;
        width: 80px;
        height: 80px;
    }
    .lds-dual-ring:after {
        content: " ";
        display: block;
        width: 64px;
        height: 64px;
        margin: 5% auto;
        border-radius: 50%;
        border: 6px solid #fff;
        border-color: #fff transparent #fff transparent;
        animation: lds-dual-ring 1.2s linear infinite;
    }
    @keyframes lds-dual-ring {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

</style>

<!-- Main content -->
<section class="content">
<div id="loader" class="lds-dual-ring hidden overlay"></div>
  <div class="row" id="icosi">
    <!-- Area Chart -->
    <div class="col-xl-11 col-lg-11">
      <div class="card shadow mb-4 isi">
        <!-- Card Body -->
        <div class="card-body">
          <h1 class="text-danger title"></h1>
          <h1 class="text-success title"><b>Mahasiswa</h1>
        </div>
      </div>
    </div>
  </div>
  <div class="row" id="icosi">
    <!-- Area Chart -->
    <div class="col-xl-11 col-lg-11">
      <div class="card shadow mb-4 isi">
        <!-- Card Body -->
        <div class="card-body">
          <div class="py-3 d-flex flex-row align-items-center justify-content-between">
          <meta name="csrf-token" content="{!! csrf_token() !!}">
          </div>

        <!-- <div class="row">
            <div class="col-md-3">
                <label for="departmentSelect">Prodi</label>
            </div>
            <div class="col-md-3">
                <select id="departmentSelect" class="form-control">
                </select>
            </div>
        </div> -->
        <div class="row">
            <div class="col-md-3">
                <label for="facultySelect">Fakultas</label>
            </div>
            <div class="col-md-3">
                <select id="facultySelect" class="form-control">
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                <label for="entryyearSelect">Angkatan</label>
            </div>
            <div class="col-md-3">
                <select id="entryyearSelect" class="form-control">
                </select>
            </div>
        </div>
          <!-- devider -->
          <hr class="sidebar-divider">

          <div id="grid" style="width:100%;" class="text-success"></div>
          <div id="ItemDelete"></div>
          <script type="text/x-kendo-template" id="windowTemplate">
              <center><p> Delete <strong></strong> ? </p>
              <center><button class="k-button" id="yesButton">Yes</button>
              <button class="k-button" id="noButton"> No</button>
          </script>

          <div id="ItemUpdatePassword"></div>
          <script type="text/x-kendo-template" id="windowupdatePasswordTemplate">
            Password Baru <input type="text"  id="inputUpdatePassword">
            <center><button class="k-button" id="updateButton">Update</button>
          </script>

          <!-- update Windows -->
      <div id="updateWindow">
            <form action="" id="updateForm" method="POST" enctype="multipart/form-data">
                {{ csrf_field() }}
                <meta name="_token" content="{!! csrf_token() !!}" />
              <div class="form-group row">
                   <label class="col-md-4 text-right">Pilih File</label>
                   <div class="col-md-5">
                        <input name="file" id="file" type="file" accept=".xls,.xlsx" />
                   </div>
              </div>
            </form>
        </div>

        </div>
      </div>
    </div>
  </div>
</section>

<script>
var token = "{{ json_decode(json_encode(session()->get('token'))) }}";
$(document).ready(function() {
    $('#loader').addClass('hidden');
    $( document ).ajaxStart(function() {
        $('#loader').removeClass('hidden')
    });
    $( document ).ajaxStop(function() {
        $('#loader').addClass('hidden');
    });

    //start department
    $("#departmentSelect").kendoDropDownList({
        filter: "startswith",
        optionLabel: "Select Prodi",
        dataTextField: "NAME_OF_DEPARTMENT",
        dataValueField: "DEPARTMENT_ID",
        dataSource: {
            transport: {
                read: function(options) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'Content-Type':'application/json'
                    },
                    dataType: 'json',
                    url: "{{ route('api.getdepartment') }}",
                    type: 'GET',
                    data: options.data,
                    success: function(res) {
                      options.success(res.data);
                    }
                })
                },
            },
        },
        index: 0,
        change: function() {
            onChangeSearchParameter();
            $("#entryyearSelect").kendoDropDownList({
                filter: "startswith",
                optionLabel: "Pilih Angkatan",
                dataTextField: "ANGKATAN_ID",
                dataValueField: "ANGKATAN_ID",
                dataSource: {
                    transport: {
                        read: function(options) {
                            $.ajax({
                            headers: {
                                'Authorization':'Bearer '+token,
                                'Content-Type':'application/json'
                            },
                            dataType: 'json',
                            url: "{{ route('api.getentryyear') }}",
                            type: 'GET',
                            data: {
                                department : $("#departmentSelect").data("kendoDropDownList").value()
                            },
                            success: function(res) {
                            options.success(res.data);
                            }
                        })
                        },
                    },
                },
                index: 0,
                change: function() {
                    onChangeSearchParameter();
                    $.ajax({
                        headers: {
                            'Authorization':'Bearer '+token,
                            'Content-Type':'application/json'
                        },
                        dataType: 'json',
                        url: "{{ route('api.seturlmoodle') }}",
                        type: 'GET',
                        data: {
                            department : $("#departmentSelect").data("kendoDropDownList").value()
                        },
                        success: function(res) {
                            console.log(res);
                        // options.success(res.data);
                        }
                    });
                }
            }).data("kendoDatePicker");
            $.ajax({
                headers: {
                    'Authorization':'Bearer '+token,
                    'Content-Type':'application/json'
                },
                dataType: 'json',
                url: "{{ route('api.seturlmoodle') }}",
                type: 'GET',
                data: {
                    department : $("#departmentSelect").data("kendoDropDownList").value()
                },
                success: function(res) {
                    console.log(res);
                // options.success(res.data);
                }
            });
        }
    }).data("kendoDatePicker");
    //end department

    //start faculty
    $("#facultySelect").kendoDropDownList({
        filter: "startswith",
        optionLabel: "Select Fakultas",
        dataTextField: "NAME_OF_FACULTY",
        dataValueField: "FACULTY_ID",
        dataSource: {
            transport: {
                read: function(options) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'Content-Type':'application/json'
                    },
                    dataType: 'json',
                    url: "{{ route('api.getfaculty') }}",
                    type: 'GET',
                    data: options.data,
                    success: function(res) {
                      options.success(res.data);
                    }
                })
                },
            },
        },
        index: 0,
        change: function() {
            onChangeSearchParameter();
            $("#entryyearSelect").kendoDropDownList({
                filter: "startswith",
                optionLabel: "Pilih Angkatan",
                dataTextField: "ANGKATAN_ID",
                dataValueField: "ANGKATAN_ID",
                dataSource: {
                    transport: {
                        read: function(options) {
                            $.ajax({
                            headers: {
                                'Authorization':'Bearer '+token,
                                'Content-Type':'application/json'
                            },
                            dataType: 'json',
                            url: "{{ route('api.getentryyearfac') }}",
                            type: 'GET',
                            data: {
                                faculty : $("#facultySelect").data("kendoDropDownList").value()
                            },
                            success: function(res) {
                            options.success(res.data);
                            }
                        })
                        },
                    },
                },
                index: 0,
                change: function() {
                    onChangeSearchParameter();
                }
            });
        }
    }).data("kendoDatePicker");
    //end faculty
    
  var windowTemplate = kendo.template($("#windowTemplate").html());
  var window = $("#ItemDelete").kendoWindow({
            title: "Are you sure you want to delete?",
            visible: false, //the window will not appear before its .open method is called
            width: "400px",
            height: "100px",
        }).data("kendoWindow");

  var windowupdatePasswordTemplate = kendo.template($("#windowupdatePasswordTemplate").html());
  var windowupdatePassword = $("#ItemUpdatePassword").kendoWindow({
            title: "Update Password",
            visible: false, //the window will not appear before its .open method is called
            width: "400px",
            height: "100px",
        }).data("kendoWindow");
  var event_id = 1;
  //start kendo grid
  var grid = $('#grid').kendoGrid({
    dataSource: {
        transport: {
            read: function(options) {
                $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'Content-Type':'application/json'
                    },
                    dataType: 'json',
                    url: "{{ route('api.getstudentfac') }}",
                    // url: "{{ url('') }}/api/master/get/all_building",
                    type: 'GET',
                    data: {
                        // department : $("#departmentSelect").data("kendoDropDownList").value(),
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                    },
                    success: function(res) {
                      options.success(res);
                        $.ajax({
                            headers: {
                                'Authorization':'Bearer '+token,
                                'Content-Type':'application/json'
                            },
                            dataType: 'json',
                            url: "{{ route('api.seturlmoodle') }}",
                            type: 'GET',
                            data: {
                                faculty : $("#facultySelect").data("kendoDropDownList").value()
                                // department : $("#departmentSelect").data("kendoDropDownList").value()
                            },
                            success: function(res) {
                                console.log(res);
                            // options.success(res.data);
                            }
                        });
                    }, error: function(xhr, ajaxOptions, thrownError) {
                            swal({
                                    title: thrownError,
                                    text: 'Error!! ' + xhr.status,
                                    type: "error",
                                    confirmButtonColor: "#02991a",
                                    confirmButtonText: "Refresh Sekarang",
                                    cancelButtonText: "Tidak, Batalkan!",
                                    closeOnConfirm: false,
                                },
                                function(isConfirm) {
                                    if (isConfirm) {
                                    window.location.reload() // submitting the form when user press yes
                                    }
                                });
                        }

                })
            }, //read
          create: function(options) {
                var faculty = $("#facultySelect").data("kendoDropDownList").value();
                $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    dataType: 'json',
                    url: "{{ route('api.createstudent') }}",
                    type: 'post',
                    data: {
                      data:options.data.models[0],
                      faculty : faculty
                    },
                    success: function(res) {
                      // console.log(res);
                    if (res.success == false) {
                        swal('Sorry',res.message.errorInfo[2],'warning');
                    }else{
                        swal('Ok','Success Adding Data','success');
                        options.success(res);
                        $('#grid').data("kendoGrid").dataSource.read();
                    }
                    }, error: function(xhr, ajaxOptions, thrownError) {
                            swal({
                                    title: thrownError,
                                    text: 'Error!! ' + xhr.status,
                                    type: "error",
                                    confirmButtonColor: "#02991a",
                                    confirmButtonText: "Refresh Serkarang",
                                    cancelButtonText: "Tidak, Batalkan!",
                                    closeOnConfirm: false,
                                },
                                function(isConfirm) {
                                    if (isConfirm) {
                                    window.location.reload(true) // submitting the form when user press yes
                                    }
                                });
                        }

                })
            }, //create
          update: function(options) {
                $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    dataType: 'json',
                    url: "{{ route('api.updatestudent') }}",
                    type: 'post',
                    data: {
                      data:options.data.models[0],
                    },
                    success: function(res) {
                      console.log(res);
                    if (res.success == false) {
                        swal('Sorry',res.message,'warning');
                    }else{
                        swal('Ok','Success Update Data','success');
                        options.success(res);
                        $('#grid').data("kendoGrid").dataSource.read();
                    }
                    }, error: function(xhr, ajaxOptions, thrownError) {
                            swal({
                                    title: thrownError,
                                    text: 'Error!! ' + xhr.status,
                                    type: "error",
                                    confirmButtonColor: "#02991a",
                                    confirmButtonText: "Refresh Serkarang",
                                    cancelButtonText: "Tidak, Batalkan!",
                                    closeOnConfirm: false,
                                },
                                function(isConfirm) {
                                    if (isConfirm) {
                                        location.reload();
                                    // window.location.reload(true) // submitting the form when user press yes
                                    }
                                });
                        }

                })
            }, //update
        }, //transport grid
        batch: true,
        schema: {
          data: 'data',
          total: 'total',
          model: {
              id: "Student_Id",
              fields: {
                Nim: { editable: true },
                Full_Name: { editable: true },
                Class_Prog_Id: {editable:true},
                Email_General: {editable:true}
              }
          }
        },
        // serverPaging: true,
        pageSize: 10,
    }, //dataSourceGrid
    toolbar: [
        { template: "<input type='text' id='txtSearchString' class='k-textbox' placeholder='Cari sesuatu ...'>" },
        @if(Session::get('is_user_login') == 'SUPERADMIN' || Session::get('is_user_login') == 'ADMIN')
        { text: "Sync MyKlass", className: "k-grid-sync", imageClass: "k-add" },
        @endif
        @if(Session::get('is_user_login') == 'SUPERADMIN' || Session::get('is_user_login') == 'ADMIN' || Session::get('is_user_login') == 'LPPI')
        { text: "Sync MyKlass LPPI", className: "k-grid-synclppi", imageClass: "k-add" },
        @endif
        @if(Session::get('is_user_login') == 'SUPERADMIN' || Session::get('is_user_login') == 'ADMIN' || Session::get('is_user_login') == 'LTC')
        { text: "Sync MyKlass LTC", className: "k-grid-syncltc", imageClass: "k-add" }
        @endif
    ],
    // toolbar: ['create',{ text: "Import", className: "k-grid-import", imageClass: "k-add" },{ text: "Sync LMS", className: "k-grid-sync", imageClass: "k-add" },{ template: "<input type='text' id='txtSearchString' class='k-textbox' placeholder='Cari sesuatu ...'>" },{ template: "<input type='button' id='download_contoh' onclick='download_contoh()' value='Download Contoh' class='k-button'>" }],
    sortable: true,
    pageable: {
        refresh: true,
        pageSizes: true,
        buttonCount: 5
    },
    editable: "inline",
    edit: function(e) {
         e.container.find("input[name=STUDENTID]").attr("maxlength", 15);
         e.container.find("input[name=CLASSPROG_ID]").kendoDropDownList({
            dataTextField: "Class_Program_Name",
            dataValueField: "Class_Prog_Id",
            dataSource: {
                transport: {
                    read: function(options) {
                        $.ajax({
                        headers: {
                            'Authorization':'Bearer '+token,
                            'Content-Type':'application/json'
                        },
                        dataType: 'json',
                        url: "{{ route('api.getdepartmentclassprogaccepted') }}",
                        type: 'GET',
                        data: {
                            department : $("#departmentSelect").val()
                        },
                        success: function(res) {
                        options.success(res.data);
                        }
                    })
                    },
                },
            }
        });
     },
    columns: [
            {
                field: "STUDENTID",
                title: "NIM",
                width:"75"
            },{
                field: "FULLNAME",
                title: "NAMA ",
                width:"75"
            },
            {
                field: "EMAIL",
                title: "EMAIL ",
                width:"75"
            },
            {
                field: "EMAIL2",
                title: "EMAIL 2",
                width:"75"
            },
            @if(Session::get('is_user_login') == 'SUPERADMIN' || Session::get('is_user_login') == 'ADMIN')
            { 
                field: "user_id_moodle",
                title: "Id User Myklass",
                template: function(dataItem) { 
                    if(dataItem.user_id_moodle == null){
                       return "<button class='customEdit'>sinkron</button>"
                    }else{
                        return dataItem.user_id_moodle + " <button class='customEdit'>sinkron</button>";
                    }
                },
            },
            @endif
            @if(Session::get('is_user_login') == 'SUPERADMIN' || Session::get('is_user_login') == 'ADMIN' || Session::get('is_user_login') == 'LPPI')
            {
                field: "user_id_lppi",
                title: "Id User Lppi",
                width:"75",
                template: function(dataItem) { 
                    if(dataItem.user_id_lppi == null){
                       return "<button class='customEditLppi'>sinkron</button>"
                    }else{
                        return dataItem.user_id_lppi + " <button class='customEditLppi'>sinkron</button>";
                    }
                },
            },
            @endif
            @if(Session::get('is_user_login') == 'SUPERADMIN' || Session::get('is_user_login') == 'ADMIN' || Session::get('is_user_login') == 'LTC')
            {
                field: "user_id_ltc",
                title: "Id User Ltc",
                width:"75",
                template: function(dataItem) { 
                    if(dataItem.user_id_ltc == null){
                       return "<button class='customEditLtc'>sinkron</button>"
                    }else{
                        return dataItem.user_id_ltc + " <button class='customEditLtc'>sinkron</button>";
                    }
                },
            }
            @endif
        ],
  });
  //end kendo grid
    $("#grid").on("click", ".customEdit", function(e){
        var grid = $("#grid").data("kendoGrid");
        var row = grid.dataItem($(this).closest('tr')); 
        //Syng myklass mahasiswa
        swal({
            title: 'Sync to MyKlass',
                text: "Klik Oke untuk sync data",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oke',
                cancelButtonText: 'cancel!',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: true
            }, function(isConfirm) {
            if (isConfirm) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    url: "{{ route('api.syncstudent1') }}",
                    type: "get",
                    dataType: "json",
                    data: {
                        // department : $("#departmentSelect").data("kendoDropDownList").value(),
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                        EMAIL : row.EMAIL,
                        EMAIL2 : row.EMAIL2,
                        STUDENTID : row.STUDENTID,
                        ISLPPI : 0
                    },
                    success: function(res) {
                        if (res.success == false) {
                        console.log(res.message);
                            if(res.code == 2){
                                swal('Sorry',res.message,'warning');
                            }else{
                                swal('Sorry',res.message.errorInfo,'warning');
                            }
                        }else{
                            if(res.log.NOTFOUND){
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Tidak Ditemukan Di MyKlass',res.log['NOTFOUND'],'success');
                            // }else if(res.log.EMAILNULL.length > 0){
                            }else if(res.log.EMAILNULL){
                                swal('Email UMY tidak ada',res.log['NOTFOUND'],'success');
                                $('#grid').data("kendoGrid").dataSource.read();
                            }else{
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Ok',res.message,'success');
                            }
                            // options.success(res);
                        }
                        }, error: function(xhr, ajaxOptions, thrownError) {
                                swal({
                                        title: thrownError,
                                        text: 'Error!! ' + xhr.status,
                                        type: "error",
                                        confirmButtonColor: "#02991a",
                                        confirmButtonText: "Refresh Serkarang",
                                        cancelButtonText: "Tidak, Batalkan!",
                                        closeOnConfirm: false,
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                        // window.location.reload(true) // submitting the form when user press yes
                                            var grids = $('#grid').data("kendoGrid");
                                            grids.dataSource.read();
                                            swal.close();
                                        }
                                    });
                            }
                });
            }
        });
      });
    $("#grid").on("click", ".customEditLppi", function(e){
        var grid = $("#grid").data("kendoGrid");
        var row = grid.dataItem($(this).closest('tr')); 
        //Syng myklass mahasiswa
        swal({
            title: 'Sync to MyKlass',
                text: "Klik Oke untuk sync data",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oke',
                cancelButtonText: 'cancel!',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: true
            }, function(isConfirm) {
            if (isConfirm) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    url: "{{ route('api.syncstudent1') }}",
                    type: "get",
                    dataType: "json",
                    data: {
                        // department : $("#departmentSelect").data("kendoDropDownList").value(),
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                        EMAIL : row.EMAIL,
                        EMAIL2 : row.EMAIL2,
                        STUDENTID : row.STUDENTID,
                        ISLPPI : 1
                    },
                    success: function(res) {
                        if (res.success == false) {
                        console.log(res.message);
                            if(res.code == 2){
                                swal('Sorry',res.message,'warning');
                            }else{
                                swal('Sorry',res.message.errorInfo,'warning');
                            }
                        }else{
                            if(res.log.NOTFOUND){
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Tidak Ditemukan Di MyKlass',res.log['NOTFOUND'],'success');
                            }else{
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Ok',res.message,'success');
                            }
                            // options.success(res);
                        }
                        }, error: function(xhr, ajaxOptions, thrownError) {
                                swal({
                                        title: thrownError,
                                        text: 'Error!! ' + xhr.status,
                                        type: "error",
                                        confirmButtonColor: "#02991a",
                                        confirmButtonText: "Refresh Serkarang",
                                        cancelButtonText: "Tidak, Batalkan!",
                                        closeOnConfirm: false,
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                        // window.location.reload(true) // submitting the form when user press yes
                                            var grids = $('#grid').data("kendoGrid");
                                            grids.dataSource.read();
                                            swal.close();
                                        }
                                    });
                            }
                });
            }
        });
    });
    $("#grid").on("click", ".customEditLtc", function(e){
        var grid = $("#grid").data("kendoGrid");
        var row = grid.dataItem($(this).closest('tr')); 
        //Syng myklass mahasiswa
        swal({
            title: 'Sync to MyKlass',
                text: "Klik Oke untuk sync data",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oke',
                cancelButtonText: 'cancel!',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: true
            }, function(isConfirm) {
            if (isConfirm) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    url: "{{ route('api.syncstudent1') }}",
                    type: "get",
                    dataType: "json",
                    data: {
                        // department : $("#departmentSelect").data("kendoDropDownList").value(),
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                        EMAIL : row.EMAIL,
                        EMAIL2 : row.EMAIL2,
                        STUDENTID : row.STUDENTID,
                        ISLPPI : 0,
                        ISLTC : 1,
                    },
                    success: function(res) {
                        if (res.success == false) {
                        console.log(res.message);
                            if(res.code == 2){
                                swal('Sorry',res.message,'warning');
                            }else{
                                swal('Sorry',res.message.errorInfo,'warning');
                            }
                        }else{
                            if(res.log.NOTFOUND){
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Tidak Ditemukan Di MyKlass',res.log['NOTFOUND'],'success');
                            }else{
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Ok',res.message,'success');
                            }
                            // options.success(res);
                        }
                        }, error: function(xhr, ajaxOptions, thrownError) {
                                swal({
                                        title: thrownError,
                                        text: 'Error!! ' + xhr.status,
                                        type: "error",
                                        confirmButtonColor: "#02991a",
                                        confirmButtonText: "Refresh Serkarang",
                                        cancelButtonText: "Tidak, Batalkan!",
                                        closeOnConfirm: false,
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                        // window.location.reload(true) // submitting the form when user press yes
                                            var grids = $('#grid').data("kendoGrid");
                                            grids.dataSource.read();
                                            swal.close();
                                        }
                                    });
                            }
                });
            }
        });
    });
  $("#txtSearchString").keyup(function () {
            var searchValue = $('#txtSearchString').val();
            var grid = $("#grid").data("kendoGrid");
            grid.dataSource.filter({
                logic: "or",
                filters: [
                    {
                        field: "STUDENTID",
                        operator: "contains",
                        value: searchValue
                    },
                    {
                        field: "FULLNAME",
                        operator: "contains",
                        value: searchValue
                    },
                    {
                        field: "EMAIL",
                        operator: "contains",
                        value: searchValue
                    }
                ]
            });
        });
  function onChangeSearchParameter() {
            var grid = $("#grid").data("kendoGrid");
            grid.dataSource.read();
        }

    var updateWindow = $("#updateWindow").kendoWindow({ // jendela open function
        width: "650px",
        // title: "Tambah",
        visible: false,
        actions: [
            "Close"
        ],
        close: onClose,
    }).data("kendoWindow");
    function onClose(e) {
        $('#grid').data("kendoGrid").dataSource.read();
    }
  $(".k-grid-import").bind('click', function () {
        updateWindow.center().open();
    });
    $("#file").kendoUpload({
        async: {
            saveUrl: "{{route('api.importstudent')}}",
            // removeUrl:"remove",
            autoUpload: false
        },
        upload: onUpload
    });

    //Syng myklass
    $(".k-grid-sync").bind('click', function () {
        swal({
            title: 'Sync to MyKlass',
                text: "Klik Oke untuk sync data",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oke',
                cancelButtonText: 'cancel!',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: true
            }, function(isConfirm) {
            if (isConfirm) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    url: "{{ route('api.syncstudent') }}",
                    type: "get",
                    dataType: "json",
                    data: {
                        // department : $("#departmentSelect").data("kendoDropDownList").value(),
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                    },
                    success: function(res) {
                        if (res.success == false) {
                        console.log(res.message);
                            if(res.code == 2){
                                swal('Sorry',res.message,'warning');
                            }else{
                                swal('Sorry',res.message.errorInfo,'warning');
                            }
                        }else{
                            if(res.log.NOTFOUND){
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Tidak Ditemukan Di MyKlass / Email UMY belum ada',res.log['NOTFOUND'],'success');
                            }else{
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Ok',res.message,'success');
                            }
                            // options.success(res);
                        }
                        }, error: function(xhr, ajaxOptions, thrownError) {
                                swal({
                                        title: thrownError,
                                        text: 'Error!! ' + xhr.status,
                                        type: "error",
                                        confirmButtonColor: "#02991a",
                                        confirmButtonText: "Refresh Serkarang",
                                        cancelButtonText: "Tidak, Batalkan!",
                                        closeOnConfirm: false,
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                        // window.location.reload(true) // submitting the form when user press yes
                                            var grids = grid.data("kendoGrid");
                                            grids.dataSource.read();
                                            swal.close();
                                        }
                                    });
                            }
                });
            }
        });
    });
    //Syng myklass lppi
    $(".k-grid-synclppi").bind('click', function () {
        swal({
            title: 'Sync to MyKlass LPPI',
                text: "Klik Oke untuk sync data",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oke',
                cancelButtonText: 'cancel!',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: true
            }, function(isConfirm) {
            if (isConfirm) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    url: "{{ route('api.syncstudentlppi') }}",
                    type: "get",
                    dataType: "json",
                    data: {
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                    },
                    success: function(res) {
                        if (res.success == false) {
                            if(res.code == 2){
                                swal('Sorry',res.message,'warning');
                            }else{
                                swal('Sorry',res.message.errorInfo[2],'warning');
                            }
                        }else{
                            if(res.log.NOTFOUND){
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Tidak Ditemukan Di MyKlass',res.log['NOTFOUND'],'success');
                            }else{
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Ok',res.message,'success');
                            }
                        }
                        }, error: function(xhr, ajaxOptions, thrownError) {
                                swal({
                                        title: thrownError,
                                        text: 'Error!! ' + xhr.status,
                                        type: "error",
                                        confirmButtonColor: "#02991a",
                                        confirmButtonText: "Refresh Serkarang",
                                        cancelButtonText: "Tidak, Batalkan!",
                                        closeOnConfirm: false,
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                        // window.location.reload(true) // submitting the form when user press yes
                                            var grids = grid.data("kendoGrid");
                                            grids.dataSource.read();
                                            swal.close();
                                        }
                                    });
                            }
                });
            }
        });
    });

    //Syng myklass ltc
    $(".k-grid-syncltc").bind('click', function () {
        swal({
            title: 'Sync to MyKlass LTC',
                text: "Klik Oke untuk sync data",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oke',
                cancelButtonText: 'cancel!',
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                buttonsStyling: true
            }, function(isConfirm) {
            if (isConfirm) {
                    $.ajax({
                    headers: {
                        'Authorization':'Bearer '+token,
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    url: "{{ route('api.syncstudentltc') }}", 
                    type: "get",
                    dataType: "json",
                    data: {
                        faculty : $("#facultySelect").data("kendoDropDownList").value(),
                        entryyear : $("#entryyearSelect").val(),
                    },
                    success: function(res) {
                        if (res.success == false) {
                            if(res.code == 2){
                                swal('Sorry',res.message,'warning');
                            }else{
                                swal('Sorry',res.message.errorInfo[2],'warning');
                            }
                        }else{
                            if(res.log.NOTFOUND){
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Tidak Ditemukan Di MyKlass',res.log['NOTFOUND'],'success');
                            }else{
                                $('#grid').data("kendoGrid").dataSource.read();
                                swal('Ok',res.message,'success');
                            }
                        }
                        }, error: function(xhr, ajaxOptions, thrownError) {
                                swal({
                                        title: thrownError,
                                        text: 'Error!! ' + xhr.status,
                                        type: "error",
                                        confirmButtonColor: "#02991a",
                                        confirmButtonText: "Refresh Serkarang",
                                        cancelButtonText: "Tidak, Batalkan!",
                                        closeOnConfirm: false,
                                    },
                                    function(isConfirm) {
                                        if (isConfirm) {
                                        // window.location.reload(true) // submitting the form when user press yes
                                            var grids = grid.data("kendoGrid");
                                            grids.dataSource.read();
                                            swal.close();
                                        }
                                    });
                            }
                });
            }
        });
    });



});
function download_contoh() {
  console.log('downlaod');
  // window.open("https://www.w3schools.com","_blank");
  window.open("<?php echo env('APP_URL')?>{{ 'panduan/student.xlsx' }}");
}

var token_upload = $('meta[name="_token"]').attr('content');
var Authorization = 'Bearer '+token;
function onUpload(e) {
    var xhr = e.XMLHttpRequest;
    if (xhr) {
        xhr.addEventListener("readystatechange", function (e) {
            if (xhr.readyState == 1 /* OPENED */) {
                xhr.setRequestHeader("X-CSRF-TOKEN", token_upload);
                xhr.setRequestHeader("Authorization", Authorization);
            }
        });
    }
}

function updatepassword(e){
    $.ajax({
    headers: {
        'Authorization':'Bearer '+token,
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
    },
    dataType: 'json',
    url: "{{ route('api.updatepassword') }}",
    type: 'get',
    data: {
    Id:e.Student_Id,
    Nim:e.Nim,
    password:$('#inputUpdatePassword').val(),
    },
    success: function(res) {
    // console.log(res);
    if (res.success == false) {
        swal('Sorry',res.message.errorInfo[2],'warning');
    }else{
        swal('Ok','Success Update Data','success');
        $('#grid').data("kendoGrid").dataSource.read();
    }
    }, error: function(xhr, ajaxOptions, thrownError) {
            swal({
                    title: thrownError,
                    text: 'Error!! ' + xhr.status,
                    type: "error",
                    confirmButtonColor: "#02991a",
                    confirmButtonText: "Refresh Serkarang",
                    cancelButtonText: "Tidak, Batalkan!",
                    closeOnConfirm: false,
                },
                function(isConfirm) {
                    if (isConfirm) {
                    window.location.reload(true) // submitting the form when user press yes
                    }
                });
        }

  })
}

function deletedata(e) {
  // console.log(e);
  $.ajax({
    headers: {
        'Authorization':'Bearer '+token,
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
    },
    dataType: 'json',
    url: "{{ route('api.deletestudent') }}",
    type: 'get',
    data: {
    Student_Id:e.Student_Id,
    },
    success: function(res) {
    // console.log(res);
    if (res.success == false) {
        swal('Sorry',res.message.errorInfo[2],'warning');
    }else{
        swal('Ok','Success Delete Data','success');
        $('#grid').data("kendoGrid").dataSource.read();
    }
    }, error: function(xhr, ajaxOptions, thrownError) {
            swal({
                    title: thrownError,
                    text: 'Error!! ' + xhr.status,
                    type: "error",
                    confirmButtonColor: "#02991a",
                    confirmButtonText: "Refresh Serkarang",
                    cancelButtonText: "Tidak, Batalkan!",
                    closeOnConfirm: false,
                },
                function(isConfirm) {
                    if (isConfirm) {
                    window.location.reload(true) // submitting the form when user press yes
                    }
                });
        }

  })
}
</script>
<!-- /.content -->
@endsection
