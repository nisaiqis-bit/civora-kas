<div class="mb-3">
    <label for="foto" class="form-label">Foto profil</label>
    <input id="foto" type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@else<div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>@enderror
    @if($user?->foto)
        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1">
            <label class="form-check-label" for="hapus_foto">Hapus foto saat ini</label>
        </div>
    @endif
</div>
@push('scripts')
<script>
document.getElementById('foto').addEventListener('change', function () {
    var f = this.files[0], box = document.getElementById('foto-preview');
    if (!f || !box || !/^image\//.test(f.type)) return;
    var img = box.querySelector('img');
    if (!img) { box.innerHTML = '<img class="avatar" alt="" style="width:96px;height:96px">'; img = box.firstChild; }
    img.src = URL.createObjectURL(f);
});
</script>
@endpush
