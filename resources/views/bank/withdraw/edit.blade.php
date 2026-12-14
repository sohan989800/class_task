
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdraw Update Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0">Update Withdraw Money</h4>
                </div>

                <div class="card-body p-4">

                    <form action="/customer/withdraw/{{ $withdraw->id }}/update" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="number" name="account_number"
                                class="form-control"
                                placeholder="Enter account number" value="{{ $withdraw->account_number }}" required>
                        </div>
                        @error('account_number')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="mb-3">
                            <label class="form-label">Withdrawal Amount</label>
                            <input type="number" name="withdrawal_amount"
                                class="form-control"
                                placeholder="Enter amount" min="1" step="0.01" value="{{ $withdraw->withdrawal_amount }}" required>
                        </div>
                        @error('withdrawal_amount')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                Update Now
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
