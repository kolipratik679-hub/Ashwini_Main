<?php
require_once __DIR__ . '/auth.php';
require_auth();

$team = get_team();
$message = '';
$error = '';

$teamDir = __DIR__ . '/../assets/images/team';
if (!is_dir($teamDir)) {
    mkdir($teamDir, 0755, true);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($csrf)) {
        $error = 'Invalid security token. Please refresh the page.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add_member') {
            $name = trim($_POST['new_name'] ?? '');
            $role = trim($_POST['new_role'] ?? '');
            $bio = trim($_POST['new_bio'] ?? '');
            $num = trim($_POST['new_num'] ?? sprintf('%02d', count($team) + 1));

            if ($name === '' || $role === '') {
                $error = 'Member name and designation are required.';
            } else {
                $maxId = 0;
                foreach ($team as $m) {
                    if (($m['id'] ?? 0) > $maxId) {
                        $maxId = (int)$m['id'];
                    }
                }
                $newId = $maxId + 1;
                $photoPath = '';

                // Check for uploaded photo
                if (!empty($_FILES['new_photo']['name']) && $_FILES['new_photo']['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['new_photo']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $cleanName = preg_replace('/[^a-z0-9_-]/i', '_', strtolower($name));
                        $filename = $cleanName . '_' . time() . '.' . $ext;
                        $dest = $teamDir . '/' . $filename;
                        if (move_uploaded_file($_FILES['new_photo']['tmp_name'], $dest)) {
                            $photoPath = 'assets/images/team/' . $filename;
                        }
                    }
                }

                $team[] = [
                    'id'    => $newId,
                    'num'   => $num,
                    'name'  => $name,
                    'role'  => $role,
                    'bio'   => $bio,
                    'photo' => $photoPath
                ];

                if (save_team($team)) {
                    $message = 'New executive member added successfully!';
                } else {
                    $error = 'Failed to save new member.';
                }
            }
        } elseif ($action === 'delete_member') {
            $deleteId = (int)($_POST['member_id'] ?? 0);
            $initialCount = count($team);
            $newTeam = [];
            foreach ($team as $m) {
                if ((int)$m['id'] === $deleteId) {
                    // Check if photo exists and remove it if in teamDir
                    if (!empty($m['photo']) && file_exists(__DIR__ . '/../' . $m['photo'])) {
                        @unlink(__DIR__ . '/../' . $m['photo']);
                    }
                    continue;
                }
                $newTeam[] = $m;
            }
            if (count($newTeam) < $initialCount) {
                $team = $newTeam;
                if (save_team($team)) {
                    $message = 'Executive member removed successfully.';
                } else {
                    $error = 'Failed to save changes.';
                }
            } else {
                $error = 'Member not found.';
            }
        } elseif ($action === 'remove_photo') {
            $memberId = (int)($_POST['member_id'] ?? 0);
            $found = false;
            foreach ($team as $idx => $m) {
                if ((int)$m['id'] === $memberId) {
                    if (!empty($m['photo']) && file_exists(__DIR__ . '/../' . $m['photo'])) {
                        @unlink(__DIR__ . '/../' . $m['photo']);
                    }
                    $team[$idx]['photo'] = '';
                    $found = true;
                    break;
                }
            }
            if ($found) {
                save_team($team);
                $message = 'Photo removed. Profile reset to initials avatar.';
            } else {
                $error = 'Member not found.';
            }
        } elseif ($action === 'save_team') {
            $updatedTeam = [];
            $membersData = $_POST['members'] ?? [];

            foreach ($membersData as $id => $data) {
                $id = (int)$id;
                $existing = null;
                foreach ($team as $m) {
                    if ((int)$m['id'] === $id) {
                        $existing = $m;
                        break;
                    }
                }

                $photoPath = $existing['photo'] ?? '';

                if (!empty($_FILES['member_photo_' . $id]['name']) && $_FILES['member_photo_' . $id]['error'] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['member_photo_' . $id]['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $cleanName = preg_replace('/[^a-z0-9_-]/i', '_', strtolower($data['name'] ?? 'member_' . $id));
                        $filename = $cleanName . '.' . $ext;
                        $dest = $teamDir . '/' . $filename;
                        if (move_uploaded_file($_FILES['member_photo_' . $id]['tmp_name'], $dest)) {
                            $photoPath = 'assets/images/team/' . $filename;
                        } else {
                            $error = 'Failed to save photo for ' . htmlspecialchars($data['name'] ?? 'member');
                        }
                    } else {
                        $error = 'Invalid photo format for member. Permitted: JPG, PNG, WebP.';
                    }
                }

                $updatedTeam[] = [
                    'id'    => $id,
                    'num'   => trim($data['num'] ?? sprintf('%02d', count($updatedTeam) + 1)),
                    'name'  => trim($data['name'] ?? ''),
                    'role'  => trim($data['role'] ?? ''),
                    'bio'   => trim($data['bio'] ?? ''),
                    'photo' => $photoPath
                ];
            }

            if (empty($error)) {
                if (save_team($updatedTeam)) {
                    $team = $updatedTeam;
                    $message = 'Leadership team details and photos successfully updated!';
                } else {
                    $error = 'Failed to write team data to data/team.json.';
                }
            }
        }
    }
}

