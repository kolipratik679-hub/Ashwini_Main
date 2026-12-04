<?php
require_once __DIR__ . '/auth.php';
require_auth();

$siteContent = get_site_content();
$message = '';
$error = '';

$targetDir = __DIR__ . '/../assets/images';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf)) {
        $error = 'Invalid security token. Please refresh the page.';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'save_hero_settings') {
            $siteContent['hero_media_type']  = in_array($_POST['hero_media_type'] ?? '', ['video', 'image']) ? $_POST['hero_media_type'] : 'video';
            $siteContent['hero_eyebrow']     = trim($_POST['hero_eyebrow'] ?? 'YOUR CARGO. OUR COMMITMENT.');
            $siteContent['hero_title']       = trim($_POST['hero_title'] ?? 'RELIABILITY.<br><em>DELIVERED.</em>');
            $siteContent['hero_description'] = trim($_POST['hero_description'] ?? '');

            // Handle Video File Upload
            if (!empty($_FILES['hero_video']['name']) && $_FILES['hero_video']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['hero_video']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['mp4', 'webm'])) {
                    $videoPath = $targetDir . '/hero.' . $ext;
                    if (move_uploaded_file($_FILES['hero_video']['tmp_name'], $videoPath)) {
                        @copy($videoPath, __DIR__ . '/../hero.' . $ext);
                        $siteContent['hero_video_url'] = 'assets/images/hero.' . $ext;
                    } else {
                        $error = 'Failed to move uploaded video file.';
                    }
                } else {
                    $error = 'Invalid video format. Only MP4 and WebM are permitted.';
                }
            }

            // Handle Poster File Upload
            if (!empty($_FILES['hero_poster']['name']) && $_FILES['hero_poster']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['hero_poster']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $posterPath = $targetDir . '/hero-poster.' . $ext;
                    if (move_uploaded_file($_FILES['hero_poster']['tmp_name'], $posterPath)) {
                        @copy($posterPath, __DIR__ . '/../hero-poster.' . $ext);
                        $siteContent['hero_poster_url'] = 'assets/images/hero-poster.' . $ext;
                    } else {
                        $error = 'Failed to move uploaded poster image.';
                    }
                } else {
                    $error = 'Invalid poster image format. Permitted: JPG, PNG, WebP.';
                }
            }

            // Handle Static Hero Image Upload
            if (!empty($_FILES['hero_image']['name']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['hero_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $imagePath = $targetDir . '/hero.' . $ext;
                    if (move_uploaded_file($_FILES['hero_image']['tmp_name'], $imagePath)) {
                        @copy($imagePath, __DIR__ . '/../hero.' . $ext);
                        $siteContent['hero_image_url'] = 'assets/images/hero.' . $ext;
                    } else {
                        $error = 'Failed to move static hero image.';
                    }
                } else {
                    $error = 'Invalid image format. Permitted: JPG, PNG, WebP.';
                }
            }

            if (empty($error)) {
                if (save_site_content($siteContent)) {
                    $message = 'Hero media configuration and copywriting successfully updated!';
                } else {
                    $error = 'Failed to save configuration to data/site_content.json.';
                }
            }
        }
    }
}

$pageTitle = 'Hero Media Manager';
$pageSubtitle = 'Configure homepage background video, poster fallback, or static image';
$currentPage = 'hero_media';
require_once __DIR__ . '/header.php';
?>

<?php if ($message): ?>
  <div class="alert alert-success" style="margin-bottom: 24px; padding: 14px 18px; border-radius: 8px; background: #e6f4ea; color: #137333; font-size: 14.5px; border-left: 4px solid #137333;">
    <?php echo htmlspecialchars($message); ?>
  </div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="alert alert-danger" style="margin-bottom: 24px; padding: 14px 18px; border-radius: 8px; background: #fce8e6; color: #c5221f; font-size: 14.5px; border-left: 4px solid #c5221f;">
    <?php echo htmlspecialchars($error); ?>
  </div>
<?php endif; ?>

