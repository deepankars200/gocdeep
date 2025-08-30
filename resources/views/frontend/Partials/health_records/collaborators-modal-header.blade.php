<div class="d-flex align-items-center justify-content-start gap-3">

    <div class="rounded-circle p-2" style="background-color: #F7DDDE;">
        <img src="{{ asset('assets-frontend/img/cancellation-title-icon.svg') }}" height="40" width="40"
            alt="title icon">
    </div>
    <div class="">
        <h2 class="mb-0"> All Collaborators </h2>
        <span class="text-muted fs-13">Total Collaborators: {{$collaborators->count()}}</span>
    </div>
</div>
