@foreach ($orders as $order)
    @if ($order->item_type == 'product')
        @php
            // dd($order);
        @endphp
        <div class="order-container mt-0">
            <div class="card shadow-sm p-4">
                <div class="row">
                    <div class="col-md-1 text-s">
                        <img src="{{ asset('assets/product_image') }}/{{ $order->product->galleries[0]->image_name }}"
                            alt="Product Image" class="img-fluid">
                    </div>
                    <!-- Use a single column to contain both details and timeline side by side -->
                    <div class="col-md-11">
                        <div class="d-flex justify-content-start align-items-center gap-3 flex-wrap">
                            <!-- Details Section -->
                            <div class=" details">
                                <span class=" d-block fs-12 font-600 primary-font "><a href=""> {{ $order->product->prod_name }}
                                        &nbsp;&nbsp;&nbsp;&nbsp; <span
                                            class="badge bg-light text-primary border border-primary-subtle px-2 py-1 fs-11">Product</span></a></span>
                                <p class="mb-2 fs-14 text-muted">Brand: {{ $order->product->brand->brand_name }} <br> Size: M <br>
                                    Seller: Real India Store</p>
                                <h5 class="text-danger fs-15 ">₹{{ $order->price }} <span
                                        class="font-weight-bold text-success ms-3">2 Offers Applied
                                        <p class="mt-3 fs-12"><span class="text-dark text-muted">Order Status: </span>Order placed successfully</p>
                                        {{-- <p class="mt-3 fs-12">Return policy ended on Jul 06 <a href="returnpolicy.php"
                                class=" text-success fw-bold">Know more</a></p> --}}
                            </div>
                            <!-- Timeline Section -->

                            {{-- @if ($order->history)
                                @php

                                    dd($order->history->last());
                                    if ($order->history->last()->activity_type == 'Order Approved') {

                                    } elseif ($order->history->last()->activity_type == 'Order order dispatched') {

                                    } elseif ($order->history->last()->activity_type == 'Order order delivered') {
                                    }
                                @endphp
                            @endif --}}


                            {{-- packed start --}}
                            {{-- <div class=" Delivery-status">
                                <div class=" line">
                                    <div class="card delivery-status-card border-0">
                                        <!-- Add class 'active' to progress -->
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-12 ">
                                                <div class="line">
                                                    <div class="inner-line-1"></div>
                                                    <div class="status"> PPacked</div>
                                                </div>
                                                <div class="line">
                                                    <div class="inner-line-2"></div>
                                                    <div class="status">Shipped</div>
                                                </div>
                                                <div class="line delivered-status">
                                                    <div class=" delivered"></div>
                                                    <div class="status ">Delivered</div>
                                                    <div class="status">Out for Delivery</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div> --}}
                            {{-- packed end --}}
                            @php
                                // dd($order);
                            @endphp
                            
                            <div class="container-status ">
                                <div class="card border-0">

                                    <!-- Add class 'active' to progress -->
                                    <div class="row d-flex justify-content-center">
                                        <div class="col-12 p-0">
                                            <ul id="progressbar" class="text-center DProgress-bar">
                                                <li class="active step0"><span class="mt-2 w-190">
                                                        Order Confirmed <br>
                                                        ({{ \Carbon\Carbon::parse($order->history[0]->date)->format('d-m-Y') }})</span></li>
                                                <li class="active step0"><span class="mt-2  w-190">
                                                        Shipped <br>
                                                        (15-04-2024) </span></li>
                                                <li class="active step0"><span class="mt-2  w-190"> Out of Delivery <br>
                                                        (17-04-2024)</span></li>
                                                <li class=" step0 active"><span class="mt-2  w-190"> Delivered <br>
                                                        (18-04-2024) </span></li>

                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            {{-- @php
                            $orderDate = \Carbon\Carbon::createFromFormat(
                                'd M Y',
                                $order->history[0]->date,
                            );
                        @endphp
                        ({{ $orderDate }}) --}}



                            {{-- out for delivery start --}}
                            {{-- <div class=" Delivery-status">
                                <div class=" line">
                                    <div class="card delivery-status-card border-0">
                                        <!-- Add class 'active' to progress -->
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-12 ">
                                                <div class="line">
                                                    <div class="inner-line-1"></div>
                                                    <div class="status"> Packed</div>
                                                </div>
                                                <div class="line">
                                                    <div class="inner-line-2"></div>
                                                    <div class="status">SShipped</div>
                                                </div>
                                                <div class="line delivered-status">
                                                    <div class=" delivered"></div>
                                                    <div class="status ">Delivered</div>
                                                    <div class="status">Out for Delivery</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div> --}}
                            {{-- out for delivery end --}}

                            {{-- delivered start --}}
                            {{-- <div class=" Delivery-status">
                                <div class=" line">
                                    <div class="card delivery-status-card border-0">
                                        <!-- Add class 'active' to progress -->
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-12 ">
                                                <div class="line">
                                                    <div class="inner-line-1"></div>
                                                    <div class="status active"> Packed</div>
                                                </div>
                                                <div class="line">
                                                    <div class="inner-line-2"></div>
                                                    <div class="status active">Shipped</div>
                                                </div>
                                                <div class="line delivered-status">
                                                    <div class=" inner-line-1 delivered"></div>
                                                    <div class="status active ">Delivered</div>
                                                    <div class="status active">Out for Delivery</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div> --}}
                            {{-- delivered end --}}

                            <div class="d-flex flex-column gap-2">
                                <a href="#" class="fs-14"><i class="fa fa-star me-2"></i>Rate & Review
                                    Product</a>
                                <a href="#" class="fs-14"><i class="fa fa-wechat me-2 "></i>Q&A</a>
                                @php
                                    // dd($order);
                                @endphp
                                {{-- @if ($order->product->return_replace == 'Returnable' && $order->product->rr_timeline)
                                    @php
                                       $orderDateTime = \Carbon\Carbon::createFromFormat('d M Y H:i', $order->delivery_date);
                                        $returnDeadline = $orderDateTime->addDays($order->product->rr_timeline);

                                        $today = \Carbon\Carbon::now();
                                    @endphp
                                    @if ($today->lessThanOrEqualTo($returnDeadline))
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Return
                                        </a>
                                    @endif
                                @elseif ($order->product->return_replace == 'Replaceable')
                                    <a href="#" class="fs-13">
                                        <i class="fa fa-home color-auto me-2"></i>Replaceable
                                    </a>
                                @endif --}}
                                @php
                                    // dd($order);
                                @endphp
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
                                    @if (
                                        $order->delivery_status == 'order delivered' &&
                                            $order->status == 'order delivered' &&
                                            $order->product->return_replace == 'Returnable' &&
                                            !empty($order->product->rr_timeline))
                                        @if ($returnDeadline && $today->lessThanOrEqualTo($returnDeadline))
                                            <a href="#" class="fs-13" id="modalForReturn"
                                                data-orderId={{ $order->order_id }} data-itemId={{ $order->item_id }}
                                                data-status={{ $order->status }} data-uId={{ $order->u_id }}
                                                data-itemType={{ $order->item_type }}
                                                data-return="{{ $order->product->return_replace }}"
                                                data-rr-deadline="{{ $order->delivery_date }}"
                                                data-rr-timeline="{{ $order->product->rr_timeline }}">
                                                <i class="fa fa-home color-auto me-2"></i>Return
                                            </a>
                                        @endif
                                    @elseif (
                                        $order->delivery_status == 'order delivered' &&
                                            $order->status == 'order delivered' &&
                                            $order->product->return_replace == 'Replaceable')
                                        @if ($returnDeadline && $today->lessThanOrEqualTo($returnDeadline))
                                            <a href="#" class="fs-13" id="modalForReturn"
                                                data-orderId={{ $order->order_id }} data-itemId={{ $order->item_id }}
                                                data-status={{ $order->status }} data-uId={{ $order->u_id }}
                                                data-itemType={{ $order->item_type }}
                                                data-return="{{ $order->product->return_replace }}"
                                                data-rr-deadline="{{ $order->delivery_date }}"
                                                data-rr-timeline="{{ $order->product->rr_timeline }}">
                                                <i class="fa fa-home color-auto me-2"></i>Return
                                            </a>
                                        @endif
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'order return requested')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Return Requested
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'order replace requested')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Replacement Requested
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'return request approved')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Return Request Approved
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'return request rejected')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Return Request Rejected
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'replace request approved')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Replacement Request Approved
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'replace request rejected')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Replacement Request Rejected
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'replace qc check accepted')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Order Replacement Completed
                                        </a>
                                    @elseif ($order->delivery_status == 'order delivered' && $order->status == 'return order received')
                                        <a href="#" class="fs-13">
                                            <i class="fa fa-home color-auto me-2"></i>Order Return Successfully
                                        </a>
                                    @endif
                                @endif
                                @if ($order->status == 'rejected' && $order->delivery_status == 'NA')
                                    <a href="#" class="fs-13">
                                        <i class="fa fa-home color-auto me-2"></i>Order Rejected
                                        ({{ $order->reject_response_msg }})
                                    </a>
                                @endif
                                @if ($order->status == 'order placed' && $order->delivery_status == 'NA')
                                    <a href="#" class="fs-13">
                                        <i class="fa fa-home color-auto me-2"></i>Order Placed
                                    </a>
                                @endif

                            </div>
                            <!--  -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($order->item_type == 'event')
        <div class="order-container mt-0">
            <div class="card shadow-sm p-4">
                <div class="row">
                    <div class="col-md-1 text-s">
                        <img src="{{ asset('assets/event_images') }}/{{ $order->event->event_banner_folder }}/{{ $order->event->event_banner }}"
                            alt="Product Image" class="img-fluid">
                    </div>
                    <!-- Use a single column to contain both details and timeline side by side -->
                    <div class="col-md-11">
                        <div class="d-flex justify-content-start align-items-center gap-3 flex-wrap">
                            <!-- Details Section -->
                            <div class=" details">
                                <h5 class=" fs-16"><a href=""> {{ $order->event->event_title }}
                                        &nbsp;&nbsp;&nbsp;&nbsp; <span class=" w-600 fs-6 common-pills">Event</span></a>
                                </h5>
                                <p class="mb-2 fs-14">Location: {{ $order->event->event_location_type }}
                                    Seller: Real India Store</p>
                                <h5 class="text-danger fs-15">₹{{ $order->price }} <span
                                        class="font-weight-bold text-success ms-3">2 Offers Applied
                                        <p class="mt-3 fs-12">Order placed successfully</p>
                                        {{-- <p class="mt-3 fs-12">Return policy ended on Jul 06 <a href="returnpolicy.php"
                                class=" text-success fw-bold">Know more</a></p> --}}
                            </div>
                            <!-- Timeline Section -->
                            <div class="Delivery-status">
                                <div class=" line">
                                    <div class="card delivery-status-card border-0">
                                        <!-- Add class 'active' to progress -->
                                        <div class="row d-flex justify-content-center">
                                            <div class="col-12 ">
                                                <div class="line">
                                                    <div class="inner-line-1"></div>
                                                    <div class="status"> Packed</div>
                                                </div>
                                                <div class="line">
                                                    <div class="inner-line-2"></div>
                                                    <div class="status">Shipped</div>
                                                </div>
                                                <div class="line delivered-status">
                                                    <div class=" delivered"></div>
                                                    <div class="status ">Delivered</div>
                                                    <div class="status">Out for Delivery</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <a href="" class="fs-14"><i class="fa fa-star me-2"></i>Rate & Review
                                    Product</a>
                                <a href="" class="fs-14"><i class="fa fa-wechat me-2 "></i>Q&A</a>
                                <a href="" class="fs-14"><i
                                        class="fa fa-home color-auto me-2 "></i>Return</a>

                            </div>
                            <!--  -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach
