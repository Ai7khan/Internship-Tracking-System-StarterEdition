<?php
/**
 * Login Handler
 * Authenticates users and redirects to appropriate dashboard
 */

require_once 'config.php';

if ($_POST) {
    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'] ?? '';
    
    $user_found = false;
    $user_data = null;
    
    try {
        // Admin authentication with hardcoded password
        if ($role === 'admin') {
            if ($email === 'admin@org' && $password === 'admin123') { // Simple admin password
                $_SESSION['user_role'] = 'admin';
                $_SESSION['user_id'] = 'admin';
                $_SESSION['user_name'] = 'Administrator';
                header('Location: admin_dashboard.php');
                exit();
            } else {
                $error = "Invalid admin credentials";
            }
        } 
        // Student authentication
        elseif ($role === 'student') {
            $stmt = $pdo->prepare("SELECT * FROM Student WHERE st_email = ?");
            $stmt->execute([$email]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user_data) {
                $_SESSION['user_role'] = 'student';
                $_SESSION['user_id'] = $user_data['student_id'];
                $_SESSION['user_data'] = $user_data;
                header('Location: student_dashboard.php');
                exit();
            }
        } 
        // Company authentication
        elseif ($role === 'company') {
            $stmt = $pdo->prepare("SELECT * FROM Company WHERE cm_contact_email = ?");
            $stmt->execute([$email]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user_data) {
                $_SESSION['user_role'] = 'company';
                $_SESSION['user_id'] = $user_data['company_id'];
                $_SESSION['user_data'] = $user_data;
                header('Location: company_dashboard.php');
                exit();
            }
        } 
        // Supervisor authentication
        elseif ($role === 'supervisor') {
            $stmt = $pdo->prepare("SELECT * FROM Supervisor WHERE sp_email = ?");
            $stmt->execute([$email]);
            $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user_data) {
                $_SESSION['user_role'] = 'supervisor';
                $_SESSION['user_id'] = $user_data['supervisor_id'];
                $_SESSION['user_data'] = $user_data;
                header('Location: supervisor_dashboard.php');
                exit();
            }
        }
        
        // If no user found
        if (!$user_data && $role !== 'admin') {
            $error = "No account found with this email for the selected role";
        }
        
    } catch (PDOException $e) {
        $error = "Login failed: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Error - Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header section -->
    <div class="header">
        <h1>Login Error</h1>
    </div>

    <div class="container">
        <div class="card">
            <!-- Display error message -->
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" class="btn">Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>