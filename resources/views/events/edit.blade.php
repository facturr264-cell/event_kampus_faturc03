@extends('layouts.admin')
@section('title', 'Tambah Event')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('events._form')
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <a href="{{ route('events.index') }}" class="btn btn-danger">Batal</a>
                </div>
            </form>
        </div>
    </div>
    
@endsection