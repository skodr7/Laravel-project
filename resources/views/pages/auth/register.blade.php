@extends('pages.layouts.app')

@section('title', 'تسجيل حساب جديد')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">📝 إنشاء حساب جديد</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">👤 الاسم الكامل</label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">📧 البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">🔒 كلمة المرور</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">🔒 تأكيد كلمة المرور</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" required>
                        </div>

                        {{-- <div class="mb-3">
                            <label for="role" class="form-label">نوع الحساب </label>
                            <input type="text" class="form-control" id="role"
                                name="role" required>
                        </div> --}}

                        <button type="submit" class="btn btn-success w-100">إنشاء الحساب</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
