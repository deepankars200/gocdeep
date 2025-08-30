@forelse ($orders as $item)
    @php
        // if ($item[0]->product == null) {
        // dd($item);
        // }
    @endphp

    @if ($item[0]->item_type == 'product')
        <div class="col-lg-12 ps-0 mt-4  gList d-none">
            <div class="sensory-product-card-container d-my-orders d-flex multi-order"
                onclick="openOrderDetailsPage({{ $item[0]->transaction_order_id }})">
                <div
                    class="border border-0 d-block doctor-avatar flex-shrink-0 me-2 me-sm-2 p-1 p-sm-2 position-relative shadow mb-0 position-relative">
                    <div class="multi-order-pill border-1p">
                        @if ($item->count() > 1)
                            <p class="mb-0 w-600 text-muted">{{ $item->count() }} orders</p>
                        @endif
                    </div>
                    <img src="{{ asset('assets/product_image_thumbnails') }}/{{ $item[0]->product->galleries[0]->image_name }}"
                        alt="" class="">

                </div>
                <div class="text-data d-flex justify-content-between  pb-2 w-100">
                    <div class="  w-100 mt-2">
                        <div class="row">
                            <div class="flex-grow-1 col-lg-4">
                                <!-- Start Name -->
                                <p class="fs-13 mb-0 mb-sm-1  text-uppercase">{{ $item[0]->product->prod_name }}
                                    &nbsp;&nbsp;&nbsp;&nbsp; <span
                                        class=" badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Product</span>
                                </p>
                                <!-- End Name -->
                                <!-- Start Designation -->
                                {{-- <div class="fw-semibold mb-1  mt-1  ">
                                    <p class="fs-12 text-muted">Color: White | Size: M</p>
                                </div> --}}
                                <p class="fs-13 mb-0 mb-sm-1  text-uppercase text-muted">
                                    {{ $item[0]->product->brand->brand_name }}</p>
                                <div class="fw-semibold mb-1  mt-1  ">
                                    <p class="fs-12 text-muted">Order Date: 20th Aug 2024</p>
                                </div>

                            </div>
                            <div class="flex-grow-1 col-lg-4">
                                <p class=" fs-6"><span class="w-600">₹</span> {{ $item[0]->price }} + 21 </p>
                            </div>
                            <div class="col-lg-4">
                                <div class="col-auto col-md-12 mt-0">
                                    <!-- <p class="fs-13 mb-1 text-muted">Working in</p> -->
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="delivery-status-dot-green"></div>
                                        @if (!empty($order->product) && !empty($order->delivery_date) && !empty($order->product->return_replace))
                                            @php
                                                try {
                                                    $orderDateTime = \Carbon\Carbon::createFromFormat(
                                                        'd M Y H:i',
                                                        $order->delivery_date,
                                                    );
                                                    $returnDeadline = $orderDateTime
                                                        ->copy()
                                                        ->addDays($order->product->rr_timeline);
                                                    $today = \Carbon\Carbon::now();
                                                } catch (\Exception $e) {
                                                    $orderDateTime = null;
                                                    $returnDeadline = null;
                                                }
                                            @endphp
                                        @endif
                                        @if ($item[0]->delivery_status == 'order delivered' && $item[0]->status == 'replace qc check accepted')
                                            <p class=" text-black fs-13 ">Order Replacement Completed <span>on jul 27</span></p>
                                        @elseif ($item[0]->status == 'order placed' && $item[0]->delivery_status == 'NA')
                                            <p class=" text-black fs-13 ">Order Placed <span>on jul 27</span></p>
                                        @elseif ($item[0]->delivery_status == 'order delivered' && $item[0]->status == 'order return requested')
                                            <p class=" text-black fs-13 ">Order Return Requested <span>on jul 27</span></p>
                                        @elseif ($item[0]->delivery_status == 'order delivered' && $item[0]->status == 'return order received')
                                            <p class=" text-black fs-13 ">Order Return Successfully <span>on jul 27</span></p>
                                        @else
                                            <p class=" text-black fs-13 ">{{ $item[0]->status }} <span>on jul 27</span></p>
                                        @endif
                                        {{-- <p class=" text-black fs-13 ">Order Placed</p> --}}
                                    </div>
                                    <div class=" ">
                                        <p class=" text-gray fs-12 mt-1">You order is placed successfully.</p>
                                        <!-- <p>Your item has been delivered</p>x -->
                                    </div>
                                </div>
                                <div class="rate-review">
                                    <a href="#"><i class="bx bxs-star me-2"></i>Rate & Review
                                        Product</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @elseif($item[0]->item_type == 'event')
        <div class="col-lg-12 ps-0 mt-4  gList d-none">
            <div class="sensory-product-card-container d-my-orders d-flex multi-order"
                onclick="openOrderDetailsPage({{ $item[0]->transaction_order_id }})">
                <div
                    class="border border-0 d-block doctor-avatar flex-shrink-0 me-2 me-sm-2 p-1 p-sm-2 position-relative shadow mb-0 position-relative">
                    <div class="multi-order-pill border-1p">
                        @if ($item->count() > 1)
                            <p class="mb-0 w-600 text-muted">{{ $item->count() }} orders</p>
                        @endif
                    </div>
                    <img src="{{ asset('assets/event_images') }}/{{ $item[0]->event->event_banner_folder }}/{{ $item[0]->event->event_banner }}"
                        alt="" class="">

                </div>
                <div class="text-data d-flex justify-content-between  pb-2 w-100">
                    <div class="  w-100 mt-2">
                        <div class="row">
                            <div class="flex-grow-1 col-lg-4">
                                <!-- Start Name -->
                                <p class="fs-13 mb-0 mb-sm-1  text-uppercase">{{ $item[0]->event->event_title }}
                                    &nbsp;&nbsp;&nbsp;&nbsp; <span
                                        class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Event</span>
                                </p>
                                <!-- End Name -->
                                <!-- Start Designation -->
                                <div class="fw-semibold mb-1  mt-1  ">
                                    <p class="fs-12 text-muted">Color: White | Size: M</p>
                                </div>
                                <p class="fs-13 mb-0 mb-sm-1  text-uppercase">
                                    {{ $item[0]->event->location_type }}</p>

                            </div>
                            <div class="flex-grow-1 col-lg-4">
                                <p class=" fs-6"><span class="w-600">₹</span> {{ $item[0]->price }} + 21 </p>
                            </div>
                            <div class="col-lg-4">
                                <div class="col-auto col-md-12 mt-0">
                                    <!-- <p class="fs-13 mb-1 text-muted">Working in</p> -->
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="delivery-status-dot-green"></div>
                                        <p class=" text-black fs-13 ">Order Placed</p>
                                    </div>
                                    <div class=" ">
                                        <p class=" text-gray fs-12 mt-1">You order is placed successfully.</p>
                                        <!-- <p>Your item has been delivered</p>x -->
                                    </div>
                                </div>
                                <div class="rate-review">
                                    <a href="#"><i class="bx bxs-star me-2"></i>Rate & Review
                                        Product</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    @endif
@empty
@endforelse
