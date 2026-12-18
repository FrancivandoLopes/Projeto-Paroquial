@props(['item'])
<x-admin.badge :tone="match ($item->statusKey()) { 'publicado' => 'green', 'agendado' => 'amber', default => 'slate' }">{{ $item->statusLabel() }}</x-admin.badge>
