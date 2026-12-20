{{-- Shared by create and edit. $book is null when creating. --}}
@php $book = $book ?? null; @endphp

@if ($book && $book->cover)
    @include('partials.cover', ['book' => $book, 'size' => 100, 'alt' => 'Current cover'])
    <br>
@endif

<label>Cover photo{{ $book ? ' (leave empty to keep the current one)' : '' }}
    <input type="file" name="cover" accept="image/jpeg,image/png" @error('cover') aria-invalid="true" @enderror>
</label>
@error('cover')
    <small class="field-error">{{ $message }}</small>
@else
    <small class="field-help">JPG or PNG, up to 2 MB.</small>
@enderror

<label>Title
    <input type="text" name="title" value="{{ old('title', $book?->title) }}" required autofocus @error('title') aria-invalid="true" @enderror>
</label>
@error('title')
    <small class="field-error">{{ $message }}</small>
@enderror

<label>Author
    <input type="text" name="author" value="{{ old('author', $book?->author) }}" required @error('author') aria-invalid="true" @enderror>
</label>
@error('author')
    <small class="field-error">{{ $message }}</small>
@enderror

<label>Year
    <input type="number" name="year" min="1000" value="{{ old('year', $book?->year) }}" @error('year') aria-invalid="true" @enderror>
</label>
@error('year')
    <small class="field-error">{{ $message }}</small>
@enderror

<label>Category
    <select name="category_id" @error('category_id') aria-invalid="true" @enderror>
        <option value="">No category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $book?->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</label>
@error('category_id')
    <small class="field-error">{{ $message }}</small>
@enderror

<div class="form-actions">
    <button type="submit">{{ $book ? 'Save changes' : 'Add book' }}</button>
    <a href="{{ route('books.index') }}">Cancel</a>
</div>
