@extends('layouts.master')
@section('styles')
    <link href="<?php echo e(url('css/jquery.numpad.css')); ?>" rel="stylesheet">
    <link href="{{ url('css/jquery.gritter.css') }}" rel="stylesheet">
    <link href="{{ url('css/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('css/buttons.dataTables.min.css') }}">
    <style type="text/css">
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

        #ngList {
            height: 450px;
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
            padding-bottom: 0px;
        }

        .datepicker-days>table>thead,
        .datepicker-days>table>thead>tr>th,
        .datepicker-months>table>thead>tr>th,
        .datepicker-years>table>thead>tr>th,
        .datepicker-decades>table>thead>tr>th,
        .datepicker-centuries>table>thead>tr>th {
            background-color: white;
            color: #696969 !important;
        }

        .dataTables_filter,
        .dataTables_info {
            color: white;
        }

        /* CRESTEC VFI modern UI, scoped to page and modal; keep original field IDs. */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        body {
            background: #f2f4fa !important
        }

        .content-wrapper {
            background: #f2f4fa !important;
            color: #29344b !important;
            font-weight: 400 !important
        }

        #vfi-modern {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            color: #2b3650;
            padding: 14px 18px 28px;
            min-height: 85vh
        }

        #vfi-modern * {
            box-sizing: border-box
        }

        #vfi-modern .vfi-hero {
            background: linear-gradient(112deg, #302d55, #4e478f 64%, #6861b3);
            border-radius: 16px;
            padding: 20px 24px;
            margin: 0 0 16px;
            color: #fff;
            box-shadow: 0 9px 26px rgba(48, 45, 85, .16)
        }

        #vfi-modern .vfi-hero small {
            font-size: 11px;
            color: #e7e3ff;
            font-weight: 800;
            letter-spacing: 1.1px
        }

        #vfi-modern .vfi-hero h2 {
            font-size: 24px !important;
            color: #fff !important;
            font-weight: 800 !important;
            margin: 5px 0 !important
        }

        #vfi-modern .vfi-hero p {
            font-size: 12px;
            color: #e7e3ff;
            margin: 0
        }

        #vfi-modern .container-fluid {
            padding: 0 !important;
            min-height: 0 !important
        }

        #vfi-modern .row {
            margin-left: -6px !important;
            margin-right: -6px !important
        }

        #vfi-modern .row>[class*="col-"] {
            padding-left: 6px !important;
            padding-right: 6px !important
        }

        #vfi-modern .card,
        #vfi-modern .vfi-panel {
            background: #fff !important;
            border: 1px solid #e5e9f4 !important;
            border-radius: 14px !important;
            box-shadow: 0 4px 18px rgba(39, 42, 80, .07) !important;
            margin-bottom: 14px !important;
            overflow: visible !important
        }

        #vfi-modern .card-body {
            padding: 14px !important
        }

        #vfi-modern .vfi-panel {
            padding: 14px !important
        }

        #vfi-modern .vfi-panel-heading {
            font-size: 13px;
            font-weight: 800;
            color: #403b7d;
            background: #f8f9fd;
            border-bottom: 1px solid #e7eaf4;
            margin: -14px -14px 14px;
            padding: 12px 15px;
            border-radius: 14px 14px 0 0
        }

        #vfi-modern .vfi-panel-heading:before {
            content: '';
            display: inline-block;
            width: 9px;
            height: 9px;
            background: #625bad;
            border-radius: 50%;
            margin-right: 9px
        }

        #vfi-modern h3,
        #vfi-modern h4 {
            color: #403b7d !important;
            font-weight: 800 !important
        }

        #vfi-modern label {
            color: #586582 !important;
            font-size: 12px;
            font-weight: 700
        }

        #vfi-modern input:not([type=radio]):not([type=checkbox]):not([type=hidden]),
        #vfi-modern select,
        #vfi-modern textarea,
        #vfi-modern .form-control {
            border: 1px solid #dce2ef !important;
            border-radius: 8px !important;
            background: #fafbff;
            color: #273650 !important;
            min-height: 36px;
            max-width: 100%
        }

        #vfi-modern input:focus,
        #vfi-modern .form-control:focus {
            border-color: #7169bd !important;
            box-shadow: 0 0 0 3px rgba(98, 91, 173, .12) !important;
            outline: 0
        }

        #vfi-modern input[readonly] {
            background: #f0effa !important
        }

        #vfi-modern .select2-container {
            width: 100% !important;
            max-width: 100%
        }

        #vfi-modern .select2-selection {
            border: 1px solid #dce2ef !important;
            border-radius: 8px !important;
            min-height: 37px !important;
            background: #fafbff !important
        }

        #vfi-modern .input-group-addon {
            background: #625bad !important;
            color: #fff !important;
            border-color: #625bad !important;
            padding: 9px 12px !important
        }

        #vfi-modern .btn {
            border-radius: 8px !important;
            font-weight: 700 !important;
            padding: 8px 13px !important;
            box-shadow: none !important
        }

        #vfi-modern .btn-primary,
        #vfi-modern .btn-success {
            background: #625bad !important;
            border-color: #625bad !important;
            color: #fff !important
        }

        #vfi-modern .btn-primary:hover,
        #vfi-modern .btn-success:hover {
            background: #4e478f !important;
            border-color: #4e478f !important
        }

        #vfi-modern .btn-danger {
            background: #df5966 !important;
            border-color: #df5966 !important;
            color: #fff !important
        }

        #vfi-modern .btn-warning {
            background: #f3bb50 !important;
            border-color: #f3bb50 !important;
            color: #362f4c !important
        }

        #vfi-modern table.table {
            width: 100% !important;
            color: #344159 !important;
            font-size: 12px !important;
            border: 0 !important;
            border-collapse: separate !important;
            border-spacing: 0 !important
        }

        #vfi-modern table.table thead th,
        #vfi-modern table.table thead th[style],
        #vfi-modern table.table thead td {
            background: #f0eefb !important;
            color: #403b7d !important;
            border: 0 !important;
            border-bottom: 2px solid #dcd8f3 !important;
            padding: 10px 9px !important;
            vertical-align: middle !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            white-space: nowrap;
            text-align: center !important
        }

        #vfi-modern table.table tbody td,
        #vfi-modern table.table tbody td[style] {
            border: 0 !important;
            border-bottom: 1px solid #e9edf5 !important;
            padding: 9px 8px !important;
            vertical-align: middle !important;
            color: #344159 !important;
            font-size: 12px !important
        }

        #vfi-modern table.table tbody tr:nth-child(odd) {
            background: #f8f9fd
        }

        #vfi-modern table.table tbody tr:hover {
            background: #f0eefb
        }

        #vfi-modern .dataTables_wrapper {
            width: 100%;
            overflow: visible !important;
            color: #485772 !important
        }

        #vfi-modern .dataTables_wrapper .dt-buttons {
            float: left;
            margin: 0 0 12px;
            overflow: visible !important
        }

        #vfi-modern .dataTables_wrapper .dataTables_filter {
            float: right;
            margin: 0 0 12px;
            color: #485772 !important
        }

        #vfi-modern .dataTables_wrapper .dataTables_filter input {
            background: #fafbff !important;
            border: 1px solid #dce2ef !important;
            border-radius: 8px !important;
            padding: 7px 10px !important
        }

        #vfi-modern .dataTables_wrapper .dataTables_info,
        #vfi-modern .dataTables_wrapper .dataTables_length {
            color: #56627b !important
        }

        #vfi-modern .dataTables_wrapper .dt-button {
            border: 1px solid #dce2ef !important;
            background: #fff !important;
            color: #344159 !important;
            border-radius: 7px !important;
            padding: 7px 12px !important;
            margin-right: 5px !important;
            font-weight: 700 !important
        }

        #vfi-modern .dataTables_wrapper .buttons-copy {
            background: #625bad !important;
            color: #fff !important
        }

        #vfi-modern .dataTables_wrapper .buttons-print {
            background: #f3bb50 !important;
            color: #352e4b !important
        }

        .dt-button-collection {
            z-index: 31000 !important;
            background: #fff !important;
            box-shadow: 0 12px 30px rgba(30, 29, 63, .2) !important
        }

        #vfi-modern .dataTables_paginate .paginate_button.current {
            background: #625bad !important;
            color: #fff !important
        }

        #vfi-modern #loading {
            background: rgba(35, 33, 72, .4) !important;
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
            color: #403b7d !important;
            box-shadow: 0 12px 35px #18173330;
            white-space: nowrap
        }

        #vfi-modern #loading p span {
            font-size: 18px !important;
            color: #403b7d !important;
            font-weight: 800
        }

        #vfi-modern #container,
        #vfi-modern #container1,
        #vfi-modern #container2 {
            background: #fff !important;
            border: 1px solid #e5e9f4 !important;
            border-radius: 14px !important;
            box-shadow: 0 5px 20px #252a4612;
            padding: 9px !important;
            max-height: none !important
        }

        #vfi-modern #ngList,
        #vfi-modern #ngList2 {
            height: auto !important;
            max-height: 57vh;
            overflow: auto !important;
            border: 1px solid #e5e9f4;
            border-radius: 11px;
            background: #fff
        }

        #vfi-modern #tableNgList thead th {
            font-size: 12px !important
        }

        #vfi-modern #tableNgList td[id="minus"],
        #vfi-modern #tableNgList td[id="plus"] {
            font-size: 22px !important;
            font-weight: 800 !important;
            cursor: pointer !important;
            background: #efedfb !important;
            color: #514a96 !important;
            text-align: center !important
        }

        #vfi-modern #tableNgList td[id="minus"] {
            background: #fff0f0 !important;
            color: #c74350 !important
        }

        #vfi-modern #tableNgList input[id^="count_"] {
            font-size: 19px !important;
            max-width: 105px;
            margin: auto;
            text-align: center !important;
            min-height: 38px !important
        }

        #vfi-modern #btn_cancel,
        #vfi-modern #btn_confirm {
            font-size: 17px !important;
            min-height: 48px !important
        }

        #vfi-modern .containers {
            font-size: 13px !important;
            font-weight: 700;
            min-height: 28px;
            margin-bottom: 5px
        }

        #vfi-modern .containers .checkmark {
            width: 20px;
            height: 20px
        }

        #vfi-modern .containers .checkmark:after {
            top: 6px;
            left: 6px
        }

        #vfi-modern .containers input:checked[value="OK"]~.checkmark {
            background: #22a47a !important
        }

        #vfi-modern .containers input:checked[value="NG"]~.checkmark {
            background: #df5966 !important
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

        /* All Bootstrap modals are portaled to body to prevent backdrop stacking conflicts. */
        body>.modal-backdrop {
            z-index: 1040 !important
        }

        body>.modal {
            z-index: 1060 !important
        }

        body>.modal .modal-dialog {
            position: relative;
            z-index: 1061 !important;
            width: calc(100% - 28px);
            max-width: 1180px;
            margin: 28px auto
        }

        body>.modal .modal-content {
            position: relative;
            z-index: 1062 !important;
            opacity: 1 !important;
            background: #fff !important;
            border: 0 !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 60px rgba(27, 28, 63, .24) !important;
            overflow: visible !important
        }

        body>.modal .modal-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            background: linear-gradient(110deg, #302d55, #625baa) !important;
            color: #fff !important;
            border: 0 !important;
            border-radius: 16px 16px 0 0 !important;
            padding: 15px 20px !important;
            min-height: 55px
        }

        body>.modal .modal-header .modal-title,
        body>.modal .modal-header span {
            color: #fff !important;
            font-size: 17px !important;
            font-weight: 800 !important
        }

        body>.modal .modal-body {
            background: #fff !important;
            color: #344159 !important;
            padding: 18px !important;
            overflow: visible !important
        }

        body>.modal .modal-footer {
            background: #fafbff !important;
            border-top: 1px solid #e9edf5 !important;
            border-radius: 0 0 16px 16px !important;
            padding: 12px 18px !important
        }

        body>.modal .modal-footer .btn {
            border-radius: 8px !important;
            padding: 9px 17px !important
        }

        body>.modal .vfi-x {
            border: 0;
            background: #ffffff25;
            color: #fff;
            font-size: 24px;
            line-height: 1;
            border-radius: 8px;
            cursor: pointer;
            padding: 4px 10px
        }

        body>.modal #judul_detail {
            font-size: 17px !important;
            color: #403b7d !important;
            font-weight: 800 !important;
            text-align: left !important;
            margin: 0 0 14px !important
        }

        body>.modal #bodyDetail {
            float: none !important;
            width: 100% !important;
            padding: 0 !important
        }

        body>.modal table {
            font-size: 12px !important;
            width: 100% !important;
            border-collapse: separate !important;
            border-spacing: 0 !important
        }

        body>.modal table thead th,
        body>.modal table thead th[style] {
            background: #f0eefb !important;
            color: #403b7d !important;
            border: 0 !important;
            border-bottom: 2px solid #dcd8f3 !important;
            padding: 11px 9px !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            white-space: nowrap
        }

        body>.modal table tbody td,
        body>.modal table tbody td[style] {
            border: 0 !important;
            border-bottom: 1px solid #e9edf5 !important;
            padding: 9px !important;
            color: #344159 !important
        }

        body>.modal table tbody tr:nth-child(odd) {
            background: #f8f9fd
        }

        body>.modal .dataTables_wrapper {
            overflow: visible !important;
            color: #485772 !important
        }

        body>.modal .dataTables_wrapper .dt-buttons {
            float: left;
            margin-bottom: 12px
        }

        body>.modal .dataTables_wrapper .dataTables_filter {
            float: right;
            margin-bottom: 12px;
            color: #485772 !important
        }

        body>.modal .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #dce2ef !important;
            border-radius: 8px !important;
            background: #fafbff !important;
            padding: 7px 10px !important
        }

        body>.modal #tableDetailTotal {
            border-spacing: 0 7px !important
        }

        body>.modal #tableDetailTotal td {
            background: #f0eefb !important;
            color: #403b7d !important;
            border: 0 !important;
            padding: 12px !important;
            font-weight: 800 !important
        }

        body>.modal #tableDetailTotal tr:first-child td {
            background: #fff0ef !important;
            color: #b42337 !important
        }

        body>.modal #tableDetailTotal tr:last-child td {
            background: #fff6dc !important;
            color: #995e0b !important
        }

        body>.modal-backdrop.show,
        body>.modal-backdrop.in {
            opacity: .45 !important
        }

        @media(max-width:767px) {
            #vfi-modern {
                padding: 9px
            }

            #vfi-modern .vfi-hero {
                padding: 17px
            }

            #vfi-modern .vfi-hero h2 {
                font-size: 20px !important
            }

            body>.modal .modal-dialog {
                width: calc(100% - 14px) !important;
                margin: 9px auto !important
            }

            body>.modal .dataTables_wrapper .dt-buttons,
            body>.modal .dataTables_wrapper .dataTables_filter {
                float: none !important;
                text-align: left !important
            }
        }

        /* Index VFI visual language, scoped to CRESTEC */
        #vfi-modern {
            padding: 0 20px 26px !important;
            max-width: 1500px;
            margin: auto;
            font-family: 'Plus Jakarta Sans', sans-serif
        }

        #vfi-modern .page-header-modern {
            background: linear-gradient(135deg, #2d2b4e, #4a4690 50%, #605ca8);
            padding: 25px 32px;
            margin: 24px 0;
            border-radius: 18px;
            color: #fff;
            position: relative;
            overflow: hidden
        }

        #vfi-modern .page-header-modern:after {
            content: '';
            position: absolute;
            right: -40px;
            top: -45px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: #ffffff0b
        }

        #vfi-modern .badge-tag {
            display: inline-block;
            padding: 5px 13px;
            border: 1px solid #ffffff35;
            border-radius: 30px;
            background: #ffffff1d;
            color: #ddd9ff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px
        }

        #vfi-modern .page-header-modern h1 {
            color: #fff !important;
            font-size: 25px !important;
            font-weight: 800 !important;
            margin: 9px 0 5px !important
        }

        #vfi-modern .page-header-modern p {
            color: #e0def5;
            margin: 0;
            font-size: 12px
        }

        #vfi-modern .vfi-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 18px;
            align-items: start
        }

        #vfi-modern .section-card {
            background: white;
            border: 1px solid #e9edf5;
            border-radius: 16px;
            box-shadow: 0 3px 15px #2220440c;
            margin-bottom: 16px;
            overflow: visible
        }

        #vfi-modern .section-card-header {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 14px 18px;
            background: #fafbff;
            border-bottom: 1px solid #edf0f7;
            border-radius: 16px 16px 0 0
        }

        #vfi-modern .section-card-header .dot {
            height: 8px;
            width: 8px;
            background: #605ca8;
            border-radius: 50%
        }

        #vfi-modern .section-card-header h4 {
            margin: 0 !important;
            font-size: 13px !important;
            font-weight: 800 !important;
            color: #242442 !important
        }

        #vfi-modern .section-card-body {
            padding: 16px 18px
        }

        #vfi-modern .form-lbl {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #65718b;
            text-transform: uppercase;
            margin: 0 0 7px
        }

        #vfi-modern .form-inp,
        #vfi-modern .form-control {
            min-height: 42px !important;
            border-radius: 10px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #fafbff !important;
            font-size: 14px !important;
            color: #29344b !important;
            padding: 8px 12px !important
        }

        #vfi-modern .form-inp:focus,
        #vfi-modern .form-control:focus {
            border-color: #605ca8 !important;
            box-shadow: 0 0 0 3px #605ca81c !important
        }

        #vfi-modern .info-box {
            min-height: 45px;
            border-radius: 10px;
            padding: 12px 14px;
            font-weight: 700;
            font-size: 14px;
            background: #f5f3ff;
            color: #504a92;
            border: 1px solid #e5dfff
        }

        #vfi-modern .info-box-green {
            background: #dcfce7;
            color: #15803d;
            border-color: #bbf7d0
        }

        #vfi-modern .result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin: 12px 0
        }

        #vfi-modern .result-card {
            border-radius: 12px;
            padding: 12px 14px;
            text-align: center
        }

        #vfi-modern .rc-ok {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #15803d
        }

        #vfi-modern .rc-ng {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626
        }

        #vfi-modern .rc-ratio {
            background: #fff8e1;
            border: 1px solid #fde68a;
            color: #a66a0b;
            border-radius: 12px;
            padding: 13px 16px
        }

        #vfi-modern .r-lbl {
            display: block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .6px;
            margin-bottom: 7px
        }

        #vfi-modern .r-val input {
            width: 100%;
            border: 0 !important;
            background: transparent !important;
            text-align: center;
            font-size: 27px !important;
            font-weight: 800 !important;
            color: inherit !important;
            height: 40px !important
        }

        #vfi-modern .qty-input {
            height: 62px !important;
            font-size: 27px !important;
            font-weight: 800 !important;
            text-align: center !important
        }

        #vfi-modern .ng-table thead th {
            background: #f0eefb !important;
            color: #403b7d !important;
            font-size: 11px !important;
            font-weight: 800 !important;
            padding: 12px 9px !important;
            border-bottom: 2px solid #dcd8f3 !important
        }

        #vfi-modern .ng-table tbody td {
            padding: 8px !important;
            border-bottom: 1px solid #e9edf5 !important;
            background: transparent !important;
            color: #344159 !important;
            font-size: 13px !important
        }

        #vfi-modern .ng-table tbody tr:nth-child(odd) {
            background: #f8f9fd !important
        }

        #vfi-modern .ng-table .ng-name-cell {
            text-align: left !important;
            font-weight: 600
        }

        #vfi-modern .ng-table .ng-btn-cell {
            width: 56px
        }

        #vfi-modern .ng-btn {
            border: 0;
            border-radius: 10px;
            font-size: 23px;
            font-weight: 800;
            width: 42px;
            height: 42px;
            cursor: pointer
        }

        #vfi-modern .ng-btn-minus {
            background: #fee2e2;
            color: #dc2626
        }

        #vfi-modern .ng-btn-plus {
            background: #dcfce7;
            color: #15803d
        }

        #vfi-modern .ng-table input[id^='count_'] {
            max-width: 85px;
            text-align: center;
            font-size: 19px !important;
            font-weight: 800 !important;
            margin: auto
        }

        #vfi-modern #ngList {
            max-height: 580px !important;
            height: 580px !important;
            overflow-y: auto !important;
            overflow-x: auto !important;
            border: 0 !important
        }

        #vfi-modern .action-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 15px
        }

        #vfi-modern .btn-cancel-action,
        #vfi-modern .btn-confirm-action {
            width: 100%;
            border-radius: 12px;
            border: 0;
            padding: 15px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer
        }

        #vfi-modern .btn-cancel-action {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca
        }

        #vfi-modern .btn-confirm-action {
            background: linear-gradient(135deg, #15803d, #16a34a);
            color: white
        }

        #vfi-modern .sampling-table-wrap {
            overflow-x: auto;
            max-width: 100%;
            border-radius: 10px
        }

        #vfi-modern .sampling-table-wrap table {
            min-width: 1000px
        }

        #vfi-modern .sampling-table-wrap table thead th {
            background: #f0eefb !important;
            color: #403b7d !important;
            white-space: normal !important
        }

        #vfi-modern .sampling-notes {
            background: #f7f8fd;
            padding: 15px 18px;
            border-radius: 12px;
            line-height: 1.8;
            color: #495671
        }

        #vfi-modern .select2-container .select2-selection--single {
            min-height: 42px !important;
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important;
            background: #fafbff !important
        }

        #vfi-modern .select2-selection__rendered {
            line-height: 40px !important
        }

        #vfi-modern .select2-selection__arrow {
            height: 40px !important
        }

        body>.modal .modal-header {
            background: linear-gradient(135deg, #2d2b4e, #605ca8) !important;
            color: #fff !important
        }

        body>.modal table thead th {
            background: #f0eefb !important;
            color: #403b7d !important
        }

        @media(max-width:900px) {
            #vfi-modern .vfi-layout {
                grid-template-columns: 1fr
            }

            #vfi-modern {
                padding: 0 10px 20px !important
            }

            #vfi-modern .page-header-modern {
                padding: 20px
            }

            #vfi-modern .page-header-modern h1 {
                font-size: 21px !important
            }
        }


        /* CRESTEC index: aligned two-column fields and 2x2 quantities */
        #vfi-modern .crestec-info-grid,
        #vfi-modern .crestec-qty-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 13px
        }

        #vfi-modern .crestec-info-grid>div,
        #vfi-modern .crestec-qty-grid>div {
            min-width: 0
        }

        #vfi-modern .crestec-wide {
            grid-column: 1/-1
        }

        #vfi-modern .crestec-info-grid input,
        #vfi-modern .crestec-info-grid .select2-container {
            width: 100% !important;
            max-width: 100%
        }

        #vfi-modern .crestec-stat {
            border-radius: 12px;
            padding: 13px 15px;
            border: 1.5px solid #e2e8f0;
            min-width: 0;
            text-align: center
        }

        #vfi-modern .crestec-stat .r-lbl {
            display: block;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .4px;
            margin-bottom: 9px
        }

        #vfi-modern .crestec-stat input {
            display: block;
            float: none !important;
            width: 100% !important;
            max-width: 100% !important;
            height: 45px !important;
            min-height: 45px !important;
            border-radius: 9px !important;
            text-align: center !important;
            font-size: 25px !important;
            font-weight: 800 !important;
            padding: 4px 8px !important;
            box-sizing: border-box
        }

        #vfi-modern .stat-check {
            background: #ede9fe;
            border-color: #ddd6fe;
            color: #5145a0
        }

        #vfi-modern .stat-check input {
            background: #f5f3ff !important;
            border: 1px solid #ddd6fe !important;
            color: #453c89 !important
        }

        #vfi-modern .stat-ok {
            background: #dcfce7;
            border-color: #bbf7d0;
            color: #15803d
        }

        #vfi-modern .stat-ok input {
            background: transparent !important;
            border: 1px solid #bbf7d0 !important;
            color: #15803d !important
        }

        #vfi-modern .stat-ng {
            background: #fee2e2;
            border-color: #fecaca;
            color: #dc2626
        }

        #vfi-modern .stat-ng input {
            background: transparent !important;
            border: 1px solid #fecaca !important;
            color: #dc2626 !important
        }

        #vfi-modern .stat-ratio {
            background: #fff8e1;
            border-color: #fde68a;
            color: #a66a0b
        }

        #vfi-modern .stat-ratio input {
            background: transparent !important;
            border: 1px solid #fde68a !important;
            color: #a66a0b !important
        }

        /* Numpad is a standalone floating table, never a Bootstrap modal-content */
        table.crestec-numpad {
            position: fixed !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
            z-index: 30102 !important;
            width: 350px !important;
            max-width: calc(100vw - 24px) !important;
            table-layout: fixed !important;
            border-collapse: separate !important;
            border-spacing: 5px !important;
            padding: 10px !important;
            background: #f7f8fc !important;
            border: 0 !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 60px rgba(24, 22, 56, .35) !important;
            margin: 0 !important
        }

        table.crestec-numpad td {
            padding: 0 !important;
            border: 0 !important;
            background: transparent !important;
            width: 25% !important
        }

        table.crestec-numpad button {
            width: 100% !important;
            min-width: 0 !important;
            height: 53px !important;
            font-size: 19px !important;
            font-weight: 800 !important;
            border-radius: 10px !important;
            line-height: 1 !important;
            padding: 5px !important;
            box-shadow: none !important
        }

        table.crestec-numpad input {
            width: 100% !important;
            min-height: 60px !important;
            height: 60px !important;
            font-size: 29px !important;
            font-weight: 800 !important;
            text-align: center !important;
            border-radius: 10px !important;
            background: #fff !important;
            color: #302d55 !important
        }

        table.crestec-numpad .done {
            background: #15803d !important;
            color: white !important
        }

        table.crestec-numpad .cancel {
            background: #fee2e2 !important;
            color: #dc2626 !important
        }

        table.crestec-numpad .clear {
            background: #fef3c7 !important;
            color: #b45309 !important
        }

        table.crestec-numpad .del {
            background: #e2e8f0 !important;
            color: #475569 !important
        }

        @media(max-width:640px) {

            #vfi-modern .crestec-info-grid,
            #vfi-modern .crestec-qty-grid {
                grid-template-columns: 1fr 1fr;
                gap: 8px
            }

            #vfi-modern .crestec-stat {
                padding: 9px
            }

            #vfi-modern .crestec-stat input {
                font-size: 20px !important
            }
        }
    </style>
