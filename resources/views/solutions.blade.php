@extends('layouts.app')

@section('title', 'Advisory solutions to invest in the DRC | Consilium Partners')
@section('description', 'Readiness assessment, integrity review, government affairs desk, establishment programme: seven solutions for every stage of your investment in the DRC.')
@section('nav', 'solutions')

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
            <li aria-current="page">Solutions</li>
          </ol>
        </nav>
        <div class="max-w-[820px]">
          <p class="eyebrow">Solutions</p>
          <h1 class="t-h1">Solutions for every stage of your investment</h1>
          <p class="lead">Our services can be combined to meet the needs of a transaction, a market entry or an ongoing presence in the DRC.</p>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-label="The seven solutions">
      <div class="wrap">
        <div class="card-grid">

          <article class="card" id="readiness">
            <h2 class="t-h3">DRC Investment Readiness Assessment</h2>
            <p class="small" style="color:var(--color-slate)">DRC Investment Readiness Assessment</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">Companies considering entering the DRC.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">A focused assessment of the opportunity, key risks, the institutional landscape and market entry conditions.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Due diligence</span><span class="tag">Market Entry</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=readiness">Request this solution</a></p>
          </article>

          <article class="card" id="integrity-review">
            <h2 class="t-h3">Partner or Project Integrity Review</h2>
            <p class="small" style="color:var(--color-slate)">Partner and Project Integrity Review</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">A decision on a partner, a supplier, an acquisition or an offtake contract.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">Evidence file, red flags, verification gaps and recommended conditions.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Due diligence</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=integrity-review">Request this solution</a></p>
          </article>

          <article class="card" id="gov-desk">
            <h2 class="t-h3">Government Affairs Desk and Institutional Representation</h2>
            <p class="small" style="color:var(--color-slate)">Government Affairs Desk</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">Companies that need ongoing local support.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">Integrated support on a subscription basis: agreed institutional engagement, strategic communications, monitoring, meeting preparation, correspondence, action tracking and reporting to management.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Government Affairs</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=gov-desk">Request this solution</a></p>
          </article>

          <article class="card" id="implementation">
            <h2 class="t-h3">Investment Implementation Coordination</h2>
            <p class="small" style="color:var(--color-slate)">Investment Implementation Coordination</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">Approved projects approaching mobilisation.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">Consolidation of institutional, advisory and service-provider workstreams.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Implementation Coordination</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=implementation">Request this solution</a></p>
          </article>

          <article class="card" id="establishment">
            <h2 class="t-h3">DRC Establishment Programme</h2>
            <p class="small" style="color:var(--color-slate)">DRC Establishment Programme</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">Companies launching their operations.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">Coordination of advisor and service-provider appointments, tracking of key milestones and handover.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Market Entry</span><span class="tag">Implementation</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=establishment">Request this solution</a></p>
          </article>

          <article class="card" id="executive-mission">
            <h2 class="t-h3">Executive Investment Mission</h2>
            <p class="small" style="color:var(--color-slate)">Executive Investment Mission</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">Visits by senior management.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">Programme of qualified meetings, briefing notes, coordination of site visits and post-visit actions.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Market Entry</span><span class="tag">Government Affairs</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=executive-mission">Request this solution</a></p>
          </article>

          <article class="card" id="communications">
            <h2 class="t-h3">Strategic Communications and Stakeholder Engagement</h2>
            <p class="small" style="color:var(--color-slate)">Strategic communications and stakeholder engagement</p>
            <p class="t-h4 mt-5" style="font-size:15px">For</p>
            <p class="card__text" style="margin-top:4px">A key investment milestone, a public issue or a difficulty with stakeholders.</p>
            <p class="t-h4 mt-4" style="font-size:15px">Scope</p>
            <p class="card__text" style="margin-top:4px">Strategic messaging, stakeholder engagement, media and reputation monitoring, preparation of sensitive communications.</p>
            <p class="mt-4 flex flex-wrap gap-2"><span class="tag">Government Affairs</span></p>
            <p class="card__foot"><a class="btn btn-secondary" href="{{ route('contact') }}?solution=communications">Request this solution</a></p>
          </article>
        </div>
      </div>
    </section>

    <section class="section section--ivory" aria-labelledby="how-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">How we work</p><h2 class="t-h2" id="how-title">Three engagement formats</h2></div>
        <div class="card-grid card-grid--3">
          <div class="card"><svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <circle cx="12" cy="12" r="6" />
  <circle cx="12" cy="12" r="2" />
</svg><h3 class="t-h3">Targeted advisory assignments</h3></div>
          <div class="card"><svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m17 2 4 4-4 4" />
  <path d="M3 11v-1a4 4 0 0 1 4-4h14" />
  <path d="m7 22-4-4 4-4" />
  <path d="M21 13v1a4 4 0 0 1-4 4H3" />
</svg><h3 class="t-h3">Ongoing representation contracts</h3></div>
          <div class="card"><svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z" />
  <path d="M2 12a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 12" />
  <path d="M2 17a1 1 0 0 0 .58.91l8.6 3.91a2 2 0 0 0 1.65 0l8.58-3.9A1 1 0 0 0 22 17" />
</svg><h3 class="t-h3">Investment coordination mandates</h3></div>
        </div>
        <p class="prose-site mt-8">The scope and terms are defined for each assignment. <span class="todo">TO BE CONFIRMED by the client: no pricing displayed</span></p>
      </div>
    </section>

    <!-- Call-to-action band + download -->
    <section class="cta-band facets on-dark" aria-labelledby="cta-title">
      <div class="wrap">
        <div class="cta-band__inner">
          <p class="eyebrow">Contact</p>
          <h2 class="t-h2" id="cta-title">An investment project in the DRC?</h2>
          <p class="cta-text">Let's discuss your objectives and the questions to resolve before committing your capital.</p>
          <div class="mt-8 flex flex-col gap-4 sm:flex-row">
            <a href="{{ route('contact') }}" class="btn btn-dark" style="margin-top:0">Discuss your project</a>
            <!-- To be linked once the PDF is received: href="{{ asset('assets/docs/consilium-partners-presentation.pdf') }}" -->
            <span class="btn btn-outline-dark" style="margin-top:0;cursor:default" aria-disabled="true">Download our presentation (PDF) · <span class="todo">TO BE PROVIDED</span></span>
          </div>
        </div>
      </div>
    </section>

  </main>
@endsection
