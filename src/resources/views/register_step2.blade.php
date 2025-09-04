<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/register_step2.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gorditas:wght@400;700&family=Libertinus+Math&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
</head>
<body>
<div class="register-form">
    <div class="register-form__inner">
        <h2 class="register-form__title">PiGLy</h2>
        <h3 class="register-form__heading">新規会員登録</h3>
        <p class="register-form__step-title">STEP2 体重データの入力</p>
        <form class="register-form__form" action="/register/step2" method="post">
        @csrf
        <div class="register-form__group">
            <label class="register-form__label" for="weight">現在の体重</label>
            <div class="register-form__input-group">
                <input class="register-form__input" type="number" name="weight" id="weight" min="30" max="200" step="0.1" placeholder="現在の体重を入力" value="{{ old('weight') }}">
                <span class="register-form__input-unit">kg</span>
            </div>
            @foreach ($errors->get('Weight') as $error)
            <p class="register-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <div class="register-form__group">
            <label class="register-form__label" for="target_weight">目標の体重</label>
            <div class="register-form__input-group">
                <input class="register-form__input" type="number" name="target_weight" id="target_weight" min="30" max="200" step="0.1" placeholder="目標の体重を入力" value="{{ old('target_weight') }}">
            <span class="register-form__input-unit">kg</span>
            </div>
            @foreach ($errors->get('target_weight') as $error)
            <p class="register-form__error-message">{{ $error }}</p>
            @endforeach
        </div>
        <input class="register-form__btn" type="submit" value="アカウント作成">
        </form>
    </div>
</div>
</body>
</html>