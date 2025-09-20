@extends('pages.layouts.app')

@section('title', 'قائمة المنتجات')

@section('content')
    <style>
        /* تخصيص سريع خاص بهذه الصفحة */
        .products-grid .col-md-4 {
            display: flex;
            justify-content: center;
        }

        .product-card {
            width:200px;
            /* كان 250px → أصغر */
            height: 380px;
            /* كان 500px → أصغر */
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform .18s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-4px);
        }

        .product-card .card-img-top {
            height: 110px;
            /* تصغير الصورة (كان 150px) */
            object-fit: contain;
            background: #fff;
            padding: 8px;
        }

        .product-title {
            font-weight: 600;
            font-size: 1.1rem;
            /* أصغر من 1.5rem */
            margin-bottom: 6px;
        }

        .product-desc {
            color: #6c757d;
            font-size: .85rem;
            /* أصغر */
            margin-bottom: 6px;
            min-height: 36px;
        }

        .product-rating {
            margin-bottom: 6px;
            margin-top: 4px
        }

        .product-price {
            color: #198754;
            font-weight: 700;
            font-size: 0.95rem;
            /* أصغر */
        }

        /* أزرار متساوية الحجم */
        .product-actions {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-actions .btn {
            width: 100%;
            height: 38px;
            /* كان 44px */
            font-size: 0.85rem;
            padding: 0.25rem 0.5rem;
        }

        .btn-details {
            background: #0d6efd;
            color: #fff;
            border: none;
        }

        .btn-edit {
            background: #ffc107;
            color: #000;
            border: none;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
            border: none;
        }

        /* اجعل كل الكاردات ذات نفس الارتفاع داخل الصف */
        .products-grid .card {
            width: 100%;
        }
    </style>

    <div class="container mt-5">
        <h2 class="mb-4 text-center">📦 قائمة المنتجات</h2>

        <div class="row products-grid">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card product-card">
                        {{-- صورة المنتج --}}
                        <img src="{{ $product->image ? asset('images/' . $product->image) : 'https://via.placeholder.com/300' }}"
                            class="card-img-top" alt="{{ $product->name }}">

                        <div class="card-body d-flex flex-column">
                            <div>
                                <h5 class="product-title">{{ $product->name }}</h5>
                                <p class="product-desc">{{ Str::limit($product->description, 80) }}</p>

                                {{--  --}}
                                @php
                                    $avg = round($product->averageRating(), 1); // متوسط التقييم مع تقريب عشري
                                    $fullStars = floor($avg); // عدد النجوم الكاملة
                                    $halfStar = $avg - $fullStars >= 0.5 ? true : false; // هل نعرض نصف نجمة
                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0); // الباقي نجوم فارغة
                                @endphp

                                <div class="product-rating mb-2">
                                    {{-- نجوم كاملة --}}
                                    @for ($i = 0; $i < $fullStars; $i++)
                                        <i class="fas fa-star text-warning"></i>
                                    @endfor

                                    {{-- نصف نجمة --}}
                                    @if ($halfStar)
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    @endif

                                    {{-- نجوم فارغة --}}
                                    @for ($i = 0; $i < $emptyStars; $i++)
                                        <i class="far fa-star text-warning"></i>
                                    @endfor

                                    <small class="text-muted">({{ $avg }}/5)</small>
                                </div>
                                {{--  --}}

                                <div class="product-price">السعر: ${{ $product->price }}</div>
                            </div>

                            <div class="product-actions mt-auto">
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-details">
                                    عرض التفاصيل
                                </a>

                                @if (auth()->check() && auth()->user()->role === 'admin')
                                    <a href="{{ route('productss.edit', $product->id) }}" class="btn btn-edit">
                                        تعديل المنتج
                                    </a>

                                    {{-- زر الحذف بنفس الستايل --}}
                                    <form action="{{ route('productss.destroy', $product->id) }}" method="POST"
                                        class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete"
                                            onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                            حذف المنتج
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">🚫 لا يوجد منتجات حالياً.</p>
            @endforelse
        </div>
    </div>
@endsection







{{-- @extends('pages.layouts.app')

@section('title', 'قائمة المنتجات')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4 text-center">📦 قائمة المنتجات</h2>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg h-100">
                        <img src="{{ asset('images/' . $product->image) ?? 'https://via.placeholder.com/300' }}"
                            class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">
                                {{ Str::limit($product->description, 70) }}
                            </p>
                            <h6 class="text-success">السعر: ${{ $product->price }}</h6>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">
                                عرض التفاصيل
                            </a>
                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <a href="{{ route('productss.edit', $product->id) }}" class="btn btn-warning">
                                    تعديل المنتج
                                </a>

                                <!-- زر الحذف -->
                                <form action="{{ route('productss.destroy', $product->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف المنتج</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">🚫 لا يوجد منتجات حالياً.</p>
            @endforelse

        </div>
    </div>
@endsection --}}
