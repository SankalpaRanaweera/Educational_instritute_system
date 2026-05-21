<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <style>
    body {
        background-image: url('{{ asset('images/back-to-school-background-with-copy-space-photo.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 100vh;
        margin: 0;
        padding: 0;
    }
</style>

</head>
<body>
<h2>Student List</h2>
<table border="1">
    <tr>
        <th>Name</th><th>Email</th><th>Class</th><th>Fee</th><th>Actions</th>
    </tr>
    @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
           <td>
    @foreach ($student->classes as $class)
        {{ $class->name }}<br>
    @endforeach
</td>
<td>
    @foreach ($student->classes as $class)
        Rs. {{ $class->fee }}<br>
    @endforeach
</td>

            <td>
                <a href="{{ route('students.edit', $student->id) }}"> <button type="submit" class="btn btn-light">Edit</button></a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
  <a href="{{ route('home') }}"><button class="btn btn-light">Home</button></a>
  <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background-image: url('{{ asset('images/back-to-school-background-with-copy-space-photo.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .table-container {
            background-color: rgba(207, 222, 226, 0.77);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            max-width: 1000px;
            margin: auto;
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
        }

        @media (max-width: 768px) {
            h2 {
                font-size: 22px;
            }

            .btn {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>

    <div class="table-container">
        <h2>Student List</h2>

        <table class="table table-bordered table-striped text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Class</th>
                    <th>Fee</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>
                        @foreach ($student->classes as $class)
                            {{ $class->name }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach ($student->classes as $class)
                            Rs. {{ $class->fee }}<br>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-primary mb-1">Edit</a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger mb-1">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-secondary">Home</a>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
