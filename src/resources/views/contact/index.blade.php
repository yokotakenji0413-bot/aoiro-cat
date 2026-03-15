@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection

@section('content')

<div class="contact">

    <h2>Contact</h2>

    @if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="/confirm" method="post">
        @csrf

        <table>

            <tr>
                <th>お名前</th>
                <td>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="例: 山田">
                    <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="例: 太郎">
                </td>
            </tr>

            <tr>
                <th>性別</th>
                <td>

                    <label>
                        <input type="radio" name="gender" value="1"
                            {{ old('gender',1) == 1 ? 'checked' : '' }}> 男性
                    </label>

                    <label>
                        <input type="radio" name="gender" value="2"
                            {{ old('gender') == 2 ? 'checked' : '' }}> 女性
                    </label>

                    <label>
                        <input type="radio" name="gender" value="3"
                            {{ old('gender') == 3 ? 'checked' : '' }}> その他
                    </label>

                </td>
            </tr>

            <tr>
                <th>メールアドレス</th>
                <td>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="test@example.com">
                </td>
            </tr>

            <tr>
                <th>電話番号</th>
                <td>
                    <input type="text" name="tel" value="{{ old('tel') }}">
                </td>
            </tr>

            <tr>
                <th>住所</th>
                <td>
                    <input type="text" name="address" value="{{ old('address') }}">
                </td>
            </tr>

            <tr>
                <th>建物名</th>
                <td>
                    <input type="text" name="building" value="{{ old('building') }}">
                </td>
            </tr>

            <tr>
                <th>お問い合わせの種類</th>
                <td>

                    <select name="category_id">

                        <option value="">選択してください</option>

                        @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->content }}
                        </option>

                        @endforeach

                    </select>

                </td>
            </tr>

            <tr>
                <th>お問い合わせ内容</th>
                <td>
                    <textarea name="detail">{{ old('detail') }}</textarea>
                </td>
            </tr>

        </table>

        <button type="submit">
            確認画面
        </button>

    </form>

</div>

@endsection