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
@endsection
@section('header')
@endsection
@section('content')
<div id="kbi-modern"><div class="kbi-hero"><small>VFI / KBI QUALITY MANAGEMENT</small><h2>Pareto</h2><p>Quality inspection and operational details</p></div>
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
	

<div class="modal fade" id="modalDetail">
	<div class="modal-dialog modal-xl" style="width: 1140px">
		<div class="modal-content">
			<div class="modal-header"><h4 class="modal-title" id="modalDetailTitle">Detail Inspeksi</h4><button type="button" class="kbi-x" data-kbi-close="1" aria-label="Close">&times;</button></div>
				<div class="modal-body table-responsive no-padding" style="min-height: 100px">
					<center><h3 style="font-weight: bold;color:black ;font-size: 20px" id="judul_detail"></h3></center>
					<div class="col-md-12" id="bodyDetail">
			          <table class="table user-table no-wrap" style="font-size:15px" id="tableDetail">
			          	<thead style="background-color: #3f50b5;color: white !important">
			          		<tr>
			          			<th >Date</th>
			          			<th >Serial Number</th>
			          			<th >Material</th>
			          			<th >HPL</th>
			          			<th >Qty Check</th>
			          			<th >Total OK</th>
			          			<th >Total NG</th>
			          			<th >NG Ratio</th>
			          			<th >Defect</th>
			          			<th >Qty NG</th>
			          			<th >Inspector</th>
			          		</tr>
			          	</thead>
			          	<tbody id="bodyTableDetail">
			          		
			          	</tbody>
			          </table>
			        </div>
				</div>
			</div>
			<div class="modal-footer">
	          <button type="button" class="btn btn-danger pull-right" data-kbi-close="1"><i class="fa fa-close"></i> Close</button>
	        </div>
		</div>
	</div>
</div>

</div>
@endsection
@section('scripts')
<script>
$(function(){ $('body').addClass('sidebar-collapse'); $('.modal').each(function(){if(this.parentElement!==document.body){$(this).appendTo(document.body);}}); $(document).off('click.kbiClose','[data-kbi-close]').on('click.kbiClose','[data-kbi-close]',function(e){e.preventDefault();var m=$(this).closest('.modal');if($.fn.modal){m.modal('hide');}else{m.hide().removeClass('show in');$('body').removeClass('modal-open');$('.modal-backdrop').remove();}}); });

if(window.Highcharts){Highcharts.setOptions({colors:['#6257b5','#22a47a','#e85d75','#f2b84b','#518dcc'],chart:{backgroundColor:'#fff',style:{fontFamily:'Plus Jakarta Sans, Arial, sans-serif'}},title:{style:{color:'#302e60',fontSize:'17px',fontWeight:'700'}},subtitle:{style:{color:'#78839a'}},xAxis:{lineColor:'#e4e7f1',gridLineColor:'#eef0f7',labels:{style:{color:'#65718a',fontSize:'11px'}}},yAxis:{gridLineColor:'#eef0f7',labels:{style:{color:'#65718a'}},title:{style:{color:'#65718a'}}},legend:{itemStyle:{color:'#414b67',fontWeight:'600'}},tooltip:{backgroundColor:'#fff',borderColor:'#e2e6f1',style:{color:'#293650'}},plotOptions:{series:{borderWidth:0,dataLabels:{style:{color:'#3c4562',textOutline:'none',fontSize:'11px'}}},column:{borderRadius:5,groupPadding:.16,pointPadding:.09},bar:{borderRadius:5,groupPadding:.16,pointPadding:.09}},credits:{enabled:false}});}
</script>

<script src="<?php echo e(url("js/jquery.numpad.js")); ?>"></script>
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="{{ url('js/highcharts/highcharts.js') }}"></script>
<script src="{{ url('js/highcharts/modules/pareto.js') }}"></script>
<script src="{{ url('js/highcharts/modules/exporting.js') }}"></script>
<script src="{{ url('js/highcharts/modules/export-data.js') }}"></script>
<script src="{{ url('js/highcharts/modules/accessibility.js') }}"></script>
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
		$.get('{{ url("fetch/outgoing/pareto/kbi") }}',data, function(result, status, xhr) {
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
					        text: 'PARETO DEFECT PT. KBI',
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
										fontSize: '15px'
									}
								},
								animation: false,
								pointPadding: 0.09,
								groupPadding: 0.16,
								cursor: 'pointer',
								borderColor: 'black',
								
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
										fontSize: '15px'
									}
								},
								lineWidth: 3,
								animation: false,
								pointPadding: 0.09,
								groupPadding: 0.16,
								cursor: 'pointer',
								borderColor: 'black',
								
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
					        color:'#fff',
					    }, {
					        name: 'Total Defect',
					        type: 'column',
					        zIndex: 2,
					        data: series,
					        colorByPoint:false,
					        color:'#ff3333',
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
								enabled: true,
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
							gridLineColor: 'white',
							categories: categories,
							crosshair: true,
							labels:{
								style:{
									color: 'white',
									fontWeight:'bold',
									fontSize:'20px'
								}
							}
						},
						yAxis: [{
							title: {
								text: ''
							},
							gridLineColor: 'white',
							gridLineWidth: 0,
							labels:{
								style:{
									fontSize:'20px'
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
										fontSize: '30px'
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
							type: 'column',
							stack: 'NG',
							data: ng,
							color: '#e3942d'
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
					//                 color: '#65718a'
					//             }
					//         },
					//         title: {
					//             text: 'NG Rate',
					//             style: {
					//                 color: '#65718a'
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
					//         color: '#802626'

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

		$.get('{{ url("fetch/outgoing/pareto/detail/kbi") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					$('#judul_detail').html("Detail Pareto of "+categories);
					if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tableDetail')) { $('#tableDetail').DataTable().clear().destroy(); }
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
						bodyDetail += '<td>'+(value.ng_name||'-')+'</td>';
						bodyDetail += '<td>'+(parseInt(value.ng_qty,10)||0)+'</td>';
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