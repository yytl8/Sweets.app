{{-- قائمة التصنيفات --}}
<div class="bg-white border-top border-bottom py-2">
    <div class="container d-flex overflow-auto">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->id) }}" class="me-3 text-decoration-none text-dark">
                {{ $category->name }}
            </a>
        @endforeach
    </div>
</div>
