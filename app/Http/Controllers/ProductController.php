<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('product_name')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'manufacturer_name' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $productData = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $productData['image'] = $imagePath;
        }

        $product = Product::create($productData);

        // Record purchase if quantity is greater than 0
        if ($product->quantity > 0) {
            Purchase::create([
                'product_id' => $product->id,
                'quantity' => $product->quantity,
                'cost_price' => $product->cost_price,
                'total_amount' => $product->quantity * $product->cost_price,
                'notes' => 'Initial stock addition',
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product added successfully.');
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'manufacturer_name' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $oldQuantity = $product->quantity;
        $productData = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath = $request->file('image')->store('products', 'public');
            $productData['image'] = $imagePath;
        }

        $product->update($productData);

        // Record purchase if quantity has increased
        $quantityDifference = $product->quantity - $oldQuantity;
        if ($quantityDifference > 0  ) {
            Purchase::create([
                'product_id' => $product->id,
                'quantity' => $quantityDifference,
                'cost_price' => $product->cost_price,
                'total_amount' => $quantityDifference * $product->cost_price,
                'notes' => 'Stock addition after edit',
            ]);
        }
        if ($quantityDifference < 0 ) {
            Purchase::create([
                'product_id' => $product->id,
                'quantity' => $quantityDifference,
                'cost_price' => $product->cost_price,
                'total_amount' => $quantityDifference * $product->cost_price,
                'notes' => 'Stock decrease after edit',
            ]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Delete all associated sales and purchases first
        $product->sales()->delete();
        $product->purchases()->delete();

        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product and all its associated records deleted successfully.');
    }
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }


    public function bulkCreate()
    {
        return view('products.bulk-create');
    }

    public function bulkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'products' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $productsData = explode("\n", $request->products);
        $successCount = 0;
        $errorCount = 0;

        foreach ($productsData as $productData) {
            $productData = trim($productData);
            if (empty($productData)) continue;

            $fields = explode(',', $productData);

            // Expected format: manufacturer,product_name,cost_price,selling_price,quantity,notes(optional)
            if (count($fields) < 5) {
                $errorCount++;
                continue;
            }

            try {
                Product::create([
                    'manufacturer_name' => trim($fields[0]),
                    'product_name' => trim($fields[1]),
                    'cost_price' => trim($fields[2]),
                    'selling_price' => trim($fields[3]),
                    'quantity' => trim($fields[4]),
                    'notes' => isset($fields[5]) ? trim($fields[5]) : null,
                ]);
                $successCount++;
            } catch (\Exception $e) {
                $errorCount++;
            }
        }

        $message = "Bulk import completed. Success: {$successCount}, Errors: {$errorCount}";

        return redirect()->route('products.index')
            ->with('success', $message);
    }
}
