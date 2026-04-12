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
                    <option value="">カテゴリー</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form__button search-form__button">
                <button class="form__button-submit search-form__button-submit" type="submit">作成</button>
            </div>
        </form>

        <!-- Todo -->

        <div class="todo-table">

            <table class="todo-table__inner">
                <tr class="todo-table__row">
                    <th class="todo-table__header">
                        <span class="todo-table__header-span">Todo</span>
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
                            <div class="update-form__item">
                                <input type="text" class="update-form__item-input" name="content" value="{{ $todo->content }}">
                                <input type="hidden" name="id" value="{{ $todo->id }}">
                            </div>
                            <div class="update-form__item">
                                <p class="update-form__item-p">{{ $todo->category->name }}</p>
                            </div>
                            <div class="update-form__button">
                                <button class="update-form__button-submit" type="submit">更新</button>
                            </div>
                    </td>
                    </form>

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