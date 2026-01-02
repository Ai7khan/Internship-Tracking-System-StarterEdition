<?php
/**
 * Admin Dashboard
 * Allows administrators to manage all system data - students, companies, supervisors, internships, and evaluations
 */

require_once 'config.php';

$active_tab = $_GET['tab'] ?? 'students';

// Handle delete operations
if (isset($_POST['delete_record'])) {
    $table = $_POST['table'];
    $id_field = $_POST['id_field'];
    $id_value = $_POST['id_value'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM $table WHERE $id_field = ?");
        $stmt->execute([$id_value]);
        $success_message = "Record deleted successfully!";
    } catch (PDOException $e) {
        $error_message = "Delete failed: " . $e->getMessage();
    }
}

// Handle update operations
if (isset($_POST['update_student'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Student SET st_name=?, st_surname=?, st_email=?, st_department=?, st_GPA=? WHERE student_id=?");
        $stmt->execute([
            $_POST['st_name'], $_POST['st_surname'], $_POST['st_email'], 
            $_POST['st_department'], $_POST['st_GPA'], $_POST['student_id']
        ]);
        $success_message = "Student updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

if (isset($_POST['update_company'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Company SET cm_name=?, cm_sector=?, cm_location=?, cm_contact_email=? WHERE company_id=?");
        $stmt->execute([
            $_POST['cm_name'], $_POST['cm_sector'], $_POST['cm_location'], 
            $_POST['cm_contact_email'], $_POST['company_id']
        ]);
        $success_message = "Company updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

if (isset($_POST['update_supervisor'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Supervisor SET sp_name=?, sp_surname=?, sp_email=?, sp_department=? WHERE supervisor_id=?");
        $stmt->execute([
            $_POST['sp_name'], $_POST['sp_surname'], $_POST['sp_email'], 
            $_POST['sp_department'], $_POST['supervisor_id']
        ]);
        $success_message = "Supervisor updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

if (isset($_POST['update_internship'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Internship SET in_start_date=?, in_end_date=?, in_status=?, in_report_submitted=? WHERE internship_id=?");
        $stmt->execute([
            $_POST['in_start_date'], $_POST['in_end_date'], $_POST['in_status'], 
            $_POST['in_report_submitted'], $_POST['internship_id']
        ]);
        $success_message = "Internship updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

if (isset($_POST['update_evaluation'])) {
    try {
        $stmt = $pdo->prepare("UPDATE Evaluation SET ev_grade=?, ev_comments=?, ev_date=? WHERE evaluation_id=?");
        $stmt->execute([
            $_POST['ev_grade'], $_POST['ev_comments'], $_POST['ev_date'], $_POST['evaluation_id']
        ]);
        $success_message = "Evaluation updated successfully!";
    } catch (PDOException $e) {
        $error_message = "Update failed: " . $e->getMessage();
    }
}

// Get all data
$students = $pdo->query("SELECT * FROM Student ORDER BY student_id")->fetchAll();
$companies = $pdo->query("SELECT * FROM Company ORDER BY company_id")->fetchAll();
$supervisors = $pdo->query("SELECT * FROM Supervisor ORDER BY supervisor_id")->fetchAll();

$internships = $pdo->query("
    SELECT i.*, s.st_name, s.st_surname, c.cm_name, sp.sp_name as supervisor_name, sp.sp_surname as supervisor_surname
    FROM Internship i
    JOIN Student s ON i.student_id = s.student_id
    JOIN Company c ON i.company_id = c.company_id
    JOIN Supervisor sp ON i.supervisor_id = sp.supervisor_id
    ORDER BY i.internship_id
")->fetchAll();

$evaluations = $pdo->query("
    SELECT e.*, s.st_name, s.st_surname, c.cm_name, sp.sp_name as supervisor_name, sp.sp_surname as supervisor_surname
    FROM Evaluation e
    JOIN Internship i ON e.internship_id = i.internship_id
    JOIN Student s ON i.student_id = s.student_id
    JOIN Company c ON i.company_id = c.company_id
    JOIN Supervisor sp ON e.supervisor_id = sp.supervisor_id
    ORDER BY e.evaluation_id
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-tabs {
            display: flex;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .admin-tab {
            flex: 1;
            padding: 15px;
            text-align: center;
            background: #e9ecef;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #333;
        }
        .admin-tab:hover {
            background: #dee2e6;
        }
        .admin-tab.active {
            background: #6b8e23;
            color: white;
        }
        .table-actions {
            display: flex;
            gap: 5px;
        }
        .btn-edit {
            background: #17a2b8;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- Navigation bar -->
    <div class="dashboard-nav">
        <div class="container">
            <span class="nav-title">Admin Dashboard</span>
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

        <!-- Admin Tabs -->
        <div class="admin-tabs">
            <a href="?tab=students" class="admin-tab <?php echo $active_tab === 'students' ? 'active' : ''; ?>">Students</a>
            <a href="?tab=companies" class="admin-tab <?php echo $active_tab === 'companies' ? 'active' : ''; ?>">Companies</a>
            <a href="?tab=supervisors" class="admin-tab <?php echo $active_tab === 'supervisors' ? 'active' : ''; ?>">Supervisors</a>
            <a href="?tab=internships" class="admin-tab <?php echo $active_tab === 'internships' ? 'active' : ''; ?>">Internships</a>
            <a href="?tab=evaluations" class="admin-tab <?php echo $active_tab === 'evaluations' ? 'active' : ''; ?>">Evaluations</a>
        </div>

        <!-- Students Tab -->
        <?php if ($active_tab === 'students'): ?>
        <div class="card">
            <h2>Students Management</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Surname</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>GPA</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo $student['student_id']; ?></td>
                            <td><?php echo htmlspecialchars($student['st_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['st_surname']); ?></td>
                            <td><?php echo htmlspecialchars($student['st_email']); ?></td>
                            <td><?php echo htmlspecialchars($student['st_department']); ?></td>
                            <td><?php echo htmlspecialchars($student['st_GPA']); ?></td>
                            <td class="table-actions">
                                <button class="btn-edit" onclick="editStudent(<?php echo htmlspecialchars(json_encode($student)); ?>)">Edit</button>
                                <button class="btn-delete" onclick="deleteRecord('Student', 'student_id', <?php echo $student['student_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Companies Tab -->
        <?php if ($active_tab === 'companies'): ?>
        <div class="card">
            <h2>Companies Management</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Sector</th>
                            <th>Location</th>
                            <th>Contact Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $company): ?>
                        <tr>
                            <td><?php echo $company['company_id']; ?></td>
                            <td><?php echo htmlspecialchars($company['cm_name']); ?></td>
                            <td><?php echo htmlspecialchars($company['cm_sector']); ?></td>
                            <td><?php echo htmlspecialchars($company['cm_location']); ?></td>
                            <td><?php echo htmlspecialchars($company['cm_contact_email']); ?></td>
                            <td class="table-actions">
                                <button class="btn-edit" onclick="editCompany(<?php echo htmlspecialchars(json_encode($company)); ?>)">Edit</button>
                                <button class="btn-delete" onclick="deleteRecord('Company', 'company_id', <?php echo $company['company_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Supervisors Tab -->
        <?php if ($active_tab === 'supervisors'): ?>
        <div class="card">
            <h2>Supervisors Management</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Surname</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($supervisors as $supervisor): ?>
                        <tr>
                            <td><?php echo $supervisor['supervisor_id']; ?></td>
                            <td><?php echo htmlspecialchars($supervisor['sp_name']); ?></td>
                            <td><?php echo htmlspecialchars($supervisor['sp_surname']); ?></td>
                            <td><?php echo htmlspecialchars($supervisor['sp_email']); ?></td>
                            <td><?php echo htmlspecialchars($supervisor['sp_department']); ?></td>
                            <td class="table-actions">
                                <button class="btn-edit" onclick="editSupervisor(<?php echo htmlspecialchars(json_encode($supervisor)); ?>)">Edit</button>
                                <button class="btn-delete" onclick="deleteRecord('Supervisor', 'supervisor_id', <?php echo $supervisor['supervisor_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Internships Tab -->
        <?php if ($active_tab === 'internships'): ?>
        <div class="card">
            <h2>Internships Management</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Company</th>
                            <th>Supervisor</th>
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
                            <td><?php echo $internship['internship_id']; ?></td>
                            <td><?php echo htmlspecialchars($internship['st_name'] . ' ' . $internship['st_surname']); ?></td>
                            <td><?php echo htmlspecialchars($internship['cm_name']); ?></td>
                            <td><?php echo htmlspecialchars($internship['supervisor_name'] . ' ' . $internship['supervisor_surname']); ?></td>
                            <td><?php echo htmlspecialchars($internship['in_start_date']); ?></td>
                            <td><?php echo htmlspecialchars($internship['in_end_date']); ?></td>
                            <td class="status-<?php echo $internship['in_status']; ?>"><?php echo ucfirst($internship['in_status']); ?></td>
                            <td><?php echo $internship['in_report_submitted'] ? 'Yes' : 'No'; ?></td>
                            <td class="table-actions">
                                <button class="btn-edit" onclick="editInternship(<?php echo htmlspecialchars(json_encode($internship)); ?>)">Edit</button>
                                <button class="btn-delete" onclick="deleteRecord('Internship', 'internship_id', <?php echo $internship['internship_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Evaluations Tab -->
        <?php if ($active_tab === 'evaluations'): ?>
        <div class="card">
            <h2>Evaluations Management</h2>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Company</th>
                            <th>Supervisor</th>
                            <th>Grade</th>
                            <th>Comments</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($evaluations as $evaluation): ?>
                        <tr>
                            <td><?php echo $evaluation['evaluation_id']; ?></td>
                            <td><?php echo htmlspecialchars($evaluation['st_name'] . ' ' . $evaluation['st_surname']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['cm_name']); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['supervisor_name'] . ' ' . $evaluation['supervisor_surname']); ?></td>
                            <td><strong><?php echo htmlspecialchars($evaluation['ev_grade']); ?></strong></td>
                            <td><?php echo htmlspecialchars(substr($evaluation['ev_comments'], 0, 50)) . (strlen($evaluation['ev_comments']) > 50 ? '...' : ''); ?></td>
                            <td><?php echo htmlspecialchars($evaluation['ev_date']); ?></td>
                            <td class="table-actions">
                                <button class="btn-edit" onclick="editEvaluation(<?php echo htmlspecialchars(json_encode($evaluation)); ?>)">Edit</button>
                                <button class="btn-delete" onclick="deleteRecord('Evaluation', 'evaluation_id', <?php echo $evaluation['evaluation_id']; ?>)">Delete</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Student Edit Modal -->
    <div id="studentModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('studentModal')">&times;</span>
            <h3>Edit Student</h3>
            <form method="POST" action="">
                <input type="hidden" id="student_id" name="student_id">
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="st_name">Name:</label>
                        <input type="text" id="st_name" name="st_name" required>
                    </div>
                    <div class="form-group">
                        <label for="st_surname">Surname:</label>
                        <input type="text" id="st_surname" name="st_surname" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="st_email">Email:</label>
                    <input type="email" id="st_email" name="st_email" required>
                </div>
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="st_department">Department:</label>
                        <input type="text" id="st_department" name="st_department" required>
                    </div>
                    <div class="form-group">
                        <label for="st_GPA">GPA:</label>
                        <input type="number" id="st_GPA" name="st_GPA" step="0.01" min="0" max="4" required>
                    </div>
                </div>
                
                <button type="submit" name="update_student" class="btn">Update Student</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('studentModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Company Edit Modal -->
    <div id="companyModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('companyModal')">&times;</span>
            <h3>Edit Company</h3>
            <form method="POST" action="">
                <input type="hidden" id="company_id" name="company_id">
                
                <div class="form-group">
                    <label for="cm_name">Company Name:</label>
                    <input type="text" id="cm_name" name="cm_name" required>
                </div>
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="cm_sector">Sector:</label>
                        <input type="text" id="cm_sector" name="cm_sector" required>
                    </div>
                    <div class="form-group">
                        <label for="cm_location">Location:</label>
                        <input type="text" id="cm_location" name="cm_location" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="cm_contact_email">Contact Email:</label>
                    <input type="email" id="cm_contact_email" name="cm_contact_email" required>
                </div>
                
                <button type="submit" name="update_company" class="btn">Update Company</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('companyModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Supervisor Edit Modal -->
    <div id="supervisorModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('supervisorModal')">&times;</span>
            <h3>Edit Supervisor</h3>
            <form method="POST" action="">
                <input type="hidden" id="supervisor_id" name="supervisor_id">
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="sp_name">Name:</label>
                        <input type="text" id="sp_name" name="sp_name" required>
                    </div>
                    <div class="form-group">
                        <label for="sp_surname">Surname:</label>
                        <input type="text" id="sp_surname" name="sp_surname" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="sp_email">Email:</label>
                    <input type="email" id="sp_email" name="sp_email" required>
                </div>
                
                <div class="form-group">
                    <label for="sp_department">Department:</label>
                    <input type="text" id="sp_department" name="sp_department" required>
                </div>
                
                <button type="submit" name="update_supervisor" class="btn">Update Supervisor</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('supervisorModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Internship Edit Modal -->
    <div id="internshipModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('internshipModal')">&times;</span>
            <h3>Edit Internship</h3>
            <form method="POST" action="">
                <input type="hidden" id="internship_id" name="internship_id">
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="in_start_date">Start Date:</label>
                        <input type="date" id="in_start_date" name="in_start_date" required>
                    </div>
                    <div class="form-group">
                        <label for="in_end_date">End Date:</label>
                        <input type="date" id="in_end_date" name="in_end_date" required>
                    </div>
                </div>
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="in_status">Status:</label>
                        <select id="in_status" name="in_status" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="denied">Denied</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="in_report_submitted">Report Submitted:</label>
                        <select id="in_report_submitted" name="in_report_submitted" required>
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="update_internship" class="btn">Update Internship</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('internshipModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Evaluation Edit Modal -->
    <div id="evaluationModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('evaluationModal')">&times;</span>
            <h3>Edit Evaluation</h3>
            <form method="POST" action="">
                <input type="hidden" id="evaluation_id" name="evaluation_id">
                
                <div class="two-column">
                    <div class="form-group">
                        <label for="ev_grade">Grade:</label>
                        <select id="ev_grade" name="ev_grade" required>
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
                        <label for="ev_date">Date:</label>
                        <input type="date" id="ev_date" name="ev_date" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="ev_comments">Comments:</label>
                    <textarea id="ev_comments" name="ev_comments" rows="4" required></textarea>
                </div>
                
                <button type="submit" name="update_evaluation" class="btn">Update Evaluation</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('evaluationModal')">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('deleteModal')">&times;</span>
            <h3>Confirm Delete</h3>
            <p>Are you sure you want to delete this record? This action cannot be undone.</p>
            <form method="POST" action="">
                <input type="hidden" id="delete_table" name="table">
                <input type="hidden" id="delete_id_field" name="id_field">
                <input type="hidden" id="delete_id_value" name="id_value">
                
                <button type="submit" name="delete_record" class="btn btn-delete">Yes, Delete</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        /**
         * Edit Student
         */
        function editStudent(student) {
            document.getElementById('student_id').value = student.student_id;
            document.getElementById('st_name').value = student.st_name;
            document.getElementById('st_surname').value = student.st_surname;
            document.getElementById('st_email').value = student.st_email;
            document.getElementById('st_department').value = student.st_department;
            document.getElementById('st_GPA').value = student.st_GPA;
            document.getElementById('studentModal').style.display = 'block';
        }

        /**
         * Edit Company
         */
        function editCompany(company) {
            document.getElementById('company_id').value = company.company_id;
            document.getElementById('cm_name').value = company.cm_name;
            document.getElementById('cm_sector').value = company.cm_sector;
            document.getElementById('cm_location').value = company.cm_location;
            document.getElementById('cm_contact_email').value = company.cm_contact_email;
            document.getElementById('companyModal').style.display = 'block';
        }

        /**
         * Edit Supervisor
         */
        function editSupervisor(supervisor) {
            document.getElementById('supervisor_id').value = supervisor.supervisor_id;
            document.getElementById('sp_name').value = supervisor.sp_name;
            document.getElementById('sp_surname').value = supervisor.sp_surname;
            document.getElementById('sp_email').value = supervisor.sp_email;
            document.getElementById('sp_department').value = supervisor.sp_department;
            document.getElementById('supervisorModal').style.display = 'block';
        }

        /**
         * Edit Internship
         */
        function editInternship(internship) {
            document.getElementById('internship_id').value = internship.internship_id;
            document.getElementById('in_start_date').value = internship.in_start_date;
            document.getElementById('in_end_date').value = internship.in_end_date;
            document.getElementById('in_status').value = internship.in_status;
            document.getElementById('in_report_submitted').value = internship.in_report_submitted;
            document.getElementById('internshipModal').style.display = 'block';
        }

        /**
         * Edit Evaluation
         */
        function editEvaluation(evaluation) {
            document.getElementById('evaluation_id').value = evaluation.evaluation_id;
            document.getElementById('ev_grade').value = evaluation.ev_grade;
            document.getElementById('ev_comments').value = evaluation.ev_comments;
            document.getElementById('ev_date').value = evaluation.ev_date;
            document.getElementById('evaluationModal').style.display = 'block';
        }

        /**
         * Delete Record
         */
        function deleteRecord(table, idField, idValue) {
            document.getElementById('delete_table').value = table;
            document.getElementById('delete_id_field').value = idField;
            document.getElementById('delete_id_value').value = idValue;
            document.getElementById('deleteModal').style.display = 'block';
        }

        /**
         * Close Modal
         */
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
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
                