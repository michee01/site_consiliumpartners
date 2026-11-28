@extends('layouts.app')

@section('title', 'Investment Implementation Coordination | Consilium Partners')
@section('description', 'A single plan, a designated lead and a clear view of local progress, from mobilization to operational handover in the DRC.')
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
            <li aria-current="page">Implementation Coordination</li>
          </ol>
        </nav>
        <div class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="eyebrow">Expertise · 04</p>
            <h1 class="t-h1">Investment Implementation Coordination</h1>
            <p class="lead">Bring all approved workstreams together in a single plan. A designated lead tracks responsibilities, dependencies, budgets and pending decisions, and gives your headquarters a clear view of local progress.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-8">Discuss your project</a>
          </div>
          <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="faisons-title">
      <div class="wrap">
        <div class="grid gap-12 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <span class="rule"></span>
            <p class="eyebrow">What we do</p>
            <h2 class="t-h2 mt-2" id="faisons-title">Depending on the project</h2>
          </div>
          <div class="lg:col-span-7">
            <ul class="diamond-list">
              <li>Coordination of premises and suppliers</li>
              <li>Utilities and connectivity</li>
              <li>Mobilization</li>
              <li>Provincial engagement</li>
              <li>Coordination of community consultation or sensitive communications with suitable specialists</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--mist" aria-labelledby="obtenez-title">
      <div class="wrap">
        <div class="grid gap-10 lg:grid-cols-12">
          <div class="lg:col-span-5"><span class="rule"></span><h2 class="t-h2" id="obtenez-title">What you get</h2></div>
          <div class="lg:col-span-7">
            <ul class="diamond-list">
              <li>Coordinated institutional, advisory and contractor workstreams</li>
              <li>Visibility on emerging issues</li>
              <li>Continuity through to mobilization and operational handover</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="cadre-title">
      <div class="wrap">
        <div class="infobox max-w-[820px]">
          <div class="flex gap-4">
            <svg class="icon infobox__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <path d="M12 16v-4" />
  <path d="M12 8h.01" />
</svg>
            <div>
              <h2 class="t-h4" id="cadre-title">The scope of our work: one lead, defined specialist responsibilities</h2>
              <ul class="diamond-list mt-3">
                <li>Legal, tax, technical and environmental assignments remain with qualified providers.</li>
                <li>The client approves appointments, expenditure and major commitments.</li>
                <li>Each provider remains responsible for its own work.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--ivory" aria-labelledby="liees-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">Related solutions</p><h2 class="t-h2" id="liees-title">Offerings built on this practice</h2></div>
        <div class="card-grid">
          <article class="card"><h3 class="t-h3">Investment Implementation Coordination</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#implementation">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
          <article class="card"><h3 class="t-h3">DRC establishment programme</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#establishment">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="autres-title">
      <div class="wrap">
        <h2 class="t-h3" id="autres-title">Other expertise</h2>
        <ul class="diamond-list mt-6">
          <li><a class="link-inline" href="{{ route('expertise.government-affairs') }}">Public Affairs and Institutional Representation</a></li>
          <li><a class="link-inline" href="{{ route('expertise.due-diligence') }}">Business Intelligence and Due Diligence</a></li>
          <li><a class="link-inline" href="{{ route('expertise.market-entry') }}">Market Entry and Strategic Partnerships</a></li>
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
