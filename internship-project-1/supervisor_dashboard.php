<?php
/**
 * Supervisor Dashboard
 * Allows supervisors to manage their profile, view supervised internships, and evaluate students
 */

require_once 'config.php';

// Check if user is logged in as supervisor
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'supervisor') {
    header('Location: index.php');
    exit();
}

$supervisor_id = $_SESSION['user_id'];
$supervisor_data = $_SESSION['user_data'];

// Handle profile update
if (isset($_POST['update_profile'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Supervisor SET sp_name=?, sp_surname=?, sp_email=?, sp_department=? WHERE supervisor_id=?");
        $stmt->execute([
            $_POST['name'],
            $_POST['surname'],
            $_POST['email'],
            $_POST['department'],
            $supervisor_id
        ]);
        $success_message = "Profile updated successfully!";
        
        // Update session data
        $_SESSION['user_data']['sp_name'] = $_POST['name'];
        $_SESSION['user_data']['sp_surname'] = $_POST['surname'];
        $_SESSION['user_data']['sp_email'] = $_POST['email'];
        $_SESSION['user_data']['sp_department'] = $_POST['department'];
        $supervisor_data = $_SESSION['user_data'];
        
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

// Handle internship status update
if (isset($_POST['update_status'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Internship SET in_status = ? WHERE internship_id = ? AND supervisor_id = ?");
        $stmt->execute([
            $_POST['status'],
            $_POST['internship_id'],
            $supervisor_id
        ]);
        $success_message = "Internship status updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Status update failed: " . $e->getMessage();
    }
}

// Handle evaluation submission
if (isset($_POST['submit_evaluation'])) {
    try {
        // Check if evaluation already exists
        $check_stmt = $pdo->prepare("SELECT evaluation_id FROM Evaluation WHERE internship_id = ?");
        $check_stmt->execute([$_POST['internship_id']]);
        
        if ($check_stmt->fetch()) {
            // Update existing evaluation
            $stmt = $pdo->prepare("UPDATE Evaluation SET ev_grade=?, ev_comments=?, ev_date=? WHERE internship_id=?");
            $stmt->execute([
                $_POST['grade'],
                $_POST['comments'],
                date('Y-m-d'),
                $_POST['internship_id']
            ]);
        } else {
            // Insert new evaluation
            $stmt = $pdo->prepare("INSERT INTO Evaluation (internship_id, supervisor_id, ev_grade, ev_comments, ev_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['internship_id'],
                $supervisor_id,
                $_POST['grade'],
                $_POST['comments'],
                date('Y-m-d')
            ]);
        }
        $success_message = "Evaluation submitted successfully!";
    } catch (PDOException $e) {
        $error_message = "Evaluation submission failed: " . $e->getMessage();
    }
}

// Get supervised internships with student and company details
$internships_stmt = $pdo->prepare("
    SELECT i.*, s.st_name, s.st_surname, c.cm_name 
    FROM Internship i 
    JOIN Student s ON i.student_id = s.student_id 
    JOIN Company c ON i.company_id = c.company_id 
    WHERE i.supervisor_id = ?
    ORDER BY i.in_start_date DESC
");
$internships_stmt->execute([$supervisor_id]);
$internships = $internships_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get evaluations made by this supervisor
$evaluations_stmt = $pdo->prepare("
    SELECT e.*, i.in_start_date, i.in_end_date, s.st_name, s.st_surname, c.cm_name
    FROM Evaluation e
    JOIN Internship i ON e.internship_id = i.internship_id
    JOIN Student s ON i.student_id = s.student_id
    JOIN Company c ON i.company_id = c.company_id
    WHERE e.supervisor_id = ?
    ORDER BY e.ev_date DESC
");
$evaluations_stmt->execute([$supervisor_id]);
$evaluations = $evaluations_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard - Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation bar -->
    <div class="dashboard-nav">
        <div class="container">
            <span class="nav-title">Supervisor Dashboard - <?php echo htmlspecialchars($supervisor_data['sp_name'] . ' ' . $supervisor_data['sp_surname']); ?></span>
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

        <!-- Supervisor Profile Section -->
        <div class="card">
            <h2>My Profile</h2>
            <form method="POST" action="">
                <div class="two-column">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($supervisor_data['sp_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="surname">Surname:</label>
                        <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($supervisor_data['sp_surname']); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($supervisor_data['sp_email']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="department">Department:</label>
                    <input type="text" id="department" name="department" value="<?php echo htmlspecialchars($supervisor_data['sp_department']); ?>" required>
                </div>
                
                <button type="submit" name="update_profile" class="btn">Update Profile</button>
            </form>
        </div>

        <!-- Supervised Internships Section -->
        <div class="card">
            <h2>Supervised Internships</h2>
            <?php if (empty($internships)): ?>
                <p>No internships assigned to supervise yet.</p>
            <?php else: ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Company</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Report Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($internships as $internship): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($internship['st_name'] . ' ' . $internship['st_surname']); ?></td>
                                <td><?php echo htmlspecialchars($internship['cm_name']); ?></td>
                                <td><?php echo htmlspecialchars($internship['in_start_date']); ?></td>
                                <td><?php echo htmlspecialchars($internship['in_end_date']); ?></td>
                                <td class="status-<?php echo $internship['in_status']; ?>">
                                    <?php echo ucfirst($internship['in_status']); ?>
                                </td>
                                <td>
                                    <?php echo $internship['in_report_submitted'] ? 'Yes' : 'No'; ?>
                                </td>
                                <td>
                                    <!-- regarding the need of uptade 
                                    <button class="btn btn-small" onclick="showStatusForm(<?php echo $internship['internship_id']; ?>, '<?php echo $internship['in_status']; ?>')">Update Status</button> -->
                                    <?php if ($internship['in_report_submitted']): ?>
                                        <button class="btn btn-small" onclick="showEvaluationForm(<?php echo $internship['internship_id']; ?>, '<?php echo htmlspecialchars($internship['st_name'] . ' ' . $internship['st_surname']); ?>', '<?php echo htmlspecialchars($internship['cm_name']); ?>')">Evaluate</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- My Evaluations Section -->
        <?php if (!empty($evaluations)): ?>
        <div class="card">
            <h2>My Evaluations</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Company</th>
                            <th>Period</th>
                            <th>Grade</th>
                            <th>Comments</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evaluations as $evaluation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($evaluation['st_name'] . ' ' . $evaluation['st_surname']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['cm_name']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['in_start_date'] . ' to ' . $evaluation['in_end_date']); ?></td>
                            <td><strong><?php echo htmlspecialchars($evaluation['ev_grade']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($evaluation['ev_comments'], 0, 100)) . (strlen($evaluation['ev_comments']) > 100 ? '...' : ''); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['ev_date']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Status Update Modal 
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeStatusModal()">&times;</span>
            <h3>Update Internship Status</h3>
            <form method="POST" action="">
                <input type="hidden" id="status_internship_id" name="internship_id" value="">
                
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="denied">Denied</option>
                    </select>
                </div>
                
                <button type="submit" name="update_status" class="btn">Update Status</button>
                <button type="button" class="btn btn-secondary" onclick="closeStatusModal()">Cancel</button>
            </form>
        </div>
    </div>-->

    <!-- Evaluation Modal -->
    <div id="evaluationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEvaluationModal()">&times;</span>
            <h3>Student Evaluation</h3>
            <form method="POST" action="">
                <input type="hidden" id="eval_internship_id" name="internship_id" value="">
                
                <div class="form-group">
                    <label>Student:</label>
                    <input type="text" id="eval_student_name" readonly>
                </div>
                
                <div class="form-group">
                    <label>Company:</label>
                    <input type="text" id="eval_company_name" readonly>
                </div>
                
                <div class="form-group">
                    <label for="grade">Grade:</label>
                    <select id="grade" name="grade" required>
                        <option value="">Select Grade</option>
                        <option value="A+">A+</option>
                        <option value="A">A</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B">B</option>
                        <option value="B-">B-</option>
                        <option value="C+">C+</option>
                        <option value="C">C</option>
                        <option value="C-">C-</option>
                        <option value="D+">D+</option>
                        <option value="D">D</option>
                        <option value="F">F</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="comments">Comments:</label>
                    <textarea id="comments" name="comments" rows="5" placeholder="Enter your evaluation comments..." required></textarea>
                </div>
                
                <button type="submit" name="submit_evaluation" class="btn">Submit Evaluation</button>
                <button type="button" class="btn btn-secondary" onclick="closeEvaluationModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        /**
         * Shows status update form modal
         */
        function showStatusForm(internshipId, currentStatus) {
            document.getElementById('status_internship_id').value = internshipId;
            document.getElementById('status').value = currentStatus;
            document.getElementById('statusModal').style.display = 'block';
        }

        /**
         * Closes status modal
         */
        function closeStatusModal() {
            document.getElementById('statusModal').style.display = 'none';
        }

        /**
         * Shows evaluation form modal
         */
        function showEvaluationForm(internshipId, studentName, companyName) {
            document.getElementById('eval_internship_id').value = internshipId;
            document.getElementById('eval_student_name').value = studentName;
            document.getElementById('eval_company_name').value = companyName;
            document.getElementById('evaluationModal').style.display = 'block';
        }

        /**
         * Closes evaluation modal
         */
        function closeEvaluationModal() {
            document.getElementById('evaluationModal').style.display = 'none';
            // Reset form
            document.getElementById('grade').value = '';
            document.getElementById('comments').value = '';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>