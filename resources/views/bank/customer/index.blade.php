<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Account List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .table-container {
            max-width: 1000px;
            margin: 60px auto;
        }

        .card {
            border: none;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card shadow-sm table-container">

        <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Bank Account List</h4>
                <p class="text-muted mb-0">Customer information list</p>
            </div>

            <a href="/customer/create" class="btn btn-primary">
                Add New Account
            </a>
        </div>

        <div class="card-body p-4">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>SL</th>
                            <th>Customer Name</th>
                            <th>Mobile Number</th>
                            <th>Address</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $customer->customer_name }}</td>
                            <td>{{ $customer->number }}</td>
                            <td>{{ $customer->address }}</td>
                            <td>
                                <a href="/customer/{{ $customer->id }}/edit" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a href="/customer/{{ $customer->id }}/delete"  class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    Delete
                                </a>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

