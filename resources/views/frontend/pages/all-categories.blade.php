@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('https://staging.godsownchild.com/assets-frontend/img/header_banner_2.png') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center py-4"
            style="position: relative; z-index: 2;">
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">All Categories</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We're here to help and answer any
                questions you might have</p>
        </div>
    </section>
    <section class="featured-resources py-5">
        <div class="container">

            <div class="row g-4">
                <!-- Resource Card 1 -->
                @isset($productCategory)
                    @forelse ($productCategory as $item)
                    @php
                        // dd($item);
                    @endphp
                        <div class="col-md-6 col-lg-6">
                            <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                                <div class="resource-img position-relative">
                                    <div class="d-flex justify-content-center align-items-center"
                                        style="height: 100%; padding:0 20px; width: 100%; background-color:#fcfbee;">
                                        @if ($item->category_thumbnail != null || $item->category_thumbnail != '')
                                            <img src="{{ asset('assets/category_image') }}/{{ $item->category_thumbnail }}" alt=""
                                                style="max-width: 150px;">
                                        @else
                                            <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                                style="max-width: 150px;">
                                        @endif  
                                    </div>
                                </div>
                                <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                                    <h5 class="mb-2"
                                        style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                        {{ $item->category_name }}</h5>
                                        {{ strip_tags($item->category_description) }}
                                    <p class="text-muted mb-3" style="font-size: 14px;"> </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="resource-meta">
                                            <span class="text-muted small"><i class="fa fa-archive me-1"></i>- {{ $item->product_count }} </span>

                                        </div>
                                        <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                            Products</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                      @if ($productCategory->hasPages())
                        <div class="col-lg-12">
                            <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                style="display: flex; justify-content: center;">

                                @if ($productCategory->onFirstPage())
                                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @else
                                    <a href="{{ $productCategory->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @endif


                                <?php
                                $start = $productCategory->currentPage() - 2;
                                $end = $productCategory->currentPage() + 2;
                                if ($start < 1) {
                                    $start = 1;
                                    $end += 1;
                                }
                                if ($end >= $productCategory->lastPage()) {
                                    $end = $productCategory->lastPage();
                                }
                                ?>


                                @if ($start > 1)
                                    <a href="{{ $productCategory->url(1) }}" class="page-numbers">1</a>
                                    @if ($productCategory->currentPage() != 4)
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                @endif


                                @for ($i = $start; $i <= $end; $i++)
                                    <a href="{{ $productCategory->url($i) }}"
                                        class="page-numbers {{ $productCategory->currentPage() == $i ? 'current' : '' }}">
                                        {{ $i }}
                                    </a>
                                @endfor


                                @if ($end < $productCategory->lastPage())
                                    @if ($productCategory->currentPage() + 3 != $productCategory->lastPage())
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                    <a href="{{ $productCategory->url($productCategory->lastPage()) }}" class="page-numbers">
                                        {{ $productCategory->lastPage() }}
                                    </a>
                                @endif


                                @if ($productCategory->hasMorePages())
                                    <a href="{{ $productCategory->nextPageUrl() }}" class="next page-numbers" rel="next"
                                        aria-label="@lang('pagination.next')">
                                        <i class="bx bx-right-arrow-alt"></i>
                                    </a>
                                @else
                                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                        aria-label="@lang('pagination.next')">
                                        <i class="bx bx-right-arrow-alt"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endisset


                {{-- <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#fcfbee;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 5 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 14 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 14 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 14 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 14 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 21 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="resource-card bg-white rounded-3 shadow-sm d-flex gap-2  " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center"
                                style="height: 100%; padding:0 20px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                    style="max-width: 150px;">
                            </div>


                        </div>
                        <div class="resource-info p-3 d-flex flex-column justify-content-between ">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">Lorem ipsum dolor sit amet, consectetur
                                adipisicing elit. Quo doloribus, iste iusto ratione labore eligendi in repudiandae
                                aspernatur facere laboriosam dolor magnam, repellendus accusantium. </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="resource-meta">
                                    <span class="text-muted small"><i class="fa fa-archive me-1"></i>- 14 </span>

                                </div>
                                <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                    Products</a>
                            </div>
                        </div>
                    </div>
                </div> --}}

            </div>
        </div>
    </section>
@endsection
