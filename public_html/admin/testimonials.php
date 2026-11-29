<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (empty($_SESSION['hwv_admin_auth'])) {
    header('Location: login.php');
    exit;
}

$pdo = getDbConnection();
$flashMsg = '';
$flashType = 'info';

if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $action = cleanString($_POST['action'] ?? 'create', 20);

    try {
        if ($action === 'create') {
            $clientName = cleanString($_POST['client_name'] ?? '', 120);
            $city = cleanString($_POST['city'] ?? '', 80);
            $category = cleanString($_POST['category'] ?? '', 80);
            $formatType = ($_POST['format_type'] ?? 'written') === 'video' ? 'video' : 'written';
            $ratingRaw = $_POST['rating'] ?? '';
            $rating = ($ratingRaw !== '' && (int) $ratingRaw >= 1 && (int) $ratingRaw <= 5) ? (int) $ratingRaw : null;
            $quoteText = cleanString($_POST['quote_text'] ?? '', 1200);
            $avatarUrl = cleanString($_POST['avatar_url'] ?? '', 255);
            $videoUrlRaw = trim((string) ($_POST['video_url'] ?? ''));
            $videoUrl = null;
            if ($videoUrlRaw !== '' && filter_var($videoUrlRaw, FILTER_VALIDATE_URL)) {
                $scheme = strtolower((string) parse_url($videoUrlRaw, PHP_URL_SCHEME));
                if (in_array($scheme, ['http', 'https'], true)) {
                    $videoUrl = substr($videoUrlRaw, 0, 255);
                }
            }
            $isVerified = isset($_POST['is_verified']) ? 1 : 0;
            $isPublished = isset($_POST['is_published']) ? 1 : 0;
            $sortOrder = (int) ($_POST['sort_order'] ?? 0);

            if ($clientName === '' || $city === '' || $category === '') {
                $flashMsg = 'Client name, city, and category are required.';
                $flashType = 'error';
            } elseif ($formatType === 'written' && $quoteText === '') {
                $flashMsg = 'Please enter client feedback text for a written testimonial.';
                $flashType = 'error';
            } else {
                $stmt = $pdo->prepare('
                    INSERT INTO testimonials (client_name, city, category, format_type, rating, avatar_url, quote_text, video_url, is_verified, is_published, sort_order)
                    VALUES (:name, :city, :cat, :fmt, :rating, :avatar, :quote, :video, :verified, :published, :sort)
                ');
                $stmt->execute([
                    ':name' => $clientName,
                    ':city' => $city,
                    ':cat' => $category,
                    ':fmt' => $formatType,
                    ':rating' => $rating,
                    ':avatar' => $avatarUrl !== '' ? $avatarUrl : null,
                    ':quote' => $quoteText !== '' ? $quoteText : null,
                    ':video' => $videoUrl,
                    ':verified' => $isVerified,
                    ':published' => $isPublished,
                    ':sort' => $sortOrder,
                ]);
                $flashMsg = 'Client testimonial saved.';
            }
        } elseif ($action === 'toggle_publish') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE testimonials SET is_published = 1 - is_published WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashMsg = 'Publish status updated.';
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $flashMsg = 'Testimonial removed.';
            }
        }
    } catch (Throwable $e) {
        $flashMsg = 'Database update failed. Ensure database/schema.sql (including rating column) is imported.';
        $flashType = 'error';
    }
}

