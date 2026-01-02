<?php
/**
 * Get Evaluation Details
 * AJAX endpoint to fetch evaluation data for modals
 */

require_once 'config.php';

// Get internship ID from request
$internship_id = $_GET['internship_id'] ?? 0;

if ($internship_id > 0) {
    try {
        // Get evaluation details with related information
        $stmt = $pdo->prepare("
            SELECT e.*, i.in_start_date, i.in_end_date, i.in_status, 
                   c.cm_name, s.sp_name, s.sp_surname, st.st_name, st.st_surname
            FROM Evaluation e
            JOIN Internship i ON e.internship_id = i.internship_id
            JOIN Company c ON i.company_id = c.company_id
            JOIN Supervisor s ON e.supervisor_id = s.supervisor_id
            JOIN Student st ON i.student_id = st.student_id
            WHERE e.internship_id = ?
        ");
        $stmt->execute([$internship_id]);
        $evaluation = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($evaluation) {
            // Display evaluation details
            echo "<div class='evaluation-details'>";
            echo "<p><strong>Student:</strong> " . htmlspecialchars($evaluation['st_name'] . ' ' . $evaluation['st_surname']) . "</p>";
            echo "<p><strong>Company:</strong> " . htmlspecialchars($evaluation['cm_name']) . "</p>";
            echo "<p><strong>Supervisor:</strong> " . htmlspecialchars($evaluation['sp_name'] . ' ' . $evaluation['sp_surname']) . "</p>";
            echo "<p><strong>Period:</strong> " . htmlspecialchars($evaluation['in_start_date'] . ' to ' . $evaluation['in_end_date']) . "</p>";
            echo "<p><strong>Grade:</strong> <span style='font-size: 1.2em; color: #6b8e23; font-weight: bold;'>" . htmlspecialchars($evaluation['ev_grade']) . "</span></p>";
            echo "<p><strong>Comments:</strong></p>";
            echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 10px;'>";
            echo nl2br(htmlspecialchars($evaluation['ev_comments']));
            echo "</div>";
            echo "<p><strong>Evaluation Date:</strong> " . htmlspecialchars($evaluation['ev_date']) . "</p>";
            echo "</div>";
        } else {
            echo "<p style='text-align: center; color: #888;'>No evaluation found for this internship yet.</p>";
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: #e74c3c;'>Error loading evaluation: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p style='color: #e74c3c;'>Invalid internship ID.</p>";
}
?>