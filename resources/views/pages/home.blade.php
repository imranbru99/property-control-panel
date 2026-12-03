@extends('layouts.app')
@section('title', 'Grovetable')
@section('meta_description', 'Property Control Panel is the operating desk Grovetable uses in Rome for real estate work: customers, stock, money, and the people on the portfolio.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Rome · Real estate</p>
<h1>Property Control Panel</h1>
<p>Property Control Panel is the operating desk Grovetable uses in Rome for real estate work: customers, stock, money, and the people on the portfolio.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Grovetable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Grovetable keeps</h2>
<p class="lede">These six books are the operating record for Property Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Control Panel</h3><p>Property code, Address, Available, Keys ready</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Control Panel</h3><p>Account, Contact, Customer since, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovetable</h3><p>Reference, Chase on, Money note, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Rome</h3><p>Badge, Crew note, Emergency contact, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Control Panel</h3><p>Supplier contact, Minimum order, Contract until, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovetable</h3><p>File reference, Cost impact, Visible to the team, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Grovetable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
