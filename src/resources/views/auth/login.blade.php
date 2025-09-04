<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/auth/login.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gorditas:wght@400;700&family=Libertinus+Math&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
</head>
<body>
<div class="login-form">
    <div class="login-form__inner">
        <h2 class="login-form__title">PiGLy</h2>
        <h3 class="login-form__heading">ログイン</h3>
        <form class="login-form__form" action="/weight_logs" method="post">
        @csrf
        <div class="login-form__group">
            <label class="login-form__label" for="email">メールアドレス</label>
            <input class="login-form__input" type="mail" name="email" id="email" value="{{ old('email') }}" placeholder="メールアドレスを入力">
            @foreach ($errors->get('email') as $error)
            <p class="login-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <div class="login-form__group">
            <label class="login-form__label" for="password">パスワード</label>
            <input class="login-form__input" type="password" name="password" id="password" value="{{ old('password') }}"placeholder="パスワードを入力">
            @foreach ($errors->get('password') as $error)
            <p class="login-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <input class="login-form__btn" type="submit" value="ログイン">
        </form>
        <a class="login__link" href="/register/step1">アカウント作成はこちら</a>
    </div>
</div>
</body>
</html>