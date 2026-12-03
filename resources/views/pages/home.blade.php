@extends('layouts.app')
@section('title', 'Lumenforge')
@section('meta_description', 'Spare Parts Inventory at Lumenforge is how a Amsterdam plant opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Manufacturing</p>
<h1>Spare Parts Inventory</h1>
<p>Spare Parts Inventory at Lumenforge is how a Amsterdam plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenforge keeps</h2>
<p class="lede">These six books are the operating record for Spare Parts Inventory. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Spare Parts Inventory</h3><p>SKU, Bin, On hand, Released</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Spare Parts Inventory</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenforge</h3><p>Payer, Issued, Receipt sent, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Role title, Hourly rate, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Spare Parts Inventory</h3><p>Item, Pack quantity, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenforge</h3><p>Owner, What happened, Severity, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@spare-parts-inventory.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@spare-parts-inventory.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
