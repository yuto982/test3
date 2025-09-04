<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PiGLy</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css')}}">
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
        <div class="weight-card">
            <div class="weight-item">
                <p class="weight-label">目標体重</p>
                <p class="weight-value"></p><span>kg</span>
            </div>
            <div class="weight-item">
                <p class="weight-label">目標まで</p>
                <p class="weight-value"></p><span>kg</span>
            </div>
            <div class="weight-item">
                <p class="weight-label">最新体重</p>
                <p class="weight-value"></p><span>kg</span>
            </div>
        </div>
        <div class="weight-log">
        <div class="search-form__unit">
            <form class="search-form" action="/weight_logs/search" method="get">
            @csrf
                <input class="search-form__date" type="date" name="start-date" value="{{ old('start-date') }}"><span class="date-parts">〜</span>
                <input class="search-form__date" type="date" name="end-date" value="{{ old('end-date') }}">
                <div class="search-form__actions">
                    <input class="search-form__search-btn" type="submit" value="検索">
                </div>
            </form>
            <a class="add__link" href="#modal">データ追加</a>
        </div>

            <table class="admin__table">
                <tr class="admin__row">
                    <th class="admin__label">日付</th>
                    <th class="admin__label">体重</th>
                    <th class="admin__label">食事摂取カロリー</th>
                    <th class="admin__label">運動時間</th>
                    <th class="admin__label"></th>
                </tr>
                @foreach($weight_logs as $weight_log)
                <tr class="admin__row">
                    <td class="admin__data">{{$weight_log->date}}</td>
                    <td class="admin__data">{{$weight_log->weight}}<span>kg</span></td>
                    <td class="admin__data">{{$weight_log->calories}}<span>cal</span></td>
                    <td class="admin__data">{{$weight_log->exercise_time}}</td>
                    <td class="admin__data">
                        <div class="pencil-can-content">
                            <a class="admin__detail-btn" href="/weight_logs/{:weightLogId}/update">
                            <img src="{{ asset('/images/pencil-can.png') }}" alt="鉛筆の画像" class="img-pencil-can" />
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
                <div class="pagination-content">
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>

                <div class="modal" id="modal">
                    <a href="#!" class="modal-overlay"></a>
                    <div class="modal__inner">
                        <div class="modal__heading">
                            <h2 class="modal__title">
                                Weight Logを追加
                            </h2>
                        </div>
                        <div class="modal__content">
                            <form class="modal__create-form" action="/weight_logs/create" method="post">
                            @csrf
                            <div class="modal-form__group">
                                <label class="modal-form__label" for="date">日付<span class="modal-form__required">必須</span></label>
                                <input type="date" name="date" class="modal-form__input" id="date" value="{{ old('date') }}">
                                <p class="modal-form__error-message">
                                @error('date')
                                {{ $message }}
                                @enderror
                                </p>
                            </div>
                            <div class="modal-form__group">
                                <label class="modal-form__label" for="weight">体重<span class="modal-form__required">必須</span></label>
                                <div class="detail-form__parts">
                                    <input type="number" name="weight" class="modal-form__input" id="weight" min="30" max="200" step="0.1" placeholder="50.0" value="{{ old('weight') }}">
                                    <span class="modal-form__unit">kg</span>
                                </div>
                                <p class="modal-form__error-message">
                                @error('weight')
                                {{ $message }}
                                @enderror
                                </p>
                            </div>
                            <div class="modal-form__group">
                                <label class="modal-form__label" for="calories">摂取カロリー<span class="modal-form__required">必須</span></label>
                                <div class="detail-form__parts">
                                    <input type="number" name="calories" class="modal-form__input" id="calories" placeholder="1200" value="{{ old('calories') }}">
                                    <span class="modal-form__unit">cal</span>
                                </div>
                                <p class="modal-form__error-message">
                                @error('calories')
                                {{ $message }}
                                @enderror
                                </p>
                            </div>
                            <div class="modal-form__group">
                                <label class="modal-form__label" for="exercise_time">運動時間<span class="modal-form__required">必須</span></label>
                                <input type="time" name="exercise_time" class="modal-form__input" id="exercise_time" placeholder="00:00" value="{{ old('exercise_time') }}">
                                <p class="modal-form__error-message">
                                @error('exercise_time')
                                {{ $message }}
                                @enderror
                                </p>
                            </div>
                            <div class="modal-form__group">
                                <label class="modal-form__label" for="exercise_content">運動内容</label>
                                <textarea class="modal-form__textarea" name="detail" cols="30" rows="10" id="exercise_content"
                                placeholder="運動内容を追加">value="{{ old('exercise_content') }}"</textarea>
                                <p class="modal-form__error-message">
                                @error('exercise_content')
                                {{ $message }}
                                @enderror
                                </p>
                            </div>
                            <div class="button-content">
                                <a href="#" class="back">戻る</a>
                                <button type="submit" class="button-register">登録</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </table>
        </div>
    </div>
</div>
</body>
</html>