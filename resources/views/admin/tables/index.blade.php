@extends('layouts.app')

@section('title', 'Table Management')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

*,*::before,*::after{box-sizing:border-box}

:root{
    --ink:#0d0f12; --ink-2:#1e2228; --ink-3:#374151;
    --muted:#6b7280; --line:#e5e7eb; --surface:#f9fafb; --white:#fff;
    --blue:#2563eb; --blue-dim:#dbeafe; --blue-text:#1d4ed8;
    --green:#16a34a; --green-dim:#dcfce7; --green-text:#14532d;
    --orange:#ea580c; --orange-dim:#ffedd5; --orange-text:#9a3412;
    --purple:#7c3aed; --purple-dim:#ede9fe; --purple-text:#4c1d95;
    --amber:#d97706; --amber-dim:#fef3c7; --amber-text:#92400e;
    --rose:#e11d48; --rose-dim:#ffe4e6; --rose-text:#9f1239;
    --gray-dim:#f3f4f6;
}

.tm-wrap{
    font-family:'Sora',sans-serif;
    background:var(--surface);
    min-height:100vh;
    color:var(--ink);
    padding:28px 20px 48px;
}

.tm-inner{max-width:1280px;margin:0 auto}

/* ── PAGE HEADER ── */
.tm-header{
    display:flex;justify-content:space-between;align-items:flex-start;
    gap:16px;flex-wrap:wrap;margin-bottom:26px;
}
.tm-page-title{font-size:22px;font-weight:700;color:var(--ink);margin:0 0 4px}
.tm-page-sub{font-size:12.5px;color:var(--muted)}
.tm-btn-add{
    display:inline-flex;align-items:center;gap:8px;
    padding:9px 18px;
    background:var(--ink);
    color:#fff;
    border-radius:10px;
    font-family:'Sora',sans-serif;
    font-size:13px;font-weight:600;
    text-decoration:none;
    transition:background .14s,transform .14s;
    flex-shrink:0;
}
.tm-btn-add:hover{background:var(--ink-2);transform:translateY(-1px)}
.tm-btn-add i{font-size:11px}

/* ── STAT CARDS ── */
.tm-stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
    margin-bottom:26px;
}
@media(max-width:900px){.tm-stats{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px){.tm-stats{grid-template-columns:1fr 1fr}}

.tm-stat{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:13px;
    padding:16px;
    position:relative;
    overflow:hidden;
    transition:transform .16s,box-shadow .16s;
}
.tm-stat:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.07)}
.tm-stat-stripe{position:absolute;top:0;left:0;right:0;height:3px;border-radius:13px 13px 0 0}
.tm-stat-row{display:flex;justify-content:space-between;align-items:flex-start}
.tm-stat-ico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px}
.tm-stat-num{font-family:'JetBrains Mono',monospace;font-size:26px;font-weight:500;color:var(--ink);line-height:1}
.tm-stat-label{font-size:11.5px;font-weight:600;color:var(--muted);margin-top:9px}

/* ── TABLE GRID ── */
.tm-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:14px;
}
@media(max-width:1200px){.tm-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:860px) {.tm-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:500px) {.tm-grid{grid-template-columns:1fr}}

/* TABLE CARD */
.tm-card{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:14px;
    overflow:hidden;
    transition:transform .18s,box-shadow .18s;
    display:flex;flex-direction:column;
}
.tm-card:hover{transform:translateY(-3px);box-shadow:0 10px 28px rgba(0,0,0,.08)}

.tm-card-stripe{height:3px}

/* card body */
.tm-card-body{padding:20px 18px 16px;text-align:center;border-bottom:1px solid var(--line)}

.tm-table-ico-wrap{
    width:60px;height:60px;
    border-radius:16px;
    display:flex;align-items:center;justify-content:center;
    margin:0 auto 14px;
    font-size:24px;
    transition:transform .2s;
}
.tm-card:hover .tm-table-ico-wrap{transform:scale(1.07)}

.tm-table-number{
    font-size:17px;font-weight:700;color:var(--ink);
    margin-bottom:6px;
}
.tm-table-cap{
    display:inline-flex;align-items:center;gap:5px;
    font-size:12px;color:var(--muted);
    background:var(--gray-dim);
    padding:3px 10px;border-radius:99px;
    margin-bottom:12px;
}
.tm-table-cap i{font-size:10px}

