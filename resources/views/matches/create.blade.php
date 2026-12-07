<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">
                Nuevo Partido — CALENDARIO DE PARTIDOS
            </h2>
            <a href="{{ route('matches.index') }}" class="text-xs font-semibold text-teal-700 underline">
                ← Volver al Calendario
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-800 rounded text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5 text-sm">
                REGISTRO DE NUEVO PARTIDO
            </div>

            <form action="{{ route('matches.store') }}" method="POST" class="p-6 space-y-4 text-sm">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Jornada</label>
                        <input type="number" name="round" min="1" value="{{ old('round', 1) }}" required
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Modalidad</label>
                        <select name="leg" required class="w-full border-gray-300 rounded text-sm">
                            <option value="ida" {{ old('leg') === 'ida' ? 'selected' : '' }}>Ida</option>
                            <option value="vuelta" {{ old('leg') === 'vuelta' ? 'selected' : '' }}>Vuelta</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Fecha</label>
                        <input type="date" name="match_date" value="{{ old('match_date') }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Hora</label>
                        <input type="time" name="match_time" value="{{ old('match_time') }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Equipo Local</label>
                        <select name="home_team_id" required class="w-full border-gray-300 rounded text-sm">
                            <option value="">— Selecciona Local —</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('home_team_id') == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Equipo Visitante</label>
                        <select name="away_team_id" required class="w-full border-gray-300 rounded text-sm">
                            <option value="">— Selecciona Visitante —</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('away_team_id') == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Goles Local (Goles L)</label>
                        <input type="number" name="home_goals" min="0" value="{{ old('home_goals') }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Goles Visitante (Goles V)</label>
                        <input type="number" name="away_goals" min="0" value="{{ old('away_goals') }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Estado</label>
                        <select name="status" required class="w-full border-gray-300 rounded text-sm">
                            @foreach(['Pendiente', 'Jugado', 'Aplazado'] as $st)
                                <option value="{{ $st }}" {{ old('status', 'Pendiente') === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Árbitro Principal</label>
                        <select name="referee_id" class="w-full border-gray-300 rounded text-sm">
                            <option value="">— Sin asignar —</option>
                            @foreach($referees as $ref)
                                <option value="{{ $ref->id }}" {{ old('referee_id') == $ref->id ? 'selected' : '' }}>
                                    {{ $ref->main_referee }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t">
                    <a href="{{ route('matches.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-xs font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-5 py-2 rounded text-xs font-bold shadow">
                        Guardar Partido
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
