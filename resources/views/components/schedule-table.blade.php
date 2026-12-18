@props(['schedules', 'showCommunity' => false])
<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
    <table class="min-w-full text-left">
        <thead class="bg-marian-50 text-sm text-marian">
            <tr>
                <th scope="col" class="px-4 py-3 font-semibold">Dia</th>
                <th scope="col" class="px-4 py-3 font-semibold">Horário</th>
                <th scope="col" class="px-4 py-3 font-semibold">Atividade</th>
                @if ($showCommunity)
                    <th scope="col" class="px-4 py-3 font-semibold">Comunidade</th>
                @endif
                <th scope="col" class="px-4 py-3 font-semibold">Local</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($schedules as $s)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-semibold text-marian">{{ $s->dayLabel() }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $s->timeLabel() }}</td>
                    <td class="px-4 py-3">
                        {{ $s->title }}
                        @if ($s->ministry) <span class="block text-sm text-slate-500">{{ $s->ministry->name }}</span> @endif
                        @if ($s->notes) <span class="block text-sm text-slate-500">{{ $s->notes }}</span> @endif
                    </td>
                    @if ($showCommunity)
                        <td class="px-4 py-3">{{ $s->community?->name ?? 'Toda a paróquia' }}</td>
                    @endif
                    <td class="px-4 py-3 text-slate-600">{{ $s->location ?: '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
