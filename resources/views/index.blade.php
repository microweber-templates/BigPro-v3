@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h1 class="mb-3">Speaking comes to most people as naturally as breathing.</h1>
                        <p>On many occasions our words are.</p>
                    </div>
                    <div class="col-lg-6"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/hero.jpg') }}" alt=""/></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h2 class="mb-3">Naturally, as you grow in your love of astronomy, you will</h2>
                    </div>
                    <div class="col-lg-6"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/second.jpg') }}" alt=""/></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h2 class="mb-3">Having used discount toner cartridges for twenty years, there have been a lot of changes in the toner cartridge market.</h2>
                        <p>The market today is approximately a twenty billion.</p>
                    </div>
                    <div class="col-lg-6"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/content/third.jpg') }}" alt=""/></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Like rock stars, asteroids have been given their fair share of urban myth and lore.</h2>
                <p>Many have attributed the extinction of the dinosaurs to the impact of a huge asteroid on the earth.</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="mb-3">Remember, your story is a dynamic tool that can evolve and adapt as your venture progresses.</h2>
                <p>The way you tell your story online can indeed make a significant difference in building connections, generating interest, and achieving your goals.</p>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h3 class="mb-3">Point of Sale hardware, the till at a shop check out, has become very complex</h3>
                <p>Point of Sale hardware, the till at a shop check out, has become very</p>
            </div>
        </section>
    </div>

@endsection
