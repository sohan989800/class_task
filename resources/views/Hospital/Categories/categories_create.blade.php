
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .page-content {
            padding: 30px;
        }

        .form-card {
            border: none;
            border-radius: 10px;
        }

        .form-label {
            font-weight: 500;
            color: #343a40;
        }

        .form-control,
        .form-select {
            padding: 10px 12px;
        }

        .image-preview {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

<div class="container-fluid page-content">

    <!-- Page Header -->
    <div class="mb-4">
        <a href="/categories" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Back to Categories
        </a>

        <h3 class="fw-bold mt-3 mb-1">Create Category</h3>
        <p class="text-muted mb-0">
            Add a new category to your store.
        </p>
    </div>


    <!-- Create Category Form -->
    <div class="card form-card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Category Information</h5>
        </div>

        <div class="card-body p-4">

            <form id="createCategoryForm">

                <div class="row">

                    <!-- Category Name -->
                    <div class="col-md-6 mb-3">
                        <label for="categoryName" class="form-label">
                            Category Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            class="form-control"
                            id="categoryName"
                            placeholder="Enter category name"
                            required>
                    </div>


                    <!-- Category Slug -->
                    <div class="col-md-6 mb-3">
                        <label for="categorySlug" class="form-label">
                            Category Slug <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            class="form-control"
                            id="categorySlug"
                            placeholder="category-slug"
                            required>
                    </div>


                    <!-- Category Image -->
                    <div class="col-md-6 mb-3">
                        <label for="categoryImage" class="form-label">
                            Category Image
                        </label>

                        <input type="file"
                            class="form-control"
                            id="categoryImage"
                            accept="image/*">

                        <div class="mt-3">
                            <img src=""
                                id="imagePreview"
                                class="image-preview d-none"
                                alt="Category Preview">
                        </div>
                    </div>


                    <!-- Category Status -->
                    <div class="col-md-6 mb-3">
                        <label for="categoryStatus" class="form-label">
                            Status
                        </label>

                        <select class="form-select" id="categoryStatus">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>


                    <!-- Description -->
                    <div class="col-12 mb-4">
                        <label for="categoryDescription" class="form-label">
                            Description
                        </label>

                        <textarea class="form-control"
                            id="categoryDescription"
                            rows="4"
                            placeholder="Write category description..."></textarea>
                    </div>

                </div>


                <!-- Form Buttons -->
                <div class="d-flex justify-content-end gap-2 border-top pt-3">

                    <a href="categories.html"
                        class="btn btn-light border">
                        Cancel
                    </a>

                    <button type="reset" class="btn btn-outline-secondary">
                        Reset
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Create Category
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>

    // Auto Generate Slug
    const categoryName = document.getElementById('categoryName');
    const categorySlug = document.getElementById('categorySlug');

    categoryName.addEventListener('input', function() {

        categorySlug.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');

    });


    // Image Preview
    const categoryImage = document.getElementById('categoryImage');
    const imagePreview = document.getElementById('imagePreview');

    categoryImage.addEventListener('change', function() {

        const file = this.files[0];

        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.remove('d-none');
        }

    });


    // Form Submit
    document.getElementById('createCategoryForm').addEventListener('submit', function(e) {

        e.preventDefault();

        alert('Category created successfully!');

        this.reset();

        imagePreview.src = '';
        imagePreview.classList.add('d-none');

    });

</script>

</body>
</html>
