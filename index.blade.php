<!DOCTYPE html>
<html lang="en">
    <!-- site icon -->
<link rel="icon" href="images/fevicon.png" type="image/png" />
<!-- Bootstrap core CSS -->
<link href="css/bootstrap-sty.css" rel="stylesheet">
<!-- FontAwesome Icons core CSS -->
<link href="css/font-awesome.min.css" rel="stylesheet">
<!-- Custom animate styles for this template -->
<link href="css/animate.css" rel="stylesheet">
<!-- Custom styles for this template -->
<link href="css/sty.css" rel="stylesheet">
<!-- Responsive styles for this template -->
<link href="css/responsive.css" rel="stylesheet">
<!-- Colors for this template -->
<link href="css/colors.css" rel="stylesheet">
<!-- light box gallery -->
<link href="css/ekko-lightbox.css" rel="stylesheet">

<head>
   <link rel="stylesheet" href="css/sty.css">
   <title>Feedback</title>
   <style>
      body {
         /* background-image: url(images/A29.jpg); */
         background-size: cover;
         height: 80vh;
         background-position: center;
      }

      th,
      td,
      tr {
         border: black 1px solid;
         padding: 5px 5px 5px 5px;
         text-align: center;
         color: black;
      }

      .edit-package-table {
         margin: 60px 0 60px 60px;

         /* background-color: rgba(255, 255, 255, 0.9); */
         color: white;
         width: 685px;
         padding: 30px;
         border-radius: 15px;
         box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
         backdrop-filter: blur(40px);
      }

      .main_menu {
         background-color: #ffffff90;
      }
   </style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        a {
            text-decoration: none;
            color: #007bff;
            margin-right: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        img {
            max-width: 100px;
            height: auto;
            border-radius: 5px;
        }

        button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #c82333;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body>
<div class="main_menu">
      <nav class="navbar navbar-inverse navbar-toggleable-md">
         <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#cloapediamenu"
            aria-controls="cloapediamenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="float-left">Menu</span>
            <span class="float-right"><i class="fa fa-bars"></i> <i class="fa fa-close"></i></span>
         </button>
         <div class="collapse navbar-collapse justify-content-md-center" id="cloapediamenu">
            <ul class="navbar-nav">
               <li class="nav-item ">
                  <a class="nav-link" href="admin">Home</a>
               </li>
               <li class="nav-item ">
                  <a class="nav-link" href="records">Booking</a>
               </li>
               <li class="nav-item ">
                  <a class="nav-link" href="user">Users</a>
               </li>
               <li class="nav-item active">
                  <a class="nav-link" href="event">Events</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="cont">Contact</a>
               </li>

            </ul>
         </div>
      </nav>
   </div>

    <div>
        <a href="{{ url('event/create') }}">Add event</a>
    </div>


    <table>
        
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Details 1</th>
                    <th>Details 2</th>
                    <th>Photo</th>
                    <th>Crud</th>
                </tr>
            </thead>
            <tr>
            @foreach ($events as $event)
                <td>{{ $event->title }}</td>
                <td>{{ $event->details_first }}</td>
                <td>{{ $event->details_second }}</td>
                <td><figure><img src="{{ asset('images/' . $event->photo) }}" alt="Event Image" style="max-width: 300px;"></td>
                
                <td>
                    <a href="{{ route('event.edit', $event->id) }}">Edit</a>
                    <a href="{{ route('event.show', $event->id) }}">show</a>
                    <form action="{{ route('event.destroy', $event->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" href="   ">Delete</button>
                    </form>
                </td>
                
            </tr>
            @endforeach
    </table>

</body>

</html>