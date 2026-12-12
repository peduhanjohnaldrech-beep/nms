<?php $pageTitle = 'Add Beneficiary'; ?>
<?php
$d        = $data ?? [];
$loc      = $locationDefaults ?? [];
$locked   = $lockedBarangay ?? false;
$userBrgy = \Core\Session::get('user_barangay', '');
?>

<div class="d-flex align-items-center mt-3 mb-2">
    <a href="<?= APP_URL ?>/beneficiaries" class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="mb-0"><i class="bi bi-person-plus me-2"></i>Add Beneficiary</h4>
</div>

<div id="duplicateAlert" class="alert alert-danger d-none mb-3">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-x-octagon-fill fs-5 mt-1 flex-shrink-0"></i>
        <div>
            <strong>Duplicate Blocked.</strong>
            <span id="duplicateMsg">A child with this name and date of birth is already registered.</span>
            <div id="duplicateList" class="mt-1 small"></div>
        </div>
    </div>
</div>

<form action="<?= APP_URL ?>/beneficiaries/create" method="post" enctype="multipart/form-data">
    <?= \Core\Session::csrfField() ?>

    <!-- ── REQUIRED FIELDS ── -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-primary text-white fw-semibold">
            <i class="bi bi-person-badge me-2"></i>Child Information
        </div>
        <div class="card-body">
            <div class="row g-3">
                <!-- Name -->
                <div class="col-md-4">
                    <label class="form-label" for="inp_last_name">Last Name <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span></label>
                    <input type="text" id="inp_last_name" name="last_name" class="form-control" required
                           value="<?= htmlspecialchars($d['last_name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="inp_first_name">First Name <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span></label>
                    <input type="text" id="inp_first_name" name="first_name" class="form-control" required
                           value="<?= htmlspecialchars($d['first_name'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="inp_middle_name">Middle Name</label>
                    <input type="text" id="inp_middle_name" name="middle_name" class="form-control"
                           value="<?= htmlspecialchars($d['middle_name'] ?? '') ?>">
                </div>
                <div class="col-md-1">
                    <label class="form-label" for="inp_suffix">Suffix</label>
                    <input type="text" id="inp_suffix" name="suffix" class="form-control"
                           value="<?= htmlspecialchars($d['suffix'] ?? '') ?>">
                </div>

                <!-- DOB + Sex -->
                <div class="col-md-3">
                    <label class="form-label" for="inp_dob">Date of Birth <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span></label>
                    <input type="date" id="inp_dob" name="date_of_birth" class="form-control" required
                           max="<?= date('Y-m-d') ?>"
                           value="<?= htmlspecialchars($d['date_of_birth'] ?? '') ?>">
                    <div class="form-text">0–59 months old</div>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="inp_sex">Sex <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span></label>
                    <select id="inp_sex" name="sex" class="form-select" required>
                        <option value="">Select…</option>
                        <option value="Male"   <?= ($d['sex'] ?? '') === 'Male'   ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= ($d['sex'] ?? '') === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>

                <!-- IP Status -->
                <div class="col-md-3">
                    <label class="form-label" for="ipSelect">Belongs to IP Group?</label>
                    <select name="is_indigenous_people" id="ipSelect" class="form-select">
                        <option value="0" <?= empty($d['is_indigenous_people']) ? 'selected' : '' ?>>No</option>
                        <option value="1" <?= !empty($d['is_indigenous_people']) ? 'selected' : '' ?>>Yes</option>
                    </select>
                </div>
                <div class="col-md-4" id="ipGroupWrapper" <?= empty($d['is_indigenous_people']) ? 'style="display:none"' : '' ?>>
                    <label class="form-label" for="inp_ip_group">IP Group Name</label>
                    <input type="text" id="inp_ip_group" name="ip_group" class="form-control"
                           value="<?= htmlspecialchars($d['ip_group'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- ── LOCATION ── -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-success text-white fw-semibold">
            <i class="bi bi-geo-alt me-2"></i>Location
        </div>
        <div class="card-body">
            <div class="row g-3">
                <!-- Region -->
                <div class="col-md-3">
                    <label class="form-label" for="inp_region">Region</label>
                    <?php if (!empty($loc['region'])): ?>
                    <input type="text" id="inp_region" name="region" class="form-control bg-light"
                           value="<?= htmlspecialchars($loc['region']) ?>" readonly aria-readonly="true">
                    <?php else: ?>
                    <input type="text" id="inp_region" name="region" class="form-control"
                           value="<?= htmlspecialchars($d['region'] ?? '') ?>">
                    <?php endif; ?>
                </div>
                <!-- Province -->
                <div class="col-md-3">
                    <label class="form-label" for="inp_province">Province</label>
                    <?php if (!empty($loc['province'])): ?>
                    <input type="text" id="inp_province" name="province" class="form-control bg-light"
                           value="<?= htmlspecialchars($loc['province']) ?>" readonly aria-readonly="true">
                    <?php else: ?>
                    <input type="text" id="inp_province" name="province" class="form-control"
                           value="<?= htmlspecialchars($d['province'] ?? '') ?>">
                    <?php endif; ?>
                </div>
                <!-- City/Municipality -->
                <div class="col-md-3">
                    <label class="form-label" for="inp_city">City/Municipality</label>
                    <?php if (!empty($loc['city_municipality'])): ?>
                    <input type="text" id="inp_city" name="city_municipality" class="form-control bg-light"
                           value="<?= htmlspecialchars($loc['city_municipality']) ?>" readonly aria-readonly="true">
                    <?php else: ?>
                    <input type="text" id="inp_city" name="city_municipality" class="form-control"
                           value="<?= htmlspecialchars($d['city_municipality'] ?? '') ?>">
                    <?php endif; ?>
                </div>
                <!-- Barangay -->
                <div class="col-md-3">
                    <label class="form-label" for="inp_barangay">Barangay <span class="text-danger" aria-hidden="true">*</span><span class="visually-hidden">(required)</span></label>
                    <?php if ($locked): ?>
                    <input type="text" id="inp_barangay" class="form-control bg-light" value="<?= htmlspecialchars($userBrgy) ?>" readonly aria-readonly="true">
                    <input type="hidden" name="barangay" value="<?= htmlspecialchars($userBrgy) ?>">
                    <?php else: ?>
                    <select id="inp_barangay" name="barangay" class="form-select" required>
                        <option value="">— Select Barangay —</option>
                        <?php foreach ($barangays as $b): ?>
                        <option value="<?= htmlspecialchars($b['barangay']) ?>"
                            <?= ($d['barangay'] ?? '') === $b['barangay'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($b['barangay']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php endif; ?>
                </div>
                <!-- Purok -->
                <div class="col-md-4">
                    <label class="form-label" for="inp_purok">Purok / Zone / Block</label>
                    <input type="text" id="inp_purok" name="purok_zone" class="form-control"
                           placeholder="e.g. Purok 3, Block 5"
                           value="<?= htmlspecialchars($d['purok_zone'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- ── PARENT / GUARDIAN ── -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-info text-white fw-semibold">
            <i class="bi bi-people me-2"></i>Parent / Guardian
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Mother's Name <span class="text-danger">*</span></label>
                    <input type="text" name="mother_name" class="form-control" required
                           placeholder="Surname, First Name"
                           value="<?= htmlspecialchars($d['mother_name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Father's Name</label>
                    <input type="text" name="father_name" class="form-control"
                           placeholder="Surname, First Name"
                           value="<?= htmlspecialchars($d['father_name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control"
                           value="<?= htmlspecialchars($d['contact_number'] ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Guardian Name <small class="text-muted">(if different from parents)</small></label>
                    <input type="text" name="guardian_name" class="form-control"
                           placeholder="Surname, First Name"
                           value="<?= htmlspecialchars($d['guardian_name'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Guardian Relationship</label>
                    <select name="guardian_relationship" class="form-select">
                        <option value="">— Select —</option>
                        <?php foreach (['Mother','Father','Grandmother','Grandfather','Aunt','Uncle','Sibling','Other Relative','Guardian'] as $rel): ?>
                        <option value="<?= $rel ?>" <?= ($d['guardian_relationship'] ?? '') === $rel ? 'selected' : '' ?>><?= $rel ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- ── OPTIONAL: SOCIOECONOMIC (collapsed) ── -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-warning text-dark fw-semibold collapse-header d-flex justify-content-between align-items-center"
             data-bs-toggle="collapse" data-bs-target="#collapseSocio" aria-expanded="false" style="cursor:pointer">
            <span><i class="bi bi-cash-coin me-2"></i>Socioeconomic Status <small class="fw-normal">(optional)</small></span>
            <i class="bi bi-chevron-down small chevron"></i>
        </div>
        <div class="collapse" id="collapseSocio">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Income Classification</label>
                        <select name="income_classification" class="form-select">
                            <option value="">Select…</option>
                            <?php foreach (['Poor','Near Poor','Non-Poor'] as $ic): ?>
                            <option value="<?= $ic ?>" <?= ($d['income_classification'] ?? '') === $ic ? 'selected' : '' ?>><?= $ic ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Monthly Household Income (PHP)</label>
                        <input type="number" step="0.01" name="household_monthly_income" class="form-control"
                               value="<?= htmlspecialchars($d['household_monthly_income'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Income Source</label>
                        <input type="text" name="income_source" class="form-control"
                               value="<?= htmlspecialchars($d['income_source'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">PhilHealth Status</label>
                        <select name="philhealth_status" class="form-select">
                            <option value="">Select…</option>
                            <?php foreach (['Member','Indigent','Non-member'] as $ps): ?>
                            <option value="<?= $ps ?>" <?= ($d['philhealth_status'] ?? '') === $ps ? 'selected' : '' ?>><?= $ps ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">NHTS-PR Status</label>
                        <select name="nhts_pr_status" class="form-select">
                            <option value="">Select…</option>
                            <option value="Poor"     <?= ($d['nhts_pr_status'] ?? '') === 'Poor'     ? 'selected' : '' ?>>Poor</option>
                            <option value="Not Poor" <?= ($d['nhts_pr_status'] ?? '') === 'Not Poor' ? 'selected' : '' ?>>Not Poor</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-3 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_4ps_member" id="is4ps"
                                   <?= !empty($d['is_4ps_member']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is4ps">4Ps Member</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_pwd_household" id="isPwd"
                                   <?= !empty($d['is_pwd_household']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="isPwd">PWD in Household</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Household No.</label>
                        <input type="text" name="household_no" class="form-control"
                               value="<?= htmlspecialchars($d['household_no'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">InCode (PSA)</label>
                        <input type="text" name="incode" class="form-control"
                               value="<?= htmlspecialchars($d['incode'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Place of Birth</label>
                        <input type="text" name="place_of_birth" class="form-control"
                               value="<?= htmlspecialchars($d['place_of_birth'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check-circle me-1"></i>Save Beneficiary
        </button>
        <a href="<?= APP_URL ?>/beneficiaries" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

<script>
// Duplicate check — blocks submission if exact match found
(function() {
    let dupTimer;
    const alert    = document.getElementById('duplicateAlert');
    const msgEl    = document.getElementById('duplicateMsg');
    const listEl   = document.getElementById('duplicateList');
    const submitBtn = document.querySelector('button[type=submit]');

    function setBlocked(blocked) {
        alert.classList.toggle('d-none', !blocked);
        if (submitBtn) submitBtn.disabled = blocked;
    }

    function checkDuplicate() {
        const ln  = document.querySelector('[name=last_name]').value.trim();
        const fn  = document.querySelector('[name=first_name]').value.trim();
        const dob = document.querySelector('[name=date_of_birth]').value.trim();
        if (!ln || !fn || !dob) { setBlocked(false); return; }
        clearTimeout(dupTimer);
        dupTimer = setTimeout(() => {
            fetch(`<?= APP_URL ?>/beneficiaries/check-duplicate?last_name=${encodeURIComponent(ln)}&first_name=${encodeURIComponent(fn)}&date_of_birth=${encodeURIComponent(dob)}`)
                .then(r => r.json())
                .then(data => {
                    if (data.duplicate && data.matches && data.matches.length) {
                        const rows = data.matches.map(m =>
                            `<div class="d-flex align-items-center gap-2 mt-1">
                                <i class="bi bi-person-fill text-danger"></i>
                                <span><strong>${m.name}</strong> &mdash; ${m.barangay}
                                <span class="badge bg-secondary ms-1">${m.status}</span></span>
                                <a href="<?= APP_URL ?>/beneficiaries/${m.id}" target="_blank"
                                   class="btn btn-sm btn-outline-danger py-0 ms-2">View</a>
                            </div>`
                        ).join('');
                        msgEl.textContent = 'This child is already registered:';
                        listEl.innerHTML = rows;
                        setBlocked(true);
                    } else {
                        setBlocked(false);
                    }
                });
        }, 500);
    }

    ['last_name','first_name','date_of_birth'].forEach(n => {
        const el = document.querySelector(`[name=${n}]`);
        if (el) { el.addEventListener('input', checkDuplicate); el.addEventListener('change', checkDuplicate); }
    });

    // Strip special characters from name fields (allow letters, spaces, hyphen, apostrophe, period, Ñ/ñ)
    const nameFields = ['last_name','first_name','middle_name','mother_name','father_name','guardian_name'];
    nameFields.forEach(n => {
        const el = document.querySelector(`[name=${n}]`);
        if (!el) return;
        el.addEventListener('input', () => {
            const pos = el.selectionStart;
            const cleaned = el.value.replace(/[^A-Za-zÑñ\s'\-\.]/g, '');
            if (cleaned !== el.value) { el.value = cleaned; el.setSelectionRange(pos - 1, pos - 1); }
        });
    });
})();

// IP group toggle
document.getElementById('ipSelect').addEventListener('change', function() {
    document.getElementById('ipGroupWrapper').style.display = this.value === '1' ? '' : 'none';
});

// Collapse chevron rotation
document.querySelectorAll('.collapse-header').forEach(header => {
    const target = document.querySelector(header.dataset.bsTarget);
    const chevron = header.querySelector('.chevron');
    if (!target || !chevron) return;
    target.addEventListener('show.bs.collapse',  () => chevron.style.transform = 'rotate(180deg)');
    target.addEventListener('hide.bs.collapse',  () => chevron.style.transform = '');
});
</script>
