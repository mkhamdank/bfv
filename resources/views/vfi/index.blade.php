@extends('layouts.master')

@section('title', 'VFI')

@section('styles')
    <style>
        body { background: #f0f2f7 !important; }

        /* ── PAGE HEADER (sama persis dengan tanda_terima) ── */
        .page-header-modern {
            background: linear-gradient(135deg, #2d2b4e 0%, #4a4690 50%, #605ca8 100%);
            padding: 28px 36px 24px;
            margin: 24px 0 24px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }
        .page-header-modern::before {
            content: '';
            position: absolute;
            right: -40px; top: -40px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,.04);
        }
        .page-header-modern::after {
            content: '';
            position: absolute;
            left: 30%; bottom: -60px;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.03);
        }
        .header-left .badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.22);
            color: #c9c6f0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 10px;
        }
        .header-left h1 { color: #fff !important; font-size: 26px !important; font-weight: 700 !important; margin: 0 0 4px !important; line-height: 1.2 !important; }
        .header-left p  { color: rgba(255,255,255,.5); font-size: 13px; margin: 0; }

        /* ── SECTION CARD ── */
        .section-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            border: 1px solid rgba(0,0,0,.05);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .section-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f0f2f7;
            background: #fafbff;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-card-header .dot {
            width: 8px; height: 8px;
            background: #2d6bc4;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .section-card-header h4 {
            font-size: 13px; font-weight: 700; color: #1a202c;
            margin: 0; display: flex; align-items: center; gap: 8px;
        }
        .section-card-body {
            padding: 20px 24px;
        }

        /* ── CATEGORY COLUMNS ── */
        .vfi-columns {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        @media (max-width: 768px) {
            .vfi-columns { grid-template-columns: 1fr; }
        }

        .vfi-col-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 2px solid #edf0f5;
        }
        .vfi-col-header .col-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .vfi-col-header .col-icon.blue   { background: #ebf2ff; color: #2d6bc4; }
        .vfi-col-header .col-icon.green  { background: #dcfce7; color: #16a34a; }
        .vfi-col-header .col-icon.yellow { background: #fff8e1; color: #b7740a; }
        .vfi-col-header h5 {
            font-size: 13px; font-weight: 700; color: #1a202c; margin: 0;
            text-transform: uppercase; letter-spacing: .5px;
        }

        /* ── MENU BUTTONS ── */
        .vfi-menu-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 8px;
            background: #fafbff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            text-decoration: none;
            color: #2d3748;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .vfi-menu-btn:hover {
            background: #ebf2ff;
            border-color: #2d6bc4;
            color: #2d6bc4;
            text-decoration: none;
            transform: translateX(2px);
            box-shadow: 0 2px 8px rgba(45,107,196,.12);
        }
        .vfi-menu-btn .btn-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
            background: #ebf2ff; color: #2d6bc4;
            transition: all 0.2s;
        }
        .vfi-menu-btn:hover .btn-icon {
            background: #2d6bc4; color: #fff;
        }
        .vfi-menu-btn .btn-text { flex: 1; text-align: left; }
        .vfi-menu-btn .btn-text .btn-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: inherit;
        }
        .vfi-menu-btn .btn-text .btn-sub {
            display: block;
            font-size: 11px;
            font-weight: 400;
            color: #718096;
            margin-top: 1px;
        }
        .vfi-menu-btn:hover .btn-text .btn-sub { color: #5a9ae0; }
        .vfi-menu-btn .btn-arrow {
            font-size: 11px; color: #a0aec0;
            transition: transform .2s;
        }
        .vfi-menu-btn:hover .btn-arrow {
            transform: translateX(3px); color: #2d6bc4;
        }

        /* ── STANDARD BORDER: Process / Display / Report (incoming = dashed) ── */
        .vfi-columns > div:nth-child(1) .vfi-menu-btn,
        .row > div:nth-child(1) .vfi-menu-btn { border: 2px solid #2d6bc4 !important; }
        .vfi-columns > div:nth-child(2) .vfi-menu-btn,
        .row > div:nth-child(2) .vfi-menu-btn { border: 2px solid #16a34a !important; }
        .vfi-columns > div:nth-child(3) .vfi-menu-btn,
        .row > div:nth-child(3) .vfi-menu-btn { border: 2px solid #b7740a !important; }
        .vfi-columns > div:nth-child(n) .vfi-menu-btn[href*="incoming"],
        .row > div:nth-child(n) .vfi-menu-btn[href*="incoming"] { border-style: dashed !important; }
        .vfi-columns > div:nth-child(n) .vfi-menu-btn[href*="case"],
        .row > div:nth-child(n) .vfi-menu-btn[href*="case"] { border-style: dashed !important; }
        .vfi-columns > div:nth-child(n) .vfi-menu-btn[href*="return"],
        .row > div:nth-child(n) .vfi-menu-btn[href*="return"] { border-style: dashed !important; }
    </style>
@stop

@section('content')
<div class="container-fluid" style="padding: 0 24px;">

    {{-- PAGE HEADER --}}
    <div class="page-header-modern" >
        <div class="header-left">
            <div class="badge-tag">
                <i class="fas fa-clipboard-check"></i> VFI
            </div>
            <h1>Vendor Final Inspection</h1>
            <p>Kelola proses inspeksi akhir, display, dan laporan produksi</p>
        </div>
    </div>

    <?php if (Auth::user()->username == 'true'): ?>
    {{-- MAIN SECTION CARD --}}
    <div class="section-card">
        <div class="section-card-header">
            <span class="dot"></span>
            <h4><i class="fas fa-th-large"></i> Menu VFI</h4>
        </div>
        <div class="section-card-body">
            <div class="vfi-columns">

                {{-- PROCESS --}}
                <div>
                    <div class="vfi-col-header">
                        <div class="col-icon blue">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h5>Process</h5>
                    </div>

                    <a href="{{ url('vfi/index/true') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                        <div class="btn-icon"><i class="fas fa-edit"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Input VFI</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>
                </div>

                {{-- DISPLAY --}}
                <div>
                    <div class="vfi-col-header">
                        <div class="col-icon green">
                            <i class="fas fa-tv"></i>
                        </div>
                        <h5>Display</h5>
                    </div>

                    <a href="{{ url('vfi/index/ng_rate/true') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                        <div class="btn-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Production NG Rate</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>

                    <a href="{{ url('vfi/index/pareto/true') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                        <div class="btn-icon"><i class="fas fa-chart-bar"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Production Pareto</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>

                    <a href="{{ url('/index/incoming/ng_rate/true') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                        <div class="btn-icon"><i class="fas fa-industry"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Incoming NG Rate PT. TRUE At YMPI</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>

                    <a href="{{ url('/index/incoming/pareto/true') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                        <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Incoming Pareto PT. TRUE At YMPI</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>
                </div>

                {{-- REPORT --}}
                <div>
                    <div class="vfi-col-header">
                        <div class="col-icon yellow">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>Report</h5>
                    </div>

                    <a href="{{ url('vfi/index/true/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                        <div class="btn-icon"><i class="fas fa-copy"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Report Production Check</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>
                    <a href="{{ url('index/incoming/true/report') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                        <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                        <div class="btn-text">
                            <span class="btn-label">Report Incoming Check At YMPI</span>
                            <span class="btn-sub">{{ Auth::user()->name }}</span>
                        </div>
                        <i class="fas fa-chevron-right btn-arrow"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <?php endif; ?>


    <?php if (Auth::user()->username == 'arisa'): ?>
    <div class="vfi-columns">

        {{-- PROCESS ARISA --}}
        <div>
            <div class="vfi-col-header">
                <div class="col-icon green">
                    <i class="fas fa-cogs"></i>
                </div>
                <h5>Process ARISA</h5>
            </div>

            <a href="{{ url('/index/kensa/arisa') }}" class="vfi-menu-btn" style="border: 2px solid #0e691e;">
                <div class="btn-icon"><i class="fas fa-search"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Production Check ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/arisa/input') }}" class="vfi-menu-btn" style="border: 2px solid #0e691e;">
                <div class="btn-icon"><i class="fas fa-clipboard-check"></i></div>
                <div class="btn-text">
                    <span class="btn-label">QC Final Check ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        {{-- DISPLAY ARISA --}}
        <div>
            <div class="vfi-col-header">
                <div class="col-icon red">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h5>Display ARISA</h5>
            </div>

            <a href="{{ url('/index/outgoing/ng_rate/arisa') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Production NG Rate ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/pareto/arisa') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Production Pareto ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            {{-- <a href="{{ url('/index/outgoing/lot_status/arisa') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-tasks"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Lot Monitoring ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a> --}}
            <a href="{{ url('/index/incoming/pareto/arisa') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Pareto Incoming Check PT. ARISA At YMPI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/ng_rate/arisa') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">NG Rate Incoming Check PT. ARISA At YMPI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        {{-- REPORT ARISA --}}
        <div>
            <div class="vfi-col-header">
                <div class="col-icon yellow">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Report ARISA</h5>
            </div>

            <a href="{{ url('/index/kensa/arisa/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Production Check ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/arisa/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report QC Final ARISA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/arisa/report') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Incoming Check ARISA At YMPI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

    </div>


    <?php endif; ?>
    <?php if (Auth::user()->username == 'CRESTEC'): ?>
    <div class="row">
        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon yellow">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Process CRESTEC</h5>
            </div>

            <a href="{{ url('/index/outgoing/crestec/master_defect') }}" class="vfi-menu-btn" style="border: 2px solid #0e691e;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Master Defect</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/crestec/input') }}" class="vfi-menu-btn" style="border: 2px solid #0e691e;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Sortir Produksi CRESTEC INDONESIA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/crestec/sampling') }}" class="vfi-menu-btn" style="border: 2px solid #0e691e;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">QC Sampling CRESTEC INDONESIA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon yellow">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Display CRESTEC</h5>
            </div>

            <a href="{{ url('/index/outgoing/ng_rate/crestec') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-bar"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Prod. NG Rate CRESTEC INDONESIA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/pareto/crestec') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-bar"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Prod. Pareto CRESTEC INDONESIA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/pareto/crestec') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Pareto Incoming Check PT. CRESTEC INDONESIA At YMPI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/ng_rate/crestec') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">NG Rate Incoming Check PT. CRESTEC INDONESIA At YMPI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon yellow">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Report CRESTEC</h5>
            </div>

            <a href="{{ url('/index/kensa/crestec/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Production Check PT. CRESTEC INDONESIA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/sampling/crestec/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report QC Sampling PT. CRESTEC INDONESIA</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/crestec/report') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Incoming Check PT. CRESTEC INDONESIA At YMPI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>
    </div>

    
    <?php endif; ?>
    <?php if (Auth::user()->username == 'kbi'): ?>
    <div class="row">
        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon blue">
                    <i class="fas fa-cogs"></i>
                </div>
                <h5>Process KBI</h5>
            </div>

            <a href="{{ url('/index/production_check/kbi_1') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-tasks"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Inspection By Production Pos 1</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/production_check/kbi_2') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-tasks"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Inspection By Production Pos 2</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/production_check/kbi_3') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-tasks"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Inspection By Production Pos 3</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/production_check/kbi_4') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-tasks"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Inspection By Production Pos 4</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/serial_number/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-barcode"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Inventory ID PT. KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/kensa/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-check-circle"></i></div>
                <div class="btn-text">
                    <span class="btn-label">FG Check KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon red">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h5>Display KBI</h5>
            </div>

            <a href="{{ url('/index/outgoing/ng_rate/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">FG NG Rate KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/pareto/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">FG Pareto KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/pareto/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Pareto Incoming Check PT. KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/ng_rate/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">NG Rate Incoming Check PT. KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon yellow">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Report KBI</h5>
            </div>

            <a href="{{ url('/index/production_check/kbi_report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Inspection By Production KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/kensa/kbi/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report FG Check KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/kbi/report') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Incoming Check KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/case_ng/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report NG Case KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/return/kbi') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Return KBI</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>
    </div>


    <?php endif; ?>

    <?php if (Auth::user()->username == 'rk'): ?>
    <div class="row">
        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon blue">
                    <i class="fas fa-cogs"></i>
                </div>
                <h5>Process RK</h5>
            </div>

            <a href="{{ url('/index/outgoing/rk/input') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-tasks"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Input VFI CV. RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon red">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h5>Display RK</h5>
            </div>

            <a href="{{ url('/index/outgoing/ng_rate/rk') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Production NG Rate CV. RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/outgoing/pareto/rk') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Production Pareto CV. RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/pareto/rk') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Pareto Incoming Check CV. RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/ng_rate/rk') }}" class="vfi-menu-btn" style="border: 2px solid #e61010;">
                <div class="btn-icon"><i class="fas fa-percentage"></i></div>
                <div class="btn-text">
                    <span class="btn-label">NG Rate Incoming Check CV. RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>

        <div class="col-sm-4">
            <div class="vfi-col-header">
                <div class="col-icon yellow">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h5>Report RK</h5>
            </div>

            <a href="{{ url('/index/kensa/rk/report') }}" class="vfi-menu-btn" style="border: 2px solid #8b5cf6;">
                <div class="btn-icon"><i class="fas fa-copy"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Production Check CV. RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
            <a href="{{ url('/index/incoming/rk/report') }}" class="vfi-menu-btn" style="border: 2px solid #0b97f5;">
                <div class="btn-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="btn-text">
                    <span class="btn-label">Report Incoming Check RK</span>
                    <span class="btn-sub">{{ Auth::user()->name }}</span>
                </div>
                <i class="fas fa-chevron-right btn-arrow"></i>
            </a>
        </div>
    </div>


    <?php endif; ?>
</div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#side_vfi').addClass('menu-open');
            $('body').addClass('sidebar-collapse');
        });
    </script>
@endsection