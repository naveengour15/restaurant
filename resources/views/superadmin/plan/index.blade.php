@extends('superadmin.layouts.app')
 
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                @include('superadmin.layouts.notification')
            </div>
        </div>
        <h2>Plans</h2>
        {{-- <a href="{{ route('superadmin.plan.create') }}" class="btn btn-primary mb-3">Add Plan</a> --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Plan Name</th>
                    <th>Monthly</th>
                    <th>Quarterly</th>
                    <th>Annually</th>
                    <th>Services</th>
                    <th>For</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plans as $plan)
                    <tr>
                        <td>{{ $plan->plan_name }}</td>
                        <td> 
                            Monthly - {{ $plan->monthly_plan_price }}
                            <br>
                            Monthly Offer Price - {{ $plan->monthly_offer_price }}
                        </td>
                        <td>
                            Quarterly - {{ $plan->quarterly_plan_price }}
                            <br>
                            Quarterly Offer Price - {{ $plan->quarterly_offer_price }}
                        </td>
                        <td>
                            Annually - {{ $plan->annually_plan_price }}
                            <br>
                            Annually Offer Price - {{ $plan->annually_offer_price }}
                        </td>
                        <td>
                            SMS - {{ $plan->sms }}
                            <br>
                            Email - {{ $plan->email }}
                            <br>
                            Whatsapp - {{ $plan->whatsapp }}
                        </td>
                        <td>{{ $plan->plan_for }}</td>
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
 
 