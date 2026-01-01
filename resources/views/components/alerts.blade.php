@if (session()->has('success') || session()->has('error') || $errors->any())
    <div class="fixed top-5 left-0 right-0 z-[100] flex justify-center pointer-events-none px-4" 
         dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        
        <div class="w-full max-w-md pointer-events-auto animate-alert-down">
            
            {{-- Success Alert --}}
            @if (session('success'))
                <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;" 
                     class="flex items-center p-4 mb-4 rounded-2xl shadow-lg" role="alert">
                    <div class="flex-1 text-sm font-bold">{{ session('success') }}</div>
                    <button type="button" onclick="this.parentElement.remove()" class="p-1 hover:opacity-70 transition-opacity">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Error Alert (Now shows specific errors) --}}
            @if (session('error') || $errors->any())
                <div style="background-color: #fef2f2; border: 1px solid #fecaca; color: #991b1b;" 
                     class="flex flex-col p-4 mb-4 rounded-2xl shadow-lg" role="alert">
                    
                    <div class="flex items-center w-full">
                        <div class="flex-1 text-sm font-bold">
                            @if(session('error'))
                                {{ session('error') }}
                            @else
                                {{ __('auth.validation_error') }}
                            @endif
                        </div>
                        <button type="button" onclick="this.parentElement.parentElement.remove()" class="p-1 hover:opacity-70 transition-opacity">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    {{-- List of specific validation errors --}}
                    @if($errors->any())
                        <ul class="mt-2 list-disc list-inside text-xs opacity-90">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </div>
    </div>
    
    <style>
        @keyframes alert-down {
            0% { opacity: 0; transform: translateY(-20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-alert-down { animation: alert-down 0.4s ease-out forwards; }
    </style>

    <script>
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = "opacity 0.6s ease, transform 0.6s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-10px)";
                setTimeout(() => alert.remove(), 600);
            });
        }, 8000); // Increased to 8 seconds so user can read multiple errors
    </script>
@endif