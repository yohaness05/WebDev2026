<x-layout>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Product List</h1>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary">
            Add New Product
        </a>
    </div>

    <div class="row">

        @foreach($products as $product)

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $product['name'] }}
                        </h5>

                        <p class="card-text">
                            {{ $product['description'] }}
                        </p>

                        <h6 class="mb-3 text-success">
                            Rp {{ number_format($product['price']) }}
                        </h6>

                        <div class="d-flex gap-2">

                            <a href="{{ route('products.show', $product['id']) }}"
                               class="btn btn-info btn-sm">
                                Show
                            </a>

                            <a href="{{ route('products.edit', $product['id']) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</x-layout>
