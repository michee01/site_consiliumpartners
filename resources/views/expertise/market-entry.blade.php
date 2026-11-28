@extends('layouts.app')

@section('title', 'Market Entry and Strategic Partnerships | Consilium Partners')
@section('description', 'Choose a credible entry route in the DRC, pre-screen the right partners and prepare executive investment missions.')
@section('nav', 'expertise')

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
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <ol>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('expertise') }}">Expertise</a></li>
            <li aria-current="page">Market Entry</li>
          </ol>
        </nav>
        <div class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="eyebrow">Expertise · 03</p>
            <h1 class="t-h1">Market Entry and Strategic Partnerships</h1>
            <p class="lead">Choose a credible entry route in the DRC and build the right business relationships.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-8">Discuss your project</a>
          </div>
          <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="faisons-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">What we do</p><h2 class="t-h2" id="faisons-title">Five steps to establish a presence</h2></div>
        <ol class="max-w-[820px]" style="list-style:none;margin:0;padding:0">
          <li class="sub-block grid grid-cols-[48px_1fr] gap-4"><span class="card__num" aria-hidden="true">01</span><p>Assess the envisaged entry model, commercial priorities and institutional requirements.</p></li>
          <li class="sub-block grid grid-cols-[48px_1fr] gap-4"><span class="card__num" aria-hidden="true">02</span><p>Identify and pre-screen partners, customers, distributors and service providers.</p></li>
          <li class="sub-block grid grid-cols-[48px_1fr] gap-4"><span class="card__num" aria-hidden="true">03</span><p>Facilitate joint venture and strategic alliance discussions, with proportionate counterparty verification.</p></li>
          <li class="sub-block grid grid-cols-[48px_1fr] gap-4"><span class="card__num" aria-hidden="true">04</span><p>Prepare executive investment missions: meetings, site visits, documents, follow-up.</p></li>
          <li class="sub-block grid grid-cols-[48px_1fr] gap-4"><span class="card__num" aria-hidden="true">05</span><p>Coordinate company incorporation, licences, taxation and banking procedures with the client's qualified advisers.</p></li>
        </ol>
      </div>
    </section>

    <section class="section section--mist" aria-labelledby="livrables-title">
      <div class="wrap">
        <div class="grid gap-10 lg:grid-cols-12">
          <div class="lg:col-span-5"><span class="rule"></span><h2 class="t-h2" id="livrables-title">Your deliverables</h2></div>
          <div class="lg:col-span-7">
            <ul class="diamond-list">
              <li>A market entry roadmap</li>
              <li>A shortlist of qualified partners</li>
              <li>Clear priorities for institutional engagement</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--ivory" aria-labelledby="liees-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">Related solutions</p><h2 class="t-h2" id="liees-title">Offerings built on this practice</h2></div>
        <div class="card-grid card-grid--3">
          <article class="card"><h3 class="t-h3">DRC establishment programme</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#establishment">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
          <article class="card"><h3 class="t-h3">Executive investment mission</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#executive-mission">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
          <article class="card"><h3 class="t-h3">Investment readiness assessment</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#readiness">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="autres-title">
      <div class="wrap">
        <h2 class="t-h3" id="autres-title">Other expertise</h2>
        <ul class="diamond-list mt-6">
          <li><a class="link-inline" href="{{ route('expertise.government-affairs') }}">Public Affairs and Institutional Representation</a></li>
          <li><a class="link-inline" href="{{ route('expertise.due-diligence') }}">Business Intelligence and Due Diligence</a></li>
          <li><a class="link-inline" href="{{ route('expertise.implementation-coordination') }}">Investment Implementation Coordination</a></li>
        </ul>
      </div>
    </section>

    <section class="cta-band facets on-dark" aria-labelledby="cta-title">
      <div class="wrap">
        <div class="cta-band__inner">
          <p class="eyebrow">Contact</p>
          <h2 class="t-h2" id="cta-title">An investment project in the DRC?</h2>
          <p class="cta-text">Let us discuss your objectives and the questions to resolve before you commit capital.</p>
          <a href="{{ route('contact') }}" class="btn btn-dark">Discuss your project</a>
        </div>
      </div>
    </section>


  </main>
@endsection
