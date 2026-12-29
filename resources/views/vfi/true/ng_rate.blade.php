@extends('layouts.master')

@section('title', 'VFI')

@section('styles')
<link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
<link href="{{ url('css/buttons.dataTables.min.css') }}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
body{background:#f0f2f7!important}#vfi-container{font-family:'Plus Jakarta Sans',sans-serif;color:#253047;padding:0 20px 24px}#vfi-container *{box-sizing:border-box}#loading{display:none;position:fixed;inset:0;background:rgba(30,31,58,.38);z-index:30001;align-items:center;justify-content:center;backdrop-filter:blur(3px)}#loading.active{display:flex}.vfi-loader{background:white;border-radius:16px;padding:25px 38px;box-shadow:0 15px 50px #1c194a33;text-align:center;font-weight:700;color:#4a4690}.vfi-spinner{width:35px;height:35px;border:3px solid #e4e1f6;border-top-color:#605ca8;border-radius:50%;animation:vfiSpin .8s linear infinite;margin:0 auto 12px}@keyframes vfiSpin{to{transform:rotate(360deg)}}
.vfi-hero{background:linear-gradient(120deg,#2d2b4e,#4a4690 65%,#605ca8);border-radius:18px;padding:24px 30px;color:#fff;margin:20px 0;box-shadow:0 9px 24px #34307822}.vfi-tag{display:inline-block;background:#ffffff24;border:1px solid #ffffff35;border-radius:20px;padding:5px 12px;color:#e3dfff;font-size:11px;font-weight:800;letter-spacing:1px}.vfi-hero h1{color:#fff!important;font-size:25px;font-weight:800;margin:10px 0 5px}.vfi-hero p{color:#e0dcf5;margin:0;font-size:13px}.vfi-card{background:#fff;border:1px solid #e9edf5;border-radius:16px;box-shadow:0 3px 14px #28324b0b;margin-bottom:18px;overflow:hidden}.vfi-card-head{display:flex;align-items:center;gap:9px;background:#fafbff;border-bottom:1px solid #edf0f7;padding:14px 19px;color:#28324b;font-weight:800;font-size:14px}.vfi-dot{height:9px;width:9px;border-radius:50%;background:#605ca8;flex-shrink:0}.vfi-card-body{padding:18px}.vfi-filters{display:grid;grid-template-columns:1fr 1fr minmax(220px,1.6fr) auto;gap:14px;align-items:end}.vfi-field label{display:block;font-size:11px;letter-spacing:.5px;text-transform:uppercase;color:#64748b;font-weight:800;margin-bottom:7px}.vfi-input{width:100%;min-height:43px;border:1.5px solid #e2e8f0;border-radius:10px;background:#fafbff;padding:8px 12px;color:#27344a;font-size:13px;outline:none}.vfi-input:focus{border-color:#605ca8;box-shadow:0 0 0 3px #605ca81c}.vfi-search{height:43px;border:0;border-radius:10px;background:#605ca8;color:#fff;padding:0 23px;font-size:13px;font-weight:800;cursor:pointer}.vfi-search:hover{background:#4a4690}.vfi-search:disabled{opacity:.55}.vfi-chart{height:clamp(380px,62vh,660px);width:100%}.vfi-charts{display:grid;grid-template-columns:7fr 5fr;gap:18px}.vfi-hint{font-size:11px;color:#8490a4;font-weight:600;margin-left:auto}.select2-container{width:100%!important}.select2-container--default .select2-selection--multiple{min-height:43px!important;border:1.5px solid #e2e8f0!important;border-radius:10px!important;background:#fafbff!important;padding:3px 5px!important}.select2-container--default .select2-selection--multiple .select2-selection__choice{background:#ede9fe!important;border:1px solid #ddd6fe!important;color:#4a4690!important;border-radius:7px!important;font-size:12px!important}.select2-dropdown{border:1px solid #e2e8f0!important;box-shadow:0 10px 25px #20254b1c!important}.vfi-modal .modal-dialog{width:calc(100% - 40px);max-width:1200px;margin:30px auto}.vfi-modal .modal-content{border:0;border-radius:17px;overflow:hidden;box-shadow:0 24px 65px #1d204344}.vfi-modal .modal-header{background:linear-gradient(120deg,#2d2b4e,#605ca8);color:#fff;padding:17px 22px;border:0}.vfi-modal .modal-title{font-weight:800;font-size:18px;color:white;margin:0}.vfi-modal .close{color:white;opacity:.9;font-size:26px}.vfi-modal .modal-body{padding:20px;overflow-x:auto}.vfi-modal .modal-footer{border-top:1px solid #edf0f5;padding:12px 20px}.vfi-modal .vfi-close{background:#fee2e2;color:#b91c1c;border:0;border-radius:9px;padding:10px 20px;font-weight:800}.vfi-modal table{width:100%!important;font-size:12px!important}.vfi-modal table thead th{background:#f0eefb!important;color:#403b7d!important;border-bottom:2px solid #dcd8f3!important;padding:11px 9px!important;white-space:nowrap}.vfi-modal table tbody td{padding:9px!important;border-bottom:1px solid #eef0f5;color:#334155;vertical-align:middle}.vfi-modal .dt-buttons .btn{margin:2px;border-radius:7px!important}.vfi-modal .dataTables_filter input{border:1px solid #dce2ed;border-radius:8px;padding:6px}.vfi-total{background:#f3f0ff;border-radius:10px;margin-top:15px}.vfi-total td{padding:10px!important;font-weight:800!important;color:#4a4690!important}.vfi-empty{padding:30px;text-align:center;color:#64748b}.vfi-updated{font-size:11px;color:#8490a4;text-align:right;padding-top:8px}
@media(max-width:900px){.vfi-charts{grid-template-columns:1fr}.vfi-filters{grid-template-columns:1fr 1fr}.vfi-search{width:100%}}@media(max-width:540px){#vfi-container{padding:0 10px 20px}.vfi-hero{padding:19px}.vfi-hero h1{font-size:21px}.vfi-card-body{padding:12px}.vfi-filters{grid-template-columns:1fr}.vfi-chart{height:420px}.vfi-modal .modal-dialog{width:calc(100% - 16px);margin:8px auto}}

/* NG Rate modal: consistent with Pareto, compact summary cards */
#vfi-container .vfi-modal .modal-body{background:#fff}
#vfi-container .vfi-modal .table-responsive{border:1px solid #e9edf5;border-radius:11px;overflow-x:auto;margin-bottom:12px}
#vfi-container .vfi-modal .dataTables_wrapper{font-family:'Plus Jakarta Sans',sans-serif}
#vfi-container .vfi-modal .dataTables_wrapper .dt-buttons{margin-bottom:12px}
#vfi-container .vfi-modal .dataTables_wrapper .dataTables_filter{margin-bottom:12px}
#vfi-container .vfi-modal .dataTables_wrapper .dataTables_paginate{margin-top:8px}
#vfi-container .vfi-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:16px 0 2px}
#vfi-container .vfi-summary-item{border-radius:12px;padding:15px 18px;display:flex;justify-content:space-between;align-items:center;gap:12px;border:1px solid}
#vfi-container .vfi-summary-item span{font-size:11px;font-weight:800;letter-spacing:.4px;white-space:nowrap}
#vfi-container .vfi-summary-item strong{font-size:23px;font-weight:800;white-space:nowrap}
#vfi-container .vfi-summary-red{background:#fff1f2;border-color:#fecdd3;color:#be123c}
#vfi-container .vfi-summary-purple{background:#f4f1ff;border-color:#ddd6fe;color:#5b4ba0}
#vfi-container .vfi-summary-amber{background:#fffbeb;border-color:#fde68a;color:#b45309}
@media(max-width:650px){#vfi-container .vfi-summary{grid-template-columns:1fr}#vfi-container .vfi-summary-item{padding:11px 14px}}

#vfi-container .vfi-modal .modal-header{display:flex!important;align-items:center!important;justify-content:space-between!important;flex-direction:row-reverse!important}
#vfi-container .vfi-modal .modal-header .close{float:none!important;position:relative!important;top:auto!important;right:auto!important;margin:0!important;padding:0 4px!important;opacity:1!important;color:#fff!important;text-shadow:none!important;cursor:pointer!important;z-index:2}
#vfi-container .vfi-modal .modal-header .modal-title{margin:0!important;flex:1!important;text-align:left!important}
#vfi-container .vfi-modal .vfi-modal-close{cursor:pointer!important}
</style>
@stop

@section('content')
<section id="vfi-container"><div id="loading"><div class="vfi-loader"><div class="vfi-spinner"></div>Memuat data...</div></div>
<div class="vfi-hero"><span class="vfi-tag">VFI · QUALITY ANALYTICS</span><h1>Defect Rate Vendor</h1><p>{{ Auth::user()->name }} · Monitoring hasil inspeksi produksi</p></div>
<div class="vfi-card"><div class="vfi-card-head"><span class="vfi-dot"></span> Filter Data</div><div class="vfi-card-body"><div class="vfi-filters"><div class="vfi-field"><label for="date_from">Tanggal Awal</label><input type="date" class="vfi-input" id="date_from"></div><div class="vfi-field"><label for="date_to">Tanggal Akhir</label><input type="date" class="vfi-input" id="date_to"></div><div class="vfi-field"><label for="materialSelect">Material</label><select class="form-control select2" multiple="multiple" id="materialSelect" onchange="changeMaterial()" data-placeholder="Semua Material">@foreach($materials as $material)<option value="{{ $material->material_number }}">{{ $material->material_number }} - {{ $material->material_description }}</option>@endforeach</select><input type="hidden" id="material"></div><button type="button" class="vfi-search" id="btnSearch" onclick="fetchData()"><i class="fa fa-search"></i> Search</button></div></div></div>
<div class="vfi-card"><div class="vfi-card-head"><span class="vfi-dot"></span> Production NG Rate <span class="vfi-hint">Klik grafik untuk detail harian</span></div><div class="vfi-card-body"><div id="container" class="vfi-chart"></div><div class="vfi-updated" id="last_update"></div></div></div>
<div class="modal fade vfi-modal" id="modalDetail" tabindex="-1" role="dialog" aria-labelledby="modalDetailTitle"><div class="modal-dialog" role="document"><div class="modal-content"><div class="modal-header"><button type="button" class="close vfi-modal-close" type="button" aria-label="Close"><span aria-hidden="true">&times;</span></button><h4 class="modal-title" id="modalDetailTitle">Detail Inspeksi</h4></div><div class="modal-body"><h4 id="judul_detail" style="font-weight:800;color:#403b7d;margin:0 0 15px"></h4><div class="table-responsive"><table id="tableDetail" class="table table-striped table-hover"><thead><tr><th>Serial Number</th><th>Material</th><th>Prod. Result</th><th>Qty OK</th><th>NG Name</th><th>Qty NG</th><th>Inspector</th></tr></thead><tbody id="bodyTableDetail"></tbody></table></div><div class="vfi-summary" id="tableDetailTotal" aria-live="polite"></div></div><div class="modal-footer"><button type="button" class="vfi-close vfi-modal-close"><i class="fa fa-times"></i> Close</button></div></div></div></div>
</section>
@endsection

@section('scripts')
<script src="{{ url("js/jquery.gritter.min.js") }}"></script>
<script src="{{ url("js/highcharts/highcharts.js") }}"></script>
<script src="{{ url("js/highcharts/modules/accessibility.js") }}"></script>
<script src="{{ url("js/jquery.dataTables.min.js") }}"></script>
<script src="{{ url("js/dataTables.bootstrap4.min.js") }}"></script>

<script src="{{ url("js/dataTables.buttons.min.js")}}"></script>
<script src="{{ url("js/buttons.flash.min.js")}}"></script>
<script src="{{ url("js/jszip.min.js")}}"></script>
<script src="{{ url("js/vfs_fonts.js")}}"></script>
<script src="{{ url("js/buttons.html5.min.js")}}"></script>
<script src="{{ url("js/buttons.print.min.js")}}"></script>
    <script>
        
    // Explicit modal close handler for layouts with mixed Bootstrap versions.
    $(document).off('click.vfiModalClose', '#modalDetail .vfi-modal-close')
      .on('click.vfiModalClose', '#modalDetail .vfi-modal-close', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var modalEl = document.getElementById('modalDetail');
        if (window.bootstrap && window.bootstrap.Modal &&
            typeof window.bootstrap.Modal.getInstance === 'function') {
          var modalInstance = window.bootstrap.Modal.getInstance(modalEl);
          if (modalInstance && typeof modalInstance.hide === 'function') {
            modalInstance.hide();
            return;
          }
        }
        if (typeof $.fn.modal === 'function') {
          $('#modalDetail').modal('hide');
          return;
        }
        $('#modalDetail').removeClass('show in').hide().attr('aria-hidden', 'true');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('padding-right', '');
      });

$.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
          if (typeof Highcharts === 'undefined') {
              console.error('Highcharts belum tersedia. Periksa file public/js/highcharts/highcharts.js');
              $('#container').html('<div class="vfi-empty">Highcharts tidak tersedia. Periksa instalasi JavaScript lokal.</div>');
          } else { Highcharts.setOptions({chart:{style:{fontFamily:'Plus Jakarta Sans, sans-serif'},backgroundColor:'#ffffff'},title:{style:{color:'#28324b',fontWeight:'700',fontSize:'16px'}},subtitle:{style:{color:'#64748b'}},xAxis:{labels:{style:{color:'#64748b',fontSize:'11px'}},lineColor:'#e2e8f0'},yAxis:{gridLineColor:'#eef1f6',labels:{style:{color:'#64748b'}}},legend:{itemStyle:{color:'#475569',fontWeight:'600'}},tooltip:{backgroundColor:'#fff',style:{color:'#27344a'}},credits:{enabled:false}}); }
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
			setInterval(fetchData,150000);
        });

        function changeMaterial() {
		$("#material").val($("#materialSelect").val());
	}

	function fetchData() {
          if (typeof Highcharts === 'undefined') {
              openErrorGritter('Highcharts tidak tersedia', 'Pasang file Highcharts lokal di public/js/highcharts/');
              return;
          }
		var data = {
			date_from:$('#date_from').val(),
			date_to:$('#date_to').val(),
			material:$('#material').val(),
		}
		$.get('{{ url("vfi/fetch/ng_rate/true") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					var categories = [];
					var checkes = [];
					var ng = [];
					var persen = [];

					$.each(result.outgoing, function(key,value){
						categories.push(value.check_date);
						checkes.push(parseInt(value.qty_check));
						ng.push(parseInt(value.qty_ng));
						persen.push(parseFloat(value.ng_ratio));
					});

					Highcharts.chart('container', {
					    chart: {
					        zoomType: 'xy',
					        backgroundColor:'#ffffff'
					    },
					    title: {
					        text: 'Production NG Rate {{Auth::user()->name}}',
					        style:{
					        	color:'#475569'
					        }
					    },
					    subtitle: {
					        text: result.firstDateTitle+' - '+result.lastDateTitle,
					        style:{
					        	color:'#475569'
					        }

					    },
					    xAxis: {
					        categories: categories,
					        crosshair: true,
					        style:{
					        	color:'#475569'
					        },
					        labels:{
					        	style:{
						        	color:'#475569'
						        }
					        }
					    },
					    yAxis: [{ 
					        labels: {
					            format: '{value}',
					            style: {
					                color: '#000'
					            }
					        },
					        title: {
					            text: 'Qty',
					            style: {
					                color: '#000'
					            }
					        }
					    }, { 
					        title: {
					            text: 'NG Rate',
					            style: {
					                color: '#000'
					            }
					        },
					        labels: {
					            format: '{value}%',
					            style: {
					                color: '#000'
					            }
					        },
					        opposite: true
					    }],
					    tooltip: {
					        shared: true
					    },
					    legend: {
			              layout: 'horizontal',
			              backgroundColor:
			              Highcharts.defaultOptions.legend.backgroundColor || '#eee',
			              color:'#475569',
			              itemStyle: {
			                fontSize:'12px',
			                color:'#475569'
			              },
			              reversed : true
			            },
					    credits: {
						     enabled: false
						},
					    plotOptions: {
							series:{
								cursor: 'pointer',
				                point: {
				                  events: {
				                    click: function () {
				                    	showModalDetail(this.category);
				                    }
				                  }
				                },
								dataLabels: {
									enabled: true,
									format: '{point.y}',
									style:{
										fontSize: '13px'
									}
								},
								animation: false,
								pointPadding: 0.08,
								groupPadding: 0.12,
								cursor: 'pointer',
							},
							spline:{
								cursor: 'pointer',
				                point: {
				                  events: {
				                    click: function () {
				                    	showModalDetail(this.category);
				                    }
				                  }
				                },
								dataLabels: {
									enabled: true,
									format: '{point.y}%',
									style:{
										fontSize: '13px'
									}
								},
								animation: false,
								pointPadding: 0.08,
								groupPadding: 0.12,
								cursor: 'pointer',
								borderColor: 'black',
							},
						},
					    series: [
					    {
					        name: 'NG',
					        type: 'column',
					        data: ng,
					        color: '#802626'

					    },{
					        name: 'Total Check',
					        type: 'column',
					        data: checkes,
					        color: '#268044'

					    }, {
					        name: 'NG Rate',
					        type: 'spline',
					        data: persen,
					        color: '#ed151d',
					        yAxis: 1,
					        tooltip: {
					            valueSuffix: '%'
					        }
					    }]
					});
				}
			}
		})
	}

	function showModalDetail(categories) {
		$('#loading').addClass('active');
		$('#judul_detail').html("");
		var data = {
			date_from:$('#date_from').val(),
			date_to:$('#date_to').val(),
			material:$('#material').val(),
			categories:categories
		}

		$.get('{{ url("vfi/fetch/ng_rate/detail/true") }}',data, function(result, status, xhr) {
			if(xhr.status == 200){
				if(result.status){
					$('#judul_detail').html("Detail NG Rate Production Check on "+categories);
					if ($.fn.DataTable.isDataTable('#tableDetail')) { $('#tableDetail').DataTable().clear();
                	$('#tableDetail').DataTable().destroy(); }
					$('#bodyTableDetail').html("");
					$('#tableDetailTotal').html("");
					var bodyDetail = "";
					var bodyDetailTotal = "";
					var total_ng = 0;
					var total_check= 0;

					var serial_number = [];
					var serial_total_check = [];

					$.each(result.outgoing, function(key,value){
						bodyDetail += '<tr>';
						bodyDetail += '<td style="padding:2px">'+value.serial_number+'</td>';
						bodyDetail += '<td style="padding:2px">'+value.material_number+' - '+value.material_description+'</td>';
						bodyDetail += '<td style="padding:2px">'+value.qty_check+'</td>';
						bodyDetail += '<td style="padding:2px">'+value.total_ok+'</td>';
						bodyDetail += '<td style="padding:2px">'+value.ng_name+'</td>';
						bodyDetail += '<td style="padding:2px">'+value.ng_qty+'</td>';
						bodyDetail += '<td style="padding:2px">'+value.inspector+'</td>';
						bodyDetail += '</tr>';

						total_ng = total_ng + parseInt(value.ng_qty);
						total_check = total_check + parseInt(value.qty_check);

						serial_number.push(value.serial_number);
						serial_total_check.push({serial_number:value.serial_number,qty_check:value.qty_check});
					});

					var serial_number_new = serial_number.filter(onlyUnique);

					total_check = 0;
					for(var i = 0; i < serial_number_new.length;i++){
						for(var j = 0; j < serial_total_check.length;j++){
							if (serial_number_new[i] == serial_total_check[j].serial_number) {
								total_check = total_check + parseInt(serial_total_check[j].qty_check);
								break;
							}
						}
					}

                    var ratio = total_check > 0 ? ((total_ng / total_check) * 100).toFixed(2) : '0.00';
                    bodyDetailTotal = '<div class="vfi-summary-item vfi-summary-red"><span><i class="fa fa-exclamation-circle"></i> TOTAL NG</span><strong>'+total_ng+'</strong></div>' +
                        '<div class="vfi-summary-item vfi-summary-purple"><span><i class="fa fa-check-circle"></i> TOTAL CHECK</span><strong>'+total_check+'</strong></div>' +
                        '<div class="vfi-summary-item vfi-summary-amber"><span><i class="fa fa-percent"></i> NG RATE</span><strong>'+ratio+' %</strong></div>';
					$('#bodyTableDetail').append(bodyDetail);
					$('#tableDetailTotal').append(bodyDetailTotal);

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
					$('#modalDetail').modal('show');
					$('#loading').removeClass('active');
				}
			}
		});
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

    </script>
@endsection
