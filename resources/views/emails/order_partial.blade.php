<h3>Your Order #{{ $order->id }} is Partially Ready </h3>

<h4>Accepted Items:</h4>
<ul>
@foreach($acceptedItems as $item)
    <li>{{ $item->product_name }}</li>
@endforeach
</ul>

<h4>Unavailable Items:</h4>
<ul>
@foreach($rejectedItems as $item)
    <li>{{ $item->product_name }}</li>
@endforeach
</ul>

