@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard Perpustakaan Digital</h2>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Buku</div>
                <div class="card-body">
                    <h5 class="card-title">{{ \App\Models\Book::count() }}</h5>
                    <p class="card-text">Jumlah buku dalam sistem</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Buku Tersedia</div>
                <div class="card-body">
                    <h5 class="card-title">{{ \App\Models\Book::where('status', 'available')->count() }}</h5>
                    <p class="card-text">Buku yang bisa dipinjam</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Buku Dipinjam</div>
                <div class="card-body">
                    <h5 class="card-title">{{ \App\Models\Book::where('status', 'borrowed')->count() }}</h5>
                    <p class="card-text">Buku sedang dipinjam</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5>5 Buku Terbaru</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Book::latest()->take(5)->get() as $book)
                        <tr>
                            <td>{{ $book->title }}</td>
                            <td>{{ $book->author }}</td>
                            <td>{{ $book->publication_year }}</td>
                            <td>
                                @if($book->status == 'available')
                                    <span class="badge bg-success">Tersedia</span>
                                @elseif($book->status == 'borrowed')
                                    <span class="badge bg-warning">Dipinjam</span>
                                @else
                                    <span class="badge bg-danger">Perbaikan</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection