<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\Bill;
use App\Models\DoctorPayout;
use App\Models\LabReport;
use App\Models\Visit;

class StaffController extends Controller
{
    public const ROLES = ['admin', 'reception', 'doctor', 'lab', 'pharmacy'];

    public function index()
    {
        return view('Admin.staff.index', [
            'users' => User::with('doctor')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('Admin.staff.form', [
            'staff' => new User(['role' => 'reception', 'active' => true]),
            'doctors' => Doctor::orderBy('name')->get(),
            'roles' => self::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(self::ROLES)],
            'doctor_id' => ['nullable', 'exists:doctors,id', Rule::unique('users', 'doctor_id')],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $data['doctor_id'] = $this->doctorFor($data);
        $data['active'] = true;

        $user = User::create($data);

        $this->log('staff.created', "{$user->name} ({$user->email}) as {$user->role}");

        return redirect()->route('staff.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('Admin.staff.form', [
            'staff' => $user,
            'doctors' => Doctor::orderBy('name')->get(),
            'roles' => self::ROLES,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $isSelf = $user->is($request->user());

        // Admins cannot demote or deactivate themselves (prevents locking everyone out).
        if ($isSelf) {
            $request->merge(['role' => 'admin']);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(self::ROLES)],
            'doctor_id' => ['nullable', 'exists:doctors,id', Rule::unique('users', 'doctor_id')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $data['doctor_id'] = $this->doctorFor($data);
        $data['active'] = $isSelf ? true : $request->boolean('active');

        $changes = [];
        if ($user->role !== $data['role']) {
            $changes[] = "role {$user->role} -> {$data['role']}";
        }
        if ($user->active !== $data['active']) {
            $changes[] = $data['active'] ? 'activated' : 'deactivated';
        }
        if (! empty($data['password'])) {
            $changes[] = 'password reset';
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        // Force re-login when access changed (requires the default database session driver).
        if ($changes && ! $isSelf) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        if ($changes) {
            $this->log('staff.updated', "{$user->name}: " . implode(', ', $changes));
        }

        return redirect()->route('staff.index')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }

        $hasHistory = Visit::where('created_by', $user->id)->orWhere('cancelled_by', $user->id)->exists()
            || Bill::where('created_by', $user->id)->orWhere('cancelled_by', $user->id)->exists()
            || LabReport::where('written_by', $user->id)->exists()
            || DoctorPayout::where('paid_by', $user->id)->exists();

        if ($hasHistory) {
            return back()->withErrors([
                'delete' => "{$user->name} has recorded work (tokens, bills or reports) and cannot be deleted. Untick Active instead.",
            ]);
        }

        DB::table('sessions')->where('user_id', $user->id)->delete();

        $details = "{$user->name} ({$user->email}) as {$user->role}";
        $user->delete();

        $this->log('staff.deleted', $details);

        return redirect()->route('staff.index')->with('success', 'User deleted.');
    }

    private function doctorFor(array $data): ?int
    {
        if ($data['role'] === 'doctor' && empty($data['doctor_id'])) {
            throw ValidationException::withMessages([
                'doctor_id' => 'Choose which doctor this login belongs to.',
            ]);
        }

        // Only doctors (and an admin who is also a doctor) are linked to a doctor record.
        return in_array($data['role'], ['doctor', 'admin'], true) ? ($data['doctor_id'] ?? null) : null;
    }

    private function log(string $action, string $details): void
    {
        ActivityLog::create(['user_id' => auth()->id(), 'action' => $action, 'details' => $details]);
    }
}
