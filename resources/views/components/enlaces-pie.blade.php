{{-- Enlaces legales de los pies de página: declaración de accesibilidad y aviso de privacidad. --}}
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center justify-center gap-x-4 gap-y-1']) }}>
    @foreach (['accessibility' => __('portal.accessibility.link'), 'privacy' => __('portal.privacy.link')] as $ruta => $texto)
        <a href="{{ route($ruta) }}" class="inline-flex min-h-6 items-center rounded-sm px-1 font-semibold underline underline-offset-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-current"
           @if (request()->routeIs($ruta)) aria-current="page" @endif>{{ $texto }}</a>
    @endforeach
</div>
