<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-2">
            <h2 class="font-bold text-xl text-gray-900">GALERÍA DE FOTOS — TORNEO DE FÚTBOL</h2>
            @can('gestionar galeria')
                <a href="{{ route('galleries.create') }}" style="background-color: #064e3b; color: #ffffff;"
                   class="text-xs font-bold px-4 py-2 rounded shadow">
                    + Subir Foto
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

        <!-- Filtros por categoría -->
        <div class="flex flex-wrap gap-2 text-xs font-semibold">
            <a href="{{ route('galleries.index') }}"
               class="px-3 py-1.5 rounded border {{ !request('category') ? 'bg-emerald-900 text-white border-emerald-900' : 'bg-white text-gray-700' }}">
                Todas
            </a>
            @foreach(['Jugador', 'Equipo', 'Partido'] as $cat)
                <a href="{{ route('galleries.index', ['category' => $cat]) }}"
                   class="px-3 py-1.5 rounded border {{ request('category') === $cat ? 'bg-teal-700 text-white border-teal-700' : 'bg-white text-gray-700' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <!-- Tarjetas de Fotos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($photos as $photo)
                <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden flex flex-col justify-between">
                    <div>
                        <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}"
                             class="w-full h-48 object-cover bg-gray-100">
                        <div class="p-4 space-y-2">
                            <span class="inline-block px-2.5 py-0.5 text-[11px] font-bold rounded bg-emerald-100 text-emerald-900">
                                {{ $photo->category }}
                            </span>
                            <h3 class="font-bold text-gray-900 text-sm">{{ $photo->title }}</h3>
                            <p class="text-xs text-gray-600">
                                @if($photo->player)
                                    Jugador: <strong>{{ $photo->player->name }}</strong>
                                @elseif($photo->team)
                                    Equipo: <strong>{{ $photo->team->name }}</strong>
                                @elseif($photo->match)
                                    Partido: <strong>J{{ $photo->match->round }} — {{ $photo->match->homeTeam->name }} vs {{ $photo->match->awayTeam->name }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>

                    @can('gestionar galeria')
                        <div class="px-4 py-2.5 bg-gray-50 border-t flex justify-end">
                            <form action="{{ route('galleries.destroy', $photo) }}" method="POST"
                                  onsubmit="return confirm('¿Eliminar esta fotografía?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 font-semibold underline">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-lg shadow border text-center text-sm text-gray-600">
                    No hay fotografías cargadas en esta categoría todavía.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
