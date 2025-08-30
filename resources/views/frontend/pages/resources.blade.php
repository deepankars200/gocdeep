@extends('frontend.layout.master_layout2')
@section('main-content')
    <style>
        @media (max-width: 400px) {
            .container {
                display: block;
            }
        }

        .info-box .row [class*="col-"] {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            border-left: 1px solid rgba(255, 255, 255, 0.2);
        }

        .info-box .row [class*="col-"]:last-child {
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        @media (max-width: 767px) {
            .info-box .row [class*="col-"]:nth-child(2) {
                border-right: 1px solid rgba(255, 255, 255, 0.2);
            }
        }

        .py1 {
            padding: 0;
        }



        /* Avatar --------- */
        .serial-number {
            position: absolute;
            top: -25px;
            left: 100%;
            transform: translateX(340%);
            font-size: 16px;
            font-weight: bold;
            background: transparent;
            padding: 0px 5px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            z-index: 1;
        }

        .avatar {
            position: relative;
            display: inline-block;
            font-size: 1rem;
            width: 8rem;
            height: 5rem;
        }

        @media(min-width: 992px) {
            .avatar {
                width: 10rem;
                height: 10rem;
            }
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            /* -o-object-fit: cover; */
            object-fit: cover;
        }

        .badge {
            display: inline-block;
            padding: 5px;
            font-size: 75%;
            font-weight: 600;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 5px;
        }

        .badge-soft-secondary {
            color: #fff;
            background-color: #0dcaf0;
            margin-top: 20px;
            /* margin-left: 0px; */
        }

        .badge-soft-info {
            color: #0dcaf0;
            background-color: rgba(13, 202, 240, 0.1);
        }

        .avatar.header-avatar img {
            height: auto;

            max-width: 100%;
        }

        .cand-info {
            margin-top: 0;

        }

        .file-details {
            font-size: 1.1em;
            color: #555;
            padding-top: 2px;
        }

        .file-type {
            background-color: #16754D;
            color: #fff;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: bold;
        }

        .file-size,
        .file-date,
        .file-time,
        .file-author {
            font-weight: bold;
        }


        /* responsivee */
        @media (max-width: 400px) {

            .avatar-img {
                height: 100%;
                width: 100%;
            }

            .fs-12 {
                font-size: 9px;
            }

            .fw-semibold {
                font-size: 12px;
            }

            .cand-info {
                font-size: 8px;
            }

            .price-area {
                flex-direction: column;
            }

            .main-price {
                font-size: 10px;
            }

            .product-price {
                font-size: 8px;
            }

            .btn-primary {
                font-size: 9px;
            }

            .serial-number {
                font-size: 10px;
                padding: 1px 4px;
            }

            .file-details {
                font-size: 0.9em;
                line-height: 1.4;
            }

            .file-type {
                /* padding: 2px 6px; */
                font-size: 0.9em;
            }
        }

        /* ribbon */
        .ribbon {
            width: 90px;
            /* Increased width */
            height: 90px;
            /* Increased height */
            position: absolute;
            top: -10px;
            left: -10px;
            overflow: hidden;
        }

        .ribbon::before,
        .ribbon::after {
            position: absolute;
            content: "";
            z-index: -1;
            display: block;
            border: 8px solid #5153d1;
            /* Increased border size */
            border-top-color: transparent;
            border-left-color: transparent;
        }

        .ribbon::before {
            top: 0px;
            right: 30px;
            /* Adjusted position to fit new size */
        }

        .ribbon::after {
            bottom: 30px;
            /* Adjusted position to fit new size */
            left: 0px;
        }

        .ribbon span {
            position: absolute;
            top: 15px;
            right: 15px;
            transform: rotate(-45deg);
            width: 100px;
            background: #a26bfa;
            color: #fff;
            text-align: center;
        }



        /* back card1 */


        .rowone {
            justify-content: flex-start;
            display: flex;
            flex-flow: row wrap;
            gap: 20px;
            margin: 30px 3px;
        }


        .product--pink,
        .product--yellow,
        .product--green,
        .product--red,
        .product--orange,
        .product--blue {
            box-shadow: 1px 5px 15px #CCC;
            width: 15em;
            height: 300px;
            border-radius: 5px;
            padding: 2em;
            /* margin: 1em; */
            overflow: hidden;
            position: relative;
            flex: auto;
        }

        .product--blue {
            background: linear-gradient(-45deg, #92DCE5 50%, rgba(255, 255, 255, 0.5) 50%);
        }

        .product--orange {
            background: linear-gradient(-45deg, #EF6F6C 50%, rgba(255, 255, 255, 0.5) 50%);
        }

        .product--red {
            background: linear-gradient(-45deg, #E84855 50%, rgba(255, 255, 255, 0.5) 50%);
        }

        .product--green {
            background: linear-gradient(-45deg, #70C1B3 50%, rgba(255, 255, 255, 0.5) 50%);
        }

        .product--yellow {
            background: linear-gradient(-45deg, #E8DB7D 50%, rgba(255, 255, 255, 0.5) 50%);
        }

        .product--pink {
            background: linear-gradient(-45deg, #FF386D 50%, rgba(255, 255, 255, 0.5) 50%);
        }


        .product--blue img,
        .product--orange img,
        .product--red img,
        .product--green img,
        .product--yellow img,
        .product--pink img {
            max-width: 100%;
            height: auto !important;
            text-align: center;
        }

        .product_inner {
            display: flex;
            align-items: center;
            flex-flow: column wrap;
        }

        .product_inner p {
            color: black;
            margin: 0;
            padding: 1px;
        }


        /*  */




        /* card part */
        .cards {
            /* padding: 0vh 4vh; */
            /* position: relative; */
            bottom: 55vh;
            gap: 18px;
            height: 500px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            overflow-x: hidden;
            margin-top: 20px;
        }



        /* @media screen and (min-width: 900px) and (max-width: 1150px) {
                          .cards {
                            max-width: 900px;
                            margin: auto;
                          }
                        } */

        @media screen and (max-width: 650px) {
            .cards {
                grid-template-columns: 1fr;

            }
        }

        @media screen and (max-width: 530px) {
            .cards {
                /* height: 3345px; */
                height: 2000px;
                margin: auto;
            }
        }

        .card {
            padding: 20px;
            height: 460px;
            background-color: #fff;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .card img {
            max-height: 300px;
            max-width: 320px;
        }


        .cardtwo {
            padding: 20px;
            height: 459px;
            background-color: #fff;
            position: relative;
            display: flex;
            flex-direction: column;
            margin: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }

        .cardtwo img {
            height: 120px;
            object-fit: cover;
            width: 100%;
            margin: 5px;
            width: 95%;
            max-height: 120px;
            max-width: 320px;
        }


        @media screen and (max-width: 650px) {
            .card .cardtwo {
                padding: 10px 10px;
                margin-top: 0px;
                height: 70vh;
            }
        }

        @media screen and (max-width: 530px) {
            .card .cardtwo {
                padding: 10px 10px;
                margin: 0;
                height: 60vh;
            }
        }

        .card .cardtwo a {
            position: absolute;
            bottom: 20px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            color: #017184;
        }

        .card .cardtwo a:hover {
            --red: #c7511f;
            color: var(--red);
            text-decoration: 1px solid var(--red) underline;
        }

        .cardHeading {
            padding: 6px 0px;
            line-height: 1.;
            font-size: 21px;
            font-weight: 700;
        }

        .cardContainer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .product {
            line-height: 1.2;
        }

        .product img {
            height: 78%;
            width: 100%;
        }

        .product p {
            text-decoration: none;
            font-size: 14px;
            color: #222;
        }

        .card:nth-child(1) img {
            width: 100%;
        }

        .flex-container {
            padding: 0;
            margin: 0;
            list-style: none;
            display: flex;
            flex-flow: row wrap;
        }


        .card-item {
            display: block;
            border-radius: 5px;
            width: 202px;
            /* Adjusted width for larger images */
            margin: 10px;
            line-height: 1.3;
            overflow: hidden;
        }

        .card-item>a {
            background: #fff;
            display: block;
            color: #666;
            text-decoration: none;
        }

        .card-imgtwo {
            width: 100%;
            height: 200px;
            max-height: 200px;
            /* Increased height for larger images */
            /* background: #ccc;
                                text-align: center;
                                font-size: 4em;
                                color: #fff;
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                resize: vertical; */
        }

        .card-imgtwo img {
            height: 100%;
            width: 100%;
            object-fit: cover;
        }

        .card-des {
            padding: 20px 15px 15px;
        }

        .card-title {
            display: block;
            font-weight: bold;
            font-size: 1em;
            margin-bottom: 10px;
            color: #000;
        }

        .card-special {
            text-align: center;
        }

        .card-special .card-tag {
            display: block;
            text-transform: uppercase;
            color: #000;
            font-size: 0.8em;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .card-special .card-title {
            font-size: 1.5em;
            margin-bottom: 20px;
        }

        .card-ad {
            width: 540px;
            /* Replaced calc(var(--card-width) * 2) with 540px */
        }

        @media (max-width: 400px) {
            .card-item {
                width: 100%;
                /* Make cards full-width on small screens */
                margin: 10px 0;
            }

            .card-img {
                height: 150px;
                /* Reduced height for smaller screens */
            }

            .card-des {

                padding: 15px 10px 10px;
                height: 100px;
            }


            .card-title {
                font-size: 0.9em;
                height: 40px;
                /* Adjusted height for smaller screens */
            }

            .card-paragraph {
                font-size: 0.9em;
                line-height: 1.4;
                height: 50px;
                /* Adjusted height for smaller screens */
            }

        }
    </style>
    <!-- Start Page Title -->
    <div class="page-header bg-img-hero" data-image-src="assets/img/header/page-title-03.png">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <h1 class="text-center mb-3 fw-bold"> Free Educational <span class="text-primary underline position-relative">Resources
                    </span></h1>
                    <p class="fs-17">Explore our collection of free downloadable educational resources. Designed to support
                        parents, caregivers and educators, there cover basic education, behavioural skills, and creative
                        elements. Download, use, share, and come back for more!</p>
                </div>
            </div>
        </div>
    </div>
    <!-- /.End Page Title -->

    <!-- Start Search Form -->
    <div class="container search-form__wrap">
        <div class="bg-white rounded-4 search-form shadow">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-4 col-8">
                    <!-- Start Search Result -->
                    <h6 class="fs-18 fw-semibold mb-0 text-xl-center">
                        <strong>{{ isset($AllresourceCount) ? $AllresourceCount : 0 }}</strong> result for All Resources
                    </h6>
                    <!-- End Search Result -->
                </div>
                <div class="col-lg-9 col-md-8 col-4">
                    <!-- Start Button For Mobile -->
                    <div class="d-flex justify-content-end d-lg-none">
                        <!-- Start Search Button For Mobile -->
                        <button type="button" class="btn btn-outline-success btn-sm btn-offcanvas__search"> <i
                                class="fa-solid fa-magnifying-glass fs-16"></i></button>
                        <!-- End Search Button For Mobile -->
                        <!-- Start Filters Button For Mobile -->
                        <button type="button" class="btn btn-outline-success btn-sm btn-offcanvas__filters ms-2 "> <i
                                class="fa-solid fa-sliders fs-16"></i></button>
                        <!-- End Filters Button For Mobile -->
                    </div>
                    <!-- End Button For Mobile -->
                    <!-- Start Search Input Content -->
                    <div class="row g-lg-2 g-xl-3 g-xxl-4 search-input__content d-none d-lg-flex">

                        <div class="col-lg-10">
                            <!-- Start Search Input With Icon -->
                            <div class="form-group has-icon">
                                <label class="required">Search </label>
                                <input type="text" class="form-control" placeholder="Search resources"><i
                                    class="fa-solid fa-magnifying-glass form-icon fs-16 position-absolute top-50"></i>
                            </div>
                            <!-- End Search Input With Icon -->
                        </div>
                        <div class="col-lg-1">
                            <!-- Start Search Button -->
                            <button type="button" class="btn btn-search btn-warning"> <i
                                    class="fa-solid fa-magnifying-glass"></i> </button>
                            <!-- End Search Button -->
                        </div>
                    </div>
                    <!-- End Search Input Content -->
                </div>
            </div>
        </div>
    </div>
    <!-- /.End Search Form -->
    <br>

    @isset($resourceData)
        @php
            // dd($resourceData);
            $count = 1;
        @endphp
        <div class="py-1">
            @foreach ($resourceData as $item)
                <div class="container mb-3">

                    <div class="bg-white header-body mb-1 overflow-hidden rounded rounded-4 shadow position-relative"
                        style="width: 100%;">
                        <div class="ribbon"><span>{{ $count }}</span></div>

                        <div class="align-items-center g-0 py- px-4 row">
                            <div class="col">
                                <div class="d-sm-flex align-items-center">
                                    <div class="flex-shrink-0 mb-2 mb-sm-0 text-center">
                                        <div class="avatar header-avatar p-1 p-sm-2
                             shadow"
                                            style="height: 70px; width: 70px;">

                                            <img src="{{ asset('assets/resource_image_thumbnails') }}/{{ $item->res_thumbnail }}"
                                                alt="..." class="avatar-img" style="height: 100%; width: 100%;">
                                            <!-- <div class="online position-absolute">
                                                                        <span class="heartbit"></span> <span class="point"></span>
                                                                    </div> -->
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-sm-3"
                                        style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis;">
                                        <h2 class="fw-semibold mb-1" style="font-size: 14px;">{{ $item->res_title }}</h2>
                                        @php
                                            $text = strip_tags(html_entity_decode($item->res_description));
                                            $res_desc = strlen($text) > 50 ? substr($text, 0, 49) . '...' : $text;
                                        @endphp
                                        <h6 class="fs-12 l-spacing-1 mb-1" style="font-size: 10px;">{{ $res_desc }}</h6>
                                        <div class="d-flex flex-wrap gap-1 fs-10 cand-info" style="margin-top: 0;">
                                            <div class="file-details">
                                                File - Type <span class="file-type">{{ $item->file_type }}</span> |
                                                @php
                                                    $file_size_mb = number_format($item->file_size, 3);
                                                @endphp
                                                Size: <span class="file-size">{{ $file_size_mb }} MB</span> |
                                                @php
                                                    $timeComponents = explode(':', $item->res_update_time);
                                                    $hour = $timeComponents[0];
                                                    $minute = $timeComponents[1];
                                                    $ampm = substr($timeComponents[2], -2);
                                                    $dateWithoutTime = \DateTime::createFromFormat(
                                                        'Y-m-d',
                                                        $item->res_update_date,
                                                    )->format('d M Y');
                                                @endphp
                                                <span class="file-date"><i class="ti-calendar"></i>
                                                    {{ $dateWithoutTime }}</span>
                                                <span class="file-time"><i class="ti-alarm-clock"></i>
                                                    {{ $hour }}:{{ $minute }} {{ $ampm }}</span>
                                                @php
                                                    $getName = get_contributer_name($item->res_contributor);
                                                @endphp
                                                <span class="file-author"><i class="ti-user"></i> {{ $getName }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-auto">
                                <div class="mt-2 mt-md-0 mb-1">
                                    <div class="align-items-center d-flex justify-content-center price-area">

                                        <div class="mt-2 text-center" style="margin-right: 25px;">
                                            <div class="category">
                                            <span class="file-type">Biswajit</span>
                                            </div>
                                            <strong class="small" style="font-size: 15px;">1500+</strong>
                                            <div class="small" style="font-size: 12px;">Downloads</div>
                                        </div>
                                        <div>
                                            <button type="button" class="btn btn-primary fw-medium w-100" style="font-size: 10px;">
                                                <i class="fa-solid fa-download"></i> Download
                                            </button>
                                        </div>

                                        <div class="mt-1 text-center">
                                            <strong class="small" style="font-size: 15px;">1500</strong>
                                            <div class="small" style="font-size: 12px;">Downloads</div>
                                        </div>
                                    </div>
                                    <a href="{{ asset('assets/resource_file') }}/{{ $item->file }}"
                                        download="{{ $item->res_file_name }}" class="btn btn-primary fw-medium mb-1 w-100"
                                        style="font-size: 10px;">
                                        <i class="fa-solid fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @php
                    $count++;
                @endphp
            @endforeach
            @if (!empty($resourceData))
                {{-- new pagination start --}}
                @if ($resourceData->hasPages())
                    <ul class="pagination" role="navigation"
                        style="display: flex; justify-content:
                    center;">
                        {{-- Previous Page Link --}}
                        @if ($resourceData->onFirstPage())
                            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                                <span class="page-link" aria-hidden="true">&lsaquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $resourceData->previousPageUrl() }}" rel="prev"
                                    aria-label="@lang('pagination.previous')">&lsaquo;</a>
                            </li>
                        @endif

                        <?php
                        $start = $resourceData->currentPage() - 2; // show 3 pagination links before current
                        $end = $resourceData->currentPage() + 2; // show 3 pagination links after current
                        if ($start < 1) {
                            $start = 1; // reset start to 1
                            $end += 1;
                        }
                        if ($end >= $resourceData->lastPage()) {
                            $end = $resourceData->lastPage();
                        } // reset end to last page
                        ?>

                        @if ($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $resourceData->url(1) }}">{{ 1 }}</a>
                            </li>
                            @if ($resourceData->currentPage() != 4)
                                {{-- "Three Dots" Separator --}}
                                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
                            @endif
                        @endif
                        @for ($i = $start; $i <= $end; $i++)
                            <li class="page-item {{ $resourceData->currentPage() == $i ? ' active' : '' }}">
                                <a class="page-link" href="{{ $resourceData->url($i) }}">{{ $i }}</a>
                            </li>
                        @endfor
                        @if ($end < $resourceData->lastPage())
                            @if ($resourceData->currentPage() + 3 != $resourceData->lastPage())
                                {{-- "Three Dots" Separator --}}
                                <li class="page-item disabled" aria-disabled="true"><span class="page-link">...</span></li>
                            @endif
                            <li class="page-item">
                                <a class="page-link"
                                    href="{{ $resourceData->url($resourceData->lastPage()) }}">{{ $resourceData->lastPage() }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if ($resourceData->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $resourceData->nextPageUrl() }}" rel="next"
                                    aria-label="@lang('pagination.next')">&rsaquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                                <span class="page-link" aria-hidden="true">&rsaquo;</span>
                            </li>
                        @endif
                    </ul>
                @endif
                {{-- new pagination end --}}
            @endif
        </div>
    @endisset
    {{-- <div class="container">
        <header>
            <ul>
                <!-- <i class='fa fa-shopping-cart'>
                <span class='counter'></span>
            </i> -->
            </ul>
        </header>
        <div class='rowone'>
            <div class='product--blue'>
                <div class='product_inner'>
                    <img src='http://wellandgood.com/wp-content/uploads/2012/07/Nike-Free-30-Womens-Running-Shoe-511495_600_A.png' width='300'>
                    <p>Nike Air (Women)</p>
                    <p>Size 7</p>
                    <p>Price £199.99</p>
                    <br>
                    <a href="#" class="show-more">show more</a>
                </div>

            </div>
            <div class='product--orange'>
                <div class='product_inner'>
                    <img src='http://wellandgood.com/wp-content/uploads/2012/07/Nike-Free-30-Womens-Running-Shoe-511495_600_A.png' width='300'>

                    <p>Nike Air (Men)</p>
                    <p>Size 10</p>
                    <p>Price £99.99</p>
                    <br>
                    <a href="#" class="show-more">show more</a>
                </div>

            </div>
            <div class='product--red'>
                <div class='product_inner'>
                    <img src='http://wellandgood.com/wp-content/uploads/2012/07/Nike-Free-30-Womens-Running-Shoe-511495_600_A.png' width='300'>
                    <p>Nike Air (Women)</p>
                    <p>Size 8</p>
                    <p>Price £399.99</p>
                    <br>
                    <a href="#" class="show-more">show more</a>
                </div>

            </div>
            <div class='product--green'>
                <div class='product_inner'>
                    <img src='http://wellandgood.com/wp-content/uploads/2012/07/Nike-Free-30-Womens-Running-Shoe-511495_600_A.png' width='300'>
                    <p>Nike Air (Men)</p>
                    <p>Size 11</p>
                    <p>Price £299.99</p>
                    <br>
                    <a href="#" class="show-more">show more</a>
                </div>

            </div>
            <div class='product--yellow'>
                <div class='product_inner'>
                    <img src='http://wellandgood.com/wp-content/uploads/2012/07/Nike-Free-30-Womens-Running-Shoe-511495_600_A.png' width='300'>
                    <p>Nike Air (Women)</p>
                    <p>Size 11</p>
                    <p>Price £299.99</p>
                    <br>
                    <a href="#" class="show-more">show more</a>
                </div>
            </div>

        </div>
    </div>

    <div class="container">
        <div class="cards">

            <a href="https://amazon.in">
                <div class="cardtwo">
                    <div class="card-heading">
                        Bluetooth Calling Smartwatch starts at ₹1,999
                    </div>
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROJmGQU-YJkAWvjqyS0zA6Ul5zqRPNBK_8YA&s" alt="Smartwatch" />
                    <div class="card-body">
                        <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quibusdam, nulla!</p>
                    </div>

                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROJmGQU-YJkAWvjqyS0zA6Ul5zqRPNBK_8YA&s" alt="Smartwatch" />
                    <div class="card-body">
                        <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing</p>
                    </div>
                </div>
            </a>


            <!-- card 2 -->
            <div class="card">
                <div class="cardHeading">Revamp your home in style</div>
                <div class="cardContainer">
                    <!-- <div class="product cardtwo cardcont"> -->

                    <div class="product">
                        <img decoding="async" src="https://images.rawpixel.com/image_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIyLTExL3BmLXMxMDgtcG0tNDExMy1tb2NrdXAuanBn.jpg" alt="" />
                        <p>Home furnishings</p>
                    </div>
                    <!-- </div> -->
                    <div class="product">
                        <img decoding="async" src="https://images.rawpixel.com/image_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIyLTExL3BmLXMxMDgtcG0tNDExMy1tb2NrdXAuanBn.jpg" alt="" />
                        <p>Home furnishings</p>
                    </div>
                    <div class="product">
                        <img decoding="async" src="https://images.rawpixel.com/image_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIyLTExL3BmLXMxMDgtcG0tNDExMy1tb2NrdXAuanBn.jpg" alt="" />
                        <p>Home storage</p>
                    </div>
                    <div class="product">
                        <img decoding="async" src="https://images.rawpixel.com/image_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIyLTExL3BmLXMxMDgtcG0tNDExMy1tb2NrdXAuanBn.jpg" alt="" />
                        <p>Lighting solutions</p>
                    </div>
                </div>
                <a href="https://amazon.in">Explore all</a>
            </div>
            <!-- card 3 -->
            <div class="card">
                <div class="cardHeading">Up to 75% off | Headphones</div>
                <div class="cardContainer">
                    <div class="product">
                        <img decoding="async" src="https://images.pexels.com/photos/2536965/pexels-photo-2536965.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="" />
                        <p>Up to 75% off | boAt</p>
                    </div>
                    <div class="product">
                        <img decoding="async" src="https://images.pexels.com/photos/2536965/pexels-photo-2536965.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="" />
                        <p>Up to 75% off | boult</p>
                    </div>
                    <div class="product">
                        <img decoding="async" src="https://images.pexels.com/photos/2536965/pexels-photo-2536965.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="" />
                        <p>Up to 75% off | Noise</p>
                    </div>
                    <div class="product">
                        <img decoding="async" src="https://images.pexels.com/photos/2536965/pexels-photo-2536965.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="" />
                        <p>Up to 75% off | Zebronics</p>
                    </div>
                </div>
                <a href="https://amazon.in">See all offers</a>
            </div>
            <!-- card 4 -->


            <a href="https://amazon.in">
                <div class="cardtwo">
                    <div class="card-heading">
                        Bluetooth Calling Smartwatch starts at ₹1,999
                    </div>
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROJmGQU-YJkAWvjqyS0zA6Ul5zqRPNBK_8YA&s" alt="Smartwatch" />
                    <div class="card-body">
                        <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quibusdam, nulla!</p>
                    </div>
                    <div class="card-heading">

                    </div>
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcROJmGQU-YJkAWvjqyS0zA6Ul5zqRPNBK_8YA&s" alt="Smartwatch" />
                    <div class="card-body">
                        <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing</p>
                    </div>
                </div>
            </a>





        </div>
    </div> --}}
    <div class="container mt-5">


        <!-- Main Content Section -->
        <div class="row">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-column flex-md-row">
                    <h2>You Might Be Interested In</h2>
                    <a href="{{ route('homepage_shorts') }}" class="see-more">See more</a>
                </div>
            </div>

            <div class="container">
                <ul class="flex-container justify-content-between">
                    @php
                        $count1 = 1;
                    @endphp
                    @foreach ($interestedShorts as $id)
                        @php
                            // dd($id);
                            $item = GetPubShortsData($id);
                            // dd($item);
                        @endphp
                        @if ($count1 == 3)
                            <li class="card-item card-special">
                                <a href="#">
                                    <div class="card-des">
                                        <span class="card-tag">Careers</span>
                                        <span class="card-title" style="
                                        margin-bottom: 0;
                                    ">10 Things Chemists Should Never Do</span>
                                        <p>Nulla at nulla justo, eget luctus tortor. Nulla facilisi. Duis aliquet egestas
                                            purus in
                                            blandit. Curabitur vulputate, ligula lacinia
                                        </p>
                                    </div>
                                </a>
                            </li>
                        @endif
                        <li class="card-item">
                            <a href="#">
                                <div class="card-imgtwo">
                                    <img src="{{ asset('assets/shorts_image') }}/{{ $item->shorts_thumbnail }}"
                                        class="img-fluid" alt="{{ $item->thumbnail_alt_name }}">
                                </div>
                                <div class="card-des">
                                    @php

                                        $shorts_description =
                                            strlen($item->shorts_description) > 56
                                                ? substr($item->shorts_description, 0, 55) . '...'
                                                : $item->shorts_description;
                                    @endphp
                                    <span class="card-title">{!! $shorts_description !!}</span>
                                </div>
                            </a>
                        </li>
                        @php
                            $count1 = $count1 + 1;
                        @endphp
                    @endforeach
            </div>
        </div>
    </div>
    @include('frontend.include.footer2')
@endsection
@section('script')
    <script>
        var url = window.location.href;
        var urlParams = new URLSearchParams(window.location.search);
        var pageNumber = urlParams.get('page');

        console.log(pageNumber);

    </script>
@endsection
