@extends('superadmin.layouts.app')

@section('content')
    <div class="container">
        <h2>Add New Plan</h2>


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


        <form action="{{ route('superadmin.plan.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Plan Name</label>
                <input type="text" name="plan_name" class="form-control" value="{{ old('plan_name') }}" required>
                @error('plan_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- <div class="form-group">
                <label>Plan Amount</label>
                <input type="number" step="0.01" name="plan_amount" class="form-control" value="{{old('plan_amount')}}" required>
                 @error('plan_name') <div class="text-danger">{{ $message }}</div> @enderror
            </div> --}}

            <div class="form-group">
                <label>Monthly Plan Price</label>
                <input type="number" step="0.01" name="monthly_plan_price" class="form-control"
                    value="{{ old('monthly_plan_price') }}" required>
                @error('monthly_plan_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Monthly Offer Price</label>
                <input type="number" step="0.01" name="monthly_offer_price" class="form-control"
                    value="{{ old('monthly_offer_price') }}" required>
                @error('monthly_offer_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Quarterly Plan Price</label>
                <input type="number" step="0.01" name="quarterly_plan_price" class="form-control"
                    value="{{ old('quarterly_plan_price') }}" required>
                @error('quarterly_plan_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="form-group">
                <label>Quarterly Offer Price</label>
                <input type="number" step="0.01" name="quarterly_offer_price" class="form-control"
                    value="{{ old('quarterly_offer_price') }}" required>
                @error('quarterly_offer_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>



            <div class="form-group">
                <label>Annually Plan Price</label>
                <input type="number" step="0.01" name="annually_plan_price" class="form-control"
                    value="{{ old('annually_plan_price') }}" required>
                @error('annually_plan_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Annually Offer Price</label>
                <input type="number" step="0.01" name="annually_offer_price" class="form-control"
                    value="{{ old('annually_offer_price') }}" required>
                @error('annually_offer_price')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>



            <div class="form-group">
                <label>Plan Type</label>
                <select name="plan_type" class="form-control" required>
                    <option value="monthly">Monthly</option>
                    <option value="quarterly">Quarterly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>

            <div class="form-group">
                <label>Plan For</label>
                <select name="plan_for" class="form-control" required>
                    <option value="website">Website</option>
                    <option value="menu">Menu</option>
                    <option value="pos">Pos</option>
                    <option value="pos-normal">Pos-Normal</option>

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
                <input type="number" name="sms" class="form-control" value="{{ old('sms', 0) }}" min="0">
            </div>

            <div class="form-group">
                <label>Email Limit</label>
                <input type="number" name="email" class="form-control" value="{{ old('email', 0) }}" min="0">
            </div>

            <div class="form-group">
                <label>WhatsApp Limit</label>
                <input type="number" name="whatsapp" class="form-control" value="{{ old('whatsapp', 0) }}" min="0">
            </div>



            <button type="submit" class="btn btn-success">Save</button>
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
