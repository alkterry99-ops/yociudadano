@extends('layout.layout')
@section('title', 'Nueva serie')

@section('content')
<style>
.serie-form { max-width: 680px; }
.field-label { font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9CA3AF;display:block;margin-bottom:6px; }
.form-input { width:100%;border:1.5px solid #E5E7EB;border-radius:8px;padding:10px 14px;font-size:.875rem;font-family:inherit;outline:none;transition:border-color .2s; }
.form-input:focus { border-color:#E85D04; }
.img-dropzone { border:2px dashed #E5E7EB;border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;background:#FAFAFA;position:relative; }
.img-dropzone:hover { border-color:#E85D04;background:#FFF7F0; }
.img-dropzone input { position:absolute;inset:0;opacity:0;cursor:pointer; }
</style>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.series.index') }}" class="text-secondary text-decoration-none" style="font-size:.82rem;">Series</a>
            <span class="text-secondary">/</span>
            <span style="font-size:.82rem;font-weight:600;">Nueva serie</span>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.series.store') }}" enctype="multipart/form-data" class="serie-form">
            @csrf

            @if($errors->any())
            <div class="alert alert-danger py-2 mb-3">
                <ul class="mb-0 ps-3" style="font-size:.82rem;">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
            @endif

            <div class="mb-4">
                <label class="field-label">Título de la serie *</label>
                <input type="text" name="title" class="form-input" value="{{ old('title') }}" required placeholder="Ej. La crisis del agua en Juárez">
            </div>

            <div class="mb-4">
                <label class="field-label">Descripción</label>
                <textarea name="description" class="form-input" rows="3" maxlength="1000"
                          placeholder="Breve descripción de qué cubre esta serie...">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="field-label">Imagen de portada</label>
                <div class="img-dropzone" id="img-dropzone">
                    <input type="file" name="cover_image" accept="image/*" onchange="previewImg(this)">
                    <div id="img-placeholder">
                        <iconify-icon icon="solar:gallery-add-outline" style="font-size:2rem;color:#9ca3af;"></iconify-icon>
                        <p style="font-size:.82rem;color:#6b7280;margin-top:8px;"><strong style="color:#E85D04;">Haz clic</strong> o arrastra la imagen</p>
                    </div>
                    <img id="img-preview" src="" alt="" style="display:none;width:100%;max-height:200px;object-fit:cover;border-radius:8px;">
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center gap-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                       style="width:16px;height:16px;accent-color:#E85D04;">
                <label for="is_active" style="font-size:.875rem;font-weight:500;cursor:pointer;">Serie activa (visible en el portal)</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-4">Crear serie</button>
                <a href="{{ route('admin.series.index') }}" class="btn btn-outline-secondary btn-sm">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('img-preview').src = e.target.result;
            document.getElementById('img-preview').style.display = 'block';
            document.getElementById('img-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection
