
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bank Account</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }

        .form-container {
            max-width: 550px;
            margin: 60px auto;
        }

        .card {
            border: none;
            border-radius: 10px;
        }

        .form-label {
            font-weight: 500;
        }

        .form-control {
            padding: 11px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card shadow-sm form-container">

        <div class="card-header bg-white p-4">
            <h4 class="mb-1">Edit Bank Account</h4>
            <p class="text-muted mb-0">Enter customer information</p>
        </div>

        <div class="card-body p-4">

            <form id="accountForm" action="/customer/{{ $customer->id }}/update" method="POST">
                @csrf
                @method('PUT')

                <!-- Customer Name -->
                <div class="mb-3">
                    <label for="customerName" class="form-label">
                        Customer Name
                    </label>

                    <input type="text"
                        class="form-control"
                        id="customer_name"
                        name="customer_name"
                        placeholder="Enter customer name"
                        value="{{ $customer->customer_name }}"
                        required>
                </div>
                @error('customer_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <!-- Mobile Number -->
                <div class="mb-3">
                    <label for="number" class="form-label">
                        Mobile Number
                    </label>

                    <input type="tel"
                        class="form-control"
                        id="mobile"
                        name="number"
                        placeholder="Enter mobile number"
                        value="{{ $customer->number }}"
                        required>
                </div>
                @error('number')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="form-label">
                        Address
                    </label>

                    <textarea class="form-control"
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Enter customer address"
                        required>{{ $customer->address }}</textarea>
                </div>
                @error('address')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">

                    <button type="reset" class="btn btn-light border">
                        Reset
                    </button>

                    <button type="submit" class="btn btn-primary px-4">
                        Update Account
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- <script>
    document.getElementById('accountForm').addEventListener('submit', function(e) {

        e.preventDefault();

        alert('Account Editd successfully!');

        this.reset();

    });
</script> --}}

</body>
</html>
