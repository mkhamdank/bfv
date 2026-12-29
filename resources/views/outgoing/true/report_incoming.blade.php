@extends('layouts.master')
@section('styles')
    <link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
    <link href="{{ url('css/buttons.dataTables.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            background: #f0f2f7 !important
        }

        #vfi-container {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #28324b;
            padding: 0 20px 25px
        }

        #vfi-container * {
            box-sizing: border-box
        }

        .vfi-hero {
            margin: 20px 0;
            background: linear-gradient(120deg, #2d2b4e, #4a4690 65%, #605ca8);
            border-radius: 18px;
            padding: 25px 30px;
            color: white;
            box-shadow: 0 8px 25px #39327520
        }

        .vfi-tag {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 30px;
            border: 1px solid #ffffff40;
            background: #ffffff1e;
            color: #e5e2ff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px
        }

        .vfi-hero h1 {
            font-size: 25px !important;
            font-weight: 800;
            color: white !important;
            margin: 10px 0 5px
        }

        .vfi-hero p {
            font-size: 13px;
            color: #e0dcf5;
            margin: 0
        }

        .vfi-card {
            background: white;
            border: 1px solid #e9edf5;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 3px 15px #29334d0b;
            margin-bottom: 18px
        }

        .vfi-head {
            display: flex;
            align-items: center;
            gap: 9px;
            background: #fafbff;
            border-bottom: 1px solid #edf0f7;
            padding: 14px 19px;
            font-weight: 800;
            font-size: 14px
        }

        .vfi-dot {
            height: 9px;
            width: 9px;
            border-radius: 50%;
            background: #605ca8
        }

        .vfi-body {
            padding: 18px
        }

        .vfi-filters {
            display: grid;
            grid-template-columns: 1fr 1fr minmax(230px, 1.7fr) auto;
            gap: 14px;
            align-items: end
        }

        .vfi-field label {
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 7px;
            display: block
        }

        .vfi-input {
            width: 100%;
            height: 43px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            background: #fafbff;
            padding: 8px 12px;
            color: #253047;
            font-size: 13px
        }

        .vfi-input:focus {
            outline: none;
            border-color: #605ca8;
            box-shadow: 0 0 0 3px #605ca81c
        }

        .vfi-search {
            border: 0;
            background: #605ca8;
            color: white;
            border-radius: 10px;
            padding: 0 24px;
            height: 43px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer
        }

        .vfi-search:hover {
            background: #4a4690
        }

        .vfi-search:disabled {
            opacity: .6
        }

        .select2-container {
            width: 100% !important
        }

        .select2-container--default .select2-selection--multiple {
            min-height: 43px !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important;
            background: #fafbff !important;
            padding: 3px 5px !important
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background: #ede9fe !important;
            color: #4a4690 !important;
            border: 1px solid #ddd6fe !important;
            border-radius: 6px !important
        }

        .vfi-table-wrap {
            overflow-x: auto;
            width: 100%
        }

        #tableReport {
            width: 100% !important;
            font-size: 12px !important;
            border-collapse: collapse !important
        }

        #tableReport thead th {
            background: #efedfa !important;
            color: #403b7d !important;
            border-bottom: 2px solid #ddd7f2 !important;
            padding: 12px 10px !important;
            white-space: nowrap;
            text-align: left
        }

        #tableReport tbody td {
            padding: 10px !important;
            color: #334155;
            vertical-align: middle;
            border-bottom: 1px solid #e9edf5;
            white-space: normal
        }

        #tableReport tbody tr:hover {
            background: #f7f5ff !important
        }

        #tableReport tbody tr.vfi-lot-out {
            background: #fff1f2 !important
        }

        #tableReport tbody tr.vfi-lot-out:hover {
            background: #ffe4e6 !important
        }

        #tableReport .vfi-checked {
            color: #15803d;
            font-weight: 800
        }

        #tableReport .vfi-recheck {
            background: #605ca8;
            color: white;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            display: inline-block;
            text-decoration: none
        }

        #tableReport .vfi-recheck:hover {
            background: #4a4690
        }

        .vfi-table-wrap .dataTables_wrapper .dt-buttons {
            float: left;
            margin-bottom: 12px
        }

        .vfi-table-wrap .dataTables_wrapper .dataTables_filter {
            float: right;
            margin-bottom: 12px
        }

        .vfi-table-wrap .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dce2ed;
            border-radius: 8px;
            padding: 7px 10px;
            background: #fafbff
        }

        .vfi-table-wrap .dt-buttons .btn {
            border-radius: 8px !important;
            margin: 2px !important;
            font-weight: 700;
            font-size: 12px;
            padding: 7px 12px
        }

        .vfi-table-wrap .dataTables_info,
        .vfi-table-wrap .dataTables_length,
        .vfi-table-wrap .dataTables_paginate {
            font-size: 12px;
            color: #64748b;
            padding-top: 12px
        }

        .vfi-table-wrap .pagination .active a {
            background: #605ca8 !important;
            border-color: #605ca8 !important
        }

        .vfi-note {
            font-size: 11px;
            color: #94a3b8;
            margin-left: auto
        }

        #loading {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 30001;
            background: #1e1f3a66;
            backdrop-filter: blur(3px);
            align-items: center;
            justify-content: center
        }

        #loading.vfi-active {
            display: flex
        }

        .vfi-loader {
            background: white;
            border-radius: 16px;
            padding: 25px 38px;
            box-shadow: 0 15px 40px #0002;
            text-align: center;
            color: #4a4690;
            font-weight: 800
        }

        .vfi-spinner {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 3px solid #e2def7;
            border-top-color: #605ca8;
            margin: 0 auto 12px;
            animation: vfi-spin .8s linear infinite
        }

        @keyframes vfi-spin {
            to {
                transform: rotate(360deg)
            }
        }

        @media(max-width:900px) {
            .vfi-filters {
                grid-template-columns: 1fr 1fr
            }

            .vfi-search {
                width: 100%
            }
        }

        @media(max-width:560px) {
            #vfi-container {
                padding: 0 10px 20px
            }

            .vfi-hero {
                padding: 20px
            }

            .vfi-hero h1 {
                font-size: 21px !important
            }

            .vfi-filters {
                grid-template-columns: 1fr
            }

            .vfi-body {
                padding: 12px
            }

            .vfi-table-wrap .dataTables_wrapper .dt-buttons,
            .vfi-table-wrap .dataTables_wrapper .dataTables_filter {
                float: none;
                text-align: left
            }
        }

        /* Incoming report: extra columns and defect badges */
        #vfi-container #tableReport .label {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.4;
            background: #fee2e2;
            color: #be123c
        }

        #vfi-container #tableReport tbody td:nth-child(3) {
            min-width: 180px
        }

        #vfi-container #tableReport tbody td:nth-child(6) {
            min-width: 160px
        }

        #vfi-container #tableReport tbody td:nth-child(14) {
            min-width: 130px
        }

        #vfi-container .datepicker {
            z-index: 30010 !important
        }

        #vfi-container .datepicker table thead th {
            background: #fff !important;
            color: #475569 !important
        }

        /* Keep the DataTables page-length popup outside clipped scrolling areas. */
        #vfi-container .vfi-table-card {
            overflow: visible !important
        }

        #vfi-container .vfi-table-card .vfi-table-wrap {
            overflow: visible !important
        }

        #vfi-container .vfi-table-card .dataTables_wrapper {
            overflow: visible !important
        }

        #vfi-container .vfi-table-card .dt-buttons {
            position: relative;
            z-index: 20
        }

        #vfi-container .vfi-table-card .dt-button-collection {
            z-index: 30010 !important;
            position: absolute !important;
            box-shadow: 0 12px 28px rgba(35, 33, 77, .2);
            border-radius: 9px
        }

        #vfi-container .vfi-table-card .dataTables_scroll {
            width: 100%;
            clear: both
        }

        #vfi-container .vfi-table-card .dataTables_scrollBody {
            overflow-x: auto !important;
            overflow-y: auto !important
        }

        #vfi-container .vfi-table-card .dataTables_scrollHead {
            overflow: hidden !important
        }
    </style>
