@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Reviews</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Setting</a></li>
                                <li class="breadcrumb-item active">Manage Review</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            @php
                // dd($allReview->total());
            @endphp
            <div class="row">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body row widget-separator">
                            @php
                                $totalReviews = $allReviews->count();
                                $totalRatingSum = $allReviews->sum('r_rating');
                                $averageRating = $totalReviews > 0 ? round($totalRatingSum / $totalReviews, 2) : 0;
                                $ratings = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
                                foreach ($allReviews as $review) {
                                    $rating = (int) $review->r_rating;
                                    if (isset($ratings[$rating])) {
                                        $ratings[$rating]++;
                                    }
                                }
                                $ratingPercentages = [];
                                foreach ($ratings as $star => $count) {
                                    $ratingPercentages[$star] = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                                }
                            @endphp
                            <div class="col-sm-5 border-shift border-end">
                                <h2 class="text-info">{{ $averageRating }}<i class="bx bxs-star mb-2 ms-1 fs-20"></i></h2>
                                <p class="fw-medium mb-1">Total {{ count($allReviews) }} reviews</p>
                                <p class="text-muted">All reviews are from genuine customers</p>
                                {{-- <span class="badge badge-soft-info p-2 mt-4 mb-sm-0 ps-4 pe-4">+5 This week</span> --}}
                                <hr class="d-sm-none">
                            </div>
                            <div
                                class="col-sm-7 gy-1 text-nowrap d-flex flex-column justify-content-between ps-4 gap-2 pe-3">
                                @foreach ([5, 4, 3, 2, 1] as $star)
                                    <div class="d-flex align-items-center gap-3">
                                        <small>{{ $star }} Star</small>
                                        <div class="progress w-100" style="height:10px;">
                                            <div class="progress-bar bg-info" role="progressbar"
                                                style="width: {{ $ratingPercentages[$star] }}%"
                                                aria-valuenow="{{ round($ratingPercentages[$star], 2) }}" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                        <small class="w-px-20 text-end">{{ $ratings[$star] }}</small>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body row widget-separator">
                            <div class="col-sm-5 border-shift border-end">
                                <div class="mb-5">
                                    <h4 class="mb-2 text-nowrap">Reviews statistics</h4>
                                    <p class="mb-0"> <span class="me-2">12 New reviews</span>
                                        <span class="badge badge-soft-success p-2 ">+8.4%</span>
                                    </p>
                                </div>

                                <div>
                                    <h5 class="mb-2 fw-normal">
                                        <span class="text-success me-1">87%</span>Positive reviews
                                    </h5>
                                    <small class="text-muted">Weekly Report</small>
                                </div>
                            </div>
                            <div class="col-sm-7 d-flex justify-content-sm-end align-items-end" style="position: relative;">
                                {{-- <div id="column_chart_datalabel" data-colors='["--vz-success"]' class="apex-charts"
                                    dir="ltr"></div> --}}
                                <div id="column_chart_datalabel" data-chart="{{ json_encode(array_values($ratings)) }}"
                                    data-labels="{{ json_encode(array_keys($ratings)) }}" class="apex-charts"
                                    dir="ltr">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Best Selling Products</h4>
                        </div><!-- end card header -->
                        @php
                            // dd($allReview);
                        @endphp
                        <div class="card-body">
                            <div class="table-responsive table-card">
                                @isset($allReview)
                                    <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                        <thead class="text-muted table-light" style="height: 48px">
                                            <tr class="text-uppercase">
                                                <th scope="col" style="width: 25px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="checkAll"
                                                            onclick="select_all(event)" value="option">
                                                    </div>
                                                </th>
                                                <th class="sort" data-column-id="product" data-sort="customer_name"
                                                    style="width:180px;">Review</th>
                                                <th class="sort text-center" data-column-id="stock" data-sort="product_name"
                                                    style="width:80px;">Product Name</th>
                                                <th class="sort text-center" data-column-id="author" data-sort="product_name"
                                                    style="width:80px;">Author</th>
                                                <th class="sort text-center" data-column-id="orders" data-sort="date"
                                                    style="width:150px;">Rating</th>
                                                <th class="sort text-center" data-column-id="published" data-sort="published"
                                                    style="width:120px;">
                                                    Published</th>
                                                {{-- <th class="sort text-center" data-column-id="update" data-sort="update"
                                                style="width:120px;">Last
                                                Update</th> --}}
                                                {{-- <th class="sort text-center" data-column-id="city" data-sort="city"
                                                style="width:80px">Action
                                            </th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($allReview as $item)
                                                @php
                                                    // dd($item);
                                                @endphp
                                                <tr>
                                                    <td data-column-id="#" class="gridjs-td"><span>
                                                            <div class="form-check checkbox-product-list">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $item->r_id }}" id="checkbox-1"> <label
                                                                    class="form-check-label" for="checkbox-1"></label>
                                                            </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="product" class="gridjs-td">
                                                        <span>
                                                            <div class="d-flex align-items-center">
                                                                {{-- <div class="flex-shrink-0 me-3">
                                                                <div class="avatar-sm bg-light rounded p-1 d-flex align-items-center"
                                                                    style="overflow: hidden;padding-top:5px !important">
                                                                    <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $blog->blog_thumbnail }}"
                                                                        alt="" class="img-fluid d-block">
                                                                </div>
                                                            </div> --}}
                                                                <div class="flex-grow-1">
                                                                    <h5 class="fs-14 mb-1">
                                                                        @php
                                                                            $r_title = substr($item->r_title, 0, 60);
                                                                        @endphp
                                                                        {!! $r_title !!}</h5>
                                                                    <div class="d-flex">
                                                                        <p class="text-muted mb-0"
                                                                            style="margin-right: 10px;">
                                                                            Message:
                                                                            @php

                                                                                $r_msg = substr($item->r_msg, 0, 70);
                                                                            @endphp
                                                                            <span
                                                                                class="fw-medium">{{ $r_msg }}...</span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                        </span>
                                                    </td>
                                                    <td data-column-id="stock" class="gridjs-td text-center">
                                                        @php
                                                            $get_product = get_productDetails($item->prod_id);
                                                            // dd($get_product->prod_name);
                                                        @endphp
                                                        {{ $get_product->prod_name }}
                                                    </td>
                                                    @php
                                                        $author_name = get_Author_name($item->u_id);
                                                    @endphp
                                                    <td data-column-id="stock" class="gridjs-td text-center">
                                                        <span class="fw-medium">{{ $author_name }}</span>
                                                    </td>
                                                    <td data-column-id="orders" class="gridjs-td text-center">
                                                        {{ $item->r_rating }} <i class="bx bxs-star mb-2 ms-1 fs-20"></i>
                                                    </td>
                                                    <td data-column-id="published" class="gridjs-td">
                                                        @php
                                                            $timeComponents = explode(':', $item->r_time);
                                                            $hour = $timeComponents[0];
                                                            $minute = $timeComponents[1];
                                                            $ampm = substr($timeComponents[2], -2);
                                                            $dateWithoutTime = \DateTime::createFromFormat(
                                                                'Y-m-d',
                                                                $item->r_date,
                                                            )->format('d M Y');
                                                        @endphp
                                                        <span>{{ $dateWithoutTime }}
                                                            {{ $hour }}:{{ $minute }}
                                                            {{ $ampm }}</span>
                                                    </td>
                                                </tr>
                                            @empty
                                            @endforelse
                                        </tbody>
                                    </table>
                                    @if (count($allReview) == 0)
                                        <div class="text-center mb-5">
                                            <lord-icon class="mt-5" src="https://cdn.lordicon.com/msoeawqm.json"
                                                trigger="loop" colors="primary:#121331,secondary:#08a88a"
                                                style="width:50px;height:50px">
                                            </lord-icon>
                                            <h5 class="mt-2">No Review Exist</h5>
                                            <p class="text-muted mb-0">We've looked up the database,
                                                We did not get any
                                                review for you.</p>
                                        </div>
                                    @endif
                                    @if (!empty($allReview))
                                        {{ $allReview->onEachSide(0)->links() }}
                                    @endif
                                @endisset
                            </div>
                            {{-- <div
                                class="align-items-center mt-4 pt-2 justify-content-between row text-center text-sm-start">
                                <div class="col-sm">
                                    <div class="text-muted">
                                        Showing <span class="fw-semibold">5</span> of <span class="fw-semibold">25</span>
                                        Results
                                    </div>
                                </div>
                                <div class="col-sm-auto  mt-3 mt-sm-0">
                                    <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center">
                                        <li class="page-item disabled">
                                            <a href="#" class="page-link">←</a>
                                        </li>
                                        <li class="page-item">
                                            <a href="#" class="page-link">1</a>
                                        </li>
                                        <li class="page-item active">
                                            <a href="#" class="page-link">2</a>
                                        </li>
                                        <li class="page-item">
                                            <a href="#" class="page-link">3</a>
                                        </li>
                                        <li class="page-item">
                                            <a href="#" class="page-link">→</a>
                                        </li>
                                    </ul>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        // get colors array from the string
        function getChartColorsArray(chartId) {
            if (document.getElementById(chartId) !== null) {
                var colors = document.getElementById(chartId).getAttribute("data-colors");
                if (colors) {
                    colors = JSON.parse(colors);
                    return colors.map(function(value) {
                        var newValue = value.replace(" ", "");
                        if (newValue.indexOf(",") === -1) {
                            var color = getComputedStyle(document.documentElement).getPropertyValue(newValue);
                            if (color) return color;
                            else return newValue;;
                        } else {
                            var val = value.split(',');
                            if (val.length == 2) {
                                var rgbaColor = getComputedStyle(document.documentElement).getPropertyValue(val[0]);
                                rgbaColor = "rgba(" + rgbaColor + "," + val[1] + ")";
                                return rgbaColor;
                            } else {
                                return newValue;
                            }
                        }
                    });
                }
            }
        }
        // Column with Datalabels
        var chartColumnDatatalabelColors = getChartColorsArray("column_chart_datalabel");
        if (chartColumnDatatalabelColors) {
            var options = {
                chart: {
                    height: 170,
                    type: 'bar',
                    toolbar: {
                        show: false,
                    }
                },
                plotOptions: {
                    bar: {
                        dataLabels: {
                            position: 'top', // top, center, bottom
                        },
                    }
                },
                dataLabels: {
                    enabled: false,
                    formatter: function(val) {
                        return val + "%";
                    },
                    offsetY: -20,
                    style: {
                        fontSize: '12px',
                        colors: ["#adb5bd"]
                    }
                },
                series: [{
                    name: 'Inflation',
                    data: [2.5, 3.2, 5.0, 10.1, 4.2, 3.8, 3, 2.4, 4.0, 1.2, 3.5, 0.8]
                }],
                colors: chartColumnDatatalabelColors,
                grid: {
                    borderColor: '#f1f1f1',
                },
                // xaxis: {
                //     categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                //     position: 'top',
                //     labels: {
                //         offsetY: -18,

                //     },
                //     axisBorder: {
                //         show: false
                //     },
                //     axisTicks: {
                //         show: false
                //     },
                //     crosshairs: {
                //         fill: {
                //             type: 'gradient',
                //             gradient: {
                //                 colorFrom: '#D8E3F0',
                //                 colorTo: '#BED1E6',
                //                 stops: [0, 100],
                //                 opacityFrom: 0.4,
                //                 opacityTo: 0.5,
                //             }
                //         }
                //     },
                //     tooltip: {
                //         enabled: true,
                //         offsetY: -35,

                //     }
                // },
                fill: {
                    gradient: {
                        shade: 'light',
                        type: "horizontal",
                        shadeIntensity: 0.25,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [50, 0, 100, 100]
                    },
                },
                yaxis: {
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false,
                    },
                    labels: {
                        show: false,
                        formatter: function(val) {
                            return val + "%";
                        }
                    }
                },
                title: {
                    text: 'Monthly Inflation in Argentina, 2002',
                    floating: true,
                    offsetY: 320,
                    align: 'center',
                    style: {
                        color: '#444'
                    },
                    style: {
                        fontWeight: 500,
                    },
                },
            }

            var chart = new ApexCharts(
                document.querySelector("#column_chart_datalabel"),
                options
            );

            chart.render();
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let chartElement = document.getElementById("column_chart_datalabel");

            if (chartElement) {
                let ratingsData = JSON.parse(chartElement.getAttribute("data-chart"));
                let ratingLabels = JSON.parse(chartElement.getAttribute("data-labels"));

                var options = {
                    series: [{
                        name: "Reviews",
                        data: ratingsData
                    }],
                    chart: {
                        type: "bar",
                        height: 250
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: "55%",
                            endingShape: "rounded"
                        },
                    },
                    dataLabels: {
                        enabled: true
                    },
                    xaxis: {
                        categories: ratingLabels
                    },
                    colors: ["#28a745"],
                };

                var chart = new ApexCharts(chartElement, options);
                chart.render();
            }
        });
    </script>
@endsection
