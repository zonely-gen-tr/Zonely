<div class="developer-page developer-page--utility developer-page--setup" data-developer-view="main.setup">
[% server:run_if_load %]
<script src="/Files/Assets/plugins/wizard/index.js"></script>

<div class="container-xl">
                <div>
                    <div>
                        <header class="card card-body mb-3">
                            <h1 class="h3">[% text:welcome_to_setup %]</h1>
                            <p class="text-body-secondary mb-0">[% text:license_required_to_start_setup_question %]
                                <a href="https://zonely.gen.tr/shop" target="_blank" rel="noopener">[% text:buy_now_alternate %]</a>
                            </p>
                        </header>
                        <div class="stepper developer-setup-layout" id="zonely_stepper" data-zonely-stepper="true">
                            <aside class="developer-setup-steps">
                                <ol class="stepper-nav list-group">
                                    <li class="stepper-item list-group-item current" data-zonely-stepper-element="nav">
                                        <div class="stepper-wrapper">
                                            <span class="stepper-icon" aria-hidden="true">
                                                <span class="stepper-check">✓</span>
                                                <span class="stepper-number">1</span>
                                            </span>
                                            <span class="stepper-title">[% text:languages %]</span>
                                        </div>
                                    </li>
<li class="stepper-item list-group-item" data-zonely-stepper-element="nav">
                                        <div class="stepper-wrapper">
                                            <span class="stepper-icon" aria-hidden="true">
                                                <span class="stepper-check">✓</span>
                                                <span class="stepper-number">2</span>
                                            </span>
                                            <span class="stepper-title">[% text:site_information %]</span>
                                        </div>
                                    </li>
<li class="stepper-item list-group-item" data-zonely-stepper-element="nav">
                                        <div class="stepper-wrapper">
                                            <span class="stepper-icon" aria-hidden="true">
                                                <span class="stepper-check">✓</span>
                                                <span class="stepper-number">3</span>
                                            </span>
                                            <span class="stepper-title">[% text:industry_selection %]</span>
                                        </div>
                                    </li>
<li class="stepper-item list-group-item" data-zonely-stepper-element="nav">
                                        <div class="stepper-wrapper">
                                            <span class="stepper-icon" aria-hidden="true">
                                                <span class="stepper-check">✓</span>
                                                <span class="stepper-number">4</span>
                                            </span>
                                            <span class="stepper-title">[% text:first_admin_account %]</span>
                                        </div>
                                    </li>
<li class="stepper-item list-group-item" data-zonely-stepper-element="nav">
                                        <div class="stepper-wrapper">
                                            <span class="stepper-icon" aria-hidden="true">
                                                <span class="stepper-check">✓</span>
                                                <span class="stepper-number">5</span>
                                            </span>
                                            <span class="stepper-title">[% text:contact_information %]</span>
                                        </div>
                                    </li>
<li class="stepper-item list-group-item" data-zonely-stepper-element="nav">
                                        <div class="stepper-wrapper">
                                            <span class="stepper-icon" aria-hidden="true">
                                                <span class="stepper-check">✓</span>
                                                <span class="stepper-number">6</span>
                                            </span>
                                            <span class="stepper-title">[% text:completed_question %]</span>
                                        </div>
                                    </li>
                                </ol>
                            </aside>
                            <div class="card card-body">

