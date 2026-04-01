@extends('admin.layouts.app')
@section('content')
<div class="page-wrapper">
    @php
        $modules = $data['modules'] ?? [];
        $permissionColumns = $data['permissionColumns'] ?? [];
    @endphp

    <!-- Start Content -->
    <div class="content">
        {{-- flash handled via JS toast to match category page --}}

        <!-- Page Header -->
        <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-3 mb-4">
            <div class="flex-grow-1">
                <h3 class="mb-0">Permissions <a href="{{ route('admin.role-permissions.index') }}"
                        class="btn btn-icon btn-sm btn-white rounded-circle ms-2"><i
                            class="icon-refresh-ccw"></i></a></h3>
            </div>
            <div class="gap-2 d-flex align-items-center flex-wrap">
                <a href="#" class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal"
                    data-bs-target="#add_staff_role"><i class="icon-circle-plus me-1"></i>Add New Staff</a>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- card start -->
        @if(count($data['staff_roles'])>0)
        <div class="row justify-content-center">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h6 class="fs-20 fw-bold mb-4">Staff Roles</h6>
                        <div class="roles-sidebar d-flex align-items-start">
                            <ul class="nav flex-column nav-pills me-3 w-100" id="v-pills-tab" role="tablist"
                                aria-orientation="vertical">
                                @foreach(($data['staff_roles'] ?? []) as $staffrole)
                                    @php
                                        $roleSlug = \Illuminate\Support\Str::slug($staffrole->name ?? 'role');
                                        $isActive = $loop->first ? 'active' : '';
                                        $isSelected = $loop->first ? 'true' : 'false';
                                    @endphp
                                    <li>
                                        <a href="#" class="nav-link {{ $isActive }}" id="v-pills-{{ $roleSlug }}-tab"
                                            data-bs-toggle="pill" data-bs-target="#v-pills-{{ $roleSlug }}" type="button"
                                            role="tab" aria-controls="v-pills-{{ $roleSlug }}"
                                            aria-selected="{{ $isSelected }}">{{ $staffrole->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <div class="col-lg-8">
                <div class="tab-content" id="v-pills-tabContent">
                    @forelse(($data['staff_roles'] ?? []) as $role)
                        @php
                            $roleSlug = \Illuminate\Support\Str::slug($role->name ?? 'role');
                            $isActive = $loop->first ? 'show active' : '';
                            $permissionsByModule = $role->permissions->keyBy('module_name');
                        @endphp
                        <div class="tab-pane fade {{ $isActive }}" id="v-pills-{{ $roleSlug }}" role="tabpanel"
                            aria-labelledby="v-pills-{{ $roleSlug }}-tab" tabindex="0">
                            <form action="{{ route('admin.role-permissions.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="role_id" value="{{ $role->id }}">
                                
                                <div class="d-flex align-items-sm-center flex-sm-row flex-column gap-2 mb-4">
                                    <div class="flex-grow-1">
                                        <h5 class="fs-16 fw-bold mb-0">Staff Role : {{ $role->name }} </h5>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                    <div class="form-check form-check-md">
                                        <input class="form-check-input" type="checkbox" id="select-all-{{ $roleSlug }}">
                                        <label for="select-all-{{ $roleSlug }}">Revert All</label>
                                    </div>
                                        <button
                                            type="button"
                                            class="btn btn-icon btn-sm btn-white rounded-circle"
                                            title="Delete Role"
                                            data-role-id="{{ $role->id }}"
                                            data-role-name="{{ $role->name }}"
                                            onclick="softDeleteRole(this)"
                                        >
                                            <i class="icon-trash-2"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="table-responsive" id="v-pills-tabContent">
                                            <table class="table m-0 table-nowrap bg-white border">
                                                <thead>
                                                    <tr>
                                                        <th>Module</th>
                                                        <th>Allow All</th>
                                                        @foreach($permissionColumns as $columnLabel)
                                                            <th>{{ $columnLabel }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($modules as $moduleName)
                                                        @php
                                                            $permissionRow = $permissionsByModule->get($moduleName);
                                                        @endphp
                                                        <tr>
                                                            <td class="text-dark fw-medium">{{ $moduleName }}</td>
                                                            <td>
                                                                <div class="form-check form-check-md">
                                                                    <input class="form-check-input allow-all-row" type="checkbox">
                                                                </div>
                                                            </td>
                                                            @foreach($permissionColumns as $columnKey => $columnLabel)
                                                                @php
                                                                    $isChecked = $permissionRow && (int) ($permissionRow->{$columnKey} ?? 0) === 1;
                                                                @endphp
                                                                <td>
                                                                    <div class="form-check form-check-md">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            name="permissions[{{ $moduleName }}][{{ $columnKey }}]"
                                                                            value="1"
                                                                            data-role-id="{{ $role->id }}"
                                                                            data-module="{{ $moduleName }}"
                                                                            data-permission="{{ $columnKey }}"
                                                                            {{ $isChecked ? 'checked' : '' }}>
                                                                    </div>
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end flex-wrap row-gap-2 border-top mt-4 pt-4">
                                            <button type="button" class="btn btn-light me-2">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <form id="delete-role-form-{{ $role->id }}" action="{{ route('admin.role-permissions.roles.destroy', $role->id) }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    @empty
                        <div class="tab-pane fade show active" id="v-pills-empty" role="tabpanel" tabindex="0">
                            <div class="card">
                                <div class="card-body">
                                    <p class="mb-0">No roles found.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
        <!-- card start -->

    </div>
    <!-- End Content -->

</div>

<!-- Add Role -->
    {{-- <div class="modal fade" id="add_role">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4 pb-3">
                    <h4 class="modal-title">Add Role</h4>
                    <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close"><i class="icon-x"></i></button>
                </div>
                <form action="{{ route('admin.role-permissions.roles.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 pt-1">
                        <div class="mb-3">
                            <label class="form-label">Role Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                            <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}

<div class="modal fade" id="add_staff_role">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Header -->
            <div class="modal-header border-0 p-4 pb-3">
                <h4 class="modal-title">Add Staff Role</h4>
                <button type="button" class="btn-close btn-close-modal" data-bs-dismiss="modal" aria-label="Close">
                    <i class="icon-x"></i>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.role-permissions.staff-role.staffStore') }}" method="POST">
                @csrf
                <div class="modal-body p-4 pt-1">
                    <!-- Permissions -->
                    <div class="mb-3">
                        <div class="row">
                            @foreach($data['roles'] as $r)
                                <div class="col-6">
                                    <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                        name="name[]" 
                                        value="{{ $r->name }}" 
                                        id="staff_{{ $r->id }}">
                                        <label class="form-check-label" for="staff_{{ $r->id }}">
                                            {{ $r->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- Buttons -->
                    <div class="d-flex align-items-center justify-content-between gap-2 pt-1">
                        <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary w-100">
                            Save
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
</div>

    
<!-- Add Role End --> 


@endsection

@push('scripts')
<script type="text/javascript">
    function showAjaxMessage(type, message) {
        var cls = type === 'success' ? 'alert-success' : 'alert-danger';
        var $box = $('#ajax-message-box');

        if (!$box.length) {
            $('body').append(
                '<div id="ajax-message-box" style="position:fixed;top:20px;right:20px;z-index:2000;min-width:280px;max-width:420px;"></div>'
            );
            $box = $('#ajax-message-box');
        }

        var $alert = $(
            '<div class="alert ' + cls + ' alert-dismissible fade show shadow-sm mb-2" role="alert">' +
                $('<div/>').text(message).html() +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
            '</div>'
        );

        $box.html($alert);
        setTimeout(function () {
            $alert.alert('close');
        }, 2500);
    }

    @if (session('success'))
        showAjaxMessage('success', {!! json_encode(session('success')) !!});
    @endif
    @if (session('error'))
        showAjaxMessage('error', {!! json_encode(session('error')) !!});
    @endif

    function softDeleteRole(button) {
        if (!button) return;

        var roleId = button.getAttribute('data-role-id');
        if (!roleId) return;

        var roleName = button.getAttribute('data-role-name') || 'this role';

        if (!confirm('You want to delete role \"' + roleName + '\"?')) {
            return;
        }

        var form = document.getElementById('delete-role-form-' + roleId);
        if (form) {
            form.submit();
        }
    }

document.addEventListener("DOMContentLoaded", function () {

    // ROW ALLOW ALL
    document.querySelectorAll(".allow-all-row").forEach(function (allowAll) {

        allowAll.addEventListener("change", function () {

            let row = this.closest("tr");

            row.querySelectorAll("input[type='checkbox']")
                .forEach(function (checkbox) {

                    if (!checkbox.classList.contains('allow-all-row')) {
                        checkbox.checked = allowAll.checked;
                    }

                });

        });

    });


    // REVERT ALL (TOP SELECT ALL)
    document.querySelectorAll("[id^='select-all-']").forEach(function (selectAll) {

        selectAll.addEventListener("change", function () {

            let tabPane = this.closest(".tab-pane");

            tabPane.querySelectorAll("tbody input[type='checkbox']")
                .forEach(function (checkbox) {

                    checkbox.checked = selectAll.checked;

                });

        });

    });


    // AUTO TOGGLE ALLOW ROW
    document.querySelectorAll("tbody tr").forEach(function (row) {

        let allowAll = row.querySelector(".allow-all-row");

        if (!allowAll) return;

        let permissions = row.querySelectorAll("input[type='checkbox']:not(.allow-all-row)");

        permissions.forEach(function (checkbox) {

            checkbox.addEventListener("change", function () {

                let allChecked = true;

                permissions.forEach(function (p) {

                    if (!p.checked) {
                        allChecked = false;
                    }

                });

                allowAll.checked = allChecked;

            });

        });

    });

});
</script>
@endpush
