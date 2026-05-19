<x-layout>

    <h1 class="mb-4">
        {{ isset($product) ? 'Edit Product' : 'Create Product' }}
    </h1>

    <form method="POST"
        action="{{ isset($product)
            ? route('products.update', $product['id'])
            : route('products.store') }}">

        @csrf

        <div class="mb-3">
            <label>Name</label>

            <input type="text"
                name="name"
                class="form-control"
                value="{{ $product['name'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Description</label>

            <textarea name="description"
                class="form-control">{{ $product['description'] ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Price</label>

            <input type="number"
                name="price"
                class="form-control"
                value="{{ $product['price'] ?? '' }}">
        </div>

        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</x-layout>
