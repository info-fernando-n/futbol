<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-gray-900">Registrar Árbitro y Guardalíneas</h2>
            <a href="{{ route('referees.index') }}" class="text-xs font-semibold text-teal-700 underline">
                ← Volver a Árbitros
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-300">
            <div style="background-color: #064e3b; color: #ffffff;" class="text-center font-bold py-2.5 text-sm">
                NUEVA TERNA ARBITRAL
            </div>

            <form action="{{ route('referees.store') }}" method="POST" class="p-6 space-y-4 text-sm">
                @csrf

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Árbitro Principal</label>
                    <input type="text" name="main_referee" value="{{ old('main_referee') }}" required
                           placeholder="Ej. Carlos Gómez" class="w-full border-gray-300 rounded text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Guardalínea 1 (Asistente 1)</label>
                        <input type="text" name="assistant_1" value="{{ old('assistant_1') }}"
                               placeholder="Ej. Luis Pérez" class="w-full border-gray-300 rounded text-sm">
                    </div>

                    <div>
                        <label class="block font-semibold text-gray-700 mb-1">Guardalínea 2 (Asistente 2)</label>
                        <input type="text" name="assistant_2" value="{{ old('assistant_2') }}"
                               placeholder="Ej. Javier Ruiz" class="w-full border-gray-300 rounded text-sm">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 mb-1">Teléfono</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           placeholder="Ej. 600 111 222" class="w-full border-gray-300 rounded text-sm">
                </div>

                <div class="pt-3 flex justify-end gap-3 border-t">
                    <a href="{{ route('referees.index') }}" class="px-4 py-2 rounded border border-gray-300 text-gray-700 text-xs font-semibold">
                        Cancelar
                    </a>
                    <button type="submit" style="background-color: #064e3b; color: #ffffff;" class="px-5 py-2 rounded text-xs font-bold shadow">
                        Guardar Árbitro
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
