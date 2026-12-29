@extends('layouts.master')
@section('styles')
<link href="<?php echo e(url("css/jquery.numpad.css")); ?>" rel="stylesheet">
<link href="{{ url("css/jquery.gritter.css") }}" rel="stylesheet">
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
@endsection
@section('header')
@endsection
@section('content')
<div id="vfi-modern"><div class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small><h2>Pareto Defect - CRESTEC</h2><p>Inspection dashboard and operational details</p></div>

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
	

<div class="modal fade vfi-modern-modal" id="modalDetail" >
	<div class="modal-dialog modal-xl" style="max-width: 1600px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="modalDetailTitle">Detail Inspeksi</h4><button type="button" class="vfi-x" data-crestec-close="1" aria-label="Close">&times;</button></div>
<div class="modal-body table-responsive no-padding" style="min-height: 100px">
					<center><h3 style="font-weight: bold;color:black ;font-size: 20px" id="judul_detail"></h3></center>
					<div class="col-md-12" id="bodyDetail">
			          <table class="table user-table no-wrap" style="font-size:15px" id="tableDetail">
			          	<thead style="">
			          		<tr>
			          			<th style="border:1px solid black;font-size: 13px;width: 2%;">Date</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 2%;">Serial Number</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 3%;">Material</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 1%;">HPL</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 1%;">Qty Check</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 1%;">Total OK</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 1%;">Total NG</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 1%;">NG Ratio</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 2%;">Section</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 2%;">Code</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 2%;">NG Name</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 1%;">Qty NG</th>
			          			<th style="border:1px solid black;font-size: 13px;width: 2%;">Inspector</th>
			          		</tr>
			          	</thead>
			          	<tbody id="bodyTableDetail">
			          		
			          	</tbody>
			          </table>
			        </div>
				</div>
			<div class="modal-footer">
	          <button type="button" class="btn btn-danger pull-right" data-crestec-close="1"><i class="fa fa-close"></i> Close</button>
	        </div>
		</div>
	</div>
</div>

</div>
@endsection
@section('scripts')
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
$(function(){
 $('body').addClass('sidebar-collapse');
 $('.modal').each(function(){ if(this.parentElement !== document.body){ $(this).appendTo(document.body); } });
});

if (window.Highcharts) {
 Highcharts.setOptions({
  colors:['#6257B5','#22A47A','#E85D75','#F2B84B','#518DCC'],
  chart:{backgroundColor:'#fff',plotBackgroundColor:'#fff',style:{fontFamily:'Plus Jakarta Sans, Arial, sans-serif'},spacing:[22,22,22,22]},
  title:{style:{color:'#302E60',fontSize:'18px',fontWeight:'700'}},subtitle:{style:{color:'#7A849B',fontSize:'12px'}},
  xAxis:{lineColor:'#E4E7F1',gridLineColor:'#F0F2F7',labels:{style:{color:'#65718A',fontSize:'11px'}}},
  yAxis:{gridLineColor:'#EEF0F7',labels:{style:{color:'#65718A',fontSize:'11px'}},title:{style:{color:'#65718A'}}},
  legend:{itemStyle:{color:'#414B67',fontWeight:'600',fontSize:'12px'}},
  tooltip:{backgroundColor:'#fff',borderColor:'#E2E6F1',borderRadius:10,shadow:true,style:{color:'#293650'}},
  plotOptions:{series:{borderWidth:0,dataLabels:{style:{color:'#3C4562',textOutline:'none',fontSize:'11px'}}},column:{borderRadius:5,groupPadding:.16,pointPadding:.09},bar:{borderRadius:5,groupPadding:.16,pointPadding:.09},spline:{lineWidth:3,marker:{enabled:true,radius:4,lineColor:'#fff',lineWidth:2}}},
  credits:{enabled:false}
 });
}
</script>
<script>
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	var intervalPareto;

	jQuery(document).ready(function(){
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
		$.get('{{ url("fetch/outgoing/pareto/crestec") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					// $('#last_update').html('<span><i class="fa fa-fw fa-clock-o"></i> Last Updated: '+ getActualFullDate() +'</span>');

					var categories = [];
					var series = [];
					var series_ok = [];
					var series_check = [];

					$.each(result.material_defect, function(key,value){
						categories.push(value.ng_name);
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
					        text: 'PARETO DEFECT PT. CRESTEC INDONESIA',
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
					    //     color:'#22A47A',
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

		$.get('{{ url("fetch/outgoing/pareto/detail/crestec") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					$('#judul_detail').html("Detail Pareto of "+categories.split('_')[0]+' - '+categories.split('_')[1]+' - '+categories.split('_')[2]);
					if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableDetail')) { $('#tableDetail').DataTable().clear().destroy(); }
					$('#bodyTableDetail').html("");
					var bodyDetail = "";
					var total_ng = 0;
					$.each(result.details, function(key,value){
						bodyDetail += '<tr>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.created+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.serial_number+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.material_number+' - '+value.material_description+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.hpl+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:right;padding-right:7px;">'+value.qty_check+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:right;padding-right:7px;">'+value.total_ok+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:right;padding-right:7px;">'+value.total_ng+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:right;padding-right:7px;">'+value.ng_ratio+' %</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.ng_name.split('_')[0]+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.ng_name.split('_')[1]+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.ng_name.split('_')[2]+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:right;padding-right:7px;">'+value.ng_qty+'</td>';
						bodyDetail += '<td style="padding:2px;font-size:13px;border:1px solid black;text-align:left;padding-left:7px;">'+value.inspector+'</td>';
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
	    //                 'autoWidth': false,
	    //                 "sPaginationType": "full_numbers",
	    //                 "bJQueryUI": false,
	    //                 "bAutoWidth": false,
	    //                 "processing": true
	    //             });

					var table = $('#tableDetail').DataTable({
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
						'searching': true	,
						'ordering': true,
						'order': [],
						'info': true,
						'autoWidth': false,
						"sPaginationType": "full_numbers",
						"bJQueryUI": false,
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

<script>
/* CRESTEC modal close: supports jQuery Bootstrap and Bootstrap Modal without getInstance. */
(function ($) {
    function closeCrestecDetail(e) {
        e.preventDefault();
        e.stopPropagation();
        var $modal = $('#modalDetail');
        if (!$modal.length) return;
        var closed = false;
        if ($.fn.modal && typeof $.fn.modal === 'function') {
            try {
                $modal.modal('hide');
                closed = true;
            } catch (err) { closed = false; }
        }
        if (!closed && window.bootstrap && typeof window.bootstrap.Modal === 'function') {
            try {
                var instance = null;
                if (typeof window.bootstrap.Modal.getInstance === 'function') {
                    instance = window.bootstrap.Modal.getInstance($modal[0]);
                }
                if (!instance) instance = new window.bootstrap.Modal($modal[0]);
                instance.hide();
                closed = true;
            } catch (err2) { closed = false; }
        }
        if (!closed) {
            $modal.removeClass('show in').hide().attr('aria-hidden', 'true');
            $('body').removeClass('modal-open').css('padding-right', '');
            $('.modal-backdrop').remove();
        }
    }
    $(document).off('click.crestecModalClose', '#modalDetail [data-crestec-close]')
        .on('click.crestecModalClose', '#modalDetail [data-crestec-close]', closeCrestecDetail);
})(jQuery);
</script>
@endsection