@extends('layouts.app')

@section('title', 'Menu Management')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');
*,*::before,*::after{box-sizing:border-box}
:root{
    --ink:#0d0f12;--ink-2:#1e2228;--ink-3:#374151;--muted:#6b7280;
    --line:#e5e7eb;--surface:#f9fafb;--white:#fff;
    --blue:#2563eb;--blue-dim:#dbeafe;--blue-text:#1d4ed8;
    --green:#16a34a;--green-dim:#dcfce7;--green-text:#14532d;
    --orange:#ea580c;--orange-dim:#ffedd5;--orange-text:#9a3412;
    --amber:#d97706;--amber-dim:#fef3c7;--amber-text:#92400e;
    --rose:#e11d48;--rose-dim:#ffe4e6;--rose-text:#9f1239;
    --purple:#7c3aed;--purple-dim:#ede9fe;--purple-text:#4c1d95;
    --gray-dim:#f3f4f6;
}
.mm-wrap{font-family:'Sora',sans-serif;background:var(--surface);min-height:100vh;color:var(--ink);padding:28px 20px 48px}
.mm-inner{max-width:1280px;margin:0 auto}

/* header */
.mm-hd{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:26px}
.mm-title{font-size:22px;font-weight:700;color:var(--ink);margin:0 0 3px}
.mm-sub{font-size:12.5px;color:var(--muted)}
.mm-btn-add{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:var(--ink);color:#fff;border-radius:10px;font-family:'Sora',sans-serif;font-size:13px;font-weight:600;text-decoration:none;transition:background .14s,transform .14s;flex-shrink:0}
.mm-btn-add:hover{background:var(--ink-2);transform:translateY(-1px)}
.mm-btn-add i{font-size:11px}

/* stats */
.mm-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:24px}
@media(max-width:900px){.mm-stats{grid-template-columns:repeat(2,1fr)}}
.mm-stat{background:var(--white);border:1px solid var(--line);border-radius:12px;padding:14px 16px;position:relative;overflow:hidden;transition:transform .16s,box-shadow .16s}
.mm-stat:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.07)}
.mm-sbar{position:absolute;top:0;left:0;right:0;height:3px;border-radius:12px 12px 0 0}
.mm-srow{display:flex;justify-content:space-between;align-items:flex-start}
.mm-sico{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:14px}
.mm-snum{font-family:'JetBrains Mono',monospace;font-size:26px;font-weight:500;color:var(--ink);line-height:1}
.mm-slbl{font-size:11.5px;font-weight:600;color:var(--muted);margin-top:8px}

/* toolbar */
.mm-toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.mm-search-wrap{position:relative;flex:1;max-width:320px}
.mm-search{font-family:'Sora',sans-serif;font-size:13px;color:var(--ink);background:var(--white);border:1px solid var(--line);border-radius:9px;padding:8px 12px 8px 36px;outline:none;width:100%;transition:border-color .14s}
.mm-search:focus{border-color:var(--blue)}
.mm-search-ico{position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--muted);pointer-events:none}
.mm-filter-wrap{display:flex;gap:8px;flex-wrap:wrap}
.mm-filter-sel{font-family:'Sora',sans-serif;font-size:12.5px;font-weight:500;color:var(--ink);background:var(--white);border:1px solid var(--line);border-radius:8px;padding:7px 28px 7px 11px;outline:none;-webkit-appearance:none;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%236b7280'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 9px center;cursor:pointer;transition:border-color .14s}
.mm-filter-sel:focus{border-color:var(--blue)}

/* table */
.mm-table-card{background:var(--white);border:1px solid var(--line);border-radius:14px;overflow:hidden}
.mm-table-head-row{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid var(--line)}
.mm-tbl-title{font-size:13.5px;font-weight:700;color:var(--ink)}
.mm-tbl-count{font-size:12px;color:var(--muted)}

.mm-tbl{width:100%;border-collapse:collapse}
.mm-tbl thead th{padding:11px 16px;font-size:10.5px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted);background:var(--surface);border-bottom:1px solid var(--line);text-align:left;white-space:nowrap}
.mm-tbl thead th.r{text-align:right}
.mm-tbl thead th.c{text-align:center}
.mm-tbl tbody tr{border-bottom:1px solid #f3f4f6;transition:background .1s}
.mm-tbl tbody tr:last-child{border-bottom:none}
.mm-tbl tbody tr:hover{background:#f8faff}
.mm-tbl td{padding:12px 16px;font-size:13px;color:var(--ink-3);vertical-align:middle}
.mm-tbl td.r{text-align:right}
.mm-tbl td.c{text-align:center}

/* image cell */
.mm-img{width:44px;height:44px;border-radius:10px;object-fit:cover}
.mm-img-placeholder{width:44px;height:44px;border-radius:10px;background:var(--gray-dim);display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--muted)}

/* name cell */
.mm-menu-name{font-weight:600;color:var(--ink);margin-bottom:2px;font-size:13px}
.mm-menu-desc{font-size:11.5px;color:var(--muted);max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

/* category badge */
.mm-cat-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:600;background:var(--purple-dim);color:var(--purple-text)}

/* price */
.mm-price{font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:500;color:var(--blue-text)}

/* status toggle */
.mm-status-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:99px;font-size:11px;font-weight:700;cursor:pointer;border:none;font-family:'Sora',sans-serif;transition:filter .14s}
.mm-status-badge:hover{filter:brightness(.93)}
.mm-bdot{width:6px;height:6px;border-radius:50%}
.s-avail{background:var(--green-dim);color:var(--green-text)}.s-avail .mm-bdot{background:var(--green);animation:blink 2s ease-in-out infinite}
.s-unavail{background:var(--rose-dim);color:var(--rose-text)}.s-unavail .mm-bdot{background:var(--rose)}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.35}}

