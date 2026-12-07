<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">Subir Fotografía a la Galería</h2>
            <a href="{{ route('galleries.index') }}" class="text-xs font-semibold text-teal-700 underline">
                ← Volver a Galería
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
                NUEVA FOTO (JUGADOR / EQUIPO / PARTIDO)
            </div>

            <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-sm">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Categoría</label>
                        <select name="category" required class="w-full border-gray-300 rounded text-sm">
                            <option value="Jugador" {{ old('category') === 'Jugador' ? 'selected' : '' }}>Jugador (Individual)</option>
                            <option value="Equipo" {{ old('category') === 'Equipo' ? 'selected' : '' }}>Equipo</option>
                            <option value="Partido" {{ old('category') === 'Partido' ? 'selected' : '' }}>Partido</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Título / Descripción</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                               placeholder="Ej. Gol inaugural o Plantel Jornada 1" class="w-full border-gray-300 rounded text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Equipo (Opcional)</label>
                        <select name="team_id" class="w-full border-gray-300 rounded text-sm">
                            <option value="">— Ninguno —</option>
                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Jugador (Opcional)</label>
                        <select name="player_id" class="w-full border-gray-300 rounded text-sm">
                            <option value="">— Ninguno —</option>
                            @foreach($players as $player)
                                <option value="{{ $player->id }}">{{ $player->name }} ({{ $player->team->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Partido (Opcional)</label>
                        <select name="game_match_id" class="w-full border-gray-300 rounded text-sm">
                            <option value="">— Ninguno —</option>
                            @foreach($matches as $m)
                                <option value="{{ $m->id }}">J{{ $m->round }}: {{ $m->homeTeam->name }} vs {{ $m->awayTeam->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Archivo de Imagen</label>
                    <input type="file" name="image" accept="image/*" required class="w-full text-xs">
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t">
                    <a href="{{ route('galleries.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-xs font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-5 py-2 rounded text-xs font-bold shadow">
                        Guardar Fotografía
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
