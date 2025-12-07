<?php
include("config.php");
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Username already taken!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $password);
            if ($stmt->execute()) {
                $message = "Account created successfully! You can now <a href='index.php'>login</a>.";
            } else {
                $message = "Error creating account.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Account</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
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
        .btn-success {
            background: linear-gradient(135deg, #00ff00, #00ffff);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            color: #000;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 255, 0, 0.5);
        }
        .btn-success:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 255, 0, 0.8);
        }
        .text-success {
            color: #00ff00 !important;
            font-weight: 600;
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
            <h3 class="card-title text-center">Create Account</h3>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm" class="form-control" required>
                </div>
                <button class="btn btn-success w-100">Register</button>
            </form>
            <?php
            if (!empty($message)) {
                $isSuccess = str_contains($message, 'Account created successfully');
                $colorClass = $isSuccess ? 'text-success fw-bold' : 'text-danger';
                echo "<p class='mt-3 text-center $colorClass'>$message</p>";
            }
            ?>
            <hr>
            <p class="text-center mb-0">
                Already have an account? <a href="index.php">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>
