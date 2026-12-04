
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .main-content {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }

        .table th {
            background: #f1f3f5;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            white-space: nowrap;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            padding: 0;
        }
    </style>
</head>

<body>

<div class="container-fluid py-4">

    <div class="main-content">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Product List</h4>
                <p class="text-muted mb-0">Manage your products</p>
            </div>

            <button class="btn btn-primary">
                <a href="/product/create" class="text-white text-decoration-none">+ Add New Product</a>
            </button>
        </div>

        <!-- Search & Filter -->
        <div class="row mb-3">
            <div class="col-md-4 mb-2">
                <input type="text" id="search"
                    class="form-control"
                    placeholder="Search product...">
            </div>

            <div class="col-md-3 mb-2">
                <select class="form-select">
                    <option>All Categories</option>
                    <option>Electronics</option>
                    <option>Fashion</option>
                    <option>Shoes</option>
                </select>
            </div>

            <div class="col-md-5 mb-2 text-md-end">
                <span class="text-muted">Total Products: 5</span>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle"
                id="productTable">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>01</td>
                        <td>
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=100"
                                class="product-img">
                        </td>
                        <td>Wireless Headphone</td>
                        <td>Electronics</td>
                        <td>PRD-001</td>
                        <td>৳ 1,500</td>
                        <td>25</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm action-btn">✎</button>
                            <button class="btn btn-danger btn-sm action-btn">🗑</button>
                        </td>
                    </tr>

                    <tr>
                        <td>02</td>
                        <td>
                            <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=100"
                                class="product-img">
                        </td>
                        <td>Premium T-Shirt</td>
                        <td>Fashion</td>
                        <td>PRD-002</td>
                        <td>৳ 650</td>
                        <td>40</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm action-btn">✎</button>
                            <button class="btn btn-danger btn-sm action-btn">🗑</button>
                        </td>
                    </tr>

                    <tr>
                        <td>03</td>
                        <td>
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=100"
                                class="product-img">
                        </td>
                        <td>Running Shoes</td>
                        <td>Shoes</td>
                        <td>PRD-003</td>
                        <td>৳ 2,200</td>
                        <td>0</td>
                        <td><span class="badge bg-danger">Inactive</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm action-btn">✎</button>
                            <button class="btn btn-danger btn-sm action-btn">🗑</button>
                        </td>
                    </tr>

                    <tr>
                        <td>04</td>
                        <td>
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100"
                                class="product-img">
                        </td>
                        <td>Smart Watch</td>
                        <td>Electronics</td>
                        <td>PRD-004</td>
                        <td>৳ 3,500</td>
                        <td>15</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm action-btn">✎</button>
                            <button class="btn btn-danger btn-sm action-btn">🗑</button>
                        </td>
                    </tr>

                    <tr>
                        <td>05</td>
                        <td>
                            <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=100"
                                class="product-img">
                        </td>
                        <td>Digital Camera</td>
                        <td>Electronics</td>
                        <td>PRD-005</td>
                        <td>৳ 8,500</td>
                        <td>10</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                            <button class="btn btn-warning btn-sm action-btn">✎</button>
                            <button class="btn btn-danger btn-sm action-btn">🗑</button>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

            <small class="text-muted">Showing 1 to 5 of 5 entries</small>

            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Previous</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>

        </div>

    </div>
</div>

<script>
    // Table Search
    document.getElementById('search').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();

        document.querySelectorAll('#productTable tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value)
                ? '' : 'none';
        });
    });
</script>

</body>
</html>
