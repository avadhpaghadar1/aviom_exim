@extends('layouts.app')

@section('title', 'Aviom Exim | Indian products for global buyers')

@section('content')
    <main>
        <section class="hero" id="home">
            <div class="shell hero-grid">
                <div class="hero-copy reveal">
                    <span class="eyebrow">Indian exports · For global buyers</span>
                    <h1>India’s products,<br><span>ready for your market.</span></h1>
                    <p class="hero-description">Explore agricultural produce, spices and grocery, and jewellery from India. Tell us the product, specifications, quantity, and destination to start a direct export enquiry.</p>
                    <div class="hero-actions">
                        <a class="button" href="https://wa.me/918460217965?text=Hello%20Aviom%20Exim%2C%20I%27d%20like%20to%20discuss%20a%20trade%20enquiry." target="_blank" rel="noopener noreferrer">
                            Discuss your requirement
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="hero-call" href="tel:+918460217965">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Call +91 84602 17965
                        </a>
                    </div>
                    <div class="hero-proof">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m10 2 6 2.5v4.7c0 3.8-2.6 6.7-6 8.8-3.4-2.1-6-5-6-8.8V4.5L10 2Z" stroke="currentColor" stroke-width="1.4"/><path d="m7.2 9.8 1.8 1.8 3.8-4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span><strong>Direct contact.</strong> Clear conversations about your trade needs.</span>
                    </div>
                </div>
                <div class="hero-visual reveal">
                    <div class="orbit"></div>
                    <div class="photo-stage">
                        <img class="hero-photo" src="{{ asset('images/indian-spices.jpg') }}" alt="An assortment of Indian spices, including turmeric, chilli and whole seeds">
                        <div class="photo-caption">
                            <div><small>Indian products · Global buyers</small><strong>Find your next export product.</strong></div>
                            <span class="photo-arrow"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 15 15 5M6 5h9v9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        </div>
                    </div>
                    <div class="float-card float-card-category">
                        <span class="category-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19.5 4.5c-7.5 0-13 3.2-13 9a5 5 0 0 0 5 5c5.8 0 8-6.5 8-14Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M4 20c2.6-4.1 6-7.1 11-10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                        <span><small>Indian export products</small><strong>Agri · Food · Jewellery</strong></span>
                    </div>
                    <div class="float-card float-card-market">
                        <span class="india-mark">IN</span>
                        <span><small>Enquiries welcome</small><strong>Global buyers</strong></span>
                    </div>
                </div>
            </div>
        </section>

        <div class="trustbar">
            <div class="shell trustbar-inner">
                <span class="trustbar-label">Explore Indian export categories</span>
                <span class="trust-pill">Agricultural products</span>
                <span class="trust-pill">Spices &amp; grocery</span>
                <span class="trust-pill">Jewellery</span>
                <span class="trust-pill">Direct buyer enquiries</span>
            </div>
        </div>

        <section class="section" id="services">
            <div class="shell">
                <div class="section-heading reveal">
                    <div><span class="eyebrow">Product categories</span><h2>Indian products<br>worth discovering.</h2></div>
                    <p>Have a category in mind? Share the product and destination market. We’ll discuss your export enquiry directly and explain the next steps.</p>
                </div>
                <div class="service-grid">
                    <article class="service-card reveal">
                        <div class="service-photo"><img src="{{ asset('images/indian-agriculture.jpg') }}" alt="Golden crop fields in the early morning light" loading="lazy"></div>
                        <span class="service-number">01 / AGRICULTURE</span>
                        <h3>Agriculture &amp; grains</h3>
                        <p>Enquire about Indian agricultural products such as grains, pulses, and other farm produce for your market.</p>
                        <a class="text-link" href="#contact">Enquire about agriculture <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    </article>
                    <article class="service-card reveal">
                        <div class="service-photo"><img src="{{ asset('images/fresh-groceries.jpg') }}" alt="Fresh vegetables and grocery produce displayed at a market" loading="lazy"></div>
                        <span class="service-number">02 / FOOD</span>
                        <h3>Spices &amp; grocery</h3>
                        <p>Explore enquiries for spices, pantry staples, and grocery products. Tell us your preferred product and packaging needs.</p>
                        <a class="text-link" href="#contact">Enquire about food products <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    </article>
                    <article class="service-card reveal">
                        <div class="service-photo"><img src="{{ asset('images/indian-jewellery.jpg') }}" alt="Gold-tone jewellery photographed as a product" loading="lazy"></div>
                        <span class="service-number">03 / JEWELLERY</span>
                        <h3>Jewellery</h3>
                        <p>Looking for jewellery from India? Share the style, material, quantity, and destination for a focused product enquiry.</p>
                        <a class="text-link" href="#contact">Enquire about jewellery <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-band" id="about">
            <div class="shell about-grid">
                <div class="about-visual reveal">
                    <div class="about-image"><img src="{{ asset('images/indian-agriculture.jpg') }}" alt="A cultivated agricultural field at sunrise" loading="lazy"></div>
                    <div class="about-note"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2.8v18.4M2.8 12h18.4M5.5 5.5l13 13m0-13-13 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg><strong>Local insight.<br>Global perspective.</strong></div>
                </div>
                <div class="about-copy reveal">
                    <span class="eyebrow">India to your market</span>
                    <h2>Product exports, made personal.</h2>
                    <p>Aviom Exim focuses on export products from India, including agricultural goods, spices and grocery, and jewellery. Tell us what your business needs; a useful first enquiry includes product specifications, quantity, packaging, and destination.</p>
                    <div class="about-points">
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Product or commodity</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Agricultural products</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Spices &amp; grocery</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Jewellery</span>
                        <span class="about-point"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Global buyer enquiries</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section process" id="process">
            <div class="shell">
                <div class="section-heading reveal">
                    <div><span class="eyebrow">A straightforward enquiry</span><h2>From product idea<br>to export discussion.</h2></div>
                    <p>Share the details that matter to your business. We’ll review your export enquiry and follow up to discuss the next step.</p>
                </div>
                <div class="process-grid">
                    <article class="process-step reveal">
                        <span class="step-index">01</span>
                        <h3>Share the product</h3>
                        <p>Tell us the product or category, destination market, and the quantity you’re considering.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="step-index">02</span>
                        <h3>Confirm specifications</h3>
                        <p>Include grade, material, packaging, or other specifications that matter for your product.</p>
                    </article>
                    <article class="process-step reveal">
                        <span class="step-index">03</span>
                        <h3>Discuss the enquiry</h3>
                        <p>We’ll get back to you to discuss the requirement, availability, and a suitable next step.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="contact" id="contact">
            <div class="shell">
                <div class="contact-card reveal">
                    <div class="contact-copy">
                        <span class="eyebrow">For international buyers</span>
                        <h2>Looking for products from India?</h2>
                        <p>Tell us what you want to buy and where it needs to go. Include the product, quantity, specifications, packaging, and destination market.</p>
                    </div>
                    <span class="contact-orb" aria-hidden="true"></span>
                    <div class="contact-options">
                        <a class="button" href="https://wa.me/918460217965?text=Hello%20Aviom%20Exim%2C%0A%0AI%27m%20interested%20in%20export%20products%20from%20India.%0A%0AProduct%20or%20category%3A%20%0AProduct%20specifications%3A%20%0APackaging%3A%20%0AQuantity%3A%20%0ADestination%20country%3A%20%0ATarget%20timeline%3A%20" target="_blank" rel="noopener noreferrer">
                            Request an export discussion
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="contact-link" href="tel:+918460217965">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Call +91 84602 17965
                        </a>
                        <a class="contact-link" href="https://www.linkedin.com/company/aviom-exim/?viewAsMember=true" target="_blank" rel="noopener noreferrer">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M5 7.5v7M5 5h.01M8.5 14.5v-4a2 2 0 0 1 4 0v4m-4-4v-3m4 7v-4a2 2 0 0 0-4 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M3 3h14v14H3z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
                            Connect on LinkedIn
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
