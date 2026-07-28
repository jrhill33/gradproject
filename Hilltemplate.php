<!DOCTYPE html>

<!--
  Name: Jennifer Hill
  Date: July 23, 2026
  Course: Web Design
  Description: Reusable HTML boilerplate template
-->


<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wishes in Bloom Travel</title>

    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">

    <link rel="stylesheet" href="style.css">

    <!-- Custom font used here -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&family=Parisienne&display=swap">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap">
    <link rel="stylesheet" href="nav.css">
</head>

<body>

    <header>

    <img src="logo2.png" alt="Wishes in Bloom Travel Logo" class="logo">

    <input type="checkbox" id="menu-toggle">

    <label for="menu-toggle" class="hamburger">☰</label>

     <nav class="mobile-menu">
           <ul class="menu">
        <li><a href="index.html">Home</a></li>

        <li class="dropdown">
            <a href="about.html">About ▼</a>
            <ul class="dropdown-menu">
                <li><a href="about.html#about-jennifer">About Jennifer</a></li>
                <li><a href="about.html#professional-certifications">Professional Certifications</a></li>
            </ul>
        </li>

       <li class="dropdown">
    <a href="project.html">Services ▼</a>

    <ul class="dropdown-menu">
        <li><a href="project.html#theme-parks">Theme Parks</a></li>
        <li><a href="project.html#cruise-vacations">Cruises</a></li>
        <li><a href="project.html#european-vacations">European Vacations</a></li>
        <li><a href="project.html#sample-itinerary">Sample Itinerary</a></li>
    </ul>
</li>

        <li class="dropdown">
         <a href="resources.html">Resources ▼</a>
        <ul class="dropdown-menu">
            <li><a href="resources.html#theme-parks">Theme Parks</a></li>
            <li><a href="resources.html#cruise-planning">Cruise Planning</a></li>
            <li><a href="resources.html#europe-travel">European Travel</a></li>
            <li><a href="resources.html#travel-safety">Travel Safety</a></li>
            </ul>
        </li>

        <li><a href="contact.html">Contact</a></li>
    </ul>
</nav>
   <?php include 'header.php'; ?>


    <main>
        <h1>Wishes in Bloom Travel</h1>
    </main>

       <footer>
  <?php include 'footer.php'; ?>

</body>

</html>