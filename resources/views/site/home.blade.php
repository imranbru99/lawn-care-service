@extends('layouts.site')

@section('title', 'Crestline Turf Partners')
@section('meta_description', 'Charlotte metro lawn care — weekly mowing, fertilization, aeration, weed control, and seasonal turf programs for homes and commercial properties.')

@section('content')
<section class="hero">
    <div class="hero-media" aria-hidden="true"></div>
    <div class="wrap hero-copy">
        <div class="eyebrow">Charlotte & Carolinas turf care</div>
        <h1>Crestline Turf Partners</h1>
        <p>Precision mowing, fertility calendars, and aeration programs that keep warm-season lawns thick, green, and curb-ready from spring green-up through fall recovery.</p>
        <div class="cta-row">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a lawn plan</a>
            <a class="btn btn-ghost" href="{{ route('services.index') }}" style="color:#fff;border-color:rgba(255,255,255,.4);">Explore services</a>
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="section-head">
            <h2>Healthy turf. Clean edges. Reliable crews.</h2>
            <p>From Midwood bungalows to corporate campuses along South Boulevard, Crestline routes crews by grass type, slope, and season so every visit advances the lawn — not just the mow.</p>
        </div>
        <div>
            @foreach ($services as $service)
                <a class="service-link" href="{{ route('services.show', $service) }}">
                    <strong>{{ $service->title }}</strong>
                    <span>{{ $service->summary }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section style="padding-top:0;">
    <div class="wrap about-split">
        <img src="https://images.unsplash.com/photo-1592419044706-39796d40f98c?auto=format&fit=crop&w=1400&q=80" alt="Freshly mowed residential lawn with clean edges">
        <div>
            <div class="eyebrow" style="color:var(--ct-soil);">About Crestline</div>
            <h2 style="color:var(--ct-pine);">Built for Carolina growing seasons</h2>
            <p>Charlotte heat, humidity, and clay soils demand a plan — not a one-size mow. We match Bermuda, Zoysia, and fescue programs to soil tests, traffic patterns, and irrigation reality.</p>
            <p>Homeowners, HOAs, and facility managers hire Crestline for calendar-based fertility, sharp edging, and transparent visit logs inside our Filament ERP.</p>
            <a class="btn btn-primary" href="{{ route('knowledge.index') }}">Read the knowledge base</a>
        </div>
    </div>
</section>

<section>
    <div class="wrap">
        <div class="section-head">
            <h2>Operations dashboard preview</h2>
            <p>The same ERP your route lead uses — jobs, fertilizer inventory, invoices, and seasonal appointments in one pine-green Filament workspace.</p>
        </div>
        <div class="visual-board">
            <div class="dash-preview">
                <img src="https://images.unsplash.com/photo-1600240644455-3edc55b5a1f3?auto=format&fit=crop&w=1400&q=80" alt="Lush landscaped lawn and pathway">
            </div>
            <div style="display:grid;gap:.8rem;">
                <div class="metric"><b>{{ $stats['jobs'] }}</b> tracked jobs in demo ERP</div>
                <div class="metric"><b>{{ $stats['completed'] }}</b> completed turf visits</div>
                <div class="metric"><b>{{ number_format($stats['sqft']) }}</b> sq ft under contract data</div>
                <a class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.35);" href="/admin">Open admin demo</a>
            </div>
        </div>
    </div>
</section>

<section style="padding-top:0;">
    <div class="wrap">
        <div class="section-head">
            <h2>From the turf journal</h2>
            <p>Field notes on mowing heights, fertility timing, and Carolina lawn recovery.</p>
        </div>
        <div class="post-list">
            @foreach ($posts as $post)
                <article>
                    <a href="{{ route('blog.show', $post) }}">
                        <strong style="font-size:1.2rem;">{{ $post->title }}</strong>
                        <p style="margin:.35rem 0 0;color:#3d5a4a;">{{ $post->excerpt }}</p>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section>
    <div class="wrap grid-2">
        <div>
            <h2 style="color:var(--ct-pine);">Ready for a thicker lawn this season?</h2>
            <p>Tell us your address, grass type if known, and whether you need weekly mowing or a full fertility program. We’ll build a clear turf plan.</p>
        </div>
        <div class="cta-row" style="align-items:center;">
            <a class="btn btn-primary" href="{{ route('contact') }}">Contact Crestline</a>
            <a class="btn btn-ghost" href="https://wa.me/{{ config('services.whatsapp.number') }}" target="_blank" rel="noopener">WhatsApp</a>
        </div>
    </div>
</section>
@endsection
