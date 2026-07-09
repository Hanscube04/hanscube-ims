<?php $page_title = 'New Booking / Pre-Order'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-calendar-plus me-2 text-warning"></i>New Booking / Pre-Order
    </h5>
    <a href="<?= APP_URL ?>/bookings" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back
    </a>
</div>

<!-- 72hr info banner -->
<div class="alert alert-warning d-flex align-items-center mb-4">
    <i class="fas fa-clock fa-lg me-3"></i>
    <div>
        <strong>Muhimu:</strong> Booking inadumu kwa <strong>masaa 72 tu</strong>.
        Ukishindwa kukamilisha malipo ndani ya masaa 72, bidhaa itarudishwa kwenye stock ya duka.
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= APP_URL ?>/bookings/new">

                    <!-- Product selection -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bidhaa <span class="text-danger">*</span></label>
                        <select name="product_id" class="form-select" id="productSelect"
                                onchange="updateProductInfo()" required>
                            <option value="">-- Chagua Bidhaa --</option>
                            <?php foreach($products as $p): ?>
                                <option value="<?= $p['id'] ?>"
                                        data-price="<?= $p['selling_price'] ?>"
                                        data-stock="<?= $p['quantity'] ?>"
                                        <?= (isset($preProduct) && $preProduct && $preProduct['id']==$p['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['name']) ?> — TZS <?= number_format($p['selling_price'],0) ?>
                                    (Stock: <?= $p['quantity'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Product info mini card -->
                    <div id="productInfo" class="alert alert-info py-2 d-none mb-3">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted d-block">Bei ya Bidhaa</small>
                                <strong id="infoPrice">—</strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Stock Iliyobaki</small>
                                <strong id="infoStock">—</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Idadi <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="qtyInput" class="form-control"
                               min="1" value="1" onchange="calcTotal()" required>
                    </div>

                    <!-- Customer name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jina Lako <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control"
                               placeholder="Weka jina lako kamili" required>
                        <small class="text-muted">
                            <i class="fas fa-lock text-warning me-1"></i>Imehifadhiwa kwa usalama (AES-256)
                        </small>
                    </div>

                    <!-- Phone with East Africa codes -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Namba ya Simu</label>
                        <div class="input-group">
                            <select id="bkCountryCode" class="form-select" style="max-width:140px"
                                    onchange="updateBkPhoneLimit()">
                                <option value="+255" data-digits="9">🇹🇿 +255 (TZ)</option>
                                <option value="+254" data-digits="9">🇰🇪 +254 (KE)</option>
                                <option value="+256" data-digits="9">🇺🇬 +256 (UG)</option>
                                <option value="+250" data-digits="9">🇷🇼 +250 (RW)</option>
                                <option value="+257" data-digits="8">🇧🇮 +257 (BI)</option>
                                <option value="+211" data-digits="9">🇸🇸 +211 (SS)</option>
                                <option value="+251" data-digits="9">🇪🇹 +251 (ET)</option>
                            </select>
                            <input type="text" id="bkPhoneLocal" class="form-control"
                                   placeholder="712345678" maxlength="9"
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'');updateBkPhoneHidden()">
                        </div>
                        <input type="hidden" name="customer_phone" id="bk_phone_full">
                        <small class="text-muted" id="bkPhoneHint">
                            Tanzania: tarakimu 9 (bila zero mwanzoni)
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Maelezo (optional)</label>
                        <textarea name="notes" class="form-control" rows="2"
                                  placeholder="Ongeza maelezo yoyote kuhusu booking yako..."></textarea>
                    </div>

                    <!-- Total -->
                    <div class="card bg-warning mb-3">
                        <div class="card-body text-center py-2">
                            <div class="small fw-semibold">JUMLA YA BOOKING</div>
                            <div class="fs-4 fw-bold" id="bookingTotal">TZS 0</div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-bold">
                        <i class="fas fa-calendar-check me-2"></i>Confirm Booking (72hrs)
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Info panel -->
    <div class="col-md-5">
        <div class="card border-warning">
            <div class="card-body">
                <h6 class="fw-bold text-warning mb-3">
                    <i class="fas fa-info-circle me-2"></i>Jinsi Booking Inavyofanya Kazi
                </h6>
                <ol class="small text-muted ps-3">
                    <li class="mb-2">Chagua bidhaa unayotaka na idadi.</li>
                    <li class="mb-2">Weka jina lako na namba ya simu.</li>
                    <li class="mb-2">Bonyeza <strong>Confirm Booking</strong>.</li>
                    <li class="mb-2">Bidhaa itakuwa imehifadhiwa kwa ajili yako kwa <strong>masaa 72</strong>.</li>
                    <li class="mb-2">Kamilisha malipo yako kabla ya muda kuisha.</li>
                    <li class="text-danger">Ukishindwa kulipa ndani ya masaa 72, booking itafutwa na bidhaa itarudishwa kwenye duka.</li>
                </ol>
                <hr>
                <div class="text-center">
                    <i class="fas fa-clock text-warning fa-2x"></i>
                    <div class="fw-bold mt-1">72 Hours</div>
                    <div class="small text-muted">Muda wa kubaki wa booking yako</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const COUNTRY_DIGITS = {
    '+255':9, '+254':9, '+256':9, '+250':9, '+257':8, '+211':9, '+251':9
};
const COUNTRY_HINTS = {
    '+255':'Tanzania: tarakimu 9 (bila zero mwanzoni), mfano: 712345678',
    '+254':'Kenya: tarakimu 9, mfano: 712345678',
    '+256':'Uganda: tarakimu 9, mfano: 712345678',
    '+250':'Rwanda: tarakimu 9, mfano: 788123456',
    '+257':'Burundi: tarakimu 8, mfano: 79123456',
    '+211':'South Sudan: tarakimu 9, mfano: 912345678',
    '+251':'Ethiopia: tarakimu 9, mfano: 912345678',
};

function updateBkPhoneLimit() {
    const code  = document.getElementById('bkCountryCode').value;
    const d     = COUNTRY_DIGITS[code] || 9;
    const input = document.getElementById('bkPhoneLocal');
    input.maxLength = d;
    document.getElementById('bkPhoneHint').textContent = COUNTRY_HINTS[code] || '';
    updateBkPhoneHidden();
}
function updateBkPhoneHidden() {
    const code  = document.getElementById('bkCountryCode').value;
    const local = document.getElementById('bkPhoneLocal').value.replace(/^0+/,'');
    document.getElementById('bk_phone_full').value = local ? code + local : '';
}

function updateProductInfo() {
    const sel   = document.getElementById('productSelect');
    const opt   = sel.options[sel.selectedIndex];
    const price = parseFloat(opt.dataset.price || 0);
    const stock = parseInt(opt.dataset.stock   || 0);

    if (sel.value) {
        document.getElementById('productInfo').classList.remove('d-none');
        document.getElementById('infoPrice').textContent = 'TZS ' + price.toLocaleString('en-US',{maximumFractionDigits:0});
        document.getElementById('infoStock').textContent = stock + ' units';
        document.getElementById('qtyInput').max = stock;
    } else {
        document.getElementById('productInfo').classList.add('d-none');
    }
    calcTotal();
}

function calcTotal() {
    const sel   = document.getElementById('productSelect');
    const opt   = sel.options[sel.selectedIndex];
    const price = parseFloat(opt?.dataset?.price || 0);
    const qty   = parseInt(document.getElementById('qtyInput').value || 1);
    const total = price * qty;
    document.getElementById('bookingTotal').textContent =
        'TZS ' + total.toLocaleString('en-US', {maximumFractionDigits:0});
}

// Init if product pre-selected
window.onload = function() {
    updateProductInfo();
    updateBkPhoneLimit();
};
</script>
