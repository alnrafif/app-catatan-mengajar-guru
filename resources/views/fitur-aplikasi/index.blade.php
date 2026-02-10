@extends('layouts.app')

@section('title', 'Fitur Aplikasi')

@section('content')
    <style>
        .features-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .category-section {
            margin-bottom: 3rem;
        }

        .category-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .dark .category-header {
            border-color: #374151;
        }

        .category-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .dark .category-title {
            color: white;
        }

        .category-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.25rem;
        }

        .category-count {
            background: #f3f4f6;
            color: #6b7280;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-left: auto;
        }

        .dark .category-count {
            background: #374151;
            color: #9ca3af;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .feature-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .dark .feature-card {
            background: #1f2937;
            border-color: #374151;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: #6366f1;
        }

        .feature-card.featured {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .feature-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .feature-header {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .feature-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .feature-content {
            flex: 1;
        }

        .feature-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1f2937;
        }

        .dark .feature-title {
            color: white;
        }

        .feature-card.featured .feature-title {
            color: white;
        }

        .feature-description {
            font-size: 0.875rem;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 1rem;
        }

        .dark .feature-description {
            color: #9ca3af;
        }

        .feature-card.featured .feature-description {
            color: rgba(255, 255, 255, 0.9);
        }

        .feature-details {
            margin-bottom: 1rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: #374151;
        }

        .dark .feature-item {
            color: #d1d5db;
        }

        .feature-card.featured .feature-item {
            color: rgba(255, 255, 255, 0.9);
        }

        .feature-item-icon {
            color: #10b981;
            margin-right: 0.75rem;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .feature-card.featured .feature-item-icon {
            color: #fbbf24;
        }

        .feature-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }

        .dark .feature-meta {
            border-color: #374151;
        }

        .feature-card.featured .feature-meta {
            border-color: rgba(255, 255, 255, 0.2);
        }

        .meta-tag {
            background: #f3f4f6;
            color: #6b7280;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .dark .meta-tag {
            background: #374151;
            color: #9ca3af;
        }

        .feature-card.featured .meta-tag {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .stats-overview {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 3rem;
            color: white;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        .search-filter {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            min-width: 250px;
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
        }

        .dark .search-input {
            background: #1f2937;
            border-color: #374151;
            color: white;
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.875rem;
            background: white;
        }

        .dark .filter-select {
            background: #1f2937;
            border-color: #374151;
            color: white;
        }

        .color-blue { background: #3b82f6; color: white; }
        .color-green { background: #10b981; color: white; }
        .color-purple { background: #8b5cf6; color: white; }
        .color-indigo { background: #6366f1; color: white; }
        .color-orange { background: #f97316; color: white; }
        .color-teal { background: #14b8a6; color: white; }
        .color-pink { background: #ec4899; color: white; }
        .color-yellow { background: #eab308; color: white; }
        .color-red { background: #ef4444; color: white; }
        .color-emerald { background: #10b981; color: white; }
        .color-gray { background: #6b7280; color: white; }
        .color-slate { background: #475569; color: white; }
        .color-dark { background: #1f2937; color: white; }
        .color-violet { background: #8b5cf6; color: white; }
        .color-amber { background: #f59e0b; color: white; }
        .color-cyan { background: #06b6d4; color: white; }

        .category-manajemen { background: #3b82f6; }
        .category-akademik { background: #10b981; }
        .category-monitoring { background: #f97316; }
        .category-laporan { background: #ef4444; }
        .category-system { background: #6b7280; }
        .category-user { background: #8b5cf6; }
    </style>

    <div class="features-container px-4 sm:px-6 lg:px-8 py-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Fitur Aplikasi</h1>
            <p class="text-gray-600 dark:text-gray-400 text-lg">Sistem Informasi Sekolah Lengkap dengan 15+ Fitur Unggulan</p>
        </div>

        <div class="stats-overview">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">{{ $features->count() }}</div>
                    <div class="stat-label">Total Fitur</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $features->where('featured', true)->count() }}</div>
                    <div class="stat-label">Fitur Unggulan</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ $features->sum(function($f) { return count($f['details']); }) }}</div>
                    <div class="stat-label">Sub Fitur</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">{{ count($categories) }}</div>
                    <div class="stat-label">Kategori</div>
                </div>
            </div>
        </div>

        <div class="search-filter">
            <input type="text" id="searchInput" class="search-input" placeholder="Cari fitur..." onkeyup="filterFeatures()">
            <select id="categoryFilter" class="filter-select" onchange="filterFeatures()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $categoryName => $categoryFeatures)
                    <option value="{{ $categoryName }}">{{ $categoryName }} ({{ $categoryFeatures->count() }})</option>
                @endforeach
            </select>
            <select id="featuredFilter" class="filter-select" onchange="filterFeatures()">
                <option value="">Semua Fitur</option>
                <option value="featured">Fitur Unggulan</option>
                <option value="regular">Fitur Regular</option>
            </select>
        </div>

        <div id="featuresContainer">
            @foreach($categories as $categoryName => $categoryFeatures)
                <div class="category-section" data-category="{{ $categoryName }}">
                    <div class="category-header">
                        <div class="category-icon category-{{ Str::slug($categoryName) }}">
                            <i class="fas fa-{{ \App\Http\Controllers\FiturAplikasiController::getCategoryIcon($categoryName) }}"></i>
                        </div>
                        <h2 class="category-title">{{ $categoryName }}</h2>
                        <div class="category-count">{{ $categoryFeatures->count() }} fitur</div>
                    </div>

                    <div class="features-grid">
                        @foreach($categoryFeatures as $feature)
                            <div class="feature-card {{ $feature['featured'] ? 'featured' : '' }}" 
                                 data-title="{{ strtolower($feature['title']) }}" 
                                 data-category="{{ $feature['category'] }}"
                                 data-featured="{{ $feature['featured'] ? 'featured' : 'regular' }}">

                                @if($feature['featured'])
                                    <div class="feature-badge">FEATURED</div>
                                @endif

                                <div class="feature-header">
                                    <div class="feature-icon-wrapper color-{{ $feature['color'] }}">
                                        <i class="{{ $feature['icon'] }}"></i>
                                    </div>
                                    <div class="feature-content">
                                        <h3 class="feature-title">{{ $feature['title'] }}</h3>
                                        <p class="feature-description">{{ $feature['description'] }}</p>
                                    </div>
                                </div>

                                <div class="feature-details">
                                    @foreach($feature['details'] as $detail)
                                        <div class="feature-item">
                                            <span class="feature-item-icon">✓</span>
                                            <span>{{ $detail }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                @if(isset($feature['routes']) && !empty($feature['routes']))
                                    <div class="feature-meta">
                                        @foreach($feature['routes'] as $route)
                                            <span class="meta-tag">{{ $route }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function filterFeatures() {
            const searchValue = document.getElementById('searchInput').value.toLowerCase();
            const categoryValue = document.getElementById('categoryFilter').value;
            const featuredValue = document.getElementById('featuredFilter').value;

            const sections = document.querySelectorAll('.category-section');
            const cards = document.querySelectorAll('.feature-card');

            // Filter cards
            cards.forEach(card => {
                const title = card.dataset.title;
                const category = card.dataset.category;
                const featured = card.dataset.featured;

                let showCard = true;

                // Search filter
                if (searchValue && !title.includes(searchValue)) {
                    showCard = false;
                }

                // Category filter
                if (categoryValue && category !== categoryValue) {
                    showCard = false;
                }

                // Featured filter
                if (featuredValue && featured !== featuredValue) {
                    showCard = false;
                }

                card.style.display = showCard ? 'block' : 'none';
            });

            // Show/hide sections based on visible cards
            sections.forEach(section => {
                const visibleCards = section.querySelectorAll('.feature-card[style="display: block;"]');
                section.style.display = visibleCards.length > 0 ? 'block' : 'none';
            });
        }

        // Helper function to get category icon
        function getCategoryIcon(category) {
            const icons = {
                'Manajemen Data': 'database',
                'Akademik': 'graduation-cap',
                'Monitoring': 'eye',
                'Laporan & Analitik': 'chart-bar',
                'System & Security': 'shield-alt',
                'User Experience': 'user'
            };
            return icons[category] || 'star';
        }

        // Initialize category icons on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Update category icons dynamically
            const categoryIcons = document.querySelectorAll('.category-icon');
            categoryIcons.forEach(icon => {
                const categoryName = icon.closest('.category-section').dataset.category;
                const iconElement = icon.querySelector('i');
                if (iconElement) {
                    iconElement.className = `fas fa-${getCategoryIcon(categoryName)}`;
                }
            });
        });
    </script>
@endsection