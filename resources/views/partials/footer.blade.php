  <footer class="site-footer on-dark">
    <div class="wrap" style="padding-top:64px;padding-bottom:40px">
      <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
        <div>
          <a href="{{ route('home') }}" class="logo-link" aria-label="Consilium Partners — Home">
            <img src="{{ asset('assets/img/logo/consilium-logo-horizontal-inverse-transparent.svg') }}" alt="" width="157" height="58">
          </a>
          <p class="mt-4 small" style="color:rgba(245,241,232,.8);max-width:280px">Strategic advisory to invest and succeed sustainably in the Democratic Republic of the Congo.</p>
        </div>
        <div>
          <p class="footer-title">The Firm</p>
          <ul class="footer-list">
            <li><a href="{{ route('about') }}#mission">Our Mission</a></li>
            <li><a href="{{ route('about') }}#founder">The Founder</a></li>
            <li><a href="{{ route('about') }}#approach">Our Approach</a></li>
            <li><a href="{{ route('about') }}#integrity">Integrity</a></li>
            <li><a href="{{ route('solutions') }}">Solutions</a></li>
          </ul>
        </div>
        <div>
          <p class="footer-title">Expertise</p>
          <ul class="footer-list">
            <li><a href="{{ route('expertise.government-affairs') }}">Government Affairs</a></li>
            <li><a href="{{ route('expertise.due-diligence') }}">Due Diligence</a></li>
            <li><a href="{{ route('expertise.market-entry') }}">Market Entry</a></li>
            <li><a href="{{ route('expertise.implementation-coordination') }}">Implementation Coordination</a></li>
          </ul>
        </div>
        <div>
          <p class="footer-title">Contact</p>
          <ul class="footer-list">
            <li>76 Avenue de la Justice, 1st floor<br>Gombe, Kinshasa, DRC</li>
            <li><a href="mailto:contact@consiliumpartners.com">contact@consiliumpartners.com</a></li>
            <li><a href="tel:+243850167469">+243 850167469</a></li>
            <li><a href="{{ route('contact') }}">Discuss your project →</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-legal">
      <div class="wrap flex flex-col gap-3 py-6 md:flex-row md:items-center md:justify-between">
        <p>© <span data-year>2026</span> Consilium Partners SASU</p>
        <ul class="flex flex-wrap gap-x-6 gap-y-2" style="list-style:none;margin:0;padding:0">
          <li><a href="{{ route('legal-notice') }}">Legal Notice</a></li>
          <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
          <!-- Language selector placeholder (enabled after translation) -->
        </ul>
      </div>
    </div>
  </footer>
