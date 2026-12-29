<div class="container">

    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="nama_event">Nama Event</label>
                <input type="text" name="nama_event" id="nama_event"
                       class="form-control @error('nama_event') is-invalid @enderror"
                       value="{{ old('nama_event', $event->nama_event ?? '') }}"
                       placeholder="Masukkan nama event" required>
                @error('nama_event')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="poster">Poster</label>
                <input type="file" name="poster" id="poster" accept="image/*"
                       class="form-control-file @error('poster') is-invalid @enderror">
                @error('poster')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror

                @if (!empty($event->poster))
                    <img src="{{ asset('storage/' . $event->poster) }}" alt="Poster"
                         class="img-thumbnail mt-2" width="150">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengganti poster.</small>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Tuliskan deskripsi event" required>{{ old('deskripsi', $event->deskripsi ?? '') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal"
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal', !empty($event->tanggal) ? \Carbon\Carbon::parse($event->tanggal)->format('Y-m-d') : '') }}"
                       required>
                @error('tanggal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="tempat">Tempat</label>
                <input type="text" name="tempat" id="tempat"
                       class="form-control @error('tempat') is-invalid @enderror"
                       value="{{ old('tempat', $event->tempat ?? '') }}"
                       placeholder="Masukkan tempat event" required>
                @error('tempat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="kuota">Kuota</label>
                <input type="number" name="kuota" id="kuota" min="1"
                       class="form-control @error('kuota') is-invalid @enderror"
                       value="{{ old('kuota', $event->kuota ?? '') }}"
                       placeholder="Jumlah kuota" required>
                @error('kuota')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group">
                <label for="peserta_terdaftar">Peserta Terdaftar</label>
                <input type="number" name="peserta_terdaftar" id="peserta_terdaftar" min="0"
                       class="form-control @error('peserta_terdaftar') is-invalid @enderror"
                       value="{{ old('peserta_terdaftar', $event->peserta_terdaftar ?? 0) }}">
                @error('peserta_terdaftar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    

</div>