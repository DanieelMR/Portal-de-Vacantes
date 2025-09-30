<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CheckAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'debug:admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug admin user role and permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $admin = User::where('email', 'admin@cuautla.tecnm.mx')->first();
        
        if (!$admin) {
            $this->error('Admin user not found!');
            return;
        }
        
        $this->info('=== ADMIN USER DEBUG ===');
        $this->info('Email: ' . $admin->email);
        $this->info('Name: ' . $admin->name);
        $this->info('Role in DB: "' . $admin->rol . '"');
        $this->info('Role constant: "' . User::ROLE_ADMIN . '"');
        $this->info('Match: ' . ($admin->rol === User::ROLE_ADMIN ? 'YES' : 'NO'));
        $this->info('isAdmin(): ' . ($admin->isAdmin() ? 'YES' : 'NO'));
        $this->info('Password set: ' . ($admin->password ? 'YES' : 'NO'));
        
        // Check all role constants
        $this->info('=== ROLE CONSTANTS ===');
        $this->info('ROLE_ADMIN: "' . User::ROLE_ADMIN . '"');
        $this->info('ROLE_ALUMNO: "' . User::ROLE_ALUMNO . '"');
        $this->info('ROLE_EMPRESA: "' . User::ROLE_EMPRESA . '"');
    }
}
