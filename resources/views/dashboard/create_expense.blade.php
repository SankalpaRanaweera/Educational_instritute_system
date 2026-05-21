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
   <h2>Add Monthly Bills</h2>

<form method="POST" action="{{ route('dashboard.store') }}">
    @csrf
    <label>Water Bill:</label><br>
    <input type="number" name="water_bill" step="0.01" required><br><br>

    <label>Electricity Bill:</label><br>
    <input type="number" name="electricity_bill" step="0.01" required><br><br>

    <label>Other Bills:</label><br>
    <input type="number" name="other_bill" step="0.01" required><br><br>

    <label>Month:</label><br>
    <input type="month" name="month" required><br><br>

    <button type="submit">Save</button>
</form>
 <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Monthly Bills</title>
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

        .bill-form-container {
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

        .form-label {
            font-weight: bold;
        }

        @media (max-width: 576px) {
            .bill-form-container {
                padding: 20px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="bill-form-container">
        <h2>Add Monthly Bills</h2>

        <form method="POST" action="{{ route('dashboard.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Water Bill:</label>
                <input type="number" name="water_bill" step="0.01" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Electricity Bill:</label>
                <input type="number" name="electricity_bill" step="0.01" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Other Bills:</label>
                <input type="number" name="other_bill" step="0.01" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Month:</label>
                <input type="month" name="month" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
