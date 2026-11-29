@extends('layouts.admin')
@section('content')
    <h1>Заказы</h1>
    @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Покупатель</th><th>Сумма</th><th>Доставка</th><th>Оплата</th><th>Дата</th><th>Действия</th></tr></thead>
        <tbody>
        @foreach($orders as $o)
            <tr>
                <td>#{{ $o->id }}</td>
                <td>{{ $o->user->name ?? '—' }}</td>
                <td>{{ number_format($o->total, 0) }} ₽</td>
                <td>{{ $o->shipping_status }}</td>
                <td>{{ $o->payment_status }}</td>
                <td>{{ $o->created_at->format('d.m.Y H:i') }}</td>
                <td class="actions"><a href="{{ route('admin.orders.show', $o) }}">Просмотр</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}
@endsection
