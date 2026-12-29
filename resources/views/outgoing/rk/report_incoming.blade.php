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

    .bootstrap-datetimepicker-widget { background-color: #fff !important; }

    .datepicker-days > table > thead >tr>th,
    .datepicker-months > table > thead>tr>th,
    .datepicker-years > table > thead>tr>th,
    .datepicker-decades > table > thead>tr>th,
    .datepicker-centuries > table > thead>tr>th{
        background-color: white;
        color: #999 !important;
    }

/* RK VFI unified visual theme */
body .content-wrapper{background:#f3f5fb!important}#rk-modern{padding:14px 18px 26px;max-width:1650px;margin:auto;color:#344159}#rk-modern .rk-hero{background:linear-gradient(110deg,#302d55,#504995,#6862b5);padding:22px 26px;border-radius:16px;margin-bottom:16px;color:#fff;box-shadow:0 8px 25px #28254a24}#rk-modern .rk-hero small{font-size:11px;color:#e7e3ff;font-weight:800;letter-spacing:1px}#rk-modern .rk-hero h2{font-size:23px!important;color:#fff!important;margin:6px 0!important;font-weight:800!important}#rk-modern .rk-hero p{font-size:12px;color:#e7e3ff;margin:0}
#rk-modern .container-fluid{padding:0!important;min-height:0!important}#rk-modern .row{margin-left:-6px!important;margin-right:-6px!important}#rk-modern .row>[class*="col-"]{padding-left:6px!important;padding-right:6px!important}#rk-modern .card,#rk-modern .rk-panel{background:#fff!important;border:1px solid #e4e8f2!important;border-radius:14px!important;box-shadow:0 4px 16px #29254b10!important;margin-bottom:14px!important;overflow:visible!important}#rk-modern .card-body,#rk-modern .rk-panel{padding:15px!important}
#rk-modern .form-control,#rk-modern input:not([type=radio]):not([type=checkbox]):not([type=hidden]),#rk-modern select{border:1px solid #dce2ef!important;border-radius:9px!important;background:#fafbff!important;color:#293650!important;min-height:38px;max-width:100%;font-size:14px!important}#rk-modern .btn,body>.modal .btn{border-radius:9px!important;padding:8px 13px!important;font-weight:700!important}#rk-modern .btn-success,#rk-modern .btn-primary,body>.modal .btn-primary{background:#625bad!important;border-color:#625bad!important;color:#fff!important}#rk-modern .btn-danger,body>.modal .btn-danger{background:#df5966!important;border-color:#df5966!important;color:#fff!important}
#rk-modern table.table:not(.rk-numpad),body>.modal table.table:not(.rk-numpad){border:1px solid #d4dbea!important;border-collapse:collapse!important;background:#fff!important;width:100%!important;font-size:12px!important}#rk-modern table.table:not(.rk-numpad) th,#rk-modern table.table:not(.rk-numpad) thead td,body>.modal table.table:not(.rk-numpad) th,body>.modal table.table:not(.rk-numpad) thead td{background:#e9e6f8!important;background-color:#e9e6f8!important;color:#302c68!important;border:1px solid #cbd2e5!important;padding:10px 8px!important;font-size:12px!important;font-weight:800!important;text-align:center!important;vertical-align:middle!important}#rk-modern table.table:not(.rk-numpad) td,body>.modal table.table:not(.rk-numpad) tbody td{border:1px solid #d7ddec!important;padding:8px!important;color:#344159!important;vertical-align:middle!important}#rk-modern table.table:not(.rk-numpad) tbody tr:nth-child(even){background:#f8f9fd!important}
#rk-modern #ngList2{max-height:560px;overflow:auto;border-radius:10px}#rk-modern td[id="plus"],#rk-modern td[id="minus"]{cursor:pointer!important;font-size:23px!important;font-weight:800!important}#rk-modern td[id="plus"]{background:#dcfce7!important;color:#15803d!important}#rk-modern td[id="minus"]{background:#fee2e2!important;color:#dc2626!important}#rk-modern #container,#rk-modern #container1,#rk-modern #container2{background:#fff!important;border:1px solid #e4e8f2!important;border-radius:14px!important;padding:10px!important;max-height:none!important}#rk-modern #loading{background:#25234a66!important;opacity:1!important}#rk-modern #loading p{left:50%!important;top:50%!important;transform:translate(-50%,-50%);background:white;padding:20px;border-radius:12px;color:#403b7d!important}#rk-modern #loading p span{font-size:18px!important;color:#403b7d!important}
body>.modal-backdrop{z-index:1040!important}body>.modal{z-index:1060!important}body>.modal .modal-dialog{width:calc(100% - 24px)!important;max-width:1300px!important;margin:25px auto!important}body>.modal .modal-content{background:#fff!important;border:0!important;border-radius:15px!important;box-shadow:0 20px 60px #201e443b!important}body>.modal .modal-header{background:linear-gradient(110deg,#302d55,#625baa)!important;color:white!important;padding:15px 18px!important;border-radius:15px 15px 0 0!important;display:flex!important;align-items:center!important;justify-content:space-between!important}body>.modal .modal-title{color:white!important;font-weight:800!important;font-size:17px!important}body>.modal .modal-body{background:#fff!important;color:#344159!important;padding:18px!important;overflow-x:auto!important}body>.modal .modal-footer{background:#fafbff!important;border-top:1px solid #e9edf5!important;border-radius:0 0 15px 15px!important;padding:12px 18px!important}body>.modal .rk-x{background:#ffffff25;color:white;border:0;border-radius:8px;font-size:23px;padding:3px 10px;cursor:pointer}
/* Numpad is independent of Bootstrap modal styling */
table.rk-numpad{position:fixed!important;top:50%!important;left:50%!important;transform:translate(-50%,-50%)!important;z-index:30102!important;width:300px!important;max-width:calc(100vw - 24px)!important;table-layout:fixed!important;border-collapse:separate!important;border-spacing:5px!important;padding:10px!important;background:#f7f8fc!important;border-radius:14px!important;box-shadow:0 18px 55px #211d4d55!important}table.rk-numpad td{border:0!important;padding:0!important}table.rk-numpad button{width:100%!important;height:49px!important;min-width:0!important;font-size:18px!important;font-weight:800!important;border-radius:9px!important;padding:3px!important}table.rk-numpad input{width:100%!important;height:54px!important;font-size:24px!important;text-align:center!important}
.datepicker-dropdown{z-index:31010!important}.datepicker table thead th{background:white!important;color:#344159!important}@media(max-width:767px){#rk-modern{padding:9px}#rk-modern .rk-hero{padding:17px}}
</style>
@stop
@section('header')
    <div class="page-breadcrumb" style="padding-top: 10px;padding-left: 15px;padding-bottom: 10px">
        <div class="row align-items-center">
            <div class="col-md-6 col-8 align-self-center">
                <h3 class="page-title mb-0 p-0">{{$title}}<span class="text-purple"> {{$title_jp}}</span></h3>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div id="rk-modern"><div class="rk-hero"><small>VFI / RK QUALITY MANAGEMENT</small><h2>Incoming Inspection Report</h2><p>Quality inspection and operational details</p></div>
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
                        <h4 style="padding: 0px">Filter</h4>
                            <div class="col-md-4" style="padding-left: 5px;text-align: left;display: inline-block;">
                                <label>Date From</label>
                                <div class="input-group date">
                                    <div class="input-group-addon bg-green" style="border: none; background-color: #469937; color: white;">
                                        <i class="fa fa-calendar" style="padding: 10px"></i>
                                    </div>
                                    <input type="text" class="form-control datepicker" id="date_from" name="date_from" placeholder="Select Date From">
                                </div>
                            </div>
                            <div class="col-md-4" style="padding-left: 5px;text-align: left;display: inline-block;">
                                <label>Date To</label>
                                <div class="input-group date">
                                    <div class="input-group-addon bg-green" style="border: none; background-color: #469937; color: white;">
                                        <i class="fa fa-calendar" style="padding: 10px"></i>
                                    </div>
                                    <input type="text" class="form-control datepicker" id="date_to" name="date_to" placeholder="Select Date To">
                                </div>
                            </div>
                            <div class="col-md-8" style="padding-left: 5px;text-align: left;display: inline-block;padding-top: 10px">
                                <label>Material</label>
                                <div class="form-group">
                                    <select class="form-control select2" multiple="multiple" id='materialSelect' onchange="changeMaterial()" data-placeholder="Select Material" style="width: 100%;color: black !important">
                                        @foreach($materials as $material)
                                        <option value="{{$material->material_number}}">{{$material->material_number}} - {{$material->material_description}}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="material" id="material" style="color: black !important" hidden>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{ url('index/outgoing/'.$vendor) }}" class="btn btn-warning">Back</a>
                                    <a href="{{ url('index/incoming/rk/report') }}" class="btn btn-danger">Clear</a>
                                    <a class="btn btn-primary col-sm-14" href="javascript:void(0)" onclick="fetchData()">Search</a>
                                    <!-- <button class="btn btn-success"><i class="fa fa-download"></i> Export Excel Without Merge</button> -->
                                    <!-- <input class="btn btn-success" type="submit" name="publish" value="Export Excel Without Merge">
                                    <input class="btn btn-warning" type="submit" name="save" value="Export Excel With Merge"> -->
                                </div>
                            </div>
                        <div class="col-md-12" style="padding: 10px;overflow-x: scroll;">
                            <table class="table user-table no-wrap" id="tableReport">
                                <thead>
                                    <tr>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Date</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Invoice</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Inspection Level</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Lot Number</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Material</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Desc</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">HPL</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Qty Rec</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Qty Check</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Defect</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Repair</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Return</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Scrap</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Note</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">NG Ratio</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;">Lot Status</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTableReport">
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('scripts')
<script>$(function(){ $('body').addClass('sidebar-collapse'); $('.modal').each(function(){if(this.parentElement!==document.body)$(this).appendTo(document.body);}); $(document).off('click.rkClose','[data-rk-close]').on('click.rkClose','[data-rk-close]',function(e){e.preventDefault();$('#modalDetail').modal('hide');}); });</script>

<script src="<?php echo e(url("js/jquery.numpad.js")); ?>"></script>
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>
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

    function changeMaterial() {
        $("#material").val($("#materialSelect").val());
    }
    function changeInspectionLevel() {
        $("#inspection_level").val($("#inspectionLevelSelect").val());
    }

    function fetchData() {
        var data = {
            vendor:'{{$vendor_name}}',
            material:$('#material').val(),
            
        }
        $.get('{{ url("fetch/incoming/rk/report") }}',data,  function(result, status, xhr){
            if(result.status){
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableReport')) { $('#tableReport').DataTable().clear().destroy(); }
                $("#bodyTableReport").html('');
                var tableData = '';
                var index = 0;
                $.each(result.incoming, function(key, value) {
                    
                    var jumlah = 0;

                    if (value.ng_name != null) {
                        var ng_name = value.ng_name.split('_');
                        var ng_qty = value.ng_qty.split('_');
                        var status_ng = value.status_ng.split('_');
                        if (value.note_ng != null) {
                            var note_ng = value.note_ng.split('_');
                        }else{
                            var note_ng = "";
                        }
                        jumlah = ng_name.length;
                    }else{
                        jumlah = 1;
                    }

                    
                    for (var i = 0; i < jumlah; i++) {
                        tableData += '<tr>';
                        tableData += '<td>'+ value.created +'</td>';
                        tableData += '<td>'+ value.invoice +'</td>';
                        tableData += '<td>'+ value.inspection_level +'</td>';
                        tableData += '<td>'+ value.lot_number +'</td>';
                        tableData += '<td>'+ value.material_number +'</td>';
                        tableData += '<td>'+ value.material_description +'</td>';
                        tableData += '<td>'+ value.hpl +'</td>';
                        tableData += '<td>'+ value.qty_rec +'</td>';
                        tableData += '<td>'+ value.qty_check +'</td>';
                        if (value.ng_name != null) {
                            tableData += '<td>';
                            tableData += '<span class="label label-danger">'+ng_name[i]+'</span><br>';
                            tableData += '</td>';
                            if (status_ng[i] == 'Repair') {
                                tableData += '<td>';
                                tableData += '<span class="label label-danger">'+ng_qty[i]+'</span><br>';
                                tableData += '</td>';
                                tableData += '<td>';
                                tableData += '</td>';
                                tableData += '<td>';
                                tableData += '</td>';
                            }else if (status_ng[i] == 'Return') {
                                tableData += '<td>';
                                tableData += '</td>';
                                tableData += '<td>';
                                tableData += '<span class="label label-danger">'+ng_qty[i]+'</span><br>';
                                tableData += '</td>';
                                tableData += '<td>';
                                tableData += '</td>';
                            }else if (status_ng[i] == 'Scrap') {
                                tableData += '<td>';
                                tableData += '</td>';
                                tableData += '<td>';
                                tableData += '</td>';
                                tableData += '<td>';
                                tableData += '<span class="label label-danger">'+ng_qty[i]+'</span><br>';
                                tableData += '</td>';
                            }
                            if (note_ng.length > 0) {
                                tableData += '<td>';
                                tableData += '<span class="label label-danger">'+note_ng[i]+'</span><br>';
                                tableData += '</td>';
                            }else{
                                tableData += '<td>';
                                tableData += '</td>';
                            }
                        }else{
                            tableData += '<td>';
                            tableData += '</td>';
                            tableData += '<td>';
                            tableData += '</td>';
                            tableData += '<td>';
                            tableData += '</td>';
                            tableData += '<td>';
                            tableData += '</td>';
                            tableData += '<td>';
                            tableData += '</td>';
                        }
                        tableData += '<td style="vertical-align:middle; text-align:right;">'+ parseFloat(value.ng_ratio).toFixed(2) +'</td>';
                        tableData += '<td style="vertical-align:middle">'+ value.status_lot +'</td>';
                        tableData += '</tr>';
                    }
                    index++;
                });
                $('#bodyTableReport').append(tableData);

                var table = $('#tableReport').DataTable({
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