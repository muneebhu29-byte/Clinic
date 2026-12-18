@extends('Admin.layouts.master')
@section('title', 'Doctors')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-hospital"></i>
                </span> Doctors
            </h3>
            <a href="{{ route('doctors.create') }}" class="btn btn-gradient-primary btn-sm">+ Add Doctor</a>
        </div>

        @include('Admin.partials.flash')

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Specialty</th>
                                <th>Fee</th>
                                <th>Doctor's share</th>
                                <th>Timing</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($doctors as $d)
                                <tr>
                                    <td>{{ $d->name }}</td>
                                    <td>{{ $d->specialty }}</td>
                                    <td>{{ $d->fee === null ? '-' : 'Rs ' . $d->fee }}</td>
                                    <td>
                                        @if ($d->share_value === null)
                                            -
                                        @else
                                            {{ $d->share_type === 'percent' ? $d->share_value . '%' : 'Rs ' . $d->share_value }}
                                        @endif
                                    </td>
                                    <td>
                                        @forelse ($d->schedules->sortBy('day_of_week') as $s)
                                            <div>{{ substr($days[$s->day_of_week], 0, 3) }} {{ substr($s->start_time, 0, 5) }}-{{ substr($s->end_time, 0, 5) }}</div>
                                        @empty
                                            -
                                        @endforelse
                                    </td>
                                    <td>{{ $d->is_visiting ? 'Visiting' : 'Regular' }}</td>
                                    <td>
                                        @if (! $d->active)
                                            <label class="badge badge-gradient-secondary">Inactive</label>
                                        @elseif (! $d->isReady())
                                            <label class="badge badge-gradient-warning">Set fee &amp; share</label>
                                        @else
                                            <label class="badge badge-gradient-success">Ready</label>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('doctors.edit', $d) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('doctors.destroy', $d) }}" class="d-inline"
                                              onsubmit="return confirm('Delete this doctor? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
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