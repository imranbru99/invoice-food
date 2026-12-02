@extends('layouts.app')
@section('title', 'Keeldesk')
@section('meta_description', 'Invoice Food is the operating desk Keeldesk uses in Sydney for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Restaurant</p>
<h1>Invoice Food</h1>
<p>Invoice Food is the operating desk Keeldesk uses in Sydney for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keeldesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keeldesk keeps</h2>
<p class="lede">These six books are the operating record for Invoice Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Food</h3><p>Invoice number, Bill to, Issued, Table</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Food</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keeldesk</h3><p>Money record, Tax, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Person, Hired, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Food</h3><p>Supplier, Next delivery, Supplier contact, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keeldesk</h3><p>Entry, Severity, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keeldesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
