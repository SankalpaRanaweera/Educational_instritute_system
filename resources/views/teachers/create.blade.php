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
<h2>Add Teacher</h2>
<form action="{{ route('teachers.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="subject" placeholder="Subject" required><br>
    <input type="number" step="0.01" name="salary" placeholder="Salary (Rs.)" required><br>
    <input type="number" step="0.01" name="class_fee" placeholder="Class Fee (Rs.)" required><br>
    <button type="submit" class="btn btn-light">Register Teacher</button>
</form>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher</title>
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

        .teacher-form-container {
            background-color: rgba(207, 222, 226, 0.77);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 100%;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        @media (max-width: 576px) {
            .teacher-form-container {
                padding: 20px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="teacher-form-container">
        <h2>Add Teacher</h2>

        <form action="{{ route('teachers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="mb-3">
                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
            </div>

            <div class="mb-3">
                <input type="number" step="0.01" name="salary" class="form-control" placeholder="Salary (Rs.)" required>
            </div>

            <div class="mb-3">
                <input type="number" step="0.01" name="class_fee" class="form-control" placeholder="Class Fee (Rs.)" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register Teacher</button>
        </form>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
