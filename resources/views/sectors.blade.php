@extends('layouts.app')

@section('title', 'Sectors | Mining, Energy, Infrastructure and Digital in the DRC | Consilium Partners')
@section('description', 'Mining and critical minerals, energy, infrastructure and logistics, telecommunications: we support investors across the entire mining ecosystem in the DRC.')
@section('nav', 'sectors')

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
            <li aria-current="page">Sectors</li>
          </ol>
        </nav>
        <div class="max-w-[820px]">
          <p class="eyebrow">Sectors</p>
          <h1 class="t-h1">One core market, one connected ecosystem</h1>
          <p class="lead">Mining is our core market. The other three sectors form a connected investment ecosystem, allowing us to meet shared institutional, commercial and operational needs while maintaining clear specialisation.</p>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="vision-title">
      <div class="wrap">
        <div class="grid items-center gap-12 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <div class="section-head" style="margin-bottom:24px"><span class="rule"></span><p class="eyebrow">The big picture</p><h2 class="t-h2" id="vision-title">A mine needs energy, transport and connectivity</h2></div>
            <p class="prose-site">Each associated project brings its own counterparties, institutional responsibilities and local priorities. We help our clients understand these links and organise the engagement required.</p>
          </div>
          <div class="lg:col-span-7"><svg viewBox="0 0 760 420" role="img" aria-labelledby="eco-title eco-desc" style="width:100%;height:auto;font-family:Manrope,'Segoe UI',system-ui,sans-serif">
  <title id="eco-title">Diagram of the sector ecosystem</title>
  <desc id="eco-desc">Mining and critical minerals are at the centre, connected to three sectors: energy and electricity, infrastructure and logistics, telecommunications and digital. Each sector links to its section of the Sectors page.</desc>
  <g stroke="#DCD6CB" stroke-width="1.5" fill="none">
    <line x1="380" y1="210" x2="130" y2="66"/>
    <line x1="380" y1="210" x2="630" y2="66"/>
    <line x1="380" y1="210" x2="380" y2="366"/>
  </g>
  <g fill="#B8692F">
    <rect x="249" y="131" width="10" height="10" transform="rotate(45 254 136)"/>
    <rect x="501" y="131" width="10" height="10" transform="rotate(45 506 136)"/>
    <rect x="375" y="283" width="10" height="10" transform="rotate(45 380 288)"/>
  </g>
  <a class="ecosystem-link" href="{{ route('sectors') }}#mining">
    <rect x="270" y="168" width="220" height="84" rx="4" fill="#0E3B2E" stroke="#0E3B2E" stroke-width="2"/>
    <text x="380" y="205" text-anchor="middle" font-size="17" font-weight="700" fill="#F5F1E8">Mining and</text>
    <text x="380" y="228" text-anchor="middle" font-size="17" font-weight="700" fill="#F5F1E8">critical minerals</text>
  </a>
  <a class="ecosystem-link" href="{{ route('sectors') }}#energy">
    <rect x="20" y="30" width="220" height="72" rx="4" fill="#fff" stroke="#DCD6CB" stroke-width="1.5"/>
    <text x="130" y="62" text-anchor="middle" font-size="16" font-weight="700" fill="#0E3B2E">Energy</text>
    <text x="130" y="82" text-anchor="middle" font-size="14" fill="#56625C">and electricity</text>
  </a>
  <a class="ecosystem-link" href="{{ route('sectors') }}#infrastructure">
    <rect x="520" y="30" width="220" height="72" rx="4" fill="#fff" stroke="#DCD6CB" stroke-width="1.5"/>
    <text x="630" y="62" text-anchor="middle" font-size="16" font-weight="700" fill="#0E3B2E">Infrastructure</text>
    <text x="630" y="82" text-anchor="middle" font-size="14" fill="#56625C">and logistics</text>
  </a>
  <a class="ecosystem-link" href="{{ route('sectors') }}#digital">
    <rect x="270" y="330" width="220" height="72" rx="4" fill="#fff" stroke="#DCD6CB" stroke-width="1.5"/>
    <text x="380" y="362" text-anchor="middle" font-size="16" font-weight="700" fill="#0E3B2E">Telecommunications</text>
    <text x="380" y="382" text-anchor="middle" font-size="14" fill="#56625C">and digital</text>
  </a>
</svg>
</div>
        </div>
      </div>
    </section>

    <!-- Mining -->
    <section class="section section--ivory" id="mining" aria-labelledby="mining-title">
      <div class="wrap grid items-start gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7">
          <div class="flex flex-wrap items-center gap-4">
            <svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m14 13-8.381 8.38a1 1 0 0 1-3.001-3L11 9.999" />
  <path d="M15.973 4.027A13 13 0 0 0 5.902 2.373c-1.398.342-1.092 2.158.277 2.601a19.9 19.9 0 0 1 5.822 3.024" />
  <path d="M16.001 11.999a19.9 19.9 0 0 1 3.024 5.824c.444 1.369 2.26 1.676 2.603.278A13 13 0 0 0 20 8.069" />
  <path d="M18.352 3.352a1.205 1.205 0 0 0-1.704 0l-5.296 5.296a1.205 1.205 0 0 0 0 1.704l2.296 2.296a1.205 1.205 0 0 0 1.704 0l5.296-5.296a1.205 1.205 0 0 0 0-1.704z" />
