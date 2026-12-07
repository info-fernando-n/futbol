<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">ÁRBITROS Y GUARDALÍNEAS — TORNEO DE FÚTBOL</h2>
            @role('Administrador')
                <a href="{{ route('referees.create') }}" style="background-color: #064e3b; color: #ffffff;" class="text-xs font-bold px-4 py-2 rounded shadow">
                    + Nueva Terna Arbitral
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
                CUERPO ARBITRAL REGISTRADO
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left border-collapse">
                    <thead style="background-color: #115e59; color: #ffffff;">
                        <tr>
                            <th class="py-2 px-3 border">Árbitro Principal</th>
                            <th class="py-2 px-3 border">Guardalínea 1</th>
                            <th class="py-2 px-3 border">Guardalínea 2</th>
                            <th class="py-2 px-3 border">Teléfono</th>
                            <th class="py-2 px-3 border text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($referees as $referee)
                            <tr>
                                <td class="py-2 px-3 border font-semibold">{{ $referee->main_referee }}</td>
                                <td class="py-2 px-3 border">{{ $referee->assistant_1 ?? '—' }}</td>
                                <td class="py-2 px-3 border">{{ $referee->assistant_2 ?? '—' }}</td>
                                <td class="py-2 px-3 border">{{ $referee->phone ?? '—' }}</td>
                                <td class="py-2 px-3 border text-center">
                                    @role('Administrador')
                                        <form action="{{ route('referees.destroy', $referee) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar terna arbitral?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 underline font-semibold">Eliminar</button>
                                        </form>
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-4 text-center text-gray-600">
                                    No hay árbitros registrados aún. Haz clic en <strong>"+ Nueva Terna Arbitral"</strong> para crear uno.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
