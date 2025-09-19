<?php
session_start();
if (!isset($_SESSION['users'])) $_SESSION['users'] = [];
if (!isset($_SESSION['next_user_id'])) $_SESSION['next_user_id'] = 1;

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $pass === '') {
        $err = 'All fields are required.';
    } else {
        foreach ($_SESSION['users'] as $u) {
            if (strcasecmp($u['email'], $email) === 0) {
                $err = 'Email is already registered.'; break;
            }
        }
        if ($err === '') {
            $id = $_SESSION['next_user_id']++;
            $_SESSION['users'][] = [
                'id'       => $id,
                'name'     => $name,
                'email'    => $email,
                'password' => password_hash($pass, PASSWORD_DEFAULT),
                'created'  => date('Y-m-d H:i:s')
            ];
            $_SESSION['auth'] = ['id'=>$id,'email'=>$email,'name'=>$name];
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            header("Location: profile.php?user={$id}");
            exit;
        }
    }
}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register · Lab Activity</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS & JS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Lab Activity</a>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-7 col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h4 mb-3 text-center">Create an Account</h1>

          <?php if($err): ?>
            <div class="alert alert-danger"><?= h($err) ?></div>
          <?php endif; ?>

          <form method="POST" class="vstack gap-3">
            <div>
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control" required>
            </div>
            <div>
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div>
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Register</button>
          </form>

          <hr class="my-4">
          <div class="d-flex justify-content-between">
            <a href="index.php" class="small">Back to login</a>
            <a href="index.php?logout=1" class="small text-danger">Clear session</a>
          </div>
        </div>
      </div>
      <p class="text-center small text-muted mt-3">POST → SESSION(users, auth) → GET to profile.php?user=ID</p>
    </div>
  </div>
</div>
</body>
</html>
