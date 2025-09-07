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


      .read_more1 {
         font-size: 19px;
         background-color:rgb(124, 248, 113);
         font-weight: 50px;
         padding: 8px 0px;
         width: 100%;
         text-align: center;
         display: inline-block;
         transition: ease-in all 0.5s;
         font-weight: 500;
         border-radius: 30px;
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
   <div class="back_re">

      <div class="row">
         <div class="col-md-12">
            <!-- <div class="title">
                  <h2>booking</h2>
               </div> -->
         </div>
      </div>

   </div>

   <div style="background-color:">

      <body>
         <form class="room" method="POST" style="margin-top:30px;margin-bottom:30px;">
            @csrf
            <div class="form-group">
               <label for="date">Make payment:</label>
               <img src="images/scanner.jpg">
            </div>
            <div class="form-group">
               <a href="home" class="read_more1"> Book </a>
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