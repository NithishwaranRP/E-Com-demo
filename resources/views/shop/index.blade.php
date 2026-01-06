@extends('layouts.app')

@section('title', 'Shop - Ekomart')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 sm:py-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 gap-3 sm:gap-0">
        <div class="w-full sm:w-auto">
            <h1 class="text-responsive-2xl sm:text-3xl font-bold">Shop</h1>
            @if(isset($search) && $search)
                <p class="text-gray-600 mt-2 text-sm sm:text-base">Search results for: <span class="font-semibold">"{{ $search }}"</span></p>
            @endif
        </div>
        <div class="w-full sm:w-auto">
            <select id="sort-select" class="input-field w-full sm:w-auto min-w-[180px]">
                <option value="">Sort By</option>
                <option value="price_asc">Price: Low to High</option>
                <option value="price_desc">Price: High to Low</option>
                <option value="name_asc">Name: A to Z</option>
                <option value="name_desc">Name: Z to A</option>
            </select>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:col-span-1">
            <div class="bg-white p-4 sm:p-6 rounded-lg shadow-sm sticky top-20">
                <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">Categories</h2>
                <div class="space-y-1 sm:space-y-2">
                    <label class="flex items-center p-2 rounded hover:bg-gray-50 cursor-pointer transition-colors">
                        <input type="radio" name="category" value="" class="mr-2 w-4 h-4" checked>
                        <span class="text-sm sm:text-base">All Categories</span>
                    </label>
                    @foreach($categories as $category)
                    <label class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded transition-colors">
                        <input type="radio" name="category" value="{{ $category->id }}" 
                            class="mr-2 w-4 h-4" 
                            {{ (isset($selectedCategory) && $selectedCategory == $category->id) ? 'checked' : '' }}
                            onchange="window.location.href='{{ route('shop.index', ['category_id' => $category->id]) }}'">
                        <span class="text-sm sm:text-base">{{ $category->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </aside>
        
        <!-- Product Listing (React Component) -->
        <div class="lg:col-span-3">
            <div id="product-listing"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.categories = @json($categories);
    window.selectedCategory = @json($selectedCategory ?? null);
    window.searchTerm = @json($search ?? null);
</script>
@endpush

