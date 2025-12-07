<?php
include("auth.php");
include("config.php");

$id = $_GET['id'];

// Fetch visitor record
$stmt = $conn->prepare("SELECT * FROM visitors WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$visitor = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST['fullname']);
    $address  = trim($_POST['address']);
    $contact  = trim($_POST['contact']);
    $school   = trim($_POST['school_office']);
    $purpose  = $_POST['purpose'];

    if (!empty($fullname) && !empty($purpose)) {
        $stmt = $conn->prepare("UPDATE visitors 
            SET fullname=?, address=?, contact=?, school_office=?, purpose=?, date=NOW(), time=NOW() 
            WHERE id=?");
        $stmt->bind_param("sssssi", $fullname, $address, $contact, $school, $purpose, $id);
        $stmt->execute();

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Visitor</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #2c2c2c 100%);
            min-height: 100vh;
            color: #e0e0e0;
            position: relative;
            overflow-x: hidden;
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
            max-width: 600px;
            margin: 0 auto;
        }
        .gradient-header {
            background: linear-gradient(135deg, #00ffff, #00ff00);
            color: #000;
            border-radius: 20px 20px 0 0;
            padding: 20px;
            text-align: center;
            font-weight: 700;
            text-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        .card-body {
            padding: 40px;
        }
        .form-label {
            color: #e0e0e0;
            font-weight: 500;
        }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #00ffff;
            box-shadow: 0 0 0 0.2rem rgba(0, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.2);
        }
        .btn-update {
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 198, 255, 0.5);
        }
        .btn-update:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(0, 198, 255, 0.8);
        }
        .btn-cancel {
            background: linear-gradient(135deg, #ff6600, #ff0000);
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(255, 102, 0, 0.5);
        }
        .btn-cancel:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(255, 102, 0, 0.8);
        }
        .d-flex {
            gap: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="gradient-header">
            <h3><i class="bi bi-pencil-square"></i> Edit Visitor</h3>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="fullname" class="form-control" 
                           value="<?php echo htmlspecialchars($visitor['fullname']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" 
                           value="<?php echo htmlspecialchars($visitor['address']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact" class="form-control" 
                           value="<?php echo htmlspecialchars($visitor['contact']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">School/Office</label>
                    <input type="text" name="school_office" class="form-control" 
                           value="<?php echo htmlspecialchars($visitor['school_office']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Purpose</label>
                    <select name="purpose" class="form-select" required>
                        <option value="Visit" <?php if($visitor['purpose']=='Visit') echo 'selected'; ?>>Visit</option>
                        <option value="Inquiry" <?php if($visitor['purpose']=='Inquiry') echo 'selected'; ?>>Inquiry</option>
                        <option value="Exam" <?php if($visitor['purpose']=='Exam') echo 'selected'; ?>>Exam</option>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <button class="btn btn-update w-50">Update</button>
                    <a href="dashboard.php" class="btn btn-cancel w-50 text-center">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
