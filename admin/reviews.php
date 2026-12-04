<?php
$pageTitle = 'Google Reviews Management';
$pageSubtitle = 'Manage verified client reviews, star ratings, and testimonial quotes';
require_once __DIR__ . '/header.php';

$reviews = get_reviews();
$successMsg = '';
$errorMsg = '';

// Handle Actions
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errorMsg = 'Invalid security token. Please refresh and try again.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add_review') {
            $authorName = trim($_POST['author_name'] ?? '');
            $authorRole = trim($_POST['author_role'] ?? '');
            $rating = intval($_POST['rating'] ?? 5);
            $timeAgo = trim($_POST['time_ago'] ?? 'Recent');
            $text = trim($_POST['text'] ?? '');
            $verified = !empty($_POST['verified_google']);

            if ($authorName === '' || $text === '') {
                $errorMsg = 'Author name and review text are required.';
            } else {
                $colors = ['#1a73e8', '#ea4335', '#34a853', '#fbbc05', '#9334e8', '#0284c7'];
                $newId = 1;
                foreach ($reviews as $r) {
                    if (($r['id'] ?? 0) >= $newId) {
                        $newId = ($r['id'] ?? 0) + 1;
                    }
                }
                $reviews[] = [
                    'id' => $newId,
                    'author_name' => $authorName,
                    'author_role' => $authorRole,
                    'rating' => max(1, min(5, $rating)),
                    'time_ago' => $timeAgo ?: 'Recent',
                    'verified_google' => $verified,
                    'text' => $text,
                    'avatar_bg' => $colors[array_rand($colors)]
                ];
                save_reviews($reviews);
                $successMsg = 'New review added successfully!';
            }
        } elseif ($action === 'edit_review') {
            $reviewId = intval($_POST['review_id'] ?? 0);
            $authorName = trim($_POST['author_name'] ?? '');
            $authorRole = trim($_POST['author_role'] ?? '');
            $rating = intval($_POST['rating'] ?? 5);
            $timeAgo = trim($_POST['time_ago'] ?? '');
            $text = trim($_POST['text'] ?? '');
            $verified = !empty($_POST['verified_google']);

            $found = false;
            foreach ($reviews as $idx => $r) {
                if (($r['id'] ?? 0) === $reviewId) {
                    $reviews[$idx]['author_name'] = $authorName;
                    $reviews[$idx]['author_role'] = $authorRole;
                    $reviews[$idx]['rating'] = max(1, min(5, $rating));
                    $reviews[$idx]['time_ago'] = $timeAgo ?: 'Recent';
                    $reviews[$idx]['verified_google'] = $verified;
                    $reviews[$idx]['text'] = $text;
                    $found = true;
                    break;
                }
            }
            if ($found) {
                save_reviews($reviews);
                $successMsg = 'Review #' . $reviewId . ' updated successfully!';
            } else {
                $errorMsg = 'Review not found.';
            }
        } elseif ($action === 'delete_review') {
            $reviewId = intval($_POST['review_id'] ?? 0);
            $initialCount = count($reviews);
            $reviews = array_values(array_filter($reviews, fn($r) => ($r['id'] ?? 0) !== $reviewId));
            if (count($reviews) < $initialCount) {
                save_reviews($reviews);
                $successMsg = 'Review deleted successfully!';
            } else {
                $errorMsg = 'Review not found or already deleted.';
            }
        }
    }
}
?>

<?php if ($successMsg): ?>
  <div class="alert alert-success"><?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<?php if ($errorMsg): ?>
  <div class="alert alert-error"><?php echo htmlspecialchars($errorMsg); ?></div>
<?php endif; ?>

<!-- Reviews Summary Banner -->
<div class="card" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
  <div style="display: flex; align-items: center; gap: 16px;">
    <div style="width: 52px; height: 52px; border-radius: 12px; background: #ffffff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
      <svg width="28" height="28" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/></svg>
    </div>
    <div>
      <h3 style="font-size: 18px; color: var(--navy); margin-bottom: 2px;">Google Business Reviews &amp; Ratings</h3>
      <p style="font-size: 13px; color: var(--muted);">Live on Ashwini Logistics Solutions Google Profile &bull; Shelton Sapphire, CBD Belapur</p>
    </div>
  </div>
  <div style="display: flex; gap: 10px; align-items: center;">
    <a href="https://www.google.com/maps/place/Shelton+Sapphire/@19.008343,73.0300786,17z" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
      <span>View Live on Google Maps</span>
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
    </a>
    <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('addReviewCard').scrollIntoView({behavior: 'smooth'})">
      + Add New Review
    </button>
  </div>
