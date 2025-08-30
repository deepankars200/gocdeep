

<!-- Footer Main -->
<footer class="footer-main">
    <div class="container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-lg-3 footer-section">
                <img src="{{ asset('assets-frontend/img/New Goc Logo White .png') }}" alt="GodsOwnChild Logo" class="goc-logo">
                <div class="contact-info">
                    <p>One Life Technology Pvt Ltd.</p>
                    <p>1124 Sai Complex, 3rd Lane, ITER College Road, Bhubaneswar - 751030.</p>
                    <p><i class="bx bx-phone"></i> (+91) 8220041504</p>
                    <p><i class="bx bx-envelope"></i> support@godsownchild.com</p>
                </div>
                <div class="footer-social">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-instagram"></i></a>
                    <a href="#"><i class="fa fa-youtube"></i></a>
                </div>
            </div>

            <!-- Top Links -->
            <div class="col-lg-3 footer-section">
                <h3 class="footer-title">Top Links</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('about_us') }}">About Us</a></li>
                    <li><a href="{{ route('coming_soon_page_p') }}">Products</a></li>
                    <li><a href="{{ route('homepage_artical') }}">Articles</a></li>
                    <li><a href="{{ route('coming_soon_page_e') }}">Events</a></li>
                    <li><a href="{{ route('homepage_resources') }}">Resources</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>

            <!-- Collaborate -->
            <div class="col-lg-3 footer-section">
                <h3 class="footer-title">Collaborate</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('coming_soon_page_e') }}">Join The Community</a></li>
                    <li><a href="{{ route('coming_soon_page_e') }}">For Parents</a></li>
                    <li><a href="{{ route('coming_soon_page_e') }}">For Professionals</a></li>
                    <li><a href="{{ route('coming_soon_page_e') }}">For Businesses</a></li>
                    <li><a href="{{ route('coming_soon_page_e') }}">Publish Stories</a></li>
                    <li><a href="{{ route('health_forum') }}">Join Discussions</a></li>
                </ul>
            </div>

            <!-- Help & Support -->
            <div class="col-lg-3 footer-section">
                <h3 class="footer-title">Help & Support</h3>
                <ul class="footer-links">
                    <li><a href="#">Track Orders</a></li>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="{{ route('payments') }}">Payments</a></li>
                    <li><a href="{{ route('cancellation_returns') }}">Cancellation & Returns</a></li>
                    <li><a href="#">Report Infringement</a></li>
                    <li><a href="{{ route('homepage_contact') }}">Contact Us</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row">
                <div class="col-12 text-center">
                    <p>© 2024 GodsOwnChild - All Rights Reserved | 
                        <a href="{{ route('homepage_privacy') }}">Privacy</a> | 
                        <a href="{{ route('homepage_termconditions') }}">Terms & Conditions</a> | 
                        <a href="https://www.quacklabs.in" target="_blank">Powered by Quacklabs</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Go Top Button -->
<div class="go-top">
    <i class='bx bx-chevrons-up'></i>
</div>

<!-- Scripts -->
<script src="{{ asset('assets-frontend/js/jquery-3.5.1.min.js') }}"></script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-FZ1TH942C5"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'G-FZ1TH942C5');
</script>

<!-- Newsletter Subscription Script -->
<script>
    function isValidEmail(email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#submitBtnForEmailSubscription').on('click', function(e) {
            e.preventDefault();
            let showMessage = $('#showMessage');
            if ($('#emailInput').val() == "") {
                Snackbar.show({
                    text: 'Please Enter Email To Subscribe',
                    pos: 'bottom-center'
                });
                $('#emailInput').focus();
            } else if (!isValidEmail($('#emailInput').val())) {
                Snackbar.show({
                    text: 'Please Enter a Valid Email Address',
                    pos: 'bottom-center'
                });
                $('#emailInput').focus();
            } else {
                $(this).prop('disabled', true).html('<div class="spinner-border spinner-border-sm" role="status"></div>');
                
                $.ajax({
                    url: '{{ route('check_email_exist') }}',
                    type: 'POST',
                    data: { email: $('#emailInput').val() },
                    success: function(response) {
                        if (response.status == 200) {
                            var formData = new FormData($('#subscriptionForm')[0]);
                            $.ajax({
                                url: '{{ route('sub_by_email') }}',
                                type: 'POST',
                                data: formData,
                                processData: false,
                                contentType: false,
                                success: function(response) {
                                    if (response.status == 200) {
                                        showMessage.text('Thank you. You have Subscribed').removeClass('d-none').addClass('d-block');
                                    } else if (response.status == 300) {
                                        showMessage.text('Try After Some Time').removeClass('d-none').addClass('d-block');
                                    }
                                    setTimeout(() => showMessage.addClass('d-none'), 4000);
                                    $('#emailInput').val('');
                                    $('#submitBtnForEmailSubscription').prop('disabled', false).text('Subscribe');
                                }
                            });
                        } else if (response.status == 400) {
                            showMessage.text('Email already exists').removeClass('d-none').addClass('d-block');
                            setTimeout(() => showMessage.addClass('d-none'), 4000);
                            $('#submitBtnForEmailSubscription').prop('disabled', false).text('Subscribe');
                        }
                    }
                });
            }
        });
    });
</script>

<!-- Tawk.to Script -->
<script type="text/javascript">
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/67a2fe4d825083258e102a92/1ijab2ogg';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
</script>
