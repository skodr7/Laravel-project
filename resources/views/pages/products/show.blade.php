@extends('pages.layouts.app')

@section('title', $product->name)

@section('content')
    <div class="container mt-5 d-flex justify-content-center">
        <div class="card shadow-lg rounded-3" style="max-width: 800px; font-size: 0.9rem;">
            <div class="row g-0">
                <!-- صورة المنتج -->
                <div class="col-md-4">
                    <img src="{{ asset('images/' . $product->image) ?? 'https://via.placeholder.com/400' }}"
                        class="img-fluid rounded-start" alt="{{ $product->name }}">
                </div>

                <!-- تفاصيل المنتج -->
                <div class="col-md-8">
                    <div class="card-body p-3">
                        <h4 class="card-title">{{ $product->name }}</h4>
                        <p class="card-text text-muted small">{{ $product->description }}</p>
                        <h5 class="text-success">السعر: ${{ $product->price }}</h5>

                        <hr class="my-2">

                        <!-- عرض التقييمات -->
                        <h6 class="mb-2">التقييمات:</h6>
                        @if ($product->ratings->count() > 0)
                            <ul class="list-group mb-2">
                                @foreach ($product->ratings as $rating)
                                    <li class="list-group-item py-2 px-3">
                                        <strong>{{ $rating->user->name }}</strong>
                                        <br>
                                        ⭐ {{ $rating->rating_value }}/5
                                        <br>
                                        <small class="text-muted">{{ $rating->comment }}</small>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted small">لا يوجد تقييمات بعد.</p>
                        @endif

                        <!-- نموذج إضافة تقييم -->
                        @auth
                            <form action="{{ route('ratings.store', $product->id) }}" method="POST" class="mt-2">
                                @csrf
                                <label class="form-label small">ضع تقييمك:</label>

                                <!-- الحقل المخفي اللي يحمل قيمة النجوم -->
                                <input type="hidden" name="rating" id="ratingValue">

                                <!-- النجوم -->
                                <div id="starRating" style="font-size: 1.5rem; color: #ccc; cursor: pointer;">
                                    <i class="fa fa-star" data-value="1"></i>
                                    <i class="fa fa-star" data-value="2"></i>
                                    <i class="fa fa-star" data-value="3"></i>
                                    <i class="fa fa-star" data-value="4"></i>
                                    <i class="fa fa-star" data-value="5"></i>
                                </div>

                                <!-- حقل التعليق -->
                                <div class="mt-2">
                                    <label for="comment" class="form-label small">تعليقك:</label>
                                    <textarea name="comment" id="comment" rows="2" class="form-control" placeholder="اكتب تعليقك هنا..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-sm btn-primary mt-2">إرسال</button>
                            </form>

                            <!-- سكربت النجوم -->
                            <script>
                                const stars = document.querySelectorAll('#starRating i');
                                const ratingValue = document.getElementById('ratingValue');

                                stars.forEach(star => {
                                    star.addEventListener('click', function() {
                                        const value = this.getAttribute('data-value');
                                        ratingValue.value = value;

                                        // إعادة تعيين الألوان
                                        stars.forEach(s => s.style.color = '#ccc');

                                        // تلوين النجوم المختارة
                                        for (let i = 0; i < value; i++) {
                                            stars[i].style.color = '#f5c518';
                                        }
                                    });
                                });
                            </script>
                        @else
                            <p class="text-muted small">سجل الدخول لتتمكن من إضافة تقييم</p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
















{{-- @extends('pages.layouts.app')

@section('title', $product->name)

@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg rounded-3">
            <div class="row g-0">
                <!-- صورة المنتج -->
                <div class="col-md-4">
                    <img src="{{ asset('images/' . $product->image) ?? 'https://via.placeholder.com/400' }}"
                        class="img-fluid rounded-start" alt="{{ $product->name }}">
                </div>

                <!-- تفاصيل المنتج -->
                <div class="col-md-8">
                    <div class="card-body">
                        <h2 class="card-title">{{ $product->name }}</h2>
                        <p class="card-text text-muted">{{ $product->description }}</p>
                        <h4 class="text-success">السعر: ${{ $product->price }}</h4>

                        <hr>

                        <!-- عرض التقييمات -->
                        <h5>التقييمات:</h5>
                        @if ($product->ratings->count() > 0)
                            <ul class="list-group mb-3">
                                @foreach ($product->ratings as $rating)
                                    <li class="list-group-item">
                                        <strong>{{ $rating->user->name }}</strong>
                                        أعطى تقييم:
                                        <br>
                                        ⭐ {{ $rating->rating_value }}/5
                                        <br>
                                        <span class="text-muted">{{ $rating->comment }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">لا يوجد تقييمات بعد.</p>
                        @endif


                        <!-- نموذج إضافة تقييم -->
                        @auth
                            <form action="{{ route('ratings.store', $product->id) }}" method="POST" class="mt-3">
                                @csrf
                                <label class="form-label">ضع تقييمك:</label>

                                <!-- الحقل المخفي اللي يحمل قيمة النجوم -->
                                <input type="hidden" name="rating" id="ratingValue">

                                <!-- النجوم -->
                                <div id="starRating" style="font-size: 2rem; color: #ccc; cursor: pointer;">
                                    <i class="fa fa-star" data-value="1"></i>
                                    <i class="fa fa-star" data-value="2"></i>
                                    <i class="fa fa-star" data-value="3"></i>
                                    <i class="fa fa-star" data-value="4"></i>
                                    <i class="fa fa-star" data-value="5"></i>
                                </div>

                                <!-- حقل التعليق -->
                                <div class="mt-3">
                                    <label for="comment" class="form-label">تعليقك:</label>
                                    <textarea name="comment" id="comment" rows="3" class="form-control" placeholder="اكتب تعليقك هنا..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">إرسال</button>
                            </form>

                            <!-- سكربت النجوم -->
                            <script>
                                const stars = document.querySelectorAll('#starRating i');
                                const ratingValue = document.getElementById('ratingValue');

                                stars.forEach(star => {
                                    star.addEventListener('click', function() {
                                        const value = this.getAttribute('data-value');
                                        ratingValue.value = value; // يخزن التقييم المختار في الحقل المخفي

                                        // تفريغ كل النجوم أولاً
                                        stars.forEach(s => s.style.color = '#ccc');

                                        // تلوين النجوم لحد النجمة المضغوطة
                                        for (let i = 0; i < value; i++) {
                                            stars[i].style.color = '#f5c518'; // أصفر (لون النجوم)
                                        }
                                    });
                                });
                            </script>
                        @else
                            <p class="text-muted">سجل الدخول لتتمكن من إضافة تقييم</p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection




 --}}
