@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Manrope:400,500,600|Fraunces:500,600&display=swap">
<style>
    body.BigPro .navigation-holder,
    body.bigpro .navigation-holder,
    body.BigPro .footer-background,
    body.bigpro .footer-background { display: none !important; }
    .bp-page { background: #f4f1eb; color: #1c1c1c; font-family: Manrope, "Segoe UI", sans-serif; }
    .bp-page h1, .bp-page h2, .bp-page h3, .bp-page p, .bp-page a, .bp-page button, .bp-page li, .bp-page span { font-family: Manrope, "Segoe UI", sans-serif; }
    .bp-page h1, .bp-page h2, .bp-page h3 { font-family: Fraunces, Georgia, serif; color: #1c1c1c; }
    .bp-page p, .bp-page li { color: #3a3a3a; }
    .bp-page a { color: #1c1c1c; text-decoration: none; }
    .bp-wrap { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
    .bp-header { background: #f4f1eb; position: relative; }
    .bp-bar { display: flex; align-items: center; justify-content: space-between; gap: 18px; min-height: 72px; flex-wrap: nowrap; }
    .bp-page a.bp-mark { color: #1c1c1c; font-family: Fraunces, Georgia, serif; font-size: 26px; font-weight: 600; letter-spacing: -0.03em; flex: 0 0 auto; }
    .bp-menu-input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
    .bp-toggle { display: none; width: 42px; height: 42px; align-items: center; justify-content: center; color: #1c1c1c; font-size: 26px; cursor: pointer; flex: 0 0 auto; }
    .bp-nav { display: flex; gap: 26px; margin: 0; padding: 0; list-style: none; flex-wrap: nowrap; }
    .bp-nav a { color: #1c1c1c; font-size: 14px; white-space: nowrap; }
    .bp-page a.bp-btn { display: inline-block; width: auto; background: #1f4a3a; color: #fff; padding: 12px 18px; font-size: 14px; white-space: nowrap; }
    .bp-hero { padding: 28px 0 48px; }
    .bp-hero-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 36px; align-items: end; }
    .bp-kicker { margin: 0 0 12px; color: #1f4a3a; font-size: 13px; letter-spacing: 0.14em; text-transform: uppercase; }
    .bp-page p.bp-kicker { color: #1f4a3a; }
    .bp-hero h1 { margin: 0 0 16px; color: #1c1c1c; font-size: 58px; line-height: 1.05; font-weight: 500; }
    .bp-hero p { margin: 0 0 24px; max-width: 440px; line-height: 1.6; color: #3a3a3a; }
    .bp-hero img { width: 100%; height: 520px; object-fit: cover; display: block; }
    .bp-block { padding: 28px 0 56px; }
    .bp-block h2 { margin: 0 0 10px; color: #1c1c1c; font-size: 36px; font-weight: 500; }
    .bp-lead { max-width: 560px; margin: 0 0 28px; color: #3a3a3a; line-height: 1.6; }
    .bp-page p.bp-lead { color: #3a3a3a; }
    .bp-work { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 18px; }
    .bp-work article:first-child { grid-row: span 2; }
    .bp-work img { width: 100%; height: 240px; object-fit: cover; display: block; }
    .bp-work article:first-child img { height: 520px; }
    .bp-work h3 { margin: 12px 0 4px; color: #1c1c1c; font-size: 22px; font-weight: 500; }
    .bp-work p { margin: 0; color: #3a3a3a; font-size: 14px; }
    .bp-studio { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center; }
    .bp-studio img { width: 100%; height: 420px; object-fit: cover; display: block; }
    .bp-points { margin: 18px 0 0; padding: 0; list-style: none; }
    .bp-points li { margin: 0 0 14px; color: #1c1c1c; }
    .bp-points strong { display: block; color: #1c1c1c; font-weight: 600; }
    .bp-contact { background: #1f4a3a; padding: 56px 0; }
    .bp-contact h2, .bp-contact p { color: #fff; }
    .bp-contact h2 { margin: 0 0 10px; font-size: 36px; }
    .bp-contact p { margin: 0 0 20px; max-width: 480px; }
    .bp-page a.bp-light { display: inline-block; background: #f4f1eb; color: #1c1c1c; padding: 12px 18px; }
    .bp-footer { background: #161616; padding: 36px 0 22px; }
    .bp-foot { display: flex; justify-content: space-between; gap: 18px; align-items: start; }
    .bp-footer p, .bp-footer a { color: #f4f1eb; }
    .bp-page .bp-footer p { color: #f4f1eb; margin: 8px 0 0; font-size: 14px; }
    .bp-page .bp-footer a.bp-mark { color: #f4f1eb; }
    .bp-foot nav { display: flex; gap: 18px; }
    .bp-page .bp-foot nav a { color: #f4f1eb; font-size: 14px; }
    @media (max-width: 800px) {
        .bp-bar { flex-wrap: wrap; }
        .bp-nav { display: none; }
        .bp-toggle { display: inline-flex; }
        #bp-menu:checked ~ .bp-nav { display: flex; position: static; order: 5; flex: 1 0 100%; width: 100%; z-index: auto; flex-direction: column; gap: 12px; padding: 12px 0 18px; background: #f4f1eb; }
        .bp-hero-grid, .bp-work, .bp-studio { grid-template-columns: 1fr; }
        .bp-foot { display: grid; }
        .bp-hero h1 { font-size: 36px; }
        .bp-hero img, .bp-work img, .bp-work article:first-child img, .bp-studio img { height: 240px; }
        .bp-foot { gap: 16px; }
        .bp-foot nav { flex-wrap: wrap; }
    }
/* mw-menu-close */
#bp-menu:checked ~ .bp-toggle { position: relative; font-size: 0; }
#bp-menu:checked ~ .bp-toggle::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #1c1c1c;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="bp-page">
    <header class="bp-header">
        <div class="bp-wrap bp-bar">
            <a class="bp-mark" href="{{ site_url() }}">Big Pro</a>
            <input class="bp-menu-input" id="bp-menu" type="checkbox" aria-label="Menu">
            <ul class="bp-nav">
                <li><a href="{{ site_url() }}#work">Work</a></li>
                <li><a href="{{ site_url() }}#studio">Studio</a></li>
                <li><a href="{{ site_url() }}#contact">Contact</a></li>
            </ul>
            <a class="bp-btn" href="{{ site_url() }}#contact">Start a project</a>
            <label class="bp-toggle" for="bp-menu" aria-label="Menu">☰</label>
        </div>
    </header>

    <section class="bp-hero">
        <div class="bp-wrap bp-hero-grid">
            <div>
                <p class="bp-kicker">Architecture practice</p>
                <h1>Rooms that hold a full day of work.</h1>
                <p>Big Pro designs offices, studios, and civic rooms where people can stay with one task. We draw the light, the table, and the path between them.</p>
                <a class="bp-btn" href="{{ site_url() }}#work">See the work</a>
            </div>
            <img src="{{ template_asset('img/practice/hero.jpg') }}" alt="Oak table with a timber building model in a daylit studio">
        </div>
    </section>

    <section class="bp-block" id="work">
        <div class="bp-wrap">
            <h2>Selected rooms</h2>
            <p class="bp-lead">Three recent rooms. Each one is planned around a single kind of work, from a quiet desk to a public stair.</p>
            <div class="bp-work">
                <article>
                    <img src="{{ template_asset('img/practice/work-1.jpg') }}" alt="Open office with oak desks and a concrete column">
                    <h3>North hall</h3>
                    <p>An open studio for a research group. Desks share one long light and a single concrete column.</p>
                </article>
                <article>
                    <img src="{{ template_asset('img/practice/work-2.jpg') }}" alt="Stone stair beside a tall window">
                    <h3>Civic stair</h3>
                    <p>A public stair in limestone, lit from one slot window.</p>
                </article>
                <article>
                    <img src="{{ template_asset('img/practice/work-3.jpg') }}" alt="Round walnut table and green chairs by a garden window">
                    <h3>Garden room</h3>
                    <p>A four-seat room for decisions that should not happen in a corridor.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="bp-block" id="studio">
        <div class="bp-wrap bp-studio">
            <img src="{{ template_asset('img/practice/studio.jpg') }}" alt="Timber model of a low building on a workbench">
            <div>
                <h2>The model comes first.</h2>
                <p class="bp-lead">We build a timber model before we issue drawings. The practice is twelve people in one workshop on Harbor Street.</p>
                <ul class="bp-points">
                    <li><strong>Daylight before fixtures.</strong> Windows are sized for the task, then the lamps follow.</li>
                    <li><strong>One material in each room.</strong> Oak, limestone, or plaster, carried through the furniture.</li>
                    <li><strong>A path you can name.</strong> From the door to the desk, without a second corridor.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="bp-contact" id="contact">
        <div class="bp-wrap">
            <h2>Bring the site, and we will start the model.</h2>
            <p>Write to the studio at hello@bigpro.example. We answer within two working days.</p>
            <a class="bp-light" href="mailto:hello@bigpro.example">hello@bigpro.example</a>
        </div>
    </section>

    <footer class="bp-footer">
        <div class="bp-wrap bp-foot">
            <div>
                <a class="bp-mark" href="{{ site_url() }}">Big Pro</a>
                <p>Architecture practice. Harbor Street workshop.</p>
            </div>
            <nav>
                <a href="{{ site_url() }}#work">Work</a>
                <a href="{{ site_url() }}#studio">Studio</a>
                <a href="{{ site_url() }}#contact">Contact</a>
            </nav>
        </div>
    </footer>
</div>
<script>
/* mw-menu-close */
(function () {
    var input = document.getElementById('bp-menu');
    var root = document.querySelector('.bp-header');
    var nav = document.querySelector('.bp-nav');
    if (!input || !root || !nav) return;
    var label = root.querySelector('label[for="bp-menu"]');
    function closeMenu() {
        input.checked = false;
        if (label) label.setAttribute('aria-label', 'Menu');
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!input.checked) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    input.addEventListener('change', function () {
        if (label) label.setAttribute('aria-label', input.checked ? 'Close menu' : 'Menu');
    });
})();
</script>

</div>
@endsection
