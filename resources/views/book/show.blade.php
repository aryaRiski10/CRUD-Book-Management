@extends('layout.app')

@section('content')
    <div class="container">
        <h1>{{ $book->title }}</h1>
        <p><strong>Author:</strong> {{ $book->author->name }}</p>
        <p><strong>Category:</strong> {{ $book->category->name }}</p>
        <a href="{{ route('book.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection
