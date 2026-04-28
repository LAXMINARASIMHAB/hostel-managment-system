<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get photo path to delete file
    $stmt = $conn->prepare("SELECT photo_path FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();

    if ($student) {
        // Delete photo from server if it exists
        if (!empty($student['photo_path']) && file_exists("../" . $student['photo_path'])) {
            unlink("../" . $student['photo_path']);
        }

        // Delete student record (Related records will be deleted by CASCADE if defined)
        $delete_stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['success_msg'] = "Student deleted successfully.";
        } else {
            $_SESSION['error_msg'] = "Error deleting student: " . $conn->error;
        }
        $delete_stmt->close();
    }
}

header("Location: students.php");
exit();
?>