/* sort */
.mm-sort{font-family:'JetBrains Mono',monospace;font-size:12.5px;color:var(--muted);background:var(--gray-dim);padding:2px 8px;border-radius:5px}

/* action buttons */
.mm-acts{display:flex;gap:6px;align-items:center;justify-content:flex-end}
.mm-abtn{display:inline-flex;align-items:center;gap:4px;padding:5px 11px;border-radius:7px;font-family:'Sora',sans-serif;font-size:11.5px;font-weight:600;text-decoration:none;border:none;cursor:pointer;transition:filter .14s,transform .14s}
.mm-abtn:hover{filter:brightness(.9);transform:translateY(-1px)}
.mm-abtn-edit{background:var(--amber-dim);color:var(--amber-text)}
.mm-abtn-del{background:var(--rose-dim);color:var(--rose-text)}

/* empty */
.mm-empty{padding:60px 24px;text-align:center}
.mm-empty-ico{width:60px;height:60px;background:var(--surface);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:24px;color:var(--muted);margin:0 auto 14px}
.mm-empty h3{font-size:15px;font-weight:600;color:var(--ink);margin:0 0 5px}
.mm-empty p{font-size:13px;color:var(--muted);margin:0}

/* pagination */
.mm-pagination{padding:16px 20px;border-top:1px solid var(--line)}

