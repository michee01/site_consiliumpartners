@extends('layouts.app')

@section('title', 'Contact | Consilium Partners')
@section('description', 'Tell us about your investment project in the DRC. All enquiries are treated confidentially.')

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
            <li aria-current="page">Contact</li>
          </ol>
        </nav>
        <div class="max-w-[820px]">
          <p class="eyebrow">Contact</p>
        </div>
      </div>
    </section>

    <section class="section section--white">
      <div class="wrap grid gap-12 lg:grid-cols-12">

        <!-- Form -->
        <div class="lg:col-span-7">
          <form id="contact-form" novalidate method="post" action="#"
                data-msg-required="This field is required."
                data-msg-email="Enter a valid email address, for example name@company.com."
                data-msg-tel="Enter a valid number with the international dialling code, for example +243 …"
                data-msg-min="Your message is too short: 20 characters minimum."
                data-msg-consent="You must agree to the processing of your data to submit your enquiry.">

            <div class="field">
              <label class="field-label" for="name">Full name <span class="req">(required)</span></label>
              <input class="input" type="text" id="name" name="name" required autocomplete="name" maxlength="120" aria-describedby="err-name">
              <p class="field-error" id="err-name" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="role">Job title <span class="opt">(optional)</span></label>
              <input class="input" type="text" id="role" name="role" autocomplete="organization-title" maxlength="120" placeholder="E.g. Business Development Director">
            </div>

            <div class="field">
              <label class="field-label" for="company">Company <span class="req">(required)</span></label>
              <input class="input" type="text" id="company" name="company" required autocomplete="organization" maxlength="160" aria-describedby="err-company">
              <p class="field-error" id="err-company" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="country">Country <span class="req">(required)</span></label>
              <select class="input" id="country" name="country" required autocomplete="country-name" aria-describedby="err-country">
                <option value="">Select a country</option>
