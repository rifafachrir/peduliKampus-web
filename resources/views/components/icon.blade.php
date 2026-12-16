@props(['name'])

@if ($name === 'google')
    <svg {{ $attributes->class('size-[18px] shrink-0') }} viewBox="0 0 48 48" aria-hidden="true">
        <path fill="#4285F4" d="M43.6 24.5c0-1.4-.1-2.7-.4-4H24v7.6h10.9c-.5 2.5-1.9 4.6-4 6v5h6.5c3.8-3.5 6.2-8.6 6.2-14.6Z"/>
        <path fill="#34A853" d="M24 44c5.4 0 10-1.8 13.4-4.9l-6.5-5c-1.8 1.2-4.2 1.9-6.9 1.9-5.3 0-9.8-3.6-11.4-8.4H6v5.2A20 20 0 0 0 24 44Z"/>
        <path fill="#FBBC05" d="M12.6 27.6a12 12 0 0 1 0-7.2v-5.2H6a20 20 0 0 0 0 17.6l6.6-5.2Z"/>
        <path fill="#EA4335" d="M24 12c3 0 5.6 1 7.7 3l5.8-5.8A19.2 19.2 0 0 0 24 4 20 20 0 0 0 6 15.2l6.6 5.2A12 12 0 0 1 24 12Z"/>
    </svg>
@else
    <svg {{ $attributes->class('size-4 shrink-0') }} viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
         stroke-linejoin="round" aria-hidden="true">
        @switch($name)
            @case('brand')
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="M6 9h12M7 15l3-3 3 3 2-2 3 3"/>
                @break
            @case('mail')
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="m4 7 8 6 8-6"/>
                @break
            @case('lock')
                <rect x="5" y="10" width="14" height="11" rx="2"/>
                <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                @break
            @case('user')
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2Z"/>
                @break
            @case('login')
                <path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5M3 12h12m-4-4 4 4-4 4"/>
                @break
            @case('shield')
                <path d="M12 22s7-3 7-10V5l-7-3-7 3v7c0 7 7 10 7 10Z"/>
                <path d="m9 12 2 2 4-4"/>
                @break
            @case('bell')
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/>
                @break
            @case('message')
                <path d="M4 4h16v12H9l-5 4zM8 8h8m-8 4h5"/>
                @break
        @endswitch
    </svg>
@endif
