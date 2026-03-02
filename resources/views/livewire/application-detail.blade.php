<div class="max-w-4xl mx-auto py-8">
    <div class="mb-4">
        <a href="/applications" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-2 text-sm font-medium">
            ← Volver al listado
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="bg-indigo-700 p-8 text-white flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ $application->full_name }}</h1>
                <p class="text-indigo-100 mt-1 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    {{ $application->position }}
                </p>
                <p class="text-xs text-indigo-200 mt-3 uppercase tracking-widest font-semibold">
                    Postulado el: {{ $application->applied_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="flex items-center gap-4 bg-indigo-800/50 p-4 rounded-2xl border border-indigo-500/30 shadow-inner">
                <div wire:poll.2s class="text-right">
                    <p class="text-xs font-bold uppercase tracking-tighter text-indigo-300">Estado:</p>
                    <p class="text-sm font-medium">
                        @if($application->hasStatusProcessed())
                            <span class="text-green-400">● Procesado</span>
                        @else
                            <span class="text-amber-400 animate-pulse">● Analizando...</span>
                        @endif

                    </p>
                </div>

                @if($application->ai_score)
                    <div class="bg-white text-indigo-700 rounded-xl h-16 w-16 flex flex-col items-center justify-center shadow-lg">
                        <span class="text-2xl font-black leading-none">{{ $application->ai_score }}</span>
                        <span class="text-[10px] font-bold uppercase">Score</span>
                    </div>
                @else
                    <div class="bg-indigo-600/50 rounded-xl h-16 w-16 flex items-center justify-center border border-dashed border-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-300 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </div>
                @endif
            </div>
        </div>

        <div class="p-8 space-y-8">
            <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg">
                <h3 class="text-blue-800 font-bold uppercase text-xs mb-2 tracking-wider">Análisis de la IA</h3>
                <p class="text-gray-700 leading-relaxed italic">
                    "{{ $application->ai_summary ?? 'El análisis aún está en proceso...' }}"
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-gray-400 font-bold uppercase text-xs mb-3 tracking-wider">Contenido del CV</h3>
                    <div class="bg-gray-50 p-4 rounded-lg text-sm text-gray-600 whitespace-pre-line border border-gray-200">
                        {{ $application->cv_text }}
                    </div>
                </div>

                <div>
                    <h3 class="text-gray-400 font-bold uppercase text-xs mb-3 tracking-wider">Notas del Candidato</h3>
                    <p class="text-gray-700 bg-yellow-50 p-4 rounded-lg border border-yellow-100 min-h-[100px]">
                        {{ $application->notes ?: 'Sin notas adicionales.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
