<!DOCTYPE html>

<!--
  Name: Jennifer Hill
  Date: July 23, 2026
  Course: Web Design
  Description: index.html for Wishes in Bloom Travel website
-->

<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wishes in Bloom Travel | Services</title>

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

 <main>
        <h1>Wishes in Bloom Travel</h1>

        <blockquote>
            "Where travel dreams bloom into reality"
        </blockquote>

         <h2>Travel Services</h2>


 <div class="project-box" id="theme-parks">

    <div class="project-content">

        <img src="media/disney.jpg" 
        alt="Disney castle">

        <div class="project-text">

   <h3>Theme Park Vacations</h3>

<p>
    From the magic of Walt Disney World and Disneyland to the excitement of Universal Studios, 
    I help create unforgettable theme park vacations. Whether you're planning your first visit or 
    you're a seasoned traveler, I'll help with resorts, tickets, dining, Lightning Lane strategies, 
    and personalized itineraries so you can spend less time planning and more time making memories.
</p>

</div>

</div>

</div>

<div class="project-box" id="cruise-vacations">

    <div class="project-content">

        <img src="media/cruise.jpg" 
        alt="Cruise ships">

        <div class="project-text">

            <h3>Cruise Vacations</h3>

            <p>
                Cruising is one of the easiest and most relaxing ways to explore multiple destinations in one trip.
                Whether you're dreaming of the Caribbean, Alaska, Europe, or other amazing places around the world,
                I'll help you find the perfect cruise line, ship, and itinerary to match your travel style,
                budget, and vacation goals.
            </p>

        </div>

    </div>

</div>
 
 <div class="project-box" id="european-vacations">

    <div class="project-content">

        <img src="media/london.jpg" 
         alt="Tower of London">

        <div class="project-text">

    <h3>European Itineraries</h3>
 <p>
        Discover the timeless beauty of Europe, from charming villages and historic castles to vibrant cities
         and breathtaking coastlines. Whether you're dreaming of a Mediterranean cruise, exploring iconic landmarks,
          or strolling through Germany's enchanting Christmas markets, I'll create a personalized itinerary that 
          combines unforgettable experiences, local culture, and seamless travel every step of the way.
 </p>

   </div>

 </div>

</div>  

<div class="project-box" id="sample-itinerary">

    <div class="project-content">

        <img src="media/german-christmas.jpg"
             alt="German Christmas market">

        <div class="project-text">

            <h3>Sample Itinerary</h3>

            <p>
                What would a week in Germany during the Christmas season look like?
                This sample itinerary combines Germany's rich history, beautiful cities,
                and charming villages with the festive magic of its traditional
                Christmas markets.
            </p>

            <a href="christmasmarket.pdf" class="pdf-link">
                Download Sample Itinerary (PDF)
            </a>

        </div>

    </div>

</div>

<h2 id="planning-services">Travel Planning</h2>

<p>
  Whether you're dreaming of a magical theme park vacation, a relaxing cruise,
  or an unforgettable European adventure, I can help you plan a vacation
  tailored to your needs.
</p>

<div class="table-container">
    <table>
        <caption>Vacation Planning At A Glance</caption>
        <thead>
            <tr>
                <th scope="col">Services</th>
                <th scope="col">Includes</th>
                <th scope="col">Best For</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>Theme Park Vacations</td>
                <td>Disney and Universal Studios</td>
                <td>Families</td>
            </tr>

            <tr>
                <td>Cruise Vacations</td>
                <td>Ocean and River Cruises</td>
                <td>Couples and Families</td>    
            </tr>

            <tr>
                <td>European Vacations</td>
                <td>Customized Itineraries and Sightseeing</td>
                <td>Independent Travelers</td>
            </tr>

            <tr>
                <td>Personalized Vacation Planning</td>
                <td>Custom itineraries tailored to your travel needs.</td>
                <td>Anyone</td>
            </tr>
        </tbody>
    </table>
</div>

</main>   

   
 <?php include 'footer.php'; ?>

</body>

</html>