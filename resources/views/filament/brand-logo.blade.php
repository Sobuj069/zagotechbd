@php
    $customLogoUrl = \App\Models\SiteSetting::mediaUrl('site_logo');
    $siteBrand = \App\Models\SiteSetting::getValue('site_name') ?: 'Zagotechbd';
@endphp

<div class="zago-admin-brand">
    @if($customLogoUrl)
        <img src="{{ $customLogoUrl }}" alt="{{ $siteBrand }}" class="zago-brand-img-custom">
    @else
        <img src="{{ asset('images/brand/zagotechbd-logo-dark.svg') }}" alt="{{ $siteBrand }}" class="zago-brand-img-dark">
        <img src="{{ asset('images/brand/zagotechbd-logo-light.svg') }}" alt="{{ $siteBrand }}" class="zago-brand-img-light">
    @endif
</div>
