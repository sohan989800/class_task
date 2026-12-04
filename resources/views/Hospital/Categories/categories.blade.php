
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
            padding: 30px;
        }

        .main-card {
            border: none;
            border-radius: 10px;
        }

        .table th {
            background: #f8f9fa;
            white-space: nowrap;
        }

        .category-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 6px;
        }

        .search-box {
            max-width: 280px;
        }
    </style>
</head>

<body>

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Categories</h3>
            <p class="text-muted mb-0">Manage your categories</p>
        </div>

        <button class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#categoryModal">
            <a href="/categories/create" class="text-white text-decoration-none">
                <i class="bi bi-plus-lg me-1"></i> Add New Category
            </a>
        </button>
    </div>

    <!-- Categories Table -->
    <div class="card main-card shadow-sm">

        <div class="card-body">

            <!-- Search -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">All Categories</h5>

                <input type="text" id="searchInput"
                    class="form-control search-box"
                    placeholder="Search categories...">
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Category Name</th>
                            <th>Slug</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="categoryTable">

                        <tr>
                            <td>1</td>
                            <td>
                                <img src="https://placehold.co/100x100"
                                    class="category-img" alt="Category">
                            </td>
                            <td>Electronics</td>
                            <td>electronics</td>
                            <td>Electronic products</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <a href="/categories/edit" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a href="" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>
                                <img src="https://placehold.co/100x100"
                                    class="category-img" alt="Category">
                            </td>
                            <td>Clothing</td>
                            <td>clothing</td>
                            <td>Fashion and clothing items</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <a href="/categories/edit" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <a href="" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                    </tbody>

                </table>

                <p id="emptyMessage" class="text-center text-muted d-none">
                    No categories found.
                </p>

            </div>

        </div>
    </div>

</div>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
