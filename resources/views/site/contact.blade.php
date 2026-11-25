@extends('layouts.site')
@section('title', 'Contact')
@section('content')
<div class="page-hero"><div class="wrap"><h1>Contact Crestline</h1><p>Lawn plans and seasonal quotes across Charlotte and the Carolinas.</p></div></div>
<section><div class="wrap grid-2">
    <div class="form-card">
        <form method="post" action="{{ route('contact.store') }}">
            @csrf
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name')<div style="color:#b91c1c;margin-top:-.6rem;margin-bottom:.8rem;">{{ $message }}</div>@enderror

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<div style="color:#b91c1c;margin-top:-.6rem;margin-bottom:.8rem;">{{ $message }}</div>@enderror

            <label for="phone">Phone</label>
            <input id="phone" name="phone" value="{{ old('phone') }}">

            <label for="subject">Subject</label>
            <input id="subject" name="subject" value="{{ old('subject') }}" placeholder="e.g. Weekly mowing + fertility — Dilworth">

            <label for="message">Yard details</label>
            <textarea id="message" name="message" rows="5" required placeholder="Address, lot size, grass type if known, mowing-only or full program...">{{ old('message') }}</textarea>
            @error('message')<div style="color:#b91c1c;margin-top:-.6rem;margin-bottom:.8rem;">{{ $message }}</div>@enderror

            <button class="btn btn-primary" type="submit">Send message</button>
        </form>
    </div>
    <div>
        <h2 style="color:var(--ct-pine);">Yard HQ</h2>
        <p>1840 South Boulevard<br>Charlotte, NC 28203</p>
        <p><a href="tel:+17045550184">(704) 555-0184</a><br>
        <a href="mailto:hello@crestlineturf.example">hello@crestlineturf.example</a></p>
        <p>Prefer chat? <a href="https://wa.me/{{ config('services.whatsapp.number') }}" target="_blank" rel="noopener"><strong>WhatsApp Crestline</strong></a></p>
        <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1200&q=80" alt="Healthy green lawn in sunlight" style="border-radius:20px;margin-top:1rem;width:100%;min-height:240px;object-fit:cover;">
    </div>
</div></section>
@endsection
