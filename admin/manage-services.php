<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
include 'db.php';

// عرض الخدمات
$stmt = $pdo->query("SELECT * FROM services");
$services = $stmt->fetchAll();

// إضافة خدمة جديدة
if (isset($_POST['add'])) {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $stmt = $pdo->prepare("INSERT INTO services (title, description) VALUES (?, ?)");
  $stmt->execute([$title, $description]);
  header('Location: manage-services.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>إدارة الخدمات</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- nav من dashboard -->
  <div class="container mt-4">
    <h2>إدارة الخدمات</h2>
    <form method="post" class="mb-4">
      <div class="mb-3">
        <label>عنوان الخدمة</label>
        <input type="text" name="title" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
      </div>
      <button type="submit" name="add" class="btn btn-success">إضافة خدمة</button>
    </form>
    <table class="table table-striped">
      <thead>
        <tr><th>ID</th><th>عنوان</th><th>وصف</th><th>إجراءات</th></tr>
      </thead>
      <tbody>
        <?php foreach ($services as $service): ?>
          <tr>
            <td><?php echo $service['id']; ?></td>
            <td><?php echo $service['title']; ?></td>
            <td><?php echo substr($service['description'], 0, 100); ?>...</td>
            <td>
              <a href="edit-service.php?id=<?php echo $service['id']; ?>" class="btn btn-warning btn-sm">تعديل</a>
              <a href="delete-service.php?id=<?php echo $service['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟');">حذف</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>