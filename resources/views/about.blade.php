@extends('layouts.app')

@section('title', 'The Firm | Consilium Partners')
@section('description', 'Strategic advisory firm based in Kinshasa, founded by Gerda Tshimbombo, serving international companies investing in the DRC.')
@section('nav', 'about')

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
    <!-- 1. Page header -->
    <section class="page-head">
      <div class="wrap">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <ol>
            <li><a href="{{ route('home') }}">Home</a></li>
            <li aria-current="page">The Firm</li>
          </ol>
        </nav>
        <div class="max-w-[820px]">
          <p class="eyebrow">The Firm</p>
          <h1 class="t-h1">A Congolese firm serving international investment</h1>
          <p class="lead">Consilium Partners brings together the expertise needed to help international companies assess opportunities, navigate institutions, build credible partnerships and establish effective operations in the DRC.</p>
        </div>
      </div>
    </section>

    <!-- 2. Our mission -->
    <section class="section section--white" id="mission" aria-labelledby="mission-title">
      <div class="wrap">
        <div class="section-head">
          <span class="rule"></span>
          <p class="eyebrow">Our Mission</p>
          <h2 class="t-h2" id="mission-title">Our Mission</h2>
        </div>
        <div class="quote max-w-[820px]"><p>To help international companies make better investment decisions and carry out commercially sound projects that create lasting value in the DRC.</p></div>

        <div class="mt-16 grid gap-12 lg:grid-cols-12">
          <div class="lg:col-span-6">
            <h3 class="t-h3">From bilateral ambition to commercial execution</h3>
            <div class="prose-site mt-4">
              <p>Bilateral partnerships and international interest in critical minerals can create opportunities. Turning them into a viable project requires assessing the opportunity, verifying counterparties and understanding the institutional and commercial conditions of execution.</p>
              <p>Announcements, project eligibility, financing and formal approvals are assessed separately.</p>
            </div>
          </div>
          <div class="lg:col-span-6">
            <h3 class="t-h3">Our Clients</h3>
            <ul class="diamond-list mt-4 sm:columns-2 sm:gap-8">
              <li style="break-inside:avoid">Mining operators and developers</li>
              <li style="break-inside:avoid">Buyers and processors of strategic minerals</li>
              <li style="break-inside:avoid">Investment funds</li>
              <li style="break-inside:avoid">Equipment suppliers and engineering firms</li>
              <li style="break-inside:avoid">Power producers</li>
              <li style="break-inside:avoid">Infrastructure developers</li>
              <li style="break-inside:avoid">Logistics operators</li>
              <li style="break-inside:avoid">Telecommunications and digital infrastructure companies</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. The founder -->
    <section class="section section--ivory" id="founder" aria-labelledby="founder-title">
      <div class="wrap">
        <div class="grid gap-12 lg:grid-cols-12">
          <div class="lg:col-span-5">
            <div class="portrait" style="max-width:440px">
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
              <h2 class="t-h2" id="founder-title">Gerda Tshimbombo</h2>
            </div>
            <div class="prose-site">
              <p>Gerda Tshimbombo is a Congolese entrepreneur and strategic advisor whose experience combines business leadership, institutional governance and government affairs. Born in Kinshasa and raised in South Africa, she brings together deep Congolese roots and an international outlook. Fully bilingual in French and English, she bridges the expectations of international companies and local realities.</p>
              <p>Her background spans entrepreneurship, business development, strategic communications and partnership coordination. Having founded and run companies, she understands the practical demands of setting up operations. Her strength lies in combining institutional knowledge with commercial judgment.</p>
            </div>
            <div class="quote mt-8 max-w-[680px]">
              <p>“My ambition: to build a Congolese firm recognized for the quality of its judgment, the credibility of its relationships and its ability to coordinate project implementation on the ground.”</p>            </div>
            <h3 class="t-h3 mt-10">Commitments</h3>
            <div class="prose-site mt-3">
              <p>Women's leadership, opportunities for young people and community development. She is convinced that a successful investment must create commercial value while strengthening local businesses and offering concrete opportunities to Congolese people.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Our approach -->
    <section class="section section--white" id="approach" aria-labelledby="approach-title">
      <div class="wrap">
        <div class="section-head section-head--wide">
          <span class="rule"></span>
          <p class="eyebrow">Our Approach</p>
          <h2 class="t-h2" id="approach-title">A coordinated advisory relationship</h2>
          <p class="lead">Each engagement is built around the client's commercial objectives, the stage of its investment and its operating environment. A dedicated point of contact brings together the expertise of the four practices and ensures continuity, from initial assessment to local execution.</p>
        </div>

        <div class="card-grid card-grid--3" style="margin-bottom:64px">
          <div class="card" style="cursor:default">
            <svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m21 21-4.34-4.34" />
  <circle cx="11" cy="11" r="8" />
