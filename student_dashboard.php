<?php
require_once "config.php";

// Security Guard: Agar student login nahi hai toh bahar nikal do
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "student"){
    header("location: login.php");
    exit;
}

$student_id = $_SESSION["id"];
$msg = "";

// Process: Update Contact Information
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $new_email = mysqli_real_escape_string($conn, trim($_POST['email']));
    if(mysqli_query($conn, "UPDATE users SET email = '$new_email' WHERE id = $student_id")) {
        $msg = "Profile contact updated successfully.";
    }
}

// Fetch Student Profile Data
$profile = mysqli_fetch_assoc(mysqli_query($conn, "SELECT username, full_name, email FROM users WHERE id = $student_id"));

// Fetch Student Attendance History Ledger
$attendance = mysqli_query($conn, "SELECT attendance_date, status FROM attendance WHERE student_id = $student_id ORDER BY attendance_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Workspace</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding: 24px; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, #7c3aed, #4c1d95); color: white; padding: 18px 32px; border-radius: 16px; margin-bottom: 25px; }
        .navbar h2 { font-size: 22px; font-weight: 700; }
        .navbar a { color: white; text-decoration: none; font-weight: bold; padding: 8px 16px; background: rgba(255,255,255,0.2); border-radius: 10px; }
        .grid-layout { display: grid; grid-template-columns: 1fr 1.5fr; gap: 25px; }
        @media(max-width: 800px) { .grid-layout { grid-template-columns: 1fr; } }
        .card { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        h3 { font-size: 18px; margin-bottom: 15px; color: #1e293b; }
        .profile-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #e2e8f0; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; margin: 8px 0 15px 0; border: 1px solid #e2e8f0; border-radius: 10px; background-color: #f8fafc; }
        .btn-update { background: #7c3aed; color: white; border: none; padding: 12px 24px; border-radius: 10px; cursor: pointer; font-weight: 600; width: 100%; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 14px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 600; }
        .status-present { color: #10b981; font-weight: bold; }
        .status-absent { color: #ef4444; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Student Dashboard Portal</h2>
        <a href="logout.php">Sign Out</a>
    </div>

    <?php if(!empty($msg)) echo '<div style="background:#d1fae5; color:#065f46; padding:15px; border-radius:10px; margin-bottom:20px; font-weight:600;">'.$msg.'</div>'; ?>

    <div class="grid-layout">
        <div class="card">
            <h3>👤 My Personal Profile</h3>
            <div class="profile-row"><span class="label">Legal Name:</span><strong><?php echo htmlspecialchars($profile['full_name']); ?></strong></div>
            <div class="profile-row"><span class="label">User Login Token:</span><strong><?php echo htmlspecialchars($profile['username']); ?></strong></div>
            
            <form action="student_dashboard.php" method="POST" style="margin-top: 25px;">
                <h3>🔄 Update Contact Profile</h3>
                <label style="font-size: 13px; font-weight: 600; color: #475569;">Email Vector Address:</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($profile['email']); ?>" required>
                <button type="submit" name="update_profile" class="btn-update">Commit Changes</button>
            </form>
        </div>

        <div class="card">
            <h3>📅 Verified Attendance History Logs</h3>
            <table>
                <thead>
                    <tr>
                        <th>Calendar Date</th>
                        <th>Evaluation Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($attendance) > 0): ?>
                        <?php while($att_row = mysqli_fetch_assoc($attendance)): ?>
                        <tr>
                            <td><strong><?php echo $att_row['attendance_date']; ?></strong></td>
                            <td><span class="<?php echo ($att_row['status'] == 'Present') ? 'status-present' : 'status-absent'; ?>"><?php echo $att_row['status']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="2" style="text-align: center; color: #777;">No attendance tracking entries verified yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>