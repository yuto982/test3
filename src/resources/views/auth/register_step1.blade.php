<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/auth/register_step1.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gorditas:wght@400;700&family=Libertinus+Math&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
</head>
<body>
<div class="register-form">
    <div class="register-form__inner">
        <h2 class="register-form__title">PiGLy</h2>
        <h3 class="register-form__heading">新規会員登録</h3>
        <p class="register-form__step-title">STEP1 アカウント情報の登録</p>
        <form class="register-form__form" action="/register/step2" method="post">
        @csrf
        <div class="register-form__group">
            <label class="register-form__label" for="name">お名前</label>
            <input class="register-form__input" type="text" name="name" id="name" value="{{ old('name') }}" placeholder="名前を入力">
            @foreach ($errors->get('name') as $error)
            <p class="register-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <div class="register-form__group">
            <label class="register-form__label" for="email">メールアドレス</label>
            <input class="register-form__input" type="mail" name="email" id="email" value="{{ old('email') }}" placeholder="メールアドレスを入力">
            @foreach ($errors->get('email') as $error)
            <p class="register-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <div class="register-form__group">
            <label class="register-form__label" for="password">パスワード</label>
            <input class="register-form__input" type="password" name="password" id="password" value="{{ old('password') }}" placeholder="パスワードを入力">
            @foreach ($errors->get('password') as $error)
            <p class="register-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <input class="register-form__btn" type="submit" value="次に進む">
        </form>
        <a class="login__link" href="/login">ログインはこちら</a>
    </div>
</div>
</body>
</html>