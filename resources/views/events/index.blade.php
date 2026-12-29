@extends('layouts.admin')
@section('title', 'Data Event')
@section('action-button')
    <a href="{{ route('events.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
            class="fas fa-download fa-sm text-white-50"></i> Tambah Event</a>
@endsection


@section('content')
<div class="container mt-4">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Event</th>
                    <th>Poster</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Tempat</th>
                    <th>Kuota</th>
                    <th>Peserta Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $event->nama_event }}</td>
                        <td class="text-center">
                            <img src="{{ asset('storage/posters/' . $event->poster) }}"
                                 alt="{{ $event->nama_event }}" width="70" class="img-thumbnail">
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($event->deskripsi, 50) }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $event->tempat }}</td>
                        <td class="text-center">{{ $event->kuota }}</td>
                        <td class="text-center">{{ $event->peserta_terdaftar }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Belum ada data event.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{$events->links('pagination::bootstrap-4')}}
    </div>
</div>
@endsection