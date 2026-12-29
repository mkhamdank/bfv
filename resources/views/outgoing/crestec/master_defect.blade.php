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
        text-align:left;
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
        border:1px solid grey;
    }
    table.table-bordered > thead > tr > th{
        border:1px solid grey;
        padding-top: 0;
        padding-bottom: 0;
        vertical-align: middle;
    }
    table.table-bordered > tbody > tr > td{
        padding: 0px;
        vertical-align: middle;
    }
    table.table-bordered > tfoot > tr > th{
        padding:0;
        vertical-align: middle;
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
    .datepicker-days > table > thead >tr>th,
    .datepicker-months > table > thead>tr>th,
    .datepicker-years > table > thead>tr>th,
    .datepicker-decades > table > thead>tr>th,
    .datepicker-centuries > table > thead>tr>th{
        background-color: white;
        color: #999 !important;
    }
    .loading{
        display: none;
    }

/* CRESTEC VFI modern UI, scoped to page and modal; keep original field IDs. */
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
body{background:#f2f4fa!important}
.content-wrapper{background:#f2f4fa!important;color:#29344b!important;font-weight:400!important}
#vfi-modern{font-family:'Plus Jakarta Sans',Arial,sans-serif;color:#2b3650;padding:14px 18px 28px;min-height:85vh}
#vfi-modern *{box-sizing:border-box}
#vfi-modern .vfi-hero{background:linear-gradient(112deg,#302d55,#4e478f 64%,#6861b3);border-radius:16px;padding:20px 24px;margin:0 0 16px;color:#fff;box-shadow:0 9px 26px rgba(48,45,85,.16)}
#vfi-modern .vfi-hero small{font-size:11px;color:#e7e3ff;font-weight:800;letter-spacing:1.1px}
#vfi-modern .vfi-hero h2{font-size:24px!important;color:#fff!important;font-weight:800!important;margin:5px 0!important}
#vfi-modern .vfi-hero p{font-size:12px;color:#e7e3ff;margin:0}
#vfi-modern .container-fluid{padding:0!important;min-height:0!important}
#vfi-modern .row{margin-left:-6px!important;margin-right:-6px!important}
#vfi-modern .row>[class*="col-"]{padding-left:6px!important;padding-right:6px!important}
#vfi-modern .card,#vfi-modern .vfi-panel{background:#fff!important;border:1px solid #e5e9f4!important;border-radius:14px!important;box-shadow:0 4px 18px rgba(39,42,80,.07)!important;margin-bottom:14px!important;overflow:visible!important}
#vfi-modern .card-body{padding:14px!important}
#vfi-modern .vfi-panel{padding:14px!important}
#vfi-modern .vfi-panel-heading{font-size:13px;font-weight:800;color:#403b7d;background:#f8f9fd;border-bottom:1px solid #e7eaf4;margin:-14px -14px 14px;padding:12px 15px;border-radius:14px 14px 0 0}
#vfi-modern .vfi-panel-heading:before{content:'';display:inline-block;width:9px;height:9px;background:#625bad;border-radius:50%;margin-right:9px}
#vfi-modern h3,#vfi-modern h4{color:#403b7d!important;font-weight:800!important}
#vfi-modern label{color:#586582!important;font-size:12px;font-weight:700}
#vfi-modern input:not([type=radio]):not([type=checkbox]):not([type=hidden]),#vfi-modern select,#vfi-modern textarea,#vfi-modern .form-control{border:1px solid #dce2ef!important;border-radius:8px!important;background:#fafbff;color:#273650!important;min-height:36px;max-width:100%}
#vfi-modern input:focus,#vfi-modern .form-control:focus{border-color:#7169bd!important;box-shadow:0 0 0 3px rgba(98,91,173,.12)!important;outline:0}
#vfi-modern input[readonly]{background:#f0effa!important}
#vfi-modern .select2-container{width:100%!important;max-width:100%}
#vfi-modern .select2-selection{border:1px solid #dce2ef!important;border-radius:8px!important;min-height:37px!important;background:#fafbff!important}
#vfi-modern .input-group-addon{background:#625bad!important;color:#fff!important;border-color:#625bad!important;padding:9px 12px!important}
#vfi-modern .btn{border-radius:8px!important;font-weight:700!important;padding:8px 13px!important;box-shadow:none!important}
#vfi-modern .btn-primary,#vfi-modern .btn-success{background:#625bad!important;border-color:#625bad!important;color:#fff!important}
#vfi-modern .btn-primary:hover,#vfi-modern .btn-success:hover{background:#4e478f!important;border-color:#4e478f!important}
#vfi-modern .btn-danger{background:#df5966!important;border-color:#df5966!important;color:#fff!important}
#vfi-modern .btn-warning{background:#f3bb50!important;border-color:#f3bb50!important;color:#362f4c!important}
#vfi-modern table.table{width:100%!important;color:#344159!important;font-size:12px!important;border:0!important;border-collapse:separate!important;border-spacing:0!important}
#vfi-modern table.table thead th,#vfi-modern table.table thead th[style],#vfi-modern table.table thead td{background:#f0eefb!important;color:#403b7d!important;border:0!important;border-bottom:2px solid #dcd8f3!important;padding:10px 9px!important;vertical-align:middle!important;font-size:11px!important;font-weight:800!important;white-space:nowrap;text-align:center!important}
#vfi-modern table.table tbody td,#vfi-modern table.table tbody td[style]{border:0!important;border-bottom:1px solid #e9edf5!important;padding:9px 8px!important;vertical-align:middle!important;color:#344159!important;font-size:12px!important}
#vfi-modern table.table tbody tr:nth-child(odd){background:#f8f9fd}
#vfi-modern table.table tbody tr:hover{background:#f0eefb}
#vfi-modern .dataTables_wrapper{width:100%;overflow:visible!important;color:#485772!important}
#vfi-modern .dataTables_wrapper .dt-buttons{float:left;margin:0 0 12px;overflow:visible!important}
#vfi-modern .dataTables_wrapper .dataTables_filter{float:right;margin:0 0 12px;color:#485772!important}
#vfi-modern .dataTables_wrapper .dataTables_filter input{background:#fafbff!important;border:1px solid #dce2ef!important;border-radius:8px!important;padding:7px 10px!important}
#vfi-modern .dataTables_wrapper .dataTables_info,#vfi-modern .dataTables_wrapper .dataTables_length{color:#56627b!important}
#vfi-modern .dataTables_wrapper .dt-button{border:1px solid #dce2ef!important;background:#fff!important;color:#344159!important;border-radius:7px!important;padding:7px 12px!important;margin-right:5px!important;font-weight:700!important}
#vfi-modern .dataTables_wrapper .buttons-copy{background:#625bad!important;color:#fff!important}
#vfi-modern .dataTables_wrapper .buttons-print{background:#f3bb50!important;color:#352e4b!important}
.dt-button-collection{z-index:31000!important;background:#fff!important;box-shadow:0 12px 30px rgba(30,29,63,.2)!important}
#vfi-modern .dataTables_paginate .paginate_button.current{background:#625bad!important;color:#fff!important}
#vfi-modern #loading{background:rgba(35,33,72,.4)!important;opacity:1!important;backdrop-filter:blur(2px);z-index:30001}
#vfi-modern #loading p{left:50%!important;top:48%!important;transform:translate(-50%,-50%);background:#fff;border-radius:14px;padding:20px 25px;color:#403b7d!important;box-shadow:0 12px 35px #18173330;white-space:nowrap}
#vfi-modern #loading p span{font-size:18px!important;color:#403b7d!important;font-weight:800}
#vfi-modern #container,#vfi-modern #container1,#vfi-modern #container2{background:#fff!important;border:1px solid #e5e9f4!important;border-radius:14px!important;box-shadow:0 5px 20px #252a4612;padding:9px!important;max-height:none!important}
#vfi-modern #ngList,#vfi-modern #ngList2{height:auto!important;max-height:57vh;overflow:auto!important;border:1px solid #e5e9f4;border-radius:11px;background:#fff}
#vfi-modern #tableNgList thead th{font-size:12px!important}
#vfi-modern #tableNgList td[id="minus"],#vfi-modern #tableNgList td[id="plus"]{font-size:22px!important;font-weight:800!important;cursor:pointer!important;background:#efedfb!important;color:#514a96!important;text-align:center!important}
#vfi-modern #tableNgList td[id="minus"]{background:#fff0f0!important;color:#c74350!important}
#vfi-modern #tableNgList input[id^="count_"]{font-size:19px!important;max-width:105px;margin:auto;text-align:center!important;min-height:38px!important}
#vfi-modern #btn_cancel,#vfi-modern #btn_confirm{font-size:17px!important;min-height:48px!important}
#vfi-modern .containers{font-size:13px!important;font-weight:700;min-height:28px;margin-bottom:5px}
#vfi-modern .containers .checkmark{width:20px;height:20px}
#vfi-modern .containers .checkmark:after{top:6px;left:6px}
#vfi-modern .containers input:checked[value="OK"]~.checkmark{background:#22a47a!important}
#vfi-modern .containers input:checked[value="NG"]~.checkmark{background:#df5966!important}
.datepicker-dropdown{z-index:31005!important;background:#fff!important;color:#344159!important}
.datepicker table thead th{background:#fff!important;color:#403b7d!important}
/* All Bootstrap modals are portaled to body to prevent backdrop stacking conflicts. */
body>.modal-backdrop{z-index:1040!important}
body>.modal{z-index:1060!important}
body>.modal .modal-dialog{position:relative;z-index:1061!important;width:calc(100% - 28px);max-width:1180px;margin:28px auto}
body>.modal .modal-content{position:relative;z-index:1062!important;opacity:1!important;background:#fff!important;border:0!important;border-radius:16px!important;box-shadow:0 20px 60px rgba(27,28,63,.24)!important;overflow:visible!important}
body>.modal .modal-header{display:flex!important;align-items:center!important;justify-content:space-between!important;background:linear-gradient(110deg,#302d55,#625baa)!important;color:#fff!important;border:0!important;border-radius:16px 16px 0 0!important;padding:15px 20px!important;min-height:55px}
body>.modal .modal-header .modal-title,body>.modal .modal-header span{color:#fff!important;font-size:17px!important;font-weight:800!important}
body>.modal .modal-body{background:#fff!important;color:#344159!important;padding:18px!important;overflow:visible!important}
body>.modal .modal-footer{background:#fafbff!important;border-top:1px solid #e9edf5!important;border-radius:0 0 16px 16px!important;padding:12px 18px!important}
body>.modal .modal-footer .btn{border-radius:8px!important;padding:9px 17px!important}
body>.modal .vfi-x{border:0;background:#ffffff25;color:#fff;font-size:24px;line-height:1;border-radius:8px;cursor:pointer;padding:4px 10px}
body>.modal #judul_detail{font-size:17px!important;color:#403b7d!important;font-weight:800!important;text-align:left!important;margin:0 0 14px!important}
body>.modal #bodyDetail{float:none!important;width:100%!important;padding:0!important}
body>.modal table{font-size:12px!important;width:100%!important;border-collapse:separate!important;border-spacing:0!important}
body>.modal table thead th,body>.modal table thead th[style]{background:#f0eefb!important;color:#403b7d!important;border:0!important;border-bottom:2px solid #dcd8f3!important;padding:11px 9px!important;font-size:11px!important;font-weight:800!important;white-space:nowrap}
body>.modal table tbody td,body>.modal table tbody td[style]{border:0!important;border-bottom:1px solid #e9edf5!important;padding:9px!important;color:#344159!important}
body>.modal table tbody tr:nth-child(odd){background:#f8f9fd}
body>.modal .dataTables_wrapper{overflow:visible!important;color:#485772!important}
body>.modal .dataTables_wrapper .dt-buttons{float:left;margin-bottom:12px}
body>.modal .dataTables_wrapper .dataTables_filter{float:right;margin-bottom:12px;color:#485772!important}
body>.modal .dataTables_wrapper .dataTables_filter input{border:1px solid #dce2ef!important;border-radius:8px!important;background:#fafbff!important;padding:7px 10px!important}
body>.modal #tableDetailTotal{border-spacing:0 7px!important}
body>.modal #tableDetailTotal td{background:#f0eefb!important;color:#403b7d!important;border:0!important;padding:12px!important;font-weight:800!important}
body>.modal #tableDetailTotal tr:first-child td{background:#fff0ef!important;color:#b42337!important}
body>.modal #tableDetailTotal tr:last-child td{background:#fff6dc!important;color:#995e0b!important}
body>.modal-backdrop.show,body>.modal-backdrop.in{opacity:.45!important}
@media(max-width:767px){#vfi-modern{padding:9px}#vfi-modern .vfi-hero{padding:17px}#vfi-modern .vfi-hero h2{font-size:20px!important}body>.modal .modal-dialog{width:calc(100% - 14px)!important;margin:9px auto!important}body>.modal .dataTables_wrapper .dt-buttons,body>.modal .dataTables_wrapper .dataTables_filter{float:none!important;text-align:left!important}}
</style>
@stop
@section('header')
@endsection

@section('content')
<div id="vfi-modern"><div class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small><h2>Master Defect - CRESTEC</h2><p>Inspection dashboard and operational details</p></div>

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
                        <div class="col-md-12" style="padding: 10px;overflow-x: visible;">
                            <button class="btn btn-success pull-right" style="margin-left: 10px;" onclick="$('#modalAdd').modal('show')"><i class="fa fa-plus"></i> Add Defect</button>
                            <table class="table user-table no-wrap" id="tableMaster">
                                <thead>
                                    <tr>
                                        <th style="">#</th>
                                        <th style="">Cat</th>
                                        <th style="">Code</th>
                                        <th style="">Defect</th>
                                        <th style="">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTableMaster">
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade vfi-modern-modal" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ffc654;text-align: center;font-weight: bold;">
                    <span style="width: 100%">EDIT DEFECT</span>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xs-4">
                            <label><b>Category</b></label>
                        </div>
                        <div class="col-xs-8">
                            <input type="hidden" name="id" id="id">
                            <input type="text" name="edit_category" id="edit_category" class="form-control" placeholder="Input Category" style="width: 100%">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4">
                            <label><b>Code</b></label>
                        </div>
                        <div class="col-xs-8">
                            <input type="text" name="edit_code" id="edit_code" class="form-control" placeholder="Input Code" style="width: 100%">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4">
                            <label><b>Defect</b></label>
                        </div>
                        <div class="col-xs-8">
                            <input type="text" name="edit_ng_name" id="edit_ng_name" class="form-control" placeholder="Input Defect" style="width: 100%">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-md-12" style="margin:0px">
                        <div class="row">
                            <button class="btn btn-success" style="width: 100%;margin-bottom: 5px;font-size: 20px;margin-top: 10px;padding-right: 0px" onclick="update()">Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade vfi-modern-modal" id="modalAdd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ffc654;text-align: center;font-weight: bold;">
                    <span style="width: 100%">ADD DEFECT</span>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xs-4">
                            <label><b>Category</b></label>
                        </div>
                        <div class="col-xs-8">
                            <input type="text" name="add_category" id="add_category" class="form-control" placeholder="Input Category" style="width: 100%">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4">
                            <label><b>Code</b></label>
                        </div>
                        <div class="col-xs-8">
                            <input type="text" name="add_code" id="add_code" class="form-control" placeholder="Input Code" style="width: 100%">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-4">
                            <label><b>Defect</b></label>
                        </div>
                        <div class="col-xs-8">
                            <input type="text" name="add_ng_name" id="add_ng_name" class="form-control" placeholder="Input Defect" style="width: 100%">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="col-md-12" style="margin:0px">
                        <div class="row">
                            <button class="btn btn-success" style="width: 100%;margin-bottom: 5px;font-size: 20px;margin-top: 10px;padding-right: 0px" onclick="add()">Add</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('scripts')
<!-- <script src="{{ url("js/jquery-3.5.1.js") }}"></script> -->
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

<script>
$(function(){
 $('body').addClass('sidebar-collapse');
 $('.modal').each(function(){ if(this.parentElement !== document.body){ $(this).appendTo(document.body); } });
});
</script>
<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    jQuery(document).ready(function() {
        $('.select2').select2();
        fetchData();
        $('.datepicker').datepicker({
            <?php $tgl_max = date('Y-m-d') ?>
            autoclose: true,
            format: "yyyy-mm-dd",
            todayHighlight: true,   
            endDate: '<?php echo $tgl_max ?>'
        });
    });

    var audio_error = new Audio('{{ url("sounds/error.mp3") }}');

    function fetchData() {
        $('#loading').show();
        // var data = {
        //     material:$('#material').val(),
        //     date_from:$('#date_from').val(),
        //     date_to:$('#date_to').val(),
        // }
        $.get('{{ url("fetch/outgoing/crestec/master_defect") }}',  function(result, status, xhr){
            if(result.status){
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableMaster')) { $('#tableMaster').DataTable().clear().destroy(); }
                $("#bodyTableMaster").html('');
                var bodyTable = '';
                var index = 1;
                for (var i = 0; i < result.defect.length; i++) {
                    bodyTable += '<tr>';
                    bodyTable += '<td>'+index+'</td>';
                    bodyTable += '<td>'+result.defect[i].category+'</td>';
                    bodyTable += '<td>'+result.defect[i].code+'</td>';
                    bodyTable += '<td>'+result.defect[i].ng_name+'</td>';
                    bodyTable += '<td>';
                    bodyTable += '<button onclick="edit(\''+result.defect[i].id+'\',\''+result.defect[i].category+'\',\''+result.defect[i].code+'\',\''+result.defect[i].ng_name+'\')" class="btn btn-warning">Edit</button>';
                    bodyTable += '<button onclick="deleteDefect(\''+result.defect[i].id+'\')" class="btn btn-danger" style="margin-left:5px;">Delete</button>';
                    bodyTable += '</td>';
                    bodyTable += '</tr>';
                    index++;
                }
                $('#bodyTableMaster').append(bodyTable);

                var table = $('#tableMaster').DataTable({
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
                    'autoWidth': false,
                    "sPaginationType": "full_numbers",
                    "bJQueryUI": false,
                    "bAutoWidth": false,
                    "processing": true
                });
                $('#loading').hide();
            }else{
                $('#loading').hide();
                openErrorGritter('Error!',result.message);
            }
        });
    }

    function edit(id,category,code,ng_name) {
        $('#id').val(id);
        $('#edit_category').val(category);
        $('#edit_code').val(code);
        $('#edit_ng_name').val(ng_name);
        $('#modalEdit').modal('show');
    }

    function update() {
        if (confirm('Apakah Anda yakin?')) {
            $('#loading').show();
            var data = {
                category:$('#edit_category').val(),
                code:$('#edit_code').val(),
                id:$('#id').val(),
                ng_name:$('#edit_ng_name').val(),
            }

            $.post('{{ url("update/outgoing/crestec/master_defect") }}',data,  function(result, status, xhr){
                if(result.status){
                    $('#loading').hide();
                    $('#modalEdit').modal('hide');
                    fetchData();
                    openSuccessGritter('Success!',result.message);
                }else{
                    $('#loading').hide();
                    openErrorGritter('Error!',result.message);
                }
            });
        }
    }

    function add() {
        if (confirm('Apakah Anda yakin?')) {
            $('#loading').show();
            var data = {
                category:$('#add_category').val(),
                code:$('#add_code').val(),
                ng_name:$('#add_ng_name').val(),
            }

            $.post('{{ url("input/outgoing/crestec/master_defect") }}',data,  function(result, status, xhr){
                if(result.status){
                    $('#loading').hide();
                    $('#modalAdd').modal('hide');
                    fetchData();
                    openSuccessGritter('Success!',result.message);
                }else{
                    $('#loading').hide();
                    openErrorGritter('Error!',result.message);
                }
            });
        }
    }

    function deleteDefect(id) {
        if (confirm('Apakah Anda yakin?')) {
            $('#loading').show();
            var data = {
                id:id
            }

            $.post('{{ url("delete/outgoing/crestec/master_defect") }}',data,  function(result, status, xhr){
                if(result.status){
                    $('#loading').hide();
                    fetchData();
                    openSuccessGritter('Success!',result.message);
                }else{
                    $('#loading').hide();
                    openErrorGritter('Error!',result.message);
                }
            });
        }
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

    function getFormattedDateTime(date) {
        var year = date.getFullYear();

        var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
          "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
        ];

        var month = (date.getMonth()+1).toString();
        month = month.length > 1 ? month : '0' + month;

        var day = date.getDate().toString();
        day = day.length > 1 ? day : '0' + day;

        var hour = date.getHours();
        if (hour < 10) {
            hour = "0" + hour;
        }

        var minute = date.getMinutes();
        if (minute < 10) {
            minute = "0" + minute;
        }
        var second = date.getSeconds();
        if (second < 10) {
            second = "0" + second;
        }
        
        // return day + '-' + monthNames[month] + '-' + year +'<br>'+ hour +':'+ minute +':'+ second;
        return year+'-'+month+'-'+day;
    }
</script>

</div>
@endsection