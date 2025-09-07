<!DOCTYPE html>
<html>
<head>
    <title>{{ $event->title }}</title>
    
</head>
<body>

    {{-- Render header content from DB --}}
{!! $event->header !!}


    {{-- TITLE --}}
    <h1>{{ $event->title }}</h1>

    {{-- DETAILS PART 1 --}}
    <p>{{ $event->details_first }}</p>

    {{-- IMAGE --}}
    @if($event->photo)
        <img src="{{ asset('images/' . $event->photo) }}" alt="Event Image" style="width: 300px;">
    @endif

    {{-- DETAILS PART 2 --}}
    <p>{{ $event->details_second }}</p>

    {{-- BOOKING BUTTON --}}
    @if($event->booking_link)
        <a href="{{ $event->booking_link }}" class="btn btn-success">
            {{ $event->booking_button_text ?? 'Book Now' }}
        </a>
    @endif

    {{-- WHATSAPP BUTTON --}}
    @if($event->whatsapp_number)
        <a href="https://wa.me/{{ $event->whatsapp_number }}" class="btn btn-success" target="_blank">
            {{ $event->whatsapp_button_text ?? 'WhatsApp Us' }}
        </a>
    @endif

    {{-- FOOTER --}}
    {!! $event->footer !!}

</body>
</html>
