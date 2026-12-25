<div class="developer-page developer-page--event developer-page--choosetowin" data-developer-view="profiles.choosetowin">
<section id="rewardGames" class="zn-reward-page developer-game-ranking" data-reward-app="public" data-mode="PICK"
        data-api="/Files/Src/MVC/Http/Endpoints/reward-games.php">
        <header class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h1 class="h3 mb-0">[% t "Seç Kazan" %]</h1>
            <span class="badge text-bg-secondary fs-6" data-rg-balance aria-label="[% t "Bakiye" %]">—</span>
        </header>
        <div data-rg-notice role="status" aria-live="polite"></div>
        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <select class="form-select" data-rg-game-select aria-label="[% t "Oyun seç" %]" disabled>
                            <option>[% t "Yükleniyor" %]</option>
                        </select>
                    </div>
                    <div class="card-body">
                        <div class="rg-empty" data-rg-empty role="status">[% t "Yükleniyor…" %]</div>
                        <div data-rg-play hidden>
                            <div class="rg-stage">
                                <div class="rg-wheel-wrap" data-rg-wheel-wrap>
                                    <span class="rg-wheel-pointer" aria-hidden="true"></span>
                                    <div class="rg-wheel" data-rg-wheel></div>
                                    <span class="rg-wheel-hub" aria-hidden="true">[% t "ÇEVİR" %]</span>
                                </div>
                                <div class="rg-picks" data-rg-picks></div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3">
                                <p class="mb-0 text-body-secondary" data-rg-limits></p>
                                <button type="button" class="btn btn-primary rg-primary" data-rg-start>[% t "Çevir" %]</button>
                            </div>
                            <p class="rg-result" data-rg-result role="status" aria-live="polite"></p>
                            <details class="rg-prizes bg-body-tertiary rounded p-3">
                                <summary>[% t "Ödüller" %]</summary>
                                <ul data-rg-pool></ul>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
            <aside class="col-12 col-lg-4">
                <div class="card">
                    <header class="card-header py-3"><h2 class="h5 mb-0">[% t "Sıralama" %]</h2></header>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead><tr><th scope="col">#</th><th scope="col">[% t "Oyuncu" %]</th><th scope="col">[% t "Kazanç" %]</th></tr></thead>
                            <tbody data-rg-ranking><tr><td colspan="3">[% t "Yükleniyor…" %]</td></tr></tbody>
                        </table>
                    </div>
                </div>
            </aside>
        </div>
    </section>
    [% script "Scripts/Profiles/profiles.rewardgames.php" bundle="rewardgames" %]
</div>
