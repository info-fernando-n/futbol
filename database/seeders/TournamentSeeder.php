<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $readPerms = [
            'ver dashboard',
            'ver equipos',
            'ver jugadores',
            'ver arbitros',
            'ver calendario',
            'ver goleadores',
            'ver galeria',
        ];

        $adminOnlyPerms = [
            'gestionar equipos',
            'gestionar jugadores',
            'gestionar arbitros',
            'generar fixture',
            'registrar resultados',
            'gestionar alineaciones',
            'gestionar galeria',
            'gestionar usuarios',
        ];

        $allPerms = array_merge($readPerms, $adminOnlyPerms);

        foreach ($allPerms as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Administrador']);
        $adminRole->syncPermissions($allPerms);

        $capitanRole = Role::firstOrCreate(['name' => 'Capitan']);
        $capitanRole->syncPermissions($readPerms);

        $jugadorRole = Role::firstOrCreate(['name' => 'Jugador']);
        $jugadorRole->syncPermissions($readPerms);

        // Migrar usuarios si existían roles anteriores antes de eliminarlos
        User::role('Planillero')->get()->each(fn ($u) => $u->syncRoles([$capitanRole]));
        User::role('Consulta')->get()->each(fn ($u) => $u->syncRoles([$jugadorRole]));
        Role::whereIn('name', ['Planillero', 'Consulta'])->delete();

        $admin = User::firstOrCreate(
            ['email' => 'admin@futbol.test'],
            ['name' => 'Administrador Torneo', 'password' => Hash::make('password')]
        );
        $admin->syncRoles([$adminRole]);

        $teams = [
            ['name' => 'CD San Miguel', 'city' => 'Madrid', 'coach' => 'Carlos Ruiz', 'phone' => '612 345 678', 'jersey_color' => 'Azul y blanco', 'observations' => 'Capitán: Pedro López'],
            ['name' => 'Atlético Barrio Alto', 'city' => 'Madrid', 'coach' => 'Miguel Torres', 'phone' => '623 456 789', 'jersey_color' => 'Rojo y blanco', 'observations' => null],
            ['name' => 'Unión Deportiva Valle', 'city' => 'Alcalá', 'coach' => 'Sergio Martín', 'phone' => '634 567 890', 'jersey_color' => 'Verde', 'observations' => null],
            ['name' => 'Escuela Municipal Río', 'city' => 'Getafe', 'coach' => 'Ana García', 'phone' => '645 678 901', 'jersey_color' => 'Amarillo', 'observations' => 'Equipo juvenil'],
            ['name' => 'Club Deportivo Las Torres', 'city' => 'Leganés', 'coach' => 'Javier Sanz', 'phone' => '656 789 012', 'jersey_color' => 'Naranja', 'observations' => null],
            ['name' => 'Peña Futbolera La Plaza', 'city' => 'Fuenlabrada', 'coach' => 'Roberto Díaz', 'phone' => '667 890 123', 'jersey_color' => 'Blanco y negro', 'observations' => null],
            ['name' => 'Juventud Norte', 'city' => 'Alcobendas', 'coach' => 'Fernando Gil', 'phone' => '678 901 234', 'jersey_color' => 'Rojo', 'observations' => null],
            ['name' => 'CF Los Pinos', 'city' => 'Pozuelo', 'coach' => 'Laura Jiménez', 'phone' => '689 012 345', 'jersey_color' => 'Verde oscuro', 'observations' => 'Campeón edición anterior'],
        ];

        foreach ($teams as $team) {
            Team::firstOrCreate(['name' => $team['name']], $team);
        }
    }
}
