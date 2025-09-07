



<body>
        <h1>ADMIN SITE</h1>
        <div>
            <a href="{{ url('event/create') }}">Add event</a>
        </div>
        @foreach ($events as $event)
        <tr>
            <td>{{ $event->title }}</td>
            <td>{{ $event->details_first }}</td>
            <img src="{{ asset('public/images/' . $event->image) }}" alt="Event Image" style="max-width: 300px;">
            <td>{{ $event->details_second }}</td>
        </tr>
        
        <!-- <div class="">
            <div class="">
               <figure><img src="" alt="#" /></figure>
            </div>
            <div class=""></div>
            <a class="" >Booking</a>
         </div> -->
         @endforeach

    </body>
