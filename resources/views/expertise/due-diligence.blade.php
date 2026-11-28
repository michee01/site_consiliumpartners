@extends('layouts.app')

@section('title', 'Business Intelligence and Due Diligence | Consilium Partners')
@section('description', 'Counterparty verification, enhanced investment inquiries and mining and critical minerals assignments to make informed decisions in the DRC.')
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
            <li aria-current="page">Due Diligence</li>
          </ol>
        </nav>
        <div class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="eyebrow">Expertise · 02</p>
            <h1 class="t-h1">Business Intelligence and Due Diligence</h1>
            <p class="lead">Verify the credibility of counterparties and commercial claims before committing your capital, your reputation or contractual obligations.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-8">Discuss your project</a>
          </div>
          <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="faisons-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">What we do</p><h2 class="t-h2" id="faisons-title">Three types of assignments</h2></div>
        <div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Verification of counterparties and individuals</h3>
            <div class="lg:col-span-7 lg:col-start-6">
              <ul class="diamond-list">
                <li>Registration, track record, directors and authority to act.</li>
                <li>Owners and beneficial owners, to the extent they can be verified.</li>
                <li>Sanctions, politically exposed persons and political ties, with specialist resources.</li>
                <li>Adverse media and accessible registers (litigation, insolvency, regulation).</li>
                <li>References, qualifications, declared transaction history and operational capacity.</li>
                <li>Lawful individual checks suited to the mandate, with consent where required.</li>
              </ul>
            </div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Enhanced investment inquiries</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6">
              <p>For joint ventures, acquisitions, major suppliers, intermediaries and offtake contracts: ownership, conflicts, material claims and, where necessary, source of funds or wealth.</p>
              <p>Local inquiries and site visits can verify physical presence and operational capacity.</p>
            </div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Mining and critical minerals assignments</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6">
              <p>Verification of titles and permits with lawyers and registries; assessment of counterparties and their authority to negotiate; consolidation of questions on competing claims, encumbrances and project dependencies.</p>
              <p>Geological, technical, environmental and financial reviews are entrusted to qualified specialists.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--mist" aria-labelledby="livrables-title">
      <div class="wrap">
        <div class="grid gap-10 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <span class="rule"></span>
            <h2 class="t-h2" id="livrables-title">Your deliverables</h2>
          </div>
          <div class="lg:col-span-7">
            <ul class="diamond-list">
              <li>An evidence-based report</li>
              <li>The key red flags</li>
              <li>Verification gaps</li>
              <li>Recommended conditions before commitment</li>
            </ul>
            <p class="mt-5">Findings distinguish verified facts from allegations and unconfirmed information, with sources, dates and limitations.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="obtenez-title">
      <div class="wrap">
        <div class="section-head section-head--wide">
          <span class="rule"></span>
          <p class="eyebrow">What you get</p>
          <h2 class="t-h2" id="obtenez-title">A decision-ready assessment</h2>
        </div>
        <ol class="scale" aria-label="The four possible outcomes of a recommendation">
  <li class="scale__step scale__step--main">
    <p class="scale__label">Proceed</p>
    <p class="scale__desc">The conditions are met to commit.</p>
  </li>
  <li class="scale__step">
    <p class="scale__label">Proceed with conditions</p>
    <p class="scale__desc">Commitment is possible, on specific conditions.</p>
  </li>
  <li class="scale__step">
    <p class="scale__label">Deepen the analysis</p>
    <p class="scale__desc">Points remain to be verified before deciding.</p>
  </li>
  <li class="scale__step">
    <p class="scale__label">Withdraw</p>
    <p class="scale__desc">The risk exceeds what the project can justify.</p>
  </li>
</ol>

        <div class="infobox mt-16 max-w-[820px]">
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
              <h3 class="t-h4">The scope of our work</h3>
              <p class="mt-2">Our reports do not replace specialist legal or technical advice.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--ivory" aria-labelledby="liees-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">Related solutions</p><h2 class="t-h2" id="liees-title">Offerings built on this practice</h2></div>
        <div class="card-grid">
          <article class="card"><h3 class="t-h3">Integrity review of a partner or project</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#integrity-review">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
          <article class="card"><h3 class="t-h3">DRC investment readiness assessment</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#readiness">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="autres-title">
      <div class="wrap">
        <h2 class="t-h3" id="autres-title">Other expertise</h2>
        <ul class="diamond-list mt-6">
          <li><a class="link-inline" href="{{ route('expertise.government-affairs') }}">Public Affairs and Institutional Representation</a></li>
          <li><a class="link-inline" href="{{ route('expertise.market-entry') }}">Market Entry and Strategic Partnerships</a></li>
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
