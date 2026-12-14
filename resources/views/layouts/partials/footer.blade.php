<footer class="footer">
    <div class="shell footer-inner reveal">
        <div class="footer-main">
            <a class="footer-brand" href="{{ route('home') }}" aria-label="Aviom Exim home">
                <img src="{{ asset('images/aviom-exim-logo.png') }}" alt="Aviom Exim" loading="lazy">
                <span>Global trade, rooted in India.</span>
            </a>
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="{{ route('home') }}#about">About</a>
                <a href="{{ route('home') }}#services">Products</a>
                <a href="{{ route('export-guide') }}">Export guide</a>
                <a href="{{ route('import-guide') }}">Import guide</a>
                <a href="{{ route('trade-compliance') }}">Trade resources</a>
                <a href="{{ route('home') }}#contact">Contact</a>
            </nav>
            <div class="footer-social">
                <a href="tel:+918460217965">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M6.3 3.2 8.5 6l-1.3 1.6c.8 1.6 2 2.8 3.6 3.6l1.6-1.3 2.8 2.2-.8 2.6c-.2.5-.7.8-1.2.8C7.6 14.8 3.8 11 3.1 5.4c-.1-.5.2-1 .8-1.2l2.4-1Z" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    +91 84602 17965
                </a>
                <a href="https://www.linkedin.com/company/aviom-exim/?viewAsMember=true" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Aviom Exim. All rights reserved.</span>
            <span>Indian products for global buyers.</span>
        </div>
    </div>
</footer>
