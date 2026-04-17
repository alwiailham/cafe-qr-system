{{-- ================================================================
     resources/views/admin/menus/form.blade.php
     File ini digunakan untuk create dan edit menu
     ================================================================ --}}
@extends('layouts.app')

@section('title', isset($menu) ? 'Edit Menu' : 'Tambah Menu')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');
*,*::before,*::after{box-sizing:border-box}
:root{
    --ink:#0d0f12;--ink-2:#1e2228;--ink-3:#374151;--muted:#6b7280;
    --line:#e5e7eb;--surface:#f9fafb;--white:#fff;
    --blue:#2563eb;--blue-dim:#dbeafe;--blue-text:#1d4ed8;
    --green:#16a34a;--green-dim:#dcfce7;--green-text:#14532d;
    --rose:#e11d48;--rose-dim:#ffe4e6;--rose-text:#9f1239;
    --gray-dim:#f3f4f6;
}
.mf-wrap{font-family:'Sora',sans-serif;background:var(--surface);min-height:100vh;color:var(--ink);padding:28px 20px 48px}
.mf-inner{max-width:860px;margin:0 auto}

/* breadcrumb */
.mf-breadcrumb{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--muted);margin-bottom:22px}
.mf-breadcrumb a{color:var(--muted);text-decoration:none;transition:color .13s}
.mf-breadcrumb a:hover{color:var(--ink)}
.mf-breadcrumb i{font-size:9px}

/* page header */
.mf-hd{margin-bottom:24px}
.mf-title{font-size:22px;font-weight:700;color:var(--ink);margin:0 0 3px}
.mf-sub{font-size:12.5px;color:var(--muted)}

/* layout grid */
.mf-grid{display:grid;grid-template-columns:1fr 320px;gap:18px;align-items:start}
@media(max-width:860px){.mf-grid{grid-template-columns:1fr}}

/* card */
.mf-card{background:var(--white);border:1px solid var(--line);border-radius:14px;overflow:hidden}
.mf-card-head{padding:16px 20px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:10px}
.mf-card-head-ico{width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px}
.mf-card-head-title{font-size:14px;font-weight:700;color:var(--ink)}
.mf-card-body{padding:20px}

/* form elements */
.mf-field{margin-bottom:20px}
.mf-field:last-child{margin-bottom:0}
.mf-label{display:block;font-size:12.5px;font-weight:600;color:var(--ink-3);margin-bottom:7px}
.mf-label-hint{font-weight:400;color:var(--muted);margin-left:4px}

.mf-input{
    font-family:'Sora',sans-serif;font-size:13.5px;color:var(--ink);
    background:var(--white);border:1px solid var(--line);border-radius:9px;
    padding:10px 13px;outline:none;width:100%;
    transition:border-color .14s,box-shadow .14s;
}
.mf-input:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(37,99,235,.08)}
.mf-input::placeholder{color:#c4c9d4}

.mf-select{
    font-family:'Sora',sans-serif;font-size:13.5px;color:var(--ink);
    background:var(--white);border:1px solid var(--line);border-radius:9px;
    padding:10px 34px 10px 13px;outline:none;width:100%;
    -webkit-appearance:none;appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%236b7280'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:right 12px center;
    cursor:pointer;transition:border-color .14s,box-shadow .14s;
}
.mf-select:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(37,99,235,.08)}

.mf-textarea{
    font-family:'Sora',sans-serif;font-size:13.5px;color:var(--ink);
    background:var(--white);border:1px solid var(--line);border-radius:9px;
    padding:10px 13px;outline:none;width:100%;
    resize:vertical;min-height:90px;
    transition:border-color .14s,box-shadow .14s;
}
.mf-textarea:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(37,99,235,.08)}
.mf-textarea::placeholder{color:#c4c9d4}

/* input with prefix */
.mf-input-wrap{position:relative}
.mf-input-prefix{
    position:absolute;left:13px;top:50%;transform:translateY(-50%);
    font-size:13px;font-weight:600;color:var(--muted);pointer-events:none;
    font-family:'JetBrains Mono',monospace;
}
.mf-input-with-prefix{padding-left:40px}

/* error */
.mf-error{font-size:12px;color:var(--rose);margin-top:5px;display:flex;align-items:center;gap:5px}
.mf-error i{font-size:10px}

/* toggle switch - style baru */
.toggle-switch-container {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    background: var(--surface);
    border-radius: 10px;
    border: 1px solid var(--line);
    margin-bottom: 16px;
}
.toggle-info {
    flex: 1;
}
.toggle-label {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}
.toggle-hint {
    font-size: 11.5px;
    color: var(--muted);
}
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 52px;
    height: 28px;
}
.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.3s;
    border-radius: 34px;
}
.toggle-slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}
input:checked + .toggle-slider {
    background-color: #10b981;
}
input:checked + .toggle-slider:before {
    transform: translateX(24px);
}

