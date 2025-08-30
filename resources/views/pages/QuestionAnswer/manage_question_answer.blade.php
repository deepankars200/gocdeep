@extends('master-layout')
@section('page-content')
    <div class="page-content">

        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Question Answer</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item active">Q & A's</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card" id="orderList">
                        <div class="card-header  border-0">
                            <div class="d-flex align-items-center">
                                <h5 class="card-title mb-0 flex-grow-1">Question Answer</h5>
                            </div>
                        </div>
                        <div class="card-body border border-dashed border-end-0 border-start-0">
                            <form>
                                <div class="row g-3">
                                    <div class="col-xxl-5 col-sm-6">
                                        <div class="search-box">
                                            <input type="text" class="form-control search"
                                                placeholder="Search for question answer">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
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
                        <div class="card-body pt-0 mt-3">
                            <div class="table-responsive table-card">
                                <table class="table table-hover table-centered align-middle table-nowrap mb-0">
                                    <thead class="text-muted table-light" style="height: 48px">
                                        <tr class="text-uppercase">
                                            <th scope="col" style="width: 25px;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="checkAll"
                                                        onclick="select_all(event)" value="option">
                                                </div>
                                            </th>
                                            <th class="sort" data-sort="product">Product</th>
                                            <th class="sort" data-sort="customer_name">Question</th>
                                            <th class="sort text-center" data-sort="product_name">Author</th>
                                            <th class="sort text-center" data-sort="city">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @isset($qn)
                                            @forelse ($qn as $item)
                                                @php
                                                    // dd($item);
                                                @endphp
                                                <tr>
                                                    <td scope="row">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="checkAll"
                                                                value="{{ $item->q_id }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div
                                                                class="avatar-sm bg-light rounded p-1 me-2 d-flex align-items-center">
                                                                <img src="{{ asset('assets/product_image') }}/{{ $item->product->galleries[0]->image_name }}"
                                                                    alt="" class="img-fluid d-block">
                                                            </div>
                                                            <div>

                                                                <h5 class="fs-14 my-1">{{ $item->product->prod_name }}
                                                                </h5>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span>
                                                            {{ substr($item->q_msg, 0, 60) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span>
                                                            {{-- {{ $item->answer[0]->author->name }} --}}
                                                            {{ $item->asker->name }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center">
                                                            <ul class="list-inline hstack gap-2 mb-0">
                                                                <li class="list-inline-item c-pointer" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="Answer" data-bs-original-title="View">
                                                                    <a class="text-danger d-inline-block remove-item-btn"
                                                                        onclick="andSingleQuestionAns(event,'{{ $item->q_id }}','{{ $item->q_msg }}','{{ $item->prod_id }}')">
                                                                        <i class="ri-file-transfer-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                                <li class="list-inline-item" data-bs-toggle="tooltip"
                                                                    data-bs-trigger="hover" data-bs-placement="top"
                                                                    title="" data-bs-original-title="Remove">
                                                                    <a class="text-danger d-inline-block remove-item-btn"
                                                                        onclick="deleteSingleBrand(event,'{{ $item->q_id }}')">
                                                                        <i class="ri-delete-bin-5-fill fs-16"></i>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                            @endforelse
                                        @endisset
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade flip" id="deleteBrand" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                        colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                    <div class="mt-4 text-center">
                        <h4>You are about to delete a question ?</h4>
                        <p class="text-muted fs-15 mb-4">Deleting your question will remove
                            all of your information from our database.</p>
                        <div class="hstack gap-2 justify-content-center remove">
                            <button class="btn btn-link link-success fw-medium text-decoration-none"
                                data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i>
                                Close</button>
                            <form action="{{ route('delete_question_post') }}" method="post" id="deleteBrand">
                                @csrf
                                <input type="hidden" name="selected_question_id" id="selected_brand_id">
                                <button class="btn btn-danger" id="delete_all_brand">Yes,
                                    Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end modal -->
    <!-- Modal -->
    <div class="modal fade flip" id="AnsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body p-5 text-center">
                    <h4>write answer for this question</h4>
                    <div id="questionText">Question : <span id="question_text_modal"></span></div>
                    <form action="{{ route('question_ans_add_post') }}" method="post" id="answerForm" class="mt-2">
                        @csrf
                        <input type="hidden" name="question_id" id="selected_question_id">
                        <input type="hidden" name="u_id" id="u_id" value="{{ Auth::user()->u_id }}">
                        <input type="hidden" name="product_id" id="question_product_id_modal">
                        <input type="hidden" name="question_text" id="question_text_modal">
                        <textarea name="qn_ans" id="qn_ans" cols="30" rows="10" class="form-control"></textarea>
                        <button type="button" class="btn btn-danger mt-2" id="answerFormBtn">submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end modal -->
@endsection
@section('script')
    <script>
        function deleteSingleBrand(e, question_id) {
            var deleteBrand = new bootstrap.Modal(document.getElementById('deleteBrand'), {
                keyboard: false
            });
            $('#selected_brand_id').val(question_id);
            deleteBrand.show();
        }
    </script>
    <script>
        $('#delete_all_brand').click(function(e) {
            e.preventDefault();
            $(e.target).text("");
            $(e.target).attr('disabled', true)
            $(e.target).append(
                '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
            );
            $(this).parents('form').submit();
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (request()->success == 'added')
                new Notify({
                    status: 'success',
                    title: 'Question Added',
                    text: 'Question has been added successfully',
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
            @elseif (request()->success == 'Answer placed')
                new Notify({
                    status: 'success',
                    title: 'Answer Added',
                    text: 'Answer has been added successfully',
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
            @elseif (request()->success == 'modified')
                new Notify({
                    status: 'success',
                    title: 'Question Modified',
                    text: 'Question has been modified successfully',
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
            @elseif (request()->success == 'deleted')

                new Notify({
                    status: 'success',
                    title: 'Question Deleted',
                    text: 'Question has been deleted successfully',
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
            @endif
        });
    </script>
    <script>
        function andSingleQuestionAns(e, question_id, question_text,prod_id) {
            var AnsModal = new bootstrap.Modal(document.getElementById('AnsModal'), {
                keyboard: false
            });
            console.log(e.target);
            $('#selected_question_id').val(question_id);
            $('#question_text_modal').text(question_text);
            $('#question_product_id_modal').val(prod_id);
            AnsModal.show();
        }
    </script>
    <script>
        $('#answerFormBtn').on('click', function(e) {
            e.preventDefault();
            if ($('#qn_ans').val().trim() == '' || $('#qn_ans').val().trim() == null) {
                Snackbar.show({
                    text: 'Please Enter answer To Continue',
                    pos: 'bottom-center'
                });
                $('#qn_ans').focus();
            } else {
                $(e.target).text('');
                $(e.target).attr('disabled', true);
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                );
                $(this).parents('form').submit();
            }
        })
    </script>
@endsection
