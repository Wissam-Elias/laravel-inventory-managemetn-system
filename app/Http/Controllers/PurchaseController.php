<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('product')->orderBy('created_at', 'desc')->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $products = Product::orderBy('product_name')->get();
        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'cost_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = Product::findOrFail($request->product_id);
        $totalAmount = $request->quantity * $request->cost_price;

        // Create purchase record
        $purchase = Purchase::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'cost_price' => $request->cost_price,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
        ]);

        // Update product quantity and cost price
        $product->increment('quantity', $request->quantity);
        $product->update(['cost_price' => $request->cost_price]);

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase recorded successfully.');
    }

    public function edit(Purchase $purchase)
    {
        $products = Product::orderBy('product_name')->get();
        return view('purchases.edit', compact('purchase', 'products'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'cost_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = $purchase->product;
        $originalQuantity = $purchase->quantity;
        $newQuantity = $request->quantity;

        // Calculate new total amount
        $totalAmount = $newQuantity * $request->cost_price;

        // Update purchase record
        $purchase->update([
            'product_id' => $request->product_id,
            'quantity' => $newQuantity,
            'cost_price' => $request->cost_price,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
        ]);

        // Adjust product quantity
        $quantityDifference = $newQuantity - $originalQuantity;
        if ($quantityDifference != 0) {
            $product->increment('quantity', $quantityDifference);
        }

        // Update product cost price if changed
        if ($product->id == $request->product_id) {
            $product->update(['cost_price' => $request->cost_price]);
        }

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        $product = $purchase->product;
        
        // Return the quantity from the product inventory
        $product->decrement('quantity', $purchase->quantity);

        // Delete the purchase record
        $purchase->delete();

        return redirect()->route('purchases.index')
            ->with('success', 'Purchase deleted successfully.');
    }
}