@extends('layouts.master')
@section('styles')
<link href="{{ url("css/jquery.gritter.css") }}" rel="stylesheet">
<!-- <link href="{{ url("css/bootstrap.css") }}" rel="stylesheet"> -->
<link href="{{ url("css/dataTables.bootstrap4.min.css") }}" rel="stylesheet">
<link rel="stylesheet" href="{{ url("css/buttons.dataTables.min.css")}}">
<style type="text/css">
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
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

/* VFI unified modern theme: scoped to this view, preserving operational IDs */
body{background:#f1f3f9!important}
#vfi-modern{font-family:'Plus Jakarta Sans',Arial,sans-serif;color:#29344b;padding:12px 18px 26px;min-height:85vh}
#vfi-modern *{box-sizing:border-box}
#vfi-modern .vfi-hero{background:linear-gradient(115deg,#302d55,#4d478f 65%,#6961b4);border-radius:16px;padding:20px 25px;margin-bottom:16px;box-shadow:0 8px 25px rgba(48,45,85,.16);color:#fff}
#vfi-modern .vfi-hero h2{font-size:24px!important;color:white!important;font-weight:800!important;margin:6px 0}
#vfi-modern .vfi-hero small{font-size:11px;color:#e7e3ff;font-weight:800;letter-spacing:1.1px}
#vfi-modern .vfi-hero p{font-size:12px;color:#e2e0f7;margin:0}
#vfi-modern .row{margin-left:-6px;margin-right:-6px}
#vfi-modern [class*="col-"]{padding-left:6px!important;padding-right:6px!important}
#vfi-modern .card,#vfi-modern .vfi-panel{background:#fff;border:1px solid #e5e9f4;border-radius:14px;box-shadow:0 3px 15px rgba(39,42,80,.07);margin-bottom:14px;overflow:visible}
#vfi-modern .card-body{padding:14px!important}
#vfi-modern .vfi-panel{padding:14px}
#vfi-modern h4{font-weight:800;color:#403b7d}
#vfi-modern .form-control,#vfi-modern input:not([type=radio]):not([type=checkbox]):not([type=hidden]),#vfi-modern select,#vfi-modern textarea{border:1px solid #dce2ef;border-radius:8px;background:#fbfcff;color:#26334b;min-height:38px;max-width:100%}
#vfi-modern .form-control:focus,#vfi-modern input:focus{border-color:#6c63b6;box-shadow:0 0 0 3px rgba(108,99,182,.13);outline:0}
#vfi-modern label{color:#555f7a;font-weight:700}
#vfi-modern .btn{border-radius:8px;font-weight:700;box-shadow:none;padding:8px 13px}
#vfi-modern .btn-primary,#vfi-modern .btn-success{background:#6059a6;border-color:#6059a6;color:white}
#vfi-modern .btn-primary:hover,#vfi-modern .btn-success:hover{background:#494286;border-color:#494286}
#vfi-modern .btn-danger{background:#dc5360;border-color:#dc5360;color:#fff}
#vfi-modern .btn-warning{background:#f4bb50;border-color:#f4bb50;color:#352e4b}
#vfi-modern .table{font-size:12px!important;color:#35415b;border-collapse:separate;border-spacing:0;width:100%!important}
#vfi-modern .table thead th,#vfi-modern .table thead th[style]{background:#f0eefb!important;color:#403b7d!important;border:0!important;border-bottom:2px solid #dcd8f3!important;padding:10px 9px!important;vertical-align:middle!important;font-size:11px!important;font-weight:800!important;white-space:nowrap}
#vfi-modern .table tbody td{padding:9px 8px!important;border-bottom:1px solid #e9edf5!important;vertical-align:middle;color:#344159}
#vfi-modern .table tbody tr:nth-child(odd){background:#f8f9fd}
#vfi-modern .table tbody tr:hover{background:#f0eefb}
#vfi-modern .table-responsive{border:1px solid #e9edf5;border-radius:10px;overflow-x:auto}
#vfi-modern .dataTables_wrapper{width:100%;overflow:visible!important}
#vfi-modern .dataTables_wrapper .dt-buttons{margin:0 0 10px}
#vfi-modern .dataTables_wrapper .dataTables_filter{margin:0 0 10px;color:#56627b}
#vfi-modern .dataTables_wrapper .dataTables_filter input{border:1px solid #dce2ef;border-radius:8px;padding:6px 10px;background:#fafbff}
#vfi-modern .dt-button-collection{z-index:31000!important}
#vfi-modern .dataTables_paginate .paginate_button.current{background:#6059a6!important;color:#fff!important}
#vfi-modern .select2-container{max-width:100%;width:100%!important}
#vfi-modern .select2-selection{border:1px solid #dce2ef!important;border-radius:8px!important;min-height:38px!important;background:#fafbff!important}
#vfi-modern #container,#vfi-modern #container1,#vfi-modern #container2{background:white;border:1px solid #e8eaf3;border-radius:13px;padding:8px;min-height:390px;max-height:650px}
#vfi-modern #ngList2{height:auto;max-height:65vh;overflow:auto;background:#fff;border:1px solid #e9edf5;border-radius:12px}
#vfi-modern #ngTemp{background:white;border-radius:10px}
#vfi-modern .gambar{border:1px solid #e4e8f3!important;background:#fff!important;border-radius:13px!important;box-shadow:0 3px 12px #252a4614;margin:8px!important;overflow:hidden}
#vfi-modern #loading{background:rgba(35,33,72,.42)!important;opacity:1!important;backdrop-filter:blur(2px);z-index:30001}
#vfi-modern #loading p{left:50%!important;top:48%!important;transform:translate(-50%,-50%);background:#fff;border-radius:14px;padding:20px 25px;box-shadow:0 12px 35px #18173330;color:#403b7d!important;white-space:nowrap}
#vfi-modern #loading p span{font-size:18px!important;color:#403b7d!important;font-weight:800}
#vfi-modern .input-group-addon{background:#6059a6!important;border-color:#6059a6!important;color:#fff!important;border-radius:8px 0 0 8px}
#vfi-modern input[type=number]{font-size:clamp(15px,1.4vw,22px)!important}
#vfi-modern .page-wrapper{padding-top:0}
/* Modal may be portaled outside content: style by dedicated class */
.vfi-modern-modal .modal-dialog{width:min(96vw,1140px)!important;max-width:1140px!important;margin:25px auto!important}
.vfi-modern-modal .modal-content{border:0;border-radius:15px;box-shadow:0 18px 55px #22204440;overflow:visible}
.vfi-modern-modal .modal-header{display:flex;align-items:center;justify-content:space-between;background:linear-gradient(110deg,#302d55,#625baa)!important;color:white;border-radius:14px 14px 0 0;padding:15px 20px;min-height:54px}
.vfi-modern-modal .modal-header .modal-title{color:white!important;font-weight:800!important;font-size:17px!important}
.vfi-modern-modal .modal-body{padding:18px!important;color:#35415b}
.vfi-modern-modal .modal-footer{padding:12px 18px;border-top:1px solid #edf0f6}
.vfi-modern-modal .modal-footer .btn{border-radius:8px;padding:8px 16px}
.vfi-modern-modal .table-responsive{border:1px solid #e9edf5;border-radius:10px;overflow-x:auto}
.vfi-modern-modal table thead th,.vfi-modern-modal table thead th[style]{background:#f0eefb!important;color:#403b7d!important;border-bottom:2px solid #dcd8f3!important;padding:11px 9px!important;white-space:nowrap;font-weight:800!important}
.vfi-modern-modal table tbody td{padding:9px!important;border-bottom:1px solid #e9edf5!important;color:#35415b}
.vfi-modern-modal .dataTables_wrapper{overflow:visible!important}
.vfi-modern-modal .dt-button-collection{z-index:31000!important}
.vfi-modern-modal .vfi-x{border:0;background:rgba(255,255,255,.18);color:white;font-size:24px;line-height:1;border-radius:7px;cursor:pointer;padding:4px 9px}
.vfi-modern-modal .vfi-x:hover{background:rgba(255,255,255,.32)}
.datepicker-dropdown{z-index:31005!important;background:#fff!important;color:#344159!important}
.datepicker table thead th{background:#fff!important;color:#403b7d!important}
@media(max-width:800px){#vfi-modern{padding:9px}#vfi-modern .vfi-hero{padding:17px}#vfi-modern .vfi-hero h2{font-size:20px!important}#vfi-modern .row>[class*="col-"]{margin-bottom:8px}#vfi-modern #container,#vfi-modern #container1,#vfi-modern #container2{height:390px!important}}


/* VFI detail modal and table consistency */
#vfi-modern #tableReport thead th,#vfi-modern #tableReport thead th[style],
#modalDetail #tableDetail thead th,#modalDetail #tableDetail thead th[style]{background:#f0eefb!important;color:#403b7d!important;border:0!important;border-bottom:2px solid #dcd8f3!important;padding:12px 10px!important;font-size:12px!important;font-weight:800!important;white-space:nowrap;text-align:center!important}
#vfi-modern #tableReport tbody td,#modalDetail #tableDetail tbody td{color:#344159!important;padding:10px 9px!important;border-bottom:1px solid #e9edf5!important;vertical-align:middle}
#vfi-modern #tableReport tbody tr:nth-child(odd),#modalDetail #tableDetail tbody tr:nth-child(odd){background:#f8f9fd!important}
#vfi-modern #tableReport tbody tr:hover,#modalDetail #tableDetail tbody tr:hover{background:#f1effb!important}
#vfi-modern #tableReport_wrapper,#modalDetail #tableDetail_wrapper{color:#44516b!important;overflow:visible!important}
#vfi-modern #tableReport_wrapper .dataTables_filter,#modalDetail #tableDetail_wrapper .dataTables_filter,
#modalDetail #tableDetail_wrapper .dataTables_info{color:#44516b!important}
#modalDetail{z-index:1050}
#modalDetail .modal-dialog{width:calc(100% - 30px)!important;max-width:1180px!important;margin:28px auto!important}
#modalDetail .modal-content{background:#fff!important;border:0!important;border-radius:16px!important;box-shadow:0 20px 60px rgba(27,28,63,.26)!important;overflow:visible!important}
#modalDetail .modal-header{background:linear-gradient(120deg,#302d55,#605ca8)!important;border:0!important;border-radius:16px 16px 0 0!important;padding:16px 22px!important;min-height:58px!important;display:flex!important;align-items:center!important;justify-content:space-between!important}
#modalDetail .modal-header .modal-title{color:white!important;font-size:17px!important;font-weight:800!important;margin:0!important}
#modalDetail .vfi-x{float:none!important;position:static!important;background:rgba(255,255,255,.16)!important;color:#fff!important;border:0!important;border-radius:8px!important;padding:4px 11px!important;font-size:24px!important;line-height:1!important;cursor:pointer!important}
#modalDetail .modal-body{background:#fff!important;color:#344159!important;padding:18px 20px!important;min-height:100px!important;overflow:visible!important}
#modalDetail #judul_detail{font-size:18px!important;color:#403b7d!important;font-weight:800!important;margin:0 0 16px!important;text-align:left!important}
#modalDetail #bodyDetail{float:none!important;width:100%!important;padding:0!important}
#modalDetail .vfi-detail-scroll{width:100%;overflow-x:auto;border:1px solid #e6e8f2;border-radius:10px;margin-bottom:12px}
#modalDetail #tableDetail{width:100%!important;margin-bottom:0!important;border-collapse:separate!important;border-spacing:0!important}
#modalDetail #tableDetail_wrapper .dt-buttons{float:left!important;margin:0 0 12px!important}
#modalDetail #tableDetail_wrapper .dataTables_filter{float:right!important;margin:0 0 12px!important}
#modalDetail #tableDetail_wrapper .dataTables_filter input{border:1px solid #dce2ef!important;background:#fafbff!important;border-radius:8px!important;color:#27344e!important;padding:7px 10px!important;min-height:34px}
#modalDetail #tableDetail_wrapper .dataTables_info{clear:both!important;padding-top:12px!important}
#modalDetail #tableDetail_wrapper .dataTables_paginate{padding-top:8px!important}
#modalDetail .modal-footer{background:#fafbff!important;border-top:1px solid #e9edf5!important;padding:13px 20px!important;border-radius:0 0 16px 16px!important}
#modalDetail .modal-footer .btn{border-radius:9px!important;padding:9px 17px!important}
#modalDetail #tableDetailTotal{width:100%!important;margin-top:14px!important;border:0!important;border-collapse:separate!important;border-spacing:0 7px!important}
#modalDetail #tableDetailTotal tr{background:transparent!important;border:0!important}
#modalDetail #tableDetailTotal td{background:#f0eefb!important;color:#403b7d!important;border:0!important;padding:12px 14px!important;font-weight:800!important;font-size:13px!important}
#modalDetail #tableDetailTotal tr:nth-child(1) td{background:#fff0ef!important;color:#b42337!important}
#modalDetail #tableDetailTotal tr:nth-child(2) td{background:#f0eefb!important;color:#403b7d!important}
#modalDetail #tableDetailTotal tr:nth-child(3) td{background:#fff6dc!important;color:#995e0b!important}
#modalDetail .dt-button-collection,#vfi-modern .dt-button-collection{z-index:31000!important}
#vfi-modern .dataTables_wrapper .dt-buttons{margin-bottom:12px}
#vfi-modern .dataTables_wrapper .dataTables_filter{color:#44516b!important;margin-bottom:12px}
@media(max-width:767px){#modalDetail .modal-dialog{width:calc(100% - 16px)!important;margin:12px auto!important}#modalDetail .modal-body{padding:12px!important}#modalDetail #tableDetail_wrapper .dt-buttons,#modalDetail #tableDetail_wrapper .dataTables_filter{float:none!important;text-align:left!important}}
</style>
@stop
@section('header')
@endsection

@section('content')
<div id="vfi-modern"><div class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small><h2>Incoming Check Report</h2><p>Inspection dashboard and operational details</p></div>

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
                                    {{-- <a href="{{ url('index/outgoing/'.$vendor) }}" class="btn btn-warning">Back</a>
                                    <a href="{{ url('index/incoming/arisa/report') }}" class="btn btn-danger">Clear</a> --}}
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

</div>
@stop
@section('scripts')
<script src="<?php echo e(url("js/jquery.numpad.js")); ?>"></script>
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="{{ url("js/highcharts/highcharts.js") }}"></script>
<script src="{{ url("js/highcharts/modules/accessibility.js") }}"></script>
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
        $('body').addClass('sidebar-collapse');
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
        $.get('{{ url("fetch/incoming/arisa/report") }}',data,  function(result, status, xhr){
            if(result.status){
                if($.fn.DataTable && $.fn.DataTable.isDataTable('#tableReport')){$('#tableReport').DataTable().clear();
                $('#tableReport').DataTable().destroy();}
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
@endsection