<header class="p-3 bg-dark text-white">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
            
            <!-- Логотип -->
            <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none me-4">
                <span class="fs-4">Лого</span>
            </a>

            <!-- Меню -->
            <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                
                <!-- Ссылки из Части 1 (JSON файлы) -->
                <li><a href="{{ route('form.show') }}" class="nav-link px-2 text-secondary">Форма (файл)</a></li>
                <li><a href="{{ route('data.show') }}" class="nav-link px-2 text-secondary">Данные (файл)</a></li>

                <!-- Разделитель или просто отступ -->
                
                <!-- Ссылки из Части 2 (База данных) -->
                <li>
                    <a href="{{ route('posts.index') }}" class="nav-link px-2 text-warning">
                        Все посты
                    </a>
                </li>
                <li>
                    <a href="{{ route('posts.create') }}" class="nav-link px-2 text-white">
                        + Создать пост
                    </a>
                </li>

            </ul>
        </div>
    </div>
</header>