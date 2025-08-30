@php
    $count = ($currentPage - 1) * $resourceData->perPage() + 1;
    // $count = 1;
@endphp

@foreach ($resourceData as $item)
    @php
    // dd($item);
        $getResCategoryName = explode(',', getResCategoryNameForFrontend($item->res_category_id));
        $text = strip_tags(html_entity_decode($item->res_description));
        $res_desc = strlen($text) > 130 ? substr($text, 0, 129) . '...' : $text;
        $file_size_mb = number_format($item->file_size, 3);

        $datetime = new DateTime($item->res_publish_dt);
        $date = $datetime->format("d M Y"); 
        $time = $datetime->format("H:i A");

        // $timeComponents = explode(':', $item->res_update_time);
        // $hour = $timeComponents[0];
        // $minute = $timeComponents[1];
        // $ampm = substr($timeComponents[2], -2);
        // $dateWithoutTime = \DateTime::createFromFormat('Y-m-d', $item->res_publish_dt)->format('d M Y');
        $getName = get_contributer_name($item->res_contributor);
    @endphp
    <div class="resource-card bg-white rounded-3 shadow-sm mb-3" style="transition: transform 0.2s ease, box-shadow 0.2s ease; border: 1px solid rgba(0,0,0,0.08);">
        <div class="row g-0 p-2 p-lg-3">
            <div class="col-lg-2 d-flex justify-content-center align-items-center mb-2 mb-lg-0">
                <div class="card-img-wrapper rounded-3 overflow-hidden" style="width: 100%; max-width: 180px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <img src="{{ asset('assets/resource_image') }}/{{ $item->res_thumbnail }}" alt="" class="w-100 h-100" style="object-fit: cover; aspect-ratio: 1;">
                </div>
            </div>
            <div class="col-lg-7 px-lg-3">
                <div class="resource-card-desc">
                    <div class="resources-crad-head mb-2">
                        <h4 class="mb-1 fw-semibold" style="color: #2c3e50; font-size: 1.25rem; line-height: 1.4;">
                            {{ strlen($item->res_title) > 40 ? substr($item->res_title, 0, 40) . '...' : $item->res_title }}
                        </h4>
                        <div class="d-flex gap-1 align-items-center justify-content-start flex-wrap mb-2">
                            @php
                                $count = 0;
                                $maxToShow = 2;
                                $totalCategories = count($getResCategoryName);
                            @endphp
                            @foreach ($getResCategoryName as $index => $categoryName)
                                @if ($count < $maxToShow)
                                    <span class="common-pills2 mt-0 px-2 py-0" style="background: rgba(0,102,204,0.1); color: #0066cc; font-size: 0.75rem; border-radius: 12px;">{{ $categoryName }}</span>
                                    @php
                                        $count++;
                                    @endphp
                                @endif
                            @endforeach
                            @if ($totalCategories > $maxToShow)
                                <span class="resource-count-pill mb-0 px-1 py-0" style="background: rgba(0,0,0,0.05); color: #666; font-size: 0.75rem; border-radius: 12px;">+{{ $totalCategories - $maxToShow }}</span>
                            @endif
                        </div>
                        <p class="text-muted mb-0" style="font-size: 0.95rem; line-height: 1.6;">{{ $res_desc }}</p>
                    </div>
                    <div class="resource-specs d-flex flex-wrap align-items-center gap-3" style="font-size: 0.9rem;">
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-save" style="color: #0066cc;"></i>
                            <span>{{ $file_size_mb }}MB</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-file" style="color: #0066cc;"></i>
                            <span class="text-capitalize">{{ $item->file_type }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-user-o" style="color: #0066cc;"></i>
                            <span>{{ $getName }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-calendar" style="color: #0066cc;"></i>
                            <span>{{ $date }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted">
                            <i class="fa fa-clock-o" style="color: #0066cc;"></i>
                            <span>{{ $time }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 download-resource d-flex gap-1 justify-content-evenly align-items-end">
                <p><span id="downloadCount">{{ $item->download_count }}</span> downloads</p>
                {{-- <a href="{{route('resources_details')}}" --}}
                <a href="{{route('resources_details', ['resources_name' => $item->res_slug])}}"
                    {{-- @if (!Auth::user()) class="default-btn notLoggedIn"
                    @else
                    data-file="{{ $item->file }}"
                    {{-- data-filename="{{ $item->res_file_name }}" data-res-id ="{{ $item->res_id }}" --}}
                    class="default-btn download-btn" 
                    {{-- @endif --}}
                    >
                    <i class="fa fa-file"></i> View Details
                </a>
            </div>
        </div>
    </div>

    @php
        $count++;
    @endphp
@endforeach

<style>
.resource-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
}

.default-btn:hover {
    background: #0052a3 !important;
}

@media (max-width: 991.98px) {
    .resource-card .row {
        padding: 0.75rem !important;
    }
    
    .resource-specs {
        margin-top: 0.75rem;
    }
    
    .col-lg-3 {
        border-top: 1px solid rgba(0,0,0,0.08);
        padding-top: 0.75rem;
        margin-top: 0.75rem;
        align-items: center !important;
    }
    
    .download-count {
        text-align: center !important;
    }
    
    .default-btn {
        width: 100% !important;
    }
}
</style>
