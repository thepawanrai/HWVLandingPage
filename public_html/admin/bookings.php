<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['hwv_admin_auth'])) {
    header('Location: login.php');
    exit;
}

$pdo = getDbConnection();
$statusFilter = cleanString($_GET['status'] ?? 'all', 20);
$allowedStatuses = ['all', 'paid', 'pending', 'initiated', 'failed'];
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = 'all';
}

// Update followup status
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $bookingId = (int) ($_POST['booking_id'] ?? 0);
    $followup = cleanString($_POST['followup_status'] ?? '', 20);
    if ($bookingId > 0 && in_array($followup, ['new', 'contacted', 'scheduled', 'completed'], true)) {
        $upd = $pdo->prepare('UPDATE bookings SET followup_status = :fs WHERE id = :id');
        $upd->execute([':fs' => $followup, ':id' => $bookingId]);
    }
    header('Location: bookings.php?status=' . urlencode($statusFilter));
    exit;
}

// CSV Export
if ($pdo && isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="hwv-bookings-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Booking ID', 'Name', 'Mobile', 'WhatsApp', 'City', 'Property Type', 'Main Concern', 'Mode', 'Amount INR', 'Payment Status', 'Razorpay Payment ID', 'Lead Source', 'UTM Campaign', 'Follow-up', 'Created At']);

    $rows = $pdo->query('SELECT booking_code, full_name, mobile, whatsapp, city, property_type, main_concern, consultation_mode, amount_inr, payment_status, razorpay_payment_id, lead_source, utm_campaign, followup_status, created_at FROM bookings ORDER BY created_at DESC')->fetchAll();
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

$bookings = [];
if ($pdo) {
    if ($statusFilter === 'all') {
        $bookings = $pdo->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 250')->fetchAll();
    } else {
        $stmt = $pdo->prepare('SELECT * FROM bookings WHERE payment_status = :st ORDER BY created_at DESC LIMIT 250');
        $stmt->execute([':st' => $statusFilter]);
        $bookings = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title>Bookings | Health Wealth Vaastu Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-top { background: var(--bg-deep); color: #fff; padding: 18px 0; }
    .admin-top-inner { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
    .admin-nav { display: flex; gap: 20px; align-items: center; }
    .admin-nav a { color: #cbd4d0; font-size: 0.92rem; font-weight: 500; }
    .admin-nav a:hover, .admin-nav a.active { color: #fff; text-decoration: underline; }
    .filter-bar { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-block: 24px; }
    .filter-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .filter-tab { padding: 8px 14px; border: 1px solid var(--border-hairline); border-radius: 6px; font-size: 0.85rem; background: #fff; font-weight: 500; }
    .filter-tab.active { background: var(--brand-emerald); color: #fff; border-color: var(--brand-emerald); }
    .table-wrap { background: #fff; border: 1px solid var(--border-hairline); border-radius: 10px; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    th, td { padding: 12px 14px; border-bottom: 1px solid var(--border-hairline); text-align: left; white-space: nowrap; }
    th { font-family: var(--font-display); font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-muted); background: var(--bg-canvas); }
  </style>
</head>
<body>
  <header class="admin-top">
    <div class="container admin-top-inner">
      <strong style="font-family: var(--font-display);">Health Wealth Vaastu · Bookings</strong>
      <nav class="admin-nav">
        <a href="dashboard.php">Overview</a>
        <a href="bookings.php" class="active">All Bookings</a>
        <a href="testimonials.php">Testimonials</a>
        <a href="../index.php" target="_blank">View Landing Page</a>
        <a href="logout.php">Sign Out</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding-block: 32px 64px;">
    <div class="filter-bar">
      <div class="filter-tabs">
        <?php foreach ($allowedStatuses as $st): ?>
          <a href="bookings.php?status=<?php echo e($st); ?>" class="filter-tab <?php echo $statusFilter === $st ? 'active' : ''; ?>">
            <?php echo e(ucfirst($st)); ?>
          </a>
        <?php endforeach; ?>
      </div>
      <a href="bookings.php?export=csv" class="btn btn-secondary btn-sm">Export CSV</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Booking ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>City</th>
            <th>Property Type</th>
            <th>Concern</th>
            <th>Payment</th>
            <th>Payment Ref</th>
            <th>Lead Source</th>
            <th>Date</th>
            <th>Follow-up</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($bookings)): ?>
            <tr><td colspan="11" style="text-align: center; padding: 28px; color: var(--ink-muted);">No records found for this filter.</td></tr>
          <?php else: ?>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td class="tabular-nums"><strong><?php echo e($b['booking_code']); ?></strong></td>
                <td><?php echo e($b['full_name']); ?></td>
                <td class="tabular-nums"><?php echo e($b['mobile']); ?></td>
                <td><?php echo e($b['city']); ?></td>
                <td><?php echo e($b['property_type']); ?></td>
                <td><?php echo e($b['main_concern']); ?></td>
                <td><strong><?php echo e(strtoupper($b['payment_status'])); ?></strong></td>
                <td class="tabular-nums"><?php echo e($b['razorpay_payment_id'] ?: '-'); ?></td>
                <td><?php echo e($b['lead_source']); ?></td>
                <td class="tabular-nums"><?php echo e(date('d M Y, H:i', strtotime($b['created_at']))); ?></td>
                <td>
                  <form method="post" action="bookings.php?status=<?php echo e($statusFilter); ?>" style="display:flex; gap:6px;">
                    <input type="hidden" name="csrf_token" value="<?php echo e(getCsrfToken()); ?>">
                    <input type="hidden" name="booking_id" value="<?php echo (int) $b['id']; ?>">
                    <select name="followup_status" onchange="this.form.submit()" style="padding:4px 8px; border-radius:4px; border:1px solid var(--border-hairline);">
                      <?php foreach (['new', 'contacted', 'scheduled', 'completed'] as $fs): ?>
                        <option value="<?php echo $fs; ?>" <?php echo $b['followup_status'] === $fs ? 'selected' : ''; ?>><?php echo ucfirst($fs); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
