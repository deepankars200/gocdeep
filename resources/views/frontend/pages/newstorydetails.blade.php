@extends('frontend.layout.master_layout2')

@section('main-content')
<style>
    .story-hero-section {
        background: #fff;
        padding: 40px 0 0 0;
    }
    .story-hero-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 2.5rem;
        max-width: 1100px;
        margin: 0 auto 0 auto;
    }
    .story-hero-img {
        flex: 0 0 420px;
        max-width: 420px;
        border-radius: 16px;
        object-fit: cover;
        height: 320px;
        box-shadow: 0 4px 24px 0 rgba(0,0,0,0.08);
    }
    .story-hero-content {
        flex: 1 1 0%;
        min-width: 260px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .story-title-lg {
        font-size: 2rem;
        font-weight: 700;
        color: #234;
        margin-bottom: 0.7rem;
        line-height: 1.2;
    }
    .story-subtitle {
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 1.2rem;
        font-weight: 400;
    }
    .story-author {
        font-size: 1.1rem;
        font-weight: 600;
        color: #016fa9;
        margin-bottom: 1.1rem;
    }
    .story-social {
        display: flex;
        gap: 0.7rem;
        margin-bottom: 1.2rem;
    }
    .story-social a {
        color: #016fa9;
        font-size: 1.25rem;
        background: #eaf6fb;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s, color 0.2s;
    }
    .story-social a:hover {
        background: #016fa9;
        color: #fff;
    }
    .story-blockquote-section {
        max-width: 1100px;
        margin: 2.2rem auto 2.2rem auto;
        padding: 0;
    }
    .story-blockquote {
        background: #f7fafc;
        border-left: 6px solid #016fa9;
        border-radius: 10px;
        font-size: 1.18rem;
        color: #234;
        font-style: italic;
        padding: 2.2rem 2.5rem 2.2rem 2.5rem;
        margin: 0;
        box-shadow: 0 2px 12px 0 rgba(0,0,0,0.04);
    }
    .story-main-content {
        max-width: 1100px;
        margin: 0 auto 2.5rem auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 12px 0 rgba(0,0,0,0.04);
        padding: 2.2rem 2.5rem 2.2rem 2.5rem;
        font-size: 1.08rem;
        color: #222;
        line-height: 1.8;
    }
    .related-stories-section {
        background: #f8f9fa;
        padding: 60px 0 60px 0;
        min-height: 60vh;
    }
    .related-stories-title {
        font-size: 2.1rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 2.5rem;
        text-align: center;
    }
    .related-story-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 24px 0 rgba(0,0,0,0.08);
        transition: transform 0.2s, box-shadow 0.2s;
        background: #fff;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .related-story-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 32px 0 rgba(1,111,169,0.13);
    }
    .related-story-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }
    .related-story-card .card-body {
        padding: 1.5rem 1.3rem 1.3rem 1.3rem;
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
    }
    .related-story-card .card-title {
        font-size: 1.18rem;
        font-weight: 600;
        margin-bottom: 0.7rem;
        color: #016fa9;
    }
    .related-story-card .card-text {
        color: #555;
        font-size: 1rem;
        margin-bottom: 1.2rem;
        flex: 1 1 auto;
    }
    .read-more-btn {
        color: #fff;
        background: #016fa9;
        border: none;
        border-radius: 6px;
        padding: 0.5rem 1.2rem;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: background 0.2s;
        align-self: flex-start;
    }
    .read-more-btn:hover {
        background: #014e7a;
        color: #fff;
        text-decoration: none;
    }
    @media (max-width: 1200px) {
        .story-hero-inner, .story-blockquote-section, .story-main-content { max-width: 98vw; }
        .story-hero-img { max-width: 100%; height: 220px; }
    }
    @media (max-width: 991px) {
        .story-hero-inner { flex-direction: column; align-items: center; gap: 1.5rem; }
        .story-hero-img { width: 100%; max-width: 100%; height: 180px; }
        .story-hero-content { width: 100%; }
        .story-main-content, .story-blockquote { padding: 1.2rem 1rem; }
    }
    @media (max-width: 767px) {
        .story-title-lg { font-size: 1.2rem; }
        .story-main-content { font-size: 0.98rem; }
        .related-stories-title { font-size: 1.4rem; }
        .related-story-card img { height: 150px; }
        .story-blockquote { font-size: 1rem; padding: 1.2rem 0.7rem; }
    }
