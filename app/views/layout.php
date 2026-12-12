<!DOCTYPE html>
<html lang="en" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="csrf-token" content="<?= \Core\Session::generateCsrf() ?>">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?><?= APP_NAME ?></title>
    <link rel="manifest" href="<?= APP_URL ?>/manifest.json">
    <link rel="apple-touch-icon" href="<?= APP_URL ?>/img/logo.jpg">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="NMS">
    <meta name="theme-color" content="#1e3a5f">
    <link rel="stylesheet" href="<?= APP_URL ?>/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/css/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/css/app.css">
    <script>
        // Apply theme before page paint to avoid flash
        (function(){
            var t=localStorage.getItem('nms-theme')||(window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');
            document.documentElement.setAttribute('data-theme',t);
            document.documentElement.setAttribute('data-bs-theme',t);
        })();
    </script>
</head>
<body>

<?php
$userRole  = \Core\Session::get('user_role', '');
$userName  = \Core\Session::get('user_name', '');
$isAdmin   = strtolower($userRole) === 'admin';
$roleDisplayName = match(strtolower($userRole)) {
    'admin'        => 'Nutrition Coordinator',
    'nutritionist' => 'Nutritionist',
    'midwife'      => 'Midwife',
    'bns'          => 'BNS',
    'bhw'          => 'BHW',
    'encoder'      => 'Encoder',
    default        => ucfirst($userRole),
};
// hasPerm() is defined globally in public/index.php
// Pending validation count (midwife / admin / nutritionist)
$__pendingValidation = 0;
$__pendingAssessments = 0;
$__submittedCount    = 0;
if (in_array($userRole, ['midwife', 'admin', 'nutritionist'])) {
    try {
        $__vDb   = \Core\Database::getInstance();
        $__vStmt = $__vDb->prepare("SELECT COUNT(*) FROM beneficiaries WHERE validation_status = 'pending' AND deleted_at IS NULL");
        $__vStmt->execute();
        $__pendingValidation = (int)$__vStmt->fetchColumn();
        $__pendingAssessments = 0;
    } catch (\Throwable $__e) {}
}
if (in_array($userRole, ['admin', 'nutritionist'])) {
    try {
        $__vDb2   = \Core\Database::getInstance();
        $__sStmt  = $__vDb2->prepare("SELECT COUNT(*) FROM beneficiaries WHERE submitted_at IS NOT NULL AND deleted_at IS NULL");
        $__sStmt->execute();
        $__submittedCount = (int)$__sStmt->fetchColumn();
    } catch (\Throwable $__e) {}
}
$__uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$__assessOpen  = str_contains($__uri, '/assessments');
$__programsOpen = str_contains($__uri, '/programs/');
$__reportsOpen = str_contains($__uri, '/reports');
$__dataOpen    = str_contains($__uri, '/dispensing') || str_contains($__uri, '/import');
$__adminOpen   = str_contains($__uri, '/activity') || str_contains($__uri, '/users') || str_contains($__uri, '/programs-admin') || str_contains($__uri, '/backup') || str_contains($__uri, '/settings');

// Active sidebar helper — use str_contains on full URI (same as $__programsOpen/$__adminOpen)
// to avoid APP_URL base-path stripping issues across environments.
$__basePath = rtrim(parse_url(APP_URL, PHP_URL_PATH) ?? '', '/');
$__relPath  = substr($__uri, strlen($__basePath)) ?: '/';
if ($__relPath === '' || $__relPath[0] !== '/') $__relPath = '/' . $__relPath;
if (!function_exists('__navActive')) {
    function __navActive(string $path): string {
        global $__uri;
        return str_contains($__uri, $path) ? 'active' : '';
    }
}

// Breadcrumbs
$__labelMap = [
    'dashboard'   => 'Dashboard',
    'beneficiaries'=> 'Beneficiaries',
    'assessments' => 'Assessments',
    'programs'    => 'Programs',
    'reports'     => 'Reports',
    'dispensing'  => 'Dispensing Tracker',
    'import'      => 'Import',
    'users'       => 'User Management',
    'activity'    => 'Activity Log',
    'programs-admin' => 'Program Manager',
    'help'        => 'Help',
    'opt'         => 'OPT Plus',
    'dsp'         => 'DSP',
    'mns'         => 'MNS',
    'create'      => 'New',
    'edit'        => 'Edit',
    'batch'       => 'Batch Assessment',
    'followup'    => 'For Follow-up',
    'validation'  => 'Validation Queue',
    'storage'     => 'Storage Browser',
    'outcome'     => 'Outcome Report',
    'distribution'=> 'Distribution Report',
    'comparison'  => 'Period Comparison',
    'summary'     => 'Summary Report',
    'barangays'   => 'Barangay Directory',
    'backup'      => 'Database Backup',
    'settings'    => 'Settings',
    '2fa'         => '2FA Security',
    'trash'       => 'Trash',
    'preview'     => 'Preview',
    'masterlist'  => 'Master List',
    'monitoring'  => 'Monitoring',
];
$__crumbSegs   = array_values(array_filter(explode('/', trim($__relPath, '/'))));
$__breadcrumbs = [];
$__crumbPath   = $__basePath;
foreach ($__crumbSegs as $seg) {
    $__crumbPath   .= '/' . $seg;
    $__breadcrumbs[] = [
        'label' => $__labelMap[$seg] ?? (is_numeric($seg) ? 'Details' : ucfirst(str_replace('-', ' ', $seg))),
        'url'   => $__crumbPath,
    ];
}
?>

<nav class="navbar navbar-expand-lg sticky-top nms-navbar">
    <div class="container-fluid">
        <button class="btn btn-outline-light btn-sm d-lg-none me-1 px-2" id="sidebarToggle" type="button"
                aria-label="Toggle navigation menu" aria-controls="sidebar" aria-expanded="false">
            <i class="bi bi-list fs-5" aria-hidden="true"></i>
        </button>
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= APP_URL ?>/dashboard">
            <img src="<?= APP_URL ?>/img/logo.jpg" alt="Logo" style="height:36px;width:36px;object-fit:cover;border-radius:50%;margin-right:8px;">
            <span class="d-none d-sm-inline"><?= APP_NAME ?></span>
        </a>
        <!-- Mobile-only: dark mode + logout always visible -->
        <div class="d-flex align-items-center gap-2 ms-auto d-lg-none">
            <button id="darkModeToggleMobile" title="Toggle dark / light mode" aria-label="Toggle dark mode"
                    style="background:transparent;border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.7);border-radius:6px;padding:4px 8px;font-size:0.82rem;cursor:pointer;display:flex;align-items:center;">
                <i id="darkModeIconMobile" class="bi bi-moon-fill" aria-hidden="true"></i>
            </button>
            <a href="<?= APP_URL ?>/logout" class="btn btn-sm" style="border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.8);font-size:0.82rem;">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
        <!-- Desktop navbar -->
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <span class="nav-link" style="color:rgba(255,255,255,.65)">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= htmlspecialchars($userName) ?>
                        <span class="badge ms-1" style="background:rgba(255,255,255,.15);color:#fff"><?= htmlspecialchars($roleDisplayName) ?></span>
                    </span>
                </li>
                <li class="nav-item d-flex align-items-center ms-1">
                    <button id="darkModeToggle" title="Toggle dark / light mode" aria-label="Toggle dark mode">
                        <i id="darkModeIcon" class="bi bi-moon-fill" aria-hidden="true"></i>
                        <span id="darkModeLabel">Dark</span>
                    </button>
                </li>
                <li class="nav-item">
                    <a href="<?= APP_URL ?>/logout" class="btn btn-sm ms-2" style="border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.8)">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="d-flex" id="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <!-- Desktop: simple label -->
            <small class="d-none d-lg-block">Navigation</small>
            <!-- Mobile only: user info matching Flutter drawer -->
            <div class="d-lg-none">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="<?= APP_URL ?>/img/logo.jpg" alt="Logo" style="height:34px;width:34px;object-fit:cover;border-radius:8px;border:1px solid rgba(0,198,255,.35);flex-shrink:0;">
                    <div>
                        <div style="color:#00C6FF;font-size:0.75rem;font-weight:800;letter-spacing:0.12em;text-transform:uppercase;line-height:1.2;"><?= APP_NAME ?></div>
                        <div style="color:var(--text-sidebar);font-size:0.62rem;">Nutrition Monitoring System</div>
                    </div>
                </div>
                <hr style="border-color:rgba(0,198,255,.12);margin:0.4rem 0 0.5rem;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:30px;height:30px;border-radius:50%;background:rgba(0,198,255,.15);border:1px solid rgba(0,198,255,.3);color:#00C6FF;font-size:0.82rem;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><?= strtoupper(substr($userName, 0, 1)) ?></div>
                    <div style="min-width:0;">
                        <div style="color:var(--text-main);font-size:0.78rem;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($userName) ?></div>
                        <span style="display:inline-block;padding:1px 5px;background:rgba(0,198,255,.1);border:1px solid rgba(0,198,255,.25);color:#00C6FF;font-size:0.6rem;border-radius:3px;"><?= htmlspecialchars($roleDisplayName) ?></span>
                    </div>
                </div>
            </div>
        </div>
        <nav class="nav flex-column p-2 sidebar-nav-scroll">
            <a class="nav-link <?= __navActive('/dashboard') ?>" href="<?= APP_URL ?>/dashboard">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>

            <?php if (hasPerm('beneficiaries')): ?>
            <div class="mob-section-label d-lg-none">BENEFICIARIES</div>
            <a class="nav-link <?= __navActive('/barangays') ?>" href="<?= APP_URL ?>/barangays">
                <i class="bi bi-geo-alt-fill me-2"></i>Barangay Directory
            </a>
            <a class="nav-link <?= __navActive('/beneficiaries') ?>" href="<?= APP_URL ?>/beneficiaries">
                <i class="bi bi-people-fill me-2"></i>Beneficiaries
            </a>

            <?php if (in_array($userRole, ['midwife','admin','nutritionist'])): ?>
            <?php $__totalPending = $__pendingValidation + $__pendingAssessments; ?>
            <a class="nav-link d-flex align-items-center <?= __navActive('/beneficiaries/validation') ?>" href="<?= APP_URL ?>/beneficiaries/validation">
                <i class="bi bi-shield-check me-2"></i>Validation Queue
                <?php if ($__totalPending > 0): ?>
                <span class="sidebar-badge ms-auto"><?= $__totalPending ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>


            <?php if (hasPerm('assessments')): ?>
            <div class="mob-section-label d-lg-none">ASSESSMENTS</div>
                <?php if (!in_array(strtolower(\Core\Session::get('user_role', '')), ['admin', 'nutritionist'])): ?>
                <a class="nav-link <?= __navActive('/assessments/create') ?>" href="<?= APP_URL ?>/assessments/create">
                    <i class="bi bi-plus-circle me-2"></i>New Assessment
                </a>
                <?php endif; ?>
            <?php endif; /* assessments */ ?>

            <?php if (hasPerm('programs')): ?>
            <div class="mob-section-label d-lg-none">PROGRAMS</div>
            <?php /* Programs dropdown */ ?>
            <?php
            $__sidebarPrograms = [];
            try {
                $__sidebarPrograms = (new App\Models\Program())->getActive();
            } catch (\Throwable $e) {}
            ?>
            <a class="nav-link d-flex justify-content-between align-items-center <?= $__programsOpen ? 'active' : 'collapsed' ?>"
               data-bs-toggle="collapse" href="#sidebarPrograms" role="button"
               aria-expanded="<?= $__programsOpen ? 'true' : 'false' ?>" aria-controls="sidebarPrograms">
                <span><i class="bi bi-grid me-2" aria-hidden="true"></i>Programs</span>
                <i class="bi bi-chevron-down small sidebar-chevron" aria-hidden="true"></i>
            </a>
            <div class="collapse <?= $__programsOpen ? 'show' : '' ?>" id="sidebarPrograms">
                <?php if (empty($__sidebarPrograms)): ?>
                <span class="nav-link text-muted ps-4 small">
                    <i class="bi bi-info-circle me-1"></i>No active programs.
                    <?php if ($isAdmin): ?>
                    <a href="<?= APP_URL ?>/programs-admin" class="text-warning">Set up</a>
                    <?php endif; ?>
                </span>
                <?php else: ?>
                <?php foreach ($__sidebarPrograms as $__prog): ?>
                    <?php
                    $__progUrl = match($__prog['code']) {
                        'OPT' => APP_URL . '/programs/opt',
                        'DSP' => APP_URL . '/programs/dsp',
                        'MNS' => APP_URL . '/programs/mns',
                        default => APP_URL . '/programs/' . strtolower($__prog['code']),
                    };
                    $__shortName = match($__prog['code']) {
                        'OPT' => 'OPT (Timbang)',
                        'DSP' => 'DSP (Feeding)',
                        'MNS' => 'MNS (Vitamin A)',
                        default => htmlspecialchars($__prog['code'] . ' — ' . $__prog['name']),
                    };
                    ?>
                <a class="nav-link ps-4 <?= __navActive('/programs/' . strtolower($__prog['code'])) ?>" href="<?= $__progUrl ?>">
                    <i class="bi <?= htmlspecialchars($__prog['icon']) ?> me-2"></i><?= $__shortName ?>
                </a>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php endif; /* programs */ ?>

            <?php if (hasPerm('reports')): ?>
            <div class="mob-section-label d-lg-none">REPORTS</div>
            <a class="nav-link <?= __navActive('/reports') ?>" href="<?= APP_URL ?>/reports">
                <i class="bi bi-bar-chart-fill me-2"></i>Reports
            </a>
            <?php endif; /* reports */ ?>

            <?php if (hasPerm('dispensing')): ?>
            <a class="nav-link <?= __navActive('/dispensing') ?>" href="<?= APP_URL ?>/dispensing">
                <i class="bi bi-prescription2 me-2"></i>Dispensing Tracker
            </a>
            <?php endif; ?>

            <?php endif; /* beneficiaries */ ?>

            <?php if (hasPerm('import')): ?>
            <a class="nav-link <?= __navActive('/import') ?>" href="<?= APP_URL ?>/import">
                <i class="bi bi-file-earmark-excel me-2"></i>Import
            </a>
            <?php endif; ?>

            <div class="mob-section-label d-lg-none">ACCOUNT</div>
            <a class="nav-link <?= __navActive('/help') ?>" href="<?= APP_URL ?>/help">
                <i class="bi bi-question-circle me-2"></i>Help
            </a>

            <?php if (hasPerm('activity_log') || $isAdmin): ?>
            <div class="mob-section-label d-lg-none">ADMIN</div>
            <?php /* Admin dropdown */ ?>
            <a class="nav-link d-flex justify-content-between align-items-center <?= $__adminOpen ? 'active' : 'collapsed' ?>"
               data-bs-toggle="collapse" href="#sidebarAdmin" role="button"
               aria-expanded="<?= $__adminOpen ? 'true' : 'false' ?>" aria-controls="sidebarAdmin">
                <span><i class="bi bi-gear-fill me-2" aria-hidden="true"></i>Admin</span>
                <i class="bi bi-chevron-down small sidebar-chevron" aria-hidden="true"></i>
            </a>
            <div class="collapse <?= $__adminOpen ? 'show' : '' ?>" id="sidebarAdmin">
                <?php if (hasPerm('activity_log')): ?>
                <a class="nav-link ps-4 <?= __navActive('/activity') ?>" href="<?= APP_URL ?>/activity">
                    <i class="bi bi-journal-text me-2"></i>Activity Log
                </a>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                <a class="nav-link ps-4 <?= __navActive('/users') ?>" href="<?= APP_URL ?>/users">
                    <i class="bi bi-person-gear me-2"></i>User Management
                </a>
                <?php endif; ?>
                <?php if (hasPerm('programs_admin') || $isAdmin): ?>
                <a class="nav-link ps-4 <?= __navActive('/programs-admin') ?>" href="<?= APP_URL ?>/programs-admin">
                    <i class="bi bi-grid me-2"></i>Program Manager
                </a>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                <a class="nav-link ps-4 <?= __navActive('/backup') ?>" href="<?= APP_URL ?>/backup">
                    <i class="bi bi-database-fill-down me-2"></i>Database Backup
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </nav>
        <!-- Mobile only: logout pinned to sidebar bottom -->
        <div class="d-lg-none mob-sidebar-logout">
            <a href="<?= APP_URL ?>/logout" class="mob-sidebar-logout-link">
                <i class="bi bi-box-arrow-right me-2"></i>Log Out
            </a>
        </div>
    </div>

    <div class="page-content flex-grow-1">
        <div class="container-fluid pt-3 px-4">
            <?php foreach (\Core\Session::getAllFlash() as $type => $message): ?>
                <?php $bsType = match($type) { 'error' => 'danger', 'warning' => 'warning', 'info' => 'info', default => 'success' }; ?>
                <div class="alert alert-<?= $bsType ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (count($__breadcrumbs) > 1): ?>
        <nav aria-label="breadcrumb" class="px-4 pt-2 d-flex align-items-center gap-3">
            <button onclick="history.back()" class="btn btn-sm btn-outline-secondary no-print"
                    style="padding:2px 10px;font-size:.8rem;">
                <i class="bi bi-arrow-left me-1"></i>Back
            </button>
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= APP_URL ?>/dashboard" class="text-decoration-none">
                        <i class="bi bi-house-fill"></i> Home
                    </a>
                </li>
                <?php foreach ($__breadcrumbs as $i => $crumb): ?>
                <?php if ($i === count($__breadcrumbs) - 1): ?>
                <li class="breadcrumb-item active"><?= htmlspecialchars($crumb['label']) ?></li>
                <?php else: ?>
                <li class="breadcrumb-item">
                    <a href="<?= $crumb['url'] ?>" class="text-decoration-none"><?= htmlspecialchars($crumb['label']) ?></a>
                </li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ol>
        </nav>
        <?php endif; ?>
        <main class="container-fluid px-4 pb-4">
            <?= $content ?>
        </main>
    </div>
</div>

<script src="<?= APP_URL ?>/js/bootstrap.bundle.min.js"></script>
<script src="<?= APP_URL ?>/js/chart.umd.min.js"></script>
<script src="<?= APP_URL ?>/js/app.js"></script>
<script>
// Init Bootstrap tooltips
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new bootstrap.Tooltip(el, { trigger: 'hover' });
});
// Reload if restored from bfcache so stale data never shows
window.addEventListener('pageshow', function(e) {
    if (e.persisted) location.reload();
});
</script>

