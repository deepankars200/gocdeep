@extends('frontend.layout.master_layout2')
@section('main-content')
    <div class="container-fluid success-message-container ">
        <div class="success-message">
            <svg viewBox="0 0 76 76" class="success-message__icon icon-checkmark">
                <circle cx="38" cy="38" r="36" />
                <path fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"
                    stroke-miterlimit="10" d="M17.7,40.9l10.9,10.9l28.7-28.7" />
            </svg>
            <h1 class="success-message__title">Thank You. Payment Successful Processed.
            </h1>
            <div class="success-message__content">
                <h5>Order Is Confirmed.
                </h5>
                <p>Your Order No. ##3333 has been successfully placed.
                    You can also track all order related information from your Customer dashboard.
                </p>
                <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                    <a data-aos="fade-up" data-aos-duration="1800" href="#"
                        class="default-btn icon aos-init aos-animate">
                        <i class="fa fa-shopping-bag fs-12"></i>
                        Continue Shopping
                    </a>
                    <a data-aos="fade-up" data-aos-duration="1800" href="index.html"
                        class="default-btn icon aos-init aos-animate">
                        <i class="bx bx-home-circle"></i>
                        Home Page
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function PathLoader(el) {
            this.el = el;
            this.strokeLength = el.getTotalLength();

            // set dash offset to 0
            this.el.style.strokeDasharray =
                this.el.style.strokeDashoffset = this.strokeLength;
        }
        PathLoader.prototype._draw = function(val) {
            this.el.style.strokeDashoffset = this.strokeLength * (1 - val);
        }

        PathLoader.prototype.setProgress = function(val, cb) {
            this._draw(val);
            if (cb && typeof cb === 'function') cb();
        }

        PathLoader.prototype.setProgressFn = function(fn) {
            if (typeof fn === 'function') fn(this);
        }

        var body = document.body,
            svg = document.querySelector('svg path');

        if (svg !== null) {
            svg = new PathLoader(svg);

            setTimeout(function() {
                document.body.classList.add('active');
                svg.setProgress(1);
            }, 200);
        }

        document.addEventListener('click', function() {

            if (document.body.classList.contains('active')) {
                document.body.classList.remove('active');
                svg.setProgress(0);
                return;
            }
            document.body.classList.add('active');
            svg.setProgress(1);
        });
    </script>
@endsection
