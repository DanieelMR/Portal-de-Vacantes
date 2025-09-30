<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FixAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix admin user credentials and role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $admin = User::where('email', 'admin@cuautla.tecnm.mx')->first();
        
        if ($admin) {
            $admin->update([
                'password' => Hash::make('admin123'),
                'rol' => User::ROLE_ADMIN,
                'name' => 'Administrador del Sistema'
            ]);
            $this->info('Admin user updated successfully!');
            $this->info('Email: admin@cuautla.tecnm.mx');
            $this->info('Password: admin123');
            $this->info('Role: ' . $admin->rol);
        } else {
            User::create([
                'email' => 'admin@cuautla.tecnm.mx',
                'name' => 'Administrador del Sistema',
                'password' => Hash::make('admin123'),
                'rol' => User::ROLE_ADMIN
            ]);
            $this->info('Admin user created successfully!');
            $this->info('Email: admin@cuautla.tecnm.mx');
            $this->info('Password: admin123');
        }
    }
}
