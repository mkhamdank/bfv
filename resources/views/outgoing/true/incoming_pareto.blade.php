@extends('layouts.master')
@section('styles')
<link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
<link href="{{ url('css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<link href="{{ url('css/buttons.dataTables.min.css') }}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
body{background:#f0f2f7!important}#vfi-container{font-family:'Plus Jakarta Sans',Arial,sans-serif;color:#28324b;padding:0 20px 25px}#vfi-container *{box-sizing:border-box}.vfi-hero{margin:18px 0;background:linear-gradient(120deg,#2d2b4e,#4a4690 60%,#605ca8);border-radius:18px;padding:25px 30px;color:white;box-shadow:0 8px 25px #39327520}.vfi-hero h1{color:#fff!important;font-size:25px!important;font-weight:800;margin:10px 0 5px}.vfi-hero p{font-size:13px;color:#e0dcf5;margin:0}.vfi-tag{display:inline-block;background:#ffffff24;border:1px solid #ffffff35;color:#e5e2ff;padding:5px 12px;border-radius:20px;font-size:11px;font-weight:800;letter-spacing:1px}.vfi-card{background:#fff;border:1px solid #e9edf5;border-radius:16px;box-shadow:0 3px 14px #28324b0c;margin-bottom:18px;overflow:hidden}.vfi-head{display:flex;align-items:center;gap:9px;background:#fafbff;border-bottom:1px solid #edf0f7;padding:14px 19px;font-size:14px;font-weight:800}.vfi-dot{height:9px;width:9px;background:#605ca8;border-radius:50%;flex-shrink:0}.vfi-body{padding:18px}.vfi-filters{display:grid;grid-template-columns:1fr 1fr minmax(220px,1.6fr) auto;gap:14px;align-items:end}.vfi-field label{display:block;font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px}.vfi-input{width:100%;height:43px;border:1.5px solid #e2e8f0;border-radius:10px;background:#fafbff;color:#27344a;font-size:13px;padding:8px 12px;outline:none}.vfi-input:focus{border-color:#605ca8;box-shadow:0 0 0 3px #605ca81c}.vfi-search{height:43px;background:#605ca8;border:0;border-radius:10px;color:white;padding:0 24px;font-size:13px;font-weight:800;cursor:pointer}.vfi-search:hover{background:#4a4690}.vfi-search:disabled{opacity:.6}.vfi-charts{display:grid;grid-template-columns:7fr 5fr;gap:18px}.vfi-chart{height:clamp(390px,63vh,680px);width:100%}.select2-container{width:100%!important}.select2-container--default .select2-selection--multiple{min-height:43px!important;border:1.5px solid #e2e8f0!important;border-radius:10px!important;background:#fafbff!important}.select2-container--default .select2-selection--multiple .select2-selection__choice{background:#ede9fe!important;color:#4a4690!important;border:1px solid #ddd6fe!important}.datepicker{z-index:31000!important}.datepicker table thead th{background:#fff!important;color:#475569!important}.datepicker table tr td span.active{background:#605ca8!important;color:white!important}#loading{display:none;position:fixed;inset:0;background:#1e1f3a66;z-index:30001;align-items:center;justify-content:center}#loading.active{display:flex}.vfi-loader{background:white;border-radius:16px;padding:28px 40px;color:#4a4690;font-weight:800;box-shadow:0 15px 40px #0002}.vfi-modal .modal-dialog{width:calc(100% - 30px);max-width:1200px;margin:25px auto}.vfi-modal .modal-content{border:0;border-radius:16px;overflow:hidden}.vfi-modal .modal-header{background:linear-gradient(120deg,#2d2b4e,#605ca8);display:flex;flex-direction:row-reverse;align-items:center;padding:16px 22px;color:white}.vfi-modal .modal-title{color:white;font-size:18px;font-weight:800;flex:1;margin:0}.vfi-modal .modal-header .close{float:none!important;color:white!important;opacity:1!important;text-shadow:none!important;margin:0!important}.vfi-modal .modal-body{padding:20px}.vfi-modal .modal-footer{padding:12px 20px}.vfi-close{background:#fee2e2;border:0;border-radius:9px;color:#b91c1c;padding:10px 20px;font-weight:800}.vfi-modal table{width:100%!important;font-size:12px!important}.vfi-modal table thead th{background:#efedfa!important;color:#403b7d!important;white-space:nowrap;padding:11px 9px!important}.vfi-modal table tbody td{padding:9px!important;color:#334155}.vfi-modal .dataTables_filter input{border:1px solid #dce2ed;border-radius:8px;padding:6px}.vfi-modal .dt-buttons .btn{margin:2px;border-radius:7px}.vfi-modal .dt-button-collection{z-index:31000!important}.vfi-table-container{overflow:visible}.vfi-table-container .dataTables_scrollBody{overflow:auto!important}@media(max-width:900px){.vfi-charts{grid-template-columns:1fr}.vfi-filters{grid-template-columns:1fr 1fr}}@media(max-width:550px){#vfi-container{padding:0 10px}.vfi-hero{padding:20px}.vfi-hero h1{font-size:21px!important}.vfi-filters{grid-template-columns:1fr}.vfi-chart{height:420px}.vfi-search{width:100%}}
</style>
@stop
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<section id="vfi-container"><div id="loading"><div class="vfi-loader"><i class="fa fa-spinner fa-spin"></i> Memuat data...</div></div>
<div class="vfi-hero"><span class="vfi-tag">VFI · INCOMING QUALITY</span><h1>Incoming Pareto Defect</h1><p>PT. TRUE · Monitoring hasil incoming inspection</p></div>
<div class="vfi-card"><div class="vfi-head"><span class="vfi-dot"></span>Filter Data</div><div class="vfi-body"><div class="vfi-filters"><div class="vfi-field"><label for="month_from">Bulan Awal</label><input type="text" class="vfi-input month-picker" id="month_from" readonly placeholder="Pilih bulan awal"></div><div class="vfi-field"><label for="month_to">Bulan Akhir</label><input type="text" class="vfi-input month-picker" id="month_to" readonly placeholder="Pilih bulan akhir"></div><div class="vfi-field"><label for="materialSelect">Material</label><select class="form-control select3" multiple="multiple" id="materialSelect" data-placeholder="Semua Material">@foreach($materials as $material)<option value="{{ $material->material_number }}">{{ $material->material_number }} - {{ $material->material_description }}</option>@endforeach</select><input type="hidden" id="material"></div><button type="button" class="vfi-search" id="btnSearch" onclick="fetchData()"><i class="fa fa-search"></i> Search</button></div></div></div>
<div class="vfi-charts"><div class="vfi-card"><div class="vfi-head"><span class="vfi-dot"></span>Pareto Defect</div><div class="vfi-body"><div class="vfi-chart" id="container1"></div></div></div><div class="vfi-card"><div class="vfi-head"><span class="vfi-dot"></span>Material Status</div><div class="vfi-body"><div class="vfi-chart" id="container2"></div></div></div></div>
<div class="modal fade vfi-modal" id="modalDetail" tabindex="-1" role="dialog"><div class="modal-dialog" role="document"><div class="modal-content"><div class="modal-header"><button type="button" class="close vfi-modal-close" aria-label="Close"><span aria-hidden="true">&times;</span></button><h4 class="modal-title">Detail Inspeksi</h4></div><div class="modal-body"><h4 id="judul_detail" style="font-weight:800;color:#403b7d;margin:0 0 14px"></h4><div class="table-responsive vfi-detail-table-wrap"><table class="table table-striped table-hover" id="tableDetail"><thead><tr><th>Date</th><th>Material</th><th>Qty Check</th><th>Defect</th><th>Qty NG</th><th>Status</th><th>Note</th></tr></thead><tbody id="bodyTableDetail"></tbody></table></div></div><div class="modal-footer"><button type="button" class="vfi-close vfi-modal-close"><i class="fa fa-times"></i> Close</button></div></div></div></div>
</section>

/* Modal detail: mengikuti tabel modal NG Rate VFI */
#vfi-container .vfi-modal .vfi-detail-table-wrap{border:1px solid #e9edf5;border-radius:11px;overflow-x:auto;margin-bottom:12px}
#vfi-container .vfi-modal #tableDetail{width:100%!important;border-collapse:collapse!important;margin:0!important}
#vfi-container .vfi-modal #tableDetail thead th{background:#f0eefb!important;color:#403b7d!important;border-top:0!important;border-bottom:2px solid #dcd8f3!important;padding:11px 9px!important;white-space:nowrap;vertical-align:middle!important;font-weight:800!important}
#vfi-container .vfi-modal #tableDetail tbody td{padding:9px!important;color:#334155!important;border-bottom:1px solid #e9edf5!important;vertical-align:middle!important}
#vfi-container .vfi-modal #tableDetail tbody tr:nth-child(odd){background:#f8f9fd!important}
#vfi-container .vfi-modal #tableDetail tbody tr:nth-child(even){background:#fff!important}
#vfi-container .vfi-modal .dataTables_wrapper{overflow:visible!important}
#vfi-container .vfi-modal .dataTables_wrapper .dt-buttons{margin-bottom:10px}
#vfi-container .vfi-modal .dataTables_wrapper .dataTables_filter{margin-bottom:10px}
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
<script src="{{ url('js/buttons.html5.min.js') }}"></script>
<script src="{{ url('js/buttons.print.min.js') }}"></script>
<script>
$.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}});
var currentRequest=null;
$(function(){
    $('body').addClass('sidebar-collapse');
    $('#side_vfi').addClass('menu-open');
    if(typeof $.fn.select2==='function') $('.select3').select2({placeholder:'Semua Material',allowClear:true});
    $('#materialSelect').on('change',changeMaterial);
    if(typeof $.fn.datepicker==='function'){
        $('.month-picker').datepicker({format:'yyyy-mm',autoclose:true,startView:'months',minViewMode:'months',orientation:'bottom auto',container:'body'});
        $('.month-picker').on('click',function(){$(this).datepicker('show');});
    }else{$('.month-picker').prop('readonly',false).attr('placeholder','YYYY-MM');console.warn('Bootstrap Datepicker tidak tersedia');}
    $(document).on('click','#modalDetail .vfi-modal-close',function(e){e.preventDefault();
        if(typeof $.fn.modal==='function'){$('#modalDetail').modal('hide');return;}
        if(window.bootstrap&&window.bootstrap.Modal&&typeof window.bootstrap.Modal.getInstance==='function'){
            var m=window.bootstrap.Modal.getInstance(document.getElementById('modalDetail'));if(m&&typeof m.hide==='function'){m.hide();return;}
        }
        $('#modalDetail').hide().removeClass('show in');$('.modal-backdrop').remove();$('body').removeClass('modal-open');
    });
    fetchData();
    setInterval(function(){if(!$('#modalDetail').is(':visible'))fetchData();},30000);
});
function changeMaterial(){$('#material').val(($('#materialSelect').val()||[]).join(','));}
function warnIncoming(text){if($.gritter)$.gritter.add({title:'Incoming Inspection',text:text,class_name:'growl-danger',time:3500});else console.error(text);}
function safeNumber(x){var n=Number(x);return isFinite(n)?n:0;}
function escapeCell(x){return $('<div>').text(x==null?'':String(x)).html();}
function params(){return {month_from:$('#month_from').val(),month_to:$('#month_to').val(),vendor:$('#vendor').val()||'',material:$('#material').val()};}
function renderDetail(rows,columns,title){
    if($.fn.DataTable&&$.fn.DataTable.isDataTable('#tableDetail'))$('#tableDetail').DataTable().clear().destroy();
    var html='';$.each(rows||[],function(i,row){html+='<tr>';$.each(columns,function(j,col){var value=typeof col==='function'?col(row):row[col];html+='<td>'+escapeCell(value)+'</td>';});html+='</tr>';});
    $('#bodyTableDetail').html(html);$('#judul_detail').text(title);
    if($.fn.DataTable)$('#tableDetail').DataTable({dom:'Bfrtip',pageLength:10,scrollX:false,autoWidth:false,order:[],buttons:[{extend:'pageLength',text:'Show rows'},'copy','excel','print']});
    if(typeof $.fn.modal==='function')$('#modalDetail').modal('show');
    else if(window.bootstrap&&window.bootstrap.Modal)new window.bootstrap.Modal(document.getElementById('modalDetail')).show();
}
function fetchData(){
    var data=params();
    if((data.month_from&&!/^\d{4}-(0[1-9]|1[0-2])$/.test(data.month_from))||(data.month_to&&!/^\d{4}-(0[1-9]|1[0-2])$/.test(data.month_to))){warnIncoming('Format bulan harus YYYY-MM');return;}
    if(data.month_from&&data.month_to&&data.month_from>data.month_to){warnIncoming('Bulan awal tidak boleh melewati bulan akhir');return;}
    if(typeof Highcharts==='undefined'){warnIncoming('Highcharts lokal belum tersedia');return;}
    if(currentRequest&&currentRequest.readyState!==4)currentRequest.abort();
    $('#btnSearch').prop('disabled',true);
    currentRequest=$.ajax({url:'{{ url("fetch/incoming/pareto/true") }}',type:'GET',data:data,timeout:30000}).done(function(result){
        if(!result||!result.status){warnIncoming(result&&result.message?result.message:'Data tidak tersedia');return;}
        var categories=[],series=[];
        $.each(result.material_defect||[],function(i,v){var name=String(v.ng_name||'');categories.push(name.length>17?name.substring(0,17)+'…':name);series.push({y:safeNumber(v.count),key:name,name:name});});
        var subtitle=(result.firstMonthTitle||'')+' - '+(result.lastMonthTitle||'');
        Highcharts.chart('container1',{chart:{type:'column',backgroundColor:'#fff'},title:{text:'PARETO DEFECT PT. TRUE',style:{fontSize:'16px',fontWeight:'700',color:'#28324b'}},subtitle:{text:subtitle},credits:{enabled:false},xAxis:{categories:categories,labels:{style:{fontSize:'11px'}}},yAxis:[{title:{text:'Total Defect'},min:0},{title:{text:'Cumulative %'},min:0,max:100,opposite:true,labels:{format:'{value}%'}}],tooltip:{shared:true},plotOptions:{series:{cursor:'pointer',point:{events:{click:function(){if(this.options.key)showModalDetailPareto(this.options.key);}}}},column:{borderWidth:0,pointPadding:.08,groupPadding:.12,dataLabels:{enabled:true,format:'{point.y:,.0f}'}}},series:[{type:'pareto',name:'Pareto',baseSeries:1,yAxis:1,zIndex:10,color:'#403b7d',tooltip:{valueSuffix:'%',valueDecimals:1}},{type:'column',name:'Total Defect',data:series,color:'#e35d6a'}]});
        var total=0,ng=0;$.each(result.material_status||[],function(i,v){total=safeNumber(v.total);ng=safeNumber(v.ng);});
        var ok=Math.max(0,total-ng);
        Highcharts.chart('container2',{chart:{type:'pie',backgroundColor:'#fff'},title:{text:'MATERIAL STATUS',style:{fontSize:'16px',fontWeight:'700',color:'#28324b'}},credits:{enabled:false},tooltip:{pointFormat:'<b>{point.y} Pc(s), {point.percentage:.1f}%</b>'},plotOptions:{pie:{innerSize:'42%',dataLabels:{enabled:true,format:'{point.name}: {point.y} ({point.percentage:.1f}%)'}}},series:[{name:'Qty Material',colorByPoint:true,data:[{name:'OK',y:ok,color:'#2fa978'},{name:'NG',y:ng,color:'#e35d6a'}]}]});
    }).fail(function(xhr,status){if(status!=='abort')warnIncoming('Gagal mengambil Pareto Incoming');}).always(function(){$('#btnSearch').prop('disabled',false);});
}
function showModalDetailPareto(category){
    $('#loading').addClass('active');var data=params();data.categories=category;
    $.ajax({url:'{{ url("fetch/incoming/pareto/detail/true") }}',type:'GET',data:data,timeout:30000}).done(function(result){
        if(!result||!result.status){warnIncoming('Detail tidak tersedia');return;}
        renderDetail(result.details||[],['created',function(v){return (v.material_number||'')+' - '+(v.material_description||'');},'qty_check','ng_name','qty_ng','status_ng','note_ng'],'Detail Pareto of '+category);
    }).fail(function(){warnIncoming('Gagal mengambil detail Pareto');}).always(function(){$('#loading').removeClass('active');});
}
</script>
@endsection