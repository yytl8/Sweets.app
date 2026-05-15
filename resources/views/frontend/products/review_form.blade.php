<div class="card shadow-sm mb-5 mt-4">
    <div class="card-header bg-light">
        <h5 class="mb-0">أضف تقييمك للمنتج</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('reviews.store', $product->id) }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <div class="mb-3">
                <label for="rating" class="form-label">التقييم</label>
                <div id="star-rating" class="mb-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <span class="fa fa-star text-muted" data-index="{{ $i }}"></span>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="rating" required>
            </div>
            <div class="mb-3">
                <label for="comment" class="form-label">التعليق</label>
                <textarea name="comment" id="comment" class="form-control" rows="3" placeholder="اكتب رأيك هنا..." required></textarea>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="fa fa-paper-plane me-1"></i> إرسال التقييم
            </button>
        </form>
    </div>
</div>
