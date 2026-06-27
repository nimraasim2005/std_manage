<?php
require_once "config.php";

if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("location: login.php");
    exit;
}

$msg = "";
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $user = mysqli_real_escape_string($conn, trim($_POST['username']));
    $name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass = password_hash("student123", PASSWORD_DEFAULT);
    
    $add_sql = "INSERT INTO users (username, password, role, full_name, email) VALUES ('$user', '$pass', 'student', '$name', '$email')";
    if(mysqli_query($conn, $add_sql)) {
        $msg = "New student profile instantiated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f4f6f9; padding: 24px; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, #1e1b4b, #311042); color: white; padding: 18px 32px; border-radius: 16px; margin-bottom: 20px; }
        .navbar h2 { font-size: 22px; font-weight: 700; }
        .navbar a { color: #ffc107; text-decoration: none; font-weight: bold; padding: 8px 16px; border: 1px solid #ffc107; border-radius: 10px; font-size: 14px; }
        
        .sub-nav { display: flex; gap: 12px; margin-bottom: 25px; width: 100%; }
        .tab-btn { flex: 1; text-align: center; padding: 14px 16px; background: #e2e8f0; color: #475569; text-decoration: none; font-weight: 600; border-radius: 12px; transition: 0.2s; font-size: 14px; }
        .tab-btn.active { background: #4f46e5; color: white; }

        .card-container { display: flex; justify-content: center; }
        .card { background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; width: 100%; max-width: 500px; }
        h3 { font-size: 18px; margin-bottom: 20px; color: #1e293b; font-weight: 700; }
        .form-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #475569; }
        .form-control { width: 100%; padding: 12px; margin-bottom: 18px; border: 1px solid #ced4da; border-radius: 10px; background-color: #f8fafc; font-size: 14px; }
        .btn-primary { background: #4f46e5; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer; width: 100%; font-size: 15px; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 12px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; text-align: center; }
        
        @media (max-width: 768px) {
            .navbar { flex-direction: column; gap: 12px; text-align: center; }
            .sub-nav { flex-direction: column; gap: 8px; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Admin Portal Dashboard</h2>
        <a href="logout.php">Sign Out</a>
    </div>

    <div class="sub-nav">
        <a href="admin_dashboard.php" class="tab-btn">📋 Mark Attendance</a>
        <a href="add_student.php" class="tab-btn active">➕ Add Student</a>
        <a href="view_attendance.php" class="tab-btn">📅 View Attendance Logs</a>
    </div>

    <div class="card-container">
        <div class="card">
            <h3>➕ Register New Student Profile</h3>
            <?php if(!empty($msg)) echo '<div class="alert-success">'.$msg.'</div>'; ?>
            
            <form action="add_student.php" method="POST" autocomplete="off">
                <label class="form-label">Student Full Name</label>
                <input type="text" name="full_name" class="form-control" placeholder="Enter full legal name..." required autocomplete="off">
                
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@student.com" required autocomplete="off">
                
                <label class="form-label">Student ID / System Token</label>
                <input type="text" name="username" class="form-control" placeholder="e.g. std1234" required autocomplete="off">
                
                <button type="submit" name="add_student" class="btn-primary">Save Student Data</button>
            </form>
        </div>
    </div>
</body>
</html>