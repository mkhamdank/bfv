@extends('layouts.master')
@section('title', 'VFI - Pareto Defect')
@section('styles')
<link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
<link href="{{ url('css/buttons.dataTables.min.css') }}" rel="stylesheet">
<style>
body{background:#f0f2f7!important}#vfi-container{font-family:'Plus Jakarta Sans',Arial,sans-serif;padding:0 18px 24px;color:#27344a}.vfi-hero{background:linear-gradient(120deg,#2d2b4e,#605ca8);color:#fff;border-radius:17px;padding:23px 28px;margin:18px 0}.vfi-hero h2{font-size:24px;font-weight:800;color:white;margin:7px 0}.vfi-hero small{color:#e0dcf5}.vfi-card{background:white;border:1px solid #e9edf5;border-radius:15px;overflow:hidden;margin-bottom:18px;box-shadow:0 3px 14px #28324b0c}.vfi-card-head{padding:14px 18px;background:#fafbff;border-bottom:1px solid #edf0f7;font-size:14px;font-weight:800}.vfi-dot{display:inline-block;background:#605ca8;border-radius:50%;width:9px;height:9px;margin-right:8px}.vfi-body{padding:17px}.vfi-filters{display:grid;grid-template-columns:1fr 1fr minmax(220px,1.5fr) auto;gap:12px;align-items:end}.vfi-field label{font-size:11px;font-weight:800;letter-spacing:.5px;color:#64748b;text-transform:uppercase;display:block;margin-bottom:6px}.vfi-input{width:100%;height:43px;border:1.5px solid #e2e8f0;border-radius:9px;background:#fafbff;padding:8px 12px;font-size:13px;color:#28324b;cursor:pointer}.vfi-input:focus{outline:0;border-color:#605ca8;box-shadow:0 0 0 3px #605ca81c}.vfi-search{height:43px;border:0;border-radius:9px;background:#605ca8;color:white;padding:0 22px;font-weight:800;cursor:pointer}.vfi-search:disabled{opacity:.6}.vfi-charts{display:grid;grid-template-columns:7fr 5fr;gap:17px}.vfi-chart{height:clamp(390px,63vh,680px);width:100%}.select2-container{width:100%!important}.select2-container--default .select2-selection--multiple{min-height:43px!important;background:#fafbff!important;border:1.5px solid #e2e8f0!important;border-radius:9px!important}.select2-container--default .select2-selection--multiple .select2-selection__choice{background:#ede9fe!important;color:#4a4690!important;border:1px solid #ddd6fe!important}.datepicker{z-index:31000!important}.datepicker table thead tr th{background:#fff!important;color:#344054!important}.datepicker table tr td span.active,.datepicker table tr td.active,.datepicker table tr td.active:hover{background:#605ca8!important;color:white!important}#loading{display:none;position:fixed;inset:0;background:#1e1f3a66;z-index:30001;align-items:center;justify-content:center}#loading.active{display:flex}.vfi-loader{background:white;padding:25px 38px;border-radius:14px;color:#4a4690;font-weight:800}.vfi-modal .modal-dialog{width:calc(100% - 30px);max-width:1200px;margin:25px auto}.vfi-modal .modal-content{border:0;border-radius:15px;overflow:hidden}.vfi-modal .modal-header{background:linear-gradient(120deg,#2d2b4e,#605ca8);color:white;display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;padding:15px 20px}.vfi-modal .modal-title{color:white;font-size:17px;font-weight:800;flex:1}.vfi-modal .modal-header .close{float:none!important;color:white!important;opacity:1!important;text-shadow:none!important;margin:0!important}.vfi-modal .modal-body{padding:20px;overflow-x:auto}.vfi-modal .modal-footer{padding:12px 20px}.vfi-modal .vfi-close{background:#fee2e2;border:0;border-radius:8px;color:#b91c1c;padding:10px 18px;font-weight:800}.vfi-modal table{width:100%!important;font-size:12px}.vfi-modal table thead th{background:#efedfa!important;color:#403b7d!important;white-space:nowrap;padding:10px!important}.vfi-modal table tbody td{padding:9px!important;color:#334155}.vfi-modal .dt-buttons .btn{margin:2px;border-radius:7px}.vfi-modal .dataTables_filter input{border:1px solid #dce2ed;border-radius:8px;padding:6px}@media(max-width:950px){.vfi-charts{grid-template-columns:1fr}.vfi-filters{grid-template-columns:1fr 1fr}}@media(max-width:550px){#vfi-container{padding:0 9px 15px}.vfi-filters{grid-template-columns:1fr}.vfi-chart{height:420px}.vfi-search{width:100%}}
</style>
@stop
@section('content')
<section id="vfi-container">
<div id="loading"><div class="vfi-loader"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div></div>
<div class="vfi-hero"><small>VFI / QUALITY ANALYTICS</small><h2>Pareto Defect Vendor</h2><small>{{ Auth::user()->name }} · Monitoring hasil inspeksi</small></div>
<div class="vfi-card"><div class="vfi-card-head"><span class="vfi-dot"></span>Filter Data</div><div class="vfi-body"><div class="vfi-filters">
<div class="vfi-field"><label for="month_from">Bulan Awal</label><input type="text" class="vfi-input month-picker" id="month_from" name="month_from" placeholder="Pilih bulan awal" readonly autocomplete="off"></div>
<div class="vfi-field"><label for="month_to">Bulan Akhir</label><input type="text" class="vfi-input month-picker" id="month_to" name="month_to" placeholder="Pilih bulan akhir" readonly autocomplete="off"></div>
<div class="vfi-field"><label for="materialSelect">Material</label><select class="form-control select2" id="materialSelect" multiple="multiple" onchange="changeMaterial()" data-placeholder="Semua Material">@foreach($materials as $material)<option value="{{ $material->material_number }}">{{ $material->material_number }} - {{ $material->material_description }}</option>@endforeach</select><input type="hidden" id="material"></div>
<button type="button" class="vfi-search" id="btnSearch" onclick="fetchData()"><i class="fa fa-search"></i> Search</button>
</div></div></div>
<div class="vfi-charts"><div class="vfi-card"><div class="vfi-card-head"><span class="vfi-dot"></span>Pareto Defect</div><div class="vfi-body"><div class="vfi-chart" id="container1"></div></div></div><div class="vfi-card"><div class="vfi-card-head"><span class="vfi-dot"></span>Top 5 Worst Material</div><div class="vfi-body"><div class="vfi-chart" id="container2"></div></div></div></div>
<div class="modal fade vfi-modal" id="modalDetail" tabindex="-1" role="dialog"><div class="modal-dialog" role="document"><div class="modal-content"><div class="modal-header"><button type="button" class="close vfi-modal-close" aria-label="Close"><span aria-hidden="true">&times;</span></button><h4 class="modal-title">Detail Inspeksi</h4></div><div class="modal-body"><h4 id="judul_detail" style="font-weight:800;color:#403b7d;margin:0 0 14px"></h4><div class="table-responsive vfi-detail-table-wrap"><table id="tableDetail" class="table table-striped table-hover"><thead><tr><th>Date</th><th>Serial Number</th><th>Material</th><th>HPL</th><th>Qty Check</th><th>Total OK</th><th>Total NG</th><th>NG Ratio</th><th>Defect</th><th>Qty NG</th><th>Inspector</th></tr></thead><tbody id="bodyTableDetail"></tbody></table></div></div><div class="modal-footer"><button type="button" class="vfi-close vfi-modal-close"><i class="fa fa-times"></i> Close</button></div></div></div></div>
</section>

/* Detail modal table matches ng_rate.blade.php */
#vfi-container .vfi-modal .vfi-detail-table-wrap{border:1px solid #e9edf5;border-radius:11px;overflow-x:auto;margin-bottom:12px}
#vfi-container .vfi-modal #tableDetail{width:100%!important;border-collapse:collapse!important;margin:0!important}
#vfi-container .vfi-modal #tableDetail thead th{background:#f0eefb!important;color:#403b7d!important;border-top:0!important;border-bottom:2px solid #dcd8f3!important;padding:11px 9px!important;white-space:nowrap;vertical-align:middle!important;font-weight:800!important}
#vfi-container .vfi-modal #tableDetail tbody td{padding:9px!important;color:#334155!important;border-bottom:1px solid #e9edf5!important;vertical-align:middle!important}
#vfi-container .vfi-modal #tableDetail tbody tr:nth-child(odd){background:#f8f9fd!important}
#vfi-container .vfi-modal #tableDetail tbody tr:nth-child(even){background:#fff!important}
#vfi-container .vfi-modal .dataTables_wrapper{overflow:visible!important}
#vfi-container .vfi-modal .dt-button-collection{z-index:31000!important}

@endsection
@section('scripts')
<script src="{{ url('js/jquery.gritter.min.js') }}"></script>
<script src="{{ url('js/highcharts/highcharts.js') }}"></script>
<script src="{{ url('js/highcharts/modules/pareto.js') }}"></script>
<script src="{{ url('js/highcharts/modules/exporting.js') }}"></script>
<script src="{{ url('js/highcharts/modules/export-data.js') }}"></script>
<script src="{{ url('js/highcharts/modules/accessibility.js') }}"></script>
<script src="{{ url('js/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('js/dataTables.buttons.min.js') }}"></script>
<script src="{{ url('js/jszip.min.js') }}"></script>
<script src="{{ url('js/vfs_fonts.js') }}"></script>
<script src="{{ url('js/buttons.html5.min.js') }}"></script>
<script src="{{ url('js/buttons.print.min.js') }}"></script>
<script>
$.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});
var paretoRequest = null;
jQuery(document).ready(function() {
	$('body').addClass('sidebar-collapse');
});
$(function(){
    $('#side_vfi').addClass('menu-open');
    if ($.fn.select2) $('.select2').select2({placeholder:'Semua Material',allowClear:true});
    // Bootstrap Datepicker: select MONTH only, submit YYYY-MM to existing controller.
    if (typeof $.fn.datepicker === 'function') {
        $('.month-picker').datepicker({format:'yyyy-mm',autoclose:true,startView:1,minViewMode:1,todayHighlight:true,orientation:'bottom auto',container:'body'});
        $('.month-picker').on('click',function(){ $(this).datepicker('show'); });
    } else {
        console.error('Bootstrap Datepicker belum dimuat di layouts.master.');
        $('.month-picker').prop('readonly',false).attr('placeholder','YYYY-MM');
    }
    $('#materialSelect').on('change',changeMaterial);
    $(document).on('click','#modalDetail .vfi-modal-close',function(e){
        e.preventDefault();
        if (typeof $.fn.modal === 'function') { $('#modalDetail').modal('hide'); return; }
        if (window.bootstrap && window.bootstrap.Modal && typeof window.bootstrap.Modal.getInstance === 'function') {
            var instance=window.bootstrap.Modal.getInstance(document.getElementById('modalDetail'));
            if(instance && typeof instance.hide === 'function'){instance.hide();return;}
        }
        $('#modalDetail').hide().removeClass('show in');$('.modal-backdrop').remove();$('body').removeClass('modal-open');
    });
    fetchData();
    setInterval(function(){if(!$('#modalDetail').is(':visible'))fetchData();},300000);
});
function changeMaterial(){ $('#material').val(($('#materialSelect').val()||[]).join(',')); }
function alertPareto(message){if($.gritter){$.gritter.add({title:'Pareto',text:message,class_name:'growl-danger',time:3500});}else{console.error(message);}}
function validMonth(value){return value===''||/^\d{4}-(0[1-9]|1[0-2])$/.test(value);}
function filterParams(){return {month_from:$('#month_from').val(),month_to:$('#month_to').val(),vendor:$('#vendor').val()||'',material:$('#material').val()};}
function fetchData(){
    var data=filterParams();
    if(!validMonth(data.month_from)||!validMonth(data.month_to)){alertPareto('Format bulan harus YYYY-MM.');return;}
    if(data.month_from&&data.month_to&&data.month_from>data.month_to){alertPareto('Bulan awal tidak boleh melewati bulan akhir.');return;}
    if(typeof Highcharts==='undefined'){alertPareto('Highcharts lokal belum tersedia.');return;}
    if(paretoRequest && paretoRequest.readyState!==4)paretoRequest.abort();
    $('#btnSearch').prop('disabled',true);
    paretoRequest=$.get('{{ url("vfi/fetch/pareto/true") }}',data,function(result){
        if(!result||!result.status){alertPareto(result&&result.message?result.message:'Data Pareto tidak tersedia.');return;}
        var defects=result.material_defect||[],status=result.material_status||[];
        var labels=[],defectPoints=[],materialLabels=[],materialPoints=[];
        $.each(defects,function(i,v){var name=String(v.ng_name||'');labels.push(name.length>17?name.substring(0,17)+'…':name);defectPoints.push({name:name,key:name,y:Number(v.count)||0});});
        $.each(status,function(i,v){materialLabels.push(String(v.material_description||v.material_number||''));materialPoints.push({name:String(v.material_description||''),key:v.material_number,y:Number(v.ng_ratio)||0});});
        var subtitle=(result.firstMonthTitle||'')+' - '+(result.lastMonthTitle||'');
        Highcharts.chart('container1',{chart:{type:'column',backgroundColor:'#fff'},title:{text:'PARETO DEFECT PT. TRUE',style:{fontSize:'16px',fontWeight:'700',color:'#28324b'}},subtitle:{text:subtitle},credits:{enabled:false},xAxis:{categories:labels,labels:{style:{fontSize:'11px'}}},yAxis:[{title:{text:'Total Defect'},min:0},{title:{text:'Cumulative %'},min:0,max:100,opposite:true,labels:{format:'{value}%'}}],tooltip:{shared:true},legend:{itemStyle:{fontSize:'12px'}},plotOptions:{series:{cursor:'pointer',point:{events:{click:function(){var key=this.options.key;if(key)showModalDetailPareto(key);}}}},column:{borderWidth:0,pointPadding:.08,groupPadding:.12,dataLabels:{enabled:true,format:'{point.y:,.0f}'}}},series:[{type:'pareto',name:'Pareto',baseSeries:1,yAxis:1,zIndex:10,color:'#403b7d',tooltip:{valueSuffix:'%',valueDecimals:1}},{type:'column',name:'Total Defect',data:defectPoints,color:'#e35d6a'}]});
        Highcharts.chart('container2',{chart:{type:'bar',backgroundColor:'#fff'},title:{text:'Top 5 Worst Material',style:{fontSize:'16px',fontWeight:'700',color:'#28324b'}},subtitle:{text:subtitle},credits:{enabled:false},xAxis:{categories:materialLabels,labels:{style:{fontSize:'11px'}}},yAxis:{title:{text:'NG Ratio (%)'},min:0},legend:{enabled:false},tooltip:{pointFormat:'<b>{point.y:.2f}%</b>'},plotOptions:{bar:{borderRadius:3,pointPadding:.1,dataLabels:{enabled:true,format:'{point.y:.2f}%'}}},series:[{name:'Ratio NG',type:'bar',data:materialPoints,color:'#8b78d4'}]});
    }).fail(function(xhr,status){if(status!=='abort')alertPareto('Gagal mengambil data Pareto.');}).always(function(){$('#btnSearch').prop('disabled',false);});
}
function escapeText(value){return $('<div>').text(value==null?'':String(value)).html();}
function showModalDetailPareto(category){
    $('#loading').addClass('active');
    var data=filterParams();data.categories=category;
    $.get('{{ url("vfi/fetch/pareto/detail/true") }}',data,function(result){
        if(!result||!result.status){alertPareto(result&&result.message?result.message:'Detail tidak tersedia.');return;}
        if($.fn.DataTable && $.fn.DataTable.isDataTable('#tableDetail'))$('#tableDetail').DataTable().clear().destroy();
        var rows='';
        $.each(result.details||[],function(i,v){rows+='<tr>';
            $.each([v.created,v.serial_number,(v.material_number||'')+' - '+(v.material_description||''),v.hpl,v.qty_check,v.total_ok,v.total_ng,v.ng_ratio,v.ng_name,v.ng_qty,v.inspector],function(j,val){rows+='<td>'+escapeText(val)+'</td>';});rows+='</tr>';});
        $('#bodyTableDetail').html(rows);$('#judul_detail').text('Detail Pareto of '+category);
        if($.fn.DataTable){$('#tableDetail').DataTable({dom:'Bfrtip',pageLength:10,order:[],autoWidth:false,scrollX:false,buttons:[{extend:'pageLength',text:'Show rows'},{extend:'copy',text:'Copy'},{extend:'excel',text:'Excel'},{extend:'print',text:'Print'}]});}
        if(typeof $.fn.modal==='function')$('#modalDetail').modal('show');
        else if(window.bootstrap&&window.bootstrap.Modal){new window.bootstrap.Modal(document.getElementById('modalDetail')).show();}
    }).fail(function(){alertPareto('Gagal memuat detail Pareto.');}).always(function(){$('#loading').removeClass('active');});
}
</script>
@endsection
