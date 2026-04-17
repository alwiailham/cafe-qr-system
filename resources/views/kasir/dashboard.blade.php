@extends('layouts.app')

@section('title', 'Kasir Dashboard')

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');

    :root {
        --ink:        #0d0f12;
        --ink-2:      #1e2228;
        --ink-3:      #2e3440;
        --muted:      #6b7280;
        --line:       #e5e7eb;
        --surface:    #f9fafb;
        --white:      #ffffff;
        --blue:       #2563eb;
        --blue-dim:   #dbeafe;
        --blue-text:  #1d4ed8;
        --amber:      #d97706;
        --amber-dim:  #fef3c7;
        --amber-text: #92400e;
        --orange:     #ea580c;
        --orange-dim: #ffedd5;
        --orange-text:#9a3412;
        --green:      #16a34a;
        --green-dim:  #dcfce7;
        --green-text: #14532d;
        --rose:       #e11d48;
        --rose-dim:   #ffe4e6;
        --rose-text:  #9f1239;
    }

    *, *::before, *::after { box-sizing: border-box; }

    .ksr-wrap {
        font-family: 'Sora', sans-serif;
        background: var(--surface);
        min-height: 100vh;
        color: var(--ink);
        padding: 32px 24px 48px;
    }

    .ksr-inner { max-width: 1280px; margin: 0 auto; }

    /* ── TOP BAR ──────────────────────────────── */
    .ksr-topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 36px;
        flex-wrap: wrap;
    }

    .ksr-live-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--green);
        background: var(--green-dim);
        padding: 4px 10px 4px 8px;
        border-radius: 99px;
        margin-bottom: 10px;
    }

    .ksr-live-dot {
        width: 7px; height: 7px;
        background: var(--green);
        border-radius: 50%;
        animation: blink 1.8s ease-in-out infinite;
    }

    @keyframes blink {
        0%, 100% { opacity: 1; }
        50%       { opacity: .3; }
    }

    .ksr-title {
        font-size: 26px;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.2;
        margin: 0 0 10px;
    }

    .ksr-title em { color: var(--blue); font-style: normal; }

    .ksr-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
        font-size: 12.5px;
        color: var(--muted);
    }

    .ksr-meta-chip {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .ksr-meta-chip i { font-size: 11px; color: var(--blue); }

    .ksr-sep {
        width: 3px; height: 3px;
        background: #d1d5db;
        border-radius: 50%;
    }

    /* Revenue card */
    .ksr-rev {
        background: var(--ink);
        border-radius: 18px;
        padding: 22px 26px;
        min-width: 230px;
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    .ksr-rev::before {
        content: '';
        position: absolute;
        top: -28px; right: -28px;
        width: 90px; height: 90px;
        background: rgba(37, 99, 235, .35);
        border-radius: 50%;
    }

    .ksr-rev::after {
        content: '';
        position: absolute;
        bottom: -18px; right: 18px;
        width: 55px; height: 55px;
        background: rgba(22, 163, 74, .22);
        border-radius: 50%;
    }

    .ksr-rev-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: rgba(255,255,255,.45);
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .ksr-rev-amount {
        font-family: 'JetBrains Mono', monospace;
        font-size: 23px;
        font-weight: 500;
        color: #fff;
        line-height: 1;
        position: relative;
        z-index: 1;
    }

    .ksr-rev-sub {
        font-size: 11px;
        color: rgba(255,255,255,.35);
        margin-top: 7px;
        position: relative;
        z-index: 1;
    }

    /* ── STAT CARDS ───────────────────────────── */
    .ksr-stats {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 32px;
    }

    @media (max-width: 1100px) { .ksr-stats { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 600px)  { .ksr-stats { grid-template-columns: repeat(2, 1fr); } }

    .ksr-stat {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px 16px 14px;
        position: relative;
        overflow: hidden;
        transition: transform .18s, box-shadow .18s;
    }

    .ksr-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,.07);
    }

    .ksr-stat-top-bar {
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 14px 14px 0 0;
    }

    .ksr-stat-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 11px;
    }

    .ksr-stat-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .ksr-stat-num {
        font-family: 'JetBrains Mono', monospace;
        font-size: 28px;
        font-weight: 500;
        color: var(--ink);
        line-height: 1;
    }

    .ksr-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        margin-bottom: 9px;
    }

    .ksr-stat-bar {
        height: 3px;
        background: var(--line);
        border-radius: 99px;
        overflow: hidden;
    }

    .ksr-stat-fill {
        height: 100%;
        border-radius: 99px;
        width: 0;
        transition: width .9s cubic-bezier(.22,.84,.21,1);
    }

    /* ── QUICK ACTIONS ────────────────────────── */
    .ksr-section-hd {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 14px;
    }

    .ksr-section-name {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink);
    }

    .ksr-section-hint {
        font-size: 11.5px;
        color: var(--muted);
        margin-top: 2px;
    }

    .ksr-all-link {
        font-size: 12px;
        font-weight: 600;
        color: var(--blue);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: gap .14s;
    }

    .ksr-all-link:hover { gap: 8px; }

    .ksr-actions-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 32px;
    }

    @media (max-width: 768px) { .ksr-actions-grid { grid-template-columns: repeat(2, 1fr); } }

    .ksr-action {
        display: block;
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 18px 14px;
        text-align: center;
        text-decoration: none;
        transition: transform .18s, box-shadow .18s, border-color .18s;
    }

    .ksr-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,.07);
    }

    .ksr-action-ico {
        width: 46px; height: 46px;
        border-radius: 12px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: transform .2s;
    }

    .ksr-action:hover .ksr-action-ico { transform: scale(1.1); }

    .ksr-action-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 3px;
    }

    .ksr-action-count { font-size: 11.5px; color: var(--muted); }

    .ksr-action--dark {
        background: var(--ink);
        border-color: transparent;
    }

    .ksr-action--dark .ksr-action-name  { color: #fff; }
    .ksr-action--dark .ksr-action-count { color: rgba(255,255,255,.45); }

    /* ── TABLE CARD ───────────────────────────── */
    .ksr-card {
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 16px;
        overflow: hidden;
    }

    .ksr-card-head {
        padding: 18px 22px;
        border-bottom: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        background: var(--white);
    }

    .ksr-card-head-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ksr-fire-ico {
        width: 34px; height: 34px;
        background: #fff4e6;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .ksr-card-controls {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ksr-select {
        font-family: 'Sora', sans-serif;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--ink);
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 8px;
        padding: 7px 30px 7px 11px;
        outline: none;
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%236b7280'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 9px center;
        cursor: pointer;
        transition: border-color .14s;
    }

    .ksr-select:focus { border-color: var(--blue); }

    /* table */
    .ksr-tbl { width: 100%; border-collapse: collapse; }

    .ksr-tbl thead th {
        padding: 11px 20px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        color: var(--muted);
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        text-align: left;
        white-space: nowrap;
    }

    .ksr-tbl thead th.r { text-align: right; }
    .ksr-tbl thead th.c { text-align: center; }

    .ksr-tbl tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background .1s;
    }

    .ksr-tbl tbody tr:last-child { border-bottom: none; }
    .ksr-tbl tbody tr:hover { background: #f5f8ff; }

    .ksr-tbl td {
        padding: 13px 20px;
        font-size: 13px;
        color: var(--ink-3);
        vertical-align: middle;
    }

    .ksr-tbl td.r { text-align: right; }
    .ksr-tbl td.c { text-align: center; }

    .ksr-order-cell {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .ksr-order-ico {
        width: 32px; height: 32px;
        background: var(--blue-dim);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        color: var(--blue-text);
        flex-shrink: 0;
    }

    .ksr-order-code {
        font-family: 'JetBrains Mono', monospace;
        font-size: 12.5px;
        font-weight: 500;
        color: var(--ink);
    }

    .ksr-meja {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
    }

    .ksr-meja i { font-size: 11px; color: var(--muted); }

    .ksr-price {
        font-family: 'JetBrains Mono', monospace;
        font-size: 13px;
        font-weight: 500;
        color: var(--blue-text);
    }

    /* badges */
    .ksr-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .ksr-bdot {
        width: 6px; height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .badge-pending   { background: var(--amber-dim);  color: var(--amber-text); }
    .badge-pending .ksr-bdot  { background: var(--amber); }
    .badge-unpaid    { background: var(--orange-dim); color: var(--orange-text); }
    .badge-unpaid .ksr-bdot   { background: var(--orange); }
    .badge-paid      { background: var(--green-dim);  color: var(--green-text); }
    .badge-paid .ksr-bdot     { background: var(--green); animation: blink 1.5s ease-in-out infinite; }
    .badge-completed { background: var(--blue-dim);   color: var(--blue-text); }
    .badge-cancelled { background: var(--rose-dim);   color: var(--rose-text); }

    .ksr-time {
        font-family: 'JetBrains Mono', monospace;
        font-size: 12px;
        color: var(--muted);
        background: var(--surface);
        padding: 3px 8px;
        border-radius: 6px;
    }

    .ksr-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 14px;
        background: var(--ink);
        color: #fff;
        border-radius: 8px;
        font-family: 'Sora', sans-serif;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: background .14s, transform .14s;
    }

    .ksr-btn:hover {
        background: var(--ink-2);
        transform: translateY(-1px);
    }

    /* empty state */
    .ksr-empty {
        padding: 64px 24px;
        text-align: center;
    }

    .ksr-empty-ico {
        width: 64px; height: 64px;
        background: var(--surface);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: var(--muted);
        margin: 0 auto 18px;
    }

    .ksr-empty h3 {
        font-size: 15px;
        font-weight: 600;
        color: var(--ink);
        margin: 0 0 6px;
    }

    .ksr-empty p {
        font-size: 13px;
        color: var(--muted);
        margin: 0;
    }
</style>
@endpush

@section('content')
<div class="ksr-wrap">
<div class="ksr-inner">

    {{-- ══════ TOP BAR ══════ --}}
    <div class="ksr-topbar">
        <div>
            <div class="ksr-live-pill">
                <span class="ksr-live-dot"></span>
                Active Session
            </div>
            <h1 class="ksr-title">Welcome back, <em>{{ Auth::user()->name }}</em></h1>
            <div class="ksr-meta">
                <div class="ksr-meta-chip">
                    <i class="fas fa-calendar"></i>
                    <span>{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
                <div class="ksr-sep"></div>
                <div class="ksr-meta-chip">
                    <i class="fas fa-clock"></i>
                    <span id="ksr-clock">{{ now()->format('H:i') }}</span>
                </div>
                <div class="ksr-sep"></div>
                <div class="ksr-meta-chip">
                    <i class="fas fa-receipt"></i>
                    <span>{{ $todayOrders ?? 0 }} orders hari ini</span>
                </div>
            </div>
        </div>

        <div class="ksr-rev">
            <div class="ksr-rev-label">Today's Revenue</div>
            <div class="ksr-rev-amount">Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}</div>
            <div class="ksr-rev-sub">dari transaksi yang selesai</div>
        </div>
    </div>

    {{-- ══════ STAT CARDS ══════ --}}
    @php
        $stats = [
            ['key'=>'pending',   'label'=>'Pending',        'icon'=>'hourglass-half', 'bg'=>'#fef3c7','ic'=>'#d97706','bar'=>'#d97706'],
            ['key'=>'unpaid',    'label'=>'Unpaid',         'icon'=>'credit-card',    'bg'=>'#ffedd5','ic'=>'#ea580c','bar'=>'#ea580c'],
            ['key'=>'paid',      'label'=>'Ready to Serve', 'icon'=>'utensils',       'bg'=>'#dcfce7','ic'=>'#16a34a','bar'=>'#16a34a'],
            ['key'=>'completed', 'label'=>'Completed',      'icon'=>'check-double',   'bg'=>'#dbeafe','ic'=>'#2563eb','bar'=>'#2563eb'],
            ['key'=>'cancelled', 'label'=>'Cancelled',      'icon'=>'ban',            'bg'=>'#ffe4e6','ic'=>'#e11d48','bar'=>'#e11d48'],
        ];
        $total = max(array_sum(array_map(fn($s) => $statusCounts[$s['key']] ?? 0, $stats)), 1);
    @endphp

    <div class="ksr-stats">
        @foreach($stats as $s)
        @php $cnt = $statusCounts[$s['key']] ?? 0; $pct = round($cnt / $total * 100); @endphp
        <div class="ksr-stat">
            <div class="ksr-stat-top-bar" style="background:{{ $s['bar'] }}"></div>
            <div class="ksr-stat-row">
                <div class="ksr-stat-icon" style="background:{{ $s['bg'] }};color:{{ $s['ic'] }}">
                    <i class="fas fa-{{ $s['icon'] }}"></i>
                </div>
                <span class="ksr-stat-num">{{ $cnt }}</span>
            </div>
            <div class="ksr-stat-label">{{ $s['label'] }}</div>
            <div class="ksr-stat-bar">
                <div class="ksr-stat-fill" data-w="{{ $pct }}" style="background:{{ $s['bar'] }}"></div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ══════ QUICK ACTIONS ══════ --}}
    <div>
        <div class="ksr-section-hd">
            <div>
                <div class="ksr-section-name">Quick Actions</div>
                <div class="ksr-section-hint">Akses cepat ke operasi utama</div>
            </div>
        </div>

        <div class="ksr-actions-grid">
            <a href="{{ route('kasir.orders.index') }}?status=pending" class="ksr-action">
                <div class="ksr-action-ico" style="background:#fef3c7;color:#d97706">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="ksr-action-name">Pending</div>
                <div class="ksr-action-count">{{ $statusCounts['pending'] ?? 0 }} pesanan</div>
            </a>

            <a href="{{ route('kasir.orders.index') }}?status=unpaid" class="ksr-action">
                <div class="ksr-action-ico" style="background:#ffedd5;color:#ea580c">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="ksr-action-name">Unpaid</div>
                <div class="ksr-action-count">{{ $statusCounts['unpaid'] ?? 0 }} pesanan</div>
            </a>

            <a href="{{ route('kasir.orders.index') }}?status=paid" class="ksr-action">
                <div class="ksr-action-ico" style="background:#dcfce7;color:#16a34a">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="ksr-action-name">Ready to Serve</div>
                <div class="ksr-action-count">{{ $statusCounts['paid'] ?? 0 }} pesanan</div>
            </a>

            <a href="{{ route('kasir.reports.index') }}" class="ksr-action ksr-action--dark">
                <div class="ksr-action-ico" style="background:rgba(255,255,255,.1);color:#fff">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="ksr-action-name">Sales Report</div>
                <div class="ksr-action-count">Lihat analitik</div>
            </a>
        </div>
    </div>

    {{-- ══════ ACTIVE ORDERS TABLE ══════ --}}
    <div class="ksr-card">
        <div class="ksr-card-head">
            <div class="ksr-card-head-left">
                <div class="ksr-fire-ico">🔥</div>
                <div>
                    <div class="ksr-section-name">Active Orders</div>
                    <div class="ksr-section-hint">Pesanan yang memerlukan penanganan segera</div>
                </div>
            </div>
            <div class="ksr-card-controls">
                <select id="statusFilter" class="ksr-select">
                    <option value="all">Semua Order Aktif</option>
                    <option value="pending">Pending</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="paid">Ready to Serve</option>
                </select>
                <a href="{{ route('kasir.orders.index') }}" class="ksr-all-link">
                    Lihat semua <i class="fas fa-arrow-right" style="font-size:10px"></i>
                </a>
            </div>
        </div>

        @if(isset($activeOrders) && $activeOrders->count() > 0)
        <div style="overflow-x:auto">
            <table class="ksr-tbl">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Meja</th>
                        <th>Items</th>
                        <th class="r">Total</th>
                        <th>Status</th>
                        <th>Waktu</th>
                        <th class="c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeOrders as $order)
                    <tr data-status="{{ $order->status }}">
                        <td>
                            <div class="ksr-order-cell">
                                <div class="ksr-order-ico"><i class="fas fa-receipt"></i></div>
                                <span class="ksr-order-code">{{ $order->order_code }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="ksr-meja">
                                <i class="fas fa-chair"></i>
                                Meja {{ $order->table->table_number ?? '—' }}
                            </div>
                        </td>
                        <td>
                            <span style="display:inline-flex;align-items:center;gap:5px">
                                <i class="fas fa-box" style="font-size:11px;color:#9ca3af"></i>
                                {{ $order->items->count() }} item
                            </span>
                        </td>
                        <td class="r">
                            <span class="ksr-price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <span class="ksr-badge badge-{{ $order->status }}">
                                <span class="ksr-bdot"></span>
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="ksr-time">{{ $order->created_at->format('H:i') }}</span>
                        </td>
                        <td class="c">
                            <a href="{{ route('kasir.orders.show', $order) }}" class="ksr-btn">
                                <i class="fas fa-arrow-right" style="font-size:10px"></i>
                                Process
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="ksr-empty">
            <div class="ksr-empty-ico"><i class="fas fa-clipboard-check"></i></div>
            <h3>Tidak Ada Order Aktif</h3>
            <p>Semua pesanan telah diproses dengan sukses</p>
        </div>
        @endif
    </div>

</div>
</div>
@endsection

@push('scripts')
<script>
    // Live clock
    (function () {
        const el = document.getElementById('ksr-clock');
        if (!el) return;
        setInterval(() => {
            el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        }, 1000);
    })();

    // Animate stat bars on load
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.ksr-stat-fill').forEach(el => {
            const target = el.dataset.w + '%';
            el.style.width = '0';
            requestAnimationFrame(() => {
                setTimeout(() => { el.style.width = target; }, 80);
            });
        });
    });

    // Status filter
    document.getElementById('statusFilter')?.addEventListener('change', function () {
        const val = this.value;
        document.querySelectorAll('.ksr-tbl tbody tr').forEach(row => {
            row.style.display = (val === 'all' || row.dataset.status === val) ? '' : 'none';
        });
    });
</script>
@endpush