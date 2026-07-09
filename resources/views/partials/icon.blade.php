@php
$name = $name ?? 'dot';
$class = $class ?? 'dd-icon';
$icons = [
'home'=>'<path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
'users'=>'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
'wallet'=>'<rect x="2" y="6" width="20" height="14" rx="2"/><path d="M16 10h4v6h-4a3 3 0 0 1 0-6Z"/><path d="M2 8l10-5 5 3"/>',
'chart'=>'<path d="M4 19V5"/><path d="M10 19V9"/><path d="M16 19V3"/><path d="M22 19H2"/>',
'box'=>'<path d="M21 8 12 3 3 8l9 5 9-5Z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>',
'castle'=>'<path d="M4 22V9h16v13"/><path d="M4 9V4h4v5"/><path d="M10 9V4h4v5"/><path d="M16 9V4h4v5"/><path d="M9 22v-6a3 3 0 0 1 6 0v6"/>',
'map'=>'<polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21 3 6"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/>',
'news'=>'<path d="M4 4h16v16H4z"/><path d="M8 8h8"/><path d="M8 12h8"/><path d="M8 16h5"/>',
'leaf'=>'<path d="M4 20c11 0 16-8 16-16-8 0-16 5-16 16Z"/><path d="M4 20c4-7 9-10 16-16"/>',
'file'=>'<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h8"/>',
'mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
'phone'=>'<path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.16 8.81 19.8 19.8 0 0 1 2.05 2.05 2 2 0 0 1 4.05 0h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.62 2.61a2 2 0 0 1-.45 2.11L8.1 8.1a16 16 0 0 0 7.8 7.8l1.66-1.12a2 2 0 0 1 2.11-.45c.84.29 1.71.5 2.61.62A2 2 0 0 1 22 16.92Z" transform="translate(0 1)"/>',
'search'=>'<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
'calendar'=>'<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
'male'=>'<circle cx="10" cy="14" r="5"/><path d="M14 10l7-7"/><path d="M16 3h5v5"/>',
'female'=>'<circle cx="12" cy="8" r="5"/><path d="M12 13v8"/><path d="M8 17h8"/>',
'building'=>'<path d="M4 21V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16"/><path d="M9 21v-6h6v6"/><path d="M8 7h.01M12 7h.01M16 7h.01M8 11h.01M12 11h.01M16 11h.01"/>',
'dot'=>'<circle cx="12" cy="12" r="4"/>',
];
@endphp
<svg class="{{ $class }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icons[$name] ?? $icons['dot'] !!}</svg>
