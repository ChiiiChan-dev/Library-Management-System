@php $size = $size ?? 44; @endphp
@if ($book->cover)
    <img class="cover" src="{{ asset('storage/' . $book->cover) }}" alt="{{ $alt ?? '' }}" style="--cover: {{ $size }}px" loading="lazy">
@else
    <span class="cover cover-empty" style="--cover: {{ $size }}px" aria-hidden="true">{{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}</span>
@endif
