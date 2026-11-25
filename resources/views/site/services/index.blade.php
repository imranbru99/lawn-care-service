@extends('layouts.site')
@section('title', 'Lawn Care Services')
@section('content')
<div class="page-hero"><div class="wrap"><h1>Services</h1><p>Residential and commercial turf programs for Charlotte and the Carolinas.</p></div></div>
<section><div class="wrap">
    @foreach ($services as $service)
        <a class="service-link" href="{{ route('services.show', $service) }}">
            <strong>{{ $service->title }}</strong>
            <span>{{ $service->summary }}</span>
            @if($service->starting_price)
                <div style="margin-top:.4rem;color:var(--ct-soil);font-weight:700;">From ${{ number_format($service->starting_price, 0) }}</div>
            @endif
        </a>
    @endforeach
</div></section>
@endsection
