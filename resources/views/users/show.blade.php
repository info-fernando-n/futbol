{{-- #### B. `resources/views/users/show.blade.php` (*Detalle de Usuario* con colores de `futbol`) blade --}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-emerald-950">Detalle de Usuario</h2>
            <a href="{{ route('users.index') }}" class="text-xs font-semibold text-teal-800 hover:underline">
                ← Volver a Usuarios y Roles
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm rounded-lg border border-emerald-900/20 p-6 space-y-5">
            <div class="flex justify-between items-start border-b border-emerald-100 pb-4">
                <h3 class="text-lg font-bold text-emerald-950">Detalle de Usuario</h3>
                <a href="{{ route('users.edit', $user) }}"
                   style="background-color: #064e3b; color: #ffffff;"
                   class="text-xs font-semibold px-4 py-2 rounded-md shadow-sm hover:opacity-95">
                    Editar / Permisos
                </a>
            </div>

            <div class="space-y-4 text-sm">
                <div>
                    <div class="text-xs text-emerald-800/80 font-medium">Nombre</div>
                    <div class="font-bold text-emerald-950 text-base mt-0.5">{{ $user->name }}</div>
                </div>

                <div>
                    <div class="text-xs text-emerald-800/80 font-medium">Correo</div>
                    <div class="font-semibold text-slate-800 mt-0.5">{{ $user->email }}</div>
                </div>

                <div>
                    <div class="text-xs text-emerald-800/80 font-medium">Rol Asignado</div>
                    <div class="font-bold text-emerald-950 mt-0.5">{{ $user->roles->first()->name ?? 'Sin rol' }}</div>
                </div>

                <div>
                    <div class="text-xs text-emerald-800/80 font-medium mb-2">Permisos Habilitados</div>
                    <div class="flex flex-wrap gap-2">
                        @php $enabledPerms = $user->getAllPermissions()->pluck('name')->unique(); @endphp
                        @forelse($enabledPerms as $perm)
                            <span class="px-3 py-1 rounded bg-emerald-100 text-emerald-950 text-xs font-semibold border border-emerald-200">
                                {{ $perm }}
                            </span>
                        @empty
                            <span class="text-xs text-slate-500 italic">Sin permisos asignados</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-emerald-100">
                <a href="{{ route('users.index') }}"
                   class="inline-block px-4 py-2 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-950 text-xs font-semibold hover:bg-emerald-100">
                    Volver al listado
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
