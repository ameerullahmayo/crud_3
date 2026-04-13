@foreach($products as $product)
  <div class="card">
    <h3>{{ $product->name }}</h3>
    <p>${{ $product->price }}</p>
  </div>
@endforeach