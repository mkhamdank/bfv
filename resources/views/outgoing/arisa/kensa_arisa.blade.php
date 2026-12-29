@extends('layouts.master')
@section('styles')
    <link href="<?php echo e(url('css/jquery.numpad.css')); ?>" rel="stylesheet">
    <link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
    <style type="text/css">
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        thead>tr>th {
            text-align: center;
            overflow: hidden;
        }

        tbody>tr>td {
            text-align: center;
        }

        tfoot>tr>th {
            text-align: center;
        }

        th:hover {
            overflow: visible;
        }

        td:hover {
            overflow: visible;
        }

        table.table-bordered {
            border: 1px solid black;
        }

        table.table-bordered>thead>tr>th {
            border: 1px solid black;
            padding-top: 0;
            padding-bottom: 0;
            vertical-align: middle;
        }

        table.table-bordered>tbody>tr>td {
            border: 1px solid black;
            padding: 0px;
            vertical-align: middle;
        }

        table.table-bordered>tfoot>tr>th {
            border: 1px solid black;
            padding: 0;
            vertical-align: middle;
            background-color: rgb(126, 86, 134);
            color: #FFD700;
        }

        thead {
            background-color: rgb(126, 86, 134);
        }

        td {
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #ngTemp {
            height: 200px;
            overflow-y: scroll;
        }

        #ngList2 {
            height: 454px;
            overflow-y: scroll;
            /*padding-top: 5px;*/
        }

        #loading,
        #error {
            display: none;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            /* display: none; <- Crashes Chrome on hover */
            -webkit-appearance: none;
            margin: 0;
            /* <-- Apparently some margin are still there even though it's hidden */
        }

        input[type=number] {
            -moz-appearance: textfield;
            /* Firefox */
        }

        .page-wrapper {
            padding-top: 0px;
        }

        /* VFI unified modern theme: scoped to this view, preserving operational IDs */
        body {
            background: #f1f3f9 !important
        }

        #vfi-modern {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            color: #29344b;
            padding: 12px 18px 26px;
            min-height: 85vh
        }

        #vfi-modern * {
            box-sizing: border-box
        }

        #vfi-modern .vfi-hero {
            background: linear-gradient(115deg, #302d55, #4d478f 65%, #6961b4);
            border-radius: 16px;
            padding: 20px 25px;
            margin-bottom: 16px;
            box-shadow: 0 8px 25px rgba(48, 45, 85, .16);
            color: #fff
        }

        #vfi-modern .vfi-hero h2 {
            font-size: 24px !important;
            color: white !important;
            font-weight: 800 !important;
            margin: 6px 0
        }

        #vfi-modern .vfi-hero small {
            font-size: 11px;
            color: #e7e3ff;
            font-weight: 800;
            letter-spacing: 1.1px
        }

        #vfi-modern .vfi-hero p {
            font-size: 12px;
            color: #e2e0f7;
            margin: 0
        }

        #vfi-modern .row {
            margin-left: -6px;
            margin-right: -6px
        }

        #vfi-modern [class*="col-"] {
            padding-left: 6px !important;
            padding-right: 6px !important
        }

        #vfi-modern .card,
        #vfi-modern .vfi-panel {
            background: #fff;
            border: 1px solid #e5e9f4;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(39, 42, 80, .07);
            margin-bottom: 14px;
            overflow: visible
        }

        #vfi-modern .card-body {
            padding: 14px !important
        }

        #vfi-modern .vfi-panel {
            padding: 14px
        }

        #vfi-modern h4 {
            font-weight: 800;
            color: #403b7d
        }

        #vfi-modern .form-control,
        #vfi-modern input:not([type=radio]):not([type=checkbox]):not([type=hidden]),
        #vfi-modern select,
        #vfi-modern textarea {
            border: 1px solid #dce2ef;
            border-radius: 8px;
            background: #fbfcff;
            color: #26334b;
            min-height: 38px;
            max-width: 100%
        }

        #vfi-modern .form-control:focus,
        #vfi-modern input:focus {
            border-color: #6c63b6;
            box-shadow: 0 0 0 3px rgba(108, 99, 182, .13);
            outline: 0
        }

        #vfi-modern label {
            color: #555f7a;
            font-weight: 700
        }

        #vfi-modern .btn {
            border-radius: 8px;
            font-weight: 700;
            box-shadow: none;
            padding: 8px 13px
        }

        #vfi-modern .btn-primary,
        #vfi-modern .btn-success {
            background: #6059a6;
            border-color: #6059a6;
            color: white
        }

        #vfi-modern .btn-primary:hover,
        #vfi-modern .btn-success:hover {
            background: #494286;
            border-color: #494286
        }

        #vfi-modern .btn-danger {
            background: #dc5360;
            border-color: #dc5360;
            color: #fff
        }

        #vfi-modern .btn-warning {
            background: #f4bb50;
            border-color: #f4bb50;
            color: #352e4b
        }

        #vfi-modern .table {
            font-size: 12px !important;
            color: #35415b;
            border-collapse: separate;
            border-spacing: 0;
            width: 100% !important
        }

        #vfi-modern .table thead th,
        #vfi-modern .table thead th[style] {
            background: #f0eefb !important;
            color: #403b7d !important;
            border: 0 !important;
            border-bottom: 2px solid #dcd8f3 !important;
            padding: 10px 9px !important;
            vertical-align: middle !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            white-space: nowrap
        }

        #vfi-modern .table tbody td {
            padding: 9px 8px !important;
            border-bottom: 1px solid #e9edf5 !important;
            vertical-align: middle;
            color: #344159
        }

        #vfi-modern .table tbody tr:nth-child(odd) {
            background: #f8f9fd
        }

        #vfi-modern .table tbody tr:hover {
            background: #f0eefb
        }

        #vfi-modern .table-responsive {
            border: 1px solid #e9edf5;
            border-radius: 10px;
            overflow-x: auto
        }

        #vfi-modern .dataTables_wrapper {
            width: 100%;
            overflow: visible !important
        }

        #vfi-modern .dataTables_wrapper .dt-buttons {
            margin: 0 0 10px
        }

        #vfi-modern .dataTables_wrapper .dataTables_filter {
            margin: 0 0 10px;
            color: #56627b
        }

        #vfi-modern .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dce2ef;
            border-radius: 8px;
            padding: 6px 10px;
            background: #fafbff
        }

        #vfi-modern .dt-button-collection {
            z-index: 31000 !important
        }

        #vfi-modern .dataTables_paginate .paginate_button.current {
            background: #6059a6 !important;
            color: #fff !important
        }

        #vfi-modern .select2-container {
            max-width: 100%;
            width: 100% !important
        }

        #vfi-modern .select2-selection {
            border: 1px solid #dce2ef !important;
            border-radius: 8px !important;
            min-height: 38px !important;
            background: #fafbff !important
        }

        #vfi-modern #container,
        #vfi-modern #container1,
        #vfi-modern #container2 {
            background: white;
            border: 1px solid #e8eaf3;
            border-radius: 13px;
            padding: 8px;
            min-height: 390px;
            max-height: 650px
        }

        #vfi-modern #ngList2 {
            height: auto;
            max-height: 65vh;
            overflow: auto;
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 12px
        }

        #vfi-modern #ngTemp {
            background: white;
            border-radius: 10px
        }

        #vfi-modern .gambar {
            border: 1px solid #e4e8f3 !important;
            background: #fff !important;
            border-radius: 13px !important;
            box-shadow: 0 3px 12px #252a4614;
            margin: 8px !important;
            overflow: hidden
        }

        #vfi-modern #loading {
            background: rgba(35, 33, 72, .42) !important;
            opacity: 1 !important;
            backdrop-filter: blur(2px);
            z-index: 30001
        }

        #vfi-modern #loading p {
            left: 50% !important;
            top: 48% !important;
            transform: translate(-50%, -50%);
            background: #fff;
            border-radius: 14px;
            padding: 20px 25px;
            box-shadow: 0 12px 35px #18173330;
            color: #403b7d !important;
            white-space: nowrap
        }

        #vfi-modern #loading p span {
            font-size: 18px !important;
            color: #403b7d !important;
            font-weight: 800
        }

        #vfi-modern .input-group-addon {
            background: #6059a6 !important;
            border-color: #6059a6 !important;
            color: #fff !important;
            border-radius: 8px 0 0 8px
        }

        #vfi-modern input[type=number] {
            font-size: clamp(15px, 1.4vw, 22px) !important
        }

        #vfi-modern .page-wrapper {
            padding-top: 0
        }

        /* Modal may be portaled outside content: style by dedicated class */
        .vfi-modern-modal .modal-dialog {
            width: min(96vw, 1140px) !important;
            max-width: 1140px !important;
            margin: 25px auto !important
        }

        .vfi-modern-modal .modal-content {
            border: 0;
            border-radius: 15px;
            box-shadow: 0 18px 55px #22204440;
            overflow: visible
        }

        .vfi-modern-modal .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(110deg, #302d55, #625baa) !important;
            color: white;
            border-radius: 14px 14px 0 0;
            padding: 15px 20px;
            min-height: 54px
        }

        .vfi-modern-modal .modal-header .modal-title {
            color: white !important;
            font-weight: 800 !important;
            font-size: 17px !important
        }

        .vfi-modern-modal .modal-body {
            padding: 18px !important;
            color: #35415b
        }

        .vfi-modern-modal .modal-footer {
            padding: 12px 18px;
            border-top: 1px solid #edf0f6
        }

        .vfi-modern-modal .modal-footer .btn {
            border-radius: 8px;
            padding: 8px 16px
        }

        .vfi-modern-modal .table-responsive {
            border: 1px solid #e9edf5;
            border-radius: 10px;
            overflow-x: auto
        }

        .vfi-modern-modal table thead th,
        .vfi-modern-modal table thead th[style] {
            background: #f0eefb !important;
            color: #403b7d !important;
            border-bottom: 2px solid #dcd8f3 !important;
            padding: 11px 9px !important;
            white-space: nowrap;
            font-weight: 800 !important
        }

        .vfi-modern-modal table tbody td {
            padding: 9px !important;
            border-bottom: 1px solid #e9edf5 !important;
            color: #35415b
        }

        .vfi-modern-modal .dataTables_wrapper {
            overflow: visible !important
        }

        .vfi-modern-modal .dt-button-collection {
            z-index: 31000 !important
        }

        .vfi-modern-modal .vfi-x {
            border: 0;
            background: rgba(255, 255, 255, .18);
            color: white;
            font-size: 24px;
            line-height: 1;
            border-radius: 7px;
            cursor: pointer;
            padding: 4px 9px
        }

        .vfi-modern-modal .vfi-x:hover {
            background: rgba(255, 255, 255, .32)
        }

        .datepicker-dropdown {
            z-index: 31005 !important;
            background: #fff !important;
            color: #344159 !important
        }

        .datepicker table thead th {
            background: #fff !important;
            color: #403b7d !important
        }

        @media(max-width:800px) {
            #vfi-modern {
                padding: 9px
            }

            #vfi-modern .vfi-hero {
                padding: 17px
            }

            #vfi-modern .vfi-hero h2 {
                font-size: 20px !important
            }

            #vfi-modern .row>[class*="col-"] {
                margin-bottom: 8px
            }

            #vfi-modern #container,
            #vfi-modern #container1,
            #vfi-modern #container2 {
                height: 390px !important
            }
        }



        body {
            background: #f0f2f7 !important;
        }

        body p,
        body span:not([class*="fa"]):not([class*="glyphicon"]),
        body div,
        body label,
        body input,
        body select,
        body textarea,
        body button,
        body a,
        body td,
        body th,
        body h1,
        body h2,
        body h3,
        body h4,
        body h5,
        body h6,
        body li {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        #loading,
        #error {
            display: none;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        .datepicker-days>table>thead,
        .datepicker-days>table>thead>tr>th,
        .datepicker-months>table>thead>tr>th,
        .datepicker-years>table>thead>tr>th {
            background-color: white;
            color: #696969 !important;
        }

        .unselectable {
            user-select: none;
            -webkit-user-select: none;
        }

        /* ══════════════════════════════════════
           SELECT2 OVERRIDE
        ══════════════════════════════════════ */
        .select2-container .select2-selection--single {
            height: 42px !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important;
            background: #fafbff !important;
            display: flex !important;
            align-items: center !important;
            transition: border-color .18s, box-shadow .18s !important;
        }

        .select2-container--default .select2-selection--single:focus,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #605ca8 !important;
            box-shadow: 0 0 0 3px rgba(96, 92, 168, .12) !important;
            outline: none !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 13px !important;
            font-weight: 500 !important;
            color: #2d3748 !important;
            line-height: 42px !important;
            margin-top: 0px !important;
            /* padding-left: 14px !important; */
            /* padding-right: 32px !important; */
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: #a0aec0 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 42px !important;
            right: 10px !important;
        }

        .select2-dropdown {
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .1) !important;
            overflow: hidden !important;
        }

        .select2-search--dropdown .select2-search__field {
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 8px !important;
            padding: 8px 12px !important;
            font-size: 13px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            outline: none !important;
        }

        .select2-search--dropdown .select2-search__field:focus {
            border-color: #605ca8 !important;
            box-shadow: 0 0 0 3px rgba(96, 92, 168, .1) !important;
        }

        .select2-results__option {
            font-size: 13px !important;
            padding: 9px 14px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            color: #2d3748 !important;
        }

        .select2-results__option--highlighted {
            background: #ede9fe !important;
            color: #4a4690 !important;
        }

        .select2-results__option[aria-selected=true] {
            background: #f5f3ff !important;
            color: #4a4690 !important;
            font-weight: 600 !important;
        }

        /* ══════════════════════════════════════
           NG LIST HEIGHT — pas dengan kolom kiri
        ══════════════════════════════════════ */
        #ngList2 {
            max-height: none !important;
            height: calc(100vh - 320px) !important;
            min-height: 300px !important;
            overflow-y: auto !important;
            height: 580px !important;
        }

        @media (max-width: 767px) {
            #ngList2 {
                height: 360px !important;
            }
        }

        /* Backdrop */
        .modal-backdrop.in {
            opacity: .5 !important;
            background: #2d2b4e !important;
        }

        /* Container tabel numpad */
        .numpad.modal-content {
            border: none !important;
            border-radius: 20px !important;
            overflow: hidden !important;
            box-shadow: 0 20px 60px rgba(45, 43, 78, .35) !important;
            background: #fff !important;
            width: 340px !important;
            min-width: 300px !important;
            max-width: 95vw !important;
            position: fixed !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
            margin: 0 !important;
        }

        /* Display (input angka) */
        .numpad .display input,
        .numpad input[type=text].form-control {
            background: linear-gradient(135deg, #2d2b4e, #605ca8) !important;
            color: #fff !important;
            font-size: 36px !important;
            font-weight: 800 !important;
            text-align: center !important;
            border: none !important;
            border-radius: 0 !important;
            height: 80px !important;
            letter-spacing: 2px !important;
            padding: 0 20px !important;
            box-shadow: none !important;
            width: 100% !important;
        }

        /* Label di atas display */
        .numpad .label {
            background: linear-gradient(135deg, #2d2b4e, #605ca8) !important;
            color: rgba(255, 255, 255, .6) !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 1.2px !important;
            text-align: center !important;
            padding: 14px 0 0 !important;
        }

        /* Grid tombol */
        .numpad table {
            border-collapse: separate !important;
            border-spacing: 6px !important;
            padding: 10px !important;
            background: #f7f8fc !important;
        }

        .numpad td {
            padding: 0 !important;
        }

        /* Semua tombol angka */
        .numpad .btn.btn-info {
            background: #fff !important;
            color: #2d3748 !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            font-size: 22px !important;
            font-weight: 700 !important;
            width: 80px !important;
            height: 64px !important;
            line-height: 1 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .06) !important;
            transition: all .15s !important;
        }

        .numpad .btn.btn-info:hover,
        .numpad .btn.btn-info:active {
            background: #ede9fe !important;
            border-color: #605ca8 !important;
            color: #4a4690 !important;
            transform: scale(.97) !important;
        }

        /* Tombol fungsi (Done, Cancel, Clear, Del, Sep) */
        .numpad .btn.btn-success {
            border-radius: 12px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            height: 64px !important;
            line-height: 1 !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .06) !important;
            transition: all .15s !important;
            width: 100% !important;
        }

        /* Done button */
        .numpad .done {
            background: linear-gradient(135deg, #15803d, #16a34a) !important;
            color: #fff !important;
            border: none !important;
            border-radius: 12px !important;
        }

        .numpad .done:hover {
            opacity: .88 !important;
        }

        /* Cancel button */
        .numpad .cancel {
            background: #fee2e2 !important;
            color: #dc2626 !important;
            border: 1.5px solid #fecaca !important;
            border-radius: 12px !important;
        }

        .numpad .cancel:hover {
            background: #fecaca !important;
        }

        /* Clear button */
        .numpad .clear {
            background: #fef3c7 !important;
            color: #b45309 !important;
            border: 1.5px solid #fde68a !important;
            border-radius: 12px !important;
        }

        .numpad .clear:hover {
            background: #fde68a !important;
        }

        /* Del (backspace) button */
        .numpad .del {
            background: #f1f5f9 !important;
            color: #475569 !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
        }

        .numpad .del:hover {
            background: #e2e8f0 !important;
        }

        /* Sep (titik desimal) */
        .numpad .sep {
            background: #ebf2ff !important;
            color: #2d6bc4 !important;
            border: 1.5px solid #c3d9f8 !important;
            border-radius: 12px !important;
            width: 80px !important;
        }

        /* ══════════════════════════════════════
           MOBILE RESPONSIVE
        ══════════════════════════════════════ */
        @media (max-width: 767px) {
            .vfi-layout {
                grid-template-columns: 1fr !important;
            }

            .page-header-modern {
                padding: 20px 18px 18px;
                border-radius: 14px;
            }

            .header-left h1 {
                font-size: 20px !important;
            }

            .section-card-body {
                padding: 14px !important;
            }

            /* Info dasar — stack tanggal & inspector */
            .info-dasar-grid {
                grid-template-columns: 1fr !important;
            }

            /* Material desc & SN — stack */
            .mat-sn-grid {
                grid-template-columns: 1fr !important;
            }

            /* QTY input lebih kecil di HP */
            .qty-input {
                height: 54px !important;
                font-size: 22px !important;
            }

            /* Result cards OK/NG */
            .result-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .result-card .r-val input {
                font-size: 22px !important;
            }

            .rc-ratio .r-val input {
                font-size: 22px !important;
            }

            .rc-ratio {
                padding: 10px 14px;
            }

            .rc-ratio>i {
                font-size: 28px !important;
            }

            /* NG list table — tombol lebih kecil */
            .ng-btn {
                width: 38px !important;
                height: 38px !important;
                font-size: 20px !important;
            }

            .ng-btn-cell {
                width: 44px !important;
                min-width: 44px !important;
            }

            .ng-count-cell {
                width: 50px !important;
                min-width: 50px !important;
                font-size: 20px !important;
            }

            .ng-name-cell {
                font-size: 12px !important;
                padding: 8px 10px !important;
            }

            #ngList2 {
                max-height: 340px !important;
            }

            /* Action buttons */
            .btn-cancel-action,
            .btn-confirm-action {
                font-size: 14px !important;
                padding: 13px !important;
            }

            /* Numpad lebih kecil di HP */
            .numpad.modal-content {
                width: 300px !important;
            }

            .numpad .btn.btn-info {
                width: 68px !important;
                height: 56px !important;
                font-size: 18px !important;
            }

            .numpad .btn.btn-success {
                height: 56px !important;
            }

            .numpad input[type=text].form-control {
                font-size: 28px !important;
                height: 68px !important;
            }
        }

        @media (max-width: 400px) {
            .numpad.modal-content {
                width: 280px !important;
            }

            .numpad .btn.btn-info {
                width: 60px !important;
                height: 50px !important;
                font-size: 16px !important;
            }

            .numpad table {
                border-spacing: 4px !important;
                padding: 8px !important;
            }
        }

        /* ══════════════════════════════════════
           LOADING OVERLAY
        ══════════════════════════════════════ */
        #loading {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30, 31, 58, .35);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        #loading.show-flex {
            display: flex;
        }

        .loading-box {
            background: #fff;
            border-radius: 20px;
            padding: 36px 48px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .15);
        }

        .loading-spinner {
            width: 42px;
            height: 42px;
            border: 3px solid #e2e8f0;
            border-top-color: #605ca8;
            border-radius: 50%;
            animation: spin .75s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .loading-box p {
            font-size: 13px;
            color: #718096;
            margin: 0;
            font-weight: 600;
        }

        /* ══════════════════════════════════════
           PAGE HEADER
        ══════════════════════════════════════ */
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
            right: -40px;
            top: -40px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .04);
        }

        .page-header-modern::after {
            content: '';
            position: absolute;
            left: 30%;
            bottom: -60px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .03);
        }

        .header-left .badge-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .22);
            color: #c9c6f0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .header-left h1 {
            color: #fff !important;
            font-size: 26px !important;
            font-weight: 700 !important;
            margin: 0 0 4px !important;
            line-height: 1.2 !important;
        }

        .header-left p {
            color: rgba(255, 255, 255, .5);
            font-size: 13px;
            margin: 0;
        }

        /* ══════════════════════════════════════
           SECTION CARDS
        ══════════════════════════════════════ */
        .section-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .06);
            border: 1px solid rgba(0, 0, 0, .05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .section-card-header {
            padding: 14px 20px;
            border-bottom: 1px solid #f0f2f7;
            background: #fafbff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-card-header .dot {
            width: 8px;
            height: 8px;
            background: #605ca8;
            border-radius: 50%;
        }

        .section-card-header h4 {
            font-size: 13px;
            font-weight: 700;
            color: #1a202c;
            margin: 0;
        }

        .section-card-body {
            padding: 18px 20px;
        }

        /* ══════════════════════════════════════
           FORM ELEMENTS
        ══════════════════════════════════════ */
        .form-lbl {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 6px;
        }

        .form-inp {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            color: #2d3748;
            outline: none;
            background: #fafbff;
            transition: border-color .18s, box-shadow .18s;
            box-sizing: border-box;
        }

        .form-inp:focus {
            border-color: #605ca8;
            box-shadow: 0 0 0 3px rgba(96, 92, 168, .12);
        }

        .form-inp[readonly] {
            background: #f7f8fc;
            cursor: default;
        }

        /* ══════════════════════════════════════
           INFO DISPLAY BOXES
        ══════════════════════════════════════ */
        .info-box {
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 14px;
            min-height: 48px;
        }

        .info-box-green {
            background: #dcfce7;
            color: #15803d;
            border: 1.5px solid #bbf7d0;
        }

        .info-box-purple {
            background: #ede9fe;
            color: #5b21b6;
            border: 1.5px solid #ddd6fe;
        }

        .info-box-gray {
            background: #f7f8fc;
            color: #4a5568;
            border: 1.5px solid #e2e8f0;
            font-style: italic;
        }

        .info-box .info-icon {
            font-size: 16px;
            flex-shrink: 0;
        }

        /* ══════════════════════════════════════
           RESULT SUMMARY ROW
        ══════════════════════════════════════ */
        .result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 12px;
        }

        .result-card {
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .result-card .r-lbl {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        .result-card .r-val {
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }

        .rc-ok {
            background: #dcfce7;
            border: 1.5px solid #bbf7d0;
        }

        .rc-ok .r-lbl {
            color: #15803d;
        }

        .rc-ok .r-val {
            color: #15803d;
        }

        .rc-ng {
            background: #fee2e2;
            border: 1.5px solid #fecaca;
        }

        .rc-ng .r-lbl {
            color: #dc2626;
        }

        .rc-ng .r-val {
            color: #dc2626;
        }

        .rc-ratio {
            background: #fff8e1;
            border: 1.5px solid #fde68a;
            border-radius: 12px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rc-ratio .r-lbl {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #b45309;
        }

        .rc-ratio .r-val {
            font-size: 28px;
            font-weight: 800;
            color: #b45309;
            line-height: 1;
        }

        /* ══════════════════════════════════════
           QTY INPUT (large)
        ══════════════════════════════════════ */
        .qty-input {
            width: 100%;
            height: 64px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 28px;
            font-weight: 800;
            text-align: center;
            color: #1a202c;
            background: #fafbff;
            outline: none;
            transition: border-color .18s, box-shadow .18s;
            box-sizing: border-box;
        }

        .qty-input:focus {
            border-color: #605ca8;
            box-shadow: 0 0 0 3px rgba(96, 92, 168, .12);
        }

        /* ══════════════════════════════════════
           NG LIST TABLE
        ══════════════════════════════════════ */
        #ngList2 {
            max-height: 460px;
            overflow-y: auto;
            border-radius: 12px;
        }

        #ngList2::-webkit-scrollbar {
            width: 4px;
        }

        #ngList2::-webkit-scrollbar-thumb {
            background: #e2dff5;
            border-radius: 4px;
        }

        .ng-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ng-table thead th {
            background: #f7f8fc;
            color: #718096;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
            padding: 10px 12px;
            border-bottom: 2px solid #edf0f5;
            text-align: center;
        }

        .ng-table tbody tr {
            border-bottom: 1px solid #f0f2f7;
            transition: background .15s;
        }

        .ng-table tbody tr:last-child {
            border-bottom: none;
        }

        .ng-table tbody tr:hover {
            background: #f5f3ff;
        }

        .ng-table tbody td {
            padding: 0;
            vertical-align: middle;
            text-align: center;
        }

        .ng-name-cell {
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #2d3748;
            text-align: left !important;
        }

        .ng-count-cell {
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #4a4690, #605ca8);
            width: 64px;
            min-width: 64px;
            text-align: center;
            padding: 8px 0;
        }

        /* Plus / Minus buttons */
        .ng-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 10px;
            font-size: 26px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            transition: all .15s;
            flex-shrink: 0;
            margin: 4px;
        }

        .ng-btn-minus {
            background: #fee2e2;
            color: #dc2626;
        }

        .ng-btn-minus:hover {
            background: #fecaca;
            transform: scale(1.06);
        }

        .ng-btn-plus {
            background: #dcfce7;
            color: #15803d;
        }

        .ng-btn-plus:hover {
            background: #bbf7d0;
            transform: scale(1.06);
        }

        .ng-btn-cell {
            padding: 4px;
            width: 56px;
            min-width: 56px;
        }

        /* Row zebra */
        .ng-table tbody tr:nth-child(even) td.ng-name-cell {
            background: #fafbff;
        }

        /* ══════════════════════════════════════
           ACTION BUTTONS
        ══════════════════════════════════════ */
        .btn-cancel-action {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            letter-spacing: .5px;
            background: #fee2e2;
            color: #dc2626;
            border: 2px solid #fecaca;
            transition: all .18s;
        }

        .btn-cancel-action:hover {
            background: #fecaca;
            transform: translateY(-1px);
        }

        .btn-confirm-action {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            letter-spacing: .5px;
            background: linear-gradient(135deg, #15803d, #16a34a);
            color: #fff;
            box-shadow: 0 4px 14px rgba(21, 128, 61, .28);
            transition: all .18s;
        }

        .btn-confirm-action:hover {
            opacity: .88;
            transform: translateY(-1px);
        }

        .btn-confirm-action:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        /* two column layout */
        .vfi-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .vfi-layout {
                grid-template-columns: 1fr;
            }
        }


        /* ARISA compatibility: match index_vfi while preserving original table-based inputs */
        #vfi-modern {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #25314d;
            background: #f5f6fc;
            padding: 14px 18px 26px;
            min-height: calc(100vh - 60px)
        }

        #vfi-modern .vfi-hero {
            background: linear-gradient(125deg, #35315f, #605ca8 60%, #7770c3);
            border-radius: 16px;
            padding: 22px 26px;
            margin-bottom: 18px;
            box-shadow: 0 9px 24px rgba(65, 56, 131, .16);
            color: white;
            position: relative;
            overflow: hidden
        }

        #vfi-modern .vfi-hero small {
            font-size: 11px;
            letter-spacing: 1.4px;
            font-weight: 800;
            color: #dcd9ff
        }

        #vfi-modern .vfi-hero h2 {
            font-size: 25px;
            font-weight: 800;
            color: white;
            margin: 6px 0
        }

        #vfi-modern .vfi-hero p {
            color: #e9e7ff;
            margin: 0;
            font-size: 12px
        }

        #vfi-modern .container-fluid {
            padding: 0 !important
        }

        #vfi-modern .row {
            margin-left: -8px;
            margin-right: -8px;
            padding-left: 0 !important;
            padding-right: 0 !important
        }

        #vfi-modern .row>[class*="col-"] {
            padding-left: 8px !important;
            padding-right: 8px !important
        }

        #vfi-modern .row>.col-md-6,
        #vfi-modern .row>.col-md-5,
        #vfi-modern .row>.col-md-7 {
            margin-bottom: 14px
        }

        #vfi-modern .table {
            background: white;
            border: 1px solid #e5e7f1 !important;
            border-radius: 12px;
            border-collapse: separate;
            border-spacing: 0;
            box-shadow: 0 3px 14px rgba(36, 39, 86, .05);
            overflow: hidden;
            margin-bottom: 12px !important
        }

        #vfi-modern .table th,
        #vfi-modern .table td {
            border-color: #e8eaf3 !important;
            vertical-align: middle !important;
            padding: 10px 9px !important;
            font-size: 13px !important;
            line-height: 1.45
        }

        #vfi-modern .table th,
        #vfi-modern .table td[style*="background-color: #d1d1d1"] {
            background: #f0eefb !important;
            color: #403b7d !important;
            font-weight: 800 !important
        }

        #vfi-modern .table td[style*="background-color: #fca311"] {
            background: #f8f6ff !important;
            color: #403b7d !important;
            font-weight: 750 !important
        }

        #vfi-modern .table td[style*="background-color: #14213d"] {
            background: #eeecfa !important;
            color: #39356d !important;
            font-weight: 750 !important
        }

        #vfi-modern .table td[style*="background-color: #00a65a"] {
            background: #e6f8ef !important;
            color: #18764c !important
        }

        #vfi-modern .table td[style*="background-color: #dd4b39"] {
            background: #fff0ef !important;
            color: #a52d35 !important
        }

        #vfi-modern input:not([type=hidden]):not([type=checkbox]):not([type=radio]),
        #vfi-modern select,
        #vfi-modern textarea {
            border: 1px solid #dfe2ee;
            border-radius: 9px;
            min-height: 38px;
            box-shadow: none;
            background: #fbfbfe;
            color: #29324c;
            max-width: 100%
        }

        #vfi-modern input:focus,
        #vfi-modern select:focus {
            border-color: #7770c3;
            outline: none;
            box-shadow: 0 0 0 3px rgba(96, 92, 168, .12)
        }

        #vfi-modern .btn {
            border-radius: 9px;
            font-weight: 750;
            padding: 8px 13px;
            border: 0;
            transition: background .2s, transform .2s
        }

        #vfi-modern .btn-primary,
        #vfi-modern .btn-info {
            background: #605ca8;
            color: white
        }

        #vfi-modern .btn-success {
            background: #18845a;
            color: white
        }

        #vfi-modern .btn-danger {
            background: #d74e5d;
            color: white
        }

        #vfi-modern .btn-warning {
            background: #e5a331;
            color: #332c20
        }

        #vfi-modern .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(24, 27, 60, .24)
        }

        #vfi-modern .modal-header {
            background: linear-gradient(120deg, #35315f, #605ca8);
            color: #fff;
            border: 0
        }

        #vfi-modern .modal-header .modal-title,
        #vfi-modern .modal-header h4 {
            color: #fff;
            font-weight: 800
        }

        #vfi-modern .modal-footer {
            background: #fafaff;
            border-top: 1px solid #e9e9f2
        }

        #vfi-modern .select2-container {
            max-width: 100%
        }

        #vfi-modern .select2-container--default .select2-selection--single {
            border: 1px solid #dfe2ee;
            border-radius: 9px;
            min-height: 38px;
            background: #fbfbfe
        }

        #vfi-modern #loading {
            background: rgba(35, 34, 73, .46) !important;
            opacity: 1 !important;
            display: flex;
            align-items: center;
            justify-content: center
        }

        #vfi-modern #loading p {
            position: static !important;
            color: white !important;
            margin: 0;
            text-align: center
        }

        #vfi-modern #loading span {
            font-size: 20px !important
        }

        @media(max-width:767px) {
            #vfi-modern {
                padding: 10px
            }

            #vfi-modern .vfi-hero {
                padding: 17px
            }

            #vfi-modern .vfi-hero h2 {
                font-size: 20px
            }

            #vfi-modern .table th,
            #vfi-modern .table td {
                padding: 7px 6px !important;
                font-size: 12px !important
            }
        }
        #vfi-modern .table-bordered,
        #vfi-modern .table-bordered th,
        #vfi-modern .table-bordered td {
            border: 2px solid #14213d !important;
        }
    </style>
