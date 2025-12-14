<!-- resources/views/partials/product-card.blade.php -->
<div class="col-md-3 col-sm-6 mb-4">
    <div class="card border-0 shadow-sm h-100 product-card bg-white">
        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/no-image.jpg') }}"
                class="card-img-top" alt="{{ $product->name }}"
                style="height: 250px; object-fit: contain; padding: 20px; background: #fff;">
        </a>
        <div class="card-body text-center d-flex flex-column">
            <h6 class="card-title text-dark fw-bold">{{ Str::limit($product->name, 50) }}</h6>
            
            <div class="mt-auto">
                @if($product->sale_price)
                    <div class="price-sale fs-5">₫{{ number_format($product->sale_price, 0, ',', '.') }}</div>
                    <div class="price-old">₫{{ number_format($product->price, 0, ',', '.') }}</div>
                @else
                    <div class="price-sale fs-5">₫{{ number_format($product->price, 0, ',', '.') }}</div>
                @endif

                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-dark btn-sm mt-3 w-100">
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>