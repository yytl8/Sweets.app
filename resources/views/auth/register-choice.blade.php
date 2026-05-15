@extends('layouts.app')
@section('content')
    <div class="container mx-auto py-8 max-w-xl">
        <div class="bg-white rounded-xl p-6 text-center ring-1 ring-gray-200">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">اختر نوع الحساب</h2>
            <div class="grid grid-cols-1 gap-4">
                <a href="{{ route('auth.') }}"
                    class="block w-full bg-blue-100 text-blue-800 hover:bg-blue-200 py-3 rounded-lg text-lg font-semibold transition duration-300 ring-1 ring-inset ring-blue-300">
                    <i class="fas fa-user-plus mr-2"></i> التسجيل كمشتري
                    </a>
                <a href="{{ route('seller.register') }}"
                    class="block w-full bg-green-100 text-green-800 hover:bg-green-200 py-3 rounded-lg text-lg font-semibold transition duration-300 ring-1 ring-inset ring-green-300">
                    <i class="fas fa-store mr-2"></i> التسجيل كبائع
                    </a>
                </div>
            </div>
        </div>
@endsection
@section('scripts')
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
