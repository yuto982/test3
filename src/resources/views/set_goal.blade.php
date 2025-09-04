<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/set_goal.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gorditas:wght@400;700&family=Libertinus+Math&family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
</head>
<body>
<div class="app">
    <header class="header">
        <h1 class="header__heading">PiGLy</h1>
        <nav class="header__nav">
            <a class="nav__link" href="{{ route('/wight_logs/goal_setting) }}"><i class="fas fa-cog"></i>目標体重設定</a>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
                <button type="submit" class="nav__link">
                    <i class="fas fa-door-open"></i>ログアウト
                </button>
            </form>
        </nav>
    </header>
    <div class="content">
        <div class="setting__inner">
            <div class="setting__heading">
                <h2 class="setting__title">
                    目標体重設定
                </h2>
            </div>
            <div class="setting__content">
            <form class="setting__update-form" action="/wight_logs/goal_setting" method="post">
            @csrf
                <div class="setting-form__group">
                    <div class="setting-form__parts">
                        <input type="number" name="target-weight" class="setting-form__input" id="target-weight" min="30" max="200" step="0.1" placeholder="50.0" value="{{ $request->target_weight }}">
                        <span class="setting-form__unit">kg</span>
                    </div>
                    <p class="setting-form__error-message">
                    @error('')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="button-content">
                    <a href="/weight_logs" class="back">戻る</a>
                    <button type="submit" class="button-update">更新</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>