<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="src/reka_logo-removebg-preview.png">
  <title>Raka Restaurant - About Us</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS Animation -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="about.css">
</head>

<body>
  <!-- Header / Navbar -->
  <header>
    <nav data-aos="fade-down" >
      <a href="home.php" class="logo">
        <img src="./src/reka_logo-removebg-preview.png" alt="Raka Restaurant Logo" />
        <span style="color: #ff8c00;">Raka Restaurant</span>
      </a>
      <div class="nav-links" id="navLinks">
        <ul>
           <li><a href="home.php"  data-aos="fade-down" data-aos-delay="200">Home</a></li>
                <li><a href="about.php"  class="active" data-aos="fade-down" data-aos-delay="300">About Us</a></li>
                <li><a href="ambiences.php"  data-aos="fade-down" data-aos-delay="400">Ambiences</a></li>
                <li><a href="ourdishes.php"  data-aos="fade-down" data-aos-delay="500">Our Dishes</a></li>
                <li><a href="contact.php"  data-aos="fade-down" data-aos-delay="600">Contact</a></li>
        </ul>
      </div>
      <button class="mobile-menu-button" id="mobileMenuButton">
        <i class="fas fa-bars"></i>
      </button>
    </nav>
  </header>

  <main>
    <section class="hero">
      <!-- Background Video -->
      <video autoplay muted loop class="hero-video">
        <source src="./src/aboutvideo_pic.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>

      <div class="hero-content" data-aos="zoom-in">
        <h1>Raka Restaurant</h1>
        <p class="tagline" data-aos="fade-up" data-aos-delay="300">"Your Perfect Spot to Dine & Unwind"</p>
        <a href="contact.php" class="cta-button" data-aos="fade-up" data-aos-delay="600">Reserve a Table</a>
      </div>
    </section>
  </main>



  <!-- About Section -->
  <section id="about" class="content-section">
    <div class="container" data-aos="fade-up" data-aos-duration="1200">
      <h2 class="section-title" data-aos="fade-down" data-aos-delay="200">About Raka Restaurant</h2>
      <div class="about-content">
        <div class="about-image" data-aos="fade-right" data-aos-delay="300">
          <img src="./src/about_pic.jpeg" alt="The warm and inviting kitchen of Raka Restaurant" />
        </div>
        <div class="about-text" data-aos="fade-right" data-aos-delay="500">
          <h3>A Tradition of Taste & Togetherness</h3>
          <p>
            Welcome to <strong>Raka Restaurant</strong>, where we blend traditional recipes with a modern
            touch to create an unforgettable dining experience. Our journey began with a simple mission: to
            be the perfect spot for our community to dine, unwind, and create lasting memories.
          </p>
          <p>
            We believe in using the freshest local ingredients to craft authentic dishes that delight the
            senses. From our live kitchen to our welcoming dhaba setup, every detail is designed to make you
            feel at home.
          </p>
          <a href="contact.html" class="btn" data-aos="zoom-in" data-aos-delay="700">Get in Touch</a>
        </div>
      </div>
    </div>
</section>





<section id="about" class="content-section">
    <div class="container">
      <h2 class="section-title">Why Choose Raka?</h2>
      <div class="values-grid">
        <div class="value-card" data-aos="fade-up">
          <i class="fas fa-leaf"></i>
          <h4>Fresh Ingredients</h4>
          <p>We use only the freshest local produce to ensure every bite bursts with flavor.</p>
        </div>
        <div class="value-card" data-aos="fade-up" data-aos-delay="200">
          <i class="fas fa-utensils"></i>
          <h4>Authentic Recipes</h4>
          <p>Rooted in tradition, our dishes are passed down through generations with love.</p>
        </div>
        <div class="value-card" data-aos="fade-up" data-aos-delay="400">
          <i class="fas fa-smile"></i>
          <h4>Warm Hospitality</h4>
          <p>Our team ensures that you feel at home the moment you step inside.</p>
        </div>
      </div>
    </div>
