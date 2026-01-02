<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Internship Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Main header section -->
    <div class="header">
        <h1>Student Internship Tracking System</h1>
        <p>Manage and track student internships efficiently</p>
    </div>

    <div class="container">
        <div class="card">
            <h2 style="text-align: center; margin-bottom: 30px;">Welcome</h2>
            
            <!-- Role selection cards -->
            <div class="role-selector">
                <div class="role-card" onclick="showLoginForm('student')">
                    <h3>Student</h3>
                    <p>Track your internships</p>
                </div>
                <div class="role-card" onclick="showLoginForm('company')">
                    <h3>Company</h3>
                    <p>Manage internship applications</p>
                </div>
                <div class="role-card" onclick="showLoginForm('supervisor')">
                    <h3>Supervisor</h3>
                    <p>Evaluate student performance</p>
                </div>
                <div class="role-card" onclick="showLoginForm('admin')">
                    <h3>Admin</h3>
                    <p>System administration</p>
                </div>
            </div>

            <!-- Login Form (hidden by default) -->
            <div id="loginForm" style="display: none;">
                <h3 id="formTitle">Login</h3>
                <form id="loginFormElement" method="POST" action="login.php">
                    <input type="hidden" id="loginRole" name="role" value="">
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <!-- Password field only shown for admin -->
                    <div class="form-group" id="passwordGroup" style="display: none;">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password">
                    </div>
                    
                    <div style="text-align: center;">
                        <button type="submit" class="btn">Login</button>
                        <button type="button" class="btn btn-secondary" onclick="showRegistrationForm()">Register</button>
                        <button type="button" class="btn btn-secondary" onclick="goBack()">Back</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentRole = '';

        /**
         * Shows login form for selected role
         * Admin requires password, others just email verification
         */
        function showLoginForm(role) {
            currentRole = role;
            document.getElementById('loginRole').value = role;
            document.getElementById('formTitle').textContent = role.charAt(0).toUpperCase() + role.slice(1) + ' Login';
            
            // Show password field only for admin
            if (role === 'admin') {
                document.getElementById('passwordGroup').style.display = 'block';
                document.getElementById('password').required = true;
            } else {
                document.getElementById('passwordGroup').style.display = 'none';
                document.getElementById('password').required = false;
            }
            
            // Hide role selector and show login form
            document.querySelector('.role-selector').style.display = 'none';
            document.getElementById('loginForm').style.display = 'block';
        }

        /**
         * Redirects to registration page with current role
         */
        function showRegistrationForm() {
            if (currentRole) {
                window.location.href = 'registration.php?role=' + currentRole;
            } else {
                alert('Please select a role first');
            }
        }

        /**
         * Returns to role selection
         */
        function goBack() {
            document.querySelector('.role-selector').style.display = 'flex';
            document.getElementById('loginForm').style.display = 'none';
            currentRole = '';
        }
    </script>
</body>
</html>