/* image upload */
.mf-img-upload{
    border:2px dashed var(--line);border-radius:12px;
    padding:24px;text-align:center;cursor:pointer;
    transition:border-color .14s,background .14s;
    position:relative;overflow:hidden;
}
.mf-img-upload:hover{border-color:#93c5fd;background:#f0f7ff}
.mf-img-upload.has-preview{border-style:solid;border-color:var(--blue);padding:0}
.mf-img-upload input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;z-index:2}
.mf-upload-ico{font-size:28px;color:var(--muted);margin-bottom:8px}
.mf-upload-label{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:4px}
.mf-upload-hint{font-size:11.5px;color:var(--muted)}
.mf-preview-img{width:100%;max-height:200px;object-fit:cover;border-radius:10px;display:none}
.mf-preview-img.show{display:block}
.mf-preview-actions{display:flex;justify-content:center;gap:8px;margin-top:10px;padding-bottom:14px}
.mf-preview-change{
    display:inline-flex;align-items:center;gap:5px;
    font-size:12px;font-weight:600;color:var(--blue-text);
    background:var(--blue-dim);padding:5px 12px;border-radius:7px;cursor:pointer;
    position:relative;overflow:hidden;
}
.mf-preview-change input{position:absolute;inset:0;opacity:0;cursor:pointer}

/* current image (edit mode) */
.mf-current-img-wrap{margin-bottom:12px}
.mf-current-img{width:100%;max-height:180px;object-fit:cover;border-radius:10px}
.mf-current-img-label{font-size:11px;color:var(--muted);text-align:center;margin-top:5px}

/* form footer */
.mf-footer{display:flex;justify-content:flex-end;gap:10px;padding-top:18px;border-top:1px solid var(--line);margin-top:4px}
.mf-btn-cancel{
    display:inline-flex;align-items:center;gap:6px;
    padding:9px 20px;border-radius:9px;
    background:var(--gray-dim);color:var(--muted);
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    text-decoration:none;border:none;cursor:pointer;
    transition:background .14s;
}
.mf-btn-cancel:hover{background:var(--line)}
.mf-btn-submit{
    display:inline-flex;align-items:center;gap:6px;
    padding:9px 22px;border-radius:9px;
    background:var(--ink);color:#fff;
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    border:none;cursor:pointer;
    transition:background .14s,transform .14s;
}
.mf-btn-submit:hover{background:var(--ink-2);transform:translateY(-1px)}
.mf-btn-submit:disabled{opacity:.6;pointer-events:none}
.mf-btn-submit i{font-size:11px}

