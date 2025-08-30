<div class="sign-up-header">
    <div class="container">
        <div class="row sign-up-header-content">
            <div class="col-lg-12 d-flex align-items-end justify-content-between">
                <div class="header-logo">
                    <a href="{{ route('Index') }}"><img class="width-200" src="{{ asset('img/uplogobackground.png') }}" alt="logo"></a>
                </div>
                <a href="{{ route('Index') }}"><i class="fa fa-home fs-1 p-1"></i></a>
            </div>
        </div>
    </div>
</div>















{{-- <nav class="custom-navbar navbar navbar-expand-lg sticky-top no-logo">
    <div class="container">
        <!-- Start Navbar Brand-->
        <a class=" navbar-brand pe-3 pe-sm-4 py-0" href="{{ route('Index') }}">
            <img class="logo-dark" src={{ asset('img/uplogobackground.png') }} alt="logo" />
            <img class="logo-white" src={{ asset('img/uplogobackground.png') }} alt="" />
        </a>
        <!-- End Navbar Brand-->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Start Navbar Collapse Header -->
            <ul class="navbar-nav ms-auto me-0" style="margin: 0 0 0 3rem">
                <li class="nav-item">
                    <a href="{{ route('Index') }}" class="btn btn-primary ms-2 ms-lg-2" id="subscriptionBtn"
                        style="margin-left: 2rem">
                        <i class="fa-solid fa-house"></i>
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>
<!-- /.End of navbar -->
<div class="modal" id="commingSoon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered  modal-lg">
        <div class="modal-content">
            <div class="modal-body">
                <div class="container11">
                    <div class="wrapper11">
                        <div class="content11">
                            <h1>We're Coming Soon</h1>
                            <p>Perfect and awesome to present your future product or service.<br>Hooking audience
                                attention is all in the opener.</p>
                            <a href="#" class="btn2" data-bs-dismiss="modal">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('afterLogin').addEventListener('mouseenter', function() {
        // this.querySelector('i').classList.remove('fa-chevron-up');
        // this.querySelector('i').classList.add('fa-chevron-down');
        console.log(this);
        this.querySelector('.sub-arrow').classList.add('rotate-180');
        this.querySelector('.sub-arrow').classList.add('color-ws');
    });

    document.getElementById('afterLogin').addEventListener('mouseleave', function() {
        // this.querySelector('i').classList.remove('fa-chevron-down');
        // this.querySelector('i').classList.add('fa-chevron-up');
        this.querySelector('.sub-arrow').classList.remove('rotate-180');
    });
</script>
 --}}
