<?php
/**
 * Student Dashboard
 * Allows students to manage their profile, apply for internships, and view evaluations
 */

require_once 'config.php';

// Check if user is logged in as student
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    header('Location: index.php');
    exit();
}

$student_id = $_SESSION['user_id'];
$student_data = $_SESSION['user_data'];

// Handle profile update
if (isset($_POST['update_profile'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Student SET st_name=?, st_surname=?, st_email=?, st_department=?, st_GPA=? WHERE student_id=?");
        $stmt->execute([
            $_POST['name'],
            $_POST['surname'],
            $_POST['email'],
            $_POST['department'],
            $_POST['gpa'],
            $student_id
        ]);
        $success_message = "Profile updated successfully!";
        
        // Update session data
        $_SESSION['user_data']['st_name'] = $_POST['name'];
        $_SESSION['user_data']['st_surname'] = $_POST['surname'];
        $_SESSION['user_data']['st_email'] = $_POST['email'];
        $_SESSION['user_data']['st_department'] = $_POST['department'];
        $_SESSION['user_data']['st_GPA'] = $_POST['gpa'];
        $student_data = $_SESSION['user_data'];
        
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

// Handle internship application
if (isset($_POST['apply_internship'])) {
    try {
        // Try to get a supervisor from the same department
        $supervisor_stmt = $pdo->prepare("SELECT supervisor_id FROM Supervisor WHERE sp_department = ? ORDER BY RAND() LIMIT 1");
        $supervisor_stmt->execute([$student_data['st_department']]);
        $supervisor = $supervisor_stmt->fetch(PDO::FETCH_ASSOC);

        // Fallback to any supervisor if none found in same department
        if (!$supervisor) {
            $supervisor_stmt = $pdo->prepare("SELECT supervisor_id FROM Supervisor ORDER BY RAND() LIMIT 1");
            $supervisor_stmt->execute();
            $supervisor = $supervisor_stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        if ($supervisor) {
            $stmt = $pdo->prepare("INSERT INTO Internship (student_id, company_id, supervisor_id, in_start_date, in_end_date, in_status, in_report_submitted) VALUES (?, ?, ?, ?, ?, 'pending', 0)");
            $stmt->execute([
                $student_id,
                $_POST['company_id'],
                $supervisor['supervisor_id'],
                $_POST['start_date'],
                $_POST['end_date']
            ]);
            $success_message = "Application submitted successfully!";
        } else {
            $error_message = "No supervisors available. Please contact admin.";
        }
    } catch (PDOException $e) {
        $error_message = "Application failed: " . $e->getMessage();
    }
}

// Handle report submission toggle
if (isset($_POST['toggle_report'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Internship SET in_report_submitted = ? WHERE internship_id = ? AND student_id = ?");
        $stmt->execute([
            $_POST['report_status'],
            $_POST['internship_id'],
            $student_id
        ]);
        $success_message = "Report status updated!";
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

// Get companies for application
$companies_stmt = $pdo->prepare("SELECT * FROM Company");
$companies_stmt->execute();
$companies = $companies_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get student's internships with company and supervisor details
$internships_stmt = $pdo->prepare("
    SELECT i.*, c.cm_name, s.sp_name, s.sp_surname, s.sp_email 
    FROM Internship i 
    JOIN Company c ON i.company_id = c.company_id 
    JOIN Supervisor s ON i.supervisor_id = s.supervisor_id 
    WHERE i.student_id = ?
    ORDER BY i.in_start_date DESC
");
$internships_stmt->execute([$student_id]);
$internships = $internships_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get evaluations for approved internships with submitted reports
$evaluations_stmt = $pdo->prepare("
    SELECT e.*, i.in_start_date, i.in_end_date, c.cm_name, s.sp_name, s.sp_surname
    FROM Evaluation e
    JOIN Internship i ON e.internship_id = i.internship_id
    JOIN Company c ON i.company_id = c.company_id
    JOIN Supervisor s ON e.supervisor_id = s.supervisor_id
    WHERE i.student_id = ?
    ORDER BY e.ev_date DESC
");
$evaluations_stmt->execute([$student_id]);
$evaluations = $evaluations_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation bar -->
    <div class="dashboard-nav">
        <div class="container">
            <span class="nav-title">Student Dashboard - <?php echo htmlspecialchars($student_data['st_name'] . ' ' . $student_data['st_surname']); ?></span>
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

        <!-- Student Profile Section -->
        <div class="card">
            <h2>My Profile</h2>
            <form method="POST" action="">
                <div class="two-column">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($student_data['st_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="surname">Surname:</label>
                        <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($student_data['st_surname']); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($student_data['st_email']); ?>" required>
                </div>
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <input type="text" id="department" name="department" value="<?php echo htmlspecialchars($student_data['st_department']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gpa">GPA:</label>
                        <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="4" value="<?php echo htmlspecialchars($student_data['st_GPA']); ?>" required>
                    </div>
                </div>
                
                <button type="submit" name="update_profile" class="btn">Update Profile</button>
            </form>
        </div>

        <!-- Available Companies Section -->
        <div class="card">
            <h2>Available Companies</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Company Name</th>
                            <th>Sector</th>
                            <th>Location</th>
                            <th>Contact Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $company): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($company['cm_name']); ?></td>
                            <td><?php echo htmlspecialchars($company['cm_sector']); ?></td>
                            <td><?php echo htmlspecialchars($company['cm_location']); ?></td>
                            <td><?php echo htmlspecialchars($company['cm_contact_email']); ?></td>
                            <td>
                                <button class="btn btn-small" onclick="showApplicationForm(<?php echo $company['company_id']; ?>, '<?php echo htmlspecialchars($company['cm_name']); ?>')">Apply</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- My Internships Section -->
        <div class="card">
            <h2>My Internships</h2>
            <?php if (empty($internships)): ?>
                <p>No internships found. Apply to companies above!</p>
            <?php else: ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Supervisor</th>
                                <th>Supervisor Email</th>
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
                                <td><?php echo htmlspecialchars($internship['cm_name']); ?></td>
                                <td><?php echo htmlspecialchars($internship['sp_name'] . ' ' . $internship['sp_surname']); ?></td>
                                <td><?php echo htmlspecialchars($internship['sp_email']); ?></td>
                                <td><?php echo htmlspecialchars($internship['in_start_date']); ?></td>
                                <td><?php echo htmlspecialchars($internship['in_end_date']); ?></td>
                                <td class="status-<?php echo $internship['in_status']; ?>">
                                    <?php echo ucfirst($internship['in_status']); ?>
                                </td>
                                <td>
                                    <?php if ($internship['in_status'] === 'approved'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="internship_id" value="<?php echo $internship['internship_id']; ?>">
                                            <input type="hidden" name="report_status" value="<?php echo $internship['in_report_submitted'] ? '0' : '1'; ?>">
                                            <button type="submit" name="toggle_report" class="btn btn-small <?php echo $internship['in_report_submitted'] ? 'btn-secondary' : ''; ?>">
                                                <?php echo $internship['in_report_submitted'] ? 'Submitted' : 'Mark as Submitted'; ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #888;">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-small" onclick="viewEvaluation(<?php echo $internship['internship_id']; ?>)">View Evaluation</button>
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
        <!--
        <div class="card">
            <h2>My Evaluations</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Company</th>
                            <th>Supervisor</th>
                            <th>Period</th>
                            <th>Grade</th>
                            <th>Comments</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evaluations as $evaluation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($evaluation['cm_name']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['sp_name'] . ' ' . $evaluation['sp_surname']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['in_start_date'] . ' to ' . $evaluation['in_end_date']); ?></td>
                            <td><strong><?php echo htmlspecialchars($evaluation['ev_grade']); ?></strong></td>
                            <td><?php echo htmlspecialchars($evaluation['ev_comments']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['ev_date']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        -->
        <?php endif; ?>
    </div> 

    <!-- Application Modal -->
    <div id="applicationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Apply for Internship</h3>
            <form method="POST" action="">
                <input type="hidden" id="modal_company_id" name="company_id" value="">
                
                <div class="form-group">
                    <label>Company:</label>
                    <input type="text" id="modal_company_name" readonly>
                </div>
                
                <div class="form-group">
                    <label for="start_date">Start Date:</label>
                    <input type="date" id="start_date" name="start_date" required>
                </div>
                
                <div class="form-group">
                    <label for="end_date">End Date:</label>
                    <input type="date" id="end_date" name="end_date" required>
                </div>
                
                <button type="submit" name="apply_internship" class="btn">Submit Application</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Evaluation Modal -->
    <div id="evaluationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEvaluationModal()">&times;</span>
            <h3>Evaluation Details</h3>
            <div id="evaluationContent">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>

    <script>
        /**
         * Shows application form modal for selected company
         */
        function showApplicationForm(companyId, companyName) {
            document.getElementById('modal_company_id').value = companyId;
            document.getElementById('modal_company_name').value = companyName;
            document.getElementById('applicationModal').style.display = 'block';
        }

        /**
         * Closes application modal
         */
        function closeModal() {
            document.getElementById('applicationModal').style.display = 'none';
        }

        /**
         * Views evaluation for specific internship
         */
        function viewEvaluation(internshipId) {
            // Make AJAX request to get evaluation
            fetch('get_evaluation.php?internship_id=' + internshipId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('evaluationContent').innerHTML = data;
                    document.getElementById('evaluationModal').style.display = 'block';
                })
                .catch(error => {
                    alert('Error loading evaluation: ' + error);
                });
        }

        /**
         * Closes evaluation modal
         */
        function closeEvaluationModal() {
            document.getElementById('evaluationModal').style.display = 'none';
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