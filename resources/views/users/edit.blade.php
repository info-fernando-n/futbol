{{-- C. `resources/views/users/edit.blade.php` (*Editar Usuario y Permisos* + Botón **Actualizar Permisos**) blade--}}
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-emerald-950">Editar Usuario y Permisos: {{ $user->name }}</h2>
            <a href="{{ route('users.index') }}" class="text-xs font-semibold text-teal-800 hover:underline">
                ← Volver a Usuarios y Roles
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-300 text-red-900 rounded text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-lg border border-emerald-900/20 p-6">
            <h3 class="text-lg font-bold text-emerald-950 mb-5">Editar Usuario y Permisos: {{ $user->name }}</h3>

            <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-5 text-sm">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold text-emerald-950 mb-1.5">Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full border-emerald-900/30 rounded-md text-sm focus:border-teal-700 focus:ring-teal-700">
                    </div>
                    <div>
                        <label class="block font-semibold text-emerald-950 mb-1.5">Correo Electrónico</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full border-emerald-900/30 rounded-md text-sm focus:border-teal-700 focus:ring-teal-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block font-semibold text-emerald-950 mb-1.5">Nueva Contraseña (Opcional)</label>
                        <input type="password" name="password"
                               class="w-full border-emerald-900/30 rounded-md text-sm focus:border-teal-700 focus:ring-teal-700">
                    </div>
                    <div>
                        <label class="block font-semibold text-emerald-950 mb-1.5">Confirmar Nueva Contraseña</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border-emerald-900/30 rounded-md text-sm focus:border-teal-700 focus:ring-teal-700">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-emerald-950 mb-1.5">Rol del Usuario</label>
                    <select name="role" id="role_select" onchange="applyPreset(this.value)" required
                            class="w-full border-emerald-900/30 rounded-md text-sm focus:border-teal-700 focus:ring-teal-700">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $user->roles->first()->name ?? '') === $role->name ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="p-4 rounded-md border border-emerald-900/20 bg-emerald-50/50 space-y-2">
                    <div class="text-xs font-semibold text-emerald-950">Aplicar nivel rápido:</div>
                    <div class="flex flex-wrap gap-2 text-xs font-medium">
                        <button type="button" onclick="applyPreset('Jugador')"
                                class="px-3 py-1.5 rounded border border-emerald-700/30 bg-white text-emerald-950 hover:bg-emerald-100/60">
                            Solo ver (Jugador)
                        </button>
                        <button type="button" onclick="applyPreset('Capita')"
                                class="px-3 py-1.5 rounded border border-teal-700/40 bg-teal-50 text-teal-950 hover:bg-teal-100">
                            Solo ver (Capitan)
                        </button>
                        <button type="button" onclick="applyPreset('Administrador')"
                                class="px-3 py-1.5 rounded border border-emerald-900/40 bg-emerald-900/10 text-emerald-950 hover:bg-emerald-900/20">
                            Control total (Administrador)
                        </button>
                    </div>
                </div>

                @php
                    $currentPerms = old('permissions', $user->getAllPermissions()->pluck('name')->toArray());
                @endphp

                <div>
                    <label class="block font-semibold text-emerald-950 mb-2">Permisos Efectivos</label>
                    <div class="p-4 rounded-md border border-emerald-900/20 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 text-xs">
                        @foreach($permissions as $permission)
                            <label class="inline-flex items-center gap-2 text-slate-800 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                       class="perm-checkbox rounded border-emerald-900/40 text-teal-700 focus:ring-teal-700"
                                       {{ in_array($permission->name, $currentPerms) ? 'checked' : '' }}>
                                <span>{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('users.index') }}"
                       class="px-4 py-2 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-950 text-xs font-semibold hover:bg-emerald-100">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;"
                            class="px-5 py-2 rounded-md text-xs font-semibold shadow-sm hover:opacity-95">
                        Actualizar Permisos
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const presets = {
            'Jugador': ['ver dashboard', 'ver equipos', 'ver jugadores', 'ver arbitros', 'ver calendario', 'ver goleadores', 'ver galeria'],
            'Capitan': ['ver dashboard', 'ver equipos', 'ver jugadores', 'gestionar jugadores', 'ver arbitros', 'ver calendario', 'gestionar alineaciones', 'ver goleadores', 'ver galeria'],
            'Administrador': @json($permissions->pluck('name')->toArray())
        };

        function applyPreset(roleName) {
            const select = document.getElementById('role_select');
            if (select) {
                select.value = roleName;
            }
            const allowed = presets[roleName] || [];
            document.querySelectorAll('.perm-checkbox').forEach(cb => {
                cb.checked = allowed.includes(cb.value);
            });
        }
    </script>
</x-app-layout>