@stop
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <section id="vfi-container">
        <div id="loading">
            <div class="vfi-loader">
                <div class="vfi-spinner"></div>Memuat incoming report...
            </div>
        </div>
        <div class="vfi-hero"><span class="vfi-tag">VFI · INCOMING QUALITY</span>
            <h1>{{ $title }}</h1>
            <p>{{ $title_jp }} · Incoming Inspection Report</p>
        </div>
        <div class="vfi-card">
            <div class="vfi-head"><span class="vfi-dot"></span> Filter Report</div>
            <div class="vfi-body">
                <div class="vfi-filters">
                    <div class="vfi-field"><label for="date_from">Date From</label><input type="date" class="vfi-input"
                            id="date_from" name="date_from"></div>
                    <div class="vfi-field"><label for="date_to">Date To</label><input type="date" class="vfi-input"
                            id="date_to" name="date_to"></div>
                    <div class="vfi-field"><label for="materialSelect">Material</label><select class="form-control select2"
                            multiple="multiple" id="materialSelect" onchange="changeMaterial()"
                            data-placeholder="Semua Material">
                            @foreach ($materials as $material)
                                <option value="{{ $material->material_number }}">{{ $material->material_number }} -
                                    {{ $material->material_description }}</option>
                            @endforeach
                        </select><input type="hidden" id="material"></div>
                    <button type="button" class="vfi-search" id="btnSearch" onclick="fetchData()"><i
                            class="fa fa-search"></i> Search</button>
                </div>
            </div>
        </div>
        <div class="vfi-card vfi-table-card">
            <div class="vfi-head"><span class="vfi-dot"></span> Data Incoming Inspection <span class="vfi-note">Detail hasil
                    pemeriksaan</span></div>
            <div class="vfi-body">
                <div class="vfi-table-wrap">
                    <table class="table table-striped table-hover" id="tableReport">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Inspection Level</th>
                                <th>Lot Number</th>
                                <th>Material</th>
                                <th>Desc</th>
                                <th>HPL</th>
                                <th>Qty Rec</th>
                                <th>Qty Check</th>
                                <th>Defect</th>
                                <th>Repair</th>
                                <th>Return</th>
                                <th>Scrap</th>
                                <th>Note</th>
                                <th>NG Ratio</th>
                                <th>Lot Status</th>
                            </tr>
                        </thead>
                        <tbody id="bodyTableReport"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@stop
