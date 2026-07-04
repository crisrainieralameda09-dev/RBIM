@php
    $cityLogo = $cityLogo ?? null;
    $barangayLogo = $barangayLogo ?? null;
    $forExport = $forExport ?? false;
@endphp
<div class="certificate-page">
    <div class="watermark">
        @if($barangayLogo)
        <img src="{{ $barangayLogo }}" alt="">
        @endif
    </div>

    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if($cityLogo)
                <img src="{{ $cityLogo }}" alt="City of Bago" class="logo">
                @endif
            </td>
            <td class="header-text">
                <div>Republic of the Philippines</div>
                <div>Province of Negros Occidental</div>
                <div class="city">CITY OF BAGO</div>
                <div class="barangay">BARANGAY {{ $barangayName }}</div>
                <div class="office">OFFICE OF THE PUNONG BARANGAY</div>
            </td>
            <td class="logo-cell">
                @if($barangayLogo)
                <img src="{{ $barangayLogo }}" alt="Barangay Logo" class="logo">
                @endif
            </td>
        </tr>
    </table>

    <div class="title">{{ $title }}</div>

    @if($template === 'indigency-certification')
        @include('certificates.partials.indigency-body')
    @else
        @include('certificates.partials.clearance-body')
    @endif

    <div class="signature">
        <div class="sign-name">{{ $captain }}</div>
        <div class="sign-title">Punong Barangay</div>
    </div>
</div>
