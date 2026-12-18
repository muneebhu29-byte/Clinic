@extends('Admin.layouts.master')
@section('title', $doctor->exists ? 'Edit Doctor' : 'Add Doctor')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-hospital"></i>
                </span> {{ $doctor->exists ? 'Edit Doctor' : 'Add Doctor' }}
            </h3>
            <a href="{{ route('doctors.index') }}" class="btn btn-light btn-sm">Back</a>
        </div>

        @include('Admin.partials.flash')

        <form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}">
            @csrf
            @if ($doctor->exists)
                @method('PUT')
            @endif

            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Details</h4>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $doctor->name) }}" required>
                            @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Specialty</label>
                            <input type="text" name="specialty" class="form-control" value="{{ old('specialty', $doctor->specialty) }}" required>
                            @error('specialty')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}">
                            @error('phone')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Consultation fee (Rs)</label>
                            <input type="number" name="fee" min="0" class="form-control" value="{{ old('fee', $doctor->fee) }}">
                            @error('fee')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Share type</label>
                            <select name="share_type" class="form-select form-control">
                                <option value="percent" @selected(old('share_type', $doctor->share_type) === 'percent')>Percent of fee</option>
                                <option value="fixed" @selected(old('share_type', $doctor->share_type) === 'fixed')>Fixed Rs per patient</option>
                            </select>
                            @error('share_type')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Doctor's share (% or Rs)</label>
                            <input type="number" name="share_value" min="0" class="form-control" value="{{ old('share_value', $doctor->share_value) }}">
                            @error('share_value')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="d-block">Visiting doctor</label>
                            <input type="hidden" name="is_visiting" value="0">
                            <input type="checkbox" name="is_visiting" value="1" @checked(old('is_visiting', $doctor->is_visiting))> Visits on set days only
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="d-block">Active</label>
                            <input type="hidden" name="active" value="0">
                            <input type="checkbox" name="active" value="1" @checked(old('active', $doctor->active))> Tokens can be issued
                        </div>
                    </div>
                    <p class="text-muted mb-0">Tokens cannot be issued for a doctor until both fee and share are set.</p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title">Timing</h4>
                    <p class="text-muted">Leave a day empty if the doctor does not sit that day.</p>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>Day</th><th>From</th><th>To</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($days as $i => $dayName)
                                    @php($slot = $slots[$i] ?? null)
                                    <tr>
                                        <td>{{ $dayName }}</td>
                                        <td>
                                            <input type="time" name="schedule[{{ $i }}][start]" class="form-control"
                                                value="{{ old("schedule.$i.start", $slot ? substr($slot->start_time, 0, 5) : '') }}">
                                        </td>
                                        <td>
                                            <input type="time" name="schedule[{{ $i }}][end]" class="form-control"
                                                value="{{ old("schedule.$i.end", $slot ? substr($slot->end_time, 0, 5) : '') }}">
                                            @error("schedule.$i.end")<small class="text-danger">{{ $message }}</small>@enderror
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-gradient-primary">Save</button>
        </form>
    </div>
</div>
@endsection