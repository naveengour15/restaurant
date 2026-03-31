
@extends('superadmin.layouts.app')

@section('content')

<div class="container">
   <h4>Add Billing</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('superadmin.user-billing.store') }}" method="POST">
        @csrf
         <div class="row">
        <div class="col-md-6 mt-2">
            <label  class="mb-1">Retailer Name</label>
            <input type="text" class="form-control" value="{{ $tenant->name }}" disabled="">
            <input type="hidden" name="tenant_id" value="{{ $tenant->id }}" class="form-control" required>
        </div>

         <div class="col-md-6 mt-2">
            <label  class="mb-1">Contact Number</label>
            <input type="text" name="contact" class="form-control" value="{{ $tenant->phone }}"  disabled="" required>
        </div>

         <div class="col-md-6 mt-2">
            <label  class="mb-1">Select Plan</label>
            <select name="plan_id" class="form-control plan_id" required>
                <option value="">-- Select Plan --</option>
                
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}">
                        {{ $plan->plan_name }} ({{ $plan->plan_for }})
                    </option>
                @endforeach
            </select>
        </div>

         <div class="col-md-6 mt-2">
            <label  class="mb-1">Plan Duration</label>
            <select name="plan_duration" class="form-control plan_duration" required>
                <option value="monthly">Monthly</option>
                <option value="quarterly">Quarterly</option>
                <option value="annually">Annually</option>
            </select>
        </div>

        

         <div class="col-md-6 mt-2">
            <label  class="mb-1">Total Amount</label>
               <input type="text" name="total_amount" class="form-control plan_amount" value="" required>

        </div>

         <div class="col-md-6 mt-2">
             <label  class="mb-1">Payment Type</label>
            <select name="payment_type" class="form-control" required>
                <option value="online">Online</option>
                <option value="qr">QR</option>
                <option value="phone">Phone</option>
                <option value="case">Case</option>
            </select>
        </div>
         <div class="col-md-12 mt-2">
            <label  class="mb-1">Pay To</label>
               <input type="text" name="pay_to" class="form-control" value="" required>

        </div>

        <div class="col-md-12 mt-2">
            <label class="mb-1"><b>Which service do you want?</b></label>
          <div style="display: flex; gap: 20px;">  
                <input type="radio" class="free_notification" name="free_notification" checked="" value="email"> <span> Email</span>
            
                <input type="radio" class="free_notification" name="free_notification" value="sms"> <span> SMS</span>
          
                <input type="radio" class="free_notification" name="free_notification" value="whatsapp"> <span> What's app</span>
                </div>
        </div>
        
        <div class="col-md-12 mt-2">
            
            <button type="submit" class="btn btn-primary">Save Billing</button>

        </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).on('change', '.plan_id', function(){
    getPlanDetail();
    
});

$(document).on('change', '.plan_duration, .plan_id', function(){
    getPlanDetail();
});

function getPlanDetail() {

    let plan_id = $('.plan_id').val();
    
    let duration = $('.plan_duration').val();

    if(plan_id && duration) {

        fetch("{{ route('superadmin.user-billing.get_plan_detail', ['domain' => request()->route('domain')]) }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ 
                plan_id: plan_id,
                duration: duration
            })
        })
        .then(res => res.json())
        .then(data => {

            if (data.amount !== undefined) {
                $('.plan_amount').val(data.amount);
            } else {
                $('.plan_amount').val('Error loading amount');
            }

        });
    }

}
</script>
@endpush