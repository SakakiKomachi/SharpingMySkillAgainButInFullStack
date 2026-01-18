<h2>NOTA PEMBAYARAN</h2>
<hr>

@foreach ($transaction->items as $item)
    <p>
        {{ $item->product->name }} -
        {{ $item->qty }} x {{ number_format($item->price) }}
    </p>
@endforeach

<hr>
<h3>Total: Rp {{ number_format($transaction->total_price) }}</h3>

<script>
    window.print();
</script>
