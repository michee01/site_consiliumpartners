@extends('layouts.app')

@section('title', 'Our Expertise | Consilium Partners')
@section('description', 'Government affairs, due diligence, market entry and implementation coordination: four integrated areas of expertise to invest in the DRC.')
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
            <li aria-current="page">Expertise</li>
          </ol>
        </nav>
        <div class="max-w-[820px]">
          <p class="eyebrow">Expertise</p>
          <h1 class="t-h1">Four areas of expertise, one advisory relationship</h1>
          <p class="lead">Our four practices bring together institutional engagement, due diligence, market entry and investment coordination in a single, accountable advisory relationship.</p>
        </div>
      </div>
    </section>

    <!-- The 4 practices: alternating blocks -->
    <section class="section section--white" aria-label="The four areas of expertise">
      <div class="wrap grid gap-20 lg:gap-24">

        <article class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="card__num" aria-hidden="true">01</p>
            <h2 class="t-h2 mt-2">Government affairs and institutional representation</h2>
            <p class="lead mt-4">Engage with the institutions that shape your investment environment. Every step is tied to a defined commercial objective and a clear understanding of public priorities.</p>
            <ul class="diamond-list mt-6">
              <li>Government relations and strategic lobbying</li>
              <li>Authorised institutional representation, under written mandate</li>
              <li>Strategic communication, political and regulatory monitoring</li>
            </ul>
            <p class="mt-8"><a class="link-arrow" href="{{ route('expertise.government-affairs') }}">Explore this practice <span class="arrow" aria-hidden="true">→</span></a></p>
          </div>
          <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        </article>

        <article class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-5 lg:order-1"><div class="photo-slot ratio-32">Photo to be provided</div></div>
          <div class="lg:col-span-7 lg:order-2">
            <p class="card__num" aria-hidden="true">02</p>
            <h2 class="t-h2 mt-2">Business intelligence and due diligence</h2>
            <p class="lead mt-4">Verify the credibility of counterparties and commercial claims before committing your capital, your reputation or contractual obligations.</p>
            <ul class="diamond-list mt-6">
              <li>Verification of counterparties and individuals</li>
              <li>Enhanced investment inquiries</li>
              <li>Mining and critical minerals assignments</li>
            </ul>
            <p class="mt-8"><a class="link-arrow" href="{{ route('expertise.due-diligence') }}">Explore this practice <span class="arrow" aria-hidden="true">→</span></a></p>
          </div>
        </article>

        <article class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="card__num" aria-hidden="true">03</p>
            <h2 class="t-h2 mt-2">Market entry and strategic partnerships</h2>
            <p class="lead mt-4">Choose a credible route into the DRC and build the right commercial relationships.</p>
            <ul class="diamond-list mt-6">
              <li>Assessment of the entry model and institutional requirements</li>
              <li>Identification and pre-screening of partners, clients and service providers</li>
              <li>Preparation of executive investment missions</li>
            </ul>
            <p class="mt-8"><a class="link-arrow" href="{{ route('expertise.market-entry') }}">Explore this practice <span class="arrow" aria-hidden="true">→</span></a></p>
          </div>
          <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        </article>

        <article class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-5 lg:order-1"><div class="photo-slot ratio-32">Photo to be provided</div></div>
          <div class="lg:col-span-7 lg:order-2">
            <p class="card__num" aria-hidden="true">04</p>
            <h2 class="t-h2 mt-2">Investment implementation coordination</h2>
            <p class="lead mt-4">Bring all approved workstreams into a single plan, under the responsibility of one dedicated point of contact.</p>
            <ul class="diamond-list mt-6">
              <li>Coordinated institutional, advisory and service-provider workstreams</li>
              <li>Visibility on emerging issues</li>
              <li>Continuity through to mobilisation and operational handover</li>
            </ul>
            <p class="mt-8"><a class="link-arrow" href="{{ route('expertise.implementation-coordination') }}">Explore this practice <span class="arrow" aria-hidden="true">→</span></a></p>
          </div>
        </article>
      </div>
    </section>

    <!-- Government Affairs Desk -->
    <section class="section section--dark on-dark" aria-labelledby="desk-title">
      <div class="wrap">
        <div class="max-w-[760px]">
          <span class="rule" style="background:var(--color-copper-300)"></span>
          <p class="eyebrow">Solution</p>
          <h2 class="t-h2 mt-2" id="desk-title">Government Affairs Desk</h2>
          <p class="mt-5 text-[18px] leading-[28px]">For clients who need continuous institutional support, an integrated advisory and coordination function, led from Kinshasa, with provincial deployment as agreed. It combines strategic advice, institutional engagement, communication, monitoring and follow-up in a single mandate.</p>
          <a href="{{ route('solutions') }}#gov-desk" class="btn btn-dark mt-8">View the solution</a>
        </div>
      </div>
    </section>

    <!-- One lead, specialists -->
    <section class="section section--ivory" aria-labelledby="resp-title">
      <div class="wrap">
        <div class="max-w-[820px]">
          <h2 class="t-h3" id="resp-title">One lead, specialists</h2>
          <p class="prose-site mt-4">A dedicated point of contact leads institutional engagement, commercial intelligence and coordination. Legal, tax, technical and environmental assignments remain with qualified service providers.</p>
          <p class="mt-6"><a class="link-arrow" href="{{ route('about') }}#approach">Our Approach <span class="arrow" aria-hidden="true">→</span></a></p>
        </div>
      </div>
    </section>

    <section class="cta-band facets on-dark" aria-labelledby="cta-title">
      <div class="wrap">
        <div class="cta-band__inner">
          <p class="eyebrow">Contact</p>
          <h2 class="t-h2" id="cta-title">An investment project in the DRC?</h2>
          <p class="cta-text">Let us discuss your objectives and the issues to resolve before committing your capital.</p>
          <a href="{{ route('contact') }}" class="btn btn-dark">Discuss your project</a>
        </div>
      </div>
    </section>


  </main>
@endsection
