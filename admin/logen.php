<?php
session_start();
if (isset($_POST['login'])) {
  // مثال بسيط، استخدم bcrypt في الإنتاج
  $user = $_POST['user'];
  $pass = $_POST['pass'];
  if ($user == 'admin' && $pass == 'securepassword') { // غير هذا في الإنتاج
    $_SESSION['admin'] = true;
    header('Location: dashboard.php');
    exit;
  } else {
    $error = 'بيانات خاطئة';
  }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <title>تسجيل الدخول - لوحة التحكم</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-body">
            <h3 class="text-center mb-4">تسجيل الدخول</h3>
            <?php if (isset($error)) echo '<div class="alert alert-danger">' . $error . '</div>'; ?>
            <form method="post">
              <div class="mb-3">
                <label for="user" class="form-label">اسم المستخدم</label>
                <input type="text" class="form-control" name="user" required>
              </div>
              <div class="mb-3">
                <label for="pass" class="form-label">كلمة المرور</label>
                <input type="password" class="form-control" name="pass" required>
              </div>
              <button type="submit" name="login" class="btn btn-primary w-100">دخول</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>