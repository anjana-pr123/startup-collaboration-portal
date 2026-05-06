<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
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
    <h1>Student Registration</h1>
    <p>Create your account to get started</p>
</header>

<div class="container">
    <div class="card auth-card">

        <form method="POST" action="../../controllers/StudentController.php">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Department</label>
                <input type="text" name="department" placeholder="e.g. Computer Science" required>
            </div>

            <div class="form-group">
                <label>Skills</label>
                <input type="text" name="skills" placeholder="HTML, CSS, PHP, JavaScript" required>
            </div>

            <div class="form-group">
                <label>Email (Username)</label>
                <input 
                type="email" 
                name="email" 
                placeholder="Enter your email" 
                required
                pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$"
                title="Enter a valid email address">

            </div>

            <div class="form-group">
                <label>Password</label>
                <input 
                type="password" 
                name="password" 
                placeholder="Create a strong password" 
                required
                minlength="8"
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%*?&]).{8,}"
                title="Password must be at least 8 characters, include uppercase, lowercase, number and special character">

            </div>

            <button class="btn" name="register">Register</button>

        </form>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'empty'): ?>
             <div class="error-msg">
                <?php
                    if ($_GET['error'] === 'empty') echo "All fields are mandatory ❗";
                    if ($_GET['error'] === 'email') echo "Invalid email format ❌";
                    if ($_GET['error'] === 'password') echo "Weak password ❌ Use strong password";
                    if ($_GET['error'] === 'exists') echo "Email already registered ❗";
                ?>
            </div>
        <?php endif; ?>

        <p class="auth-footer">
            Already registered?
            <a href="login.php">Login here</a><br><br>
             <a href="../../index.php">← Back to Home</a>
        </p>

    </div>
</div>

</body>
</html>
