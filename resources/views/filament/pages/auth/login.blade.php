<div class="flex items-center justify-center min-h-screen bg-gray-100 dark:bg-gray-900">
    <div class="w-full max-w-sm">


        <div class="p-8 space-y-6 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <p class="text-center text-gray-600 dark:text-gray-400">
                Masuk untuk memulai sesi Anda
            </p>

            {{-- Menampilkan pesan error saat login gagal --}}
            @if ($errors->has('data.email'))
                <div class="p-4 text-sm text-red-800 bg-red-100 rounded-lg dark:bg-red-900/20 dark:text-red-400" role="alert">
                    {{ $errors->first('data.email') }}
                </div>
            @endif

            <form wire:submit.prevent="authenticate" class="space-y-6">
                {{ $this->form }}

                <div>
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="authenticate"
                            class="flex items-center justify-center w-full px-4 py-3 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 disabled:opacity-70">

                        <span wire:loading.remove wire:target="authenticate">
                            {{ __('filament-panels::pages/auth/login.form.actions.authenticate.label') }}
                        </span>

                        <span wire:loading wire:target="authenticate" class="flex items-center">
                            <svg class="w-5 h-5 mr-3 -ml-1 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Mohon tunggu...</span>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
