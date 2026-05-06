<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | Project Portal</title>
    <!-- <link rel="stylesheet" href="../../public/css/style.css"> -->
     <style>
        /* ========== AUTH PAGES (ADMIN / STUDENT LOGIN) ========== */

.auth-body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', sans-serif;
}

.auth-container {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.auth-card {
    width: 380px;
    padding: 40px;
    border-radius: 18px;
    text-align: center;
    color: #fff;
}

.glass {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(15px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.2);
}

.auth-card h2 {
    margin-bottom: 5px;
    font-size: 28px;
}

.subtitle {
    font-size: 14px;
    color: #ddd;
    margin-bottom: 30px;
}

/* Floating Label Inputs */

.input-group {
    position: relative;
    margin-bottom: 25px;
}

.input-group input {
    width: 100%;
    padding: 12px 10px;
    background: transparent;
    border: none;
    border-bottom: 2px solid #ccc;
    outline: none;
    color: #fff;
    font-size: 16px;
}

.input-group label {
    position: absolute;
    top: 12px;
    left: 10px;
    color: #ccc;
    font-size: 14px;
    pointer-events: none;
    transition: 0.3s ease;
}

.input-group input:focus + label,
.input-group input:valid + label {
    top: -10px;
    font-size: 12px;
    color: #00e6ff;
}

/* Buttons */

.btn {
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    border: none;
    padding: 12px 25px;
    border-radius: 30px;
    color: white;
    cursor: pointer;
    transition: 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

.btn-full {
    width: 100%;
    margin-top: 10px;
}

/* Error Message */

.error-box {
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
}


/* Back Link */

.back-home {
    margin-top: 20px;
}

.back-home a {
    color: #00e6ff;
    text-decoration: none;
}

.back-home a:hover {
    text-decoration: underline;
}

     </style>
</head>
<body class="auth-body">

<div class="auth-container">

    <div class="auth-card glass">
        <h2>🔐 Admin Login</h2>
        <p class="subtitle">Project Portal Control Panel</p>

        <?php if (isset($_GET['error'])): ?>
        <div class="error-box">❌ Invalid username or password</div>
        <?php endif; ?>


        <form method="POST" action="../../controllers/AuthController.php">

            <div class="input-group">
                <input type="text" name="username" required>
                <label>Username</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" name="login" class="btn btn-full">
                Login
            </button>
        </form>

        <div class="back-home">
            <a href="../../index.php">← Back to Home</a>
        </div>
    </div>

</div>

</body>
</html>
