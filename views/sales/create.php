<?php $page_title = 'New Sale'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-cash-register me-2 text-success"></i>Record New Sale
    </h5>
    <a href="<?= APP_URL ?>/sales" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Back
    </a>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="<?= APP_URL ?>/sales/new" id="saleForm">
<div class="row g-4">

    <!--  Customer Info -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-user me-2 text-primary"></i>Customer Info
                </h6>

                <!-- Customer Name — no placeholder, just label -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" class="form-control"
                           placeholder="Enter customer full name" required>
                    <small class="text-muted">
                        <i class="fas fa-lock text-warning me-1"></i>Stored encrypted (AES-256)
                    </small>
                </div>

                <!-- Phone with East Africa country code -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Customer Phone</label>
                    <div class="input-group">
                        <select id="countryCode" class="form-select" style="max-width:140px"
                                onchange="updatePhoneLimit()">
                            <option value="+255" data-digits="9" data-country="Tanzania">🇹🇿 +255 (TZ)</option>
                            <option value="+254" data-digits="9" data-country="Kenya">🇰🇪 +254 (KE)</option>
                            <option value="+256" data-digits="9" data-country="Uganda">🇺🇬 +256 (UG)</option>
                            <option value="+250" data-digits="9" data-country="Rwanda">🇷🇼 +250 (RW)</option>
                            <option value="+257" data-digits="8" data-country="Burundi">🇧🇮 +257 (BI)</option>
                            <option value="+211" data-digits="9" data-country="South Sudan">🇸🇸 +211 (SS)</option>
                            <option value="+251" data-digits="9" data-country="Ethiopia">🇪🇹 +251 (ET)</option>
                        </select>
                        <input type="text" id="phoneLocal" class="form-control"
                               placeholder="712345678" maxlength="9"
                               oninput="this.value=this.value.replace(/[^0-9]/g,'');updatePhoneHidden()">
                    </div>
                    <!-- Hidden field that stores the full number with code -->
                    <input type="hidden" name="customer_phone" id="customer_phone_full">
                    <small class="text-muted" id="phoneLimitHint">
                        Tanzania: 9 digits (bila zero mwanzoni), mfano: 712345678
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Payment Method</label>
                    <select name="payment_method" class="form-select">
                        <option value="cash">💵 Cash</option>
                        <option value="mobile_money">📱 Mobile Money (M-Pesa / Airtel)</option>
                        <option value="bank_transfer">🏦 Bank Transfer</option>
                        <option value="card">💳 Card</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Notes</label>
                    <textarea name="notes" class="form-control" rows="2"
                              placeholder="Optional notes..."></textarea>
                </div>

                <!-- Total display -->
                <div class="card bg-success text-white mt-3">
                    <div class="card-body text-center py-2">
                        <div class="small">TOTAL AMOUNT</div>
                        <div class="fs-3 fw-bold" id="grandTotal">TZS 0</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 mt-3 py-2 fw-bold"
                        onclick="return validateForm()">
                    <i class="fas fa-check-circle me-2"></i>Complete Sale
                </button>
            </div>
        </div>
    </div>

    <!--  Sale Items  -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-shopping-cart me-2 text-success"></i>Sale Items
                    </h6>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addRow()">
                        <i class="fas fa-plus me-1"></i>Add Item
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="min-width:200px">Product</th>
                                <th style="min-width:80px">Qty</th>
                                <th style="min-width:130px">Unit Price (TZS)</th>
                                <th style="min-width:120px">Subtotal</th>
                                <th style="width:40px"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary"
                        onclick="addRow()">
                    <i class="fas fa-plus me-1"></i>Add Another Item
                </button>
            </div>
        </div>
    </div>

</div><!-- /row -->
</form>

<script>
// Product data from PHP
const PRODUCTS = <?= json_encode(array_map(fn($p) => [
    'id'    => $p['id'],
    'name'  => $p['name'],
    'sku'   => $p['sku'],
    'price' => $p['selling_price'],
    'stock' => $p['quantity'],
], $products)) ?>;

//  Country code config (East Africa)
const COUNTRY_DIGITS = {
    '+255': { digits: 9, hint: 'Tanzania: 9 digits (bila zero), mfano: 712345678' },
    '+254': { digits: 9, hint: 'Kenya: 9 digits (bila zero), mfano: 712345678' },
    '+256': { digits: 9, hint: 'Uganda: 9 digits (bila zero), mfano: 712345678' },
    '+250': { digits: 9, hint: 'Rwanda: 9 digits, mfano: 788123456' },
    '+257': { digits: 8, hint: 'Burundi: 8 digits, mfano: 79123456' },
    '+211': { digits: 9, hint: 'South Sudan: 9 digits, mfano: 912345678' },
    '+251': { digits: 9, hint: 'Ethiopia: 9 digits, mfano: 912345678' },
};

