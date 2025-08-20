<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>家計簿アプリ</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>支出編集</h1>
    </header>
    <div class="form-balance edit-balance">
        <form action="{{ route('housekeeping.update') }}" method="POST">
            @csrf
            @method('put')
            <input type="hidden" id="id" name="id" value="{{ $housekeeping->id }}">
            <label for="date">日付：</label>
            <input type="date" id="date" name="date" value="{{ $housekeeping->date }}">
            @if($errors->has('date')) <span class="error">{{ $errors->first('date') }}</span>@endif

            <label for="category_id">カテゴリ：</label>
            <select name="category_id" id="category_id">
                @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $category->id == $housekeeping->category_id ? 'selected' : '' }}>
                {{ $category->name }}</option>
                @endforeach
            </select>

            <label for="price">金額：</label>
            <input type="text" id="price" name="price" value="{{ $housekeeping->price }}">
            @if($errors->has('price')) <span class="error">{{ $errors->first('price') }}</span>@endif

            <div class="button-container">
                <button type="submit" class="edit-button">更新</button>
                <input type="button" class="back-button" value="戻る" onclick="window.location.href='{{ url('/') }}'">
            </div>
        </form>
    </div>
</body>
</html>
