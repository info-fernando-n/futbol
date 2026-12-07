<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-bold text-lg text-gray-900">
                Acta Oficial Jornada {{ $match->round }}: {{ $match->homeTeam->name }} vs {{ $match->awayTeam->name }}
            </h2>
            <div class="flex gap-2">
            @can('registrar resultados')
                <a href="{{ route('matches.edit', $match) }}" class="bg-amber-600 text-white text-xs font-bold px-3 py-1.5 rounded">
                    Editar Resultado / Árbitro
                </a>
            @endcan
                <button onclick="window.print()" style="background-color: #064e3b; color: #ffffff;" class="text-xs font-bold px-3 py-1.5 rounded">
                    Imprimir Acta
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('lineup_success'))
            <div class="p-4 bg-emerald-50 border border-emerald-400 text-emerald-950 rounded-lg text-xs font-semibold shadow-sm">
                {{ session('lineup_success') }}
            </div>
        @endif

        @if(session('success'))
            <div class="p-3 bg-green-100 border border-green-400 text-green-800 rounded text-xs">
                {{ session('success') }}
            </div>
        @endif

        <!-- Datos Generales y Terna Arbitral -->
        <div class="bg-white p-4 rounded shadow border grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div><strong>Marcador:</strong> {{ $match->scoreboard }} ({{ $match->status }})</div>
            <div><strong>Fecha / Hora:</strong> {{ $match->match_date ?? 'Por definir' }} {{ $match->match_time ? substr($match->match_time, 0, 5) : '--:--' }}</div>
            <div>
                <strong>Árbitro Principal:</strong>
                @if($match->referee)
                    {{ $match->referee->main_referee }}
                    @if($match->referee->assistant_1 || $match->referee->assistant_2)
                        <span class="text-xs text-gray-600 block">
                            Guardalíneas: {{ $match->referee->assistant_1 ?? '-' }} / {{ $match->referee->assistant_2 ?? '-' }}
                        </span>
                    @endif
                @else
                    No asignado (<a href="{{ route('matches.edit', $match) }}" class="text-teal-700 underline text-xs">Asignar</a>)
                @endif
            </div>
        </div>

        <!-- Alineaciones: Plantel Completo, Titulares y Reservas -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach([$match->homeTeam, $match->awayTeam] as $team)
                @php
                    $titularesIds = $match->lineups->where('team_id', $team->id)->where('role_type', 'Titular')->pluck('player_id')->toArray();
                    $reservasIds = $match->lineups->where('team_id', $team->id)->where('role_type', 'Reserva')->pluck('player_id')->toArray();
                @endphp
                <div class="bg-white p-4 rounded shadow border">
                    <h3 class="font-bold text-emerald-950 border-b pb-2 mb-3">
                        Plantel y Alineación: {{ $team->name }}
                    </h3>

                    @if($team->players->isEmpty())
                        <p class="text-xs text-gray-500 mb-3">
                            Este equipo no tiene jugadores registrados aún.
                        @role('Administrador')
                            <a href="{{ route('players.create') }}" class="text-teal-700 underline font-semibold">+ Registrar Jugador</a>
                        @endrole
                        </p>
                    @else
                        <form action="{{ route('matches.lineup', $match) }}" method="POST">
                            @csrf
                            <input type="hidden" name="team_id" value="{{ $team->id }}">
                            <table class="min-w-full text-xs mb-3 border-collapse">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="p-1.5 border text-left">#</th>
                                        <th class="p-1.5 border text-left">Jugador (Plantel Completo)</th>
                                        <th class="p-1.5 border text-center">Titular</th>
                                        <th class="p-1.5 border text-center">Reserva</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($team->players as $player)
                                        <tr>
                                            <td class="p-1.5 border font-bold">{{ $player->number }}</td>
                                            <td class="p-1.5 border">{{ $player->name }} ({{ $player->position }})</td>
                                            <td class="p-1.5 border text-center">
                                                <input type="checkbox" name="titulares[]" value="{{ $player->id }}"
                                                       {{ in_array($player->id, $titularesIds) ? 'checked' : '' }}>
                                            </td>
                                            <td class="p-1.5 border text-center">
                                                <input type="checkbox" name="reservas[]" value="{{ $player->id }}"
                                                       {{ in_array($player->id, $reservasIds) ? 'checked' : '' }}>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @can('gestionar alineaciones')
                                <button type="submit" style="background-color: #0f766e; color: #ffffff;" class="text-xs font-bold px-4 py-1.5 rounded shadow">
                                    Guardar Alineación
                                </button>
                            @endcan
                        </form>

                        <div class="mt-4 pt-3 border-t text-xs space-y-1">
                            <div><strong>Titulares ({{ count($titularesIds) }}):</strong>
                                {{ $team->players->whereIn('id', $titularesIds)->pluck('name')->implode(', ') ?: 'Ninguno seleccionado' }}
                            </div>
                            <div><strong>Reservas ({{ count($reservasIds) }}):</strong>
                                {{ $team->players->whereIn('id', $reservasIds)->pluck('name')->implode(', ') ?: 'Ninguno seleccionado' }}
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Registro de Goles del Partido -->
        @can('registrar resultados')
            <div class="bg-white p-4 rounded shadow border">
                <h3 class="font-bold text-emerald-950 mb-3">Registrar Gol en el Partido</h3>
                <form action="{{ route('goals.store') }}" method="POST" class="flex flex-wrap gap-3 items-end text-xs">
                    @csrf
                    <input type="hidden" name="game_match_id" value="{{ $match->id }}">
                    <div>
                        <label class="block font-semibold mb-1">Jugador</label>
                        <select name="player_id" class="border-gray-300 rounded text-xs">
                            @foreach($match->homeTeam->players->merge($match->awayTeam->players) as $p)
                                <option value="{{ $p->id }}">{{ $p->team->name }} - #{{ $p->number }} {{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1">Minuto</label>
                        <input type="number" name="minute" min="1" max="130" class="border-gray-300 rounded text-xs w-20">
                    </div>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-4 py-2 rounded font-bold">
                        + Añadir Gol
                    </button>
                </form>

                @if($match->goals->isNotEmpty())
                    <ul class="mt-3 text-xs list-disc list-inside text-gray-700">
                        @foreach($match->goals as $g)
                            <li>{{ $g->player->name }} ({{ $g->player->team->name }}) — {{ $g->minute ? $g->minute . "'" : 'Sin minuto' }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endcan
    </div>
</x-app-layout>
