@extends('layouts.page')

@section('content')
    <h1 class="mt-4">Посты</h1>

    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="card-title h5">{{ $post->title }}</h2>
                        <p class="card-text">{{ $post->content }}</p>
                        <p class="card-text text-body-secondary">Автор: {{ $post->user?->name }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
