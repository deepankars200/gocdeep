@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Idea Vault
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('user_dashboard') }}" class=" text-decoration-none">Dashboard</a>
                    <a class=" text-decoration-none" href="#">Idea Vault
                    </a>

                </div>
            </div>
        </div>
        <div
            class="Publish-your-article db-box-card-shadow d-flex justify-content-between align-items-center p-3 mb-3 mt-1 bg-light-blue">
            <div class="publish-article">
                <h3 class="">Upload Idea Vault</h3>
                <p class=" w-500">Lorem ipsum dolor sit amet consectetur adipisicing elit. Natus consectetur libero
                    dignissimos quis exercitationem.</p>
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


                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>

                            <td>21 Mar 2024</td>
                            <td>Lorem, ipsum dolor</td>
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#addRecord"><span
                                    class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                                <span
                                    class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>

                            </td>

                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#addRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>






                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"data-bs-toggle="modal"
                                        data-bs-target="#addRecord" title="Edit">
                                        <i class="fa fa-pencil"></i>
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
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#addRecord"><span
                                    class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                                <span
                                    class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>


                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#addRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>







                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        data-bs-toggle="modal" data-bs-target="#addRecord" title="Edit">
                                        <i class="fa fa-pencil"></i>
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
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#addRecord"><span
                                    class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                                <span
                                    class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>
                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#addRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>

                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        data-bs-toggle="modal" data-bs-target="#addRecord" title="Edit">
                                        <i class="fa fa-pencil"></i>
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
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#addRecord"><span
                                    class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                                <span
                                    class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>

                            <td class="">Lorem, ipsum...
                                <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#addRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>

                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"
                                        data-bs-toggle="modal" data-bs-target="#addRecord" title="Edit">
                                        <i class="fa fa-pencil"></i>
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
                            <td class="cursor-pointer"data-bs-toggle="modal" data-bs-target="#addRecord"><span
                                    class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center">Completed</span>
                                <span
                                    class="badge circle-rounded badge-xs p-1 badge-soft-success inline-flex align-items-center">+3</span>
                            </td>
                            <td class="">Lorem,
                                ipsum... <br><span class="text-primary cursor-pointer" data-bs-toggle="modal"
                                    data-bs-target="#addRecord">view more</span>
                            </td>
                            <td>21 Mar 2024</td>

                            <td>
                                <div class="d-flex align-items-center  gap-1 justify-content-evenly">

                                    <p class="text-btn2 cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600 checkinConfirmModal"data-bs-toggle="modal"
                                        data-bs-target="#addRecord" title="Edit">
                                        <i class="fa fa-pencil"></i>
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
                                <div class="col-xl-12   col-sm-12">
                                    <div class="form-group  mb-3">
                                        <label for="hr_for">References</label>
                                        <textarea name="" id="" cols="30" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="col-xl-12 gallery-image-container he-160  mb-3">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-wrap mb-2 organizational-logo">
                                                <div class="change-avatar img-upload d-flex">
                                                    <div class="upload-img">
                                                        <h5>Add Image(max 3)</h5>
                                                        <div class="imgs-load d-flex align-items-center">
                                                            <div class="change-photo cursor-pointer">
                                                                Upload New
                                                                <input type="file" id="imageUploadGalleryBusiness"
                                                                    class="upload" accept="image/*">
                                                            </div>
                                                            {{-- <a href="#" class="upload-remove"
                                                        style="display:none;">Remove</a> --}}
                                                        </div>
                                                        <p class="form-text ">Maximum 4 image can be upload</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="gallery-image-business position-relative GImage1">
                                                <button class="remove-btn delete-img-business" style="display: none;"><i
                                                        class="fa fa-trash"></i></button>
                                                <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                                    class="uploaded-img-business" alt="">

                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="gallery-image-business position-relative GImage2">
                                                <button class="remove-btn delete-img-business" style="display: none;"><i
                                                        class="fa fa-trash"></i></button>
                                                <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                                    class="uploaded-img-business" alt="">

                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="gallery-image-business position-relative GImage3">
                                                <button class="remove-btn delete-img-business" style="display: none;"><i
                                                        class="fa fa-trash"></i></button>
                                                <img src="{{ asset('assets-frontend/img/image-not-found.png') }}"
                                                    class="uploaded-img-business" alt="">

                                            </div>
                                        </div>

                                    </div>

                                </div>
                                <div class="col-md-12 mb-3">
                                    <h5 class="fs-14 mb-2">Add Files </h5>
                                    {{-- <p class="text-muted">Include a Article image.(recommended size 865*865 px)</p> --}}
                                    <input type="file" class="filepond filepond-input-multiple" name="blog_image"
                                        id="blog_image" data-allow-reorder="true" data-max-file-size="4MB"
                                        data-max-files="1">
                                    <input type="file" class="image-upload" name="image_upload" id="image_field"
                                        hidden>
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
@endsection
@section('script')
    <script src="{{ asset('assets/libs/quill/quill.min.js') }}"></script>
    <!-- filepond js -->
    <script src="{{ asset('assets/libs/filepond-plugin-file-encode/filepond-plugin-file-encode.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-size/filepond-plugin-file-validate-size.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-file-validate-type/filepond-plugin-file-validate-type.js') }}">
    </script>
    <script
        src="{{ asset('assets/libs/filepond-plugin-image-exif-orientation/filepond-plugin-image-exif-orientation.min.js') }}">
    </script>
    <script src="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.js') }}"></script>
    <script src="{{ asset('assets/libs/filepond/filepond.min.js') }}"></script>
    <script>
        const maxImages = 4;
        const defaultImage = "{{ asset('assets-frontend/img/image-not-found.png') }}";

        const imageInput = document.getElementById('imageUploadGalleryBusiness');
        var formText = $('.form-text');
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(event) {
                const galleryItems = document.querySelectorAll('.gallery-image-business');
                let updated = false;

                for (const container of galleryItems) {
                    const img = container.querySelector('img.uploaded-img-business');
                    const btn = container.querySelector('.delete-img-business');

                    if (img.src.includes('image-not-found')) {
                        img.src = event.target.result;
                        btn.style.display = 'block';

                        // Dynamically bind remove event
                        btn.onclick = function() {
                            img.src = defaultImage;
                            btn.style.display = 'none';
                            container.querySelector('input[type="text"]').value = '';
                        };

                        updated = true;
                        break; // Exit loop after one replacement
                    }
                }

                if (!updated) {
                    // alert('Maximum 4 images can be uploaded.');
                    formText.innerHTML = 'Maximum 4 image can be upload';
                    formText.css('color', 'red');

                }

                // Reset the input so the same file can be uploaded again if needed
                imageInput.value = '';
            };

            reader.readAsDataURL(file);
        });
    </script>
    <script>
        FilePond.registerPlugin(

            FilePondPluginFileEncode,

            FilePondPluginFileValidateSize,

            FilePondPluginFileValidateType,

            FilePondPluginImageExifOrientation,

            FilePondPluginImagePreview
        );
        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['pdf/*'],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
            onaddfile: (error, file) => {
                $('#checkfile').val("Yes");
            },
            onremovefile: (error, file) => {
                $('#checkfile').val("No");
            }
        });
    </script>
@endsection
