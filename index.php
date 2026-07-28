<!DOCTYPE html>

<!--
  Name: Jennifer Hill
  Date: July 26, 2026
  Course: Web Design
  Description: index.html for Wishes in Bloom Travel website
-->

<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wishes in Bloom Travel | Index</title>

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

    <section class="hero">

        <h1>Wishes in Bloom Travel</h1>

        <blockquote>
            "Where travel dreams bloom into reality"
        </blockquote>

    </section>

   <div class="hero-image">
    <img src="media/collage.png"
         class="collage-image"
         alt="Collage featuring a beach, Disney Castle, cruise ship, London, and Europe">
</div>

    <section class="hero-welcome">

        <h2>Helping Your Travel Dreams Bloom</h2>

        <p>
            Welcome to personalized travel planning designed to take the stress
            out of your journey. Whether you are planning a cruise, taking the
            family to Disney or Universal Studios theme parks, or exploring
            Europe, we create detailed and customized itineraries built around
            your budget, pace, and interests.
        </p>

        <a href="project.html" class="button">Services Offered</a>

    </section>

</main>

    <!-- Footer section -->
<?php include 'footer.php'; ?>

</body>

</html>