/* info box (edit mode) */
.mf-info-box{background:var(--blue-dim);border:1px solid #bfdbfe;border-radius:10px;padding:12px 14px;display:flex;align-items:flex-start;gap:10px;margin-bottom:16px;font-size:12.5px;color:var(--blue-text)}
.mf-info-box i{font-size:13px;margin-top:1px;flex-shrink:0}

/* price preview */
.mf-price-preview{font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:500;color:var(--blue-text);margin-top:5px}

/* status card */
.status-card {
    transition: all 0.3s ease;
}
.status-card-available {
    background-color: #f0fdf4;
    border-color: #86efac;
}
.status-card-unavailable {
    background-color: #fef2f2;
    border-color: #fecaca;
}
</style>
@endpush

@section('content')
<div class="mf-wrap">
<div class="mf-inner">

    {{-- BREADCRUMB --}}
    <div class="mf-breadcrumb">
        <a href="{{ route('admin.menus.index') }}">Menu Management</a>
        <i class="fas fa-chevron-right"></i>
        <span>{{ isset($menu) ? 'Edit Menu' : 'Tambah Menu' }}</span>
    </div>

    {{-- PAGE HEADER --}}
    <div class="mf-hd">
        <h1 class="mf-title">{{ isset($menu) ? 'Edit Menu' : 'Tambah Menu Baru' }}</h1>
        <p class="mf-sub">{{ isset($menu) ? 'Perbarui informasi item menu' : 'Isi detail untuk menambah menu baru ke daftar' }}</p>
    </div>

    {{-- FORM --}}
    <form method="POST"
          action="{{ isset($menu) ? route('admin.menus.update', $menu) : route('admin.menus.store') }}"
          enctype="multipart/form-data"
          id="menuForm">
        @csrf
        @if(isset($menu)) @method('PUT') @endif

        <div class="mf-grid">

            {{-- ── LEFT COLUMN: main info ── --}}
            <div>

                {{-- Informasi Dasar --}}
                <div class="mf-card" style="margin-bottom:16px">
                    <div class="mf-card-head">
                        <div class="mf-card-head-ico" style="background:#dbeafe;color:#2563eb"><i class="fas fa-circle-info"></i></div>
                        <span class="mf-card-head-title">Informasi Dasar</span>
                    </div>
                    <div class="mf-card-body">

                        @if(isset($menu))
                        <div class="mf-info-box">
                            <i class="fas fa-circle-info"></i>
                            <span>Anda mengedit <strong>{{ $menu->name }}</strong>. Perubahan harga tidak mempengaruhi histori order yang sudah ada.</span>
                        </div>
                        @endif

                        <div class="mf-field">
                            <label for="name" class="mf-label">Nama Menu <span style="color:#e11d48">*</span></label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', $menu->name ?? '') }}"
                                   class="mf-input" placeholder="Contoh: Kopi Susu Premium" required>
                            @error('name')<p class="mf-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>

                        <div class="mf-field">
                            <label for="category_id" class="mf-label">Kategori <span style="color:#e11d48">*</span></label>
                            <select name="category_id" id="category_id" class="mf-select" required>
                                <option value="">— Pilih Kategori —</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $menu->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="mf-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>

                        <div class="mf-field">
                            <label for="price" class="mf-label">Harga <span style="color:#e11d48">*</span></label>
                            <div class="mf-input-wrap">
                                <span class="mf-input-prefix">Rp</span>
                                <input type="number" name="price" id="price"
                                       value="{{ old('price', $menu->price ?? '') }}"
                                       class="mf-input mf-input-with-prefix"
                                       placeholder="0" step="500" min="0"
                                       oninput="updatePricePreview(this.value)" required>
                            </div>
                            <div class="mf-price-preview" id="pricePreview" style="display:none"></div>
                            @error('price')<p class="mf-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>

                        <div class="mf-field">
                            <label for="description" class="mf-label">
                                Deskripsi <span class="mf-label-hint">(opsional)</span>
                            </label>
                            <textarea name="description" id="description" class="mf-textarea"
                                      placeholder="Deskripsi singkat menu ini...">{{ old('description', $menu->description ?? '') }}</textarea>
                            @error('description')<p class="mf-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>

                        <div class="mf-field">
                            <label for="sort_order" class="mf-label">
                                Urutan Tampil <span class="mf-label-hint">(lebih kecil = tampil lebih awal)</span>
                            </label>
                            <input type="number" name="sort_order" id="sort_order"
                                   value="{{ old('sort_order', $menu->sort_order ?? 0) }}"
                                   class="mf-input" min="0" placeholder="0">
                            @error('sort_order')<p class="mf-error"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror
                        </div>

                    </div>
                </div>

                {{-- Form Footer --}}
                <div class="mf-card">
                    <div class="mf-card-body">
                        <div class="mf-footer" style="padding-top:0;border-top:none;margin-top:0">
                            <a href="{{ route('admin.menus.index') }}" class="mf-btn-cancel">
                                <i class="fas fa-arrow-left" style="font-size:10px"></i> Kembali
                            </a>
                            <button type="submit" class="mf-btn-submit" id="submitBtn">
                                <i class="fas fa-{{ isset($menu) ? 'floppy-disk' : 'plus' }}"></i>
                                {{ isset($menu) ? 'Simpan Perubahan' : 'Tambah Menu' }}
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ── RIGHT COLUMN: media + settings ── --}}
            <div>

                {{-- Foto Menu --}}
                <div class="mf-card" style="margin-bottom:16px">
                    <div class="mf-card-head">
                        <div class="mf-card-head-ico" style="background:#dcfce7;color:#16a34a"><i class="fas fa-image"></i></div>
                        <span class="mf-card-head-title">Foto Menu</span>
                    </div>
                    <div class="mf-card-body">

                        @if(isset($menu) && $menu->image)
                        <div class="mf-current-img-wrap">
                            <img src="{{ Storage::url($menu->image) }}" class="mf-current-img" alt="{{ $menu->name }}" id="currentImg">
                            <p class="mf-current-img-label">Foto saat ini — upload baru untuk mengganti</p>
                        </div>
                        @endif

                        <div class="mf-img-upload" id="uploadArea">
                            <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp"
                                   onchange="handleImagePreview(event)">
                            <img src="" alt="" class="mf-preview-img" id="previewImg">
                            <div id="uploadPlaceholder">
                                <div class="mf-upload-ico"><i class="fas fa-cloud-arrow-up"></i></div>
                                <div class="mf-upload-label">Klik untuk upload foto</div>
                                <div class="mf-upload-hint">JPG, PNG, WebP — maks. 2MB</div>
                            </div>
                            <div class="mf-preview-actions" id="previewActions" style="display:none">
                                <label class="mf-preview-change">
                                    <i class="fas fa-rotate" style="font-size:10px"></i> Ganti Foto
                                    <input type="file" accept="image/*" onchange="handleImagePreview(event)" style="z-index:3">
                                </label>
                            </div>
                        </div>
                        @error('image')<p class="mf-error" style="margin-top:8px"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>@enderror

                    </div>
                </div>

                {{-- Pengaturan Status --}}
                <div class="mf-card">
                    <div class="mf-card-head">
                        <div class="mf-card-head-ico" style="background:#ede9fe;color:#7c3aed"><i class="fas fa-sliders-h"></i></div>
                        <span class="mf-card-head-title">Pengaturan Status</span>
                    </div>
                    <div class="mf-card-body">
                        
                        {{-- Toggle Switch Status --}}
                        <div class="toggle-switch-container">
                            <div class="toggle-info">
                                <div class="toggle-label">Status Ketersediaan</div>
                                <div class="toggle-hint" id="statusHintText">
                                    @if(isset($menu))
                                        @if($menu->is_available)
                                            <span class="text-green-600"><i class="fas fa-check-circle"></i> Saat ini TERSEDIA</span>
                                        @else
                                            <span class="text-red-600"><i class="fas fa-ban"></i> Saat ini TIDAK TERSEDIA</span>
                                        @endif
                                    @else
                                        Menu baru akan tersedia secara default
                                    @endif
                                </div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_available" value="1" id="isAvailable"
                                       {{ old('is_available', isset($menu) ? $menu->is_available : true) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        {{-- Status Card Preview --}}
                        <div class="status-card p-4 rounded-xl border-2 transition-all duration-300 
                            {{ (isset($menu) && $menu->is_available) || (!isset($menu)) ? 'status-card-available' : 'status-card-unavailable' }}" 
                            id="statusCard">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center 
                                    {{ (isset($menu) && $menu->is_available) || (!isset($menu)) ? 'bg-green-100' : 'bg-red-100' }}" 
                                    id="statusIcon">
                                    <i class="fas {{ (isset($menu) && $menu->is_available) || (!isset($menu)) ? 'fa-check-circle text-green-600 text-xl' : 'fa-ban text-red-600 text-xl' }}"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold {{ (isset($menu) && $menu->is_available) || (!isset($menu)) ? 'text-green-700' : 'text-red-700' }}" 
                                       id="statusTitle">
                                        {{ (isset($menu) && $menu->is_available) || (!isset($menu)) ? 'Menu Tersedia' : 'Menu Tidak Tersedia' }}
                                    </p>
                                    <p class="text-sm text-gray-600" id="statusDescription">
                                        @if(isset($menu))
                                            @if($menu->is_available)
                                                Menu <strong>{{ $menu->name }}</strong> dapat dipesan oleh customer
                                            @else
                                                Menu <strong>{{ $menu->name }}</strong> sedang tidak tersedia
                                            @endif
                                        @else
                                            Menu baru akan tersedia untuk dipesan
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Informasi Tambahan --}}
                        <div class="mt-3 text-xs text-gray-400 flex items-center gap-2">
                            <i class="fas fa-info-circle"></i>
                            <span id="statusNote">
                                @if(isset($menu) && !$menu->is_available)
                                    Menu tidak akan muncul di halaman customer
                                @else
                                    Customer dapat memesan menu ini
                                @endif
                            </span>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>

    </form>

