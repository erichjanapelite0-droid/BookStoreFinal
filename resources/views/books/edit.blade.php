@extends('books.layout')

@section('content')
<div class="card p-4" style="max-width: 600px; margin: auto;">
    <h5 class="mb-3 fw-bold">✏️ Edit Book</h5>
    <form action="http://127.0.0.1:8000/books/{{ $book['id'] }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Book Title *</label>
            <input type="text" name="title" class="form-control"
                value="{{ $book['title'] }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Author *</label>
            <input type="text" name="author" class="form-control"
                value="{{ $book['author'] }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Price *</label>
            <input type="number" name="price" class="form-control"
                step="0.01" value="{{ $book['price'] }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Image URL</label>
            <input type="text" name="image_url" class="form-control"
                value="{{ $book['image_url'] }}">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $book['description'] }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2"></i>Update Book
            </button>
            <a href="http://127.0.0.1:8000" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection