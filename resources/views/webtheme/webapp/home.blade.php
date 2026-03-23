
@extends('webtheme.'.request()->tenant->theme.'.layouts.app')

@section('content')

<style>
.hero {
    height: 90vh;
    background: linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');
    background-size: cover;
    background-position: center;
}

.hero h1{
    font-size:60px;
    font-weight:700;
}

.category-card{
    transition:0.3s;
    border:none;
    overflow:hidden;
}

.category-card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

.food-card{
    transition:0.3s;
    border:none;
}

.food-card:hover{
    transform:scale(1.03);
}

.food-img{
    height:220px;
    object-fit:cover;
}

.offer{
    background:#111;
    color:white;
}

</style>


<!-- HERO SECTION -->
<section class="hero d-flex align-items-center text-center text-white">
    <div class="container">

        <h1>Welcome to {{ request()->tenant->name }}</h1>

        <p class="lead mt-3">
            Taste the best food made with love & fresh ingredients
        </p>

        <a href="{{ url('/categories') }}" class="btn btn-warning btn-lg mt-4">
            Explore Menu
        </a>

    </div>
</section>


<!-- CATEGORY SECTION -->
<section class="py-5">
<div class="container">

<div class="text-center mb-5">
<h2 class="fw-bold">Our Food Categories</h2>
<p class="text-muted">Choose your favourite food</p>
</div>

<div class="row">

@foreach($categories ?? [] as $category)

<div class="col-lg-3 col-md-4 col-6 mb-4">

<div class="card category-card">

<img src="{{ asset($category->image) }}" class="card-img-top food-img">

<div class="card-body text-center">

<h5 class="fw-bold">{{ $category->name }}</h5>

<a href="{{ url('/categories?category='.$category->id) }}" class="btn btn-outline-dark btn-sm mt-2">
View Items
</a>

</div>

</div>

</div>

@endforeach

</div>
</div>
</section>



<!-- POPULAR FOOD -->
<section class="bg-light py-5">
<div class="container">

<div class="text-center mb-5">
<h2 class="fw-bold">Popular Dishes</h2>
<p class="text-muted">Most loved by our customers</p>
</div>

<div class="row">

@foreach($products ?? [] as $product)

<div class="col-lg-3 col-md-4 col-6 mb-4">

<div class="card food-card">

<img src="{{ asset($product->image) }}" class="card-img-top food-img">

<div class="card-body text-center">

<h5 class="fw-bold">{{ $product->name }}</h5>

<p class="text-danger fw-bold">₹{{ $product->price }}</p>

<button class="btn btn-success btn-sm">
Add to Cart
</button>

</div>

</div>

</div>

@endforeach

</div>

</div>
</section>



<!-- ABOUT SECTION -->
<section class="py-5">
<div class="container">

<div class="row align-items-center">

<div class="col-md-6">
<img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5"
class="img-fluid rounded shadow">
</div>

<div class="col-md-6">

<h2 class="fw-bold">About Our Restaurant</h2>

<p class="text-muted mt-3">
We serve fresh and delicious meals prepared by expert chefs.  
Our restaurant focuses on quality ingredients, hygiene and
a wonderful dining experience for every guest.
</p>

<a href="{{ url('/categories') }}" class="btn btn-dark mt-3">
Explore Menu
</a>

</div>

</div>

</div>
</section>



<!-- SPECIAL OFFER -->
<section class="offer py-5 text-center">

<div class="container">

<h2 class="fw-bold">Special Combo Offer</h2>

<p class="mt-3">
Get 20% discount on family combo meals today
</p>

<a href="{{ url('/categories') }}" class="btn btn-warning btn-lg mt-3">
Order Now
</a>

</div>

</section>

@endsection