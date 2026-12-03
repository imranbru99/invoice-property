@extends('layouts.app')
@section('title', 'Rivertable')
@section('meta_description', 'Rivertable keeps Invoice Property on one screen so a real estate team in Hanoi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Real estate</p>
<h1>Invoice Property</h1>
<p>Rivertable keeps Invoice Property on one screen so a real estate team in Hanoi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Rivertable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Rivertable keeps</h2>
<p class="lede">These six books are the operating record for Invoice Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Property</h3><p>Property code, Address, Units, Available</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Property</h3><p>Account, Contact, Customer since, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Rivertable</h3><p>Reference, Receipt sent, Money note, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Phone, Hours this week, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Property</h3><p>Supplier contact, Minimum order, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Rivertable</h3><p>File reference, Visible to the team, Extra note, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Rivertable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