</div>
</div>
@endsection

@push('scripts')
<script>
// ========== PRICE PREVIEW ==========
function updatePricePreview(val) {
    const el = document.getElementById('pricePreview');
    if (!val || isNaN(val) || val <= 0) { 
        el.style.display = 'none'; 
        return; 
    }
    el.style.display = 'block';
    el.textContent = '= Rp ' + parseInt(val).toLocaleString('id-ID');
}

// Initialize price preview
const priceEl = document.getElementById('price');
if (priceEl && priceEl.value) updatePricePreview(priceEl.value);

// ========== IMAGE PREVIEW ==========
function handleImagePreview(e) {
    const file = e.target.files[0];
    if (!file) return;

    const mainInput = document.getElementById('imageInput');
    if (e.target !== mainInput) {
        const dt = new DataTransfer();
        dt.items.add(file);
        mainInput.files = dt.files;
    }

    const reader = new FileReader();
    reader.onload = ev => {
        const prev = document.getElementById('previewImg');
        const ph   = document.getElementById('uploadPlaceholder');
        const acts = document.getElementById('previewActions');
        const cur  = document.getElementById('currentImg');

        prev.src = ev.target.result;
        prev.classList.add('show');
        ph.style.display = 'none';
        acts.style.display = 'flex';
        if (cur) cur.style.display = 'none';
        document.getElementById('uploadArea').classList.add('has-preview');
    };
    reader.readAsDataURL(file);
}

