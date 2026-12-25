<div class="developer-page developer-page--event developer-page--minigames" data-developer-view="main.minigames">
[% server:prepare_mvcfragmentvars %]


<section id="zmgPublicRoot">
    <form id="zmgPublicCsrf" class="d-none">
        [% server:value_csrf %] </form>

    <div class="developer-page-body">
        <div class="developer-activity-grid" id="zmgGamesGrid"></div>
    </div>
</section>

[% script "Scripts/Main/main.minigames.php" bundle="icons" config="pages_main_main_minigames_icons"  %]
</div>
