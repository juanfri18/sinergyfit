<div id="cookieBanner" class="d-none" style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 1080; background: #1c2b40; color: rgba(255,255,255,0.9); padding: 1rem 1.25rem; box-shadow: 0 -4px 20px rgba(0,0,0,0.2);">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
        <small class="mb-0" style="max-width: 640px;">
            <i class="fas fa-cookie-bite me-1"></i>
            Usamos únicamente cookies técnicas necesarias para que puedas iniciar sesión y usar
            SinergyFit. No usamos cookies de publicidad ni de analítica.
            <a href="/legal/cookies" style="color: #8fb4ff;">Más información</a>.
        </small>
        <button type="button" id="cookieBannerAccept" class="btn btn-sm btn-light fw-bold flex-shrink-0" style="border-radius: 20px;">
            Entendido
        </button>
    </div>
</div>
<script>
    (function () {
        var KEY = 'sinergyfit_cookie_notice_ack';
        var banner = document.getElementById('cookieBanner');
        if (!banner) return;
        if (!localStorage.getItem(KEY)) {
            banner.classList.remove('d-none');
        }
        document.getElementById('cookieBannerAccept').addEventListener('click', function () {
            localStorage.setItem(KEY, '1');
            banner.classList.add('d-none');
        });
    })();
</script>
