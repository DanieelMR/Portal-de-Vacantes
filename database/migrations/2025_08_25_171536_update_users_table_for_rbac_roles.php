<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Actualizar la tabla users para soportar los nuevos roles RBAC
        Schema::table('users', function (Blueprint $table) {
            // Cambiar el campo rol para aceptar los nuevos valores
            $table->string('rol')->default('EMPRESA')->change();
        });

        // Migrar datos existentes
        DB::table('users')->where('rol', 'admin')->update(['rol' => 'ADMIN']);
        DB::table('users')->where('rol', 'editor')->update(['rol' => 'ADMIN']); // Los editores ahora son admin
        
        // Actualizar emails específicos
        DB::table('users')->where('email', 'admin@cuautla.tecnm.mx')->update(['rol' => 'ADMIN']);
        
        // Migrar usuarios según patrón de email
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $email = strtolower($user->email);
            
            if ($email === 'admin@cuautla.tecnm.mx') {
                DB::table('users')->where('id', $user->id)->update(['rol' => 'ADMIN']);
            } elseif (preg_match('/^\d+@cuautla\.tecnm\.mx$/', $email)) {
                DB::table('users')->where('id', $user->id)->update(['rol' => 'ALUMNO']);
            } elseif (!str_ends_with($email, '@cuautla.tecnm.mx')) {
                DB::table('users')->where('id', $user->id)->update(['rol' => 'EMPRESA']);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir los cambios
        DB::table('users')->where('rol', 'ADMIN')->update(['rol' => 'admin']);
        DB::table('users')->where('rol', 'ALUMNO')->update(['rol' => 'editor']);
        DB::table('users')->where('rol', 'EMPRESA')->update(['rol' => 'editor']);
    }
};
