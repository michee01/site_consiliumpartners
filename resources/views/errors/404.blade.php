@extends('layouts.app')

@section('title', 'Page Not Found | Consilium Partners')
@section('description', 'The page you are looking for does not exist or has been moved.')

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
    <section class="section section--ivory">
      <div class="wrap">
        <div class="grid items-center gap-10 lg:grid-cols-12">
          <div class="lg:col-span-8">
            <p class="eyebrow">Error 404</p>
            <h1 class="t-h1 mt-2">Page not found</h1>
            <p class="lead mt-4">The page you are looking for does not exist or has been moved.</p>
            <div class="mt-8 flex flex-col gap-4 sm:flex-row">
              <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
              <a href="{{ route('expertise') }}" class="btn btn-secondary">Our Expertise</a>
              <a href="{{ route('contact') }}" class="btn btn-secondary">Contact us</a>
            </div>
          </div>
          <div class="hidden lg:col-span-4 lg:block" aria-hidden="true">
            <img src="{{ asset('assets/img/logo/consilium-symbole-couleur.svg') }}" alt="" width="200" height="200" style="opacity:.35;margin-left:auto">
          </div>
        </div>
      </div>
    </section>

  </main>
@endsection
