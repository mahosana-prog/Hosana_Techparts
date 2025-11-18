<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    // Home page (index)
    public function index(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('cat', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('home', compact('products', 'search'));
    }

    // Show products management/list page (same search behavior)
    public function manage_product(Request $request)
    {
        $search = $request->input('search');

        $products = Product::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('products', compact('products', 'search'));
    }

    // Show create form
    public function product_create()
    {
        return view('create_product');
    }

    // Store new product
    public function product_store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cat' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->cat = $request->cat;
        $product->qty = $request->qty;
        $product->price = $request->price;

        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('product_image', $fileName, 'public');
            $product->picture_id = 'product_image/' . $fileName;
        }

        $product->save();

        return redirect()->route('product.list')->with('success', 'Product created successfully!');
    }

    // Edit form
    public function product_edit($product_id)
    {
        $product = Product::where('product_id', $product_id)->firstOrFail();
        return view('edit_product', compact('product'));
    }

    // Update record
    public function product_update(Request $request, $product_id)
    {
        $product = Product::where('product_id', $product_id)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'cat' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            // delete old
            if ($product->picture_id && Storage::disk('public')->exists($product->picture_id)) {
                Storage::disk('public')->delete($product->picture_id);
            }

            $file = $request->file('picture');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('product_image', $fileName, 'public');
            $product->picture_id = 'product_image/' . $fileName;
        }

        $product->update([
            'name' => $request->name,
            'cat' => $request->cat,
            'qty' => $request->qty,
            'price' => $request->price,
            'picture_id' => $product->picture_id,
        ]);

        return redirect()->route('product.list')->with('success', 'Product updated successfully!');
    }

    // Delete
    public function product_delete($product_id)
    {
        $product = Product::where('product_id', $product_id)->firstOrFail();

        if ($product->picture_id && Storage::disk('public')->exists($product->picture_id)) {
            Storage::disk('public')->delete($product->picture_id);
        }

        $product->delete();

        return redirect()->route('product.list')->with('success', 'Product deleted successfully!');
    }

    // PDF download
    public function downloadPDF()
    {
        $products = Product::all();

        $pdf = Pdf::loadView('pdf', compact('products'))
                  ->setPaper('letter', 'portrait');

        return $pdf->download('Product_List.pdf');
    }
}
