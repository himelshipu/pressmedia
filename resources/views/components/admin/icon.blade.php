@props(['name'])
<svg {{ $attributes->class('size-5 shrink-0') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('pen') <path d="M4 20h4L19 9l-4-4L4 16ZM13.500 6.500l4 4"/> @break
        @case('link') <path d="M10 14a4 4 0 0 0 6 .500l3-3a4 4 0 0 0-5.700-5.700l-1.500 1.500M14 10a4 4 0 0 0-6-.500l-3 3a4 4 0 0 0 5.700 5.700l1.500-1.500"/> @break
        @case('back') <path d="M19 12H5M11 6l-6 6 6 6"/> @break
        @case('sliders') <path d="M4 7h10M18 7h2M4 17h4M12 17h8M16 4v6M10 14v6"/> @break
        @case('home') <path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1Z"/> @break
        @case('news') <path d="M4 5h13v14H5a1 1 0 0 1-1-1Zm13 4h3v9a1.5 1.5 0 0 1-3 0M7 9h7M7 12.500h7M7 16h4"/> @break
        @case('image') <path d="M4 5h16v14H4zM4 16l4.500-4.500 4 4 2.500-2.500 5 5"/><circle cx="15.500" cy="9.500" r="1.200"/> @break
        @case('layout') <path d="M4 4h16v16H4zM4 10h16M10 10v10"/> @break
        @case('folder') <path d="M3 7a1 1 0 0 1 1-1h5l2 2h9a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Z"/> @break
        @case('calendar') <path d="M4 6h16v14H4zM4 10h16M8 3v5M16 3v5"/> @break
        @case('id') <path d="M3 5h18v14H3zM14 10h4M14 14h4M6 16c.500-2 4.500-2 5 0"/><circle cx="8.500" cy="10.500" r="1.800"/> @break
        @case('chart') <path d="M4 20h16M7 17v-5M12 17V6M17 17v-8"/> @break
        @case('megaphone') <path d="M3 10v4h3l8 4V6l-8 4Zm15-1a4 4 0 0 1 0 6M7 14l1 6h3l-1-5"/> @break
        @case('users') <circle cx="9" cy="8" r="3.500"/><path d="M3 20c0-3.500 2.500-5.500 6-5.500s6 2 6 5.500M16 5a3.500 3.500 0 0 1 0 6.500M17.500 14.800c2.200.700 3.500 2.500 3.500 5.200"/> @break
        @case('cog') <circle cx="12" cy="12" r="3"/><path d="M12 3v2.500M12 18.500V21M3 12h2.500M18.500 12H21M5.600 5.600l1.800 1.800M16.600 16.600l1.800 1.800M5.600 18.400l1.800-1.800M16.600 7.400l1.800-1.800"/> @break
        @case('grip') <path d="M9 6h.01M15 6h.01M9 12h.01M15 12h.01M9 18h.01M15 18h.01" stroke-width="2.5"/> @break
        @case('up') <path d="M12 19V5M6 11l6-6 6 6"/> @break
        @case('down') <path d="M12 5v14M6 13l6 6 6-6"/> @break
        @case('menu') <path d="M4 7h16M4 12h16M4 17h16"/> @break
        @case('close') <path d="M6 6l12 12M18 6 6 18"/> @break
        @case('logout') <path d="M14 4h5v16h-5M10 8l-4 4 4 4M6 12h10"/> @break
        @case('external') <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/> @break
        @case('shield') <path d="M12 3 5 6v5c0 4.500 3 8 7 10 4-2 7-5.500 7-10V6Z"/> @break
        @default <path d="M4 13l2.500-8h11L20 13v6H4Zm0 0h5l1 2h4l1-2h5"/>
    @endswitch
</svg>
