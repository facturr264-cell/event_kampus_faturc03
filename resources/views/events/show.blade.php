@extends('layouts.admin')
@section('title', 'Detail Event')

@section('content')
<div class="container py-4">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h1>Detail Event</h1>
		<a href="{{ route('events.index') }}" class="btn btn-secondary">Kembali</a>
	</div>

	<div class="card">
		@if ($event->poster)
			<img src="{{ asset('storage/posters/' . $event->poster) }}"
				 alt="Poster {{ $event->nama_event }}"
				 class="card-img-top img-fluid"
				 style="width: 100%; max-height: 420px; object-fit: contain;">
		@else
			<div class="bg-light text-center text-muted py-5">Poster tidak tersedia</div>
		@endif

		<div class="card-body">
			<h2 class="card-title">{{ $event->nama_event }}</h2>
			<p><strong>Tanggal:</strong> {{ $event->tanggal }}</p>
			<p><strong>Tempat:</strong> {{ $event->tempat }}</p>
			<p><strong>Deskripsi:</strong><br>{{ $event->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
			<p><strong>Kuota:</strong> {{ $event->kuota ?? 0 }}</p>
			<p><strong>Peserta terdaftar:</strong> {{ $event->peserta_terdaftar ?? ($event->peserta_count ?? (isset($event->peserta) ? $event->peserta->count() : 0)) }}</p>
		</div>
	</div>
</div>
@endsection