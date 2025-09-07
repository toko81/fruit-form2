@extends('layouts.app')

@section('title', '詳細')

@section('css')
<link rel="stylesheet" href="{{ asset('css/products/edit.css') }}">
@endsection

@section('content')
<div class="container">
    <h2>商品一覧</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color: red;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">商品名</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="form-group">
            <label for="price">値段</label>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="form-group">
            <label>季節 </label><br>
            @foreach(['春', '夏', '秋', '冬'] as $season)
                <label>
                    <input type="checkbox" name="season[]" value="{{ $season }}"
                        {{ is_array(old('season', $product->season)) && in_array($season, old('season', $product->season)) ? 'checked' : '' }}>
                    {{ $season }}
                </label>
            @endforeach
        </div>

        <div class="form-group">
            <label for="description">商品説明</label>
            <textarea name="description" id="description" maxlength="200" required>{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- 商品画像 --}}
        <div class="form-group">
            <label for="image">商品画像（png, jpg, jpeg）</label><br>
            @if ($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" alt="現在の画像" style="width:150px;"><br>
            @endif
            <input type="file" name="image" id="image" accept=".png,.jpg,.jpeg">
        </div>

        {{-- ボタン --}}
        <div class="confirm-buttons">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">戻る</a>
            <button type="submit" class="btn btn-primary">変更を保存</button>
        </div>
    </form>
</div>
@endsection


