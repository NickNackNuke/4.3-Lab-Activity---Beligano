<?php
session_start();


/* ---- Logout: only clear auth & cart, keep registered users ---- */
if (isset($_GET['logout'])) {
    unset($_SESSION['auth'], $_SESSION['cart']); // don't destroy $_SESSION['users']
    header("Location: index.php");
    exit;
}

/* ---- Init containers ---- */
if (!isset($_SESSION['users'])) $_SESSION['users'] = [];
if (!isset($_SESSION['next_user_id'])) $_SESSION['next_user_id'] = 1;

/* ---- If already logged-in, go to profile ---- */
if (isset($_SESSION['auth'])) {
    $id = (int)$_SESSION['auth']['id'];
    header("Location: profile.php?user={$id}");
    exit;
}

if (!isset($_SESSION['users'])) $_SESSION['users'] = [];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') {
        $err = 'Email and password are required.';
    } else {
        $found = null;
        foreach ($_SESSION['users'] as $u) {
            if (strcasecmp($u['email'], $email) === 0) { $found = $u; break; }
        }
        if ($found && password_verify($pass, $found['password'])) {
            $_SESSION['auth'] = ['id'=>$found['id'],'email'=>$found['email'],'name'=>$found['name']];
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            header("Location: profile.php?user={$found['id']}");
            exit;
        } else {
            $err = 'Invalid credentials or account does not exist.';
        }
    }
}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login · Lab Activity</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS & JS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Lab Activity</a>
    <div class="ms-auto">
      <a class="btn btn-outline-primary" href="register.php">Register</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-sm-10 col-md-7 col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h4 mb-3 text-center">Login</h1>

          <?php if($err): ?>
            <div class="alert alert-danger"><?= h($err) ?></div>
          <?php endif; ?>

          <form method="POST" class="vstack gap-3">
            <div>
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div>
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Sign in</button>
          </form>

          <hr class="my-4">
          <div class="d-flex justify-content-between">
            <a href="register.php" class="small">Create an account</a>
            <a href="index.php?logout=1" class="small text-danger">Clear session / Logout</a>
          </div>
        </div>
      </div>
      <p class="text-center small text-muted mt-3">POST (login) · SESSION (auth) · GET (redirect to profile.php?user=ID)</p>
    </div>
  </div>
</div>
</body>
</html>
