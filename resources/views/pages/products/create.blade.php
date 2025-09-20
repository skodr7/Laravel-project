@extends('pages.layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">إضافة منتج جديد</h2>

        {{-- عرض الأخطاء إن وجدت --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('productss.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">اسم المنتج</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">الصورة</label>
                <input type="file" name="image" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">السعر</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">المخزون</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
            </div>

            <button type="submit" class="btn btn-primary">حفظ المنتج</button>
        </form>
    </div>
@endsection
