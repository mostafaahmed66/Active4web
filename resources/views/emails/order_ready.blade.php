<h3>Your Order #{{ $order->id }} is Ready </h3>
<ul>
@foreach($items as $item)
    <li>{{ $item->product_name }}</li>
@endforeach
</ul>
