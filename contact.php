<?php
include 'db.php'; // اتصال DB

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $subject = $_POST['subject'] ?? 'استعلام عام';
  $message = $_POST['message'];

  // تخزين في DB
  $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message, date) VALUES (?, ?, ?, ?, NOW())");
  $stmt->execute([$name, $email, $subject, $message]);

  // إرسال بريد (استخدم mail() أو PHPMailer للإنتاج)
  $to = 'info@yourdomain.com';
  $headers = "From: $email\r\n";
  $body = "اسم: $name\nبريد: $email\nموضوع: $subject\nرسالة: $message";
  mail($to, $subject, $body, $headers);

  // إشعار
  echo '<script>alert("تم إرسال الرسالة بنجاح!"); window.location.href = "contact.html";</script>';
}
?>