<!-- Global Confirm Modal -->
<div class="modal fade" id="globalConfirmModal" tabindex="-1" aria-labelledby="globalConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="globalConfirmModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="globalConfirmModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn" id="globalConfirmModalOk"></button>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    const modalEl = document.getElementById('globalConfirmModal');
    const modal   = new bootstrap.Modal(modalEl);
    const title   = document.getElementById('globalConfirmModalLabel');
    const body    = document.getElementById('globalConfirmModalBody');
    const okBtn   = document.getElementById('globalConfirmModalOk');
    let pending   = null;

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('.confirm-trigger');
        if (!trigger) return;
        e.preventDefault();
        const form = trigger.closest('form');
        title.textContent = trigger.dataset.confirmTitle   || 'Confirm';
        body.innerHTML    = trigger.dataset.confirmMessage || 'Are you sure?';
        okBtn.textContent = trigger.dataset.confirmBtn     || 'Confirm';
        okBtn.className   = 'btn ' + (trigger.dataset.confirmClass || 'btn-primary');
        pending = {
            form,
            actionName:  trigger.dataset.actionName  || null,
            actionValue: trigger.dataset.actionValue || null,
        };
        modal.show();
    });

    okBtn.addEventListener('click', function () {
        if (!pending) return;
        modal.hide();
        const { form, actionName, actionValue } = pending;
        pending = null;
        if (actionName) {
            const hidden = document.createElement('input');
            hidden.type  = 'hidden';
            hidden.name  = actionName;
            hidden.value = actionValue;
            form.appendChild(hidden);
        }
        form.submit();
    });
})();
</script>
<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('<?= APP_URL ?>/sw.js').catch(() => {});
}
</script>
</body>
</html>
