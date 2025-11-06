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
    
    // --- NEW: LOGIC TO FETCH MENU ITEMS ---
    $menu_sql = "SELECT * FROM `menudetails` ORDER BY category, id";
    $menu_result = mysqli_query($con, $menu_sql);

    $menu_items = [
        'Starters' => [],
        'Main Dishes' => [],
        'Desserts' => []
    ];

    if ($menu_result) {
        while ($row = mysqli_fetch_assoc($menu_result)) {
            if (array_key_exists($row['category'], $menu_items)) {
                $menu_items[$row['category']][] = $row;
            }
        }
    }
?>










<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="src/reka_logo-removebg-preview.png">
    <title>Raka Restaurant - Your Perfect Spot to Dine & Unwind</title>
    <!-- font link -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <!-- SWEEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- custom css -->
    <link rel="stylesheet" href="home.css">
    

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
                <li><a href="home.php" class="active" data-aos="fade-down" data-aos-delay="200">Home</a></li>
                <li><a href="about.php"  data-aos="fade-down" data-aos-delay="300">About Us</a></li>
                <li><a href="ambiences.php"  data-aos="fade-down" data-aos-delay="400">Ambiences</a></li>
                <li><a href="ourdishes.php"  data-aos="fade-down" data-aos-delay="500">Our Dishes</a></li>
                <li><a href="contact.php"  data-aos="fade-down" data-aos-delay="600">Contact</a></li>
            </ul>
        </div>
        <button class="mobile-menu-button" id="mobileMenuButton" data-aos="fade-right">
            <i class="fas fa-bars"></i>
        </button>
    </nav>
</header>

  <main>
    <section class="hero">
      <div class="hero-content" data-aos="zoom-in">
        <h1>Raka Restaurant</h1>
        <p class="tagline" data-aos="fade-up" data-aos-delay="300">"Your Perfect Spot to Dine & Unwind"</p>
        <a href="#contact" class="cta-button" data-aos="fade-up" data-aos-delay="600">Reserve a Table</a>
      </div>
    </section>
 
<section id="about" class="content-section">
    <div class="container" data-aos="fade-up">
        <h2 class="section-title" data-aos="fade-down" data-aos-delay="200">About Raka Restaurant</h2>
        <div class="about-content">
            <div class="about-image" data-aos="fade-right">
                <img src="./src/about_pic.jpeg" alt="The warm and inviting kitchen of Raka Restaurant">
            </div>
            <div class="about-text" data-aos="fade-right">
                <h3>A Tradition of Taste & Togetherness</h3>
                <p>Welcome to <strong>Raka Restaurant</strong>, where we blend traditional recipes with a modern
                    touch to create an unforgettable dining experience. Our journey began with a simple mission: to
                    be the perfect spot for our community to dine, unwind, and create lasting memories.</p>
                <p>We believe in using the freshest local ingredients to craft authentic dishes that delight the
                    senses. From our live kitchen to our welcoming dhaba setup, every detail is designed to make you
                    feel at home.</p>
                <a href="#contact" class="btn" data-aos="zoom-in">Get in Touch</a>
            </div>
        </div>
        
    </div>
     <div class="container" data-aos="fade-up" data-aos-duration="1200">
                    <!-- Main About -->
                    <!-- Grand Opening -->
                    <div class="grand-opening" data-aos="fade-up" data-aos-delay="200">
                        <h3>We’ve Just Begun Our Journey!</h3>
                        <p>
                            The first month of <strong>Raka Restaurant</strong> has been an exciting ride.
                            We are still learning, growing, and shaping our dream into reality — and we want you to be
                            part of
                            it.
                        </p>
                    </div>

                    <!-- Invitation -->
                    <div class="about-invitation" data-aos="fade-up" data-aos-delay="400">
                        <img src="./src/pic1.jpeg" alt="Happy family dining at Raka">
                        <div class="invitation-text">
                            <h3>Be Part of Our Story</h3>
                            <p>
                                Every guest who visits us in these early days is helping us build something special.
                                Your feedback and support inspire us to keep improving every single day.
                            </p>

                            <p>
                                In these first steps of our journey, every smile, every shared meal,
                                and every kind word from you means the world to us.
                                Together, we’re not just building a restaurant — we’re building a community.
                            </p>

                            <a href="#contact" class="btn">Join Us</a>
                        </div>
                    </div>

                    <!-- Future Promise -->
                    <div class="about-dream">
                        <h3>Growing With You</h3>
                        <div class="dream-list">
                            <div class="dream-item" data-aos="zoom-in" data-aos-delay="100">
                                <img src="./src/pic3.jpeg" alt="Fresh Ingredients">
                                <p>Always fresh, locally sourced ingredients</p>
                            </div>
                            <div class="dream-item" data-aos="zoom-in" data-aos-delay="100">
                                <img src="./src/pic4.jpeg" alt="Chef Cooking">
                                <p>Innovative dishes with a modern twist</p>
                            </div>
                            <div class="dream-item" data-aos="zoom-in" data-aos-delay="100">
                                <img src="./src/kudil_pic.jpeg" alt="Restaurant Ambiance">
                                <p>Cozy ambiance for family & friends</p>
                            </div>
                            <div class="dream-item" data-aos="zoom-in" data-aos-delay="100">
                                <img src="./src/pic2.jpeg" alt="Happy Customers">
                                <p>Building a community, one plate at a time</p>
                            </div>
                        </div>
                    </div>
                </div>
