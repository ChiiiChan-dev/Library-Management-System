@if ($book->isAvailable())
    <span class="badge badge-ok">Available</span>
@elseif ($book->activeLoan->isOverdue())
    <span class="badge badge-late">Overdue</span>
@else
    <span class="badge badge-out">Borrowed</span>
@endif
