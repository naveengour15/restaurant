@extends('superadmin.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Theme</h2>

    <form action="{{ route('superadmin.theme.update', $theme->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- or PATCH --}}

        <div class="form-group">
            <label for="theme_type">Theme Type</label>
            <select name="theme_type" id="theme_type" class="form-control" required>
                <option value="qrmenu" {{ $theme->theme_type == 'qrmenu' ? 'selected' : '' }}>QR Menu</option>
                <option value="webapp" {{ $theme->theme_type == 'webapp' ? 'selected' : '' }}>Web App</option>
                <option value="generalmenu" {{ $theme->theme_type == 'generalmenu' ? 'selected' : '' }}>General Menu</option>
            </select>
        </div>

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" value="{{ old('name', $theme->name) }}" class="form-control" required placeholder="Enter name">
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="active" {{ $theme->status == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ $theme->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection