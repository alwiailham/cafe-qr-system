<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('table_number')->paginate(15);
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:10|unique:tables',
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'in:available,occupied'
        ]);

        Table::create($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table created successfully');
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:10|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1|max:20',
            'status' => 'in:available,occupied'
        ]);

        $table->update($validated);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Table updated successfully');
    }

    public function destroy(Table $table)
    {
        if ($table->orders()->whereNotIn('status', ['completed', 'cancelled'])->exists()) {
            return back()->with('error', 'Cannot delete table with active orders');
        }
        
        $table->delete();
        return redirect()->route('admin.tables.index')
            ->with('success', 'Table deleted successfully');
    }

    /**
     * Display QR code for a specific table
     */
    public function showQR(Table $table)
    {
        $url = route('customer.menu', ['table' => $table->qr_code_token]);
        $qrCode = QrCode::size(300)
            ->generate($url);
        
        return view('admin.tables.show-qr', compact('table', 'url', 'qrCode'));
    }

    /**
     * Download QR code as SVG file
     */
    public function downloadQR(Table $table)
    {
        $url = route('customer.menu', ['table' => $table->qr_code_token]);
        $qrCode = QrCode::size(500)
            ->generate($url);
        
        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', "attachment; filename=table-{$table->table_number}-qr.svg");
    }
}