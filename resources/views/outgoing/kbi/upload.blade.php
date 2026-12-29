@extends('layouts.master')
@section('styles')
<link href="{{ url("css/jquery.gritter.css") }}" rel="stylesheet">
<!-- <link href="{{ url("css/bootstrap.css") }}" rel="stylesheet"> -->
<link href="{{ url("css/dataTables.bootstrap4.min.css") }}" rel="stylesheet">
<link rel="stylesheet" href="{{ url("css/buttons.dataTables.min.css")}}">
<style type="text/css">
    thead>tr>th{
        text-align:center;
        overflow:hidden;
    }

    tbody>tr>td{
        text-align:center;
    }
    tfoot>tr>th{
        text-align:center;
    }
    th:hover {
        overflow: visible;
    }
    td:hover {
        overflow: visible;
    }
    table.table-bordered{
        border:1px solid black;
    }
    table.table-bordered > thead > tr > th{
        border:1px solid black;
        padding-top: 0;
        padding-bottom: 0;
        vertical-align: middle;
    }
    table.table-bordered > tbody > tr > td{
        border:1px solid black;
        padding: 0px;
        vertical-align: middle;
    }
    table.table-bordered > tfoot > tr > th{
        border:1px solid black;
        padding:0;
        vertical-align: middle;
        background-color: rgb(126,86,134);
        color: #fff !important;
    }
    thead {
        background-color: #fff;
        color: #fff;
    }
    td{
        overflow:hidden;
        text-overflow: ellipsis;
    }
    th{
        color: white;
    }
    #loading{
        display: none;
    }

