<?php
session_start();
if (!isset($_SESSION['auth'])) { header("Location: index.php"); exit; }
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$products = [
  1 => ['name'=>'Laptop','price'=>35000],
  2 => ['name'=>'Headphones','price'=>1500],
  3 => ['name'=>'Smartphone','price'=>22000],
  4 => ['name'=>'Mechanical Keyboard','price'=>3200],
];

$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pid'])) {
    $pid = (int)$_POST['pid'];
    if (isset($products[$pid])) {
        $_SESSION['cart'][] = [
            'id'    => $pid,
            'name'  => $products[$pid]['name'],
            'price' => $products[$pid]['price'],
        ];
        $notice = $products[$pid]['name'].' added to cart!';
    }
}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
$uid = (int)($_SESSION['auth']['id'] ?? 0);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Products · Lab Activity</title>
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
      <a class="btn btn-outline-secondary me-2" href="profile.php?user=<?= $uid ?>">Profile</a>
      <a class="btn btn-danger" href="index.php?logout=1">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if ($notice): ?>
    <div class="alert alert-success"><?= h($notice) ?></div>
  <?php endif; ?>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Catalog</h2>
          <ul class="list-group">
            <?php foreach ($products as $id=>$p): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                  <div class="fw-semibold"><?= h($p['name']) ?></div>
                  <div class="text-muted small">₱<?= number_format($p['price']) ?></div>
                </div>
                <a class="btn btn-sm btn-outline-primary" href="?id=<?= $id ?>">View Details</a>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="small text-muted mt-2">GET: <code>products.php?id=2</code> to view details.</p>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-body">
          <h2 class="h5 mb-3">Details</h2>
          <?php if (isset($_GET['id']) && isset($products[(int)$_GET['id']])): 
                $p = $products[(int)$_GET['id']]; ?>
              <div class="mb-3">
                <div class="fw-semibold"><?= h($p['name']) ?></div>
                <div class="text-muted">₱<?= number_format($p['price']) ?></div>
              </div>
              <form method="POST" class="d-grid gap-2">
                <input type="hidden" name="pid" value="<?= (int)$_GET['id'] ?>">
                <button class="btn btn-primary" type="submit">Add to Cart</button>
              </form>
          <?php elseif (isset($_GET['id'])): ?>
              <div class="alert alert-danger">Product not found.</div>
          <?php else: ?>
              <div class="alert alert-info">Choose a product from the list to see details.</div>
          <?php endif; ?>
          <hr>
          <a class="btn btn-outline-secondary" href="profile.php?user=<?= $uid ?>">Back to Profile</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