<form method="POST" action="hero_media.php" enctype="multipart/form-data" id="heroMediaForm">
  <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
  <input type="hidden" name="action" value="save_hero_settings">

  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start;">
    <!-- Left Column: Media Mode & Uploads -->
    <div class="card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px;">
      <h3 style="font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 6px;">Background Media Mode</h3>
      <p style="font-size: 13.5px; color: var(--muted); margin-bottom: 20px;">Choose whether the homepage hero plays a background video with poster fallback or displays a static photograph.</p>

      <div style="display: flex; gap: 16px; margin-bottom: 24px;">
        <label style="flex: 1; display: flex; align-items: center; gap: 10px; padding: 14px; border: 2px solid <?php echo ($siteContent['hero_media_type'] ?? 'video') === 'video' ? 'var(--orange)' : '#e2e8f0'; ?>; border-radius: 8px; cursor: pointer; background: #fafafa;">
          <input type="radio" name="hero_media_type" value="video" <?php echo ($siteContent['hero_media_type'] ?? 'video') === 'video' ? 'checked' : ''; ?> onchange="toggleMediaPanels()">
          <div>
            <strong style="display: block; font-size: 14px; color: var(--navy);">Cinematic Video</strong>
            <span style="font-size: 12px; color: var(--muted);">Smooth looping background</span>
          </div>
        </label>

        <label style="flex: 1; display: flex; align-items: center; gap: 10px; padding: 14px; border: 2px solid <?php echo ($siteContent['hero_media_type'] ?? 'video') === 'image' ? 'var(--orange)' : '#e2e8f0'; ?>; border-radius: 8px; cursor: pointer; background: #fafafa;">
          <input type="radio" name="hero_media_type" value="image" <?php echo ($siteContent['hero_media_type'] ?? 'video') === 'image' ? 'checked' : ''; ?> onchange="toggleMediaPanels()">
          <div>
            <strong style="display: block; font-size: 14px; color: var(--navy);">Static Photograph</strong>
            <span style="font-size: 12px; color: var(--muted);">High-res hero image</span>
          </div>
        </label>
      </div>

      <!-- Video Settings Panel -->
      <div id="videoPanel" style="display: <?php echo ($siteContent['hero_media_type'] ?? 'video') === 'video' ? 'block' : 'none'; ?>;">
        <!-- Video Upload Box -->
        <div style="margin-bottom: 20px;">
          <label style="display: block; font-size: 13.5px; font-weight: 700; color: var(--navy); margin-bottom: 6px;">Hero Video (MP4 / WebM)</label>
          <div class="drop-zone" id="videoDropZone" style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
            <svg style="width: 32px; height: 32px; color: var(--orange); margin-bottom: 6px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            <p style="margin: 0; font-size: 13.5px; font-weight: 600; color: var(--navy);">Drag &amp; Drop video here, paste, or click to browse</p>
            <span style="font-size: 11.5px; color: var(--muted);">Current: <?php echo htmlspecialchars($siteContent['hero_video_url'] ?? 'assets/images/hero.mp4'); ?></span>
            <input type="file" name="hero_video" id="heroVideoInput" accept="video/mp4,video/webm" style="display: none;">
          </div>
        </div>

        <!-- Poster Upload Box -->
        <div style="margin-bottom: 20px;">
          <label style="display: block; font-size: 13.5px; font-weight: 700; color: var(--navy); margin-bottom: 6px;">Video Poster Image (Starting Frame Fallback)</label>
          <div class="drop-zone" id="posterDropZone" style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
            <svg style="width: 32px; height: 32px; color: var(--orange); margin-bottom: 6px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <p style="margin: 0; font-size: 13.5px; font-weight: 600; color: var(--navy);">Drag &amp; Drop poster here, paste, or click to browse</p>
            <span style="font-size: 11.5px; color: var(--muted);">Current: <?php echo htmlspecialchars($siteContent['hero_poster_url'] ?? 'assets/images/hero-poster.jpg'); ?></span>
            <input type="file" name="hero_poster" id="heroPosterInput" accept="image/jpeg,image/png,image/webp" style="display: none;">
          </div>
        </div>
      </div>

      <!-- Static Image Panel -->
      <div id="imagePanel" style="display: <?php echo ($siteContent['hero_media_type'] ?? 'video') === 'image' ? 'block' : 'none'; ?>;">
        <div style="margin-bottom: 20px;">
          <label style="display: block; font-size: 13.5px; font-weight: 700; color: var(--navy); margin-bottom: 6px;">Static Hero Photograph</label>
          <div class="drop-zone" id="imageDropZone" style="border: 2px dashed #cbd5e1; border-radius: 8px; padding: 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s ease;">
            <svg style="width: 32px; height: 32px; color: var(--orange); margin-bottom: 6px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            <p style="margin: 0; font-size: 13.5px; font-weight: 600; color: var(--navy);">Drag &amp; Drop hero image here, paste, or click to browse</p>
            <span style="font-size: 11.5px; color: var(--muted);">Current: <?php echo htmlspecialchars($siteContent['hero_image_url'] ?? 'assets/images/heroes/hero-home.jpg'); ?></span>
            <input type="file" name="hero_image" id="heroImageInput" accept="image/jpeg,image/png,image/webp" style="display: none;">
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Live Media Preview & Copywriting -->
    <div class="card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px;">
      <h3 style="font-size: 18px; font-weight: 700; color: var(--navy); margin-bottom: 16px;">Live Preview</h3>
      
      <!-- Video Live Preview Box -->
      <div style="border-radius: 8px; overflow: hidden; background: #0b202c; height: 210px; position: relative; margin-bottom: 24px; box-shadow: 0 4px 16px rgba(0,0,0,0.15);">
        <video id="previewVideo" autoplay muted loop playsinline poster="../<?php echo htmlspecialchars($siteContent['hero_poster_url'] ?? 'assets/images/hero-poster.jpg'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
          <source id="previewVideoSrc" src="../<?php echo htmlspecialchars($siteContent['hero_video_url'] ?? 'assets/images/hero.mp4'); ?>" type="video/mp4">
        </video>
        <div style="position: absolute; inset: 0; background: linear-gradient(180deg, rgba(11,32,44,0.4) 0%, rgba(11,32,44,0.85) 100%);"></div>
        <div style="position: absolute; bottom: 16px; left: 16px; right: 16px; color: #fff;">
          <span style="font-size: 10px; font-weight: 800; color: var(--orange); letter-spacing: 1.2px; text-transform: uppercase;">HERO ACTIVE PREVIEW</span>
          <h4 style="margin: 4px 0 0; font-size: 18px; color: #fff; font-weight: 700; line-height: 1.2;">RELIABILITY. DELIVERED.</h4>
        </div>
      </div>

      <h3 style="font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 12px;">Hero Copywriting</h3>
      
      <div style="margin-bottom: 14px;">
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Hero Eyebrow Kicker</label>
        <input type="text" name="hero_eyebrow" value="<?php echo htmlspecialchars($siteContent['hero_eyebrow'] ?? 'YOUR CARGO. OUR COMMITMENT.'); ?>" class="form-control" style="width: 100%; padding: 9px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
      </div>

      <div style="margin-bottom: 14px;">
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Hero Main Title (HTML supported, e.g. &lt;br&gt;&lt;em&gt;)</label>
        <input type="text" name="hero_title" value="<?php echo htmlspecialchars($siteContent['hero_title'] ?? 'RELIABILITY.<br><em>DELIVERED.</em>'); ?>" class="form-control" style="width: 100%; padding: 9px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
      </div>

      <div style="margin-bottom: 20px;">
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Hero Subtitle Description</label>
        <textarea name="hero_description" rows="3" class="form-control" style="width: 100%; padding: 9px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;"><?php echo htmlspecialchars($siteContent['hero_description'] ?? ''); ?></textarea>
      </div>

      <div style="text-align: right;">
        <button type="submit" class="btn btn-primary" style="background: var(--orange); color: #0b202c; border: none; padding: 12px 28px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 15px;">Save Hero Media Changes</button>
      </div>
    </div>
  </div>
