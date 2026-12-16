<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- product details start --}}
                    <div class="mb-4">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/default.png') }}"
                            alt="{{ $product->name }}" class="img-thumbnail"
                            style="max-width: 180px; max-height: 180px;">
                    </div>

                    <p><strong>Name:</strong> {{ $product->name }}</p>
                    <p><strong>Stock:</strong> {{ $product->stock }}</p>
                    <p><strong>Price:</strong> {{ $product->price }}</p>
                    <p>
                        <strong>Status:</strong>
                        @if ($product->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </p>
                    <p>
                        <strong>Description:</strong><br>
                        {{ $product->description ?: 'No description available.' }}
                    </p>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary" data-bs-theme="light">
                            Edit
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary" data-bs-theme="light">
                            Back
                        </a>
                    </div>
                    {{-- product details end --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
