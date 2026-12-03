@extends('layouts.app')
@section('title', 'Copperyard')
@section('meta_description', 'Approval Workflow Construction is the operating desk Copperyard uses in Doha for construction work: customers, stock, money, and the people on the site.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Doha · Construction</p>
<h1>Approval Workflow Construction</h1>
<p>Approval Workflow Construction is the operating desk Copperyard uses in Doha for construction work: customers, stock, money, and the people on the site.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperyard keeps</h2>
<p class="lede">These six books are the operating record for Approval Workflow Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Approval Workflow Construction</h3><p>Job code, Site, Cost to date, Report date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Approval Workflow Construction</h3><p>Account, Contact, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperyard</h3><p>Payer, Tax, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Doha</h3><p>Role title, Hired, Review, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Approval Workflow Construction</h3><p>Item, Next delivery, Quality ok, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperyard</h3><p>Owner, Location, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@approval-workflow-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@approval-workflow-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
