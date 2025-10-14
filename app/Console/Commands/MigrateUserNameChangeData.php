<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateUserNameChangeData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:name-change-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrar datos de cambio de nombre de usuarios del sistema anterior al nuevo (30 días)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando migración de datos de cambio de nombre...');
        
        // Como ya ejecutamos la migración que elimina los campos antiguos,
        // simplemente inicializamos todos los usuarios sin last_name_change
        $users = \App\Models\User::whereNull('last_name_change')->get();
        
        $this->info("Encontrados {$users->count()} usuarios para inicializar.");
        
        foreach ($users as $user) {
            // Para usuarios existentes, asumir que nunca han cambiado el nombre
            // por lo que pueden cambiar inmediatamente
            $user->update(['last_name_change' => null]);
        }
        
        $this->info('✅ Migración completada exitosamente.');
        $this->info('Todos los usuarios pueden ahora cambiar su nombre, y luego tendrán que esperar 30 días para el siguiente cambio.');
        
        return 0;
    }
}
