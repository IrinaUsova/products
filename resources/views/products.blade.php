@extends('layouts.app')

@section('js')
    @parent
    @vite('resources/js/products.js')
    @vite('resources/js/product.js')
@endsection

@section('css')
    @parent
    @vite('resources/sass/products.scss')
    @vite('resources/sass/product.scss')
@endsection

@section('content')
    <section class="products-section-container">
        <div class="products-container">
            <div class="product-card"
                 data-bs-toggle="modal"
                 data-bs-target="#ProductModal"
                 onclick="window.renderNewProductModal(1)"
            >
                <div class="card">
                    <div class="add-container">
                        <img src="/assets/image/icons/117885.png" class="card-img-top" alt="img">
                    </div>
                </div>
            </div>
            @foreach($products as $product)
                <div
                    class="product-card"
                    data-bs-toggle="modal"
                    data-bs-target="#ProductModal"
                    onclick="window.renderContentProductModal({{ $product->id }})"
                >
                    <div class="card">
                        <img src="{{ $product->image_mini }}" class="card-img-top" alt="img">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p
                                class="card-text"
                                title="{{ $product->description }}"
                            >
                                {{ $product->description }}
                            </p>
                            <p class="card-text"><small class="text-muted">{{ $product->price }}</small></p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="m-t-20">
            {{ $products->links() }}
        </div>

        <div class="modal fade" id="ProductModal" tabindex="-1" aria-labelledby="ProductModalLabel" aria-hidden="true">
            <div id="id-product-modal-content-container" class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"/>
        </div>

    </section>

@endsection
