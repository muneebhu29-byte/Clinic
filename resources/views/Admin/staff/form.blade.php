@extends('Admin.layouts.master')
@section('title', $staff->exists ? 'Edit User' : 'Add User')
@section('content')
@php($isSelf = $staff->exists && $staff->is(auth()->user()))
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-account-key"></i>
                </span> {{ $staff->exists ? 'Edit User' : 'Add User' }}
            </h3>
            <a href="{{ route('staff.index') }}" class="btn btn-light btn-sm">Back</a>
        </div>

        @include('Admin.partials.flash')

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ $staff->exists ? route('staff.update', $staff) : route('staff.store') }}">
                    @csrf
                    @if ($staff->exists)
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $staff->name) }}" required>
                            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email (used to log in)</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $staff->email) }}" required>
                            @error('email')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Role</label>
                            <select name="role" class="form-select form-control" @disabled($isSelf)>
                                @foreach ($roles as $r)
                                    <option value="{{ $r }}" @selected(old('role', $staff->role) === $r)>{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                            @if ($isSelf)<small class="text-muted">You cannot change your own role.</small>@endif
                            @error('role')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Doctor record</label>
                            <select name="doctor_id" class="form-select form-control">
                                <option value="">-</option>
                                @foreach ($doctors as $d)
                                    <option value="{{ $d->id }}" @selected((string) old('doctor_id', $staff->doctor_id) === (string) $d->id)>{{ $d->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Required for Doctor. For Admin, only if they are also a doctor.</small>
                            @error('doctor_id')<br><small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>{{ $staff->exists ? 'New password (leave empty to keep)' : 'Password' }}</label>
                            <input type="password" name="password" class="form-control" autocomplete="new-password" @required(! $staff->exists)>
                            @error('password')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>

                        @if ($staff->exists)
                            <div class="col-md-12 form-group">
                                <input type="hidden" name="active" value="0">
                                <input type="checkbox" name="active" value="1" @checked(old('active', $staff->active)) @disabled($isSelf)>
                                Active (untick when the person leaves; they are logged out immediately)
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-gradient-primary">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection