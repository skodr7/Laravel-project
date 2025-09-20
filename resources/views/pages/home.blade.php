{{-- resources/views/home.blade.php --}}
@extends('pages.layouts.app')

@section('title', 'الصفحة الرئيسية')

@section('content')
    <div class="container mt-5">
        <h2 class="text-center mb-4">قائمة المنتجات</h2>

        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg border-0 rounded-3 h-100">
                        <img src="{{ $product->image_url ?? 'https://via.placeholder.com/400x250' }}"
                            class="card-img-top rounded-top" alt="{{ $product->name }}">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($product->description, 60) }}</p>
                            <p class="text-primary fw-bold">السعر: ${{ $product->price }}</p>

                            {{-- عرض متوسط التقييم --}}
                            <div class="mb-2">
                                @php
                                    $avgRating = $product->ratings->avg('rating');
                                @endphp
                                @if ($avgRating)
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i
                                            class="fa fa-star {{ $i <= $avgRating ? 'text-warning' : 'text-secondary' }}"></i>
                                    @endfor
                                    <span class="text-muted">({{ number_format($avgRating, 1) }})</span>
                                @else
                                    <span class="text-muted">لم يتم التقييم بعد</span>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary mt-auto">
                                عرض التفاصيل
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
