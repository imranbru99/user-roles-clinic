@extends('layouts.app')
@section('title', 'Swiftandco')
@section('meta_description', 'Open Swiftandco when the clinic in Karachi needs User Roles Clinic handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Healthcare</p>
<h1>User Roles Clinic</h1>
<p>Open Swiftandco when the clinic in Karachi needs User Roles Clinic handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftandco keeps</h2>
<p class="lede">These six books are the operating record for User Roles Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>User Roles Clinic</h3><p>Chart, Clinician, Fee, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · User Roles Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftandco</h3><p>Reference, Currency, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Emergency contact, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · User Roles Clinic</h3><p>Supplier SKU, Lead days, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftandco</h3><p>Next step, Extra note, Time, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@user-roles-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@user-roles-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
