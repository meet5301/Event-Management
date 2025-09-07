<!DOCTYPE html>
<html lang="en">

<head>
   <script>
      async function checkDateAvailability(event) {
         event.preventDefault(); // Prevent default form submission initially

         const date = document.getElementById("date").value;
         const selectedDate = new Date(date);
         const today = new Date();

         selectedDate.setHours(0, 0, 0, 0);
         today.setHours(0, 0, 0, 0);

         if (selectedDate < today) {
            alert("You cant select a past date");
         }
         try {
            let response = await fetch('check-date', { // Adjust the URL as per backend route
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
               },
               body: JSON.stringify({ date: date })
            });
            let data = await response.json();

            if (data.exists) {
               alert("The selected date is already booked. Please choose another date.");
               return false; // Stop further execution
            }
            else {
               // If the date is available, submit the form to send data to the database
               document.getElementById("booking-form").submit();
            }
         }
         catch (error) {
            console.error('Error:', error);
            alert('An error occurred while checking the date availability.');
            return false; // Prevent submission on error
         }
      }

      // Attach the function to the form submission event
      document.getElementById("booking-form").addEventListener("submit", checkDateAvailability);
   </script>



   <!-- basic -->
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="csrf-token" content="{{ csrf_token() }}">

   <!-- mobile metas -->
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta name="viewport" content="initial-scale=1, maximum-scale=1">
   <!-- site metas -->
   <title>Shubh Prasang</title>
   <meta name="keywords" content="">
   <meta name="description" content="">
   <meta name="author" content="">
   <!-- bootstrap css -->
   <link rel="stylesheet" href="css/bootstrap.min.css">
   <!-- style css -->
   <link rel="stylesheet" href="css/style.css">
   <!-- Responsive-->
   <link rel="stylesheet" href="css/responsive.css">
   <!-- fevicon -->
   <link rel="icon" href="images/fevicon.png" type="image/gif" />
   <!-- Scrollbar Custom CSS -->
   <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
   <!-- Tweaks for older IEs-->
   <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css"
      media="screen">
   <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
   <style>
      /* Full-page background */
      /* Blur Background Image */
      body::before {
         content: "";
         position: fixed;
         top: 0;
         left: 0;
         width: 100%;
         height: 100%;
         background: url('images/101.jpg') no-repeat center center fixed;
         background-size: cover;
         filter: blur(5px);
         z-index: -1;
      }

      html,
      body {
         height: 100%;
         margin: 0;
         overflow-x: hidden;
      }

      /* Room styling */
      .room {
         background-color: rgba(38, 37, 37, 0.7);
         padding: 10px;
         border-radius: 10px;
         text-align: center;
         position: relative;
         transition: transform 0.3s ease;
         text-align: left;
         color: white;
      }

      body {
         font-family: Arial, sans-serif;
         background-color: #f4f4f4;
         color: #333;
      }


      /* Responsive Design */
      @media (max-width: 768px) {
         .section {
            flex-direction: column;
            text-align: center;
         }

         .section img,
         .text {
            width: 100%;
         }
      }


      form {
         max-width: 500px;
         margin: auto;
         padding: 20px;
         background: #fff;
         box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
         border-radius: 5px;
      }

      form h2 {
         text-align: center;
         color: white;
      }

      .form-group {
         margin-bottom: 15px;
      }

      label {
         display: block;
         font-weight: bold;
         margin-bottom: 5px;
      }

      input,
      select,
      button {
         width: 100%;
         padding: 10px;
         margin: 5px 0;
         border: 1px solid #ccc;
         border-radius: 5px;
      }

      button {
         cursor: pointer;
         background-color: #4CAF50;
         color: #fff;
         border: none;
      }

      button.reset {
         background-color: #f44336;
      }

      button:hover {
         opacity: 0.9;
      }
   </style>

</head>
<!-- body -->

<body class="main-layout inner_page">

   <!-- header -->
   <div id="header-placeholder"></div>
   <script>

      fetch('header')
         .then(response => response.text())
         .then(data => {
            document.getElementById('header-placeholder').innerHTML = data;
         })
         .catch(error => console.error('Error loading header:', error));
   </script>
   <!-- end header -->
   <div style="background-color:">

      <body>
         <form id="booking-form" action="book_data" method="POST" onsubmit="checkDateAvailability(event)"
            style="margin-top:30px;margin-bottom:30px;">
            @csrf
            <h2>Event Booking Form</h2>

            <div class="form-group">
               <label for="name">Name:</label>
               <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
               <label for="contact">Contact Number:</label>
               <input type="tel" id="contact" name="contact" required>
            </div>

            <div class="form-group">
               <label for="equipment">Equipment:</label>
               <input type="text" id="equipment" name="equipment" placeholder="E.g., Speakers, Projector">
            </div>

            <div class="form-group">
               <label for="event-type">Event Type:</label>
               <select id="event-type" name="event_type" required>
                  <option value="">--Select Event Type--</option>
                  <option value="wedding">Wedding</option>
                  <option value="corporate">Corporate</option>
                  <option value="birthday">Birthday</option>
                  <option value="conference">Conference</option>
                  <option value="other">Other</option>
               </select>
            </div>

            <div class="form-group">
               <label for="food-type">Food Type:</label>
               <select id="food-type" name="food_type" required>
                  <option value="">--Select Food Type--</option>
                  <option value="veg">Vegetarian</option>
                  <option value="non-veg">Non-Vegetarian</option>
                  <option value="mixed">Mixed</option>
               </select>
            </div>

            <div class="form-group">
               <label for="place">Place:</label>
               <input type="text" id="place" name="place" required>
            </div>

            <div class="form-group">
               <label for="number-people">Number of People:</label>
               <input type="number" id="number-people" name="number_people" min="1" required>
            </div>

            <div class="form-group">
               <label for="date">Date:</label>
               <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
               <a href="payment" style="color:white "> Make Payment </a>
            </div>

            <div class="form-group">
               <button type="submit">Make payment</button>
               <button type="reset" class="reset">Reset</button>
            </div>
         </form>

      </body>


      <closeform></closeform>


   </div>
   <!-- end blog -->


   <div id="footer-placeholder"></div>
   <script>
      // Fetch footer.html and insert it into the footer-placeholder div
      fetch('footer')
         .then(response => response.text())
         .then(data => {
            document.getElementById('footer-placeholder').innerHTML = data;
         })
         .catch(error => console.error('Error loading footer:', error));
   </script>


   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.bundle.min.js"></script>
   <script src="js/jquery-3.0.0.min.js"></script>

   <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
   <script src="js/custom.js"></script>
</body>

</html>