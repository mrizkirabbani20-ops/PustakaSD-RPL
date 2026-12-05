@props(['size' => 'sm'])

@if ($size === 'lg')
    <svg {{ $attributes->merge(['class' => 'w-10 h-10 text-light-primary']) }} viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <path d="M8 11C8 9.34315 9.34315 8 11 8H20C22.2091 8 24 9.79086 24 12V36C24 34.3431 22.6569 33 21 33H11C9.34315 33 8 31.6569 8 30V11Z" fill="currentColor"></path>
        <path d="M40 11C40 9.34315 38.6569 8 37 8H28C25.7909 8 24 9.79086 24 12V36C24 34.3431 25.3431 33 27 33H37C38.6569 33 40 31.6569 40 30V11Z" fill="currentColor" opacity="0.85"></path>
        <path d="M10 38C14 36 19 36 24 39C29 36 34 36 38 38" stroke="currentColor" stroke-width="3" stroke-linecap="round"></path>
    </svg>
@else
    <svg {{ $attributes->merge(['class' => 'w-5 h-5']) }} viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <path d="M8 11C8 9.34315 9.34315 8 11 8H20C22.2091 8 24 9.79086 24 12V36C24 34.3431 22.6569 33 21 33H11C9.34315 33 8 31.6569 8 30V11Z" fill="currentColor"></path>
        <path d="M40 11C40 9.34315 38.6569 8 37 8H28C25.7909 8 24 9.79086 24 12V36C24 34.3431 25.3431 33 27 33H37C38.6569 33 40 31.6569 40 30V11Z" fill="currentColor" opacity="0.85"></path>
    </svg>
@endif
