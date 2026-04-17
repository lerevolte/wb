<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'НА РЕПИТЕ')</title>
    @yield('meta')

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['MyriadPro','Helvetica','Inter','sans-serif'] } } }
        }
    </script>
    <link rel="stylesheet" href="/css/landing.css?v={{ time() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <!-- Yandex.Metrika -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for(var j=0;j<document.scripts.length;j++){if(document.scripts[j].src===r){return;}}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
        (window,document,"script","https://mc.yandex.ru/metrika/tag.js","ym");
        ym(105879987,"init",{clickmap:true,trackLinks:true,accurateTrackBounce:true,webvisor:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/105879987" style="position:absolute;left:-9999px;" alt=""/></div></noscript>

    <style>
        @font-face { font-family:'MyriadPro'; src:local('Myriad Pro'),local('MyriadPro-Regular'); font-weight:normal; }
        @font-face { font-family:'MyriadPro'; src:local('Myriad Pro Bold'),local('MyriadPro-Bold'); font-weight:bold; }
        body { font-family:'MyriadPro','Helvetica','Inter',sans-serif; }
    </style>

    @stack('styles')
</head>
<body class="bg-white font-sans text-gray-800 antialiased page-flex">

    <!-- Header -->
    <header class="header-gradient text-white sticky top-0 z-50" style="height:60px;">
        <div class="max-w-7xl mx-auto px-4 md:px-8 h-full flex justify-between items-center">
            <div class="flex items-center gap-4">
                <button id="menu-toggle" class="menu-toggler"><span></span><span></span><span></span></button>
                <a href="/home" class="flex items-center gap-2 font-bold text-xl tracking-wider text-white">
                    <img src="/img/logo1.svg">
                </a>
            </div>

            <!-- <nav class="header-main-menu">
                <a href="/articles">Статьи</a>
                @if(isset($menuPages))
                    @foreach($menuPages as $mp)
                        <a href="{{ route('public.pages.show', $mp->slug) }}">{{ $mp->title }}</a>
                    @endforeach
                @endif
            </nav> -->

            <div class="flex items-center gap-4">
                @if(isset($authUser) && $authUser)
                    <span class="text-sm text-gray-300 hidden md:inline">{{ $authUser->first_name ?? $authUser->username ?? '' }}</span>
                    <a href="{{ route('dashboard') }}" class="btn-blue">Личный кабинет</a>
                @else
                    <a href="{{ route('login') }}" class="login-btn hidden md:inline">Вход</a>
                    <a href="{{ route('register') }}" class="btn-blue">Регистрация</a>
                @endif
            </div>
        </div>
    </header>

    <!-- Sidebar (mobile menu) -->
    <div id="sidebar-overlay" class="sidebar-overlay"></div>
    <nav id="sidebar-menu" class="sidebar-menu">
        <button id="sidebar-close" class="sidebar-menu-close">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="sidebar-nav">
            <a href="/home">Главная</a>
            <a href="/articles">Статьи</a>
            @if(isset($menuPages))
                @foreach($menuPages as $mp)
                    <a href="{{ route('public.pages.show', $mp->slug) }}">{{ $mp->title }}</a>
                @endforeach
            @endif
            @if(isset($menuStaticPages))
                @foreach($menuStaticPages as $sp)
                    <a href="{{ route('public.static-pages.show', $sp->slug) }}">{{ $sp->title }}</a>
                @endforeach
            @endif
            @if(isset($authUser) && $authUser)
                <a href="{{ route('generate.create') }}">Создать трек</a>
                <a href="{{ route('charts.index') }}">Чарты</a>
                <a href="{{ route('dashboard') }}">Личный кабинет</a>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endif
        </div>
    </nav>

    <!-- Content -->
    <main class="page-main">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-gradient text-gray-300 px-6 md:px-16" style="padding-top:25px;padding-bottom:48px;">
        <div class="max-w-7xl mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
            <div class="flex flex-col items-center md:items-start">
                <div class="flex items-center gap-2 font-bold text-xl tracking-wider text-white mb-2">
                    <img src="/img/logo1.svg">
                </div>
            </div>
            <div>
                <h4 style="font-size:18px;font-weight:600;color:#fff;margin-bottom:16px;">Навигация</h4>
                <ul>
                    <li style="margin:10px 0;"><a href="/articles" style="font-size:16px;color:#dedede;text-decoration:none;">Статьи</a></li>
                    @if(isset($menuPages))
                        @foreach($menuPages as $mp)
                            <li style="margin:10px 0;"><a href="{{ route('public.pages.show', $mp->slug) }}" style="font-size:16px;color:#dedede;text-decoration:none;">{{ $mp->title }}</a></li>
                        @endforeach
                    @endif
                    <li style="margin:10px 0;"><a href="{{ route('login') }}" style="font-size:16px;color:#dedede;text-decoration:none;">Вход</a></li>
                    <li style="margin:10px 0;"><a href="{{ route('register') }}" style="font-size:16px;color:#dedede;text-decoration:none;">Регистрация</a></li>
                </ul>
            </div>
            <div>
                <h4 style="font-size:18px;font-weight:600;color:#fff;margin-bottom:16px;">Мессенджеры</h4>
                <ul>
                    <li style="margin:10px 0;"><a href="https://t.me/na_repitebot" target="_blank" style="font-size:16px;color:#dedede;text-decoration:none;">Telegram бот</a></li>
                    <li style="margin:10px 0;"><a href="https://max.ru/id501216944367_bot" target="_blank" style="font-size:16px;color:#dedede;text-decoration:none;">MAX бот</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <!-- Track Info Modal -->
    <div id="track-modal" class="modal-overlay">
        <div class="modal-box">
            <button class="modal-close" onclick="closeTrackModal()">&times;</button>
            <h3 id="modal-title" style="font-size:21px;font-weight:bold;margin-bottom:4px;"></h3>
            <p id="modal-author" style="font-size:16px;color:#8f8f8f;margin-bottom:16px;"></p>
            <div id="modal-body"></div>
        </div>
    </div>
    <!-- Sticky Player -->
    <div id="global-sticky-player">
        <div id="gsp-progress-bar" class="gsp-progress"><div id="gsp-progress-fill" class="gsp-progress-fill"></div></div>
        <div id="gsp-cover" class="gsp-cover">🎵</div>
        <div class="gsp-meta">
            <div id="gsp-title" class="gsp-title">—</div>
            <div id="gsp-author" class="gsp-author"></div>
        </div>
        <span id="gsp-current-time" class="gsp-time">0:00</span>
        <button id="gsp-play-btn" class="gsp-btn">
            <svg id="gsp-play-icon" width="18" height="18" viewBox="0 0 24 24" fill="white"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            <svg id="gsp-pause-icon" width="18" height="18" viewBox="0 0 24 24" fill="white" style="display:none;"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
            <svg id="gsp-loader-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" style="display:none;" class="spin"><path d="M12 2v4m0 12v4m10-10h-4M6 12H2m15.07-7.07l-2.83 2.83M9.76 14.24l-2.83 2.83m12.14 0l-2.83-2.83M9.76 9.76L6.93 6.93"/></svg>
        </button>
        <span id="gsp-duration" class="gsp-time">0:00</span>
        <button id="gsp-close-btn" class="gsp-btn" style="width:28px;height:28px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <!-- Auth Tooltip -->
    <div class="auth-tooltip" id="auth-tooltip">
        Войдите, чтобы голосовать &nbsp; <a href="{{ route('login') }}">Вход</a>
    </div>

    <script src="/js/player.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // Глобальные переменные
        window.isAuthed = {{ isset($authUser) && $authUser ? 'true' : 'false' }};
        window.csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Mobile sidebar menu
        (function() {
            var toggle = document.getElementById('menu-toggle');
            var menu = document.getElementById('sidebar-menu');
            var overlay = document.getElementById('sidebar-overlay');
            var close = document.getElementById('sidebar-close');
            if (!toggle || !menu || !overlay) return;
            toggle.addEventListener('click', function() {
                menu.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
            function closeMenu() {
                menu.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            if (close) close.addEventListener('click', closeMenu);
            overlay.addEventListener('click', closeMenu);
        })();

        // Auth tooltip helper
        var authTooltipTimer = null;
        window.showAuthTooltip = function() {
            var tip = document.getElementById('auth-tooltip');
            if (!tip) return;
            tip.classList.add('show');
            if (authTooltipTimer) clearTimeout(authTooltipTimer);
            authTooltipTimer = setTimeout(function(){ tip.classList.remove('show'); }, 3000);
        };

        // === Play count (универсально для всех страниц) ===
        var playedSongs = new Set();
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('[data-play-track]');
            if (btn && btn.dataset.songId) {
                var songId = parseInt(btn.dataset.songId);
                if (!playedSongs.has(songId)) {
                    playedSongs.add(songId);
                    fetch('/api/landing/play', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken },
                        body: JSON.stringify({ song_id: songId }),
                    }).then(function(r){ return r.json(); }).then(function(d) {
                        if (d.success) {
                            document.querySelectorAll('.plays-count-' + songId).forEach(function(el){ el.textContent = d.plays_count; });
                        }
                    }).catch(function(){});
                }
            }
        });

        // === Like (универсально) ===
        window.toggleLike = function(songId, btn) {
            if (btn.classList.contains('own-song')) return;
            if (!window.isAuthed) { window.showAuthTooltip(); return; }
            btn.disabled = true;
            fetch('/api/landing/toggle-like', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.csrfToken },
                credentials: 'same-origin',
                body: JSON.stringify({ song_id: songId }),
            }).then(function(r){ return r.json(); }).then(function(d) {
                if (d.success) {
                    btn.classList.toggle('liked', d.action === 'liked');
                    document.querySelectorAll('.likes-count-' + songId).forEach(function(el){ el.textContent = d.votes_count; });
                } else { alert(d.error || 'Ошибка'); }
            }).catch(function(e){ alert('Ошибка: ' + e.message); })
            .finally(function(){ btn.disabled = false; });
        };
        // === Track info modal (универсально через data-атрибуты) ===
        function escapeHtml(text) { var d = document.createElement('div'); d.textContent = text || ''; return d.innerHTML; }

        document.addEventListener('click', function(e) {
            var btn = e.target.closest('[data-track-info]');
            if (!btn) return;
            var d = btn.dataset;
            var modal = document.getElementById('track-modal');
            if (!modal) return;

            document.getElementById('modal-title').textContent = d.title || '';
            document.getElementById('modal-author').textContent = d.author || '';

            var h = '';
            h += '<div class="track-detail-row"><span class="track-detail-label">🎸 Жанр:</span><span class="track-detail-value">' + (d.genre || 'Не указан') + '</span></div>';
            h += '<div class="track-detail-row"><span class="track-detail-label">📌 Повод:</span><span class="track-detail-value">' + (d.occasion || 'Не указан') + '</span></div>';
            h += '<div class="track-detail-row"><span class="track-detail-label">📅 Создан:</span><span class="track-detail-value">' + (d.created || '—') + '</span></div>';
            h += '<div class="track-detail-row"><span class="track-detail-label">▶ Прослушиваний:</span><span class="track-detail-value">' + (d.plays || 0) + '</span></div>';
            h += '<div class="track-detail-row"><span class="track-detail-label">❤️ Голосов:</span><span class="track-detail-value">' + (d.votes || 0) + '</span></div>';
            if (d.lyrics) {
                h += '<div class="track-lyrics"><div class="track-lyrics-title">📝 Текст песни:</div><div class="track-lyrics-text">' + escapeHtml(d.lyrics) + '</div></div>';
            }
            document.getElementById('modal-body').innerHTML = h;
            modal.classList.add('active');
        });

        window.closeTrackModal = function() {
            var m = document.getElementById('track-modal');
            if (m) m.classList.remove('active');
        };
        document.addEventListener('click', function(e) {
            var modal = document.getElementById('track-modal');
            if (modal && e.target === modal) closeTrackModal();
        });
        window.toggleBlockItems = function(blockId, btn) {
            var block = document.getElementById(blockId);
            if (!block) return;
            var grid = block.querySelector('.article-block-songs-grid, .article-block-articles-grid');
            if (!grid) return;
            grid.classList.toggle('expanded');
            btn.style.display = 'none';
        };
        if (window.Fancybox) {
            (function() {
                var containers = document.querySelectorAll('.article-content, .static-page-content, .page-content, .article-block-gradient, .article-block-image');
                var galleryIdx = 0;

                containers.forEach(function(container) {
                    var gallery = 'gallery-' + (galleryIdx++);
                    var imgs = container.querySelectorAll('img:not([data-no-fancybox])');

                    imgs.forEach(function(img) {
                        // Если уже в ссылке — пропускаем (кроме случая когда ссылка на тот же src)
                        var parent = img.parentElement;
                        if (parent && parent.tagName === 'A') {
                            var href = parent.getAttribute('href') || '';
                            if (href && href !== img.src) return; // осмысленная ссылка — не трогаем
                            parent.setAttribute('data-fancybox', gallery);
                            if (img.alt) parent.setAttribute('data-caption', img.alt);
                            return;
                        }

                        // Оборачиваем
                        var link = document.createElement('a');
                        link.href = img.src;
                        link.setAttribute('data-fancybox', gallery);
                        if (img.alt) link.setAttribute('data-caption', img.alt);
                        img.parentNode.insertBefore(link, img);
                        link.appendChild(img);
                    });
                });
            })();
            Fancybox.bind('[data-fancybox]', {
                Toolbar: {
                    display: {
                        left: ['infobar'],
                        middle: [],
                        right: ['slideshow', 'zoomIn', 'zoomOut', 'close'],
                    },
                },
            });
        }
    </script>
    @stack('scripts')
</body>
</html>