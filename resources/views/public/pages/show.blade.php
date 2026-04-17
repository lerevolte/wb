@extends('layouts.public')

@section('title', $page->final_seo_title)

@section('meta')
    <meta name="description" content="{{ $page->final_seo_description }}">
    @if($page->seo_keywords)
        <meta name="keywords" content="{{ $page->seo_keywords }}">
    @endif
    @if($page->canonical_url)
        <link rel="canonical" href="{{ $page->canonical_url }}">
    @else
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    @if($page->noindex)
        <meta name="robots" content="noindex,nofollow">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $page->final_seo_title }}">
    <meta property="og:description" content="{{ $page->final_seo_description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($page->og_image)
        <meta property="og:image" content="{{ url($page->og_image) }}">
    @endif
@endsection

@section('content')
<div class="page-wrap max-w-7xl mx-auto px-4 md:px-8 py-8">
    <div class="page-layout">
        <!-- Sidebar (siblings) -->
        <aside>
            @if($siblings->count() > 0)
                <div class="article-side page-sidebar" id="page-sidebar">
                    <span class="article-side-title">{{ $rootPage->title }}</span>
                    <ul class="article-side-list">
                        @if($page->id === $rootPage->id)
                            <li><a href="{{ route('public.pages.show', $rootPage->slug) }}" class="active">Обзор</a></li>
                        @else
                            <li><a href="{{ route('public.pages.show', $rootPage->slug) }}">Обзор</a></li>
                        @endif

                        @php
                            $visibleSiblings = $siblings->take(6);
                            $hiddenSiblings = $siblings->slice(6);
                        @endphp

                        @foreach($visibleSiblings as $sib)
                            <li>
                                <a href="{{ route('public.pages.show.child', [$rootPage->slug, $sib->slug]) }}"
                                   class="{{ $page->id === $sib->id ? 'active' : '' }}">
                                    {{ $sib->title }}
                                </a>
                            </li>
                        @endforeach

                        @if($hiddenSiblings->count() > 0)
                            <li class="others-item">
                                <a href="javascript:;" onclick="toggleOthers(event)" id="others-trigger">
                                    Другие ({{ $hiddenSiblings->count() }}) <span class="others-arrow">▸</span>
                                </a>
                                <div class="others-popup" id="others-popup">
                                    <ul class="article-side-list">
                                        @foreach($hiddenSiblings as $sib)
                                            <li>
                                                <a href="{{ route('public.pages.show.child', [$rootPage->slug, $sib->slug]) }}"
                                                   class="{{ $page->id === $sib->id ? 'active' : '' }}">
                                                    {{ $sib->title }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </aside>

        <!-- Main content -->
        <div class="page-content">
            <!-- Хлебные крошки -->
            <nav class="breadcrumbs">
                <a href="/home">Главная</a>
                @if($page->parent_id)
                    <span class="breadcrumbs-sep">•</span>
                    <a href="{{ route('public.pages.show', $rootPage->slug) }}">{{ $rootPage->title }}</a>
                    <span class="breadcrumbs-sep">•</span>
                    <span class="breadcrumbs-current">{{ $page->title }}</span>
                @else
                    <span class="breadcrumbs-sep">•</span>
                    <span class="breadcrumbs-current">{{ $page->title }}</span>
                @endif
            </nav>

            <h1 class="page-title">{{ $page->title }}</h1>

            <div class="article-content">
                @include('public.partials.blocks', ['blocks' => $page->blocks])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var trigger = document.getElementById('others-trigger');
        var popup = document.getElementById('others-popup');

        if (trigger && popup) {
            function positionPopup() {
                if (window.innerWidth <= 960) return;
                var rect = trigger.getBoundingClientRect();
                popup.style.top = rect.top + 'px';
                popup.style.left = (rect.right + 8) + 'px';
            }

            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                positionPopup();
                popup.classList.toggle('open');
                trigger.classList.toggle('open');
            });

            window.addEventListener('scroll', function() {
                if (popup.classList.contains('open')) positionPopup();
            }, { passive: true });

            window.addEventListener('resize', function() {
                if (popup.classList.contains('open')) positionPopup();
            });

            document.addEventListener('click', function(e) {
                if (popup.classList.contains('open')) {
                    if (!popup.contains(e.target) && !trigger.contains(e.target)) {
                        popup.classList.remove('open');
                        trigger.classList.remove('open');
                    }
                }
            });
        }
    });
</script>
@endpush