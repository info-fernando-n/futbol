<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">
                Editar Partido / Resultado — Jornada {{ $match->round }} ({{ $match->homeTeam->name }} vs {{ $match->awayTeam->name }})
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
                REGISTRO DE RESULTADO Y ESTADO DEL PARTIDO
            </div>

            <form action="{{ route('matches.update', $match) }}" method="POST" class="p-6 space-y-4 text-sm">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Jornada</label>
                        <input type="number" name="round" min="1" value="{{ old('round', $match->round) }}" required
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Fecha</label>
                        <input type="date" name="match_date" value="{{ old('match_date', $match->match_date) }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Hora</label>
                        <input type="time" name="match_time" value="{{ old('match_time', $match->match_time ? substr($match->match_time, 0, 5) : '') }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Equipo Local</label>
                        <select name="home_team_id" required class="w-full border-gray-300 rounded text-sm">
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('home_team_id', $match->home_team_id) == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Equipo Visitante</label>
                        <select name="away_team_id" required class="w-full border-gray-300 rounded text-sm">
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}" {{ old('away_team_id', $match->away_team_id) == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded bg-gray-50 border">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Goles Local (Goles L)</label>
                        <input type="number" name="home_goals" id="home_goals" min="0" value="{{ old('home_goals', $match->home_goals) }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Goles Visitante (Goles V)</label>
                        <input type="number" name="away_goals" id="away_goals" min="0" value="{{ old('away_goals', $match->away_goals) }}"
                               class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Estado</label>
                        <select name="status" id="match_status" required class="w-full border-gray-300 rounded text-sm font-semibold">
                            <option value="Pendiente" {{ old('status', $match->status) === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Jugado" {{ old('status', $match->status) === 'Jugado' ? 'selected' : '' }}>Jugado</option>
                            <option value="Aplazado" {{ old('status', $match->status) === 'Aplazado' ? 'selected' : '' }}>Aplazado</option>
                        </select>
                        <p id="status_help" class="text-xs mt-1 text-gray-600">
                            @if($match->status === 'Jugado')
                                Partido disputado: se mostrará en verde y sumará puntos en Clasificación.
                            @elseif($match->status === 'Aplazado')
                                Partido aplazado/cancelado: se mostrará en rojo sin goles.
                            @else
                                Partido aún no disputado.
                            @endif
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Árbitro / Terna Arbitral</label>
                    <select name="referee_id" class="w-full border-gray-300 rounded text-sm">
                        <option value="">-- Sin asignar --</option>
                        @foreach($referees as $referee)
                            <option value="{{ $referee->id }}" {{ old('referee_id', $match->referee_id) == $referee->id ? 'selected' : '' }}>
                                {{ $referee->main_referee }} {{ $referee->assistant_1 ? '(L1: '.$referee->assistant_1.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t">
                    <a href="{{ route('matches.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-xs font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-5 py-2 rounded text-xs font-bold shadow">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const statusSelect = document.getElementById('match_status');
        const homeGoals = document.getElementById('home_goals');
        const awayGoals = document.getElementById('away_goals');
        const statusHelp = document.getElementById('status_help');

        function syncStatusUI() {
            const val = statusSelect.value;
            if (val === 'Jugado') {
                homeGoals.disabled = false;
                awayGoals.disabled = false;
                statusHelp.textContent = 'Partido disputado: fila en verde y actualización automática de puntos.';
            } else if (val === 'Aplazado') {
                homeGoals.value = '';
                awayGoals.value = '';
                homeGoals.disabled = true;
                awayGoals.disabled = true;
                statusHelp.textContent = 'Partido aplazado/cancelado: fila en rojo sin resultado.';
            } else {
                homeGoals.value = '';
                awayGoals.value = '';
                homeGoals.disabled = true;
                awayGoals.disabled = true;
                statusHelp.textContent = 'Partido pendiente por jugarse.';
            }
        }

        statusSelect.addEventListener('change', syncStatusUI);
        syncStatusUI();
    </script>
</x-app-layout>
