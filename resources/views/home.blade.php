@extends('layouts.app')

@section('title', 'Consilium Partners | Strategic Advisory for Investing in the DRC')
@section('description', 'Government affairs, due diligence, market entry and investment coordination for international companies in the Democratic Republic of the Congo.')
@section('header_over', 'true')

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
    <!-- 1. Hero -->
    <section class="hero hero--home facets on-dark" aria-labelledby="hero-title">
      <div class="wrap hero__inner">
        <div class="max-w-[760px]">
          <p class="eyebrow">Strategic Advisory · Democratic Republic of the Congo</p>
          <h1 class="t-display mt-4" id="hero-title">Your strategic partner to invest and succeed sustainably in the DRC</h1>
          <p class="lead mt-6">Consilium Partners helps international companies assess opportunities, engage with institutions, build credible partnerships and establish effective operations in the Democratic Republic of the Congo.</p>
          <div class="mt-10 flex flex-col gap-4 sm:flex-row">
            <a href="{{ route('contact') }}" class="btn btn-dark">Discuss your project</a>
            <a href="{{ route('expertise') }}" class="btn btn-outline-dark">Discover our expertise</a>
          </div>
          <p class="hero-meta"><span>Government Affairs</span><span>Due Diligence</span><span>Market Entry</span><span>Investment Coordination</span></p>
        </div>
      </div>
    </section>

    <!-- 2. The challenge -->
    <section class="section section--white" aria-labelledby="defi-title">
      <div class="wrap">
        <div class="grid gap-12 lg:grid-cols-12">
          <div class="lg:col-span-6">
            <div class="section-head" style="margin-bottom:0">
              <span class="rule"></span>
              <p class="eyebrow">The Challenge</p>
              <h2 class="t-h2" id="defi-title">In the DRC, major investments require more than capital</h2>
            </div>
            <div class="prose-site mt-6">
              <p>They require credible counterparties, an informed institutional strategy and the ability to coordinate execution on the ground.</p>
            </div>
          </div>
          <div class="lg:col-span-6">
            <p class="t-h4">Before committing its capital, an international company needs to know:</p>
            <ul class="diamond-list mt-5">
              <li>who truly controls the asset;</li>
              <li>which institutions hold authority;</li>
              <li>whether its partners can honour their commitments;</li>
              <li>how national requirements fit with provincial realities.</li>
            </ul>
            <p class="prose-site mt-6">When these questions go unanswered, investments lose momentum: fragmented advice, repeated introductions, uncertain timelines and little visibility on real progress.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Four practices -->
    <section class="section section--ivory" aria-labelledby="poles-title">
      <div class="wrap">
        <div class="section-head">
          <span class="rule"></span>
          <p class="eyebrow">Our Expertise</p>
          <h2 class="t-h2" id="poles-title">One advisory relationship, four integrated areas of expertise</h2>
        </div>
        <div class="card-grid card-grid--4">
          <article class="card">
            <p class="card__num" aria-hidden="true">01</p>
            <h3 class="t-h3">Government affairs and institutional representation</h3>
            <p class="card__text">Engage with the institutions that shape your investment environment.</p>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('expertise.government-affairs') }}">Learn more <span class="arrow" aria-hidden="true">→</span><span class="sr-only"> about government affairs</span></a></p>
          </article>
          <article class="card">
            <p class="card__num" aria-hidden="true">02</p>
            <h3 class="t-h3">Business intelligence and due diligence</h3>
            <p class="card__text">Verify counterparty credibility before committing your capital.</p>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('expertise.due-diligence') }}">Learn more <span class="arrow" aria-hidden="true">→</span><span class="sr-only"> about due diligence</span></a></p>
          </article>
          <article class="card">
            <p class="card__num" aria-hidden="true">03</p>
            <h3 class="t-h3">Market entry and strategic partnerships</h3>
            <p class="card__text">Choose a credible entry route and the right partners.</p>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('expertise.market-entry') }}">Learn more <span class="arrow" aria-hidden="true">→</span><span class="sr-only"> about market entry</span></a></p>
          </article>
          <article class="card">
            <p class="card__num" aria-hidden="true">04</p>
            <h3 class="t-h3">Implementation coordination</h3>
            <p class="card__text">Bring all approved workstreams into a single plan, under the responsibility of a dedicated point of contact.</p>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('expertise.implementation-coordination') }}">Learn more <span class="arrow" aria-hidden="true">→</span><span class="sr-only"> about implementation coordination</span></a></p>
          </article>
        </div>
      </div>
    </section>

    <!-- 4. Sectors -->
    <section class="section section--white" aria-labelledby="secteurs-title">
      <div class="wrap">
        <div class="grid items-center gap-12 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <div class="section-head" style="margin-bottom:24px">
              <span class="rule"></span>
              <p class="eyebrow">Our Sectors</p>
              <h2 class="t-h2" id="secteurs-title">Mining at the core, an ecosystem around it</h2>
            </div>
            <div class="quote"><p>“A mine needs energy, transport and connectivity.”</p></div>
            <div class="prose-site mt-6">
              <p>Mining and critical minerals are our core market. Energy, infrastructure and logistics, as well as telecommunications and digital form the ecosystem that makes these projects possible.</p>
            </div>
            <p class="mt-6"><a class="link-arrow" href="{{ route('sectors') }}">View sectors <span class="arrow" aria-hidden="true">→</span></a></p>
          </div>
          <div class="lg:col-span-7">
            <svg viewBox="0 0 760 420" role="img" aria-labelledby="eco-title eco-desc" style="width:100%;height:auto;font-family:Manrope,'Segoe UI',system-ui,sans-serif">
  <title id="eco-title">Diagram of the sector ecosystem</title>
  <desc id="eco-desc">Mining and critical minerals are at the center, linked to three sectors: energy and electricity, infrastructure and logistics, telecommunications and digital. Each sector links to its section of the Sectors page.</desc>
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

    <!-- 5. A clear recommendation -->
    <section class="section section--ivory" aria-labelledby="reco-title">
      <div class="wrap">
        <div class="section-head">
          <span class="rule"></span>
          <p class="eyebrow">What You Get</p>
          <h2 class="t-h2" id="reco-title">A clear recommendation, before any commitment</h2>
          <p class="lead">We link your investment priorities to a concrete project assessment, institutional dialogue and the planning of your market entry.</p>
        </div>
        <ol class="scale" aria-label="The four possible outcomes of a recommendation">
  <li class="scale__step scale__step--main">
    <p class="scale__label">Proceed</p>
    <p class="scale__desc">The conditions are in place to commit.</p>
  </li>
  <li class="scale__step">
    <p class="scale__label">Proceed with conditions</p>
    <p class="scale__desc">Commitment is possible, on specific conditions.</p>
  </li>
  <li class="scale__step">
    <p class="scale__label">Deepen the analysis</p>
    <p class="scale__desc">Some points remain to be verified before deciding.</p>
  </li>
  <li class="scale__step">
    <p class="scale__label">Walk away</p>
    <p class="scale__desc">The risk exceeds what the project can justify.</p>
  </li>
