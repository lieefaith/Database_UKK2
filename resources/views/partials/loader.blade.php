<div id="global-loader" style="position: fixed; inset: 0; z-index: 9999; background-color: white; display: flex; flex-direction: column; align-items: center; justify-content: center;" class="fixed inset-0 z-[100] bg-white flex flex-col items-center justify-center transition-opacity duration-500">
    <div class="relative flex items-center justify-center">
        <!-- Pulping outer circle -->
        <div class="absolute w-24 h-24 bg-blue-100 rounded-full animate-ping opacity-75"></div>
        
        <!-- Spinning ring -->
        <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
        
        <!-- Icon in center -->
        <div class="absolute">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
        </div>
    </div>
    
    <div class="mt-4 text-center">
        <h3 class="text-blue-900 font-bold text-lg animate-pulse">Apotek<span class="text-blue-600">Sehat</span></h3>
        <p class="text-gray-400 text-xs mt-1">Memuat...</p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loader = document.getElementById('global-loader');
        if (loader) {
            // Slight delay to prevent flickering on fast loads, ensures smooth transition
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500); // Wait for transition to finish
            }, 600); // Minimum display time
        }
    });

    // Optional: Show loader on navigating away (for link clicks)
    // Only applies to internal links to avoid flashing on external/download
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href.startsWith('/') || href.startsWith(window.location.origin)) {
                if ( !e.ctrlKey && !e.shiftKey && !e.metaKey && this.target !== '_blank' && href !== '#' && !href.includes('#')) {
                    const loader = document.getElementById('global-loader');
                    if(loader) {
                        loader.style.display = 'flex';
                        // Force reflow
                        void loader.offsetWidth;
                        loader.style.opacity = '1';
                    }
                }
            }
        });
    });
    
    // Also handle form submissions
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
             const loader = document.getElementById('global-loader');
             if(loader) {
                loader.style.display = 'flex';
                void loader.offsetWidth;
                loader.style.opacity = '1';
            }
        });
    });
</script>
