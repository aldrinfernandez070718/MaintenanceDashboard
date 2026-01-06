<!DOCTYPE html>
<html lang="en">
<head>
    <!-- login.php -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Maintenance Tracker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .background-logo {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 800px;
            height: 600px;
            background-image: url('Logo.jpg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            filter: blur(8px);
            opacity: 0.9;
            z-index: 1;
        }

        /* Main container */
        .login-container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 60px 50px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            width: 450px;
            max-width: 90vw;
        }

        /* Header section */
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .company-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #67A7C6, #8BC34A);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(103, 167, 198, 0.3);
            background-image: url('Logo.jpg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
        }

        .company-logo svg {
            width: 45px;
            height: 45px;
            fill: white;
        }

        .login-title {
            font-size: 28px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 16px;
            color: #718096;
            font-weight: 400;
        }

        .login-form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group svg {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            fill: #a0aec0;
            z-index: 2;
        }

        .form-input {
            width: 100%;
            padding: 18px 18px 18px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            background: #ffffff;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #67A7C6;
            box-shadow: 0 0 0 3px rgba(103, 167, 198, 0.1);
            transform: translateY(-1px);
        }

        .form-input::placeholder {
            color: #a0aec0;
        }

        .login-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #67A7C6, #5a9bd4);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(103, 167, 198, 0.4);
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #5a9bd4, #4a8bc2);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(103, 167, 198, 0.6);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .error {
            background: #fed7d7;
            border: 1px solid #fc8181;
            color: #c53030;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }

    
        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: #718096;
            font-size: 14px;
        }


        @media (max-width: 480px) {
            .login-container {
                padding: 40px 30px;
                margin: 20px;
            }
            
            .login-title {
                font-size: 24px;
            }
            
            .form-input, .login-btn {
                padding: 15px;
                font-size: 15px;
            }
            
            .form-input {
                padding-left: 45px;
            }
        }

     
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            animation: fadeInUp 0.6s ease-out;
        }

        .form-group {
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>

    <div class="login-container">
     
        <div class="login-header">
            <div class="company-logo">
                <svg viewBox="0 0 24 24">
                    <path d="LogoFinal.jpg"/>
                </svg>
            </div>
            <h1 class="login-title">Welcome Back</h1>
            <p class="login-subtitle">Sign in to your maintenance dashboard</p>
        </div>

       
        <form class="login-form" method="POST" action="auth.php">
            <?php if (isset($_GET['error'])): ?>
                <div class="error">
                    Invalid credentials. Please try again.
                </div>
            <?php endif; ?>

            <div class="form-group">
                <svg viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <input type="text" class="form-input" name="username" placeholder="Enter your username" required>
            </div>

            <div class="form-group">
                <svg viewBox="0 0 24 24">
                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                </svg>
                <input type="password" class="form-input" name="password" placeholder="Enter your password" required>
            </div>

            <div class="form-group">
                <button type="submit" class="login-btn">Sign In</button>
            </div>
        </form>

        <div class="login-footer">
            <p>&copy; 2024 BASIC Hauling & Logistic, Inc.</p>
        </div>
    </div>
</body>
</html>