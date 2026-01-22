@extends('layout')

@section('content')
    <h2>Создать статью</h2>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Заголовок:</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
            @error('title')<span style="color: red;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Содержание:</label>
            <textarea name="content" required>{{ old('content') }}</textarea>
            @error('content')<span style="color: red;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <label>Статус:</label>
            <select name="status" id="status">
                <option value="draft">Черновик</option>
                <option value="published">Опубликовать сейчас</option>
                <option value="scheduled">Запланировать</option>
            </select>
        </div>

        <div class="form-group" id="scheduled-group" style="display: none;">
            <label>Дата и время публикации:</label>
            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}">
            @error('scheduled_at')<span style="color: red;">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="btn">Создать</button>
        <a href="{{ route('posts.index') }}" class="btn">Отмена</a>
    </form>

    <script>
        document.getElementById('status').addEventListener('change', function() {
            const scheduledGroup = document.getElementById('scheduled-group');
            scheduledGroup.style.display = this.value === 'scheduled' ? 'block' : 'none';
        });
    </script>
@endsection