</ol>

      </div>
    </section>

    <!-- 6. Solutions -->
    <section class="section section--white" aria-labelledby="solutions-title">
      <div class="wrap">
        <div class="section-head">
          <span class="rule"></span>
          <p class="eyebrow">Our Solutions</p>
          <h2 class="t-h2" id="solutions-title">Offerings tailored to every stage of your investment</h2>
        </div>
        <div class="card-grid card-grid--3">
          <article class="card">
            <svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z" />
</svg>
            <h3 class="t-h3">DRC investment readiness assessment</h3>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#readiness">Discover <span class="arrow" aria-hidden="true">→</span></a></p>
          </article>
          <article class="card">
            <svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
  <path d="m9 12 2 2 4-4" />
</svg>
            <h3 class="t-h3">Integrity review of a partner or project</h3>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#integrity-review">Discover <span class="arrow" aria-hidden="true">→</span></a></p>
          </article>
          <article class="card">
            <svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M10 18v-7" />
  <path d="M11.119 2.205a2 2 0 0 1 1.762 0l7.84 3.846A.5.5 0 0 1 20.5 7h-17a.5.5 0 0 1-.22-.949z" />
  <path d="M14 18v-7" />
  <path d="M18 18v-7" />
  <path d="M3 22h18" />
  <path d="M6 18v-7" />
