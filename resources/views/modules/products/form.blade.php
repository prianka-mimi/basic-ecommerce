<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- product start --}}
                    <form
                        action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @if (isset($product))
                            @method('PUT')
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" data-bs-theme="light">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="name" class="form-label" data-bs-theme="light">Product Name</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', $product->name ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="stock" class="form-label" data-bs-theme="light">Stock</label>
                            <input type="number" name="stock" id="stock" class="form-control"
                                value="{{ old('stock', $product->stock ?? 0) }}" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label" data-bs-theme="light">Price</label>
                            <input type="number" name="price" id="price" class="form-control"
                                value="{{ old('price', $product->price ?? '') }}" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label" data-bs-theme="light">Description</label>
                            <textarea name="description" id="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label" data-bs-theme="light">Image</label>
                            @if (isset($product) && $product->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                                </div>
                            @endif
                            <input type="file" name="image" id="image" class="form-control" accept="image/*"
                                data-bs-theme="light">
                        </div>

                        <div class="mb-3 form-check">
                            <input type="hidden" name="status" value="0">
                            <input type="checkbox" name="status" id="status" class="form-check-input" value="1"
                                {{ old('status', $product->status ?? 1) ? 'checked' : '' }}>
                            <label for="status" class="form-check-label" data-bs-theme="light">Active</label>
                        </div>

                        <div class="button-flex-position d-flex justify-end gap-5">
                            <button type="submit" class="btn btn-success mb-3" data-bs-theme="light">
                                {{ isset($product) ? 'Update Product' : 'Save Product' }}
                            </button>
                            <button type="button" class="btn btn-danger mb-3" data-bs-theme="light"
                                onclick="window.history.back()">Back</button>
                        </div>
                    </form>
                    {{-- product end --}}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