</style>
<div class="story-hero-section">
    <div class="container">
        <div class="story-hero-inner">
            <img src="{{ asset('assets-frontend/img/story1.jpg') }}" alt="Story" class="story-hero-img">
            <div class="story-hero-content">
                <span class="common-pills2" style="width:fit-content;">Personal Journey</span>
                <div class="story-title-lg">Lorem ipsum dolor sit amet consectetur adipisicing elit Doloremque neque .</div>
                <div class="story-author">Meena Gupta</div>
                <div class="story-social">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-linkedin"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="story-blockquote-section">
    <blockquote class="story-blockquote">
        "Music can change the world because it can change people. In our journey, music became the bridge between silence and understanding, lighting the path forward when words were not enough."
    </blockquote>
</div>
<div class="story-main-content">
    When my daughter Riya was first diagnosed with autism at the age of three, I felt like the ground beneath my feet had disappeared. As a journalist, I had always relied on words to make sense of the world, but at that moment, I had none. All I could see was an uncertain future, filled with challenges I didn't yet understand.<br><br>
    I still remember sitting in the doctor's office, clutching my husband's hand, as the word "autism" hung in the air. The doctor's voice was calm and reassuring, but all I could think about was whether Riya would ever be able to express her needs, make friends, or lead an independent life. The uncertainty was overwhelming.<br><br>
    For weeks after the diagnosis, I found myself on an emotional rollercoaster. I was scared and grieving for the life I had imagined for her. But through the haze of those early days, Riya was my constant light. Her laughter—pure and infectious—broke through my fears, reminding me of the vibrant little girl who loved twirling to music and watching the sunlight dance through the windows.<br><br>
    One day, while I was sorting through old belongings, I stumbled upon a dusty CD of Indian classical music. Curious, I played it. Riya, who had been quietly lining up her toys, stopped what she was doing. Her face lit up as the sitar's gentle strains filled the room. She ran to me, her small hands reaching out to pull me toward the speakers. For the first time in what felt like weeks, I saw her eyes sparkle with joy.<br><br>
    That moment was a turning point. I began incorporating music into her daily routine—soft ragas in the morning, playful beats in the afternoon, and soothing lullabies at night. It wasn't just background noise; it became a bridge between us. When words felt out of reach, music was our shared language.<br><br>
    Over time, Riya's love for music grew. She began humming along, her voice carrying the notes with a sweetness that brought tears to my eyes. With encouragement, she started attending a local music class for children. Initially, she was hesitant, clinging to me in the corner of the room. But gradually, the melodies coaxed her out of her shell.<br><br>
    Her music teacher, a kind and patient soul, recognized Riya's unique connection to sound. He introduced her to the tanpura, an instrument with a rich, resonant tone. Watching her pluck the strings with delicate concentration was like witnessing a new layer of her personality unfold. It wasn't just about learning music—it was about finding her voice in a way that felt authentic to her.<br><br>
    One evening, when she was eight, Riya performed a short piece at her music school's recital. As she sat on the stage, her small hands poised over the tanpura, I held my breath. The room fell silent, and then the first notes filled the air. Her music was unhurried, deliberate, and utterly beautiful. I could see the audience captivated—not just by her skill but by the sheer joy radiating from her.<br><br>
    Tears streamed down my face as I realized how far she had come. The little girl who once struggled to express herself was now sharing a piece of her soul with the world. In that moment, I felt an overwhelming sense of pride—not just in Riya but in our journey as a family. The fears and doubts that once consumed me had been replaced with hope and strength.<br><br>
    Today, Riya's laughter and music fill our home. She's my reminder that milestones aren't about checking boxes or meeting timelines; they're about celebrating every step forward, no matter how small. Riya has taught me to see the world through her unique lens, where beauty lies in simplicity and joy is found in unexpected places.<br><br>
    To any parent navigating this path: know that it's okay to feel uncertain. It's okay to grieve and to be afraid. But also know that there will be moments of light that make the journey worthwhile—moments like the first time your child smiles at you, the first time they find something that makes their eyes shine, or the first time they share their song with the world.<br><br>
    For me, Riya's song is one of strength, resilience, and love. And I'll forever be her biggest fan.
