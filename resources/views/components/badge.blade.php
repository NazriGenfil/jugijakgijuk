@props(['status'])
<span class="badge badge-{{ $status->color() }}"><span class="badge-dot"></span>{{ $status->label() }}</span>
