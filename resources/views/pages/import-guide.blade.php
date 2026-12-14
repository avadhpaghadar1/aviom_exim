@extends('layouts.app')

@section('title', 'Importing into India | Aviom Exim')
@section('meta_description', 'An introductory guide to importing goods into India, including IEC, product classification, approvals, customs, costs and official government resources.')

@section('content')
    <main class="trade-page">
        <section class="guide-hero guide-hero-import">
            <div class="shell guide-hero-inner reveal">
                <span class="eyebrow">Trade guide · Importing into India</span>
                <h1>Understand the steps before goods arrive.</h1>
                <p>Import planning starts with an accurate product classification and a check of India’s current policy. Requirements can change with the product, its origin, and the intended use.</p>
                <a class="button" href="{{ route('home') }}#contact">
                    Talk through a trade requirement
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <div class="guide-hero-decoration" aria-hidden="true"></div>
            </div>
        </section>

        <section class="guide-section">
            <div class="shell">
                <div class="guide-heading reveal">
                    <span class="eyebrow">Import planning</span>
                    <h2>Five checkpoints for a considered import.</h2>
                    <p>These are general planning steps, not a customs clearance instruction. Confirm the latest requirements with DGFT, Customs, and the relevant product regulator before placing an order.</p>
                </div>
                <div class="guide-steps">
                    <article class="guide-step reveal">
                        <span class="guide-step-number">01</span>
                        <h3>Identify the exact goods</h3>
                        <p>Collect the commercial name, composition, technical details, intended use, country of origin, and supplier information.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">02</span>
                        <h3>Determine the tariff classification</h3>
                        <p>Establish the correct ITC (HS) code with an experienced customs professional. Classification affects policy conditions and the duty assessment.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">03</span>
                        <h3>Check import policy and approvals</h3>
                        <p>Check whether the item is freely importable, restricted, prohibited, or subject to a licence, standard, inspection, or regulator approval.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">04</span>
                        <h3>Estimate the full landed cost</h3>
                        <p>Account for the negotiated price, freight, insurance, applicable duties and taxes, handling, inspection, and delivery costs before committing.</p>
                    </article>
                    <article class="guide-step reveal">
                        <span class="guide-step-number">05</span>
                        <h3>Coordinate payment and clearance</h3>
                        <p>Align the purchase terms, payment route, shipping documents, and customs filing responsibilities with your supplier, bank, and customs broker.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="guide-section guide-section-tint">
            <div class="shell guide-columns">
                <div class="guide-copy reveal">
                    <span class="eyebrow">Before placing an order</span>
                    <h2>Ask these questions early.</h2>
                    <ul class="guide-checklist">
                        <li>What is the correct ITC (HS) code and current import policy?</li>
                        <li>Does the product require a licence, registration, or test?</li>
                        <li>Are BIS, FSSAI, plant quarantine, or other controls applicable?</li>
                        <li>Which party arranges freight, insurance, and customs clearance?</li>
                        <li>Are labels, certificates, and origin documents acceptable?</li>
                        <li>What is the expected total cost after arrival and clearance?</li>
                    </ul>
                </div>
                <aside class="guide-note reveal">
                    <span class="guide-note-icon">₹</span>
                    <h3>Calculate total cost, not only the supplier price.</h3>
                    <p>Duty rates and additional charges depend on classification, origin, valuation, and current rules. Confirm the assessment using official tariff/customs resources and professional advice.</p>
                    <a class="text-link" href="{{ route('trade-compliance') }}">See official resources <span aria-hidden="true">→</span></a>
                </aside>
            </div>
        </section>

        <section class="guide-cta">
            <div class="shell guide-cta-inner reveal">
                <div>
                    <span class="eyebrow">Need a starting conversation?</span>
                    <h2>Share the product and destination.</h2>
                </div>
                <a class="button" href="{{ route('home') }}#contact">Contact Aviom Exim <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>
@endsection
