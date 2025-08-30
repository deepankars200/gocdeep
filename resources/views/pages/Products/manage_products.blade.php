@extends('master-layout')
@section('page-content')
    <style>
        .pl {
            display: block;
            margin: auto;
            width: 16em;
            height: auto;
        }

        .pl line {
            animation-duration: 3s;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
        }

        .pl__line1,
        .pl__line9 {
            animation-name: line1;
        }

        .pl__line2,
        .pl__line8 {
            animation-name: line2;
        }

        .pl__line3,
        .pl__line7 {
            animation-name: line3;
        }

        .pl__line4,
        .pl__line6 {
            animation-name: line4;
        }

        .pl__line5 {
            animation-name: line5;
        }

        /* Dark theme */
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: hsl(var(--hue), 90%, 10%);
                --fg: hsl(var(--hue), 90%, 90%);
            }
        }

        /* Animations */
        @keyframes line1 {

            from,
            8% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            18% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            28% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            38% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            48% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            53% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            56% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            60% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            70% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            80% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            90% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line2 {

            from,
            6% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            16% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            26% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            36% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            46% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            51% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            54% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            58% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            68% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            78% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            88% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            98%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line3 {

            from,
            4% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            14% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            24% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            34% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            44% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            49% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            52% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            56% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            66% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            76% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            86% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            96%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line4 {

            from,
            2% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            12% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            22% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            32% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            42% {
                opacity: 1;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            47% {
                opacity: 0;
                stroke-dashoffset: 31.99;
                transform: translate(8px, 16px);
            }

            50% {
                animation-timing-function: steps(1, start);
                opacity: 0;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            54% {
                animation-timing-function: ease-out;
                opacity: 1;
                stroke-dashoffset: 32;
                transform: translate(0, 16px);
            }

            64% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            74% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            84% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            94%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        @keyframes line5 {
            from {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            10% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            20% {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            30% {
                stroke-dashoffset: 0;
                transform: translate(0, 0);
            }

            40% {
                stroke-dashoffset: -16;
                transform: translate(0, 15px);
            }

            50% {
                stroke-dashoffset: -31;
                transform: translate(0, -48px);
            }

            58% {
                stroke-dashoffset: -31;
                transform: translate(0, 8px);
            }

            65% {
                stroke-dashoffset: -31.99;
                transform: translate(0, -24px);
            }

            71.99% {
                animation-timing-function: steps(1);
                stroke-dashoffset: -31.99;
                transform: translate(0, -16px);
            }

            72% {
                animation-timing-function: ease-in-out;
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }

            82% {
                stroke-dashoffset: 16;
                transform: translate(0, 8px);
            }

            92%,
            to {
                stroke-dashoffset: 31.99;
                transform: translate(0, 16px);
            }
        }

        .svgD {
            display: flex;
            font: 1em/1.5 sans-serif;
            /* height: 100vh; */

        }
    </style>
    @php
        // dd($get_product);
    @endphp
    <div class="svgD">
        {{-- svg --}}
        {{-- <svg class="pl" viewBox="0 0 128 128" width="128px"  height="128px">
            <defs>
                <linearGradient id="pl-grad" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0%" stop-color="#000" />
                    <stop offset="100%" stop-color="#fff" />
                </linearGradient>
                <mask id="pl-mask">
                    <rect x="0" y="0" width="128" height="128" fill="url(#pl-grad)" />
                </mask>
            </defs>
            <g stroke-linecap="round" stroke-width="8" stroke-dasharray="32 32">
                <g stroke="hsl(193,90%,50%)">
                    <line class="pl__line1" x1="4" y1="48" x2="4" y2="80" />
                    <line class="pl__line2" x1="19" y1="48" x2="19" y2="80" />
                    <line class="pl__line3" x1="34" y1="48" x2="34" y2="80" />
                    <line class="pl__line4" x1="49" y1="48" x2="49" y2="80" />
                    <line class="pl__line5" x1="64" y1="48" x2="64" y2="80" />
                    <g transform="rotate(180,79,64)">
                        <line class="pl__line6" x1="79" y1="48" x2="79" y2="80" />
                    </g>
                    <g transform="rotate(180,94,64)">
                        <line class="pl__line7" x1="94" y1="48" x2="94" y2="80" />
                    </g>
                    <g transform="rotate(180,109,64)">
                        <line class="pl__line8" x1="109" y1="48" x2="109" y2="80" />
                    </g>
                    <g transform="rotate(180,124,64)">
                        <line class="pl__line9" x1="124" y1="48" x2="124" y2="80" />
                    </g>
                </g>
                <g stroke="hsl(283,90%,50%)" mask="url(#pl-mask)">
                    <line class="pl__line1" x1="4" y1="48" x2="4" y2="80" />
                    <line class="pl__line2" x1="19" y1="48" x2="19" y2="80" />
                    <line class="pl__line3" x1="34" y1="48" x2="34" y2="80" />
                    <line class="pl__line4" x1="49" y1="48" x2="49" y2="80" />
                    <line class="pl__line5" x1="64" y1="48" x2="64" y2="80" />
                    <g transform="rotate(180,79,64)">
                        <line class="pl__line6" x1="79" y1="48" x2="79" y2="80" />
                    </g>
                    <g transform="rotate(180,94,64)">
                        <line class="pl__line7" x1="94" y1="48" x2="94" y2="80" />
                    </g>
                    <g transform="rotate(180,109,64)">
                        <line class="pl__line8" x1="109" y1="48" x2="109" y2="80" />
                    </g>
                    <g transform="rotate(180,124,64)">
                        <line class="pl__line9" x1="124" y1="48" x2="124" y2="80" />
                    </g>
                </g>
            </g>
        </svg> --}}
        {{-- svg --}}
    </div>
    <div class="page-content">

        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Products</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Products</a></li>
                                <li class="breadcrumb-item active">Manage Products</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div>
                        <div class="card">
                            <div class="card-header">
                                <div class="row " style="--vz-gutter-x:0">
                                    <div class="col">
                                        <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                            <li class="nav-item">

                                            </li>
                                            <div class="card-body border border-dashed border-end-0 border-start-0">
                                                <form action="{{ route('product_filter') }}" method="POST"
                                                    id="productFilter">
                                                    @csrf
                                                    {{-- <input type="hidden" name="_token"
                                                        value="6GeRSwpgtsylfAJaPzPhkHKZ2BfiqHDOVMOH3yFi" autocomplete="off"> product_filter --}}
                                                    <div class="row g-3">
                                                        <div class="col-xxl-5 col-sm-6">
                                                            <div class="search-box">
                                                                <input type="text" id="product_name" name="product_name"
                                                                    class="form-control search"
                                                                    value="{{ isset($product_name) && $product_name !== '' ? $product_name : '' }}"
                                                                    placeholder="Search for products...">
                                                                <i class="ri-search-line search-icon"></i>
                                                            </div>
                                                        </div>
                                                        <!--end col-->
                                                        <!--end col-->
                                                        <div class="col-xxl-3 col-sm-4">
                                                            @if (isset($Pstatus))
                                                                <div>
                                                                    <select class="form-control" data-choices
                                                                        data-choices-search-false name="product_status"
                                                                        id="idStatus">
                                                                        <option value=""
                                                                            {{ isset($Pstatus) && $Pstatus == '' ? 'selected' : '' }}>
                                                                            All
                                                                        </option>
                                                                        <option value="Published"
                                                                            {{ isset($Pstatus) && $Pstatus == 'Published' ? 'selected' : '' }}>
                                                                            Published</option>
                                                                        <option value="Scheduled"
                                                                            {{ isset($Pstatus) && $Pstatus == 'Scheduled' ? 'selected' : '' }}>
                                                                            Scheduled</option>
                                                                        <option value="Draft"
                                                                            {{ isset($Pstatus) && $Pstatus == 'Draft' ? 'selected' : '' }}>
                                                                            Draft</option>
                                                                    </select>
                                                                </div>
                                                            @elseif (isset($status))
                                                                <div>
                                                                    <select class="form-control" data-choices
                                                                        data-choices-search-false name="product_status"
                                                                        id="idStatus">
                                                                        <option value=""
                                                                            {{ isset($status) && $status == '' ? 'selected' : '' }}>
                                                                            All
                                                                        </option>
                                                                        <option value="Published"
                                                                            {{ isset($status) && $status == 'Published' ? 'selected' : '' }}>
                                                                            Published</option>
                                                                        <option value="Scheduled"
                                                                            {{ isset($status) && $status == 'Scheduled' ? 'selected' : '' }}>
                                                                            Scheduled</option>
                                                                        <option value="Draft"
                                                                            {{ isset($status) && $status == 'Draft' ? 'selected' : '' }}>
                                                                            Draft</option>
                                                                    </select>
                                                                </div>
                                                            @else
                                                                <div>
                                                                    <select class="form-control" data-choices
                                                                        data-choices-search-false name="product_status"
                                                                        id="idStatus">
                                                                        <option value=""
                                                                            {{ $Pstatus == '' ? 'selected' : '' }}>All
                                                                        </option>
                                                                        <option value="Published"
                                                                            {{ $Pstatus == 'Published' ? 'selected' : '' }}>
                                                                            Published
                                                                        </option>
                                                                        <option value="Scheduled"
                                                                            {{ $Pstatus == 'Scheduled' ? 'selected' : '' }}>
                                                                            Scheduled
                                                                        </option>
                                                                        <option value="Draft"
                                                                            {{ $Pstatus == 'Draft' ? 'selected' : '' }}>
                                                                            Draft</option>
                                                                    </select>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <!--end col-->

                                                        <!--end col-->
                                                        <div class="col-xxl-2 col-sm-2 text-end">
                                                            <div>
                                                                <button type="submit" class="btn btn-success"> <i
                                                                        class="ri-equalizer-fill me-1 align-bottom"></i>
                                                                    Search
                                                                </button>
                                                                <a class="btn btn-primary"
                                                                    href="{{ route('manage_product') }}">Reset</a>
                                                            </div>
                                                        </div>
                                                        <!--end col-->
                                                    </div>

                                                    <!--end row-->
                                                </form>
                                                @if (isset($product_name) && $product_name !== '')
                                                    <div class="mt-4">
                                                        <span>You are searching for <span
                                                                style="color:blue; cursor:default">{{ $product_name }}</span>
                                                        </span>
                                                    </div>
                                                    {{-- @elseif (!isset($product_name) && isset($status) && $status !== '')
                                                <div class="mt-4">
                                                    <span>You are searching for <span style="color:blue; cursor:default">{{ $status }}</span></span>
                                                </div>
                                                @elseif (isset($product_name) && $product_name !== '' && !isset($status))
                                                <div class="mt-4">
                                                    <span>You are searching for <span style="color:blue; cursor:default">{{ $product_name }}</span></span>
                                                </div> --}}
                                                @else
                                                @endif
                                            </div>
                                            <li class="nav-item ms-auto mt-2">

                                                <button type="button" class="btn btn-light btn-icon waves-effect me-1"
                                                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasFilter"><i
                                                        class=" ri-filter-3-fill fs-20"></i></button>

                                                <span class="dropdown"><button class="btn btn-success add-btn me-1"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="ri-add-line align-bottom me-1"></i> Create
                                                        Product</button>
                                                    <ul class="dropdown-menu" style="height:100px; overflow-y:auto;">
                                                        <li>
                                                            <a class="dropdown-item my-1"
                                                                href="{{ route('add_simple_product') }}">Simple Listing</a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item my-1"
                                                                href="{{ route('add_digital_product') }}">Digital
                                                                Listing</a>
                                                        </li>
                                                    </ul>
                                                </span>

                                                <button class="btn btn-soft-danger" data-bs-toggle="modal"
                                                    data-bs-target="#removeItemModal"
                                                    onclick="deleteMultipleCategory(event)"><i
                                                        class="ri-delete-bin-2-line"></i></button>
                                            </li>
                                        </ul>
                                    </div>


                                </div>

                            </div>



                            <div class="card-header">
                                <div class="row " style="--vz-gutter-x:0">
                                    <div class="col">
                                        <ul class="nav nav-tabs-custom card-header-tabs border-bottom-0" role="tablist">
                                            <li class="nav-item">

                                            </li>
                                            <li class="nav-item">
                                                {{-- @if (is_array($status)) --}}
                                                <form action="#" method="POST" id="pubTab">
                                                    @csrf
                                                    {{-- <input type="hidden" name="pname" class="form-control search"> --}}
                                                    <a class="nav-link  fw-semibold text-info " id="published_tab"
                                                        data-bs-toggle="tab" href="#productnav-published" role="tab">
                                                        Published <span
                                                            class="badge badge-soft-info align-middle rounded-pill ms-1">{{ isset($pub_product_all) ? $pub_product_all : '0' }}</span>
                                                    </a>
                                                </form>
                                                {{-- @endif --}}
                                            </li>
                                            <li class="nav-item">
                                                <form action="#" method="POST" id="schTab">
                                                    @csrf
                                                    {{-- <input type="hidden" name="pname" class="form-control search"> --}}
                                                    <a class="nav-link fw-semibold text-primary " id="scheduled_tab"
                                                        data-bs-toggle="tab" href="#productnav-schedule" role="tab">
                                                        Scheduled <span
                                                            class="badge badge-soft-primary align-middle rounded-pill ms-1">{{ isset($sch_product_all) ? $sch_product_all : '0' }}</span>
                                                    </a>
                                                </form>
                                            </li>
                                            <li class="nav-item">
                                                <form action="#" method="POST" id="drfTab">
                                                    @csrf
                                                    {{-- <input type="hidden" name="pname" class="form-control search"> --}}
                                                    <a class="nav-link fw-semibold text-warning" id="draft_tab"
                                                        data-bs-toggle="tab" href="#productnav-draft" role="tab">
                                                        Draft <span
                                                            class="badge badge-soft-warning align-middle rounded-pill ms-1">{{ isset($draft_product_all) ? $draft_product_all : '0' }}</span>
                                                    </a>
                                                </form>
                                            </li>
                                            {{-- hidden product Visibility --}}
                                            {{-- <li class="nav-item">
                                                <form action="#" method="POST" id="hiddenTab">
                                                    @csrf
                                                    <a class="nav-link fw-semibold text-warning" id="hidden_tab"
                                                        data-bs-toggle="tab" href="#productnav-hidden" role="tab">
                                                        Hidden <span
                                                            class="badge badge-soft-warning align-middle rounded-pill ms-1">{{ isset($hidden_prod_all) ? $hidden_prod_all : '0' }}</span>
                                                    </a>
                                                </form>
                                            </li> --}}
                                            <li class="nav-item ms-auto mt-2">



                                                {{-- <button type="button" class="btn btn-success add-btn me-1" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false"
                                            ><i class="ri-add-line align-bottom me-1"></i> Create
                                            Product</button>

                                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton" style="height:100px; overflow-y:auto;" >
                                                <a class="dropdown-item my-1" href="{{ route('add_simple_product') }}">Simple Listing</a>
                                                <a class="dropdown-item my-1" href="{{ route('add_digital_product') }}">Digital Listing</a>
                                            </div> --}}

                                                {{-- <a href="{{ route('add_simple_product') }}">
                                                <button type="button" class="btn btn-success add-btn me-1"
                                                id="create-btn"><i class="ri-add-line align-bottom me-1"></i> Create
                                                Product</button></a> --}}


                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- end card header -->
                            <div class="card-body">
                                <div class="tab-content text-muted">
                                    @isset($pub_product)
                                        <div class="tab-pane active" id="productnav-published" role="tabpanel">
                                            <div id="" class="table-card gridjs-border-none">
                                                <div role="complementary" class="gridjs gridjs-container"
                                                    style="width: 100%;">
                                                    <div class="gridjs-wrapper" style="min-height:450px">
                                                        <table role="grid" class="gridjs-table">
                                                            <thead class="gridjs-thead">
                                                                <tr class="gridjs-tr">
                                                                    <th scope="col" style="width: 30px;">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                onclick="select_all(event)" value="option">
                                                                        </div>
                                                                    </th>
                                                                    <th data-column-id="product"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 360px;">
                                                                        <div class="gridjs-th-content">Product</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="stock"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 94px;">
                                                                        <div class="gridjs-th-content">Listing Id</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 122px;">
                                                                        <div class="gridjs-th-content">Intervention</div>
                                                                        <button tabindex="-1"
                                                                            aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 80px;">
                                                                        <div class="gridjs-th-content">Status</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="orders"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 84px;">
                                                                        <div class="gridjs-th-content">Category</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>

                                                                    <th data-column-id="published"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 200px;">
                                                                        <div class="gridjs-th-content">Published</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="action" class="gridjs-th text-muted"
                                                                        style="width: 80px;">
                                                                        <div class="gridjs-th-content">Action</div>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="gridjs-tbody" id="check_pub">
                                                                @forelse ($pub_product as $product)
                                                                    <tr class="gridjs-tr">
                                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                                <div class="form-check checkbox-product-list">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        value="{{ $product->product_id }}"
                                                                                        id="checkbox-1"> <label
                                                                                        class="form-check-label"
                                                                                        for="checkbox-1"></label>
                                                                                </div>
                                                                            </span></td>
                                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="flex-shrink-0 me-3">
                                                                                        @php
                                                                                            $get_product_details = get_product_details(
                                                                                                $product->product_id,
                                                                                            );
                                                                                            // dd($get_product_details)
                                                                                        @endphp
                                                                                        <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                                            @if ($get_product_details !== null)
                                                                                                <img src="{{ asset('assets/product_image') }}/{{ $get_product_details->image_name }}"
                                                                                                    alt=""
                                                                                                    class="img-fluid d-block">
                                                                                            @else
                                                                                                <img alt="No Image"
                                                                                                    class="img-fluid d-block">
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="fs-14 mb-1"><a
                                                                                                href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                                target="_blank"
                                                                                                class="text-dark">{{ $product->prod_name }}</a>
                                                                                        </h5>
                                                                                        <div class="d-flex">
                                                                                            <p class="text-muted mb-0"
                                                                                                style="margin-right: 10px;">
                                                                                                SKU Code:
                                                                                                {{-- Category : --}}
                                                                                                <span
                                                                                                    class="fw-medium">{{ $product->sku_code }}</span>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </span>
                                                                        </td>
                                                                        <td data-column-id="stock" class="gridjs-td">
                                                                            @php
                                                                                $list = auto_Generate_Text();
                                                                            @endphp
                                                                            {{ $list }}{{ $product->product_id }}</td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            @php
                                                                                $intervention = product_get_intervention_name(
                                                                                    $product->intervention_id,
                                                                                );
                                                                                $interventionCount = count(
                                                                                    $intervention,
                                                                                );
                                                                                // dd($intervention);
                                                                                $i = 0;
                                                                            @endphp
                                                                            <p class="text-muted mb-0">
                                                                                @foreach ($intervention as $in)
                                                                                    @if ($i < 3)
                                                                                        <span
                                                                                            class="fw-medium {{ get_badge_color('Published' . $i) }} ">{{ $in['intervention_name'] }}</span><br>
                                                                                        @php
                                                                                            $i++;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if ($interventionCount > 3)
                                                                                    <span
                                                                                        class=" badge rounded-pill bg-danger">+{{ $interventionCount - 3 }}</span>
                                                                                @endif
                                                                            </p>
                                                                        </td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            <span
                                                                                class="badge {{ get_badge_color('Published') }}">Published</span>
                                                                        </td>
                                                                        <td data-column-id="orders" class="gridjs-td">
                                                                            @php
                                                                                $cat = product_get_category_name(
                                                                                    $product->category_id,
                                                                                );
                                                                                $categoryCount = count($cat);
                                                                                // dd($cat);
                                                                                $i = 0;
                                                                            @endphp
                                                                            <p class="text-muted mb-0">
                                                                                @foreach ($cat as $cat)
                                                                                    @if ($i < 3)
                                                                                        <span
                                                                                            class="fw-medium {{ get_badge_color('Cat' . $i) }}">{{ $cat['category_name'] }}</span><br>
                                                                                        @php
                                                                                            $i++;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if ($categoryCount > 3)
                                                                                    <span
                                                                                        class=" badge rounded-pill bg-danger">+{{ $categoryCount - 3 }}</span>
                                                                                @endif
                                                                            </p>
                                                                        </td>

                                                                        <td data-column-id="published" class="gridjs-td">
                                                                            <span>{{ $product->product_publish_date }}</span>
                                                                        </td>
                                                                        <td data-column-id="action" class="gridjs-td">
                                                                            {{-- trail start --}}
                                                                            <div class="d-flex justify-content-center">

                                                                                <ul class="list-inline hstack gap-2 mb-0 ">
                                                                                    {{-- <li class="list-inline-item c-pointer"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="View"><a
                                                                                            class="dropdown-item"
                                                                                            href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                            target="_blank"
                                                                                            style="margin: 0; padding: 0;">
                                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                                        </a>
                                                                                    </li> --}}
                                                                                    @php
                                                                                        // dd($product->product_status);
                                                                                    @endphp
                                                                                    @if ($product->product_status == 'Unpublished')
                                                                                        <li class="list-inline-item c-pointer"
                                                                                            data-bs-toggle="tooltip"
                                                                                            data-bs-trigger="hover"
                                                                                            data-bs-placement="top"
                                                                                            title="Unpublish"
                                                                                            data-bs-original-title="View"><a
                                                                                                onclick="PublishModal(event,'Published',{{ $product->product_id }})"
                                                                                                class="dropdown-item"
                                                                                                style="margin: 0; padding: 0;">
                                                                                                <i
                                                                                                    class="ri-eye-off-fill fs-16"></i>
                                                                                            </a>
                                                                                        </li>
                                                                                    @else
                                                                                        <li class="list-inline-item c-pointer"
                                                                                            data-bs-toggle="tooltip"
                                                                                            data-bs-trigger="hover"
                                                                                            data-bs-placement="top"
                                                                                            title="Publish"
                                                                                            data-bs-original-title="View"><a
                                                                                                onclick="PublishModal(event,'Unpublished',{{ $product->product_id }})"
                                                                                                class="dropdown-item"
                                                                                                style="margin: 0; padding: 0;">
                                                                                                <i
                                                                                                    class="ri-eye-fill fs-16"></i>
                                                                                            </a>
                                                                                        </li>
                                                                                    @endif
                                                                                    <li class="list-inline-item edit"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="Edit">
                                                                                        <a class="dropdown-item edit-list"
                                                                                            href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}"
                                                                                            style="margin: 0; padding: 0;">
                                                                                            <i
                                                                                                class="ri-pencil-fill fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li class="list-inline-item"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="Remove">
                                                                                        <a class="dropdown-item remove-list"
                                                                                            href="#" data-id="1"
                                                                                            data-bs-toggle="modal"
                                                                                            onclick="deleteSingleProduct(event,'{{ $product->product_id }}')"
                                                                                            style="margin: 0; padding: 0;">
                                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                                style="margin-right: 3vh"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            {{-- trail end --}}
                                                                            {{-- <span>
                                                                                <div class="d-flex" style="margin: 0; padding: 0;">
                                                                                    <a class="dropdown-item" href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}" target="_blank" style="margin: 0; padding: 0;">
                                                                                        <i class="ri-eye-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                    </a>
                                                                                    <a class="dropdown-item edit-list" href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}" style="margin: 0; padding: 0;">
                                                                                        <i class="ri-pencil-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                    </a>
                                                                                    <div class="dropdown-divider" style="margin: 0; padding: 0;"></div>
                                                                                    <a class="dropdown-item remove-list" href="#" data-id="1"  data-bs-toggle="modal" onclick="deleteSingleProduct(event,'{{ $product->product_id }}')" style="margin: 0; padding: 0;">
                                                                                        <i class="ri-delete-bin-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                    </a>
                                                                                </div>

                                                                            </span> --}}
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                        @if (count($pub_product) == 0)
                                                            <div class="text-center mb-5">
                                                                <lord-icon class="mt-5"
                                                                    src="https://cdn.lordicon.com/msoeawqm.json"
                                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                                    style="width:50px;height:50px">
                                                                </lord-icon>
                                                                <h5 class="mt-2">No Published Product Exists</h5>
                                                                <p class="text-muted mb-0">We've looked up the database,
                                                                    We did not get any
                                                                    product for you.</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @if (!empty($pub_product))
                                                        {{ $pub_product->onEachSide(0)->links() }}
                                                    @endif
                                                </div>
                                                <div id="gridjs-temp" class="gridjs-temp"></div>
                                            </div>
                                        </div>
                                    @endisset
                                    @isset($sch_product)
                                        <div class="tab-pane" id="productnav-schedule" role="tabpanel">
                                            <div id="" class="table-card gridjs-border-none">
                                                <div role="complementary" class="gridjs gridjs-container"
                                                    style="width: 100%;">
                                                    <div class="gridjs-wrapper" style="min-height:450px">
                                                        <table role="grid" class="gridjs-table">
                                                            <thead class="gridjs-thead">
                                                                <tr class="gridjs-tr">
                                                                    <th scope="col" style="width: 30px;">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                onclick="select_all_sch(event)"
                                                                                value="option">
                                                                        </div>
                                                                    </th>
                                                                    <th data-column-id="product"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 360px;">
                                                                        <div class="gridjs-th-content">Product</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="stock"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 94px;">
                                                                        <div class="gridjs-th-content">Listing Id</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 122px;">
                                                                        <div class="gridjs-th-content">Intervention</div>
                                                                        <button tabindex="-1"
                                                                            aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 80px;">
                                                                        <div class="gridjs-th-content">Status</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="orders"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 84px;">
                                                                        <div class="gridjs-th-content">Category</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>

                                                                    <th data-column-id="published"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 200px;">
                                                                        <div class="gridjs-th-content">Scheduled On</div>
                                                                        <button tabindex="-1"
                                                                            aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="action" class="gridjs-th text-muted"
                                                                        style="width: 80px;">
                                                                        <div class="gridjs-th-content">Action</div>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="gridjs-tbody" id="check_sch">
                                                                @forelse ($sch_product as $product)
                                                                    <tr class="gridjs-tr">
                                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                                <div class="form-check checkbox-product-list">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        value="{{ $product->product_id }}"
                                                                                        id="checkbox-1"> <label
                                                                                        class="form-check-label"
                                                                                        for="checkbox-1"></label>
                                                                                </div>
                                                                            </span></td>
                                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="flex-shrink-0 me-3">
                                                                                        @php
                                                                                            $get_product_details = get_product_details(
                                                                                                $product->product_id,
                                                                                            );
                                                                                        @endphp
                                                                                        <div class="avatar-sm bg-light rounded p-1"
                                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                                            @if ($get_product_details !== null)
                                                                                                <img src="{{ asset('assets/product_image') }}/{{ $get_product_details->image_name }}"
                                                                                                    alt=""
                                                                                                    class="img-fluid d-block">
                                                                                            @else
                                                                                                <img alt="No Image"
                                                                                                    class="img-fluid d-block">
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="fs-14 mb-1"><a
                                                                                                href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                                class="text-dark">{{ $product->prod_name }}</a>
                                                                                        </h5>
                                                                                        <div class="d-flex">
                                                                                            <p class="text-muted mb-0"
                                                                                                style="margin-right: 10px;">
                                                                                                Sku Code :
                                                                                                <span
                                                                                                    class="fw-medium">{{ $product->sku_code }}</span>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </span>
                                                                        </td>
                                                                        <td data-column-id="stock" class="gridjs-td">
                                                                            @php
                                                                                $list = auto_Generate_Text();
                                                                            @endphp
                                                                            {{ $list }}{{ $product->product_id }}</td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            @php
                                                                                $intervention = product_get_intervention_name(
                                                                                    $product->intervention_id,
                                                                                );
                                                                                $interventionCount = count(
                                                                                    $intervention,
                                                                                );
                                                                                // dd($intervention);
                                                                                $i = 0;
                                                                            @endphp
                                                                            <p class="text-muted mb-0">
                                                                                @foreach ($intervention as $in)
                                                                                    @if ($i < 3)
                                                                                        <span
                                                                                            class="fw-medium {{ get_badge_color('Published' . $i) }} ">{{ $in['intervention_name'] }}</span><br>
                                                                                        @php
                                                                                            $i++;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if ($interventionCount > 3)
                                                                                    <span
                                                                                        class=" badge rounded-pill bg-danger">+{{ $interventionCount - 3 }}</span>
                                                                                @endif
                                                                            </p>
                                                                        </td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            <span
                                                                                class="badge {{ get_badge_color('Scheduled') }}">Scheduled</span>
                                                                        </td>
                                                                        <td data-column-id="orders" class="gridjs-td">
                                                                            @php
                                                                                $cat = product_get_category_name(
                                                                                    $product->category_id,
                                                                                );
                                                                                $categoryCount = count($cat);
                                                                                // dd($cat);
                                                                                $i = 0;
                                                                            @endphp
                                                                            <p class="text-muted mb-0">
                                                                                @foreach ($cat as $cat)
                                                                                    @if ($i < 3)
                                                                                        <span
                                                                                            class="fw-medium {{ get_badge_color('Cat' . $i) }}">{{ $cat['category_name'] }}</span><br>
                                                                                        @php
                                                                                            $i++;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if ($categoryCount > 3)
                                                                                    <span
                                                                                        class=" badge rounded-pill bg-danger">+{{ $categoryCount - 3 }}</span>
                                                                                @endif
                                                                            </p>
                                                                        </td>

                                                                        <td data-column-id="published" class="gridjs-td">
                                                                            <span>{{ $product->product_publish_date }}</span>
                                                                        </td>
                                                                        <td data-column-id="action" class="gridjs-td"><span>
                                                                                <div class="d-flex justify-content-center">

                                                                                    <ul class="list-inline hstack gap-2 mb-0">
                                                                                        <li class="list-inline-item c-pointer"
                                                                                            data-bs-toggle="tooltip"
                                                                                            data-bs-trigger="hover"
                                                                                            data-bs-placement="top"
                                                                                            title=""
                                                                                            data-bs-original-title="View"><a
                                                                                                class="dropdown-item"
                                                                                                href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                                target="_blank"
                                                                                                style="margin: 0; padding: 0;">
                                                                                                <i
                                                                                                    class="ri-eye-fill fs-16"></i>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li class="list-inline-item edit"
                                                                                            data-bs-toggle="tooltip"
                                                                                            data-bs-trigger="hover"
                                                                                            data-bs-placement="top"
                                                                                            title=""
                                                                                            data-bs-original-title="Edit">
                                                                                            <a class="dropdown-item edit-list"
                                                                                                href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}"
                                                                                                style="margin: 0; padding: 0;">
                                                                                                <i
                                                                                                    class="ri-pencil-fill fs-16"></i>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li class="list-inline-item"
                                                                                            data-bs-toggle="tooltip"
                                                                                            data-bs-trigger="hover"
                                                                                            data-bs-placement="top"
                                                                                            title=""
                                                                                            data-bs-original-title="Remove">
                                                                                            <a class="dropdown-item remove-list"
                                                                                                href="#" data-id="1"
                                                                                                data-bs-toggle="modal"
                                                                                                onclick="deleteSingleProduct(event,'{{ $product->product_id }}')"
                                                                                                style="margin: 0; padding: 0;">
                                                                                                <i class="ri-delete-bin-5-fill fs-16"
                                                                                                    style="margin-right: 3vh"></i>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </div>
                                                                                {{-- <div class="d-flex" style="margin: 0; padding: 0;">
                                                                                <a class="dropdown-item" href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}" target="_blank" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-eye-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                                <a class="dropdown-item edit-list" href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-pencil-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                                <div class="dropdown-divider" style="margin: 0; padding: 0;"></div>
                                                                                <a class="dropdown-item remove-list" href="#" data-id="1" data-bs-toggle="modal" onclick="deleteSingleProduct(event,'{{ $product->product_id }}')" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-delete-bin-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                            </div> --}}
                                                                            </span></td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                        @if (count($sch_product) == 0)
                                                            <div class="text-center mb-5">
                                                                <lord-icon class="mt-5"
                                                                    src="https://cdn.lordicon.com/msoeawqm.json"
                                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                                    style="width:50px;height:50px">
                                                                </lord-icon>
                                                                <h5 class="mt-2">No Schedule Product Exists</h5>
                                                                <p class="text-muted mb-0">We've looked up the database,
                                                                    We did not get any
                                                                    product for you.</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @if (!empty($sch_product))
                                                        {{ $sch_product->onEachSide(0)->links() }}
                                                    @endif
                                                </div>

                                                <div id="gridjs-temp" class="gridjs-temp"></div>
                                            </div>
                                        </div>
                                    @endisset
                                    @isset($draft_product)
                                        <div class="tab-pane" id="productnav-draft" role="tabpanel">
                                            <div id="" class="table-card gridjs-border-none">
                                                <div role="complementary" class="gridjs gridjs-container"
                                                    style="width: 100%;">
                                                    <div class="gridjs-wrapper" style="min-height:450px">
                                                        <table role="grid" class="gridjs-table">
                                                            <thead class="gridjs-thead">
                                                                <tr class="gridjs-tr">
                                                                    <th scope="col" style="width: 30px;">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                onclick="select_all_draft(event)"
                                                                                value="option">
                                                                        </div>
                                                                    </th>
                                                                    <th data-column-id="product"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 360px;">
                                                                        <div class="gridjs-th-content">Product</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="stock"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 94px;">
                                                                        <div class="gridjs-th-content">Listing Id</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 122px;">
                                                                        <div class="gridjs-th-content">Intervention</div>
                                                                        <button tabindex="-1"
                                                                            aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 80px;">
                                                                        <div class="gridjs-th-content">Status</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="orders"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 84px;">
                                                                        <div class="gridjs-th-content">Category</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>

                                                                    <th data-column-id="published"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 200px;">
                                                                        <div class="gridjs-th-content">Drafted On</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="action" class="gridjs-th text-muted"
                                                                        style="width: 80px;">
                                                                        <div class="gridjs-th-content">Action</div>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="gridjs-tbody" id="check_draft">
                                                                {{-- @php

                                                                    dd($draft_product);
                                                                @endphp --}}
                                                                @forelse ($draft_product as $product)
                                                                    <tr class="gridjs-tr">
                                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                                <div class="form-check checkbox-product-list">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        value="{{ $product->product_id }}"
                                                                                        id="checkbox-1"> <label
                                                                                        class="form-check-label"
                                                                                        for="checkbox-1"></label>
                                                                                </div>
                                                                            </span></td>
                                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="flex-shrink-0 me-3">
                                                                                        @php
                                                                                            $get_product_details = get_product_details(
                                                                                                $product->product_id,
                                                                                            );
                                                                                        @endphp
                                                                                        <div class="avatar-sm bg-light rounded p-1"
                                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                                            @if ($get_product_details !== null)
                                                                                                <img src="{{ asset('assets/product_image') }}/{{ $get_product_details->image_name }}"
                                                                                                    alt=""
                                                                                                    class="img-fluid d-block">
                                                                                            @else
                                                                                                <img alt="No Image"
                                                                                                    class="img-fluid d-block">
                                                                                            @endif
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="fs-14 mb-1"><a
                                                                                                href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                                class="text-dark">{{ $product->prod_name }}</a>
                                                                                        </h5>
                                                                                        <div class="d-flex">
                                                                                            <p class="text-muted mb-0"
                                                                                                style="margin-right: 10px;">
                                                                                                SKU Code:
                                                                                                <span
                                                                                                    class="fw-medium">{{ $product->sku_code }}</span>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </span>
                                                                        </td>
                                                                        <td data-column-id="stock" class="gridjs-td">
                                                                            @php
                                                                                $list = auto_Generate_Text();
                                                                            @endphp
                                                                            {{ $list }}{{ $product->product_id }}</td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            @php
                                                                                $intervention = product_get_intervention_name(
                                                                                    $product->intervention_id,
                                                                                );
                                                                                $interventionCount = count(
                                                                                    $intervention,
                                                                                );
                                                                                // dd($intervention);
                                                                                $i = 0;
                                                                            @endphp
                                                                            <p class="text-muted mb-0">
                                                                                @foreach ($intervention as $in)
                                                                                    @if ($i < 3)
                                                                                        <span
                                                                                            class="fw-medium {{ get_badge_color('Published' . $i) }} ">{{ $in['intervention_name'] }}</span><br>
                                                                                        @php
                                                                                            $i++;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if ($interventionCount > 3)
                                                                                    <span
                                                                                        class=" badge rounded-pill bg-danger">+{{ $interventionCount - 3 }}</span>
                                                                                @endif
                                                                            </p>
                                                                        </td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            <span
                                                                                class="badge {{ get_badge_color('Draft') }}">Draft</span>
                                                                        </td>
                                                                        <td data-column-id="orders" class="gridjs-td">
                                                                            @php
                                                                                $cat = product_get_category_name(
                                                                                    $product->category_id,
                                                                                );
                                                                                $categoryCount = count($cat);
                                                                                // dd($cat);
                                                                                $i = 0;
                                                                            @endphp
                                                                            <p class="text-muted mb-0">
                                                                                @foreach ($cat as $cat)
                                                                                    @if ($i < 3)
                                                                                        <span
                                                                                            class="fw-medium {{ get_badge_color('Cat' . $i) }}">{{ $cat['category_name'] }}</span><br>
                                                                                        @php
                                                                                            $i++;
                                                                                        @endphp
                                                                                    @endif
                                                                                @endforeach
                                                                                @if ($categoryCount > 3)
                                                                                    <span
                                                                                        class=" badge rounded-pill bg-danger">+{{ $categoryCount - 3 }}</span>
                                                                                @endif
                                                                            </p>
                                                                        </td>

                                                                        <td data-column-id="published" class="gridjs-td">
                                                                            @php
                                                                                $originalDate = new DateTime(
                                                                                    $product->create_date,
                                                                                );
                                                                                $formattedDate = $originalDate->format(
                                                                                    'd M Y',
                                                                                );
                                                                                $timeObject = DateTime::createFromFormat(
                                                                                    'H:i:s A',
                                                                                    $product->create_time,
                                                                                );
                                                                                $formattedTime = $timeObject->format(
                                                                                    'H:i',
                                                                                );
                                                                            @endphp
                                                                            <span>{{ $formattedDate }}
                                                                                {{ $formattedTime }}</span>
                                                                        </td>
                                                                        <td data-column-id="action" class="gridjs-td">
                                                                            <div class="d-flex justify-content-center">

                                                                                <ul class="list-inline hstack gap-2 mb-0">
                                                                                    <li class="list-inline-item c-pointer"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="View"><a
                                                                                            class="dropdown-item"
                                                                                            href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}"
                                                                                            target="_blank"
                                                                                            style="margin: 0; padding: 0;">
                                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li class="list-inline-item edit"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="Edit">
                                                                                        <a class="dropdown-item edit-list"
                                                                                            href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}"
                                                                                            style="margin: 0; padding: 0;">
                                                                                            <i
                                                                                                class="ri-pencil-fill fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li class="list-inline-item"
                                                                                        data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="Remove">
                                                                                        <a class="dropdown-item remove-list"
                                                                                            href="#" data-id="1"
                                                                                            data-bs-toggle="modal"
                                                                                            onclick="deleteSingleProduct(event,'{{ $product->product_id }}')"
                                                                                            style="margin: 0; padding: 0;">
                                                                                            <i class="ri-delete-bin-5-fill fs-16"
                                                                                                style="margin-right: 3vh"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                            {{-- <span>
                                                                            <div class="d-flex" style="margin: 0; padding: 0;">
                                                                                <a class="dropdown-item" href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}" target="_blank" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-eye-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                                <a class="dropdown-item edit-list" href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-pencil-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                                <div class="dropdown-divider" style="margin: 0; padding: 0;"></div>
                                                                                <a class="dropdown-item remove-list" href="#" data-id="1" data-bs-toggle="modal" onclick="deleteSingleProduct(event,'{{ $product->product_id }}')" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-delete-bin-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                            </div>
                                                                            </span> --}}
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                        @if (count($draft_product) == 0)
                                                            <div class="text-center mb-5">
                                                                <lord-icon class="mt-5"
                                                                    src="https://cdn.lordicon.com/msoeawqm.json"
                                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                                    style="width:50px;height:50px">
                                                                </lord-icon>
                                                                <h5 class="mt-2">No Draft Product Exists</h5>
                                                                <p class="text-muted mb-0">We've looked up the database,
                                                                    We did not get any
                                                                    product for you.</p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @if (!empty($draft_product))
                                                        {{ $draft_product->onEachSide(0)->links() }}
                                                    @endif
                                                </div>

                                                <div id="gridjs-temp" class="gridjs-temp"></div>
                                            </div>
                                        </div>
                                    @endisset
                                    {{-- @isset($hidden)
                                        <div class="tab-pane" id="productnav-hidden" role="tabpanel">
                                            <div id="" class="table-card gridjs-border-none">
                                                <div role="complementary" class="gridjs gridjs-container"
                                                    style="width: 100%;">
                                                    <div class="gridjs-wrapper" style="min-height:450px">
                                                        <table role="grid" class="gridjs-table">
                                                            <thead class="gridjs-thead">
                                                                <tr class="gridjs-tr">
                                                                    <th scope="col" style="width: 30px;">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                onclick="select_all_draft(event)"
                                                                                value="option">
                                                                        </div>
                                                                    </th>
                                                                    <th data-column-id="product"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 360px;">
                                                                        <div class="gridjs-th-content">Product</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="stock"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 94px;">
                                                                        <div class="gridjs-th-content">Listing Id</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 101px;">
                                                                        <div class="gridjs-th-content">M.R.P</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th> --}}
                                    {{-- <th data-column-id="price"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 101px;">
                                                                        <div class="gridjs-th-content">Our Price</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="orders"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 84px;">
                                                                        <div class="gridjs-th-content">Sku Code</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>

                                                                    <th data-column-id="published"
                                                                        class="gridjs-th gridjs-th-sort text-muted"
                                                                        tabindex="0" style="width: 220px;">
                                                                        <div class="gridjs-th-content">Created On</div><button
                                                                            tabindex="-1" aria-label="Sort column ascending"
                                                                            title="Sort column ascending"
                                                                            class="gridjs-sort gridjs-sort-neutral"></button>
                                                                    </th>
                                                                    <th data-column-id="action" class="gridjs-th text-muted"
                                                                        style="width: 80px;">
                                                                        <div class="gridjs-th-content">Action</div>
                                                                    </th>
                                                                </tr>
                                                            </thead> --}}
                                    {{-- <tbody class="gridjs-tbody" id="check_draft"> --}}
                                    {{-- @php

                                                                dd($hidden);
                                                            @endphp --}}
                                    {{-- @forelse ($hidden as $product) --}}
                                    {{-- @php
                                                                dd($product);
                                                            @endphp --}}
                                    {{-- <tr class="gridjs-tr">
                                                                        <td data-column-id="#" class="gridjs-td"><span>
                                                                                <div class="form-check checkbox-product-list">
                                                                                    <input class="form-check-input"
                                                                                        type="checkbox"
                                                                                        value="{{ $product->product_id }}"
                                                                                        id="checkbox-1"> <label
                                                                                        class="form-check-label"
                                                                                        for="checkbox-1"></label>
                                                                                </div>
                                                                            </span></td>
                                                                        <td data-column-id="product" class="gridjs-td"><span>
                                                                                <div class="d-flex align-items-center">
                                                                                    <div class="flex-shrink-0 me-3">
                                                                                        @php
                                                                                            $get_product_details = get_product_details(
                                                                                                $product->product_id,
                                                                                            );
                                                                                        @endphp
                                                                                        <div class="avatar-sm bg-light rounded p-1"
                                                                                            style="overflow: hidden;padding-top:5px !important">
                                                                                            <img src="{{ asset('assets/product_image') }}/{{ $get_product_details->image_name }}"
                                                                                                alt=""
                                                                                                class="img-fluid d-block">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="flex-grow-1">
                                                                                        <h5 class="fs-14 mb-1"><a
                                                                                                href="apps-ecommerce-product-details.html"
                                                                                                class="text-dark">{{ $product->prod_name }}</a>
                                                                                        </h5>
                                                                                        <div class="d-flex">
                                                                                            <p class="text-muted mb-0" style="margin-right: 10px;">Category :
                                                                                                <span
                                                                                                    class="fw-medium">{{ $product->category_name }}</span>
                                                                                            </p>
                                                                                            @php
                                                                                                $intervention = product_get_intervention_name($product->intervention_id);
                                                                                                // dd($intervention[0]['intervention_name']);
                                                                                            @endphp
                                                                                            <p class="text-muted mb-0">Intervention :
                                                                                                <span
                                                                                                    class="fw-medium">{{ $intervention[0]['intervention_name'] }}</span>
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </span>
                                                                        </td>
                                                                        <td data-column-id="stock" class="gridjs-td">@php
                                                                            $list = auto_Generate_Text();
                                                                        @endphp
                                                                        {{$list}}{{$product->product_id}}</td>                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            <span>₹ {{ $product->product_mrp }}</span>
                                                                        </td>
                                                                        <td data-column-id="price" class="gridjs-td">
                                                                            <span>₹ {{ $product->our_price }}</span>
                                                                        </td>
                                                                        <td data-column-id="orders" class="gridjs-td">{{$product->sku_code}}</td> --}}

                                    {{-- <td data-column-id="published" class="gridjs-td">
                                                                            @php
                                                                                $originalDate = new DateTime(
                                                                                    $product->create_date,
                                                                                );
                                                                                $formattedDate = $originalDate->format(
                                                                                    'd M Y',
                                                                                );
                                                                                $timeObject = DateTime::createFromFormat(
                                                                                    'H:i:s A',
                                                                                    $product->create_time,
                                                                                );
                                                                                $formattedTime = $timeObject->format(
                                                                                    'H:i',
                                                                                );
                                                                            @endphp
                                                                            <span>{{ $formattedDate }}
                                                                                {{ $formattedTime }}</span>
                                                                        </td> --}}
                                    {{-- <td data-column-id="action" class="gridjs-td">
                                                                            <div class="d-flex justify-content-center">

                                                                                <ul class="list-inline hstack gap-2 mb-0">
                                                                                    <li class="list-inline-item c-pointer"
                                                                                        data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                                                        data-bs-placement="top" title=""
                                                                                        data-bs-original-title="View"><a class="dropdown-item" href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}" target="_blank" style="margin: 0; padding: 0;">
                                                                                            <i class="ri-eye-fill fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                                        data-bs-trigger="hover" data-bs-placement="top"
                                                                                        title="" data-bs-original-title="Edit">
                                                                                        <a class="dropdown-item edit-list" href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}" style="margin: 0; padding: 0;">
                                                                                            <i class="ri-pencil-fill fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                        <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                                            data-bs-trigger="hover" data-bs-placement="top"
                                                                                            title="" data-bs-original-title="Remove">
                                                                                            <a class="dropdown-item remove-list" href="#" data-id="1"  data-bs-toggle="modal" onclick="deleteSingleProduct(event,'{{ $product->product_id }}')" style="margin: 0; padding: 0;">
                                                                                                <i class="ri-delete-bin-5-fill fs-16" style="margin-right: 3vh"></i>
                                                                                            </a>
                                                                                        </li>
                                                                                </ul>
                                                                            </div> --}}
                                    {{-- <span>
                                                                            <div class="d-flex" style="margin: 0; padding: 0;">
                                                                                <a class="dropdown-item" href="{{ route('view_product', ['product_name' => $product->product_slug, 'product_key' => $product->product_key]) }}" target="_blank" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-eye-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                                <a class="dropdown-item edit-list" href="{{ route('edit_product', ['product_id' => Crypt::encryptString($product->product_id), 'product_type' => $product->product_type]) }}" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-pencil-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                                <div class="dropdown-divider" style="margin: 0; padding: 0;"></div>
                                                                                <a class="dropdown-item remove-list" href="#" data-id="1" data-bs-toggle="modal" onclick="deleteSingleProduct(event,'{{ $product->product_id }}')" style="margin: 0; padding: 0;">
                                                                                    <i class="ri-delete-bin-fill align-bottom text-muted" style="margin: 0;"></i>
                                                                                </a>
                                                                            </div>
                                                                            </span> --}}
                                    {{-- </td>
                                                                    </tr>
                                                                @empty
                                                                @endforelse --}}

                                    {{-- </tbody>
                                                        </table> --}}
                                    {{-- @if (count($hidden) == 0)
                                                            <div class="text-center mb-5">
                                                                <lord-icon class="mt-5"
                                                                    src="https://cdn.lordicon.com/msoeawqm.json"
                                                                    trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                                    style="width:50px;height:50px">
                                                                </lord-icon>
                                                                <h5 class="mt-2">No Hidden Product Exists</h5>
                                                                <p class="text-muted mb-0">We've looked up the database,
                                                                    We did not get any
                                                                    product for you.</p>
                                                            </div>
                                                        @endif --}}
                                    {{-- </div> --}}
                                    {{-- @if (!empty($hidden))
                                                        {{ $hidden->onEachSide(0)->links() }}
                                                    @endif --}}
                                    {{-- </div> --}}

                                    {{-- <div id="gridjs-temp" class="gridjs-temp"></div>
                                            </div>
                                        </div>
                                    @endisset --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->

    </div>
    <!-- container-fluid -->
    </div>
    <!-- removeItemModal -->
    {{--  --}}
    <div class="modal fade flip" id="deleteProduct" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a product ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your product will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_drf_product_post') }}" method="post" id="deleteProduct">
                                @csrf
                                <input type="hidden" name="selected_prod_id" id="selected_prod_id">
                                <button type="submit" class="btn btn-danger" id="delete_all_product">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="updateProduct" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop"
                        colors="primary:#f7b84b,secondary:#405189" style="width:130px;height:130px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to update a product status?</h4>
                        <p class="text-muted fs-15 mb-4">Updating your product will show and hide
                            all of your information from User-End.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('update_status_product_post') }}" method="post" id="updateProduct">
                                @csrf
                                <input type="hidden" name="selected_prod_id" id="selected_product_id">
                                <input type="hidden" name="selected_prod_status" id="selected_prod_status">
                                <button type="submit" class="btn btn-danger" id="update_product_status">Yes,
                                    Update It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--  --}}
    {{-- <div id="removeItemModal" class="modal fade zoomIn" id="deleteProduct" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure ?</h4>
                            <p class="text-muted mx-4 mb-0">Are you Sure You want to Remove this Product ?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <form action="#" method="post" id="deleteProduct">
                            @csrf
                            <input type="hidden" name="selected_prod_id" id="selected_prod_id">
                        <button type="button" class="btn w-sm btn-danger " id="delete-product">Yes, Delete
                            It!</button>
                        </form>
                    </div>
                </div>

            </div><!-- /.modal-content -->
        </div>
    </div> --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasFilter">
        <div class="offcanvas-header card-header p-3 bg-light">
            <h5 id="offcanvasFilterLabel" class="offcanvas-title">Advanced Filter</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0 p-1">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex mb-3">
                        <div class="flex-grow-1">
                            <h5 class="fs-16">Filters</h5>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="#" class="text-decoration-underline" id="clearall">Clear All</a>
                        </div>
                    </div>

                    <div class="filter-choices-input">
                        <input class="form-control" data-choices data-choices-removeItem type="text"
                            id="filter-choices-input" value="T-Shirts" />
                    </div>
                </div>

                <div class="accordion accordion-flush filter-accordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingProducts">
                            <button class="accordion-button bg-transparent shadow-none" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseProducts" aria-expanded="true"
                                aria-controls="flush-collapseProducts">
                                <span class="text-muted text-uppercase fs-12 fw-medium">Products</span>
                                <span class="badge bg-success rounded-pill align-middle ms-1 filter-badge"></span>
                            </button>
                        </h2>

                        <div id="flush-collapseProducts" class="accordion-collapse collapse show"
                            aria-labelledby="flush-headingProducts">
                            <div class="accordion-body text-body pt-0">
                                <div class="search-box search-box-sm">
                                    <input type="text" class="form-control bg-light border-0" id="searchBrandsList"
                                        placeholder="Search Products...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingCategory">
                            <button class="accordion-button bg-transparent shadow-none" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseCategory" aria-expanded="true"
                                aria-controls="flush-collapseCategory">
                                <span class="text-muted text-uppercase fs-12 fw-medium">Category</span>
                                <span class="badge bg-success rounded-pill align-middle ms-1 filter-badge"></span>
                            </button>
                        </h2>

                        <div id="flush-collapseCategory" class="accordion-collapse collapse show"
                            aria-labelledby="flush-headingCategory">
                            <div class="accordion-body text-body pt-0">
                                <ul class="list-unstyled mb-0 filter-list">
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Grocery</h5>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Fashion</h5>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <span class="badge bg-light text-muted">5</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Watches</h5>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Electronics</h5>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <span class="badge bg-light text-muted">5</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Furniture</h5>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <span class="badge bg-light text-muted">6</span>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Automotive Accessories</h5>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Appliances</h5>
                                            </div>
                                            <div class="flex-shrink-0 ms-2">
                                                <span class="badge bg-light text-muted">7</span>
                                            </div>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="#" class="d-flex py-1 align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-13 mb-0 listname">Kids</h5>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion-item -->

                    <div class="card-body border-bottom">
                        <p class="text-muted text-uppercase fs-12 fw-medium mb-4">Price</p>

                        <div id="product-price-range1"></div>
                        <div class="formCost d-flex gap-2 align-items-center mt-3">
                            <input class="form-control form-control-sm" type="text" id="minCost1" value="0" />
                            <span class="fw-semibold text-muted">to</span> <input class="form-control form-control-sm"
                                type="text" id="maxCost1" value="1000" />
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingBrands">
                            <button class="accordion-button bg-transparent shadow-none" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseBrands" aria-expanded="true"
                                aria-controls="flush-collapseBrands">
                                <span class="text-muted text-uppercase fs-12 fw-medium">Brands</span>
                                <span class="badge bg-success rounded-pill align-middle ms-1 filter-badge"></span>
                            </button>
                        </h2>

                        <div id="flush-collapseBrands" class="accordion-collapse collapse show"
                            aria-labelledby="flush-headingBrands">
                            <div class="accordion-body text-body pt-0">
                                <div class="search-box search-box-sm">
                                    <input type="text" class="form-control bg-light border-0" id="searchBrandsList"
                                        placeholder="Search Brands...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                                <div class="d-flex flex-column gap-2 mt-3 filter-check">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Boat"
                                            id="productBrandRadio5" checked>
                                        <label class="form-check-label" for="productBrandRadio5">Boat</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="OnePlus"
                                            id="productBrandRadio4">
                                        <label class="form-check-label" for="productBrandRadio4">OnePlus</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Realme"
                                            id="productBrandRadio3">
                                        <label class="form-check-label" for="productBrandRadio3">Realme</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Sony"
                                            id="productBrandRadio2">
                                        <label class="form-check-label" for="productBrandRadio2">Sony</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="JBL"
                                            id="productBrandRadio1" checked>
                                        <label class="form-check-label" for="productBrandRadio1">JBL</label>
                                    </div>

                                    <div>
                                        <button type="button"
                                            class="btn btn-link text-decoration-none text-uppercase fw-medium p-0">1,235
                                            More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion-item -->

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingDiscount">
                            <button class="accordion-button bg-transparent shadow-none collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseDiscount" aria-expanded="true"
                                aria-controls="flush-collapseDiscount">
                                <span class="text-muted text-uppercase fs-12 fw-medium">Discount</span>
                                <span class="badge bg-success rounded-pill align-middle ms-1 filter-badge"></span>
                            </button>
                        </h2>
                        <div id="flush-collapseDiscount" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingDiscount">
                            <div class="accordion-body text-body pt-1">
                                <div class="d-flex flex-column gap-2 filter-check">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="50% or more"
                                            id="productdiscountRadio6">
                                        <label class="form-check-label" for="productdiscountRadio6">50%
                                            or more</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="40% or more"
                                            id="productdiscountRadio5">
                                        <label class="form-check-label" for="productdiscountRadio5">40%
                                            or more</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="30% or more"
                                            id="productdiscountRadio4">
                                        <label class="form-check-label" for="productdiscountRadio4">
                                            30% or more
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="20% or more"
                                            id="productdiscountRadio3" checked>
                                        <label class="form-check-label" for="productdiscountRadio3">
                                            20% or more
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="10% or more"
                                            id="productdiscountRadio2">
                                        <label class="form-check-label" for="productdiscountRadio2">
                                            10% or more
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Less than 10%"
                                            id="productdiscountRadio1">
                                        <label class="form-check-label" for="productdiscountRadio1">
                                            Less than 10%
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion-item -->

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingRating">
                            <button class="accordion-button bg-transparent shadow-none collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#flush-collapseRating" aria-expanded="false"
                                aria-controls="flush-collapseRating">
                                <span class="text-muted text-uppercase fs-12 fw-medium">Rating</span>
                                <span class="badge bg-success rounded-pill align-middle ms-1 filter-badge"></span>
                            </button>
                        </h2>

                        <div id="flush-collapseRating" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingRating">
                            <div class="accordion-body text-body">
                                <div class="d-flex flex-column gap-2 filter-check">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="4 & Above Star"
                                            id="productratingRadio4" checked>
                                        <label class="form-check-label" for="productratingRadio4">
                                            <span class="text-muted">
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star"></i>
                                            </span> 4 & Above
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="3 & Above Star"
                                            id="productratingRadio3">
                                        <label class="form-check-label" for="productratingRadio3">
                                            <span class="text-muted">
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star"></i>
                                                <i class="mdi mdi-star"></i>
                                            </span> 3 & Above
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="2 & Above Star"
                                            id="productratingRadio2">
                                        <label class="form-check-label" for="productratingRadio2">
                                            <span class="text-muted">
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star"></i>
                                                <i class="mdi mdi-star"></i>
                                                <i class="mdi mdi-star"></i>
                                            </span> 2 & Above
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1 Star"
                                            id="productratingRadio1">
                                        <label class="form-check-label" for="productratingRadio1">
                                            <span class="text-muted">
                                                <i class="mdi mdi-star text-warning"></i>
                                                <i class="mdi mdi-star"></i>
                                                <i class="mdi mdi-star"></i>
                                                <i class="mdi mdi-star"></i>
                                                <i class="mdi mdi-star"></i>
                                            </span> 1
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end accordion-item -->
                </div>
            </div>
        </div>
        <div class="offcanvas-footer border p-3">
            <div class="d-flex justify-content-between gap-2">
                <button type="reset" class="btn btn-light btn-border btn-sm w-lg">Reset</button>
                <button type="button" class="btn btn-primary btn-border btn-sm w-lg"
                    id="apply_recognition">Apply</button>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/libs/nouislider/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/libs/wnumb/wNumb.min.js') }}"></script>

    <!-- gridjs js -->
    <script src="{{ asset('assets/libs/gridjs/gridjs.umd.js') }}"></script>
    <script src="https://unpkg.com/gridjs/plugins/selection/dist/selection.umd.js"></script>
    <!-- ecommerce product list -->
    {{-- <script src="{{ asset('assets/js/pages/ecommerce-product-list.init.js') }}"></script> --}}
    <script>
        var slider = document.querySelector("#product-price-range1");
        var valueMin = document.querySelector("#minCost1");
        var valueMax = document.querySelector("#maxCost1");

        noUiSlider.create(slider, {
            start: [0, 2000],
            connect: true,
            range: {
                "min": 0,
                "max": 2000
            }
        });
        slider.noUiSlider.on("update", function(values, handle) {
            if (handle) {
                valueMax.value = values[handle];
            } else {
                valueMin.value = values[handle];
            }
        });
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Product Added',
                    text: 'Product has been added successfully',
                    effect: 'fade',
                    speed: 300,
                    showIcon: true,
                    showCloseButton: true,
                    autoclose: true,
                    autotimeout: 3000,
                    gap: 20,
                    distance: 20,
                    type: 1,
                    position: 'right top'
                });
            @endif
        });
    </script>
    <script>
        function select_all(e) {
            $('body').find(`#check_pub`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function select_all_sch(e) {
            $('body').find(`#check_sch`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function select_all_draft(e) {
            $('body').find(`#check_draft`).find('input[type="checkbox"]').each(function(index, element) {
                if (element.disabled == false) {
                    element.checked = $(e.target).is(':checked');
                }
            });
        }

        function deleteMultipleCategory(e) {
            var count_category_selected = 0;
            const category_id = [];
            $(e.target).parents('body').find(`tbody`).find('input[type="checkbox"]').each(function(index,
                element) {
                if (element.checked == true) {
                    count_category_selected++;
                    console.log(element.value);
                    category_id.push(element.value);
                }
            });
            if (count_category_selected == 0) {
                Snackbar.show({
                    text: 'Please Select Atleast One Category To Proceed !',
                    pos: 'bottom-center'
                });
            } else {
                const converted_id = String(category_id);
                var deleteProduct = new bootstrap.Modal(document.getElementById('deleteProduct'), {
                    keyboard: false
                });
                $('#selected_prod_id').val(converted_id);
                deleteProduct.show();
            }

        }
    </script>
    <script>
        @if (isset($deleted) && $deleted == 'Yes')
            new Notify({
                status: 'success',
                title: 'Product Deleted',
                text: 'Product has been deleted successfully',
                effect: 'fade',
                speed: 300,
                showIcon: true,
                showCloseButton: true,
                autoclose: true,
                autotimeout: 3000,
                gap: 20,
                distance: 20,
                type: 1,
                position: 'right top'
            });
        @endif
    </script>
    <script>
        $(document).ready(function() {
            @if (isset($Pstatus))
                var productStatus = "{{ $Pstatus }}";
                console.log("Pstatus exist and value is: ", productStatus);
                setActiveTab(productStatus);
            @endif

            @if (isset($status))
                @if (is_array($status) && count($status) > 0)
                    var productStatus2 = @json($status);
                    var firstStatus = productStatus2[0].trim();
                    // console.log('Array status:', productStatus2);
                    var arrangedStatuses = ['Published', 'Scheduled', 'Draft'];

                    if (arrangedStatuses.includes(firstStatus)) {
                        // console.log(firstStatus);
                        // console.log('Yes, found');
                        setActiveTab(firstStatus);
                    } else {
                        // console.log('not found');
                    }
                @else
                    // console.log(@json($status));
                    setActiveTab(@json($status));
                @endif
            @endif

            function setActiveTab(status) {
                // $("li.nav-item").removeClass("active");
                console.log('Set active tab:', status);
                if (status === "Published") {
                    // console.log('publish active');
                    $("#published_tab").addClass('active');
                    $("#productnav-published").addClass('active');
                } else if (status === "Scheduled") {
                    // console.log('scheduled active');
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active');
                    $("#scheduled_tab").addClass('active');
                    $("#productnav-schedule").addClass('active');
                } else if (status === "Draft") {
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active');
                    // console.log('draft active');
                    $("#draft_tab").addClass('active');
                    $("#productnav-draft").addClass('active');

                } else if (status === "Hidden") {
                    $("#published_tab").removeClass('active');
                    $("#productnav-published").removeClass('active');
                    // console.log('draft active');
                    $("#hidden_tab").addClass('active');
                    $("#productnav-hidden").addClass('active');

                } else {
                    $("#published_tab").addClass('active');
                }
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            // $("#scheduled_tab").on("click", function() {
            //     $("#schTab").submit();
            // });
            // $("#published_tab").on("click", function() {
            //     $("#pubTab").submit();
            // });
            // $("#draft_tab").on("click", function() {
            //     $("#drfTab").submit();
            // });
            // $("#hidden_tab").on("click", function() {
            //     $("#hiddenTab").submit();
            // });

        });
    </script>
    <script>
        $(document).ready(function() {
            $('#dropdownMenuButton').on('click', function() {
                $('#dropdownMenuButton').toggleClass('show');
            });
        });
    </script>
    <script>
        function PublishModal(e, status, prod_id) {
            console.log(prod_id);
            var updateProduct = new bootstrap.Modal(document.getElementById('updateProduct'), {
                keyboard: false
            });
            $('#selected_product_id').val(prod_id);
            $('#selected_prod_status').val(status);
            updateProduct.show();
        }
    </script>
    <script>
        document.getElementById("updateProduct").addEventListener("submit", function(event) {
            let btn = document.getElementById("update_product_status");
            btn.disabled = true; // Disable the button
            btn.innerHTML =
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...';
        });
    </script>

    <script>
        function deleteSingleProduct(e, prod_id) {
            var deleteProduct = new bootstrap.Modal(document.getElementById('deleteProduct'), {
                keyboard: false
            });
            $('#selected_prod_id').val(prod_id);
            deleteProduct.show();
        }
        $('#delete_product').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });
    </script>
    <script>
        // $(document).ready(function() {
        // $('#product_name').on('input', function() {
        //     var name = $('#product_name').val();
        //     $('input[name="pname"]').val(name);
        //     console.log(name);
        // });
        // });
        $("#schTab").on("click", function() {
            $("#published_tab").removeClass('active');
            $("#productnav-published").removeClass('active');
            $("#scheduled_tab").addClass('active');
            $("#productnav-schedule").addClass('active');
            $("#draft_tab").removeClass('active');
            $("#productnav-draft").removeClass('active');
            $("#hidden_tab").removeClass('active');
            $("#productnav-hidden").removeClass('active');
        });
        $("#pubTab").on("click", function() {
            $("#published_tab").addClass('active');
            $("#productnav-published").addClass('active');
            $("#scheduled_tab").removeClass('active');
            $("#productnav-schedule").removeClass('active');
            $("#draft_tab").removeClass('active');
            $("#productnav-draft").removeClass('active');
            $("#hidden_tab").removeClass('active');
            $("#productnav-hidden").removeClass('active');
        });
        $("#drfTab").on("click", function() {
            $("#published_tab").removeClass('active');
            $("#productnav-published").removeClass('active');
            $("#scheduled_tab").removeClass('active');
            $("#productnav-schedule").removeClass('active');
            $("#draft_tab").addClass('active');
            $("#productnav-draft").addClass('active');
            $("#hidden_tab").removeClass('active');
            $("#productnav-hidden").removeClass('active');
        });
        $("#hiddenTab").on("click", function() {
            $("#published_tab").removeClass('active');
            $("#productnav-published").removeClass('active');
            $("#scheduled_tab").removeClass('active');
            $("#productnav-schedule").removeClass('active');
            $("#draft_tab").removeClass('active');
            $("#productnav-draft").removeClass('active');
            $("#hidden_tab").addClass('active');
            $("#productnav-hidden").addClass('active');
        });
    </script>
@endsection