</form>

<script>
function toggleMediaPanels() {
  const isVideo = document.querySelector('input[name="hero_media_type"]:checked').value === 'video';
  document.getElementById('videoPanel').style.display = isVideo ? 'block' : 'none';
  document.getElementById('imagePanel').style.display = isVideo ? 'none' : 'block';
}

// Setup Drag & Drop and Paste Helpers
function setupDropZone(dropZoneId, inputId, previewCallback) {
  const zone = document.getElementById(dropZoneId);
  const input = document.getElementById(inputId);
  if (!zone || !input) return;

  zone.addEventListener('click', () => input.click());

  zone.addEventListener('dragover', e => {
    e.preventDefault();
    zone.style.borderColor = 'var(--orange)';
    zone.style.background = '#fff7ed';
  });

  zone.addEventListener('dragleave', () => {
    zone.style.borderColor = '#cbd5e1';
    zone.style.background = '#f8fafc';
  });

  zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.style.borderColor = '#cbd5e1';
    zone.style.background = '#f8fafc';
    if (e.dataTransfer.files && e.dataTransfer.files.length) {
      input.files = e.dataTransfer.files;
      zone.querySelector('p').textContent = 'Selected: ' + e.dataTransfer.files[0].name;
      if (previewCallback) previewCallback(e.dataTransfer.files[0]);
    }
  });

  input.addEventListener('change', () => {
    if (input.files && input.files.length) {
      zone.querySelector('p').textContent = 'Selected: ' + input.files[0].name;
      if (previewCallback) previewCallback(input.files[0]);
    }
  });

  // Global Paste support when zone is focused or hovered
  window.addEventListener('paste', e => {
    if (e.clipboardData && e.clipboardData.files.length) {
      const file = e.clipboardData.files[0];
      if (file.type.startsWith('video/') && inputId === 'heroVideoInput') {
        input.files = e.clipboardData.files;
        zone.querySelector('p').textContent = 'Pasted: ' + file.name;
        if (previewCallback) previewCallback(file);
      } else if (file.type.startsWith('image/') && (inputId === 'heroPosterInput' || inputId === 'heroImageInput')) {
        input.files = e.clipboardData.files;
        zone.querySelector('p').textContent = 'Pasted: ' + file.name;
        if (previewCallback) previewCallback(file);
      }
    }
  });
}

setupDropZone('videoDropZone', 'heroVideoInput', file => {
  const url = URL.createObjectURL(file);
  const video = document.getElementById('previewVideo');
  const src = document.getElementById('previewVideoSrc');
  if (video && src) {
    src.src = url;
    video.load();
    video.play();
  }
});

setupDropZone('posterDropZone', 'heroPosterInput', file => {
  const url = URL.createObjectURL(file);
  const video = document.getElementById('previewVideo');
  if (video) video.poster = url;
});

setupDropZone('imageDropZone', 'heroImageInput');
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
