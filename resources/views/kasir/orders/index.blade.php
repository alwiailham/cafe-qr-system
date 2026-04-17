@extends('layouts.app')

@section('title', 'Order Management')

@push('styles')
<style>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

*,*::before,*::after{box-sizing:border-box}

:root{
    --ink:#0d0f12; --ink-2:#1e2228; --ink-3:#374151;
    --muted:#6b7280; --line:#e5e7eb; --surface:#f9fafb; --white:#fff;
    --blue:#2563eb; --blue-dim:#dbeafe; --blue-text:#1d4ed8;
    --amber:#d97706; --amber-dim:#fef3c7; --amber-text:#92400e;
    --orange:#ea580c; --orange-dim:#ffedd5; --orange-text:#9a3412;
    --green:#16a34a; --green-dim:#dcfce7; --green-text:#14532d;
    --purple:#7c3aed; --purple-dim:#ede9fe; --purple-text:#4c1d95;
    --rose:#e11d48; --rose-dim:#ffe4e6; --rose-text:#9f1239;
    --gray-dim:#f3f4f6; --gray-text:#374151;
}

.om-wrap{
    font-family:'Sora',sans-serif;
    background:var(--surface);
    min-height:100vh;
    color:var(--ink);
    padding:28px 20px 48px;
}
.om-inner{max-width:1280px;margin:0 auto}

/* ── PAGE HEADER ─────────────────────────── */
.om-page-header{
    display:flex;justify-content:space-between;align-items:flex-start;
    gap:16px;flex-wrap:wrap;margin-bottom:28px;
}
.om-page-title{font-size:22px;font-weight:700;color:var(--ink);margin:0 0 4px}
.om-page-sub{font-size:12.5px;color:var(--muted)}

/* ── STAT STRIP ──────────────────────────── */
.om-stats{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:12px;
    margin-bottom:24px;
}
@media(max-width:1024px){.om-stats{grid-template-columns:repeat(3,1fr)}}
@media(max-width:600px) {.om-stats{grid-template-columns:repeat(2,1fr)}}

.om-stat{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:12px;
    padding:14px 16px;
    position:relative;
    overflow:hidden;
    cursor:default;
    transition:transform .16s,box-shadow .16s;
    text-decoration:none;
    display:block;
}
.om-stat:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.07)}
.om-stat-stripe{position:absolute;top:0;left:0;right:0;height:3px;border-radius:12px 12px 0 0}
.om-stat-row{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:7px}
.om-stat-ico{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px}
.om-stat-num{font-family:'JetBrains Mono',monospace;font-size:26px;font-weight:500;color:var(--ink);line-height:1}
.om-stat-label{font-size:11px;font-weight:600;color:var(--muted)}

/* ── FILTER TABS ─────────────────────────── */
.om-tabs-wrap{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:12px;
    padding:0 16px;
    margin-bottom:22px;
    overflow-x:auto;
}
.om-tabs{display:flex;gap:0;white-space:nowrap}
.om-tab{
    padding:14px 16px;
    font-family:'Sora',sans-serif;
    font-size:12.5px;
    font-weight:600;
    color:var(--muted);
    text-decoration:none;
    border-bottom:2px solid transparent;
    transition:color .14s,border-color .14s;
    display:inline-flex;
    align-items:center;
    gap:7px;
}
.om-tab:hover{color:var(--ink)}
.om-tab.active{color:var(--blue);border-bottom-color:var(--blue)}
.om-tab-count{
    font-family:'JetBrains Mono',monospace;
    font-size:10.5px;
    font-weight:500;
    padding:1px 6px;
    border-radius:99px;
    background:var(--blue-dim);
    color:var(--blue-text);
}
.om-tab:not(.active) .om-tab-count{background:var(--gray-dim);color:var(--muted)}

/* ── ORDERS GRID ─────────────────────────── */
.om-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px;
}
@media(max-width:1100px){.om-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px) {.om-grid{grid-template-columns:1fr}}

/* ORDER CARD */
.om-card{
    background:var(--white);
    border:1px solid var(--line);
    border-radius:14px;
    overflow:hidden;
    transition:transform .18s,box-shadow .18s;
    display:flex;
    flex-direction:column;
}
.om-card:hover{transform:translateY(-3px);box-shadow:0 10px 28px rgba(0,0,0,.08)}

