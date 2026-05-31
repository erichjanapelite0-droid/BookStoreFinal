@extends('books.layout')

@section('content')

{{-- ADD BOOK FORM --}}
<div class="card p-4 mb-4">
    <h5 class="mb-3 fw-bold">➕ Add New Book</h5>
    <form action="http://127.0.0.1:8000/books" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" name="title" class="form-control" placeholder="Book Title *"
                    value="{{ old('title') }}" required>
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6">
                <input type="text" name="author" class="form-control" placeholder="Author *"
                    value="{{ old('author') }}" required>
                @error('author') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-4">
                <input type="number" name="price" class="form-control" placeholder="Price *"
                    step="0.01" min="0" value="{{ old('price') }}" required>
                @error('price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-8">
                <input type="text" name="image_url" class="form-control" placeholder="Image URL (optional)"
                    value="{{ old('image_url') }}">
            </div>
            <div class="col-12">
                <textarea name="description" class="form-control" rows="2"
                    placeholder="Description (optional)">{{ old('description') }}</textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-plus me-2"></i>Add Book
                </button>
            </div>
        </div>
    </form>
</div>

{{-- BOOK LIST --}}
<div class="card p-4">
    <h5 class="mb-3 fw-bold">📖 Book List</h5>
    @if(empty($books) || count($books) === 0)
        <p class="text-muted text-center py-4">No books yet. Add one above!</p>
    @else
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>
                        @if(!empty($book['image_url']))
                            <img src="{{ $book['image_url'] }}" class="book-img" alt="cover">
                        @else
                            <div class="book-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $book['title'] }}</td>
                    <td>{{ $book['author'] }}</td>
                    <td>₱{{ number_format($book['price'], 2) }}</td>
                    <td><small class="text-muted">{{ Str::limit($book['description'], 50) }}</small></td>
                    <td>
                        <a href="http://127.0.0.1:8000/books/{{ $book['id'] }}/edit" class="btn btn-sm btn-outline-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="http://127.0.0.1:8000/books/{{ $book['id'] }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this book?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection