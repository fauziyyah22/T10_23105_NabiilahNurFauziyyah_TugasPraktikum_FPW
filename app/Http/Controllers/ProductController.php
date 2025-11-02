<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\Browsershot\Browsershot;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Membuat query builder baru untuk model Product
        $query = Product::query();
        // Cek apakah ada parameter 'search' di request
        if ($request->has('search') && $request->search != '') {
            // Melakukan pencarian berdasarkan nama produk atau informasi
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%')
                  ->orWhere('unit', 'like', '%' . $search . '%')
                  ->orWhere('type', 'like', '%' . $search . '%')
                  ->orWhere('information', 'like', '%' . $search . '%')
                  ->orWhere('producer', 'like', '%' . $search . '%');
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');

        // Validasi Kolom Sorting
        $allowedSortColumns = ['id', 'product_name', 'unit', 'type', 'information', 'qty', 'producer'];
        if (in_array($sortBy, $allowedSortColumns)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // return view('layouts-percobaan.app');
        $data = $query->paginate(perPage: 2);
        return view("master-data.product-master.index-product", compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("master-data.product-master.create-product");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            //validasi 
            $validasi_data = $request->validate([
                'product_name' => 'required|string|max:255',
                'unit' => 'required|string|max:50',
                'type' => 'required|string|max:50',
                'information' => 'nullable|string',
                'qty' => 'required|integer',
                'producer' => 'required|string|max:255',

            ]);

            Product::create($validasi_data);
            return redirect()->route('product-index')->with('success', 'Product created successfully');
        } catch (\Exception $e) {
            return redirect()->route('product-index')->with('error', 'Failed to create product');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.detail-product', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try{
            $request->validate([
                'product_name' => 'required|string|max:255',
                'unit' => 'required|string|max:255',
                'type' => 'required|string|max:255',
                'information' => 'nullable|string',
                'qty' => 'required|integer|min:1',
                'producer' => 'required|string|max:255',

            ]);
            $product = Product::findOrFail($id);
            $product->update([
                'product_name' => $request->product_name,
                'unit' => $request->unit,
                'type' => $request->type,
                'information' => $request->information,
                'qty' => $request->qty,
                'producer' => $request->producer,
            ]);

            return redirect()->route('product-index')->with('success', 'Product update successfully!');
        } catch (\Exception $e) {
            return redirect()->route('product-index')->with('error', 'Failed to update product');
        } 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Product berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Product tidak ditemukan.');
    }

    public function exportExcel(){
        return Excel::download(new ProductsExport, 'Stok Produk ' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $products = Product::all();
        $periode = date('d/m/Y') . ' s/d ' . date('d/m/Y');
        
        $pdf = PDF::loadView('master-data.product-master.export-pdf', compact('products', 'periode'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('Stok Produk ' . date('Y-m-d') . '.pdf');
    }

    public function exportJpg()
    {
        try {
            $products = Product::all();
            $periode = date('d/m/Y') . ' s/d ' . date('d/m/Y');
            
            // Render view ke HTML
            $html = view('master-data.product-master.export-pdf', compact('products', 'periode'))->render();
            
            // Path untuk menyimpan JPG
            $jpgPath = storage_path('app/public/Stok Produk ' . date('Y-m-d') . '.jpg');
            
            // Convert HTML ke JPG menggunakan Browsershot
            Browsershot::html($html)
                ->setScreenshotType('jpeg', 90)
                ->windowSize(1920, 1080)
                ->waitUntilNetworkIdle()
                ->save($jpgPath);
            
            // Download JPG
            return response()->download($jpgPath)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal export JPG: ' . $e->getMessage());
        }
    }
}
