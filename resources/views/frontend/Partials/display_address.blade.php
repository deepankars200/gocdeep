<div id="address-container">
    @forelse ($allAddress as $key => $item)
        @php
            $dataJson = json_encode($item);
        @endphp
        <div id="addressDisplay{{ $item->add_id }}">
            <label for=""
                class="adresses d-flex justify-content-start align-items-start gap-3 
                {{ $key >= 2 ? 'd-none extra-address' : '' }}"
                data-address-id="{{ $item->add_id }}">
                <input type="radio" class="zGVBds mt-1" name="address" readonly="" id=""
                    {{ $item->is_delivery_address ? 'checked' : null }} value="{{ $dataJson }}">

                <div class="VTUEC- address-content">
                    <div class="xe4Z9L">
                        <div id="" class="MJrwCP">
                            <p class="_2CGQQ4"><span
                                    class="_7Csqyg fs-12">{{ isset($item->add_u_name) ? $item->add_u_name : '' }}</span><span
                                    class="VpZoP0 ms-2 ">{{ isset($item->add_type) ? $item->add_type : '' }}</span><span
                                    class="AhImHH ms-2 _7Csqyg fs-12">{{ isset($item->add_ph_no) ? $item->add_ph_no : '' }}</span>
                                    @if ($item->set_as_primary =='True')
                                    <span class="common-pills2 mt-0 ms-2" id="primary_pills">Primary Address</span>
                                        
                                    @endif
                            </p>
                            <span class="_2CGQQ4 H9XH1D fs-13">
                                @if ($item->add_locality)
                                    {{ $item->add_locality }},
                                @endif
                                @if ($item->add_area_street)
                                    {{ $item->add_area_street }},
                                @endif
                                @if ($item->add_landmark)
                                    {{ $item->add_landmark }},
                                @endif
                                @if ($item->add_dtcity)
                                    {{ $item->add_dtcity }},
                                @endif
                                @if ($item->add_state)
                                    {{ $item->add_state }} -
                                @endif
                                @if ($item->add_pincode)
                                    <span class="_7Csqyg fs-12">{{ $item->add_pincode }}</span>
                                @endif
                            </span>

                            <span onclick="openOrderSummary()"
                                class="{{ $item->is_delivery_address ? '' : 'd-none' }} QqFHMw buy-btn-cart mt-3 h-up text-center d-block cursor-pointer">CONTINUE</span>
                        </div>
                    </div>
                </div>
                <div class="OuY1an {{ $item->is_delivery_address ? '' : 'd-none' }} edit-btn-wrapper">
                    <button type="button" onclick="addressFormModal({{ $dataJson }})" {{-- data-bs-toggle="modal" 
                        data-bs-target="#editAddressModal"  --}}
                        class="_0eTOkm">EDIT</button>
                </div>
                <div class="edit-address-form d-none p-0"></div>
            </label>
        </div>
    @empty
    @endforelse
</div>
