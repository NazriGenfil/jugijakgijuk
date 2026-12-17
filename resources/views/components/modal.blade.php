@props(['id','title','wide'=>false])
<dialog id="{{ $id }}" class="modal {{ $wide ? 'modal-wide' : '' }}" aria-labelledby="{{ $id }}-title">
    <div class="modal-head">
        <div><p class="eyebrow">Form data</p><h3 id="{{ $id }}-title">{{ $title }}</h3></div>
        <button type="button" class="icon-btn" data-close aria-label="Tutup"><x-icon name="close"/></button>
    </div>
    {{ $slot }}
</dialog>