/* modal */
.mm-modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:20px}
.mm-modal-bg.open{display:flex}
.mm-modal{background:var(--white);border-radius:16px;padding:26px;max-width:400px;width:100%;box-shadow:0 24px 60px rgba(0,0,0,.18);animation:min-in .18s ease}
@keyframes min-in{from{transform:scale(.95);opacity:0}to{transform:scale(1);opacity:1}}
.mm-modal-ico{width:50px;height:50px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:21px;margin-bottom:14px}
.mm-modal-title{font-size:16px;font-weight:700;color:var(--ink);margin:0 0 5px}
.mm-modal-sub{font-size:13px;color:var(--muted);margin:0 0 20px;line-height:1.6}
.mm-modal-btns{display:flex;gap:8px;justify-content:flex-end}
.mm-modal-cancel{font-family:'Sora',sans-serif;font-size:13px;font-weight:600;padding:8px 18px;border-radius:8px;background:var(--gray-dim);color:var(--muted);border:none;cursor:pointer}
.mm-modal-cancel:hover{background:var(--line)}
.mm-modal-del{font-family:'Sora',sans-serif;font-size:13px;font-weight:600;padding:8px 18px;border-radius:8px;background:var(--rose);color:#fff;border:none;cursor:pointer}
.mm-modal-del:hover{filter:brightness(.9)}

/* toast */
.mm-toast{display:none;position:fixed;bottom:22px;right:22px;z-index:9999;background:var(--ink);color:#fff;font-family:'Sora',sans-serif;font-size:13px;font-weight:600;padding:11px 18px;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.2);align-items:center;gap:8px;animation:tup .22s ease}
.mm-toast.show{display:flex}
.mm-toast.error{background:var(--rose)}
@keyframes tup{from{transform:translateY(12px);opacity:0}to{transform:translateY(0);opacity:1}}
</style>
@endpush

@section('content')
<div class="mm-wrap">
<div class="mm-inner">

    {{-- HEADER --}}
    <div class="mm-hd">
        <div>
            <h1 class="mm-title">Menu Management</h1>
            <p class="mm-sub">Kelola semua item menu dan ketersediaannya</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="mm-btn-add">
            <i class="fas fa-plus"></i> Tambah Menu
        </a>
    </div>

    {{-- STATS --}}
    @php
        $totalMenus     = $menus->total();
        $availCount     = \App\Models\Menu::where('is_available', true)->count();
        $unavailCount   = \App\Models\Menu::where('is_available', false)->count();
        $categoryCount  = \App\Models\Category::count();
    @endphp
    <div class="mm-stats">
        <div class="mm-stat">
            <div class="mm-sbar" style="background:#2563eb"></div>
            <div class="mm-srow"><div class="mm-sico" style="background:#dbeafe;color:#2563eb"><i class="fas fa-bowl-food"></i></div><span class="mm-snum">{{ $totalMenus }}</span></div>
            <div class="mm-slbl">Total Menu</div>
        </div>
        <div class="mm-stat">
            <div class="mm-sbar" style="background:#16a34a"></div>
            <div class="mm-srow"><div class="mm-sico" style="background:#dcfce7;color:#16a34a"><i class="fas fa-circle-check"></i></div><span class="mm-snum">{{ $availCount }}</span></div>
            <div class="mm-slbl">Tersedia</div>
        </div>
        <div class="mm-stat">
            <div class="mm-sbar" style="background:#e11d48"></div>
            <div class="mm-srow"><div class="mm-sico" style="background:#ffe4e6;color:#e11d48"><i class="fas fa-circle-xmark"></i></div><span class="mm-snum">{{ $unavailCount }}</span></div>
            <div class="mm-slbl">Tidak Tersedia</div>
        </div>
        <div class="mm-stat">
            <div class="mm-sbar" style="background:#7c3aed"></div>
            <div class="mm-srow"><div class="mm-sico" style="background:#ede9fe;color:#7c3aed"><i class="fas fa-tags"></i></div><span class="mm-snum">{{ $categoryCount }}</span></div>
            <div class="mm-slbl">Kategori</div>
        </div>
    </div>

    {{-- TOOLBAR --}}
    <div class="mm-toolbar">
        <div class="mm-search-wrap">
            <i class="fas fa-search mm-search-ico"></i>
            <input type="text" id="menuSearch" class="mm-search" placeholder="Cari nama menu...">
        </div>
        <div class="mm-filter-wrap">
            <select id="catFilter" class="mm-filter-sel">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Category::all() as $cat)
                <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <select id="statusFilter" class="mm-filter-sel">
                <option value="">Semua Status</option>
                <option value="Available">Tersedia</option>
                <option value="Unavailable">Tidak Tersedia</option>
            </select>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="mm-table-card">
        <div class="mm-table-head-row">
            <span class="mm-tbl-title">Daftar Menu</span>
            <span class="mm-tbl-count" id="visibleCount">{{ $menus->count() }} item ditampilkan</span>
        </div>
        <div style="overflow-x:auto">
            <table class="mm-tbl" id="menuTable">
                <thead>
                    <tr>
                        <th style="width:60px">Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="r">Harga</th>
                        <th style="width:50px" class="c">Urutan</th>
                        <th class="c">Status</th>
                        <th class="r">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr data-name="{{ strtolower($menu->name) }}"
                        data-cat="{{ $menu->category->name }}"
                        data-status="{{ $menu->is_available ? 'Available' : 'Unavailable' }}">
                        <td>
                            @if($menu->image)
                                <img src="{{ Storage::url($menu->image) }}" class="mm-img" alt="{{ $menu->name }}">
                            @else
                                <div class="mm-img-placeholder"><i class="fas fa-utensils"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="mm-menu-name">{{ $menu->name }}</div>
                            @if($menu->description)
                            <div class="mm-menu-desc">{{ $menu->description }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="mm-cat-badge">
                                <i class="fas fa-tag" style="font-size:9px"></i>
                                {{ $menu->category->name }}
                            </span>
                        </td>
                        <td class="r">
                            <span class="mm-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        </td>
                        <td class="c">
                            <span class="mm-sort">{{ $menu->sort_order }}</span>
                        </td>
                        <td class="c">
                            <button class="mm-status-badge {{ $menu->is_available ? 's-avail' : 's-unavail' }}"
                                    onclick="toggleStatus({{ $menu->id }}, this)"
                                    title="Klik untuk ubah status">
                                <span class="mm-bdot"></span>
                                {{ $menu->is_available ? 'Tersedia' : 'Tidak Tersedia' }}
                            </button>
                        </td>
                        <td class="r">
                            <div class="mm-acts">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="mm-abtn mm-abtn-edit">
                                    <i class="fas fa-pen" style="font-size:9px"></i> Edit
                                </a>
                                <button onclick="openDeleteModal({{ $menu->id }}, '{{ $menu->name }}')"
                                        class="mm-abtn mm-abtn-del">
                                    <i class="fas fa-trash" style="font-size:9px"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="mm-empty"><div class="mm-empty-ico"><i class="fas fa-bowl-food"></i></div><h3>Belum Ada Menu</h3><p>Tambah menu pertama untuk mulai menerima pesanan</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mm-pagination">{{ $menus->links() }}</div>
    </div>

</div>
</div>

{{-- DELETE MODAL --}}
<div class="mm-modal-bg" id="deleteModal">
    <div class="mm-modal">
        <div class="mm-modal-ico" style="background:#ffe4e6;color:#e11d48"><i class="fas fa-trash"></i></div>
        <h3 class="mm-modal-title">Hapus Menu</h3>
        <p class="mm-modal-sub" id="deleteModalSub">Apakah Anda yakin ingin menghapus menu ini?</p>
        <div class="mm-modal-btns">
            <button class="mm-modal-cancel" onclick="closeDeleteModal()">Batal</button>
            <form id="deleteForm" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="mm-modal-del">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>
<div class="mm-toast" id="mmToast"></div>
@endsection

@push('scripts')
<script>
// Delete modal
function openDeleteModal(id, name) {
    document.getElementById('deleteModalSub').textContent = `Hapus "${name}"? Tindakan ini tidak dapat dibatalkan.`;
    document.getElementById('deleteForm').action = `/admin/menus/${id}`;
    document.getElementById('deleteModal').classList.add('open');
}

function closeDeleteModal() { 
    document.getElementById('deleteModal').classList.remove('open'); 
}

// Toggle status function - PERBAIKAN UTAMA
async function toggleStatus(id, btn) {
    // Disable button while processing
    btn.disabled = true;
    btn.style.opacity = '0.6';
    
    try {
        const response = await fetch(`/admin/menus/${id}/toggle-status`, {
            method: 'PATCH',
            headers: { 
                'Content-Type': 'application/json', 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            const isAvail = data.is_available;
            
            // Update button appearance
            btn.className = `mm-status-badge ${isAvail ? 's-avail' : 's-unavail'}`;
            btn.innerHTML = `<span class="mm-bdot"></span>${isAvail ? 'Tersedia' : 'Tidak Tersedia'}`;
            
            // Update row data attribute
            btn.closest('tr').dataset.status = isAvail ? 'Available' : 'Unavailable';
            
            // Update stats counters
            updateStatsCounters();
            
            // Show success message
            showToast(isAvail ? '✅ Menu diaktifkan' : '❌ Menu dinonaktifkan', 'success');
        } else {
            showToast(data.message || 'Gagal mengubah status', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Terjadi kesalahan, coba lagi', 'error');
    } finally {
        // Re-enable button
        btn.disabled = false;
        btn.style.opacity = '1';
    }
}

// Update stats counters without page reload
function updateStatsCounters() {
    fetch('/admin/menus/stats')
        .then(response => response.json())
        .then(data => {
            // Update the stats cards
            const statNumbers = document.querySelectorAll('.mm-snum');
            if (statNumbers.length >= 3) {
                statNumbers[0].textContent = data.total;
                statNumbers[1].textContent = data.available;
                statNumbers[2].textContent = data.unavailable;
            }
        })
        .catch(error => console.error('Error updating stats:', error));
}

// Search & filter
function applyFilters() {
    const q   = document.getElementById('menuSearch').value.toLowerCase();
    const cat = document.getElementById('catFilter').value;
    const st  = document.getElementById('statusFilter').value;
    let vis   = 0;
    
    document.querySelectorAll('#menuTable tbody tr').forEach(row => {
        if (!row.dataset.name) return;
        const show = row.dataset.name.includes(q)
            && (!cat || row.dataset.cat === cat)
            && (!st  || row.dataset.status === st);
        row.style.display = show ? '' : 'none';
        if (show) vis++;
    });
    document.getElementById('visibleCount').textContent = `${vis} item ditampilkan`;
}

// Toast notification
function showToast(msg, type = 'success') {
    const t = document.getElementById('mmToast');
    t.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}" style="font-size:11px"></i> ${msg}`;
    t.className = `mm-toast show${type === 'error' ? ' error' : ''}`;
    setTimeout(() => t.className = 'mm-toast', 3000);
}

// Event listeners
document.getElementById('menuSearch')?.addEventListener('input', applyFilters);
document.getElementById('catFilter')?.addEventListener('change', applyFilters);
document.getElementById('statusFilter')?.addEventListener('change', applyFilters);

// Initialize
document.querySelectorAll('.mm-modal-bg').forEach(b => b.addEventListener('click', e => { 
    if(e.target === b) b.classList.remove('open'); 
}));

@if(session('success')) 
document.addEventListener('DOMContentLoaded', () => showToast('{{ session('success') }}', 'success')); 
@endif
@if(session('error'))   
document.addEventListener('DOMContentLoaded', () => showToast('{{ session('error') }}', 'error')); 
@endif
</script>
@endpush