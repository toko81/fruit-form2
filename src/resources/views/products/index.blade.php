@extends('layouts.app')

@section('title', '商品一覧')

@section('css')
<link rel="stylesheet" href="{{ asset('css/products/index.css') }}">
@endsection


@section('content')
<div class="container">
    <h2>商品一覧</h2>

    <form method="GET" action="{{ route('products.index') }}" class="filter-form">
        <label>価格順で表示：</label>
        <select name="sort" onchange="this.form.submit()">
            <option value="">選択してください</option>
            <option value="high" {{ request('sort') == 'high' ? 'selected' : '' }}>高い順に表示</option>
            <option value="low" {{ request('sort') == 'low' ? 'selected' : '' }}>安い順に表示</option>
        </select>
    </form>

    <div class="product-grid">
        @foreach ($products as $product)
            <div class="product-card">
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product-image">
                <h3>{{ $product->name }}</h3>
                <p class="price">¥{{ number_format($product->price) }}</p>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-detail">詳細を見る</a>
            </div>
        @endforeach
    </div>

    <div class="add-button">
        <a href="{{ route('products.register') }}" class="btn btn-primary">+商品を追加</a>
    </div>

    <div class="pagination">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection




