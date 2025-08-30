@extends('frontend.layout.master_layout2')

@section('main-content')
    @php
        use Illuminate\Support\Str;
    @endphp
    <div class="page-content pb-5">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="d-flex  justify-content-between align-items-center mb-3 mt-2">

                        <div class=" ">


                        </div>
                        <p class="short-head "><span><a class="text-gray" href="{{ route('Index') }}">Home ></a>
                            </span><span><a class="text-main-color" href="#">Decode
                                    Neurodiversity
                                    Jargon</a>
                            </span></p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-7 d-flex justify-content-center align-items-start">
                    <div class="">
                        <h1>
                            Decode Neurodiversity Jargon

                        </h1>
                        <div class="redline-heading mb-2"></div>
                        <p class=" mb-0 ">Navigating the world of autism and neurodiversity can feel overwhelming,
                            especially with so many unfamiliar terms. This page breaks down complex words and professional
                            jargon into simple, parent-friendly language — so you can focus on what truly matters:
                            understanding
                            and supporting your child with confidence.</p>
                    </div>

                </div>
                <div class="col-lg-5">
                    <img class="gloassary-image rounded" src="{{ asset('img/gloassary-image.jpeg') }}" alt="">
                </div>
            </div>
            {{-- <div class="description">
                <h5>Decode Neurodiversity Jargon
                </h5>
                <p>
                    Navigating the world of autism and neurodiversity can feel overwhelming, especially with so many unfamiliar terms. This page breaks down complex words and professional jargon into simple, parent-friendly language — so you can focus on what truly matters: understanding and supporting your child with confidence.

                </p>

            </div> --}}
            <div class="row mt-4">
                <div class="col-lg-4 ">
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn active" id="loadPageABtn"
                            data-bs-letter="A">
                            A
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="B">
                            B
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="C">
                            C
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="D">
                            D
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="E">
                            E
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="F">
                            F
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="G">
                            G
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="H">
                            H
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="I">
                            I
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="J">
                            J
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="K">
                            K
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="L">
                            L
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="M">
                            M
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="N">
                            N
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="O">
                            O
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="P">
                            P
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="Q">
                            Q
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="R">
                            R
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="S">
                            S
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="T">
                            T
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="U">
                            U
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="V">
                            V
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="W">
                            W
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="X">
                            X
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="Y">
                            Y
                        </button>
                        <button type="button" class="btn btn-outline-secondary shadow letter-btn" data-bs-letter="Z">
                            Z
                        </button>
                    </div>
                    <ul class="list-group mt-3 shadow" id="gloassary_primary_title">
                        {{-- <li class="list-group-item active" aria-current="true">A</li>
                        <span class="scrollbar-list">
                            <li class="list-group-item cursor-pointer">A/B Testing</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                            <li class="list-group-item cursor-pointer">Account</li>
                            <li class="list-group-item cursor-pointer">Account Management</li>
                        </span> --}}
                    </ul>
                    <div class="d-flex mt-4 gap-3">

                        <h5 class="fw-normal mb-0">Did we miss anything?
                        </h5>
                        <h5 class="mb-0"><a href="">Let Us Know .</a></h5>
                    </div>
                </div>
                <div class="col-lg-8" id="fullGloassarySection">
                    {{-- <div class="list-group  shadow rounded">
                        <span class="scrollbar-list2 ">

                            <a href="javascript:void(0);" class="list-group-item  ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">A/B Testing</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">They all have something to say beyond the words on the
                                    page.
                                    They can
                                    come across as casual or neutral, exotic or graphic. That's why it's important to think
                                    about your message, then choose a font that fits. Cosby sweater eu banh mi, qui irure
                                    terry
                                    richardson ex squid.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Trust fund seitan letterpress, keytar raw denim keffiyeh
                                    etsy
                                    art
                                    party before they sold out master cleanse gluten-free squid scenester freegan cosby
                                    sweater.
                                    Fanny pack portland seitan DIY, art party locavore wolf cliche high life echo park
                                    Austin.
                                </p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">
                                <div class="d-flex mb-2 align-items-center">
                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Big July earthquakes confound zany experimental vow. My
                                    girl
                                    wove six
                                    dozen plaid jackets before she quit. Six big devils from Japan quickly forgot how to
                                    waltz.
                                    try again until it looks right, and each assumenda labore aes Homo nostrud organic,
                                    assumenda labore aesthetic magna elements, buttons, everything.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Angela Management </h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Just like in the image where we talked about using multiple
                                    fonts,
                                    you can see that the background in this graphic design is blurred. Whenever you put text
                                    on
                                    top of an image, it’s important that your viewers can understand the text, and sometimes
                                    that means applying a gaussian readable.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">A/B Testing</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">They all have something to say beyond the words on the
                                    page.
                                    They can
                                    come across as casual or neutral, exotic or graphic. That's why it's important to think
                                    about your message, then choose a font that fits. Cosby sweater eu banh mi, qui irure
                                    terry
                                    richardson ex squid.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Trust fund seitan letterpress, keytar raw denim keffiyeh
                                    etsy
                                    art
                                    party before they sold out master cleanse gluten-free squid scenester freegan cosby
                                    sweater.
                                    Fanny pack portland seitan DIY, art party locavore wolf cliche high life echo park
                                    Austin.
                                </p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Big July earthquakes confound zany experimental vow. My
                                    girl
                                    wove six
                                    dozen plaid jackets before she quit. Six big devils from Japan quickly forgot how to
                                    waltz.
                                    try again until it looks right, and each assumenda labore aes Homo nostrud organic,
                                    assumenda labore aesthetic magna elements, buttons, everything.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Angela Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Just like in the image where we talked about using multiple
                                    fonts,
                                    you can see that the background in this graphic design is blurred. Whenever you put text
                                    on
                                    top of an image, it’s important that your viewers can understand the text, and sometimes
                                    that means applying a gaussian readable.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">A/B Testing</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">They all have something to say beyond the words on the
                                    page.
                                    They can
                                    come across as casual or neutral, exotic or graphic. That's why it's important to think
                                    about your message, then choose a font that fits. Cosby sweater eu ban mi, qui irure
                                    terry
                                    richardson ex squid.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Trust fund seitan letterpress, keytar raw denim keffiyeh
                                    etsy
                                    art
                                    party before they sold out master cleanse gluten-free squid scenester freegan cosby
                                    sweater.
                                    Fanny pack portland seitan DIY, art party locavore wolf cliche high life echo park
                                    Austin.
                                </p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Big July earthquakes confound zany experimental vow. My
                                    girl
                                    wove six
                                    dozen plaid jackets before she quit. Six big devils from Japan quickly forgot how to
                                    waltz.
                                    try again until it looks right, and each assumenda labore aes Homo nostrud organic,
                                    assumenda labore aesthetic magna elements, buttons, everything.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Angela Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Just like in the image where we talked about using multiple
                                    fonts,
                                    you can see that the background in this graphic design is blurred. Whenever you put text
                                    on
                                    top of an image, it’s important that your viewers can understand the text, and sometimes
                                    that means applying a gaussian readable.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">A/B Testing</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">They all have something to say beyond the words on the
                                    page.
                                    They can
                                    come across as casual or neutral, exotic or graphic. That's why it's important to think
                                    about your message, then choose a font that fits. Cosby sweater eu banh mi, qui irure
                                    terry
                                    richardson ex squid.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Trust fund seitan letterpress, keytar raw denim keffiyeh
                                    etsy
                                    art
                                    party before they sold out master cleanse gluten-free squid scenester freegan cosby
                                    sweater.
                                    Fanny pack portland seitan DIY, art party locavore wolf cliche high life echo park
                                    Austin.
                                </p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Account Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Big July earthquakes confound zany experimental vow. My
                                    girl
                                    wove six
                                    dozen plaid jackets before she quit. Six big devils from Japan quickly forgot how to
                                    waltz.
                                    try again until it looks right, and each assumenda labore aes Homo nostrud organic,
                                    assumenda labore aesthetic magna elements, buttons, everything.</p>
                            </a>
                            <a href="javascript:void(0);" class="list-group-item ">

                                <div class="d-flex mb-2 align-items-center">

                                    <div class="flex-grow-1 ">
                                        <h3 class="list-title fs-14 mb-1">Angela Management</h3>
                                    </div>
                                </div>
                                <p class="list-text mb-0 fs-13">Just like in the image where we talked about using multiple
                                    fonts,
                                    you can see that the background in this graphic design is blurred. Whenever you put text
                                    on
                                    top of an image, it’s important that your viewers can understand the text, and sometimes
                                    that means applying a gaussian readable.</p>
                            </a>
                        </span>

                    </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).on('click', '.letter-btn', function() {
            let selectedLetter = $(this).data('bs-letter');
            $('.letter-btn').removeClass('active');
            $(this).addClass('active');
            $.ajax({
                url: "{{ route('retrive_title_gloassary') }}",
                method: 'get',
                data: {
                    letter: selectedLetter,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // console.log(response);
                    $('#gloassary_primary_title').html(response.titles);
                    $('#fullGloassarySection').html(response.full);
                    $('.alphabet-button').removeClass('active');
                    $(`.alphabet-button[data-letter="${selectedLetter}"]`).addClass('active');
                },
                error: function() {
                    console.log('Error loading glossary data.');
                }
            });
        });
    </script>
    <script>
        $('#loadPageABtn').click();
    </script>
    <script>
        $(document).on('click', '.glossary-title-link', function() {
            const targetId = $(this).data('target');
            const $container = $('#glossaryContentArea');
            const $target = $('#' + targetId);

            if ($target.length) {
                $container.find('.list-group-item').removeClass('active');
                $target.addClass('active');

                const scrollTop = $target.position().top + $container.scrollTop();
                $container.animate({
                    scrollTop: scrollTop
                }, 800);
            }

        });
    </script>
@endsection
