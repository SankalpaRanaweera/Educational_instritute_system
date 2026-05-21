<!-- <!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
    body {
        background-image: url('{{ asset('images/1666158334756.jpg') }}');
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
    topic {
         text-align: center;
        
          /* font-size: 60px; */
         
    }

    .login-form {
            background-color: rgba(160, 224, 210, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(7, 7, 7, 0.3);
            width: 100%;
            max-width: 400px;
        }

        .login-form input {
            height: 45px;
            border-radius: 10px;
        }
        .login-form h3 {
            text-align: center;
        }


         @media (max-width: 576px) {
             /* topic{
            font-size: 40px; */
    }
            .login-form {
                padding: 20px;
                border-radius: 10px;
            }

            .login-form input {
                height: 40px;
                font-size: 14px;
                border-radius: 8px;
            }

            .login-form h3 {
                font-size: 20px;
            
                
            }
            button {
                font-size: 14px;
            }

            
        
</style>

</head>
<body>
<div class="topic">
    <img src="LearnKey - Logo (Color).png"><br>
<h3> LearnKey Institute </h3>
    </div>
     <div class="container">
    <form method="POST" action="{{ route('login.submit') }}" class="login-form">
    @csrf
    <h3>Login</h3>
    <div class="mb-1">
    <input type="email" name="email" placeholder="Email" class="form-control" required><br>
      </div>
     <div class="mb-3">
    <input type="password" name="password" placeholder="Password" class="form-control" required><br>
    </div>
    <button type="submit" class="btn btn-light w-100">Login</button>
</form>
</div>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LearnKey Institute</title>
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">

    <style>
        body {
            background-image: url('{{ asset('images/1666158334756.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            margin: 0;
            padding: 0;
        }

        .header {
            width: 100%;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header img {
            height: 60px;
        }

        .header-title {
            flex-grow: 1;
            text-align: center;
            font-size: 40px;
            font-weight: bold;
            color: black;
            margin-right: 60px;
        }

        .form-container {
            padding: 120px 80px;
        }

        .login-form {
            background-color: rgba(160, 224, 210, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(7, 7, 7, 0.3);
            width: 100%;
            max-width: 400px;
        }

        .login-form input {
            height: 45px;
            border-radius: 10px;
        }

        .login-form h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        @media (max-width: 576px) {
            .header-title {
                font-size: 20px;
                margin-right: 0;
            }

            .header {
                flex-direction: column;
                align-items: center;
                gap: 10px;
                padding: 15px;
            }

            .form-container {
                padding: 20px;
            }

            .login-form {
                padding: 20px;
                border-radius: 10px;
            }

            .login-form input {
                height: 40px;
                font-size: 14px;
                border-radius: 8px;
            }

            button {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <img src="{{ asset('images/LearnKey - Logo (Color).png') }}" alt="Logo">
        <div class="header-title">LearnKey Institute</div>
    </div>

    <!-- Left-aligned Form -->
    <div class="form-container">
        <form method="POST" action="{{ route('login.submit') }}" class="login-form">
            @csrf
            <h3>Login</h3>
            @if ($errors->any())
                <div class="error-message">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="mb-2">
                <input type="email" name="email" placeholder="Email" class="form-control" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" placeholder="Password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-light w-100">Login</button>
        </form>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
