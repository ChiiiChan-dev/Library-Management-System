@extends('layouts.app')
@section('title', 'Add a book')
@section('content')
    <div class="form-narrow">
        <h1>Add a book</h1>
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data">
            @csrf
            @include('books._form', ['book' => null])
        </form>
    </div>
@endsection
