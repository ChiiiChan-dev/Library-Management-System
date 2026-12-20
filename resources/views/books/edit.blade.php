@extends('layouts.app')
@section('title', 'Edit ' . $book->title)
@section('content')
    <div class="form-narrow">
        <h1>Edit book</h1>
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('books._form', ['book' => $book])
        </form>
    </div>
@endsection
