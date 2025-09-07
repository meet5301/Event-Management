<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
</head>
<body>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Event Title:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Event Details (First):</label><br>
    <textarea name="details_first" rows="3" required></textarea><br><br>

    <label>Event Image:</label><br>
    <input type="file" name="photo"><br><br>

    <label>Event Details (Second):</label><br>
    <textarea name="details_second" rows="3" required></textarea><br><br>


    <button type="submit">Add Event</button>
</form>

</body>
</html>
