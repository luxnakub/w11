<?php
session_start();
include 'connectdb.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM authors WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'ลบข้อมูลสำเร็จ!'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'ไม่พบข้อมูลที่ต้องการลบ'];
    }
    $stmt->close();
} else {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'ID ไม่ถูกต้อง'];
}

$conn->close();
header("Location: topic_list.php");
exit;
