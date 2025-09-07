@extends('layouts.app')

@section('title', '商品登録')

@section('css')
<link rel="stylesheet" href="{{ asset('css/products/register.css') }}">
@endsection


@section('content') 
<div class="container">
    <h2>商品登録</h2> 

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf 

    <div class="form-group">
        <label for="name">商品名
            <span class="form-group__required">必須</span>
        </label>
        <input class= "contact-form__input contact-form" type="text" name="name" id="name" value="{{ old('name') }}" placeholder="商品名を入力" required>
        <p class="contact-form__error-message">
            @error('name')
            {{ $message }}
            @enderror
        </p>
    </div> 

    <div class="form-group">
        <label for="price">値段
            <span class="form-group__required">必須</span>
        </label>
        <input type="number" name="price" id="price" value="{{ old('price') }}" placeholder="値段を入力" required>
        <p class="contact-form__error-message">
            @error('price')
            {{ $message }}
            @enderror
        </p>
    </div>

    <div class="form-group">
        <label class="image">商品画像
            <span class="-form-group__required">必須</span>
        </label>
        <input type="file" name="image" id="image" accept=".png,.jpeg,">
        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}">
        <p class="contact-form__error-message">
            @error('image')
            {{ $message }}
            @enderror
        </p>
    </div>

    <div class="form-group">
        <label class="contact-form__label">季節 
            <span class="form-group__required">必須</span>
            <span class="form-group__required-choice">複数選択可</span>
        </label><br>

        <div class="contact-form__season-option">
            <input type="checkbox" name="season[]" value="1" {{ in_array('1', old('season', [])) ? 'checked' : '' }}>
            <span class="contact-form__season-text">春</span>
        </div>
         <div class="contact-form__season-option">
                <input type="checkbox" name="season[]" value="2" {{ in_array('2', old('season', [])) ? 'checked' : '' }}>
                <span class="contact-form__season-text">夏</span>
            </div>
            <div class="contact-form__season-option">
                <input type="checkbox" name="season[]" value="3" {{ in_array('3', old('season', [])) ? 'checked' : '' }}>
                <span class="contact-form__season-text">秋</span>
            </div>
            <div class="contact-form__season-option">
                <input type="checkbox" name="season[]" value="4" {{ in_array('4', old('season', [])) ? 'checked' : '' }}>
                <span class="contact-form__season-text">冬</span>
            </div>
            <p class="contact-form__error-message">
                @error('season')
                {{ $message }}
                @enderror
            </p>
        </div>

    <div class="form-group">
        <label for="description">商品説明
            <span class="-form-group__required">必須</span>
        </label>
        <textarea class="contact-form__textarea" name="description" id="description" maxlength="120" placeholder="商品の説明を入力" required>
            value=" {{ old('description')}}"
        </textarea>
        <p class="contact-form__error-message">
            @error('description')
            {{ $message }}
            @enderror
        </p>
    </div>

    <div class="confirm-buttons">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">戻る</a>
        <button type="submit" class="btn btn-primary">登録</button>
    </div>
    </form>
</div>

@endsection
