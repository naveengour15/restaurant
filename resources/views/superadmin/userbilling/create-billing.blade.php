
@extends('superadmin.layouts.app')

@section('content')

<div class="container">
    <a href="{{ route("superadmin.billinghistory.index") }}" class="btn btn-secondary mb-3">
         ← Back
    </a>
    <h4>Add Billing</h4>
    

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('superadmin.billing.store') }}" method="POST">
        @csrf
         <div class="row">
       

         <div class="col-md-6 mt-2">
            <label>Contact Number</label>
            <input type="text" name="contact" 
                class="form-control" 
                value="{{ old('contact') }}" 
                maxlength="10" 
                placeholder="Enter Mobile Number" required>
        </div>

         <div class="col-md-6  mt-2">
            <label class="mb-1">Select Plan</label>
            <select name="plan_id" class="form-control plan_id" required>
                <option value="">-- Select Plan --</option>
                <option value="4">Free Trail</option>                
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}">
                        {{ $plan->plan_name }} ({{ $plan->plan_for }})
                    </option>
                @endforeach
            </select>
        </div>

         <div class="col-md-6  mt-2">
            <label class="mb-1">Plan Duration</label>
            <select name="plan_duration" class="form-control plan_duration" required>
                
                <option value="monthly">Monthly</option>
                <option value="quarterly">Quarterly</option>
                <option value="annually">Annually</option>
            </select>
        </div>

        

         <div class="col-md-6  mt-2">
            <label class="mb-1">Total Amount</label>
               <input type="text" name="total_amount" class="form-control plan_amount" value="" required>

        </div>

         <div class="col-md-6  mt-2">
             <label class="mb-1">Payment Type</label>
            <select name="payment_type" class="form-control" required>
                <option value="online">Online</option>
                <option value="qr">QR</option>
                <option value="phone">Phone</option>
                <option value="cash">Cash</option>
            </select>
        </div>
         <div class="col-md-6  mt-2">
            <label class="mb-1">Pay To</label>
               <input type="text" name="pay_to" class="form-control" value="" required>

        </div>

        
        <div class="col-md-12  mt-2">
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
    let plan_id = $('.plan_id').val();    
    if(plan_id == 4) {
        console.log('here');
        $('.plan_duration').html('<option value="free" selected>7 Days</option>');
    }else {
        plan_duration_val = $('.plan_duration').val();
        if(plan_duration_val == 'free') {
            $('.plan_duration').html('<option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="annually">Annually</option>');
        }
        getPlanDetail();
    }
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