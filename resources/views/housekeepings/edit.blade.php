<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>家計簿アプリ - 支出編集</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>支出編集</h1>
        <p>ログインユーザー: {{ auth()->user()->name }}</p>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">ログアウト</button>
        </form>
    </header>

    <div class="form-balance edit-balance">
        <form action="{{ route('housekeepings.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $housekeeping->id }}">

            <label for="date">日付：</label>
            <input type="date" id="date" name="date" value="{{ $housekeeping->date }}" required>
            @if($errors->has('date')) <span class="error">{{ $errors->first('date') }}</span>@endif

            <label for="category_id">カテゴリ：</label>
            <select name="category_id" id="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $housekeeping->category_id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label for="price">金額：</label>
            <input type="number" id="price" name="price" value="{{ $housekeeping->price }}" required>
            @if($errors->has('price')) <span class="error">{{ $errors->first('price') }}</span>@endif

            <div class="button-container">
                <button type="submit" class="edit-button">更新</button>
                <button type="button" class="back-button" onclick="window.location.href='{{ url('/') }}'">戻る</button>
            </div>
        </form>
    </div>
</body>
</html>

