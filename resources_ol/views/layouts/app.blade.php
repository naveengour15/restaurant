<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>ChaloOnline</title>
        <link rel="icon" type="image/png" href="img/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="img/favicon.svg" />
        <link rel="shortcut icon" href="img/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png" />
        <link rel="manifest" href="img/site.webmanifest" />
        <link rel="stylesheet" href="css/animate.min.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" />
        <link rel="stylesheet" href="css/swiper-bundle.min.css" />

        <link rel="stylesheet" href="style.css" />
    </head>
    <body>
        <div class="top_head">
            <div class="innerwrapper">
                <!-- Navbar -->
                <nav class="navbar" id="navbar">
                    <div class="logo">
                        <a href="index.html"><img src="img/logo.png" alt="logo" /></a>
                    </div>
                    <div class="hamburger">
                        <img id="hamburgerIcon" src="img/menu.png" alt="Menu" />
                    </div>
                    <div class="nav-links" id="navLinks">
                        <a href="aboutus.html">About Us</a>
                        <a href="whyus.html">Why Us</a>
                        <a href="Pricing.html">Pricing</a>

                        <div class="dropdown-services-wrapper">
                            <a href="#" class="dropdown-services-toggle">Services</a>
                            <div class="dropdown-services-menu">
                                <a href="Electronics.html">Electronics App </a>
                                <a href="Groceries.html">Groceries App </a>
                                <a href="Restaurant.html">Restaurant App</a>
                            </div>
                        </div>
                        <a href="{{ route('free.trial') }}" class="free-trial"><li>Free Trial</li></a>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Hero Section -->
        <div class="fixed-hero-wrapper">
            <section class="hero-section">
                <div class="innerwrapper">
                    <div class="hero-container">
                        <div class="text-column">
                            <button class="btn btn-secondary pro-btn">
                                <span>Become a pro </span>
                                <img src="img/magic.png" alt="" />
                            </button>

                            <h1>
                                Aapki dukan sirf shutter se nhi <br />
                                <span class="highlight">app se bhi khulegi.</span>
                            </h1>
                            <p>Level up your business with Chalo Online your complete e-commerce toolkit to sell smarter, manage faster, and grow bigger.</p>
                            <a href="{{ route('free.trial') }}" class="btn btn-primary start-btn">Start Building →</a>
                        </div>
                        <div class="image-column">
                            <div class="texteffect">
                                <label> <span class="typing"></span></label>
                            </div>
                            <img src="img/store.png" alt="Store Graphic" class="hero-img" />
                            <!-- <div class="icon-bottom"><img src="img/store_user.png" alt=""></div> -->
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Scrollable Content -->

        <!-- All other sections go here (Why Choose, Products, Video, Pricing, Footer) -->
        <!-- <section class="why-choose-section"> -->
        <!-- content -->
        <!-- </section> -->
        <!-- other sections -->

        <!-- Why Choose Section -->

        <div class="scrollable-content">
            <section class="why-choose-section">
                <div class="innerwrapper">
                    <div class="why-choose-container">
                        <div class="why-choose-left">
                            <div><img src="img/storeTop.png" alt="Mobile App" class="mobile-img" /></div>
                            <div class="Shutter">
                                <div class="center-img"><img src="img/center.png" alt="Mobile App" class="mobile-img1" /></div>
                                <div class="box"><h1>Apka Shutter ab kabhi jhukega nahi salaaaa..</h1></div>
                            </div>
                        </div>
                        <div class="why-choose-right">
                            <h2>Why Choose <span class="highlight">ChaloOnline</span></h2>
                            <p>
                                We understand the challenges of running an online business,<br />
                                and we're here to make it easier. With ChaloOnline, you get:
                            </p>
                            <ul class="feature-list">
                                <li><i class="bi bi-check-circle-fill"></i> DIY setup - No tech team required</li>
                                <li><i class="bi bi-check-circle-fill"></i> 24/7 Online</li>
                                <li><i class="bi bi-check-circle-fill"></i> Scalability</li>
                                <li><i class="bi bi-check-circle-fill"></i> Marketing Assistance</li>
                                <li><i class="bi bi-check-circle-fill"></i> Website + App</li>
                                <li><i class="bi bi-check-circle-fill"></i> The ultimate solution for your business</li>
                                <li><i class="bi bi-check-circle-fill"></i> Easy platform without complex process</li>
                                <!-- <li><i class="bi bi-check-circle-fill"></i> The ultimate solution for your business </li> -->
                                <!-- <li><i class="bi bi-check-circle-fill"></i> Quickest</li> -->
                                <!-- <li><i class="bi bi-check-circle-fill"></i>Affordable for all type of businesses</li> -->
                            </ul>
                            <button class="btn btn-primary">Explore More</button>
                        </div>
                    </div>
                </div>
                <div class="why-choose-hide">
                    <div><img src="img/storeTop.png" alt="Mobile App" class="mobile-img" /></div>
                    <div class="center-img"><img src="img/center.png" alt="Mobile App" class="mobile-img1" /></div>

                    <div class="box"><h1>Apka Shutter ab kabhi jhukega nahi salaaaa..</h1></div>
                </div>
            </section>
            <!-- Products Section -->
            <section class="section">
                <div class="innerwrapper">
                    <h2 class="reveal">Our Products</h2>
                    <p class="reveal">
                        We understand the challenges of running an online business,<br />
                        and we're here to make it easier. With ChaloOnline, you've got it all.
                    </p>

                    <div class="btn-group reveal">
                        <div class="pro_box_new">
                            <button class="active">Electronics App</button>
                            <button>Groceries App</button>
                            <button>Restaurant App</button>
                        </div>
                    </div>

                    <div class="wrapper">
                        <!-- Left Part: App Image -->
                        <div class="card reveal pro_imleft">
                            <img src="img/product.png" alt="App Preview" />
                        </div>

                        <!-- Middle Part: Services -->
                        <div class="card dark-card reveal productbx_offer">
                            <h3>Services We Offer</h3>
                            <ul class="features-list">
                                <li><i class="bi bi-check-circle-fill"></i>eCommerce Store Setup</li>
                                <li><i class="bi bi-check-circle-fill"></i>Product & Inventory Management</li>
                                <li><i class="bi bi-check-circle-fill"></i>Payment & Checkout Solutions</li>
                                <li><i class="bi bi-check-circle-fill"></i>Marketing & SEO Tools</li>
                                <li><i class="bi bi-check-circle-fill"></i>Analytics & Reporting</li>
                            </ul>
                            <a href="#" class="btn btn-primary cta-button">Explore More</a>
                        </div>

                        <!-- Right Part: App Features -->
                        <div class="card blue-card reveal productbx_offer productbx_offernopb">
                            <h3>App Features</h3>
                            <ul class="features-list">
                                <li><i class="bi bi-check-circle-fill"></i> 24/7 Support</li>
                                <li><i class="bi bi-check-circle-fill"></i> Easy mobile-based setup</li>
                                <li><i class="bi bi-check-circle-fill"></i> DIY Store Setup</li>
                                <li><i class="bi bi-check-circle-fill"></i> Order Management</li>
                                <li><i class="bi bi-check-circle-fill"></i> Product Management</li>
                                <li><i class="bi bi-check-circle-fill"></i> Affordable for all type of businesses</li>
                            </ul>
                            <div class="cta-banner">Pura hoga sapna jab, online dukaan hoga apna tab</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Video Section -->
            <!--section class="video-section">
        <div class="innerwrapper">
            <div class="text-content reveal">
                <div class="heading">Watch Tutorial    <div><img src="img/Vector 8.png" alt=""></div></div>
             
                <div class="subheading">
                    We understand the challenges of running an online business, and
                    we're here to make it easier. With ChaloOnline, you get
                </div>
            </div>

            <div class="video-container reveal">
                <div class="play-button" onclick="playVideo()">
                    <i class="bi bi-play-fill"></i>
                </div>
                <video id="demoVideo" poster="img/videoimg.png">
                    <source src="img/video.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </section-->

            <!-- Pricing Section -->
            <section class="pricing-section">
                <div class="innerwrapper">
                    <div class="top-content">
                        <div class="header-text reveal">
                            <h2>Pricing Models</h2>
                            <p>
                                We understand the challenges of running an online business, and we're<br />
                                here to make it easier. With ChaloOnline, you get:
                            </p>
                        </div>
                        <div class="toggle-switch reveal">
                            <button class="toggle-btn active">Monthly</button>
                            <button class="toggle-btn">Yearly</button>
                        </div>
                    </div>

                    <div class="pricing-container">
                        <div class="pricing-card reveal">
                            <div class="flex">
                                <h3>Basic</h3>
                                <h2>₹ 999<span>/month</span></h2>
                            </div>

                            <ul>
                                <li><i class="bi bi-check-circle-fill"></i> White Labeled App</li>
                                <li><i class="bi bi-check-circle-fill"></i>White Labeled Website</li>
                                <li><i class="bi bi-check-circle-fill"></i> Inventory Management</li>
                                <li><i class="bi bi-check-circle-fill"></i>Invoice Generation</li>
                                <li><i class="bi bi-check-circle-fill"></i>Product Library Access</li>
                                <li><i class="bi bi-check-circle-fill"></i>One Time Yearly Upgrade</li>
                                <li><i class="bi bi-check-circle-fill"></i>24/7 Whatsapp Support</li>
                            </ul>

                            <button class="btn btn-primary choose-btn">Ye wala?</button>
                        </div>

                        <div class="pricing-card reveal">
                            <div class="flex">
                                <h3>Advanced</h3>
                                <h2>₹ 1199<span>/month</span></h2>
                            </div>
                            <ul>
                                <li><i class="bi bi-check-circle-fill"></i> Brand Specific App</li>
                                <li><i class="bi bi-check-circle-fill"></i>Inventory Management</li>
                                <li><i class="bi bi-check-circle-fill"></i>Invoice Generation</li>
                                <li><i class="bi bi-check-circle-fill"></i>Product Library Access</li>
                                <li><i class="bi bi-check-circle-fill"></i> Four Customizations</li>
                                <li><i class="bi bi-check-circle-fill"></i>Three Yearly Upgrade</li>
                                <li><i class="bi bi-check-circle-fill"></i>Third Party Payment Gateway at 3%</li>
                                <li><i class="bi bi-check-circle-fill"></i> 24/7 Whatsapp Support</li>
                            </ul>

                            <button class="btn btn-primary choose-btn">Ye wala?</button>
                        </div>

                        <div class="pricing-card reveal">
                            <div class="flex">
                                <h3>Premium</h3>
                                <h2>₹ 1599<span>/month</span></h2>
                            </div>
                            <ul>
                                <li><i class="bi bi-check-circle-fill"></i> Brand Specific App</li>
                                <li><i class="bi bi-check-circle-fill"></i> Brand Specific Website</li>
                                <li><i class="bi bi-check-circle-fill"></i> Inventory Management</li>
                                <li><i class="bi bi-check-circle-fill"></i> Invoice Generation</li>
                                <li><i class="bi bi-check-circle-fill"></i> Product Library Access</li>
                                <li><i class="bi bi-check-circle-fill"></i> 10+ Customizations</li>
                                <li><i class="bi bi-check-circle-fill"></i> Eight Yearly Upgrade</li>
                                <li><i class="bi bi-check-circle-fill"></i> Third Party Payment Gateway at 2%</li>
                                <li><i class="bi bi-check-circle-fill"></i> Brand Email</li>
                                <li><i class="bi bi-check-circle-fill"></i> 24/7 Whatsapp Support</li>
                            </ul>
                            <button class="btn btn-primary choose-btn">Ye wala?</button>
                        </div>
                    </div>
                </div>
                <div class="cta-bar reveal">
                    Ab aap bhi bhid ka hissa nhi,<br />
                    online dukaan ka kissa banenge
                </div>
            </section>

            <!--  -->
            <!--  -->

            <!-- <div class="slidercard">
    <section class="">
      <div class="innerwrapper">
        <div class="testimonial_title">
      <h2>Team</h2>
      <p>Over 1000+ people trust us. ChaloOnline supports you to grow together</p>
    </div>
    </div>
     
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
        
          <div class="swiper-slide">
            <div class="testimonial-card">
              <img src="img/Rectangle 17599.png" alt="Person 1">
              <h4>Vipul Sharma | CEO</h4>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="testimonial-card">
              <img src="img/Rectangle 17597.png" alt="Person 2">
              <h4>Sandeesh Dua | PQR Store</h4>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="testimonial-card">
              <img src="img/Rectangle 17599.png" alt="Person 3">
              <h4>Vipul Sharma | CEO</h4>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="testimonial-card">
              <img src="img/Rectangle 17597.png" alt="Person 4">
              <h4>Sandeesh Dua | PQR Store</h4>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="testimonial-card">
              <img src="img/Rectangle 17599.png" alt="Person 5">
              <h4>Vipul Sharma | CEO</h4>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="testimonial-card">
              <img src="img/Rectangle 17597.png" alt="Person 6">
              <h4>Sandeesh Dua | PQR Store</h4>
            </div>
          </div>
        </div>
  
       
      </div>
    </section>
  
  
  </div> -->

            <!--  -->
            <!-- / -->

            <div class="circle">
                <section class="innerwrapper">
                    <div class="faq-title">
                        <h2>Frequently Asked Questions</h2>
                        <p>Over 1000+ people trust us, ChaloOnline support you to grow together</p>
                    </div>

                    <div class="faq-content">
                        <div class="faq-left">
                            <div class="faq-box active">
                                <div class="faq-question">
                                    <span>1. What is Chalo Online?</span>
                                    <i class="bi bi-dash"></i>
                                </div>
                                <div class="faq-answer">
                                    Chalo Online is an easy-to-use e-commerce platform that helps local shop owners create their own website and app to sell online — without coding or technical skills.
                                </div>
                            </div>

                            <div class="faq-box">
                                <div class="faq-question">
                                    <span>2. Who can use Chalo Online? </span>
                                    <i class="bi bi-plus"></i>
                                </div>
                                <div class="faq-answer">
                                    Any local shopkeeper — grocery store, restaurant, electronics retailer, or more — who wants to take their business online can use Chalo Online.
                                </div>
                            </div>

                            <div class="faq-box">
                                <div class="faq-question">
                                    <span>3. Do I need a developer to set up my store? </span>
                                    <i class="bi bi-plus"></i>
                                </div>
                                <div class="faq-answer">
                                    No. Chalo Online is 100% DIY (Do It Yourself). You can create your website and app from your mobile — no technical help needed.
                                </div>
                            </div>

                            <div class="faq-box">
                                <div class="faq-question">
                                    <span>4. Is there a mobile app for shop owners? </span>
                                    <i class="bi bi-plus"></i>
                                </div>
                                <div class="faq-answer">
                                    Yes! You get an admin app to manage products, orders, payments, and everything else easily from your phone.
                                </div>
                            </div>

                            <div class="faq-box">
                                <div class="faq-question">
                                    <span>5. Can I take orders on WhatsApp? </span>
                                    <i class="bi bi-plus"></i>
                                </div>
                                <div class="faq-answer">
                                    Yes. Your store link and products can be shared on WhatsApp. Customers can place orders and contact you directly through WhatsApp.
                                </div>
                            </div>
                        </div>

                        <div class="faq-right">
                            <div class="logo_circleiconperan">
                                <div class="logo_circleicon"><img src="img/logo_icon.png" alt="Cart Icon" /></div>
                            </div>
                            <div class="cta-card">
                                <h2>Get Started Today</h2>
                                <p>DIGITIZE. SELL. GROW WITH CHALO ONLINE</p>
                                <a href="#">Join the march of e-business that trust<b> Chaloonline </b>to power their eCommerce success.</a>
                                <span>🚀 Start your free trial now & launch your store in minutes!</span><br />
                                <a href="{{ route('free.trial') }}" target="_blank">
                                    <button class="btn">Start Now</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!--  -->

            <!-- Footer -->
            <footer>
                <div class="innerwrapper">
                    <div class="footer-container">
                        <!-- Logo + About -->
                        <div class="footer-column">
                            <div class="footer-logo">
                                <a href="#"><img src="img/logo.png" alt="" /></a>
                            </div>
                            <p class="footer-text">
                                Chalo Online – Helping local retailers go digital with ease. Whether you run a kirana shop, a restaurant, or an electronics store, we’ve got the tools to bring your business online in just a few clicks.
                            </p>
                        </div>

                        <!-- Development Services -->
                        <div class="footer-column">
                            <div class="footer-heading">Services</div>
                            <ul class="footer-links">
                                <li><a href="#">CRM Services</a></li>
                                <li><a href="#">Analytics & Performance Reports</a></li>
                                <li><a href="#">Restaurant Ordering System</a></li>
                                <li><a href="#">Branding & Marketing Customization</a></li>
                                <li><a href="#">Paid Ads Promotion (Google, Facebook, Instagram)</a></li>
                            </ul>
                        </div>

                        <!-- Solutions -->
                        <div class="footer-column">
                            <div class="footer-heading">Solutions</div>
                            <ul class="footer-links">
                                <li><a href="#">Online Store Setup</a></li>
                                <li><a href="#">POS & Billing Integration</a></li>
                                <li><a href="#">Inventory Management</a></li>
                                <li><a href="#">Mobile App for Your Store</a></li>
                                <li><a href="#">Marketing and Branding Support</a></li>
                            </ul>
                        </div>

                        <!-- Industries -->
                        <div class="footer-column">
                            <div class="footer-heading">Industries</div>
                            <ul class="footer-links">
                                <li><a href="#">Retail</a></li>
                                <!-- <li><a href="#">App Development</a></li> -->
                                <li><a href="#">E-commerce </a></li>
                                <li><a href="#">Grocery </a></li>
                                <li><a href="#">Electronics</a></li>
                            </ul>
                        </div>

                        <!-- Contact Info -->
                        <div class="footer-column">
                            <div class="footer-heading">Get in touch</div>
                            <div class="footer-social">
                                <a href="https://www.instagram.com/chaloonline.in?igsh=MTR3M2V3Z3l6dDcyNw=="><img src="img/in.png" alt="" /></a>
                                <a href="https://wa.me/+919009231633"> <img src="img/what.png" alt="" /></a>
                                <a href="https://www.linkedin.com/company/chalo-onilne/"><img src="img/link.png" alt="" /></a>
                                <a href="#"> <img src="img/tw (1).png" alt="" /></a>
                                <!-- <a href="#"><i class="bi bi-facebook"></i></a> -->
                                <!-- <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a> -->
                            </div>
                            <div class="footer-contact">support@chaloonline.in</div>
                            <div class="footer-contact">+91 900 923 1633</div>
                        </div>
                    </div>

                    <!-- Bottom Copyright -->
                    <div class="footer-bottom">
                        <div>© 2025 Chaloonline. All rights reserved.</div>
                        <div>
                            <a href="PrivacyPolicy.html">Privacy Policy</a>
                            <a href="TermsConditions.html">Terms & Conditions</a>
                            <a href="disclaimer.html">Disclaimer</a>
                            <a href="SiteMap.html">Site Map</a>
                        </div>
                    </div>
                </div>
            </footer>
            <a href="#" class="chat_support"><img src="img/chat_support.png" alt="" /></a>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
        <script src="js/index.js"></script>


        <script type="module">
  // Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/11.10.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/11.10.0/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyBLUSEw3a3wolQv0pDuIncxwlASUEHuwqs",
    authDomain: "chalo-online-ecommerce-a90e8.firebaseapp.com",
    projectId: "chalo-online-ecommerce-a90e8",
    storageBucket: "chalo-online-ecommerce-a90e8.firebasestorage.app",
    messagingSenderId: "1072709812623",
    appId: "1:1072709812623:web:c67857ab3e120e44740bfa",
    measurementId: "G-CVTDYXCGMW"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  //const analytics = getAnalytics(app);

  const messaging = firebase.messaging();


// Check if token is already sent to server
    function isTokenSentToServer() {
    return window.localStorage.getItem('fcmTokenSent') === '1';
    }

    function setTokenSentToServer(sent) {
    window.localStorage.setItem('fcmTokenSent', sent ? '1' : '0');
    }

    messaging.requestPermission()
    .then(() => messaging.getToken())
    .then((token) => {
    if (!isTokenSentToServer()) {
        // Send token to Laravel
        fetch("{{ route('save.fcm.token', ['domain' => request()->route('domain')]) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ token: token })
        })
        .then(() => {
        setTokenSentToServer(true);
        });
    }
    });

</script>

    </body>
</html>
