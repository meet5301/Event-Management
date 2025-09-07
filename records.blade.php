<!DOCTYPE html>
<html lang="en">

<head>
    <style>
        .edit-package-table {
            margin: 50px auto;
            background-color: rgba(255, 255, 255, 0.9);
            color: black;
            width: 90%;
            max-width: 1200px;
            padding: 30px;
            border-radius: 15px;
        }
        th,
        td,
        tr {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            color: #333;
            font-size: 14px;
        }
       

        .edit-package-table th {
            background-color: #333;
            color: white;
        }

        
        .abc{
            background-image: url(images/A3.jpg);;
        }
        


    </style>
   <!-- basic -->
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
<link rel="stylesheet" href="css/sty.css">
</head>
<!-- body -->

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
               <li class="nav-item active">
                  <a class="nav-link" href="records">Booking</a>
               </li>
               <li class="nav-item ">
                  <a class="nav-link" href="user">Users</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="event">Events</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="cont">Contact</a>
               </li>

            </ul>
         </div>
      </nav>
   </div>

<div class="abc">
    <div class="edit-package-table ]
    ">
        <table>
            <tr>
                <th scope="col">Sr.No.</th>
                <th scope="col">Name</th>
                <th scope="col">Contact</th>
                <th scope="col">Eqipment</th>
                <th scope="col">Event Type</th>
                <th scope="col">Food Type</th>
                <th scope="col">Place</th>
                <th scope="col">Number Of People</th>
                <th scope="col">Date</th>
                <th scope="col">Edit</th>
                <th scope="col">Delete</th>
            </tr>
            @foreach ($records as $record)
                <tr>
                    <th>{{ $record->id }}</th>
                    <td>{{ $record->name }}</td>
                    <td>{{ $record->contact }}</td>
                    <td>{{ $record->equipment }}</td>
                    <td>{{ $record->event_type }}</td>
                    <td>{{ $record->food_type }}</td>
                    <td>{{ $record->place }}</td>
                    <td>{{ $record->number_people }}</td>
                    <td>{{ $record->date }}</td>
                    <td><a href="Edit/{{$record->id}}" style="color:black">Edit</a></td>
                    <td><a href="Delete/{{$record->id}}" style="color:black">Delete</a></td>
                </tr>
            @endforeach
        </table>
    </div>
    </div>
</body>

</html>