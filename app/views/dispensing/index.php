<?php $pageTitle = 'Dispensing Tracker'; ?>

<?php
$monthNames   = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
$totalRecords = count($records);
$uniqueBenes  = count(array_unique(array_column($records, 'beneficiary_id')));
$mnsTotal     = count($mnpMonthRecords) + count($lnsMonthRecords) + count($vitaMonthRecords) + count($dispensingMnsRecords ?? []);

// Merge MNS monthly records into one list
$mnsLog = [];
foreach ($mnpMonthRecords  as $r) $mnsLog[] = array_merge($r, ['_type' => 'MNP',      '_color' => 'primary']);
foreach ($lnsMonthRecords  as $r) $mnsLog[] = array_merge($r, ['_type' => 'LNS-SQ',   '_color' => 'success']);
foreach ($vitaMonthRecords as $r) $mnsLog[] = array_merge($r, [
    '_type'              => 'Vitamin A',
    '_color'             => 'warning',
    'age_group'          => !empty($r['capsule_color']) ? (strtolower($r['capsule_color']) === 'blue' ? '6–11 months' : '12–59 months') : null,
    'completed_routine'  => 1,
]);
foreach ($dispensingMnsRecords ?? [] as $r) {
    $t = strtoupper(trim($r['supplement_type'] ?? ''));
    $color = match(true) {
        str_contains($t, 'MNP')     => 'primary',
        str_contains($t, 'LNS')     => 'success',
        str_contains($t, 'VITAMIN') || str_contains($t, 'VITA') => 'warning',
        default                     => 'secondary',
    };
    $mnsLog[] = array_merge($r, ['_type' => $r['supplement_type'] ?? 'MNS', '_color' => $color, 'age_group' => null]);
}
usort($mnsLog, fn($a, $b) => strcmp($b['date_given'] ?? '', $a['date_given'] ?? ''));
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mt-3 mb-3">
    <div>
        <h4 class="mb-0 fw-bold"><i class="bi bi-prescription2 me-2 text-primary"></i>Dispensing Tracker</h4>
        <p class="text-muted small mb-0">Medicines &amp; supplements given to beneficiaries</p>
    </div>
    <?php if (hasPerm('dispensing')): ?>
    <a href="<?= APP_URL ?>/dispensing/create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Record Dispensing
    </a>
    <?php endif; ?>
</div>

<?php if (!empty($dbError)): ?>
<div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
    <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
    <div><?= $dbError ?></div>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
                <i class="bi bi-journal-text text-primary fs-5"></i>
                <div>
                    <div class="fw-bold text-primary"><?= number_format($totalRecords) ?></div>
                    <div class="small text-muted">Total Records</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
                <i class="bi bi-people text-success fs-5"></i>
                <div>
                    <div class="fw-bold text-success"><?= number_format($uniqueBenes) ?></div>
                    <div class="small text-muted">Beneficiaries Served</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
                <i class="bi bi-capsule text-warning fs-5"></i>
                <div>
                    <div class="fw-bold text-warning"><?= $mnsTotal ?></div>
                    <div class="small text-muted">MNS This Month</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-2 px-3 d-flex align-items-center gap-2">
                <i class="bi bi-box-seam text-info fs-5"></i>
                <div>
                    <div class="fw-bold text-info"><?= count($summary) ?></div>
                    <div class="small text-muted">Supplement Types</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-0 border-bottom-0" id="dispTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active fw-semibold" id="tab-records" data-bs-toggle="tab" data-bs-target="#pane-records" type="button">
            <i class="bi bi-list-ul me-1"></i>All Records
            <span class="badge bg-secondary ms-1"><?= $totalRecords ?></span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" id="tab-due" data-bs-toggle="tab" data-bs-target="#pane-due" type="button">
            <i class="bi bi-clock-history me-1"></i>Due This Month
            <?php if (!empty($dueList)): ?>
            <span class="badge bg-danger ms-1"><?= count($dueList) ?></span>
            <?php endif; ?>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link fw-semibold" id="tab-mns" data-bs-toggle="tab" data-bs-target="#pane-mns" type="button">
            <i class="bi bi-capsule me-1"></i>MNS Monthly Log
            <span class="badge bg-primary ms-1"><?= $mnsTotal ?></span>
        </button>
    </li>
