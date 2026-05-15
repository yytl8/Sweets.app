@extends('layouts.admin')
@section('content')
    <div class="container mt-4" style="max-width: 500px;">
        <h4 class="mb-4 text-center fw-bold">
            <i class="fas fa-user-check me-2 text-primary"></i> اختيار نوع الاشتراك
            </h4>
        @if (session('success'))
            <div class="alert alert-success rounded-3 shadow-sm">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
        @endif
        <form action="{{ route('seller.subscription.update') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="subscription_type" class="form-label fw-semibold">
                    <i class="fas fa-clipboard-list me-2 text-info"></i> نوع الاشتراك:
                    </label>
                <select name="subscription_type" id="subscription_type"
                    class="form-select shadow-sm rounded-pill">
                    <option value="basic" {{ $store->subscription_type == 'basic' ? 'selected' : '' }}>
                        Basic - 50 ريال
                        </option>
                    <option value="premium"
                        {{ $store->subscription_type == 'premium' ? 'selected' : '' }}>
                        Premium - 100 ريال
                        </option>
                    </select>
                </div>
            <button type="submit" class="btn btn-primary w-100 rounded-pill shadow">
                <i class="fas fa-sync-alt me-2"></i> تحديث الاشتراك
                </button>
            </form>
        </div>
@endsection

{{-- @section('scripts')
    <!-- تأكد من وجود FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection --}}
