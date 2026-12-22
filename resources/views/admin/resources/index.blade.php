@extends('admin.layout')

@section('title', $title.' — Panel Admin')

@section('admin-content')
<section class="mx-auto max-w-7xl px-5 py-8 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-xs font-bold uppercase tracking-wider text-secondary">Pengelolaan konten</p><h1 class="mt-1 font-display text-3xl font-bold text-primary">{{ $title }}</h1></div>
        @can('create', $modelClass)
            <a href="{{ route($routeName.'.create') }}" class="rounded bg-primary px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-container">Tambah {{ $title }}</a>
        @endcan
    </div>
    <div class="mt-6 overflow-hidden rounded-md border border-line bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-line text-left text-sm">
                <thead class="bg-surface-low text-xs uppercase tracking-wide text-muted"><tr>@foreach ($columns as $key => $label)<th scope="col" class="whitespace-nowrap px-4 py-3 font-semibold">{{ $label }}</th>@endforeach<th scope="col" class="px-4 py-3 text-right font-semibold">Aksi</th></tr></thead>
                <tbody class="divide-y divide-line/70">
                    @forelse ($records as $record)
                        <tr class="align-top hover:bg-surface-low/60">
                            @foreach ($columns as $key => $label)
                                @php($value = data_get($record, $key))
                                <td class="max-w-sm px-4 py-3 text-ink">
                                    @if ($value instanceof \Illuminate\Support\Collection)
                                        {{ $value->map(fn ($entry) => data_get($entry, 'name', data_get($entry, 'title')))->filter()->join(', ') ?: '—' }}
                                    @elseif (is_array($value))
                                        {{ implode(', ', $value) ?: '—' }}
                                    @elseif (is_bool($value))
                                        {{ $value ? 'Aktif' : 'Nonaktif' }}
                                    @elseif ($value instanceof \DateTimeInterface)
                                        {{ $value->format('d M Y H:i') }}
                                    @else
                                        {{ $value ?: '—' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                @can('update', $record)<a href="{{ route($routeName.'.edit', $record) }}" class="font-semibold text-primary hover:underline">Ubah</a>@endcan
                                @can('delete', $record)
                                    <form method="POST" action="{{ route($routeName.'.destroy', $record) }}" class="ml-3 inline" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="font-semibold text-red-700 hover:underline">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + 1 }}" class="px-4 py-12 text-center text-muted">Belum ada data {{ strtolower($title) }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($records->hasPages())<div class="border-t border-line px-4 py-3">{{ $records->links() }}</div>@endif
    </div>
</section>
@endsection