</section>

<section id="ambiences" class="content-section-dark" data-aos="fade-up">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down">Our Ambiences</h2>
        <div class="owl-carousel owl-theme">

            <div class="ambiance-item" data-aos="zoom-in">
                <a href="#dhaba-popup" class="popup-link">
                    <img src="./src/Dhaba_pic.jpg" alt="Dhaba Style Setup">
                    <div class="ambiance-caption">Dhaba Style Setup</div>
                </a>
                <div id="dhaba-popup" class="popup-description mfp-hide">
                        <h2>Authentic Dhaba Vibe</h2>
                        <p>Experience the charm of a roadside dhaba with rustic decor, charpai seating, and a vibrant
                            atmosphere. Perfect for a hearty meal with friends.</p>
                    </div>
            </div>

            <div class="ambiance-item" data-aos="zoom-in" >
                <a href="#kitchen-popup" class="popup-link">
                    <img src="./src/livekitchen_pic.jpg" alt="Live Kitchen">
                    <div class="ambiance-caption">Live Kitchen</div>
                </a>
                <div id="kitchen-popup" class="popup-description mfp-hide">
                        <h2>Theatrical Live Kitchen</h2>
                        <p>Watch our master chefs in action as they prepare your meal with flair and passion. Our open
                            kitchen brings the energy and aroma of cooking right to your table.</p>
                    </div>

            </div>

            <div class="ambiance-item" data-aos="zoom-in">
                <a href="#kudil-popup" class="popup-link">
                    <img src="./src/kudil_pic.jpeg" alt="Kudil Setup">
                    <div class="ambiance-caption">Kudil Setup</div>
                </a>
                <div id="kudil-popup" class="popup-description mfp-hide">
                        <h2>Private Kudil Huts</h2>
                        <p>For a more intimate dining experience, book one of our private Kudil huts. These traditional,
                            cozy spaces are ideal for family gatherings and special occasions.</p>
                    </div>
            </div>

            <div class="ambiance-item" data-aos="zoom-in" >
                <a href="#ac-popup" class="popup-link">
                    <img src="./src/Ac_pic.jpg" alt="AC Hall">
                    <div class="ambiance-caption">AC Hall</div>
                </a>
                <div id="ac-popup" class="popup-description mfp-hide">
                        <h2>Comfortable AC Hall</h2>
                        <p>Dine in comfort in our spacious and fully air-conditioned hall. It's the perfect escape from
                            the heat while you enjoy our delicious food.</p>
                    </div>

            </div>

            <div class="ambiance-item" data-aos="zoom-in">
                <a href="#openair-popup" class="popup-link">
                    <img src="./src/Nonac_pic.jpg" alt="Open-Air Seating">
                    <div class="ambiance-caption">Open-Air Seating</div>
                </a>
                <div id="openair-popup" class="popup-description mfp-hide">
                        <h2>Breezy Open-Air Seating</h2>
                        <p>Enjoy the pleasant Madurai evenings in our non-AC, open-air dining area. It's a casual and
                            refreshing space to unwind.</p>
                    </div>

            </div>

            <div class="ambiance-item" data-aos="zoom-in">
                <a href="#couple-popup" class="popup-link">
                    <img src="./src/couple_pic.jpg" alt="Couple's Corner">
                    <div class="ambiance-caption">Couple's Corner</div>
                </a>
                <div id="couple-popup" class="popup-description mfp-hide">
                        <h2>Romantic Couple's Corner</h2>
                        <p>We've created special, cozy corners perfect for a romantic dinner. Enjoy an intimate meal
                            with your significant other in a beautiful setting.</p>
                    </div>
            </div>

            <div class="ambiance-item" data-aos="zoom-in">
                <a href="#Music-popup" class="popup-link">
                    <img src="./src/livemusiv_pic.jpg" alt="Music Corner">
                    <div class="ambiance-caption">Music Corner</div>
                </a>
                <div id="Music-popup" class="popup-description mfp-hide">
                        <h2>Romantic Music Corner</h2>
                        <p>Let the rhythm elevate your dining experience! Our Music Corner is the heart of Raka's
                            vibrant atmosphere, featuring talented local artists and bands. Enjoy soulful melodies and
                            upbeat tunes that provide the perfect soundtrack for a memorable night out with friends and
                            family.</p>
                    </div>

            </div>

            <div class="ambiance-item" data-aos="zoom-in">
                <a href="#Pet-popup" class="popup-link">
                    <img src="./src/pet_pic.jpg" alt="Pet-Friendly">
                    <div class="ambiance-caption">Pet-Friendly</div>
                </a>
                 <div id="Pet-popup" class="popup-description mfp-hide">
                        <h2>Pet-Friendly Hotel</h2>
                        <p>Enjoy your stay without leaving your furry friends behind! Our hotel welcomes pets with open
                            arms, offering comfortable rooms, outdoor spaces, and special facilities to ensure both you
                            and your pets feel at home.</p>
                    </div>
            </div>
        </div>
    </div>