</svg>
            <span class="badge">Core market</span>
          </div>
          <h2 class="t-h2 mt-4" id="mining-title">Mining and critical minerals</h2>
          <h3 class="t-h4 mt-8">Who it is for</h3>
          <p class="mt-2">Mining operators, developers, processors, strategic buyers, equipment suppliers and investors.</p>
          <h3 class="t-h4 mt-6">What we do</h3>
          <p class="mt-2">Counterparty assessment, institutional engagement and coordination of project due diligence, with particular attention to ownership, permits, provincial interfaces and infrastructure dependencies.</p>
          <p class="mt-3 small"><span class="todo">TO BE COMPLETED: targeted minerals and provinces of operation, if the client wishes to name them</span></p>
          <p class="mt-6"><a class="link-arrow" href="{{ route('expertise.due-diligence') }}">Due diligence <span class="arrow" aria-hidden="true">→</span></a> &nbsp; <a class="link-arrow" href="{{ route('expertise.government-affairs') }}">Government Affairs <span class="arrow" aria-hidden="true">→</span></a></p>
        </div>
        <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
      </div>
    </section>

    <!-- Energy -->
    <section class="section section--white" id="energy" aria-labelledby="energy-title">
      <div class="wrap grid items-start gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5 lg:order-1"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        <div class="lg:col-span-7 lg:order-2">
          <svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M15.914 4a1.5 1.5 0 00-2.474-1.561l-9 9A1.5 1.5 0 005.5 14h4.002a.5.5 0 01.471.666L8.086 20a1.5 1.5 0 002.475 1.56l9-9A1.5 1.5 0 0018.5 10h-3.997a.5.5 0 01-.472-.667z" />
</svg>
          <h2 class="t-h2 mt-4" id="energy-title">Energy and electricity</h2>
          <h3 class="t-h4 mt-8">Who it is for</h3>
          <p class="mt-2">Independent power producers, renewable energy developers and companies supplying industrial and mining operations.</p>
          <h3 class="t-h4 mt-6">What we do</h3>
          <p class="mt-2">Coordination of stakeholder engagement, partner assessment and institutional workstreams linked to electricity generation, transmission and supply projects.</p>
          <p class="mt-6"><a class="link-arrow" href="{{ route('expertise.government-affairs') }}">Government Affairs <span class="arrow" aria-hidden="true">→</span></a> &nbsp; <a class="link-arrow" href="{{ route('expertise.market-entry') }}">Market Entry <span class="arrow" aria-hidden="true">→</span></a></p>
        </div>
      </div>
    </section>

    <!-- Infrastructure -->
    <section class="section section--ivory" id="infrastructure" aria-labelledby="infra-title">
      <div class="wrap grid items-start gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7">
          <svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2" />
  <path d="M15 18H9" />
  <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14" />
  <circle cx="17" cy="18" r="2" />
  <circle cx="7" cy="18" r="2" />
</svg>
          <h2 class="t-h2 mt-4" id="infra-title">Infrastructure and logistics</h2>
          <h3 class="t-h4 mt-8">Who it is for</h3>
          <p class="mt-2">Corridor developers, transport operators, engineering firms and infrastructure investors.</p>
          <h3 class="t-h4 mt-6">What we do</h3>
          <p class="mt-2">Institutional engagement and market entry for rail, road, ports, warehousing, freight and the industrial infrastructure that connects production to markets.</p>
          <p class="mt-6"><a class="link-arrow" href="{{ route('expertise.government-affairs') }}">Government Affairs <span class="arrow" aria-hidden="true">→</span></a> &nbsp; <a class="link-arrow" href="{{ route('expertise.market-entry') }}">Market Entry <span class="arrow" aria-hidden="true">→</span></a></p>
        </div>
        <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
      </div>
    </section>

    <!-- Digital -->
    <section class="section section--white" id="digital" aria-labelledby="digital-title">
      <div class="wrap grid items-start gap-10 lg:grid-cols-12">
        <div class="lg:col-span-5 lg:order-1"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        <div class="lg:col-span-7 lg:order-2">
          <svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M4.9 16.1C1 12.2 1 5.8 4.9 1.9" />
  <path d="M7.8 4.7a6.14 6.14 0 0 0-.8 7.5" />
  <circle cx="12" cy="9" r="2" />
  <path d="M16.2 4.8c2 2 2.26 5.11.8 7.47" />
  <path d="M19.1 1.9a9.96 9.96 0 0 1 0 14.1" />
  <path d="M9.5 18h5" />
  <path d="m8 22 4-11 4 11" />
</svg>
          <h2 class="t-h2 mt-4" id="digital-title">Telecommunications and the digital economy</h2>
          <h3 class="t-h4 mt-8">Who it is for</h3>
          <p class="mt-2">Connectivity providers, fibre developers, and data-infrastructure and industrial-technology companies.</p>
          <h3 class="t-h4 mt-6">What we do</h3>
          <p class="mt-2">Support for the digital infrastructure that underpins industrial activity and investment. Every mandate is reviewed for compatibility with public office and for conflicts of interest.</p>
          <p class="mt-3 small"><span class="todo">TO BE VALIDATED with the client: mention of the review of compatibility with public office</span></p>
          <p class="mt-6"><a class="link-arrow" href="{{ route('expertise.market-entry') }}">Market Entry <span class="arrow" aria-hidden="true">→</span></a> &nbsp; <a class="link-arrow" href="{{ route('about') }}#integrity">Our integrity framework <span class="arrow" aria-hidden="true">→</span></a></p>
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
