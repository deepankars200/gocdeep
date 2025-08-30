@foreach ($allInfo as $info)
    <div class="col-lg-6">
        <div class="border-0 text-inherit card overflow-hidden shadow bg-soft-primary w-100 flex-fill">
            <div class="card-body p-0">
                <span onclick="openImage(this)">
                    <div class="trailIMage d-flex">
                        <!-- Start Avatar Wrap -->
                        <!-- <div
            class="d-block doctor-avatar flex-shrink-0 me-3 p-2 position-relative rounded-bottom rounded-circle shadow"
          > -->
                        <img src="{{ asset('assets/infographic_image') }}/{{ $info->info_thumbnail }}" alt="" />
                        <!-- </div> -->
                    </div>
                    @php
                        $cleanDescription = preg_replace('/<\/?p>/', '', $info->info_description);
                        $infoDesc =
                            strlen($cleanDescription) > 96
                                ? substr($cleanDescription, 0, 95) . '...'
                                : $cleanDescription;

                        $cleanDescription = strip_tags($info->info_description);
                        // dd($cleanDescription);
                    @endphp
                    <div class="bg-white p-3 p-lg-4 p-md-3 p-sm-4 pt-0 pt-lg-0 pt-sm-0">
                        <div class="row g-3">
                            <div class="col-auto col-md-12">
                                <div class="pt-2 fw-bold text-black fs-15 card-text" data-bs-toggle="tooltip"
                                    data-bs-trigger="hover" data-bs-placement="top" title=""
                                    data-bs-original-title="{{ $cleanDescription }}">
                                    {{ $infoDesc }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="cardTitle d-none">{{ $cleanDescription }}</p>
                </span>
                <div class="bg-white d-flex p-3 p-lg-4 p-md-3 p-sm-4">
                    <div class="col-11">
                        <div class="align-items-sm-center d-sm-flex d-xl-block">
                            <div class="align-items-center d-flex price-area">
                                <a target="_blank" href="#" class="mx-2"><i class="fab fa-facebook-f"></i></a>
                                <a target="_blank" href="#" class="mx-2"><i class="fab fa-twitter"></i></a>
                                <a target="_blank" href="#" class="mx-2"><i class="fab fa-pinterest-p"></i></a>
                                <a target="_blank" href="#" class="mx-2"><i
                                        class="fab fa-google-plus-g"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <a href="{{ asset('assets/infographic_image') }}/{{ $info->info_thumbnail }}" download
                            class="download-icon"><i class="fas fa-download"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
<div class="popup-overlay" onclick="closeImage()" style="margin-top: 0;">

    <div class="popup-content">
        <img id="popup-image" src="" alt="Popup Image">
        <p class="popup-text"></p>
        <button class="close-button" onclick="closeImage()">X</button>
    </div>
</div>
