<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['hwv_admin_auth'])) {
    header('Location: login.php');
    exit;
}

$pdo = getDbConnection();
$stats = ['total' => 0, 'paid' => 0, 'pending' => 0, 'revenue' => 0];
$recentBookings = [];
$dbError = '';

if ($pdo) {
    try {
        $summary = $pdo->query("
            SELECT
                COUNT(*) AS total_count,
                SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END) AS paid_count,
                SUM(CASE WHEN payment_status IN ('pending', 'initiated') THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN payment_status = 'paid' THEN amount_inr ELSE 0 END) AS total_revenue
            FROM bookings
        ")->fetch();

        if ($summary) {
            $stats['total'] = (int) $summary['total_count'];
            $stats['paid'] = (int) $summary['paid_count'];
            $stats['pending'] = (int) $summary['pending_count'];
            $stats['revenue'] = (int) $summary['total_revenue'];
        }

        $recentBookings = $pdo->query('SELECT * FROM bookings ORDER BY created_at DESC LIMIT 12')->fetchAll();
    } catch (Throwable $e) {
        $dbError = 'Database tables not found. Import database/schema.sql in phpMyAdmin.';
    }
} else {
    $dbError = 'MySQL database is not configured in includes/config.php.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title>Admin Dashboard | Health Wealth Vaastu</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-top { background: var(--bg-deep); color: #fff; padding: 18px 0; }
    .admin-top-inner { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
    .admin-nav { display: flex; gap: 20px; align-items: center; }
    .admin-nav a { color: #cbd4d0; font-size: 0.92rem; font-weight: 500; }
    .admin-nav a:hover, .admin-nav a.active { color: #fff; text-decoration: underline; }
    .kpi-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-block: 28px; }
    .kpi-card { background: #fff; border: 1px solid var(--border-hairline); border-radius: 10px; padding: 20px 22px; }
    .kpi-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--ink-muted); margin-bottom: 6px; }
    .kpi-val { font-family: var(--font-display); font-size: 1.75rem; font-weight: 700; color: var(--ink-primary); }
    .table-wrap { background: #fff; border: 1px solid var(--border-hairline); border-radius: 10px; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
    th, td { padding: 13px 16px; border-bottom: 1px solid var(--border-hairline); text-align: left; white-space: nowrap; }
    th { font-family: var(--font-display); font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-muted); background: var(--bg-canvas); }
    .status-tag { font-weight: 600; font-size: 0.82rem; }
    .status-paid { color: var(--status-success); }
    .status-failed { color: var(--status-error); }
    @media (max-width: 900px) { .kpi-row { grid-template-columns: repeat(2, 1fr); } }
  </style>
</head>
<body>
  <header class="admin-top">
    <div class="container admin-top-inner">
      <strong style="font-family: var(--font-display);">Health Wealth Vaastu · Lead Manager</strong>
      <nav class="admin-nav">
        <a href="dashboard.php" class="active">Overview</a>
        <a href="bookings.php">All Bookings</a>
        <a href="testimonials.php">Testimonials</a>
        <a href="../index.php" target="_blank">View Landing Page</a>
        <a href="logout.php">Sign Out</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding-block: 32px 64px;">
    <h1 style="font-size: 1.6rem;">Consultation Overview</h1>

    <?php if ($dbError !== ''): ?>
      <div class="form-alert form-alert-error" style="margin-top: 20px;"><?php echo e($dbError); ?></div>
    <?php endif; ?>

    <div class="kpi-row">
      <div class="kpi-card">
        <div class="kpi-label">Total Enquiries</div>
        <div class="kpi-val tabular-nums"><?php echo $stats['total']; ?></div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Verified Paid Bookings</div>
        <div class="kpi-val tabular-nums" style="color: var(--status-success);"><?php echo $stats['paid']; ?></div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Pending / Incomplete</div>
        <div class="kpi-val tabular-nums"><?php echo $stats['pending']; ?></div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Verified Fee Collected</div>
        <div class="kpi-val tabular-nums">₹<?php echo number_format($stats['revenue']); ?></div>
      </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
      <h2 style="font-size: 1.15rem;">Recent Bookings</h2>
      <a href="bookings.php" class="btn btn-secondary btn-sm">Manage All Bookings</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Booking ID</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>City</th>
            <th>Property Type</th>
            <th>Concern</th>
            <th>Payment Status</th>
            <th>Lead Source</th>
            <th>Date</th>
            <th>WhatsApp Follow-up</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentBookings)): ?>
            <tr><td colspan="10" style="text-align: center; color: var(--ink-muted); padding: 28px;">No bookings recorded yet.</td></tr>
          <?php else: ?>
            <?php foreach ($recentBookings as $b): ?>
              <?php
                $waTarget = preg_replace('/\D+/', '', (string) ($b['whatsapp'] ?: $b['mobile']));
                if (strlen($waTarget) === 10) {
                    $waTarget = '91' . $waTarget;
                }
                $waFollowupText = rawurlencode("Namaste {$b['full_name']} ji, thank you for booking your Vastu Clarity Call ({$b['booking_code']}) with Health Wealth Vaastu. Our team is coordinating your session with Dr. Aneel Kummar Barjatiyaa.");
              ?>
              <tr>
                <td class="tabular-nums"><strong><?php echo e($b['booking_code']); ?></strong></td>
                <td><?php echo e($b['full_name']); ?></td>
                <td class="tabular-nums"><?php echo e($b['mobile']); ?></td>
                <td><?php echo e($b['city']); ?></td>
                <td><?php echo e($b['property_type']); ?></td>
                <td><?php echo e($b['main_concern']); ?></td>
                <td>
                  <span class="status-tag <?php echo $b['payment_status'] === 'paid' ? 'status-paid' : ($b['payment_status'] === 'failed' ? 'status-failed' : ''); ?>">
                    <?php echo e(strtoupper($b['payment_status'])); ?>
                  </span>
                </td>
                <td><?php echo e($b['lead_source']); ?></td>
                <td class="tabular-nums"><?php echo e(date('d M Y, H:i', strtotime($b['created_at']))); ?></td>
                <td>
                  <a href="https://wa.me/<?php echo e($waTarget); ?>?text=<?php echo $waFollowupText; ?>" target="_blank" rel="noopener" style="color: var(--brand-emerald); font-weight: 600; text-decoration: underline;">
                    Message Client
                  </a>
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
