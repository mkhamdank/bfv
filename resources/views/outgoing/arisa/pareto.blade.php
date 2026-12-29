@extends('layouts.master')
@section('styles')
<link href="<?php echo e(url("css/jquery.numpad.css")); ?>" rel="stylesheet">
<link href="{{ url("css/jquery.gritter.css") }}" rel="stylesheet">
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
    table.table-condensed > thead > tr > th{
		color: #54667a;
	}
	#ngTemp {
		height:200px;
		overflow-y: scroll;
	}

	#ngList2 {
		height:454px;
		overflow-y: scroll;
		/*padding-top: 5px;*/
	}
	#loading, #error { display: none; }
	input::-webkit-outer-spin-button,
	input::-webkit-inner-spin-button {
		/* display: none; <- Crashes Chrome on hover */
		-webkit-appearance: none;
		margin: 0; /* <-- Apparently some margin are still there even though it's hidden */
	}

	.bootstrap-datetimepicker-widget { background-color: #fff !important; }

	.datepicker-days > table > thead,
	.datepicker-months > table > thead,
	.datepicker-years > table > thead,
	.datepicker-decades > table > thead,
	.datepicker-centuries > table > thead{
		background-color: white
	}

	input[type=number] {
		-moz-appearance:textfield; /* Firefox */
	}
	.page-wrapper{
		padding-top: 0px;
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

/* Keep Bootstrap modal above its backdrop, including inside transformed layouts. */
body > .modal-backdrop { z-index: 1040 !important; }
body > #modalDetail.modal { z-index: 1060 !important; }
body > #modalDetail .modal-dialog { position: relative; z-index: 1061 !important; }
body > #modalDetail .modal-content { position: relative; z-index: 1062 !important; background: #fff !important; opacity: 1 !important; }
body > .modal-backdrop.show, body > .modal-backdrop.in { opacity: .45 !important; }

/* Modern Highcharts surfaces */
#vfi-modern #container,#vfi-modern #container1,#vfi-modern #container2{
 background:#fff!important;border:1px solid #e5e9f4!important;border-radius:16px!important;
 box-shadow:0 6px 24px rgba(39,42,80,.07)!important;overflow:hidden!important;
 padding:10px!important;max-height:none!important;
}
#vfi-modern .highcharts-container{border-radius:12px}
#vfi-modern .highcharts-title{font-weight:700!important}
</style>
@endsection
@section('header')
@endsection
@section('content')
<div id="vfi-modern"><div class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small><h2>Pareto - ARISA</h2><p>Inspection dashboard and operational details</p></div>

<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container-fluid" style="padding-top: 10px;padding-left: 10px;padding-right: 10px">
	<div id="loading" style="margin: 0px; padding: 0px; position: fixed; right: 0px; top: 0px; width: 100%; height: 100%; background-color: rgb(0,191,255); z-index: 30001; opacity: 0.8;">
		<p style="position: absolute; color: White; top: 45%; left: 35%;">
			<span style="font-size: 40px">Loading. Please Wait. <i class="fa fa-spin fa-refresh"></i></span>
		</p>
	</div>	
	<div class="row" style="text-align: center;padding-left: 10px; padding-right: 10px;">
		<div class="col-md-2" style="padding-left: 0;">
			<div class="input-group date">
				<div class="input-group-addon bg-green" style="border: none; background-color: #469937; color: white;">
					<i class="fa fa-calendar" style="padding: 10px"></i>
				</div>
				<input type="text" class="form-control datepicker" id="month_from" name="month_from" placeholder="Select Month From">
			</div>
		</div>
		<div class="col-md-2" style="padding-left: 0;">
			<div class="input-group date">
				<div class="input-group-addon bg-green" style="border: none; background-color: #469937; color: white;">
					<i class="fa fa-calendar" style="padding: 10px"></i>
				</div>
				<input type="text" class="form-control datepicker" id="month_to" name="month_to" placeholder="Select Month To">
			</div>
		</div>
		<div class="col-md-2" style="padding-left: 0;">
			<div class="form-group">
				<select class="form-control select3" multiple="multiple" id='materialSelect' onchange="changeMaterial()" data-placeholder="Select Material" style="width: 100%;color: black !important">
					@foreach($materials as $material)
					<option value="{{$material->material_number}}">{{$material->material_number}} - {{$material->material_description}}</option>
					@endforeach
				</select>
				<input type="text" name="material" id="material" style="color: black !important" hidden>
			</div>
		</div>
		<div class="col-md-2" style="padding-left: 0;">
			<button class="btn btn-success pull-left" onclick="fetchData()" style="font-weight: bold;">
				Search
			</button>
		</div>
		<div class="col-md-7" style="padding-left: 0px;padding-top: 5px">
			<div id="container1" style="width: 100%;height: 83vh"></div>
		</div>
		<div class="col-md-5" style="padding-left: 0px;padding-top: 5px">
			<div id="container2" style="width: 100%;height: 83vh"></div>
		</div>
	</div>
</div>
	

<div class="modal fade vfi-modern-modal" id="modalDetail">
	<div class="modal-dialog modal-xl" style="width: 1140px">
		<div class="modal-content">
			<div class="modal-header"><h4 class="modal-title" id="modalDetailTitle">Detail Inspeksi</h4><button type="button" class="vfi-x" aria-label="Close" onclick="if(window.jQuery && jQuery.fn.modal){jQuery(this).closest(\'.modal\').modal(\'hide\');}else{this.closest(\'.modal\').style.display=\'none\';}">&times;</button>
				</div>
				<div class="modal-body" style="min-height: 100px">
					<center><h3 style="font-weight: bold;color:black ;font-size: 20px" id="judul_detail"></h3></center>
					<div class="col-md-12" id="bodyDetail">
			          <table class="table user-table no-wrap" style="font-size:15px" id="tableDetail">
			          	<thead >
			          		<tr>
			          			<th style="">Date</th>
			          			<th style="">Serial Number</th>
			          			<th style="">Material</th>
			          			<th style="">HPL</th>
			          			<th style="">Qty Check</th>
			          			<th style="">Total OK</th>
			          			<th style="">Total NG</th>
			          			<th style="">NG Ratio</th>
			          			<th style="">Defect</th>
			          			<th style="">Qty NG</th>
			          			<th style="">Inspector</th>
			          		</tr>
			          	</thead>
			          	<tbody id="bodyTableDetail">
			          		
			          	</tbody>
			          </table>
			        </div>
				</div>
			<div class="modal-footer">
	          <button type="button" class="btn btn-danger pull-right" onclick="$('#modalDetail').modal('hide')"><i class="fa fa-close"></i> Close</button>
	        </div>
		</div>
	</div>
</div>

</div>
@endsection
@section('scripts')

<script>
// Move the detail modal outside transformed/stacked page containers before Bootstrap opens it.
$(function () {
    var $detail = $('#modalDetail');
    if ($detail.length && $detail.parent()[0] !== document.body) {
        $detail.appendTo(document.body);
    }
});
</script>

<script src="<?php echo e(url("js/jquery.numpad.js")); ?>"></script>
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="{{ url("js/highcharts/highcharts.js") }}"></script>
<script src="{{ url("js/highcharts/modules/pareto.js") }}"></script>
<script src="{{ url("js/highcharts/modules/exporting.js") }}"></script>
<script src="{{ url("js/highcharts/modules/export-data.js") }}"></script>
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

<script>
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	var intervalPareto;

	jQuery(document).ready(function(){
		$('body').addClass('sidebar-collapse');
		$('.select2').select2();
		$('.select3').select2();
		fetchData();
		intervalPareto = setInterval(fetchData, 30000);
	});


	function changeMaterial() {
		$("#material").val($("#materialSelect").val());
		fetchData();
	}

	$('.datepicker').datepicker({
		autoclose: true,
	    format: "yyyy-mm",
	    todayHighlight: true,
	    startView: "months", 
	    minViewMode: "months",
	    autoclose: true,
	});

	function fetchData() {
		var data = {
			month_from:$('#month_from').val(),
			month_to:$('#month_to').val(),
			vendor:$('#vendor').val(),
			material:$('#material').val(),
		}
		$.get('{{ url("fetch/outgoing/pareto/arisa") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					// $('#last_update').html('<span><i class="fa fa-fw fa-clock-o"></i> Last Updated: '+ getActualFullDate() +'</span>');

					var categories = [];
					var series = [];
					var series_ok = [];
					var series_check = [];

					$.each(result.material_defect, function(key,value){
						categories.push(value.ng_name.replace(/(.{14})..+/, "$1&hellip;"));
						series.push({y:parseInt(value.count),key:value.ng_name});
						series_ok.push({y:parseInt(value.count_ok),key:value.ng_name});
						series_check.push({y:parseInt(value.count_check),key:value.ng_name});
					});

					Highcharts.chart('container1', {
					    chart: {
					        renderTo: 'container1',
					        type: 'column'
					    },
					    title: {
					        text: 'PARETO DEFECT PT. ARISA',
					        style:{
					        	fontWeight:'bold'
					        }
					    },
					    subtitle:{
					    	text: result.firstMonthTitle+' - '+result.lastMonthTitle
					    },
					    tooltip: {
					        shared: true
					    },
					    plotOptions: {
							series:{
								cursor: 'pointer',
				                point: {
				                  events: {
				                    click: function () {
				                    	showModalDetailPareto(this.options.key);
				                    }
				                  }
				                },
								dataLabels: {
									enabled: true,
									format: '{point.y:,.0f}',
									style:{
										fontSize: '11px'
									}
								},
								animation: false,
								pointPadding: 0.09,
								groupPadding: 0.16,
								cursor: 'pointer',
								borderColor: 'transparent',
								
							},
							pareto:{
								cursor: 'pointer',
				                point: {
				                  events: {
				                    click: function () {
				                    	showModalDetailPareto(this.options.key);
				                    }
				                  }
				                },
								dataLabels: {
									enabled: true,
									format: '{point.y:,.0f}%',
									style:{
										fontSize: '11px'
									}
								},
								lineWidth: 3,
								animation: false,
								pointPadding: 0.09,
								groupPadding: 0.16,
								cursor: 'pointer',
								borderColor: 'transparent',
								
							},
						},credits: {
							enabled: false
						},
					    xAxis: {
					        categories: categories,
					        crosshair: true
					    },
					    yAxis: [{
					        title: {
					            text: ''
					        },
					        
					        labels: {
					            format: "{value}",
					            style:{
					            	fontSize:'15px'
					            }
					        }
					    }, {
					        title: {
					            text: ''
					        },
					        minPadding: 0,
					        maxPadding: 0,
					        max: 100,
					        min: 0,
					        opposite: true,
					        labels: {
					            format: "{value}%"
					        },
					        style:{
				            	fontSize:'15px'
				            }
					    },],
					    series: [{
					        type: 'pareto',
					        name: 'Pareto',
					        yAxis: 1,
					        zIndex: 10,
					        baseSeries: 1,
					        tooltip: {
					            valueDecimals: 1,
					            valueSuffix: '%'
					        },
					        colorByPoint:false,
					        color:'#6257B5',
					    }, {
					        name: 'Total Defect',
					        type: 'column',
					        zIndex: 2,
					        data: series,
					        colorByPoint:false,
					        color:'#E85D75',
					    },
					    // {
					    //     name: 'Total OK',
					    //     type: 'column',
					    //     zIndex: 2,
					    //     // yAxis: 2,
					    //     data: series_ok,
					    //     colorByPoint:false,
					    //     color:'#8ae379',
					    // },
					    // {
					    //     name: 'Total Check',
					    //     type: 'column',
					    //     zIndex: 2,
					    //     // yAxis: 2,
					    //     data: series_check,
					    //     colorByPoint:false,
					    //     color:'#4a92ff',
					    // }
					    ]
					});

					var categories = [];
					var ng = [];

					$.each(result.material_status, function(key,value){
						categories.push(value.material_description);
						ng.push({y:parseFloat(value.ng_ratio),key:value.material_number});
					});

					Highcharts.chart('container2', {
						chart: {
							type:'bar',
							options3d: {
								enabled: false,
								alpha: 15,
								beta: 15,
								depth: 50,
								viewDistance: 25
							}
						},
						title: {
							text: 'Top 5 Worst Material',
							        style:{
					        	fontWeight:'bold'
					        }
						},
						    subtitle: {
					        text: result.firstMonthTitle+' - '+result.lastMonthTitle
					    },
						credits: {
							enabled: false
						},
						xAxis: {
							tickInterval: 1,
							gridLineWidth: 1,
							gridLineColor: '#EEF0F7',
							categories: categories,
							crosshair: true,
							labels:{
								style:{
									color: '#65718A',
									fontWeight:'bold',
									fontSize:'12px'
								}
							}
						},
						yAxis: [{
							title: {
								text: ''
							},
							gridLineColor: '#EEF0F7',
							gridLineWidth: 0,
							labels:{
								style:{
									fontSize:'12px'
								}
							}
						}],
						legend: {
							enabled: false,
							borderWidth: 1
						},
						tooltip: {
							headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
							pointFormat: '<tr><td style="color:white;padding:0;font-size: 16px;font-weight:bold;">{series.name} :  </td>' +
							'<td style="padding:0;font-size:16px;"><b>{point.y:.1f} %</b></td></tr>',
							footerFormat: '</table>',
							shared: true,
							useHTML: true
						},
						plotOptions: {
							column: {
								pointPadding: 0.09,
								groupPadding: 0.16,
								borderWidth: 0.8,
								edgeColor: '#212121',
								// cursor: 'pointer',
								point: {
									events: {
										click: function () {
											modalChartProgress(this.category);
										}
									}
								}
							},
							series: {
								borderWidth: 0,
								// cursor: 'pointer',
				                point: {
				                  events: {
				                    click: function () {
				                    	showModalDetail(this.category);
				                    }
				                  }
				                },
				                dataLabels: {
									enabled: true,
									format: '{point.y} %',
									style:{
										fontSize: '12px'
									},
									inside:true
								},
								animation: false,
								pointPadding: 0.09,
								groupPadding: 0.16,
								// cursor: 'pointer',
							}
						},
						series: [{
							name: 'Ratio NG',
							type: 'bar',
							stack: 'NG',
							data: ng,
							color: '#F2B84B'
						}]
					});


					// Highcharts.chart('container2', {
					//     chart: {
					//         zoomType: 'xy'
					//     },
					//     title: {
					//         text: 'Top 5 Worst Material',
					//         style:{
					//         	fontWeight:'bold'
					//         }
					//     },
					//     subtitle: {
					//         text: result.firstMonthTitle+' - '+result.lastMonthTitle
					//     },
					//     xAxis: [{
					//         categories: categories,
					//         crosshair: true
					//     }],
					//     yAxis: [{ 
					//         labels: {
					//             format: '{value}%',
					//             style: {
					//                 color: '#65718A'
					//             }
					//         },
					//         title: {
					//             text: 'NG Rate',
					//             style: {
					//                 color: '#65718A'
					//             }
					//         }
					//     },],
					//     tooltip: {
					//         shared: true,
					//     },
					//     legend: {
					//         enabled:true
					//     },
					//     credits: {
					// 	     enabled: false
					// 	},
					//     plotOptions: {
					// 		series:{
					// 			cursor: 'pointer',
				 //                point: {
				 //                  events: {
				 //                    click: function () {
				 //                    	showModalDetail(this.category);
				 //                    }
				 //                  }
				 //                },
					// 			dataLabels: {
					// 				enabled: true,
					// 				format: '{point.y} %',
					// 				style:{
					// 					fontSize: '13px'
					// 				}
					// 			},
					// 			animation: false,
					// 			pointPadding: 0.09,
					// 			groupPadding: 0.16,
					// 			cursor: 'pointer',
					// 		}
					// 	},
					//     series: [
					//     {
					//         name: 'NG Rate',
					//         type: 'column',
					//         data: ng,
					//         color: '#E85D75'

					//     }]
					// });
				}
			}
		});
	}

	function showModalDetailPareto(categories) {
		$('#loading').show();
		$('#judul_detail').html("");
		var data = {
			month_from:$('#month_from').val(),
			month_to:$('#month_to').val(),
			material:$('#material').val(),
			categories:categories
		}

		$.get('{{ url("fetch/outgoing/pareto/detail/arisa") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					$('#judul_detail').html("Detail Pareto of "+categories);
					if($.fn.DataTable && $.fn.DataTable.isDataTable('#tableDetail')){$('#tableDetail').DataTable().clear();
					$('#tableDetail').DataTable().destroy();}
					$('#bodyTableDetail').html("");
					var bodyDetail = "";
					var total_ng = 0;
					$.each(result.details, function(key,value){
						bodyDetail += '<tr>';
						bodyDetail += '<td>'+value.created+'</td>';
						bodyDetail += '<td>'+value.serial_number+'</td>';
						bodyDetail += '<td>'+value.material_number+' - '+value.material_description+'</td>';
						bodyDetail += '<td>'+value.hpl+'</td>';
						bodyDetail += '<td>'+value.qty_check+'</td>';
						bodyDetail += '<td>'+value.total_ok+'</td>';
						bodyDetail += '<td>'+value.total_ng+'</td>';
						bodyDetail += '<td>'+value.ng_ratio+'</td>';
						bodyDetail += '<td>'+value.ng_name+'</td>';
						bodyDetail += '<td>'+value.ng_qty+'</td>';
						bodyDetail += '<td>'+value.inspector+'</td>';
						bodyDetail += '</tr>';
					});

					// bodyDetail += '<tr style="border-bottom:3px solid black;border-top:3px solid black;background-color:#cddc39;color:black;font-size:15px">';
					// bodyDetail += '<td colspan="7" style="color:black;text-align:right">TOTAL NG</td>';
					// bodyDetail += '<td colspan="3" style="color:black;border-left:3px solid black;text-align:left">'+total_ng+'</td>';
					// bodyDetail += '</tr>';

					$('#bodyTableDetail').append(bodyDetail);
					// var table = $('#tableDetail').DataTable({
	    //                 // 'dom': 'Bfrtip',
	    //                 'responsive':true,
	    //                 'lengthMenu': [
	    //                 [ 10, 25, 50, -1 ],
	    //                 [ '10 rows', '25 rows', '50 rows', 'Show all' ]
	    //                 ],
	    //                 'buttons': {
	    //                     buttons:[
	    //                     {
	    //                         extend: 'pageLength',
	    //                         className: 'btn btn-default',
	    //                     },
	    //                     {
	    //                         extend: 'copy',
	    //                         className: 'btn btn-success',
	    //                         text: '<i class="fa fa-copy"></i> Copy',
	    //                             exportOptions: {
	    //                                 columns: ':not(.notexport)'
	    //                         }
	    //                     },
	    //                     {
	    //                         extend: 'excel',
	    //                         className: 'btn btn-info',
	    //                         text: '<i class="fa fa-file-excel-o"></i> Excel',
	    //                         exportOptions: {
	    //                             columns: ':not(.notexport)'
	    //                         }
	    //                     },
	    //                     {
	    //                         extend: 'print',
	    //                         className: 'btn btn-warning',
	    //                         text: '<i class="fa fa-print"></i> Print',
	    //                         exportOptions: {
	    //                             columns: ':not(.notexport)'
	    //                         }
	    //                     }
	    //                     ]
	    //                 },
	    //                 'paging': true,
	    //                 'lengthChange': true,
	    //                 'pageLength': 10,
	    //                 'searching': true   ,
	    //                 'ordering': true,
	    //                 'order': [],
	    //                 'info': true,
	    //                 'autoWidth': true,
	    //                 "sPaginationType": "full_numbers",
	    //                 "bJQueryUI": true,
	    //                 "bAutoWidth": false,
	    //                 "processing": true
	    //             });

					var table = $('#tableDetail').DataTable({
						'dom': '<"pull-left"B><"pull-right"f>rt<"row"<"col-sm-3"l><"col-sm-3"i><"col-sm-6"p>>',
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
						'searching': true	,
						'ordering': true,
						'order': [],
						'info': true,
						'autoWidth': true,
						"sPaginationType": "full_numbers",
						"bJQueryUI": true,
						"bAutoWidth": false,
						"processing": true
					});

					$('#modalDetail').modal('show');
					$('#loading').hide();
				}
			}
		});
	}

	function getColorPattern(i) {
	    var colors = Highcharts.getOptions().colors,
	        patternColors = [colors[2], colors[0], colors[3], colors[1], colors[4]],
	        patterns = [
	            'M 0 0 L 5 5 M 4.5 -0.5 L 5.5 0.5 M -0.5 4.5 L 0.5 5.5',
	            'M 0 5 L 5 0 M -0.5 0.5 L 0.5 -0.5 M 4.5 5.5 L 5.5 4.5',
	            'M 1.5 0 L 1.5 5 M 4 0 L 4 5',
	            'M 0 1.5 L 5 1.5 M 0 4 L 5 4',
	            'M 0 1.5 L 2.5 1.5 L 2.5 0 M 2.5 5 L 2.5 3.5 L 5 3.5'
	        ];

	    return {
	        pattern: {
	            path: patterns[i],
	            color: patternColors[i],
	            width: 5,
	            height: 5
	        }
	    };
	}

	if (window.Highcharts) {
    Highcharts.setOptions({
        colors: ['#6257B5','#22A47A','#E85D75','#F2B84B','#518DCC'],
        chart: { backgroundColor: '#FFFFFF', plotBackgroundColor: '#FFFFFF',
            style: { fontFamily: 'Plus Jakarta Sans, Arial, sans-serif' }, spacing: [22,22,22,22] },
        title: { style: { color:'#302E60',fontSize:'18px',fontWeight:'700' } },
        subtitle: { style: { color:'#7A849B',fontSize:'12px' } },
        xAxis: { lineColor:'#E4E7F1',tickColor:'#E4E7F1',gridLineColor:'#F0F2F7',
            labels:{style:{color:'#65718A',fontSize:'11px'}},title:{style:{color:'#65718A'}} },
        yAxis: { gridLineColor:'#EEF0F7',lineColor:'#E4E7F1',
            labels:{style:{color:'#65718A',fontSize:'11px'}},title:{style:{color:'#65718A'}} },
        legend: { itemStyle:{color:'#414B67',fontWeight:'600',fontSize:'12px'},itemHoverStyle:{color:'#6257B5'} },
        tooltip: { backgroundColor:'#FFFFFF',borderColor:'#E2E6F1',borderRadius:10,shadow:true,
            style:{color:'#293650',fontSize:'12px'} },
        plotOptions: { series: { animation:{duration:450},borderWidth:0,
            dataLabels:{style:{color:'#3C4562',fontWeight:'600',textOutline:'none',fontSize:'11px'}},
            states:{hover:{brightness:0.08}} },
            column:{borderRadius:5,groupPadding:0.18,pointPadding:0.09},
            bar:{borderRadius:5,groupPadding:0.16,pointPadding:0.09},
            spline:{lineWidth:3,marker:{enabled:true,radius:4,lineWidth:2,lineColor:'#FFFFFF'}} },
        credits:{enabled:false},navigation:{buttonOptions:{theme:{fill:'#FFFFFF',stroke:'#E4E7F1',r:6},symbolStroke:'#6257B5'}}
    });
}



	function addZero(i) {
		if (i < 10) {
			i = "0" + i;
		}
		return i;
	}
	
	function getActualFullDate() {
		var d = new Date();
		var day = addZero(d.getDate());
		var month = addZero(d.getMonth()+1);
		var year = addZero(d.getFullYear());
		var h = addZero(d.getHours());
		var m = addZero(d.getMinutes());
		var s = addZero(d.getSeconds());
		return year + "-" + month + "-" + day + " " + h + ":" + m + ":" + s;
	}

	function getActualDate() {
		var d = new Date();
		var day = addZero(d.getDate());
		var month = addZero(d.getMonth()+1);
		var year = addZero(d.getFullYear());
		var h = addZero(d.getHours());
		var m = addZero(d.getMinutes());
		var s = addZero(d.getSeconds());
		return day + "-" + month + "-" + year;
	}


</script>
@endsection