<form class="w-100 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate" id="zonely_stepper_form">
                        <div class="current" data-zonely-stepper-element="content">
                            <div class="w-100">
                                <div class="pb-4 pb-lg-4">
                                    <h3 class="fw-bold text-gray-900 display-6">[% text:languages %]</h3>
                                    <div class="text-muted fw-semibold fs-3">
                                        [% text:having_trouble_question %] <a target="_blank" href="https://help.zonely.gen.tr/" class="text-dark fw-bold">[% text:help_get %]</a>
                                    </div>
                                </div>

                                [% server:prepare_alpha_base_first_selectond_langs %]
                                <div class="gap-6 d-flex align-items-center mt-2 justify-content-start" id="lang_selector">

                                    [% server:prepare_countryname_nameslang_btnclass %]
                                    <button
                                        type="button"
                                        class="btn btn-icon lang-switch d-flex justify-content-center [% server:value_btnclass_css_class %] btn-sm"
                                        data-country-name="[% server:value_nameslang_data_country_name %]">
                                        <input
                                            type="tel"
                                            class="country-selector"
                                            value="[% server:value_countryname_field_value %]"
                                            disabled
                                            style="width:2em; height:2em; padding:0; border:none; background:transparent;">
                                    </button>

                                [% server:end_prepare_countryname_nameslang_btnclass %]
                                + [% text:global_lowercase %]</div>
                            <input type="hidden" name="lang_setup" value="[% server:value_session_countryflags_field_value %]">

                        </div>
                    </div>
                    <div class="" data-zonely-stepper-element="content">
                        <div class="w-100">
                            <div class="pb-4 pb-lg-4">
                                <h3 class="fw-bold text-gray-900 display-6">[% text:site_information %]</h3>
                                <div class="text-muted fw-semibold fs-3">
                                    [% text:having_trouble_question %] <a target="_blank" href="https://help.zonely.gen.tr/" class="text-dark fw-bold">[% text:help_get %]</a>
                                </div>
                            </div>
                            <div class="fv-row mb-4 fv-plugins-icon-container">
                                <label class="fs-6 form-label fw-bold text-gray-900">[% text:team_name %]</label>
                                <input type="text" class="form-control form-control-lg form-control-solid " name="comnpanyname" placeholder="[% text:enter_your_team_name %]" value="">
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                            </div>
                            <div class="fv-row mb-4 fv-plugins-icon-container">
                                <label class="fs-6 form-label fw-bold text-gray-900">[% text:office_address %]</label>
                                <input type="text" class="form-control form-control-lg form-control-solid " name="address1" placeholder="[% text:office_address_enter %]">
                                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                            </div>
                            <div class="d-flex mb-4 align-items-center justify-content-between">
                                <div>
                                    <span class="fs-6 fw-bold text-gray-800">[% text:maintenance_mode %]:</span>
                                </div>
                                <div class="fv-row fv-plugins-icon-container">
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" id="checkttl3" name="maintenance" value="1" checked />
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="" data-zonely-stepper-element="content">
                        <div class="w-100">

                            <div class="pb-4 pb-lg-4">
                                <h3 class="fw-bold text-gray-900 display-6">[% text:industry_selection %]</h3>
                                <div class="text-muted fw-semibold fs-3">
                                    [% text:which_industry_will_you_sell_in_question %]</div>
                            </div>

                            <label class="fs-6 form-label fw-bold text-gray-900">[% text:marketing_systems %]</label>
                            <div class="btn-group d-flex justify-content-center row gap-4 mb-4" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">
                                <div class="col-12 d-flex row gap-4 align-items-center">
                                    <label class="col btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark active" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="1" checked />
                                        [% text:game_in_game %]</label>
                                    <label class="col btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="2" />
                                        [% text:digital %]</label>
                                    <label class="col btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="3" />
                                        [% text:hosting %]</label>
                                    <label class="col btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="4" />
                                        [% text:promotion %]</label>
                                    <label class="col btn btn-outline-secondary text-muted text-hover-white text-active-white btn-outline btn-active-dark" data-zonely-button="true">
                                        <input class="btn-check" type="radio" name="method" value="5" />
                                        [% text:domain_name %]</label>
                                </div>
                            </div>

                            <div id="game-selector" class="mb-4">
                                <label class="fs-6 form-label fw-bold text-gray-900">[% text:game %] [% text:select %]</label>
                                <div class="d-flex flex-wrap gap-4 mb-4" data-zonely-buttons="true" data-zonely-buttons-target="[data-zonely-button]">

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="minecraft" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/minecraft.png')">

                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:minecraft %]</span>
                                        </div>
                                    </label>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="fivem" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/fivem.png?v=20261128')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:fivem %]</span>
                                        </div>
                                    </label>

                                    <div class="btn p-0 position-relative overflow-hidden rounded card-game-button cursor-default" data-game-preview="gta-vi">
                                      <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/gta-vi.png')">
                                        <div class="card-game-overlay"></div>
                                        <span class="game-title">GTA VI</span>
                                      </div>
                                    </div>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="csgo" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/csgo.png')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:cs_go_uppercase %]</span>
                                        </div>
                                    </label>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="rust" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/rust.png')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:rust %]</span>
                                        </div>
                                    </label>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="arksurvival" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/arksurvival.png')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:ark_survival %]</span>
                                        </div>
                                    </label>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="roblox" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/roblox.png')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:roblox %]</span>
                                        </div>
                                    </label>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="garrysmod" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/garrysmod.png')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:garrys_mode %]</span>
                                        </div>
                                    </label>

                                    <label class="btn p-0 position-relative overflow-hidden rounded card-game-button" data-zonely-button="true">
                                        <input type="radio" class="btn-check" name="game" value="unturned" />
                                        <div class="card-game-bg card-shadow" style="background-image:url('/Files/Assets/img/admin/themes/unturned.png')">
                                            <div class="selected-badge">

                                                [% icon "minecraft" %]
                                            </div>
                                            <div class="card-game-overlay"></div><span class="game-title">[% text:unturned %]</span>
                                        </div>
                                    </label>

                                </div>
                            </div>

                            [% script "Scripts/Main/main.setup.php" bundle="value"  %]
                        </div>
                    </div>

                    <div class="" data-zonely-stepper-element="content">
                        <div class="w-100">

                            <div class="pb-4 pb-lg-4">
                                <h3 class="fw-bold text-gray-900 display-6">[% text:first_admin_account %]</h3>
                                <div class="text-muted fw-semibold fs-3">[% text:create_your_admin_panel_account %]</div>
                            </div>
                            <div id="authPreview" class="card d-none mb-4" style="max-width:560px;">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <img id="authAvatar" src="" alt="[% text:avatar_lowercase %]"
                                        style="width:56px;height:56px;border-radius:50%;object-fit:cover;display:none">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold fs-4 mb-1" id="authDisplay">—</div>
                                        <div class="text-muted small" id="authMeta">—</div>
                                    </div>
                                    <span class="badge bg-light-info badge-lg" id="authBadge">—</span>
                                </div>
                            </div>
                            <div id="authStatus" class="mb-4"></div>

                            <div class="mb-4 d-none" id="auth-connect-wrap">
                                <div class="row g-5 mb-4 d-none" id="rbxCredsRow">
                                    <div class="col-md-6">
                                        <label class="form-label fs-6 fw-bold">[% text:roblox_oauth_2_0_client_id %]</label>
                                        <input type="text" class="form-control form-control-lg" id="rbx_client_id" placeholder="[% text:roblox_client_id_uppercase %]">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fs-6 fw-bold">[% text:roblox_oauth_2_0_client_secret %]</label>
                                        <input type="password" class="form-control form-control-lg" id="rbx_client_secret" placeholder="[% text:roblox_client_secret_uppercase %]">
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-3" id="authButtons">
                                    <button type="button" class="btn btn-secondary d-none" id="btnFiveMConnect">[% text:sign_in_with_cfx %]</button>
                                    <button type="button" class="btn btn-danger d-none" id="btnRobloxConnect" disabled>[% text:sign_in_with_roblox %]</button>
                                    <button type="button" class="btn btn-dark d-none" id="btnSteamConnect">[% text:sign_in_with_steam %]</button>
                                </div>
                                <input type="hidden" name="auth_provider" id="auth_provider" value="">
                                <input type="hidden" name="auth_avatar" id="auth_avatar" value="">

                                <input type="hidden" name="steam_id" id="steam_id" value="">
                                <input type="hidden" name="steam_username" id="steam_username" value="">
                                <input type="hidden" name="steam_avatar" id="steam_avatar" value="">

                                <input type="hidden" name="roblox_id" id="roblox_id" value="">
                                <input type="hidden" name="roblox_username" id="roblox_username" value="">
                                <input type="hidden" name="roblox_display" id="roblox_display" value="">
                                <input type="hidden" name="roblox_avatar" id="roblox_avatar" value="">

                                <input type="hidden" name="cfx_user_id" id="cfx_user_id" value="">
                                <input type="hidden" name="cfx_username" id="cfx_username" value="">
                                <input type="hidden" name="cfx_avatar" id="cfx_avatar" value="">
                            </div>

                            <div class="step3-fields oyunici d-none" id="boxNick" style="display:none;">
                                <div class="fv-row">
                                    <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:user_name %]</label>
                                    <input class="form-control form-control-lg form-control-solid" type="text" name="nick" autocomplete="off" />
                                </div>
                            </div>

                            <div class="step3-fields diger d-none" id="boxNameSurname">
                                <div class="fv-row">
                                    <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:first_name %]</label>
                                    <input class="form-control form-control-lg form-control-solid" type="text" name="subname" autocomplete="off" />
                                </div>
                                <div class="fv-row mb-5">
                                    <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:last_name %]</label>
                                    <input class="form-control form-control-lg form-control-solid" type="text" name="lastname" autocomplete="off" />
                                </div>
                            </div>

                            <div id="boxEmailPass">
                                <div class="fv-row mb-5">
                                    <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:email %]</label>
                                    <input class="form-control form-control-lg form-control-solid" type="email" name="email" autocomplete="off" />
                                </div>

                                <div id="zonely_password_meter_example" class="fv-row mb-4" data-zonely-password-meter="true">
                                    <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:password_alternate %]</label>
                                    <div class="position-relative mb-3">
                                        <input class="form-control form-control-lg form-control-solid" type="password" name="password" autocomplete="off">
                                        <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-zonely-password-meter-control="visibility">
                                            <div></div>
                                            <div class="d-none"></div>
                                        </span>
                                    </div>
                                </div>

                                <div id="zonely_password_meter_example" class="fv-row mb-4" data-zonely-password-meter="true">
                                    <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:confirm_password %]</label>
                                    <div class="position-relative mb-3">
                                        <input class="form-control form-control-lg form-control-solid" type="password" name="cpassword" autocomplete="off">
                                        <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-zonely-password-meter-control="visibility">
                                            <div></div>
                                            <div class="d-none"></div>
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="" data-zonely-stepper-element="content">
                        <div class="w-100">
                            <div class="pb-4 pb-lg-4">
                                <h3 class="fw-bold text-gray-900 display-6">[% text:contact_information %]</h3>
                                <div class="text-muted fw-semibold fs-3">
                                    [% text:provide_team_contact_information %]</div>
                            </div>
                            <div class="row">
                                <div class="step4-fields oyunici d-none">
                                    <div class="fv-row mb-4">
                                        <label class="form-label fs-6 fw-bolder text-dark pt-5">[% text:server_sign_in_ip_address %]</label>
                                        <input class="form-control form-control-lg form-control-solid" type="text" placeholder="[% text:enter_the_server_login_ip_address %]" name="ipadress" autocomplete="off" />
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="mb-4">
                                        <label class="fs-6 form-label fw-bold text-gray-900">[% text:email_address %]</label>
                                        <input type="email" class="form-control form-control-lg form-control-solid " name="channelemail" placeholder="[% text:sales_zonely_gen_tr_lowercase %]">
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="mb-4">
                                        <label class="fs-6 form-label fw-bold text-gray-900">[% text:phone_number %]</label>
                                        <input class="form-control form-control-lg form-control-solid " name="channelphone">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="" data-zonely-stepper-element="content">
                        <div class="w-100">
                            <div class="pb-4 pb-lg-4">
                                <h3 class="fw-bold text-gray-900 display-6 mb-4">[% text:now_ready_alert %]</h3>
                                <div class="text-muted fw-semibold fs-3">
                                    [% text:you_can_start_setup_now_click_the_button %]</div>
                            </div>

                        </div>
                    </div>
                    <div class="d-flex justify-content-between pt-4">
                        <div class="mr-2">
                            <button type="button" class="btn btn-outline-secondary" data-zonely-stepper-action="previous">
                                <span class="fs-4 ms-1">

                                    [% icon "you_can_start_setup_now_click_the_button" %]
                                </span> [% text:previous_step %]</button>
                        </div>
                        <div>
                            <button type="button" class="btn btn-primary" data-zonely-stepper-action="submit" id="installBtn">
                                [% text:process_complete %]</button>

                            <button type="button" class="btn btn-primary" data-zonely-stepper-action="next">
                                [% text:other_step %] <span class="fs-4 ms-1">

                                    [% icon "other_step" %]
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-lg-start justify-content-center align-items-center fs-5 fw-bolder">
        <a target="_blank" href="https://zonely.gen.tr/help" class="text-gray-600 text-hover-warning">[% text:help_center %]</a>
        <a target="_blank" href="https://zonely.gen.tr/terms/use" class="text-gray-600 text-hover-warning ms-4">[% text:terms_of_use %]</a>
        <a target="_blank" href="https://zonely.gen.tr/terms/return" class="text-gray-600 text-hover-warning ms-4">[% text:delivery_and_return_terms %]</a>
        <ul class="col d-flex justify-content-end menu menu-gray-600 align-items-center menu-hover-primary fw-bold order-1">
            <div class="d-flex justify-content-end align-items-center d-grid gap-1 text-gray-600">
                <li class="menu-item card card-body">
                    <a href="" data-bs-toggle="modal" data-bs-target="#zonely_modal_musteri_referans" class="menu-link px-2 gap-1 text-hover-dark">
                        <img class="lozad" data-src="https://i.hizliresim.com/8914e8l.png" style="max-height:20px;" data-loaded="true" src="https://i.hizliresim.com/8914e8l.png">
                        <span class="fw-bolder">[% server:result_defined %]</span>
                    </a>
                </li>
            </div>
        </ul>
    </div>
</div>
</div>

<script src="/Files/Assets/plugins/global/plugins.bundle.js"></script>
[% script "Scripts/Main/main.setup.php" bundle="cleanid"  %]
[% script "Scripts/Main/main.setup.php" bundle="stepper" config="pages_main_main_setup_stepper"  %]

[% script "Scripts/Main/main.setup.php" bundle="stepper-primary" config="pages_main_main_setup_stepper_primary"  %]
</div>
