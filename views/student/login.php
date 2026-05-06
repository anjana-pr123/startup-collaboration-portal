<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <!-- <link rel="stylesheet" href="../../public/css/style.css"> -->
     <style>
       
        .auth-body {
            min-height: 100vh;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        .auth-header {
            text-align: center;
            color: #fff;
            padding: 40px 20px 20px;
        }

        .auth-header h1 {
            font-size: 32px;
            margin-bottom: 5px;
        }

        .auth-header p {
            opacity: 0.9;
        }

        /* Center card */
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding-bottom: 60px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        /* Error message */
        .error-msg {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #374151;
        }

        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99,102,241,0.2);
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #4f46e5;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #4338ca;
        }

        /* Footer */
        .auth-footer {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .auth-footer a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

     </style>
</head>
<body class="auth-body">

<header class="auth-header">
    <h1>Student Login</h1>
    <p>Welcome back! Please login to continue</p>
     
</header>

<div class="container">
    <div class="card auth-card">

        <?php if (isset($_GET['error'])): ?>
            <p class="error-msg">Invalid Email or Password</p>
        <?php endif; ?>

        <form method="POST" action="../../controllers/StudentAuthController.php">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>

            <button class="btn" name="login">Login</button>

            <p class="auth-footer">
                New Student?
                <a href="register.php">Create Account</a><br><br>
                 <a href="../../index.php">← Back to Home</a>
            </p>

        </form>

    </div>
</div>

</body>
</html>
