@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="search_area-help-center">
        <div class="search_criteria">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h1
                            class=" font-basier text-4xl font-semibold leading-tight text-neutral-800 md:text-5.5xl text-white mt-5 mb-3">
                            Hi, how can we help you?</h1>
                        <div
                            style="width: 80px; height: 2px; background: #ffffff;  margin: 0 auto; margin-top: 0px; margin-bottom: 20px; position: relative; ">
                        </div>
                        <form class="search_form" id="search_form" method="GET">
                            <div class="easy-autocomplete position-relative">
                                <input id="keyword_search" name="keyword" placeholder="Search by keyword"
                                    autocomplete="off">
                                <div class="easy-autocomplete-container" id="eac-container-keyword_search">
                                    <ul></ul>
                                </div>
                            </div>
                            <input type="hidden" name="role" value="job-seeker">
                            <button type="submit" class="search_btn"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="new_suggestion_criteria">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="icon_area">
                            <div class="icon_box">
                                <img src="{{ asset('assets-frontend/img/rocket.png') }}" alt="">
                            </div>
                        </div>
                        <div class="q_title">
                            <div class="section-header2">

                                <h2 class=" text-white"> Quick Solution</h2>
                            </div>

                        </div>
                        <div class="q_box">
                            <div class="owl-carousel owl-theme owl-suggestion_quest owl-loaded owl-drag">
                                <div class="owl-stage-outer">
                                    <div class="owl-stage"
                                        style="transform: translate3d(-1824px, 0px, 0px); transition: 1.5s; width: 3952px;">
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a href="/faq/job-seeker-search-how-can-i-update/edit-my-profile%3F">Lorem
                                                        ipsum, dolor sit amet consectetur adipisicing elit. Quam!? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-i-do-not-want-my-current-employer-to-have-access-to-my-profile.-how-can-i-block-a-recruiter%3F">I
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Cupiditate
                                                        tempora aperiam maiores?? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-do-i-need-to-pay-to-apply-to-a-job-or-get-an-interview-call%3F-/-recruiters-are-asking-me-to-pay-to-schedule-interview-for-job%3F">Do
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a href="/faq/job-seeker-search-how-do-i-search-for-jobs-on-naukri%3F">How
                                                        Lorem ipsum dolor sit amet consectetur adipisicing.? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-how-can-i-deactivate-my-naukri-account%3F">How
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse, vel
                                                        ad!?</a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a href="/faq/job-seeker-search-how-can-i-update/edit-my-profile%3F">How
                                                        Lorem ipsum dolor sit amet consectetur, adipisicing elit.
                                                        Cupiditate? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item active" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-i-do-not-want-my-current-employer-to-have-access-to-my-profile.-how-can-i-block-a-recruiter%3F">I
                                                        Lorem ipsum dolor, sit amet consectetur adipisicing elit. Natus
                                                        ipsam saepe cum architecto? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item active" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-do-i-need-to-pay-to-apply-to-a-job-or-get-an-interview-call%3F-/-recruiters-are-asking-me-to-pay-to-schedule-interview-for-job%3F">Do
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item active" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a href="/faq/job-seeker-search-how-do-i-search-for-jobs-on-naukri%3F">How
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned active" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-how-can-i-deactivate-my-naukri-account%3F">How
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!?</a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a href="/faq/job-seeker-search-how-can-i-update/edit-my-profile%3F">How
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!?</a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-i-do-not-want-my-current-employer-to-have-access-to-my-profile.-how-can-i-block-a-recruiter%3F">I
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!? </a>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="owl-item cloned" style="width: 284px; margin-right: 20px;">
                                            <div class="item">
                                                <div class="questions">
                                                    <span>Q.</span>
                                                    <a
                                                        href="/faq/job-seeker-search-do-i-need-to-pay-to-apply-to-a-job-or-get-an-interview-call%3F-/-recruiters-are-asking-me-to-pay-to-schedule-interview-for-job%3F">Do
                                                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Assumenda
                                                        nesciunt molestiae id praesentium! Illum, voluptatibus!? </a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-nav disabled"><button type="button" role="presentation"
                                        class="owl-prev"><span aria-label="Previous">‹</span></button><button
                                        type="button" role="presentation" class="owl-next"><span
                                            aria-label="Next">›</span></button></div>
                                <div class="owl-dots"><button role="button"
                                        class="owl-dot active"><span></span></button><button role="button"
                                        class="owl-dot"><span></span></button></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="topic_browse">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="section-header">

                        <h2>Browse by Topic
                            {{-- <span>topic</span> --}}
                        </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="owl-carousel owl-theme owl-browse-topics owl-loaded owl-drag">
                        <div class="owl-stage-outer">
                            <div class="owl-stage"
                                style="transform: translate3d(0px, 0px, 0px); transition: all; width: 1217px;">
                                <div class="owl-item url-block active" style="width: 182.667px; margin-right: 20px;">
                                    <div class="item">
                                        <div data-url="/help-center-inner" class="box_wrapper hvr-rectangle-out"
                                            id="browse-cat" name="596433">
                                            <div class="icon">
                                                <img src="https://static.naukimg.com/s/4/110/i/1552719610_icon-6.png"
                                                    alt="" class="blue">
                                            </div>
                                            <div class="title"><a href="/faq/job-seeker-create-naukri-profile">Lorem ipsum</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item url-block active" style="width: 182.667px; margin-right: 20px;">
                                    <div class="item">
                                        <div data-url="/faq/job-seeker-search" class="box_wrapper hvr-rectangle-out"
                                            id="browse-cat" name="292074">
                                            <div class="icon">
                                                <img src="https://static.naukimg.com/s/4/110/i/1552719696_icon-2.png"
                                                    alt="" class="blue">
                                            </div>
                                            <div class="title"><a href="/faq/job-seeker-search">Lorem ipsum</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item url-block active" style="width: 182.667px; margin-right: 20px;">
                                    <div class="item">
                                        <div data-url="/faq/job-seeker-apply" class="box_wrapper hvr-rectangle-out"
                                            id="browse-cat" name="674805">
                                            <div class="icon">
                                                <img src="https://static.naukimg.com/s/4/110/i/1552719713_icon-5.png"
                                                    alt="" class="blue">
                                            </div>
                                            <div class="title"><a href="/faq/job-seeker-apply">Lorem ipsum</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item url-block active" style="width: 182.667px; margin-right: 20px;">
                                    <div class="item">
                                        <div data-url="/faq/job-seeker-getting-around-naukri"
                                            class="box_wrapper hvr-rectangle-out" id="browse-cat" name="124624">
                                            <div class="icon">
                                                <img src="https://static.naukimg.com/s/4/110/i/1711520625_icon-4.png"
                                                    alt="" class="blue">
                                            </div>
                                            <div class="title"><a href="/faq/job-seeker-getting-around-naukri">Lorem ipsum</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item url-block active" style="width: 182.667px; margin-right: 20px;">
                                    <div class="item">
                                        <div data-url="/faq/job-seeker-settings" class="box_wrapper hvr-rectangle-out"
                                            id="browse-cat" name="436342">
                                            <div class="icon">
                                                <img src="https://static.naukimg.com/s/4/110/i/1552719780_icon-1.png"
                                                    alt="" class="blue">
                                            </div>
                                            <div class="title"><a href="/faq/job-seeker-settings">Settings</a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item url-block active" style="width: 182.667px; margin-right: 20px;">
                                    <div class="item">
                                        <div data-url="/faq/job-seeker-security-advice"
                                            class="box_wrapper hvr-rectangle-out" id="browse-cat" name="330632">
                                            <div class="icon">
                                                <img src="https://static.naukimg.com/s/4/110/i/1552719808_icon-8.png"
                                                    alt="" class="blue">
                                            </div>
                                            <div class="title"><a href="/faq/job-seeker-security-advice">Security
                                                    Advice</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="owl-nav disabled"><button type="button" role="presentation"
                                class="owl-prev disabled"><span aria-label="Previous">‹</span></button><button
                                type="button" role="presentation" class="owl-next disabled"><span
                                    aria-label="Next">›</span></button></div>
                        <div class="owl-dots disabled"><button role="button"
                                class="owl-dot active"><span></span></button></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="help_center">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="section-header">

                        <h2>
                            Our Recent Blogs

                        </h2>

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="owl-carousel owl-theme owl-video-carousel owl-loaded owl-drag">
                        <div class="owl-stage-outer">
                            <div class="owl-stage"
                                style="transform: translate3d(-1215px, 0px, 0px); transition: all; width: 4459px;">
                                <div class="owl-item cloned" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/career-advice/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719134_cv-resume-difference.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/career-advice/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item cloned" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719088_how-to-neotiate-salary.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item cloned" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/resume-tips/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552998505_what-recruiter-look-for-in-cv.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/resume-tips/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item active" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/interview-advice/"
                                                    target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719014_interview-skills.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/interview-advice/"
                                                    target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item active" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552718943_business-analyst.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item active" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/career-advice/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719134_cv-resume-difference.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/career-advice/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719088_how-to-neotiate-salary.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/resume-tips/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552998505_what-recruiter-look-for-in-cv.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/resume-tips/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item cloned" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/interview-advice/"
                                                    target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719014_interview-skills.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/interview-advice/"
                                                    target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item cloned" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552718943_business-analyst.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/salary/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="owl-item cloned" style="width: 385.333px; margin-right: 20px;">
                                    <div class="item">
                                        <div class="wrapper job_seeker">
                                            <div class="video_area">
                                                <a href="https://www.naukri.com/blog/tag/career-advice/" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719134_cv-resume-difference.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="https://www.naukri.com/blog/tag/career-advice/" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. In
                                                            consequuntur modi repellendus similique quod tempore deleniti
                                                            aspernatur amet odio quos.</span>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><span
                                    aria-label="Previous">‹</span></button><button type="button" role="presentation"
                                class="owl-next"><span aria-label="Next">›</span></button></div>
                        <div class="owl-dots"><button role="button" class="owl-dot active"><span></span></button><button
                                role="button" class="owl-dot"><span></span></button></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $(document).on('click', '.url-block', function(e) {
            e.preventDefault();
            let url = $(this).find('.hvr-rectangle-out').data('url');
            window.location.href = window.location.origin + url;
        });
    </script>
@endsection
