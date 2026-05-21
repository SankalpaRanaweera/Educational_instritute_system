<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
    body {
        background-image: url('{{ asset('images/sm_background.jpg') }}');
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
<h2>Add Student</h2>

<form method="POST" action="{{ route('students.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Student Name" required><br>
    <input type="email" name="email" placeholder="Student Email" required><br>
    
    @foreach($classes as $class)
       <label>
        <input type="checkbox" name="class_ids[]" value="{{ $class->id }}">
        {{ $class->name }} (Rs.{{ $class->fee }})
    </label><br>
    @endforeach

<br>
    <button type="submit" class="btn btn-light">Register Student</button>
</form>
 
 <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background-image: url('{{ asset('images/sm_background.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .student-form-container {
            background-color: rgba(207, 222, 226, 0.77);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-check-label {
            display: block;
            margin-bottom: 10px;
        }

        @media (max-width: 576px) {
            .student-form-container {
                padding: 20px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="student-form-container">
        <h2>Add Student</h2>

        <form method="POST" action="{{ route('students.store') }}">
            @csrf

            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Student Name" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Student Email" required>
            </div>

            <label class="mb-2">Select Classes:</label>
            @foreach($classes as $class)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="class_ids[]" value="{{ $class->id }}" id="class{{ $class->id }}">
                    <label class="form-check-label" for="class{{ $class->id }}">
                        {{ $class->name }} (Rs.{{ $class->fee }})
                    </label>
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary mt-4 w-100">Register Student</button>
        </form>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