function updatePhoneLimit() {
    const sel    = document.getElementById('countryCode');
    const code   = sel.value;
    const config = COUNTRY_DIGITS[code] || { digits: 9, hint: '' };
    const input  = document.getElementById('phoneLocal');
    input.maxLength = config.digits;
    input.placeholder = '7' + '1'.repeat(config.digits - 1);
    document.getElementById('phoneLimitHint').textContent = config.hint;
    updatePhoneHidden();
}

function updatePhoneHidden() {
    const code  = document.getElementById('countryCode').value;
    const local = document.getElementById('phoneLocal').value.trim();
    // Remove leading zero if user types one
    const clean = local.replace(/^0+/, '');
    document.getElementById('customer_phone_full').value = clean ? code + clean : '';
}

// Sale items rows 
let rowCount = 0;

function addRow() {
    rowCount++;
    const options = PRODUCTS.map(p =>
        `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">
            ${p.name} (${p.sku}) — Stock: ${p.stock}
         </option>`
    ).join('');

    const tr = document.createElement('tr');
    tr.id = `row_${rowCount}`;
    tr.innerHTML = `
        <td>
            <select name="product_id[]" class="form-select form-select-sm"
                    onchange="onProductChange(this, ${rowCount})" required>
                <option value="">-- Chagua Bidhaa --</option>
                ${options}
            </select>
        </td>
        <td>
            <input type="number" name="quantity[]" class="form-control form-control-sm"
                   id="qty_${rowCount}" min="1" value="1"
                   onchange="calcRow(${rowCount})" onkeyup="calcRow(${rowCount})" required>
        </td>
        <td>
            <input type="number" name="unit_price[]" class="form-control form-control-sm"
                   id="price_${rowCount}" min="0" step="1" value="0"
                   onchange="calcRow(${rowCount})" onkeyup="calcRow(${rowCount})" required>
        </td>
        <td class="fw-semibold" id="sub_${rowCount}">TZS 0</td>
        <td>
            <button type="button" class="btn btn-sm btn-outline-danger"
                    onclick="removeRow(${rowCount})">
                <i class="fas fa-times"></i>
            </button>
        </td>
    `;
    document.getElementById('itemsBody').appendChild(tr);
}

function onProductChange(sel, rowId) {
    const opt   = sel.options[sel.selectedIndex];
    const price = parseFloat(opt.dataset.price || 0);
    document.getElementById(`price_${rowId}`).value = price;
    calcRow(rowId);
}

function calcRow(rowId) {
    const qty   = parseFloat(document.getElementById(`qty_${rowId}`).value)   || 0;
    const price = parseFloat(document.getElementById(`price_${rowId}`).value) || 0;
    const sub   = qty * price;
    document.getElementById(`sub_${rowId}`).textContent =
        'TZS ' + sub.toLocaleString('en-US', { maximumFractionDigits: 0 });
    updateTotal();
}

function removeRow(rowId) {
    document.getElementById(`row_${rowId}`)?.remove();
    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('[id^="qty_"]').forEach(qEl => {
        const id = qEl.id.replace('qty_', '');
        const pEl = document.getElementById(`price_${id}`);
        if (qEl && pEl) total += (parseFloat(qEl.value)||0) * (parseFloat(pEl.value)||0);
    });
    document.getElementById('grandTotal').textContent =
        'TZS ' + total.toLocaleString('en-US', { maximumFractionDigits: 0 });
}

function validateForm() {
    const name = document.querySelector('input[name="customer_name"]').value.trim();
    if (!name) { alert('Tafadhali weka jina la mteja.'); return false; }

    const phoneLocal = document.getElementById('phoneLocal').value.trim();
    if (phoneLocal) {
        const code   = document.getElementById('countryCode').value;
        const config = COUNTRY_DIGITS[code] || { digits: 9 };
        const clean  = phoneLocal.replace(/^0+/, '');
        if (clean.length !== config.digits) {
            alert(`Namba ya simu lazima iwe na tarakimu ${config.digits} (bila zero mwanzoni)`);
            return false;
        }
    }

    const rows = document.querySelectorAll('#itemsBody tr');
    if (rows.length === 0) { alert('Ongeza bidhaa angalau moja.'); return false; }
    return true;
}

// Start with one item row
addRow();
</script>
