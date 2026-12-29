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
        /*text-align:center;*/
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
@endsection
@section('header')
@endsection
@section('content')
<div id="rk-modern"><div class="rk-hero"><small>VFI / RK QUALITY MANAGEMENT</small><h2>Incoming Pareto</h2><p>Quality inspection and operational details</p></div>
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
		<div class="col-md-8" style="padding-left: 0px;padding-top: 5px">
			<div id="container1" style="width: 100%;height: 83vh"></div>
		</div>
		<div class="col-md-4" style="padding-left: 0px;padding-top: 5px">
			<div id="container2" style="width: 100%;height: 83vh"></div>
		</div>
	</div>
</div>
	

<div class="modal fade" id="modalDetail">
	<div class="modal-dialog modal-xl" style="width: 1140px">
		<div class="modal-content">
			<div class="modal-header"><h4 class="modal-title" id="modalDetailTitle">Detail Inspeksi</h4><button type="button" class="rk-x" data-rk-close="1">&times;</button></div>
<div class="modal-body table-responsive no-padding" style="min-height: 100px">
					<center><h3 style="font-weight: bold;color:black ;font-size: 20px" id="judul_detail"></h3></center>
					<div class="col-md-12" id="bodyDetail">
			          <table class="table user-table no-wrap table-striped" style="font-size:15px" id="tableDetail">
			          	<thead style="background-color: #3f50b5;color: white !important">
			          		<tr>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Date</th>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Material</th>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Qty Check</th>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Defect</th>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Qty NG</th>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Status</th>
			          			<th style="background-color: #3f50b5 !important;color: white !important">Note</th>
			          		</tr>
			          	</thead>
			          	<tbody id="bodyTableDetail">
			          		
			          	</tbody>
			          </table>
			        </div>
				</div>
			<div class="modal-footer">
	          <button type="button" class="btn btn-danger pull-right" data-rk-close="1"><i class="fa fa-close"></i> Close</button>
	        </div>
		</div>
	</div>
</div>

</div>
@endsection
@section('scripts')
<script>$(function(){ $('body').addClass('sidebar-collapse'); $('.modal').each(function(){if(this.parentElement!==document.body)$(this).appendTo(document.body);}); $(document).off('click.rkClose','[data-rk-close]').on('click.rkClose','[data-rk-close]',function(e){e.preventDefault();$('#modalDetail').modal('hide');}); });</script>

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

<script>if(window.Highcharts){Highcharts.setOptions({colors:['#6257b5','#22a47a','#e85d75','#f2b84b'],chart:{backgroundColor:'#fff'},title:{style:{color:'#302e60',fontSize:'17px',fontWeight:'700'}},xAxis:{labels:{style:{color:'#65718a'}},lineColor:'#e4e7f1'},yAxis:{gridLineColor:'#eef0f7',labels:{style:{color:'#65718a'}}},legend:{itemStyle:{color:'#414b67'}},tooltip:{backgroundColor:'#fff',style:{color:'#293650'}},plotOptions:{series:{dataLabels:{style:{color:'#3c4562',textOutline:'none'}}},column:{borderRadius:5,groupPadding:.16,pointPadding:.09}},credits:{enabled:false}});}</script>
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
		// intervalPareto = setInterval(fetchData, 30000);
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
		$.get('{{ url("fetch/incoming/pareto/rk") }}',data, function(result, status, xhr) {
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
					        text: 'PARETO DEFECT CV. RAHAYU KUSUMA<br>'+result.firstMonthTitle+' - '+result.lastMonthTitle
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
										fontSize: '10px'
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
										fontSize: '10px'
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
					            format: "{value}"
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

					var total = 0;
					var ok = 0;
					var ng = 0;

					$.each(result.material_status, function(key,value){
						total = value.total;
						ng = parseInt(value.ng);
						ok = parseInt(value.total)-(parseInt(value.ng));
					});

					Highcharts.chart('container2', {
					    chart: {
					        plotBackgroundColor: null,
					        plotBorderWidth: null,
					        plotShadow: false,
					        type: 'pie'
					    },
					    title: {
					        text: 'MATERIAL STATUS'
					    },
					    tooltip: {
					        pointFormat: '{series.name}<br><b>{point.y} Pc(s)<br>{point.percentage:.1f}%</b>'
					    },
					    accessibility: {
					        point: {
					            valueSuffix: '%',
					            borderColor: '#8ae'
					        }
					    },
					    plotOptions: {
					        pie: {
					            dataLabels: {
					                enabled: true,
					                connectorColor: '#fff',
					                format: '<b>{point.name}</b><br>{point.y} Pc(s)<br>{point.percentage:.1f} %',
					                style:{
					                	fontSize:'13px'
					                }
					            },
					            point: {
					                events: {
					                    click: function () {
					                    }
					                }
					            },
					            cursor: 'pointer',
					            borderWidth: 2,
					            animation:false
					        }
					    },credits: {
							enabled: false
						},
					    series: [{
					        name: 'Qty Material',
					        colorByPoint: true,
					        data: [{
					            name: 'OK',
					            y: ok,
					            sliced: true,
					            selected: true,
					            colorByPoint: false,
								color: '#8ae379',
					        }, {
					            name: 'NG',
					            y: ng,
					            colorByPoint: false,
								color: '#ff3333',
					        } ]
					    }],
					    responsive: {
					        rules: [{
					            condition: {
					                maxWidth: 500
					            },
					            chartOptions: {
					                plotOptions: {
					                    series: {
					                        dataLabels: {
					                            format: '<b>{point.name}</b>'
					                        }
					                    }
					                }
					            }
					        }]
					    }
					});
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

		$.get('{{ url("fetch/incoming/pareto/detail/rk") }}',data, function(result, status, xhr) {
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
						bodyDetail += '<td>'+value.material_number+' - '+value.material_description+'</td>';
						bodyDetail += '<td style="text-align:right">'+value.qty_check+'</td>';
						bodyDetail += '<td>'+(value.ng_name||'-')+'</td>';
						bodyDetail += '<td style="text-align:right">'+value.qty_ng+'</td>';
						bodyDetail += '<td>'+value.status_ng+'</td>';
						bodyDetail += '<td>'+(value.note_ng || "")+'</td>';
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