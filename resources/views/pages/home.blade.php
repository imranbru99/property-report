@extends('layouts.app')
@section('title', 'Metrotable')
@section('meta_description', 'Metrotable keeps Property Report on one screen so a real estate team in Colombo can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Real estate</p>
<h1>Property Report</h1>
<p>Metrotable keeps Property Report on one screen so a real estate team in Colombo can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Metrotable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Metrotable keeps</h2>
<p class="lede">These six books are the operating record for Property Report. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Report</h3><p>Property code, Address, Available, Property state</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Report</h3><p>Account, Contact, Customer since, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Metrotable</h3><p>Currency, Late fee, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Phone, Station, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Report</h3><p>Supplier contact, Quality ok, Supply note, Tax number</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Metrotable</h3><p>Witness, Visible to the team, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Metrotable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-report.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-report.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