</div>
<!-- Share and Reaction Row -->
<div class="container" style="max-width: 1100px; margin: 0 auto 2.5rem auto;">
    <div class="d-flex justify-content-between align-items-center flex-wrap py-3" style="border-top: 1px solid #eaeaea; border-bottom: 1px solid #eaeaea;">
        <div class="d-flex align-items-center gap-3">
            <span class="fw-semibold me-2">Share this:</span>
            <a href="#" class="text-decoration-none text-primary fs-4 me-2"><i class="fa fa-facebook"></i></a>
            <a href="#" class="text-decoration-none text-danger fs-4 me-2"><i class="fa fa-instagram"></i></a>
            <a href="#" class="text-decoration-none text-info fs-4 me-2"><i class="fa fa-linkedin"></i></a>
            
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="fw-semibold me-2">Post your reaction:</span>
            <a href="#" class="text-decoration-none fs-4 me-2" title="Like"><i class="fa fa-thumbs-up" style="color:#016fa9;"></i></a>
            <a href="#" class="text-decoration-none fs-4 me-2" title="Love"><i class="fa fa-heart" style="color:#e25555;"></i></a>
            <a href="#" class="text-decoration-none fs-4" title="Smiley"><i class="fa fa-smile-o" style="color:#f7b731;"></i></a>
        </div>
    </div>
</div>
<div class="related-stories-section">
    <div class="container">
        <div class="related-stories-title">Related Stories</div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
                <div class="card related-story-card">
                    <img src="{{ asset('assets-frontend/img/story2.jpg') }}" class="card-img-top" alt="Related Story">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Related Story Title 1</h5>
                        <p class="card-text">Brief description of the related story goes here. This is a short summary to entice the reader to click and read more.</p>
                        <a href="#" class="read-more-btn mt-auto">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card related-story-card">
                    <img src="{{ asset('assets-frontend/img/story3.jpg') }}" class="card-img-top" alt="Related Story">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Related Story Title 2</h5>
                        <p class="card-text">Brief description of the related story goes here. This is a short summary to entice the reader to click and read more.</p>
                        <a href="#" class="read-more-btn mt-auto">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="card related-story-card">
                    <img src="{{ asset('assets-frontend/img/story4.jpg') }}" class="card-img-top" alt="Related Story">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Related Story Title 3</h5>
                        <p class="card-text">Brief description of the related story goes here. This is a short summary to entice the reader to click and read more.</p>
                        <a href="#" class="read-more-btn mt-auto">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Call to Action Section -->
<section class="cta-section py-5" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('{{ asset('assets/images/search-bg.jpg') }}') center/contain;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <h2 style="font-size: 22px; font-weight: 600; color: #fff; position: relative; display: inline-block; margin: 0; padding-bottom: 8px;">Ready to Share Your Story?</h2>
                <div style="width: 40px; height: 2px; background: #fff; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
                <p class="lead mb-4" style="font-size: 16px; margin-top: 10px;">Your story could inspire someone else's journey. Join our community of storytellers today.</p>
                <a href="#" class="btn btn-primary" style="font-size: 1rem; padding: 6px 22px;">Start Writing</a>
            </div>
        </div>
    </div>
</section>
@endsection 