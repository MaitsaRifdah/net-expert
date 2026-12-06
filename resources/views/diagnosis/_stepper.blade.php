@php
    $langkah = [1 => 'Pilih Keluhan', 2 => 'Verifikasi', 3 => 'Hasil Diagnosis', 4 => 'Penjelasan'];
@endphp
<div class="stepper">
    @foreach ($langkah as $no => $nama)
        <div class="step {{ $no < $step ? 'done' : '' }} {{ $no === $step ? 'active' : '' }}">
            <span class="step-no">{{ $no }}</span>
            <span class="step-nama">{{ $nama }}</span>
        </div>
        @if (! $loop->last)
            <span class="step-line"></span>
        @endif
    @endforeach
</div>
