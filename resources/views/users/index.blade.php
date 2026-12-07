<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-emerald-950 leading-tight">
                    Administración de Usuarios, Roles y Permisos
                </h2>
                <p class="text-sm text-emerald-800/80 mt-0.5">
                    Configura accesos de Solo ver (Integrante), Resultados y acta (Capita) o Control total (Administrador) por usuario.
                </p>
            </div>
            <a href="{{ route('users.create') }}"
               style="background-color: #064e3b; color: #ffffff;"
               class="text-xs font-semibold px-4 py-2.5 rounded-md shadow-sm hover:opacity-95">
                + Nuevo Usuario
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-300 text-emerald-900 rounded text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 bg-red-50 border border-red-300 text-red-900 rounded text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg overflow-hidden border border-emerald-900/20">
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #064e3b; color: #ffffff;">
                        <tr>
                            <th class="py-3 px-4 font-semibold">Nombre</th>
                            <th class="py-3 px-4 font-semibold">Correo</th>
                            <th class="py-3 px-4 font-semibold text-center">Nivel / Rol</th>
                            <th class="py-3 px-4 font-semibold">Permisos Activos</th>
                            <th class="py-3 px-4 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-100">
                        @foreach($users as $user)
                            @php
                                $roleName = $user->roles->first()->name ?? 'Sin rol';
                                $roleSubtitle = match($roleName) {
                                    'Administrador' => 'Control total',
                                    'Capita' => 'Resultados y acta',
                                    'Integrante' => 'Solo ver',
                                    default => '',
                                };
                                $activePerms = $user->getAllPermissions()->pluck('name')->unique()->values();
                            @endphp
                            <tr class="hover:bg-emerald-50/40 align-middle">
                                <td class="py-4 px-4 font-semibold text-emerald-950 w-40">
                                    {{ $user->name }}
                                </td>
                                <td class="py-4 px-4 text-slate-700">
                                    {{ $user->email }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="inline-block px-3 py-1.5 rounded-xl border border-emerald-700/30 bg-emerald-50/70 text-emerald-950 font-semibold leading-snug">
                                        {{ $roleName }}@if($roleSubtitle)<br>({{ $roleSubtitle }})@endif
                                    </span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse($activePerms as $perm)
                                            <span class="px-2.5 py-1 rounded bg-emerald-100/70 text-emerald-950 font-medium border border-emerald-200">
                                                {{ $perm }}
                                            </span>
                                        @empty
                                            <span class="text-slate-400 italic">Permisos no asignados</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap space-x-2 font-medium">
                                    <a href="{{ route('users.show', $user) }}" class="text-teal-700 hover:underline font-semibold">Ver</a>
                                    <a href="{{ route('users.edit', $user) }}" class="text-amber-700 hover:underline font-semibold">Editar / Permisos</a>
                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline font-semibold">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
