<!DOCTYPE html>

<!--
  Name: Jennifer Hill
  Date: July 23, 2026
  Course: Web Design
  Description: About page for Wishes in Bloom Travel
-->

<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wishes in Bloom Travel | About</title>

    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">

    <link rel="stylesheet" href="style.css">
    <!-- Custom font used here -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&family=Parisienne&display=swap">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap">
    <link rel="stylesheet" href="nav.css">

</head>

<body>

    <!-- Header section -->
 <?php include 'header.php'; ?>

    <!-- Main content area -->
    <main>

        <h1>Wishes in Bloom Travel</h1>

        <blockquote>
            "Where travel dreams bloom into reality"
        </blockquote>

   <div class="grid-container">
      
    <section id="about-jennifer">
    <h2>About Jennifer</h2>

        <p>
            As a certified travel advisor affiliated with a professional 
            host agency, we help travelers plan cruises, theme park vacations, 
            and customized trips.
        </p>

        <p>
            I am a certified specialist in Disney, Universal Studios, and 
            several cruise lines. This gives me access to training and 
            resources that helps me stay informed about the latest travel options 
            and destinations.
         </p>

        <p>
            Welcome to personalized travel planning designed to take the stress out of your journey.
             Whether you are planning a cruise, taking the family to Disney or Universal Studios theme parks,
              or exploring Europe, we create detailed and customized itineraries built around your budget, pace, and 
              interests. 
        </p>

    </section>

        <img src = "media/jennifer.jpg"
        alt = "Jennifer Hill smiling at German Christmas Markets"  
        class = "profile-image">
</div>

<div class = "video-section">

  <video controls class="intro-video"
       aria-label="Video introducing Wishes in Bloom Travel">
    <source src="media/wishesvideo.mp4" type="video/mp4">
    Your browser does not support the video tag.
</video>

</div>

 <div class="credentials-section">

<a href="flyer.pdf" class="pdf-link">Download My Travel Flyer

</a>
 
<section id="professional-certifications">
    <h2>Professional Certifications</h2>

    <ul class="certifications">
        <li>Mad Hatter Travel Company - Affiliated Travel Agent</li>
        <li>Disney Certified Specialist</li>
        <li>Universal Studios Certified Specialist</li>
        <li>Certified with:
            <ul>
                <li>Royal Caribbean Cruise Line</li>
                <li>Carnival Cruise Line</li>
                <li>Norwegian Cruise Line</li>
                <li>Disney Cruise Line</li>
                <li>Virgin Voyages</li>
            </ul>
        </li>
   </ul>

   </section>
</div>


</main>

    <!-- Footer section -->
<?php include 'footer.php'; ?>
</body>

</html>