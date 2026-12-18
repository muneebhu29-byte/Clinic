@extends('Admin.layouts.master')
@section('title', 'Staff')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-account-key"></i>
                </span> Staff
            </h3>
            <a href="{{ route('staff.create') }}" class="btn btn-gradient-primary btn-sm">+ Add User</a>
        </div>

        @include('Admin.partials.flash')

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Doctor record</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $u)
                                <tr>
                                    <td>{{ $u->name }} @if ($u->is(auth()->user()))<small class="text-muted">(you)</small>@endif</td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ ucfirst($u->role) }}</td>
                                    <td>{{ $u->doctor->name ?? '-' }}</td>
                                    <td>
                                        @if ($u->active)
                                            <label class="badge badge-gradient-success">Active</label>
                                        @else
                                            <label class="badge badge-gradient-secondary">Inactive</label>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('staff.edit', $u) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                        @unless ($u->is(auth()->user()))
                                            <form method="POST" action="{{ route('staff.destroy', $u) }}" class="d-inline"
                                                  onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                            </form>
                                        @endunless
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection