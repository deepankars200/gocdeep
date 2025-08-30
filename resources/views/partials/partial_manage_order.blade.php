@isset($allOrder)
    @if ($status == 'all')
        <div class="table-responsive  ">
            <div class="tab-content text-muted" id="orderContent">
                <div class="tab-pane active" id="home1" role="tabpanel">
                    <table class="table table-nowrap align-middle mb-0" id="orderTable">
                        <thead class="text-muted table-light">
                            <tr class="text-uppercase">
                                <th scope="col" style="width: 25px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                    </div>
                                </th>
                                <th class="sort" data-sort="id" style="width: 151px">Order ID</th>
                                <th class="sort" data-sort="customer_name" style="width:140px">Customer</th>
                                <th class="sort" data-sort="product_name" style="width: 157px">Product</th>
                                <th class="sort" data-sort="date" style="width: 216px">Order Date</th>
                                <th class="sort" data-sort="quantity" style="width: 50px">Quantity</th>
                                <th class="sort" data-sort="amount" style="width: 166px">Amount</th>
                                <th class="sort" data-sort="payment" style="width: 197px">Payment Method</th>
                                <th class="sort" data-sort="status" style="width: 230px">Delivery Status</th>
                                <th class="sort" data-sort="city" style="text-align: center; width:260px;">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        @forelse ($allOrder as $order)
            @php
                $retriveOrders = getRetirveOrderTransaction($order['transaction_order_id']);
                // dd($order->product);
            @endphp
            @if ($order->item_type !== 'event')
                @if (count($retriveOrders) > 1)
                    @php
                        // dd($retriveOrders);
                    @endphp
                    {{-- @forelse ($retriveOrders as $retriveOrder) --}}
                    <div class="multi-products">
                        <div class="table-responsive  multi-product-row cursor-pointer">
                            <div class="tab-content text-muted  multi-product-row-inner" id="orderContent">
                                <div class="tab-pane active" id="home1" role="tabpanel">
                                    <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                        <tbody class="list form-check-all ">

                                            <tr>
                                                <th scope="row" style="width: 25px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="checkAll">
                                                    </div>
                                                </th>
                                                <td class="id" style="width: 140px"><a href="#"
                                                        class="fw-medium link-primary">{{ $order->transaction_order_id }}</a>
                                                </td>
                                                <td class="customer_name" style="width:140px">{{ $order->user['name'] }}
                                                </td>
                                                <td class="product_name" style="width: 157px">{{ count($retriveOrders) }}
                                                    products <img class="down-arrow "
                                                        src="http://127.0.0.1:8000/assets/style_image/down-arrow1.svg"
                                                        alt="" style="width:9px;margin-left:5px;">
                                                </td>
                                                <td class="date" style="width:216px">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                                                <td class="quantity" style="width: 50px"></td>
                                                <td class="amount" style="width: 166px">${{ $order->total_price }}</td>
                                                <td class="payment" style="width: 197px">{{ $order->payment_method }}
                                                </td>
                                                <td class="status" style="width:230px"><span
                                                        class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                                                </td>
                                                <td style="text-align: right;width:260px">
                                                    <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                        <li class="list-inline-item" data-bs-toggle="tooltip"
                                                            data-bs-trigger="hover" data-bs-placement="top" title="View">
                                                            <a href="#" class="text-primary d-inline-block">
                                                                <i class="ri-eye-fill fs-16"></i>
                                                            </a>
                                                        </li>
                                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                            data-bs-trigger="hover" data-bs-placement="top" title="Approve">
                                                            {{-- <a onclick="event.stopPropagation(); approveAction(event, {{ $order->order_id }})" --}}
                                                            <a onclick="event.stopPropagation(); collectOrderId(event)"
                                                                class="text-primary d-inline-block edit-item-btn">
                                                                <button type="button"
                                                                    class="btn w-sm btn-info">Approve</button>
                                                            </a>
                                                        </li>
                                                        <li class="list-inline-item" data-bs-toggle="tooltip"
                                                            data-bs-trigger="hover" data-bs-placement="top"
                                                            title="Reject">
                                                            {{-- <a onclick="event.stopPropagation(); rejectAction(event, {{ $order->order_id }})" --}}
                                                            <a onclick="event.stopPropagation(); collectOrderIdRej(event)"
                                                                class="text-danger d-inline-block remove-item-btn"
                                                                data-bs-toggle="modal">
                                                                <button type="button" class="btn w-sm btn-danger"
                                                                    id="rjct_btn">Reject</button>
                                                            </a>
                                                        </li>

                                                    </ul>
                                                </td>

                                            </tr>


                                        </tbody>

                                    </table>

                                </div>
                            </div>
                        </div>
                        <div class="table-responsive   multi-product-data ">
                            @forelse ($retriveOrders as $retriveOrder)
                                <div class="tab-content text-muted" id="orderContent">
                                    <div class="tab-pane active" id="home1" role="tabpanel">
                                        <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                            <tbody class="list form-check-all">

                                                <tr>
                                                    <th scope="row" style="width: 25px;">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="{{ $retriveOrder->order_id }}" name="checkAll">
                                                        </div>
                                                    </th>
                                                    <td class="id" style="width: 140px"><a href="#"
                                                            class="fw-medium link-primary">{{ $retriveOrder->transaction_order_id }}</a>
                                                    </td>
                                                    <td class="customer_name" style="width:140px">
                                                        {{ $retriveOrder->user['name'] }}</td>
                                                    <td class="product_name" style="width: 157px">
                                                        {{ $retriveOrder->product['prod_name'] }}
                                                    </td>
                                                    <td class="date" style="width:216px">{!! formatOrderDateTime($retriveOrder->order_date, $retriveOrder->order_time) !!}</td>
                                                    <td class="quantity" style="width: 50px">1</td>
                                                    <td class="amount" style="width: 166px">${{ $retriveOrder->price }}
                                                    </td>
                                                    <td class="payment" style="width: 197px">
                                                        {{ $retriveOrder->payment_method }}</td>
                                                    <td class="status" style="width:230px"><span
                                                            class="badge badge-soft-warning text-uppercase">{{ $retriveOrder->status }}</span>
                                                    </td>
                                                    <td style="width:260px;text-align:right;">
                                                        <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="View">
                                                                <a href="#" class="text-primary d-inline-block">
                                                                    <i class="ri-eye-fill fs-16"></i>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Approve">
                                                                <a onclick="event.stopPropagation(); approveAction(event, {{ $retriveOrder->order_id }})"
                                                                    class="text-primary d-inline-block edit-item-btn">
                                                                    <button type="button"
                                                                        class="btn w-sm btn-info">Approve</button>
                                                                </a>
                                                            </li>
                                                            <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                data-bs-trigger="hover" data-bs-placement="top"
                                                                title="Reject">
                                                                <a onclick="event.stopPropagation(); rejectAction(event, {{ $retriveOrder->order_id }})"
                                                                    class="text-danger d-inline-block remove-item-btn"
                                                                    data-bs-toggle="modal">
                                                                    <button type="button" class="btn w-sm btn-danger"
                                                                        id="rjct_btn">Reject</button>
                                                                </a>
                                                            </li>

                                                        </ul>
                                                    </td>

                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>
                    </div>
                @else
                    <div class="table-responsive">
                        <div class="tab-content text-muted" id="orderContent">
                            <div class="tab-pane active" id="home1" role="tabpanel">
                                <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                    <tbody class="list form-check-all ">

                                        <tr>
                                            <th scope="row" style="width: 25px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="checkAll">
                                                </div>
                                            </th>
                                            <td class="id" style="width: 140px"><a href="#"
                                                    class="fw-medium link-primary">{{ $order->transaction_order_id }}</a>
                                            </td>
                                            <td class="customer_name" style="width:140px">{{ $order->user['name'] }}
                                            </td>
                                            <td class="product_name" style="width: 157px">
                                                {{ $order->product['prod_name'] }}
                                            </td>
                                            <td class="date" style="width:216px">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                                            <td class="quantity" style="width: 50px">{{ $order->quantity }}</td>
                                            <td class="amount" style="width: 166px">${{ $order->total_price }}</td>
                                            <td class="payment" style="width: 197px">{{ $order->payment_method }}</td>
                                            <td class="status" style="width:230px"><span
                                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                                            </td>
                                            <td style="text-align: right;width:260px">
                                                <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                        data-bs-trigger="hover" data-bs-placement="top" title="View">
                                                        <a href="#" class="text-primary d-inline-block">
                                                            <i class="ri-eye-fill fs-16"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                        data-bs-trigger="hover" data-bs-placement="top" title="Approve">
                                                        <a onclick="approveAction(event,{{ $order->order_id }})"
                                                            class="text-primary d-inline-block edit-item-btn">
                                                            <button type="button" class="btn w-sm btn-info"
                                                                id="apv_btn">Approve</button>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                        data-bs-trigger="hover" data-bs-placement="top" title="Reject">
                                                        <a onclick="rejectAction(event,{{ $order->order_id }})"
                                                            class="text-danger d-inline-block remove-item-btn"
                                                            data-bs-toggle="modal">
                                                            <button type="button" class="btn w-sm btn-danger"
                                                                id="rjct_btn">Reject</button>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </td>

                                        </tr>


                                    </tbody>

                                </table>

                            </div>
                        </div>
                    </div>
                @endif
            @endif
        @empty
        @endforelse
        @if (count($allOrder) == 0)
            <div class="noresult">
                <div class="text-center">
                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                        colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                    <h5 class="mt-2">Sorry! No Result Found</h5>
                    <p class="text-muted">We've searched more than 150+ Orders We did
                        not find any orders for you search.</p>
                </div>
            </div>
        @endif
        @if (!empty($allOrder))
            {{ $allOrder->onEachSide(0)->links() }}
        @endif
    @elseif($status == 'order approved')
        <div class="table-responsive  ">
            <div class="tab-content text-muted" id="orderContent">
                <div class="tab-pane active" id="home1" role="tabpanel">
                    <table class="table table-nowrap align-middle mb-0" id="orderTable">
                        <thead class="text-muted table-light">
                            <tr class="text-uppercase">
                                <th scope="col" style="width: 25px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                    </div>
                                </th>
                                <th class="sort" data-sort="id" style="width: 151px">Order ID</th>
                                <th class="sort" data-sort="customer_name" style="width:140px">Customer</th>
                                <th class="sort" data-sort="product_name" style="width: 157px">Product</th>
                                <th class="sort" data-sort="date" style="width: 216px">Order Date</th>
                                <th class="sort" data-sort="quantity" style="width: 50px">Quantity</th>
                                <th class="sort" data-sort="amount" style="width: 166px">Amount</th>
                                <th class="sort" data-sort="payment" style="width: 197px">Payment Method</th>
                                <th class="sort" data-sort="status" style="width: 230px">Delivery Status</th>
                                <th class="sort" data-sort="city" style="text-align: center; width:260px;">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody class="list form-check-all">
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        @forelse ($allOrder as $order)
            @php
                $retriveOrders = getRetirveOrderTransactions($order['transaction_order_id']);
            @endphp
            @if (count($retriveOrders) > 1)
                {{-- @forelse ($retriveOrders as $retriveOrder) --}}
                <div class="multi-products">
                    <div class="table-responsive  multi-product-row cursor-pointer">
                        <div class="tab-content text-muted  multi-product-row-inner" id="orderContent">
                            <div class="tab-pane active" id="home1" role="tabpanel">
                                <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                    <tbody class="list form-check-all ">

                                        <tr>
                                            <th scope="row" style="width: 25px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="checkAll">
                                                </div>
                                            </th>
                                            <td class="id" style="width: 140px"><a href="#"
                                                    class="fw-medium link-primary">{{ $order->transaction_order_id }}</a>
                                            </td>
                                            <td class="customer_name" style="width:140px">{{ $order->user['name'] }}
                                            </td>
                                            <td class="product_name" style="width: 157px">{{ count($retriveOrders) }}
                                                products <img class="down-arrow "
                                                    src="http://127.0.0.1:8000/assets/style_image/down-arrow1.svg"
                                                    alt="" style="width:9px;margin-left:5px;">
                                            </td>
                                            <td class="date" style="width:216px">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                                            <td class="quantity" style="width: 50px"></td>
                                            <td class="amount" style="width: 166px">${{ $order->total_price }}</td>
                                            <td class="payment" style="width: 197px">{{ $order->payment_method }}
                                            </td>
                                            <td class="status" style="width:230px"><span
                                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                                            </td>
                                            <td style="text-align: right;width:260px">
                                                <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                    <li class="list-inline-item" data-bs-toggle="tooltip"
                                                        data-bs-trigger="hover" data-bs-placement="top" title="View">
                                                        <a href="#" class="text-primary d-inline-block">
                                                            <i class="ri-eye-fill fs-16"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                        data-bs-trigger="hover" data-bs-placement="top" title="Shipping">
                                                        <button type="button" class="btn w-sm btn-info"
                                                            data-bs-toggle="modal" {{-- data-bs-target="#shippingDetailsModal" --}}
                                                            onclick="addShippingDetails()">shipping</button>
                                                    </li>


                                                </ul>
                                            </td>

                                        </tr>


                                    </tbody>

                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="table-responsive   multi-product-data ">
                        @forelse ($retriveOrders as $retriveOrder)
                            <div class="tab-content text-muted" id="orderContent">
                                <div class="tab-pane active" id="home1" role="tabpanel">
                                    <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                        <tbody class="list form-check-all">

                                            <tr>
                                                <th scope="row" style="width: 25px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="{{ $retriveOrder->order_id }}" name="checkAll">
                                                    </div>
                                                </th>
                                                <td class="id" style="width: 140px"><a href="#"
                                                        class="fw-medium link-primary">{{ $retriveOrder->transaction_order_id }}</a>
                                                </td>
                                                <td class="customer_name" style="width:140px">
                                                    {{ $retriveOrder->user['name'] }}</td>
                                                <td class="product_name" style="width: 157px">
                                                    {{ $retriveOrder->product['prod_name'] }}
                                                </td>
                                                <td class="date" style="width:216px">{!! formatOrderDateTime($retriveOrder->order_date, $retriveOrder->order_time) !!}</td>
                                                <td class="quantity" style="width: 50px">{{ $retriveOrder->quantity }}
                                                </td>
                                                <td class="amount" style="width: 166px">${{ $retriveOrder->price }}
                                                </td>
                                                <td class="payment" style="width: 197px">
                                                    {{ $retriveOrder->payment_method }}</td>
                                                <td class="status" style="width:230px"><span
                                                        class="badge badge-soft-warning text-uppercase">{{ $retriveOrder->status }}</span>
                                                </td>
                                                <td style="width:260px;text-align:right;">
                                                    <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                        <li class="list-inline-item" data-bs-toggle="tooltip"
                                                            data-bs-trigger="hover" data-bs-placement="top"
                                                            title="View">
                                                            <a href="#" class="text-primary d-inline-block">
                                                                <i class="ri-eye-fill fs-16"></i>
                                                            </a>
                                                        </li>
                                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                            data-bs-trigger="hover" data-bs-placement="top"
                                                            title="Approve">
                                                            <button type="button" class="btn w-sm btn-info"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#shippingDetailsModal"
                                                                onclick="addShippingDetails({{ $retriveOrder->order_id }})">shipping</button>
                                                        </li>

                                                    </ul>
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        @empty
                        @endforelse
                    </div>
                </div>
            @else
                <div class="table-responsive">
                    <div class="tab-content text-muted" id="orderContent">
                        <div class="tab-pane active" id="home1" role="tabpanel">
                            <table class="table table-nowrap align-middle mb-0" id="orderTable">

                                <tbody class="list form-check-all ">

                                    <tr>
                                        <th scope="row" style="width: 25px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="checkAll">
                                            </div>
                                        </th>
                                        <td class="id" style="width: 140px"><a href="#"
                                                class="fw-medium link-primary">{{ $order->transaction_order_id }}</a>
                                        </td>
                                        <td class="customer_name" style="width:140px">{{ $order->user['name'] }}
                                        </td>
                                        <td class="product_name" style="width: 157px">{{ $order->product['prod_name'] }}
                                        </td>
                                        <td class="date" style="width:216px">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                                        <td class="quantity" style="width: 50px">{{ $order->quantity }}</td>
                                        <td class="amount" style="width: 166px">${{ $order->total_price }}</td>
                                        <td class="payment" style="width: 197px">{{ $order->payment_method }}</td>
                                        <td class="status" style="width:230px"><span
                                                class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                                        </td>
                                        <td style="text-align: right;width:260px">
                                            <ul class="list-inline hstack gap-2 mb-0 justify-content-end">
                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                    data-bs-trigger="hover" data-bs-placement="top" title="View">
                                                    <a href="#" class="text-primary d-inline-block">
                                                        <i class="ri-eye-fill fs-16"></i>
                                                    </a>
                                                </li>
                                                <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                    data-bs-trigger="hover" data-bs-placement="top" title="Approve">
                                                    <button type="button" class="btn w-sm btn-info"
                                                        data-bs-toggle="modal" data-bs-target="#shippingDetailsModal"
                                                        onclick="addShippingDetails({{ $order->order_id }})">shipping</button>
                                                </li>
                                            </ul>
                                        </td>

                                    </tr>


                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            @endif
        @empty
        @endforelse
        @if (count($allOrder) == 0)
            <div class="noresult">
                <div class="text-center">
                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                        colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                    <h5 class="mt-2">Sorry! No Result Found</h5>
                    <p class="text-muted">We've searched more than 150+ Orders We did
                        not find any orders for you search.</p>
                </div>
            </div>
        @endif
        @if (!empty($allOrder))
            {{ $allOrder->onEachSide(0)->links() }}
        @endif
    @elseif(
        $status == 'pickup scheduled' ||
            $status == 'order dispatched' ||
            $status == 'order delivered' ||
            $status == 'return to origin')
        <div class="tab-pane active" id="home1" role="tabpanel">
            <table class="table table-nowrap align-middle" id="orderTable">
                <thead class="text-muted table-light">
                    <tr class="text-uppercase">
                        <th scope="col" style="width: 25px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAll">
                            </div>
                        </th>
                        <th class="sort" data-sort="id">ShipRocket Order ID</th>
                        <th class="sort" data-sort="customer_name">ShipRocket ID</th>
                        <th class="sort" data-sort="product_name">AWB Number</th>
                        <th class="sort" data-sort="date">Pickup Partner Name</th>
                        <th class="sort" data-sort="payment">Pickup Date Time</th>
                        <th class="sort" data-sort="status">Delivery Status</th>
                        <th class="sort" data-sort="city" style="text-align: center;">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    @forelse ($allOrder as $order)
                        @php
                            // dd($order);
                        @endphp
                        <tr>
                            <td scope="row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="checkAll">
                                </div>
                            </td>
                            <td class="id"><a href="#"
                                    class="fw-medium link-primary">{{ $order->shipping_order_id }}</a>
                            </td>
                            <td class="customer_name">{{ $order->shiprocket_id }}</td>
                            <td class="product_name">{{ $order->awb_number }}
                            </td>
                            <td class="date">{{ $order->pickup_partner_name }}</td>
                            <td class="payment">{!! formatOrderDateTimeShipping($order->pickup_date_time) !!}</td>
                            <td class="status"><span
                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                            </td>
                            <td>
                                <ul class="list-inline hstack gap-2 mb-0">
                                    @if ($order->status = 'order delivered')
                                        <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                            data-bs-placement="top" title="View">
                                            <a onclick="showDeliveryDataModal(event, {
                                                shipping_order_id: '{{ $order->shipping_order_id }}',
                                                transaction_order_id: '{{ $order->transaction_order_id }}',
                                                shiprocket_id: '{{ $order->shiprocket_id }}',
                                                awb_number: '{{ $order->awb_number }}',
                                                pickup_partner_name: '{{ $order->pickup_partner_name }}',
                                                formattedPickupDate: '{!! formatOnlyOrderDateTimeShipping($order->pickup_date_time) !!}'})"
                                                class="cursor-pointer text-primary d-inline-block">
                                                <i class="ri-eye-fill fs-16"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                            data-bs-placement="top" title="View">
                                            <a href="#" class="text-primary d-inline-block">
                                                <i class="ri-eye-fill fs-16"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @if ($status == 'pickup scheduled')
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Dispatched">
                                            <button type="button" class="btn w-sm btn-info pickedupbtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">Dispatched</button>

                                        </li>
                                    @elseif ($status == 'order dispatched')
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Delivered">
                                            <button type="button" class="btn w-sm btn-success deliveredbtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">Delivered</button>

                                        </li>
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Return To Origin">
                                            <button type="button" class="btn w-sm btn-info rtobtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">RTO
                                            </button>

                                        </li>
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Lost In Transit">
                                            <button type="button" class="btn w-sm btn-danger litbtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">LIT
                                            </button>

                                        </li>
                                    @endif
                                </ul>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                    @if (count($allOrder) == 0)
                        <div class="noresult">
                            <div class="text-center">
                                <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                                    colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                                <h5 class="mt-2">Sorry! No Result Found</h5>
                                <p class="text-muted">We've searched more than 150+ Orders We did
                                    not find any orders for you search.</p>
                            </div>
                        </div>
                    @endif
                </tbody>
            </table>
            @if (!empty($allOrder))
                {{ $allOrder->onEachSide(0)->links() }}
            @endif
        </div>
    @elseif($status == 'rejected')
        <div class="tab-pane active" id="home1" role="tabpanel">
            <table class="table table-nowrap align-middle" id="orderTable">
                <thead class="text-muted table-light">
                    <tr class="text-uppercase">
                        <th scope="col" style="width: 25px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAll">
                            </div>
                        </th>
                        <th class="sort" data-sort="id">Order ID</th>
                        <th class="sort" data-sort="customer_name">Customer</th>
                        <th class="sort" data-sort="product_name">Product</th>
                        <th class="sort" data-sort="date">Order Date</th>
                        <th class="sort" data-sort="amount">Amount</th>
                        <th class="sort" data-sort="payment">Payment Method</th>
                        <th class="sort" data-sort="status">Delivery Status</th>

                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    @php
                        // dd($allOrder);
                    @endphp
                    @forelse ($allOrder as $order)
                        <tr>
                            <th scope="row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="checkAll">
                                </div>
                            </th>
                            <td class="id"><a href="#"
                                    class="fw-medium link-primary">{{ $order->order_id }}</a>
                            </td>
                            <td class="customer_name">{{ $order->user['name'] }}</td>
                            <td class="product_name">{{ $order->product['prod_name'] }}
                            </td>
                            <td class="date">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                            <td class="amount">${{ $order->total_price }}</td>
                            <td class="payment">{{ $order->payment_method }}</td>
                            <td class="status"><span
                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                            </td>

                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
            @if (count($allOrder) == 0)
                <div class="noresult">
                    <div class="text-center">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                            colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                        <h5 class="mt-2">Sorry! No Result Found</h5>
                        <p class="text-muted">We've searched more than 150+ Orders We did
                            not find any orders for you search.</p>
                    </div>
                </div>
            @endif
            @if (!empty($allOrder))
                {{ $allOrder->onEachSide(0)->links() }}
            @endif
        </div>
    @endif
