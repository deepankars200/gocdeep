@extends('master-layout')
@section('page-content')
    <!-- Plugins css -->
    <link rel="stylesheet" href="{{ asset('assets/libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/filepond/filepond.min.css') }}" type="text/css" />
    <link rel="stylesheet"
        href="{{ asset('assets/libs/filepond-plugin-image-preview/filepond-plugin-image-preview.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <!-- slik theme  -->
    <link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        @import url(https://fonts.googleapis.com/icon?family=Material+Icons);

        /* @import url("https://fonts.googleapis.com/css?family=Raleway"); */
        .wrapper {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .box {
            display: block;
            min-width: 200px;
            height: 240px;
            margin: 10px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 1px 1px 1px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow: hidden;
            /* margin: 10px; */
        }

        .upload-options {
            position: relative;
            height: 40px;
            background-color: #299cdb;
            cursor: pointer;
            overflow: hidden;
            /* text-align: center; */
            transition: background-color ease-in-out 150ms;
        }

        .upload-options input {
            width: 0.1px;
            height: 0.1px;
            opacity: 0;
            overflow: hidden;
            position: absolute;
            z-index: -1;
        }

        .upload-options label span:hover i.material-icons {
            color: lightgray;
        }

        .js--image-preview {
            height: 200px;
            width: 100%;
            position: relative;
            overflow: hidden;
            background-image: url("");
            background-color: white;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .js--image-preview::after {
            content: "photo_size_select_actual";
            font-family: "Material Icons";
            position: relative;
            font-size: 4.5em;
            color: #e6e6e6;
            top: calc(50% - 3rem);
            left: calc(50% - 2.25rem);
            z-index: 0;
        }

        .js--image-preview.js--no-default::after {
            display: none;
        }

        .js--image-preview:nth-child(2) {
            background-image: url("http://bastianandre.at/giphy.gif");
        }

        i.material-icons {
            transition: color 100ms ease-in-out;
            font-size: 2.25em;
            line-height: 55px;
            color: white;
            display: block;
        }

        .drop {
            display: block;
            position: absolute;
            background: rgba(95, 158, 160, 0.2);
            border-radius: 100%;
            transform: scale(0);
        }

        .animate {
            -webkit-animation: ripple 0.4s linear;
            animation: ripple 0.4s linear;
        }

        @-webkit-keyframes ripple {
            100% {
                opacity: 0;
                transform: scale(2.5);
            }
        }

        @keyframes ripple {
            100% {
                opacity: 0;
                transform: scale(2.5);
            }
        }
    </style>
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit List</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Article</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Manage Lists</a></li>
                                <li class="breadcrumb-item active">Edit List</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            <form action="#" method="POST" id="updateBlogForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="edit_list_id" value="{{ Crypt::encryptString($list->list_id) }}">
                <input type="hidden" class="form-control d-none" name="today_date" id="today_date"
                    value="{{ now_date_and_time() }}">
                <input type="hidden" class="form-control text-capitalize" value="{{ isset($source) ? $source : null }}"
                    name="source_name" placeholder="Source name">
                @php

                    // dd($list);
                @endphp
                <div class="row">
                    <div class="col-lg-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">List Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control text-capitalize" id="current_list_name"
                                        value="{{ $list->list_title }}" name="list_name" placeholder="Enter list title" maxlength="39">
                                </div>
                                <div class="mb-3">
                                    <label for="basic-url" class="form-label">List Slug <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="slug"></span>
                                        <input type="text" class="form-control text-lowercase" id="list_slug"
                                            name="list_slug" value="{{ $list->list_slug }}"
                                            aria-describedby="basic-addon3">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- image start --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">List Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5 class="fs-14">Lists Image <span class="text-danger">*</span></h5>
                                            <p class="text-muted mb-0">Include a list image.</p>
                                        </div>
                                        <div>
                                            <input type="file" name="file[]" accept="image/*" id="attachment"
                                                style="visibility: hidden; position: absolute;" multiple />
                                            <button type="button" class="btn btn-info w-lg"
                                                id="show_browse_div">Upload</button>
                                        </div>
                                    </div>
                                    <div class="row mt-1" id="browse_div">
                                        <div class="col-md-6 text-center fw-semibold">(Main)</div>
                                        <div class="col-md-6 text-center fw-semibold">(2)</div>
                                        {{-- <div class="col-md-3"></div>
                                        <div class="col-md-3"></div> --}}
                                        <div class="col-md-6 target box-parent" data-index="0">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>

                                                <div class="upload-options d-flex justify-content-between" id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*"
                                                            value="{{ asset('assets/list_image') }}. '/' .$images[0]['gallery_image']}}"
                                                            onchange="addImage(event,0)" />
                                                    </label>

                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,0)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_0"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_0"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_0" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_0" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_0">
                                        </div>
                                        <div class="col-md-6 target box-parent" data-index="1">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,1)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,1)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_1"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_1"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_1" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_1" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_1">
                                        </div>
                                        <div class="col-md-6 text-center fw-semibold">(3)</div>
                                        <div class="col-md-6 text-center fw-semibold">(4)</div>
                                        <div class="col-md-6 target box-parent" data-index="2">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,2)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,2)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_2"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_2"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_2" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_2" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_2">
                                        </div>
                                        <div class="col-md-6 target box-parent" data-index="3">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,3)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,3)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_3"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_3"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_3" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_3" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_3">
                                        </div>
                                        <div class="col-md-6 text-center fw-semibold">(5)</div>
                                        <div class="col-md-6 text-center fw-semibold">(6)</div>
                                        <div class="col-md-6 target box-parent" data-index="4">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,4)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,4)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_4"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_4"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_4" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_4" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_4">
                                        </div>
                                        <div class="col-md-6 target box-parent" data-index="5">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,5)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,5)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_5"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_5"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_5" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_5" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_5">
                                        </div>
                                        <div class="col-md-6 text-center fw-semibold">(7)</div>
                                        <div class="col-md-6 text-center fw-semibold">(8)</div>
                                        <div class="col-md-6 target box-parent" data-index="6">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,6)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,6)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_6"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_6"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_6" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_6" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_6">
                                        </div>
                                        <div class="col-md-6 target box-parent" data-index="7">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,7)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,7)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_7"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_7"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_7" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_7" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_7">
                                        </div>
                                        <div class="col-md-6 text-center fw-semibold">(9)</div>
                                        <div class="col-md-6 text-center fw-semibold">(10)</div>
                                        <div class="col-md-6 target box-parent" data-index="8">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,8)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,8)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_8"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_8"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_8" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_8" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_8">
                                        </div>
                                        <div class="col-md-6 target box-parent" data-index="9">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,9)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,9)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_9"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_9"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_9" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_9" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_9">
                                        </div>
                                        <div class="col-md-6 text-center fw-semibold">(11)</div>
                                        <div class="col-md-6 text-center fw-semibold">(12)</div>
                                        <div class="col-md-6 target box-parent" data-index="10">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,10)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,10)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_10"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_10"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_10" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_10" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_10">
                                        </div>
                                        <div class="col-md-6 target box-parent" data-index="11">
                                            <div class="box" data-should-remove="false">
                                                <div class="js--image-preview"></div>
                                                <div class="upload-options d-flex justify-content-between"
                                                    id="uploadImage">
                                                    <label class="d-none">
                                                        <input type="file" class="image-upload" name="product_image[]"
                                                            accept="image/*" onchange="addImage(event,11)" />
                                                    </label>
                                                    <button type="button" class="btn btn-info move prev"><i
                                                            class=" ri-arrow-left-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info"
                                                        onclick="triggerInput(event,11)"><i
                                                            class=" ri-add-line align-middle fs-15"></i></button>
                                                    <button type="button" class="btn btn-info move next"><i
                                                            class=" ri-arrow-right-line align-middle fs-15"></i></button>
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" id="image_alt_name_11"
                                                name="alt_name[]" placeholder="Enter Alternative name" disabled>
                                            <input type="text" class="form-control mt-1" id="image_source_11"
                                                name="img_source[]" placeholder="Enter Source" disabled>
                                            {{-- <textarea class="form-control mt-1" id="image_description_11" name="image_description[]"
                                                placeholder="Enter image description" rows="3" cols="4" disabled></textarea> --}}
                                            <div class="snow-editor mt-1"id="image_description_11" style="height:150px;">
                                            </div>
                                            <input type="hidden" class="hidddenInput" name="image_description[]"
                                                id="current_img_desc_11">
                                        </div>
                                    </div>
                                    {{-- <input type="file" class="filepond filepond-input-multiple" name="product_image[]"
                                    id="product_image" data-allow-reorder="true" data-max-file-size="3MB" multiple
                                    data-max-files="10"> --}}
                                </div>
                            </div>
                        </div>
                        {{-- image end --}}
                        {{-- <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">List Additional Information</h5>
                            </div>
                            <div class="card-body">
                                <div id="prod_add_info_dyn">
                                    @php
                                        $get_list_addinfo = get_list_addinfo($list->list_id);
                                        // dd($get_list_addinfo);
                                    @endphp
                                    @php
                                        $b_count = 0;
                                    @endphp
                                    @foreach ($get_list_addinfo as $list_addinfo)
                                        @if ($b_count == 0)
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div>
                                                        <label class="form-label" for="meta-description-input">Alternative
                                                            Name
                                                        </label>
                                                        <div>
                                                            <input type="text" class="form-control text-capitalize"
                                                                value="{{ $list_addinfo->gallery_alt_name }}"
                                                                name="alt_name[]" placeholder="Alternative Name">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div>
                                                        <label class="form-label" for="meta-description-input">Image
                                                            Source
                                                        </label>
                                                        <div>
                                                            <input type="text" class="form-control text-capitalize"
                                                                value="{{ $list_addinfo->gallery_source }}"
                                                                name="img_source[]" placeholder="Image Source">
                                                        </div>


                                                    </div>

                                                </div>
                                            </div>
                                        @else
                                            <div class="row mt-2 closestsinglesadd_info">
                                                <div class="col-md-4">
                                                    <div>
                                                        <div id="bullet_point">
                                                            <input type="text" class="form-control text-capitalize"
                                                                value="{{ $list_addinfo->gallery_alt_name }}"
                                                                name="alt_name[]" placeholder="Alternative Name">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-7 pe-0">
                                                    <div class="">
                                                        <div id="bullet_point">
                                                            <input type="text" class="form-control text-capitalize"
                                                                value="{{ $list_addinfo->gallery_source }}"
                                                                name="img_source[]" placeholder="Image Source">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-1 d-flex justify-content-end">
                                                    <button type="button" class="btn btn-soft-danger"
                                                        onclick="delete_add_info(event)">
                                                        -</button>
                                                </div>
                                            </div>
                                        @endif
                                        @php
                                            $b_count++;
                                        @endphp
                                    @endforeach
                                </div>
                                <span class="float-end text-info fs-10 mt-1 c-pointer"
                                    onclick="addMoreProdAdditionalInformation(event)">Add More</span>
                            </div>
                            <!-- end card body -->
                        </div> --}}
                        {{-- date time start --}}
                        <div class="card" hidden>
                            <div class="card-header">
                                <h5 class="card-title mb-0">Publish</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div>
                                            <label for="datepicker-publish-input" class="form-label">Publish Date &
                                                Time <span class="text-danger">*</span></label>
                                            <input type="text" id="list_publish_date" name="list_publish_date"
                                                class="form-control" placeholder="Enter publish date"
                                                value="{{ human_formated_date(today_date()) }} {{ today_time_short() }}"
                                                data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                                            <input type="text" class="form-control d-none" id="parent_date_picker"
                                                value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- date time end --}}
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Meta Data</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-title-input">Page
                                                title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control text-capitalize"
                                                placeholder="Enter meta title" value="{{ $list->list_page_title }}"
                                                id="page_title" name="page_title">
                                        </div>
                                    </div>
                                    <!-- end col -->

                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="meta-keywords-input">Meta
                                                Keywords <span class="text-danger">*</span></label>
                                            {{-- <input class="form-control" name="meta_keywords" id="meta_keywords"
                                                data-choices data-choices-multiple-remove="true" placeholder="Enter tags"
                                                type="text" value="{{ $list->list_meta_keywords }}" /> --}}
                                                <select class="form-control js-example-basic-multiple1" name="meta_keywords[]"
                                                id="meta_keywords" multiple placeholder="Enter tags" type="text">
                                                @if ($list->list_meta_keywords)
                                                    @foreach (explode(',', $list->list_meta_keywords) as $keyword)
                                                        <option value="{{ $keyword }}" selected>{{ $keyword }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <!-- end col -->
                                </div>
                                <div>
                                    <label class="form-label" for="meta-description-input">Meta
                                        Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="meta_description" name="meta_description" required
                                        placeholder="Enter meta description" rows="3">{{ $list->list_meta_description }}</textarea>
                                </div>
                            </div>
                            <!-- end card body -->
                            <div class="card text-center">
                                <div class="mt-4 mb-4">
                                    {{-- <button type="reset"
                                        class="btn btn-outline-danger waves-effect waves-light me-2">Cancel</button> --}}
                                    <a class="btn btn-outline-danger waves-effect waves-light"
                                        href="{{ route('manage_list') }}">Cancel</a>
                                    <button type="submit" class="btn btn-info w-lg" id="update_drf_list">Save as
                                        Draft</button>
                                    {{-- <button type="submit" class="btn btn-info w-lg" id="">Publish
                                        Blog</button> --}}
                                    <button type="button" class="btn btn-info w-lg me-3"
                                        onclick="openFullPreview(event)" id="preview_blogs">Preview & Proceed
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <p class="text-muted mt-3 mb-3">
                            Please read the instructions carefully.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Category Definition:</b><br>
                            Begin by clearly defining the proposed category. Specify the types of products that should fall
                            under this category, ensuring clarity and consistency. This step is crucial for maintaining a
                            well-organized and user-friendly platform.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Product Categorization:</b><br>
                            Please review your current product listings and identify those that belong to the newly proposed
                            category. Ensure that each product is appropriately tagged and categorized. If any new products
                            are being added to accommodate the category, provide detailed information, including product
                            names, descriptions, prices, and images.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Attributes and Filters:</b><br>
                            Consider the specific attributes and filters that will enhance the search and browsing
                            experience for customers within the new category. This could include size, color, brand, or any
                            other relevant specifications. Providing this information ensures that customers can easily find
                            and compare products within the category.
                        </p>
                        <p class="text-muted mb-2">
                            <b>Testing and Feedback:</b><br>
                            Before the category goes live, we encourage you to thoroughly test the functionality and
                            appearance of your products within the new category. Additionally, feel free to provide any
                            feedback or suggestions based on your experience. Your insights are valuable in ensuring a
                            smooth and successful integration.
                        </p>

                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- prv modal start --}}
    <div class="modal fade" id="previewProductModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header justify-content-end">
                    <button type="button" class="btn w-sm btn-info mx-2" id="downloadPreview">Download</button>
                    {{-- <i class="fa-light fa-download btn btn-light" id="downloadPreview"></i> --}}
                    <button type="button" class="btn w-sm btn-info mx-2" onclick="schDateTime(event)">Update
                        Scheduled</button>
                    <button type="button" class="btn w-sm btn-info mx-2" id="update_pub_list">Update Publish</button>
                    <i class="ri-pencil-fill align-bottom btn btn-light" id="firstModelcancel(event)"
                        data-bs-dismiss="modal"></i>
                </div>
                <div class="modal-body" id="previewProduct">
                </div>
            </div>
        </div>
    </div>
    {{-- prv modal end --}}
    {{-- sch date modal start --}}
    <div class="modal fade" id="SchDateModal" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                {{-- <div class="justify-content-center">Add Date & Time </div> --}}
                <div class="modal-header justify-content-end">
                    <i class="ri-pencil-fill align-bottom btn btn-light" onclick="sndModal(event)"></i>
                </div>
                <div class="modal-body">
                    <label class="form-label px-2">Add Date & Time </label>
                    <input type="text" id="list_publish_date" name="list_publish_date" class="form-control"
                        placeholder="Enter publish date"
                        value="@php echo ($list->list_publish_dt ? $list->list_publish_dt : human_formated_date(today_date()) . ' ' . today_time_short()); @endphp"
                        data-provider="flatpickr" data-date-format="d M Y" data-enable-time>
                    <input type="text" class="form-control d-none" id="parent_date_picker"
                        value="{{ now_date_and_time() }}" style="cursor:not-allowed" disabled>
                </div>
                <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                    <button type="button" class="btn w-sm btn-info" onclick="sndModal(event)"
                        data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn w-sm btn-info" id="update_sch_list">Update Scheduled</button>
                </div>
            </div>
        </div>
    </div>
    {{-- sch date modal end --}}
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
        $('.js-example-basic-multiple1').select2({
            tags: true
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#slug').text(window.location.origin + "/lists/");
        });
    </script>
    <script>
        $(document).on('keyup', '#current_list_name', function(e) {
            const makeEachLetterOfWordCapitalize = (text) => {
                return text.split(" ").map(part => {
                    if (part.length > 0)
                        return part[0].toUpperCase() + part.substr(1, part.length).toLowerCase();
                }).join(" ");
            }
            const makeSlug = (text) => {
                return text.split(" ").join("-").toLowerCase();
            }

            $('#current_list_name').val(makeEachLetterOfWordCapitalize($(this).val()));
            console.log("updating");
            $('#list_slug').val(makeSlug($(this).val()));
            // let slug = makeSlug($(this).val());
            // slug += '-' + Math.random().toString(36).substring(7);
            // $('#blog_slug').val(slug);
        });
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Quill editors
            const editors = [];
            document.querySelectorAll('.snow-editor').forEach((editorDiv, index) => {
                const quill = new Quill(editorDiv, {
                    modules: {
                        toolbar: [
                            ['bold', 'italic', 'underline'],
                            ['link']
                        ]
                    },
                    theme: 'snow',
                    placeholder: 'Enter image description'
                });

                // Store the Quill instance
                disableEditor(quill);
                editors[index] = quill;
                quill.on('text-change', function(delta, source) {
                    let justText = quill.getText();
                    if (justText.length > 760) {
                        quill.deleteText(759, justText.length);
                    }
                    document.getElementById(`current_img_desc_${index}`).value = quill.root.innerHTML;
                });
            });

            // Initialize the image upload boxes
            document.querySelectorAll('.col-md-6.target').forEach(initImageUpload);
        });

        function disableEditor(editor) {
            editor.root.setAttribute('contenteditable', false);
        }

        function enableEditor(editor) {
            editor.root.setAttribute('contenteditable', true);
        }
    </script>
    <script>
        FilePond.registerPlugin(FilePondPluginFileValidateSize,
            FilePondPluginImageExifOrientation, FilePondPluginImagePreview);
        FilePond.create(document.querySelector('.filepond'), {
            acceptedFileTypes: ['application/pdf', 'application/msword', 'application/rtf',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            ],
            fileValidateTypeDetectType: (source, type) =>
                new Promise((resolve, reject) => {
                    // Do custom type detection here and return with promise

                    resolve(type);
                }),
            allowFileEncode: true,
            storeAsFile: true,
        });
    </script>

    <script>
        function initImageUpload(box) {
            console.log("Initial add");
            let uploadField = box.querySelector('.image-upload');

            // uploadField.addEventListener('change', getFile);
            uploadField.addEventListener('change', function(e) {
                getFile(e, box);
            });

            function getFile(e, box) {
                console.log('new image added indv');
                let file = e.currentTarget.files[0];
                let parentClass = box.closest('.box-parent');
                let value = parentClass.dataset.index;
                console.log(value);
                checkType(file, box, value);
                // checkType(file);
            }

            function previewImage(file, box, value) {
                let thumb = box.querySelector('.js--image-preview'),
                    reader = new FileReader();

                reader.onload = function() {
                    thumb.style.backgroundImage = 'url(' + reader.result + ')';
                }
                reader.readAsDataURL(file);
                thumb.className += ' js--no-default';
                let dd = thumb.nextElementSibling;
                let index = value;
                dd.getElementsByTagName('button')[1].removeAttribute("onclick");
                dd.getElementsByTagName('button')[1].setAttribute("onclick", `removeImage(event, ${index})`);
                dd.getElementsByTagName('button')[1].innerHTML = "-";
                // document.getElementById(`image_description_${index}`).disabled = false;
                let quill = Quill.find(document.getElementById(`image_description_${index}`));
                quill.enable(true);
                document.getElementById(`image_alt_name_${index}`).disabled = false;
                document.getElementById(`image_source_${index}`).disabled = false;
            }

            function checkType(file, box, value) {
                let imageType = /image.*/;
                if (!file.type.match(imageType)) {
                    throw 'Datei ist kein Bild';
                } else if (!file) {
                    throw 'Kein Bild gewählt';
                } else {
                    previewImage(file, box, value);
                }
            }

        }

        function triggerInput(e) {
            console.log('working');
            $(e.target).parents('.upload-options').find('input').trigger('click')
        }
        // initialize box-scope
        var boxes = document.querySelectorAll('.box');

        for (let i = 0; i < boxes.length; i++) {
            let box = boxes[i];
            initDropEffect(box);
            initImageUpload(box);
        }



        /// drop-effect
        function initDropEffect(box) {
            let area, drop, areaWidth, areaHeight, maxDistance, dropWidth, dropHeight, x, y;

            // get clickable area for drop effect
            area = box.querySelector('.js--image-preview');
            area.addEventListener('click', fireRipple);

            function fireRipple(e) {
                area = e.currentTarget
                // create drop
                if (!drop) {
                    drop = document.createElement('span');
                    drop.className = 'drop';
                    this.appendChild(drop);
                }
                // reset animate class
                drop.className = 'drop';

                // calculate dimensions of area (longest side)
                areaWidth = getComputedStyle(this, null).getPropertyValue("width");
                areaHeight = getComputedStyle(this, null).getPropertyValue("height");
                maxDistance = Math.max(parseInt(areaWidth, 10), parseInt(areaHeight, 10));

                // set drop dimensions to fill area
                drop.style.width = maxDistance + 'px';
                drop.style.height = maxDistance + 'px';

                // calculate dimensions of drop
                dropWidth = getComputedStyle(this, null).getPropertyValue("width");
                dropHeight = getComputedStyle(this, null).getPropertyValue("height");

                // calculate relative coordinates of click
                // logic: click coordinates relative to page - parent's position relative to page - half of self height/width to make it controllable from the center
                x = e.pageX - this.offsetLeft - (parseInt(dropWidth, 10) / 2);
                y = e.pageY - this.offsetTop - (parseInt(dropHeight, 10) / 2) - 30;

                // position drop and animate
                drop.style.top = y + 'px';
                drop.style.left = x + 'px';
                drop.className += ' animate';
                e.stopPropagation();

            }
        }
        $(document).ready(function() {
            $(document).on('click', '.next', function() {
                let currentTarget = $(this);
                let moveItem = currentTarget.parents('.target');
                let moveTo = moveItem.next('.target');
                moveItem.insertAfter(moveTo)
                updateCheck();
            });
            $(document).on('click', '.prev', function() {
                let currentTarget = $(this);
                let moveItem = currentTarget.parents('.target');
                let moveTo = moveItem.prev('.target');
                moveItem.insertBefore(moveTo)
                updateCheck();
            });

            updateCheck();

            function updateCheck() {
                $('.target').each(function(index, elem) {
                    $('.target').find('.prev').attr('disabled', false);
                    $('.target').find('.next').attr('disabled', false);
                });
                $('.target').each(function(index, elem) {
                    $('.target').eq(0).find('.prev').attr('disabled', true);
                    $('.target').last().find('.next').attr('disabled', true);
                });
            }

        });
        $('#show_browse_div').click(function(e) {
            e.preventDefault();
            $('#attachment').trigger('click');
        });

        function removeImage(e, index1) {
            console.log(index1);
            var ImgDiv = $(e.target).parents('.box').find('.js--image-preview');
            const textarea = document.getElementById(`image_description_${index1}`);
            const alt_name = document.getElementById(`image_alt_name_${index1}`);
            const img_source = document.getElementById(`image_source_${index1}`);
            ImgDiv.removeAttr('style');
            $(e.target).attr('onclick', "triggerInput(event)");
            $(e.target).text("+");
            let index = $(e.target).data('index');
            console.log(index);
            $('#previewProductModal #Images-nav').find('div[data-index="' + index + '"]').remove();
            $(e.target).parents('.box').find('.image-upload').val(null);
            let quill = Quill.find(document.getElementById(`image_description_${index1}`));
            quill.enable(false);
            quill.root.innerHTML = '';
            document.getElementById(`current_img_desc_${index1}`).value = '';
            // textarea.value = '';
            // textarea.disabled = true;
            // console.log(textarea.value);
            alt_name.value = '';
            alt_name.disabled = true;
            img_source.value = '';
            img_source.disabled = true;
        }
        $("#attachment").on('change', function(e) {
            let inputfiles = $('#browse_div').find('.image-upload');
            let i = 0;
            if (this.files.length > 12) {
                Snackbar.show({
                    text: 'Up to 12 images can be uploaded at most.',
                    pos: 'bottom-center'
                });
                $('#attachment').val(null);
            } else {
                let files = this.files;
                for (let i = 0; i < files.length; i++) {
                    let f = files[i];
                    let dt = new DataTransfer();
                    dt.items.add(new File([f.slice(0, f.size, f.type)], f.name));
                    inputfiles[i].files = dt.files;
                }
                let thumb = document.querySelectorAll('.js--image-preview');

                $('#browse_div').find('.image-upload').each(function(index, element) {
                    let file = $(this).get(0).files[0];
                    const textarea = document.getElementById(`image_description_${index}`);
                    const alt_name = document.getElementById(`image_alt_name_${index}`);
                    const img_source = document.getElementById(`image_source_${index}`);
                    if (file) {
                        let reader = new FileReader();
                        reader.onload = function() {
                            thumb[index].style.backgroundImage = 'url(' + reader.result + ')';

                        }
                        reader.readAsDataURL(file);
                        thumb[index].className += ' js--no-default';
                        let dd = thumb[index].nextElementSibling;
                        dd.getElementsByTagName('button')[1].setAttribute("data-index", index);
                        dd.getElementsByTagName('button')[1].removeAttribute("onclick");
                        dd.getElementsByTagName('button')[1].setAttribute("onclick",
                            `removeImage(event, ${index})`);
                        dd.getElementsByTagName('button')[1].innerHTML = "-";
                        textarea.disabled = false;
                        alt_name.disabled = false;
                        img_source.disabled = false;
                    }
                });
                $('#browse_div').removeClass('d-none');
                $('#show_browse_div').attr('disabled', true)
            }

        });
    </script>
    <script>
        let inputfiles = $('#browse_div').find('.image-upload');
        let uploadButton = $('#show_browse_div');
        $.ajax({
            type: "get",
            url: window.location.origin + "/admin/get-list-gallery/" + '{{ $list->list_id }}',
            success: function(response) {
                if (response.gallery.length === 0) {
                    $('#browse_div').addClass('d-none');
                } else {
                    uploadButton.prop('disabled', true);
                    $.each(response.gallery, function(indexInArray, image) {
                        console.log(image);
                        createFile(window.location.origin + "/assets/list_image/" + image.gallery_image,
                            'Image/*', indexInArray, image.gallery_img_desc, image.gallery_alt_name,
                            image.gallery_source)
                    });
                }

            }
        });
        let thumb = document.querySelectorAll('.js--image-preview');
        async function createFile(url, type, index, desc, altname, src) {
            if (typeof window === 'undefined') return // make sure we are in the browser
            const response = await fetch(url)
            const data = await response.blob()
            const metadata = {
                type: type || 'video/quicktime'
            }
            let dt = new DataTransfer();
            dt.items.add(new File([data], url, metadata));
            inputfiles[index].files = dt.files;
            let reader = new FileReader();
            reader.onload = function() {
                thumb[index].style.backgroundImage = 'url(' + reader.result + ')';
            }
            reader.readAsDataURL(inputfiles[index].files[0]);
            thumb[index].className += ' js--no-default';
            let dd = thumb[index].nextElementSibling;
            dd.getElementsByTagName('button')[1].setAttribute("data-index", index);
            dd.getElementsByTagName('button')[1].removeAttribute("onclick");
            dd.getElementsByTagName('button')[1].setAttribute("onclick", `removeImage(event, ${index})`);
            dd.getElementsByTagName('button')[1].innerHTML = "-";
            // document.getElementById(`image_description_${index}`).disabled = false;
            // document.getElementById(`image_description_${index}`).value = desc;
            let quill = Quill.find(document.getElementById(`image_description_${index}`));
            quill.enable(true);
            quill.root.innerHTML = desc;
            document.getElementById(`current_img_desc_${index}`).value = desc;
            document.getElementById(`image_alt_name_${index}`).disabled = false;
            document.getElementById(`image_alt_name_${index}`).value = altname;
            document.getElementById(`image_source_${index}`).disabled = false;
            document.getElementById(`image_source_${index}`).value = src;
            console.log(inputfiles[index].files[0]);
            console.log('createFile asyn function');
        }
    </script>
    {{-- <script>
        function addMoreProdAdditionalInformation(e) {
            let add_more_additional_info = ` <div class="row mt-2 closestsinglesadd_info">
                                            <div class="col-md-4">
                                                <div>
                                                    <div id="bullet_point">
                                                        <input type="text" class="form-control text-capitalize" value=""
                                                            name="alt_name[]" placeholder="Alternative Name">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-7 pe-0">
                                                <div class="">
                                                    <div id="bullet_point">
                                                        <input type="text" class="form-control text-capitalize" value=""
                                                            name="img_source[]" placeholder="Image Source">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-1 d-flex justify-content-end">
                                                <button type="button" class="btn btn-soft-danger" onclick="delete_add_info(event)">
                                                -</button>
                                            </div>
                                        </div>`;
            $('#prod_add_info_dyn').append(add_more_additional_info);
        }

        function delete_add_info(e) {
            $(e.target).closest('.closestsinglesadd_info').remove();
        }
    </script> --}}
    <script>
        function schDateTime(e) {
            var myModalEl = document.getElementById('previewProductModal')
            var modal = bootstrap.Modal.getInstance(myModalEl)
            modal.hide();
            var dtPreview = new bootstrap.Modal(document.getElementById('SchDateModal'), {
                keyboard: false
            });
            dtPreview.show();
        }

        function sndModal(e) {
            e.preventDefault();
            var dtModal = document.getElementById('SchDateModal');
            var dtPreview = new bootstrap.Modal(dtModal, {
                keyboard: false
            });
            $(dtModal).removeClass('show').removeAttr('style');
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            $(previewProductModal).addClass('show');
            // previewProductModal.toggle();
        }
        $('#SchDateModal').on('hidden.bs.modal', function(e) {
            e.preventDefault();
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            previewProduct.show();
        });

        function openFullPreview(e) {
            var previewProduct = new bootstrap.Modal(document.getElementById('previewProductModal'), {
                keyboard: false,

            });
            previewProduct.show();
        }

        function firstModelcancel(e) {
            e.preventDefault();
            var previewProductModal = document.getElementById('previewProductModal');
            var previewProduct = new bootstrap.Modal(previewProductModal, {
                keyboard: false
            });
            // previewProduct.toggle();
            if ($(previewProductModal).hasClass('show')) {
                $(previewProductModal).removeClass('show');
            }
            // previewProduct.dispose();
            // $('.modal-backdrop-show').css('opacity', '0');
        }

        function check_gallery() {
            let input = $('#browse_div #uploadImage').find('input');
            let submit_count = 0;
            input.each(function(index, element) {
                if (element.files.length != 0) {
                    submit_count++;
                }
            });
            console.log(submit_count);
            if (submit_count == 0) {
                return true
            } else {
                return false
            }
        }

        function check_desc() {
            let input = $('#browse_div #uploadImage').find('input');
            let submit_count = 0;
            input.each(function(index, element) {
                if (element.files.length != 0) {
                    submit_count++;
                }
            });
            console.log(submit_count);
            let desc = $('#browse_div .hidddenInput');
            let desc_count = 0;
            console.log(desc);
            desc.each(function(index, element) {
                console.log(element);
                var strippedValue = element.value.replace(/<\/?[^>]+(>|$)/g, "");
                console.log(strippedValue);
                if (strippedValue != "" && strippedValue != undefined && strippedValue != null) {
                    desc_count++;
                }
            })
            console.log("desc_count value is : ");
            console.log(desc_count);
            if (submit_count === desc_count) {
                return false;
            } else {
                return true;
            }
        }
    </script>

    {{-- Draft List start --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_drf_list', function(e) {
            e.preventDefault();
            if ($('#current_list_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter List Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_list_name').focus();
            } else if ($('#list_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter List Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#list_slug').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#updateBlogForm')[0]);
                formData.append('list_status', 'Draft');
                document.querySelectorAll('.image-upload').forEach((item, i) => {
                    console.log(i);
                    console.log(item.files[0])
                    if (item.files[0] != undefined)
                        console.log(item.files[0]);
                    formData.append('list_image1[]', item.files[0]);
                });
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_list_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-list?success=modified"
                        }
                    }
                });
            }
        });
    </script>
    {{-- Draft List end --}}
    {{-- published List start --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_pub_list', function(e) {
            e.preventDefault();
            if ($('#current_list_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter List Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_list_name').focus();
            } else if ($('#list_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter List Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#list_slug').focus();
            } else if (check_gallery()) {
                Snackbar.show({
                    text: 'Please Upload Atleast One List Image To Continue',
                    pos: 'bottom-center'
                });
            } else if (check_desc()) {
                Snackbar.show({
                    text: 'Please Add List Image Description To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#page_title').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Page Title To Continue',
                    pos: 'bottom-center'
                });
                $('#page_title').focus();
            } else if ($('#meta_keywords').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Keyword To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_keywords').focus();
            } else if ($('#meta_description').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Description To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#updateBlogForm')[0]);
                formData.append('list_status', 'Published');
                document.querySelectorAll('.image-upload').forEach((item, i) => {
                    console.log(i);
                    console.log(item.files[0])
                    if (item.files[0] != undefined)
                        console.log(item.files[0]);
                    formData.append('list_image1[]', item.files[0]);
                });
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_list_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-list?success=modified"
                        }
                    }
                });
            }
        });
    </script>
    {{-- published List end --}}
    {{-- Scheduled List start --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on('click', '#update_sch_list', function(e) {
            e.preventDefault();
            var listPublishDate = $('#SchDateModal #list_publish_date').val();
            $('#list_publish_date').val(listPublishDate);
            if ($('#current_list_name').val() == "") {
                Snackbar.show({
                    text: 'Please Enter List Name To Continue',
                    pos: 'bottom-center'
                });
                $('#current_list_name').focus();
            } else if ($('#list_slug').val() == "") {
                Snackbar.show({
                    text: 'Please Enter List Slug To Continue',
                    pos: 'bottom-center'
                });
                $('#list_slug').focus();
            } else if (check_gallery()) {
                Snackbar.show({
                    text: 'Please Upload Atleast One List Image To Continue',
                    pos: 'bottom-center'
                });
            } else if (check_desc()) {
                Snackbar.show({
                    text: 'Please Add List Image Description To Continue',
                    pos: 'bottom-center'
                });
            } else if ($('#page_title').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Page Title To Continue',
                    pos: 'bottom-center'
                });
                $('#page_title').focus();
            } else if ($('#meta_keywords').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Keyword To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_keywords').focus();
            } else if ($('#meta_description').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Meta Description To Continue',
                    pos: 'bottom-center'
                });
                $('#meta_description').focus();
            } else {
                $(e.target).text("");
                $(e.target).attr('disabled', true)
                $(e.target).append(
                    '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...');
                var formData = new FormData($('#updateBlogForm')[0]);
                formData.append('list_status', 'Scheduled');
                document.querySelectorAll('.image-upload').forEach((item, i) => {
                    console.log(i);
                    console.log(item.files[0])
                    if (item.files[0] != undefined)
                        console.log(item.files[0]);
                    formData.append('list_image1[]', item.files[0]);
                });
                $.ajax({
                    type: "post",
                    url: "{{ route('edit_list_post') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status == 200) {
                            window.location.href = window.location.origin +
                                "/admin/manage-list?success=modified"
                        }
                    }
                });
            }
        });
    </script>
    {{-- Scheduled List end --}}
@endsection
