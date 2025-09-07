@extends('layouts.app')

@section('title', '商品検索')



@section('content')
<div class="container">
    <h2>商品検索</h2>

    <form method="GET" action="{{ route('products.search') }}" class="search-form">
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="商品名を入力">
        <button type="submit" class="btn-search">検索</button>

        <select name="sort" onchange="this.form.submit()">
            <option value="">価格順で表示</option>
            <option value="high" {{ request('sort') == 'high' ? 'selected' : '' }}>高い順に表示</option>
            <option value="low" {{ request('sort') == 'low' ? 'selected' : '' }}>安い順に表示</option>
        </select>
    </form>

    <div class="product-grid">
        @forelse ($products as $product)
            <div class="product-card">
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
                <h3>{{ $product->name }}</h3>
                <p class="price">¥{{ number_format($product->price) }}</p>
                <a href="{{ route('products.show', $product->id) }}" class="btn-detail">詳細を見る</a>
            </div>
        @empty
            <p>該当する商品が見つかりませんでした。</p>
        @endforelse
    </div>

    <div class="pagination">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection
