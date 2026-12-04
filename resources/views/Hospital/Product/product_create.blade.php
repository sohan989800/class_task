
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .form-card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control, .form-select {
            padding: 10px 12px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            border-bottom: 1px solid #eee;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        #imagePreview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 1px dashed #ccc;
            border-radius: 8px;
            display: none;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Create Product</h4>
            <p class="text-muted mb-0">Add a new product to your store</p>
        </div>

        <a href="/products" class="btn btn-outline-secondary">
            ← Back to Product List
        </a>
    </div>

    <form id="productForm">

        <div class="row g-4">

            <!-- Left Side -->
            <div class="col-lg-8">

                <div class="form-card mb-4">

                    <h5 class="section-title">Basic Information</h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control"
                                placeholder="Enter product name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Product SKU *</label>
                            <input type="text" class="form-control"
                                placeholder="Example: PRD-001" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Category *</label>
                            <select class="form-select" required>
                                <option value="">Select Category</option>
                                <option>Electronics</option>
                                <option>Fashion</option>
                                <option>Shoes</option>
                                <option>Accessories</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand</label>
                            <select class="form-select">
                                <option value="">Select Brand</option>
                                <option>Samsung</option>
                                <option>Apple</option>
                                <option>Nike</option>
                                <option>Adidas</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Short Description</label>
                            <textarea class="form-control" rows="3"
                                placeholder="Enter short description"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Full Description</label>
                            <textarea class="form-control" rows="5"
                                placeholder="Enter full product description"></textarea>
                        </div>

                    </div>
                </div>

                <!-- Pricing -->
                <div class="form-card mb-4">

                    <h5 class="section-title">Pricing Information</h5>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Purchase Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" class="form-control"
                                    placeholder="0.00" min="0" step="0.01" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Selling Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" class="form-control"
                                    placeholder="0.00" min="0" step="0.01" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Discount Price</label>
                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input type="number" class="form-control"
                                    placeholder="0.00" min="0" step="0.01">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Stock -->
                <div class="form-card mb-4">

                    <h5 class="section-title">Stock Information</h5>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control"
                                placeholder="Enter quantity" min="0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unit</label>
                            <select class="form-select">
                                <option>Piece</option>
                                <option>Kg</option>
                                <option>Liter</option>
                                <option>Box</option>
                                <option>Packet</option>
                            </select>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Right Side -->
            <div class="col-lg-4">

                <!-- Product Image -->
                <div class="form-card mb-4">

                    <h5 class="section-title">Product Image</h5>

                    <label class="form-label">Upload Image *</label>

                    <input type="file" class="form-control"
                        id="productImage" accept="image/*" required>

                    <img id="imagePreview" src="" alt="Preview">

                    <small class="text-muted d-block mt-2">
                        Recommended size: 800 × 800 px
                    </small>

                </div>

                <!-- Status -->
                <div class="form-card mb-4">

                    <h5 class="section-title">Product Status</h5>

                    <label class="form-label">Status</label>

                    <select class="form-select mb-3">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox"
                            id="featured">
                        <label class="form-check-label" for="featured">
                            Featured Product
                        </label>
                    </div>

                </div>

                <!-- Submit -->
                <div class="form-card">

                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        Save Product
                    </button>

                    <button type="reset" class="btn btn-outline-secondary w-100">
                        Reset Form
                    </button>

                </div>

            </div>

        </div>
    </form>

</div>

<script>
    // Image Preview
    document.getElementById('productImage').addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file && file.type.startsWith('image/')) {
            const preview = document.getElementById('imagePreview');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });

    // Form Submit
    document.getElementById('productForm').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Product form submitted successfully!');
    });

    // Reset Image Preview
    document.getElementById('productForm').addEventListener('reset', function() {
        const preview = document.getElementById('imagePreview');
        preview.src = '';
        preview.style.display = 'none';
    });
</script>

</body>
</html>