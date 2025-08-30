@extends('frontend.layout.master_layout_user')

@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Journals
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('user_dashboard') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">Journals
                    </a>

                </div>
            </div>
        </div>
        <div
            class="Publish-your-article db-box-card-shadow d-flex justify-content-between align-items-center p-3 mb-3 mt-1 bg-light-blue">
            <div class="publish-article">
                <h3 class="">Upload Journals</h3>
                <p class=" w-500">Share your Insights and Contribute while building your Personal
                    Brand and Thought Leadership.</p>
            </div>
            <p class="default-btn mb-1 text-center  m-0  w-250p he-50" data-bs-toggle="modal" data-bs-target="#addRecord">+
                Add Record</p>

        </div>
        <div class="event-filter d-flex mb-4 mt-3  py-1 justify-content-between align-items-center border-1">
            <div class="left-heading d-flex align-items-center gap-2">
                <div class="form-group d-flex justify-content-start align-items-center gap-2">

                    <select class="d-block mt-2 mb-2 height-30">
                        <option value="latest first" disabled>Filter</option>
                        <option value="latest first">Latest</option>
                        <option value="latest first">Earliest</option>

                    </select>
                </div>
                <span class="font-14   d-block">Showing 1–9 of 26 results</span>
            </div>

        </div>
        <div class="custom-new-table">
            <div class="table-responsive">
                <table class="table table-hover table-center mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Title </th>
                            <th>Tags</th>
                            <th>Description </th>
                            <th>Last Updated</th>
                            <th>Source</th>


                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <td>21 Mar 2024</td>
                            <td>Lorem, ipsum dolor</td>
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#updateRecord"><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                            <span class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            
                            </td>

                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#updateRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>




                            <td>Lorem</td>

                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"data-bs-toggle="modal"
                                        data-bs-target="#updateRecord" title="Update">
                                        <i class="fa fa-recycle"></i>
                                    </p>


                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Download">
                                        <i class="fa fa-download"></i>
                                    </p>
                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </p>

                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>21 Mar 2024</td>
                            <td>Lorem, ipsum dolor</td>
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#updateRecord"><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                            <span class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>


                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#updateRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>




                            <td>lorem</td>


                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        data-bs-toggle="modal" data-bs-target="#updateRecord" title="Update">
                                        <i class="fa fa-recycle"></i>
                                    </p>


                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Download">
                                        <i class="fa fa-download"></i>
                                    </p>
                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </p>

                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>21 Mar 2024</td>
                            <td>Lorem, ipsum dolor</td>
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#updateRecord"><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                            <span class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>
                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#updateRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>
                            <td>Lorem</td>
                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        data-bs-toggle="modal" data-bs-target="#updateRecord" title="Update">
                                        <i class="fa fa-recycle"></i>
                                    </p>


                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Download">
                                        <i class="fa fa-download"></i>
                                    </p>
                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </p>

                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>21 Mar 2024</td>
                            <td>Lorem, ipsum dolor</td>
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#updateRecord"><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                            <span class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>

                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#updateRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>
                            <td>Lorem</td>
                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        data-bs-toggle="modal" data-bs-target="#updateRecord" title="Update">
                                        <i class="fa fa-recycle"></i>
                                    </p>


                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Download">
                                        <i class="fa fa-download"></i>
                                    </p>
                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </p>

                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>21 Mar 2024</td>
                            <td>Lorem, ipsum dolor</td>
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#updateRecord"><span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                            <span class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>
                            <td class="">Lorem,
                                ipsum... <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#updateRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>
                            <td>lorem</td>
                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"data-bs-toggle="modal"
                                        data-bs-target="#updateRecord" title="Update">
                                        <i class="fa fa-recycle"></i>
                                    </p>
                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Download">
                                        <i class="fa fa-download"></i>
                                    </p>
                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </p>

                                </div>
                            </td>
                        </tr>


                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade " id="addRecord" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <form id="add-health-record-form" name="add-record-form">
                    @csrf
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">
                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0"> Add Record </h2>
                                <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                    Iusto voluptatibus.</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body ">
                        <div class="addRecord-form">
                            <div class="row">
                                <div class="col-xl-12 col-sm-12">
                                    <div class="form-group mb-3">
                                        <label for="record-title"> Title</label>
                                        <input type="text" class="form-control" id="recordTitle"
                                            placeholder="Enter Record Title" name="hr_title">
                                    </div>
                                </div>
                                <div class="col-xl-12   col-sm-12">
                                    <div class="form-group  mb-3">
                                        <label for="hr_for">Description</label>
                                        <textarea name="" id="" cols="30" rows="4"></textarea>
                                    </div>
                                </div>
                                <div class="col-xl-12 ">
                                    <label class=""> Tags</label>
                                    <div class="pill-container he-50 border-1p-input">

                                        <input type="text" class="form-control updateHovewr pill-input w-auto h-auto"
                                            id="pill-input" name="" value="" onclick="activeInput()">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                        <!-- Removes the bottom border line and centers button -->
                        <button id="" type="button" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button type="" id="" class="default-btn fs-6 rounded px-4 py-2 he-50">
                            Upload Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade " id="updateRecord" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <form id="add-health-record-form" name="add-record-form">
                    @csrf
                    <div class="modal-header  "> <!-- Removes the top border line -->
                        <div class="d-flex align-items-center justify-content-start gap-3">
                            <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
                                <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40"
                                    width="40" alt="title icon">
                            </div>
                            <div class="">
                                <h2 class="mb-0"> Update Record </h2>
                                <span class="text-muted fs-13">Lorem ipsum dolor sit amet consectetur adipisicing elit
                                    Iusto voluptatibus.</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body ">
                        <div class="addRecord-form">
                            <form action="">
                                <div class="row">
                                    <div class="col-xl-12 col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="record-title"> Title</label>
                                            <input type="text" class="form-control" id="recordTitle"
                                                placeholder="Enter Record Title" name="hr_title">
                                        </div>
                                    </div>
                                    <div class="col-xl-12   col-sm-12">
                                        <div class="form-group  mb-3">
                                            <label for="Description">Description</label>
                                            <textarea id="Description" cols="30" rows="2"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-xl-8 col-lg-8 col-sm-12 mb-3">
                                        <label for="" class=""> Tags</label>
                                        <div class="pill-container he-50 border-1p-input">

                                            <input type="text"
                                                class="form-control updateHovewr pill-input w-auto h-auto" id="pill-input"
                                                name="" value="" onclick="activeInput()">
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-lg-4 col-sm-12 mb-3">
                                        <label class=""> Date of Entry</label>
                                        <input type="date" class="form-control" id="" name="Date-of-entry">
                                    </div>
                                    <div class="col-xl-12   col-sm-12">
                                        <div class="form-group  mb-3">
                                            <label for="hr_for">Description</label>
                                            <textarea name="" id="" cols="30" rows="4"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-end gap-3">
                        <!-- Removes the bottom border line and centers button -->
                        <button id="" type="button" class=" fs-6  px-4 py-2 he-50 bg-none text-main-color"
                            data-bs-dismiss="modal" aria-label="Close">
                            Cancel
                        </button>
                        <button type="" id="" class="default-btn fs-6 rounded px-4 py-2 he-50">
                            Upload Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const container = document.querySelector('.pill-container');
        const input = document.getElementById('pill-input');

        function createPill(text) {
            const pill = document.createElement('span');
            pill.className = 'pill';
            pill.innerHTML = `${text} <button class="p-0" onclick="this.parentElement.remove()">×</button>`;
            container.insertBefore(pill, input);
        }

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && input.value.trim() !== '') {
                e.preventDefault();
                createPill(input.value.trim());
                input.value = '';
            }
        });
        input.onblur = function() {
            container.classList.remove("border-1p-mainColor");

        };

        function activeInput() {
            // alert("success");
            container.classList.add("border-1p-mainColor");
        }

        function activeInput2() {
            // alert("success");
            container.classList.add("border-1p-mainColor");
        }
    </script>
@endsection
