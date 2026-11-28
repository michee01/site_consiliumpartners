@extends('layouts.app')

@section('title', 'Legal Notice | Consilium Partners')
@section('description', 'Legal notice for the Consilium Partners SASU website: publisher, hosting provider, intellectual property.')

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
        <nav class="breadcrumb" aria-label="Breadcrumb"><ol><li><a href="{{ route('home') }}">Home</a></li><li aria-current="page">Legal Notice</li></ol></nav>
        <p class="eyebrow">Legal information</p>
        <h1 class="t-h1">Legal Notice</h1>
        <p class="lead"><span class="todo">Structure to be reviewed by a lawyer: the content depends on the SASU's country of registration</span></p>
      </div>
    </section>
    <section class="section section--white">
      <div class="wrap">
        <nav class="legal-toc prose-site" aria-label="Contents" style="margin-bottom:48px">
          <p class="t-h4">Contents</p>
          <ul class="diamond-list mt-3">
            <li><a href="#editeur">Website publisher</a></li>
            <li><a href="#publication">Publication director</a></li>
            <li><a href="#hebergeur">Hosting provider</a></li>
            <li><a href="#propriete">Intellectual property</a></li>
            <li><a href="#credits">Photo credits</a></li>
          </ul>
        </nav>
        <div class="prose-site" style="display:grid;gap:40px">
          <div id="editeur"><h2 class="t-h3">Website publisher</h2>
            <p class="mt-3">Consilium Partners SASU</p>
            <ul class="diamond-list mt-3">
              <li>Legal form: <span class="todo">TO BE COMPLETED</span></li>
              <li>Share capital: <span class="todo">TO BE COMPLETED</span></li>
              <li>Registered office: <span class="todo">TO BE COMPLETED</span></li>
              <li>Registration number (RCCM or RCS): <span class="todo">TO BE COMPLETED</span></li>
              <li>National identification or VAT number: <span class="todo">TO BE COMPLETED</span></li>
              <li>Contact: <a href="{{ route('contact') }}">contact form</a></li>
            </ul></div>
          <div id="publication"><h2 class="t-h3">Publication director</h2><p class="mt-3"><span class="todo">TO BE CONFIRMED: Gerda Tshimbombo?</span></p></div>
          <div id="hebergeur"><h2 class="t-h3">Hosting provider</h2><p class="mt-3">Name and address of the hosting provider: <span class="todo">TO BE COMPLETED once hosting is chosen</span></p></div>
          <div id="propriete"><h2 class="t-h3">Intellectual property</h2><p class="mt-3"><span class="todo">TO BE DRAFTED: notice on content, logo and brand guidelines</span></p></div>
          <div id="credits"><h2 class="t-h3">Photo credits</h2><p class="mt-3"><span class="todo">TO BE COMPLETED: credits for photographs and stock images</span></p></div>
        </div>
      </div>
    </section>

  </main>
@endsection
