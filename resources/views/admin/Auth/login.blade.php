
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - vertae</title>
    <link rel="stylesheet" href="vertae-master.css">
    <link rel="stylesheet" href="admin-login.css">

        @vite('resources/css/app.css')
        @vite('resources/css/loginpage.css')
        @vite('resources/js/app.js')
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <!-- Logo Section -->
            <div class="login-header">
                <div class="logo-container">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 195 200" width="80" height="80">
                        <path d="M 191.16 0 L 0 0 L 0 116.68 C 0.7824232212990202 131.303185933056 5.113856792105721 145.51591684962534 12.620000000000019 158.09000000000003 C 19.70663682267041 170.01982005030013 29.785835356704048 179.89219508500338 41.860000000000035 186.73000000000005 C 57 195.34 75.66 199.81 97.47 200 L 97.53 200 C 119.34 199.81 138.05 195.34 153.14 186.73 C 165.21416464329596 179.89219508500335 175.29336317732964 170.01982005030007 182.38000000000002 158.08999999999995 C 189.8772986724631 145.53021516972555 194.20836318557747 131.33585476858374 195 116.73000000000002 L 195 0 Z M 191.16 116.68 C 191.16 116.68 190.16 195.33 97.5 196.15 C 4.810000000000002 195.33 3.8400000000000034 116.68 3.8400000000000034 116.68 L 3.8400000000000034 3.85 L 191.16 3.85 Z" fill="#000000"/>
                        <path d="M 97.49 190.66 L 97.49 190.66 C 183.38 189.87 185.62 119.66 185.67000000000002 116.66 L 185.67000000000002 9.34 L 9.31 9.34 L 9.31 116.6 C 9.36 119.6 11.57 189.87 97.49 190.66 Z" fill="#000000"/>
                    </svg>
                </div>
                <h1>vertae</h1>
                <p class="subtitle">Admin Panel</p>
            </div>

            <!-- Login Form -->
          <form action="{{route('admin.showAdminLogin')}}" method="POST">
             @csrf  
               <div class="form-group"> 
                    <label for="username" class="form-label">
                        <span class="label-icon">👤</span>
                        Username
                    </label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="password" class="form-label">
                        <span class="label-icon">🔒</span>
                        Password
                    </label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required> 
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <span id="eye-icon">👁️</span>
                        </button>
                    </div>
                </div>

                <div class="form-group form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" id="remember">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-block login-btn">
                    Sign In
                </button>
   @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>  
    @endif
            </form>
                
        </div>

        <!-- Background Decoration -->
        <div class="background-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
        </div>
    </div>


    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = '👁️';
            }
        }
    </script>
</body>
</html>
