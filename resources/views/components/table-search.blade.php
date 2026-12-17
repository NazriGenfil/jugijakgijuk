@props(['placeholder'=>'Cari data...'])
<form method="get" class="table-search" role="search">
    <x-icon name="search" size="17"/>
    <input type="search" name="q" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}" value="{{ request()->string('q') }}">
</form>
