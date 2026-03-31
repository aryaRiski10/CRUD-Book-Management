@extends('layout.app')
@section('content')
    <div class="container">
        <div class="container justify-content-between align-items-center mb-4">
            <h1>Book List</h1>

            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Author</th>
                    <th scope="col">Category</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($books as $item)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->author->name }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>
                            <a href="{{ route('book.show', $item) }}" class="btn btn-info">View</a>
                            <a href="{{ route('book.edit', $item) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('book.destroy', $item) }}" method="post" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

        <div class="container gap-3 mt-3">
            <div class="row">
                <div class="col">
                    <form action="{{ isset($book) ? route('book.update', $book) : route('book.store') }}" method="post" class="border p-4 rounded">
                        @if (isset($book))
                            @method('PUT')
                        @endif
                        <h3>{{ isset($book)?'Edit Buku':'Tambah Buku' }}</h3>
                        @csrf
                        <div class="my-4">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book->title ?? '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="author" class="form-label">Author</label>
                            <select name="author_id" id="author" class="form-control">
                                <option value="">Select Author</option>
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id', $book->author_id ?? '') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select name="category_id" id="category" class="form-control">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
                <div class="col">
                    <form action="{{ route('category.store') }}" method="post" class="border p-4 rounded">
                        @csrf
                        <h3>Tambah Kategori</h3>
                        <div class="my-4">
                            <label for="name" class="form-label">Title</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
                <div class="col">
                    <form action="{{ route('author.store') }}" method="post" class="border p-4 rounded">
                        @csrf
                        <h3>Tambah Penulis</h3>
                        <div class="my-4">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <input type="text" class="form-control" id="bio" name="bio">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>


        </div>
    </div>
@endsection
