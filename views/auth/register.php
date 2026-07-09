<?php $page_title = 'Register'; ?>
<h5 class="fw-bold mb-4 text-center">
    <i class="fas fa-user-plus me-2 text-success"></i>Create Account
</h5>

<?php if (isset($error)): ?>
    <div class="alert alert-danger py-2">
        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= APP_URL ?>/auth/register" id="registerForm">
    <div class="row g-3">

        <!-- Account Info -->
        <div class="col-12">
            <div class="text-muted small fw-semibold text-uppercase mb-1">
                <i class="fas fa-user-circle me-1"></i> Account Info
            </div>
        </div>
        <div class="col-6">
            <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
            <input type="text" name="username" class="form-control"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        </div>
        <div class="col-6">
            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control"
                   minlength="6" placeholder="Minimum 6 characters" required>
        </div>

        <!-- Personal Info -->
        <div class="col-12 mt-2">
            <div class="text-muted small fw-semibold text-uppercase mb-1">
                <i class="fas fa-id-card me-1"></i> Personal Info
            </div>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="full_name" class="form-control"
                   value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
        </div>

        <!-- Phone na East Africa country code -->
        <div class="col-12">
            <label class="form-label fw-semibold">Phone</label>
            <div class="input-group">
                <select id="regCountryCode" class="form-select" style="max-width:150px"
                        onchange="updateRegPhone()">
                    <option value="+255" data-digits="9">🇹🇿 +255 (TZ)</option>
                    <option value="+254" data-digits="9">🇰🇪 +254 (KE)</option>
                    <option value="+256" data-digits="9">🇺🇬 +256 (UG)</option>
                    <option value="+250" data-digits="9">🇷🇼 +250 (RW)</option>
                    <option value="+257" data-digits="8">🇧🇮 +257 (BI)</option>
                    <option value="+211" data-digits="9">🇸🇸 +211 (SS)</option>
                    <option value="+251" data-digits="9">🇪🇹 +251 (ET)</option>
                    <option value="+243" data-digits="9">🇨🇩 +243 (CD)</option>
                    <option value="+255" data-digits="9">🇹🇿 +255 (ZNZ)</option>
                </select>
                <input type="text" id="regPhoneLocal" class="form-control"
                       placeholder="712345678" maxlength="9"
                       oninput="this.value=this.value.replace(/[^0-9]/g,''); updateRegPhone()">
            </div>
            <input type="hidden" name="phone" id="regPhoneFull"
                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            <small class="text-muted" id="regPhoneHint">
                Tanzania: digits 9 (bila zero mwanzoni), mfano: 712345678
            </small>
        </div>

        <div class="col-12">
            <label class="form-label fw-semibold">Address</label>
            <input type="text" name="address" class="form-control"
                   value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
        </div>

        <!-- Security Question -->
        <div class="col-12 mt-2">
            <div class="text-muted small fw-semibold text-uppercase mb-1">
                <i class="fas fa-shield-alt me-1"></i> Account Recovery
            </div>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">
                Security Question <span class="text-danger">*</span>
            </label>
            <select name="security_question" class="form-select" required>
                <option value="">-- Choose a question --</option>
                <option value="What is the name of your first pet?"
                    <?= ($_POST['security_question'] ?? '') === 'What is the name of your first pet?' ? 'selected' : '' ?>>
                    What is the name of your first pet?
                </option>
                <option value="What is your mother's maiden name?"
                    <?= ($_POST['security_question'] ?? '') === "What is your mother's maiden name?" ? 'selected' : '' ?>>
                    What is your mother's maiden name?
                </option>
                <option value="What city were you born in?"
                    <?= ($_POST['security_question'] ?? '') === 'What city were you born in?' ? 'selected' : '' ?>>
                    What city were you born in?
                </option>
                <option value="What was the name of your primary school?"
                    <?= ($_POST['security_question'] ?? '') === 'What was the name of your primary school?' ? 'selected' : '' ?>>
                    What was the name of your primary school?
                </option>
                <option value="What is your favorite childhood friend's name?"
                    <?= ($_POST['security_question'] ?? '') === "What is your favorite childhood friend's name?" ? 'selected' : '' ?>>
                    What is your favorite childhood friend's name?
                </option>
                <option value="What street did you grow up on?"
                    <?= ($_POST['security_question'] ?? '') === 'What street did you grow up on?' ? 'selected' : '' ?>>
                    What street did you grow up on?
                </option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">
                Security Answer <span class="text-danger">*</span>
            </label>
            <input type="text" name="security_answer" class="form-control"
                   placeholder="Your answer (not case-sensitive)"
                   value="<?= htmlspecialchars($_POST['security_answer'] ?? '') ?>" required>
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Remember this answer — it will be used to recover your account if you forget your password.
            </small>
        </div>

    </div>

    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold mt-4"
            onclick="return validateRegForm()">
        <i class="fas fa-user-plus me-2"></i>Create Account
    </button>
</form>

<hr class="my-3">
<p class="text-center text-muted mb-0">
    Already have an account? <a href="<?= APP_URL ?>/auth/login">Login</a>
</p>

<script>
const REG_COUNTRY_CONFIG = {
    '+255': { digits: 9, hint: 'Tanzania: tarakimu 9 (bila zero), mfano: 712345678' },
    '+254': { digits: 9, hint: 'Kenya: tarakimu 9 (bila zero), mfano: 712345678' },
    '+256': { digits: 9, hint: 'Uganda: tarakimu 9 (bila zero), mfano: 712345678' },
    '+250': { digits: 9, hint: 'Rwanda: tarakimu 9, mfano: 788123456' },
    '+257': { digits: 8, hint: 'Burundi: tarakimu 8, mfano: 79123456' },
    '+211': { digits: 9, hint: 'South Sudan: tarakimu 9, mfano: 912345678' },
    '+251': { digits: 9, hint: 'Ethiopia: tarakimu 9, mfano: 912345678' },
    '+243': { digits: 9, hint: 'DR Congo: tarakimu 9, mfano: 812345678' },
};

function updateRegPhone() {
    const sel    = document.getElementById('regCountryCode');
    const code   = sel.value;
    const config = REG_COUNTRY_CONFIG[code] || { digits: 9, hint: '' };
    const input  = document.getElementById('regPhoneLocal');

    // Weka limit ya digits
    input.maxLength  = config.digits;
    input.placeholder = '7' + '1'.repeat(config.digits - 1);

    // Onyesha hint
    document.getElementById('regPhoneHint').textContent = config.hint;

    // Weka full number kwenye hidden field
    const local = input.value.replace(/^0+/, '').replace(/[^0-9]/g, '');
    document.getElementById('regPhoneFull').value = local ? code + local : '';
}

function validateRegForm() {
    const local  = document.getElementById('regPhoneLocal').value.trim();

    // Phone ni optional - validate tu kama imewekwa
    if (local !== '') {
        const code   = document.getElementById('regCountryCode').value;
        const config = REG_COUNTRY_CONFIG[code] || { digits: 9 };
        const clean  = local.replace(/^0+/, '');

        if (clean.length !== config.digits) {
            alert(`Namba ya simu lazima iwe na tarakimu ${config.digits} (bila zero mwanzoni)`);
            document.getElementById('regPhoneLocal').focus();
            return false;
        }
    }

    return true;
}

// Initialize hint on page load
updateRegPhone();
</script>