<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">Registrar Gol — GOLEADORES</h2>
            <a href="{{ route('goals.index') }}" class="text-xs font-semibold text-teal-700 underline">
                ← Volver a Goleadores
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
                NUEVO GOL DEL TORNEO
            </div>

            <form action="{{ route('goals.store') }}" method="POST" class="p-6 space-y-4 text-sm">
                @csrf

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Partido</label>
                    <select name="game_match_id" required class="w-full border-gray-300 rounded text-sm">
                        <option value="">— Selecciona un partido —</option>
                        @foreach($matches as $match)
                            <option value="{{ $match->id }}">
                                Jornada {{ $match->round }}: {{ $match->homeTeam->name }} vs {{ $match->awayTeam->name }} ({{ $match->scoreboard }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Jugador</label>
                    <select name="player_id" required class="w-full border-gray-300 rounded text-sm">
                        <option value="">— Selecciona un jugador —</option>
                        @foreach($players as $player)
                            <option value="{{ $player->id }}">
                                {{ $player->team->name }} — #{{ $player->number }} {{ $player->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Minuto (Opcional)</label>
                    <input type="number" name="minute" min="1" max="130" value="{{ old('minute') }}"
                           placeholder="Ej. 24" class="w-full border-gray-300 rounded text-sm">
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t">
                    <a href="{{ route('goals.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-xs font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-5 py-2 rounded text-xs font-bold shadow">
                        Guardar Gol
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
