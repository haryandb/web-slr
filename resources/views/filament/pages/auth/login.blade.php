<div class="flex items-center justify-center min-h-screen dark:bg-gray-900">
    <div class="w-full max-w-sm">

        <div class="p-8 space-y-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="flex justify-center">
                <img src="{{ asset(config('site.logo')) }}" alt="{{ config('site.name') }} Logo" class="h-16">
            </div>

            <p class="text-center text-gray-600 dark:text-gray-400">
                Masuk untuk memulai sesi Anda
            </p>

            @if ($errors->has('data.email'))
                <div class="p-4 text-sm text-red-800 bg-red-100 rounded-lg dark:bg-red-900/20 dark:text-red-400"
                     role="alert">
                    {{ $errors->first('data.email') }}
                </div>
            @endif

            <form wire:submit.prevent="authenticate" class="space-y-6">
                {{ $this->form }}

                <div class="flex items-center justify-center w-full">
                    {{
                    $this->getAuthenticateFormAction()
                        ->extraAttributes([
                            'class' => 'w-full',
                        ])
                    }}
                </div>
            </form>
        </div>
    </div>
</div>
