@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="container-fluid ps-0 pe-0"
        style="position: relative; background: url('{{ asset('assets/images/search-bg.jpg') }}') repeat-x center center/contain; min-height: 150px;">
        <div class="position-absolute w-100 h-100" style="background: rgba(0, 68, 105, 0.85); top: 0; left: 0; z-index: 1;">
        </div>
        <div class="d-flex flex-row align-items-center justify-content-between py-3 flex-wrap"
            style="position: relative; z-index: 2; min-height: 150px; max-width: 1200px; margin: 0 auto;">
            <div class="d-flex flex-column align-items-start justify-content-center" style="flex: 1 1 0; min-width: 220px;">
                <h1 class="text-white mb-1 fw-bold text-start" style="font-size:2rem;">Search Shorts: Insights with Clarity.
                </h1>
                <div class="text-white mb-0 text-start" style="font-size:1rem; opacity:0.85;">Daily doses of motivation —for
                    the journey you're on.</div>
            </div>
            <div class="">
                <form class="d-flex flex-row align-items-center justify-content-between gap-2 flex-wrap w-auto"
                    style="max-width: 650px; background: #fff; border-radius: 9px; padding: 0.2rem 0.5rem; box-shadow: 0 2px 16px 0 rgba(0,0,0,0.10); position: relative; z-index: 2; min-width: 600px; margin-left: 1.5rem;">
                    
                    <div class="input-group flex-nowrap align-items-center" style="width: 80%;">
                        <input type="text" class="form-control border-0 bg-transparent text-dark ps-2"
                            placeholder="Search Keyword"
                            style="background: none; color: #222; height:40px; font-size: 14px;::placeholder{font-size:14px;}">
                    </div>
                    <button class="btn btn-primary px-3 py-1 fw-bold" type="submit"
                        style="border-radius: 7px; font-size: 14px; min-width: 80px;">Search</button>
                </form>
                <div class="text-white mb-0 text-start"
                    style="font-size:1rem; opacity:0.85;padding: .3rem 0.5rem;margin-left: 1.5rem;">0 Results are founded
                    in this keyword</div>
            </div>
        </div>
    </section>
 <!-- auth-page wrapper -->
    <!-- end auth-page-wrapper -->
    <section class="page-error-area ptb-40">
        <div class="container-fluid">
            <div class="page-error-content">
                <img class="height-480 aos-init aos-animate" src="{{ asset('assets-frontend/img/search-no-result.png') }}" alt="image" data-aos="fade-up" data-aos-duration="1200">
                <h3 data-aos="fade-up" data-aos-duration="1400" class="aos-init aos-animate">No Result Found :(</h3>
                <p data-aos="fade-up" data-aos-duration="1600" class="aos-init aos-animate">Your search query "######" did not give any result. Please try alternative keywords or check for spelling errors.</p>
                <a data-aos="fade-up" data-aos-duration="1800" href="{{ route('index') }}" class="default-btn icon aos-init aos-animate">
                    <i class="bx bx-home-circle"></i>
                    Return to Prev. Page
                </a>
                <p class="mt-2 aos-init aos-animate" data-aos="fade-up" data-aos-duration="2000"><a href="index.php">Home</a> | <a href="shorts.php">Daily Shorts</a> | <a href="info-graphics.php"></a> | <a href="listicles.php">Listicles</a> | <a href="healthforum.php">Health Forum</a></p>
            </div>
        </div>
    </section>
@endsection