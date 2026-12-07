<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">JUGADORES — TORNEO DE FÚTBOL</h2>
            @can('gestionar jugadores')
                <a href="{{ route('players.create') }}" style="background-color: #064e3b; color: #ffffff;" class="text-xs font-bold px-4 py-2 rounded shadow">
                    + Nuevo Jugador
                </a>
            @endcan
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
                PLANTEL DE JUGADORES POR EQUIPO
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #115e59; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-3 border">Equipo</th>
                            <th class="py-2 px-2 border text-center">#</th>
                            <th class="py-2 px-3 border">Jugador</th>
                            <th class="py-2 px-3 border">Posición</th>
                            <th class="py-2 px-2 border text-center">Goles</th>
                            <th class="py-2 px-3 border text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($players as $player)
                            <tr>
                                <td class="py-2 px-3 border font-semibold">{{ $player->team->name }}</td>
                                <td class="py-2 px-2 border text-center font-bold">{{ $player->number }}</td>
                                <td class="py-2 px-3 border">{{ $player->name }}</td>
                                <td class="py-2 px-3 border">{{ $player->position }}</td>
                                <td class="py-2 px-2 border text-center font-bold">{{ $player->goals_count }}</td>
                                <td class="py-2 px-3 border text-center">
                                    @role('Administrador')
                                        <form action="{{ route('players.destroy', $player) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar jugador?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 underline font-semibold">Eliminar</button>
                                        </form>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 px-4 text-center text-gray-600">
                                    No hay jugadores registrados aún. Haz clic en <strong>"+ Nuevo Jugador"</strong> para agregar futbolistas a cada equipo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
