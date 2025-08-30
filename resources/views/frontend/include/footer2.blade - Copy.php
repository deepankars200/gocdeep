
 <footer class="footer-area">
     <div class="footer-top ptb-70 ">
         <div class="container-fluid">
             <div class="row">
                 <div class="col-lg-3 col-md-12 col-sm-12 pt-30 ps-0">
                     <div class="footer-logo">
                         <a href="{{ route('Index') }}"><img class="width-125"
                                 src="{{ asset('assets-frontend/img/New Goc Logo White .png') }}" alt=""></a>

                     </div>
                     <div class="textwidget white-color pe-2">
                         <p class="w-600 ">One Life Technology Pvt Ltd.</p>
                         <p class="mt-0">1124 Sai Complex, 3rd Lane, ITER College Road,
                             Bhubaneswar - 751030.</p>
                         <ul class="address-widget mt-3">
                             <li class="d-flex"><i class="bx bx-phone"></i>
                                 <div class="desc">
                                     <a href="tel:+12 345 678 999">(+91) 8220041504</a>
                                 </div>
                             </li>
                             <li>
                                 <i class="bx bx-envelope"></i>
                                 <div class="desc">
                                     <a href="mailto:hello@example.com">support@godsownchild.com</a>
                                 </div>
                             </li>
                         </ul>
                         <ul class="footer-social my-1 pt-1">
                             <li>
                                 <a href="#"><span><i class="fa fa-facebook"></i></span></a>
                             </li>
                             <li>
                                 <a href="#"><span id="twitterhu"><i class="fa fa-twitter"></i></span></a>
                             </li>
                             <li>
                                 <a href="#"><span><i class="fa fa-linkedin"></i></span></a>
                             </li>
                             <li>
                                 <a href="#"><span><i class="fa fa-instagram"></i></span></a>
                             </li>
                             {{-- <li>
                                 <a href="#"><span><i class="fa fa-youtube-play"></i></span></a>
                             </li>
                             <li>
                                 <a href="#"><span><i class="fa fa-pinterest-p"></i></span></a>
                             </li> --}}
                         </ul>

                     </div>
                 </div>
                 <div class="col-lg-2 col-md-12 col-sm-12 pt-30">
                     <div class="footer-menu pl-50">
                         <h3 class="footer-title">Top Links</h3>
                         <ul class="site-map">
                             <li><a href="{{ route('about_us') }}">About Us</a></li>
                             <li><a href="{{ route('coming_soon_page_p') }}">Products</a></li>
                             <li><a href="{{ route('homepage_artical') }}">Articles</a></li>
                             <li><a href="{{ route('coming_soon_page_e') }}">Events</a></li>
                             <li><a href="{{ route('homepage_resources') }}">Resources</a></li>
                             <li><a href="#">Careers</a></li>
                         </ul>
                     </div>
                 </div>
                 <div class="col-lg-2 col-md-12 col-sm-12 pt-30">
                     <h3 class="footer-title">Collaborate</h3>
                     <ul class="site-map">
                         <li><a href="{{ route('coming_soon_page_e') }}">Join The Community
                             </a></li>
                         <li><a href="{{ route('coming_soon_page_e') }}">For Parents
                             </a></li>

                         <li><a href="{{ route('coming_soon_page_e') }}">For Professionals
                             </a></li>
                         <li><a href="{{ route('coming_soon_page_e') }}">For Businesses
                             </a></li>
                         <li><a href="{{ route('coming_soon_page_e') }}">Publish Stories
                             </a></li>
                         <li><a href="{{ route('health_forum') }}">Join Discussions
                             </a></li>



                     </ul>
                 </div>
                 <div class="col-lg-2 col-md-12 col-sm-12 pt-30">
                     <h3 class="footer-title">Help & Support</h3>
                     <ul class="site-map">
                         <li><a href="#">Track Orders
                             </a></li>
                         <li><a href="#">Help Center
                             </a></li>
                         <li><a href="{{ route('payments') }}">Payments</a></li>
                         <li><a href="{{ route('cancellation_returns') }}">Cancellation & Returns
                             </a></li>
                         <li><a href="#">Report Infringement
                             </a></li>
                         <li><a href="{{ route('homepage_contact') }}">Contact Us
                             </a></li>


                     </ul>
                 </div>
                 <div class="col-lg-3 col-md-12 col-sm-12 pt-30 pe-0">
                     <h3 class="footer-title">Don't Miss Out</h3>
                     <p class="my-3uykkl;; fs-11">Subscribe and Stay updated</p>
                     <ul class="site-map">
                         <div class="blog-details-right-area  ">
                             <div class="blog-widget blog-widget2 search-widget aos-init aos-animate" data-aos="fade-up"
                                 data-aos-duration="800">
                                 <form class="search-form search-form1" method="POST" id="subscriptionForm">
                                     @csrf
                                     <input type="search" id="emailInput" name="subEmail"
                                         class="form-control form-control1" placeholder="Enter your email">
                                     <button type="button" id="submitBtnForEmailSubscription">
                                         <a>
                                             <i class="fa fa-long-arrow-right"></i></a>
                                     </button>
                                 </form>
                             </div>
                         </div>
                         <span class="text-white d-none" id="showMessage">Thank you. You have Subscribed</span>
                         <p class="">Get inspired with tips and resources for your special needs journey!</p>

                         <h3 class="got-suggestion pt-3">Got Suggestions? <a href="{{ route('homepage_contact') }}"
                                 id="lets-connect">Let's Talk</a></h3>
                     </ul>
                 </div>
             </div>
         </div>
     </div>
     <div class="footer-bottom">
         <div class="container-fluid">
             <div class="row y-middle">
                 <div class="col-lg-4 text-lg-end text-center order-last">

                 </div>
                 <div class="col-lg-8 ps-0">
                     <div class="copyright text-lg-start text-center d-flex flex-wrap link-effect">
                         <p class="mr-3">© 2024 GodsOwnChild - All Rights Reserved |</p>
                         <p><a href="{{ route('homepage_privacy') }}">Privacy |</a></p>
                         <p><a href="{{ route('homepage_termconditions') }}">Terms & Conditions |</a></p>
                         <p><a href="https://www.quacklabs.in" target="_blank">Powered by Quacklabs</a></p>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!-- End Footer Area -->

 <!-- Start Go Top Area -->
 <div class="go-top">
     <i class='bx bx-chevrons-up'></i>
 </div>
 <!-- End Go Top Area -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-FZ1TH942C5"></script>
 <script src="{{ asset('assets-frontend/js/jquery-3.5.1.min.js') }}"></script>
 <script>
     window.dataLayer = window.dataLayer || [];

     function gtag() {
         dataLayer.push(arguments);
     }
     gtag('js', new Date());

     gtag('config', 'G-FZ1TH942C5');
 </script>
 <!--Start of Tawk.to Script-->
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
 <!--End of Tawk.to Script-->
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
                 $(e.target).text("");
                 $(e.target).attr('disabled', true);
                 $(e.target).html(
                     '<div class="spinner-border spinner-border-sm" role="status"></div>.'
                 );
                 $.ajax({
                     url: '{{ route('check_email_exist') }}',
                     type: 'POST',
                     data: {
                         email: $('#emailInput').val()
                     },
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
                                         showMessage.text(
                                                 'Thank you. You have Subscribed'
                                             ).removeClass('d-none')
                                             .addClass('d-block');
                                     } else if (response.status == 300) {
                                         showMessage.text('Try After Some Time')
                                             .removeClass('d-none').addClass(
                                                 'd-block');
                                     }
                                     setTimeout(() => showMessage.addClass(
                                         'd-none'), 4000);
                                     $('#emailInput').val('')
                                     $(e.target).text("");
                                     $(e.target).attr('disabled', false);
                                     console.log(e.target);
                                     $(e.target).html(`<a>
                                             <i class="fa fa-long-arrow-right"></i></a>`);
                                 }
                             });
                         } else if (response.status == 400) {
                             showMessage.text('Email already exists').removeClass('d-none')
                                 .addClass('d-block');
                             setTimeout(() => showMessage.addClass('d-none'), 4000);
                             $(e.target).attr('disabled', false);
                             $(e.target).html(`<a>
                                             <i class="fa fa-long-arrow-right"></i></a>`);
                         }

                     }
                 });
             }
         })
     });
 </script>
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-FZ1TH942C5"></script>
 <script>
     window.dataLayer = window.dataLayer || [];

     function gtag() {
         dataLayer.push(arguments);
     }
     gtag('js', new Date());

     gtag('config', 'G-FZ1TH942C5');
 </script>
