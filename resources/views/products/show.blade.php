<x-layout>

    <h1>Detail Product</h1>

    <div class="card">
        <div class="card-body">

            <h3>{{ $product['name'] }}</h3>

            <p>{{ $product['description'] }}</p>

            <h5>Rp {{ $product['price'] }}</h5>

        </div>
    </div>

</x-layout>