@stop
@section('header')
@endsection
@section('content')
    <div id="vfi-modern">
        <div class="page-header-modern"><span class="badge-tag">VFI / CRESTEC</span>
            <h1>Production Check</h1>
            <p>Quality inspection and operational details</p>
        </div>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div id="loading" style="display:none;position:fixed;inset:0;z-index:30001;background:rgba(35,33,72,.4)">
            <p style="position:absolute;top:45%;left:45%;color:#fff">Please Wait... <i class="fa fa-spin fa-refresh"></i>
            </p>
        </div>
        <input type="hidden" id="start_time" value=""><input type="hidden" id="incoming_check_code" value="">
        <div class="vfi-layout">
            <div>
                <div class="section-card">
                    <div class="section-card-header"><span class="dot"></span>
                        <h4>Informasi Dasar</h4>
                    </div>
                    <div class="section-card-body">
                        <div class="crestec-info-grid">
                            <div><label class="form-lbl">Tanggal Produksi</label><input type="text" readonly
                                    name="date" id="date" class="form-control datepicker"
                                    value="{{ date('Y-m-d') }}"></div>
                            <div><label class="form-lbl">Inspector</label>
                                <div class="info-box info-box-green" id="op">{{ $inspector }}</div>
                            </div>
                            <div><label class="form-lbl">Job Number</label><input type="text" name="serial_number"
                                    class="form-control" id="serial_number" placeholder="Job Number"></div>
                            <div><label class="form-lbl">Pilih Material</label><select class="form-control select2"
                                    name="material_number" id='material_number' data-placeholder="Pilih Material Number"
                                    style="width: 100%;font-size: 20px" onchange="selectMaterial(this.value);">
                                    <option value="">Pilih Material</option>
                                    @foreach ($materials as $material)
                                        <option
                                            value="{{ $material->material_number }} - {{ $material->material_description }}">
                                            {{ $material->material_number }} - {{ $material->material_description }}
                                        </option>
                                    @endforeach
                                </select></div>
                            <div class="crestec-wide"><label class="form-lbl">Material Description</label>
                                <div class="info-box" id="material_description">-</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-card">
                    <div class="section-card-header"><span class="dot"></span>
                        <h4>Quantity &amp; Result</h4>
                    </div>
                    <div class="section-card-body">
                        <div class="crestec-qty-grid">
                            <div class="crestec-stat stat-check"><label class="r-lbl">QTY CHECK</label><input
                                    type="number" class="pull-right numpad" name="qty_check" id="qty_check"
                                    placeholder="Quantity Check" onchange="checkQty(this.value);"></div>
                            <div class="crestec-stat stat-ok"><label class="r-lbl">QTY OK</label><input type="text"
                                    class="pull-right" name="total_ok" id="total_ok" placeholder="Qty OK" readonly
                                    value="0"></div>
                            <div class="crestec-stat stat-ng"><label class="r-lbl">QTY NG</label><input type="text"
                                    class="pull-right" name="total_ng" id="total_ng" placeholder="Qty NG" readonly
                                    value="0"></div>
                            <div class="crestec-stat stat-ratio"><label class="r-lbl">NG RATIO (%)</label><input
                                    type="text" class="pull-right" name="ng_ratio" id="ng_ratio"
                                    placeholder="NG Ratio (%)" readonly value="0"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <div class="section-card">
                    <div class="section-card-header"><span class="dot"></span>
                        <h4>Daftar NG</h4>
                    </div>
                    <div class="section-card-body" style="padding:0"><input type="hidden" name="ng_list_count"
                            id="ng_list_count" value="{{ count($ng_lists) }}">
                        <div id="ngList" style="padding: 10px;">
                            <table class="table table-bordered ng-table" style="width: 100%; margin-bottom: 2px;"
                                border="1" id="tableNgList">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;  padding:0;font-size: 17px;">Section</th>
                                        <th style="width: 3%;  padding:0;font-size: 17px;">Code</th>
                                        <th style="width: 30%;  padding:0;font-size: 17px;">NG Name</th>
                                        <th style="width: 5%;  padding:0;font-size: 17px;border-left: 3px solid red">#</th>
                                        <th style="width: 5%;  padding:0;font-size: 17px;">Qty Pcs</th>
                                        <th style="width: 5%;  padding:0;font-size: 17px;">#</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTableNgList">
                                    <?php $no = 1;
                                    $nomor = 1; ?>
                                    @foreach ($ng_lists as $ng_list)
                                        <?php if ($no % 2 === 0) {
                                            $color = 'style="background-color: #fffcb7;"';
                                        } else {
                                            $color = 'style="background-color: #ffd8b7;"';
                                        }
                                        ?>
                                        <tr>
                                            <td style="font-size: 17px;text-align: left;padding-left: 7px;">
                                                {{ $ng_list->category }}</td>
                                            <td style="font-size: 17px;" id="ng_code{{ $nomor }}">
                                                {{ $ng_list->code }}<input type="hidden"
                                                    id="ng_category{{ $nomor }}"
                                                    value="{{ $ng_list->category }}"></td>
                                            <td id="ng{{ $nomor }}"
                                                style="font-size: 17px;text-align: left;padding-left: 7px;">
                                                {{ $ng_list->ng_name }}</td>

                                            <td id="minus" onclick="minus('{{ $nomor }}')"
                                                style="background-color: rgb(255,204,255); font-weight: bold; font-size: 30px; cursor: pointer;border-left: 3px solid red"
                                                class="unselectable">-</td>
                                            <td
                                                style="font-weight: bold; font-size: 30px; background-color: rgb(100,100,100); color: yellow;">
                                                <input id="count_{{ $nomor }}" class="form-control numpad"
                                                    style="height: 45px;text-align: center;font-size: 30px;"
                                                    placeholder="Qty" value="0" onchange="checkQtyNg()"></td>
                                            <td id="plus" onclick="plus('{{ $nomor }}')"
                                                style="background-color: rgb(204,255,255); font-weight: bold; font-size: 30px; cursor: pointer;"
                                                class="unselectable">+</td>
                                        </tr>
                                        <?php $nomor++; ?>
                                        <?php $no += 1; ?>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="action-row" style="padding:14px"><button type="button" class="btn-cancel-action"
                                id="btn_cancel" onclick="cancelAll()">CANCEL</button><button type="button"
                                class="btn-confirm-action" id="btn_confirm" onclick="confirmNgLog()">CONFIRM</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="<?php echo e(url('js/jquery.numpad.js')); ?>"></script>
    <script src="{{ url('js/jquery.gritter.min.js') }}"></script>
    <script src="{{ url('js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('js/jquery.flot.min.js') }}"></script>
    <script src="{{ url('js/jszip.min.js') }}"></script>
    <script src="{{ url('js/vfs_fonts.js') }}"></script>

    <script>
        $(function() {
            $('body').addClass('sidebar-collapse');
            $('.modal').each(function() {
                if (this.parentElement !== document.body) {
                    $(this).appendTo(document.body);
                }
            });
        });
    </script>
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

        $.fn.numpad.defaults.gridTpl = '<table class="crestec-numpad"></table>';
        $.fn.numpad.defaults.backgroundTpl = '<div class="modal-backdrop in" style="opacity:.5"></div>';
        $.fn.numpad.defaults.displayTpl = '<input type="text" class="form-control" />';
        $.fn.numpad.defaults.buttonNumberTpl = '<button type="button" class="btn btn-info"></button>';
        $.fn.numpad.defaults.buttonFunctionTpl = '<button type="button" class="btn btn-default"></button>';
        $.fn.numpad.defaults.onKeypadCreate = function() {
            $(this).find('.done').addClass('btn-primary');
        };

        jQuery(document).ready(function() {
            var table = $('#tableNgList').DataTable({
                "order": [],
                'dom': 'Bfrtip',
                'responsive': true,
                'lengthMenu': [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                'paging': false
            });
            var table = $('#tableNgListAll').length ? $('#tableNgListAll').DataTable({
                "order": [],
                'dom': 'Bfrtip',
                'responsive': true,
                'lengthMenu': [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                'paging': false
            }) : null;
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

            // updateKensaCode();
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
        });

        // function updateKensaCode() {
        // 	$.get('{{ url('fetch/kensa/serial_number/crestec') }}',  function(result, status, xhr){
        // 		if(result.status){
        // 			$('#serial_number').html(result.serial_number);
        // 	// 		$('#op2').html(result.employee.name);
        // 	// 		$('#employee_id').val(result.employee.employee_id);
        // 		}
        // 		else{
        // 			audio_error.play();
        // 			openErrorGritter('Error', result.message);
        // 			$('#operator').val('');
        // 		}
        // 	});
        // }

        function cancelAll() {
            $('#material_number').val('').trigger('change.select2');
            $('#material_description').html('-');
            $('#qty_check').val('');
            $('#total_ok').val('0');
            $('#total_ng').val('0');
            $('#ng_ratio').val('0');
            // $('#target').html('');
            // $('#sisa_target').html('');
            // $('#serial_number').html('');
            $('#serial_number').val('');
            var jumlah_ng = '{{ $nomor + 1 }}';
            for (var i = 0; i < jumlah_ng; i++) {
                $('#count_' + i).val(0);
            }
        }

        var audio_error = new Audio('{{ url('sounds/error.mp3') }}');

        // $('#operator').keydown(function(event) {
        // 	if (event.keyCode == 13 || event.keyCode == 9) {
        // 		// if($("#operator").val().length >= 8){
        // 			// var data = {
        // 			// 	employee_id : $("#operator").val(),
        // 			// }

        // 			// $.get('{{ url('scan/injeksi/operator') }}', data, function(result, status, xhr){
        // 			// 	if(result.status){
        // 					$('#modalOperator').modal('hide');
        // 			// 		$('#op').html(result.employee.employee_id);
        // 			// 		$('#op2').html(result.employee.name);
        // 			// 		$('#employee_id').val(result.employee.employee_id);
        // 			// 	}
        // 			// 	else{
        // 			// 		audio_error.play();
        // 			// 		openErrorGritter('Error', result.message);
        // 			// 		$('#operator').val('');
        // 			// 	}
        // 			// });
        // 			$('#op').html($('#operator').val());
        // 		// }
        // 		// else{
        // 		// 	// openErrorGritter('Error!', 'Employee ID Invalid.');
        // 		// 	audio_error.play();
        // 		// 	$("#operator").val("");
        // 		// }			
        // 	}
        // });

        function selectMaterial(material) {
            var material_number = material.split(' - ')[0];
            var material_description = material.split(' - ')[1];
            $('#material_description').html(material_description);
            // var data = {
            // 	material_number:material_number,
            // 	periode:$("#date").val()
            // }

            // $.get('{{ url('fetch/outgoing/true/material') }}', data, function(result, status, xhr){
            // 	if(result.status){
            // 		// $('#target').html(result.target.qty);
            // 		// $('#sisa_target').html(parseInt(result.target.qty)-parseInt(result.target.qty_actual));
            // 		// $('#serial_number').html(result.target.serial_number);
            // 	}else{
            // 	}
            // });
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
                if ($('#count' + i).text() != 0) {
                    qty_ng = qty_ng + parseInt($('#count' + i).text());
                }
            }
            var total_ok = value - qty_ng;
            $('#total_ok').val(total_ok);
            $('#total_ng').val(qty_ng);
            $('#ng_ratio').val(((qty_ng / value) * 100).toFixed(1));
        }

        function checkQtyNg() {
            var jumlah_ng = parseInt($('#ng_list_count').val());
            var ng_qty = 0;
            for (var i = 0; i < jumlah_ng; i++) {
                if ($('#count_' + i).val() != 0) {
                    ng_qty = ng_qty + parseInt($('#count_' + i).val());
                }
            }
            $('#total_ok').val(parseInt($('#qty_check').val()) - ng_qty);
            $('#total_ng').val(ng_qty);
            $('#ng_ratio').val(parseInt($('#qty_check').val()) > 0 ? ((parseInt($('#total_ng').val()) / parseInt($(
                '#qty_check').val())) * 100).toFixed(1) : '0.0');
        }

        function plus(id) {
            var count = $('#count_' + id).val();
            if ($('#material_description').text() == "-" || $('#qty_check').val() == "" || $('#serial_number').val() ==
                "") {
                openErrorGritter('Error!', 'Isi Semua Data.');
            } else {
                $('#total_ok').val(parseInt($('#total_ok').val()) - 1);
                $('#total_ng').val(parseInt($('#total_ng').val()) + 1);
                $('#ng_ratio').val(parseInt($('#qty_check').val()) > 0 ? ((parseInt($('#total_ng').val()) / parseInt($(
                    '#qty_check').val())) * 100).toFixed(1) : '0.0');
                $('#count_' + id).val(parseInt(count) + 1);
            }
        }

        function minus(id) {
            var count = $('#count_' + id).val();
            if ($('#material_description').text() == "-" || $('#qty_check').val() == "" || $('#serial_number').val() ==
                "") {
                openErrorGritter('Error!', 'Isi Semua Data.');
            } else {
                if (count > 0) {
                    $('#total_ok').val(parseInt($('#total_ok').val()) + 1);
                    $('#total_ng').val(parseInt($('#total_ng').val()) - 1);
                    $('#ng_ratio').val(parseInt($('#qty_check').val()) > 0 ? ((parseInt($('#total_ng').val()) / parseInt($(
                        '#qty_check').val())) * 100).toFixed(1) : '0.0');
                    $('#count_' + id).val(parseInt(count) - 1);
                }
            }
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
            if ($('#material_description').text() == "-" || $('#qty_check').val() == "" || $('#serial_number').val() ==
                "") {
                $('#loading').hide();
                openErrorGritter('Error!', 'Isi Semua Data.');
            } else {
                var material_number = $('#material_number').val().split(' - ')[0];
                var material_description = $('#material_number').val().split(' - ')[1];
                var qty_check = $('#qty_check').val();
                var total_ok = $('#total_ok').val();
                var total_ng = $('#total_ng').val();
                var ng_ratio = $('#ng_ratio').val();
                var inspector = $('#op').text();
                var date = $('#date').val();
                var serial_number = $('#serial_number').val();
                $('#btn_confirm').prop('disabled', true);

                var ng_name = [];
                var ng_category = [];
                var ng_code = [];
                var ng_qty = [];
                var jumlah_ng = parseInt($('#ng_list_count').val());
                for (var i = 0; i < jumlah_ng; i++) {
                    if ($('#count_' + i).val() != 0) {
                        ng_name.push($('#ng' + i).text());
                        ng_category.push($('#ng_category' + i).val());
                        ng_code.push($('#ng_code' + i).text());
                        ng_qty.push($('#count_' + i).val());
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
                    ng_category: ng_category,
                    ng_code: ng_code,
                    ng_qty: ng_qty,
                    jumlah_ng: jumlah_ng,
                    check_date: date,
                }

                $.post('{{ url('index/outgoing/crestec/confirm') }}', data, function(result, status, xhr) {
                    if (result.status) {
                        cancelAll();
                        // updateKensaCode();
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
