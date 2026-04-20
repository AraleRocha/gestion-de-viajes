<x-layouts::app :title="__('Destinos')">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Encabezado --}}
        <div class="mb-8 text-center sm:text-left">
            <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-sky-700 to-indigo-700 bg-clip-text text-transparent dark:from-sky-400 dark:to-indigo-400">
                Destinos Turísticos
            </h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Administra los destinos, sus datos e imágenes de forma ordenada y visual.
            </p>
        </div>

        {{-- FORMULARIO (arriba) --}}
        <div class="mb-10 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:p-8">
            <div class="mb-6 border-b border-gray-200 pb-4 dark:border-gray-800">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                    ✈️ Agregar nuevo destino
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Completa todos los campos para registrar un destino turístico.
                </p>
            </div>

            <form method="POST" action="{{ route('destinos.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- Nombre --}}
                    <div>
                        <label for="nombre" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nombre del destino <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 dark:border-gray-700 dark:bg-gray-950 dark:text-white dark:placeholder-gray-500"
                            placeholder="Ej. Santorini, Torre Eiffel, Machu Picchu"
                        >
                    </div>

                    {{-- Ciudad --}}
                    <div>
                        <label for="ciudad" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Ciudad <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="ciudad"
                            name="ciudad"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 dark:border-gray-700 dark:bg-gray-950 dark:text-white"
                            placeholder="Ej. París, Roma, Cusco"
                        >
                    </div>

                    {{-- País --}}
                    <div>
                        <label for="pais" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            País <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="pais"
                            name="pais"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 dark:border-gray-700 dark:bg-gray-950 dark:text-white"
                            placeholder="Ej. Francia, Italia, Perú"
                        >
                    </div>

                    {{-- Dirección --}}
                    <div>
                        <label for="direccion" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Dirección <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            required
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 dark:border-gray-700 dark:bg-gray-950 dark:text-white"
                            placeholder="Calle, número, referencia"
                        >
                    </div>
                </div>

                {{-- Imágenes (ocupa todo el ancho) --}}
                <div>
                    <label for="imagenes" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Imágenes del destino <span class="text-red-500">*</span>
                    </label>
                    <div class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-8 text-center transition hover:border-indigo-400 dark:border-gray-700 dark:bg-gray-950">
                        <input
                            type="file"
                            multiple
                            id="imagenes"
                            name="imagenes[]"
                            accept="image/*"
                            required
                            class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-xl file:border-0 file:bg-indigo-600 file:px-5 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-700 dark:text-gray-400"
                        >
                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            Puedes seleccionar varias imágenes (JPG, PNG, WEBP). La primera será la principal.
                        </p>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:from-indigo-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Agregar destino
                    </button>
                </div>
            </form>
        </div>

        {{-- TABLA DE DESTINOS (abajo) --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900 sm:p-8">
            <div class="mb-6 flex flex-col justify-between gap-4 border-b border-gray-200 pb-4 dark:border-gray-800 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                        📋 Destinos registrados
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Lista completa con imágenes y detalles.
                    </p>
                </div>
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Total: {{ $destinos->count() }} destino(s)
                </div>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
                    <thead class="bg-gray-100 dark:bg-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                Nombre
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                Ciudad
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                País
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                Dirección
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300">
                                Imágenes
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-800 dark:bg-gray-900">
                        @forelse($destinos as $destino)
                            <tr class="group transition hover:bg-gray-50 dark:hover:bg-gray-800/60">
                                <td class="px-4 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $destino->nombre }}
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $destino->ciudad }}
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $destino->pais }}
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $destino->direccion }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        @forelse($destino->imagenes as $imagen)
                                            <a href="{{ asset('storage/' . $imagen) }}" target="_blank" class="block transition-transform hover:scale-105">
                                                <img
                                                    src="{{ asset('storage/' . $imagen) }}"
                                                    alt="Imagen de {{ $destino->nombre }}"
                                                    class="h-14 w-14 rounded-lg object-cover ring-1 ring-gray-200 hover:ring-2 hover:ring-indigo-500 dark:ring-gray-700"
                                                >
                                            </a>
                                        @empty
                                            <span class="text-sm text-gray-500 dark:text-gray-400">Sin imágenes</span>
                                        @endforelse
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <span>No hay destinos registrados todavía.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>