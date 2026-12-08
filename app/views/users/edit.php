<?php
$pageTitle = 'Edit User';
$modules = [
    'beneficiaries'  => ['label' => 'Beneficiaries',          'icon' => 'bi-people-fill'],
    'assessments'    => ['label' => 'Assessments',             'icon' => 'bi-clipboard2-pulse'],
    'programs'       => ['label' => 'Programs (OPT/DSP/MNS)',  'icon' => 'bi-grid'],
    'reports'        => ['label' => 'Reports',                 'icon' => 'bi-bar-chart-fill'],
    'dispensing'     => ['label' => 'Dispensing Tracker',      'icon' => 'bi-prescription2'],
    'import'         => ['label' => 'Import',                  'icon' => 'bi-file-earmark-excel'],
    'validation'     => ['label' => 'Validation Queue',         'icon' => 'bi-patch-check'],
    'activity_log'   => ['label' => 'Activity Log',            'icon' => 'bi-journal-text'],
    'programs_admin' => ['label' => 'Program Manager',         'icon' => 'bi-gear'],
];
$userPerms = json_decode($user['permissions'] ?? '[]', true) ?: [];
$isAdmin   = strtolower($user['role']) === 'admin';
?>

<div class="d-flex align-items-center mt-3 mb-2">
    <a href="<?= APP_URL ?>/users" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit User</h4>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="<?= APP_URL ?>/users/<?= $user['id'] ?>/edit" method="post">
                    <?= \Core\Session::csrfField() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" required
                                   value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password</label>
                            <input type="password" name="password" class="form-control" minlength="8"
                                   placeholder="Leave blank to keep current"
                                   autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email <span class="text-muted small fw-normal">(primary — for admin OTP)</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                   placeholder="user@example.com"
                                   autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Secondary Email <span class="text-muted small fw-normal">(backup)</span></label>
                            <input type="email" name="email_secondary" class="form-control"
                                   value="<?= htmlspecialchars($user['email_secondary'] ?? '') ?>"
                                   placeholder="backup@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" id="roleSelect" class="form-select" required>
                                <?php foreach (['admin','bhw','bns','midwife'] as $r): ?>
                                <option value="<?= $r ?>" <?= strtolower($user['role'] ?? '') === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" id="barangayLabel">Barangay Assignment</label>
                            <select name="barangay" id="barangayInput" class="form-select">
                                <option value="">— Select Barangay —</option>
                                <?php foreach ($barangays as $b): ?>
                                <option value="<?= htmlspecialchars($b['barangay']) ?>"
                                    <?= ($user['barangay'] ?? '') === $b['barangay'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($b['barangay']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text" id="barangayHint"></div>
                        </div>
                    </div>

                    <hr>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">
                                <i class="bi bi-shield-check me-1 text-primary"></i>Access Permissions
                            </label>
                            <?php if (!$isAdmin): ?>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-secondary me-1" id="btnSelectAll">Select All</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearAll">Clear All</button>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($isAdmin): ?>
                        <div class="alert alert-info py-2 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Admin accounts have full access to everything and cannot be restricted.
                        </div>
                        <?php else: ?>
                        <div class="form-text mb-2">Choose what this user can access.</div>
                        <div class="row g-2">
                            <?php foreach ($modules as $key => $mod): ?>
                            <div class="col-md-6">
                                <div class="form-check border rounded p-2 ps-4 perm-item <?= in_array($key, $userPerms) ? 'bg-primary bg-opacity-10 border-primary' : '' ?>">
                                    <input class="form-check-input perm-check" type="checkbox"
                                           name="permissions[<?= $key ?>]" value="1"
                                           id="perm_<?= $key ?>"
                                           <?= in_array($key, $userPerms) ? 'checked' : '' ?>>
                                    <label class="form-check-label w-100" for="perm_<?= $key ?>">
                                        <i class="bi <?= $mod['icon'] ?> me-1 text-primary"></i>
                                        <?= $mod['label'] ?>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Update</button>
                        <a href="<?= APP_URL ?>/users" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const _scopedRoles = ['bhw', 'bns', 'midwife', 'encoder'];
const roleSelect    = document.getElementById('roleSelect');
const barangayInput = document.getElementById('barangayInput');
const barangayLabel = document.getElementById('barangayLabel');
const barangayHint  = document.getElementById('barangayHint');

function updateBarangayRequired() {
    const role = roleSelect.value;
    const required = _scopedRoles.includes(role);
    barangayInput.required = required;
    barangayLabel.innerHTML = required
        ? 'Barangay <span class="text-danger">*</span>'
        : 'Barangay Assignment';
    barangayHint.textContent = required
        ? `Barangay is required for ${role} accounts.`
        : '';
}
roleSelect.addEventListener('change', updateBarangayRequired);
updateBarangayRequired();

document.getElementById('btnSelectAll')?.addEventListener('click', function() {
    document.querySelectorAll('.perm-check').forEach(cb => { cb.checked = true; cb.closest('.perm-item').classList.add('bg-primary','bg-opacity-10','border-primary'); });
});
document.getElementById('btnClearAll')?.addEventListener('click', function() {
    document.querySelectorAll('.perm-check').forEach(cb => { cb.checked = false; cb.closest('.perm-item').classList.remove('bg-primary','bg-opacity-10','border-primary'); });
});
document.querySelectorAll('.perm-check').forEach(cb => {
    cb.addEventListener('change', function() {
        this.closest('.perm-item').classList.toggle('bg-primary', this.checked);
        this.closest('.perm-item').classList.toggle('bg-opacity-10', this.checked);
        this.closest('.perm-item').classList.toggle('border-primary', this.checked);
    });
});
</script>
