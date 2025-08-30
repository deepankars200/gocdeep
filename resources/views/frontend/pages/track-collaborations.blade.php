@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Track Collaborations
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">Track Collaborations
                    </a>

                </div>
            </div>
        </div>
        <div class="card-body ps-0 pe-0 d-flex justify-content-between align-items-center">
            <ul class="nav nav-tabs nav-css " id="myTab" role="tablist">
                <li class="nav-item  " role="presentation">
                    <a class="nav-link active" id="myreview-tab" data-bs-toggle="tab" href="#myreview" role="tab"
                        aria-controls="myreview" aria-selected="true">Collaborations Received</a>
                </li>
                <li class="nav-item  " role="presentation">
                    <a class="nav-link" id="givereview-tab" data-bs-toggle="tab" href="#givereview" role="tab"
                        aria-controls="givereview" aria-selected="false" tabindex="-1">Collaborations Sent</a>
                </li>


            </ul>
            <div class="default-btn he-50 w-147" data-bs-toggle="modal" data-bs-target="#viewEndorsements">Test-modal </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade active show" id="myreview" role="tabpanel" aria-labelledby="myreview-tab">
                <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                    <div class="left-heading d-flex align-items-center gap-2">

                        <div class="dropdown dropdown-checkbox2  w-200" data-control="checkbox-dropdown">
                            <label class="dropdown-label  height-30 py-2 border-2p text-dark fs-14 rounded">Select
                                Type</label>

                            <div class="dropdown-list">
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="open-for-all" id="open-for-all" />
                                    Select All
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="neuro-diverse-indivisuals" />
                                    Medical Reports
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Prescriptions
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Therapy & Rehab
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Diagnosis & Evaluations
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Insurance & Bills
                                </label>




                            </div>
                        </div>

                        <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                    </div>
                    <div class="rp d-flex justify-content-end align-items-center gap-3">

                        <div class="right-heading d-flex align-items-center gap-2">


                            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                <select class="d-block mt-2 mb-2 height-30">
                                    <option value="latest first" disabled>Filter</option>
                                    <option value="latest first">Latest</option>
                                    <option value="latest first">Earliest</option>

                                </select>
                            </div>

                        </div>



                    </div>
                </div>
                <div class="custom-new-table">
                    <div class="table-responsive" id="collaborationsRecievedTableWrapper">
                        @include(
                            'frontend.Partials.health_records.collaborations-received-table',
                            compact('recievedCollaborations'))
                    </div>
                </div>

            </div>
            <div class="tab-pane fade" id="givereview" role="tabpanel" aria-labelledby="givereview-tab">
                <div class="event-filter d-flex mb-4  py-1 justify-content-between align-items-center border-1">
                    <div class="left-heading d-flex align-items-center gap-2">

                        <div class="dropdown dropdown-checkbox2  w-200" data-control="checkbox-dropdown">
                            <label class="dropdown-label  height-30 py-2 border-2p text-dark fs-14 rounded">Select
                                Type</label>

                            <div class="dropdown-list">
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="open-for-all" id="open-for-all" />
                                    Select All
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="neuro-diverse-indivisuals" />
                                    Medical Reports
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Prescriptions
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Therapy & Rehab
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Diagnosis & Evaluations
                                </label>
                                <label class="dropdown-option">
                                    <input type="checkbox" name="dropdown-group" value="parents-and-care-givers" />
                                    Insurance & Bills
                                </label>




                            </div>
                        </div>

                        <span class="font-14   d-block">Showing 1–9 of 26 results</span>
                    </div>
                    <div class="rp d-flex justify-content-end align-items-center gap-3">

                        <div class="right-heading d-flex align-items-center gap-2">



                            <div class="form-group d-flex justify-content-start align-items-center gap-2">

                                <select class="d-block mt-2 mb-2 height-30">
                                    <option value="latest first" disabled>Filter</option>
                                    <option value="latest first">Latest</option>
                                    <option value="latest first">Earliest</option>

                                </select>
                            </div>

                        </div>



                    </div>
                </div>
                <div class="custom-new-table">
                    <div class="table-responsive">
                        @include(
                            'frontend.Partials.health_records.collaboration-sent-table',
                            compact('sentCollaborations'))
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Skeleton loader --}}
    <div class="modal fade flip" id="viewCollaborators" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" id="viewCollaboratorsHeader"> <!-- Removes the top border line -->
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> All Remarks </h2>
                            <div class="o-vertical-spacing">
                                <h3 class="blog-post__headline">
                                    <span class="skeleton-box w-100"></span>
                                </h3>


                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-body" id="viewCollaboratorsBody">
                    <div class="collaboration-skeleton">
                        <ul class="o-vertical-spacing o-vertical-spacing--l">
                            <li class="blog-post o-media">
                                <div class="o-media__figure">
                                    <span class="skeleton-box skeleton3"></span>
                                </div>
                                <div class="o-media__body">
                                    <div class="o-vertical-spacing">
                                        <h3 class="blog-post__headline">
                                            <span class="skeleton-box skeleton1"></span>
                                        </h3>
                                        <p>
                                            <span class="skeleton-box skeleton2"></span>

                                        </p>
                                        <!--           <div class="blog-post__meta">
                                        <span class="skeleton-box" style="width:70px;"></span>
                                      </div> -->
                                    </div>
                                </div>
                            </li>
                            <li class="blog-post o-media">
                                <div class="o-media__figure">
                                    <span class="skeleton-box skeleton3"></span>
                                </div>
                                <div class="o-media__body">
                                    <div class="o-vertical-spacing">
                                        <h3 class="blog-post__headline">
                                            <span class="skeleton-box skeleton1"></span>
                                        </h3>
                                        <p>
                                            <span class="skeleton-box skeleton2"></span>

                                        </p>

                                    </div>
                                </div>
                            </li>
                            <li class="blog-post o-media">
                                <div class="o-media__figure">
                                    <span class="skeleton-box skeleton3"></span>
                                </div>
                                <div class="o-media__body">
                                    <div class="o-vertical-spacing">
                                        <h3 class="blog-post__headline">
                                            <span class="skeleton-box skeleton1"></span>
                                        </h3>
                                        <p>
                                            <span class="skeleton-box skeleton2"></span>

                                        </p>

                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade flip" id="viewEndorsements" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xxl">
            <div class="modal-content">
                <div class="modal-header  ">
                    <div class="d-flex align-items-center justify-content-start gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <div class="">
                            <h2 class="mb-0"> All Remarks </h2>
                            <div class="o-vertical-spacing">
                                <h3 class="blog-post__headline">
                                    <span class="skeleton-box w-100"></span>
                                </h3>


                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-body ">
                    <div class="collaboration-skeleton">
                        <ul class="o-vertical-spacing o-vertical-spacing--l">
                            <li class="blog-post o-media">
                                <div class="o-media__figure">
                                    <span class="skeleton-box skeleton3"></span>
                                </div>
                                <div class="o-media__body">
                                    <div class="o-vertical-spacing">
                                        <h3 class="blog-post__headline">
                                            <span class="skeleton-box skeleton1"></span>
                                        </h3>
                                        <p>
                                            <span class="skeleton-box skeleton2"></span>

                                        </p>
                                        <!--           <div class="blog-post__meta">
                                        <span class="skeleton-box" style="width:70px;"></span>
                                      </div> -->
                                    </div>
                                </div>
                            </li>
                            <li class="blog-post o-media">
                                <div class="o-media__figure">
                                    <span class="skeleton-box skeleton3"></span>
                                </div>
                                <div class="o-media__body">
                                    <div class="o-vertical-spacing">
                                        <h3 class="blog-post__headline">
                                            <span class="skeleton-box skeleton1"></span>
                                        </h3>
                                        <p>
                                            <span class="skeleton-box skeleton2"></span>

                                        </p>

                                    </div>
                                </div>
                            </li>
                            <li class="blog-post o-media">
                                <div class="o-media__figure">
                                    <span class="skeleton-box skeleton3"></span>
                                </div>
                                <div class="o-media__body">
                                    <div class="o-vertical-spacing">
                                        <h3 class="blog-post__headline">
                                            <span class="skeleton-box skeleton1"></span>
                                        </h3>
                                        <p>
                                            <span class="skeleton-box skeleton2"></span>

                                        </p>

                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End skeleton loader --}}

    <div class="modal fade" id="ApproveModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg')}}"
                                height="40" width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Approve</h2>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Ready to add yourself as one of the hosts for this event? This action is
                            irreversible. The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>x`
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="cancelApproval" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmApproval" class="default-btn fs-6 rounded px-4 py-2 he-50"
                        data-bs-dismiss="modal">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="RejectModal" tabindex="-1" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0"> <!-- Removes the top border line -->
                    <div class="d-flex justify-content-start align-items-center gap-3">

                        <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                            <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                width="40" alt="title icon">
                        </div>
                        <h2 class="mb-0">Confirm Decline</h2>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="">
                        <p class="fs-6">Are you sure you want to decline this event hosting request. This action is
                            irreversible. The concerned person will be notified accordingly.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                    <!-- Removes the bottom border line and centers button -->
                    <button id="confirmCloseRegistration" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                        data-bs-dismiss="modal" aria-label="Close">
                        Cancel
                    </button>
                    <button id="confirmReject" class="default-btn fs-6 rounded px-4 py-2 he-50" data-bs-dismiss="modal">
                        Confirm
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        (function($) {
            var CheckboxDropdown = function(el) {
                var _this = this;
                this.isOpen = false;
                this.$el = $(el);
                this.$label = this.$el.find(".dropdown-label");
                this.$inputs = this.$el.find('[type="checkbox"]');
                this.$openForAll = this.$el.find('#open-for-all');

                this.onCheckBox();

                this.$label.on("click", function(e) {
                    e.preventDefault();
                    _this.toggleOpen();
                });

                this.$inputs.on("change", function(e) {
                    _this.onCheckBox(e.target);
                });
            };

            CheckboxDropdown.prototype.onCheckBox = function(changedInput) {
                const checked = this.$el.find(":checked");
                const totalInputs = this.$inputs.length;
                const openForAll = this.$openForAll[0];

                // if "Open for all" was changed
                if (changedInput === openForAll) {
                    const isChecked = $(openForAll).is(':checked');
                    this.$inputs.not('#open-for-all').prop('checked', isChecked);
                } else {
                    // update "Open for all" based on others
                    const otherChecked = this.$inputs.not('#open-for-all').filter(':checked').length;
                    if (otherChecked === this.$inputs.not('#open-for-all').length) {
                        this.$openForAll.prop('checked', true);
                    } else {
                        this.$openForAll.prop('checked', false);
                    }
                }

                this.updateLabel();
            };

            CheckboxDropdown.prototype.updateLabel = function() {
                const checked = this.$el.find('[type="checkbox"]:checked');

                if (checked.length === 0) {
                    this.$label.text("Select Options");
                } else if (checked.length === 1) {
                    this.$label.text(checked.parent("label").text().trim());
                } else if (checked.length === this.$inputs.length) {
                    this.$label.text("All Selected");
                } else {
                    this.$label.text(checked.length + " Selected");
                }
            };

            CheckboxDropdown.prototype.toggleOpen = function() {
                var _this = this;

                if (!this.isOpen) {
                    this.isOpen = true;
                    this.$el.addClass("on");
                    $(document).on("click.dropdown", function(e) {
                        if (!$(e.target).closest("[data-control='checkbox-dropdown']").length) {
                            _this.toggleOpen();
                        }
                    });
                } else {
                    this.isOpen = false;
                    this.$el.removeClass("on");
                    $(document).off("click.dropdown");
                }
            };

            $(function() {
                $('[data-control="checkbox-dropdown"]').each(function() {
                    new CheckboxDropdown(this);
                });
            });
            $(function() {
                const $openForAll = $('#open-for-all');
                if ($openForAll.length && $openForAll.is(':checked')) {
                    $openForAll.trigger('change');
                }
            });
        })(jQuery);
    </script>

    {{-- approval status update code --}}
    <script>
        $(document).on('click', '.approveModal', function() {
            let hrcId = $(this).attr('data-hrc-id');
            $('#confirmApproval').attr('data-hrc-id', hrcId);
            $('#ApproveModal').modal('show');
        });
    </script>
    <script>
        $(document).on('click', '.rejectModal', function() {
            let hrcId = $(this).attr('data-hrc-id');
            $('#confirmReject').attr('data-hrc-id', hrcId);
            $('#RejectModal').modal('show');
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '#confirmApproval', function(e) {
                let hrcId = $(this).attr('data-hrc-id');
                alert(hrcId);
                $.ajax({
                    type: "post",
                    url: "{{ route('collaboration_status_update') }}",
                    data: {
                        hrcId: hrcId,
                        acceptanceStatus: 'Approved'
                    },
                    success: function(response) {
                        $('#collaborationsRecievedTableWrapper').html(response
                            .recievedCollaborationsHtml)
                        new Notify({
                            status: 'success',
                            title: 'Health Record Collaboration',
                            text: 'Health Record Collaboration Accepted Successfully',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 3000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                        var modalElement = document.getElementById(
                            'ApproveModal'); // replace with your modal's actual ID
                        var modalInstance = bootstrap.Modal.getInstance(modalElement);
                        modalInstance.hide();
                    },
                    error: function(response) {
                        new Notify({
                            status: 'error',
                            title: 'Health Record Error',
                            text: 'Something went wrong',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 3000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }

                });
            })
            $(document).on('click', '#confirmReject', function(e) {
                let hrcId = $(this).attr('data-hrc-id');
                $.ajax({
                    type: "post",
                    url: "{{ route('collaboration_status_update') }}",
                    data: {
                        hrcId: hrcId,
                        acceptanceStatus: 'Rejected'
                    },
                    success: function(response) {
                        $('#collaborationsRecievedTableWrapper').html(response
                            .recievedCollaborationsHtml)
                        new Notify({
                            status: 'success',
                            title: 'Health Record Collaboration',
                            text: 'Health Record Collaboration Rejected Successfully',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 3000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                        var modalElement = document.getElementById(
                            'editRecord'); // replace with your modal's actual ID
                        var modalInstance = bootstrap.Modal.getInstance(modalElement);
                        modalInstance.hide();


                    },
                    error: function(response) {
                        new Notify({
                            status: 'error',
                            title: 'Health Record Error',
                            text: 'Something went wrong',
                            effect: 'fade',
                            speed: 300,
                            showIcon: true,
                            showCloseButton: true,
                            autoclose: true,
                            autotimeout: 3000,
                            gap: 20,
                            distance: 20,
                            type: 1,
                            position: 'right top'
                        });
                    }

                });
            })
        })
    </script>

    {{-- collaborater display script --}}

    <script>
        $(document).ready(function() {
            $(document).on('click', '.viewCollaboratorsBtn', function() {
                let hrId = $(this).attr('data-hr-id');
                $.ajax({
                    type: "GET",
                    url: `/get-collaborations`,
                    data: {
                        _token: '{{ csrf_token() }}',
                        hrId: hrId
                    },
                    success: function(response) {
                        $('#viewCollaboratorsBody').html(response.collaboratorsModalBodyHtml);
                        $('#viewCollaboratorsHeader').html(response
                            .collaboratorsModalHeaderHtml);
                        var vcModalElement = document.getElementById(
                            'viewCollaborators'); // replace with your modal's actual ID
                        var vcModalInstance = bootstrap.Modal.getOrCreateInstance(
                            vcModalElement);
                        vcModalInstance.show();
                    },
                    error: function(xhr) {
                        alert('Something went wrong.');
                    }
                });


            })
        })
    </script>
@endsection