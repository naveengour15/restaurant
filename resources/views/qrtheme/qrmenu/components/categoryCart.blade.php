<a href="javascript:void(0)"
class="categoryBox category-filter"
data-category="{{ $category->id }}">

<div class="category-img">

{{-- <img src="{{ $category->image ? asset('categories/'.$category->image) : asset('qrmenu/images/category-img-01.png') }}"alt="{{ $category->category_name }}"> --}}
{{-- <img src="{{ Storage::disk('s3')->url($category->image) }}"alt=""> --}}
<img src="{{ !empty($category->image) 
    ? Storage::disk('s3')->url($category->image) 
    : asset('qrmenu/images/category-img-01.png') }}" alt="">



</div>

<p>{{ $category->category_name }}</p>

</a>