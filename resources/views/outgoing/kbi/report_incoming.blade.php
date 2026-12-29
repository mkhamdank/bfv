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

/* Final table header override: same contrast in all KBI reports and modals. */
#kbi-modern table.table:not(.kbi-numpad) > thead,
#kbi-modern table.table:not(.kbi-numpad) > thead > tr,
body > .modal table.table:not(.kbi-numpad) > thead,
body > .modal table.table:not(.kbi-numpad) > thead > tr {background-color:#e9e6f8!important;color:#302c68!important;}
#kbi-modern table.table:not(.kbi-numpad) > thead > tr > th,
#kbi-modern table.table:not(.kbi-numpad) > thead > tr > td,
body > .modal table.table:not(.kbi-numpad) > thead > tr > th,
body > .modal table.table:not(.kbi-numpad) > thead > tr > td,
#modalDetail table#tableDetail > thead > tr > th,
#modalDetail table#tableDetail > thead > tr > td {
 background:#e9e6f8!important;background-color:#e9e6f8!important;color:#302c68!important;
 border:1px solid #cbd2e5!important;font-size:12px!important;font-weight:800!important;
 text-align:center!important;vertical-align:middle!important;padding:12px 9px!important;
}
#kbi-modern table.table:not(.kbi-numpad) > thead > tr > th *,
body > .modal table.table:not(.kbi-numpad) > thead > tr > th * {color:#302c68!important;}
#kbi-modern table.table:not(.kbi-numpad) > tbody > tr > td,
body > .modal table.table:not(.kbi-numpad) > tbody > tr > td {border:1px solid #d7ddec!important;color:#344159!important;}
/* DataTables sorting glyphs remain visible on light headers. */
#kbi-modern table.dataTable thead .sorting:before,#kbi-modern table.dataTable thead .sorting:after,
body > .modal table.dataTable thead .sorting:before,body > .modal table.dataTable thead .sorting:after{color:#625bad!important;opacity:.55!important;}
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
<div id="kbi-modern"><div class="kbi-hero"><small>VFI / KBI QUALITY MANAGEMENT</small><h2>Report Incoming</h2><p>Quality inspection and operational details</p></div>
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
                        <h4 style="padding-top: 0px">Filter</h4>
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
                                    <a href="{{ url('index/incoming/kbi/report') }}" class="btn btn-danger">Clear</a>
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
                                        <th >Date</th>
                                        <th >Invoice</th>
                                        <th >Inspection Level</th>
                                        <th >Lot Number</th>
                                        <th >Material</th>
                                        <th >Desc</th>
                                        <th >HPL</th>
                                        <th >Qty Rec</th>
                                        <th >Qty Check</th>
                                        <th >Defect</th>
                                        <th >Repair</th>
                                        <th >Return</th>
                                        <th >Scrap</th>
                                        <th >Note</th>
                                        <th >NG Ratio</th>
                                        <th >Lot Status</th>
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
            date_from:$('#date_from').val(),
            date_to:$('#date_to').val(),
        }
        $.get('{{ url("fetch/incoming/kbi/report") }}',data,  function(result, status, xhr){
            if(result.status){
                $('#tableReport').DataTable().clear();
                $('#tableReport').DataTable().destroy();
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
                        tableData += '<td style="vertical-align:middle">'+ parseFloat(value.ng_ratio).toFixed(2) +'</td>';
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