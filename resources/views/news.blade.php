<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новости Kaktus.media</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <h1>Новости с Kaktus.media</h1>

        <div class="filters">
            <form action="/" method="GET" style="display: flex; flex-wrap: wrap; gap: 15px; width: 100%; align-items: flex-end;">
                <div>
                    <label for="date">Фильтр по дате:</label>
                    <input type="date" id="date" name="date" value="{{ $filterDate ?? '' }}">
                </div>
                <div>
                    <label for="search">Поиск по заголовку:</label>
                    <input type="text" id="search" name="search" placeholder="Введите ключевое слово..." value="{{ $searchQuery ?? '' }}">
                </div>
                <button type="submit">Применить</button>
                @if($filterDate || $searchQuery)
                    <button type="button" onclick="window.location.href='/'">Сбросить</button>
                @endif
            </form>
        </div>

        <div class="news-list">
            @if(count($filteredNews) > 0)
                @foreach($filteredNews as $news)
                    <div class="news-item">
                        @if($news->image)
                            <img src="{{ $news->image }}" alt="{{ $news->title }}">
                        @endif
                        <div class="news-content">
                            <div>
                                <div class="news-date">{{ $news->date }}</div>
                                <div class="news-title">
                                    <a href="{{ $news->url }}" target="_blank" rel="noopener noreferrer">
                                        {{ $news->title }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="no-news">Новости не найдены по вашему запросу.</p>
            @endif
        </div>

        <footer>
            <p>Парсинг данных с Kaktus.media | &copy; {{ date('Y') }}</p>
        </footer>
    </div>
</body>
</html>