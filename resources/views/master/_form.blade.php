{{-- Parameter: $def, $action, $method (POST|PUT), $row (nullable), $uid --}}
<form method="POST" action="{{ $action }}" class="row g-2">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    @foreach ($def['fields'] as $f)
        @php
            [$nama, $label, $tipe, $lebar] = $f;
            $opt = $f[4] ?? [];
            $nilai = old($nama, $row->{$nama} ?? ($opt['default'] ?? ''));
            $id = $uid . '_' . $nama;
        @endphp
        <div class="col-md-{{ $lebar }}">
            @if ($tipe === 'checkbox')
                <div class="form-check form-switch mt-4">
                    <input type="hidden" name="{{ $nama }}" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" name="{{ $nama }}" value="1" id="{{ $id }}" @checked((bool) $nilai)>
                    <label class="form-check-label small" for="{{ $id }}">{{ $label }}</label>
                </div>
            @else
                <label class="form-label small mb-1" for="{{ $id }}">{{ $label }}</label>
                @if ($tipe === 'textarea')
                    <textarea id="{{ $id }}" name="{{ $nama }}" rows="2" class="form-control form-control-sm" @required(empty($opt['opsional']))>{{ $nilai }}</textarea>
                @elseif ($tipe === 'select')
                    <select id="{{ $id }}" name="{{ $nama }}" class="form-select form-select-sm" required>
                        @foreach ($opt['opsi'] as $o)<option @selected((string) $nilai === $o)>{{ $o }}</option>@endforeach
                    </select>
                @else
                    <input id="{{ $id }}" type="{{ $tipe }}" name="{{ $nama }}" value="{{ $nilai }}" class="form-control form-control-sm"
                           @if (isset($opt['bantuan'])) placeholder="{{ $opt['bantuan'] }}" @endif @required(empty($opt['opsional']))>
                @endif
            @endif
        </div>
    @endforeach
    <div class="col-12"><button class="btn btn-sm btn-primary">Simpan</button></div>
</form>