/* KBI modern VFI theme; scoped to this view */
body .content-wrapper{background:#f3f5fb!important}#kbi-modern{padding:16px 20px 30px;max-width:1650px;margin:auto;color:#2b3650;font-family:'Plus Jakarta Sans',Arial,sans-serif}
#kbi-modern .kbi-hero{background:linear-gradient(115deg,#302d55,#504995 65%,#6962b5);border-radius:16px;padding:22px 27px;margin:8px 0 18px;color:white;box-shadow:0 8px 24px #2c285525}
#kbi-modern .kbi-hero small{font-size:11px;color:#e5e2ff;font-weight:800;letter-spacing:1px}#kbi-modern .kbi-hero h2{font-size:23px!important;color:white!important;font-weight:800!important;margin:6px 0!important}#kbi-modern .kbi-hero p{font-size:12px;margin:0;color:#e4e1fb}
#kbi-modern .container-fluid{padding:0!important;min-height:0!important}#kbi-modern .row{margin-left:-6px!important;margin-right:-6px!important}#kbi-modern .row>[class*="col-"]{padding-left:6px!important;padding-right:6px!important}
#kbi-modern .card,#kbi-modern .kbi-panel{background:#fff!important;border:1px solid #e3e7f1!important;border-radius:14px!important;box-shadow:0 4px 16px #26244b0d!important;margin-bottom:14px!important;overflow:visible!important}
#kbi-modern .card-body,#kbi-modern .kbi-panel{padding:15px!important}#kbi-modern .kbi-panel-title{font-size:13px;font-weight:800;color:#403b7d;border-bottom:1px solid #e9ecf4;padding-bottom:10px;margin-bottom:12px}
#kbi-modern .form-control,#kbi-modern input:not([type=radio]):not([type=checkbox]):not([type=hidden]),#kbi-modern select,#kbi-modern textarea{border:1px solid #dce2ef!important;border-radius:9px!important;background:#fafbff;color:#263650!important;min-height:38px;max-width:100%;font-size:14px!important}
#kbi-modern input:focus,#kbi-modern .form-control:focus{border-color:#625bad!important;box-shadow:0 0 0 3px #625bad20!important}#kbi-modern input[readonly]{background:#f0eff9!important}
#kbi-modern .btn,body>.modal .btn{border-radius:9px!important;font-weight:700!important;padding:9px 15px!important;font-size:13px!important;box-shadow:none!important}
#kbi-modern .btn-primary,#kbi-modern .btn-success,body>.modal .btn-primary,body>.modal .btn-success{background:#625bad!important;border-color:#625bad!important;color:white!important}
#kbi-modern .btn-danger,body>.modal .btn-danger{background:#df5966!important;border-color:#df5966!important;color:white!important}#kbi-modern .btn-warning{background:#f5c46a!important;color:#382c56!important;border-color:#f5c46a!important}
#kbi-modern table.table:not(.kbi-numpad),body>.modal table.table{width:100%!important;border-collapse:collapse!important;border:1px solid #d4dbea!important;background:white!important;font-size:12px!important}
#kbi-modern table.table:not(.kbi-numpad) th,body>.modal table.table th{background:#eae7f8!important;color:#403b7d!important;border:1px solid #d4dbea!important;padding:10px 8px!important;font-size:12px!important;font-weight:800!important;vertical-align:middle!important;text-align:center!important}
#kbi-modern table.table:not(.kbi-numpad) td,body>.modal table.table td{border:1px solid #dce2ed!important;padding:8px!important;vertical-align:middle!important;font-size:12px!important}
#kbi-modern table.table:not(.kbi-numpad) tbody tr:nth-child(even){background:#f8f9fd}#kbi-modern table.table:not(.kbi-numpad) tbody tr:hover{background:#f0eefb}
#kbi-modern #ngList,#kbi-modern #ngList2,#kbi-modern #ngList3,#kbi-modern #ngList4{max-height:560px;overflow:auto;border-radius:10px;border:1px solid #e4e8f2}
#kbi-modern td[id="plus"],#kbi-modern td[id="minus"]{cursor:pointer!important;font-weight:800!important;font-size:23px!important}#kbi-modern td[id="plus"]{background:#dcfce7!important;color:#15803d!important}#kbi-modern td[id="minus"]{background:#fee2e2!important;color:#dc2626!important}
#kbi-modern .dataTables_wrapper,body>.modal .dataTables_wrapper{color:#485772!important;overflow:visible!important}#kbi-modern .dataTables_filter label,#kbi-modern .dataTables_info{color:#485772!important}#kbi-modern .dt-button,body>.modal .dt-button{border-radius:8px!important;background:white!important;border:1px solid #dce2ef!important;color:#403b7d!important;padding:7px 11px!important}
#kbi-modern #container,#kbi-modern #container1,#kbi-modern #container2{background:white!important;border:1px solid #e4e8f2!important;border-radius:14px!important;padding:10px!important;box-shadow:0 5px 18px #29264d0e;max-height:none!important}
#kbi-modern #loading{background:#29264666!important;opacity:1!important;z-index:30001}#kbi-modern #loading p{left:50%!important;top:50%!important;transform:translate(-50%,-50%);background:white;padding:20px;border-radius:12px;color:#403b7d!important}#kbi-modern #loading p span{font-size:18px!important;color:#403b7d!important}
body>.modal-backdrop{z-index:1040!important}body>.modal{z-index:1060!important}body>.modal .modal-dialog{width:calc(100% - 24px)!important;max-width:1400px!important;margin:24px auto!important}body>.modal .modal-content{background:white!important;border:0!important;border-radius:15px!important;box-shadow:0 22px 60px #22204440!important;overflow:visible!important}body>.modal .modal-header{background:linear-gradient(110deg,#302d55,#625baa)!important;color:white!important;padding:15px 18px!important;border-radius:15px 15px 0 0!important;display:flex!important;align-items:center!important;justify-content:space-between!important}body>.modal .modal-title{color:white!important;font-size:17px!important;font-weight:800!important}body>.modal .modal-body{background:white!important;color:#344159!important;padding:17px!important;overflow-x:auto!important}body>.modal .modal-footer{background:#fafbff!important;border-top:1px solid #e7eaf3!important;padding:12px 18px!important;border-radius:0 0 15px 15px!important}body>.modal .kbi-x{background:#ffffff26;color:white;border:0;border-radius:8px;font-size:24px;cursor:pointer;padding:2px 10px}
/* Numeric keypad: standalone table above backdrop; do not style as Bootstrap modal */
table.kbi-numpad{position:fixed!important;left:50%!important;top:50%!important;transform:translate(-50%,-50%)!important;z-index:30102!important;width:310px!important;max-width:calc(100vw - 24px)!important;table-layout:fixed!important;border-collapse:separate!important;border-spacing:5px!important;padding:10px!important;background:#f7f8fc!important;border-radius:15px!important;box-shadow:0 18px 55px #211d4d55!important;margin:0!important}
table.kbi-numpad td{padding:0!important;border:0!important;width:25%!important}table.kbi-numpad button{width:100%!important;min-width:0!important;height:50px!important;border-radius:9px!important;font-size:18px!important;font-weight:800!important;padding:4px!important}table.kbi-numpad input{width:100%!important;height:55px!important;font-size:25px!important;text-align:center!important}table.kbi-numpad .done{background:#15803d!important;color:white!important}table.kbi-numpad .cancel{background:#fee2e2!important;color:#dc2626!important}
@media(max-width:767px){#kbi-modern{padding:9px}#kbi-modern .kbi-hero{padding:17px}#kbi-modern .kbi-hero h2{font-size:19px!important}}
</style>
@stop
@section('header')
    <div class="page-breadcrumb" style="padding: 7px;padding-left: 15px">
        <div class="row align-items-center">
            <div class="col-md-12 col-12 align-self-center">
                <h3 class="page-title mb-0 p-0">{{$title}}<span class="text-purple"> {{$title_jp}}</span>
                    <!-- <button class="btn btn-info pull-right" style="margin-left: 5px; width: 10%;color: white" onclick="modalUploadSerialNumber();"><i class="fa fa-upload"></i> Upload SN</button> -->
                </h3>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div id="kbi-modern"><div class="kbi-hero"><small>VFI / KBI QUALITY MANAGEMENT</small><h2>Serial Number KBI</h2><p>Quality inspection and operational details</p></div>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="container-fluid" style="padding: 7px;min-height: 100vh">
        <div id="loading" style="margin: 0px; padding: 0px; position: fixed; right: 0px; top: 0px; width: 100%; height: 100%; background-color: rgb(0,191,255); z-index: 30001; opacity: 0.8;">
            <p style="position: absolute; color: White; top: 45%; left: 35%;">
                <span style="font-size: 40px">Please Wait...<i class="fa fa-spin fa-refresh"></i></span>
            </p>
        </div>
        <div class="row" style="padding: 5px">
            <div class="col-sm-12 col-xs-12" style="text-align: center;">
                <div class="card">
                    <div class="card-body" style="padding: 0px">
                        <div class="col-md-12" style="padding: 10px">
                            <table class="table user-table no-wrap" id="tableUpload">
                                <thead>
                                    <tr>
                                        <!-- <th style="background-color: #3f50b5;color: white !important;color: black">Date</th> -->
                                        <th style="background-color: #3f50b5 !important;color: #fff !important;font-weight: bold;">Inventory ID</th>
                                        <th style="background-color: #3f50b5 !important;color: #fff !important;font-weight: bold;">Part No.</th>
                                        <th style="background-color: #3f50b5 !important;color: #fff !important;font-weight: bold;">Part Name</th>
                                        <th style="background-color: #3f50b5 !important;color: #fff !important;font-weight: bold;">Quantity</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTableUpload">
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalUploadSerialNumber" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header" style="margin-bottom: 20px;background-color: #f39c12;text-align: center;">
                    <center style="padding: 5px;width: 100%"><h4 class="modal-title" id="myModalLabel" style="font-weight: bold;color: white">UPLOAD SERIAL NUMBER</h4></center>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 pull-right">
                            <a class="btn btn-primary" style="width: 100%;margin-bottom: 5px;font-size: 12px;" href="{{url('download/serial_number/kbi')}}">Example</a>
                        </div>
                    </div>
                    <div class="row" style="margin-top: 20px">
                        <div class="col-md-4" align="right">
                            <label for="" class="control-label">Upload File Excel<span class="text-red"> :</span></label>
                        </div>
                        <div class="col-md-8" align="left">
                            <input type="file" name="serialNumberFile" id="serialNumberFile">
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="margin-top: 10px;">
                    <div class="row" style="width: 100%">
                        <div class="col-md-6" align="left">
                            <button type="button" style="width: 100%;margin-bottom: 5px;font-size: 12px;color: white" class="btn btn-danger" onclick="$('#modalUploadSerialNumber').modal('hide')"><i class="fa fa-close"></i> Cancel</button>
                        </div>
                        <div class="col-md-6" align="right">
                            <button onclick="uploadSerialNumber()" style="width: 100%;margin-bottom: 5px;font-size: 12px;color: white" class="btn btn-success"><i class="fa fa-upload"></i> Upload</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('scripts')
<script>
$(function(){ $('body').addClass('sidebar-collapse'); $('.modal').each(function(){if(this.parentElement!==document.body){$(this).appendTo(document.body);}}); $(document).off('click.kbiClose','[data-kbi-close]').on('click.kbiClose','[data-kbi-close]',function(e){e.preventDefault();var m=$(this).closest('.modal');if($.fn.modal){m.modal('hide');}else{m.hide().removeClass('show in');$('body').removeClass('modal-open');$('.modal-backdrop').remove();}}); });
</script>

<script src="<?php echo e(url("js/jquery.numpad.js")); ?>"></script>
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="{{ url("js/jquery.dataTables.min.js") }}"></script>
<script src="{{ url("js/dataTables.bootstrap4.min.js") }}"></script>
<script src="{{ url("js/jquery.flot.min.js") }}"></script>
<script src="{{ url("js/dataTables.buttons.min.js")}}"></script>
<script src="{{ url("js/buttons.flash.min.js")}}"></script>
<script src="{{ url("js/jszip.min.js")}}"></script>
<script src="{{ url("js/vfs_fonts.js")}}"></script>
<script src="{{ url("js/buttons.html5.min.js")}}"></script>
<script src="{{ url("js/buttons.print.min.js")}}"></script>

<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    jQuery(document).ready(function() {
        fetchData();
    });

    var audio_error = new Audio('{{ url("sounds/error.mp3") }}');

    function fetchData() {
        $.get('{{ url("fetch/serial_number/kbi") }}',  function(result, status, xhr){
            if(result.status){
                $('#tableUpload').DataTable().clear();
                $('#tableUpload').DataTable().destroy();
                $("#bodyTableUpload").html('');
                var bodyTable = '';
                for (var i = 0; i < result.serial_number.length; i++) {
                    bodyTable += '<tr>';
                    // bodyTable += '<td>'+result.serial_number[i].date+'</td>';
                    bodyTable += '<td>'+result.serial_number[i].serial_number+'</td>';
                    bodyTable += '<td>'+result.serial_number[i].material_number+'</td>';
                    bodyTable += '<td>'+result.serial_number[i].part_name+'</td>';
                    bodyTable += '<td>'+result.serial_number[i].qty+'</td>';
                    // bodyTable += '<td>'+(result.serial_number[i].status || '')+'</td>';
                    bodyTable += '</tr>';
                }
                $('#bodyTableUpload').append(bodyTable);

                var table = $('#tableUpload').DataTable({
                    'dom': 'Bfrtip',
                    'responsive':true,
                    'lengthMenu': [
                    [ 10, 25, 50, -1 ],
                    [ '10 rows', '25 rows', '50 rows', 'Show all' ]
                    ],
                    'buttons': {
                        buttons:[
                        {
                            extend: 'pageLength',
                            className: 'btn btn-default',
                        },
                        {
                            extend: 'copy',
                            className: 'btn btn-success',
                            text: '<i class="fa fa-copy"></i> Copy',
                                exportOptions: {
                                    columns: ':not(.notexport)'
                            }
                        },
                        {
                            extend: 'excel',
                            className: 'btn btn-info',
                            text: '<i class="fa fa-file-excel-o"></i> Excel',
                            exportOptions: {
                                columns: ':not(.notexport)'
                            }
                        },
                        {
                            extend: 'print',
                            className: 'btn btn-warning',
                            text: '<i class="fa fa-print"></i> Print',
                            exportOptions: {
                                columns: ':not(.notexport)'
                            }
                        }
                        ]
                    },
                    'paging': true,
                    'lengthChange': true,
                    'pageLength': 10,
                    'searching': true   ,
                    'ordering': true,
                    'order': [],
                    'info': true,
                    'autoWidth': true,
                    "sPaginationType": "full_numbers",
                    "bJQueryUI": true,
                    "bAutoWidth": false,
                    "processing": true
                });
                $('#loading').hide();
            }else{
                openErrorGritter('Error!','Failed Get Data');
            }
        });
    }

    function modalUploadSerialNumber() {
        $('#modalUploadSerialNumber').modal('show');
    }

    function uploadSerialNumber() {
        $('#loading').show();
        if($('#serialNumberFile').val().replace(/C:\\fakepath\\/i, '').split(".")[0] == ''){
            openErrorGritter('Error!', 'Pilih File Excel');
            audio_error.play();
            $('#loading').hide();
            return false;   
        }

        var formData = new FormData();
        var newAttachment  = $('#serialNumberFile').prop('files')[0];
        var file = $('#serialNumberFile').val().replace(/C:\\fakepath\\/i, '').split(".");

        formData.append('newAttachment', newAttachment);

        formData.append('extension', file[1]);
        formData.append('file_name', file[0]);

        $.ajax({
            url:"{{ url('upload/serial_number/kbi') }}",
            method:"POST",
            data:formData,
            dataType:'JSON',
            contentType: false,
            cache: false,
            processData: false,
            success:function(data)
            {
                if (data.status) {
                    if (parseInt(data.errors) > 0) {
                        var error_part_name = '';
                        if (data.error_part_name.length > 0) {
                            error_part_name = '<br>And '+data.error_part_name.length+ ' Part Number Not Found';
                        }
                        openErrorGritter('Error!',data.message+' With '+data.errors.length+' Double Serial Number'+error_part_name);
                    }else{
                        var error_part_name = '';
                        if (data.error_part_name.length > 0) {
                            error_part_name = '<br>And '+data.error_part_name.length+ ' Part Number Not Found';
                        }
                        openSuccessGritter('Success!',data.message+' With '+data.errors.length+' Double Serial Number'+error_part_name);
                    }
                    $('#serialNumberFile').val("");
                    $('#modalUploadSerialNumber').modal('hide');
                    $('#loading').hide();
                    fetchData();
                }else{
                    openErrorGritter('Error!',data.message);
                    audio_error.play();
                    $('#loading').hide();
                }

            }
        });
    }

    function openSuccessGritter(title, message){
        jQuery.gritter.add({
            title: title,
            text: message,
            class_name: 'growl-success',
            image: '{{ url("images/image-screen.png") }}',
            sticky: false,
            time: '3000'
        });
    }

    function openErrorGritter(title, message) {
        jQuery.gritter.add({
            title: title,
            text: message,
            class_name: 'growl-danger',
            image: '{{ url("images/image-stop.png") }}',
            sticky: false,
            time: '3000'
        });
    }
</script>

</div>
@endsection