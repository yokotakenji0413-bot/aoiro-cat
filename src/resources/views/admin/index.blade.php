@extends('layouts.app')

@section('content')

<div class="admin">

    <h2>Admin</h2>

    <!-- 検索フォーム -->

    <form action="/search" method="get">

        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="名前やメールを検索">

        <select name="gender">

            <option value="">性別</option>
            <option value="1" {{ request('gender') == 1 ? 'selected' : '' }}>男性</option>
            <option value="2" {{ request('gender') == 2 ? 'selected' : '' }}>女性</option>
            <option value="3" {{ request('gender') == 3 ? 'selected' : '' }}>その他</option>

        </select>

        <select name="category_id">

            <option value="">お問い合わせ種類</option>

            @foreach($categories as $category)

            <option value="{{ $category->id }}"
                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->content }}
            </option>

            @endforeach

        </select>

        <button type="submit">検索</button>

        <a href="/admin">リセット</a>

    </form>


    <!-- CSV出力 -->

    <form action="/export" method="get">

        <button type="submit">エクスポート</button>

    </form>


    <!-- 一覧 -->

    <table>

        <tr>

            <th>名前</th>
            <th>性別</th>
            <th>メール</th>
            <th>お問い合わせ種類</th>
            <th></th>

        </tr>

        @foreach($contacts as $contact)

        <tr>

            <td>
                {{ $contact->last_name }} {{ $contact->first_name }}
            </td>

            <td>

                @if($contact->gender == 1)
                男性
                @elseif($contact->gender == 2)
                女性
                @else
                その他
                @endif

            </td>

            <td>

                {{ $contact->email }}

            </td>

            <td>

                {{ $contact->category->content }}

            </td>

            <td>

                <button
                    type="button"
                    class="detail-button"
                    data-id="{{ $contact->id }}"
                    data-name="{{ $contact->last_name }} {{ $contact->first_name }}"
                    data-email="{{ $contact->email }}"
                    data-tel="{{ $contact->tel }}"
                    data-address="{{ $contact->address }}"
                    data-building="{{ $contact->building }}"
                    data-detail="{{ $contact->detail }}">
                    詳細
                </button>

            </td>

        </tr>

        @endforeach

    </table>

</div>

@endsection