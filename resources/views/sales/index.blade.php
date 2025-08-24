@extends('layouts.app')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Sales Management</h1>
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded flex items-center">
            <i class="fas fa-plus mr-2"></i> New Sale
        </button>
    </div>
    
    <div class="bg-white shadow-md rounded-lg p-6">
        <p class="text-gray-600">Sales content will go here.</p>
    </div>
</div>
@endsection