<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: index.php"); exit; }

$users = $_SESSION['users'] ?? [];
$cart  = $_SESSION['cart']  ?? [];
$requestedId = isset($_GET['user']) ? (int)$_GET['user'] : 0;
$currentId   = (int)$_SESSION['auth']['id'];
if ($requestedId !== $currentId) { header("Location: profile.php?user={$currentId}"); exit; }

$me = null;
foreach ($users as $u) { if ($u['id'] === $currentId) { $me = $u; break; } }
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Profile · Lab Activity</title>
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
      <a class="btn btn-outline-secondary me-2" href="products.php">Products</a>
      <a class="btn btn-danger" href="index.php?logout=1">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Profile</h2>
          <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between"><span>Name</span><strong><?= h($_SESSION['auth']['name']) ?></strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Email</span><strong><?= h($_SESSION['auth']['email']) ?></strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>User ID (GET)</span><strong><?= h($me['id'] ?? $currentId) ?></strong></li>
            <li class="list-group-item d-flex justify-content-between"><span>Registered</span><strong><?= h($me['created'] ?? '-') ?></strong></li>
          </ul>
          <div class="mt-3">
            <a href="products.php" class="btn btn-primary">Browse Products</a>
          </div>
        </div>
      </div>
      <p class="small text-muted mt-2">GET: <code>profile.php?user=<?= h($currentId) ?></code></p>
    </div>

    <div class="col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Your Cart (SESSION)</h2>
          <?php if (!empty($cart)): ?>
            <div class="table-responsive">
              <table class="table table-sm align-middle">
                <thead><tr><th>Item</th><th class="text-end">Price</th></tr></thead>
                <tbody>
                  <?php foreach ($cart as $item): ?>
                    <tr>
                      <td><?= h($item['name']) ?></td>
                      <td class="text-end">₱<?= number_format($item['price']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="alert alert-info">No items yet. Add from the Products page.</div>
          <?php endif; ?>
          <a class="btn btn-outline-secondary" href="products.php">Go to Products</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
