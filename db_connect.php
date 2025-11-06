<?php
// ข้อมูลการเชื่อมต่อฐานข้อมูล
// Hostname ต้องเป็นชื่อ Service ของ MySQL ใน docker-compose ซึ่งก็คือ 'db'
$host = 'db';
$user = 'my_user';           // ผู้ใช้ที่คุณตั้งใน docker-compose.yml
$pass = 'my_user_password';  // รหัสผ่านที่คุณตั้งใน docker-compose.yml
$db = 'my_database';         // ชื่อฐานข้อมูลที่คุณตั้งใน docker-compose.yml

// สร้างการเชื่อมต่อแบบ MySQLi
$conn = new mysqli($host, $user, $pass, $db);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตั้งค่า Character Set เป็น UTF8
$conn->set_charset("utf8");

// ไฟล์นี้จะถูก include ในไฟล์อื่น
?>