</ul>

<div class="tab-content border border-top-0 rounded-bottom shadow-sm bg-surface mb-4">

    <!-- ── Tab 1: All Records ── -->
    <div class="tab-pane fade show active" id="pane-records">

        <!-- Filters -->
        <div class="border-bottom px-3 py-2">
            <form method="get" class="row g-2 align-items-end">
                <div class="col-md-1">
                    <label class="form-label small mb-1 fw-semibold">Year</label>
                    <input type="number" name="year" class="form-control form-control-sm" value="<?= $year ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1 fw-semibold">Program</label>
                    <select name="program" class="form-select form-select-sm">
                        <option value="">All Programs</option>
                        <?php foreach ($activePrograms as $p): ?>
                        <option value="<?= htmlspecialchars($p['code']) ?>" <?= $program === $p['code'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['code']) ?>
                        </option>
                        <?php endforeach; ?>
                        <option value="General" <?= $program === 'General' ? 'selected' : '' ?>>General</option>
                    </select>
                </div>
                <?php if (!$isBhw): ?>
                <div class="col-md-2">
                    <label class="form-label small mb-1 fw-semibold">Barangay</label>
                    <select name="barangay" class="form-select form-select-sm">
                        <option value="">All Barangays</option>
                        <?php foreach ($barangays as $b): ?>
                        <option value="<?= htmlspecialchars($b['barangay']) ?>" <?= $barangay === $b['barangay'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['barangay']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-3" style="position:relative;">
                    <label class="form-label small mb-1 fw-semibold">Beneficiary</label>
                    <input type="hidden" name="beneficiary_id" id="filterBeneId" value="<?= $beneficiaryId ?: '' ?>">
                    <input type="text" id="filterBeneSearch" class="form-control form-control-sm"
                           placeholder="Search name…" autocomplete="off"
                           value="<?php
                               if ($beneficiaryId) {
                                   foreach ($allBeneficiaries as $ab) {
                                       if ($ab['id'] === $beneficiaryId) {
                                           echo htmlspecialchars($ab['last_name'] . ', ' . $ab['first_name']);
                                           break;
                                       }
                                   }
                               }
                           ?>">
                    <div id="filterBeneDropdown" class="border rounded bg-white shadow-sm d-none"
                         style="position:absolute;z-index:200;left:0;right:0;max-height:180px;overflow-y:auto;top:100%;"></div>
                </div>
                <div class="col-auto d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                    <a href="<?= APP_URL ?>/dispensing" class="btn btn-sm btn-outline-secondary">Clear</a>
                </div>
                <div class="col text-end d-flex gap-1 justify-content-end">
                    <a href="<?= APP_URL ?>/dispensing/export?year=<?= $year ?>&program=<?= urlencode($program) ?>&barangay=<?= urlencode($barangay) ?>&beneficiary_id=<?= $beneficiaryId ?>&format=excel"
                       class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Excel
                    </a>
                    <a href="<?= APP_URL ?>/dispensing/export?year=<?= $year ?>&program=<?= urlencode($program) ?>&barangay=<?= urlencode($barangay) ?>&beneficiary_id=<?= $beneficiaryId ?>&format=pdf"
                       class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                    </a>
                </div>
            </form>
        </div>

        <!-- Records Table -->
        <?php if (empty($records)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <p class="mb-1">No records found.</p>
            <small>Adjust your filters or <a href="<?= APP_URL ?>/dispensing/create">record a new dispensing</a>.</small>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Date</th>
                        <th>Beneficiary</th>
                        <th>Barangay</th>
                        <th>Program</th>
                        <th>Supplement / Medicine</th>
                        <th>Qty</th>
                        <th>Unit</th>
                        <th>Dispensed By</th>
                        <th>Notes</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $pc = ['OPT'=>'success','DSP'=>'warning','MNS'=>'primary','General'=>'secondary']; ?>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td class="text-nowrap ps-3 text-muted small"><?= \DateHelper::formatDate($r['date_dispensed'], 'M j, Y') ?></td>
                        <td>
                            <a href="<?= APP_URL ?>/beneficiaries/<?= $r['beneficiary_id'] ?>" class="text-decoration-none fw-semibold">
                                <?= htmlspecialchars($r['last_name'] . ', ' . $r['first_name']) ?>
                            </a>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($r['barangay']) ?></td>
                        <td>
                            <?php $color = $pc[$r['program']] ?? 'secondary';
                                  $textCls = $color === 'warning' ? 'text-dark' : 'text-white'; ?>
                            <span class="badge bg-<?= $color ?> <?= $textCls ?>"><?= htmlspecialchars($r['program']) ?></span>
                        </td>
                        <td class="fw-semibold"><?= htmlspecialchars($r['supplement_type']) ?></td>
                        <td><?= $r['program'] === 'DSP' ? '<span class="text-muted">—</span>' : ($r['quantity'] == (int)$r['quantity'] ? (int)$r['quantity'] : number_format($r['quantity'], 1)) ?></td>
                        <td class="text-muted small"><?= $r['program'] === 'DSP' ? '<span class="text-muted">—</span>' : htmlspecialchars($r['unit']) ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($r['dispensed_by_name'] ?? '—') ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($r['notes'] ?? '') ?></td>
                        <td class="text-end pe-2 text-nowrap">
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1"
                                onclick="openEditDisp(<?= htmlspecialchars(json_encode([
                                    'id'              => $r['id'],
                                    'supplement_type' => $r['supplement_type'],
                                    'quantity'        => $r['quantity'],
                                    'unit'            => $r['unit'],
                                    'date_dispensed'  => $r['date_dispensed'],
                                    'notes'           => $r['notes'] ?? '',
                                    'name'            => $r['last_name'].', '.$r['first_name'],
                                    'program'         => $r['program'],
                                ]), ENT_QUOTES) ?>)" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="<?= APP_URL ?>/dispensing/<?= $r['id'] ?>/delete"
                                  class="d-inline" onsubmit="return confirm('Delete this record?')">
                                <?= \Core\Session::csrfField() ?>
                                <button type="submit" class="btn btn-xs btn-outline-danger py-0 px-1" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div><!-- /pane-records -->

    <!-- ── Tab 2: Due This Month ── -->
    <div class="tab-pane fade" id="pane-due">
        <?php if (empty($dueList)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-check-circle fs-1 d-block mb-2 text-success opacity-50"></i>
            <p class="mb-0 fw-semibold">All enrolled beneficiaries have been served this month.</p>
        </div>
        <?php else: ?>
        <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between">
            <span class="small text-muted"><strong><?= count($dueList) ?></strong> beneficiaries have not received their supplement in <strong><?= $monthNames[$selectedMonth] ?> <?= $year ?></strong>.</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Name</th>
                        <th>Barangay</th>
                        <th>Purok</th>
                        <th>Program</th>
                        <th>Last Dispensed</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dueList as $d): ?>
                    <tr>
                        <td class="ps-3 fw-semibold">
                            <a href="<?= APP_URL ?>/beneficiaries/<?= $d['beneficiary_id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($d['last_name'] . ', ' . $d['first_name']) ?>
                            </a>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($d['barangay']) ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($d['purok_zone'] ?? '—') ?></td>
                        <td>
                            <?php $pc2 = ['DSP'=>'warning','MNS'=>'primary','OPT'=>'success'];
                                  $dc  = $pc2[$d['program']] ?? 'secondary';
                                  $dt  = $dc === 'warning' ? 'text-dark' : 'text-white'; ?>
                            <span class="badge bg-<?= $dc ?> <?= $dt ?>"><?= htmlspecialchars($d['program']) ?></span>
                        </td>
                        <td class="text-muted small">
                            <?= $d['last_dispensed'] ? \DateHelper::formatDate($d['last_dispensed'], 'M j, Y') : '<span class="text-danger">Never</span>' ?>
                        </td>
                        <td class="pe-3 text-end">
                            <?php if (strtolower(\Core\Session::get('user_role', '')) !== 'admin'): ?>
                            <button type="button" class="btn btn-sm btn-primary"
                                onclick="openQuickDisp(<?= htmlspecialchars(json_encode([
                                    'beneficiary_id' => $d['beneficiary_id'],
                                    'enrollment_id'  => $d['enrollment_id'],
                                    'name'           => $d['last_name'].', '.$d['first_name'],
                                    'program'        => $d['program'],
                                ]), ENT_QUOTES) ?>)">
                                <i class="bi bi-plus-circle me-1"></i>Dispense
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div><!-- /pane-due -->

    <!-- ── Tab 3: MNS Monthly Log ── -->
    <div class="tab-pane fade" id="pane-mns">

        <!-- Filters -->
        <div class="border-bottom px-3 py-2">
            <form method="get" action="<?= APP_URL ?>/dispensing#mns" class="row g-2 align-items-end">
                <div class="col-auto">
                    <label class="form-label small mb-1 fw-semibold">Month</label>
                    <select name="month" class="form-select form-select-sm" style="width:auto">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= $m === $selectedMonth ? 'selected' : '' ?>><?= $monthNames[$m] ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <label class="form-label small mb-1 fw-semibold">Year</label>
                    <select name="year" class="form-select form-select-sm" style="width:auto">
                        <?php for ($y = (int)date('Y') + 1; $y >= 2026; $y--): ?>
                        <option value="<?= $y ?>" <?= $y === $year ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <?php if (!$isBhw): ?>
                <div class="col-auto">
                    <label class="form-label small mb-1 fw-semibold">Barangay</label>
                    <select name="barangay" class="form-select form-select-sm" style="min-width:150px" onchange="this.form.submit()">
                        <option value="">All Barangays</option>
                        <?php foreach ($barangays as $b): ?>
                        <option value="<?= htmlspecialchars($b['barangay']) ?>" <?= $barangay === $b['barangay'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['barangay']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <label class="form-label small mb-1 fw-semibold">Purok</label>
                    <select name="purok" class="form-select form-select-sm" style="min-width:120px">
                        <option value="">All Puroks</option>
                        <?php foreach ($puroks ?? [] as $p): ?>
                        <option value="<?= htmlspecialchars($p) ?>" <?= $purok === $p ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-auto d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                    <a href="<?= APP_URL ?>/dispensing#mns" class="btn btn-sm btn-outline-secondary">Clear</a>
                </div>
                <div class="col-auto ms-auto">
                    <a href="<?= APP_URL ?>/reports/export?type=mns_monthly&format=excel&year=<?= $year ?>&month=<?= $selectedMonth ?>&barangay=<?= urlencode($barangay) ?>&purok=<?= urlencode($purok) ?>"
                       class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>Export
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary badges -->
        <div class="px-3 pt-2 pb-1 d-flex gap-2 flex-wrap border-bottom">
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                MNP: <?= count($mnpMonthRecords) ?>
            </span>
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">
                LNS-SQ: <?= count($lnsMonthRecords) ?>
            </span>
            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1">
                Vitamin A: <?= count($vitaMonthRecords) ?>
            </span>
            <span class="text-muted small ms-1 align-self-center">
                <?= $monthNames[$selectedMonth] ?> <?= $year ?>
            </span>
        </div>

        <!-- Unified table -->
        <?php if (empty($mnsLog)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
            <p class="mb-0">No MNS records for <?= $monthNames[$selectedMonth] ?> <?= $year ?>.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Name</th>
                        <th>Barangay</th>
                        <th>Type</th>
                        <th>Age Group</th>
                        <th>Date</th>
                        <th class="text-center">Done</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mnsLog as $rec): ?>
                    <tr>
                        <td class="ps-3">
                            <a href="<?= APP_URL ?>/beneficiaries/<?= $rec['beneficiary_id'] ?>" class="text-decoration-none fw-semibold">
                                <?= htmlspecialchars($rec['last_name'] . ', ' . $rec['first_name']) ?>
                            </a>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($rec['barangay']) ?></td>
                        <td>
                            <span class="badge bg-<?= $rec['_color'] ?> bg-opacity-10 text-<?= $rec['_color'] ?> border border-<?= $rec['_color'] ?> border-opacity-25">
                                <?= $rec['_type'] ?>
                            </span>
                        </td>
                        <td class="text-muted small">
                            <?= !empty($rec['age_group']) ? htmlspecialchars($rec['age_group']) : '—' ?>
                        </td>
                        <td class="text-nowrap small text-muted"><?= \DateHelper::formatDate($rec['date_given'], 'M j') ?></td>
                        <td class="text-center">
                            <?php if (isset($rec['completed_routine'])): ?>
                                <?php if ($rec['completed_routine']): ?>
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                <?php else: ?>
                                    <i class="bi bi-circle text-secondary opacity-50"></i>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div><!-- /pane-mns -->

</div><!-- /tab-content -->

<script>
const filterBeneSearch   = document.getElementById('filterBeneSearch');
const filterBeneDropdown = document.getElementById('filterBeneDropdown');
const filterBeneId       = document.getElementById('filterBeneId');

const filterBeneficiaries = <?= json_encode(array_map(fn($b) => [
    'id'   => $b['id'],
    'text' => $b['last_name'] . ', ' . $b['first_name'] . ' (' . $b['barangay'] . ')'
], $allBeneficiaries ?? [])) ?>;

if (filterBeneSearch) {
    filterBeneSearch.addEventListener('input', function () {
        const q = this.value.trim().toLowerCase();
        filterBeneDropdown.innerHTML = '';
        if (!q) { filterBeneId.value = ''; filterBeneDropdown.classList.add('d-none'); return; }
        const matches = filterBeneficiaries.filter(b => b.text.toLowerCase().includes(q)).slice(0, 30);
        if (!matches.length) {
            filterBeneDropdown.innerHTML = '<div class="px-3 py-2 text-muted small">No results found</div>';
        } else {
            matches.forEach(b => {
                const div = document.createElement('div');
                div.className = 'px-3 py-2 small border-bottom';
                div.style.cursor = 'pointer';
                div.textContent = b.text;
                div.addEventListener('mouseenter', () => div.classList.add('bg-light'));
                div.addEventListener('mouseleave', () => div.classList.remove('bg-light'));
                div.addEventListener('click', () => {
                    filterBeneId.value = b.id;
                    filterBeneSearch.value = b.text;
                    filterBeneDropdown.classList.add('d-none');
                });
                filterBeneDropdown.appendChild(div);
            });
        }
        filterBeneDropdown.classList.remove('d-none');
    });
    document.addEventListener('click', e => {
        if (!filterBeneSearch.contains(e.target) && !filterBeneDropdown.contains(e.target))
            filterBeneDropdown.classList.add('d-none');
    });
}

// Restore tab from URL hash
const hashMap = {'#mns': 'tab-mns', '#due': 'tab-due'};
if (hashMap[window.location.hash]) {
    const tabEl = document.getElementById(hashMap[window.location.hash]);
    if (tabEl) bootstrap.Tab.getOrCreateInstance(tabEl).show();
}
document.querySelectorAll('#dispTabs button[data-bs-toggle="tab"]').forEach(btn => {
    btn.addEventListener('shown.bs.tab', e => {
        const t = e.target.getAttribute('data-bs-target');
        const h = t === '#pane-mns' ? '#mns' : t === '#pane-due' ? '#due' : location.pathname + location.search;
        history.replaceState(null, '', h);
    });
});

// ── Quick Dispense modal ──────────────────────────────────────────────────────
function openQuickDisp(d) {
    document.getElementById('qdBeneId').value       = d.beneficiary_id;
    document.getElementById('qdEnrollId').value     = d.enrollment_id;
    document.getElementById('qdProgram').value      = d.program;
    document.getElementById('qdName').textContent   = d.name;
    document.getElementById('qdProgramBadge').textContent = d.program;
    document.getElementById('qdDate').value         = new Date().toISOString().slice(0,10);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('quickDispModal')).show();
}

