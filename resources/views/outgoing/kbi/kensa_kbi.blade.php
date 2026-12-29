@extends('layouts.master')
@section('styles')
<link href="<?php echo e(url("css/jquery.numpad.css")); ?>" rel="stylesheet">
<link href="{{ url("css/jquery.gritter.css") }}" rel="stylesheet">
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
		color: #FFD700;
	}
	thead {
		background-color: rgb(126,86,134);
	}
	td{
		overflow:hidden;
		text-overflow: ellipsis;
	}
	#ngTemp {
		height:200px;
		overflow-y: scroll;
	}

	#ngList {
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

	input[type=number] {
		-moz-appearance:textfield; /* Firefox */
	}
	.page-wrapper{
		padding-top: 0px;
	}
    div.dataTables_filter label,
    div.dataTables_wrapper div.dataTables_info {
        color: white;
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
#kbi-modern .col-md-6 table.table-bordered>tbody>tr>td,#kbi-modern .col-md-6 table.table-bordered>tbody>tr>th,#kbi-modern .col-md-6 table.table-bordered>thead>tr>th{border:1px solid #14213d!important}
@media(max-width:767px){#kbi-modern{padding:9px}#kbi-modern .kbi-hero{padding:17px}#kbi-modern .kbi-hero h2{font-size:19px!important}}

#kbi-modern #ngList2,#kbi-modern #ngList3,#kbi-modern #ngList4{height:576px;overflow-y:auto!important}
</style>
@stop
@section('header')
@endsection
@section('content')
<div id="kbi-modern"><div class="kbi-hero"><small>VFI / KBI QUALITY MANAGEMENT</small><h2>Kensa Kbi</h2><p>Quality inspection and operational details</p></div>
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container-fluid" style="padding-top: 10px;padding-left: 10px;padding-right: 10px">
	<div id="loading" style="margin: 0px; padding: 0px; position: fixed; right: 0px; top: 0px; width: 100%; height: 100%; background-color: rgb(0,191,255); z-index: 30001; opacity: 0.8;">
		<p style="position: absolute; color: White; top: 45%; left: 35%;">
			<span style="font-size: 40px">Please Wait...<i class="fa fa-spin fa-refresh"></i></span>
		</p>
	</div>
	<input type="hidden" id="start_time" value="">
	<input type="hidden" id="incoming_check_code" value="">
	
	<div class="row" style="padding-left: 10px; padding-right: 10px;">
		<div class="col-md-12" style="padding-right: 0; padding-left: 0">
			<table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1">
				<tbody>
					<tr>
						<th style="vertical-align:middle;background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;width: 1%;">Date</th>
						<th style="vertical-align:middle;background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;width: 1%">Inspector</th>
						<th colspan="2" style="vertical-align:middle;background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;width: 3%">Scan QR Code</th>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;width: 2%">
							Invent. ID
						</td>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;width: 2%">
							Tgl
						</td>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;width: 2%">
							Sequence
						</td>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;width: 2%">
							Part No.
						</td>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;width: 2%">
							Part Name
						</td>
						<td colspan="3" style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 12px;font-weight: bold;width: 3%">
							Tambahan Cek Material 
						</td>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;width: 1%">
							Selesai Proses
						</td>
					</tr>
					<tr>
						<td style="color: #14213d; text-align: center; font-size:12px;padding-left: 2px;padding-right: 2px" id="date">{{date("Y-m-d")}}</td>
						<td style="background-color: #14213d; color: #fff; text-align: center; font-size:12px;" id="op">{{$inspector}}</td>
						<td colspan="2" style="color: #14213d; text-align: center; font-size:15px;"><input type="text" id="serial_number" placeholder="Scan QR Code Here . . ." style="width: 100%;text-align: center;font-size: 15px;padding: 5px"></td>
						<td id="invent_id" style="text-align: center; color: #14213d; font-size: 15px;">-
						</td>
						<td id="tgl" style="text-align: center; color: #14213d; font-size: 15px;">-
						</td>
						<td id="sequence" style="text-align: center; color: #14213d; font-size: 15px;">-
						</td>
						<td id="material_number" style="text-align: center; color: #14213d; font-size: 15px;">-
						</td>
						<td id="material_description" style="text-align: center; color: #14213d; font-size: 15px;">-
						</td>
						<td id="minus" onclick="minusPengganti('pengganti')" style="background-color: rgb(255,204,255); font-weight: bold; font-size: 22px; cursor: pointer;" class="unselectable">-</td>
						<td style="font-weight: bold; font-size: 22px; background-color: rgb(100,100,100); color: yellow;"><span id="pengganti">0</span></td>
						<td id="plus" onclick="plusPengganti('pengganti')" style="background-color: rgb(204,255,255); font-weight: bold; font-size: 22px; cursor: pointer;" class="unselectable">+</td>
						<td>
							<button class="btn btn-danger" id="btn_cancel" onclick="cancelAll()" style="font-size: 14px;font-weight: bold;width: 100%">
								CANCEL
							</button>
						</td>
					</tr>
					<!-- <tr>
						<th colspan="2" style=" background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;">Serial Number</th>
					</tr>
					<tr>
						<td colspan="2" style="color: #14213d; text-align: center; font-size:15px;"><input type="text" id="serial_number" placeholder="Scan Serial Number Here . . ." style="width: 100%;text-align: center;font-size: 20px;padding: 5px"></td>
					</tr> -->
					
				</tbody>
			</table>
			<!-- <table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
				<tbody>
					<tr>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;">
							PART NO.
						</td>
					</tr>
					<tr>
						<td id="material_number" style="text-align: center; color: #14213d; font-size: 20px;">-
						</td>
					</tr>
				</tbody>
			</table>
			<table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
				<tbody>
					<tr>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 14px;font-weight: bold;">
							PART NAME
						</td>
					</tr>
					<tr>
						<td id="material_description" style="text-align: center; color: #14213d; font-size: 20px;">-
						</td>
					</tr>
				</tbody>
			</table> -->
			<table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
				<tbody>
					<tr>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;font-weight: bold;width: 1%">
							QTY
						</td>
						<td style="background-color: #da96ff; text-align: center; color: #14213d; padding:0;font-size: 15px;font-weight: bold;width: 1%">
							QTY OK
						</td>
						<td style="background-color: #ffe06e; text-align: center; color: #14213d; padding:0;font-size: 15px;font-weight: bold;width: 1%">
							QTY NG
						</td>
						<td style="background-color: #ff8c8c; text-align: center; color: #14213d; padding:0;font-size: 15px;font-weight: bold;width: 1%">
							NG RATIO (%)
						</td>
						<td style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;font-weight: bold;width: 2%">
							ACTION
						</td>
					</tr>
					<tr>
						<!-- <td>
							<input type="number" class="pull-right numpad2" name="qty_rec" style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="qty_rec" placeholder="Quantity Recieve">
						</td> -->
						<td>
							<input type="number" class="pull-right" name="qty_check" style="height: 30px;font-size: 1.5vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="qty_check" placeholder="Quantity Check" onchange="checkQty(this.value);" readonly="">
						</td>
						<td>
							<input type="text" class="pull-right" name="total_ok" style="height: 30px;font-size: 1.5vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="total_ok" placeholder="Qty OK" readonly value="0">
						</td>
						<td>
							<input type="text" class="pull-right" name="total_ng" style="height: 30px;font-size: 1.5vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="total_ng" placeholder="Qty NG" readonly value="0">
						</td>
						<td>
							<input type="text" class="pull-right" name="ng_ratio" style="height: 30px;font-size: 1.5vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="ng_ratio" placeholder="NG Ratio (%)" readonly value="0">
						</td>
						<td>
							<button class="btn btn-success" id="btn_confirm" onclick="confirmNgLog()" style="font-size: 14px;font-weight: bold;width: 100%">
								CONFIRM
							</button>
						</td>
					</tr>
				</tbody>
			</table>
		</div>
		<div class="col-md-3" style="padding-right: 0px;padding-left: 0px">
			<div id="ngList">
				<table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1" id="tableNgList">
					<thead>
						<tr>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 55%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >NG Name</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >Qty</th>
						</tr>
					</thead>
					<tbody id="bodyTableNgList">
						<?php $no = 1; ?>
						<input type="hidden" name="ng_list_count" id="ng_list_count" value="{{count($ng_lists)}}">
						<?php for ($i=0; $i < 12; $i++) { ?>
							<?php if ($no % 2 === 0 ) {
								$color = 'style="background-color: #fffcb7"';
							} else {
								$color = 'style="background-color: #ffd8b7"';
							}
							?>
							<tr <?php echo $color ?>>
								<td id="minus" onclick="minus({{$i+1}})" style="background-color: rgb(255,204,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">-</td>
								<td id="ng{{$i+1}}" style="font-size: 15px;">{{ $ng_lists[$i]->ng_name }}</td>
								<td id="plus" onclick="plus({{$i+1}})" style="background-color: rgb(204,255,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">+</td>
								<td style="font-weight: bold; font-size: 30px; background-color: rgb(100,100,100); color: yellow;"><span id="count{{$i+1}}">0</span></td>
							</tr>
							<?php $no+=1; ?>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
		<div class="col-md-3" style="padding-right: 0px;height: ">
			<div id="ngList2">
				<table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1" id="tableNgList">
					<thead>
						<tr>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 55%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >NG Name</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >Qty</th>
						</tr>
					</thead>
					<tbody id="bodyTableNgList">
						<?php $no = 1; ?>
						<input type="hidden" name="ng_list_count" id="ng_list_count" value="{{count($ng_lists)}}">
						<?php for ($i=12; $i < 24; $i++) { ?>
							<?php if ($no % 2 === 0 ) {
								$color = 'style="background-color: #fffcb7"';
							} else {
								$color = 'style="background-color: #ffd8b7"';
							}
							?>
							<tr <?php echo $color ?>>
								<td id="minus" onclick="minus({{$i+1}})" style="background-color: rgb(255,204,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">-</td>
								<td id="ng{{$i+1}}" style="font-size: 15px;">{{ $ng_lists[$i]->ng_name }}</td>
								<td id="plus" onclick="plus({{$i+1}})" style="background-color: rgb(204,255,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">+</td>
								<td style="font-weight: bold; font-size: 30px; background-color: rgb(100,100,100); color: yellow;"><span id="count{{$i+1}}">0</span></td>
							</tr>
							<?php $no+=1; ?>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
		<div class="col-md-3" style="padding-right: 0px;height: ">
			<div id="ngList3">
				<table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1" id="tableNgList">
					<thead>
						<tr>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 55%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >NG Name</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >Qty</th>
						</tr>
					</thead>
					<tbody id="bodyTableNgList">
						<?php $no = 1; ?>
						<input type="hidden" name="ng_list_count" id="ng_list_count" value="{{count($ng_lists)}}">
						<?php for ($i=24; $i < 36; $i++) { ?>
							<?php if ($no % 2 === 0 ) {
								$color = 'style="background-color: #fffcb7"';
							} else {
								$color = 'style="background-color: #ffd8b7"';
							}
							?>
							<tr <?php echo $color ?>>
								<td id="minus" onclick="minus({{$i+1}})" style="background-color: rgb(255,204,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">-</td>
								<td id="ng{{$i+1}}" style="font-size: 15px;">{{ $ng_lists[$i]->ng_name }}</td>
								<td id="plus" onclick="plus({{$i+1}})" style="background-color: rgb(204,255,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">+</td>
								<td style="font-weight: bold; font-size: 30px; background-color: rgb(100,100,100); color: yellow;"><span id="count{{$i+1}}">0</span></td>
							</tr>
							<?php $no+=1; ?>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
		<div class="col-md-3" style="padding-right: 0px;height: ">
			<div id="ngList4">
				<table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1" id="tableNgList">
					<thead>
						<tr>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 55%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >NG Name</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >#</th>
							<th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 15px;" >Qty</th>
						</tr>
					</thead>
					<tbody id="bodyTableNgList">
						<?php $no = 1; ?>
						<input type="hidden" name="ng_list_count" id="ng_list_count" value="{{count($ng_lists)}}">
						<?php for ($i=36; $i < 50; $i++) { ?>
							<?php if ($no % 2 === 0 ) {
								$color = 'style="background-color: #fffcb7"';
							} else {
								$color = 'style="background-color: #ffd8b7"';
							}
							?>
							<tr <?php echo $color ?>>
								<td id="minus" onclick="minus({{$i+1}})" style="background-color: rgb(255,204,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">-</td>
								<td id="ng{{$i+1}}" style="font-size: 15px;">{{ $ng_lists[$i]->ng_name }}</td>
								<td id="plus" onclick="plus({{$i+1}})" style="background-color: rgb(204,255,255); font-weight: bold; font-size: 30px; cursor: pointer;" class="unselectable">+</td>
								<td style="font-weight: bold; font-size: 30px; background-color: rgb(100,100,100); color: yellow;"><span id="count{{$i+1}}">0</span></td>
							</tr>
							<?php $no+=1; ?>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
		

		<div class="col-md-12" style="padding-right: 0;">
			<!-- <div class="row" style="padding-left: 15px;padding-right: 15px">
				<button class="btn btn-info pull-right" onclick="fetchDetailRecord()" style="width: 100%;font-weight: bold;font-size: 20px">Record</button>
			</div> -->
			<!-- <div id="ngTemp">
				<table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1">
					<thead>
						<tr>
							<th style="width: 30%; background-color: #d1d1d1; padding:0;font-size: 20px;" >Nama NG</th>
							<th style="width: 10%; background-color: #d1d1d1; padding:0;font-size: 20px;" >Qty</th>
							<th style="width: 10%; background-color: #d1d1d1; padding:0;font-size: 20px;" >Status</th>
							<th style="width: 30%; background-color: #d1d1d1; padding:0;font-size: 20px;" >Note</th>
							<th style="width: 20%; background-color: #d1d1d1; padding:0;font-size: 20px;" >Action</th>
						</tr>
					</thead>
					<tbody id="bodyNgTemp">
					</tbody>
				</table>
			</div> -->

			<!-- <div class="row">
				<div class="col-md-6" style="padding: 0px;padding-top: 10px;padding-right: 5px;padding-left: 10px">
					<button class="btn btn-danger" id="btn_cancel" onclick="cancelAll()" style="font-size: 25px;font-weight: bold;width: 100%">
						CANCEL
					</button>
				</div>
				<div class="col-md-6" style="padding: 0px;padding-top: 10px;padding-left: 5px;padding-right: 10px">
					<button class="btn btn-success" id="btn_confirm" onclick="confirmNgLog()" style="font-size: 25px;font-weight: bold;width: 100%">
						CONFIRM
					</button>
				</div>
			</div> -->
		</div>
	</div>
</div>

<!-- <div class="modal fade" id="modalOperator" data-backdrop="static">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<div class="modal-body table-responsive no-padding">
					<div class="form-group">
						<label for="exampleInputEmail1">Nama Karyawan</label>
						<input class="form-control" style="width: 100%; text-align: center;" type="text" id="operator" placeholder="Masukkan Nama" required>
					</div>
				</div>
			</div>
		</div>
	</div>
</div> -->

<div class="modal fade" id="modalNg">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<div class="modal-body table-responsive no-padding">
					<h4 id="ng_name" style="width: 100%;background-color: #fca311;font-size: 25px;font-weight: bold;padding: 5px;text-align: center;color: #14213d"></h4>
					<table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
						<tbody>
							<tr>
								<td style="background-color: #14213d; text-align: center; color: #fff; padding:0;font-size: 20px;font-weight: bold;">
									QTY
								</td>
								<td style="background-color: #14213d; text-align: center; color: #fff; padding:0;font-size: 20px;font-weight: bold;">
									Status
								</td>
							</tr>
							<tr>
								<td>
									<input type="number" class="pull-right numpad" name="qty_ng" style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="qty_ng" placeholder="Qty NG">
								</td>
								<td>
									<select name="status_ng" style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="status_ng" data-placeholder="Status NG">
										<option value="-">Pilih Status NG</option>
										<option value="Repair">Repair</option>
										<option value="Scrap">Scrap</option>
										<option value="Return">Return</option>
									</select>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="background-color: #14213d; text-align: center; color: #fff; padding:0;font-size: 20px;font-weight: bold;">
									Note
								</td>
							</tr>
							<tr>
								<td colspan="2">
									<textarea type="text" class="pull-right" name="note_ng" style="height: 50px;font-size: 20px;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="note_ng" placeholder="Note"></textarea>
								</td>
							</tr>
						</tbody>
					</table>

					<div style="padding-top: 10px">
						<button id="confNg" style="width: 100%; margin-top: 10px; font-size: 3vw; padding:0; font-weight: bold; border-color: black; color: white;" onclick="confNgTemp()" class="btn btn-success">CONFIRM</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="record-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<center style="background-color: #ffc654;padding: 5px"><h4 class="modal-title" id="myModalLabel" style="font-weight: bold;"></h4></center>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-3 col-md-offset-3">
						<span style="font-weight: bold;">Date From</span>
						<div class="form-group">
							<div class="input-group date">
								<div class="input-group-addon bg-white">
									<i class="fa fa-calendar"></i>
								</div>
								<input type="text" class="form-control datepicker" id="date_from" name="date_from" placeholder="Select Date From" autocomplete="off">
							</div>
						</div>
					</div>
					<div class="col-md-3">
						<span style="font-weight: bold;">Date To</span>
						<div class="form-group">
							<div class="input-group date">
								<div class="input-group-addon bg-white">
									<i class="fa fa-calendar"></i>
								</div>
								<input type="text" class="form-control datepicker" id="date_to"name="date_to" placeholder="Select Date To" autocomplete="off">
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3 col-md-offset-3">
						<span style="font-weight: bold;">Vendor</span>
						<div class="form-group">
							
							<input type="text" name="vendor" id="vendor_choose" style="color: black !important" hidden>
						</div>
					</div>
					<div class="col-md-3">
						<span style="font-weight: bold;">Material</span>
						
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 col-md-offset-2">
						<div class="col-md-10">
							<div class="form-group pull-right">
								<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
								<button class="btn btn-primary col-sm-14" onclick="fetchDetailRecord()">Search</button>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-12" style="overflow-x: scroll;">
					<table class="table table-bordered" id="tableDetail">
						<thead style="border-bottom:3px solid black;border-top:3px solid black;background-color:#cddc39">
				            <tr>
				                <th style="font-weight: bold;" rowspan="2">#</th>
				                <th style="font-weight: bold;" rowspan="2">Loc</th>
				                <th style="font-weight: bold;" rowspan="2">Lot Number</th>
				                <th style="font-weight: bold;" rowspan="2">Date</th>
				                <th style="font-weight: bold;" rowspan="2">Inspector</th>
				                <th style="font-weight: bold;" rowspan="2">Vendor</th>
				                <th style="font-weight: bold;" rowspan="2">Invoice</th>
				                <th style="font-weight: bold;" rowspan="2">Inspection Level</th>
				                <th style="font-weight: bold;" rowspan="2">Material</th>
				                <th style="font-weight: bold;" rowspan="2">Desc</th>
				                <th style="font-weight: bold;" rowspan="2">Qty Rec</th>
				                <th style="font-weight: bold;" rowspan="2">Qty Check</th>
				                <th style="font-weight: bold;" rowspan="2">Defect</th>
				                <th style="font-weight: bold;" colspan="3">Jumlah NG</th>
				                <th style="font-weight: bold;" rowspan="2">Note</th>
				                <th style="font-weight: bold;" rowspan="2">NG Ratio</th>
				            </tr>
				            <tr>
				                <th style="font-weight: bold;">Repair</th>
				                <th style="font-weight: bold;">Return</th>
				                <th style="font-weight: bold;">Scrap</th>
				            </tr>
				        </thead>
						<tbody id="bodyTableDetail">
							
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				
			</div>
		</div>
	</div>
</div>

</div>
@endsection
@section('scripts')
<script>
$(function(){ $('body').addClass('sidebar-collapse'); $('.modal').each(function(){if(this.parentElement!==document.body){$(this).appendTo(document.body);}}); $(document).off('click.kbiClose','[data-kbi-close]').on('click.kbiClose','[data-kbi-close]',function(e){e.preventDefault();var m=$(this).closest('.modal');if($.fn.modal){m.modal('hide');}else{m.hide().removeClass('show in');$('body').removeClass('modal-open');$('.modal-backdrop').remove();}}); });
</script>

<script src="<?php echo e(url("js/jquery.numpad.js")); ?>"></script>
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<!-- <script src="{{ url("js/jqbtk.js") }}"></script> -->

<script>
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	var hour;
    var minute;
    var second;
    var intervalTime;
    var intervalUpdate;

    $.fn.numpad.defaults.gridTpl = '<table class="kbi-numpad"></table>';
	$.fn.numpad.defaults.backgroundTpl = '<div class="modal-backdrop in" style="opacity:.5"></div>';
    $.fn.numpad.defaults.displayTpl = '<input type="text" class="form-control" />';
    $.fn.numpad.defaults.buttonNumberTpl = '<button type="button" class="btn btn-primary"></button>';
    $.fn.numpad.defaults.buttonFunctionTpl = '<button type="button" class="btn btn-default"></button>';
	$.fn.numpad.defaults.onKeypadCreate = function(){$(this).find('.done').addClass('btn-primary');};

	jQuery(document).ready(function() {
		$('.datepicker').datepicker({
			<?php $tgl_max = date('Y-m-d') ?>
			autoclose: true,
			format: "yyyy-mm-dd",
			todayHighlight: true,	
			endDate: '<?php echo $tgl_max ?>'
		});
		cancelAll();

		$('.select2').select2({
			minimumInputLength: 3
		});

		$('.numpad').numpad({
			hidePlusMinusButton : true,
			decimalSeparator : '.'
		});

		$('.numpad2').numpad({
			hidePlusMinusButton : true,
			decimalSeparator : '.'
		});
		ng_list();
	});

	function cancelAll() {
		$('#invent_id').html('-');
		$('#tgl').html('-');
		$('#sequence').html('-');
		$('#material_number').html('-');
		$('#material_description').html('-');
		$('#qty_check').val('');
		$('#total_ok').val('0');
		$('#total_ng').val('0');
		$('#ng_ratio').val('0');
		$('#pengganti').html('0');
		var jumlah_ng = '{{count($ng_lists)}}';
		for (var i = 1; i <= jumlah_ng; i++ ) {
			$('#count'+i).html(0);
		}
		$('#serial_number').removeAttr('disabled');
		$('#serial_number').val('');
		$('#serial_number').focus();
	}

	var audio_error = new Audio('{{ url("sounds/error.mp3") }}');

	$('#serial_number').keydown(function(event) {
		if (event.keyCode == 13 || event.keyCode == 9) {
			var data = {
				serial_number:$('#serial_number').val()
			}
			$.get('{{ url("scan/kensa/kbi") }}', data, function(result, status, xhr){
				if(result.status){
					openSuccessGritter('Success','Scan Serial Number Success');
					$("#serial_number").prop('disabled',true);
					$('#material_number').html(result.serial_number.material_number);
					$('#material_description').html(result.serial_number.part_name);
					$('#qty_check').val(result.serial_number.qty);
					$('#total_ok').val(result.serial_number.qty);
					$('#invent_id').html(result.invent_id);
					$('#tgl').html(result.tgl);
					$('#sequence').html(result.sequence);
				}else{
					openErrorGritter('Error!','Serial Number Invalid');
					audio_error.play();
					$("#serial_number").val('');
					$("#serial_number").focus();
				}
			});
		}
	});

	function showModalNg(ng_name) {
		
	}

	function confNgTemp() {
		
	}

	function fetchNgTemp() {
		
	}

	function deleteNgTemp(id) {
		
	}

	function checkQty(value) {
		$('#total_ok').val(value);
	}

	function plus(id){
		var count = $('#count'+id).text();
		if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
			openErrorGritter('Error!','Scan Serial Number First!.');
		}else{
			$('#total_ok').val(parseInt($('#total_ok').val())-1);
			$('#total_ng').val(parseInt($('#total_ng').val())+1);
			$('#ng_ratio').val(((parseInt($('#total_ng').val())/parseInt($('#qty_check').val()))*100).toFixed(1));
			$('#count'+id).text(parseInt(count)+1);
		}
	}

	function minus(id){
		var count = $('#count'+id).text();
		if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
			openErrorGritter('Error!','Scan Serial Number First!.');
		}else{
			if(count > 0)
			{
				$('#total_ok').val(parseInt($('#total_ok').val())+1);
				$('#total_ng').val(parseInt($('#total_ng').val())-1);
				$('#ng_ratio').val(((parseInt($('#total_ng').val())/parseInt($('#qty_check').val()))*100).toFixed(1));
				$('#count'+id).text(parseInt(count)-1);
			}
		}
	}

	function plusPengganti(id){
		var pengganti = $('#pengganti').text();
		if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
			openErrorGritter('Error!','Scan Serial Number First!.');
		}else{
			$('#qty_check').val(parseInt($('#qty_check').val())+1);
			$('#total_ok').val(parseInt($('#total_ok').val())+1);
			$('#ng_ratio').val(((parseInt($('#total_ng').val())/parseInt($('#qty_check').val()))*100).toFixed(1));
			$('#pengganti').text(parseInt(pengganti)+1);
		}
	}

	function minusPengganti(id){
		var pengganti = $('#pengganti').text();
		if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
			openErrorGritter('Error!','Scan Serial Number First!.');
		}else{
			if(pengganti > 0)
			{
				$('#qty_check').val(parseInt($('#qty_check').val())-1);
				$('#total_ok').val(parseInt($('#total_ok').val())-1);
				$('#ng_ratio').val(((parseInt($('#total_ng').val())/parseInt($('#qty_check').val()))*100).toFixed(1));
				$('#pengganti').text(parseInt(pengganti)-1);
			}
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

	$.date = function(dateObject) {
		var d = new Date(dateObject);
		var day = d.getDate();
		var month = d.getMonth() + 1;
		var year = d.getFullYear();
		if (day < 10) {
			day = "0" + day;
		}
		if (month < 10) {
			month = "0" + month;
		}
		var date = day + "/" + month + "/" + year;

		return date;
	};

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

	function ng_list() {
		
	}

	function confirmNgLog() {
		$('#loading').show();
		if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
			$('#loading').hide();
			openErrorGritter('Error!','Isi Semua Data.');
		}else{
			var material_number = $('#material_number').text();
			var material_description = $('#material_description').text();
			var qty_check = $('#qty_check').val();
			var total_ok = $('#total_ok').val();
			var total_ng = $('#total_ng').val();
			var ng_ratio = $('#ng_ratio').val();
			var serial_number = $('#serial_number').val();
			var inspector = $('#op').text();
			var invent_id = $('#invent_id').text();
			var tgl = $('#tgl').text();
			var sequence = $('#sequence').text();
			$('#btn_confirm').prop('disabled',true);

			var ng_name = [];
			var ng_qty = [];
			var jumlah_ng = '{{count($ng_lists)}}';
			for (var i = 1; i <= jumlah_ng; i++ ) {
				if ($('#count'+i).text() != 0) {
					ng_name.push($('#ng'+i).text());
					ng_qty.push($('#count'+i).text());
				}
			}

			var data = {
				material_number:material_number,
				material_description:material_description,
				qty_check:qty_check,
				total_ok:total_ok,
				total_ng:total_ng,
				serial_number:serial_number,
				ng_ratio:ng_ratio,
				inspector:inspector,
				ng_name:ng_name,
				ng_qty:ng_qty,
				jumlah_ng:jumlah_ng,
				qa_sampling_status:invent_id+'_'+tgl+'_'+sequence
			}

			$.post('{{ url("index/kensa/kbi/confirm") }}', data, function(result, status, xhr){
				if(result.status){
					cancelAll();
					openSuccessGritter('Success!',result.message);
					$('#loading').hide();
					$('#btn_confirm').removeAttr('disabled');
				}else{
					openErrorGritter('Error!',result.message);
					$('#loading').hide();
					$('#btn_confirm').removeAttr('disabled');
				}
			});
		}
	}

	function fetchDetailRecord() {
		
	}

</script>
@endsection