/* card top stripe */
.om-card-stripe{height:3px}

/* card header */
.om-card-head{padding:14px 16px 12px;border-bottom:1px solid var(--line)}
.om-card-head-row{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:8px}
.om-card-code{
    font-family:'JetBrains Mono',monospace;
    font-size:13px;
    font-weight:500;
    color:var(--ink);
}
.om-badge{
    display:inline-flex;align-items:center;gap:4px;
    padding:3px 9px;border-radius:99px;
    font-size:10.5px;font-weight:700;letter-spacing:.04em;
    white-space:nowrap;flex-shrink:0;
}
.om-bdot{width:5px;height:5px;border-radius:50%;flex-shrink:0}

.b-pending  {background:var(--amber-dim);  color:var(--amber-text)}
.b-pending  .om-bdot{background:var(--amber)}
.b-unpaid   {background:var(--orange-dim); color:var(--orange-text)}
.b-unpaid   .om-bdot{background:var(--orange)}
.b-paid     {background:var(--green-dim);  color:var(--green-text)}
.b-paid     .om-bdot{background:var(--green);animation:blink 1.5s ease-in-out infinite}
.b-completed{background:var(--blue-dim);   color:var(--blue-text)}
.b-completed .om-bdot{background:var(--blue)}
.b-cancelled{background:var(--rose-dim);   color:var(--rose-text)}
.b-cancelled .om-bdot{background:var(--rose)}

@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

