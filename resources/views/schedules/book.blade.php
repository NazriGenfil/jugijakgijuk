@if (!$schedule->locomotive->coaches_exists)
    <button disabled class="primary-btn" title="Belum ada gerbong untuk lokomotif ini">{{ $label }}</button>
@elseif (auth()->guest())
    <button class="primary-btn" data-open="auth-{{ $schedule->id }}">{{ $label }}</button>
@else
    <a class="primary-btn" href="{{ route('bookings.create',$schedule) }}">{{ $label }}</a>
@endif