<option value="République démocratique du Congo">Democratic Republic of the Congo</option>
<option value="Afrique du Sud">South Africa</option>
<option value="Albanie">Albania</option>
<option value="Algérie">Algeria</option>
<option value="Allemagne">Germany</option>
<option value="Angola">Angola</option>
<option value="Arabie saoudite">Saudi Arabia</option>
<option value="Argentine">Argentina</option>
<option value="Australie">Australia</option>
<option value="Autriche">Austria</option>
<option value="Belgique">Belgium</option>
<option value="Bénin">Benin</option>
<option value="Botswana">Botswana</option>
<option value="Brésil">Brazil</option>
<option value="Burkina Faso">Burkina Faso</option>
<option value="Burundi">Burundi</option>
<option value="Cameroun">Cameroon</option>
<option value="Canada">Canada</option>
<option value="Chine">China</option>
<option value="Congo (Brazzaville)">Congo (Brazzaville)</option>
<option value="Corée du Sud">South Korea</option>
<option value="Côte d’Ivoire">Côte d’Ivoire</option>
<option value="Danemark">Denmark</option>
<option value="Égypte">Egypt</option>
<option value="Émirats arabes unis">United Arab Emirates</option>
<option value="Espagne">Spain</option>
<option value="Estonie">Estonia</option>
<option value="États-Unis">United States</option>
<option value="Éthiopie">Ethiopia</option>
<option value="Finlande">Finland</option>
<option value="France">France</option>
<option value="Gabon">Gabon</option>
<option value="Ghana">Ghana</option>
<option value="Grèce">Greece</option>
<option value="Guinée">Guinea</option>
<option value="Inde">India</option>
<option value="Indonésie">Indonesia</option>
<option value="Irlande">Ireland</option>
<option value="Israël">Israel</option>
<option value="Italie">Italy</option>
<option value="Japon">Japan</option>
<option value="Kenya">Kenya</option>
<option value="Koweït">Kuwait</option>
<option value="Liban">Lebanon</option>
<option value="Luxembourg">Luxembourg</option>
<option value="Madagascar">Madagascar</option>
<option value="Mali">Mali</option>
<option value="Malte">Malta</option>
<option value="Maroc">Morocco</option>
<option value="Maurice">Mauritius</option>
<option value="Mauritanie">Mauritania</option>
<option value="Mexique">Mexico</option>
<option value="Mozambique">Mozambique</option>
<option value="Namibie">Namibia</option>
<option value="Niger">Niger</option>
<option value="Nigeria">Nigeria</option>
<option value="Norvège">Norway</option>
<option value="Nouvelle-Zélande">New Zealand</option>
<option value="Ouganda">Uganda</option>
<option value="Pays-Bas">Netherlands</option>
<option value="Pologne">Poland</option>
<option value="Portugal">Portugal</option>
<option value="Qatar">Qatar</option>
<option value="République centrafricaine">Central African Republic</option>
<option value="Royaume-Uni">United Kingdom</option>
<option value="Rwanda">Rwanda</option>
<option value="Sénégal">Senegal</option>
<option value="Singapour">Singapore</option>
<option value="Suède">Sweden</option>
<option value="Suisse">Switzerland</option>
<option value="Tanzanie">Tanzania</option>
<option value="Tchad">Chad</option>
<option value="Togo">Togo</option>
<option value="Tunisie">Tunisia</option>
<option value="Turquie">Turkey</option>
<option value="Zambie">Zambia</option>
<option value="Zimbabwe">Zimbabwe</option>
<option value="Autre pays">Other country</option>

              </select>
              <p class="field-error" id="err-country" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="email">Work email <span class="req">(required)</span></label>
              <input class="input" type="email" id="email" name="email" required autocomplete="email" maxlength="160" aria-describedby="err-email">
              <p class="field-error" id="err-email" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="phone">Phone / WhatsApp <span class="opt">(optional)</span></label>
              <input class="input" type="tel" id="phone" name="phone" autocomplete="tel" maxlength="30" placeholder="+243 …" aria-describedby="err-phone">
              <p class="field-error" id="err-phone" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="sector">Sector <span class="req">(required)</span></label>
              <select class="input" id="sector" name="sector" required aria-describedby="err-sector">
                <option value="">Select a sector</option>
                <option value="mining">Mining and critical minerals</option>
                <option value="energy">Energy</option>
                <option value="infrastructure">Infrastructure and logistics</option>
                <option value="digital">Telecommunications and digital</option>
                <option value="other">Other</option>
              </select>
              <p class="field-error" id="err-sector" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="need">Your need <span class="req">(required)</span></label>
              <select class="input" id="need" name="need" required aria-describedby="err-need">
                <option value="">Select a need</option>
                <optgroup label="Expertise">
                  <option value="government-affairs">Government affairs and institutional representation</option>
                  <option value="due-diligence">Business intelligence and due diligence</option>
                  <option value="market-entry">Market entry and strategic partnerships</option>
                  <option value="implementation-coordination">Implementation coordination</option>
                </optgroup>
                <optgroup label="Solutions">
                  <option value="readiness">DRC investment readiness assessment</option>
                  <option value="integrity-review">Partner or project integrity review</option>
                  <option value="gov-desk">Government Affairs Desk</option>
                  <option value="implementation">Investment implementation coordination</option>
                  <option value="establishment">DRC establishment programme</option>
                  <option value="executive-mission">Executive investment mission</option>
                  <option value="communications">Strategic communications and stakeholder engagement</option>
                </optgroup>
                <option value="unsure">I am not sure yet</option>
              </select>
              <p class="field-error" id="err-need" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="field">
              <label class="field-label" for="stage">Project stage <span class="opt">(optional)</span></label>
              <select class="input" id="stage" name="stage">
                <option value="">Select a stage</option>
                <option value="exploration">Exploration</option>
                <option value="evaluation">Assessing an opportunity</option>
                <option value="approved">Approved project</option>
                <option value="operating">Operations under way</option>
              </select>
            </div>

            <div class="field">
              <label class="field-label" for="message">Message <span class="req">(required)</span></label>
              <textarea class="input" id="message" name="message" required minlength="20" maxlength="3000" aria-describedby="message-hint err-message"></textarea>
              <p class="field-hint" id="message-hint"><span id="message-count">0</span> / 3,000 characters (20 minimum)</p>
              <p class="field-error" id="err-message" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <!-- Anti-bot (honeypot): hidden from humans -->
            <div class="hp" aria-hidden="true">
              <label for="website">Do not fill in this field</label>
              <input type="text" id="website" name="website" class="hp-input" tabindex="-1" autocomplete="off">
            </div>

            <div class="field" style="margin-top:28px">
              <div class="check">
                <input type="checkbox" id="consent" name="consent" required aria-describedby="err-consent">
                <label for="consent">I agree that my data may be used to process my enquiry, in accordance with the <a class="link-inline" href="{{ route('privacy-policy') }}">privacy policy</a>. <span class="req" style="color:var(--color-slate)">(required)</span></label>
              </div>
              <p class="field-error" id="err-consent" hidden><svg class="icon" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <line x1="12" x2="12" y1="8" y2="12" />
  <line x1="12" x2="12.01" y1="16" y2="16" />
