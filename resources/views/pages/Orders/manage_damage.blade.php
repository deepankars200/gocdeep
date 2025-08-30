@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Damage</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                <li class="breadcrumb-item active">Manage Damage</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            {{-- row start --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">Manage Damage</h5>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form>
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" class="form-control search"
                                                placeholder="Search for order ID, customer, order status or something...">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <!--end col-->
                                    <div class="col-xxl-2 col-sm-4 text-end">
                                        <div>
                                            <button type="button" class="btn btn-primary "> <i
                                                    class="ri-equalizer-fill me-1 align-bottom"></i>
                                                Filters
                                            </button>
                                        </div>
                                    </div>
                                    <!--end col-->
                                </div>
                                <!--end row-->
                            </form>
                        </div>
                        <div class="card-body pt-0 ps-0">
                            @php
                                // dd(request()->route()->action['as']);
                                // manage_orders
                            @endphp
                            <div class="ps-3">
                                <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab active return_rejected py-3" id="All"
                                            href="#" data-status="return rejected">
                                            <i class="ri-store-2-fill me-1 align-bottom"></i> RTO
                                            <span class="badge bg-danger align-middle ms-1">{{ $rtoDamageCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 lost_in_transit" href="#"
                                            data-status="lost in transit">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> LIT
                                            <span class="badge bg-danger align-middle ms-1">{{ $litCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 return_damage" href="#"
                                            data-status="return damage">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Return Damage
                                            <span class="badge bg-danger align-middle ms-1">{{ $returnDamageCount }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-link-tab py-3 replacement_damage" href="#"
                                            data-status="replacement damage">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Replacement Damage
                                            <span
                                                class="badge bg-danger align-middle ms-1">{{ $replacementDamageCount }}</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="table-responsive table-card mb-1">
                                    <div class="tab-content text-muted" id="orderContent">
                                        @php
                                            // dd($damageData);
                                        @endphp
                                        @include('partials.partial_manage_damage', [
                                            'damageData' => $damageData,
                                            'status' => 'return rejected',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- row end --}}
        </div>
    </div>
@endsection
@section('script')
    <script>
        function bindCheckboxHandlers() {
            $(document).off("change", ".multi-product-row input[type='checkbox']").on("change",
                ".multi-product-row input[type='checkbox']",
                function() {
                    console.log("parent check box clicked");
                    let isChecked = $(this).prop("checked");
                    let parentRow = $(this).closest(".multi-product-row");
                    let nextTable = parentRow.next(".multi-product-data");

                    nextTable.find("input[type='checkbox']").prop("checked", isChecked);
                });

            $(document).off("change", ".multi-product-data tbody input[type='checkbox']").on("change",
                ".multi-product-data tbody input[type='checkbox']",
                function() {
                    console.log("child check box clicked");
                    let parentTable = $(this).closest(".multi-product-data");
                    let parentRow = parentTable.prev(".multi-product-row");

                    let allChecked = parentTable.find("tbody input[type='checkbox']").length ===
                        parentTable.find("tbody input[type='checkbox']:checked").length;

                    parentRow.find("input[type='checkbox']").prop("checked", allChecked);
                });

            $(document).off("change", ".multi-product-data thead input[type='checkbox']").on("change",
                ".multi-product-data thead input[type='checkbox']",
                function() {
                    let isChecked = $(this).prop("checked");
                    let parentTable = $(this).closest(".multi-product-data");
                    let parentRow = parentTable.prev(".multi-product-row");

                    parentTable.find("tbody input[type='checkbox']").prop("checked", isChecked);
                    parentRow.find("input[type='checkbox']").prop("checked", isChecked);
                });
        }
        $(document).ready(function() {
            bindCheckboxHandlers();

            $(".nav-link-tab").click(function(e) {
                e.preventDefault();
                let status = $(this).data("status");

                $(".nav-link-tab").removeClass("active");
                $(this).addClass("active");

                $.ajax({
                    url: "{{ route('fetch_damage_orders') }}",
                    type: "GET",
                    data: {
                        status: status
                    },
                    success: function(response) {
                        $("#orderContent").html(response);
                        bindCheckboxHandlers();
                    },
                    error: function() {
                        alert("Something went wrong.");
                    }
                });
            });
        });
    </script>
@endsection
