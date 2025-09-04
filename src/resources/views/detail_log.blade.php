<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/detail_log.css')}}">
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
            <a class="nav__link"><i class="fas fa-cog" href="{{ route('/wight_logs/goal_setting) }}"></i>目標体重設定</a>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
                <button type="submit" class="nav__link">
                    <i class="fas fa-door-open"></i>ログアウト
                </button>
            </form>
        </nav>
    </header>
    <div class="content">
        <div class="detail__inner">
            <div class="detail__heading">
                <h2 class="detail__title">
                    Weight Log
                </h2>
            </div>
            <div class="detail__content">
            <form class="detail__update-form" action="/weight_logs/{:weightLogId}/update" method="post">
            @csrf
                <div class="detail-form__group">
                    <label class="detail-form__label" for="date">日付</label>
                    <input type="date" name="date" class="detail-form__input" id="date" value="{{$weight_log->date}}">
                    <p class="detail-form__error-message">
                    @error('date')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="detail-form__group">
                    <label class="detail-form__label" for="weight">体重</label>
                    <div class="detail-form__parts">
                        <input type="number" name="weight" class="detail-form__input" id="weight" min="30" max="200" step="0.1" placeholder="50.0" value="{{$weight_log->weight}}">
                        <span class="detail-form__unit">kg</span>
                    </div>
                    <p class="detail-form__error-message">
                    @error('weight')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="detail-form__group">
                    <label class="detail-form__label" for="calories">摂取カロリー</label>
                    <div class="detail-form__parts">
                        <input type="number" name="calories" class="detail-form__input" id="calories" placeholder="1200" value="{{$weight_log->calories}}">
                        <span class="detail-form__unit">cal</span>
                    </div>
                    <p class="detail-form__error-message">
                    @error('calories')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="detail-form__group">
                    <label class="detail-form__label" for="exercise_time">運動時間</label>
                    <input type="time" name="exercise_time" class="detail-form__input" id="exercise_time" value="{{$weight_log->exercise_time}}">
                    <p class="detail-form__error-message">
                    @error('exercise_time')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="detail-form__group">
                    <label class="detail-form__label" for="exercise_content">運動内容</label>
                    <textarea class="detail-form__textarea" name="detail" id="exercise_content" cols="30" rows="10"
                    placeholder="運動内容を追加">value="{{$weight_log->exercise_content}}"</textarea>
                    <p class="detail-form__error-message">
                    @error('exercise_content')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <div class="button-content">
                    <a href="/weight_logs" class="back">戻る</a>
                    <button type="submit" class="button-update">更新</button>
            </form>
            <div class="trash-can-content">
                <form action="/weight_logs/{:weightLogId}/delete" method="POST">
                @csrf
                @method('DELETE')
                    <img src="{{ asset('/images/trash-can.png') }}" alt="ゴミ箱の画像" class="img-trash-can" />
                </form>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>