</svg><span></span></p>
            </div>

            <div class="mt-8">
              <button type="submit" class="btn btn-primary">Send my enquiry</button>
              <p class="small mt-4" style="color:var(--color-slate)">The information you provide is treated confidentially.</p>
            </div>

            <div class="form-status form-status--ok" id="form-ok" role="status" tabindex="-1" hidden>
              <p><strong>Thank you, your enquiry has been sent.</strong></p>
              <p class="small mt-1" style="color:var(--color-slate)">Test version: the form validates the fields but does not send anything for now.</p>
            </div>
          </form>
        </div>

        <!-- Contact details -->
        <aside class="lg:col-span-5" aria-label="Contact details">
          <div class="section--ivory p-8" style="border-radius:var(--radius-md)">
            <h2 class="t-h3">Get in touch</h2>
            <ul class="mt-6 grid gap-5" style="list-style:none;margin:0;padding:0">
              <li class="flex gap-3"><svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
  <circle cx="12" cy="10" r="3" />
</svg><div><p class="t-h4" style="font-size:15px">Address</p><p>76 Avenue de la Justice, 1st floor</p><p>Gombe, Kinshasa, DRC</p></div></li>
              <li class="flex gap-3"><svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />
  <rect x="2" y="4" rx="2" />
</svg><div><p class="t-h4" style="font-size:15px">Email</p><p class="small"><a href="mailto:contact@consiliumpartners.com">contact@consiliumpartners.com</a></p></div></li>
              <li class="flex gap-3"><svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
</svg><div><p class="t-h4" style="font-size:15px">Phone / WhatsApp</p><p class="small"><a href="tel:+243850167469">+243 850167469</a></p><!-- "Message on WhatsApp" button: wa.me link once the number is received --></div></li>
              <li class="flex gap-3"><svg class="icon icon-malachite" aria-hidden="true" focusable="false"
 
  xmlns="http://www.w3.org/2000/svg"
 
 
  viewBox="0 0 24 24"
  fill="none"
  stroke="currentColor"
  stroke-width="1.5"
  stroke-linecap="square"
  stroke-linejoin="miter"
>
  <circle cx="12" cy="12" r="10" />
  <path d="M12 6v6l4 2" />
</svg><div><p class="t-h4" style="font-size:15px">Opening hours</p><p class="small"><span class="todo">TO BE COMPLETED (optional)</span></p></div></li>
            </ul>
          </div>
          <div class="infobox mt-6">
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
                <p class="mt-2">Information is handled on a need-to-know basis, under agreed confidentiality arrangements.</p>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </section>

  </main>
@endsection
