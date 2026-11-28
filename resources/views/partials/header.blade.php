@php($active = trim($__env->yieldContent('nav')))
@php($over = trim($__env->yieldContent('header_over')) === 'true')
  <header class="site-header{{ $over ? ' site-header--over is-top' : ' ' }}" id="site-header">
    <div class="wrap">
      <div class="site-header__bar">
        <a href="{{ route('home') }}" class="logo-link" aria-label="Consilium Partners — Home">
          <img class="logo--color" src="{{ asset('assets/img/logo/consilium-logo-horizontal-couleur.svg') }}" alt="Consilium Partners" width="157" height="58">
          <img class="logo--inverse" src="{{ asset('assets/img/logo/consilium-logo-horizontal-inverse-transparent.svg') }}" alt="" width="157" height="58">
        </a>

        <nav aria-label="Main navigation">
          <ul class="nav-list">
            <li class="nav-item" data-dropdown>
              <a class="nav-link" href="{{ route('about') }}" data-nav="about" {!! $active === 'about' ? 'aria-current="page"' : '' !!}>The Firm</a>
              <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="sub-about" aria-label="Show The Firm submenu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m6 9 6 6 6-6" />
</svg></button>
              <ul class="submenu" id="sub-about">
                <li><a href="{{ route('about') }}#mission">Our Mission</a></li>
                <li><a href="{{ route('about') }}#founder">The Founder</a></li>
                <li><a href="{{ route('about') }}#approach">Our Approach</a></li>
                <li><a href="{{ route('about') }}#integrity">Integrity</a></li>
              </ul>
            </li>
            <li class="nav-item" data-dropdown>
              <a class="nav-link" href="{{ route('expertise') }}" data-nav="expertise" {!! $active === 'expertise' ? 'aria-current="page"' : '' !!}>Expertise</a>
              <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="sub-expertise" aria-label="Show Expertise submenu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m6 9 6 6 6-6" />
</svg></button>
              <ul class="submenu" id="sub-expertise">
                <li><a href="{{ route('expertise.government-affairs') }}">Government Affairs</a></li>
                <li><a href="{{ route('expertise.due-diligence') }}">Due Diligence</a></li>
                <li><a href="{{ route('expertise.market-entry') }}">Market Entry</a></li>
                <li><a href="{{ route('expertise.implementation-coordination') }}">Implementation Coordination</a></li>
              </ul>
            </li>
            <li class="nav-item" data-dropdown>
              <a class="nav-link" href="{{ route('sectors') }}" data-nav="sectors" {!! $active === 'sectors' ? 'aria-current="page"' : '' !!}>Sectors</a>
              <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="sub-sectors" aria-label="Show Sectors submenu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m6 9 6 6 6-6" />
</svg></button>
              <ul class="submenu" id="sub-sectors">
                <li><a href="{{ route('sectors') }}#mining">Mining</a></li>
                <li><a href="{{ route('sectors') }}#energy">Energy</a></li>
                <li><a href="{{ route('sectors') }}#infrastructure">Infrastructure &amp; Logistics</a></li>
                <li><a href="{{ route('sectors') }}#digital">Telecoms &amp; Digital</a></li>
              </ul>
            </li>
            <li class="nav-item"><a class="nav-link" href="{{ route('solutions') }}" data-nav="solutions" {!! $active === 'solutions' ? 'aria-current="page"' : '' !!}>Solutions</a></li>
          </ul>
        </nav>

        <div class="flex items-center gap-2">
          <a href="{{ route('contact') }}" class="btn btn-primary header-cta">Discuss your project</a>
          <button type="button" class="menu-button" id="menu-open" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M4 5h16" />
  <path d="M4 12h16" />
  <path d="M4 19h16" />
</svg></button>
        </div>
      </div>
    </div>
  </header>

  <div class="mobile-menu on-dark" id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu" hidden>
    <div class="mobile-menu__top">
      <a href="{{ route('home') }}" class="logo-link" aria-label="Consilium Partners — Home">
        <img src="{{ asset('assets/img/logo/consilium-logo-horizontal-inverse-transparent.svg') }}" alt="" width="157" height="58">
      </a>
      <button type="button" class="mobile-menu__close" id="menu-close" aria-label="Close menu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg></button>
    </div>
    <nav aria-label="Mobile navigation">
      <ul>
        <li>
          <div class="mm-row">
            <a class="mm-link" href="{{ route('about') }}">The Firm</a>
            <button type="button" class="mm-toggle" aria-expanded="false" aria-controls="mm-about" aria-label="Show The Firm submenu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m6 9 6 6 6-6" />
</svg></button>
          </div>
          <div class="mm-sub" id="mm-about" hidden>
            <a href="{{ route('about') }}#mission">Our Mission</a>
            <a href="{{ route('about') }}#founder">The Founder</a>
            <a href="{{ route('about') }}#approach">Our Approach</a>
            <a href="{{ route('about') }}#integrity">Integrity</a>
          </div>
        </li>
        <li>
          <div class="mm-row">
            <a class="mm-link" href="{{ route('expertise') }}">Expertise</a>
            <button type="button" class="mm-toggle" aria-expanded="false" aria-controls="mm-expertise" aria-label="Show Expertise submenu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m6 9 6 6 6-6" />
</svg></button>
          </div>
          <div class="mm-sub" id="mm-expertise" hidden>
            <a href="{{ route('expertise.government-affairs') }}">Government Affairs</a>
            <a href="{{ route('expertise.due-diligence') }}">Due Diligence</a>
            <a href="{{ route('expertise.market-entry') }}">Market Entry</a>
            <a href="{{ route('expertise.implementation-coordination') }}">Implementation Coordination</a>
          </div>
        </li>
        <li>
          <div class="mm-row">
            <a class="mm-link" href="{{ route('sectors') }}">Sectors</a>
            <button type="button" class="mm-toggle" aria-expanded="false" aria-controls="mm-sectors" aria-label="Show Sectors submenu"><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m6 9 6 6 6-6" />
</svg></button>
          </div>
          <div class="mm-sub" id="mm-sectors" hidden>
            <a href="{{ route('sectors') }}#mining">Mining</a>
            <a href="{{ route('sectors') }}#energy">Energy</a>
            <a href="{{ route('sectors') }}#infrastructure">Infrastructure &amp; Logistics</a>
            <a href="{{ route('sectors') }}#digital">Telecoms &amp; Digital</a>
          </div>
        </li>
        <li><div class="mm-row"><a class="mm-link" href="{{ route('solutions') }}">Solutions</a></div></li>
      </ul>
    </nav>
    <a href="{{ route('contact') }}" class="btn btn-dark mt-8 w-full">Discuss your project</a>
  </div>
  <!-- HEADER END -->
