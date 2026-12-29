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


/* Consistent ARISA DataTables header: override legacy inline blue and global white text */
#vfi-modern #tableKensa thead tr th,
#vfi-modern #tableKensa thead tr th[style],
#vfi-modern #tableKensa.dataTable thead th {
 background:#eeeafa!important;color:#403b7d!important;
 border:0!important;border-bottom:2px solid #d7d1f0!important;
 padding:12px 10px!important;font-size:12px!important;font-weight:800!important;
 text-align:center!important;vertical-align:middle!important;white-space:nowrap;
}
#vfi-modern #tableKensa thead tr th:hover{background:#e4def7!important;color:#302c68!important}
#vfi-modern #tableKensa thead .sorting:before,
#vfi-modern #tableKensa thead .sorting:after,
#vfi-modern #tableKensa thead .sorting_asc:before,
#vfi-modern #tableKensa thead .sorting_asc:after,
#vfi-modern #tableKensa thead .sorting_desc:before,
#vfi-modern #tableKensa thead .sorting_desc:after{color:#605ca8!important;opacity:.65!important}
#vfi-modern #tableKensa tbody td{border-bottom:1px solid #e9edf5!important;padding:9px 10px!important}
#vfi-modern #tableKensa_wrapper .dt-buttons{margin-bottom:12px}
#vfi-modern #tableKensa_wrapper .dataTables_filter{margin-bottom:12px}
#vfi-modern #tableKensa_wrapper .dt-button-collection{z-index:31000!important}
</style>
@stop
@section('header')
@endsection

@section('content')
<div id="vfi-modern"><div class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small><h2>QC Report - ARISA</h2><p>Inspection dashboard and operational details</p></div>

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
                                    <button class="btn btn-primary col-sm-14" onclick="fetchData()">Search</button>
                                    <!-- <button class="btn btn-success"><i class="fa fa-download"></i> Export Excel Without Merge</button> -->
                                    <!-- <input class="btn btn-success" type="submit" name="publish" value="Export Excel Without Merge">
                                    <input class="btn btn-warning" type="submit" name="save" value="Export Excel With Merge"> -->
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-xs-12" style="text-align: center;">
                <div class="card">
                    <div class="card-body" style="padding: 0px">
                        <div class="col-md-12" style="padding: 10px;overflow-x: scroll;">
                            <table class="table user-table no-wrap" id="tableKensa">
                                <thead>
                                    <tr>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">SO Number</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">SN</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Date</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 2%">Material</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Inspector</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Qty Check</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Point Check Type</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 3%">Point Check</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 2%">Standard</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Upper</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Lower</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Product No.</th>
                                        <th style="background-color: #3f50b5 !important;color: white !important;width: 1%">Result</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTableKensa">
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="modal fade vfi-modern-modal" id="modalSoNumber" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <!-- <div class="modal-header" style="background-color: #ffc654;text-align: center;"><button type="button" class="vfi-x" aria-label="Close" onclick="if(window.jQuery && jQuery.fn.modal){jQuery(this).closest(\'.modal\').modal(\'hide\');}else{this.closest(\'.modal\').style.display=\'none\';}">&times;</button>
                
            </div> -->
            <div class="modal-body">

                <div style="background-color: #ffc654;text-align: center;margin-bottom: 10px">
                    <center style="padding: 5px;width: 100%"><h4 class="modal-title" id="myModalLabel" style="font-weight: bold;">PILIH HASIL QC FINAL CEK</h4></center>
                </div>
                <div class="row" id="divSerialNumber" style="margin-bottom: 10px">
                    <div class="col-md-12">
                        <select class="form-control" id="final_serial_number" name="final_serial_number" data-placeholder="Pilih Serial Number" style="width: 100%">

                        </select>
                    </div>
                </div>

                <div style="background-color: #ffc654;text-align: center;margin-bottom: 10px">
                    <div class="col-md-12">
                        <center style="padding: 5px;width: 100%"><h4 class="modal-title" id="myModalLabel" style="font-weight: bold;">MASUKKAN SALES ORDER NUMBER</h4></center>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <input type="text" class="pull-right" name="so_number" style="height: 50px;font-size: 1.7vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="so_number" placeholder="Sales Order Number">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="col-md-12" style="margin:0px">
                    <div class="row">
                        <button class="btn btn-success" style="width: 100%;margin-bottom: 5px;font-size: 20px;margin-top: 10px;padding-right: 0px" id="btn_product_fix" onclick="confirmSoNumber()">CONFIRM</button>
                    </div>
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