@stop
@section('header')
@endsection
@section('content')
    <div id="vfi-modern">
        <div class="vfi-hero"><small>VFI / QUALITY MANAGEMENT</small>
            <h2>Kensa ARISA</h2>
            <p>Inspection dashboard and operational details</p>
        </div>

        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="container-fluid" style="padding-top: 10px;padding-left: 10px;padding-right: 10px">
            <div id="loading"
                style="margin: 0px; padding: 0px; position: fixed; right: 0px; top: 0px; width: 100%; height: 100%; background-color: rgb(0,191,255); z-index: 30001; opacity: 0.8; display: none;">
                <p style="position: absolute; color: White; top: 45%; left: 35%;">
                    <span style="font-size: 40px">Please Wait...<i class="fa fa-spin fa-refresh"></i></span>
                </p>
            </div>
            <input type="hidden" id="start_time" value="">
            <input type="hidden" id="incoming_check_code" value="">

            <div class="row" style="padding-left: 10px; padding-right: 10px;">
                <div class="col-md-6" style="padding-right: 0; padding-left: 0">
                    <table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1">
                        <tbody>
                            <tr>
                                <th
                                    style=" background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;">
                                    Date</th>
                                <th
                                    style=" background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;">
                                    Inspector</th>
                                <th
                                    style=" background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;">
                                    Serial Number</th>
                            </tr>
                            <tr>
                                <td style="background-color: #fca311; color: #14213d; text-align: center; font-size:15px;"
                                    id="date">{{ date('Y-m-d') }}</td>
                                <td style="background-color: #14213d; color: #fff; text-align: center; font-size:15px;"
                                    id="op">{{ $inspector }}</td>
                                <td style="background-color: #fca311; color: #14213d; text-align: center; font-size:15px;"
                                    id="serial_number"></td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
                        <tbody>
                            <tr>
                                <td colspan="2"
                                    style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 20px;font-weight: bold;">
                                    MATERIAL
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <select class="form-control select2" name="material_number" id='material_number'
                                        data-placeholder="Select Material Number" style="width: 100%;"
                                        onchange="selectMaterial(this.value);">
                                        <option value="">Select Material</option>
                                        @foreach ($materials as $material)
                                            <option
                                                value="{{ $material->material_number }} - {{ $material->material_description }}">
                                                {{ $material->material_number }} - {{ $material->material_description }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <!-- <input type="text" class="pull-right" name="material_number" style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d" id="material_number" placeholder="Material Number" onkeyup="checkMaterial(this.value)"> -->
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;">
                                    Material Description
                                </td>
                                <td
                                    style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 15px;">
                                    Vendor
                                </td>
                            </tr>
                            <tr>
                                <td id="material_description"
                                    style="background-color: #fca311; text-align: center; color: #14213d; font-size: 20px;">
                                    -
                                </td>
                                <td id="vendor"
                                    style="background-color: #14213d; text-align: center; color: #fff; font-size: 20px;">
                                    {{ $vendor }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
                        <tbody>
                            <tr>
                                <td
                                    style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 20px;font-weight: bold;">
                                    QTY
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="number" class="pull-right" name="qty_check"
                                        style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                        id="qty_check" placeholder="Quantity Check" onchange="checkQty(this.value);">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
                        <tbody>
                            <tr>
                                <td colspan="2"
                                    style="background-color: #d1d1d1; text-align: center; color: #14213d; padding:0;font-size: 20px;font-weight: bold;width: 50%">
                                    RESULT
                                </td>
                            </tr>
                            <tr>
                                <td
                                    style="background-color: #da96ff; text-align: center; color: #14213d; padding:0;font-size: 20px;font-weight: bold;width: 50%">
                                    QTY OK
                                </td>
                                <td
                                    style="background-color: #ffe06e; text-align: center; color: #14213d; padding:0;font-size: 20px;font-weight: bold;width: 50%">
                                    QTY NG
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <input type="text" class="pull-right" name="total_ok"
                                        style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                        id="total_ok" placeholder="Qty OK" readonly value="0">
                                </td>
                                <td>
                                    <input type="text" class="pull-right" name="total_ng"
                                        style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                        id="total_ng" placeholder="Qty NG" readonly value="0">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2"
                                    style="background-color: #ff8c8c; text-align: center; color: #14213d; padding:0;font-size: 20px;font-weight: bold;width: 50%">
                                    NG RATIO (%)
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <input type="text" class="pull-right" name="ng_ratio"
                                        style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                        id="ng_ratio" placeholder="NG Ratio (%)" readonly value="0">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-md-6" style="padding-right: 0;">
                    <div id="ngList2">
                        <table class="table table-bordered" style="width: 100%; margin-bottom: 2px;" border="1"
                            id="tableNgList">
                            <thead>
                                <tr>
                                    <th style="width: 65%; background-color: rgb(220,220,220); padding:0;font-size: 20px;">
                                        NG Name</th>
                                    <th style="width: 15%; background-color: rgb(220,220,220); padding:0;font-size: 20px;">
                                        Count</th>
                                </tr>
                            </thead>
                            <tbody id="bodyTableNgList">
                                <?php $no = 1; ?>
                                <input type="hidden" name="ng_list_count" id="ng_list_coung"
                                    value="{{ count($ng_lists) }}">
                                @foreach ($ng_lists as $nomor => $ng_list)
                                    <?php if ($no % 2 === 0) {
                                        $color = 'style="background-color: #fffcb7"';
                                    } else {
                                        $color = 'style="background-color: #ffd8b7"';
                                    }
                                    ?>
                                    <input type="hidden" id="loop" value="{{ $loop->count }}">
                                    <tr <?php echo $color; ?>>
                                        <td id="ng{{ $nomor + 1 }}" style="font-size: 20px;">{{ $ng_list->ng_name }}
                                        </td>
                                        <td><input type="number"
                                                style="font-weight: bold; font-size: 45px; background-color: rgb(100,100,100); color: yellow;width: 100%;text-align: center;"
                                                id="count{{ $nomor + 1 }}" value="0"
                                                onkeyup="checkQtyNg(this.value,this.id)" placeholder="0"></td>
                                    </tr>
                                    <?php $no += 1; ?>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-md-6"
                            style="padding: 0px;padding-top: 10px;padding-right: 5px;padding-left: 10px">
                            <button class="btn btn-danger" id="btn_cancel" onclick="cancelAll()"
                                style="font-size: 25px;font-weight: bold;width: 100%">
                                CANCEL
                            </button>
                        </div>
                        <div class="col-md-6"
                            style="padding: 0px;padding-top: 10px;padding-left: 5px;padding-right: 10px">
                            <button class="btn btn-success" id="btn_confirm" onclick="confirmNgLog()"
                                style="font-size: 25px;font-weight: bold;width: 100%">
                                CONFIRM
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade vfi-modern-modal" id="modalNg">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header"><button type="button" class="vfi-x" aria-label="Close"
                            onclick="if(window.jQuery && jQuery.fn.modal){jQuery(this).closest(\'.modal\').modal(\'hide\');}else{this.closest(\'.modal\').style.display=\'none\';}">&times;</button>
                        <div class="modal-body table-responsive no-padding">
                            <h4 id="ng_name"
                                style="width: 100%;background-color: #fca311;font-size: 25px;font-weight: bold;padding: 5px;text-align: center;color: #14213d">
                            </h4>
                            <table class="table table-bordered" style="width: 100%; margin-bottom: 5px;border: 0">
                                <tbody>
                                    <tr>
                                        <td
                                            style="background-color: #14213d; text-align: center; color: #fff; padding:0;font-size: 20px;font-weight: bold;">
                                            QTY
                                        </td>
                                        <td
                                            style="background-color: #14213d; text-align: center; color: #fff; padding:0;font-size: 20px;font-weight: bold;">
                                            Status
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="number" class="pull-right numpad" name="qty_ng"
                                                style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                                id="qty_ng" placeholder="Qty NG">
                                        </td>
                                        <td>
                                            <select name="status_ng"
                                                style="height: 50px;font-size: 2vw;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                                id="status_ng" data-placeholder="Status NG">
                                                <option value="-">Pilih Status NG</option>
                                                <option value="Repair">Repair</option>
                                                <option value="Scrap">Scrap</option>
                                                <option value="Return">Return</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"
                                            style="background-color: #14213d; text-align: center; color: #fff; padding:0;font-size: 20px;font-weight: bold;">
                                            Note
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="2">
                                            <textarea type="text" class="pull-right" name="note_ng"
                                                style="height: 50px;font-size: 20px;width: 100%;text-align: center;vertical-align: middle;color: #14213d"
                                                id="note_ng" placeholder="Note"></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div style="padding-top: 10px">
                                <button id="confNg"
                                    style="width: 100%; margin-top: 10px; font-size: 3vw; padding:0; font-weight: bold; border-color: black; color: white;"
                                    onclick="confNgTemp()" class="btn btn-success">CONFIRM</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade vfi-modern-modal" id="record-modal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header"><button type="button" class="vfi-x" aria-label="Close"
                            onclick="if(window.jQuery && jQuery.fn.modal){jQuery(this).closest(\'.modal\').modal(\'hide\');}else{this.closest(\'.modal\').style.display=\'none\';}">&times;</button>
                        <center style="background-color: #ffc654;padding: 5px">
                            <h4 class="modal-title" id="myModalLabel" style="font-weight: bold;"></h4>
                        </center>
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
                                        <input type="text" class="form-control datepicker" id="date_from"
                                            name="date_from" placeholder="Select Date From" autocomplete="off">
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
                                        <input type="text" class="form-control datepicker"
                                            id="date_to"name="date_to" placeholder="Select Date To" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 col-md-offset-3">
                                <span style="font-weight: bold;">Vendor</span>
                                <div class="form-group">

                                    <input type="text" name="vendor" id="vendor_choose"
                                        style="color: black !important" hidden>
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
                                        <button class="btn btn-primary col-sm-14"
                                            onclick="fetchDetailRecord()">Search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" style="overflow-x: scroll;">
                            <table class="table table-bordered" id="tableDetail">
                                <thead
                                    style="border-bottom:3px solid black;border-top:3px solid black;background-color:#cddc39">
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
    <script src="<?php echo e(url('js/jquery.numpad.js')); ?>"></script>
    <script src="{{ url('js/jquery.gritter.min.js') }}"></script>
    <!-- <script src="{{ url('js/jqbtk.js') }}"></script> -->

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

        $.fn.numpad.defaults.gridTpl = '<table class="table modal-content" style="align-items:left"></table>';
        $.fn.numpad.defaults.backgroundTpl = '<div class="modal-backdrop in" style="opacity:.5"></div>';
        $.fn.numpad.defaults.displayTpl =
            '<input type="text" class="form-control" style="font-size:1.5vw; height: 50px;width:100%"/>';
        $.fn.numpad.defaults.buttonNumberTpl =
            '<button type="button" class="btn btn-primary" style="font-size:1.5vw; width:40px;background-color:#b5ffa8;color:black"></button>';
        $.fn.numpad.defaults.buttonFunctionTpl =
            '<button type="button" class="btn" style="font-size:1.5vw; width: 100%;background-color:#ffb84d;color:black"></button>';
        $.fn.numpad.defaults.onKeypadCreate = function() {
            $(this).find('.done').addClass('btn-primary');
        };

        jQuery(document).ready(function() {
            $('body').addClass('sidebar-collapse');
            // $('#modalOperator').modal('show');
            // $('#modalOperator').modal('show');

            // $('#modalOperator').on('shown.bs.modal', function () {
            // 	$('#operator').focus();
            // });
            // $("#operator").val('');
            // $("#operator").focus();
            $('.datepicker').datepicker({
                <?php $tgl_max = date('Y-m-d'); ?>
                autoclose: true,
                format: "yyyy-mm-dd",
                todayHighlight: true,
                endDate: '<?php echo $tgl_max; ?>'
            });
            cancelAll();

            $('.select2').select2({
                minimumInputLength: 3
            });

            $('.numpad').numpad({
                hidePlusMinusButton: true,
                decimalSeparator: '.'
            });

            $('.numpad2').numpad({
                hidePlusMinusButton: true,
                decimalSeparator: '.'
            });
            // $('#invoice').keyboard({
            //        usePreview: false,
            //        change: function(e, kb) {
            //          table.search(kb.el.value).draw();
            //        }
            //      });
            // $('#material_number').keyboard({
            //        usePreview: false,
            //        change: function(e, kb) {
            //          table.search(kb.el.value).draw();
            //        }
            //      });
            // $('#note_ng').keyboard({
            //        usePreview: false,
            //        change: function(e, kb) {
            //          table.search(kb.el.value).draw();
            //        }
            //      });
            // $('#ng_search').keyboard();
            ng_list();
            updateKensaCode();
        });

        function cancelAll() {
            $('#material_number').val('').trigger('change.select2');
            $('#material_description').html('-');
            $('#qty_check').val('');
            $('#total_ok').val('0');
            $('#total_ng').val('0');
            $('#ng_ratio').val('0');
            var jumlah_ng = '{{ $nomor + 1 }}';
            for (var i = 1; i <= jumlah_ng; i++) {
                // for (var j = 0; j < ng_name.length; j++ ) {
                $('#count' + i).val('');
                // }
            }
            // updateKensaCode();
        }

        var audio_error = new Audio('{{ url('sounds/error.mp3') }}');

        // $('#operator').keydown(function(event) {
        // 	if (event.keyCode == 13 || event.keyCode == 9) {
        // 		// if($("#operator").val().length >= 8){
        // 			// var data = {
        // 			// 	employee_id : $("#operator").val(),
        // 			// }
        // 			updateKensaCode();
        // 			$('#modalOperator').modal('hide');
        // 			$('#op').html($('#operator').val());
        // 		// }
        // 		// else{
        // 		// 	// openErrorGritter('Error!', 'Employee ID Invalid.');
        // 		// 	audio_error.play();
        // 		// 	$("#operator").val("");
        // 		// }			
        // 	}
        // });

        function updateKensaCode() {
            $.get('{{ url('fetch/kensa/serial_number/arisa') }}', function(result, status, xhr) {
                if (result.status) {
                    $('#serial_number').html(result.serial_number);
                    // 		$('#op2').html(result.employee.name);
                    // 		$('#employee_id').val(result.employee.employee_id);
                } else {
                    audio_error.play();
                    openErrorGritter('Error', result.message);
                    $('#operator').val('');
                }
            });
        }

        function selectMaterial(material) {
            var material_number = material.split(' - ')[0];
            var material_description = material.split(' - ')[1];
            $('#material_description').html(material_description);
        }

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
            var qty_ng = 0;
            var jumlah_ng = '{{ $nomor + 1 }}';
            for (var i = 1; i <= jumlah_ng; i++) {
                if ($('#count' + i).val() != 0) {
                    qty_ng = qty_ng + parseInt($('#count' + i).val());
                }
            }
            var total_ok = value - qty_ng;
            $('#total_ok').val(total_ok);
            $('#total_ng').val(qty_ng);
            $('#ng_ratio').val(((qty_ng / value) * 100).toFixed(1));
        }

        function plus(id) {
            var count = $('#count' + id).text();
            if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
                openErrorGritter('Error!', 'Isi Semua Data.');
            } else {
                $('#total_ok').val(parseInt($('#total_ok').val()) - 1);
                $('#total_ng').val(parseInt($('#total_ng').val()) + 1);
                $('#ng_ratio').val(((parseInt($('#total_ng').val()) / parseInt($('#qty_check').val())) * 100).toFixed(1));
                $('#count' + id).text(parseInt(count) + 1);
            }
        }

        function minus(id) {
            var count = $('#count' + id).text();
            if ($('#material_description').text() == "-" || $('#qty_check').val() == "") {
                openErrorGritter('Error!', 'Isi Semua Data.');
            } else {
                if (count > 0) {
                    $('#total_ok').val(parseInt($('#total_ok').val()) + 1);
                    $('#total_ng').val(parseInt($('#total_ng').val()) - 1);
                    $('#ng_ratio').val(((parseInt($('#total_ng').val()) / parseInt($('#qty_check').val())) * 100).toFixed(
                        1));
                    $('#count' + id).text(parseInt(count) - 1);
                }
            }
        }

        function checkQtyNg(value, id) {
            var qty_check = $('#qty_check').val();
            var qty_ng = 0;
            var jumlah_ng = '{{ $nomor + 1 }}';
            for (var i = 1; i <= jumlah_ng; i++) {
                if ($('#count' + i).val() != 0) {
                    qty_ng = qty_ng + parseInt($('#count' + i).val());
                }
            }
            var total_ok = qty_check - qty_ng;
            $('#total_ok').val(total_ok);
            $('#total_ng').val(qty_ng);
            $('#ng_ratio').val(((qty_ng / qty_check) * 100).toFixed(1));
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
            var month = addZero(d.getMonth() + 1);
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
                openErrorGritter('Error!', 'Isi Semua Data.');
            } else {
                var material_number = $('#material_number').val().split(' - ')[0];
                var material_description = $('#material_number').val().split(' - ')[1];
                var qty_check = $('#qty_check').val();
                var total_ok = $('#total_ok').val();
                var total_ng = $('#total_ng').val();
                var ng_ratio = $('#ng_ratio').val();
                var serial_number = $('#serial_number').text();
                var inspector = $('#op').text();
                $('#btn_confirm').prop('disabled', true);

                var ng_name = [];
                var ng_qty = [];
                var jumlah_ng = '{{ $nomor + 1 }}';
                for (var i = 1; i <= jumlah_ng; i++) {
                    if ($('#count' + i).val() != '') {
                        ng_name.push($('#ng' + i).text());
                        ng_qty.push($('#count' + i).val());
                    }
                }

                var data = {
                    material_number: material_number,
                    material_description: material_description,
                    qty_check: qty_check,
                    total_ok: total_ok,
                    total_ng: total_ng,
                    serial_number: serial_number,
                    ng_ratio: ng_ratio,
                    inspector: inspector,
                    ng_name: ng_name,
                    ng_qty: ng_qty,
                    jumlah_ng: jumlah_ng,
                }

                $.post('{{ url('index/kensa/arisa/confirm') }}', data, function(result, status, xhr) {
                    if (result.status) {
                        cancelAll();
                        updateKensaCode();
                        openSuccessGritter('Success!', result.message);
                        $('#loading').hide();
                        $('#btn_confirm').removeAttr('disabled');
                    } else {
                        openErrorGritter('Error!', result.message);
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