@section('scripts')
    <script src="{{ url('js/jquery.gritter.min.js') }}"></script>
    <script src="{{ url('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ url('js/buttons.flash.min.js') }}"></script>
    <script src="{{ url('js/jszip.min.js') }}"></script>
    <script src="{{ url('js/vfs_fonts.js') }}"></script>
    <script src="{{ url('js/buttons.html5.min.js') }}"></script>
    <script src="{{ url('js/buttons.print.min.js') }}"></script>

    <script type="text/javascript">
        jQuery(document).ready(function() {
            $('body').addClass('sidebar-collapse');
            $('#side_vfi').addClass('menu-open');
            $('.select2').select2();
            fetchData();
        });

        var audio_error = new Audio('{{ url('sounds/error.mp3') }}');

        function changeMaterial() {
            $("#material").val($("#materialSelect").val());
        }

        function changeInspectionLevel() {
            $("#inspection_level").val($("#inspectionLevelSelect").val());
        }

        function fetchData() {
            $('#loading').addClass('vfi-active');
            $('#btnSearch').prop('disabled', true);
            var data = {
                vendor: '{{ $vendor_name }}',
                material: $('#material').val(),
                date_from: $('#date_from').val(),
                date_to: $('#date_to').val(),

            }
            $.ajax({
                url: '{{ url('fetch/incoming/true/report') }}',
                type: 'GET',
                data: data,
                timeout: 30000
            }).done(function(result, status, xhr) {
                if (result.status) {
                    if ($.fn.DataTable.isDataTable('#tableReport')) {
                        $('#tableReport').DataTable().clear();
                        $('#tableReport').DataTable().destroy();
                    }
                    $("#bodyTableReport").html('');
                    var tableData = '';
                    var index = 0;
                    $.each(result.incoming, function(key, value) {

                        var jumlah = 0;

                        if (value.ng_name != null) {
                            var ng_name = (value.ng_name || '').split('_');
                            var ng_qty = (value.ng_qty || '').split('_');
                            var status_ng = (value.status_ng || '').split('_');
                            if (value.note_ng != null) {
                                var note_ng = value.note_ng.split('_');
                            } else {
                                var note_ng = [];
                            }
                            jumlah = ng_name.length;
                        } else {
                            jumlah = 1;
                        }


                        for (var i = 0; i < jumlah; i++) {
                            tableData += '<tr>';
                            tableData += '<td>' + value.created + '</td>';
                            tableData += '<td>' + value.invoice + '</td>';
                            tableData += '<td>' + value.inspection_level + '</td>';
                            tableData += '<td>' + value.lot_number + '</td>';
                            tableData += '<td>' + value.material_number + '</td>';
                            tableData += '<td>' + value.material_description + '</td>';
                            tableData += '<td>' + value.hpl + '</td>';
                            tableData += '<td>' + value.qty_rec + '</td>';
                            tableData += '<td>' + value.qty_check + '</td>';
                            if (value.ng_name != null) {
                                tableData += '<td>';
                                tableData += '<span class="label label-danger">' + ng_name[i] +
                                    '</span><br>';
                                tableData += '</td>';
                                if (status_ng[i] == 'Repair') {
                                    tableData += '<td>';
                                    tableData += '<span class="label label-danger">' + ng_qty[i] +
                                        '</span><br>';
                                    tableData += '</td>';
                                    tableData += '<td>';
                                    tableData += '</td>';
                                    tableData += '<td>';
                                    tableData += '</td>';
                                } else if (status_ng[i] == 'Return') {
                                    tableData += '<td>';
                                    tableData += '</td>';
                                    tableData += '<td>';
                                    tableData += '<span class="label label-danger">' + ng_qty[i] +
                                        '</span><br>';
                                    tableData += '</td>';
                                    tableData += '<td>';
                                    tableData += '</td>';
                                } else if (status_ng[i] == 'Scrap') {
                                    tableData += '<td>';
                                    tableData += '</td>';
                                    tableData += '<td>';
                                    tableData += '</td>';
                                    tableData += '<td>';
                                    tableData += '<span class="label label-danger">' + ng_qty[i] +
                                        '</span><br>';
                                    tableData += '</td>';
                                } else {
                                    tableData += '<td></td><td></td><td></td>';
                                }
                                if (note_ng.length > i && note_ng[i]) {
                                    tableData += '<td>';
                                    tableData += '<span class="label label-danger">' + note_ng[i] +
                                        '</span><br>';
                                    tableData += '</td>';
                                } else {
                                    tableData += '<td>';
                                    tableData += '</td>';
                                }
                            } else {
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
                            tableData += '<td style="vertical-align:middle; text-align:right;">' + (
                                isFinite(parseFloat(value.ng_ratio)) ? parseFloat(value.ng_ratio)
                                .toFixed(2) : '0.00') + '</td>';
                            tableData += '<td style="vertical-align:middle">' + value.status_lot + '</td>';
                            tableData += '</tr>';
                        }
                        index++;
                    });
                    $('#bodyTableReport').append(tableData);

                    var table = $('#tableReport').DataTable({
                        'dom': '<"pull-left"B><"pull-right"f>rt<"row"<"col-sm-3"l><"col-sm-3"i><"col-sm-6"p>>',
                        'responsive': false,
                        'scrollX': true,
                        'lengthMenu': [
                            [10, 25, 50, -1],
                            ['10 rows', '25 rows', '50 rows', 'Show all']
                        ],
                        'buttons': {
                            buttons: [{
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
                        'searching': true,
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
                } else {
                    openErrorGritter('Error!', 'Failed Get Data');
                }
            }).fail(function(xhr, status) {
                if (status === 'timeout') openErrorGritter('Timeout',
                    'Request melebihi 30 detik. Silakan Search kembali.');
                else if (status !== 'abort') openErrorGritter('Error!', 'Gagal memuat Incoming Report.');
            }).always(function() {
                $('#loading').removeClass('vfi-active');
                $('#btnSearch').prop('disabled', false);
            });
        }

        function openSuccessGritter(title, message) {
            jQuery.gritter.add({
                title: title,
                text: message,
                class_name: 'growl-success',
                image: '{{ url('images/image-screen.png') }}',
                sticky: false,
                time: '3000'
            });
        }

        function openErrorGritter(title, message) {
            jQuery.gritter.add({
                title: title,
                text: message,
                class_name: 'growl-danger',
                image: '{{ url('images/image-stop.png') }}',
                sticky: false,
                time: '3000'
            });
        }
    </script>
@endsection
