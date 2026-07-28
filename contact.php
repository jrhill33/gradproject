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

    <title>Wishes in Bloom Travel | Contact</title>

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

</header>

 <main>
        <h1>Wishes in Bloom Travel</h1>

<section class="contact-section">

      <h2>Contact Me</h2>

    <p>Have a question or ready to plan your next vacation? 
        Complete the form below and I will be happy to help!
    </p>
   

        <form class="contact-form" action="#" method="post">
          <div class ="form-group">
             <label for="title">Title *</label>
                <select id="title" name="title" required>
                    <option value="">Select a title </option>
                    <option value="mr">Mr.</option>
                    <option value="mrs">Mrs.</option>
                    <option value="ms">Ms.</option>
                    <option value="dr">Dr.</option> 
        </select>
      </div>
          
          <div class="form-group">
                <label for="full-name">Full Name *</label>

                <input
                    type="text"
                    id="full-name"
                    name="full-name"
                    placeholder="Enter your full name"
                    required
                >
        </div>
   

           <div class="form-group">
                <label for="email">Email Address *</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                >
           </div>

        <div class="form-group">
                <label for="message">Message *</label>

                <textarea
                    id="message"
                    name="message"
                    placeholder="Enter your message"
                    required
                ></textarea>
           </div>

             <!-- Submit button -->
            <button type="submit" class="submit-button">
                Submit
            </button>

        </form>

 </section>

</main>

       <footer>
    <p>
        <img src="media/phone.png"
             alt="Phone icon"
             class="footer-icon">

        (405) 802-3039
    </p>

    <p>
        <img src="media/email.png"
             alt="Email icon"
             class="footer-icon">

        wishesinbloomtravel@gmail.com
    </p>
</footer>

</body>

</html>