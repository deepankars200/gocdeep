@extends('frontend.layout.master_layout2')
@section('main-content')
    <section class="search_area inner_page_search">
        <div class="search_criteria">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <form class="search_form" id="search_form" method="GET">
                            <div class="easy-autocomplete" style="width: 675px;"><input id="keyword_search" name="keyword"
                                    placeholder="Search by keyword" autocomplete="off">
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
        <div class="menu_area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">


                        <div class="owl-carousel owl-theme owl-jobdetail-inner-menu owl-loaded owl-drag">
                            <div class="owl-stage-outer">
                                <div class="owl-stage m-auto"
                                    style="transform: translate3d(0px, 0px, 0px); transition: all; width: 890px;">
                                    <div class="owl-item active" style="width: 128.293px; margin-right: 20px;">
                                        <div class="item">
                                            <div data-url="/faq/job-seeker-create-naukri-profile"
                                                class="menu_box active hvr-rectangle-out" id="browse-cat">
                                                <div class="img_box">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719610_icon-6.png"
                                                        alt="" class="blue">
                                                </div>
                                                <div class="text"><a href="/faq/job-seeker-create-naukri-profile">Lorem
                                                        ipsum</a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="owl-item active" style="width: 128.293px; margin-right: 20px;">
                                        <div class="item">
                                            <div data-url="/faq/job-seeker-search" class="menu_box hvr-rectangle-out"
                                                id="browse-cat">
                                                <div class="img_box">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719696_icon-2.png"
                                                        alt="" class="blue">
                                                </div>
                                                <div class="text"><a href="/faq/job-seeker-search">Lorem ipsum</a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="owl-item active" style="width: 128.293px; margin-right: 20px;">
                                        <div class="item">
                                            <div data-url="/faq/job-seeker-apply" class="menu_box hvr-rectangle-out"
                                                id="browse-cat">
                                                <div class="img_box">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719713_icon-5.png"
                                                        alt="" class="blue">
                                                </div>
                                                <div class="text"><a href="/faq/job-seeker-apply">Lorem ipsum</a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="owl-item active" style="width: 128.293px; margin-right: 20px;">
                                        <div class="item">
                                            <div data-url="/faq/job-seeker-getting-around-naukri"
                                                class="menu_box hvr-rectangle-out" id="browse-cat">
                                                <div class="img_box">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1711520625_icon-4.png"
                                                        alt="" class="blue">
                                                </div>
                                                <div class="text"><a href="/faq/job-seeker-getting-around-naukri">Lorem
                                                        ipsum</a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="owl-item active" style="width: 128.293px; margin-right: 20px;">
                                        <div class="item">
                                            <div data-url="/faq/job-seeker-settings" class="menu_box hvr-rectangle-out"
                                                id="browse-cat">
                                                <div class="img_box">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719780_icon-1.png"
                                                        alt="" class="blue">
                                                </div>
                                                <div class="text"><a href="/faq/job-seeker-settings">Lorem ipsum</a></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="owl-item active" style="width: 128.293px; margin-right: 20px;">
                                        <div class="item">
                                            <div data-url="/faq/job-seeker-security-advice"
                                                class="menu_box hvr-rectangle-out" id="browse-cat">
                                                <div class="img_box">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719808_icon-8.png"
                                                        alt="" class="blue">
                                                </div>
                                                <div class="text"><a href="/faq/job-seeker-security-advice">Lorem
                                                        ipsum</a></div>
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
        </div>

    </section>
    <section class="question_area">
        <div class="container">
            <div class="row">
                <div class="breadcrumb_area">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="https://www.naukri.com">Home</a></li>
                        <li class="breadcrumb-item"><a href="/faq/job-seeker" class="">Help Center</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Help Center Inner</li>
                    </ol>
                </div>
                <div class="registration_area">
                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                        <div class="section-header">

                            <h2>Lorem ipsum dolor sit amet consectetur ?</h2>
                        </div>



                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="bhoechie-tab-container">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 bhoechie-tab-menu">
                                <div id="sticky-anchor"></div>
                                <div class="list-group sticky" id="tabMenu" style="top: 85px;">
                                    <a class="list-group-item cursor-pointer active">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                    <a class="list-group-item cursor-pointer ">
                                        Lorem ipsum dolor sit amet consectetur ?
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 bhoechie-tab">
                                <div class="bhoechie-tab-content active">
                                    <div class="wrapper">
                                        <h2 class="q_title" id="8">
                                            Lorem ipsum dolor sit amet consectetur ?
                                        </h2>

                                        <div class="content new_row">
                                            <p class="fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed
                                                praesentium
                                                laboriosam tempore quasi laborum, maiores cum, corrupti repudiandae odit
                                                repellat nulla amet ipsum, exercitationem numquam velit pariatur doloribus!
                                                Fuga facere voluptas, unde minus explicabo quo reprehenderit, laboriosam
                                                voluptatum aliquid vel nulla hic. Quod necessitatibus sequi amet rem sunt
                                                rerum excepturi deserunt? Non temporibus labore totam nam, dolores pariatur
                                                perferendis veniam impedit maxime ratione rem, recusandae sint enim ex velit
                                                repudiandae! Commodi sapiente tenetur, dolorum saepe deleniti illo accusamus
                                                inventore fuga similique eius. Esse libero soluta tempora dolore sequi magni
                                                ratione recusandae, mollitia quasi perspiciatis et atque totam commodi. Hic
                                                a distinctio eveniet ad adipisci ex deleniti voluptas quasi saepe omnis
                                                neque, molestias, rem aperiam quod dolorum totam voluptates minima
                                                reiciendis! Quae a enim quidem repellat commodi similique quisquam dolores
                                                natus eos, dicta, asperiores, magnam aspernatur consectetur soluta
                                                repudiandae laboriosam reiciendis tempora quis cumque. Quo illum cumque
                                                voluptates. Unde, tempora sapiente quasi illum quia numquam alias laborum
                                                debitis repellat maiores ea velit. Molestias at voluptates provident laborum
                                                neque ut optio dolorum, doloremque nisi a adipisci, mollitia dignissimos
                                                iure, tenetur repellendus? Debitis suscipit sequi placeat doloribus maxime
                                                sint perferendis magnam. Fuga rem dolorum pariatur est expedita maxime.
                                                Inventore voluptatem laboriosam alias officiis!</p>
                                            <div class="footer_wrapper" id="footer_wrapper_8">
                                                <div class="box">
                                                    <div class="default_content me-2" id="default_content_8">
                                                        Was this article helpful?
                                                        <a class="cursor-pointer" id="like_article" name="7457"><i
                                                                class="fa fa-thumbs-up"></i></a>
                                                        <a class="cursor-pointer" id="unlike_article" name="557"><i
                                                                class="fa fa-thumbs-down"></i></a>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="bhoechie-tab-content ">
                                    <div class="wrapper">
                                        <h2 class="q_title" id="9">
                                            Lorem ipsum dolor sit amet consectetur ?
                                        </h2>
                                        <div class="content new_row">
                                            <p class="fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed
                                                praesentium
                                                laboriosam tempore quasi laborum, maiores cum, corrupti repudiandae odit
                                                repellat nulla amet ipsum, exercitationem numquam velit pariatur doloribus!
                                                Fuga facere voluptas, unde minus explicabo quo reprehenderit, laboriosam
                                                voluptatum aliquid vel nulla hic. Quod necessitatibus sequi amet rem sunt
                                                rerum excepturi deserunt? Non temporibus labore totam nam, dolores pariatur
                                                perferendis veniam impedit maxime ratione rem, recusandae sint enim ex velit
                                                repudiandae! Commodi sapiente tenetur, dolorum saepe deleniti illo accusamus
                                                inventore fuga similique eius. Esse libero soluta tempora dolore sequi magni
                                                ratione recusandae, mollitia quasi perspiciatis et atque totam commodi. Hic
                                                a distinctio eveniet ad adipisci ex deleniti voluptas quasi saepe omnis
                                                neque, molestias, rem aperiam quod dolorum totam voluptates minima
                                                reiciendis! Quae a enim quidem repellat commodi similique quisquam dolores
                                            </p>
                                            <div class="footer_wrapper" id="footer_wrapper_8">
                                                <div class="box">
                                                    <div class="default_content me-2" id="default_content_8">
                                                        Was this article helpful?
                                                        <a class="cursor-pointer" id="like_article" name="7457"><i
                                                                class="fa fa-thumbs-up"></i></a>
                                                        <a class="cursor-pointer" id="unlike_article" name="557"><i
                                                                class="fa fa-thumbs-down"></i></a>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="bhoechie-tab-content ">
                                    <div class="wrapper">
                                        <h2 class="q_title" id="11">
                                            Lorem ipsum dolor sit amet consectetur ?
                                        </h2>

                                        <div class="content new_row">
                                            <p class="fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed
                                                praesentium
                                                laboriosam tempore quasi laborum, maiores cum, corrupti repudiandae odit
                                                repellat nulla amet ipsum, exercitationem numquam velit pariatur doloribus!
                                                Fuga facere voluptas, unde minus explicabo quo reprehenderit, laboriosam
                                                voluptatum aliquid vel nulla hic. Quod necessitatibus sequi amet rem sunt
                                                rerum excepturi deserunt? Non temporibus labore totam nam, dolores pariatur
                                                !</p>
                                            <div class="footer_wrapper" id="footer_wrapper_8">
                                                <div class="box">
                                                    <div class="default_content me-2" id="default_content_8">
                                                        Was this article helpful?
                                                        <a class="cursor-pointer" id="like_article" name="7457"><i
                                                                class="fa fa-thumbs-up"></i></a>
                                                        <a class="cursor-pointer" id="unlike_article" name="557"><i
                                                                class="fa fa-thumbs-down"></i></a>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="bhoechie-tab-content ">
                                    <div class="wrapper">
                                        <h2 class="q_title" id="14">
                                            Lorem ipsum dolor sit amet consectetur ?
                                        </h2>

                                        <div class="content new_row">
                                            <p class="fs-6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed
                                                praesentium
                                                laboriosam tempore quasi laborum, maiores cum, corrupti repudiandae odit
                                                repellat nulla amet ipsum, exercitationem numquam velit pariatur doloribus!
                                                Fuga facere voluptas, unde minus explicabo quo reprehenderit, laboriosam
                                                voluptatum aliquid vel nulla hic. Quod necessitatibus sequi amet rem sunt
                                                rerum excepturi deserunt? Non temporibus labore totam nam, dolores pariatur
                                                perferendis veniam impedit maxime ratione rem, recusandae sint enim ex velit
                                                repudiandae! Commodi sapiente tenetur, dolorum saepe deleniti illo accusamus
                                                inventore fuga similique eius. Esse libero soluta tempora dolore sequi magni
                                                ratione recusandae, mollitia quasi perspiciatis et atque totam commodi. Hic
                                                pariatur est expedita maxime.
                                                Inventore voluptatem laboriosam alias officiis!</p>
                                            <div class="footer_wrapper" id="footer_wrapper_8">
                                                <div class="box">
                                                    <div class="default_content me-2" id="default_content_8">
                                                        Was this article helpful?
                                                        <a class="cursor-pointer" id="like_article" name="7457"><i
                                                                class="fa fa-thumbs-up"></i></a>
                                                        <a class="cursor-pointer" id="unlike_article" name="557"><i
                                                                class="fa fa-thumbs-down"></i></a>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="help_center my-5">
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719134_cv-resume-difference.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Iure
                                                            molestias distinctio alias voluptatibus debitis aliquam.</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719088_how-to-neotiate-salary.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552998505_what-recruiter-look-for-in-cv.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719014_interview-skills.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552718943_business-analyst.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719134_cv-resume-difference.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719088_how-to-neotiate-salary.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552998505_what-recruiter-look-for-in-cv.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719014_interview-skills.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552718943_business-analyst.jpeg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
                                                <a href="" target="_blank">
                                                    <img src="https://static.naukimg.com/s/4/110/i/1552719134_cv-resume-difference.jpg"
                                                        alt="">
                                                </a>
                                            </div>
                                            <div class="content_box">
                                                <a href="" target="_blank">
                                                    <p>Lorem ipsum
                                                        <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Suscipit expedita necessitatibus dolorum excepturi hic .</span>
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
    {{-- <script>
        var role = "job-seeker";

        var options = {
            url: function(phrase) {
                return "https://www.naukri.com/faq/includes/token-authorize/faq-token/faq-front-end-token.php?role=job-seeker&keyword=" +
                    phrase + "&action=faq" + "&device=2";
            },

            getValue: "ques",
            list: {
                onClickEvent: function() {
                    $("#keyword_search").getSelectedItemData().ques = $("#keyword_search").getSelectedItemData()
                        .ques.trim();
                    var value = $("#keyword_search").getSelectedItemData().ques.split(' ').join('-');
                    value = encodeURI(value);
                    // window.location.href="search_list.php?keyword="+value+"&role="+role;
                    window.location.href = '/faq/' + role + '-search-' + value.toLowerCase();
                }
            }
        };

        $("#keyword_search").easyAutocomplete(options);

        // $(document).ready(function(){
        //     $('#search_form').submit(function(event){
        //         event.preventDefault();
        //         var value =  $("#keyword_search").val().split(' ').join('-');
        //         window.location.href = '/faq/'+role+'-search-'+value.toLowerCase();
        //     })
        // })

        $('#search_form').submit(function(event) {
            event.preventDefault();
            if (!$("#keyword_search").val()) {
                console.log("111111");
                $("#keyword_search").focus();
            } else {
                console.log("222222");
                var value = $("#keyword_search").val().split(' ').join('-');
                var value = $("#keyword_search").val();
                window.location.href = '/faq/' + role + '-search-' + value.toLowerCase();
            }
        });
    </script> --}}
    <script>
        const tabs = document.querySelectorAll('#tabMenu .list-group-item');
        const contents = document.querySelectorAll('.bhoechie-tab-content');

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                // Remove active from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                // Add active to clicked tab
                tab.classList.add('active');

                // Hide all content
                contents.forEach(c => c.classList.remove('active'));
                // Show corresponding content
                contents[index].classList.add('active');
            });
        });
    </script>
@endsection
