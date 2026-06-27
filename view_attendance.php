<?php
require_once "config.php";

if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("location: login.php");
    exit;
}

if(isset($_GET['delete_log_id'])) {
    $log_id = intval($_GET['delete_log_id']);
    mysqli_query($conn, "DELETE FROM attendance WHERE id = $log_id");
    header("location: view_attendance.php");
    exit;
}

if(isset($_POST['clear_all_logs'])) {
    mysqli_query($conn, "TRUNCATE TABLE attendance");
    header("location: view_attendance.php?cleared=1");
    exit;
}

$query = "SELECT id, attendance_date, student_name, status FROM attendance ORDER BY attendance_date DESC, student_name ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <title>View Attendance History</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f4f6f9; padding: 15px; }
        .navbar { display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, #1e1b4b, #311042); color: white; padding: 18px 24px; border-radius: 16px; margin-bottom: 20px; }
        .sub-nav { display: flex; gap: 10px; margin-bottom: 25px; width: 100%; }
        .tab-btn { flex: 1; text-align: center; padding: 12px 16px; background: #e2e8f0; color: #475569; text-decoration: none; font-weight: 600; border-radius: 10px; font-size: 14px; }
        .tab-btn.active { background: #4f46e5; color: white; }
        .card { background: white; padding: 20px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .header-box { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        h3 { font-size: 18px; color: #1e293b; font-weight: 700; }
        .btn-clear-all { background-color: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; }
        .alert-success { background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 14px; font-weight: 600; }
        .alert-info { background-color: #e0f2fe; color: #0369a1; padding: 12px; border-radius: 10px; margin-bottom: 15px; font-size: 14px; font-weight: 600; border: 1px solid #bae6fd; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 14px; border-bottom: 1px solid #dee2e6; text-align: left; font-size: 14px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; }
        .status-present { color: #10b981; background: #d1fae5; padding: 6px 12px; border-radius: 6px; font-weight: 600; }
        .status-absent { color: #dc2626; background: #fee2e2; padding: 6px 12px; border-radius: 6px; font-weight: 600; }
        .btn-delete-log { color: #dc2626; text-decoration: none; font-weight: 600; font-size: 13px; background: #fee2e2; padding: 6px 12px; border-radius: 6px; }
        @media (max-width: 768px) {
            .sub-nav { flex-direction: column; gap: 8px; }
            .card { padding: 16px; }
            .header-box { flex-direction: column; align-items: flex-start; }
            .btn-clear-all { width: 100%; text-align: center; }
            table, thead, tbody, th, td, tr { display: block; width: 100%; }
            thead { display: none; }
            tr { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px; margin-bottom: 15px; }
            td { border: none; padding: 10px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #f1f5f9; text-align: right; }
            td:last-child { border-bottom: none; padding-top: 10px; }
            td:nth-of-type(1)::before { content: "Date:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(2)::before { content: "Student Name:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(3)::before { content: "Status:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(4)::before { content: "Action:"; font-weight: 700; color: #475569; text-align: left; }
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
        <a href="add_student.php" class="tab-btn">➕ Add Student</a>
        <a href="view_attendance.php" class="tab-btn active">📅 View Attendance Logs</a>
    </div>
    <div class="card">
        <?php if(isset($_GET['cleared'])): ?>
            <div class="alert-success">🗑️ All old database history wiped out successfully!</div>
        <?php endif; ?>
        <?php if(isset($_GET['saved'])): ?>
            <div class="alert-info">🎯 Today's attendance saved successfully! </div>
        <?php endif; ?>

        <div class="header-box">
            <h3>📅 Verified Attendance History Logs</h3>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <form method="POST" onsubmit="return confirm('Wipe out history?');">
                    <button type="submit" name="clear_all_logs" class="btn-clear-all">🗑️ Clear All Logs</button>
                </form>
            <?php endif; ?>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student Name</th>
                    <th>Evaluation Status</th>
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['attendance_date']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td>
                            <span class="<?php echo ($row['status'] == 'Present') ? 'status-present' : 'status-absent'; ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><a href="view_attendance.php?delete_log_id=<?php echo $row['id']; ?>" class="btn-delete-log">Delete</a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center; color:#888; padding: 25px;">No active log history items found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>