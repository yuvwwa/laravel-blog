@extends('layout')

@section('content')
    <h2>Все статьи</h2>

    @forelse($posts as $post)
        <div class="post">
            <h2><a href="{{ route('posts.show', $post) }}" style="color: #333; text-decoration: none;">{{ $post->title }}</a></h2>
            <div class="post-meta">
                Опубликовано: {{ $post->published_at->format('d.m.Y H:i') }}
            </div>
            <p>{{ Str::limit($post->content, 200) }}</p>
            <a href="{{ route('posts.show', $post) }}" class="btn">Читать далее</a>
            <a href="{{ route('posts.edit', $post) }}" class="btn">Редактировать</a>
            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить статью?')">Удалить</button>
            </form>
        </div>
    @empty
        <p>Статей пока нет. <a href="{{ route('posts.create') }}">Создать первую статью</a></p>
    @endforelse
@endsection