<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    jQuery(document).ready(function() {
        $('body').addClass('sidebar-collapse');
        $('.select2').select2();
        fetchData();
        $('#final_serial_number').select2({
            dropdownParent: $("#divSerialNumber"),
            allowClear:true
        });
        $('.datepicker').datepicker({
            <?php $tgl_max = date('Y-m-d') ?>
            autoclose: true,
            format: "yyyy-mm-dd",
            todayHighlight: true,   
            endDate: '<?php echo $tgl_max ?>'
        });
    });

    function changeMaterial() {
        $("#material").val($("#materialSelect").val());
    }

    var audio_error = new Audio('{{ url("sounds/error.mp3") }}');

    function fetchData() {
        $('#loading').show();
        var data = {
            material:$('#material').val(),
            date_from:$('#date_from').val(),
            date_to:$('#date_to').val(),
        }
        $.get('{{ url("fetch/outgoing/arisa/report") }}',data,  function(result, status, xhr){
            if(result.status){
                if($.fn.DataTable && $.fn.DataTable.isDataTable('#tableKensa')){$('#tableKensa').DataTable().clear();
                $('#tableKensa').DataTable().destroy();}
                $("#bodyTableKensa").html('');
                var bodyTable = '';
                var final_serial_number = [];
                for (var i = 0; i < result.outgoing.length; i++) {
                    bodyTable += '<tr>';
                    bodyTable += '<td>'+(result.outgoing[i].so_number || '')+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].final_serial_number+'</td>';
                    bodyTable += '<td>'+getFormattedDateTime(new Date(result.outgoing[i].created))+'</td>';
                    // var sernum = result.outgoing[i].serial_number.split(',');
                    // bodyTable += '<td>';
                    // for(var j = 0; j < sernum.length;j++){
                    //     for(var k = 0; k < allcheck.length;k++){
                    //         if (sernum[j] == allcheck[k].serial_number) {
                    //             bodyTable += sernum[j]+'<br>OK : '+allcheck[k].result_check.split('_')[2]+'<br>NG : '+allcheck[k].result_check.split('_')[3]+'<hr style="border:2px solid red;padding:0px;margin-top:0px;margin-bottom:0px">';
                    //         }
                    //     }
                    // }
                    // bodyTable += '</td>';
                    bodyTable += '<td>'+result.outgoing[i].material_number+'<br>'+result.outgoing[i].material_description+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].inspector+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].qty_check+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].point_check_type+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].point_check_name+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].point_check_standard+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].point_check_upper+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].point_check_lower+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].product_index+'</td>';
                    var results = '';
                    // if (result.outgoing[i].point_check_type == 'APPEARANCE CHECK' || result.outgoing[i].point_check_type == 'FUNCTIONAL CHECK') {
                        if (result.outgoing[i].product_result == '0' || result.outgoing[i].product_result == 'OK') {
                            var color = '#91ff78';
                            results = 'OK';
                        }else if(result.outgoing[i].product_result == 'NG' || result.outgoing[i].product_result > 0){
                            if (parseFloat(result.outgoing[i].product_result) >= parseFloat(result.outgoing[i].point_check_lower) && parseFloat(result.outgoing[i].product_result) <= parseFloat(result.outgoing[i].point_check_upper)) {
                                var color = '#91ff78';
                                results = result.outgoing[i].product_result;
                            }else{
                                var color = '#ff9191';
                                results = result.outgoing[i].product_result;
                            }
                        }else{
                            results = result.outgoing[i].product_result;
                            var color = 'none';
                        }
                    // }else{
                    //     if (result.outgoing[i].product_result == 'OK') {
                    //         var color = '#91ff78';
                    //         results = result.outgoing[i].product_result;
                    //     }else if(result.outgoing[i].product_result == 'NG'){
                    //         if (parseFloat(result.outgoing[i].product_result) >= parseFloat(result.outgoing[i].point_check_lower) && parseFloat(result.outgoing[i].product_result) <= parseFloat(result.outgoing[i].point_check_upper)) {
                    //             var color = '#91ff78';
                    //             results = result.outgoing[i].product_result;
                    //         }else{
                    //             var color = '#ff9191';
                    //             results = result.outgoing[i].product_result;
                    //         }
                    //     }else{
                    //         results = result.outgoing[i].product_result;
                    //         var color = 'none';
                    //     }
                    // }
                    bodyTable += '<td style="background-color:'+color+'">'+results+'</td>';
                    bodyTable += '</tr>';
                    if (result.outgoing[i].so_number == null) {
                        final_serial_number.push(result.outgoing[i].final_serial_number);
                    }
                }
                $('#bodyTableKensa').append(bodyTable);

                var final_serial_numbers = final_serial_number.filter(onlyUnique);
                $('#final_serial_number').html('');
                var final_select = '';
                final_select += '<option value=""></option>';
                for(var l = 0; l < final_serial_numbers.length;l++){
                    final_select += '<option value="'+final_serial_numbers[l]+'">'+final_serial_numbers[l]+'</option>';
                }

                $('#final_serial_number').append(final_select);

                var table = $('#tableKensa').DataTable({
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
                openErrorGritter('Error!',result.message);
            }
        });
    }

    function onlyUnique(value, index, self) {
      return self.indexOf(value) === index;
    }

    function dynamicSort(property) {
        var sortOrder = 1;
        if(property[0] === "-") {
            sortOrder = -1;
            property = property.substr(1);
        }
        return function (a,b) {
            var result = (a[property] < b[property]) ? -1 : (a[property] > b[property]) ? 1 : 0;
            return result * sortOrder;
        }
    }

    function confirmSoNumber() {
        $('#loading').show();
        var final_serial_number = $('#final_serial_number').val();
        var so_number = $('#so_number').val();

        var data = {
            final_serial_number:final_serial_number,
            so_number:so_number,
        }

        $.get('{{ url("input/outgoing/arisa/so_number") }}',data,  function(result, status, xhr){
            if(result.status){
                fetchData();
                $('#final_serial_number').val('').trigger('change');
                $('#so_number').val('');
                $('#loading').hide();
                $('#modalSoNumber').modal('hide');
                openSuccessGritter('Success!','Success Input SO Number');
            }else{
                $('#loading').hide();
                openErrorGritter('Error!',result.message);
            }
        });
    }

    function uniqByKeepFirst(a, key) {
        let seen = new Set();
        return a.filter(item => {
            let k = key(item);
            return seen.has(k) ? false : seen.add(k);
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
@endsection