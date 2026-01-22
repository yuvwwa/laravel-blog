@extends('layout')

@section('content')
    <h2>Редактировать статью</h2>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Заголовок:</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required>
        </div>

        <div class="form-group">
            <label>Содержание:</label>
            <textarea name="content" required>{{ old('content', $post->content) }}</textarea>
        </div>

        <div class="form-group">
            <label>Статус:</label>
            <select name="status" id="status">
                <option value="draft" {{ $post->status === 'draft' ? 'selected' : '' }}>Черновик</option>
                <option value="published" {{ $post->status === 'published' ? 'selected' : '' }}>Опубликовать</option>
                <option value="scheduled" {{ $post->status === 'scheduled' ? 'selected' : '' }}>Запланировать</option>
            </select>
        </div>

        <div class="form-group" id="scheduled-group" style="display: {{ $post->status === 'scheduled' ? 'block' : 'none' }};">
            <label>Дата и время публикации:</label>
            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}">
        </div>

        <button type="submit" class="btn">Сохранить</button>
        <a href="{{ route('posts.index') }}" class="btn">Отмена</a>
    </form>

    <script>
        document.getElementById('status').addEventListener('change', function() {
            const scheduledGroup = document.getElementById('scheduled-group');
            scheduledGroup.style.display = this.value === 'scheduled' ? 'block' : 'none';
        });
    </script>
@endsection