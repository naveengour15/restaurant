@extends('superadmin.layouts.app')
 
@section('content')
    <div class="container">
        <h2 class="mb-4">Plan Details</h2>
 
 
 
        {{-- Website Section --}}
        <h4>Add Website Plans</h4>
        <form action="{{ route('superadmin.plan.storePlanDetails') }}" method="POST">
            @csrf
            <input type="hidden" name="plan_detail_type" value="website">
 
            <table class="table table-bordered" id="website-table">
                <thead>
                    <tr>
                        <th>Keypoint</th>
                        @foreach ($plansWebsite as $index => $plan)
                            <th>{{ $plan->plan_name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" name="keypoints[]" class="form-control" required></td>
                        @foreach ($plansWebsite as $index => $plan)
                            <td><input type="text" name="plan_detail[{{ $index }}][]" class="form-control"
                                    placeholder="Description"></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-info" onclick="addMore('website-table')">+ Add More</button>
                <button type="submit" class="btn btn-primary">Submit Website Plans</button>
            </div>
        </form>
 
 
        {{-- Existing Website Plans --}}
        <h4 class="mt-5">Existing Website Plans</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Keypoint</th>
                    {{-- @foreach ($plans as $plan) --}}
                    @foreach ($plansWebsite as $index => $plan)
                        <th>{{ $plan->plan_name }}</th>
                    @endforeach
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($websitePlans as $wp)
                    <tr>
                        <td>{{ $wp->keypoint }}</td>
 
                        {{-- @foreach ($plans as $index => $plan) --}}
                        @foreach ($plansWebsite as $index => $plan)
                            <td>{{ $wp->plan_detail[$index]['description'] ?? '-' }}</td>
                        @endforeach
 
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $wp->id }}">Edit</button>
 
                            <!-- Delete -->
                            <form action="{{ route('superadmin.plan.deletePlanDetails', $wp->id) }}" method="POST"
                                style="display:inline-block;" onsubmit="return confirm('Delete this record?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
 
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $wp->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('superadmin.plan.updatePlanDetails', $wp->id) }}" method="POST">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Plan Detail</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Keypoint</label>
                                            <input type="text" name="keypoint" value="{{ $wp->keypoint }}"
                                                class="form-control" required>
                                        </div>
 
 
                                        <div class="row">
                                            {{-- @foreach ($plans as $index => $plan) --}}
                                            @foreach ($plansWebsite as $index => $plan)
                                                <div class="col-md-6 mb-2">
                                                    <label>{{ $plan->plan_name }}</label>
 
                                                    {{-- hidden id field --}}
                                                    <input type="hidden" name="plan_detail[{{ $index }}][id]"
                                                        value="{{ $wp->plan_detail[$index]['id'] ?? '' }}">
 
                                                    {{-- description --}}
                                                    <input type="text"
                                                        name="plan_detail[{{ $index }}][description]"
                                                        class="form-control"
                                                        value="{{ $wp->plan_detail[$index]['description'] ?? '' }}">
                                                </div>
                                            @endforeach
                                        </div>
 
 
 
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
 
        <hr class="my-5">
 
        {{-- Video Section --}}
        <h4>Add Video Plans</h4>
        <form action="{{ route('superadmin.plan.storePlanDetails') }}" method="POST">
            @csrf
            <input type="hidden" name="plan_detail_type" value="video">
 
            <table class="table table-bordered" id="video-table">
                <thead>
                    <tr>
                        <th>Keypoint</th>
                        @foreach ($plansVideo as $index => $plan)
                            <th>{{ $plan->plan_name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" name="keypoints[]" class="form-control" required></td>
                        @foreach ($plansVideo as $index => $plan)
                            <td><input type="text" name="plan_detail[{{ $index }}][]" class="form-control"
                                    placeholder="Description"></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
             <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-info" onclick="addMore('video-table')">+ Add More</button>
                <button type="submit" class="btn btn-primary">Submit Video Plans</button>
            </div>
        </form>
 
 
        {{-- Existing Video Plans --}}
        <h4 class="mt-5">Existing Video Plans</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Keypoint</th>
                    {{-- @foreach ($plans as $plan) --}}
                    @foreach ($plansVideo as $index => $plan)
                        <th>{{ $plan->plan_name }}</th>
                    @endforeach
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($videoPlans as $vp)
                    <tr>
                        {{-- Keypoint --}}
                        <td>{{ $vp->keypoint }}</td>
 
                        {{-- Loop plans descriptions --}}
                        {{-- @foreach ($plans as $index => $plan) --}}
                        @foreach ($plansVideo as $index => $plan)
                            <td>{{ $vp->plan_detail[$index]['description'] ?? '-' }}</td>
                        @endforeach
 
                        {{-- Actions column (bahar rakho loop ke) --}}
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                data-bs-target="#editModalVideo{{ $vp->id }}">Edit</button>
 
                            <form action="{{ route('superadmin.plan.deletePlanDetails', $vp->id) }}" method="POST"
                                style="display:inline-block;" onsubmit="return confirm('Delete this record?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
 
                    <!-- Edit Modal -->
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModalVideo{{ $vp->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('superadmin.plan.updatePlanDetails', $vp->id) }}" method="POST">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Plan Detail</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Keypoint</label>
                                            <input type="text" name="keypoint" value="{{ $vp->keypoint }}"
                                                class="form-control" required>
                                        </div>
                                        <div class="row">
                                            {{-- @foreach ($plans as $index => $plan) --}}
                                            @foreach ($plansVideo as $index => $plan)
                                                <div class="col-md-6 mb-2">
                                                    <label>{{ $plan->plan_name }}</label>
 
                                                    {{-- hidden id field --}}
                                                    <input type="hidden" name="plan_detail[{{ $index }}][id]"
                                                        value="{{ $vp->plan_detail[$index]['id'] ?? '' }}">
 
                                                    {{-- description field --}}
                                                    <input type="text"
                                                        name="plan_detail[{{ $index }}][description]"
                                                        class="form-control"
                                                        value="{{ $vp->plan_detail[$index]['description'] ?? '' }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
 
    <script>
        function addMore(tableId) {
            let table = document.getElementById(tableId);
            let tbody = table.querySelector("tbody");
 
            let firstRow = tbody.querySelector("tr");
            let newRow = firstRow.cloneNode(true);
 
            // Clear input values
            newRow.querySelectorAll("input").forEach(input => input.value = "");
 
            tbody.appendChild(newRow);
        }
    </script>
@endsection