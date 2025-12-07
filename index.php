<?php
include("config.php");
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        session_regenerate_id(true);
        $_SESSION['username'] = $row['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>CCDI Visitor Log - Login</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script>
        function togglePassword() {
            const pw = document.getElementById("password");
            pw.type = pw.type === "password" ? "text" : "password";
        }
        function clearForm() {
            document.querySelector("form").reset();
        }
    </script>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #2c2c2c 100%);
            min-height: 100vh;
            color: #e0e0e0;
            position: relative;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(0, 255, 255, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(0, 255, 0, 0.1) 0%, transparent 50%);
            animation: particleMove 20s infinite linear;
            pointer-events: none;
        }
        @keyframes particleMove {
            0% { transform: translateY(0px) rotate(0deg); }
            100% { transform: translateY(-100px) rotate(360deg); }
        }
        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            width: 400px;
            color: #e0e0e0;
        }
        .card-body {
            padding: 40px;
            text-align: center;
        }
        .card-title {
            color: #00ffff;
            font-weight: 700;
            text-shadow: 0 0 10px #00ffff;
            margin-bottom: 20px;
        }
        .form-label {
            color: #e0e0e0;
            font-weight: 500;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #00ffff;
            box-shadow: 0 0 0 0.2rem rgba(0, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 198, 255, 0.5);
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 198, 255, 0.8);
        }
        .btn-outline-danger {
            background: linear-gradient(135deg, #ff6600, #ff0000);
            border: none;
            color: #fff;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(255, 102, 0, 0.5);
        }
        .btn-outline-danger:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(255, 102, 0, 0.8);
        }
        .text-danger {
            color: #ff6b6b !important;
            font-weight: 500;
        }
        .text-center {
            color: #e0e0e0;
        }
        a {
            color: #00ffff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        hr {
            border-color: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>
    <div class="card shadow-lg">
        <div class="card-body">
            <!-- Logo -->
            <img src="assets/img/ccdi_logo.jpg" alt="CCDI Logo" class="mb-3" style="max-width: 120px; height: auto;">
            
            <!-- Title -->
            <h3 class="card-title">CCDI Visitor Log System</h3>
            
            <!-- Login Form -->
            <form method="post">
                <div class="mb-3 text-start">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">Show</button>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary w-100">Login</button>
                    <button type="button" class="btn btn-outline-danger w-100" onclick="clearForm()">Clear</button>
                </div>
                <?php if(!empty($error)) echo "<p class='text-danger mt-2'>$error</p>"; ?>

                <p class="text-center mt-3 mb-0">
                    Don’t have an account? <a href="create_account.php">Create Account</a>
                </p>
            </form>
            
            <hr>
            <p class="text-center mb-0">Administrator Login :</p>
            <p class="text-center mb-0">adrianaxlaquino</p>
            <p class="text-center mb-0">114575</p>
        </div>
    </div>
</body>
</html>
