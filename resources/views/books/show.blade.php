@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Buku</h5>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Judul Buku</th>
                        <td>{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $book->publication_year }}</td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td>{{ $book->isbn }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($book->status == 'available')
                                <span class="badge bg-success">Tersedia</span>
                            @elseif($book->status == 'borrowed')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @else
                                <span class="badge bg-danger">Perbaikan</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Ditambahkan Oleh</th>
                        <td>{{ $book->user->name }}</td>
                    </tr>
                    <tr>
                        <th>Ditambahkan Pada</th>
                        <td>{{ $book->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diupdate</th>
                        <td>{{ $book->updated_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6>Deskripsi Buku</h6>
                    </div>
                    <div class="card-body">
                        {{ $book->description ?? 'Tidak ada deskripsi' }}
                    </div>
                </div>
                
                @if(Auth::user()->role == 'admin' || $book->user_id == Auth::id())
                <div class="mt-3">
                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-pencil"></i> Edit Buku
                    </a>
                    
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" 
                          onsubmit="return confirm('Hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash"></i> Hapus Buku
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection