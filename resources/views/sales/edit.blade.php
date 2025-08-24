@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Sale</h1>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <form action="{{ route('sales.update', $sale->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Product Information</h3>
                        <p class="text-sm text-gray-600">{{ $sale->product->manufacturer_name }} - {{ $sale->product->product_name }}</p>
                        <p class="text-sm text-gray-600">Current stock: {{ $sale->product->quantity }}</p>
                    </div>

                    <div>
                        <label for="quantity_sold" class="block text-sm font-medium text-gray-700">Quantity Sold</label>
                        <input type="number" min="1" name="quantity_sold" id="quantity_sold" value="{{ old('quantity_sold', $sale->quantity_sold) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('quantity_sold')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="selling_price" class="block text-sm font-medium text-gray-700">Selling Price ($)</label>
                        <input type="number" step="0.01" min="0" name="selling_price" id="selling_price" value="{{ old('selling_price', $sale->selling_price) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        @error('selling_price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Cost Price ($)</label>
                        <input type="text" value="{{ $sale->cost_price }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-100" readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Profit ($)</label>
                        <input type="text" value="{{ $sale->profit }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-100" readonly>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <a href="{{ route('sales.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">
                        Cancel
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                        Update Sale
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection