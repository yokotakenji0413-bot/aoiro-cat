@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endsection

@section('content')

<div class="thanks">

    <h2>お問い合わせありがとうございました</h2>
    <p>内容を確認の上、担当者よりご連絡させていただきます。</p>
</div>

<div class="thanks__button">
    <a href="/" class="thanks__button-link">
        Home
    </a>
</div>

</div>

@endsection