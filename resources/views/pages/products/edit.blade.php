@extends('pages.layouts.app')

@section('content')
    <div class="container">
        <h2>تعديل المنتج</h2>

        <form action="{{ route('productss.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <!-- مهم علشان Laravel يعرف انه تعديل مش إنشاء -->

            <div class="mb-3">
                <label>اسم المنتج</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}">
            </div>

            <div class="mb-3">
                <label>الوصف</label>
                <textarea name="description" class="form-control">{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label>السعر</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}">
            </div>

            <div class="mb-3">
                <label>المخزون</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}">
            </div>

            <div class="mb-3">
                <label>الصورة</label>
                <input type="file" name="image" class="form-control">
                <br>
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" width="120">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
        </form>
    </div>
@endsection
