{{-- Boutons de navigation B2B : B2B RACC / B2B SAV --}}
@php $active = $active ?? null; @endphp

<a href="{{ route('b2b.racc') }}" class="btn-nav {{ $active === 'racc' ? 'primary' : '' }}">
    <i class="fa-solid fa-network-wired"></i> B2B RACC
</a>

@if(Route::has('b2b.sav'))
    <a href="{{ route('b2b.sav') }}" class="btn-nav {{ $active === 'sav' ? 'primary' : '' }}">
        <i class="fa-solid fa-screwdriver-wrench"></i> B2B SAV
    </a>
@else
    <span class="btn-nav" style="opacity:.55;cursor:not-allowed;" title="Bientôt disponible">
        <i class="fa-solid fa-screwdriver-wrench"></i> B2B SAV
    </span>
@endif