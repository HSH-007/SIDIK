{{-- Parameter: $action, $method (POST|PUT), $tipeDefault, $soal (nullable) --}}
@php $v = fn ($k, $d = '') => $soal->{$k} ?? $d; @endphp
<form method="POST" action="{{ $action }}" class="row g-2">
    @csrf
    @if ($method === 'PUT') @method('PUT') @endif
    <div class="col-md-3">
        <label class="form-label small mb-1">Jenis tes</label>
        <select name="tipe" class="form-select form-select-sm">
            @foreach (\App\Models\Assessment::TIPE as $t)<option @selected($v('tipe', $tipeDefault) === $t)>{{ $t }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-9">
        <label class="form-label small mb-1">Pertanyaan</label>
        <textarea name="pertanyaan" rows="2" class="form-control form-control-sm" maxlength="2000" required>{{ $v('pertanyaan') }}</textarea>
    </div>
    @foreach (['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $k => $label)
        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text">{{ $label }}</span>
                <input type="text" name="opsi_{{ $k }}" class="form-control" maxlength="500" value="{{ $v('opsi_' . $k) }}" required>
            </div>
        </div>
    @endforeach
    <div class="col-md-3">
        <label class="form-label small mb-1">Kunci jawaban</label>
        <select name="kunci_jawaban" class="form-select form-select-sm" required>
            @foreach (\App\Models\Assessment::OPSI as $o)<option @selected($v('kunci_jawaban', 'A') === $o)>{{ $o }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-7">
        <label class="form-label small mb-1">Pembahasan (opsional)</label>
        <input type="text" name="penjelasan" class="form-control form-control-sm" maxlength="1000" value="{{ $v('penjelasan') }}">
    </div>
    <div class="col-md-2 d-grid align-items-end"><button class="btn btn-sm btn-primary mt-auto">Simpan</button></div>
</form>
