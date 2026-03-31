@extends('superadmin.layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Plan</h2>


        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <a href="{{ route('superadmin.plan.index') }}" class="btn btn-secondary mb-3">
         ← Back
        </a>


        <form action="{{ route('superadmin.plan.update', $plan->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Plan Name</label>
                <input type="text" name="plan_name" class="form-control" value="{{ $plan->plan_name }}" required>
            </div>

            {{-- <div class="form-group">
                <label>Plan Amount</label>
                <input type="number" step="0.01" name="plan_amount" class="form-control"
                    value="{{ $plan->plan_amount }}" required>
            </div> --}}

            <div class="form-group">
                <label>Monthly Plan Price</label>
                <input type="number" step="0.01" name="monthly_plan_price" class="form-control"
                    value="{{ $plan->monthly_plan_price }}" required>
            </div>


            <div class="form-group">
                <label>Monthly Offer Price</label>
                <input type="number" step="0.01" name="monthly_offer_price" class="form-control"
                    value="{{ $plan->monthly_offer_price }}" required>
            </div>

            <div class="form-group">
                <label>Quarterly Plan Price</label>
                <input type="number" step="0.01" name="quarterly_plan_price" class="form-control"
                    value="{{ $plan->quarterly_plan_price }}" required>
            </div>


            <div class="form-group">
                <label>Quarterly Offer Price</label>
                <input type="number" step="0.01" name="quarterly_offer_price" class="form-control"
                    value="{{ $plan->quarterly_offer_price }}" required>
            </div>


            <div class="form-group">
                <label>Annually Plan Price</label>
                <input type="number" step="0.01" name="annually_plan_price" class="form-control"
                    value="{{ $plan->annually_plan_price }}" required>
            </div>


            <div class="form-group">
                <label>Annually Offer Price</label>
                <input type="number" step="0.01" name="annually_offer_price" class="form-control"
                    value="{{ $plan->annually_offer_price }}" required>
            </div>

            <div class="form-group">
                <label>Plan Type</label>
                <select name="plan_type" class="form-control" required>
                    <option value="monthly" {{ $plan->plan_type == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="quarterly" {{ $plan->plan_type == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                    <option value="yearly" {{ $plan->plan_type == 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>
            </div>

            <div class="form-group">
                <label>Plan For</label>
                <select name="plan_for" class="form-control" required>
                    <option value="website" {{ $plan->plan_for == 'website' ? 'selected' : '' }}>Website</option>
                    <option value="menu" {{ $plan->plan_for == 'menu' ? 'selected' : '' }}>Menu</option>
                    <option value="pos" {{ $plan->plan_for == 'pos' ? 'selected' : '' }}>Pos</option>
                    <option value="pos-normal" {{ $plan->plan_for == 'website' ? 'pos-normal' : '' }}>Pos-Normal</option>
                </select>
            </div>

            {{-- <div class="form-group">
                <label class="form-label">Plan Services</label>
                @php
                    $planServices = old('plan_services', $plan->plan_services ?? []);
                @endphp
                <div id="plan-services-container">
                    @foreach ($planServices as $service)
                        <div class="input-group my-2">
                            <input type="text" name="plan_services[]" class="form-control" value="{{ $service }}">
                            <button type="button" class="btn btn-outline-danger"
                                onclick="removePlanService(this)">Remove</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" onclick="addPlanService()" class="btn btn-sm btn-primary mt-2">+ Add Service</button>
            </div> --}}

            <div class="form-group">
                <label>SMS Limit</label>
                <input type="number" name="sms" class="form-control" value="{{ $plan->sms }}" min="0">
            </div>

            <div class="form-group">
                <label>Email Limit</label>
                <input type="number" name="email" class="form-control" value="{{ $plan->email }}" min="0">
            </div>

            <div class="form-group">
                <label>WhatsApp Limit</label>
                <input type="number" name="whatsapp" class="form-control" value="{{ $plan->whatsapp }}" min="0">
            </div>


            <button type="submit" class="btn btn-success">Update</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function addPlanService() {
            const container = document.getElementById('plan-services-container');
            const div = document.createElement('div');
            div.className = 'input-group my-2';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'plan_services[]';
            input.className = 'form-control';

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'btn btn-outline-danger';
            button.innerText = 'Remove';
            button.onclick = function() {
                removePlanService(button);
            };

            div.appendChild(input);
            div.appendChild(button);
            container.appendChild(div);
        }

        function removePlanService(button) {
            button.parentElement.remove();
        }
    </script>
@endpush
