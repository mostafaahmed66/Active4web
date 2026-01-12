<h3>New Order #{{ $order->id }}</h3>
<ul>
@foreach($items as $item)
    <li>{{ $item->product_name }} - Status: {{ $item->status->value }}</li>
@endforeach
</ul>
