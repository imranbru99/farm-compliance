@extends('layouts.app')
@section('title', 'Quietpost')
@section('meta_description', 'Quietpost keeps Farm Compliance on one screen so a agriculture team in Sao Paulo can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Agriculture</p>
<h1>Farm Compliance</h1>
<p>Quietpost keeps Farm Compliance on one screen so a agriculture team in Sao Paulo can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Compliance</h3><p>Control, Rule reference, Next due, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Compliance</h3><p>Account, Contact, Credit ok, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietpost</h3><p>Money record, Payer, Chase on, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Shift, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Compliance</h3><p>Supplier, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietpost</h3><p>Entry, Time, Location, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
