@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="content content-space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-9">
                    <form action="profile-settings.html">
                        <!-- Profile Image Upload Section -->
                        <div class="card mb-4 p-4 text-center shadow-sm">
                            <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 200px;">
                                <div class="upload-icon-container position-relative">
                                    <div class="upload-icon-square position-relative rounded-circle shadow-lg d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: #f8f9fa;">
                                        <i class="fa-solid fa-file-image fa-3x text-primary"></i>
                                    </div>
                                    <input type="file" class="upload-icon-input position-absolute top-0 start-0 opacity-0 w-100 h-100 cursor-pointer">
                                </div>
                                <h5 class="mt-3">Profile Image</h5>
                                <div class="d-flex align-items-center justify-content-center">
                                    <label class="btn btn-outline-primary me-2">
                                        Upload New
                                        <input type="file" class="upload" hidden>
                                    </label>
                                    <a href="#" class="btn btn-outline-danger">Remove</a>
                                </div>
                                <small class="form-text text-muted mt-2">Your Image should be below 4 MB. Accepted formats: jpg, png, svg</small>
                            </div>
                        </div>

                        <!-- Information Section -->
                        <div class="mb-4">
                            <h5>Information</h5>
                        </div>
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-wrap">
                                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-wrap">
                                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-wrap">
                                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-wrap">
                                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-wrap">
                                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="form-wrap">
                                            <label class="form-label">Blood Group <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="mb-4">
                            <h5>Address</h5>
                        </div>
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-lg-12">
                                        <div class="form-wrap">
                                            <label class="form-label">Address <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-wrap">
                                            <label class="form-label">City <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-wrap">
                                            <label class="form-label">State <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-wrap">
                                            <label class="form-label">Country <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-wrap">
                                            <label class="form-label">Pincode <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Save Button Section with Extra Bottom Space -->
                        <div class="text-end mb-5">
                            <a href="#" class="btn btn-secondary me-2">Cancel</a>
                            {{-- <button type="submit" class="btn btn-primary">Save Changes</button> --}}
                            <a href="{{route('consultation_page')}}" class="btn btn-primary">Save Changes</a>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    
</script>
@endsection
