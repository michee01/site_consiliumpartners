@extends('layouts.app')

@section('title', 'Privacy Policy | Consilium Partners')
@section('description', 'Consilium Partners privacy policy: data collected through the contact form, purpose, retention period and individuals\' rights.')

@push('head')
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Organization",
    "name": "Consilium Partners",
    "legalName": "Consilium Partners SASU",
    "description": "Strategic advisory firm for international companies investing in the Democratic Republic of the Congo.",
    "founder": { "@@type": "Person", "name": "Gerda Tshimbombo" },
    "address": { "@@type": "PostalAddress", "addressLocality": "Kinshasa", "addressCountry": "CD" }
  }
  </script>
@endpush

@section('content')
  <main id="main">
    <section class="page-head">
      <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Privacy Policy</li></ol></nav>
        <p class="eyebrow">Personal data</p>
        <h1 class="t-h1">Privacy Policy</h1>
        <p class="lead"><span class="todo">Structure to be reviewed by a lawyer before go-live</span></p>
      </div>
    </section>
    <section class="section section--white">
      <div class="wrap">
        <nav class="legal-toc prose-site" aria-label="Contents" style="margin-bottom:48px">
          <p class="t-h4">Contents</p>
          <ul class="diamond-list mt-3">
            <li><a href="#responsable">Data controller</a></li>
            <li><a href="#donnees">Data collected and purpose</a></li>
            <li><a href="#base">Legal basis</a></li>
            <li><a href="#conservation">Retention period</a></li>
            <li><a href="#destinataires">Recipients and transfers</a></li>
            <li><a href="#droits">Your rights</a></li>
            <li><a href="#cookies">Cookies</a></li>
            <li><a href="#maj">Last updated</a></li>
          </ul>
        </nav>
        <div class="prose-site" style="display:grid;gap:40px">
          <div id="responsable"><h2 class="t-h3">Data controller</h2><p class="mt-3">Consilium Partners SASU. <span class="todo">TO BE COMPLETED: data controller contact details</span></p></div>
          <div id="donnees"><h2 class="t-h3">Data collected and purpose</h2><p class="mt-3">The information entered in the contact form (name, job title, company, country, email, phone, sector, need, project stage, message) is used solely to respond to your request.</p></div>
          <div id="base"><h2 class="t-h3">Legal basis</h2><p class="mt-3">Your consent, given by ticking the dedicated checkbox in the form.</p></div>
          <div id="conservation"><h2 class="t-h3">Retention period</h2><p class="mt-3"><span class="todo">TO BE DEFINED</span></p></div>
          <div id="destinataires"><h2 class="t-h3">Recipients and transfers</h2><p class="mt-3"><span class="todo">TO BE COMPLETED: data recipients and any transfers outside the country</span></p></div>
          <div id="droits"><h2 class="t-h3">Your rights</h2><p class="mt-3">You have the right to access, rectify and delete your data. <span class="todo">TO BE COMPLETED: how to exercise these rights</span></p></div>
          <div id="cookies"><h2 class="t-h3">Cookies</h2><p class="mt-3">This site does not use any tracking cookies. <span class="todo">TO BE CONFIRMED depending on the analytics tool selected</span></p></div>
          <div id="maj"><h2 class="t-h3">Last updated</h2><p class="mt-3"><span class="todo">TO BE COMPLETED</span></p></div>
        </div>
      </div>
    </section>

  </main>
@endsection
