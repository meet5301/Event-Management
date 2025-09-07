<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shubh Prasang</title>
</head>

<body>
    <table>
        <tr>
            <th scope="col">Sr.No.</th>
            <th scope="col">Name</th>
            <th scope="col">Contact</th>
            <th scope="col">Requirement</th>
            <th scope="col">Date</th>
        </tr>
        @foreach ($viewdatas as $viewdts)
            <tr>
                <th>{{ $viewdts->id }}</th>
                <td>{{ $viewdts->name }}</td>
                <td>{{ $viewdts->contact }}</td>
                <td>{{ $viewdts->requirement }}</td>
                <td>{{ $viewdts->date }}</td>
            </tr>
        @endforeach
    </table>
</body>

</html>