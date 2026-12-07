<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-bold text-xl text-gray-900">CALENDARIO DE PARTIDOS — TORNEO DE FÚTBOL</h2>
            <div class="flex gap-2">
                @role('Administrador')
                    <form action="{{ route('fixture.generate') }}" method="POST" onsubmit="return confirm('¿Generar fixture todos contra todos (ida y vuelta)?')">
                        @csrf
                        <input type="hidden" name="reset" value="1">
                        <button type="submit" style="background-color: #0f766e; color: #ffffff;" class="text-xs font-bold px-4 py-2 rounded shadow">
                            Generar Fixture (Ida y Vuelta)
                        </button>
                    </form>
                @endrole
                @can('registrar resultados')
                    <a href="{{ route('matches.create') }}" style="background-color: #064e3b; color: #ffffff;" class="text-xs font-bold px-4 py-2 rounded shadow">
                        + Nuevo Partido
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-800 rounded text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-800 rounded text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5">
                CALENDARIO DE PARTIDOS — TORNEO DE FÚTBOL
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-center border-collapse">
                    <thead style="background-color: #115e59; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-2 border">Jornada</th>
                            <th class="py-2 px-2 border">Fecha</th>
                            <th class="py-2 px-2 border">Hora</th>
                            <th class="py-2 px-3 border text-left">Equipo Local</th>
                            <th class="py-2 px-2 border">Goles L</th>
                            <th class="py-2 px-2 border">Goles V</th>
                            <th class="py-2 px-3 border text-left">Equipo Visitante</th>
                            <th class="py-2 px-2 border">Estado</th>
                            <th class="py-2 px-2 border">Marcador</th>
                            <th class="py-2 px-2 border">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matches as $match)
                            @php
                                $rowStyle = match($match->status) {
                                    'Jugado' => 'background-color: #dcfce7;',
                                    'Aplazado' => 'background-color: #fee2e2;',
                                    'Pendiente' => 'background-color: #fef9c3;',
                                    default => 'background-color: #ffffff;',
                                };
                            @endphp
                            <tr style="{{ $rowStyle }}" class="border-b">
                                <td class="py-2 px-2 border font-semibold">{{ $match->round }}</td>
                                <td class="py-2 px-2 border">{{ $match->match_date ?? 'Por definir' }}</td>
                                <td class="py-2 px-2 border">{{ $match->match_time ? substr($match->match_time, 0, 5) : '--:--' }}</td>
                                <td class="py-2 px-3 border text-left font-semibold">{{ $match->homeTeam->name }}</td>
                                <td class="py-2 px-2 border font-bold">{{ $match->home_goals ?? '' }}</td>
                                <td class="py-2 px-2 border font-bold">{{ $match->away_goals ?? '' }}</td>
                                <td class="py-2 px-3 border text-left font-semibold">{{ $match->awayTeam->name }}</td>
                                <td class="py-2 px-2 border font-medium">{{ $match->status }}</td>
                                <td class="py-2 px-2 border font-bold text-gray-800">{{ $match->scoreboard }}</td>
                                <td class="py-2 px-2 border space-x-2">
                                    <a href="{{ route('matches.show', $match) }}" class="text-teal-700 underline font-semibold">Acta</a>
                                    @can('registrar resultados')
                                        <a href="{{ route('matches.edit', $match) }}" class="text-amber-700 underline font-semibold">Resultado</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-6 px-4 text-center text-gray-600">
                                    No hay partidos programados todavía. Haz clic en <strong>"Generar Fixture (Ida y Vuelta)"</strong> para crear las jornadas automáticamente.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
