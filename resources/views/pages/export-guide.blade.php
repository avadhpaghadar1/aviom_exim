@extends('layouts.app')

@section('title', 'Exporting from India | Aviom Exim')
@section('meta_description', 'A practical overview of export planning from India: product classification, IEC, product-specific compliance, shipment documents and official resources.')

@section('content')
    <main class="trade-page">
        <section class="guide-hero">
            <div class="shell guide-hero-inner reveal">
                <span class="eyebrow">Trade guide · Exporting from India</span>
                <h1>A clearer starting point for your export journey.</h1>
                <p>Exporting connects Indian products with buyers around the world. Start with the product and destination, then verify the requirements that apply to that specific shipment.</p>
                <a class="button" href="{{ route('home') }}#contact">
                    Discuss an export enquiry
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="guide-hero-decoration" aria-hidden="true"></div>
            </div>
        </section>

        <section class="guide-section">
            <div class="shell">
                <div class="guide-heading reveal">
                    <span class="eyebrow">A practical sequence</span>
                    <h2>Plan the shipment before you quote.</h2>
                    <p>Export requirements vary by product, destination, and current policy. Use these checkpoints to structure a conversation with your buyer and the relevant authorities.</p>
                </div>
                <div class="guide-steps">
                    <article class="guide-step reveal">
                        <span class="guide-step-number">01</span>
                        <h3>Define the product</h3>
                        <p>Agree on the product description, grade or material, quantity, packaging, intended use, and delivery destination.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">02</span>
                        <h3>Check classification and policy</h3>
                        <p>Identify the applicable ITC (HS) classification. Check the current export policy for restrictions, conditions, or product-specific requirements before confirming availability.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">03</span>
                        <h3>Confirm registrations</h3>
                        <p>DGFT states that an IEC is required for most goods exports, subject to specified exceptions. Check DGFT’s current guidance and whether a product-board registration applies.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">04</span>
                        <h3>Prepare for destination rules</h3>
                        <p>Ask the buyer about their market’s labelling, safety, inspection, packaging, and import-permit requirements. Food and agricultural products may need additional checks.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">05</span>
                        <h3>Coordinate documents and dispatch</h3>
                        <p>Agree the sale terms and payment arrangements, then coordinate applicable invoices, packing details, certificates, customs filings, and transport documents with qualified service providers.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="guide-section guide-section-tint">
            <div class="shell guide-columns">
                <div class="guide-copy reveal">
                    <span class="eyebrow">Build a useful enquiry</span>
                    <h2>Details that help move a trade conversation forward.</h2>
                    <p>A complete first enquiry can help both sides assess the opportunity. Share the information that is available; confirm commercial and regulatory details before making commitments.</p>
                    <ul class="guide-checklist">
                        <li>Product name, specification, grade, or material</li>
                        <li>Estimated quantity and expected order frequency</li>
                        <li>Packaging, labelling, and quality requirements</li>
                        <li>Destination country, port, or delivery location</li>
                        <li>Requested certificates or buyer-side import conditions</li>
                        <li>Preferred timeline and proposed delivery terms</li>
                    </ul>
                </div>
                <aside class="guide-note reveal">
                    <span class="guide-note-icon">IN</span>
                    <h3>Product rules are not one-size-fits-all.</h3>
                    <p>Do not rely on a general checklist as confirmation that a particular product can be exported. Verify the current ITC (HS) policy and destination-country requirements for each shipment.</p>
                    <a class="text-link" href="{{ route('trade-compliance') }}">Explore official trade resources <span aria-hidden="true">→</span></a>
                </aside>
            </div>
        </section>

        <section class="guide-cta">
            <div class="shell guide-cta-inner reveal">
                <div>
                    <span class="eyebrow">Have a product in mind?</span>
                    <h2>Start with a clear buyer requirement.</h2>
                </div>
                <a class="button" href="{{ route('home') }}#contact">Contact Aviom Exim <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>
@endsection
