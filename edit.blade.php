<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
</head>
<body>
<h3>Edit Event</h3>
@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ route('event.update',$event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Event Title:</label><br>
    <input type="text" name="title" value="{{ $event->title }}" required><br><br>

    <label>Event Details (First):</label><br>
    <textarea name="details_first"  rows="3" required>{!! $event->details_first !!}</textarea><br><br>

    <label>Event Image:</label><br>
    <input type="file" name="photo"><br><br>

    <label>Event Details (Second):</label><br>
    <textarea name="details_second"  rows="3" required>{!! $event->details_second !!}</textarea><br><br>


    <button type="submit">Edit Event</button>
</form>

</body>
</html>
