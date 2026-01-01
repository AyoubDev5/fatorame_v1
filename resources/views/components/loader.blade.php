<div id="global-loader" style="background-color: rgba(255, 255, 255, 0.7);z-index: 9999;" class="fixed inset-0 z-50 flex items-center justify-center hidden  backdrop-blur-sm  transition-opacity duration-300">

    <div class="flex flex-col items-center">
        <div class="colorful-spinner mb-4"></div>
        @if(app()->getLocale() == 'en')
        <p tyle="animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;" class="text-indigo-600 font-semibold text-lg animate-pulse">
            Loading
            <span class="loading-dots w-4 text-left"></span>
        </p>
        @else
        <p class="text-indigo-600 font-semibold text-lg animate-pulse">
            جاري التحميل
            <span class="loading-dots w-4 text-right"></span>
        </p>
        @endif
    </div>

</div>
<style>
    .colorful-spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        /* Light Grey base */
        border-top: 5px solid rgb(79 70 229 / var(--tw-text-opacity, 1));
        /* Blue */
        border-right: 5px solid rgb(79 70 229 / var(--tw-text-opacity, 1));
        /* Red */
        border-bottom: 5px solid #f3f3f3;
        /* Yellow */
        border-left: 5px solid #f3f3f3;
        /* Green */
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    /* 2. Spinner Rotation Animation */
    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* 3. Moving Dots Animation (Loading...) */
    .loading-dots::after {
        content: '';
        animation: dots 1.5s steps(4, end) infinite;
    }

    @keyframes dots {

        0%,
        20% {
            content: '';
        }

        40% {
            content: '.';
        }

        60% {
            content: '..';
        }

        80%,
        100% {
            content: '...';
        }
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const loader = document.getElementById('global-loader');

        const showLoader = () => {
            loader.classList.remove('hidden');
        };

        // 1. Submit Forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => showLoader());
        });

        // 2. Click Links
        document.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = link.getAttribute('href');
                // Only show if it's a real link (not #, javascript, or blank target)
                if (href && href !== '#' && !href.startsWith('javascript') && link.target !== '_blank') {
                    showLoader();
                }
            });
        });

        // 3. Hide on "Back" button (Fixes stuck loader)
        window.addEventListener("pageshow", (event) => {
            if (event.persisted) {
                loader.classList.add('hidden');
            }
        });
    });
</script>