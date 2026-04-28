<?php
include("auth.php");
if (file_exists("../vendor/autoload.php")) {
    require("../vendor/autoload.php");
}

$student_id = $_SESSION['student_id'];
$fee_id = $_GET['fee_id'];

// Fetch fee and student details
$fee_stmt = $conn->prepare("SELECT * FROM fees WHERE id = ?");
$fee_stmt->bind_param("i", $fee_id);
$fee_stmt->execute();
$fee = $fee_stmt->get_result()->fetch_assoc();

$student_stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();

// Mock Payment & Receipt Generation
if ($fee && $student) {
    $transaction_id = 'TXN' . time() . rand(100, 999);
    $amount_paid = $fee['amount'];

    // Insert payment record
    $insert_stmt = $conn->prepare("INSERT INTO fee_payments (student_id, fee_id, amount_paid, transaction_id) VALUES (?, ?, ?, ?)");
    $insert_stmt->bind_param("iids", $student_id, $fee_id, $amount_paid, $transaction_id);
    $insert_stmt->execute();
    $payment_id = $insert_stmt->insert_id;

    // Generate PDF Receipt if TCPDF exists
    if (class_exists('TCPDF')) {
        // Ensure receipts directory exists
        $receipts_dir = __DIR__ . '/../receipts';
        if (!is_dir($receipts_dir)) {
            mkdir($receipts_dir, 0777, true);
        }

        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 20);
        $pdf->Cell(0, 15, 'RK University - Fee Receipt', 0, true, 'C');
        $pdf->SetFont('helvetica', '', 12);

        $html = '<h3>Payment Details</h3>'
              . '<p><b>Receipt ID:</b> ' . $payment_id . '</p>'
              . '<p><b>Transaction ID:</b> ' . $transaction_id . '</p>'
              . '<p><b>Student Name:</b> ' . $student['name'] . '</p>'
              . '<p><b>Enrollment No:</b> ' . $student['enrollment_no'] . '</p>'
              . '<p><b>Fee Title:</b> ' . $fee['fee_title'] . '</p>'
              . '<p><b>Amount Paid:</b> ₹' . number_format($fee['amount'], 2) . '</p>'
              . '<p><b>Payment Date:</b> ' . date('Y-m-d H:i:s') . '</p>';

        $pdf->writeHTML($html, true, false, true, false, '');
        $receipt_path = '../receipts/receipt_' . $payment_id . '.pdf';
        $pdf->Output(__DIR__ . '/' . $receipt_path, 'F');

        // Update payment record with receipt path
        $update_stmt = $conn->prepare("UPDATE fee_payments SET receipt_path = ? WHERE id = ?");
        $update_stmt->bind_param("si", $receipt_path, $payment_id);
        $update_stmt->execute();
    }

    // Redirect to payment history or success page
    header("Location: payment_history.php?msg=success");
    exit();
}
?>