</section>


  
<!-- ========== Behind the Scenes / Gallery ========== -->
  <section class="gallery-section content-section">
    <div class="container">
      <h2 class="section-title" data-aos="fade-up">Behind the Scenes</h2>
      <div class="gallery-grid">
        <div class="gallery-item"><img src="./src/Behind1_pic.jpeg" alt="Chef at work" data-aos="flip-right">
          <div class="caption">Chef at work</div>
        </div>
        <div class="gallery-item"><img src="./src/Behind2_pic.jpeg" alt="Fresh ingredients" data-aos="flip-right">
          <div class="caption">Fresh ingredients</div>
        </div>
        <div class="gallery-item"><img src="./src/Behind3_pic.jpeg" alt="Restaurant ambience" data-aos="flip-right">
          <div class="caption">Restaurant ambience</div>
        </div>
        <div class="gallery-item"><img src="./src/Behind4_pic.jpg" alt="Cooking in action" data-aos="flip-right">
          <div class="caption">Cooking in action</div>
        </div>
      </div>
    </div>
  </section>




  <!-- ========== Testimonials ========== -->
  <!-- Owl Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

  <!-- Testimonials Section -->
  <section class="testimonials-section content-section">
    <div class="container">
      <h2 class="section-title">What Our Guests Say</h2>
      <div class="owl-carousel testimonials-carousel">
        <div class="testimonial">
          <p>"The food feels like home – warm, authentic, and full of love!"</p>
          <h4>- Priya K.</h4>
        </div>
        <div class="testimonial">
          <p>"Absolutely the best dining experience. The staff were amazing."</p>
          <h4>- Ankit R.</h4>
        </div>
        <div class="testimonial">
          <p>"I travel miles just to taste their signature butter chicken!"</p>
          <h4>- Meera S.</h4>
        </div>
        <div class="testimonial">
          <p>"Wonderful ambiance and hospitality, I’ll definitely come again."</p>
          <h4>- Ravi T.</h4>
        </div>
      </div>
    </div>
  </section>



  <!-- ========== Sustainability Promise ========== -->
  <section class="sustainability-section content-section">
    <div class="container">
      <h2 class="section-title" data-aos="fade-down">Our Promise</h2>
      <div class="sustainability-grid">
        <div class="sustain-card" data-aos="fade-up">
          <i class="fas fa-seedling"></i>
          <h4>Fresh & Local</h4>
          <p>We source ingredients from local farmers, ensuring freshness and community support.</p>
        </div>
        <div class="sustain-card" data-aos="fade-up" data-aos-delay="200">
          <i class="fas fa-recycle"></i>
          <h4>Eco-Friendly</h4>
          <p>Our packaging is 100% biodegradable and eco-conscious.</p>
        </div>
        <div class="sustain-card" data-aos="fade-up" data-aos-delay="400">
          <i class="fas fa-heart"></i>
          <h4>Healthy Choices</h4>
          <p>We prioritize balanced, healthy meals without compromising taste.</p>
        </div>
      </div>
    </div>
  </section>




  <!-- Footer -->
  <footer class="site-footer" data-aos="fade-up" data-aos-duration="1200">
    <div class="footer-container">
      <div class="footer-column about-column" data-aos="fade-right" data-aos-delay="200">
        <a href="home.html" class="footer-logo">
          <img src="./src/reka_logo-removebg-preview.png" alt="Raka Restaurant Logo" />
          <span style="color: #ff8c00;">Raka Restaurant</span>
        </a>
        <p class="footer-tagline">Your perfect spot to dine & unwind with family and friends.</p>
      </div>

      <div class="footer-column" data-aos="zoom-in" data-aos-delay="400">
        <h3>Quick Links</h3>
        <ul class="footer-links">
          <li><a href="about.php">About Us</a></li>
          <li><a href="ambiances.php">Ambiences</a></li>
          <li><a href="ourdishes.php">Our Dishes</a></li>
          <li><a href="contact.php">Contact Us</a></li>
          <li><a href="#reservation">Reserve a Table</a></li>
        </ul>
      </div>

      <div class="footer-column" data-aos="zoom-in" data-aos-delay="600">
        <h3>Contact Us</h3>
        <ul class="contact-details">
          <li><i class="fas fa-map-marker-alt"></i><span>123 Food Street, Madurai, India</span></li>
          <li><i class="fas fa-phone"></i><span>+91 98765 43210</span></li>
          <li><i class="fas fa-envelope"></i><span>contact@rakarestaurant.com</span></li>
        </ul>
      </div>

      <div class="footer-column" data-aos="fade-right" data-aos-delay="800">
        <h3>Opening Hours</h3>
        <ul class="opening-hours">
          <li>Mon - Fri: <span>11:00 AM - 10:00 PM</span></li>
          <li>Sat - Sun: <span>10:00 AM - 11:30 PM</span></li>
        </ul>
        <div class="social-links">
          <a href="https://web.whatsapp.com/" target="_blank"><i class="fab fa-whatsapp"></i></a>
          <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
          <a href="https://www.instagram.com/raka_restaurant_/"><i class="fab fa-instagram"></i></a>
          <a href="https://x.com/login"><i class="fab fa-x-twitter"></i></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2025 Raka Restaurant. All Rights Reserved.</p>
    </div>
  </footer>

<!-- Back to Top Button -->
<button id="backToTop"><i class="fas fa-arrow-up"></i></button>














<script>
// Get the button
const backToTopBtn = document.getElementById("backToTop");

// Show button after scrolling 200px
window.onscroll = function () {
    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        backToTopBtn.style.display = "flex";
    } else {
        backToTopBtn.style.display = "none";
    }
};

// Scroll to top smoothly
backToTopBtn.onclick = function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
};
</script>





  <!-- AOS Script -->
  
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
    duration: 800, // Animation duration in ms
    once: true   // Only animate once per element
  });
  </script>    
  
<script>
    // Mobile Menu Toggle
    const mobileMenuButton = document.getElementById("mobileMenuButton");
    const navLinks = document.getElementById("navLinks");
    const navItems = navLinks.querySelectorAll("a"); // all links inside nav

    // Toggle menu on hamburger click
    mobileMenuButton.addEventListener("click", () => {
      navLinks.classList.toggle("active");
    });

    // Close menu when any link is clicked
    navItems.forEach(link => {
      link.addEventListener("click", () => {
        navLinks.classList.remove("active");
      });
    });
  </script>


  <!-- jQuery + Owl Carousel JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

  <script>
    $(document).ready(function () {
      $(".testimonials-carousel").owlCarousel({
        loop: true,
        margin: 20,
        nav: false,          // ❌ no arrows
        dots: false,         // ❌ no dots
        autoplay: true,      // ✅ auto play
        autoplayTimeout: 3000, // 3 seconds per slide
        autoplayHoverPause: false, // keep sliding even on hover
        mouseDrag: false,    // ❌ no drag
        touchDrag: false,    // ❌ no swipe
        pullDrag: false,     // ❌ no pull
        responsive: {
          0: { items: 1 },
          768: { items: 1 },
          1024: { items: 1 }
        }
      });
    });
  </script>
</body>

</html>