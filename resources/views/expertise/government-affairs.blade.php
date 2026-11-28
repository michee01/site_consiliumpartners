@extends('layouts.app')

@section('title', 'Public Affairs and Institutional Representation | Consilium Partners')
@section('description', 'Government relations, authorized institutional representation, strategic communication and regulatory monitoring to invest in the DRC.')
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
            <li aria-current="page">Public Affairs</li>
          </ol>
        </nav>
        <div class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-7">
            <p class="eyebrow">Expertise · 01</p>
            <h1 class="t-h1">Public Affairs and Institutional Representation</h1>
            <p class="lead">Engage with the institutions that shape your investment environment. Every initiative is tied to a defined commercial objective and a clear understanding of public priorities.</p>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-8">Discuss your project</a>
          </div>
          <div class="lg:col-span-5"><div class="photo-slot ratio-32">Photo to be provided</div></div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="faisons-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">What we do</p><h2 class="t-h2" id="faisons-title">Six areas of intervention</h2></div>
        <div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Government relations and strategic lobbying</h3>
            <div class="lg:col-span-7 lg:col-start-6">
              <ul class="diamond-list">
                <li>Map national and provincial mandates, decision-making channels, ministries, regulators, public agencies and state-owned enterprises.</li>
                <li>Design engagement strategies for market entry, project development and major regulatory obstacles.</li>
                <li>Prepare data-driven positions, consultation submissions and arguments on the contribution of investment.</li>
                <li>Support transparent sector dialogue and coalitions around shared concerns.</li>
              </ul>
            </div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Authorized institutional representation</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6"><p>Under a written mandate, a consistent local institutional presence: meeting preparation, coordination of approved correspondence, participation in agreed discussions, follow-up of files and commitments. Every interaction has clear objectives and is reported on.</p></div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Strategic communication and reputation</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6">
              <p>Institutional communication strategies, key messages, media relations, press kits, speaking preparation, coordination of events and visits; media monitoring and perception analysis; crisis communication preparedness.</p>
              <p>Public commitments are verified before they are communicated, and external documents are subject to client approval.</p>
            </div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Negotiation support</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6"><p>Analysis of interests, positions and negotiation scenarios; facilitation of authorized discussions; follow-up of protocols and commitments, in coordination with legal and technical advisers. We do not sign any agreement and never bind the client without specific written authorization.</p></div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Provincial and local engagement</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6"><p>Connect national objectives to provincial and local priorities through stakeholder mapping and dialogue with authorities, economic actors, federations and professional associations. Community consultation and environmental and social obligations remain the client's responsibility, supported by specialists.</p></div>
          </div>
          <div class="sub-block grid gap-4 lg:grid-cols-12 lg:gap-8">
            <h3 class="t-h3 lg:col-span-4">Policy and regulatory monitoring</h3>
            <div class="prose-site lg:col-span-7 lg:col-start-6">
              <p>Tracking of policy developments, institutional responsibilities and national or provincial priorities. Our briefings explain the commercial implications and the proposed response.</p>
              <p>For ongoing mandates: periodic briefings, agreed urgent alerts and information on US–DRC investment initiatives. Announcements are distinguished from verified milestones.</p>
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
              <li>Stakeholder mapping</li>
              <li>Engagement plan</li>
              <li>Meeting preparation briefs</li>
              <li>Action register (owners, pending decisions, next steps)</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="obtenez-title">
      <div class="wrap">
        <div class="max-w-[820px]">
          <span class="rule"></span>
          <p class="eyebrow">What you get</p>
          <h2 class="t-h2 mt-2" id="obtenez-title">Know who needs to act, how to present your investment project and how to sustain engagement between visits by your leadership.</h2>
        </div>
        <div class="infobox mt-12 max-w-[820px]">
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
              <p class="mt-2">Representation is limited to the agreed mandate. Legal representation and signing authority require separate authorization. Formal approvals remain the responsibility of the competent institutions.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--ivory" aria-labelledby="liees-title">
      <div class="wrap">
        <div class="section-head"><span class="rule"></span><p class="eyebrow">Related solutions</p><h2 class="t-h2" id="liees-title">Offerings built on this practice</h2></div>
        <div class="card-grid card-grid--3">
          <article class="card"><h3 class="t-h3">Government Affairs Desk</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#gov-desk">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
          <article class="card"><h3 class="t-h3">Strategic communication and stakeholder dialogue</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#communications">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
          <article class="card"><h3 class="t-h3">Executive investment mission</h3><p class="card__foot"><a class="link-arrow stretched" href="{{ route('solutions') }}#executive-mission">View the solution <span class="arrow" aria-hidden="true">→</span></a></p></article>
        </div>
      </div>
    </section>

    <section class="section section--white" aria-labelledby="autres-title">
      <div class="wrap">
        <h2 class="t-h3" id="autres-title">Other expertise</h2>
        <ul class="diamond-list mt-6">
          <li><a class="link-inline" href="{{ route('expertise.due-diligence') }}">Business Intelligence and Due Diligence</a></li>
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
