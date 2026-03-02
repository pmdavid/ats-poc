<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Candidatos</h1>
            <p class="text-gray-500 text-sm">Gestiona y revisa las aplicaciones recibidas.</p>
        </div>
    </div>

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-end">

                <div class="flex-1 w-full">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Buscar</label>
                    <div class="relative">
                        <input wire:model.live="search" type="text" placeholder="Nombre o email..."
                               class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500">
                        <div class="absolute left-3 top-2.5 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor font-bold text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-48">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Posición</label>
                    <select wire:model.live="position" class="w-full border border-gray-200 rounded-xl py-2 px-3 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Todas</option>
                        <option value="Backend Developer">Backend Developer</option>
                        <option value="Frontend Developer">Frontend Developer</option>
                        <option value="Fullstack Engineer">Fullstack Engineer</option>
                    </select>
                </div>

                <div class="w-full md:w-48">
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1 ml-1">Estado</label>
                    <select wire:model.live="status" class="w-full border border-gray-200 rounded-xl py-2 px-3 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Todos</option>
                        <option value="pending">Pendientes</option>
                        <option value="processed">Procesados</option>
                    </select>
                </div>

                <button wire:click="$set('search', ''); $set('status', ''); $set('position', '');"
                        class="p-2 text-gray-400 hover:text-red-500 transition-colors" title="Limpiar filtros">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Candidato</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Posición</th>
                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">IA Score</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Fecha Postulación</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                @forelse($applications as $app)
                    <tr wire:key="{{ $app->id }}"
                        wire:click="goToDetail('{{ $app->id }}')"
                        class="hover:bg-indigo-50 cursor-pointer transition-colors duration-150 group">

                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-bold">
                                    {{ substr($app->full_name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-bold text-gray-900 group-hover:text-indigo-700 transition">
                                        {{ $app->full_name }}
                                    </div>
                                    <div class="text-xs text-gray-500">{{ $app->email }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            <span class="bg-gray-100 px-2 py-1 rounded text-xs font-medium">{{ $app->position }}</span>
                        </td>

                        <td wire:poll.2s class="px-6 py-4 whitespace-nowrap text-center">
                            @if($app->ai_score)
                                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $app->ai_score >= 70 ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                    <span class="mr-1">●</span> {{ $app->ai_score }}%
                                </div>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-400 text-xs animate-pulse italic">
                                        Analizando...
                                    </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $app->applied_at->format('d/m/Y') }}
                            <span class="text-xs block text-gray-400">{{ $app->applied_at->diffForHumans() }}</span>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            <p class="text-lg">No se han encontrado candidatos.</p>
                            <p class="text-sm">Envía una postulación desde el formulario principal.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
