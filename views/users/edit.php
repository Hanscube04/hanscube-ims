<?php $page_title = 'Edit User'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-user-edit me-2 text-primary"></i>Edit User
    </h5>
    <a href="<?= APP_URL ?>/users" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>/users/<?= $user['id'] ?>/edit"
              id="editUserForm">
            <div class="row g-3">

                <!-- Account Info -->
                <div class="col-12">
                    <div class="text-muted small fw-semibold text-uppercase">
                        <i class="fas fa-user-circle me-1"></i> Account Info
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control"
                           value="<?= htmlspecialchars($old['username'] ?? $user['username']) ?>"
                           required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="full_name" class="form-control"
                           value="<?= htmlspecialchars($old['full_name'] ?? $user['full_name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($old['email'] ?? $user['email']) ?>"
                           required>
                </div>

                <!-- Role - Admin option kwa super admin tu -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
                    <?php if ($isSuperAdmin ?? false): ?>
                        <select name="role" class="form-select">
                            <option value="user"
                                <?= ($old['role'] ?? $user['role']) === 'user' ? 'selected' : '' ?>>
                                Customer
                            </option>
                            <option value="admin"
                                <?= ($old['role'] ?? $user['role']) === 'admin' ? 'selected' : '' ?>>
                                Admin
                            </option>
                        </select>
                    <?php else: ?>
                        <!-- Regular admin - anaona role ya user tu, hawezi kubadilisha -->
                        <input type="hidden" name="role"
                               value="<?= htmlspecialchars($user['role']) ?>">
                        <input type="text" class="form-control"
                               value="<?= $user['role'] === 'admin' ? 'Admin' : 'Customer' ?>"
                               disabled>
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>
                            Only super admin can change user roles.
                        </small>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        New Password
                        <span class="text-muted small">(acha wazi kama hubadilishi)</span>
                    </label>
                    <input type="password" name="password" class="form-control" minlength="6">
                </div>

                <!-- Phone na East Africa country code -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone</label>
                    <div class="input-group">
                        <select id="countryCode" class="form-select" style="max-width:130px"
                                onchange="updatePhone()">
                            <option value="+255" data-digits="9">🇹🇿 +255 (TZ)</option>
                            <option value="+254" data-digits="9">🇰🇪 +254 (KE)</option>
                            <option value="+256" data-digits="9">🇺🇬 +256 (UG)</option>
                            <option value="+250" data-digits="9">🇷🇼 +250 (RW)</option>
                            <option value="+257" data-digits="8">🇧🇮 +257 (BI)</option>
                            <option value="+211" data-digits="9">🇸🇸 +211 (SS)</option>
                            <option value="+251" data-digits="9">🇪🇹 +251 (ET)</option>
                            <option value="+243" data-digits="9">🇨🇩 +243 (CD)</option>
                        </select>
                        <input type="text" id="phoneLocal" class="form-control"
                               placeholder="712345678" maxlength="9"
                               oninput="this.value=this.value.replace(/[^0-9]/g,''); updatePhone()">
                    </div>
                    <input type="hidden" name="phone" id="phoneFull"
                           value="<?= htmlspecialchars($old['phone'] ?? $user['phone'] ?? '') ?>">
                    <small class="text-muted" id="phoneHint">
                        Tanzania: tarakimu 9 (bila zero), mfano: 712345678
                    </small>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($old['address'] ?? $user['address'] ?? '') ?></textarea>
                </div>

                <div class="col-12 d-flex gap-2 mt-2">
                    <button type="submit" class="btn btn-primary"
                            onclick="return validateForm()">
                        <i class="fas fa-save me-1"></i> Update User
                    </button>
                    <a href="<?= APP_URL ?>/users" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
const COUNTRY_CONFIG = {
    '+255': { digits: 9, hint: 'Tanzania: tarakimu 9 (bila zero), mfano: 712345678' },
    '+254': { digits: 9, hint: 'Kenya: tarakimu 9 (bila zero), mfano: 712345678' },
    '+256': { digits: 9, hint: 'Uganda: tarakimu 9 (bila zero), mfano: 712345678' },
    '+250': { digits: 9, hint: 'Rwanda: tarakimu 9, mfano: 788123456' },
    '+257': { digits: 8, hint: 'Burundi: tarakimu 8, mfano: 79123456' },
    '+211': { digits: 9, hint: 'South Sudan: tarakimu 9, mfano: 912345678' },
    '+251': { digits: 9, hint: 'Ethiopia: tarakimu 9, mfano: 912345678' },
    '+243': { digits: 9, hint: 'DR Congo: tarakimu 9, mfano: 812345678' },
};

function updatePhone() {
    const sel    = document.getElementById('countryCode');
    const code   = sel.value;
    const config = COUNTRY_CONFIG[code] || { digits: 9, hint: '' };
    const input  = document.getElementById('phoneLocal');

    input.maxLength   = config.digits;
    input.placeholder = '7' + '1'.repeat(config.digits - 1);
    document.getElementById('phoneHint').textContent = config.hint;

    const local = input.value.replace(/^0+/, '').replace(/[^0-9]/g, '');
    document.getElementById('phoneFull').value = local ? code + local : '';
}

function validateForm() {
    const local = document.getElementById('phoneLocal').value.trim();
    if (local !== '') {
        const code   = document.getElementById('countryCode').value;
        const config = COUNTRY_CONFIG[code] || { digits: 9 };
        const clean  = local.replace(/^0+/, '');
        if (clean.length !== config.digits) {
            alert(`Namba ya simu lazima iwe na tarakimu ${config.digits} (bila zero mwanzoni)`);
            document.getElementById('phoneLocal').focus();
            return false;
        }
    }
    return true;
}

updatePhone();
</script>