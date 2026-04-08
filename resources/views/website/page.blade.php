<x-layouts.app>
    @section('title', $page->title ?? __('Static Page'))

    <!-- Page Header -->
    <section class="bg-[var(--color-bg-base)] pt-24 pb-8 relative border-b border-[var(--color-glass-border)] overflow-hidden">
        <div class="absolute -top-32 right-0 w-[500px] h-[500px] bg-[var(--color-accent-primary)]/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="container mx-auto px-4 lg:px-6 relative z-10 text-center max-w-4xl pt-8 pb-4">
            <h1 class="text-4xl md:text-5xl font-bold font-heading text-[var(--color-text-primary)] mb-4 leading-tight">
                {{ $page->title ?? __('Document') }}
            </h1>
        </div>
    </section>

    <!-- Main Content -->
    <main class="min-h-[60vh] bg-[var(--color-bg-base)] py-12 relative">
        <div class="container mx-auto px-4 lg:px-6 max-w-4xl">
            <div class="bg-[var(--color-bg-surface-1)] border border-[var(--color-glass-border)] rounded-2xl p-8 md:p-12 shadow-[var(--shadow-glass)]">
                <div class="prose prose-lg lg:prose-xl max-w-none text-[var(--color-text-secondary)] prose-headings:font-heading prose-headings:text-[var(--color-text-primary)] prose-strong:text-[var(--color-text-primary)] prose-a:text-[var(--color-accent-primary)] prose-li:marker:text-[var(--color-accent-primary)]">
                    {!! $page->content ?? '<p>'.__('No content provided.').'</p>' !!}
                </div>
            </div>
            
            <div class="mt-8 text-center text-sm text-[var(--color-text-tertiary)]">
                {{ __('Last updated:') }} {{ $page->updated_at ? $page->updated_at->format('F d, Y') : date('F d, Y') }}
            </div>
        </div>
    </main>
</x-layouts.app>
