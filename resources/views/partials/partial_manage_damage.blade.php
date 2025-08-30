@isset($damageData)
    @if ($status == 'return rejected')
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
                    @forelse ($damageData as $order)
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
                            </td>
                        </tr>
                    @empty
                    @endforelse
                    @if (count($damageData) == 0)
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
                    @if (!empty($damageData))
                        {{ $damageData->onEachSide(0)->links() }}
                    @endif
                </tbody>
            </table>
        </div>
    @elseif ($status == 'lost in transit')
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
                    @forelse ($damageData as $order)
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
                            </td>
                        </tr>
                    @empty
                    @endforelse
                    @if (count($damageData) == 0)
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
                    @if (!empty($damageData))
                        {{ $damageData->onEachSide(0)->links() }}
                    @endif
                </tbody>
            </table>
        </div>
    @endif
@endisset
