@extends('frontend.layout.master_layout_user')

@section('main-content')
    <style>
        .stars {
            display: flex;
            align-items: center
        }

        .star {
            font-size: 2rem;
            margin: 5px;
            cursor: pointer;
            color: #afb3bb;
        }

        .star:hover,
        .star.selected {
            color: #fbcd16;
        }

        .text {
            display: none;
            color: #666;
            margin: 8%;
            text-align: center;
        }

        .star {
            font-size: 2rem;
            margin: 20px;
        }

        .text {
            margin: 4%;
        }

        .rating-text {
            width: 20%;
        }

        #imageContainer {
            display: flex;
            align-items: center;
        }

        #imageContainer img {
            margin-right: 10px;
        }

        #imageContainer .btn-remove {
            padding: 0;
            position: absolute;
    top: -14px;
    right: -2px;
    background: transparent;
    border: none;
    color: red;
    cursor: pointer;
    padding: 3px;
    font-size: 16px;

            /* position: absolute;
                top: -6px;
                right: 0px;
                background: #00000000;
                border: none;
                color: red;
                cursor: pointer;
                font-size: 16px;
                padding: 0; */

        }
    </style>
    @php
        // dd($productD);
        $product_image = get_product_details($productD->product_id);
        // dd($product_image);
    @endphp
    <div class="page-content">
        <div class="d-flex align-items-center justify-content-between  mb-3">
            <h1 class="mb-0">Ratings & Reviews
            </h1>
            <div class=" ps-0">
                <div class="page-info-rank  ">
                    <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                    <a href="{{ route('Index') }}" class=" text-decoration-none">My Ratings & Reviews</a>

                    <a class=" text-decoration-none" href="#">Ratings & Reviews
                    </a>

                </div>
            </div>
        </div>
        <div class="">
            <div class="">


                <div class="d-flex align-items-center justify-content-start gap-3">
                    <img src="{{ asset('assets/product_image') }}/{{ $product_image->image_name }}"
                        alt="Product Image" class="product-image ml-2 h-auto" style="width: 50px;">
                   
                    <div class="d-flex flex-column">
                        <p class="mb-1">{{ $productD->prod_name }}</p>
                        <div class="d-flex align-items-end justify-content-start rating">
                            <span class="badge mr-2" style="background-color: green;">4.1★</span>
                            <span class="text-muted ms-2">(957)</span>
                        </div>
                    </div>

                </div>
            </div>
            {{-- <hr> --}}

        </div>


        <div class=" mt-3 mb-3">
            <div class="row">
                <div class="col-md-9 ps-0">
                    <div class="card">
                        <div class="card-header h-auto" style="background-color: #f5f5f5;">
                            Rate & Review This Product
                        </div>
                        <div class="card-body">
                            <form action="#" method="POST" id="reviewratingForm">
                                @csrf
                                <div class="card">
                                    <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                        Rate this product
                                    </div>
                                    <div class="card-body mt-2">

                                        <input type="hidden" name="product_id" value="{{ $productD->product_id }}">
                                        {{-- <h5 class="card-title">Rate this product</h5> --}}
                                        <div class="stars fs-20">
                                            <span class="star" data-value="1"><i class="fa fa-star"></i></span>
                                            <span class="star" data-value="2"><i class="fa fa-star"></i></span>
                                            <span class="star" data-value="3"><i class="fa fa-star"></i></span>
                                            <span class="star" data-value="4"><i class="fa fa-star"></i></span>
                                            <span class="star" data-value="5"><i class="fa fa-star"></i></span>
                                            <span class="rating-text">
                                                <span class="text-muted text" data-value="1">Very Bad</span>
                                                <span class="text-muted text" data-value="2">Bad</span>
                                                <span class="text-muted text" data-value="3">Average</span>
                                                <span class="text-muted text" data-value="4">Good</span>
                                                <span class="text-muted text" data-value="5">Best</span>
                                            </span>
                                            <input type="hidden" name="star_rating" id="star_rating">
                                        </div>
                                    </div>
                                </div>
                                <div class="card mt-2">
                                    <div class="card-header h-auto" style="background-color: #f5f5f5;">
                                        Review this product
                                    </div>
                                    <div class="card-body mt-2">


                                        <div class="form-group mt-4">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" id="description"name="review_description" placeholder="Description..." rows="3"></textarea>
                                        </div>
                                        <div class="form-group mt-4">
                                            <label for="title">Title (optional)</label>
                                            <input type="text" class="form-control" name="review_title" id="title"
                                                value="" placeholder="Review title...">
                                        </div>
                                        <div class="d-flex align-items-center mt-3">
                                            <div id="imageContainer" class="d-flex flex-wrap">
                                                <!-- Images will be appended here -->
                                            </div>
                                            <!-- Hidden file input -->
                                            <input type="file" id="fileInput" style="display: none;"
                                                accept="image/*, video/*" multiple>
                                            <!-- Camera button -->
                                            <button type="button" class="btn btn-light border" id="cameraButton">
                                                <i class="fa fa-camera"></i>
                                            </button>
                                            <!-- Submit button -->
                                            {{-- <button type="submit" class="btn btn-warning">Submit</button> --}}
                                            <div class="ms-auto">
                                                <button type="submit" id="reviewFormSubmit"
                                                    class="btn default-btn">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 pe-0">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">What makes a good review</h5>
                            <hr>
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">Have you used this product?</h6>
                                <p class="card-text">Your review should be about your experience with the product.</p>
                            </div>
                            <hr>
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">Why review a product?</h6>
                                <p class="card-text">Your valuable feedback will help fellow shoppers decide!</p>
                            </div>
                            <hr>
                            <div>
                                <h6 class="card-subtitle mb-2 text-muted">How to review a product?</h6>
                                <p class="card-text">Your review should include facts. An honest opinion is always
                                    appreciated. If you have an issue with the product or service please contact us from the
                                    help centre.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const cameraButton = document.getElementById('cameraButton');
        const fileInput = document.getElementById('fileInput');
        const imageContainer = document.getElementById('imageContainer');

        const media = [];

        cameraButton.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {
            const files = fileInput.files;
            if (files.length > 0 && media.length < 5) {
                Array.from(files).forEach(file => {
                    if (media.length >= 5) return;

                    const reader = new FileReader();

                    reader.onload = (e) => {
                        const wrapperDiv = document.createElement('div');
                        wrapperDiv.style.position = 'relative';
                        wrapperDiv.style.marginRight = '10px';

                        if (file.type.startsWith('image/')) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'img-thumbnail';
                            img.style.width = '50px';
                            img.style.height = '50px';
                            img.style.objectFit = 'cover';
                            wrapperDiv.appendChild(img);
                        } else if (file.type.startsWith('video/')) {
                            const video = document.createElement('video');
                            video.src = e.target.result;
                            video.className = 'img-thumbnail';
                            video.style.width = '50px';
                            video.style.height = '50px';
                            video.style.objectFit = 'cover';
                            wrapperDiv.appendChild(video);
                        }

                        const removeBtn = document.createElement('button');
                        removeBtn.className = 'btn-remove';
                        removeBtn.innerHTML = '&times;';
                        removeBtn.addEventListener('click', () => {
                            imageContainer.removeChild(wrapperDiv);
                            media.splice(media.indexOf(e.target.result), 1);
                        });

                        wrapperDiv.appendChild(removeBtn);
                        imageContainer.appendChild(wrapperDiv);
                        media.push(e.target.result);
                    };

                    reader.readAsDataURL(file);
                });
            } else {
                // alert('You can only add up to 5 images.');
                new Notify({
                    status: 'error',
                    title: 'Limit Exceed',
                    text: 'You can only add up to 5 images',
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
            fileInput.value = '';
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.star').on('mouseover', function() {
                var value = $(this).data('value');
                $('.star').removeClass('selected');
                $(this).prevAll('.star').addBack().addClass('selected');
            });

            $('.star').on('mouseout', function() {
                var selectedValue = $('#star_rating').val();
                $('.star').removeClass('selected');
                if (selectedValue) {
                    $('.star').slice(0, selectedValue).addClass('selected');
                }
            });
            $('.star').on('click', function() {
                var value = $(this).data('value');
                $('#star_rating').val(value);

                $('.star').removeClass('selected');
                $(this).prevAll('.star').addBack().addClass('selected');

                $('.text').hide();
                $('.text[data-value="' + value + '"]').show();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#reviewFormSubmit').on('click', function(e) {
                e.preventDefault();
                FormSubmit();
            });

            $('#reviewratingForm').on('submit', function(e) {
                e.preventDefault();
                FormSubmit();
            });


            // function FormSubmit() {
            //     let isValid = true;
            //     if ($('#star_rating').val() == "" || $('#star_rating').val() == null) {
            //         Snackbar.show({
            //             text: 'Please give a rating to continue',
            //             pos: 'bottom-center'
            //         });
            //         $('.stars').focus();
            //         isValid = false;
            //     } else if ($('#description').val().trim() == "" || $('#description').val().trim() == null) {
            //         Snackbar.show({
            //             text: 'Please enter a description to continue',
            //             pos: 'bottom-center'
            //         });
            //         $('#description').focus();
            //         isValid = false;
            //     } else if ($('#description').val().trim().length < 10) {
            //         Snackbar.show({
            //             text: 'Description must be at least 10 characters long',
            //             pos: 'bottom-center'
            //         });
            //         $('#description').focus();
            //         isValid = false;
            //     } else if (media.length > 5) {
            //         Snackbar.show({
            //             text: 'You can only upload up to 5 media files',
            //             pos: 'bottom-center'
            //         });
            //         isValid = false;
            //     }

            //     if (isValid) {
            //         var formData = new FormData($('#reviewratingForm')[0]);

            //         media.forEach((file, index) => {
            //             formData.append('media[]', file);
            //         });

            //         $.ajax({
            //             url: "{{ route('review_added') }}",
            //             type: 'POST',
            //             data: formData,
            // processData: false,
            // contentType: false,
            //             success: function(response) {
            //                 Snackbar.show({
            //                     text: 'Review submitted successfully',
            //                     pos: 'bottom-center'
            //                 });
            //             },
            //             error: function(xhr, status, error) {
            //                 Snackbar.show({
            //                     text: 'Error submitting review. Please try again.',
            //                     pos: 'bottom-center'
            //                 });
            //             }
            //         });
            //     }
            // }


            function FormSubmit() {
                let isValid = true;

                if ($('#star_rating').val() == "" || $('#star_rating').val() == null) {
                    Snackbar.show({
                        text: 'Please give a rating to continue',
                        pos: 'bottom-center'
                    });
                    $('.stars').focus();
                    isValid = false;
                } else if ($('#description').val().trim() == "" || $('#description').val().trim() == null) {
                    Snackbar.show({
                        text: 'Please enter a description to continue',
                        pos: 'bottom-center'
                    });
                    $('#description').focus();
                    isValid = false;
                } else if ($('#description').val().trim().length < 10) {
                    Snackbar.show({
                        text: 'Description must be at least 10 characters long',
                        pos: 'bottom-center'
                    });
                    $('#description').focus();
                    isValid = false;
                } else if (media.length > 5) {
                    Snackbar.show({
                        text: 'You can only upload up to 5 media files',
                        pos: 'bottom-center'
                    });
                    isValid = false;
                }
                if (isValid) {
                    $('#reviewFormSubmit').text("");
                    $('#reviewFormSubmit').attr('disabled', true);
                    $('#reviewFormSubmit').append(
                        '<div class="spinner-border spinner-border-sm" role="status"></div>&nbsp; Please Wait...'
                    );
                    var formData = new FormData($('#reviewratingForm')[0]);

                    let filePromises = [];

                    media.forEach((file, index) => {
                        let filePromise = fetch(file)
                            .then(res => res.blob())
                            .then(blob => {
                                let fileName, fileExtension;
                                if (blob.type.startsWith('image/')) {
                                    fileExtension = blob.type.split('/')[1];
                                    fileName = `image_${index + 1}.${fileExtension}`;
                                } else if (blob.type.startsWith('video/')) {
                                    fileExtension = blob.type.split('/')[1];
                                    fileName = `video_${index + 1}.${fileExtension}`;
                                } else {
                                    throw new Error('Unsupported file type');
                                }
                                formData.append('media[]', blob, fileName);
                            });
                        filePromises.push(filePromise);
                    });

                    Promise.all(filePromises)
                        .then(() => {

                            $.ajax({
                                url: "{{ route('review_added') }}",
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    if (response.status == 200) {
                                        Snackbar.show({
                                            text: 'Review submitted successfully',
                                            pos: 'bottom-center'
                                        });
                                        new Notify({
                                            status: 'success',
                                            title: "Review Submited",
                                            text: 'Review Submited successfully',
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
                                        setInterval(function() {
                                            window.location.href = window.location.origin +
                                                '/user-review-rating';
                                        }, 2000);
                                    } else if (response.status == 400) {
                                        Snackbar.show({
                                            text: 'Review submission Failed',
                                            pos: 'bottom-center'
                                        });
                                        $('#reviewFormSubmit').text("");
                                        $('#reviewFormSubmit').attr('disabled', false);
                                        $('#reviewFormSubmit').text("Submit");
                                        new Notify({
                                            status: 'error',
                                            title: "Review is not Submited",
                                            text: 'Review Submission failed ',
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
                                },
                                error: function(xhr, status, error) {
                                    Snackbar.show({
                                        text: 'Error submitting review. Please try again.',
                                        pos: 'bottom-center'
                                    });
                                    // console.error(xhr.responseText);
                                    $('#reviewFormSubmit').text("");
                                    $('#reviewFormSubmit').attr('disabled', false);
                                    $('#reviewFormSubmit').text("Submit");
                                    new Notify({
                                        status: 'error',
                                        title: "Review is not Submited",
                                        text: 'Review Submission failed ',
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
                        .catch(error => {
                            Snackbar.show({
                                text: 'Error processing media files. Please try again.',
                                pos: 'bottom-center'
                            });
                            // console.error(error);
                            $('#reviewFormSubmit').text("");
                            $('#reviewFormSubmit').attr('disabled', false);
                            $('#reviewFormSubmit').text("Submit");
                            new Notify({
                                status: 'error',
                                title: "Review is not Submited",
                                text: 'Review Submission failed ',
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
                        });
                }
            }
        });
    </script>
@endsection
