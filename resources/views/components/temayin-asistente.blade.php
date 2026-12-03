{{-- Widget de Temayin IA: panel flotante con campo de texto. Solo se muestra si el puente con Temayin IA está configurado
     y hay sesión. La lógica está en resources/js/temayin.js (sin Alpine ni HTML dinámico). --}}
@php
    $temayinActivo = auth()->check() && app(\App\Services\Ecosystem\TemayinClient::class)->active();
@endphp

@if ($temayinActivo)
    <div data-temayin data-url="{{ route('temayin.chat') }}" data-configurar="{{ config('ecosistema.temayin.url') }}/mi-ia" class="fixed bottom-4 right-4 z-50">
        <section data-temayin-panel id="temayin-panel" role="dialog" aria-label="{{ __('Temayin IA') }}" tabindex="-1"
                 class="mb-3 hidden max-h-[70vh] w-[calc(100vw-2rem)] max-w-sm flex-col overflow-hidden rounded-xl border border-brand-green/10 bg-white shadow-xl focus:outline-none">
            <header class="flex items-center gap-3 bg-brand-green px-4 py-3 text-white">
                <img src="{{ asset('temayin-soporte.jpg') }}" alt="" width="40" height="40" class="h-10 w-10 shrink-0 rounded-full bg-white object-cover">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold">{{ __('Temayin IA') }}</p>
                    <p class="text-xs text-white/80">{{ __('Asistente virtual') }}</p>
                </div>
                <button type="button" data-temayin-cerrar aria-label="{{ __('Cerrar asistente') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-md hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </header>

            <div data-temayin-lista class="space-y-3 overflow-y-auto p-4 text-sm" role="log" aria-live="polite" aria-label="{{ __('Conversación con Temayin') }}">
                <p class="rounded-lg bg-brand-mist px-3 py-2 text-gray-800">{{ __('¡Hola! Soy Temayin. Pregúntame cómo usar los sistemas de la Zona Oriente.') }}</p>
            </div>
            <p data-temayin-espera class="mx-4 mb-2 hidden rounded-lg bg-brand-mist px-3 py-2 text-sm text-gray-700" role="status">{{ __('Temayin está escribiendo…') }}</p>

            <form data-temayin-form class="border-t border-brand-green/10 p-3">
                <label for="temayin-pregunta" class="sr-only">{{ __('Escribe tu pregunta a Temayin') }}</label>
                <div class="flex items-end gap-2">
                    <textarea id="temayin-pregunta" rows="2" maxlength="1500" required placeholder="{{ __('Escribe tu pregunta…') }}"
                              class="min-h-[44px] w-full flex-1 rounded-lg border-gray-500 text-sm shadow-sm focus:border-brand-teal focus:ring-2 focus:ring-brand-teal"></textarea>
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-brand-green px-4 text-sm font-semibold text-white hover:bg-brand-green-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2 disabled:opacity-50">{{ __('Enviar') }}</button>
                </div>
                <p class="mt-1 text-xs text-gray-600">{{ __('Usa tu propia clave de IA. No escribas datos personales ni contraseñas.') }}</p>
            </form>
        </section>

        <div class="flex justify-end">
            <button type="button" data-temayin-abrir aria-expanded="false" aria-controls="temayin-panel" aria-label="{{ __('Abrir asistente Temayin IA') }}"
                    class="h-14 w-14 overflow-hidden rounded-full border-2 border-white bg-white shadow-lg transition hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2 motion-reduce:transition-none">
                <img src="{{ asset('temayin-soporte.jpg') }}" alt="{{ __('Temayin, asistente virtual') }}" width="56" height="56" class="h-full w-full object-cover">
            </button>
        </div>
    </div>
@endif
