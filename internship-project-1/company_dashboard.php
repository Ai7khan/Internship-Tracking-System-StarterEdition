<?php
/**
 * Company Dashboard
 * Allows companies to manage their profile and internship applications
 */

require_once 'config.php';

// Check if user is logged in as company
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'company') {
    header('Location: index.php');
    exit();
}

$company_id = $_SESSION['user_id'];
$company_data = $_SESSION['user_data'];

// Handle profile update
if (isset($_POST['update_profile'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Company SET cm_name=?, cm_sector=?, cm_location=?, cm_contact_email=? WHERE company_id=?");
        $stmt->execute([
            $_POST['name'],
            $_POST['sector'],
            $_POST['location'],
            $_POST['email'],
            $company_id
        ]);
        $success_message = "Profile updated successfully!";
        
        // Update session data
        $_SESSION['user_data']['cm_name'] = $_POST['name'];
        $_SESSION['user_data']['cm_sector'] = $_POST['sector'];
        $_SESSION['user_data']['cm_location'] = $_POST['location'];
        $_SESSION['user_data']['cm_contact_email'] = $_POST['email'];
        $company_data = $_SESSION['user_data'];
        
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

// Handle internship status update
if (isset($_POST['update_status'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Internship SET in_status=? WHERE internship_id=? AND company_id=?");
        $stmt->execute([
            $_POST['new_status'],
            $_POST['internship_id'],
            $company_id
        ]);
        $success_message = "Internship status updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Status update failed: " . $e->getMessage();
    }
}

// Get internship applications for this company
$internships_stmt = $pdo->prepare("
    SELECT i.*, s.st_name, s.st_surname, s.st_email, s.st_department, s.st_GPA,
           sp.sp_name, sp.sp_surname, sp.sp_email
    FROM Internship i 
    JOIN Student s ON i.student_id = s.student_id 
    JOIN Supervisor sp ON i.supervisor_id = sp.supervisor_id 
    WHERE i.company_id = ?
    ORDER BY i.in_start_date DESC
");
$internships_stmt->execute([$company_id]);
$internships = $internships_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Dashboard - Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation bar -->
    <div class="dashboard-nav">
        <div class="container">
            <span class="nav-title">Company Dashboard - <?php echo htmlspecialchars($company_data['cm_name']); ?></span>
            <a href="index.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Company Profile Section -->
        <div class="card">
            <h2>Company Profile</h2>
            <form method="POST" action="">
                <div class="two-column">
                    <div class="form-group">
                        <label for="name">Company Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($company_data['cm_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sector">Sector:</label>
                        <input type="text" id="sector" name="sector" value="<?php echo htmlspecialchars($company_data['cm_sector']); ?>" required>
                    </div>
                </div>
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="location">Location:</label>
                        <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($company_data['cm_location']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Contact Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($company_data['cm_contact_email']); ?>" required>
                    </div>
                </div>
                
                <button type="submit" name="update_profile" class="btn">Update Profile</button>
            </form>
        </div>

        <!-- Internship Applications Section -->
        <div class="card">
            <h2>Internship Applications</h2>
            <?php if (empty($internships)): ?>
                <p>No internship applications received yet.</p>
            <?php else: ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>GPA</th>
                                <th>Supervisor</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Report Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($internships as $internship): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($internship['st_name'] . ' ' . $internship['st_surname']); ?></td>
                                <td><?php echo htmlspecialchars($internship['st_email']); ?></td>
                                <td><?php echo htmlspecialchars($internship['st_department']); ?></td>
                                <td><?php echo htmlspecialchars($internship['st_GPA']); ?></td>
                                <td><?php echo htmlspecialchars($internship['sp_name'] . ' ' . $internship['sp_surname']); ?></td>
                                <td><?php echo htmlspecialchars($internship['in_start_date']); ?></td>
                                <td><?php echo htmlspecialchars($internship['in_end_date']); ?></td>
                                <td class="status-<?php echo $internship['in_status']; ?>">
                                    <?php echo ucfirst($internship['in_status']); ?>
                                </td>
                                <td>
                                    <?php echo $internship['in_report_submitted'] ? 'Yes' : 'No'; ?>
                                </td>
                                <td>
                                    <?php if ($internship['in_status'] === 'pending'): ?>
                                        <button class="btn btn-small" onclick="showStatusModal(<?php echo $internship['internship_id']; ?>, '<?php echo htmlspecialchars($internship['st_name'] . ' ' . $internship['st_surname']); ?>')">Update Status</button>
                                    <?php else: ?>
                                        <span style="color: #888;">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Statistics Section -->
        <div class="card">
            <h2>Application Statistics</h2>
            <div class="two-column">
                <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <h3 style="color: #6b8e23;"><?php echo count($internships); ?></h3>
                    <p>Total Applications</p>
                </div>
                <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <h3 style="color: #27ae60;"><?php echo count(array_filter($internships, function($i) { return $i['in_status'] === 'approved'; })); ?></h3>
                    <p>Approved</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeStatusModal()">&times;</span>
            <h3>Update Application Status</h3>
            <form method="POST" action="">
                <input type="hidden" id="modal_internship_id" name="internship_id" value="">
                
                <div class="form-group">
                    <label>Student:</label>
                    <input type="text" id="modal_student_name" readonly>
                </div>
                
                <div class="form-group">
                    <label for="new_status">New Status:</label>
                    <select id="new_status" name="new_status" required>
                        <option value="">Select Status</option>
                        <option value="approved">Approve</option>
                        <option value="rejected">Reject</option>
                    </select>
                </div>
                
                <button type="submit" name="update_status" class="btn">Update Status</button>
                <button type="button" class="btn btn-secondary" onclick="closeStatusModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        /**
         * Shows status update modal for selected application
         */
        function showStatusModal(internshipId, studentName) {
            document.getElementById('modal_internship_id').value = internshipId;
            document.getElementById('modal_student_name').value = studentName;
            document.getElementById('statusModal').style.display = 'block';
        }

        /**
         * Closes status update modal
         */
        function closeStatusModal() {
            document.getElementById('statusModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>