$team = get_team();

$pageTitle = 'Core Team Management';
$pageSubtitle = 'Manage leadership profiles, executive bios, member additions, and team photos';
$currentPage = 'team';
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

<!-- Top Action Bar -->
<div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
  <div>
    <h3 style="font-size: 17px; color: var(--navy); margin-bottom: 2px;">Leadership Team Roster (<?php echo count($team); ?> Members)</h3>
    <p style="font-size: 13px; color: var(--muted);">Directly syncs with the "The core team" section on About Us page</p>
  </div>
  <button type="button" class="btn btn-primary" onclick="toggleAddMemberForm()" style="background: var(--orange); color: #0b202c; font-weight: 700; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    <span>+ Add New Member</span>
  </button>
</div>

<!-- Add New Member Collapse Card -->
<div class="card" id="addMemberCard" style="display: none; background: #ffffff; border: 2px solid var(--orange); border-radius: 10px; padding: 24px; margin-bottom: 28px; box-shadow: 0 8px 24px rgba(250, 107, 57, 0.12);">
  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; border-bottom: 1px solid var(--line); padding-bottom: 12px;">
    <h3 style="font-size: 17px; color: var(--navy); font-weight: 700;">Add New Executive Member</h3>
    <button type="button" onclick="toggleAddMemberForm()" style="background: none; border: none; font-size: 20px; color: var(--muted); cursor: pointer;">&times;</button>
  </div>

  <form method="POST" action="team.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
    <input type="hidden" name="action" value="add_member">

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 16px;">
      <div>
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px;">Member Index / Number (e.g. 05)</label>
        <input type="text" name="new_num" value="<?php echo sprintf('%02d', count($team) + 1); ?>" class="form-control" style="width: 100%; padding: 9px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px;">Full Name *</label>
        <input type="text" name="new_name" required placeholder="e.g. Amit Sharma" class="form-control" style="width: 100%; padding: 9px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px;">Designation / Role *</label>
        <input type="text" name="new_role" required placeholder="e.g. Chief Operating Officer" class="form-control" style="width: 100%; padding: 9px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
      </div>

      <div>
        <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px;">Photo (Optional)</label>
        <input type="file" name="new_photo" accept="image/jpeg,image/png,image/webp" style="width: 100%; padding: 6px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; background: #f8fafc;">
      </div>
    </div>

    <div style="margin-bottom: 20px;">
      <label style="display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px;">Executive Biography / Experience</label>
      <textarea name="new_bio" rows="3" placeholder="Brief overview of background, operational responsibilities, and industry leadership..." class="form-control" style="width: 100%; padding: 10px 12px; font-size: 13.5px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit;"></textarea>
    </div>

    <div style="display: flex; gap: 10px; justify-content: flex-end;">
      <button type="button" class="btn btn-secondary" onclick="toggleAddMemberForm()" style="padding: 9px 18px; font-size: 13.5px;">Cancel</button>
      <button type="submit" class="btn btn-primary" style="background: var(--orange); color: #0b202c; font-weight: 700; border: none; padding: 9px 24px; border-radius: 6px; cursor: pointer;">Save New Member</button>
    </div>
  </form>
