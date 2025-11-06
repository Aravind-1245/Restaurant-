<?php
    include 'connect.php'; // Connect to the database

    // Fetch all ambience details from the database
    $sql = "SELECT * FROM `ambiencedetails` ORDER BY id";
    $result = mysqli_query($con, $sql);

    $ambiences = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $ambiences[] = $row;
        }
    }
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="src/reka_logo-removebg-preview.png">
    <title>Raka Restaurant - Our Ambiences</title>
    <!-- font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    
    <!-- custom css -->
    <link rel="stylesheet" href="ambiences.css">
    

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
          <li><a href="home.php" data-aos="fade-down" data-aos-delay="200">Home</a></li>
          <li><a href="about.php" data-aos="fade-down" data-aos-delay="300">About Us</a></li>
          <li><a href="ambiances.php" class="active" cdata-aos="fade-down" data-aos-delay="400">Ambiences</a></li>
          <li><a href="ourdishes.php" data-aos="fade-down" data-aos-delay="500">Our Dishes</a></li>
          <li><a href="contact.php" data-aos="fade-down" data-aos-delay="600">Contact</a></li>
        </ul>
      </div>
      <button class="mobile-menu-button" id="mobileMenuButton" data-aos="fade-right">
        <i class="fas fa-bars"></i>
      </button>
    </nav>
  </header>

  

  <main>
    <section class="hero">
        <video autoplay muted loop playsinline class="hero-video">
            <source src="./src/ambience_video.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <div class="hero-content" data-aos="zoom-in">
            <h1>Raka Restaurant</h1>
            <p class="tagline" data-aos="fade-up" data-aos-delay="300">"Your Perfect Spot to Dine & Unwind"</p>
            <a href="contact.php" class="cta-button" data-aos="fade-up" data-aos-delay="600">Reserve a Table</a>
        </div>
    </section>
</main>








               
          



<section id="ambiances-carousel" class="content-section-dark" data-aos="fade-up" data-aos-delay="200">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down">Our Ambiences</h2>
        
        <?php if (!empty($ambiences)): ?>
        <div class="owl-carousel owl-theme">
            <?php foreach ($ambiences as $ambience): ?>
            <div class="ambiance-item">
                <a href="#popup-<?php echo htmlspecialchars($ambience['id']); ?>" class="popup-link">
                    <img src="<?php echo htmlspecialchars($ambience['image_path']); ?>" alt="<?php echo htmlspecialchars($ambience['name']); ?>">
                    <div class="ambiance-caption"><?php echo htmlspecialchars($ambience['name']); ?></div>
                </a>
                <div id="popup-<?php echo htmlspecialchars($ambience['id']); ?>" class="popup-description mfp-hide">
                    <h2><?php echo htmlspecialchars($ambience['name']); ?></h2>
                    <p><?php echo htmlspecialchars($ambience['description']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <p style="text-align:center;">No ambiences have been added yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php 
    // Loop through the ambiences in pairs to create the alternating layout
    for ($i = 0; $i < count($ambiences); $i += 2): 
        $ambience1 = $ambiences[$i];
        $ambience2 = isset($ambiences[$i + 1]) ? $ambiences[$i + 1] : null; // Check if the second item in the pair exists
        $section_class = ($i / 2) % 2 == 1 ? 'about-section reverse' : 'about-section';
?>
<section class="<?php echo $section_class; ?>" data-aos="zoom-in" data-aos-delay="200">
    <div class="<?php echo ($section_class == 'about-section reverse') ? 'about-left-text' : 'about-left'; ?>">
        <?php if ($section_class == 'about-section reverse'): ?>
            <h1><?php echo htmlspecialchars($ambience1['name']); ?></h1>
            <p><?php echo htmlspecialchars($ambience1['description']); ?></p>
            <?php if ($ambience2): ?>
                <h1 style="margin-top: 20px;"><?php echo htmlspecialchars($ambience2['name']); ?></h1>
                <p><?php echo htmlspecialchars($ambience2['description']); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <div class="image-card"><img src="<?php echo htmlspecialchars($ambience1['image_path']); ?>" alt="<?php echo htmlspecialchars($ambience1['name']); ?>"></div>
            <?php if ($ambience2): ?>
                <div class="image-card"><img src="<?php echo htmlspecialchars($ambience2['image_path']); ?>" alt="<?php echo htmlspecialchars($ambience2['name']); ?>"></div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div class="<?php echo ($section_class == 'about-section reverse') ? 'about-right-img' : 'about-right'; ?>">
        <?php if ($section_class == 'about-section reverse'): ?>
            <div class="image-card"><img src="<?php echo htmlspecialchars($ambience1['image_path']); ?>" alt="<?php echo htmlspecialchars($ambience1['name']); ?>"></div>
            <?php if ($ambience2): ?>
                <div class="image-card"><img src="<?php echo htmlspecialchars($ambience2['image_path']); ?>" alt="<?php echo htmlspecialchars($ambience2['name']); ?>"></div>
            <?php endif; ?>
        <?php else: ?>
            <h1><?php echo htmlspecialchars($ambience1['name']); ?></h1>
            <p><?php echo htmlspecialchars($ambience1['description']); ?></p>
            <?php if ($ambience2): ?>
                <h1 style="margin-top: 20px;"><?php echo htmlspecialchars($ambience2['name']); ?></h1>
                <p><?php echo htmlspecialchars($ambience2['description']); ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php endfor; ?>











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