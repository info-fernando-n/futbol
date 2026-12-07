<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-bold text-xl text-gray-900">EQUIPOS PARTICIPANTES — TORNEO DE FÚTBOL</h2>
            @role('Administrador')
                <a href="{{ route('teams.create') }}" style="background-color: #064e3b; color: #ffffff;"
                   class="text-xs font-bold px-4 py-2 rounded shadow">
                    + Nuevo Equipo
                </a>
            @endrole
        </div>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-800 rounded text-xs">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5 text-sm">
                EQUIPOS PARTICIPANTES — TORNEO DE FÚTBOL
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #115e59; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-2 border text-center">Nº</th>
                            <th class="py-2 px-3 border">Equipo</th>
                            <th class="py-2 px-3 border">Ciudad / Club</th>
                            <th class="py-2 px-3 border">Entrenador</th>
                            <th class="py-2 px-3 border">Teléfono</th>
                            <th class="py-2 px-3 border">Color Camiseta</th>
                            <th class="py-2 px-3 border">Observaciones</th>
                            <th class="py-2 px-2 border text-center">Jugadores</th>
                            @role('Administrador')
                                <th class="py-2 px-3 border text-center">Acciones</th>
                            @endrole
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($teams as $index => $team)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-emerald-50/40' }}">
                                <td class="py-2 px-2 border text-center font-bold">{{ $index + 1 }}</td>
                                <td class="py-2 px-3 border font-semibold text-gray-900">{{ $team->name }}</td>
                                <td class="py-2 px-3 border">{{ $team->city ?? '—' }}</td>
                                <td class="py-2 px-3 border">{{ $team->coach ?? '—' }}</td>
                                <td class="py-2 px-3 border">{{ $team->phone ?? '—' }}</td>
                                <td class="py-2 px-3 border">{{ $team->jersey_color ?? '—' }}</td>
                                <td class="py-2 px-3 border">{{ $team->observations ?? '—' }}</td>
                                <td class="py-2 px-2 border text-center font-bold">{{ $team->players_count }}</td>
                                @role('Administrador')
                                    <td class="py-2 px-3 border text-center space-x-2">
                                        <a href="{{ route('teams.edit', $team) }}" class="text-amber-700 underline font-semibold">Editar</a>
                                        <form action="{{ route('teams.destroy', $team) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Eliminar este equipo?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 underline font-semibold">Eliminar</button>
                                        </form>
                                    </td>
                                @endrole
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-6 px-4 text-center text-gray-600">
                                    No hay equipos registrados todavía.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
