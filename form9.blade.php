<!DOCTYPE html>
<html lang="en">

<head>
  <!-- basic -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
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

    /* Paragraph styling */
    p {
      /* text-align: justify; */
      font-size: 18px;
      margin: 15px 0;
      /* Spacing between paragraphs */
      line-height: 1.7;
      /* Improved readability */
      font-family: "jost", sans-serif;
      /* Consistent font */
      /* color: #333; Neutral color */
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
    }

    h2 {
      color: white;
    }
  </style>
</head>

<body class="main-layout">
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

  <body>
    <form method="POST" action="store_ad">
      @csrf
      <h2>House and Boat Decoration Booking Form</h2>

      <div class="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
      </div>

      <div class="">
        <label for="contact">Contact Number:</label>
        <input type="tel" id="contact" name="contact" required>
      </div>
      <div class="">
        <label for="requirement">Requirement</label>
        <select id="requirement" name="requirement" required>
          <option value="">--Select Requirement--</option>
          <option value="Cruise ship Wedding">Cruise ship Wedding</option>
          <option value="wedding cars">wedding cars</option>
          <option value="Live Streaming Services">Live Streaming Services</option>
          <option value="Wedding Dance">Wedding Dance </option>
          <option value="Stage Decoration">Stage Decoration</option>
        </select>
      </div>
      <div class="">
        <label for="date">Date:</label>
        <input type="date" id="date" name="date" required>
      </div>

      <div class="">
        <button type="submit">Make payment</button>
        <button type="reset" class="reset">Reset</button>
      </div>
    </form>
  </body>

  <!-- <body>
    <div id="houseBoatForm" class="form-section">
      <h2>House and Boat Decoration</h2>
      <label for="houseBoatType">Decoration Type:</label>
      <input type="text" id="houseBoatType" placeholder="House or Boat">
      <label for="dateHouseBoat">Event Date:</label>
      <input type="date" id="dateHouseBoat">
    </div>
  </body>
   -->

  <!--  footer -->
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
  <!-- end footer -->
  <!-- Javascript files-->
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/jquery-3.0.0.min.js"></script>
  <!-- sidebar -->
  <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
  <script src="js/custom.js"></script>
</body>

</html>