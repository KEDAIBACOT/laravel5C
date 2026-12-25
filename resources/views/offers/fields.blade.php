<div class="col-md-4">
    <x-input name="offered_price" label="Harga tawaran (Rp)" type="number" min="1000" :max="(int) $max" step="1" required :help="'Maksimal '.Format::rupiah($max)" />
</div>
<div class="col-md-4">
    <x-input name="message" label="Pesan (opsional)" maxlength="500" />
</div>