// ── Edit Dispensing modal ─────────────────────────────────────────────────────
function openEditDisp(d) {
    document.getElementById('editDispId').value          = d.id;
    document.getElementById('editDispName').textContent  = d.name + ' — ' + d.program;
    document.getElementById('editDispDate').value        = d.date_dispensed;
    document.getElementById('editDispQty').value         = d.quantity;
    document.getElementById('editDispUnit').value        = d.unit;
    document.getElementById('editDispNotes').value       = d.notes;
    const sel = document.getElementById('editDispType');
    let found = false;
    for (const opt of sel.options) { if (opt.value === d.supplement_type) { opt.selected = true; found = true; break; } }
    if (!found) {
        sel.value = 'Other';
        document.getElementById('editDispTypeCustom').value = d.supplement_type;
        document.getElementById('editDispTypeCustomWrap').classList.remove('d-none');
    } else {
        document.getElementById('editDispTypeCustomWrap').classList.add('d-none');
    }
    document.getElementById('editDispForm').action = '<?= APP_URL ?>/dispensing/' + d.id + '/update';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('editDispModal')).show();
}
document.getElementById('editDispType')?.addEventListener('change', function() {
    document.getElementById('editDispTypeCustomWrap').classList.toggle('d-none', this.value !== 'Other');
});
</script>