/* status badge */
.tm-status{
    display:inline-flex;align-items:center;gap:5px;
    padding:4px 11px;border-radius:99px;
    font-size:11px;font-weight:700;letter-spacing:.04em;
    white-space:nowrap;
}
.tm-sdot{width:6px;height:6px;border-radius:50%;flex-shrink:0}
.s-available{background:var(--green-dim);color:var(--green-text)}
.s-available .tm-sdot{background:var(--green);animation:blink 2s ease-in-out infinite}
.s-occupied {background:var(--orange-dim);color:var(--orange-text)}
.s-occupied  .tm-sdot{background:var(--orange)}

@keyframes blink{0%,100%{opacity:1}50%{opacity:.35}}

/* qr section */
.tm-qr-section{
    padding:11px 16px;
    background:var(--surface);
    border-bottom:1px solid var(--line);
    display:flex;align-items:center;justify-content:space-between;gap:8px;
}
.tm-qr-token{
    display:flex;align-items:center;gap:6px;
    flex:1;min-width:0;
}
.tm-qr-token i{font-size:11px;color:var(--muted);flex-shrink:0}
.tm-token-text{
    font-family:'JetBrains Mono',monospace;
    font-size:10.5px;color:var(--muted);
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.tm-qr-actions{display:flex;gap:6px;flex-shrink:0}
.tm-qr-btn{
    display:inline-flex;align-items:center;gap:4px;
    padding:4px 10px;border-radius:6px;
    font-family:'Sora',sans-serif;
    font-size:11px;font-weight:600;
    text-decoration:none;
    transition:filter .14s;
    border:none;cursor:pointer;
}
.tm-qr-btn:hover{filter:brightness(.92)}
.tm-qr-view{background:var(--blue-dim);color:var(--blue-text)}
.tm-qr-dl  {background:var(--green-dim);color:var(--green-text)}

/* card footer actions */
.tm-card-foot{
    padding:11px 14px;
    background:var(--white);
    display:flex;gap:8px;
}
.tm-action-btn{
    flex:1;display:inline-flex;align-items:center;justify-content:center;
    gap:5px;padding:7px 0;
    border-radius:8px;
    font-family:'Sora',sans-serif;font-size:12px;font-weight:600;
    text-decoration:none;border:none;cursor:pointer;
    transition:filter .14s,transform .14s;
    line-height:1;
}
.tm-action-btn:hover{filter:brightness(.9);transform:translateY(-1px)}
.tm-btn-edit  {background:var(--amber-dim);color:var(--amber-text)}
.tm-btn-regen {background:var(--blue-dim); color:var(--blue-text)}
.tm-btn-del   {background:var(--rose-dim); color:var(--rose-text)}

/* empty state */
.tm-empty{
    grid-column:1/-1;
    background:var(--white);border:1px solid var(--line);
    border-radius:14px;
    padding:64px 24px;text-align:center;
}
.tm-empty-ico{
    width:64px;height:64px;background:var(--surface);
    border-radius:18px;
    display:flex;align-items:center;justify-content:center;
    font-size:26px;color:var(--muted);
    margin:0 auto 16px;
}
.tm-empty h3{font-size:15px;font-weight:600;color:var(--ink);margin:0 0 6px}
.tm-empty p{font-size:13px;color:var(--muted);margin:0 0 18px}

/* pagination */
.tm-pagination{margin-top:22px}

/* ── MODAL DELETE ── */
.tm-modal-bg{
    display:none;position:fixed;inset:0;
    background:rgba(0,0,0,.45);z-index:1000;
    align-items:center;justify-content:center;padding:20px;
}
.tm-modal-bg.open{display:flex}
.tm-modal{
    background:var(--white);border-radius:16px;padding:28px;
    max-width:400px;width:100%;
    box-shadow:0 24px 60px rgba(0,0,0,.18);
    animation:modal-in .18s ease;
}
@keyframes modal-in{from{transform:scale(.95);opacity:0}to{transform:scale(1);opacity:1}}
.tm-modal-ico{
    width:52px;height:52px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    font-size:22px;margin-bottom:14px;
}
.tm-modal-title{font-size:16px;font-weight:700;color:var(--ink);margin:0 0 6px}
.tm-modal-sub{font-size:13px;color:var(--muted);margin:0 0 22px;line-height:1.6}
.tm-modal-btns{display:flex;gap:8px;justify-content:flex-end}
.tm-modal-cancel{
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    padding:8px 18px;border-radius:8px;
    background:var(--gray-dim);color:var(--muted);border:none;cursor:pointer;
}
.tm-modal-cancel:hover{background:var(--line)}
.tm-modal-del{
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    padding:8px 18px;border-radius:8px;
    background:var(--rose);color:#fff;border:none;cursor:pointer;
}
.tm-modal-del:hover{filter:brightness(.9)}

/* toast */
.tm-toast{
    display:none;position:fixed;bottom:22px;right:22px;z-index:9999;
    background:var(--ink);color:#fff;
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    padding:11px 18px;border-radius:10px;
    box-shadow:0 8px 24px rgba(0,0,0,.2);
    align-items:center;gap:8px;
    animation:toast-up .22s ease;
}
.tm-toast.show{display:flex}
.tm-toast.error{background:var(--rose)}
@keyframes toast-up{from{transform:translateY(12px);opacity:0}to{transform:translateY(0);opacity:1}}
</style>
@endpush

@section('content')
<div class="tm-wrap">
<div class="tm-inner">

    {{-- ══ PAGE HEADER ══ --}}
    <div class="tm-header">
        <div>
            <h1 class="tm-page-title">Table Management</h1>
            <p class="tm-page-sub">Kelola meja dan QR code restoran</p>
        </div>
        <a href="{{ route('admin.tables.create') }}" class="tm-btn-add">
            <i class="fas fa-plus"></i> Tambah Meja
        </a>
    </div>

    {{-- ══ STAT CARDS ══ --}}
    @php
        $totalTables    = $tables->total();
        $availableCount = \App\Models\Table::where('status','available')->count();
        $occupiedCount  = \App\Models\Table::where('status','occupied')->count();
        $totalCap       = \App\Models\Table::sum('capacity');
    @endphp

    <div class="tm-stats">
        <div class="tm-stat">
            <div class="tm-stat-stripe" style="background:#2563eb"></div>
            <div class="tm-stat-row">
                <div class="tm-stat-ico" style="background:#dbeafe;color:#2563eb"><i class="fas fa-chair"></i></div>
                <span class="tm-stat-num">{{ $totalTables }}</span>
            </div>
            <div class="tm-stat-label">Total Meja</div>
        </div>
        <div class="tm-stat">
            <div class="tm-stat-stripe" style="background:#16a34a"></div>
            <div class="tm-stat-row">
                <div class="tm-stat-ico" style="background:#dcfce7;color:#16a34a"><i class="fas fa-circle-check"></i></div>
                <span class="tm-stat-num">{{ $availableCount }}</span>
            </div>
            <div class="tm-stat-label">Available</div>
        </div>
        <div class="tm-stat">
            <div class="tm-stat-stripe" style="background:#ea580c"></div>
            <div class="tm-stat-row">
                <div class="tm-stat-ico" style="background:#ffedd5;color:#ea580c"><i class="fas fa-user-clock"></i></div>
                <span class="tm-stat-num">{{ $occupiedCount }}</span>
            </div>
            <div class="tm-stat-label">Occupied</div>
        </div>
        <div class="tm-stat">
            <div class="tm-stat-stripe" style="background:#7c3aed"></div>
            <div class="tm-stat-row">
                <div class="tm-stat-ico" style="background:#ede9fe;color:#7c3aed"><i class="fas fa-users"></i></div>
                <span class="tm-stat-num">{{ $totalCap }}</span>
            </div>
            <div class="tm-stat-label">Total Kapasitas</div>
        </div>
    </div>

    {{-- ══ TABLE GRID ══ --}}
    <div class="tm-grid">
        @forelse($tables as $table)
        @php
            $isAvail = $table->status === 'available';
            $stripeColor = $isAvail ? '#16a34a' : '#ea580c';
            $icoColor    = $isAvail ? '#dcfce7'  : '#ffedd5';
            $icoText     = $isAvail ? '#16a34a'  : '#ea580c';
        @endphp

        <div class="tm-card">
            <div class="tm-card-stripe" style="background:{{ $stripeColor }}"></div>

            {{-- Body --}}
            <div class="tm-card-body">
                <div class="tm-table-ico-wrap" style="background:{{ $icoColor }};color:{{ $icoText }}">
                    <i class="fas fa-chair"></i>
                </div>
                <div class="tm-table-number">Meja {{ $table->table_number }}</div>
                <div class="tm-table-cap">
                    <i class="fas fa-users"></i>
                    {{ $table->capacity }} orang
                </div>
                <div>
                    <span class="tm-status {{ $isAvail ? 's-available' : 's-occupied' }}">
                        <span class="tm-sdot"></span>
                        {{ ucfirst($table->status) }}
                    </span>
                </div>
            </div>

            {{-- QR Section --}}
            <div class="tm-qr-section">
                <div class="tm-qr-token">
                    <i class="fas fa-qrcode"></i>
                    <span class="tm-token-text">{{ substr($table->qr_code_token ?? 'belum-digenerate', 0, 22) }}…</span>
                </div>
                <div class="tm-qr-actions">
                    <a href="{{ route('admin.tables.qr', $table) }}" class="tm-qr-btn tm-qr-view">
                        <i class="fas fa-eye" style="font-size:9px"></i> View
                    </a>
                    <a href="{{ route('admin.tables.qr.download', $table) }}" class="tm-qr-btn tm-qr-dl">
                        <i class="fas fa-download" style="font-size:9px"></i>
                    </a>
                </div>
            </div>

            {{-- Footer Actions --}}
            <div class="tm-card-foot">
                <a href="{{ route('admin.tables.edit', $table) }}" class="tm-action-btn tm-btn-edit">
                    <i class="fas fa-pen" style="font-size:10px"></i> Edit
                </a>
                <button onclick="openDeleteModal({{ $table->id }}, '{{ $table->table_number }}')"
                        class="tm-action-btn tm-btn-del">
                    <i class="fas fa-trash" style="font-size:10px"></i> Hapus
                </button>
            </div>
        </div>

        @empty
        <div class="tm-empty">
            <div class="tm-empty-ico"><i class="fas fa-chair"></i></div>
            <h3>Belum Ada Meja</h3>
            <p>Tambah meja pertama untuk mulai menerima pesanan via QR Code</p>
            <a href="{{ route('admin.tables.create') }}" class="tm-btn-add" style="display:inline-flex">
                <i class="fas fa-plus"></i> Tambah Meja
            </a>
        </div>
        @endforelse
    </div>

    <div class="tm-pagination">{{ $tables->links() }}</div>

</div>
</div>

{{-- ══ DELETE MODAL ══ --}}
<div class="tm-modal-bg" id="deleteModal">
    <div class="tm-modal">
        <div class="tm-modal-ico" style="background:#ffe4e6;color:#e11d48">
            <i class="fas fa-trash"></i>
        </div>
        <h3 class="tm-modal-title">Hapus Meja</h3>
        <p class="tm-modal-sub" id="deleteModalSub">Apakah Anda yakin ingin menghapus meja ini? Tindakan ini tidak dapat dibatalkan.</p>
        <div class="tm-modal-btns">
            <button class="tm-modal-cancel" onclick="closeDeleteModal()">Batal</button>
            <form id="deleteForm" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="tm-modal-del">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
{{-- TOAST --}}
<div class="tm-toast" id="tmToast"></div>
@endsection

@push('scripts')
<script>
// ── Delete Modal ──
let _delId = null, _regenId = null;

function openDeleteModal(id, num) {
    _delId = id;
    document.getElementById('deleteModalSub').textContent =
        `Apakah Anda yakin ingin menghapus Meja ${num}? Semua data terkait meja ini akan dihapus.`;
    document.getElementById('deleteForm').action = `/admin/tables/${id}`;
    document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('open');
}

// ── Regen Modal ──
function openRegenModal(id, num) {
    _regenId = id;
    document.getElementById('regenModalSub').textContent =
        `QR Code Meja ${num} akan diperbarui. QR lama tidak akan bisa digunakan lagi.`;
    document.getElementById('regenModal').classList.add('open');
}
function closeRegenModal() {
    document.getElementById('regenModal').classList.remove('open');
}

// Close on backdrop
document.querySelectorAll('.tm-modal-bg').forEach(bg => {
    bg.addEventListener('click', e => {
        if (e.target === bg) bg.classList.remove('open');
    });
});

// Toast
function showToast(msg, type = 'success') {
    const t = document.getElementById('tmToast');
    t.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}" style="font-size:11px"></i>${msg}`;
    t.className = `tm-toast show${type === 'error' ? ' error' : ''}`;
    setTimeout(() => t.className = 'tm-toast', 3000);
}

// Flash session messages
@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => showToast('{{ session('success') }}'));
@endif
@if(session('error'))
    document.addEventListener('DOMContentLoaded', () => showToast('{{ session('error') }}', 'error'));
@endif
</script>
@endpush