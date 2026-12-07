<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-bold text-xl text-gray-900">GOLEADORES — TORNEO DE FÚTBOL</h2>
            @can('registrar resultados')
                <a href="{{ route('goals.create') }}" style="background-color: #064e3b; color: #ffffff;"
                   class="text-xs font-bold px-4 py-2 rounded shadow">
                    + Añadir Gol
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-3 bg-green-100 border border-green-400 text-green-800 rounded text-xs">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5 text-sm">
                TABLA DE POSICIONES DE GOLEADORES
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #115e59; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-2 border text-center">Pos.</th>
                            <th class="py-2 px-3 border">Jugador</th>
                            <th class="py-2 px-3 border">Equipo</th>
                            <th class="py-2 px-2 border text-center">Dorsal</th>
                            <th class="py-2 px-3 border">Posición</th>
                            <th class="py-2 px-2 border text-center">Goles</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($scorers as $index => $scorer)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-emerald-50/40' }}">
                                <td class="py-2 px-2 border text-center font-bold">{{ $index + 1 }}</td>
                                <td class="py-2 px-3 border font-semibold text-gray-900">{{ $scorer->name }}</td>
                                <td class="py-2 px-3 border">{{ $scorer->team->name }}</td>
                                <td class="py-2 px-2 border text-center">{{ $scorer->number }}</td>
                                <td class="py-2 px-3 border">{{ $scorer->position }}</td>
                                <td class="py-2 px-2 border text-center font-bold text-emerald-900 bg-emerald-100/60">
                                    {{ $scorer->goals_count }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 px-4 text-center text-gray-600">
                                    No hay jugadores o goles registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
