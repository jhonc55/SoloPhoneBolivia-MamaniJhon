<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<style>
body{
    font-family: sans-serif;
}

table{
    width:100%;
    border-collapse: collapse;
}

th,td{
    border:1px solid #000;
    padding:6px;
}

h1{
    text-align:center;
}
</style>

</head>
<body>

<h1>SoloPhones Bolivia</h1>

<p>
<strong>Recibo:</strong>
{{ $sale->invoice_number }}
</p>

<p>
<strong>Fecha:</strong>
{{ $sale->sale_date }}
</p>

<p>
<strong>Cliente:</strong>
{{ $sale->customer->first_name }}
{{ $sale->customer->last_name }}
</p>

<p>
<strong>Método de Pago:</strong>
{{ $sale->payment_method }}
</p>

<table>

<thead>
<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>

@foreach($sale->details as $detail)

<tr>
<td>{{ $detail->product->name }}</td>
<td>{{ $detail->quantity }}</td>
<td>{{ $detail->unit_price }}</td>
<td>{{ $detail->subtotal }}</td>
</tr>

@endforeach

</tbody>

</table>

<h2>
Total: Bs {{ $sale->total }}
</h2>

</body>
</html>