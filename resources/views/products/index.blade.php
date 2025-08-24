@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Products Management</h1>
        <div class="flex space-x-2">
            <a href="{{ route('products.bulk-create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-upload mr-2"></i> Bulk Import
            </a>
            <a href="{{ route('products.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-plus mr-2"></i> Add Product
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Product
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Cost Price
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Selling Price
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Quantity
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    @if($product->image)
                                        <img class="h-10 w-10 rounded-full object-cover cursor-pointer" 
                                             src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->product_name }}"
                                             onclick="openImageModal('{{ asset('storage/' . $product->image) }}', '{{ $product->product_name }}')">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <i class="fas fa-box text-indigo-600"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $product->product_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $product->manufacturer_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($product->cost_price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            ${{ number_format($product->selling_price, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($product->quantity > 10)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $product->quantity }} in stock
                                </span>
                            @elseif($product->quantity > 0)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    {{ $product->quantity }} in stock
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    Out of stock
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('products.edit', $product->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this product?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <button class="text-green-600 hover:text-green-900 ml-3" onclick="openSaleModal({{ $product->id }}, '{{ addslashes($product->product_name) }}', {{ $product->selling_price }}, {{ $product->quantity }})">
                                <i class="fas fa-cash-register"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Sale Modal -->
<div id="saleModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900">Record Sale</h3>
            <div class="mt-2">
                <p id="productName" class="text-sm text-gray-500"></p>
                <form id="saleForm" method="POST" action="{{ route('sales.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" id="productId">
                    <div class="my-4">
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                        <input type="number" name="quantity" id="quantity" min="1" value="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="my-4">
                        <label for="selling_price" class="block text-sm font-medium text-gray-700">Selling Price</label>
                        <input type="number" name="selling_price" id="selling_price" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div class="my-4">
                        <label for="total" class="block text-sm font-medium text-gray-700">Total</label>
                        <input type="text" id="total" readonly class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-100">
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="button" onclick="closeSaleModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">
                            Cancel
                        </button>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            Record Sale
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Image Preview Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative flex items-center justify-center min-h-screen">
        <div class="bg-transparent rounded-lg max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-2">
                <h3 id="imageProductName" class="text-white text-xl font-medium"></h3>
                <button onclick="closeImageModal()" class="text-white text-2xl hover:text-gray-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <img id="modalImage" src="" alt="Product Image" class="max-h-screen max-w-full rounded-lg shadow-lg">
        </div>
    </div>
</div>

<script>
    // Sale Modal Functions
    function openSaleModal(productId, productName, sellingPrice, availableQuantity) {
        document.getElementById('productId').value = productId;
        document.getElementById('productName').textContent = productName;
        document.getElementById('selling_price').value = sellingPrice;
        document.getElementById('quantity').setAttribute('max', availableQuantity);
        calculateTotal();
        document.getElementById('saleModal').classList.remove('hidden');
    }

    function closeSaleModal() {
        document.getElementById('saleModal').classList.add('hidden');
    }

    function calculateTotal() {
        const quantity = parseInt(document.getElementById('quantity').value) || 0;
        const price = parseFloat(document.getElementById('selling_price').value) || 0;
        const total = quantity * price;
        document.getElementById('total').value = '$' + total.toFixed(2);
    }

    // Image Modal Functions
    function openImageModal(imageSrc, productName) {
        document.getElementById('modalImage').src = imageSrc;
        document.getElementById('imageProductName').textContent = productName;
        document.getElementById('imageModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Event Listeners
    document.getElementById('quantity').addEventListener('input', calculateTotal);
    document.getElementById('selling_price').addEventListener('input', calculateTotal);

    // Close modals if clicked outside
    window.onclick = function(event) {
        const saleModal = document.getElementById('saleModal');
        const imageModal = document.getElementById('imageModal');
        
        if (event.target === saleModal) {
            closeSaleModal();
        }
        
        if (event.target === imageModal) {
            closeImageModal();
        }
    }

    // Close modals with Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSaleModal();
            closeImageModal();
        }
    });
</script>

<style>
    #imageModal .bg-transparent {
        background-color: transparent;
    }
    
    #modalImage {
        max-height: 80vh;
        max-width: 80vw;
    }
</style>
@endsection