.om-card-meta{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.om-meta-chip{display:flex;align-items:center;gap:5px;font-size:12px;color:var(--muted)}
.om-meta-chip i{font-size:10px;color:var(--blue)}
.om-time-ago{font-size:11px;color:var(--muted);margin-left:auto;flex-shrink:0}

/* card items */
.om-card-items{padding:12px 16px;border-bottom:1px solid var(--line);flex:1}
.om-items-label{
    display:flex;align-items:center;gap:6px;
    font-size:11.5px;font-weight:600;color:var(--muted);
    margin-bottom:9px;
}
.om-items-label i{font-size:10px}
.om-item-row{
    display:flex;justify-content:space-between;align-items:center;
    padding:4px 0;
    font-size:12.5px;
}
.om-item-name{color:var(--ink-3);display:flex;align-items:center;gap:5px}
.om-item-qty{
    font-family:'JetBrains Mono',monospace;
    font-size:11px;
    color:var(--muted);
    background:var(--gray-dim);
    padding:1px 6px;
    border-radius:4px;
}
.om-item-price{
    font-family:'JetBrains Mono',monospace;
    font-size:12px;
    color:var(--muted);
}
.om-more-badge{
    display:inline-flex;align-items:center;gap:4px;
    margin-top:6px;
    font-size:11px;
    color:var(--blue-text);
    background:var(--blue-dim);
    padding:2px 8px;
    border-radius:5px;
}

/* card footer */
.om-card-foot{
    padding:12px 16px;
    background:var(--surface);
    border-top:1px solid var(--line);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}
.om-total-label{font-size:10.5px;font-weight:600;color:var(--muted);letter-spacing:.04em;text-transform:uppercase;margin-bottom:2px}
.om-total-amount{
    font-family:'JetBrains Mono',monospace;
    font-size:17px;
    font-weight:500;
    color:var(--blue-text);
}
.om-actions{display:flex;gap:6px;flex-wrap:wrap;align-items:center}

/* action buttons */
.om-btn{
    display:inline-flex;align-items:center;gap:5px;
    padding:6px 12px;
    border-radius:8px;
    font-family:'Sora',sans-serif;
    font-size:11.5px;
    font-weight:600;
    border:none;cursor:pointer;
    text-decoration:none;
    transition:filter .14s,transform .14s;
    line-height:1;
}
.om-btn:hover{filter:brightness(.9);transform:translateY(-1px)}
.om-btn:active{transform:scale(.97)}

.om-btn-detail  {background:var(--ink);color:#fff}
.om-btn-pay     {background:var(--green);color:#fff}
.om-btn-complete{background:var(--purple);color:#fff}
.om-btn-print   {background:var(--blue);color:#fff}
.om-btn-cancel  {background:transparent;color:var(--rose);border:1px solid var(--rose-dim);background:var(--rose-dim)}

/* empty state */
.om-empty{
    grid-column:1/-1;
    padding:64px 24px;
    text-align:center;
    background:var(--white);
    border:1px solid var(--line);
    border-radius:14px;
}
.om-empty-ico{
    width:64px;height:64px;
    background:var(--surface);
    border-radius:18px;
    display:flex;align-items:center;justify-content:center;
    font-size:28px;color:var(--muted);
    margin:0 auto 16px;
}
.om-empty h3{font-size:16px;font-weight:600;color:var(--ink);margin:0 0 6px}
.om-empty p{font-size:13px;color:var(--muted);margin:0}

/* pagination */
.om-pagination{margin-top:22px}

/* ── MODAL ───────────────────────────────── */
.om-modal-bg{
    display:none;
    position:fixed;inset:0;
    background:rgba(0,0,0,.45);
    z-index:1000;
    align-items:center;justify-content:center;
    padding:20px;
}
.om-modal-bg.open{display:flex}
.om-modal{
    background:var(--white);
    border-radius:16px;
    padding:28px;
    max-width:420px;
    width:100%;
    box-shadow:0 24px 60px rgba(0,0,0,.18);
    animation:modal-in .2s ease;
}
@keyframes modal-in{from{transform:scale(.95);opacity:0}to{transform:scale(1);opacity:1}}
.om-modal-icon{
    width:52px;height:52px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    font-size:22px;margin-bottom:16px;
}
.om-modal-title{font-size:16px;font-weight:700;color:var(--ink);margin:0 0 6px}
.om-modal-sub{font-size:13px;color:var(--muted);margin:0 0 20px}
.om-modal-textarea{
    font-family:'Sora',sans-serif;
    font-size:13px;
    width:100%;padding:10px 12px;
    border:1px solid var(--line);
    border-radius:8px;outline:none;
    resize:vertical;min-height:72px;
    color:var(--ink);
    transition:border-color .14s;
    margin-bottom:16px;
}
.om-modal-textarea:focus{border-color:var(--blue)}
.om-modal-btns{display:flex;gap:8px;justify-content:flex-end}
.om-modal-cancel{
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    padding:8px 18px;border-radius:8px;
    background:var(--gray-dim);color:var(--muted);border:none;cursor:pointer;
    transition:background .14s;
}
.om-modal-cancel:hover{background:var(--line)}
.om-modal-confirm{
    font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
    padding:8px 18px;border-radius:8px;
    border:none;cursor:pointer;color:#fff;
    transition:filter .14s;
}
.om-modal-confirm:hover{filter:brightness(.9)}
</style>
@endpush

@section('content')
<div class="om-wrap">
<div class="om-inner">

    {{-- ══════ PAGE HEADER ══════ --}}
    <div class="om-page-header">
        <div>
            <h1 class="om-page-title">Order Management</h1>
            <p class="om-page-sub">Monitor dan kelola semua pesanan secara real-time</p>
        </div>
    </div>

    {{-- ══════ STAT STRIP ══════ --}}
    @php
        $statDefs = [
            ['key'=>'pending',   'label'=>'Pending',   'icon'=>'hourglass-half','bar'=>'#d97706','bg'=>'#fef3c7','ic'=>'#d97706'],
            ['key'=>'unpaid',    'label'=>'Unpaid',    'icon'=>'credit-card',   'bar'=>'#ea580c','bg'=>'#ffedd5','ic'=>'#ea580c'],
            ['key'=>'paid',      'label'=>'Paid',      'icon'=>'check-circle',  'bar'=>'#16a34a','bg'=>'#dcfce7','ic'=>'#16a34a'],
            ['key'=>'completed', 'label'=>'Completed', 'icon'=>'check-double',  'bar'=>'#2563eb','bg'=>'#dbeafe','ic'=>'#2563eb'],
            ['key'=>'cancelled', 'label'=>'Cancelled', 'icon'=>'ban',           'bar'=>'#e11d48','bg'=>'#ffe4e6','ic'=>'#e11d48'],
        ];
        $currentStatus = request('status', 'all');
    @endphp

    <div class="om-stats">
        @foreach($statDefs as $s)
        <a href="{{ route('kasir.orders.index') }}?status={{ $s['key'] }}" class="om-stat">
            <div class="om-stat-stripe" style="background:{{ $s['bar'] }}"></div>
            <div class="om-stat-row">
                <div class="om-stat-ico" style="background:{{ $s['bg'] }};color:{{ $s['ic'] }}">
                    <i class="fas fa-{{ $s['icon'] }}"></i>
                </div>
                <span class="om-stat-num">{{ $statusCounts[$s['key']] ?? 0 }}</span>
            </div>
            <div class="om-stat-label">{{ $s['label'] }}</div>
        </a>
        @endforeach
    </div>

    {{-- ══════ FILTER TABS ══════ --}}
    @php
        $tabs = [
            'all'        => ['label'=>'Active',    'count'=> ($statusCounts['pending']??0)+($statusCounts['unpaid']??0)+($statusCounts['paid']??0)],
            'pending'    => ['label'=>'Pending',   'count'=>$statusCounts['pending']??0],
            'unpaid'     => ['label'=>'Unpaid',    'count'=>$statusCounts['unpaid']??0],
            'paid'       => ['label'=>'Paid',      'count'=>$statusCounts['paid']??0],
            'completed'  => ['label'=>'Completed', 'count'=>$statusCounts['completed']??0],
            'cancelled'  => ['label'=>'Cancelled', 'count'=>$statusCounts['cancelled']??0],
            'all_orders' => ['label'=>'Semua',     'count'=>array_sum($statusCounts ?? [])],
        ];
    @endphp

    <div class="om-tabs-wrap">
        <nav class="om-tabs">
            @foreach($tabs as $key => $tab)
            <a href="{{ route('kasir.orders.index') }}?status={{ $key }}"
               class="om-tab {{ $currentStatus === $key ? 'active' : '' }}">
                {{ $tab['label'] }}
                <span class="om-tab-count">{{ $tab['count'] }}</span>
            </a>
            @endforeach
        </nav>
    </div>

    {{-- ══════ ORDERS GRID ══════ --}}
    <div class="om-grid">
        @forelse($orders as $order)
        @php
            $stripe = match($order->status) {
                'pending'   => '#d97706',
                'unpaid'    => '#ea580c',
                'paid'      => '#16a34a',
                'completed' => '#2563eb',
                default     => '#e11d48',
            };
        @endphp
        <div class="om-card">
            <div class="om-card-stripe" style="background:{{ $stripe }}"></div>

            {{-- Head --}}
            <div class="om-card-head">
                <div class="om-card-head-row">
                    <span class="om-card-code">{{ $order->order_code }}</span>
                    <span class="om-badge b-{{ $order->status }}">
                        <span class="om-bdot"></span>
                        {{ strtoupper($order->status) }}
                    </span>
                </div>
                <div class="om-card-meta">
                    <div class="om-meta-chip">
                        <i class="fas fa-chair"></i>
                        Meja {{ $order->table->table_number ?? 'N/A' }}
                    </div>
                    <div class="om-meta-chip">
                        <i class="fas fa-clock"></i>
                        {{ $order->created_at->format('H:i') }}
                    </div>
                    <span class="om-time-ago">{{ $order->created_at->diffForHumans() }}</span>
                </div>
            </div>

            {{-- Items --}}
            <div class="om-card-items">
                <div class="om-items-label">
                    <i class="fas fa-utensils"></i>
                    {{ $order->items->count() }} item{{ $order->items->count() > 1 ? 's' : '' }}
                </div>
                @foreach($order->items->take(3) as $item)
                <div class="om-item-row">
                    <span class="om-item-name">
                        {{ $item->menu_name }}
                        <span class="om-item-qty">x{{ $item->qty }}</span>
                    </span>
                    <span class="om-item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
                @if($order->items->count() > 3)
                <div class="om-more-badge">
                    <i class="fas fa-plus" style="font-size:9px"></i>
                    {{ $order->items->count() - 3 }} item lainnya
                </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="om-card-foot">
                <div>
                    <div class="om-total-label">Total</div>
                    <div class="om-total-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                </div>
                <div class="om-actions">
                    <a href="{{ route('kasir.orders.show', $order) }}" class="om-btn om-btn-detail">
                        <i class="fas fa-arrow-right" style="font-size:10px"></i> Detail
                    </a>

                    @if($order->status === 'unpaid')
                    <button onclick="doConfirmPayment({{ $order->id }})" class="om-btn om-btn-pay">
                        <i class="fas fa-check" style="font-size:10px"></i> Pay
                    </button>
                    @endif

                    @if($order->status === 'paid')
                    <button onclick="doComplete({{ $order->id }})" class="om-btn om-btn-complete">
                        <i class="fas fa-check-double" style="font-size:10px"></i> Complete
                    </button>
                    @endif

                    @if($order->status === 'completed')
                    <button onclick="doPrint({{ $order->id }})" class="om-btn om-btn-print">
                        <i class="fas fa-print" style="font-size:10px"></i> Print
                    </button>
                    @endif

                    @if(in_array($order->status, ['pending','unpaid','paid']))
                    <button onclick="openCancelModal({{ $order->id }})" class="om-btn om-btn-cancel">
                        <i class="fas fa-ban" style="font-size:10px"></i> Cancel
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="om-empty">
            <div class="om-empty-ico"><i class="fas fa-clipboard-list"></i></div>
            <h3>Tidak Ada Order</h3>
            <p>
                @if(request('status') && !in_array(request('status'), ['all','all_orders']))
                    Tidak ada order dengan status "{{ request('status') }}"
                @else
                    Semua pesanan telah diproses
                @endif
            </p>
        </div>
        @endforelse
    </div>

    <div class="om-pagination">{{ $orders->appends(request()->query())->links() }}</div>

</div>
</div>

{{-- ══════ CANCEL MODAL ══════ --}}
<div class="om-modal-bg" id="cancelModal">
    <div class="om-modal">
        <div class="om-modal-icon" style="background:#ffe4e6;color:#e11d48">
            <i class="fas fa-ban"></i>
        </div>
        <h3 class="om-modal-title">Batalkan Order</h3>
        <p class="om-modal-sub">Masukkan alasan pembatalan. Tindakan ini tidak dapat dibatalkan.</p>
        <textarea class="om-modal-textarea" id="cancelReason" placeholder="Contoh: Pelanggan membatalkan pesanan..."></textarea>
        <div class="om-modal-btns">
            <button class="om-modal-cancel" onclick="closeCancelModal()">Batal</button>
            <button class="om-modal-confirm" id="cancelConfirmBtn" style="background:#e11d48" onclick="submitCancel()">
                Ya, Batalkan
            </button>
        </div>
    </div>
</div>

{{-- ══════ CONFIRM PAYMENT MODAL ══════ --}}
<div class="om-modal-bg" id="payModal">
    <div class="om-modal">
        <div class="om-modal-icon" style="background:#dcfce7;color:#16a34a">
            <i class="fas fa-check-circle"></i>
        </div>
        <h3 class="om-modal-title">Konfirmasi Pembayaran</h3>
        <p class="om-modal-sub">Apakah pembayaran cash untuk order ini sudah diterima?</p>
        <div class="om-modal-btns">
            <button class="om-modal-cancel" onclick="closePayModal()">Batal</button>
            <button class="om-modal-confirm" id="payConfirmBtn" style="background:#16a34a" onclick="submitPay()">
                Ya, Konfirmasi
            </button>
        </div>
    </div>
</div>

{{-- ══════ COMPLETE MODAL ══════ --}}
<div class="om-modal-bg" id="completeModal">
    <div class="om-modal">
        <div class="om-modal-icon" style="background:#ede9fe;color:#7c3aed">
            <i class="fas fa-check-double"></i>
        </div>
        <h3 class="om-modal-title">Selesaikan Order</h3>
        <p class="om-modal-sub">Tandai order ini sebagai selesai? Pesanan telah disajikan kepada customer.</p>
        <div class="om-modal-btns">
            <button class="om-modal-cancel" onclick="closeCompleteModal()">Batal</button>
            <button class="om-modal-confirm" id="completeConfirmBtn" style="background:#7c3aed" onclick="submitComplete()">
                Ya, Selesaikan
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let _cancelOrderId   = null;
let _payOrderId      = null;
let _completeOrderId = null;
const csrf = () => document.querySelector('meta[name="csrf-token"]').content;

/* ── helpers ── */
function showToast(msg, type = 'success') {
    const t = document.createElement('div');
    t.style.cssText = `
        position:fixed;bottom:24px;right:24px;z-index:9999;
        background:${type === 'success' ? '#0d0f12' : '#e11d48'};
        color:#fff;font-family:'Sora',sans-serif;font-size:13px;font-weight:600;
        padding:12px 20px;border-radius:10px;
        box-shadow:0 8px 24px rgba(0,0,0,.18);
        animation:slideUp .25s ease;
    `;
    t.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}" style="margin-right:8px"></i>${msg}`;
    document.body.appendChild(t);
    const style = document.createElement('style');
    style.textContent = '@keyframes slideUp{from{transform:translateY(16px);opacity:0}to{transform:translateY(0);opacity:1}}';
    document.head.appendChild(style);
    setTimeout(() => t.remove(), 3000);
}

async function apiCall(url, method, body = null) {
    const opts = {
        method,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() }
    };
    if (body) opts.body = JSON.stringify(body);
    const res  = await fetch(url, opts);
    return res.json();
}

/* ── cancel ── */
function openCancelModal(id) {
    _cancelOrderId = id;
    document.getElementById('cancelReason').value = '';
    document.getElementById('cancelModal').classList.add('open');
}
function closeCancelModal() {
    document.getElementById('cancelModal').classList.remove('open');
}
async function submitCancel() {
    const reason = document.getElementById('cancelReason').value.trim();
    if (!reason) { document.getElementById('cancelReason').focus(); return; }
    const btn = document.getElementById('cancelConfirmBtn');
    btn.textContent = 'Membatalkan…'; btn.disabled = true;
    try {
        const data = await apiCall(`/kasir/orders/${_cancelOrderId}/cancel`, 'POST', { reason });
        closeCancelModal();
        if (data.success) { showToast('Order berhasil dibatalkan'); setTimeout(() => location.reload(), 1000); }
        else showToast(data.message || 'Gagal membatalkan', 'error');
    } catch { showToast('Terjadi kesalahan', 'error'); }
    finally { btn.textContent = 'Ya, Batalkan'; btn.disabled = false; }
}

/* ── payment ── */
function doConfirmPayment(id) {
    _payOrderId = id;
    document.getElementById('payModal').classList.add('open');
}
function closePayModal() {
    document.getElementById('payModal').classList.remove('open');
}
async function submitPay() {
    const btn = document.getElementById('payConfirmBtn');
    btn.textContent = 'Memproses…'; btn.disabled = true;
    try {
        const data = await apiCall(`/kasir/orders/${_payOrderId}/confirm-payment`, 'PATCH');
        closePayModal();
        if (data.success) { showToast('Pembayaran berhasil dikonfirmasi'); setTimeout(() => location.reload(), 1000); }
        else showToast(data.message || 'Gagal konfirmasi', 'error');
    } catch { showToast('Terjadi kesalahan', 'error'); }
    finally { btn.textContent = 'Ya, Konfirmasi'; btn.disabled = false; }
}

/* ── complete ── */
function doComplete(id) {
    _completeOrderId = id;
    document.getElementById('completeModal').classList.add('open');
}
function closeCompleteModal() {
    document.getElementById('completeModal').classList.remove('open');
}
async function submitComplete() {
    const btn = document.getElementById('completeConfirmBtn');
    btn.textContent = 'Memproses…'; btn.disabled = true;
    try {
        const data = await apiCall(`/kasir/orders/${_completeOrderId}/complete`, 'PATCH');
        closeCompleteModal();
        if (data.success) { showToast('Order selesai'); setTimeout(() => location.reload(), 1000); }
        else showToast(data.message || 'Gagal', 'error');
    } catch { showToast('Terjadi kesalahan', 'error'); }
    finally { btn.textContent = 'Ya, Selesaikan'; btn.disabled = false; }
}

/* ── print ── */
async function doPrint(id) {
    try {
        const data = await apiCall(`/kasir/orders/${id}/print`, 'POST');
        if (data.success) showToast('Struk berhasil dikirim ke printer');
        else showToast(data.message || 'Gagal print', 'error');
    } catch { showToast('Terjadi kesalahan', 'error'); }
}

/* close modal on backdrop click */
document.querySelectorAll('.om-modal-bg').forEach(bg => {
    bg.addEventListener('click', e => {
        if (e.target === bg) bg.classList.remove('open');
    });
});
</script>
@endpush