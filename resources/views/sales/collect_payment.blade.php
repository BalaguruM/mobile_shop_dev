 
@if($sale->due_amount > 0)
    <div class="col-md-12">
        <div class="card border-warning">
            <div class="card-header">Collect Payment</div>
            <div class="card-body">
                <form action="{{ route('sales.pay', $sale) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Amount (₹)</label>
                        <input type="text" name="amount" class="form-control form-control-sm" step="0.01" min="0.01"
                               max="{{ $sale->due_amount }}" required oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                    </div>
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Mode</label>
                        <select name="mode" class="form-select form-select-sm">
                            <option value="cash">Cash</option>
                            <option value="upi">UPI</option>
                            <option value="card">Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Date</label>
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label form-label-sm">Notes</label>
                        <input type="text" name="notes" class="form-control form-control-sm">
                    </div>
                    <button class="btn btn-warning btn-sm w-100">Collect Payment</button>
                </form>
            </div>
        </div>
    </div>
    @endif 