</svg>
            <h3 class="t-h3">Informed analysis</h3>
          </div>
          <div class="card" style="cursor:default">
            <svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m11 17 2 2a1 1 0 1 0 3-3" />
  <path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
  <path d="m21 3 1 11h-2" />
  <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
  <path d="M3 4h8" />
</svg>
            <h3 class="t-h3">Carefully prepared engagement</h3>
          </div>
          <div class="card" style="cursor:default">
            <svg class="icon card__icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
  <path d="M21 3v5h-5" />
  <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
  <path d="M8 16H3v5" />
</svg>
            <h3 class="t-h3">Constant follow-through</h3>
          </div>
        </div>

        <div class="grid gap-12 lg:grid-cols-2">
          <div>
            <h3 class="t-h3">How We Engage</h3>
            <ul class="diamond-list mt-4">
              <li>Targeted advisory assignments</li>
              <li>Ongoing representation contracts</li>
              <li>Investment coordination mandates</li>
            </ul>
          </div>
          <div>
            <h3 class="t-h3">A single point of contact, clearly defined specialist responsibilities</h3>
            <div class="prose-site mt-4">
              <p>The firm leads institutional engagement, commercial intelligence and coordination. Legal, tax, technical and environmental assignments remain with qualified providers. The client approves appointments, expenditures and major commitments.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 5. Integrity and independence -->
    <section class="section section--mist" id="integrity" aria-labelledby="integrity-title">
      <div class="wrap">
        <div class="section-head">
          <span class="rule"></span>
          <p class="eyebrow">Integrity</p>
          <h2 class="t-h2" id="integrity-title">An independent and accountable engagement</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-2">
          <div class="infobox">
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
  <path d="M12 3v18" />
  <path d="m19 8 3 8a5 5 0 0 1-6 0zV7" />
  <path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1" />
  <path d="m5 8 3 8a5 5 0 0 1-6 0zV7" />
  <path d="M7 21h10" />
</svg>
              <div>
                <h3 class="t-h4">Conflicts of Interest</h3>
                <p class="mt-2">Before any engagement, public functions, political exposure, interests and competing mandates are declared and assessed. Conflicted individuals are excluded from the assignment, and an independent review determines whether the firm may accept the mandate.</p>
              </div>
            </div>
          </div>
          <div class="infobox">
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
  <path d="M4.929 4.929 19.07 19.071" />
</svg>
              <div>
                <h3 class="t-h4">No Irregular Payments</h3>
                <p class="mt-2">Irregular payments, payments to obtain access, facilitation payments and the use of confidential government information are prohibited.</p>
              </div>
            </div>
          </div>
          <div class="infobox">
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
  <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
  <circle cx="12" cy="12" r="3" />
</svg>
              <div>
                <h3 class="t-h4">Transparency</h3>
                <p class="mt-2">Written mandates, transparent invoicing, approved expenditures, documented interactions. Legal obligations are reviewed with qualified counsel.</p>
              </div>
            </div>
          </div>
          <div class="infobox">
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
  <rect x="3" y="11" rx="2" ry="2" />
  <path d="M7 11V7a5 5 0 0 1 10 0v4" />
</svg>
              <div>
                <h3 class="t-h4">Confidentiality</h3>
                <p class="mt-2">Information is shared only with those who need it, according to agreed rules. Specialist providers and their responsibilities are disclosed to the client.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. Call-to-action band -->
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