</div>

<!-- Existing Members Form -->
<form method="POST" action="team.php" enctype="multipart/form-data" id="mainTeamForm">
  <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
  <input type="hidden" name="action" value="save_team">

  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; align-items: start;">
    <?php foreach ($team as $m): $id = $m['id']; ?>
      <div class="card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px; box-shadow: 0 4px 14px rgba(0,0,0,0.03); position: relative;">
        <!-- Card Top Bar with Delete action -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
          <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 11px; font-weight: 800; color: var(--orange); letter-spacing: 1.2px;">MEMBER <?php echo htmlspecialchars($m['num']); ?></span>
            <span style="font-size: 11px; color: var(--muted); background: #f8fafc; padding: 2px 7px; border-radius: 4px;">ID #<?php echo $id; ?></span>
          </div>

          <!-- Delete Member Trigger Form -->
          <button type="button" onclick="confirmDeleteMember(<?php echo $id; ?>, '<?php echo addslashes($m['name']); ?>')" class="btn btn-danger btn-sm" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 8px; font-size: 11.5px;" title="Delete Member">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            <span>Delete</span>
          </button>
        </div>

        <div style="display: grid; grid-template-columns: 100px 1fr; gap: 16px; margin-bottom: 16px;">
          <!-- Member Avatar / Photo Preview -->
          <div>
            <div style="width: 100px; height: 100px; border-radius: 8px; overflow: hidden; background: #0b202c; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; position: relative;">
              <?php if (!empty($m['photo']) && (file_exists(__DIR__ . '/../' . $m['photo']) || file_exists(__DIR__ . '/../assets/images/team/' . basename($m['photo'])))): ?>
                <img id="avatar_prev_<?php echo $id; ?>" src="../<?php echo htmlspecialchars($m['photo']); ?>" alt="<?php echo htmlspecialchars($m['name']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
              <?php else: ?>
                <div id="avatar_ph_<?php echo $id; ?>" style="color: #94a3b8; font-size: 24px; font-weight: 700;">
                  <?php 
                    $words = explode(' ', trim($m['name'])); 
                    echo strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? 'L', 0, 1));
                  ?>
                </div>
              <?php endif; ?>
            </div>
            <?php if (!empty($m['photo'])): ?>
              <button type="button" onclick="confirmRemovePhoto(<?php echo $id; ?>, '<?php echo addslashes($m['name']); ?>')" style="margin-top: 6px; width: 100%; background: none; border: 1px solid #fee2e2; color: #dc2626; font-size: 11px; padding: 3px 4px; border-radius: 4px; cursor: pointer; text-align: center;">
                Remove Photo
              </button>
            <?php endif; ?>
          </div>

          <!-- Photo Upload Dropzone -->
          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Update Photo (Drag, Paste or Browse)</label>
            <div class="team-drop-zone" data-target="photo_input_<?php echo $id; ?>" data-preview="avatar_prev_<?php echo $id; ?>" style="border: 2px dashed #cbd5e1; border-radius: 6px; padding: 12px; text-align: center; background: #f8fafc; cursor: pointer; font-size: 12px; color: var(--muted);">
              <span>Click or drop image</span>
              <input type="file" name="member_photo_<?php echo $id; ?>" id="photo_input_<?php echo $id; ?>" accept="image/jpeg,image/png,image/webp" style="display: none;">
            </div>
            <?php if (!empty($m['photo'])): ?>
              <span style="font-size: 11px; color: #15803d; margin-top: 4px; display: block;">✓ Photo active: <?php echo basename($m['photo']); ?></span>
            <?php else: ?>
              <span style="font-size: 11px; color: var(--muted); margin-top: 4px; display: block;">No photo uploaded (displays initials card)</span>
            <?php endif; ?>
          </div>
        </div>

        <div style="display: grid; grid-template-columns: 80px 1fr; gap: 12px; margin-bottom: 12px;">
          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Index</label>
            <input type="text" name="members[<?php echo $id; ?>][num]" value="<?php echo htmlspecialchars($m['num']); ?>" class="form-control" style="width: 100%; padding: 8px 10px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;">
          </div>
          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Executive Name</label>
            <input type="text" name="members[<?php echo $id; ?>][name]" value="<?php echo htmlspecialchars($m['name']); ?>" class="form-control" style="width: 100%; padding: 8px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;" required>
          </div>
        </div>

        <div style="margin-bottom: 12px;">
          <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Designation / Role</label>
          <input type="text" name="members[<?php echo $id; ?>][role]" value="<?php echo htmlspecialchars($m['role']); ?>" class="form-control" style="width: 100%; padding: 8px 12px; font-size: 14px; border: 1px solid #cbd5e1; border-radius: 6px;" required>
        </div>

        <div>
          <label style="display: block; font-size: 12.5px; font-weight: 700; color: var(--navy); margin-bottom: 4px;">Executive Biography</label>
          <textarea name="members[<?php echo $id; ?>][bio]" rows="3" class="form-control" style="width: 100%; padding: 8px 12px; font-size: 13.5px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit;"><?php echo htmlspecialchars($m['bio']); ?></textarea>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div style="margin-top: 28px; text-align: right;">
    <button type="submit" class="btn btn-primary" style="background: var(--orange); color: #0b202c; border: none; padding: 12px 32px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 15px; box-shadow: 0 4px 14px rgba(250, 107, 57, 0.25);">Save All Team Updates</button>
  </div>