$testimonials = [];
$dbError = '';
if ($pdo) {
    try {
        $testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order ASC, id DESC')->fetchAll();
    } catch (Throwable $e) {
        $dbError = 'Testimonials table not ready. Import database/schema.sql in phpMyAdmin.';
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
  <title>Testimonials &amp; Ratings | Health Wealth Vaastu Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    .admin-top { background: var(--bg-deep); color: #fff; padding: 18px 0; }
    .admin-top-inner { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
    .admin-nav { display: flex; gap: 20px; align-items: center; }
    .admin-nav a { color: var(--ink-on-dark-muted); font-size: 0.92rem; font-weight: 500; }
    .admin-nav a:hover, .admin-nav a.active { color: #fff; text-decoration: underline; }
    .admin-grid { display: grid; grid-template-columns: 380px 1fr; gap: 28px; align-items: start; margin-top: 24px; }
    .admin-card { background: #fff; border: 1px solid var(--border-hairline); border-radius: 10px; padding: 24px; }
    .table-wrap { background: #fff; border: 1px solid var(--border-hairline); border-radius: 10px; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    th, td { padding: 12px 14px; border-bottom: 1px solid var(--border-hairline); text-align: left; vertical-align: top; }
    th { font-family: var(--font-display); font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--ink-muted); background: var(--bg-canvas); white-space: nowrap; }
    @media (max-width: 960px) { .admin-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <header class="admin-top">
    <div class="container admin-top-inner">
      <strong style="font-family: var(--font-display);">Health Wealth Vaastu · Testimonials</strong>
      <nav class="admin-nav">
        <a href="dashboard.php">Overview</a>
        <a href="bookings.php">All Bookings</a>
        <a href="testimonials.php" class="active">Testimonials</a>
        <a href="../index.php" target="_blank">View Landing Page</a>
        <a href="logout.php">Sign Out</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding-block: 32px 64px;">
    <h1 style="font-size: 1.6rem;">Verified Client Testimonials &amp; Ratings</h1>
    <p style="color: var(--ink-secondary); margin-top: 6px;">
      Only testimonials marked both <strong>Verified</strong> and <strong>Published</strong> appear in the landing page carousel.
    </p>

    <?php if ($dbError !== ''): ?>
      <div class="form-alert form-alert-error" style="margin-top: 18px;"><?php echo e($dbError); ?></div>
    <?php endif; ?>

    <?php if ($flashMsg !== ''): ?>
      <div class="form-alert <?php echo $flashType === 'error' ? 'form-alert-error' : 'form-alert-info'; ?>" style="margin-top: 18px;">
        <?php echo e($flashMsg); ?>
      </div>
    <?php endif; ?>

    <div class="admin-grid">
      <section class="admin-card">
        <h2 style="font-size: 1.15rem; margin-bottom: 16px;">Add Client Review</h2>
        <form method="post" action="testimonials.php">
          <input type="hidden" name="csrf_token" value="<?php echo e(getCsrfToken()); ?>">
          <input type="hidden" name="action" value="create">

          <div class="form-group" style="margin-bottom: 12px;">
            <label for="client_name" class="form-label">Client Name <span class="form-required">*</span></label>
            <input type="text" id="client_name" name="client_name" class="form-control" required placeholder="e.g. Rajesh Sharma">
          </div>

          <div class="form-group" style="margin-bottom: 12px;">
            <label for="city" class="form-label">City <span class="form-required">*</span></label>
            <input type="text" id="city" name="city" class="form-control" required placeholder="e.g. Udaipur, Mumbai, Delhi">
          </div>

          <div class="form-group" style="margin-bottom: 12px;">
            <label for="category" class="form-label">Category <span class="form-required">*</span></label>
            <select id="category" name="category" class="form-control" required>
              <option value="Home Vastu">Home Vastu</option>
              <option value="Business Vastu">Business Vastu</option>
              <option value="Pyramid Vastu">Pyramid Vastu</option>
              <option value="Plot Purchase Vastu">Plot Purchase Vastu</option>
              <option value="Industrial & Hospitality">Industrial &amp; Hospitality</option>
            </select>
          </div>

          <div class="form-grid" style="margin-bottom: 12px;">
            <div class="form-group">
              <label for="format_type" class="form-label">Format</label>
              <select id="format_type" name="format_type" class="form-control">
                <option value="written">Written Review</option>
                <option value="video">Video Testimonial</option>
              </select>
            </div>

            <div class="form-group">
              <label for="rating" class="form-label">Client Rating</label>
              <select id="rating" name="rating" class="form-control">
                <option value="">Not specified</option>
                <option value="5">5 / 5 Stars</option>
                <option value="4">4 / 5 Stars</option>
                <option value="3">3 / 5 Stars</option>
                <option value="2">2 / 5 Stars</option>
                <option value="1">1 / 5 Stars</option>
              </select>
            </div>
          </div>

          <div class="form-group" style="margin-bottom: 12px;">
            <label for="quote_text" class="form-label">Client Feedback</label>
            <textarea id="quote_text" name="quote_text" class="form-control" placeholder="Exact client words..."></textarea>
          </div>

          <div class="form-group" style="margin-bottom: 12px;">
            <label for="avatar_url" class="form-label">Client Portrait Path / URL (Optional)</label>
            <input type="text" id="avatar_url" name="avatar_url" class="form-control" placeholder="assets/images/testimonials/client.png">
          </div>

          <div class="form-group" style="margin-bottom: 12px;">
            <label for="video_url" class="form-label">Video URL (Optional)</label>
            <input type="url" id="video_url" name="video_url" class="form-control" placeholder="https://...">
          </div>

          <div class="form-group" style="margin-bottom: 14px;">
            <label for="sort_order" class="form-label">Display Order</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="0">
          </div>

          <div class="form-checkbox-group" style="margin-bottom: 10px;">
            <input type="checkbox" id="is_verified" name="is_verified" value="1" checked>
            <label for="is_verified">Verified genuine client feedback</label>
          </div>

          <div class="form-checkbox-group" style="margin-bottom: 18px;">
            <input type="checkbox" id="is_published" name="is_published" value="1" checked>
            <label for="is_published">Publish immediately to landing page carousel</label>
          </div>

          <button type="submit" class="btn btn-primary btn-full">Save Testimonial</button>
        </form>
      </section>

      <section class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Client</th>
              <th>Category &amp; Rating</th>
              <th>Feedback</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($testimonials)): ?>
              <tr>
                <td colspan="5" style="text-align: center; padding: 32px; color: var(--ink-muted);">
                  No client testimonials stored yet. Add verified feedback on the left to populate the carousel.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($testimonials as $item): ?>
                <tr>
                  <td>
                    <strong><?php echo e($item['client_name']); ?></strong><br>
                    <span style="color: var(--ink-muted); font-size: 0.82rem;"><?php echo e($item['city']); ?></span>
                  </td>
                  <td>
                    <span><?php echo e($item['category']); ?></span><br>
                    <span style="font-size: 0.82rem; color: var(--brand-indigo); font-weight: 600;">
                      <?php echo $item['rating'] ? e($item['rating'] . '/5 Stars') : 'Unrated'; ?>
                      · <?php echo e(ucfirst($item['format_type'])); ?>
                    </span>
                  </td>
                  <td style="max-width: 300px;">
                    <?php if (!empty($item['quote_text'])): ?>
                      <span>"<?php echo e($item['quote_text']); ?>"</span>
                    <?php endif; ?>
                    <?php if (!empty($item['video_url'])): ?>
                      <div style="margin-top: 4px;">
                        <a href="<?php echo e($item['video_url']); ?>" target="_blank" rel="noopener" style="color: var(--brand-emerald); font-weight: 600;">Video Link</a>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <strong><?php echo $item['is_published'] ? 'Published' : 'Draft'; ?></strong><br>
                    <span style="font-size: 0.8rem; color: var(--ink-muted);"><?php echo $item['is_verified'] ? 'Verified' : 'Unverified'; ?></span>
                  </td>
                  <td>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                      <form method="post" action="testimonials.php">
                        <input type="hidden" name="csrf_token" value="<?php echo e(getCsrfToken()); ?>">
                        <input type="hidden" name="action" value="toggle_publish">
                        <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                        <button type="submit" class="btn btn-secondary btn-sm">
                          <?php echo $item['is_published'] ? 'Unpublish' : 'Publish'; ?>
                        </button>
                      </form>
                      <form method="post" action="testimonials.php" onsubmit="return confirm('Delete this testimonial?');">
                        <input type="hidden" name="csrf_token" value="<?php echo e(getCsrfToken()); ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                        <button type="submit" class="btn btn-secondary btn-sm" style="color: var(--status-error);">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    </div>
  </main>
</body>
</html>
