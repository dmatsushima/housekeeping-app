<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>家計簿アプリ</title>
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
</head>
<body>
    <header>
        <h1><a href="{{ url('/') }}">家計簿アプリ</a></h1>
        <p>ログインユーザー: {{ auth()->user()->name }}</p>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">ログアウト</button>
        </form>
    </header>

    <section class="container">
        <div class="balance">
            <h3>支出一覧</h3>

            @if(session('flash_message'))
                <div class="flash_message">
                    {{ session('flash_message') }}
                </div>
            @endif
            @if(session('flash_error_message'))
                <div class="flash_error_message">
                    {{ session('flash_error_message') }}
                </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th>日付</th>
                        <th>カテゴリ</th>
                        <th>金額</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($housekeepings as $housekeeping)
                        <tr>
                            <td>{{ $housekeeping->date }}</td>
                            <td>{{ $housekeeping->category->name ?? '' }}</td>
                            <td>
                                @if($housekeeping->category->name == '収入')
                                    <span class="income">{{ $housekeeping->price }}</span>
                                @else
                                    <span class="payment">{{ $housekeeping->price }}</span>
                                @endif
                            </td>
                            <td class="button-td">
                                <form action="{{ route('housekeepings.edit', $housekeeping->id) }}" method="GET" style="display:inline;">
                                    <button type="submit" class="edit-button">更新</button>
                                </form>
                                <form action="{{ route('housekeepings.destroy', $housekeeping->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-button" onclick="return confirm('削除しますか？')">削除</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;">記録がありません</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="flex">
                <div class="pagination">
                    {{ $housekeepings->links() }}
                </div>
                <div class="total">
                    <p>収入合計：{{ number_format($income) }}円</p>
                    <p>支出合計：{{ number_format($payment) }}円</p>
                </div>
            </div>
        </div>

        <div class="add-balance">
            <h3>支出の追加</h3>
            <form action="{{ route('housekeepings.store') }}" method="POST">
                @csrf
                <label for="date">日付</label>
                <input type="date" id="date" name="date" required>
                @if($errors->has('date')) <span class="error">{{ $errors->first('date') }}</span>@endif

                <label for="category">カテゴリ</label>
                <select name="category_id" id="category" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @if($errors->has('category')) <span class="error">{{ $errors->first('category') }}</span>@endif

                <label for="price">金額</label>
                <input type="number" id="price" name="price" required>
                @if($errors->has('price')) <span class="error">{{ $errors->first('price') }}</span>@endif

                <button type="submit">追加</button>
            </form>
        </div>
    </section>
</body>
</html>
