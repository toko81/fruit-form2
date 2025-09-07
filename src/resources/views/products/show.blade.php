@extends('layouts.app')

@section('title', '商品詳細')

@section('content')
<div class="container">
    <h2>商品詳細</h2>

    <div class="product-detail">
        {{-- 商品画像 --}}
        @if ($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product-image">
        @endif

        {{-- 商品情報 --}}
        <h3>{{ $product->name }}</h3>
        <p class="price">価格：¥{{ number_format($product->price) }}</p>
        <p class="season">季節：{{ is_array($product->season) ? implode(', ', $product->season) : $product->season }}</p>
        <p class="description">{{ $product->description }}</p>
    </div>

    {{-- ボタン --}}
    <div class="action-buttons">
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">変更を保存</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">戻る</a>
    </div>
</div>
@endsection
