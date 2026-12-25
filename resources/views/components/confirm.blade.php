@props(['id', 'action', 'label', 'title', 'method' => 'patch', 'button' => 'btn-primary'])
<button type="button" class="btn {{ $button }}" data-bs-toggle="modal" data-bs-target="#{{ $id }}">{{ $label }}</button>
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-judul" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ $action }}" class="modal-content text-start text-wrap">
            @csrf
            @method($method)
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="{{ $id }}-judul">{{ $title }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">{{ $slot }}</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                <button class="btn {{ str_contains($button, 'danger') ? 'btn-danger' : 'btn-primary' }}">{{ $label }}</button>
            </div>
        </form>
    </div>
</div>
