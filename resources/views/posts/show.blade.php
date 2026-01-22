@extends('layout')

@section('content')
    <div class="post">
        <h2>{{ $post->title }}</h2>
        <div class="post-meta">Опубликовано: {{ $post->published_at->format('d.m.Y H:i') }}</div>
        <div style="margin: 20px 0; line-height: 1.8;">{{ $post->content }}</div>
        
        <a href="{{ route('posts.edit', $post) }}" class="btn">Редактировать</a>
        <a href="{{ route('posts.index') }}" class="btn">Назад к списку</a>
    </div>

    <h3 style="margin-top: 40px;">Комментарии ({{ $post->approvedComments->count() }})</h3>

    @foreach($post->approvedComments as $comment)
        <div class="comment approved">
            <div class="comment-meta"><strong>{{ $comment->author_name }}</strong> - {{ $comment->created_at->format('d.m.Y H:i') }}</div>
            <p>{{ $comment->content }}</p>
        </div>
    @endforeach

    <h3 style="margin-top: 30px;">Добавить комментарий</h3>
    <form action="{{ route('comments.store', $post) }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Ваше имя:</label>
            <input type="text" name="author_name" required>
        </div>
        <div class="form-group">
            <label>Комментарий:</label>
            <textarea name="content" required></textarea>
        </div>
        <button type="submit" class="btn">Отправить</button>
    </form>

    @if($post->comments()->where('status', 'pending')->exists())
        <h3 style="margin-top: 40px;">Модерация комментариев</h3>
        @foreach($post->comments()->where('status', 'pending')->get() as $comment)
            <div class="comment pending">
                <div class="comment-meta"><strong>{{ $comment->author_name }}</strong> - {{ $comment->created_at->format('d.m.Y H:i') }} <span style="color: orange;">[На модерации]</span></div>
                <p>{{ $comment->content }}</p>
                <form action="{{ route('comments.approve', $comment) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">Одобрить</button>
                </form>
                <form action="{{ route('comments.reject', $comment) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">Отклонить</button>
                </form>
            </div>
        @endforeach
    @endif
@endsection