<?php
require_once "config.php";

if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("location: login.php");
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT id, username, full_name, email FROM users WHERE role = 'student'";
if(!empty($search)) {
    $clean_search = mysqli_real_escape_string($conn, $search);
    $query .= " AND (full_name LIKE '%$clean_search%' OR username LIKE '%$clean_search%' OR email LIKE '%$clean_search%')";
}
$result = mysqli_query($conn, $query);

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['mark_attendance'])) {
    $date = mysqli_real_escape_string($conn, $_POST['att_date']);
    
    // Clear out any old records for this specific date first before inserting fresh states
    mysqli_query($conn, "DELETE FROM attendance WHERE attendance_date = '$date'");
    
    if(!empty($_POST['status'])) {
        foreach($_POST['status'] as $student_id => $status) {
            $s_id = intval($student_id);
            $stat = mysqli_real_escape_string($conn, $status);
            
            $user_query = mysqli_query($conn, "SELECT full_name FROM users WHERE id = $s_id");
            $user_row = mysqli_fetch_assoc($user_query);
            $s_name = mysqli_real_escape_string($conn, $user_row['full_name']);
            
            // Insert fresh clean record
            $att_sql = "INSERT INTO attendance (student_id, student_name, attendance_date, status) 
                        VALUES ($s_id, '$s_name', '$date', '$stat')";
            mysqli_query($conn, $att_sql);
        }
    }
    header("location: view_attendance.php?saved=1");
    exit;
}

if(isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM users WHERE id = $del_id");
    header("location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Database Registry</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: #f4f6f9; padding: 24px; }
        
        .navbar { display: flex; justify-content: space-between; align-items: center; background: linear-gradient(135deg, #1e1b4b, #311042); color: white; padding: 18px 32px; border-radius: 16px; margin-bottom: 20px; }
        .navbar h2 { font-size: 22px; font-weight: 700; }
        .navbar a { color: #ffc107; text-decoration: none; font-weight: bold; padding: 8px 16px; border: 1px solid #ffc107; border-radius: 10px; font-size: 14px; transition: 0.2s; }
        .navbar a:hover { background: #ffc107; color: #1e1b4b; }
        
        .sub-nav { display: flex; gap: 12px; margin-bottom: 25px; width: 100%; }
        .tab-btn { flex: 1; text-align: center; padding: 14px 16px; background: #e2e8f0; color: #475569; text-decoration: none; font-weight: 600; border-radius: 12px; transition: 0.2s; font-size: 14px; }
        .tab-btn.active { background: #4f46e5; color: white; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
        .tab-btn:hover:not(.active) { background: #cbd5e1; }

        .card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        h3 { font-size: 19px; margin-bottom: 20px; color: #1e293b; font-weight: 700; }
        .form-control { width: 100%; padding: 14px 18px; margin-bottom: 15px; border: 1px solid #ced4da; border-radius: 10px; background-color: #f8fafc; font-size: 14px; }
        
        .date-container { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; background: #f8fafc; padding: 12px 20px; border-radius: 12px; border: 1px solid #e2e8f0; }
        .date-container span { font-weight: 600; font-size: 14px; color: #475569; }
        
        .btn-success { background: #10b981; color: white; border: none; padding: 14px 24px; border-radius: 10px; font-weight: bold; cursor: pointer; width: 100%; margin-top: 20px; font-size: 15px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }
        
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 15px; }
        th, td { padding: 16px; border-bottom: 1px solid #dee2e6; text-align: left; font-size: 14.5px; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; }
        
        .pct-badge { font-weight: 700; color: #b91c1c; background: #fef2f2; padding: 4px 10px; border-radius: 6px; border: 1px solid #fee2e2; display: inline-block; }
        .badge-delete { padding: 6px 14px; font-size: 13px; border-radius: 8px; background-color: #fee2e2; color: #dc2626; text-decoration: none; font-weight: 600; }
        
        @media (max-width: 768px) {
            body { padding: 12px; }
            .navbar { padding: 16px; text-align: center; flex-direction: column; gap: 12px; }
            .sub-nav { flex-direction: column; gap: 8px; }
            .card { padding: 16px; }
            .date-container { flex-direction: column; align-items: flex-start; gap: 8px; padding: 12px; }
            .date-container input { width: 100% !important; }
            
            table, thead, tbody, th, td, tr { display: block; width: 100%; }
            thead { display: none; }
            tr { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 16px; }
            td { border: none; padding: 10px 0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #e2e8f0; text-align: right; }
            td:last-child { border-bottom: none; padding-top: 14px; }
            
            td:nth-of-type(1)::before { content: "Student Name:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(2)::before { content: "Email Address:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(3)::before { content: "Attendance Ratio:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(4)::before { content: "Mark Status:"; font-weight: 700; color: #475569; text-align: left; }
            td:nth-of-type(5)::before { content: "Operations:"; font-weight: 700; color: #475569; text-align: left; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Admin Portal Dashboard</h2>
        <a href="logout.php">Sign Out</a>
    </div>

    <div class="sub-nav">
        <a href="admin_dashboard.php" class="tab-btn active">📋 Mark Attendance</a>
        <a href="add_student.php" class="tab-btn">➕ Add Student</a>
        <a href="view_attendance.php" class="tab-btn">📅 View Attendance Logs</a>
    </div>

    <div class="card">
        <h3>📋 Student Database Registry</h3>
        <form method="GET" action="admin_dashboard.php">
            <input type="text" name="search" class="form-control" placeholder="Search students by Name or Email..." value="<?php echo htmlspecialchars($search); ?>">
        </form>

        <form action="admin_dashboard.php" method="POST">
            <div class="date-container">
                <span>Attendance Tracking Session Date:</span>
                <input type="date" name="att_date" class="form-control" style="width: auto; margin:0; padding:8px;" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email Address</th>
                        <th>Attendance ratio</th>
                        <th>Mark Status</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $student_id = $row['id'];
                            $total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM attendance WHERE student_id = $student_id");
                            $total_classes = mysqli_fetch_assoc($total_query)['total'];
                            $present_query = mysqli_query($conn, "SELECT COUNT(*) as presents FROM attendance WHERE student_id = $student_id AND status = 'Present'");
                            $present_classes = mysqli_fetch_assoc($present_query)['presents'];
                            $percentage = ($total_classes > 0) ? round(($present_classes / $total_classes) * 100) : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><span class="pct-badge"><?php echo $percentage; ?>%</span></td>
                            <td>
                                <label><input type="radio" name="status[<?php echo $row['id']; ?>]" value="Present" checked> Present</label> &nbsp;&nbsp;
                                <label><input type="radio" name="status[<?php echo $row['id']; ?>]" value="Absent"> Absent</label>
                            </td>
                            <td><a href="admin_dashboard.php?delete_id=<?php echo $row['id']; ?>" class="badge-delete" onclick="return confirm('Delete profile permanently?');">Delete</a></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; color:#888; padding: 25px;">No active student records matched.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <button type="submit" name="mark_attendance" class="btn-success">Submit Daily Attendance</button>
        </form>
    </div>
</body>
</html>