<h4>Stock In #{{ $productIn->id }}</h4>

<p>
    <strong>Date:</strong> {{ $productIn->date }}<br>
    <strong>Processed By:</strong>
    {{ $productIn->processedBy
        ? $productIn->processedBy->name . ' - ' . $productIn->processedBy->email
        : '—'
    }}
</p>


<table class="table table-bordered">
    <thead>
        <tr>
            <th>Product</th>
            <th>Supplier</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productIn->details as $d)
        <tr>
            <td>{{ $d->product->name }}</td>
            <td>{{ $d->product->supplier->name ?? '—' }}</td>
            <td>₱{{ number_format($d->price, 2) }}</td>
            <td>{{ $d->quantity }}</td>
            <td>₱{{ number_format($d->price * $d->quantity, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
