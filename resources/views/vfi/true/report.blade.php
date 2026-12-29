@extends('layouts.master')

@section('title', 'VFI')

@section('styles')
<link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
<link href="{{ url('css/buttons.dataTables.min.css') }}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
body{background:#f0f2f7!important}#vfi-container{font-family:'Plus Jakarta Sans',sans-serif;color:#28324b;padding:0 20px 25px}#vfi-container *{box-sizing:border-box}.vfi-hero{margin:20px 0;background:linear-gradient(120deg,#2d2b4e,#4a4690 65%,#605ca8);border-radius:18px;padding:25px 30px;color:white;box-shadow:0 8px 25px #39327520}.vfi-tag{display:inline-block;padding:5px 12px;border-radius:30px;border:1px solid #ffffff40;background:#ffffff1e;color:#e5e2ff;font-size:11px;font-weight:800;letter-spacing:1px}.vfi-hero h1{font-size:25px!important;font-weight:800;color:white!important;margin:10px 0 5px}.vfi-hero p{font-size:13px;color:#e0dcf5;margin:0}.vfi-card{background:white;border:1px solid #e9edf5;border-radius:16px;overflow:hidden;box-shadow:0 3px 15px #29334d0b;margin-bottom:18px}.vfi-head{display:flex;align-items:center;gap:9px;background:#fafbff;border-bottom:1px solid #edf0f7;padding:14px 19px;font-weight:800;font-size:14px}.vfi-dot{height:9px;width:9px;border-radius:50%;background:#605ca8}.vfi-body{padding:18px}.vfi-filters{display:grid;grid-template-columns:1fr 1fr minmax(230px,1.7fr) auto;gap:14px;align-items:end}.vfi-field label{font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;display:block}.vfi-input{width:100%;height:43px;border:1.5px solid #e2e8f0;border-radius:10px;background:#fafbff;padding:8px 12px;color:#253047;font-size:13px}.vfi-input:focus{outline:none;border-color:#605ca8;box-shadow:0 0 0 3px #605ca81c}.vfi-search{border:0;background:#605ca8;color:white;border-radius:10px;padding:0 24px;height:43px;font-size:13px;font-weight:800;cursor:pointer}.vfi-search:hover{background:#4a4690}.vfi-search:disabled{opacity:.6}.select2-container{width:100%!important}.select2-container--default .select2-selection--multiple{min-height:43px!important;border:1.5px solid #e2e8f0!important;border-radius:10px!important;background:#fafbff!important;padding:3px 5px!important}.select2-container--default .select2-selection--multiple .select2-selection__choice{background:#ede9fe!important;color:#4a4690!important;border:1px solid #ddd6fe!important;border-radius:6px!important}.vfi-table-wrap{overflow-x:auto;width:100%}#tableKensa{width:100%!important;font-size:12px!important;border-collapse:collapse!important}#tableKensa thead th{background:#efedfa!important;color:#403b7d!important;border-bottom:2px solid #ddd7f2!important;padding:12px 10px!important;white-space:nowrap;text-align:left}#tableKensa tbody td{padding:10px!important;color:#334155;vertical-align:middle;border-bottom:1px solid #e9edf5;white-space:normal}#tableKensa tbody tr:hover{background:#f7f5ff!important}#tableKensa tbody tr.vfi-lot-out{background:#fff1f2!important}#tableKensa tbody tr.vfi-lot-out:hover{background:#ffe4e6!important}#tableKensa .vfi-checked{color:#15803d;font-weight:800}#tableKensa .vfi-recheck{background:#605ca8;color:white;padding:6px 10px;border-radius:8px;font-size:11px;font-weight:800;display:inline-block;text-decoration:none}#tableKensa .vfi-recheck:hover{background:#4a4690}.vfi-table-wrap .dataTables_wrapper .dt-buttons{float:left;margin-bottom:12px}.vfi-table-wrap .dataTables_wrapper .dataTables_filter{float:right;margin-bottom:12px}.vfi-table-wrap .dataTables_wrapper .dataTables_filter input{border:1px solid #dce2ed;border-radius:8px;padding:7px 10px;background:#fafbff}.vfi-table-wrap .dt-buttons .btn{border-radius:8px!important;margin:2px!important;font-weight:700;font-size:12px;padding:7px 12px}.vfi-table-wrap .dataTables_info,.vfi-table-wrap .dataTables_length,.vfi-table-wrap .dataTables_paginate{font-size:12px;color:#64748b;padding-top:12px}.vfi-table-wrap .pagination .active a{background:#605ca8!important;border-color:#605ca8!important}.vfi-note{font-size:11px;color:#94a3b8;margin-left:auto}#loading{display:none;position:fixed;inset:0;z-index:30001;background:#1e1f3a66;backdrop-filter:blur(3px);align-items:center;justify-content:center}#loading.vfi-active{display:flex}.vfi-loader{background:white;border-radius:16px;padding:25px 38px;box-shadow:0 15px 40px #0002;text-align:center;color:#4a4690;font-weight:800}.vfi-spinner{width:35px;height:35px;border-radius:50%;border:3px solid #e2def7;border-top-color:#605ca8;margin:0 auto 12px;animation:vfi-spin .8s linear infinite}@keyframes vfi-spin{to{transform:rotate(360deg)}}@media(max-width:900px){.vfi-filters{grid-template-columns:1fr 1fr}.vfi-search{width:100%}}@media(max-width:560px){#vfi-container{padding:0 10px 20px}.vfi-hero{padding:20px}.vfi-hero h1{font-size:21px!important}.vfi-filters{grid-template-columns:1fr}.vfi-body{padding:12px}.vfi-table-wrap .dataTables_wrapper .dt-buttons,.vfi-table-wrap .dataTables_wrapper .dataTables_filter{float:none;text-align:left}}
</style>
@stop

@section('content')
<section id="vfi-container">
<div id="loading"><div class="vfi-loader"><div class="vfi-spinner"></div>Memuat report...</div></div>
<div class="vfi-hero"><span class="vfi-tag">VFI · QUALITY REPORT</span><h1>Report Production Check</h1><p>{{ Auth::user()->name }} · Riwayat inspeksi dan status recheck</p></div>
<div class="vfi-card"><div class="vfi-head"><span class="vfi-dot"></span> Filter Report</div><div class="vfi-body"><div class="vfi-filters">
<div class="vfi-field"><label for="date_from">Date From</label><input type="date" class="vfi-input" id="date_from" name="date_from"></div>
<div class="vfi-field"><label for="date_to">Date To</label><input type="date" class="vfi-input" id="date_to" name="date_to"></div>
<div class="vfi-field"><label for="materialSelect">Material</label><select class="form-control select2" multiple="multiple" id="materialSelect" onchange="changeMaterial()" data-placeholder="Semua Material">@foreach($materials as $material)<option value="{{ $material->material_number }}">{{ $material->material_number }} - {{ $material->material_description }}</option>@endforeach</select><input type="hidden" id="material"></div>
<button type="button" class="vfi-search" id="btnSearch" onclick="fetchData()"><i class="fa fa-search"></i> Search</button>
</div></div></div>
<div class="vfi-card"><div class="vfi-head"><span class="vfi-dot"></span> Data Production Check <span class="vfi-note">LOT OUT ditandai merah</span></div><div class="vfi-body"><div class="vfi-table-wrap"><table class="table table-striped table-hover" id="tableKensa"><thead><tr><th>SN</th><th>Date</th><th>Material</th><th>Inspector</th><th>Qty Check</th><th>Total OK</th><th>Total NG</th><th>NG Ratio (%)</th><th>NG Name</th><th>NG Qty</th><th>Lot Status</th><th>Recheck Status</th></tr></thead><tbody id="bodyTableKensa"></tbody></table></div></div></div>
</section>
@endsection

@section('scripts')
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="{{ url("js/jquery.dataTables.min.js") }}"></script>
<script src="{{ url("js/dataTables.bootstrap4.min.js") }}"></script>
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
          var hour;
        var minute;
        var second;
        var intervalTime;
        var intervalUpdate;
        $(document).ready(function() {
            $('body').addClass('sidebar-collapse');
            $('#side_vfi').addClass('menu-open');

            $('.select2').select2({
            	allowClear:true
            });
            fetchData();
        });

        function changeMaterial() {
	        $("#material").val($("#materialSelect").val());
	    }

	    function fetchData() {
          $('#btnSearch').prop('disabled',true);
        $('#loading').addClass('vfi-active');
        var data = {
            material:$('#material').val(),
            date_from:$('#date_from').val(),
            date_to:$('#date_to').val(),
        }
        $.get('{{ url("vfi/fetch/true/report") }}',data,  function(result, status, xhr){
            if(result.status){
                $('#tableKensa').DataTable().clear();
                $('#tableKensa').DataTable().destroy();
                $("#bodyTableKensa").html('');
                var bodyTable = '';
                for (var i = 0; i < result.outgoing.length; i++) {
                    var background = '';
                    if (result.outgoing[i].lot_status == 'LOT OUT') {
                        background = '';
                    }
                    bodyTable += '<tr class="'+(result.outgoing[i].lot_status == 'LOT OUT' ? 'vfi-lot-out' : '')+'">';
                    bodyTable += '<td>'+result.outgoing[i].serial_number+'</td>';
                    bodyTable += '<td>'+getFormattedDateTime(new Date(result.outgoing[i].created))+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].material_number+'<br>'+result.outgoing[i].material_description+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].inspector+'</td>';
                    bodyTable += '<td style="text-align:right">'+result.outgoing[i].qty_check+'</td>';
                    bodyTable += '<td style="text-align:right">'+result.outgoing[i].total_ok+'</td>';
                    bodyTable += '<td style="text-align:right">'+result.outgoing[i].total_ng+'</td>';
                    bodyTable += '<td style="text-align:right">'+result.outgoing[i].ng_ratio+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].ng_name+'</td>';
                    bodyTable += '<td style="text-align:right">'+result.outgoing[i].ng_qty+'</td>';
                    bodyTable += '<td>'+result.outgoing[i].lot_status+'</td>';
                    if (result.outgoing[i].lot_status == 'LOT OUT' && result.outgoing[i].recheck_status == 'Checked') {
                        bodyTable += '<td class="vfi-checked">'+(result.outgoing[i].recheck_status || '')+'</td>';
                    }else if(result.outgoing[i].lot_status == 'LOT OUT' && result.outgoing[i].recheck_status == null){
                        var url = '{{url("index/outgoing/true/input/lot_out/")}}'+'/'+result.outgoing[i].serial_number+'/'+result.outgoing[i].check_date;
                        bodyTable += '<td><a class="vfi-recheck" href="'+url+'">Recheck</a></td>';
                    }else{
                        bodyTable += '<td>'+(result.outgoing[i].recheck_status || '')+'</td>';
                    }
                    bodyTable += '</tr>';
                }
                $('#bodyTableKensa').append(bodyTable);

                var table = $('#tableKensa').DataTable({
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
                $('#loading').removeClass('vfi-active');
            }else{
                $('#loading').removeClass('vfi-active');
                openErrorGritter('Error!',result.message);
            }
        }).fail(function(){ openErrorGritter('Error!', 'Gagal memuat report.'); }).always(function(){ $('#loading').removeClass('vfi-active'); $('#btnSearch').prop('disabled',false); });
    }

        var audio_error = new Audio('{{ url("sounds/error.mp3") }}');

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

	function onlyUnique(value, index, self) {
	  return self.indexOf(value) === index;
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
