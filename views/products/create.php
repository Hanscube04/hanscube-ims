<?php $page_title = 'Add Product'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="fas fa-plus-circle me-2 text-primary"></i>Add New Product</h5>
    <a href="<?= APP_URL ?>/products" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<div class="card" style="max-width:720px;">
    <div class="card-body">

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= APP_URL ?>/products/create" enctype="multipart/form-data">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Product Name *</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">SKU *</label>
                <input type="text" name="sku" class="form-control"
                       value="<?= htmlspecialchars($_POST['sku'] ?? '') ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Category *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Initial Stock Qty *</label>
                <input type="number" name="quantity" class="form-control" min="0"
                       value="<?= htmlspecialchars($_POST['quantity'] ?? '0') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Buying Price (TZS) *</label>
                <input type="number" name="buying_price" class="form-control" min="0" step="0.01"
                       value="<?= htmlspecialchars($_POST['buying_price'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Selling Price (TZS) *</label>
                <input type="number" name="selling_price" class="form-control" min="0" step="0.01"
                       value="<?= htmlspecialchars($_POST['selling_price'] ?? '') ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Supplier Name
                    <small class="text-muted fw-normal">(stored encrypted)</small>
                </label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock text-warning"></i></span>
                    <input type="text" name="supplier_name" class="form-control"
                           value="<?= htmlspecialchars($_POST['supplier_name'] ?? '') ?>">
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">
                    Specifications
                    <small class="text-muted fw-normal">(mstari mmoja kila kipengele, mfano: RAM: 4GB)</small>
                </label>
                <textarea name="specifications" class="form-control" rows="5"
                          placeholder="Screen: 6.5 inch&#10;RAM: 4GB&#10;Storage: 128GB&#10;Battery: 5000mAh"><?= htmlspecialchars($_POST['specifications'] ?? '') ?></textarea>
            </div>

            <!--  Image Upload  -->
            <div class="col-12">
                <label class="form-label fw-semibold">Product Image</label>
                <div class="row g-3 align-items-start">
                    <div class="col-md-5">
                        <input type="file" name="image" id="imageInput" class="form-control"
                               accept="image/jpeg,image/png,image/webp"
                               onchange="previewImage(this)">
                        <small class="text-muted">JPG, PNG or WEBP — max 2MB</small>
                    </div>
                    <div class="col-md-3">
                        <div id="imagePreviewWrap" class="d-none">
                            <img id="imagePreview" src="" alt="Preview"
                                 class="img-thumbnail" style="width:100px;height:100px;object-fit:cover;">
                            <div class="mt-1">
                                <button type="button" class="btn btn-xs btn-outline-danger btn-sm"
                                        onclick="clearImage()">
                                    <i class="fas fa-times me-1"></i>Remove
                                </button>
                            </div>
                        </div>
                        <div id="noImageWrap">
                            <img src="https://placehold.co/100x100/e2e8f0/94a3b8?text=No+Image"
                                 class="img-thumbnail" style="width:100px;height:100px;object-fit:cover;">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i> Save Product
        </button>
        <a href="<?= APP_URL ?>/products" class="btn btn-outline-secondary ms-2">Cancel</a>
    </form>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreviewWrap').classList.remove('d-none');
            document.getElementById('noImageWrap').classList.add('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function clearImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreviewWrap').classList.add('d-none');
    document.getElementById('noImageWrap').classList.remove('d-none');
}
</script>
