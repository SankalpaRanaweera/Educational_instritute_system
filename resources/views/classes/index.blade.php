<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table border="1">
<tr><th>Name</th><th>Fee</th></tr>
@foreach($classes as $class)
<tr><td>{{ $class->name }}</td><td>{{ $class->fee }}</td></tr>
@endforeach
</table>
</body>
</html>