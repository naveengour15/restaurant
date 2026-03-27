<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
 
<title>Food Menu</title>
 
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap%22 rel="stylesheet">
 
<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
}
 
body{
  font-family:'Poppins',sans-serif;
  background:#fffaf5;
  color:#333;
}
 
/* CONTAINER */
.container{
  max-width:1100px;
  margin:auto;
  padding:40px 20px;
}
 
/* HEADER */
.header{
  text-align:center;
  margin-bottom:40px;
}
 
.header h1{
  font-family:'Playfair Display',serif;
  font-size:48px;
  color:#c0392b;
}
 
.header p{
  color:#777;
  margin-top:10px;
}
 
/* GRID */
.grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:30px;
}
 
/* CARD */
.card{
  background:#fff;
  border-radius:20px;
  padding:25px;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  border:1px solid #f0e6dd;
}
 
/* CATEGORY */
.card h2{
  font-size:22px;
  margin-bottom:20px;
  color:#e67e22;
  border-bottom:2px dashed #f0c27b;
  padding-bottom:8px;
}
 
/* ITEM */
.item{
  display:flex;
  justify-content:space-between;
  margin-bottom:15px;
}
 
.item-left{
  max-width:75%;
}
 
.item-name{
  font-weight:600;
  font-size:15px;
}
 
.item-desc{
  font-size:12px;
  color:#888;
}
 
.price{
  font-weight:600;
  color:#c0392b;
}
 
/* BADGE */
.badge{
  background:#e74c3c;
  color:#fff;
  font-size:10px;
  padding:2px 6px;
  border-radius:5px;
  margin-left:6px;
}
 
/* RESPONSIVE */
@media(max-width:800px){
  .grid{
    grid-template-columns:1fr;
  }
}
</style>
</head>
 
<body>
 
<div class="container">
 
  <div class="header">
    <h1>{{ $tenant->name }}</h1>
    <h1>Our Food Menu</h1>
    <p>Fresh • Tasty • Delicious</p>
  </div>
 
  <div class="grid">
 
    @foreach($categories as $category)

      @if($category->items->count())

    <!-- STARTERS -->
    <div class="card">
      {{-- <h2>Starters</h2> --}}
       <h2>{{ $category->category_name }}</h2>

          {{-- Items --}}
        @foreach($category->items as $item)
 
      <div class="item">
        <div class="item-left">
          {{-- <div class="item-name">Paneer Tikka <span class="badge">Popular</span></div> --}}
            <div class="item-name">{{ $item->item_name }}<span class="badge">Popular</span></div>
          {{-- <div class="item-desc">Grilled paneer with spices</div> --}} 
             <div class="item-desc">{{ $item->description ?? '-' }}</div> 
            @if($item->variations->count())
    @foreach($item->variations as $variation)
        <div class="item-desc">
            👉 {{ $variation->size }} - ₹{{ $variation->offer_price > 0 ? $variation->offer_price : $variation->price }}
        </div>
    @endforeach
@endif
        </div>
        <div class="price">₹{{ $item->offer_price > 0 ? $item->offer_price : $item->price }}</div>
      </div>
 
      
     @endforeach

    </div>
 
       @endif

    @endforeach
    {{-- <!-- MAIN COURSE -->
    <div class="card">
      <h2>Main Course</h2>
 
      <div class="item">
        <div class="item-left">
          <div class="item-name">Butter Paneer Masala</div>
          <div class="item-desc">Creamy tomato gravy</div>
        </div>
        <div class="price">₹320</div>
      </div>
 
      <div class="item">
        <div class="item-left">
          <div class="item-name">Dal Makhani</div>
          <div class="item-desc">Slow cooked black lentils</div>
        </div>
        <div class="price">₹250</div>
      </div>
 
    </div>
 
    <!-- FAST FOOD -->
    <div class="card">
      <h2>Fast Food</h2>
 
      <div class="item">
        <div class="item-left">
          <div class="item-name">Cheese Burger</div>
          <div class="item-desc">Loaded with cheese</div>
        </div>
        <div class="price">₹150</div>
      </div>
 
      <div class="item">
        <div class="item-left">
          <div class="item-name">Veg Pizza <span class="badge">New</span></div>
          <div class="item-desc">Cheesy delight</div>
        </div>
        <div class="price">₹299</div>
      </div>
 
    </div>
 
    <!-- DESSERT -->
    <div class="card">
      <h2>Desserts</h2>
 
      <div class="item">
        <div class="item-left">
          <div class="item-name">Chocolate Brownie</div>
          <div class="item-desc">Served with ice cream</div>
        </div>
        <div class="price">₹180</div>
      </div>
 
      <div class="item">
        <div class="item-left">
          <div class="item-name">Ice Cream Sundae</div>
          <div class="item-desc">Mixed flavors</div>
        </div>
        <div class="price">₹160</div>
      </div>
 
    </div> --}}
 
  </div>

  <div class="footer-info">
    <h2>{{ $tenant->name }}</h2>

    <p><strong>Email:</strong> {{ $tenant->email ?? 'Not Available' }}</p>

    <p><strong>Phone:</strong> {{ $tenant->phone ?? 'Not Available' }}</p>

    <p><strong>Address:</strong> 
        {{ $tenant->address ?? '' }} 
        {{ $tenant->city ?? '' }} 
        {{ $tenant->state ?? '' }}
    </p>
</div>
 
</div>
 
</body>
</html>