// ========== SUBMIT LOADER ==========
document.getElementById('menuForm').addEventListener('submit', () => {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size:11px"></i> Menyimpan...';
});

// ========== STATUS TOGGLE FUNCTIONALITY ==========
const statusCheckbox = document.getElementById('isAvailable');
const statusCard = document.getElementById('statusCard');
const statusIcon = document.getElementById('statusIcon');
const statusTitle = document.getElementById('statusTitle');
const statusDescription = document.getElementById('statusDescription');
const statusNote = document.getElementById('statusNote');
const statusHintText = document.getElementById('statusHintText');
const menuName = '{{ isset($menu) ? addslashes($menu->name) : 'Menu baru' }}';

function updateStatusUI(isAvailable) {
    if (isAvailable) {
        // Update card
        statusCard.className = 'status-card p-4 rounded-xl border-2 transition-all duration-300 status-card-available';
        
        // Update icon
        statusIcon.className = 'w-12 h-12 rounded-full flex items-center justify-center bg-green-100';
        statusIcon.innerHTML = '<i class="fas fa-check-circle text-green-600 text-xl"></i>';
        
        // Update title
        statusTitle.className = 'font-semibold text-green-700';
        statusTitle.textContent = 'Menu Tersedia';
        
        // Update description
        statusDescription.innerHTML = `Menu <strong>${menuName}</strong> dapat dipesan oleh customer`;
        
        // Update note
        statusNote.innerHTML = 'Customer dapat memesan menu ini';
        statusNote.className = 'text-xs text-green-600 flex items-center gap-2';
        
        // Update hint text
        statusHintText.innerHTML = '<span class="text-green-600"><i class="fas fa-check-circle"></i> Akan menjadi TERSEDIA</span>';
        
    } else {
        // Update card
        statusCard.className = 'status-card p-4 rounded-xl border-2 transition-all duration-300 status-card-unavailable';
        
        // Update icon
        statusIcon.className = 'w-12 h-12 rounded-full flex items-center justify-center bg-red-100';
        statusIcon.innerHTML = '<i class="fas fa-ban text-red-600 text-xl"></i>';
        
        // Update title
        statusTitle.className = 'font-semibold text-red-700';
        statusTitle.textContent = 'Menu Tidak Tersedia';
        
        // Update description
        statusDescription.innerHTML = `Menu <strong>${menuName}</strong> sedang tidak tersedia`;
        
        // Update note
        statusNote.innerHTML = 'Menu tidak akan muncul di halaman customer';
        statusNote.className = 'text-xs text-red-600 flex items-center gap-2';
        
        // Update hint text
        statusHintText.innerHTML = '<span class="text-red-600"><i class="fas fa-ban"></i> Akan menjadi TIDAK TERSEDIA</span>';
    }
}

// Initialize status UI based on checkbox
if (statusCheckbox) {
    // Set initial state
    updateStatusUI(statusCheckbox.checked);
    
    // Add change event listener
    statusCheckbox.addEventListener('change', function() {
        updateStatusUI(this.checked);
    });
}
</script>
@endpush