@extends('layouts/app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}" />
@endsection

@section('content')
<div class="todo__alert">
    @if (session('message'))
    <div class="todo__alert--success">
        {{ session('message') }}
    </div>
    @endif
    @if($errors->any())
    <div class="todo__alert--danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
</div>

<div class="todo__content">

    <div class="todo__content-wrapper">

        <!-- 新規作成 -->
        <div class="section__title">
            <h2>新規作成</h2>
        </div>

        <form action="/todos" method="post" class="create-form">
            @csrf
            <div class="create-form__item">
                <input type="text" name="content" class="create-form__item-input" value="{{ old('content') }}">
                <input type="datetime-local" name="deadline" class="create-form__item-deadline" value="{{ old('deadline') }}">
                <select name="category_id" class="create-form__item-select">
                    <option value="">カテゴリ</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form__button create-form__button">
                <button class="form__button-submit create-form__button-submit" type="submit">作成</button>
            </div>
        </form>

        <!-- Todo検索 -->

        <div class="section__title">
            <h2>Todo検索</h2>
        </div>

        <form action="/todos/search" method="get" class="search-form">
            @csrf
            <div class="search-form__item">
                <input type="text" name="keyword" value="{{ old('keyword') }}" class="search-form__item-input">
                <select name="category_id" class="create-form__item-select">
                    <option value="">カテゴリ</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form__button search-form__button">
                <button class="form__button-submit search-form__button-submit" type="submit">作成</button>
            </div>
        </form>

        <!-- Todoリスト -->

        <div class="todo-table">

            <table class="todo-table__inner">
                <tr class="todo-table__row">
                    <th class="todo-table__header">
                        <span class="todo-table__header-span">Todo</span>
                        <span class="todo-table__header-span">期限</span>
                        <span class="todo-table__header-span">カテゴリ</span>
                    </th>
                </tr>

                @foreach ($todos as $todo)
                <!-- 更新 -->
                <tr class="todo-table__row">
                    
                    <td class="todo-table__item">
                        <form action="/todos/update" class="update-form" method="post">
                        @method('PATCH')
                        @csrf

                            @php
                            $isOverdue = $todo->deadline && now()->gt($todo->deadline);
                            $isSoon = $todo->deadline
                            && now()->lt($todo->deadline)
                            && now()->diffInHours($todo->deadline) <= 24;
                            @endphp
                            
                            <div class="update-form__item">
                                @if($isOverdue)
                                <p class="overdue">期限が過ぎています</p>
                                @elseif($isSoon)
                                <p class="soon">期限が迫っています</p>
                                @else
                                @endif
                                <input type="text" class="update-form__item-input {{ $isOverdue ? 'deadline-overdue' : '' }} {{ $isSoon ? 'deadline-soon' : '' }}" name="content" value="{{ $todo->content }}">
                                <input type="hidden" name="id" value="{{ $todo->id }}">
                            </div>
                            <div class="update-form__item">
                                <p class="update-form__deadline">
                                    @if($todo->deadline)
                                    {{ \Carbon\Carbon::parse($todo->deadline)->format('Y/m/d H:i') }}
                                    @else
                                    <span class="no-deadline">未設定</span>
                                    @endif
                                </p>
                                <input type="datetime-local" class="update-form__input-deadline" name="deadline" value="{{ $todo->deadline ? \Carbon\Carbon::parse($todo->deadline)->format('Y-m-d\TH:i') : '' }}">
                            </div>
                            <div class="update-form__item">
                                <p class="update-form__item-p">
                                    @if($todo->category)
                                    {{ $todo->category->name }}
                                    @else
                                    <span class="no-category">未選択</span>
                                    @endif
                                </p>
                                <select name="category_id" class="update-form__item-select">
                                    <option value="">カテゴリ</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="update-form__button">
                                <button class="update-form__button-submit" type="submit">更新</button>
                            </div>
                        </form>
                    </td>

                    <td class="todo-table__item">
                        <!-- 削除ボタン -->
                        <form action="/todos/delete" class="delete-form" method="POST">
                            @method('delete')
                            @csrf
                            <div class="delete-form__button">
                                <input type="hidden" name="id" value="{{ $todo->id }}">
                                <button class="delete-form__button-submit" type="submit">削除</button>
                            </div>
                        </form>
                    </td>
                </tr>
                @endforeach

            </table>
        </div>
    </div>

</div>
@endsection