</form>

<!-- Standalone form for Delete Member -->
<form id="deleteMemberForm" method="POST" action="team.php" style="display: none;">
  <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
  <input type="hidden" name="action" value="delete_member">
  <input type="hidden" name="member_id" id="deleteMemberId" value="">
</form>

<!-- Standalone form for Remove Photo -->
<form id="removePhotoForm" method="POST" action="team.php" style="display: none;">
  <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
  <input type="hidden" name="action" value="remove_photo">
  <input type="hidden" name="member_id" id="removePhotoMemberId" value="">
</form>

<script>
function toggleAddMemberForm() {
  const card = document.getElementById('addMemberCard');
  if (card.style.display === 'none' || card.style.display === '') {
    card.style.display = 'block';
    card.scrollIntoView({ behavior: 'smooth' });
  } else {
    card.style.display = 'none';
  }
}

function confirmDeleteMember(id, name) {
  if (confirm('Are you sure you want to delete executive member "' + name + '"? This will remove them from the website.')) {
    document.getElementById('deleteMemberId').value = id;
    document.getElementById('deleteMemberForm').submit();
  }
}

function confirmRemovePhoto(id, name) {
  if (confirm('Remove photo for "' + name + '" and revert to initials card?')) {
    document.getElementById('removePhotoMemberId').value = id;
    document.getElementById('removePhotoForm').submit();
  }
}

// Drag & drop zone handling
document.querySelectorAll('.team-drop-zone').forEach(zone => {
  const inputId = zone.dataset.target;
  const input = document.getElementById(inputId);
  if (!input) return;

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
      zone.querySelector('span').textContent = 'Selected: ' + e.dataTransfer.files[0].name;
    }
  });

  input.addEventListener('change', () => {
    if (input.files && input.files.length) {
      zone.querySelector('span').textContent = 'Selected: ' + input.files[0].name;
    }
  });
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