</svg>
            <h3 class="t-h3">Outsourced government affairs unit <span style="font-weight:400">(Government Affairs Desk)</span></h3>
            <p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#gov-desk">Discover <span class="arrow" aria-hidden="true">→</span></a></p>
          </article>
        </div>
        <p class="mt-10"><a class="link-arrow" href="{{ route('solutions') }}">View our 7 solutions <span class="arrow" aria-hidden="true">→</span></a></p>
      </div>
    </section>

    <!-- 7. The founder -->
    <section class="section section--ivory" aria-labelledby="fondatrice-title">
      <div class="wrap">
        <div class="grid items-center gap-12 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <div class="portrait cut-corner" style="max-width:440px">
              <picture>
  <source type="image/avif" srcset="{{ asset('assets/img/photos/gerda-tshimbombo-480.avif') }} 480w, {{ asset('assets/img/photos/gerda-tshimbombo-960.avif') }} 960w" sizes="(min-width:1024px) 440px, 90vw">
  <source type="image/webp" srcset="{{ asset('assets/img/photos/gerda-tshimbombo-480.webp') }} 480w, {{ asset('assets/img/photos/gerda-tshimbombo-960.webp') }} 960w" sizes="(min-width:1024px) 440px, 90vw">
  <img src="{{ asset('assets/img/photos/gerda-tshimbombo-960.webp') }}" alt="Portrait of Gerda Tshimbombo, founder of Consilium Partners" width="960" height="1200" loading="lazy">
</picture>

            </div>
          </div>
          <div class="lg:col-span-7">
            <div class="section-head" style="margin-bottom:24px">
              <span class="rule"></span>
              <p class="eyebrow">The Founder</p>
              <h2 class="t-h2" id="fondatrice-title">Gerda Tshimbombo</h2>
            </div>
            <div class="prose-site">
              <p>A Congolese entrepreneur and strategic advisor, Gerda Tshimbombo combines business leadership, institutional governance and government affairs. Born in Kinshasa and raised in South Africa, she bridges the expectations of international companies and local realities.</p>
            </div>
            <p class="mt-8"><a class="link-arrow" href="{{ route('about') }}#founder">Discover the firm <span class="arrow" aria-hidden="true">→</span></a></p>
          </div>
        </div>
      </div>
    </section>

    <!-- 8. Integrity -->
    <section class="section section--white" aria-labelledby="integrite-title">
      <div class="wrap">
        <div class="infobox">
          <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="flex gap-4 lg:col-span-5">
              <svg class="icon infobox__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
  <path d="m9 12 2 2 4-4" />
</svg>
              <h2 class="t-h3" id="integrite-title">An independent and accountable engagement</h2>
            </div>
            <div class="lg:col-span-7">
              <ul class="diamond-list">
                <li>Written mandates and documented interactions.</li>
                <li>No irregular payments, access payments or facilitation payments.</li>
                <li>Conflict-of-interest review before any engagement.</li>
              </ul>
              <p class="mt-5"><a class="link-arrow" href="{{ route('about') }}#integrity">Our integrity framework <span class="arrow" aria-hidden="true">→</span></a></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 9. Call-to-action band -->
    <section class="cta-band facets on-dark" aria-labelledby="cta-title">
      <div class="wrap">
        <div class="cta-band__inner">
          <p class="eyebrow">Contact</p>
          <h2 class="t-h2" id="cta-title">An investment project in the DRC?</h2>
          <p class="cta-text">Let us discuss your objectives and the questions to resolve before committing your capital.</p>
          <a href="{{ route('contact') }}" class="btn btn-dark">Discuss your project</a>
        </div>
      </div>
    </section>


  </main>
@endsection
