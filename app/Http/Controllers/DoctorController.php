<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Appointment;
use App\Models\DoctorPayout;
use App\Models\User;

class DoctorController extends Controller
{
    public const DAYS = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    public function index()
    {
        return view('Admin.doctors.index', [
            'doctors' => Doctor::with('schedules')->orderBy('name')->get(),
            'days' => self::DAYS,
        ]);
    }

    public function create()
    {
        return view('Admin.doctors.form', [
            'doctor' => new Doctor(['share_type' => 'percent', 'active' => true]),
            'slots' => collect(),
            'days' => self::DAYS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $doctor = DB::transaction(function () use ($data) {
            $doctor = Doctor::create($data['doctor']);
            $this->syncSchedule($doctor, $data['schedule']);

            return $doctor;
        });

        $this->log('doctor.created', "{$doctor->name} (#{$doctor->id})");

        return redirect()->route('doctors.index')->with('success', 'Doctor added.');
    }

    public function edit(Doctor $doctor)
    {
        return view('Admin.doctors.form', [
            'doctor' => $doctor,
            'slots' => $doctor->schedules()->get()->keyBy('day_of_week'),
            'days' => self::DAYS,
        ]);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $this->validated($request);
        $keys = ['fee', 'share_type', 'share_value'];
        $before = $doctor->only($keys);

        DB::transaction(function () use ($doctor, $data) {
            $doctor->update($data['doctor']);
            $this->syncSchedule($doctor, $data['schedule']);
        });

        // Money settings are audited: who changed a fee or share, and from what.
        $after = $doctor->fresh()->only($keys);
        if ($before != $after) {
            $this->log('doctor.fee_changed', "{$doctor->name}: " . json_encode($before) . ' -> ' . json_encode($after));
        }

        return redirect()->route('doctors.index')->with('success', 'Doctor updated.');
    }

    public function destroy(Doctor $doctor)
    {
        $blocker = match (true) {
            $doctor->visits()->exists() => 'has token history',
            Appointment::where('doctor_id', $doctor->id)->exists() => 'has appointments',
            DoctorPayout::where('doctor_id', $doctor->id)->exists() => 'has payout records',
            User::where('doctor_id', $doctor->id)->exists() => 'has a login (delete or change that user in Staff first)',
            default => null,
        };

        if ($blocker) {
            return back()->withErrors([
                'delete' => "{$doctor->name} cannot be deleted: {$blocker}. Mark the doctor Inactive instead.",
            ]);
        }

        $name = $doctor->name;
        $doctor->delete();

        $this->log('doctor.deleted', $name);

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'specialty' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'fee' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'share_type' => ['required', Rule::in(['percent', 'fixed'])],
            'share_value' => [
                'nullable',
                'integer',
                'min:0',
                Rule::when($request->input('share_type') === 'percent', ['max:100'], ['max:1000000']),
            ],
            'schedule' => ['nullable', 'array'],
            'schedule.*.start' => ['nullable', 'date_format:H:i'],
            'schedule.*.end' => ['nullable', 'date_format:H:i'],
        ]);

        $schedule = [];
        foreach (array_keys(self::DAYS) as $day) {
            $start = $request->input("schedule.$day.start");
            $end = $request->input("schedule.$day.end");

            if (! $start && ! $end) {
                continue; // not working that day
            }

            if (! $start || ! $end) {
                throw ValidationException::withMessages(["schedule.$day.end" => 'Enter both start and end time.']);
            }

            if ($end <= $start) {
                throw ValidationException::withMessages(["schedule.$day.end" => 'End time must be after start time.']);
            }

            $schedule[$day] = ['start' => $start, 'end' => $end];
        }

        return [
            'doctor' => [
                'name' => $request->input('name'),
                'specialty' => $request->input('specialty'),
                'phone' => $request->input('phone'),
                'fee' => $request->input('fee'),
                'share_type' => $request->input('share_type'),
                'share_value' => $request->input('share_value'),
                'is_visiting' => $request->boolean('is_visiting'),
                'active' => $request->boolean('active'),
            ],
            'schedule' => $schedule,
        ];
    }

    private function syncSchedule(Doctor $doctor, array $schedule): void
    {
        $doctor->schedules()->delete();

        foreach ($schedule as $day => $slot) {
            $doctor->schedules()->create([
                'day_of_week' => $day,
                'start_time' => $slot['start'],
                'end_time' => $slot['end'],
            ]);
        }
    }

    private function log(string $action, string $details): void
    {
        ActivityLog::create(['user_id' => auth()->id(), 'action' => $action, 'details' => $details]);
    }
}
