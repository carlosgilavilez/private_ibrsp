@props(['membro', 'mobile' => false])

<!--
Componente de Modal para Exclusão de Membro.
Uso: <x-modal-excluir-membro :membro="$membro" :mobile="true|false" />
-->
<div x-show="openExclude" @keydown.escape.window="openExclude = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4" x-cloak>
    <div @click.away="openExclude = false" class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-slate-800 text-left">Excluir Membro</h3>
        <p class="text-sm text-slate-600 mt-1 text-left">Você está prestes a excluir temporariamente <strong>{{ $membro->name }}</strong>. Esta ação é reversível.</p>
        <form method="POST" action="{{ route('membros.exclude', $membro) }}" class="mt-6 text-left space-y-4">
            @csrf
            <div>
                <label for="motivo_exclusao_{{ $membro->id }}_{{ $mobile ? 'mobile' : 'desktop' }}" class="block text-sm font-medium text-gray-700">Motivo da Exclusão</label>
                <textarea id="motivo_exclusao_{{ $membro->id }}_{{ $mobile ? 'mobile' : 'desktop' }}" name="motivo_exclusao" rows="3" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-[#7A8C73] focus:ring-[#7A8C73] text-xs" placeholder="Descreva o motivo da exclusão..."></textarea>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="openExclude = false" class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">Cancelar</button>
                <button type="submit" class="rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700">Confirmar Exclusão</button>
            </div>
        </form>
    </div>
</div>
