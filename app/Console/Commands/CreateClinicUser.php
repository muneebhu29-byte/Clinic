<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Console\Command;

class CreateClinicUser extends Command
{
    protected $signature = 'clinic:user';

    protected $description = 'Create a clinic staff user';

    public function handle(): int
    {
        $name = $this->ask('Name');
        $email = $this->ask('Email');
        $role = $this->choice('Role', ['admin', 'reception', 'doctor', 'lab', 'pharmacy'], 1);
        $password = $this->secret('Password (at least 8 characters)');

        if (! $name || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
            $this->error('A name, a valid email and a password of 8+ characters are required.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('This email already exists.');

            return self::FAILURE;
        }

        $doctorId = null;

        // Required for doctors; for admins only if they are also a doctor (e.g. Dr. Ehsan)
        if ($role === 'doctor' || ($role === 'admin' && $this->confirm('Is this user also a doctor?', false))) {
            $doctors = Doctor::orderBy('id')->pluck('name', 'id')->all();
            $picked = $this->choice('Which doctor?', array_values($doctors));
            $doctorId = array_search($picked, $doctors, true);
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'doctor_id' => $doctorId,
        ]);

        $this->info("{$role} user created.");

        return self::SUCCESS;
    }
}