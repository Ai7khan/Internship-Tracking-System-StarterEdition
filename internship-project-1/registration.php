<?php
/**
 * Registration Page
 * Handles user registration for students, companies, and supervisors
 */

require_once 'config.php';

// Get role from URL parameter
$role = $_GET['role'] ?? '';

// Handle form submission
if ($_POST) {
    $role = $_POST['role'];
    $success = false;
    $error = '';
    
    try {
        // Registration logic based on role
        if ($role === 'student') {
            // Student registration
            $stmt = $pdo->prepare("INSERT INTO Student (student_id, st_name, st_surname, st_email, st_department, st_GPA) VALUES (?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([
                $_POST['student_id'],
                $_POST['name'],
                $_POST['surname'],
                $_POST['email'],
                $_POST['department'],
                $_POST['gpa']
            ]);
        } 
        elseif ($role === 'company') {
            // Company registration
            $stmt = $pdo->prepare("INSERT INTO Company (cm_name, cm_sector, cm_location, cm_contact_email) VALUES (?, ?, ?, ?)");
            $success = $stmt->execute([
                $_POST['name'],
                $_POST['sector'],
                $_POST['location'],
                $_POST['email']
            ]);
        } 
        elseif ($role === 'supervisor') {
            // Supervisor registration
            $stmt = $pdo->prepare("INSERT INTO Supervisor (sp_name, sp_surname, sp_email, sp_department) VALUES (?, ?, ?, ?)");
            $success = $stmt->execute([
                $_POST['name'],
                $_POST['surname'],
                $_POST['email'],
                $_POST['department']
            ]);
        }
        
        if ($success) {
            $success_message = "Registration successful! You can now login.";
        }
        
    } catch (PDOException $e) {
        $error = "Registration failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header section -->
    <div class="header">
        <h1>Registration</h1>
        <p>Create your account</p>
    </div>

    <div class="container">
        <div class="card">
            <!-- Display success/error messages -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
                <script>
                    // Redirect to login page after 2 seconds
                    setTimeout(function() {
                        window.location.href = 'index.php';
                    }, 2000);
                </script>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <h2><?php echo ucfirst($role); ?> Registration</h2>
            
            <form method="POST" action="">
                <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">
                
                <?php if ($role === 'student'): ?>
                    <!-- Student registration form -->
                    <div class="form-group">
                        <label for="student_id">Student ID:</label>
                        <input type="text" id="student_id" name="student_id" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="surname">Surname:</label>
                        <input type="text" id="surname" name="surname" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <input type="text" id="department" name="department" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gpa">GPA:</label>
                        <input type="number" id="gpa" name="gpa" step="0.01" min="0" max="4" required>
                    </div>
                    
                <?php elseif ($role === 'company'): ?>
                    <!-- Company registration form -->
                    <div class="form-group">
                        <label for="name">Company Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sector">Sector:</label>
                        <input type="text" id="sector" name="sector" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location:</label>
                        <input type="text" id="location" name="location" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Contact Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                <?php elseif ($role === 'supervisor'): ?>
                    <!-- Supervisor registration form -->
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="surname">Surname:</label>
                        <input type="text" id="surname" name="surname" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <input type="text" id="department" name="department" required>
                    </div>
                    
                <?php else: ?>
                    <!-- Invalid role message -->
                    <div class="alert alert-error">Invalid role selected.</div>
                <?php endif; ?>
                
                <?php if (in_array($role, ['student', 'company', 'supervisor'])): ?>
                    <div style="text-align: center;">
                        <button type="submit" class="btn">Register</button>
                        <a href="index.php" class="btn btn-secondary">Back to Login</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>