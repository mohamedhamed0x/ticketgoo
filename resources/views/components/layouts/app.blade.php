<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @php
        $seoSectionOverrides = [
            'title' => trim($__env->yieldContent('title')) ?: null,
            'description' => trim($__env->yieldContent('meta_description')) ?: null,
            'keywords' => trim($__env->yieldContent('meta_keywords')) ?: null,
            'image' => trim($__env->yieldContent('meta_image')) ?: null,
            'robots' => trim($__env->yieldContent('meta_robots')) ?: null,
            'type' => trim($__env->yieldContent('meta_type')) ?: null,
            'canonical' => trim($__env->yieldContent('meta_canonical')) ?: null,
        ];

        $seo = app(\App\Services\SeoService::class)->resolve(request(), $seoSectionOverrides);
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f97316">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-website.components.seo-meta
        :title="$seo['title']"
        :description="$seo['description']"
        :keywords="$seo['keywords']"
        :image="$seo['image']"
        :type="$seo['type']"
        :canonical="$seo['canonical']"
        :robots="$seo['robots']"
        :site-name="$seo['siteName']"
        :locale="$seo['locale']"
        :schema="$seo['schema']"
        :published-time="$seo['publishedTime']"
        :modified-time="$seo['modifiedTime']"
    />
    @stack('seo')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            /* -- Legacy Tokens (Retained for backward compat) -- */
            --bg-base: #FFFFFF;
            --surface-1: #FFFFFF;
            --surface-2: #F3F7FF;
            --surface-3: #E8EEFC;
            --accent-primary: #F97316;
            --status-safe: #F97316;
            --status-warn: #FB923C;
            --status-danger: #EF4444;
            --shadow-glow: 0 0 22px rgba(249, 115, 22, 0.32);
            
            /* -- New Design System Tokens (The Kinetic Editorial) -- */
            --color-bg-primary: #FFFFFF;
            --color-bg-surface-0: #F3F7FF;
            --color-bg-surface-1: #FFFFFF;
            --color-bg-surface-2: #F5F8FF;
            --color-bg-surface-3: #E8EEFC;
            --color-bg-base: #FFFFFF;

            --color-text-primary: #191C1E;
            --color-text-secondary: #44474D;
            --color-text-tertiary: #6A6F77;
            --color-text-inverse: #0A0A0B;        /* On accent backgrounds */

            --color-accent-primary: #F97316;
            --color-accent-secondary: #1D4ED8;
            --color-accent-hover: #EA580C;
            --color-accent-success: #F97316;
            --color-accent-error: #EF4444;
            --color-accent-warning: #FB923C;

            /* Compatibility aliases for older components */
            --color-primary: var(--color-accent-primary);
            --color-success: var(--color-accent-success);
            --color-warning: var(--color-accent-warning);

            --color-glass-bg: rgba(255,255,255,0.82);
            --color-glass-border: rgba(25,28,30,0.12);
            --color-glass-bg-hover: rgba(255,255,255,0.96);

            /* -- Typography -- */
            --font-display: 'Plus Jakarta Sans', sans-serif;
            --font-body: 'Inter', sans-serif;
            --font-mono: 'Inter', monospace;

            /* -- Spacing (8px grid) -- */
            --space-1: 0.25rem;   --space-2: 0.5rem;   --space-3: 0.75rem;
            --space-4: 1rem;      --space-5: 1.25rem;  --space-6: 1.5rem;
            --space-8: 2rem;      --space-10: 2.5rem;  --space-12: 3rem;
            --space-16: 4rem;     --space-20: 5rem;    --space-24: 6rem;

            /* -- Border Radius -- */
            --radius-sm: 6px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --radius-full: 9999px;

            /* -- Shadows -- */
            --shadow-sm: 0 1px 3px rgba(25,28,30,0.12);
            --shadow-md: 0 6px 18px rgba(25,28,30,0.1);
            --shadow-lg: 0 14px 32px rgba(25,28,30,0.12);

            /* -- Transitions -- */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-base: 250ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 400ms cubic-bezier(0.4, 0, 0.2, 1);

            /* -- Z-index scale -- */
            --z-dropdown: 100;
            --z-sticky: 200;
            --z-modal-backdrop: 300;
            --z-modal: 400;
            --z-toast: 500;
            --z-tooltip: 600;
        }

        body {
            background-color: var(--color-bg-primary);
            color: var(--color-text-primary);
            font-family: var(--font-body);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: var(--font-display);
            letter-spacing: -0.03em;
        }

        .font-tabular {
            font-family: var(--font-mono);
        }

        /* Hide Scrollbar for Horizontal Sliders */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* -- Glassmorphism -- */
        .glass-panel {
            background: var(--color-glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--color-glass-border);
            border-radius: var(--radius-lg);
        }

        .glass-panel--elevated {
            background: rgba(255,255,255,0.92);
            border: 1px solid rgba(25,28,30,0.12);
            box-shadow: var(--shadow-md);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
            line-height: 1;
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col selection:bg-[#F97316] selection:text-black">
    <x-nav.site-header />
    <x-nav.search-overlay />

    <main class="flex-grow">
        {{ $slot }}
    </main>

    <x-nav.site-footer />
    <div id="toast-container" class="pointer-events-none fixed right-4 top-4 z-[9999] flex flex-col gap-3"></div>

    @php
        $hasViewErrors = isset($errors) && $errors->any();
        $firstViewError = $hasViewErrors ? $errors->first() : null;
    @endphp

    @if(session('success') || session('error') || session('warning') || session('info') || $hasViewErrors)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof window.showToast !== 'function') {
                    return;
                }

                @if(session('success'))
                    window.showToast(@json(session('success')), 'success');
                @endif

                @if(session('error'))
                    window.showToast(@json(session('error')), 'error');
                @endif

                @if(session('warning'))
                    window.showToast(@json(session('warning')), 'warning');
                @endif

                @if(session('info'))
                    window.showToast(@json(session('info')), 'info');
                @endif

                @if($hasViewErrors)
                    window.showToast(@json($firstViewError), 'error');
                @endif
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>
