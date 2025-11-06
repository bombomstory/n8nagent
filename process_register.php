<?php
// เชื่อมต่อฐานข้อมูล
include 'db_connect.php';

// ตรวจสอบว่ามีการส่งข้อมูลแบบ POST มาหรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. รับและทำความสะอาดข้อมูล (Sanitize)
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 2. การตรวจสอบเบื้องต้น (Validation)
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: register.php?error=" . urlencode("กรุณากรอกข้อมูลให้ครบทุกช่อง"));
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: register.php?error=" . urlencode("รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน"));
        exit();
    }

    // 3. ตรวจสอบว่า Username หรือ Email ถูกใช้ไปแล้วหรือไม่
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        header("Location: register.php?error=" . urlencode("ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้งานแล้ว"));
        $stmt_check->close();
        exit();
    }
    $stmt_check->close();

    // 4. เข้ารหัสรหัสผ่าน (Password Hashing)
    // **สำคัญมาก** เพื่อป้องกันการโจรกรรมรหัสผ่าน
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 5. บันทึกข้อมูลลงฐานข้อมูล (Prepared Statements เพื่อป้องกัน SQL Injection)
    $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        // สำเร็จ
        header("Location: register.php?success=true");
        exit();
    } else {
        // ล้มเหลว
        header("Location: register.php?error=" . urlencode("เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $conn->error));
        exit();
    }

    $stmt_insert->close();
}

$conn->close();
?>