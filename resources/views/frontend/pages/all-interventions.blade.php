@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('https://staging.godsownchild.com/assets-frontend/img/header_banner_2.png') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-column align-items-center justify-content-center py-4"
            style="position: relative; z-index: 2;">
            <h1 class="text-white mb-0 fw-bold text-center" style="font-size: 2rem;">All Interventions</h1>
            <p class="text-white-50 lead mb-0 text-center mt-2" style="font-size: 1.1rem;">We're here to help and answer any
                questions you might have</p>
        </div>
    </section>
    <section class="featured-resources py-5">
        <div class="container">

            <div class="row g-4">
                <!-- Resource Card 1 -->
                @isset($interventions)
                    @forelse ($interventions as $item)
                        @php
                            // dd($item->getProductCount);
                        @endphp
                        <div class="col-md-6 col-lg-3">
                            <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;height: 100%;">
                                <div class="resource-img position-relative">
                                    <div class="d-flex justify-content-center align-items-center"
                                        style="height: 200px; width: 100%; background-color:#fcfbee;">
                                        @if ($item->intervention_thumbnail != null || $item->intervention_thumbnail != '')
                                            <img src="{{ asset('assets/intervention_image') }}/{{ $item->intervention_thumbnail }}" alt=""
                                                style="max-width: 150px;">
                                        @else
                                            <img src="/img/concentration-focus-removebg-preview.png" alt=""
                                                style="max-width: 150px;">
                                        @endif
                                    </div>


                                </div>
                                <div class="resource-info p-3">
                                    <h5 class="mb-2"
                                        style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                                        {{ $item->intervention_name }}</h5>
                                    <p class="text-muted mb-3" style="font-size: 14px;">
                                        {{ strip_tags($item->intervention_description) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="resource-meta">
                                            <span class="text-muted small"><i class="fa fa-archive me-1"></i>- {{ $item->getProductCount() }} </span>

                                        </div>
                                        <a href="#" class="btn btn-sm btn-outline-primary" style="font-size: 14px;">View
                                            Products</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                    @if ($interventions->hasPages())
                        <div class="col-lg-12">
                            <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                                style="display: flex; justify-content: center;">

                                @if ($interventions->onFirstPage())
                                    <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @else
                                    <a href="{{ $interventions->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                        aria-label="@lang('pagination.previous')">
                                        <i class="bx bx-left-arrow-alt"></i>
                                    </a>
                                @endif


                                <?php
                                $start = $interventions->currentPage() - 2;
                                $end = $interventions->currentPage() + 2;
                                if ($start < 1) {
                                    $start = 1;
                                    $end += 1;
                                }
                                if ($end >= $interventions->lastPage()) {
                                    $end = $interventions->lastPage();
                                }
                                ?>


                                @if ($start > 1)
                                    <a href="{{ $interventions->url(1) }}" class="page-numbers">1</a>
                                    @if ($interventions->currentPage() != 4)
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                @endif


                                @for ($i = $start; $i <= $end; $i++)
                                    <a href="{{ $interventions->url($i) }}"
                                        class="page-numbers {{ $interventions->currentPage() == $i ? 'current' : '' }}">
                                        {{ $i }}
                                    </a>
                                @endfor


                                @if ($end < $interventions->lastPage())
                                    @if ($interventions->currentPage() + 3 != $interventions->lastPage())
                                        <span class="page-numbers disabled">...</span>
                                    @endif
                                    <a href="{{ $interventions->url($interventions->lastPage()) }}" class="page-numbers">
                                        {{ $interventions->lastPage() }}
                                    </a>
                                @endif


                                @if ($interventions->hasMorePages())
                                    <a href="{{ $interventions->nextPageUrl() }}" class="next page-numbers" rel="next"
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

                {{-- <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#fcfbee;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                 <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                 <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                 <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                 <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#fbf6f2;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
                <div class="col-md-6 col-lg-3">
                    <div class="resource-card bg-white rounded-3 shadow-sm " style="padding: 0;">
                        <div class="resource-img position-relative">
                            <div class="d-flex justify-content-center align-items-center" style="height: 200px; width: 100%; background-color:#eef9fd;">
                                <img src="/img/concentration-focus-removebg-preview.png" alt="" style="max-width: 150px;">
                            </div>
                            

                        </div>
                        <div class="resource-info p-3">
                            <h5 class="mb-2"
                                style="font-family: 'Poppins', Arial, sans-serif; font-size: 16px; color: #333;">
                               Concentration & Focus</h5>
                            <p class="text-muted mb-3" style="font-size: 14px;">A comprehensive guide to understanding child
                                development stages and milestones development stages .</p>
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
