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
    <h2>Admin Dashboard</h2>

<a href="{{ route('students.create') }}"><button class="btn btn-info">Add Student</button></a>
<a href="{{ route('teachers.create') }}"><button class="btn btn-info">Add Teacher</button></a>
<a href="{{ route('dashboard.index') }}"><button class="btn btn-info">Calculate Profit</button></a>
<a href="{{ route('students.index') }}"><button class="btn btn-info">All Students</button></a>
<a href="{{ route('teachers.index') }}"><button class="btn btn-info">All Teachers</button></a>
<br><br>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            flex-direction: column;
        }

        .dashboard-container {
            background-color: rgba(207, 222, 226, 0.77);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .btn-group-custom {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        h2 {
            margin-bottom: 30px;
        }

        form {
            margin-top: 20px;
        }

        @media (max-width: 576px) {
            .btn-group-custom {
                flex-direction: column;
                align-items: center;
            }

            .dashboard-container {
                padding: 20px;
            }

            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <h2>Admin Dashboard</h2>

        <div class="btn-group-custom">
            <a href="{{ route('students.create') }}"><button class="btn btn-info">Add Student</button></a>
            <a href="{{ route('teachers.create') }}"><button class="btn btn-info">Add Teacher</button></a>
        </div>

        <div class="btn-group-custom">
            <a href="{{ route('dashboard.index') }}"><button class="btn btn-info">Calculate Profit</button></a>
            <a href="{{ route('students.index') }}"><button class="btn btn-info">All Students</button></a>
        </div>

        <div class="btn-group-custom">
            <a href="{{ route('teachers.index') }}"><button class="btn btn-info">All Teachers</button></a>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