</div>

<!-- Existing Reviews Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 32px;">
  <?php foreach ($reviews as $rev): ?>
    <div class="card" style="margin-bottom: 0; display: flex; flex-direction: column; justify-content: space-between; border-top: 3px solid #4285F4;">
      <div>
        <!-- Top Author Row -->
        <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 14px;">
          <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 42px; height: 42px; border-radius: 50%; background: <?php echo htmlspecialchars($rev['avatar_bg'] ?? '#1a73e8'); ?>; color: #fff; font-weight: 700; font-size: 15px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              <?php
                $initials = '';
                $parts = explode(' ', trim($rev['author_name']));
                foreach ($parts as $p) {
                    if (!empty($p)) $initials .= mb_substr($p, 0, 1);
                    if (mb_strlen($initials) >= 2) break;
                }
                echo htmlspecialchars(strtoupper($initials));
              ?>
            </div>
            <div>
              <div style="font-weight: 700; color: var(--navy); font-size: 15px; display: flex; align-items: center; gap: 6px;">
                <span><?php echo htmlspecialchars($rev['author_name']); ?></span>
                <?php if (!empty($rev['verified_google'])): ?>
                  <span title="Verified Google Review" style="color: #4285F4; display: inline-flex;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                  </span>
                <?php endif; ?>
              </div>
              <div style="font-size: 12px; color: var(--muted);"><?php echo htmlspecialchars($rev['author_role'] ?? 'Verified Customer'); ?></div>
            </div>
          </div>
          <span style="font-size: 11.5px; color: var(--muted); background: #f1f5f9; padding: 3px 8px; border-radius: 4px;"><?php echo htmlspecialchars($rev['time_ago'] ?? 'Recent'); ?></span>
        </div>

        <!-- Star Rating -->
        <div style="display: flex; align-items: center; gap: 3px; margin-bottom: 12px; color: #fbbc04;">
          <?php for ($s = 1; $s <= 5; $s++): ?>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="<?php echo $s <= ($rev['rating'] ?? 5) ? '#fbbc04' : '#e2e8f0'; ?>"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          <?php endfor; ?>
          <span style="font-size: 12px; font-weight: 700; color: #475569; margin-left: 6px;"><?php echo ($rev['rating'] ?? 5); ?>.0</span>
        </div>

        <!-- Review Body -->
        <p style="font-size: 13.5px; color: #334155; line-height: 1.55; margin-bottom: 16px;">
          &ldquo;<?php echo htmlspecialchars($rev['text']); ?>&rdquo;
        </p>
      </div>

      <!-- Action Buttons -->
      <div style="border-top: 1px solid var(--line); padding-top: 14px; display: flex; justify-content: space-between; align-items: center;">
        <button type="button" class="btn btn-secondary btn-sm" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($rev)); ?>)">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          Edit
        </button>

        <form method="post" onsubmit="return confirm('Are you sure you want to delete this review by <?php echo addslashes($rev['author_name']); ?>?');" style="margin: 0;">
          <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
          <input type="hidden" name="action" value="delete_review">
          <input type="hidden" name="review_id" value="<?php echo $rev['id']; ?>">
          <button type="submit" class="btn btn-danger btn-sm">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 4px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            Delete
          </button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Add New Review Form Card -->
