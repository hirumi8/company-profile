<?php
use App\Models\AdminUser;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('admin:create', function () {
    $name = $this->ask('Nama admin');
    $email = $this->ask('Email admin');
    $password = $this->secret('Password admin (minimal 12 karakter)');

    $validator = Validator::make(
        ['name' => $name, 'email' => $email, 'password' => $password],
        [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:admin_users,email'],
            'password' => ['required', 'string', 'min:12'],
        ],
    );

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return self::FAILURE;
    }

    AdminUser::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
    ]);

    $this->info('Akun admin berhasil dibuat.');

    return self::SUCCESS;
})->purpose('Create an administrator account interactively');
