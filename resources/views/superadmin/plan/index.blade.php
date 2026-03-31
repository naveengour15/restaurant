@extends('superadmin.layouts.app')
 
@section('content')
    <div class="container">
        <h2>Plans</h2>
        <a href="{{ route('superadmin.plan.create') }}" class="btn btn-primary mb-3">Add Plan</a>
       



 
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
 
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Plan Name</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>For</th>
                    {{-- <th>Services</th> --}}
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plans as $plan)
                    <tr>
                        <td>{{ $plan->plan_name }}</td>
                        {{-- <td>{{ $plan->plan_amount }}</td> --}}
 
                        <td>
                            Monthly - {{ $plan->monthly_plan_price }}
                            <br>
                            Monthly Offer Price - {{ $plan->monthly_offer_price }}
                            <br>
                             Quarterly - {{ $plan->quarterly_plan_price }}
                            <br>
                            Quarterly Offer Price - {{ $plan->quarterly_offer_price }}
                            <br>
                            Annually - {{ $plan->annually_plan_price }}
                            <br>
                            Annually Offer Price - {{ $plan->annually_offer_price }}
                            <br>
                            SMS - {{ $plan->sms }}
                            <br>
                            Email - {{ $plan->email }}
                            <br>
                            Whatsapp - {{ $plan->whatsapp }}
                        </td>
 
                        <td>{{ ucfirst($plan->plan_type) }}</td>
                        <td>{{ ucfirst($plan->plan_for) }}</td>
                        {{-- <td>
                            <ul>
                                @foreach ($plan->plan_services as $service)
                                    <li>{{ $service }}</li>
                                @endforeach
                            </ul>
                        </td> --}}
                        <td>
                            <a href="{{ route('superadmin.plan.edit', $plan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            {{-- <form action="{{ route('superadmin.plan.destroy', $plan->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form> --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
 
        {{ $plans->links() }}
    </div>
@endsection
 
 