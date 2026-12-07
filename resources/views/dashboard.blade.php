<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-900">CLASIFICACIÓN — TORNEO DE FÚTBOL</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Tabla de Posiciones --}}
        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5 text-sm">
                CLASIFICACIÓN — TORNEO DE FÚTBOL
            </div>
            <div style="background-color: #dcfce7; color: #064e3b;" class="text-center italic font-semibold py-1.5 text-xs border-b border-emerald-200">
                Tabla de Posiciones
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #064e3b; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-3 border border-emerald-900 text-center">Pos.</th>
                            <th class="py-2 px-4 border border-emerald-900">Equipo</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">PJ</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">PG</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">PE</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">PP</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">GF</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">GC</th>
                            <th class="py-2 px-2 border border-emerald-900 text-center">DG</th>
                            <th class="py-2 px-3 border border-emerald-900 text-center">PTS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @php
                            $totPj = $standings->sum('pj');
                            $totPg = $standings->sum('pg');
                            $totPe = $standings->sum('pe');
                            $totPp = $standings->sum('pp');
                            $totGf = $standings->sum('gf');
                            $totGc = $standings->sum('gc');
                        @endphp
                        @forelse($standings as $index => $row)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-emerald-50/40' }}">
                                <td class="py-2 px-3 border text-center font-bold text-gray-900">{{ $index + 1 }}</td>
                                <td class="py-2 px-4 border font-semibold text-gray-900">{{ $row['name'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['pj'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['pg'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['pe'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['pp'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['gf'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['gc'] }}</td>
                                <td class="py-2 px-2 border text-center">{{ $row['dg'] }}</td>
                                <td class="py-2 px-3 border text-center font-bold text-emerald-900 bg-emerald-100/70">
                                    {{ $row['pts'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-6 px-4 text-center text-gray-500">
                                    No hay equipos registrados en la clasificación.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($standings->isNotEmpty())
                        <tfoot style="background-color: #0d9488; color: #ffffff;" class="font-bold">
                            <tr>
                                <td class="py-2 px-3 border border-teal-700 text-center"></td>
                                <td class="py-2 px-4 border border-teal-700 text-center">TOTALES</td>
                                <td class="py-2 px-2 border border-teal-700 text-center">{{ $totPj }}</td>
                                <td class="py-2 px-2 border border-teal-700 text-center">{{ $totPg }}</td>
                                <td class="py-2 px-2 border border-teal-700 text-center">{{ $totPe }}</td>
                                <td class="py-2 px-2 border border-teal-700 text-center">{{ $totPp }}</td>
                                <td class="py-2 px-2 border border-teal-700 text-center">{{ $totGf }}</td>
                                <td class="py-2 px-2 border border-teal-700 text-center">{{ $totGc }}</td>
                                <td class="py-2 px-2 border border-teal-700 text-center"></td>
                                <td class="py-2 px-3 border border-teal-700 text-center"></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

        {{-- Tabla de Goleadores del Torneo --}}
        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="font-bold py-2.5 px-4 text-sm">
                TABLA DE GOLEADORES DEL TORNEO
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #0f766e; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-3 border border-teal-800 text-center">Pos.</th>
                            <th class="py-2 px-4 border border-teal-800">Jugador</th>
                            <th class="py-2 px-4 border border-teal-800">Equipo</th>
                            <th class="py-2 px-3 border border-teal-800 text-center">Goles</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($topScorers as $index => $scorer)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-emerald-50/40' }}">
                                <td class="py-2 px-3 border text-center font-bold text-gray-900">{{ $index + 1 }}</td>
                                <td class="py-2 px-4 border font-semibold text-gray-900">{{ $scorer->name }}</td>
                                <td class="py-2 px-4 border text-gray-700">{{ $scorer->team->name ?? '—' }}</td>
                                <td class="py-2 px-3 border text-center font-bold text-teal-700">
                                    {{ $scorer->goals_count }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 px-4 text-center text-gray-500">
                                    No hay goles registrados aún.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
