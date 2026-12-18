@props(['action', 'confirm' => 'Tem certeza que deseja excluir? Esta ação não pode ser desfeita.'])
<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" class="inline">@csrf @method('DELETE')
    <button class="text-sm font-semibold text-red-600 underline decoration-red-300 underline-offset-4 hover:text-red-800">Excluir</button>
</form>
