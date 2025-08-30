@forelse ($allComments as $item)
    @php
    // dd($item);
    @endphp
    <div class="card db-card-shadow border-0 {{ $status }}">
        <div class="card-body-article   p-3 pt-4 ">
            <div class="d-flex flex-column flex-md-row  post grid-post hidden-section ">
                <div class="myarticle-img overflow-hidden me-md-4   mb-md-0">
                    <img src="{{ asset('assets/blog_image_thumbnails') }}/{{ $item->blog->blog_thumbnail }}"
                        alt="No image" class="imgsrc w-170 he-117 mt-2">
                </div>
                <div class="d-flex flex-column justify-content-between align-items-start w-100">
                    <div class="w-100">
                        <div
                            class="d-flex fs-12 l-spacing-1 text-muted text-uppercase justify-content-between align-items-center ">
                            <div>
                                <h4 class="fw-bold  mb-0  ">
                                    {{ $item->blog->blog_name }}
                                </h4>
                            </div>
                            <div class="edit-dropdown">
                                <div class="edit-dots pt-0 fs-4 w-600">⋮</div>
                                <div class="edit-address-dropdown-content"style="top:35px;">
                                    <a href="{{ route('view_blogs',['article_name' => $item->blog->blog_slug]) }}">View</a>
                                    <a href="{{ route('view_blogs',['article_name' => $item->blog->blog_slug]) }}">Add</a>
                                    <p class="mb-0" data-bs-toggle="modal" onclick="editCmtReply('$item->blog->blog_id','$item->cmt_id','$item->cmt_msg')" data-bs-target="#EditCmtModal">
                                        Edit</p>
                                </div>
                            </div>
                        </div>
                        <span class="common-pills2 w-auto">given</span><br>
                        <a href="{{ route('view_blogs',['article_name' => $item->blog->blog_slug]) }}" class="Article-comments  fs-14">{{ substr($item->cmt_msg, 0, 49) }}
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="card db-card-shadow border-0 mt-3">
        <div class="card-body-article d-flex justify-content-center align-items-center   p-3 pb-4 ">
            <div class="text-center " id="no-address">
                <img class="mt-2" src="{{ asset('assets-frontend/img/wishlist.svg') }}" trigger="loop"
                    colors="primary:#121331,secondary:#08a88a" style="width:60px;height:60px">

                <h5 class="mt-2">No Comments</h5>
                <p class="text-muted mb-0 fs-13">You have not Commented any Articles.</p>
            </div>
        </div>
    </div>
@endforelse