</section>

 <section id="ourdishes" class="content-section-dark">
    <div class="container">
        <h2 class="section-title">Our Dishes</h2>
        <div class="menu-container">
            <div class="menu-left">
                <div class="slideshow"></div>
                <div class="overlay"></div>
                <div class="left-content">
                    <h1 class="restaurant-name">Raka Restaurant</h1>
                    <p class="slogan">Where Taste Meets Elegance</p>
                    <div class="opening-hours">
                        <h2>Opening Hours</h2>
                        <p><strong>Sunday – Saturday</strong><br>11:00 AM – 11:00 PM</p>
                    </div>
                </div>
            </div>

            <div class="menu-right" id="right-panel">
                
                <?php if (!empty($menu_items['Starters'])): ?>
                <section class="menu-section">
                    <h2>Starters</h2>
                    <?php foreach ($menu_items['Starters'] as $item): ?>
                    <div class="menu-item">
                        <h3><?php echo htmlspecialchars($item['itemname']); ?><span>₹ <?php echo htmlspecialchars($item['amount']); ?></span></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </section>
                <?php endif; ?>

                <?php if (!empty($menu_items['Main Dishes'])): ?>
                <section class="menu-section">
                    <h2>Main Dishes</h2>
                    <?php foreach ($menu_items['Main Dishes'] as $item): ?>
                    <div class="menu-item">
                        <h3><?php echo htmlspecialchars($item['itemname']); ?><span>₹ <?php echo htmlspecialchars($item['amount']); ?></span></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </section>
                <?php endif; ?>

                <?php if (!empty($menu_items['Desserts'])): ?>
                <section class="menu-section">
                    <h2>Desserts</h2>
                    <?php foreach ($menu_items['Desserts'] as $item): ?>
                    <div class="menu-item">
                        <h3><?php echo htmlspecialchars($item['itemname']); ?><span>₹ <?php echo htmlspecialchars($item['amount']); ?></span></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </section>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>
    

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
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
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

 </main>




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