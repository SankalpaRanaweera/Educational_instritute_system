<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST" action="{{ route('classes.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Class Name" required><br>
    <input type="number" name="fee" placeholder="Class Fee" required><br>
    <button type="submit">Add Class</button>
</form>
</body>
</html>