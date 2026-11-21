<nav class="primary-menu navbar navbar-expand-lg" aria-label="Main navigation">
    <div id="header-nav" class="collapse navbar-collapse">
        <ul class="navbar-nav">
            <li class="{{ request()->path() === '/' ? 'active' : '' }}">
                <a href="{{ url('/') }}" @if (request()->path() === '/') aria-current="page" @endif>Home</a>
            </li>
            <li class="dropdown {{ request()->is('datadial*', 'datapin*', 'esim*') ? 'active' : '' }}">
                <a class="dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Features</a>
                <ul class="dropdown-menu">
                    <li class="{{ request()->is('datadial*') ? 'active' : '' }}">
                        <a href="{{ url('/datadial') }}" @if (request()->is('datadial*')) aria-current="page" @endif>DataDial</a>
                    </li>
                    <li class="{{ request()->is('datapin*') ? 'active' : '' }}">
                        <a href="{{ url('/datapin') }}" @if (request()->is('datapin*')) aria-current="page" @endif>DataPin</a>
                    </li>
                    <li class="{{ request()->is('esim*') ? 'active' : '' }}">
                        <a href="{{ url('/esim') }}" @if (request()->is('esim*')) aria-current="page" @endif>E-SIM</a>
                    </li>
                </ul>
            </li>
            <li class="{{ request()->is('status*') ? 'active' : '' }}">
                <a href="{{ url('/status') }}" @if (request()->is('status*')) aria-current="page" @endif>Status</a>
            </li>
            <li class="{{ request()->is('support*') ? 'active' : '' }}">
                <a href="{{ url('/support') }}" @if (request()->is('support*')) aria-current="page" @endif>Support</a>
            </li>
            <li hidden id="pwa-install-button" style="list-style:none">
                <button class="btn btn-sm btn-outline-primary" type="button">Install app</button>
            </li>
        </ul>
    </div>
</nav>
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#0d6efd">
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
        navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(function () {});
    });
}
let deferredPrompt = null;
window.addEventListener('beforeinstallprompt', function (event) {
    event.preventDefault();
    deferredPrompt = event;
    const button = document.getElementById('pwa-install-button');
    if (button) button.hidden = false;
});
document.addEventListener('click', function (event) {
    const button = event.target.closest('#pwa-install-button');
    if (!button || !deferredPrompt) return;
    deferredPrompt.prompt();
    deferredPrompt.userChoice.finally(function () {
        deferredPrompt = null;
        button.hidden = true;
    });
});
</script>
@include('account.partials.telegram-chat')