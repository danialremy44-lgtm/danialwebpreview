<!DOCTYPE html>
<html lang="en">
<head>

<?php
include ("Page_Header.php");
?>


</head>
<body>

      <header class="navbar">
    <div class="nav-container">
      <div class="logo">
       <a href="Index.php"><img class="logoimg" src="Images/newlogo6.png" alt=""></a>
      </div>

      <nav class="nav_links">
        <a href="Index.php">Home</a>
        <a href="About.php">About</a>
        <a href="Services.php">Services</a>
        <a href="Pricingpage.php">Pricing</a>
        <a href="Contact.php">Contact</a>
      </nav>

      <div class="hamburger">
          <span class="bar"></span>
          <span class="bar"></span>
          <span class="bar"></span>
        </div>
 
      <a href="#" class="btn-primary">Get Started</a>
    </div>
  </header>


<section class="hero-pricing">
  <div class="hero-div">
    <p>Contact Us</p>
  </div>
</section>




<div class="hero-svg">
<svg width="100%" height="100%" id="svg" viewBox="0 0 1440 390" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" class="transition duration-300 ease-in-out delay-150"><path d="M 0,400 L 0,400 C 246.5,278.5 493,157 733,157 C 973,157 1206.5,278.5 1440,400 L 1440,400 L 0,400 Z" stroke="none" stroke-width="0" fill="#120a2a" fill-opacity="1" class="transition-all duration-300 ease-in-out delay-150 path-0" transform="rotate(-180 720 200)"></path></svg>
</div>



<div class="contact-hero-div">

  <div class="contact-hero-container">



   <section class="contact-section">


  <!-- Contact Form -->
  <div class="form-container">
    <h1>Let’s Build Something Great
<p>Have a project in mind? Drop me a message and I’ll get back to you within 24 hours.</p>

    <form action="send.php" method="POST">
      <div class="input-row">

      <div class="input-group">
        <input type="text" id="first-name" required>
        <label for="first-name"><i class="fa-solid fa-user"></i> First Name</label>
      </div>

      <div class="input-group">
        <input type="text" id="last-name"  required>
        <label for="last-name"><i class="fa-solid fa-user"></i> Last Name</label>
      </div>

      </div>

      <div class="input-group">
        <input type="email" id="email"  required>
        <label for="email"><i class="fa-solid fa-at"></i> Email</label>
      </div>

      <div class="input-group">
        <textarea id="message" required></textarea>
        <label for="message"><i class="fa-solid fa-message"></i> Your Message</label>
      </div>

     <button type="submit">Send Message</button>
    </form>

  </div>

</section>
















      <div class="contact-line-deco"></div>
  

      <div class="contact-us-fill">

        <div class="contact-text">
          <span>Contact Us</span>
          <h1>
            Get in touch
          </h1>
          <p>
            Send us an email and share what you’re looking for in your new website. We’ll review your ideas and get back to you within 24 hours. Prefer to talk it through? Give us a call for a quick chat about your project. If we miss your call, we’ll return it the same day.
          </p>
        </div>  
          <div class="contact-icon-box">

              <div class="contact-icon-card">
                  <div class="contact-icon">
                      <i class="fi fi-rr-phone-call"></i>
                  </div>
                  <div class="contact-info">
                      <h1>Call us!</h1>
                      <a href="#">+6019-536-5308</a>
                  </div>
                
              </div>

                 <div class="contact-icon-card">
                  <div class="contact-icon">
                      <i class="fi fi-rr-envelope"></i>
                  </div>
                  <div class="contact-info">
                      <h1>Email</h1>
                      <a href="mailto:danialremy44@gmail.com">Click here to email</a>
                  </div>
                
              </div>

                 <div class="contact-icon-card">
                  <div class="contact-icon">
                     <i class="fi fi-rr-marker"></i>
                  </div>
                  <div class="contact-info">
                      <h1>Areas Served</h1>
                      <p>Malaysia Only</p>
                  </div>
                
              </div>



          </div>
      </div>


               


  </div>
                  
                


</div>




<script src="navbar.js"></script>
<script src="scrolling.js"></script>
</body>
</html>