<!-- Quick Dispense Modal -->
<div class="modal fade" id="quickDispModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Record Dispensing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/dispensing/create">
                <?= \Core\Session::csrfField() ?>
                <input type="hidden" name="beneficiary_id" id="qdBeneId">
                <input type="hidden" name="enrollment_id"  id="qdEnrollId">
                <input type="hidden" name="program"        id="qdProgram">
                <div class="modal-body">
                    <p class="mb-3">
                        <span class="fw-semibold" id="qdName"></span>
                        <span class="badge bg-primary ms-2" id="qdProgramBadge"></span>
                    </p>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Supplement / Medicine</label>
                            <input type="text" name="supplement_type" class="form-control form-control-sm" required placeholder="e.g. Zinc, Iron, Vit A">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Qty</label>
                            <input type="number" name="quantity" class="form-control form-control-sm" value="1" min="0" step="0.5">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Unit</label>
                            <input type="text" name="unit" class="form-control form-control-sm" value="piece(s)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Date Dispensed</label>
                            <input type="date" name="date_dispensed" id="qdDate" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Notes <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Any remarks…">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check-lg me-1"></i>Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Dispensing Modal -->
<div class="modal fade" id="editDispModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Edit Dispensing Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editDispForm">
                <?= \Core\Session::csrfField() ?>
                <input type="hidden" id="editDispId">
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="editDispName"></p>
                    <div class="row g-2">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Supplement / Medicine</label>
                            <select name="supplement_type" id="editDispType" class="form-select form-select-sm">
                                <option>Zinc</option><option>Iron</option><option>Vitamin A</option>
                                <option>MNP</option><option>LNS-SQ</option><option>Albendazole</option>
                                <option>Other</option>
                            </select>
                            <div id="editDispTypeCustomWrap" class="d-none mt-1">
                                <input type="text" name="supplement_type_custom" id="editDispTypeCustom"
                                       class="form-control form-control-sm" placeholder="Specify…">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Qty</label>
                            <input type="number" name="quantity" id="editDispQty" class="form-control form-control-sm" min="0" step="0.5">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Unit</label>
                            <input type="text" name="unit" id="editDispUnit" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Date Dispensed</label>
                            <input type="date" name="date_dispensed" id="editDispDate" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Notes</label>
                            <input type="text" name="notes" id="editDispNotes" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
