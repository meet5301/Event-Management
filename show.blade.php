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
            background: url('/images/101.jpg') no-repeat center center fixed;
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
            /* color: #333; */
            /* Neutral color */
            /* color: white; */
        }

        h3 {
            font-family: "jost", sans-serif;
            font-size: 22px;
            /* color: white; */
        }

        /* Uniform image styling */
        .about_content img {
            /* width: 130%; Responsive image size */
            width: 2000px;
            /* Maximum width */
            height: 130%;
            /* Maintain aspect ratio */
            border-radius: 10px;
            /* Rounded corners */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            /* Soft shadow */
            margin: auto auto;
            /*Centered with spacing */
            display: block;
            /* Ensures block alignment */
        }

        .hello {
            margin: 25px;
        }
    </style>
</head>
<!-- body -->

<body class="main-layout">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Shubh Prasang</title>
        <style>

        </style>
    </head>

 
    <!-- header -->
    @include('header')

    <!-- end header -->
    <div class="back_re">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- <div class="title">
                  <h2>Private Parties</h2>
               </div> -->
                </div>
            </div>
        </div>
    </div>
    <!-- about -->

    <!-- about -->
    <div class="about_section">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="about_content">
                        <h3
                            style="font-family: Montserrat, sans-serif; padding-top:30px; font-size: 2rem; font-weight: bold;">
                            <p>{{ $event->title }}</p>
                        </h3>
                        <p>{!! $event->details_first !!}</p>

                        <div>
                        <figure><img src="{{ asset('images/' . $event->photo) }}" alt="Event Image" style="width:100%;height:500px;">

                        </div>

                        <div class="hello">
                            <p>{!! $event->details_second !!}</p>
                        </div>
                    </div>
                    <div>
                        <a class="read_more" href="/booking" style="
    font-size: 17px;
    background-color: #da0a0a;
    color: #fff;
    padding: 8px 0px;
    width: 100%;
    max-width: 144px;
    text-align: center;
    display: inline-block;
    transition: ease-in all 0.5s;
    font-weight: 500;
    border-radius: 30px;"> Booking </a>
                        <a class="read_wp"
                            href=" https://wa.me/918200449139?text=Hello%20I%20want%20to%20learn%20more%20about%20your%20services!"
                            style="margin-bottom:15px;font-size: 16px;
    background-color: #0cce71;
    color: #fff;
    padding: 8px 0px;
    margin-left: 25px;
    width: 100%;
    max-width: 144px;
    text-align: center;
    display: inline-block;
    transition: ease-in all 0.5s;
    font-weight: 500;
    border-radius: 30px;" target="_blank"> Whatsapp us </a>

                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- end about -->


    <!--  footer -->
    @include('footer')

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