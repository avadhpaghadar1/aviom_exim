@extends('layouts.app')

@section('title', 'India Trade Policies & Official Resources | Aviom Exim')
@section('meta_description', 'Explore official Indian government resources for foreign trade policy, IEC, customs, APEDA, food safety, and certificates of origin.')

@section('content')
    <main class="trade-page">
        <section class="guide-hero guide-hero-compliance">
            <div class="shell guide-hero-inner reveal">
                <span class="eyebrow">India trade · Official resources</span>
                <h1>Start with official sources. Check the rules that fit your product.</h1>
                <p>India’s export and import framework spans trade policy, customs, product regulators, and export promotion bodies. Use these government resources as a starting point and confirm current requirements for each transaction.</p>
                <a class="button" href="{{ route('export-guide') }}">Read the export guide <span aria-hidden="true">→</span></a>
                <div class="guide-hero-decoration" aria-hidden="true"></div>
            </div>
        </section>

        <section class="guide-section">
            <div class="shell">
                <div class="guide-heading reveal">
                    <span class="eyebrow">Regulatory checkpoints</span>
                    <h2>Which authority may be relevant?</h2>
                    <p>The correct authority depends on the goods, activity, and destination. These summaries are informational; follow the linked authority’s current rules and notices.</p>
                </div>
                <div class="resource-grid">
                    <article class="resource-card reveal">
                        <span class="resource-index">01 · TRADE POLICY</span>
                        <h3>DGFT and the IEC</h3>
                        <p>DGFT administers India’s foreign trade framework and issues IECs. The IEC is generally required for import/export of goods, subject to specified exceptions. Check the current Foreign Trade Policy and item-wise ITC (HS) schedule.</p>
                        <a href="https://www.dgft.gov.in/CP/" target="_blank" rel="noopener noreferrer">Visit DGFT <span aria-hidden="true">↗</span></a>
                    </article>
                    <article class="resource-card reveal">
                        <span class="resource-index">02 · CUSTOMS</span>
                        <h3>ICEGATE</h3>
                        <p>The Indian Customs Electronic Gateway provides online customs services and trade-related information. Customs declarations and supporting documents depend on the shipment and applicable procedure.</p>
                        <a href="https://www.icegate.gov.in/" target="_blank" rel="noopener noreferrer">Visit ICEGATE <span aria-hidden="true">↗</span></a>
                    </article>
                    <article class="resource-card reveal">
                        <span class="resource-index">03 · AGRICULTURE &amp; FOOD</span>
                        <h3>APEDA registration</h3>
                        <p>APEDA issues e-RCMC for scheduled products through the DGFT portal. Product eligibility and registration requirements should be checked directly with APEDA before relying on a membership route.</p>
                        <a href="https://apeda.gov.in/RCMC" target="_blank" rel="noopener noreferrer">APEDA RCMC information <span aria-hidden="true">↗</span></a>
                    </article>
                    <article class="resource-card reveal">
                        <span class="resource-index">04 · FOOD SAFETY</span>
                        <h3>FSSAI / FoSCoS</h3>
                        <p>Food businesses may need licensing or other compliance based on their activity and product. Use FSSAI’s current FoSCoS guidance to determine what applies to your operation.</p>
                        <a href="https://foscos.fssai.gov.in/" target="_blank" rel="noopener noreferrer">Visit FoSCoS <span aria-hidden="true">↗</span></a>
                    </article>
                    <article class="resource-card reveal">
                        <span class="resource-index">05 · TRADE DOCUMENTS</span>
                        <h3>Trade Connect</h3>
                        <p>The Ministry of Commerce and Industry’s Trade Connect portal provides exporter resources, including information about certificates of origin. Issuance depends on the applicable scheme and origin rules.</p>
                        <a href="https://www.trade.gov.in/" target="_blank" rel="noopener noreferrer">Visit Trade Connect <span aria-hidden="true">↗</span></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="guide-section guide-section-tint">
            <div class="shell guide-columns">
                <div class="guide-copy reveal">
                    <span class="eyebrow">Before every shipment</span>
                    <h2>Use a product-first compliance check.</h2>
                    <p>Rules are not universal. Before committing to price, quantity, or dispatch, independently confirm:</p>
                    <ul class="guide-checklist">
                        <li>Correct ITC (HS) classification and current export/import policy</li>
                        <li>Applicable licence, registration, inspection, or certificate</li>
                        <li>Buyer-country and destination-specific market access rules</li>
                        <li>Labelling, packaging, safety, and quality conditions</li>
                        <li>Customs and transport documents required for the shipment</li>
                    </ul>
                </div>
                <aside class="guide-note guide-note-warning reveal">
                    <span class="guide-note-icon">!</span>
                    <h3>Information, not legal or customs advice.</h3>
                    <p>Government policies, forms, and procedures can change. This page is a general orientation only and is not a representation that Aviom Exim holds any specific licence, certification, or approval.</p>
                    <p>Consult the competent authority, a qualified customs broker, or a trade professional for transaction-specific guidance.</p>
                </aside>
            </div>
        </section>
    </main>
@endsection