@endisset




{{-- @isset($allOrder)
    @if ($status == 'all')
        <div class="tab-pane active" id="home1" role="tabpanel">
            <table class="table table-nowrap align-middle" id="orderTable">
                <thead class="text-muted table-light">
                    <tr class="text-uppercase">
                        <th scope="col" style="width: 25px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                            </div>
                        </th>
                        <th class="sort" data-sort="id">Order ID</th>
                        <th class="sort" data-sort="customer_name">Customer</th>
                        <th class="sort" data-sort="product_name">Product</th>
                        <th class="sort" data-sort="date">Order Date</th>
                        <th class="sort" data-sort="amount">Amount</th>
                        <th class="sort" data-sort="payment">Payment Method</th>
                        <th class="sort" data-sort="status">Delivery Status</th>
                        <th class="sort" data-sort="city" style="text-align: center;">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    @php
                        // dd($allOrder);
                    @endphp
                    @forelse ($allOrder as $order)
                        @php
                            // dd($order['transaction_order_id']);
                            $retriveOrders = getRetirveOrderTransaction($order['transaction_order_id']);
                            // dd($retriveOrders);
                        @endphp
                        @if (count($retriveOrders) > 1)
                            @php
                            dd($retriveOrders);
                        @endphp
                        <p>multi show start</p>
                            @forelse ($retriveOrders as $retriveOrder)
                                <tr>
                                    <td scope="row">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="checkAll" value="option1">
                                        </div>
                                    </td>
                                    <td class="id"><a href="#"
                                            class="fw-medium link-primary">{{ $retriveOrder->order_id }}</a>
                                    </td>
                                    <td class="customer_name">{{ $retriveOrder->user['name'] }}</td>
                                    <td class="product_name">{{ $retriveOrder->product['prod_name'] }}
                                    </td>
                                    <td class="date">{!! formatOrderDateTime($retriveOrder->order_date, $retriveOrder->order_time) !!}</td>
                                    <td class="amount">${{ $retriveOrder->total_price }}</td>
                                    <td class="payment">{{ $retriveOrder->payment_method }}</td>
                                    <td class="status"><span
                                            class="badge badge-soft-warning text-uppercase">{{ $retriveOrder->status }}</span>
                                    </td>
                                    <td>
                                        <ul class="list-inline hstack gap-2 mb-0">
                                            <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                data-bs-placement="top" title="View">
                                                <a href="#" class="text-primary d-inline-block">
                                                    <i class="ri-eye-fill fs-16"></i>
                                                </a>
                                            </li>
                                            @php
                                                // dd($order->status);
                                            @endphp
                                            <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                                data-bs-trigger="hover" data-bs-placement="top" title="Approve">
                                                <a onclick="approveAction(event,{{ $retriveOrder->order_id }})"
                                                    class="text-primary d-inline-block edit-item-btn">
                                                    <button type="button" class="btn w-sm btn-info"
                                                        id="apv_btn">Approve</button>
                                                </a>
                                            </li>
                                            <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                                data-bs-placement="top" title="Reject">
                                                <a onclick="rejectAction(event,{{ $retriveOrder->order_id }})"
                                                    class="text-danger d-inline-block remove-item-btn"
                                                    data-bs-toggle="modal">
                                                    <button type="button" class="btn w-sm btn-danger"
                                                        id="rjct_btn">Reject</button>
                                                </a>
                                            </li>
                                        </ul>
                                    </td>
                                </tr>

                            @empty
                            @endforelse
                        <p>multi show end</p>

                        @else
                        <p>single show start</p>

                            <tr>
                                <td scope="row">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="checkAll" value="option1">
                                    </div>
                                </td>
                                <td class="id"><a href="#"
                                        class="fw-medium link-primary">{{ $order->order_id }}</a>
                                </td>
                                <td class="customer_name">{{ $order->user['name'] }}</td>
                                <td class="product_name">{{ $order->product['prod_name'] }}
                                </td>
                                <td class="date">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                                <td class="amount">${{ $order->total_price }}</td>
                                <td class="payment">{{ $order->payment_method }}</td>
                                <td class="status"><span
                                        class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                                </td>
                                <td>
                                    <ul class="list-inline hstack gap-2 mb-0">
                                        <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                            data-bs-placement="top" title="View">
                                            <a href="#" class="text-primary d-inline-block">
                                                <i class="ri-eye-fill fs-16"></i>
                                            </a>
                                        </li>
                                        @php
                                            // dd($order->status);
                                        @endphp
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Approve">
                                            <a onclick="approveAction(event,{{ $order->order_id }})"
                                                class="text-primary d-inline-block edit-item-btn">
                                                <button type="button" class="btn w-sm btn-info"
                                                    id="apv_btn">Approve</button>
                                            </a>
                                        </li>
                                        <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                            data-bs-placement="top" title="Reject">
                                            <a onclick="rejectAction(event,{{ $order->order_id }})"
                                                class="text-danger d-inline-block remove-item-btn" data-bs-toggle="modal">
                                                <button type="button" class="btn w-sm btn-danger"
                                                    id="rjct_btn">Reject</button>
                                            </a>
                                        </li>
                                    </ul>
                                </td>
                            </tr>
                        <p>single show end</p>
                        @endif
                        <p>original code start</p>
                        <tr>
                            <td scope="row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="checkAll" value="option1">
                                </div>
                            </td>
                            <td class="id"><a href="#" class="fw-medium link-primary">{{ $order->order_id }}</a>
                            </td>
                            <td class="customer_name">{{ $order->user['name'] }}</td>
                            <td class="product_name">{{ $order->product['prod_name'] }}
                            </td>
                            <td class="date">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                            <td class="amount">${{ $order->total_price }}</td>
                            <td class="payment">{{ $order->payment_method }}</td>
                            <td class="status"><span
                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                            </td>
                            <td>
                                <ul class="list-inline hstack gap-2 mb-0">
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                        data-bs-placement="top" title="View">
                                        <a href="#" class="text-primary d-inline-block">
                                            <i class="ri-eye-fill fs-16"></i>
                                        </a>
                                    </li>
                                    @php
                                        // dd($order->status);
                                    @endphp
                                    <li class="list-inline-item edit" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                        data-bs-placement="top" title="Approve">
                                        <a onclick="approveAction(event,{{ $order->order_id }})"
                                            class="text-primary d-inline-block edit-item-btn">
                                            <button type="button" class="btn w-sm btn-info" id="apv_btn">Approve</button>
                                        </a>
                                    </li>
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                        data-bs-placement="top" title="Reject">
                                        <a onclick="rejectAction(event,{{ $order->order_id }})"
                                            class="text-danger d-inline-block remove-item-btn" data-bs-toggle="modal">
                                            <button type="button" class="btn w-sm btn-danger"
                                                id="rjct_btn">Reject</button>
                                        </a>
                                    </li>
                                </ul>
                            </td>
                        </tr>
                        <p>original code end</p>
                    @empty
                    @endforelse
                </tbody>
            </table>
            @if (count($allOrder) == 0)
                <div class="noresult">
                    <div class="text-center">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                            colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                        <h5 class="mt-2">Sorry! No Result Found</h5>
                        <p class="text-muted">We've searched more than 150+ Orders We did
                            not find any orders for you search.</p>
                    </div>
                </div>
            @endif
            @if (!empty($allOrder))
                {{ $allOrder->onEachSide(0)->links() }}
            @endif
        </div>
    @elseif($status == 'order approved')
        <div class="tab-pane active" id="home1" role="tabpanel">
            <table class="table table-nowrap align-middle" id="orderTable">
                <thead class="text-muted table-light">
                    <tr class="text-uppercase">
                        <th scope="col" style="width: 25px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                            </div>
                        </th>
                        <th class="sort" data-sort="id">Order ID</th>
                        <th class="sort" data-sort="customer_name">Customer</th>
                        <th class="sort" data-sort="product_name">Product</th>
                        <th class="sort" data-sort="date">Order Date</th>
                        <th class="sort" data-sort="amount">Amount</th>
                        <th class="sort" data-sort="payment">Payment Method</th>
                        <th class="sort" data-sort="status">Delivery Status</th>
                        <th class="sort" data-sort="city" style="text-align: center;">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    @php
                        // dd($allOrder);
                    @endphp
                    @forelse ($allOrder as $order)
                       
                        <tr>
                            <th scope="row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="checkAll" value="option1">
                                </div>
                            </th>
                            <td class="id"><a href="#"
                                    class="fw-medium link-primary">{{ $order->order_id }}</a>
                            </td>
                            <td class="customer_name">{{ $order->user['name'] }}</td>
                            <td class="product_name">{{ $order->product['prod_name'] }}
                            </td>
                            <td class="date">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                            <td class="amount">${{ $order->total_price }}</td>
                            <td class="payment">{{ $order->payment_method }}</td>
                            <td class="status"><span
                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                            </td>
                            <td>
                                <ul class="list-inline hstack gap-2 mb-0">
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                        data-bs-placement="top" title="View">
                                        <a href="#" class="text-primary d-inline-block">
                                            <i class="ri-eye-fill fs-16"></i>
                                        </a>
                                    </li>
                                    @php
                                        // dd($order->status);
                                    @endphp

                                    <li class="list-inline-item edit" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                        data-bs-placement="top" title="Approve">
                                       <button type="button" class="btn w-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#shippingDetailsModal"
                                            onclick="addShippingDetails({{ $order->order_id }})">shipping</button>
                                    </li>

                                </ul>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
            @if (count($allOrder) == 0)
                <div class="noresult">
                    <div class="text-center">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                            colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                        <h5 class="mt-2">Sorry! No Result Found</h5>
                        <p class="text-muted">We've searched more than 150+ Orders We did
                            not find any orders for you search.</p>
                    </div>
                </div>
            @endif
            @if (!empty($allOrder))
                {{ $allOrder->onEachSide(0)->links() }}
            @endif
        </div>
    @elseif(
        $status == 'pickup scheduled' ||
            $status == 'order dispatched' ||
            $status == 'order delivered' ||
            $status == 'return to origin')
        <div class="tab-pane active" id="home1" role="tabpanel">
            <table class="table table-nowrap align-middle" id="orderTable">
                <thead class="text-muted table-light">
                    <tr class="text-uppercase">
                        <th scope="col" style="width: 25px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                            </div>
                        </th>
                        <th class="sort" data-sort="id">ShipRocket Order ID</th>
                        <th class="sort" data-sort="customer_name">ShipRocket ID</th>
                        <th class="sort" data-sort="product_name">AWB Number</th>
                        <th class="sort" data-sort="date">Pickup Partner Name</th>
                        <th class="sort" data-sort="payment">Pickup Date Time</th>
                        <th class="sort" data-sort="status">Delivery Status</th>
                        <th class="sort" data-sort="city" style="text-align: center;">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    @forelse ($allOrder as $order)
                        @php
                            // dd($order);
                        @endphp
                        <tr>
                            <td scope="row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="checkAll" value="option1">
                                </div>
                            </td>
                            <td class="id"><a href="#"
                                    class="fw-medium link-primary">{{ $order->shipping_order_id }}</a>
                            </td>
                            <td class="customer_name">{{ $order->shiprocket_id }}</td>
                            <td class="product_name">{{ $order->awb_number }}
                            </td>
                            <td class="date">{{ $order->pickup_partner_name }}</td>
                            <td class="payment">{!! formatOrderDateTimeShipping($order->pickup_date_time) !!}</td>
                            <td class="status"><span
                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                            </td>
                            <td>
                                <ul class="list-inline hstack gap-2 mb-0">
                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover"
                                        data-bs-placement="top" title="View">
                                        <a href="#" class="text-primary d-inline-block">
                                            <i class="ri-eye-fill fs-16"></i>
                                        </a>
                                    </li>
                                    @if ($status == 'pickup scheduled')
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Dispatched">
                                            <button type="button" class="btn w-sm btn-info pickedupbtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">Dispatched</button>

                                        </li>
                                    @elseif ($status == 'order dispatched')
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Delivered">
                                            <button type="button" class="btn w-sm btn-success deliveredbtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">Delivered</button>

                                        </li>
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Return To Origin">
                                            <button type="button" class="btn w-sm btn-info rtobtn"
                                                data-order-shipping-id="{{ $order->shipping_order_id }}">RTO
                                            </button>

                                        </li>
                                        <li class="list-inline-item edit" data-bs-toggle="tooltip"
                                            data-bs-trigger="hover" data-bs-placement="top" title="Return To Origin">
                                            <button type="button" class="btn w-sm btn-danger">LIT
                                            </button>

                                        </li>
                                    @endif
                                </ul>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($status == 'rejected')
        <div class="tab-pane active" id="home1" role="tabpanel">
            <table class="table table-nowrap align-middle" id="orderTable">
                <thead class="text-muted table-light">
                    <tr class="text-uppercase">
                        <th scope="col" style="width: 25px;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="checkAll" value="option">
                            </div>
                        </th>
                        <th class="sort" data-sort="id">Order ID</th>
                        <th class="sort" data-sort="customer_name">Customer</th>
                        <th class="sort" data-sort="product_name">Product</th>
                        <th class="sort" data-sort="date">Order Date</th>
                        <th class="sort" data-sort="amount">Amount</th>
                        <th class="sort" data-sort="payment">Payment Method</th>
                        <th class="sort" data-sort="status">Delivery Status</th>

                    </tr>
                </thead>
                <tbody class="list form-check-all">
                    @php
                        // dd($allOrder);
                    @endphp
                    @forelse ($allOrder as $order)
                       
                        <tr>
                            <th scope="row">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="checkAll" value="option1">
                                </div>
                            </th>
                            <td class="id"><a href="#"
                                    class="fw-medium link-primary">{{ $order->order_id }}</a>
                            </td>
                            <td class="customer_name">{{ $order->user['name'] }}</td>
                            <td class="product_name">{{ $order->product['prod_name'] }}
                            </td>
                            <td class="date">{!! formatOrderDateTime($order->order_date, $order->order_time) !!}</td>
                            <td class="amount">${{ $order->total_price }}</td>
                            <td class="payment">{{ $order->payment_method }}</td>
                            <td class="status"><span
                                    class="badge badge-soft-warning text-uppercase">{{ $order->status }}</span>
                            </td>

                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
            @if (count($allOrder) == 0)
                <div class="noresult">
                    <div class="text-center">
                        <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop"
                            colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                        <h5 class="mt-2">Sorry! No Result Found</h5>
                        <p class="text-muted">We've searched more than 150+ Orders We did
                            not find any orders for you search.</p>
                    </div>
                </div>
            @endif
            @if (!empty($allOrder))
                {{ $allOrder->onEachSide(0)->links() }}
            @endif
        </div>
    @endif

@endisset --}}
