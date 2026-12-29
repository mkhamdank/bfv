@extends('layouts.master')
@section('styles')
<link href="<?php echo e(url("css/jquery.numpad.css")); ?>" rel="stylesheet">
<link href="{{ url("css/jquery.gritter.css") }}" rel="stylesheet">
<link href="{{ url("css/dataTables.bootstrap4.min.css") }}" rel="stylesheet">
<link rel="stylesheet" href="{{ url("css/buttons.dataTables.min.css")}}">
<style type="text/css">
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
	input {
		line-height: 22px;
	}
	thead>tr>th{
		text-align:center;
	}
	tbody>tr>td{
		text-align:center;
		color: black;
	}
	tfoot>tr>th{
		text-align:center;
	}
	table.table-bordered{
		border:1px solid black;
	}
	table.table-bordered > thead > tr > th{
		border:1px solid black;
	}
	table.table-bordered > tbody > tr > td{
		border:1px solid rgb(211,211,211);
	}
	table.table-bordered > tfoot > tr > th{
		border:1px solid rgb(211,211,211);
	}

	.content-wrapper{
		color: white;
		font-weight: bold;
		background-color: #313132 !important;
	}
	#loading, #error { display: none; }

	.loading {
		margin-top: 8%;
		position: absolute;
		left: 50%;
		top: 50%;
		-ms-transform: translateY(-50%);
		transform: translateY(-50%);
	}

	.gambar {
	    width: 180px;
	    background-color: none;
	    border-radius: 5px;
	    margin-left: 15px;
	    margin-top: 15px;
	    display: inline-block;
	    border: 2px solid white;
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

	.dataTables_filter {
		color: white
	}

	.dataTables_info{
		color: white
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


/* Lot Status page: dedicated compact VFI styling */
.content-wrapper{background:#f2f4fa!important;color:#29344b!important;font-weight:400!important}
#vfi-modern.lot-page{padding:14px 18px 28px!important}
#vfi-modern .lot-card{background:#fff;border:1px solid #e5e9f4;border-radius:14px;box-shadow:0 4px 18px rgba(35,38,78,.06);margin-bottom:16px;overflow:visible}
#vfi-modern .lot-card-head{min-height:45px;padding:12px 17px;background:#f8f9fd;border-radius:14px 14px 0 0;border-bottom:1px solid #e8eaf3;display:flex;align-items:center;gap:9px;color:#403b7d;font-size:13px}
#vfi-modern .lot-dot{height:9px;width:9px;border-radius:50%;background:#625bad;flex-shrink:0}
#vfi-modern .period-badge{margin-left:auto;border-radius:20px;background:#efedfb;color:#4d478f;font-size:12px;padding:4px 10px;font-weight:700}
#vfi-modern .lot-filter-grid{display:grid;grid-template-columns:1fr 1fr 1.7fr auto;gap:12px;padding:16px;align-items:end}
#vfi-modern .lot-filter-grid label{font-size:11px;color:#56649a;display:block;margin-bottom:6px;font-weight:800}
#vfi-modern .lot-filter-grid .form-control{min-height:38px!important;background:#fafbff!important}
#vfi-modern .lot-filter-grid .input-group-addon{padding:9px 12px!important;background:#625bad!important;color:white!important;border:0!important}
#vfi-modern .lot-filter-grid .select2-container{width:100%!important}
#vfi-modern .lot-filter-grid .select2-selection--multiple{min-height:38px!important;border-radius:8px!important;background:#fafbff!important;border:1px solid #dce2ef!important}
#vfi-modern .lot-search{background:#625bad!important;border:1px solid #625bad!important;color:#fff!important;min-height:38px;white-space:nowrap;padding:8px 18px!important}
#vfi-modern .lot-search:hover{background:#494286!important}
#vfi-modern .last-update{margin-left:auto;font-size:11px;color:#71809a;font-weight:600}
#vfi-modern .last-update p{margin:0;color:#71809a}
#vfi-modern .lot-status-grid{padding:16px;display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;min-height:80px}
#vfi-modern .lot-status-grid .gambar{width:auto!important;display:block!important;margin:0!important;border:1px solid #e4e8f3!important;box-shadow:none!important;border-radius:12px!important;overflow:hidden!important}
#vfi-modern .lot-status-grid .gambar table{width:100%!important}
#vfi-modern .lot-status-grid .gambar tr:first-child td{background:#f7f7fd!important;color:#403b7d!important;font-size:14px!important;font-weight:800!important;padding:12px 6px!important;border:0!important}
#vfi-modern .lot-status-grid .gambar tr:nth-child(2) td{background:#eeeefa!important;color:#514c83!important;font-size:11px!important;font-weight:800!important;padding:8px 5px!important;border:1px solid #fff!important}
#vfi-modern .lot-status-grid .gambar tr:nth-child(3) td{font-size:38px!important;font-weight:800!important;padding:12px 4px!important;border:1px solid #fff!important}
#vfi-modern .lot-table-body{padding:14px 16px 16px;overflow:visible}
#vfi-modern #table_lot{width:100%!important;border:0!important;font-size:12px!important}
#vfi-modern #table_lot thead th{background:#eeecfa!important;color:#403b7d!important;border:0!important;border-bottom:2px solid #dcd8f3!important;font-size:11px!important;padding:12px 10px!important;text-align:left!important;white-space:nowrap}
#vfi-modern #table_lot tbody td{font-size:12px!important;padding:10px!important;border:0!important;border-bottom:1px solid #e7eaf3!important;text-align:left!important;color:#344159!important}
#vfi-modern #table_lot tbody tr:hover td{background:#f1effb!important}
#vfi-modern #table_lot_wrapper .dt-buttons{float:left;margin-bottom:12px;overflow:visible!important}
#vfi-modern #table_lot_wrapper .dataTables_filter{float:right;margin-bottom:12px;color:#56627b!important}
#vfi-modern #table_lot_wrapper .dataTables_filter input{border:1px solid #dce2ef!important;border-radius:8px!important;background:#fafbff!important;padding:7px!important}
#vfi-modern #table_lot_wrapper .dataTables_info,#vfi-modern #table_lot_wrapper .dataTables_length{color:#56627b!important}
#vfi-modern #table_lot_wrapper .dt-button{border:1px solid #dce2ef!important;border-radius:7px!important;background:#fff!important;color:#344159!important;padding:7px 12px!important;margin-right:5px!important;font-weight:700!important}
#vfi-modern #table_lot_wrapper .buttons-copy{background:#625bad!important;color:#fff!important}
#vfi-modern #table_lot_wrapper .buttons-print{background:#f4bb50!important;color:#352e4b!important}
#vfi-modern #table_lot_wrapper .dt-button-collection{z-index:30000!important;background:#fff!important;box-shadow:0 12px 30px #23234433!important}
#vfi-modern #table_lot_wrapper .dataTables_paginate .paginate_button.current{background:#625bad!important;color:#fff!important}
@media(max-width:900px){#vfi-modern .lot-filter-grid{grid-template-columns:1fr 1fr}#vfi-modern .lot-filter-action{grid-column:1/-1}#vfi-modern .lot-search{width:100%}}
@media(max-width:560px){#vfi-modern .lot-filter-grid{grid-template-columns:1fr}#vfi-modern .lot-filter-action{grid-column:auto}#vfi-modern .lot-card-head{flex-wrap:wrap}#vfi-modern .last-update{margin-left:0}}
</style>
@stop
@section('header')
@endsection
@section('content')
<div id="vfi-modern" class="lot-page">
<meta name="csrf-token" content="{{ csrf_token() }}">
<header class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small><h2>Lot Status - ARISA</h2><p>Monitoring hasil inspeksi dan status lot</p></header>
<section class="lot-card">
 <div class="lot-card-head"><span class="lot-dot"></span><strong>Filter Data</strong><span id="periode" class="period-badge"></span></div>
 <div class="lot-filter-grid">
  <div><label for="date_from">DATE FROM</label><div class="input-group date"><span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control datepicker" id="date_from" name="date_from" placeholder="YYYY-MM-DD" autocomplete="off"></div></div>
  <div><label for="date_to">DATE TO</label><div class="input-group date"><span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control datepicker" id="date_to" name="date_to" placeholder="YYYY-MM-DD" autocomplete="off"></div></div>
  <div><label for="materialSelect">MATERIAL</label><select class="form-control select3" multiple="multiple" id="materialSelect" data-placeholder="Semua Material" onchange="changeMaterial()">@foreach($materials as $material)<option value="{{$material->material_number}}">{{$material->material_number}} - {{$material->material_description}}</option>@endforeach</select><input type="hidden" id="material" name="material"></div>
  <div class="lot-filter-action"><button type="button" class="btn lot-search" onclick="fetchLotStatus()"><i class="fa fa-search"></i> Search</button></div>
 </div>
</section>
<section class="lot-card"><div class="lot-card-head"><span class="lot-dot"></span><strong>Ringkasan Status Lot</strong><span id="last_update" class="last-update"></span></div><div id="lot_status" class="lot-status-grid"></div></section>
<section class="lot-card"><div class="lot-card-head"><span class="lot-dot"></span><strong>Detail Lot Status</strong></div><div class="lot-table-body"><table id="table_lot" class="table table-bordered table-striped" style="width:100%"><thead><tr><th>QC SN</th><th>Material</th><th>PIC</th><th>Status</th><th>At</th></tr></thead><tbody id="body_table_lot"></tbody></table></div></section>
</div>
@endsection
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
<script>
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});

	jQuery(document).ready(function(){
		$('body').addClass('sidebar-collapse');
		$('.select2').select2();
		fetchLotStatus();
		// setInterval(fetchLotStatus, 300000);
		$('.select3').select2({
			
		});
	});

	function changeMaterial() {
		$("#material").val($("#materialSelect").val());
	}

	$('.datepicker').datepicker({
		<?php $tgl_max = date('Y-m-d') ?>
		autoclose: true,
		format: "yyyy-mm-dd",
		todayHighlight: true,	
		endDate: '<?php echo $tgl_max ?>'
	});

	function fetchLotStatus() {
		$('#last_update').html('<p><i class="fa fa-fw fa-clock-o"></i> Last Updated: '+ getActualFullDate() +'</p>');

		var data = {
			date_from:$('#date_from').val(),
			date_to:$('#date_to').val(),
			material:$('#material').val(),
		}
		$.get('{{ url("fetch/outgoing/lot_status/arisa") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					var lot_statuses = '';
					$('#lot_status').html('');
					$.each(result.lot_status, function(key,value){
						if (parseInt(value.count_ok) > 0) {
							var bgcolor_ok = 'rgb(0, 166, 90)';
							var color_ok = 'white';
						}else{
							var bgcolor_ok = 'white';
							var color_ok = 'black';
						}

						if (parseInt(value.count_out) > 0) {
							var bgcolor_out = '#dd4b39';
							var color_out = 'white';
						}else{
							var bgcolor_out = 'white';
							var color_out = 'black';
						}
						lot_statuses += '<div class="gambar" style="margin-top:0px">';
							lot_statuses += '<table style="text-align:center;width:100%">';
								lot_statuses += '<tr>';
									lot_statuses += '<td colspan="2" style="border: 1px solid #fff !important;background-color: white;color: black;font-size: 20px">';
									lot_statuses += value.part_category;
									lot_statuses += '</td>';
								lot_statuses += '</tr>';
								lot_statuses += '<tr>';
									lot_statuses += '<td style="border: 1px solid #fff;border-bottom: 2px solid white;background-color: black;color: white;font-size: 15px;width: 50%;">LOT OK';
									lot_statuses += '</td>';
									lot_statuses += '<td style="border: 1px solid #fff;border-bottom: 2px solid white;background-color: black;color: white;font-size: 15px;width: 50%;">LOT OUT';
									lot_statuses += '</td>';
								lot_statuses += '</tr>';
								lot_statuses += '<tr>';
									lot_statuses += '<td style="border: 1px solid #fff;color: '+color_ok+';background-color:'+bgcolor_ok+';font-size: 80px;"><span>'+value.count_ok+'</span>';
									lot_statuses += '</td>';
									lot_statuses += '<td style="border: 1px solid #fff;font-size: 80px;color: '+color_out+';background-color:'+bgcolor_out+';"><span>'+value.count_out+'</span>';
									lot_statuses += '</td>';
								lot_statuses += '</tr>';
							lot_statuses += '</table>';
						lot_statuses += '</div>';
					});

					$('#lot_status').append(lot_statuses);

					if($.fn.DataTable && $.fn.DataTable.isDataTable('#table_lot')){$('#table_lot').DataTable().clear();
					$('#table_lot').DataTable().destroy();}
					$('#body_table_lot').html("");
					var body_lot = "";

					$.each(result.lot_resume, function(key2,value2){
						if (value2.lot_status == 'LOT OUT') {
							var color = '#ffadad';
						}else{
							var color = '#fff';
						}

						body_lot += '<tr>';
						body_lot += '<td style="background-color:'+color+';">'+value2.final_serial_number+'</td>';
						body_lot += '<td style="background-color:'+color+';">'+value2.material_number+' - '+value2.material_description+'</td>';
						body_lot += '<td style="background-color:'+color+';">'+String(value2.inspector || "").replace(/(.{14})..+/, "$1&hellip;")+'</td>';
						body_lot += '<td style="background-color:'+color+';">'+value2.lot_status+'</td>';
						body_lot += '<td style="background-color:'+color+';">'+value2.created+'</td>';
						body_lot += '</tr>';
					});

					$('#body_table_lot').append(body_lot);

					var table = $('#table_lot').DataTable({
						'dom': 'Bfrtip',
						'responsive':false,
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

					// 	if (value2.location == 'wi1') {
				 //  			var loc = 'WI 1';
				 //  		}else if (value2.location == 'wi2') {
				 //  			var loc = 'WI 2';
				 //  		}else if(value2.location == 'ei'){
				 //  			var loc = 'EI';
				 //  		}else if(value2.location == 'sx'){
				 //  			var loc = 'Sax Body';
				 //  		}else if (value2.location == 'cs'){
				 //  			var loc = 'Case';
				 //  		}else if(value2.location == 'ps'){
				 //  			var loc = 'Pipe Silver';
				 //  		}
					

					$('#periode').html('Periode '+result.monthTitle);
				}
			}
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