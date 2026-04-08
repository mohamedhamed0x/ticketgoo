<div id="toast-container" class="fixed bottom-4 right-4 z-[9999] flex flex-col gap-3 pointer-events-none">
    <!-- Toasts injected via JS -->
</div>

@if(session('success') || session('error') || session('warning') || session('info') || $errors->any())
<script>
    document.addEventListener('DOMContentLoaded', () => {
        @if(session('success'))
            window.showToast("{{ session('success') }}", 'success');
        @endif
        @if(session('error'))
            window.showToast("{{ session('error') }}", 'error');
        @endif
        @if(session('warning'))
            window.showToast("{{ session('warning') }}", 'warning');
        @endif
        @if(session('info'))
            window.showToast("{{ session('info') }}", 'info');
        @endif
        @if($errors->any())
            @foreach($errors->all() as $error)
                window.showToast("{{ $error }}", 'error');
            @endforeach
        @endif
    });
</script>
@endif