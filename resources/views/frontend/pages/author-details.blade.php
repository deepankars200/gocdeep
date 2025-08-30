@extends('frontend.layout.master_layout2')
@section('main-content')
    @php
        use Carbon\Carbon;
    @endphp
    <div class="team-details-page ptb-40">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-9">
                    <!-- Author Profile Card - Blog Details Style -->
                    <div class="profile ps-3 pe-3" data-aos="fade-up" data-aos-duration="1600" 
                         style="border: 1px solid #eaeaea; border-radius: 4px; background: #ffffff !important; background-color: #ffffff !important; opacity: 1 !important;">
                        <div class="profile-img pb-1">
                            @php
                                // dd($author_details);
                                $author = get_author_data($author_details->user_id);
                                $blog_count = get_author_blog_count($author->u_id);
                            @endphp
                            <div class="d-flex article-profile pt-4 pe-4 gap-4">
                                <div class="author-image-container">
                                    @if ($author->profile_image === '' || $author->profile_image === null || $author->profile_image === ' ')
                                        <img class="bd-profile-image"
                                            src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                            alt="Author Image"
                                            style="width: 250px !important; height: 250px !important; object-fit: cover; object-position: top; border-radius: 8px;">
                                    @else
                                        <img class="bd-profile-image"
                                            src="{{ asset('assets/profile_image') }}/{{ $author->profile_image }}"
                                            alt="Author Image"
                                            style="width: 250px !important; height: 250px !important; object-fit: cover; object-position: top; border-radius: 8px;">
                                    @endif
                                </div>

                                <div class="author-info-container d-flex gap-4 flex-grow-1">
                                    <div class="author-details flex-grow-1">
                                        <!-- Ribbons positioned above author name on the left -->
                                        <div class="ribbons d-flex gap-2 align-items-start mb-2">
                                            <div class="ribbon">
                                                <span class="ribbon-text" style="background: #f8f9fa; padding: 4px 12px; border-radius: 15px; font-size: 0.75rem; color: #6c757d; border: 1px solid #e9ecef;">Member Since:
                                                    {{ Carbon::parse($author->created_at)->format('d M, Y') }}</span>
                                            </div>
                                            <div class="ribbon">
                                                <span class="ribbon-text" style="background: #f8f9fa; padding: 4px 12px; border-radius: 15px; font-size: 0.75rem; color: #6c757d; border: 1px solid #e9ecef;">Articles: {{ $blog_count }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="author-content">
                                            <h3 class="mb-1">{{ $author->name }}</h3>
                                            <p class="text-muted">
                                                @if ($author_details && $author_details->user_short_desc)
                                                    {{ html_entity_decode(strip_tags($author_details->user_short_desc)) }}
                                                @else
                                                    No Short Description Available
                                                @endif
                                            </p>
                                            <p class="text-muted">
                                                @if ($author_details && $author_details->user_long_desc)
                                                    {{ html_entity_decode(strip_tags($author_details->user_long_desc)) }}
                                                @else
                                                    No Description Available
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <!-- Social Links in separate column -->
                                    <div class="author-social-links d-flex flex-column gap-3 align-items-end justify-content-end"
                                        style="margin-right: -30px;">
                                        @if ($author_details)
                                            @if ($author_details->facebook && $author_details->facebook != null)
                                                <a href="{{ $author_details->facebook }}" target="_blank">
                                                    <img src="{{ asset('assets/icons/facebook.png') }}" alt="Facebook"
                                                        style="width: 20px; height: 20px; max-width:none;">
                                                </a>
                                            @else
                                                <img src="{{ asset('assets/icons/facebook.png') }}" alt="Facebook"
                                                    style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            @endif

                                            @if ($author_details->twitter && $author_details->twitter != null)
                                                <a href="{{ $author_details->twitter }}" target="_blank">
                                                    <img src="{{ asset('assets/icons/x.png') }}" alt="X"
                                                        style="width: 20px; height: 20px; max-width:none;">
                                                </a>
                                            @else
                                                <img src="{{ asset('assets/icons/x.png') }}" alt="X"
                                                    style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            @endif

                                            @if ($author_details->linkedin && $author_details->linkedin != null)
                                                <a href="{{ $author_details->linkedin }}" target="_blank">
                                                    <img src="{{ asset('assets/icons/linkedin.png') }}" alt="LinkedIn"
                                                        style="width: 20px; height: 20px; max-width:none;">
                                                </a>
                                            @else
                                                <img src="{{ asset('assets/icons/linkedin.png') }}" alt="LinkedIn"
                                                    style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            @endif

                                            @if ($author_details->instagram && $author_details->instagram != null)
                                                <a href="{{ $author_details->instagram }}" target="_blank">
                                                    <img src="{{ asset('assets/icons/instagram.png') }}" alt="Instagram"
                                                        style="width: 20px; height: 20px; max-width:none;">
                                                </a>
                                            @else
                                                <img src="{{ asset('assets/icons/instagram.png') }}" alt="Instagram"
                                                    style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            @endif
                                        @else
                                            <img src="{{ asset('assets/icons/facebook.png') }}" alt="Facebook"
                                                style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            <img src="{{ asset('assets/icons/x.png') }}" alt="X"
                                                style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            <img src="{{ asset('assets/icons/linkedin.png') }}" alt="LinkedIn"
                                                style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                            <img src="{{ asset('assets/icons/instagram.png') }}" alt="Instagram"
                                                style="width: 20px; height: 20px; max-width:none; opacity: 0.3;">
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 responsive-leftSide-none  pe-0 ">
                    <div class="main-slider-area ">
                        <div class="blog-details-right-area " style="border: 1px solid #eaeaea; border-radius: 4px; background: #ffffff !important; background-color: #ffffff !important; opacity: 1 !important;">
                            <div class="blog-widget author-right-side recent-post-widget pt-20" data-aos="fade-up"
                                data-aos-duration="1200">
                                <ul>
                                    @forelse ($interestedShorts as $item)
                                        <li>
                                            <a href="{{ route('homepage_shorts') }}">
                                                <img src="{{ asset('assets/shorts_image') }}/{{ $item['shorts_thumbnail'] }}"
                                                    alt="Image">
                                                @php
                                                    $desc = strip_tags(html_entity_decode($item['shorts_description']));
                                                @endphp
                                                <h3>{{ strlen($desc) > 70 ? substr($desc, 0, 69) . '...' : $desc }}</h3>
                                            </a>
                                        </li>
                                        {{-- <li>
                                            <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                                <img src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}" alt="Image">
                                                <h3>{{ $item->blog_name }}: {!! \Illuminate\Support\Str::limit($item->blog_description, 50, '...') !!}</h3>
                                            </a>
                                        </li> --}}
                                    @empty
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="blog-area category-area ptb-20">
        <div class="container-block-fluid">

            <div style="text-align: center; margin-bottom: 36px; padding-top: 40px;" data-aos="fade-up" data-aos-duration="1200">
                <h2>Articles By {{ $author->name }}</h2>
                <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
            </div>
            <div class="row justify-content-center">
                @forelse ($blog as $item)
                    @php
                        // dd($item);

                        //    dd($extraClass);
                    @endphp
                    <div class="col-lg-3 col-md-6 col-12 mb-4">
                        <div class="single-blog-inner h-100" data-aos="fade-up" data-aos-duration="800">
                            <div class="thumb">
                                <a class="read-more-btn"
                                    href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                    <img class="responsive-shorts-img w-100"
                                        src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}" alt="img"
                                        style="height: 300px; object-fit: cover;">
                                </a>
                                <ul class="blog-meta d-flex align-items-center gap-3 mb-0">
                                    @php
                                        $author_name = get_Author_name($item->blog_author_id);
                                        $date = $item->blogs_publish_dt;
                                        $formattedDate = explode(' ', $date);
                                        $formattedDate = implode(' ', array_slice($formattedDate, 0, 3));
                                    @endphp
                                    <li class="d-flex align-items-center gap-2">
                                        <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                            style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                            <i class="fa fa-user-o" style="color: #fff; font-size: 0.85rem;"></i>
                                        </div>
                                        <span class="text-white" style="font-size: 0.9rem;">{{ $author_name }}</span>
                                    </li>
                                    <li class="d-flex align-items-center gap-2">
                                        <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                            style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                            <i class="fa fa-calendar" style="color: #fff; font-size: 0.85rem;"></i>
                                        </div>
                                        <span class="text-white" style="font-size: 0.9rem;">{{ $formattedDate }}</span>
                                    </li>
                                </ul>
                            </div>
                            <div class="details">
                                @php
                                    $blog_title =
                                        strlen($item->blog_name) > 60
                                            ? substr($item->blog_name, 0, 59) . '...'
                                            : $item->blog_name;
                                @endphp
                                <h4><a
                                        href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title !!}</a>
                                </h4>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
            {{-- <div class="col-lg-12">
                <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200">
                    <a href="#" class="next page-numbers">
                        <i class="bx bx-left-arrow-alt"></i>
                    </a>

                    <span class="page-numbers current" aria-current="page">1</span>
                    <a href="#" class="page-numbers">2</a>
                    <a href="#" class="page-numbers">3</a>
                    <a href="#" class="next page-numbers">
                        <i class="bx bx-right-arrow-alt"></i>
                    </a>
                </div>
            </div> --}}
            @if ($blog->hasPages())
                <div class="col-lg-12">
                    <div class="pagination-area" data-aos="fade-up" data-aos-duration="1200"
                        style="display: flex; justify-content: center;">

                        @if ($blog->onFirstPage())
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @else
                            <a href="{{ $blog->previousPageUrl() }}" class="next page-numbers" rel="prev"
                                aria-label="@lang('pagination.previous')">
                                <i class="bx bx-left-arrow-alt"></i>
                            </a>
                        @endif
                        <?php
                        $start = $blog->currentPage() - 2;
                        $end = $blog->currentPage() + 2;
                        if ($start < 1) {
                            $start = 1;
                            $end += 1;
                        }
                        if ($end >= $blog->lastPage()) {
                            $end = $blog->lastPage();
                        }
                        ?>
                        @if ($start > 1)
                            <a href="{{ $blog->url(1) }}" class="page-numbers">1</a>
                            @if ($blog->currentPage() != 4)
                                <span class="page-numbers disabled">...</span>
                            @endif
                        @endif
                        @for ($i = $start; $i <= $end; $i++)
                            <a href="{{ $blog->url($i) }}"
                                class="page-numbers {{ $blog->currentPage() == $i ? 'current' : '' }}">
                                {{ $i }}
                            </a>
                        @endfor
                        @if ($end < $blog->lastPage())
                            @if ($blog->currentPage() + 3 != $blog->lastPage())
                                <span class="page-numbers disabled">...</span>
                            @endif
                            <a href="{{ $blog->url($blog->lastPage()) }}" class="page-numbers">
                                {{ $blog->lastPage() }}
                            </a>
                        @endif
                        @if ($blog->hasMorePages())
                            <a href="{{ $blog->nextPageUrl() }}" class="next page-numbers" rel="next"
                                aria-label="@lang('pagination.next')">
                                <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        @else
                            <a href="javascript:void(0);" class="next page-numbers disabled" aria-disabled="true"
                                aria-label="@lang('pagination.next')">
                                <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
    <div class="container-fluid mb-5">
        <div style="text-align: center; margin-bottom: 36px; padding-top: 40px;" data-aos="fade-up" data-aos-duration="1200">
            <h2>Articles By Other Author</h2>
            <div style="width: 40px; height: 2px; background: #0066cc; margin: 0 auto; margin-top: 7px; margin-bottom: 0; position: relative;"></div>
        </div>
        <div class="row justify-content-center">
            @php
                // dd($collectionBlog);
            @endphp
            @forelse ($collectionBlog as $item)
                @php
                    // dd($item);
                    $extraClass = $loop->first ? 'ps-0' : ($loop->last ? 'pe-0' : '');
                @endphp
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="single-blog-inner h-100" data-aos="fade-up" data-aos-duration="800">
                        <div class="thumb">
                            <a class="read-more-btn"
                                href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">
                                <img class="responsive-shorts-img w-100"
                                    src="{{ asset('assets/blog_image') }}/{{ $item->blog_thumbnail }}" alt="img"
                                    style="height: 300px; object-fit: cover;">
                            </a>
                            <ul class="blog-meta d-flex align-items-center gap-3 mb-0">
                                @php
                                    $author_name = get_Author_name($item->blog_author_id);
                                    $date = $item->blogs_publish_dt;
                                    $formattedDate = explode(' ', $date);
                                    $formattedDate = implode(' ', array_slice($formattedDate, 0, 3));
                                @endphp
                                <li class="d-flex align-items-center gap-2">
                                    <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                        style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                        <i class="fa fa-user-o" style="color: #fff; font-size: 0.85rem;"></i>
                                    </div>
                                    <span class="text-white" style="font-size: 0.9rem;">{{ $author_name }}</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <div class="meta-icon-wrapper d-flex align-items-center justify-content-center"
                                        style="width: 28px; height: 28px; background: rgba(255,255,255,0.2); border-radius: 50%;">
                                        <i class="fa fa-calendar" style="color: #fff; font-size: 0.85rem;"></i>
                                    </div>
                                    <span class="text-white" style="font-size: 0.9rem;">{{ $formattedDate }}</span>
                                </li>
                            </ul>
                        </div>
                        <div class="details">
                            @php
                                $blog_title =
                                    strlen($item->blog_name) > 60
                                        ? substr($item->blog_name, 0, 59) . '...'
                                        : $item->blog_name;
                            @endphp
                            <h4><a
                                    href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{!! $blog_title !!}</a>
                            </h4>
                        </div>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>

@endsection
@section('script')
    <script>
        function showReactionMenu(element) {

            console.log("reaction emojis view");
            const menu = element.closest('.like-info').querySelector('.reaction-menu');
            if (menu) {
                menu.classList.add('active');
            }
        }

        function hideReactionMenu(element) {
            const menu = element.closest('.like-info').querySelector('.reaction-menu');
            if (menu) {
                menu.classList.remove('active');
            }
        }

        function selectReaction(iconClass, likeCatNum, shortId, element) {
            console.log(likeCatNum);
            console.log(shortId);
            const button = element.closest('.like-info').querySelector('.reaction-button');
        }
        const showImage = $(".show-full-image");
        showImage.on("click", function(e) {
            e.preventDefault();
            $(".full-img-bg").removeClass("d-none");
        });

        $(".full-img-bg").on("click", function(e) {
            e.stopPropagation();
        });


        $(document).on("click", function(e) {
            $(".full-img-bg").addClass("d-none");
        });
    </script>
@endsection
