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
<h2>Monthly Profit Report</h2>

<p><strong>Total Income:</strong> Rs. {{ $income }}</p>
<p><strong>Total Expenses:</strong> Rs. {{ $totalExpenses }}</p>
<p><strong>Profit:</strong> Rs. {{ $profit }}</p>

@if ($expenses)
    <h4>Latest Bills (Month: {{ $expenses->month }})</h4>
    <ul>
        <li>Water Bill: Rs. {{ $expenses->water_bill }}</li>
        <li>Electricity Bill: Rs. {{ $expenses->electricity_bill }}</li>
        <li>Other Bill: Rs. {{ $expenses->other_bill }}</li>
    </ul>
@else
    <p>No expenses added yet.</p>
@endif

<a href="{{ route('dashboard.create') }}"><button>Add Monthly Bills</button></a>
<a href="{{ route('home') }}">
    <button>Home</button>
</a>
 <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Profit Report</title>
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

        .report-container {
            background-color: rgba(207, 222, 226, 0.77);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        ul {
            padding-left: 20px;
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        @media (max-width: 576px) {
            .report-container {
                padding: 20px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <div class="report-container">
        <h2>Monthly Profit Report</h2>

        <p><strong>Total Income:</strong> Rs. {{ $income }}</p>
        <p><strong>Total Expenses:</strong> Rs. {{ $totalExpenses }}</p>
        <p><strong>Profit:</strong> Rs. {{ $profit }}</p>

        @if ($expenses)
            <h5 class="mt-4">Latest Bills <small>(Month: {{ $expenses->month }})</small></h5>
            <ul>
                <li>Water Bill: Rs. {{ $expenses->water_bill }}</li>
                <li>Electricity Bill: Rs. {{ $expenses->electricity_bill }}</li>
                <li>Other Bill: Rs. {{ $expenses->other_bill }}</li>
            </ul>
        @else
            <p class="text-danger mt-4">No expenses added yet.</p>
        @endif

        <div class="btn-group">
            <a href="{{ route('dashboard.create') }}" class="btn btn-primary">Add Monthly Bills</a>
            <a href="{{ route('home') }}" class="btn btn-secondary">Home</a>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
