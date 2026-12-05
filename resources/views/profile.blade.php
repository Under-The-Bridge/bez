@extends('layouts.page')

@section('title', 'Профиль')

@section('content')
    <h1 class="mt-4">Профиль</h1>

    <p>Имя: {{ auth()->user()->name }}</p>
    <p>Почта: {{ auth()->user()->email }}</p>

    <a type="submit" href="/logout" class="btn btn-danger">Выйти</a>
    <hr>
    @foreach ($posts as $post)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="card-title h5">{{ $post->title }}</h2>
                    <p class="card-text">{{ $post->content }}</p>
                    <p class="card-text text-body-secondary">Автор: {{ $post->user?->name }}</p>
                    <form action="/posts/{{ $post->id }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">Удалить</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