<div class="card" id="addReviewCard">
  <div class="card-header">
    <div>
      <h2>Add New Google Style Review</h2>
      <p style="font-size: 13px; color: var(--muted); margin-top: 2px;">Will automatically display in the live website reviews marquee</p>
    </div>
  </div>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
    <input type="hidden" name="action" value="add_review">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 18px;">
      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Customer / Author Name *</label>
        <input type="text" name="author_name" required placeholder="e.g. Ramesh Chandra" style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Company / Designation</label>
        <input type="text" name="author_role" placeholder="e.g. VP Logistics · UltraTech Cement" style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Rating (1 to 5 Stars)</label>
        <select name="rating" style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px; background: #fff;">
          <option value="5" selected>5 Stars - Excellent</option>
          <option value="4">4 Stars - Very Good</option>
          <option value="3">3 Stars - Good</option>
        </select>
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Relative Time Label</label>
        <input type="text" name="time_ago" placeholder="e.g. 2 weeks ago" value="Recent" style="width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px;">
      </div>
    </div>

    <div style="margin-bottom: 18px;">
      <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Review Content / Testimonial Quote *</label>
      <textarea name="text" required rows="4" placeholder="Write the client's detailed feedback regarding fleet, reliability, route survey, timely delivery..." style="width: 100%; padding: 12px 14px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px; font-family: inherit; resize: vertical;"></textarea>
    </div>

    <div style="margin-bottom: 24px;">
      <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13.5px; color: var(--navy);">
        <input type="checkbox" name="verified_google" value="1" checked style="width: 16px; height: 16px;">
        <span>Display Google Verified Buyer / Reviewer Badge</span>
      </label>
    </div>

    <div style="display: flex; gap: 10px;">
      <button type="submit" class="btn btn-primary" style="padding: 10px 22px; font-size: 14px; font-weight: 700;">Save &amp; Publish Review</button>
      <button type="reset" class="btn btn-secondary" style="padding: 10px 18px; font-size: 14px;">Reset</button>
    </div>
  </form>
</div>

<!-- Edit Review Modal Backdrop -->
<div id="editReviewModal" style="display: none; position: fixed; inset: 0; background: rgba(11, 32, 44, 0.65); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center; padding: 20px;">
  <div style="background: #ffffff; border-radius: 12px; max-width: 580px; width: 100%; padding: 28px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); position: relative; max-height: 90vh; overflow-y: auto;">
    <button type="button" onclick="closeEditModal()" style="position: absolute; top: 18px; right: 18px; background: transparent; border: none; font-size: 22px; color: var(--muted); cursor: pointer; line-height: 1;">&times;</button>
    <h3 style="font-size: 18px; color: var(--navy); margin-bottom: 16px;">Edit Google Review</h3>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
      <input type="hidden" name="action" value="edit_review">
      <input type="hidden" name="review_id" id="edit_review_id" value="">

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Author Name</label>
        <input type="text" name="author_name" id="edit_author_name" required style="width: 100%; padding: 9px 12px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px;">
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Role / Company</label>
        <input type="text" name="author_role" id="edit_author_role" style="width: 100%; padding: 9px 12px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px;">
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
        <div>
          <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Rating</label>
          <select name="rating" id="edit_rating" style="width: 100%; padding: 9px 12px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px; background: #fff;">
            <option value="5">5 Stars</option>
            <option value="4">4 Stars</option>
            <option value="3">3 Stars</option>
          </select>
        </div>
        <div>
          <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Time Label</label>
          <input type="text" name="time_ago" id="edit_time_ago" style="width: 100%; padding: 9px 12px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px;">
        </div>
      </div>

      <div style="margin-bottom: 16px;">
        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--navy); margin-bottom: 6px;">Review Content</label>
        <textarea name="text" id="edit_text" required rows="4" style="width: 100%; padding: 10px 12px; border: 1px solid var(--line); border-radius: 6px; font-size: 14px; font-family: inherit; resize: vertical;"></textarea>
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; color: var(--navy);">
          <input type="checkbox" name="verified_google" id="edit_verified_google" value="1">
          <span>Display Google Verified Badge</span>
        </label>
      </div>

      <div style="display: flex; gap: 10px; justify-content: flex-end;">
        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Cancel</button>
        <button type="submit" class="btn btn-primary" style="font-weight: 700;">Update Review</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditModal(review) {
  document.getElementById('edit_review_id').value = review.id;
  document.getElementById('edit_author_name').value = review.author_name || '';
  document.getElementById('edit_author_role').value = review.author_role || '';
  document.getElementById('edit_rating').value = review.rating || 5;
  document.getElementById('edit_time_ago').value = review.time_ago || '';
  document.getElementById('edit_text').value = review.text || '';
  document.getElementById('edit_verified_google').checked = !!review.verified_google;

  const modal = document.getElementById('editReviewModal');
  modal.style.display = 'flex';
}

function closeEditModal() {
  document.getElementById('editReviewModal').style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
