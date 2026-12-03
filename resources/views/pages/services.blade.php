@extends('layouts.app')
@section('title', 'Spare Parts Inventory')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Spare Parts Inventory at Lumenforge is how a Amsterdam plant opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Spare Parts Inventory</h3><p>SKU, Bin, On hand, Released</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Spare Parts Inventory</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenforge</h3><p>Payer, Issued, Receipt sent, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Role title, Hourly rate, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Spare Parts Inventory</h3><p>Item, Pack quantity, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenforge</h3><p>Owner, What happened, Severity, Visible to the team</p></div></a></div>
</div></section>
@endsection
