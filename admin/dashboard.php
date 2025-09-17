<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

// اتصال DB (افترض db.php يحتوي على الاتصال)
include 'db.php';

$visits = 0; // مثال: سحب من Google Analytics أو DB
// $visits = // query لعدد الزيارات
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>لوحة التحكم</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">لوحة التحكم</a>
      <a href="logout.php" class="btn btn-outline-light">خروج</a>
    </div>
  </nav>
  <div class="container mt-4">
    <h1>مرحبا، أدمن</h1>
    <div class="row">
      <div class="col-md-4">
        <div class="card shadow mb-4">
          <div class="card-body">
            <h5>عدد الزيارات</h5>
            <p class="display-4"><?php echo $visits; ?></p>
            <a href="reports.php" class="btn btn-secondary">عرض التقارير (Google Analytics)</a>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <h3>إدارة المحتوى</h3>
        <ul class="list-group">
          <li class="list-group-item"><a href="manage-services.php">إدارة الخدمات (إضافة/تعديل/حذف)</a></li>
          <li class="list-group-item"><a href="manage-posts.php">إدارة المدونة</a></li>
          <li class="list-group-item"><a href="manage-contacts.php">إدارة الرسائل</a></li>
          <li class="list-group-item"><a href="manage-uploads.php">تحميل ملفات/صور</a></li>
          <li class="list-group-item"><a href="settings.php">إعدادات الموقع (SEO, لغات)</a></li>
        </ul>
      </div>
    </div>
  </div>
</body>
</html>