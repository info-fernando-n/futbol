<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">Registrar Jugador</h2>
            <a href="{{ route('players.index') }}" class="text-xs font-semibold text-teal-700 underline">
                ← Volver a Jugadores
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-800 rounded text-xs">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5 text-sm">
                NUEVO JUGADOR
            </div>

            <form action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-sm">
                @csrf

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Equipo</label>
                    <select name="team_id" required class="w-full border-gray-300 rounded text-sm">
                        <option value="">— Selecciona un equipo —</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team_id') == $team->id ? 'selected' : '' }}>
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block font-semibold text-gray-700 mb-1">Nombre del Jugador</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               placeholder="Ej. Pedro López" class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Dorsal (#)</label>
                        <input type="number" name="number" min="1" max="99" value="{{ old('number', 9) }}" required
                               class="w-full border-gray-300 rounded text-sm">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Posición</label>
                    <select name="position" required class="w-full border-gray-300 rounded text-sm">
                        @foreach(['Portero', 'Defensa', 'Mediocampista', 'Delantero'] as $pos)
                            <option value="{{ $pos }}" {{ old('position') === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Foto Individual (Opcional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-xs">
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t">
                    <a href="{{ route('players.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-xs font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-5 py-2 rounded text-xs font-bold shadow">
                        Guardar Jugador
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
