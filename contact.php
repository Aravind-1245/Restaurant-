<?php
   
    include 'connect.php';
    $swal = '';
    if(isset($_POST['submit'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $phonenumber=$_POST['phonenumber'];
        $message=$_POST['message'];
        

        $sql="insert into `contactdetails` (name, email, phonenumber, message) values('$name', '$email', '$phonenumber', '$message')";
        $result=mysqli_query($con,$sql);
        if($result){
            $swal = "success";
        }else{
            $swal = "error";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="src/reka_logo-removebg-preview.png">
    <title>Raka Restaurant - Contact</title>
    <!-- font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- SWEEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- custom css -->
    <link rel="stylesheet" href="contact.css">
    

</head>

<body>

<header>
    <nav data-aos="fade-down">
        <a href="home.php" class="logo">
            <img src="./src/reka_logo-removebg-preview.png" alt="Raka Restaurant Logo">
            <span style="color: #ff8c00;">Raka Restaurant</span>
        </a>
        <div class="nav-links" id="navLinks">
            <ul>
                <li><a href="home.php"  data-aos="fade-down" data-aos-delay="200">Home</a></li>
                <li><a href="about.php"  data-aos="fade-down" data-aos-delay="300">About Us</a></li>
                <li><a href="ambiences.php"  data-aos="fade-down" data-aos-delay="400">Ambiences</a></li>
                <li><a href="ourdishes.php"  data-aos="fade-down" data-aos-delay="500">Our Dishes</a></li>
                <li><a href="contact.php" class="active" data-aos="fade-down" data-aos-delay="600">Contact</a></li>
            </ul>
        </div>
        <button class="mobile-menu-button" id="mobileMenuButton" data-aos="fade-right">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
</header>

  <main>
    <section class="hero">
      <!-- Background Video -->
      <video autoplay muted loop class="hero-video">
        <source src="./src/ambience_video.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>

      <div class="hero-content" data-aos="zoom-in">
        <h1>Raka Restaurant</h1>
        <p class="tagline" data-aos="fade-up" data-aos-delay="300">"Your Perfect Spot to Dine & Unwind"</p>
        <a href="#contact" class="cta-button" data-aos="fade-up" data-aos-delay="600">Reserve a Table</a>
      </div>
    </section>
  </main>

  



<section id="contact" class="content-section" data-aos="fade-up">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down" data-aos-delay="200">Get In Touch</h2>
        <div class="contact-wrapper">

            <!-- Contact Info -->
            <div class="contact-info" data-aos="fade-right">
                <h3 data-aos="fade-up" data-aos-delay="400">Contact Information</h3>
                <p data-aos="fade-up" data-aos-delay="500">Have a question or want to book a table? Reach out to us! We're here to help make your dining
                    experience perfect.</p>
                <ul class="contact-details-list">
                    <li data-aos="fade-up" data-aos-delay="600">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>K. Pudur, Madurai, Tamil Nadu</span>
                    </li>
                    <li data-aos="fade-up" data-aos-delay="700">
                        <i class="fas fa-phone"></i>
                        <span>+91 89250 05816</span>
                    </li>
                    <li data-aos="fade-up" data-aos-delay="800">
                        <i class="fas fa-envelope"></i>
                        <span>contact@rakarestaurant.com</span>
                    </li>
                </ul>
                <div class="contact-map" data-aos="zoom-in" data-aos-delay="900">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d125761.32422037233!2d78.0526715694389!3d9.91782672155639!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b00c58461e46987%3A0x112a73e86366874b!2sMadurai%2C%20Tamil%20Nadu!5e0!3m2!1sen!2sin!4v1678886543210!5m2!1sen!2sin"
                        width="500" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form" data-aos="fade-right" data-aos-delay="400">
                <h3 data-aos="fade-up" data-aos-delay="500">Send Us a Message</h3>
                <form action="#" method="POST">
                    <div class="form-group" data-aos="fade-up" data-aos-delay="600">
                        <input type="text" name="name" id="name" required placeholder="Your Name">
                    </div>
                    <div class="form-group" data-aos="fade-up" data-aos-delay="700">
                        <input type="email" name="email" id="email" required placeholder="Your Email">
                    </div>
                    <div class="form-group" data-aos="fade-up" data-aos-delay="800">
                        <input type="text" name="phonenumber" id="subject" required placeholder="Phone Number">
                    </div>
                    <div class="form-group" data-aos="fade-up" data-aos-delay="900">
                        <textarea name="message" id="message" rows="5" required placeholder="Your Message"></textarea>
                    </div>
                    <button type="submit" name="submit" class="btn" data-aos="zoom-in" data-aos-delay="1000">Send Message</button>
                </form>
            </div>

        </div>
    </div>

    <?php if($swal == "success"): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Message Submited successfully'
            });
        </script>
    <?php elseif($swal == "error"): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Failed to insert data'
            });
        </script>
    <?php endif; ?>
</section>






    

    














<footer class="site-footer" data-aos="fade-up">
    <div class="footer-container">
        
        <div class="footer-column about-column" data-aos="fade-right" data-aos-delay="200">
            <a href="home.html" class="footer-logo">
                <img src="./src/reka_logo-removebg-preview.png" alt="Raka Restaurant Logo">
                <span style="color: #ff8c00;">Raka Restaurant</span>
            </a>
            <p class="footer-tagline">Your perfect spot to dine & unwind with family and friends.</p>
        </div>

        <div class="footer-column" data-aos="zoom-in" data-aos-delay="400">
            <h3>Quick Links</h3>
            <ul class="footer-links">
                <li><a href="about.php">About Us</a></li>
                <li><a href="ambiences.php">Ambiences</a></li>
                <li><a href="ourdishes.php">Our Dishes</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="contact.php">Reserve a Table</a></li>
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
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/raka_restaurant_/"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-x-twitter"></i></a>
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

<!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
    duration: 800, // Animation duration in ms
    once: true   // Only animate once per element
  });
  </script>    
  
  
  <script>
    // Slideshow
const slideshow = document.querySelector(".slideshow");
const images = ["src/dish1.jpeg", "src/dish2.jpeg", "src/dish3.jpeg"];
let index = 0;

function changeBackground() {
  slideshow.style.backgroundImage = `url('${images[index]}')`;
  slideshow.classList.add("fade");
  setTimeout(() => slideshow.classList.remove("fade"), 1000);
  index = (index + 1) % images.length;
}

changeBackground();
setInterval(changeBackground, 5000);
  </script>
  
  
  
  <script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const navLinks = document.getElementById('navLinks');
        
        // This is your existing code to open/close the menu with the button
        mobileMenuButton.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        // --- ADD THIS NEW CODE ---
        // Get all the links inside the navigation menu
        const allNavLinks = document.querySelectorAll('.nav-links a');

        // Add a click listener to each link
        allNavLinks.forEach(link => {
            link.addEventListener('click', () => {
                // When a link is clicked, remove the 'active' class to hide the menu
                navLinks.classList.remove('active');
            });
        });
        // --- END OF NEW CODE ---
    });
</script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <script>

        // Owl Carousel Initialization
        $(document).ready(function () {
            $(".owl-carousel").owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            });
        });
        // Add this inside your $(document).ready(function () { ... });

        // Magnific Popup Initialization for INLINE content
        $('.owl-carousel').magnificPopup({
            delegate: 'a.popup-link', // the selector for the clickable element
            type: 'inline',
            preloader: true,
            autoplay: true,
            removalDelay: 300,
            mainClass: 'mfp-fade' // Adds a fade-in animation
        });
    </script>


</body>

</html>