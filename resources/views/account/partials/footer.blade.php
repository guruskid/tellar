<footer id="footer" class="dashboard-footer">
    <div class="container">
        <div class="row footer-copyright align-items-center gy-2">
            <div class="col-12 col-md-6 text-center text-md-start">
                <p class="copyright-text">© {{ now()->year }} Tellar. All rights reserved.</p>
            </div>
            <nav class="col-12 col-md-6" aria-label="Footer navigation">
                <ul class="nav justify-content-center justify-content-md-end">
                    <li class="nav-item"><a class="nav-link" href="{{ route('account') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('support') }}">Support</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/privacy') }}">Privacy</a></li>
                </ul>
            </nav>
        </div>
    </div>
</footer>
