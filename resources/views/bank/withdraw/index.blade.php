<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <!-- Deposit List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Deposit History</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Account Number</th>
                            <th>Deposit Amount</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($withdraws as $withdraw)
                            <tr>
                                <td class="ps-4">{{ $withdraw->id }}</td>
                                <td>{{ $withdraw->account_number }}</td>
                                <td>{{ $withdraw->withdrawal_amount }}</td>
                                <td>
                                    <a href="/customer/withdraw/{{ $withdraw->id }}/edit" class="btn btn-sm btn-warning">
                                        Edit
                                    </a>
                                    <a href="/customer/withdraw/{{ $withdraw->id }}/delete" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete?')">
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

</body>
</html>
