<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Crystal Pharmacy</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="login-container">

        {{-- LEFT --}}
        <div class="login-left">

            <div class="login-content">

                <h1>Selamat Datang!</h1>

                <p>Login dengan username dan password.</p>

                @if(session('error'))
                <div class="login-error">
                    {{ session('error') }}
                </div>
                @endif

                <form action="/login" method="POST">
                    @csrf

                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" required>
                    </div>

                    <div class="input-group password-group">
                        <input type="password" id="password" name="password" placeholder="Password" required>
                        <i class="fa-solid fa-eye" id="togglePassword"></i>
                    </div>

                    <button type="submit"
                        class="btn-login">
                        Log In
                    </button>
                </form>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="login-right"></div>
    </div>

    <script>
        const password =
            document.getElementById('password');

        const togglePassword =
            document.getElementById('togglePassword');

        togglePassword.addEventListener(
            'click',
            function() {

                if (password.type === 'password') {
                    password.type = 'text';
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');

                } else {

                    password.type = 'password';
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');

                }

            }
        );
    </script>

</body>

</html>