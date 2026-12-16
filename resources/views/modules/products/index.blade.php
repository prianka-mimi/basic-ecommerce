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
                    <table class="table table-striped table-hover" data-bs-theme="light">
                        {{-- create button --}}
                        <a href="{{ route('products.create') }}" class="btn btn-success mb-3" data-bs-theme="light">Create
                            Product</a>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>stock</th>
                                <th>price</th>
                                <th>image</th>
                                <th>status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <th>{{ $loop->iteration }}</th>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/default.png') }}"
                                            alt="{{ $product->name }}" class="img-thumbnail"
                                            style="max-width: 60px; max-height: 60px;">
                                    </td>

                                    <td>
                                        @if ($product->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('products.show', $product->id) }}"
                                            class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('products.edit', $product->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{-- product end --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
