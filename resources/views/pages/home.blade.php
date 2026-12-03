@extends('layouts.app')
@section('title', 'Velvetgate')
@section('meta_description', 'Paris is where Velvetgate put Payroll Professional. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Professional services</p>
<h1>Payroll Professional</h1>
<p>Paris is where Velvetgate put Payroll Professional. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetgate keeps</h2>
<p class="lede">These six books are the operating record for Payroll Professional. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Payroll Professional</h3><p>Pay period, Worker, Deductions, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Payroll Professional</h3><p>Account, Contact, Reference, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetgate</h3><p>Money record, Tax, Method, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Hours this week, Active, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Payroll Professional</h3><p>Supplier, Preferred, Contract until, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetgate</h3><p>Owner, Follow up, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@payroll-professional.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@payroll-professional.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
