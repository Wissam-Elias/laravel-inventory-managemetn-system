<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('product')->orderBy('created_at', 'desc')->get();
        return view('sales.index', compact('sales'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'selling_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = Product::findOrFail($request->product_id);

        // Check if enough stock is available
        if ($product->quantity < $request->quantity) {
            return redirect()->back()
                ->with('error', 'Not enough stock available. Only ' . $product->quantity . ' items in stock.')
                ->withInput();
        }

        // Calculate sale details
        $quantity = $request->quantity;
        $sellingPrice = $request->selling_price;
        $costPrice = $product->cost_price;
        $totalAmount = $quantity * $sellingPrice;
        $profit = $quantity * ($sellingPrice - $costPrice);

        // Create sale record
        $sale = Sale::create([
            'product_id' => $product->id,
            'quantity_sold' => $quantity,
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'total_amount' => $totalAmount,
            'profit' => $profit,
        ]);

        // Update product quantity
        $product->decrement('quantity', $quantity);

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded successfully.');
    }

    public function edit(Sale $sale)
    {
        return view('sales.edit', compact('sale'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validator = Validator::make($request->all(), [
            'quantity_sold' => 'required|integer|min:1',
            'selling_price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = $sale->product;
        $originalQuantity = $sale->quantity_sold;
        $newQuantity = $request->quantity_sold;

        // Check if enough stock is available for the adjustment
        if ($newQuantity > $originalQuantity) {
            $quantityDifference = $newQuantity - $originalQuantity;
            if ($product->quantity < $quantityDifference) {
                return redirect()->back()
                    ->with('error', 'Not enough stock available to adjust this sale. Only ' . $product->quantity . ' items in stock.')
                    ->withInput();
            }
        }

        // Calculate new sale details
        $sellingPrice = $request->selling_price;
        $costPrice = $product->cost_price;
        $totalAmount = $newQuantity * $sellingPrice;
        $profit = $newQuantity * ($sellingPrice - $costPrice);

        // Update sale record
        $sale->update([
            'quantity_sold' => $newQuantity,
            'selling_price' => $sellingPrice,
            'total_amount' => $totalAmount,
            'profit' => $profit,
        ]);

        // Adjust product quantity
        $quantityDifference = $originalQuantity - $newQuantity;
        if ($quantityDifference > 0) {
            // We sold less than before, add back to inventory
            $product->increment('quantity', $quantityDifference);
        } elseif ($quantityDifference < 0) {
            // We sold more than before, subtract from inventory
            $product->decrement('quantity', abs($quantityDifference));
        }

        return redirect()->route('sales.index')
            ->with('success', 'Sale updated successfully.');
    }

    public function destroy(Sale $sale)
    {
        // Return the quantity to the product inventory
        $product = $sale->product;
        $product->increment('quantity', $sale->quantity_sold);

        // Delete the sale record
        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted successfully.');
    }
}