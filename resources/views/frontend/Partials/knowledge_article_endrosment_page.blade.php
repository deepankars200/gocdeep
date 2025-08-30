{{-- <tr>
    <td>
        <h2 class="table-avatar">
            <a class="avatar avatar-sm me-2 cursor-arrow">
                <img class="event-img" src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-6.jpg" alt="User Image">
            </a>
        </h2>
    </td>
    <td>Lorem ipsum dolor sit</td>
    <td>Nutrition For Autism</td>
    <td>
        <h2 class="table-avatar">
            <a class="avatar avatar-sm me-2 cursor-arrow">
                <img class="avatar-img" src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg" alt="User Image">
            </a>

            <a class="cursor-arrow">Dr. Robert Womack <br>
                <span class="link-primary cursor-arrow">#AP1236</span></a>


        </h2>
    </td>
    <td>21 Mar 2024,<br> 10:30 AM</td>
    <td>
        <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal" data-bs-target="#viewEndorsements">
            <div class="user-guest-pills d-flex align-items-center">
                <div class="user-guest">
                    <img class="guest-profile" id="guest1" src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                        alt="">
                </div>
                <div class="user-guest">
                    <img class="guest-profile" id="guest2" src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                        alt="">
                </div>
                <div class="user-guest">
                    <img class="guest-profile" id="guest3" src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                        alt="">
                </div>
                <div class="guest-number text-muted w-600 fs-12 mt-1">
                    <span>+99</span>
                </div>
            </div>
        </div>
    </td>

    <td>
        <span class="badge badge-xs p-2 badge-soft-green inline-flex align-items-center"><i
                class="fa fa-circle me-1 fs-7"></i>Invited To Endorse</span>

    </td>
    <td>
        <div class="d-flex align-items-center  gap-2 justify-content-evenly">
            <p class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600">
                View & Endorse
            </p>
            <p class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color ">
                Undo</p>
        </div>
    </td>
</tr>
<tr>
    <td>
        <h2 class="table-avatar">
            <a class="avatar avatar-sm me-2 cursor-arrow">
                <img class="event-img" src="http://127.0.0.1:8000/assets-frontend/img/blog/blog-5.jpg" alt="User Image">
            </a>

        </h2>
    </td>
    <td>Lorem ipsum dolor sit</td>
    <td>Nutrition For Autism</td>

    <td>
        <h2 class="table-avatar">
            <a class="avatar avatar-sm me-2 cursor-arrow">
                <img class="avatar-img" src="http://127.0.0.1:8000/assets/images/users/avatar-1.jpg" alt="User Image">
            </a>

            <a class="cursor-arrow">Dr. Robert Womack <br>
                <span class="link-primary cursor-arrow">#AP1236</span></a>


        </h2>
    </td>
    <td>28 Mar 2024,<br> 11:40 AM</td>
    <td>
        <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal" data-bs-target="#viewEndorsements">
            <div class="user-guest-pills d-flex align-items-center">
                <div class="user-guest">
                    <img class="guest-profile" id="guest1" src="{{ asset('assets-frontend/img/team/team-1.jpg') }}"
                        alt="">
                </div>
                <div class="user-guest">
                    <img class="guest-profile" id="guest2" src="{{ asset('assets-frontend/img/team/team-2.jpg') }}"
                        alt="">
                </div>
                <div class="user-guest">
                    <img class="guest-profile" id="guest3" src="{{ asset('assets-frontend/img/team/team-3.jpg') }}"
                        alt="">
                </div>
                <div class="guest-number text-muted w-600 fs-12 mt-1">
                    <span>+99</span>
                </div>
            </div>
        </div>
    </td>

    <td>
        <span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i
                class="fa fa-circle me-1 fs-7"></i>Endorsed</span>

    </td>

    <td>
        <div class="d-flex align-items-center  gap-2 justify-content-evenly">
            <p class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600">
                View & Endorse
            </p>
            <p class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color ">
                Undo</p>
        </div>
    </td>
</tr> --}}
@if ($status == 'invitesEndo')
    @forelse ($allEndo as $item)
        @php
            // dd($item->blog_author_id);
        @endphp
        <tr>
            <td>
                <h2 class="table-avatar">
                    <a  href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}" class="avatar avatar-sm me-2 cursor-arrow">
                        <img class="event-img"
                            src="{{ asset('assets/blog_image_thumbnails') }}/{{ $item->blog_thumbnail }}"
                            alt="User Image">
                    </a>
                </h2>
            </td>
            <td><a  href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{{ substr($item->blog_name, 0, 21) }}</a></td>
            <td>{{ $item->blogCategory[0]['category_name'] }}</td>
            <td>
                <h2 class="table-avatar">
                    <a class="avatar avatar-sm me-2 cursor-arrow">
                        <img class="avatar-img"
                            src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}" alt="User Image">
                    </a>

                    <a class="cursor-arrow">{{ $item->author->name }} <br>
                        <span
                            class="link-primary cursor-arrow">#GOC{{ str_pad($item->blog_author_id, 6, '0', STR_PAD_LEFT) }}</span></a>


                </h2>
            </td>
            {{-- <td>21 Mar 2024,<br> 10:30 AM</td> --}}
            <td>{{ $item->blogs_publish_dt }}</td>
            <td>
                <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal" data-id="{{ $item->blog_id }}"
                    onclick="viewEndorsementsListShow(event,{{ $item->blog_id }})">
                    <div class="user-guest-pills d-flex align-items-center">
                        @php
                            $endorsers = $item->latestEndorsers;
                            $c = 1;
                        @endphp
                        @foreach ($endorsers as $endorser)
                            <div class="user-guest">
                                @if ($endorser->profile_image)
                                    <img class="guest-profile" id="guest{{ $c }}"
                                        src="{{ asset('assets/profile_image/' . $endorser->profile_image) }}"
                                        alt="" title="{{ $endorser->name }}">
                                @else
                                    <img class="guest-profile" id="guest{{ $c }}"
                                        src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                        alt="" title="{{ $endorser->name }}">
                                @endif
                                <span
                                    class="fs-12 text-center text-muted">
                                    {{-- {{ \Illuminate\Support\Str::limit($endorser->name, 10) }} --}}
                                </span>
                            </div>
                            @php
                                $c = $c + 1;
                            @endphp
                        @endforeach

                        @if (count($endorsers) > 3)
                            <div class="guest-number text-muted w-600 fs-12 mt-1">
                                <span>+{{ count($endorsers) - 3 }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </td>

            <td>
                <span class="badge badge-xs p-2 badge-soft-green inline-flex align-items-center"><i
                        class="fa fa-circle me-1 fs-7"></i>Invited To Endorse</span>

            </td>
            <td>
                <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                    <p class="text-btn2 approveModal cursor-pointer  p-2 fs-13 mb-0 badge  kjbobwq w-600"
                        data-id="{{ $item->blog_id }}" onclick="endoAction(event, {{ $item->blog_id }})">
                        View & Endorse
                    </p>
                </div>
            </td>
        </tr>
    @empty
    @endforelse
@elseif ($status == 'givenEndo')
    @forelse ($allEndo as $item)
        @php
            // dd($item->getBlog->latestEndorsers);
        @endphp
        <tr>
            <td>
                <h2 class="table-avatar">
                    <a href="{{ route('view_blogs', ['article_name' => $item->getBlog[0]->blog_slug]) }}"  class="avatar avatar-sm me-2 cursor-arrow">
                        <img class="event-img"
                            src="{{ asset('assets/blog_image_thumbnails') }}/{{ $item->getBlog[0]->blog_thumbnail }}"
                            alt="User Image">
                    </a>
                </h2>
            </td>
            <td><a href="{{ route('view_blogs', ['article_name' => $item->getBlog[0]->blog_slug]) }}" >{{ substr($item->getBlog[0]->blog_name, 0, 21) }}</a></td>
            <td>{{ $item->getBlog[0]->blogCategory[0]['category_name'] }}</td>
            <td>
                <h2 class="table-avatar">
                    <a class="avatar avatar-sm me-2 cursor-arrow">
                        <img class="avatar-img"
                            src="{{ asset('assets/profile_image') }}/{{ $item->getBlog[0]->author->profile_image }}"
                            alt="User Image">
                    </a>

                    <a class="cursor-arrow">{{ $item->getBlog[0]->author->name }} <br>
                        <span
                            class="link-primary cursor-arrow">#GOC{{ str_pad($item->getBlog[0]->blog_author_id, 6, '0', STR_PAD_LEFT) }}</span></a>


                </h2>
            </td>
            {{-- <td>21 Mar 2024,<br> 10:30 AM</td> --}}
            <td>{{ $item->getBlog[0]->blogs_publish_dt }}</td>
            <td>
                <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal"
                    onclick="viewEndorsementsListShow(event,{{ $item->getBlog[0]->blog_id }})"
                    data-id="{{ $item->getBlog[0]->blog_id }}">
                    <div class="user-guest-pills d-flex align-items-center">
                        @php
                            $endorsers = $item->getBlog[0]->latestEndorsers;
                            // dd($endorsers);
                            $c = 1;
                        @endphp
                        @foreach ($endorsers as $endorser)
                            @php
                                if ($c == 1) {
                                    // dd(trim($endorser->profile->profile_image) !== '' ? 'yes image' : 'No Image');
                                }
                            @endphp
                            <div class="user-guest">
                                @if (trim($endorser->profile->profile_image) !== '')
                                    <img class="guest-profile" id="guest{{ $c }}"
                                        src="{{ asset('assets/profile_image/' . $endorser->profile->profile_image) }}"
                                        alt="" title="">
                                @else
                                    <img class="guest-profile" id="guest{{ $c }}"
                                        src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                        alt="" title="">
                                @endif
                                <span
                                    class="fs-12 text-center text-muted"></span>
                            </div>
                            @php
                                $c = $c + 1;
                            @endphp
                        @endforeach

                        @if (count($endorsers) > 3)
                            <div class="guest-number text-muted w-600 fs-12 mt-1">
                                <span>+{{ count($endorsers) - 3 }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </td>

            <td>
                <span class="badge badge-xs p-2 badge-soft-green inline-flex align-items-center"><i
                        class="fa fa-circle me-1 fs-7"></i>Invited To Endorse</span>

            </td>
            <td>
                <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                    <p class="text-btn cursor-pointer rejectModal p-2 fs-13 mb-0 badge text-main-color "
                        onclick="undoAction(event, {{ $item->getBlog[0]->blog_id }})"
                        data-id="{{ $item->getBlog[0]->blog_id }}">
                        Undo</p>
                </div>
            </td>
        </tr>
    @empty
    @endforelse
@elseif ($status == 'receivedEndo')
    @forelse ($allEndo as $item)
        @php
            // dd($item);
        @endphp
        <tr>
            <td>
                <h2 class="table-avatar">
                    <a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}" class="avatar avatar-sm me-2 cursor-arrow">
                        <img class="event-img"
                            src="{{ asset('assets/blog_image_thumbnails') }}/{{ $item->blog_thumbnail }}"
                            alt="User Image">
                    </a>
                </h2>
            </td>
            <td><a href="{{ route('view_blogs', ['article_name' => $item->blog_slug]) }}">{{ substr($item->blog_name, 0, 21) }}</a></td>
            <td>{{ $item->blogCategory[0]['category_name'] }}</td>
            <td>
                <h2 class="table-avatar">
                    <a class="avatar avatar-sm me-2 cursor-arrow">
                        <img class="avatar-img"
                            src="{{ asset('assets/profile_image') }}/{{ $item->author->profile_image }}"
                            alt="User Image">
                    </a>

                    <a class="cursor-arrow">{{ $item->author->name }} <br>
                        <span
                            class="link-primary cursor-arrow">#GOC{{ str_pad($item->blog_author_id, 6, '0', STR_PAD_LEFT) }}</span></a>


                </h2>
            </td>
            {{-- <td>21 Mar 2024,<br> 10:30 AM</td> --}}
            <td>{{ $item->blogs_publish_dt }}</td>
            <td>
                <div class="mb-1 ms-1 cursor-pointer " data-bs-toggle="modal" data-id="{{ $item->blog_id }}"
                    onclick="viewEndorsementsListShow(event,{{ $item->blog_id }})">
                    <div class="user-guest-pills d-flex align-items-center">
                        @php
                            $endorsers = $item->latestEndorsers;
                            $c = 1;
                        @endphp
                        @foreach ($endorsers as $endorser)
                            <div class="user-guest">
                                @if ($endorser->profile_image)
                                    <img class="guest-profile" id="guest{{ $c }}"
                                        src="{{ asset('assets/profile_image/' . $endorser->profile_image) }}"
                                        alt="" title="{{ $endorser->name }}">
                                @else
                                    <img class="guest-profile" id="guest{{ $c }}"
                                        src="{{ asset('assets-frontend/img/no-photo-available-icon.png') }}"
                                        alt="" title="{{ $endorser->name }}">
                                @endif
                                <span
                                    class="fs-12 text-center text-muted">
                                    {{-- {{ \Illuminate\Support\Str::limit($endorser->name, 10) }} --}}
                                </span>
                            </div>
                            @php
                                $c = $c + 1;
                            @endphp
                        @endforeach

                        @if (count($endorsers) > 3)
                            <div class="guest-number text-muted w-600 fs-12 mt-1">
                                <span>+{{ count($endorsers) - 3 }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </td>

            <td>
                <span class="badge badge-xs p-2 badge-soft-green inline-flex align-items-center"><i
                        class="fa fa-circle me-1 fs-7"></i>Invited To Endorse</span>

            </td>
            <td>
                <div class="d-flex align-items-center  gap-2 justify-content-evenly">
                    No Action
                </div>
            </td>
        </tr>
    @empty
    @endforelse
@endif
