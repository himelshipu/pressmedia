{{-- 18px stroke icons, drawn as in docs/design/admin. --}}
@props(['name'])
<svg {{ $attributes->class('size-[18px] shrink-0') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('dashboard') <rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/> @break
        @case('news') <path d="M4 4h12v16H6a2 2 0 0 1-2-2z"/><path d="M16 8h4v10a2 2 0 0 1-2 2"/><path d="M8 8h4M8 12h4M8 16h4"/> @break
        @case('live') <circle cx="12" cy="12" r="3"/><path d="M5.6 5.6a9 9 0 0 0 0 12.8M18.4 5.6a9 9 0 0 1 0 12.8"/> @break
        @case('image') <rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-9 9"/> @break
        @case('gallery') <rect x="7" y="3" width="14" height="14" rx="2"/><path d="M3 7v12a2 2 0 0 0 2 2h12M11 8l5 2.5-5 2.5z"/> @break
        @case('home') <path d="M3 11 12 4l9 7v9H3z"/><path d="M9 20v-6h6v6"/> @break
        @case('house') <path d="M3 11 12 4l9 7v9H3z"/> @break
        @case('folder') <path d="M3 7h7l2 2h9v10H3z"/> @break
        @case('id') <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/> @break
        @case('chart') <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/> @break
        @case('megaphone') <rect x="3" y="6" width="18" height="12" rx="2"/><path d="M7 10h4v4H7zM14 10h3M14 14h3"/> @break
        @case('users') <circle cx="9" cy="8" r="3.5"/><path d="M2 20a7 7 0 0 1 14 0M16 4.5a3.5 3.5 0 0 1 0 7M22 20a7 7 0 0 0-4-6.3"/> @break
        @case('cog') <circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7 7 0 0 0-2-1.2L14 3h-4l-.5 2.6a7 7 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6A7 7 0 0 0 5 12c0 .4 0 .8.1 1.2l-2 1.6 2 3.4 2.4-1a7 7 0 0 0 2 1.2L10 21h4l.5-2.6a7 7 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2z"/> @break
        @case('page') <path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/> @break
        @case('sidebar') <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/> @break
        @case('search') <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('post') <circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/> @break
        @case('chevron') <path d="m6 9 6 6 6-6"/> @break
        @case('back') <path d="m15 18-6-6 6-6"/> @break
        @case('next') <path d="m9 18 6-6-6-6"/> @break
        @case('more') <path d="M5 12h.01M12 12h.01M19 12h.01" stroke-width="3"/> @break
        @case('list') <path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/> @break
        @case('ordered') <path d="M10 6h11M10 12h11M10 18h11M4 5l1.5-1v5M4 14.5a1.5 1.5 0 0 1 3 0c0 1-3 2.5-3 4.5h3"/> @break
        @case('link') <path d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/> @break
        @case('video') <rect x="2" y="5" width="20" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/> @break
        @case('related') <path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h5"/> @break
        @case('undo') <path d="M9 14 4 9l5-5"/><path d="M4 9h11a5 5 0 0 1 0 10h-3"/> @break
        @case('redo') <path d="m15 14 5-5-5-5"/><path d="M20 9H9a5 5 0 0 0 0 10h3"/> @break
        @case('grip') <path d="M9 6h.01M15 6h.01M9 12h.01M15 12h.01M9 18h.01M15 18h.01" stroke-width="2.5"/> @break
        @case('up') <path d="M12 19V5M6 11l6-6 6 6"/> @break
        @case('down') <path d="M12 5v14M6 13l6 6 6-6"/> @break
        @case('menu') <path d="M4 7h16M4 12h16M4 17h16"/> @break
        @case('close') <path d="M6 6l12 12M18 6 6 18"/> @break
        @case('logout') <path d="M14 4h5v16h-5M10 8l-4 4 4 4M6 12h10"/> @break
        @case('external') <path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/> @break
        @case('shield') <path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6Z"/> @break
        @case('trash') <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/> @break
        @case('camera') <path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/> @break
        @default <path d="M4 13l2.5-8h11L20 13v6H4Zm0 0h5l1 2h4l1-2h5"/>
    @endswitch
</svg>
