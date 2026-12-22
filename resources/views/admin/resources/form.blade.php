@extends('admin.layout')

@section('title', $title.' — Panel Admin')

@section('admin-content')
<section class="mx-auto max-w-4xl px-5 py-8 lg:px-8">
    <a href="{{ route($routeName.'.index') }}" class="text-sm font-semibold text-primary hover:underline">← Kembali ke daftar</a>
    <div class="mt-4 rounded-md border border-line bg-white p-5 sm:p-8">
        <p class="text-xs font-bold uppercase tracking-wider text-secondary">Formulir konten</p>
        <h1 class="mt-1 font-display text-2xl font-bold text-primary">{{ $title }}</h1>
        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="mt-7 space-y-5">
            @csrf
            @if ($formMethod !== 'POST') @method($formMethod) @endif
            @foreach ($fields as $field)
                @php
                    $fieldValue = old($field['name'], $field['value'] ?? '');
                    $required = $field['required'] ?? false;
                    $inputClass = 'mt-1.5 w-full rounded border border-line px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15';
                @endphp
                <div>
                    @if ($field['type'] !== 'checkbox')<label for="field-{{ $field['name'] }}" class="block text-sm font-semibold text-ink">{{ $field['label'] }} @if($required)<span class="text-red-700">*</span>@endif</label>@endif
                    @if ($field['type'] === 'textarea')
                        <textarea id="field-{{ $field['name'] }}" name="{{ $field['name'] }}" rows="{{ $field['rows'] ?? 4 }}" @required($required) class="{{ $inputClass }}">{{ is_array($fieldValue) ? implode(', ', $fieldValue) : $fieldValue }}</textarea>
                    @elseif ($field['type'] === 'select')
                        <select id="field-{{ $field['name'] }}" name="{{ $field['name'] }}" @required($required) class="{{ $inputClass }}">
                            @foreach ($field['options'] ?? [] as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    @elseif ($field['type'] === 'ordered-select')
                        @php($selectedAuthors = array_values((array) ($fieldValue ?: [''])))
                        <div class="mt-2 space-y-2" x-data="{ authors: @js($selectedAuthors) }">
                            <template x-for="(author, index) in authors" :key="index">
                                <div class="flex gap-2">
                                    <select name="{{ $field['name'] }}[]" x-model="authors[index]" @required($required) class="{{ $inputClass }} mt-0">
                                        <option value="">Pilih dosen</option>
                                        @foreach ($field['options'] ?? [] as $optionValue => $optionLabel)<option value="{{ $optionValue }}">{{ $optionLabel }}</option>@endforeach
                                    </select>
                                    <button type="button" @click="authors.splice(index, 1)" x-show="authors.length > 1" class="shrink-0 rounded border border-line px-3 text-sm font-semibold text-red-700">Hapus</button>
                                </div>
                            </template>
                            <button type="button" @click="authors.push('')" class="text-sm font-semibold text-primary hover:underline">+ Tambah penulis</button>
                        </div>
                    @elseif ($field['type'] === 'checkbox')
                        <label class="flex items-center gap-2 rounded border border-line px-3.5 py-3 text-sm font-medium text-ink"><input id="field-{{ $field['name'] }}" type="checkbox" name="{{ $field['name'] }}" value="1" @checked((bool) $fieldValue) class="rounded border-line text-primary focus:ring-primary">{{ $field['label'] }}</label>
                    @elseif ($field['type'] === 'file')
                        <input id="field-{{ $field['name'] }}" type="file" name="{{ $field['name'] }}" accept="{{ $field['accept'] ?? '' }}" class="{{ $inputClass }} file:mr-3 file:rounded file:border-0 file:bg-surface-low file:px-3 file:py-1.5 file:text-xs file:font-semibold">
                        @if (!empty($field['current_url']))<a href="{{ $field['current_url'] }}" target="_blank" rel="noopener" class="mt-2 inline-flex text-xs font-semibold text-primary hover:underline">Lihat berkas saat ini</a>@endif
                    @else
                        <input id="field-{{ $field['name'] }}" type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $fieldValue }}" @required($required) @if(isset($field['min'])) min="{{ $field['min'] }}" @endif @if(isset($field['max'])) max="{{ $field['max'] }}" @endif class="{{ $inputClass }}">
                    @endif
                    @error($field['name'])<p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
                    @if (!empty($field['help']))<p class="mt-1.5 text-xs text-muted">{{ $field['help'] }}</p>@endif
                </div>
            @endforeach
            <div class="flex flex-wrap gap-3 border-t border-line pt-5">
                <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-container">Simpan</button>
                <a href="{{ route($routeName.'.index') }}" class="rounded border border-line px-5 py-2.5 text-sm font-semibold text-ink transition hover:bg-surface-low">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection
