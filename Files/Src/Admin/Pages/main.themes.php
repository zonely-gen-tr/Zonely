[% style "Styles/Pages/main.themes.php" %]

[% script "Scripts/Pages/main.themes.php" bundle="drawer_runtime" %]

[% server:prepare_csrf %]

[% server:prepare_csrf_primary %]

[% server:prepare_t_raw %]

<div class="row g-4" id="logoAnimEditor">
    <div class="col-12 col-lg-12">
        <div class="card show">
            <div class="card-header align-items-center">
                <div class="card-title">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
            </div>
            <div class="card-body">
                <div id="logoAnimPreview">
                    <img id="siteLogo" class="logo anim-preset a-soluklas" alt="[% _("Site Logo") %]"
                        src="
                        [% server:value_logo_src %]
                        " decoding="async" loading="lazy">
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-12">
        <div class="card show">
            <div class="card-header align-items-center">
                <div class="card-title">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-light-info" id="btnAddLayer">[% text:admin_main_themes_admin_main_themes_add %]</button>
                </div>
            </div>

            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <input type="hidden" name="logo_anim_enable" value="
                                [% server:value_t %]
                                ">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input id="logoAnimEnable" class="form-check-input" type="checkbox" value="1"
                                    [% server:value_t_primary %]
                                    />
                            </label>
                        </span>
                    </div>

                    <div class="input-group d-flex align-items-center">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <div id="sliderHeight" style="width:200px;"></div>
                        <span class="input-group-text"><span class="badge badge-light-info" id="outHeight"></span></span>
                        <input type="hidden" name="logo_anim_height" value="
                            [% server:value_t_secondary %]
                            ">
                    </div>

                    <button type="button" class="btn btn-sm btn-secondary" id="btnReplay">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>

                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:decrease_alternate %]</span>
                        <span class="input-group-text">
                            <input type="hidden" name="reduce_motion" value="
                                [% server:value_t_alternate %]
                                ">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input id="reduceMotionChk" class="form-check-input" type="checkbox" value="1"
                                    [% server:value_t_additional %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <input type="hidden" name="logo_anim_layers" id="logo_anim_layers" value='
                    [% server:value_t_extended %]
                    '>
                <div id="layersWrap" class="mt-4"></div>

                <template id="layerTemplate">
                    <div class="layer-card" data-idx="">
                        <div class="d-flex flex-wrap align-items-center gap-3 w-100">
                            <div class="input-group d-flex">
                                <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                <select class="form-select form-select-sm sel-type" style="min-width:200px;">
                                    <option value="ziplama">[% text:jumping %]</option>
                                    <option value="sallanma">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="titreme">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="lastik">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="girdap">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="donsel">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="glitch">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="serit-paril">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="nabiz">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="soluklas">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="yukari-kay">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="asagi-kay">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="saga-kay">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="sola-kay">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="yakinas">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="uzaklas">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="ters-cevir-x">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="ters-cevir-y">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="egriltme">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="clip-acilimi">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="bulanik-giris">[% text:login_other %]</option>
                                    <option value="saturasyon">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                </select>
                            </div>

                            <div class="input-group d-flex align-items-center">
                                <span class="input-group-text">[% text:duration_fallback %]</span>
                                <div class="slider-duration" style="width:180px;"></div>
                                <span class="input-group-text"><span class="badge badge-light-info out-duration"></span></span>
                            </div>

                            <div class="input-group d-flex align-items-center">
                                <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                <div class="slider-delay" style="width:180px;"></div>
                                <span class="input-group-text"><span class="badge badge-light-info out-delay"></span></span>
                            </div>

                            <div class="input-group d-flex">
                                <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                <select class="form-select form-select-sm sel-mode" style="min-width:150px;">
                                    <option value="enter">[% text:login %]</option>
                                    <option value="chain">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="loop">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                    <option value="exit">[% text:logout %]</option>
                                </select>
                            </div>

                            <div class="ms-auto d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-light btn-up">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>
                                <button type="button" class="btn btn-sm btn-light btn-down">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>
                                <button type="button" class="btn btn-sm btn-danger btn-del">[% text:delete %]</button>
                            </div>
                        </div>

                        <input type="hidden" class="hid-duration" value="900">
                        <input type="hidden" class="hid-delay" value="0">
                    </div>
                </template>
            </div>
        </div>
    </div>

</div>

[% script "Scripts/Pages/main.themes.php" bundle="runtime" %]

[% server:run_admin_main_themes %]

<div style="display: inline-block; width: auto;">

    [% server:prepare_t %]

    <section id="animEditor" class="mt-4">
        <div style="display:inline-block;width:auto;">
            <div class="input-group d-flex">
                <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                <span class="input-group-text">
                    <label class="form-check form-switch form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" name="anim_cards_enable" value="1"
                            [% server:value_themes_array %]
                            />
                    </label>
                </span>
            </div>
        </div>

        <div id="animEditorOptions"
            [% server:value_themes_array_primary %]
            class="mt-3">
            <div style="display:inline-block;width:auto;">
                <div class="input-group d-flex">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <select class="form-select form-select-sm opt-same" name="anim_cards_type" style="min-width:180px;">

                        [% server:prepare_types %]
                    </select>
                </div>
            </div>

            <div style="display:inline-block;width:auto;">
                <div class="input-group d-flex">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <select class="form-select form-select-sm opt-same" name="anim_cards_trigger" style="min-width:160px;">
                        <option value="load"
                            [% server:value_t_fallback %]
                            >[% text:page_additional %]</option>
                        <option value="inview"
                            [% server:value_t_final %]
                            >[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                    </select>
                </div>
            </div>

            <div style="display:inline-block;width:auto;">
                <div class="input-group d-flex">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <select class="form-select form-select-sm opt-same" name="anim_cards_direction" style="min-width:160px;">

                        [% server:prepare_dirs %]
                    </select>
                </div>
            </div>

            <div style="display:inline-block;width:auto;">
                <div class="input-group d-flex">
                    <span class="input-group-text">[% text:a_additional %]</span>
                    <span class="input-group-text">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" type="checkbox" name="anim_cards_once" value="1"
                                [% server:value_themes_array_secondary %]
                                />
                        </label>
                    </span>
                </div>
            </div>

            <div style="display:inline-block;width:auto;">
                <div class="input-group d-flex">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <span class="input-group-text">
                        <label class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input" type="checkbox" name="anim_cards_reset_out" value="1"
                                [% server:value_themes_array_alternate %]
                                />
                        </label>
                    </span>
                </div>
            </div>

            <div class="mt-2" style="display:inline-block;width:auto;">
                <div class="input-group d-flex align-items-center range-group">
                    <span class="input-group-text">[% text:duration_fallback %]</span>
                    <input type="range" min="100" max="2000" step="50" class="form-range ms-2 me-2" name="anim_cards_duration_range" style="width:200px;" value="
                        [% server:value_t_detail %]
                        ">
                    <input type="number" min="100" max="2000" step="50" class="form-control form-control-sm" name="anim_cards_duration" style="width:100px;" value="
                        [% server:value_t_summary %]
                        ">
                </div>
            </div>

            <div class="mt-2" style="display:inline-block;width:auto;">
                <div class="input-group d-flex align-items-center range-group">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <input type="range" min="0" max="500" step="10" class="form-range ms-2 me-2" name="anim_cards_stagger_range" style="width:200px;" value="
                        [% server:value_t_current %]
                        ">
                    <input type="number" min="0" max="500" step="10" class="form-control form-control-sm" name="anim_cards_stagger" style="width:100px;" value="
                        [% server:value_t_next %]
                        ">
                </div>
            </div>

            <div class="mt-2" style="display:inline-block;width:auto;">
                <div class="input-group d-flex align-items-center range-group">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <input type="range" min="0" max="1" step="0.05" class="form-range ms-2 me-2" name="anim_cards_threshold_range" style="width:200px;" value="
                        [% server:value_t_previous %]
                        ">
                    <input type="number" min="0" max="1" step="0.05" class="form-control form-control-sm" name="anim_cards_threshold" style="width:100px;" value="
                        [% server:additional_value_t %]
                        ">
                </div>
            </div>

            <div class="mt-2" style="display:inline-block;width:auto;">
                <div class="input-group d-flex align-items-center range-group">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <input type="range" min="0" max="400" step="10" class="form-range ms-2 me-2" name="anim_cards_offset_range" style="width:200px;" value="
                        [% server:extended_additional_value_t %]
                        ">
                    <input type="number" min="0" max="400" step="10" class="form-control form-control-sm" name="anim_cards_offset" style="width:100px;" value="
                        [% server:extended_extended_additional_value_t %]
                        ">
                </div>
            </div>

            <div class="mt-3" style="display:block;max-width:760px;">
                <div class="input-group d-flex">
                    <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                    <input type="text" class="form-control form-control-sm opt-same" name="anim_cards_easing" style="min-width:280px;" value="[% server:extended_extended_extended_additional_value_t %]" placeholder="[% _("cubic-bezier(…)") %]" />
                </div>

                    <div class=" kt-ease-segment mt-2" role="group" aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">

                        [% server:prepare_presets %]
                    </div>
                </div>

                <div class="mt-3" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:decrease_alternate %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="reduce_motion" value="1"
                                    [% server:value_themes_array_additional %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div class="mt-4"></div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="anim_hover_enable" value="1"
                                    [% server:value_themes_array_extended %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="anim_hover_master_off" value="1"
                                    [% server:value_themes_array_fallback %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:type_additional %]</span>
                        <select class="form-select form-select-sm opt-same" name="anim_hover_type" style="min-width:160px;">

                            [% server:prepare_h_types %]
                        </select>
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <select class="form-select form-select-sm opt-same" name="anim_hover_tilt_mode" style="min-width:160px;">
                            <option value="follow"
                                [% server:extended_extended_extended_extended_additional_value_t %]
                                >[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                            <option value="fixed"
                                [% server:extended_extended_extended_extended_extended_additional_value_t %]
                                >[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                        </select>
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex align-items-center range-group">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <input type="range" min="0.5" max="2" step="0.1" class="form-range ms-2 me-2" name="anim_hover_tilt_strength_range" style="width:200px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                        <input type="number" min="0.5" max="2" step="0.1" class="form-control form-control-sm" name="anim_hover_tilt_strength" style="width:100px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex align-items-center range-group">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <input type="range" min="0" max="12" step="1" class="form-range ms-2 me-2" name="anim_hover_tilt_z_range" style="width:200px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                        <input type="number" min="0" max="12" step="1" class="form-control form-control-sm" name="anim_hover_tilt_z" style="width:100px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                    </div>
                </div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="anim_hover_tilt_alt" value="1"
                                    [% server:value_themes_array_final %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex align-items-center range-group">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <input type="range" min="1" max="1.2" step="0.01" class="form-range ms-2 me-2" name="anim_hover_scale_range" style="width:200px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                        <input type="number" min="1" max="1.2" step="0.01" class="form-control form-control-sm" name="anim_hover_scale" style="width:100px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex align-items-center range-group">
                        <span class="input-group-text">[% text:duration_fallback %]</span>
                        <input type="range" min="60" max="1000" step="10" class="form-range ms-2 me-2" name="anim_hover_duration_range" style="width:200px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                        <input type="number" min="60" max="1000" step="10" class="form-control form-control-sm" name="anim_hover_duration" style="width:100px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                    </div>
                </div>

                <div class="mt-4"></div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="skeleton_enable" value="1"
                                    [% server:value_themes_array_detail %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="skeleton_for_images" value="1"
                                    [% server:value_themes_array_summary %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="skeleton_for_text" value="1"
                                    [% server:value_themes_array_current %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div style="display:inline-block;width:auto;">
                    <div class="input-group d-flex">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <span class="input-group-text">
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" name="skeleton_shimmer" value="1"
                                    [% server:value_themes_array_next %]
                                    />
                            </label>
                        </span>
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex align-items-center range-group">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <input type="range" min="0" max="24" step="1" class="form-range ms-2 me-2" name="skeleton_radius_range" style="width:200px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                        <input type="number" min="0" max="24" step="1" class="form-control form-control-sm" name="skeleton_radius" style="width:100px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                    </div>
                </div>

                <div class="mt-2" style="display:inline-block;width:auto;">
                    <div class="input-group d-flex align-items-center range-group">
                        <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                        <input type="range" min="300" max="3000" step="100" class="form-range ms-2 me-2" name="skeleton_duration_range" style="width:200px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                        <input type="number" min="300" max="3000" step="100" class="form-control form-control-sm" name="skeleton_duration" style="width:100px;" value="
                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_t %]
                            ">
                    </div>
                </div>
            </div>

            <div id="animPreviewWrap" class="mt-4"
                [% server:value_themes_array_previous %]
                >
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="fw-semibold">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                </div>
                <div id="animPreview" class="preview-grid">
                    <div class="tilt-card">
                        <div class="demo-card">
                            <div class="sk-image ratio-16x9 mb-3">
                                <div class="real-img"></div>
                            </div>
                            <h6 class="sk-text mb-2">[% text:admin_main_themes_title %]</h6>
                            <p class="sk-text small mb-3">[% text:description_other %]</p>
                        </div>
                    </div>

                    <div class="tilt-card">
                        <div class="demo-card">
                            <div class="sk-image ratio-16x9 mb-3">
                                <div class="real-img"></div>
                            </div>
                            <h6 class="sk-text mb-2">[% text:admin_main_themes_admin_main_themes_title %]</h6>
                            <p class="sk-text small mb-3">[% text:description_fallback %]</p>
                        </div>
                    </div>

                    <div class="tilt-card">
                        <div class="demo-card">
                            <div class="sk-image ratio-16x9 mb-3">
                                <div class="real-img"></div>
                            </div>
                            <h6 class="sk-text mb-2">[% text:admin_main_themes_admin_main_themes_admin_main_themes_title %]</h6>
                            <p class="sk-text small mb-3">[% text:a_another %]</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        [% script "Scripts/Pages/main.themes.php" bundle="runtime_primary" %]

        [% script "Scripts/Pages/main.themes.php" bundle="runtime_secondary" %]

    </div>

    [% server:prepare_content_anim_html %]

    <div class="card shadow-sm theme-builder-card">
        <div class="card-body p-0">
            <div class="theme-editor-wrap">
                <div class="theme-editor-left">

                    <div class="card-header align-items-center px-3 theme-builder-header">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <a type="button" class="btn btn-sm btn-light theme-builder-back" href="/admin" aria-label="[% text:management_secondary %]">
                                <i data-feather="arrow-left"></i>
                            </a>
                            <div class="theme-builder-brand"><h3 class="mb-0">[% text:page_secondary %]</h3></div>
                        </div>
                    </div>
                    <div class="accordion theme-accordion" id="themeEditorAccordion">
                        <form action="" id="pageBuilderForm" method="post" enctype="multipart/form-data" data-page-builder-master="true">
                            <input type="hidden" id="pageBuilderSeoDirty" name="page_builder_seo_dirty" value="0">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accContentHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accContentBody" aria-expanded="false" aria-controls="accContentBody">
                                        [% text:content %]
                                    </button>
                                </h2>
                                <div id="accContentBody" class="accordion-collapse collapse" aria-labelledby="accContentHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label"><i data-feather="home" class="me-1"></i>[% text:team_name %] *</label>
                                                <input type="text" class="form-control form-control-solid" name="siteName" value="
                                                    [% server:value_get_settings_alternate %]
                                                    " placeholder="[% text:admin_main_themes_enter %]" />
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label"><i data-feather="type" class="me-1"></i>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_title %] *</label>
                                                <input type="text" class="form-control form-control-solid" name="slogan" value="
                                                    [% server:value_get_settings_additional %]
                                                    " placeholder="[% text:admin_main_themes_admin_main_themes_enter %]" />
                                            </div>

                                            [% server:if_empty_addons_ingame_int_addons_ingame_1 %]
                                                <div class="col-12">
                                                    <label class="form-label">[% text:game_in_game_login %] *</label>
                                                    <input type="text" class="form-control form-control-solid" name="serverAdress" value="
                                                        [% server:value_get_settings_extended %]
                                                        " />
                                                </div>

                                            [% server:else_admin_main_themes_primary %]
                                                <input type="hidden" name="serverAdress" value="
                                                    [% server:value_get_settings_fallback %]
                                                    " />

                                            [% server:end_if_admin_main_themes_primary %]

                                            [% server:prepare_theme_tags_value %]
                                            <input type="hidden" name="tags" value="
                                                [% server:value_theme_tags_value %]
                                                " />
                                            <div class="col-12">
                                                <label class="form-label"><i data-feather="align-left" class="me-1"></i>[% text:description %] *</label>
                                                <textarea data-zonely-editor="native" class="form-control form-control-solid" name="desc" maxlength="155" rows="4" placeholder="[% text:a_enter %]">
                                                    [% server:value_get_settings_final %]
                                                </textarea>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">[% text:admin_main_general_settings_message_secondary %]</label>
                                                <textarea class="form-control" data-toggle="textEditor" name="adress1" rows="5">
                                                    [% server:value_get_settings_detail %]
                                                </textarea>
                                            </div>

                                            [% server:if_strcasecmp_string_selected_theme_name_norix_0 %]
                                                <div class="col-12">
                                                    <label class="form-label">[% text:domain_additional %]</label>
                                                    <textarea class="form-control form-control-solid" name="pagetitle" rows="4">
                                                        [% server:value_get_settings_summary %]
                                                    </textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">[% text:sub_domain %]</label>
                                                    <textarea class="form-control form-control-solid" name="pagesubtitle" rows="4">
                                                        [% server:value_get_settings_current %]
                                                    </textarea>
                                                </div>

                                            [% server:end_if_admin_main_themes_secondary %]
                                        </div>

                                        <input type="hidden" name="mail" value="
                                            [% server:value_get_settings_next %]
                                            " />
                                        <input type="hidden" name="phone" value="
                                            [% server:value_get_settings_previous %]
                                            " />
                                        <input type="hidden" name="whatsapp" value="
                                            [% server:additional_value_get_settings %]
                                            " />
                                        <input type="hidden" name="action" value="update_settings" />

                                        [% server:prepare_csrf_secondary %]
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accLogoHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accLogoBody" aria-expanded="false" aria-controls="accLogoBody">
                                        [% text:logo %]
                                    </button>
                                </h2>
                                <div id="accLogoBody" class="accordion-collapse collapse" aria-labelledby="accLogoHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="theme-logo-thumb" style="background-image:url('[% settings_asset:logo %]')"></div>
                                                <div>
                                                    <div class="fw-semibold">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                    <div class="small text-muted">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                </div>
                                            </div>
                                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#themeLogoModal">
                                                [% text:edit %]
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            [% server:prepare_visible_theme_keys %]

                            [% server:prepare_csrf_alternate %]

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accColorsHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accColorsBody" aria-expanded="false" aria-controls="accColorsBody">
                                        [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]
                                    </button>
                                </h2>
                                <div id="accColorsBody" class="accordion-collapse collapse" aria-labelledby="accColorsHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3 mb-3">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                                                <select class="form-select" data-control="select2" name="defaultTheme">
                                                    <option value="1"
                                                        [% server:additional_value_themes_array %]
                                                        >[% text:admin_main_themes_message_variant %]</option>
                                                    <option value="2"
                                                        [% server:extended_additional_value_themes_array %]
                                                        >[% text:admin_main_themes_message_extended %]</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6 d-none">
                                                <input type="hidden" name="colorPalette" value="
                                                    [% server:extended_extended_additional_value_themes_array %]
                                                    ">
                                            </div>
                                        </div>

                                        [% server:prepare_primary_light %]
                                        <div class="row g-3 mb-4">
                                            <div class="col-12 col-xl-6">
                                                <div class="fw-bold mb-2">[% text:light_tone %]</div>
                                                <div class="theme-main-picker">
                                                    <input type="text" class="form-control form-control-solid coloris instance3 theme-main-input" data-theme="light" value="
                                                        [% server:value_primary_light %]
                                                        ">
                                                </div>
                                                <div class="theme-swatch-grid" data-theme-swatches="light">

                                                    [% server:loop_foreach_main_swatches_as_sw %]
                                                        <button type="button" class="theme-swatch" data-theme-swatch="light" data-color="
                                                            [% server:value_sw %]
                                                            " style="background:
                                                            [% server:value_sw_primary %]
                                                            ;">
                                                            <span class="sel"><i data-feather="check"></i></span>
                                                        </button>

                                                    [% server:end_loop_admin_main_themes %]
                                                </div>
                                                <input type="text" class="form-control form-control-sm d-none" name="--bs-primary" value="
                                                    [% server:value_primary_light_primary %]
                                                    " data-theme-var="--bs-primary">
                                            </div>
                                            <div class="col-12 col-xl-6">
                                                <div class="fw-bold mb-2">[% text:dark_tone %]</div>
                                                <div class="theme-main-picker">
                                                    <input type="text" class="form-control form-control-solid coloris instance3 theme-main-input" data-theme="dark" value="
                                                        [% server:value_primary_dark %]
                                                        ">
                                                </div>
                                                <div class="theme-swatch-grid" data-theme-swatches="dark">

                                                    [% server:loop_foreach_main_swatches_as_sw_primary %]
                                                        <button type="button" class="theme-swatch" data-theme-swatch="dark" data-color="
                                                            [% server:value_sw_secondary %]
                                                            " style="background:
                                                            [% server:value_sw_alternate %]
                                                            ;">
                                                            <span class="sel"><i data-feather="check"></i></span>
                                                        </button>

                                                    [% server:end_loop_admin_main_themes_primary %]
                                                </div>
                                                <input type="text" class="form-control form-control-sm d-none" name="--bs-dark-primary" value="
                                                    [% server:value_primary_dark_primary %]
                                                    " data-theme-var="--bs-dark-primary">
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-12">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                    <div class="fw-bold">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                    <button type="button" class="btn btn-sm btn-light" data-open-drawer="palette">[% text:edit %]</button>
                                                </div>
                                                <div id="paletteLightHost">
                                                    <div id="paletteLightContainer" class="d-none" data-host="paletteLightHost">
                                                        <div class="theme-color-grid">

                                                            [% server:loop_foreach_palette_light_as_key_label %]
                                                                <div class="theme-color-item">
                                                                    <span class="small text-muted">
                                                                        [% server:value_label %]
                                                                    </span>
                                                                    <input type="text" class="form-control form-control-sm coloris instance3" name="
                                                                        [% server:value_key %]
                                                                        " value="
                                                                        [% server:extended_extended_extended_additional_value_themes_array %]
                                                                        " data-theme-var="
                                                                        [% server:value_key_primary %]
                                                                        ">
                                                                </div>

                                                            [% server:end_loop_admin_main_themes_secondary %]
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="paletteDarkHost">
                                                    <div id="paletteDarkContainer" class="d-none" data-host="paletteDarkHost">
                                                        <div class="theme-color-grid">

                                                            [% server:loop_foreach_palette_dark_as_key_label %]
                                                                <div class="theme-color-item">
                                                                    <span class="small text-muted">
                                                                        [% server:value_label_primary %]
                                                                    </span>
                                                                    <input type="text" class="form-control form-control-sm coloris instance3" name="
                                                                        [% server:value_key_secondary %]
                                                                        " value="
                                                                        [% server:extended_extended_extended_extended_additional_value_themes_array %]
                                                                        " data-theme-var="
                                                                        [% server:value_key_alternate %]
                                                                        ">
                                                                </div>

                                                            [% server:end_loop_admin_main_themes_alternate %]
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3 mt-4">
                                            <div class="col-12">
                                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                                    <div class="fw-bold">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                    <button type="button" class="btn btn-sm btn-light" data-open-drawer="important">[% text:edit %]</button>
                                                </div>
                                                <div id="importantLightHost">
                                                    <div id="importantLightContainer" class="d-none" data-host="importantLightHost">
                                                        <div class="theme-color-grid">

                                                            [% server:loop_foreach_important_light_as_key_label %]
                                                                <div class="theme-color-item">
                                                                    <span class="small text-muted">
                                                                        [% server:value_label_secondary %]
                                                                    </span>
                                                                    <input type="text" class="form-control form-control-sm coloris instance3" name="
                                                                        [% server:value_key_additional %]
                                                                        " value="
                                                                        [% server:extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                                        " data-theme-var="
                                                                        [% server:value_key_extended %]
                                                                        ">
                                                                </div>

                                                            [% server:end_loop_admin_main_themes_additional %]
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="importantDarkHost">
                                                    <div id="importantDarkContainer" class="d-none" data-host="importantDarkHost">
                                                        <div class="theme-color-grid">

                                                            [% server:loop_foreach_important_dark_as_key_label %]
                                                                <div class="theme-color-item">
                                                                    <span class="small text-muted">
                                                                        [% server:value_label_alternate %]
                                                                    </span>
                                                                    <input type="text" class="form-control form-control-sm coloris instance3" name="
                                                                        [% server:value_key_fallback %]
                                                                        " value="
                                                                        [% server:extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                                        " data-theme-var="
                                                                        [% server:value_key_final %]
                                                                        ">
                                                                </div>

                                                            [% server:end_loop_admin_main_themes_extended %]
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accWidthHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accWidthBody" aria-expanded="false" aria-controls="accWidthBody">
                                        [% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]
                                    </button>
                                </h2>
                                <div id="accWidthBody" class="accordion-collapse collapse" aria-labelledby="accWidthHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="input-group d-flex mb-3">
                                            <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                            <input type="number" class="form-control form-control-solid" name="container_width" min="960" max="2200" step="10" value="
                                                [% server:extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                " placeholder="1200">
                                        </div>
                                        <div class="input-group d-flex mb-3">
                                            <span class="input-group-text">[% text:main_alternate %]</span>
                                            <span class="input-group-text">
                                                <label class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" name="collapse" value="1"
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                        />
                                                </label>
                                            </span>
                                        </div>

                                        <div id="alignGroup"
                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                            >
                                            <div class="input-group d-flex mb-2">
                                                <span class="input-group-text">[% text:left_align %]</span>
                                                <span class="input-group-text">
                                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                                        <input class="form-check-input" type="checkbox" name="align_left" value="1"
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                            />
                                                    </label>
                                                </span>
                                            </div>
                                            <div class="input-group d-flex mb-2">
                                                <span class="input-group-text">[% text:right_align %]</span>
                                                <span class="input-group-text">
                                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                                        <input class="form-check-input" type="checkbox" name="align_right" value="1"
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                            />
                                                    </label>
                                                </span>
                                            </div>
                                            <div class="input-group d-flex">
                                                <span class="input-group-text">[% text:center %]</span>
                                                <span class="input-group-text">
                                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                                        <input class="form-check-input" type="checkbox" name="center" value="1"
                                                            [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                                            />
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accBgHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accBgBody" aria-expanded="false" aria-controls="accBgBody">
                                        [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]
                                    </button>
                                </h2>
                                <div id="accBgBody" class="accordion-collapse collapse" aria-labelledby="accBgHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <p>[% text:image_fallback %]</p>
                                        <div class="input-group d-flex mb-3">
                                            <span class="input-group-text">
                                                <div class="image-input image-input-outline ze-wide-image-input theme-bg-image-input" style="width:100%;" data-zonely-image-input="true">
                                                    <div class="image-input-wrapper d-flex align-items-center w-250px" style="background: url([% settings_asset:header %]);"></div>
                                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                                        <i data-feather="edit-2"></i>
                                                        <input type="file" name="header" accept="image/*" data-zonely-image-managed="theme.header" />
                                                        <input type="hidden" name="header_remove" />
                                                    </label>
                                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                                        <i data-feather="rotate-ccw"></i>
                                                    </span>
                                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                                        <i data-feather="trash-2"></i>
                                                    </span>
                                                </div>
                                            </span>
                                        </div>

                                        <p>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</p>
                                        <div class="input-group d-flex mb-3">
                                            <span class="input-group-text">
                                                <div class="image-input image-input-outline ze-wide-image-input theme-bg-image-input" style="width:100%;" data-zonely-image-input="true">
                                                    <div class="image-input-wrapper d-flex align-items-center w-250px" style="background: url([% settings_asset:light %]);"></div>
                                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                                        <i data-feather="edit-2"></i>
                                                        <input type="file" name="lightimage" accept="image/*" data-zonely-image-managed="theme.light" />
                                                        <input type="hidden" name="lightbg_remove" />
                                                    </label>
                                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                                        <i data-feather="rotate-ccw"></i>
                                                    </span>
                                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                                        <i data-feather="trash-2"></i>
                                                    </span>
                                                </div>
                                            </span>
                                        </div>

                                        <p>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</p>
                                        <div class="input-group d-flex">
                                            <span class="input-group-text">
                                                <div class="image-input image-input-outline ze-wide-image-input theme-bg-image-input" style="width:100%;" data-zonely-image-input="true">
                                                    <div class="image-input-wrapper d-flex align-items-center w-250px" style="background: url([% settings_asset:dark %]);"></div>
                                                    <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:change %]">
                                                        <i data-feather="edit-2"></i>
                                                        <input type="file" name="image" accept="image/*" data-zonely-image-managed="theme.dark" />
                                                        <input type="hidden" name="bg_remove" />
                                                    </label>
                                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:cancel_secondary %]">
                                                        <i data-feather="rotate-ccw"></i>
                                                    </span>
                                                    <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click" title="[% text:remove_title %]">
                                                        <i data-feather="trash-2"></i>
                                                    </span>
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accFontsHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accFontsBody" aria-expanded="false" aria-controls="accFontsBody">
                                        [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]
                                    </button>
                                </h2>
                                <div id="accFontsBody" class="accordion-collapse collapse" aria-labelledby="accFontsHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body theme-editor-fonts">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                                                <select class="form-select" name="font_base">
                                                    <option value="Poppins, sans-serif"
                                                        [% server:value_font_base %]
                                                        >[% _("Poppins") %]</option>
                                                    <option value="Manrope, sans-serif"
                                                        [% server:value_font_base_primary %]
                                                        >[% _("Manrope") %]</option>
                                                    <option value="Sora, sans-serif"
                                                        [% server:value_font_base_secondary %]
                                                        >[% _("Sora") %]</option>
                                                    <option value="Space Grotesk, sans-serif"
                                                        [% server:value_font_base_alternate %]
                                                        >[% _("Space Grotesk") %]</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <label class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_title %]</label>
                                                <select class="form-select" name="font_heading">
                                                    <option value="Playfair Display, serif"
                                                        [% server:value_font_heading %]
                                                        >[% _("Playfair Display") %]</option>
                                                    <option value="DM Serif Display, serif"
                                                        [% server:value_font_heading_primary %]
                                                        >[% _("DM Serif Display") %]</option>
                                                    <option value="Cormorant Garamond, serif"
                                                        [% server:value_font_heading_secondary %]
                                                        >[% _("Cormorant Garamond") %]</option>
                                                    <option value="Spectral, serif"
                                                        [% server:value_font_heading_alternate %]
                                                        >[% _("Spectral") %]</option>
                                                </select>
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label class="form-label">[% _("Base (px)") %]</label>
                                                <input type="number" class="form-control" name="font_size_base" value="
                                                    [% server:value_font_size_base %]
                                                    " min="12" max="22" />
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label class="form-label">[% _("H1 (px)") %]</label>
                                                <input type="number" class="form-control" name="font_size_h1" value="
                                                    [% server:value_font_size_h1 %]
                                                    " min="24" max="54" />
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label class="form-label">[% _("H2 (px)") %]</label>
                                                <input type="number" class="form-control" name="font_size_h2" value="
                                                    [% server:value_font_size_h2 %]
                                                    " min="20" max="48" />
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label class="form-label">[% _("H3 (px)") %]</label>
                                                <input type="number" class="form-control" name="font_size_h3" value="
                                                    [% server:value_font_size_h3 %]
                                                    " min="18" max="40" />
                                            </div>
                                            <div class="col-6 col-md-3">
                                                <label class="form-label">[% _("P (px)") %]</label>
                                                <input type="number" class="form-control" name="font_size_p" value="
                                                    [% server:value_font_size_p %]
                                                    " min="12" max="22" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accAnimHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accAnimBody" aria-expanded="false" aria-controls="accAnimBody">
                                        [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]
                                    </button>
                                </h2>
                                <div id="accAnimBody" class="accordion-collapse collapse" aria-labelledby="accAnimHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="d-grid gap-2">
                                            <button type="button" class="btn btn-light text-start" data-open-drawer="logo">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>
                                            <button type="button" class="btn btn-light text-start" data-open-drawer="content">[% text:admin_main_themes_content %]</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accNavbarHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accNavbarBody" aria-expanded="false" aria-controls="accNavbarBody">
                                        [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]
                                    </button>
                                </h2>
                                <div id="accNavbarBody" class="accordion-collapse collapse" aria-labelledby="accNavbarHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="theme-panel theme-panel-nav">

                                            <div class="card mt-10">
                                                <div class="card-header">
                                                    <h3 class="card-title">[% text:menus %]</h3>
                                                    <div class="card-toolbar">
                                                        <button type="button" class="btn btn-light-info" id="drawer_menus_add_button" data-theme-workspace-open="navbar-form">[% text:admin_main_themes_add %]</button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="menus-container" class="d-flex flex-wrap gap-4 justify-content-center"></div>

                                                    [% script "Scripts/Pages/main.themes.php" bundle="runtime_alternate" %]

                                                </div>
                                            </div>

                                            [% script "Scripts/Pages/main.themes.php" bundle="form_submit" %]

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accFooterHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accFooterBody" aria-expanded="false" aria-controls="accFooterBody">
                                        [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]
                                    </button>
                                </h2>
                                <div id="accFooterBody" class="accordion-collapse collapse" aria-labelledby="accFooterHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="theme-panel theme-panel-footer">
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h4 class="card-title mb-0">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label">[% _("Facebook") %]</label>
                                                            <input type="text" class="form-control form-control-solid" name="facebook" form="pageBuilderForm" value="
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                                                " />
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label">[% _("X") %]</label>
                                                            <input type="text" class="form-control form-control-solid" name="twitter" form="pageBuilderForm" value="
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                                                " />
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label">[% _("Instagram") %]</label>
                                                            <input type="text" class="form-control form-control-solid" name="instagram" form="pageBuilderForm" value="
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                                                " />
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label">[% _("YouTube") %]</label>
                                                            <input type="text" class="form-control form-control-solid" name="youtube" form="pageBuilderForm" value="
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                                                " />
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label">[% _("Discord") %]</label>
                                                            <input type="text" class="form-control form-control-solid" name="discord" form="pageBuilderForm" value="
                                                                [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                                                " />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card mt-10">
                                                <div class="card-header">
                                                    <h3 class="card-title">[% _("Footer") %]</h3>
                                                    <div class="card-toolbar">
                                                        <button type="button" class="btn btn-light-info" id="drawer_footer_menus_add_button" data-theme-workspace-open="footer-form">[% text:admin_main_themes_add %]</button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="footer-kanban-container" class="d-flex flex-wrap gap-4 justify-content-center col-12"></div>

                                                    [% script "Scripts/Pages/main.themes.php" bundle="runtime_additional" %]

                                                </div>
                                            </div>

                                            [% script "Scripts/Pages/main.themes.php" bundle="form_submit_primary" %]

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accCssHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accCssBody" aria-expanded="false" aria-controls="accCssBody">
                                        [% text:css %]
                                    </button>
                                </h2>
                                <div id="accCssBody" class="accordion-collapse collapse" aria-labelledby="accCssHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">

                                        <div id="cssForm" data-page-builder-scope="css">
                                            <div class="card shadow-sm">
                                                <div class="card-header align-items-center">
                                                    <h3 class="card-title">[% text:extra_css %]</h3>
                                                </div>
                                                <div class="card-body p-0">
                                                    <textarea id="codeEditor32" class="text-white" name="css">
                                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_get_settings %]
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>

                                        [% script "Scripts/Pages/main.themes.php" bundle="form_submit_secondary" %]

                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header" id="accSeoHead">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accSeoBody" aria-expanded="false" aria-controls="accSeoBody">
                                        [% text:seo_additional %]
                                    </button>
                                </h2>
                                <div id="accSeoBody" class="accordion-collapse collapse" aria-labelledby="accSeoHead" data-bs-parent="#themeEditorAccordion">
                                    <div class="accordion-body">
                                        <div class="d-flex align-items-center justify-content-between gap-3">
                                            <div>
                                                <div class="fw-semibold">[% text:seo_content %]</div>
                                                <div class="small text-muted">[% text:seo_title_and %]</div>
                                            </div>
                                            <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#themeSeoModal">
                                                [% text:edit %]
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="theme-editor-resizer" id="themeEditorResizer" role="separator" aria-orientation="vertical" aria-label="[% text:setting_panel %]" tabindex="0"><span></span></div>
                <div class="theme-editor-right">
                    <div class="theme-preview-shell">
                        <div class="theme-preview-workspace" id="themePreviewWorkspace">
                            <div class="theme-preview-workspace-tabs">
                                <button type="button" class="active" data-theme-workspace-tab="navbar"><i data-feather="menu"></i>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>
                            </div>
                            <div class="theme-preview-workspace-panel active" id="themeWorkspaceNavbar"></div>
                        </div>

                        <div class="theme-preview-stage">
                            <div id="themePreviewFrame" class="theme-preview-frame">
                                <iframe id="themePreviewIframe" class="theme-preview-iframe" title="[% _("Canlı tema önizlemesi") %]" src="about:blank" data-preview-url="
                                    [% server:value_preview_base %]
                                    "></iframe>
                            </div>
                        </div>

                        <div class="theme-preview-footer-dock is-collapsed" id="themePreviewFooterDock">
                            <div class="theme-preview-footer-dock-head">
                                <div class="theme-preview-footer-dock-title"><i data-feather="layout"></i>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                <div class="theme-preview-footer-dock-actions">
                                    <button type="button" class="btn btn-sm" id="drawer_footer_menus_add_button_dock" data-theme-workspace-open="footer-form">[% text:admin_main_themes_add %]</button>
                                    <button type="button" class="theme-preview-footer-dock-toggle" data-theme-footer-dock-toggle aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                        <i data-feather="chevron-down"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="theme-preview-footer-dock-body" id="themePreviewFooterDockBody"></div>
                        </div>

                        <div class="theme-preview-bottom-sheet" id="themeWorkspaceSheet" aria-hidden="true">
                            <div class="theme-preview-bottom-sheet-head">
                                <div class="theme-preview-bottom-sheet-title" id="themeWorkspaceSheetTitle">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                <button type="button" class="theme-preview-bottom-sheet-close" data-theme-sheet-close aria-label="[% text:close %]">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <div class="theme-preview-bottom-sheet-body" id="themeWorkspaceSheetBody"></div>
                        </div>

                        <div id="themeDrawer" class="theme-drawer">
                            <div class="theme-drawer-header">
                                <div class="fw-bold" id="themeDrawerTitle">[% text:setting %]</div>
                                <button type="button" class="btn btn-sm btn-light" id="btnCloseDrawer">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <div class="theme-drawer-content" id="themeDrawerContent"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="themeBuilderSaveDock" class="theme-builder-save-dock"></div>
        </div>
    </div>

    <div class="modal fade" id="themeSeoModal" data-page-builder-owned="1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:seo_secondary %]</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% _("Close") %]"></button>
                </div>
                <div class="modal-body" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies=".modal-header" data-kt-scroll-offset="80px">
                    <div class="theme-panel theme-panel-seo seo-global-mode" id="seo_panel">
                        <ul class="nav nav-tabs seo-tabs seo-bootstrap-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button type="button" class="nav-link seo-tab-btn active" data-seo-tab="global" role="tab">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button type="button" class="nav-link seo-tab-btn" data-seo-tab="pages" role="tab">[% text:page_extended %]</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button type="button" class="nav-link seo-tab-btn" data-seo-tab="settings" role="tab">[% text:settings_alternate %]</button>
                            </li>
                        </ul>
                        <div class="seo-shell">
                            <aside class="seo-pages-pane seo-pages-pane-custom">
                                <div class="seo-pages-searchbar">
                                    <input type="text" class="form-control form-control-sm" id="seo_search_pages" placeholder="[% text:page_variant %]">
                                    <button type="button" class="btn btn-sm seo-pages-search-btn" id="seo_open_picker" aria-label="[% text:page_variant %]">[% _("Ara") %]</button>
                                </div>
                                <div class="seo-pages-caption">[% text:pages_alternate %]</div>
                                <ul class="nav nav-tabs flex-column seo-pages-list-tabs" id="seo-pages-list"></ul>
                            </aside>

                            <section class="seo-editor-pane">
                                <div id="seo-form" data-page-builder-scope="seo">
                                    <input type="hidden" name="route" id="seo_route">
                                    <input type="hidden" name="path_pattern" id="seo_path_pattern">
                                    <input type="hidden" name="route_label" id="seo_route_label">
                                    <input type="hidden" name="source" id="seo_source">
                                    <input type="hidden" name="detected" id="seo_detected" value="1">
                                    <input type="hidden" name="og_svg_extra_json" id="seo_og_svg_extra_json" value="[]">
                                    <input type="hidden" name="image" id="seo_image">
                                    <input type="hidden" name="image_mode" id="seo_image_mode" value="url">
                                    <input type="hidden" name="embed_logo" id="seo_embed_logo">
                                    <input type="hidden" name="embed_color" id="seo_embed_color" value="#5865f2">
                                    <input type="file" name="embed_logo_file" id="seo_embed_logo_file" accept="image/*" class="d-none">
                                    <input type="hidden" name="favicon_source" id="seo_favicon_source" value="settings">
                                    <input type="hidden" name="favicon_url" id="seo_favicon_url" value="">
                                    <input type="file" name="favicon_file" id="seo_favicon_file" accept="image/*" class="d-none">
                                    <input class="d-none" type="checkbox" name="is_active" id="seo_is_active" value="1" checked>

                                    <div class="seo-controlbar">
                                        <div class="seo-controlbar-title" data-seo-page-only>
                                            <div>
                                                <div class="fw-bold" id="seo_current_label">[% _("SEO") %]</div>
                                                <div class="small text-muted" id="seo_current_route"></div>
                                            </div>
                                        </div>
                                        <div class="seo-controlbar-actions">
                                            <label class="seo-global-mode-switch form-check form-switch form-check-custom form-check-solid mb-0" data-seo-global-only title="[% text:single_seo_as %]">
                                                <span class="form-check-label">[% text:single_seo_as %]</span>
                                                <input class="form-check-input" type="checkbox" name="global_mode" id="seo_global_mode" value="1" aria-label="[% text:single_seo_as %]">
                                            </label>
                                        </div>
                                    </div>

                                    <div class="seo-editor-body" id="seo_editor_body">
                                        <div data-seo-main-only>
                                            <div class="seo-preview-row seo-preview-row-single">
                                                <div class="seo-browser-preview seo-live-seo-workspace">
                                                    <div class="seo-browser-icon-wrap">
                                                        <div class="seo-favicon-card">
                                                            <button type="button" class="seo-favicon-clear" id="seo_favicon_clear" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                            <label class="seo-browser-icon seo-favicon-upload-target" id="seo_preview_favicon" for="seo_favicon_file" title="[% text:admin_main_themes_upload %]">
                                                                <img id="seo_preview_favicon_img" class="seo-favicon-preview-img" alt="">
                                                                <span class="seo-favicon-edit-badge"><i data-feather="edit-2"></i></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="seo-browser-main">
                                                        <div class="seo-browser-bar">
                                                            <div class="seo-browser-dots">
                                                                <span></span><span></span><span></span>
                                                            </div>
                                                            <div class="seo-browser-tab seo-browser-tab-editable">
                                                                <div class="seo-browser-tab-icon" id="seo_preview_tab_favicon">
                                                                    <img id="seo_preview_tab_favicon_img" class="seo-favicon-preview-img" alt="">
                                                                </div>
                                                                <input type="text" id="seo_title" name="title" class="seo-browser-title-input" placeholder="%page_title%">
                                                                <div class="seo-browser-close">×</div>
                                                            </div>
                                                        </div>

                                                        <div class="seo-preview-inline-editor">
                                                            <input type="hidden" id="seo_title_suffix" name="title_suffix" value="">
                                                            <div class="seo-token-subtitle" aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                <span>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                                                <button type="button" class="seo-token-chip" data-seo-token="%site_name%">%site_name%</button>
                                                                <button type="button" class="seo-token-chip" data-seo-token="%page_title%">%page_title%</button>
                                                                <button type="button" class="seo-token-chip" data-seo-token="%description%">%description%</button>
                                                            </div>

                                                            <div class="seo-live-field seo-live-description seo-preview-description-field">
                                                                <div class="seo-mini-toolbar">
                                                                    <span><i data-feather="align-left"></i>[% text:description %]</span>
                                                                    <span class="seo-desc-count" id="seo_desc_count">0/500</span>
                                                                </div>
                                                                <textarea data-zonely-editor="native" data-no-persist="1" id="seo_description" name="description" maxlength="500" rows="4" class="form-control seo-description-editor" placeholder="%description%" aria-label="[% text:description %]"></textarea>
                                                            </div>
                                                            <div class="seo-og-switch-line">
                                                                <label class="seo-embed-color-line seo-embed-color-line-clean seo-embed-color-line-inline" for="seo_embed_color_picker" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                    <i data-feather="droplet"></i>
                                                                    <input type="color" id="seo_embed_color_picker" class="form-control form-control-color" value="#5865f2">
                                                                </label>
                                                                <label class="form-check form-switch form-check-custom form-check-solid mb-0">
                                                                    <input class="form-check-input" type="checkbox" name="og_svg_enabled" id="seo_og_svg_enabled" value="1">
                                                                    <span class="form-check-label">[% _("OG Image") %]</span>
                                                                </label>
                                                            </div>

                                                            <div class="seo-section seo-og-editor-section seo-hidden" id="seo_svg_options">
                                                                <div class="seo-designer-card seo-froala-card">
                                                                    <div class="seo-designer-main seo-designer-main-single">
                                                                        <div class="seo-canvas-stage">
                                                                            <div class="seo-og-canvas" id="seo_og_canvas">
                                                                                <div class="seo-og-canvas-bg" id="seo_og_canvas_bg"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="seo-froala-toolbar" role="toolbar" aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                            <div class="seo-froala-group">
                                                                                <button type="button" class="seo-tool-btn is-primary" id="seo_designer_add_text" title="[% text:footer_menus_update_message_additional %]" aria-label="[% text:footer_menus_update_message_additional %]">
                                                                                    <i data-feather="type"></i>
                                                                                </button>
                                                                                <button type="button" class="seo-tool-btn" id="seo_designer_add_emoji" title="[% _("Emoji") %]" aria-label="[% _("Emoji") %]">
                                                                                    <i data-feather="smile"></i>
                                                                                </button>

                                                                                <div class="seo-froala-dropdown">
                                                                                    <button type="button" class="seo-tool-btn" data-seo-froala-menu="seo_emoji_menu" title="[% text:admin_main_themes_select %]" aria-label="[% text:admin_main_themes_select %]">
                                                                                        <i data-feather="more-horizontal"></i>
                                                                                    </button>
                                                                                    <div class="seo-froala-menu seo-froala-menu-sm" id="seo_emoji_menu">
                                                                                        <div class="seo-froala-menu-title">[% text:quick_alternate %]</div>
                                                                                        <div class="seo-emoji-palette" id="seo_emoji_palette">
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="🔥">🔥</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="⚡">⚡</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="🎮">🎮</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="💎">💎</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="🚀">🚀</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="✨">✨</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="🛒">🛒</button>
                                                                                            <button type="button" class="seo-emoji-chip" data-emoji="🟢">🟢</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="seo-designer-dropdown seo-froala-dropdown">
                                                                                    <button type="button" class="seo-tool-btn" id="seo_image_dropdown_toggle" title="[% text:image %]" aria-label="[% text:image %]">
                                                                                        <i data-feather="image"></i>
                                                                                    </button>
                                                                                    <div class="seo-image-dropdown seo-froala-menu" id="seo_image_dropdown">
                                                                                        <div class="seo-froala-menu-title"><i data-feather="image"></i>[% text:image_add_alternate %]</div>
                                                                                        <div class="seo-image-drop-actions seo-image-drop-actions-clean">
                                                                                            <label class="seo-tool-btn justify-content-center mb-0" for="seo_layer_image_file">
                                                                                                <i data-feather="upload-cloud"></i>[% text:admin_main_themes_admin_main_themes_upload %]
                                                                                            </label>
                                                                                            <input type="file" id="seo_layer_image_file" accept="image/*" class="d-none">
                                                                                            <div class="seo-upload-hint" id="seo_layer_image_status"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <button type="button" class="seo-tool-btn" id="seo_designer_clear" title="[% text:footer_menus_update_message_alternate %]" aria-label="[% text:footer_menus_update_message_alternate %]">
                                                                                    <i data-feather="trash-2"></i>
                                                                                </button>
                                                                            </div>

                                                                            <div class="seo-froala-group seo-froala-color-tools">
                                                                                <span class="seo-froala-color-field" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                                    <i data-feather="droplet"></i>
                                                                                    <input type="color" id="seo_og_svg_bg" name="og_svg_bg" class="form-control form-control-color" value="#111827">
                                                                                </span>
                                                                                <span class="seo-froala-color-field" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                                    <i data-feather="type"></i>
                                                                                    <input type="color" id="seo_og_svg_fg" name="og_svg_fg" class="form-control form-control-color" value="#ffffff">
                                                                                </span>
                                                                            </div>

                                                                            <div class="seo-froala-group seo-froala-selected-tools">
                                                                                <div class="seo-froala-dropdown">
                                                                                    <button type="button" class="seo-tool-btn" data-seo-froala-menu="seo_layer_content_menu" title="[% text:content %]" aria-label="[% text:content %]">
                                                                                        <i data-feather="edit-3"></i>
                                                                                    </button>
                                                                                    <div class="seo-froala-menu" id="seo_layer_content_menu">
                                                                                        <div class="seo-froala-menu-title">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                                                        <input type="text" id="seo_layer_text_prop" class="form-control" placeholder="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                                    </div>
                                                                                </div>

                                                                                <div class="seo-froala-dropdown">
                                                                                    <button type="button" class="seo-tool-btn" data-seo-froala-menu="seo_layer_position_menu" title="[% text:users_view_users_view_users_view_users_view_users_view_users_view_users_view_message %]" aria-label="[% text:users_view_users_view_users_view_users_view_users_view_users_view_users_view_message %]">
                                                                                        <i data-feather="move"></i>
                                                                                    </button>
                                                                                    <div class="seo-froala-menu seo-froala-menu-lg" id="seo_layer_position_menu">
                                                                                        <div class="seo-froala-menu-title">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_and %]</div>
                                                                                        <div class="seo-prop-grid seo-layer-props-grid">
                                                                                            <div>
                                                                                                <label for="seo_layer_x_prop">[% _("X") %]</label>
                                                                                                <input type="number" id="seo_layer_x_prop" class="form-control" min="0" max="1200" step="1">
                                                                                            </div>
                                                                                            <div>
                                                                                                <label for="seo_layer_y_prop">[% _("Y") %]</label>
                                                                                                <input type="number" id="seo_layer_y_prop" class="form-control" min="0" max="630" step="1">
                                                                                            </div>
                                                                                            <div>
                                                                                                <label for="seo_layer_w_prop">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                                                                                                <input type="number" id="seo_layer_w_prop" class="form-control" min="20" max="1200" step="1">
                                                                                            </div>
                                                                                            <div>
                                                                                                <label for="seo_layer_h_prop">[% text:admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_admin_main_advertising_message %]</label>
                                                                                                <input type="number" id="seo_layer_h_prop" class="form-control" min="20" max="630" step="1">
                                                                                            </div>
                                                                                            <div class="seo-prop-span-2">
                                                                                                <label for="seo_layer_fit_prop">[% _("Fit") %]</label>
                                                                                                <select id="seo_layer_fit_prop" class="form-select">
                                                                                                    <option value="cover">[% _("cover") %]</option>
                                                                                                    <option value="contain">[% _("contain") %]</option>
                                                                                                    <option value="fill">[% _("fill") %]</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="seo-froala-dropdown">
                                                                                    <button type="button" class="seo-tool-btn" data-seo-froala-menu="seo_layer_style_menu" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]" aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                                        <i data-feather="sliders"></i>
                                                                                    </button>
                                                                                    <div class="seo-froala-menu seo-froala-menu-lg" id="seo_layer_style_menu">
                                                                                        <div class="seo-froala-menu-title">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                                                        <div class="seo-prop-grid seo-layer-props-grid">
                                                                                            <div>
                                                                                                <label for="seo_layer_size_prop">[% text:size %]</label>
                                                                                                <input type="number" id="seo_layer_size_prop" class="form-control" min="10" max="180" step="1">
                                                                                            </div>
                                                                                            <div>
                                                                                                <label for="seo_layer_weight_prop">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                                                                                                <select id="seo_layer_weight_prop" class="form-select">
                                                                                                    <option value="300">300</option>
                                                                                                    <option value="400">400</option>
                                                                                                    <option value="500">500</option>
                                                                                                    <option value="600">600</option>
                                                                                                    <option value="700">700</option>
                                                                                                    <option value="800">800</option>
                                                                                                    <option value="900">900</option>
                                                                                                </select>
                                                                                            </div>
                                                                                            <div>
                                                                                                <label for="seo_layer_font_prop">[% _("Font") %]</label>
                                                                                                <select id="seo_layer_font_prop" class="form-select">
                                                                                                    <option value="">[% text:theme_additional %]</option>
                                                                                                    <option value="
                                                                                                        [% server:value_font_base_additional %]
                                                                                                        ">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                                                                                                    <option value="
                                                                                                        [% server:value_font_heading_additional %]
                                                                                                        ">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_title %]</option>
                                                                                                    <option value="Arial, sans-serif">[% _("Arial") %]</option>
                                                                                                    <option value="Georgia, serif">[% _("Georgia") %]</option>
                                                                                                    <option value="monospace">[% _("Monospace") %]</option>
                                                                                                </select>
                                                                                            </div>
                                                                                            <div>
                                                                                                <label for="seo_layer_color_prop">[% text:color %]</label>
                                                                                                <input type="color" id="seo_layer_color_prop" class="form-control form-control-color w-100" value="#ffffff">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="seo-froala-dropdown">
                                                                                    <button type="button" class="seo-tool-btn" data-seo-froala-menu="seo_layers_menu" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]" aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                                                        <i data-feather="layers"></i>
                                                                                    </button>
                                                                                    <div class="seo-froala-menu seo-froala-menu-wide" id="seo_layers_menu">
                                                                                        <div class="seo-froala-menu-head">
                                                                                            <div class="seo-froala-menu-title mb-0">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                                                            <button type="button" class="btn btn-sm btn-light-danger" id="seo_layer_delete">
                                                                                                <i data-feather="trash-2"></i>[% text:admin_main_themes_admin_main_themes_admin_main_themes_delete %]
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="seo-layer-list" id="seo_layer_list"></div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="seo-designer-hidden-fields">
                                                                        <label class="form-check form-switch form-check-custom form-check-solid">
                                                                            <input class="form-check-input" type="checkbox" name="og_svg_random_bg" id="seo_og_svg_random_bg" value="1">
                                                                            <span class="form-check-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                                                        </label>
                                                                        <input type="range" min="70" max="150" id="seo_og_svg_scale" name="og_svg_scale" class="form-range">
                                                                        <input type="text" id="seo_og_svg_text" name="og_svg_text" class="form-control">
                                                                        <input type="text" id="seo_og_svg_subtext" name="og_svg_subtext" class="form-control">
                                                                        <input type="text" id="seo_og_svg_emoji" name="og_svg_emoji" class="form-control">
                                                                        <input type="text" id="seo_og_svg_bg_image" name="og_svg_bg_image" class="form-control">
                                                                        <input type="file" id="seo_og_bg_file" name="og_bg_file" accept="image/*" />
                                                                        <button type="button" id="seo_og_bg_clear" class="btn btn-sm btn-light-danger">[% _("Kaldır") %]</button>
                                                                        <input type="text" id="seo_extra_text" class="form-control">
                                                                        <input type="number" id="seo_extra_size" class="form-control" value="34">
                                                                        <input type="color" id="seo_extra_color" class="form-control form-control-color w-100" value="#ffffff">
                                                                        <input type="number" id="seo_extra_x" class="form-control" value="120">
                                                                        <input type="number" id="seo_extra_y" class="form-control" value="480">
                                                                        <button type="button" class="btn btn-light-primary" id="seo_add_extra">[% text:admin_main_themes_admin_main_themes_admin_main_themes_add %]</button>
                                                                        <div id="seo_extra_list"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="seo-embed-side-card seo-embed-side-card-clean" id="seo_embed_side_card">
                                                    <div class="seo-thumbnail-copy">
                                                        <strong>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</strong>
                                                    </div>
                                                    <div class="seo-embed-logo-wrap">
                                                        <label class="seo-embed-logo-box" for="seo_embed_logo_file" id="seo_embed_logo_preview" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_upload %]">
                                                            <i data-feather="image"></i>
                                                            <span class="seo-thumbnail-upload-text">[% text:admin_main_themes_admin_main_themes_upload %]</span>
                                                        </label>
                                                        <button type="button" class="seo-embed-logo-clear" id="seo_embed_logo_clear" title="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]"><i data-feather="x"></i></button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="seo-grid-3 seo-meta-grid mt-3" data-seo-main-only>
                                                <div class="seo-keyword-field">
                                                    <label for="seo_keyword_entry" class="form-label"><i data-feather="hash"></i>[% text:tags %]</label>
                                                    <input type="hidden" id="seo_keywords" name="keywords" value="">
                                                    <div class="seo-tag-editor" id="seo_keyword_editor">
                                                        <div class="seo-tag-list" id="seo_keyword_tags"></div>
                                                        <input type="text" id="seo_keyword_entry" class="seo-tag-input" placeholder="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                    </div>
                                                </div>
                                                <div data-seo-page-only>
                                                    <label for="seo_robots" class="form-label"><i data-feather="shield"></i>[% _("Robots") %]</label>
                                                    <select id="seo_robots" name="robots" class="form-select">
                                                        <option value="index,follow">[% _("index,follow") %]</option>
                                                        <option value="noindex,follow">[% _("noindex,follow") %]</option>
                                                        <option value="index,nofollow">[% _("index,nofollow") %]</option>
                                                        <option value="noindex,nofollow">[% _("noindex,nofollow") %]</option>
                                                    </select>
                                                </div>
                                                <div data-seo-page-only>
                                                    <label for="seo_canonical_url" class="form-label"><i data-feather="link"></i>[% _("Canonical") %]</label>
                                                    <input type="text" id="seo_canonical_url" name="canonical_url" class="form-control" placeholder="[% _("/banned") %]">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="seo-section seo-settings-section" data-seo-settings-only>
                                            <div class="seo-settings-grid seo-settings-stack">
                                                <div class="seo-settings-card seo-settings-card-rss">
                                                    <div class="seo-settings-card-head">
                                                        <div>
                                                            <div class="seo-settings-card-title mb-1">[% _("RSS") %]</div>
                                                            <div class="seo-settings-card-desc">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</div>
                                                        </div>
                                                        <label class="form-check form-switch form-check-custom form-check-solid mb-0 seo-setting-switch">
                                                            <input class="form-check-input" type="checkbox" name="rss_enabled" id="seo_rss_enabled" value="1">
                                                            <span class="form-check-label">[% text:active %]</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="seo-settings-card seo-settings-card-animation">
                                                    <div class="seo-settings-card-head seo-settings-card-head-static">
                                                        <div>
                                                            <div class="seo-settings-card-title mb-1">[% text:title_and_alternate %]</div>
                                                            <div class="seo-settings-card-desc">[% text:and_select %]</div>
                                                        </div>
                                                    </div>

                                                    <div class="seo-settings-option-list">
                                                        <label class="seo-settings-option">
                                                            <span class="seo-settings-option-copy">
                                                                <strong>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_title %]</strong>
                                                                <small>[% text:title_as %]</small>
                                                            </span>
                                                            <span class="form-check form-switch form-check-custom form-check-solid mb-0">
                                                                <input class="form-check-input" type="checkbox" name="title_marquee_enabled" id="seo_title_marquee_enabled" value="1">
                                                            </span>
                                                        </label>

                                                        <label class="seo-settings-option">
                                                            <span class="seo-settings-option-copy">
                                                                <strong>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</strong>
                                                                <small>[% text:shows %]</small>
                                                            </span>
                                                            <span class="form-check form-switch form-check-custom form-check-solid mb-0">
                                                                <input class="form-check-input" type="checkbox" name="title_notification_enabled" id="seo_title_notification_enabled" value="1">
                                                            </span>
                                                        </label>

                                                        <label class="seo-settings-option">
                                                            <span class="seo-settings-option-copy">
                                                                <strong>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</strong>
                                                                <small>[% text:a_as_shows %]</small>
                                                            </span>
                                                            <span class="form-check form-switch form-check-custom form-check-solid mb-0">
                                                                <input class="form-check-input" type="checkbox" name="favicon_badge_enabled" id="seo_favicon_badge_enabled" value="1">
                                                            </span>
                                                        </label>
                                                    </div>

                                                    <div class="seo-settings-details seo-animation-details" id="seo_marquee_details">
                                                        <div>
                                                            <label for="seo_title_marquee_speed" class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                                                            <div class="input-group">
                                                                <input type="number" min="200" max="3000" step="50" id="seo_title_marquee_speed" name="title_marquee_speed" class="form-control">
                                                                <span class="input-group-text">ms</span>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <label for="seo_title_marquee_separator" class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_title %]</label>
                                                            <input type="text" id="seo_title_marquee_separator" name="title_marquee_separator" class="form-control" placeholder=" • ">
                                                        </div>
                                                    </div>

                                                    <div class="seo-settings-details seo-animation-details" id="seo_notification_details">
                                                        <label class="seo-settings-option seo-settings-option-compact">
                                                            <span class="seo-settings-option-copy">
                                                                <strong>[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</strong>
                                                                <small>[% text:title_and_secondary %]</small>
                                                            </span>
                                                            <span class="form-check form-switch form-check-custom form-check-solid mb-0">
                                                                <input class="form-check-input" type="checkbox" name="favicon_badge_poll" id="seo_favicon_badge_poll" value="1">
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="seo-section seo-social-preview-bottom seo-discord-bottom" id="seo_social_preview_bottom" data-seo-main-only>
                                            <div class="seo-social-preview-head">
                                                <div class="seo-section-title">[% text:social_media_alternate %]</div>
                                                <select class="form-select form-select-sm seo-preview-platform-select" id="seo_preview_platform" aria-label="[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]">
                                                    <option value="discord" selected>[% _("Discord") %]</option>
                                                    <option value="twitter">[% _("X") %]</option>
                                                    <option value="facebook">[% _("Facebook") %]</option>
                                                    <option value="whatsapp">[% _("WhatsApp") %]</option>
                                                    <option value="linkedin">[% _("LinkedIn") %]</option>
                                                </select>
                                            </div>
                                            <div class="seo-social-preview-wrap">
                                                <div class="seo-social-panel is-active" data-social-preview="discord">
                                                    <div class="seo-discord-preview">
                                                        <div class="seo-discord-shell">
                                                            <div class="seo-discord-meta">
                                                                <div class="seo-discord-logo" id="seo_discord_logo"></div>
                                                                <span id="seo_discord_site"></span>
                                                            </div>
                                                            <div class="seo-discord-embed" id="seo_discord_embed">
                                                                <div>
                                                                    <div class="seo-discord-title" id="seo_discord_title"></div>
                                                                    <div class="seo-discord-desc" id="seo_discord_desc"></div>
                                                                    <div class="seo-discord-tags" id="seo_discord_tags"></div>
                                                                </div>
                                                                <div class="seo-discord-thumb" id="seo_discord_thumb"></div>
                                                                <div class="seo-discord-image" id="seo_discord_image"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="seo-social-panel" data-social-preview="twitter">
                                                    <div class="seo-social-feed seo-twitter-feed">
                                                        <article class="seo-social-post seo-x-post">
                                                            <div class="seo-social-post-avatar" id="seo_twitter_avatar"></div>
                                                            <div class="seo-social-post-main">
                                                                <div class="seo-social-post-head">
                                                                    <strong id="seo_twitter_author"></strong>
                                                                    <span>@<em id="seo_twitter_handle">[% _("website") %]</em> [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                                                </div>
                                                                <div class="seo-social-post-text">[% text:admin_main_themes_link %]</div>
                                                                <div class="seo-twitter-card seo-og-link-card">
                                                                    <div class="seo-social-image seo-twitter-image" id="seo_twitter_image"></div>
                                                                    <div class="seo-twitter-body">
                                                                        <div class="seo-twitter-site" id="seo_twitter_site"></div>
                                                                        <div class="seo-twitter-title" id="seo_twitter_title"></div>
                                                                        <div class="seo-twitter-desc" id="seo_twitter_desc"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                    </div>
                                                </div>

                                                <div class="seo-social-panel" data-social-preview="facebook">
                                                    <div class="seo-social-feed seo-facebook-feed">
                                                        <article class="seo-social-post seo-facebook-post">
                                                            <div class="seo-social-post-avatar" id="seo_facebook_avatar"></div>
                                                            <div class="seo-social-post-main">
                                                                <div class="seo-social-post-head">
                                                                    <strong id="seo_facebook_author"></strong>
                                                                    <span>[% text:a_link %] [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                                                </div>
                                                                <div class="seo-facebook-card seo-og-link-card">
                                                                    <div class="seo-social-image seo-facebook-image" id="seo_facebook_image"></div>
                                                                    <div class="seo-facebook-body">
                                                                        <div class="seo-facebook-site" id="seo_facebook_site"></div>
                                                                        <div class="seo-facebook-title" id="seo_facebook_title"></div>
                                                                        <div class="seo-facebook-desc" id="seo_facebook_desc"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                    </div>
                                                </div>

                                                <div class="seo-social-panel" data-social-preview="whatsapp">
                                                    <div class="seo-social-feed seo-whatsapp-feed">
                                                        <div class="seo-whatsapp-phonebar">
                                                            <div class="seo-social-post-avatar" id="seo_whatsapp_avatar"></div>
                                                            <div><strong id="seo_whatsapp_author"></strong><span>[% _("online") %]</span></div>
                                                        </div>
                                                        <div class="seo-whatsapp-card">
                                                            <div class="seo-whatsapp-bubble">
                                                                <div class="seo-social-image seo-whatsapp-image" id="seo_whatsapp_image"></div>
                                                                <div class="seo-whatsapp-body">
                                                                    <div class="seo-whatsapp-title" id="seo_whatsapp_title"></div>
                                                                    <div class="seo-whatsapp-desc" id="seo_whatsapp_desc"></div>
                                                                    <div class="seo-whatsapp-site" id="seo_whatsapp_site"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="seo-social-panel" data-social-preview="linkedin">
                                                    <div class="seo-social-feed seo-linkedin-feed">
                                                        <article class="seo-social-post seo-linkedin-post">
                                                            <div class="seo-social-post-avatar" id="seo_linkedin_avatar"></div>
                                                            <div class="seo-social-post-main">
                                                                <div class="seo-social-post-head">
                                                                    <strong id="seo_linkedin_author"></strong>
                                                                    <span>[% text:admin_main_themes_admin_main_themes_link %] [% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                                                                </div>
                                                                <div class="seo-linkedin-card seo-og-link-card">
                                                                    <div class="seo-social-image seo-linkedin-image" id="seo_linkedin_image"></div>
                                                                    <div class="seo-linkedin-body">
                                                                        <div class="seo-linkedin-site" id="seo_linkedin_site"></div>
                                                                        <div class="seo-linkedin-title" id="seo_linkedin_title"></div>
                                                                        <div class="seo-linkedin-desc" id="seo_linkedin_desc"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </article>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">[% text:close %]</button>
                                    </div>
                                </div>
                            </section>
                        </div>

                        [% script "Scripts/Pages/main.themes.php" bundle="search" %]

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade theme-logo-modal" id="themeLogoModal" data-page-builder-owned="1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="[% _("Close") %]"></button>
                </div>
                <div class="modal-body" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies=".modal-header" data-kt-scroll-offset="80px">

                    <div class="row g-4">
                        <div class="col-lg-12">
                            <div id="row-team-logo" class="mb-4">
                                <label class="form-label d-block">[% text:logo %] *</label>
                                <div class="zonely-wrap">
                                    <div class="image-input zonely-image image-input-outline" data-zonely-image-input="true" style="background-image: url([% settings_asset:logo %]);">
                                        <div class="image-input-wrapper w-125px h-125px" style="background-image: url([% settings_asset:logo %]);"></div>

                                        <div id="logoPreview" class="img-preview" style="background-image:url('[% settings_asset:logo %]');"></div>
                                        <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px shadow"
                                            data-zonely-image-input-action="change" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                            title="[% text:change %]">
                                            <i data-feather="edit"></i>
                                            <input id="fileInput" type="file" name="logo" accept="image/*" form="pageBuilderForm" data-zonely-image-managed="theme.logo" />
                                        </label>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px shadow"
                                            id="cancelChange" data-zonely-image-input-action="cancel" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                            title="[% text:cancel_secondary %]">
                                            <i data-feather="rotate-ccw"></i>
                                        </span>
                                        <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px shadow"
                                            id="removeLogo" data-zonely-image-input-action="remove" data-bs-toggle="tooltip" data-bs-dismiss="click"
                                            title="[% text:remove_title %]">
                                            <i data-feather="trash-2"></i>
                                        </span>
                                        <input type="hidden" name="avatar_remove" id="avatar_remove" value="0" form="pageBuilderForm" />
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-12 mt-5">
                        <div class="input-group">
                            <span class="input-group-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
                            <span class="input-group-text">
                                <label class="form-check form-switch form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" name="themeLogo" value="1" form="pageBuilderForm"
                                        [% server:extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_extended_additional_value_themes_array %]
                                        />
                                </label>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="menusForm" action="" method="post" enctype="multipart/form-data" data-savebar-ignore="true" data-page-builder-owned="1">
        <div id="drawer_menus_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_menus_add_button" data-zonely-drawer-close="#drawer_menus_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
            <div class="card rounded-0 w-100">
                <div class="card-header pe-5">
                    <div class="card-title">
                        <div class="d-flex justify-content-center flex-column me-3">
                            <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_add %]</a>
                        </div>
                    </div>
                    <div class="card-toolbar">
                        <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_menus_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                            <span class="svg-icon svg-icon-2">

                                [% icon "close" %]
                            </span>
                        </button>
                    </div>
                </div>
                <div class="card-body hover-scroll-overlay-y">
                    <div class="mb-3">
                        <label for="menu_title" class="form-label">[% text:title_variant %]</label>
                        <input type="text" name="title" id="menu_title" class="form-control" required>
                    </div>
                    <div class="mb-3" id="featherPickerWrap">
                        <label for="menu_icon" class="form-label">[% _("Icon") %] [% text:footer_menus_update_message %]</label>

                        <div class="input-group">
                            <input type="text" name="icon" id="menu_icon" class="form-control iconpicker-input"
                                placeholder="[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]" autocomplete="off">

                            <span class="input-group-text p-0">
                                <div class="dropdown">
                                    <button
                                        type="button"
                                        class="btn btn-secondary dropdown-toggle"
                                        id="iconpickerBtn"
                                        data-bs-toggle="dropdown"
                                        data-bs-auto-close="outside"
                                        data-json="/Files/Assets/js/icon_picker/icons.json"
                                        aria-expanded="false">
                                        <span id="iconpickerPreview"></span>
                                    </button>

                                    <div class="dropdown-menu dropdown-menu-end p-3 iconpicker-menu"
                                        style="width: 560px; max-height: 520px; overflow: auto;">
                                        <div class="d-flex gap-2 mb-3">
                                            <input type="text" class="form-control form-control-sm iconpicker-input-bg" id="iconSearch"
                                                placeholder="[% text:search_loading %]">
                                            <button type="button" class="btn btn-light btn-sm iconpicker-btn-bg" id="iconSearchClear">
                                                [% text:footer_menus_update_message_alternate %]
                                            </button>
                                        </div>

                                        <div id="iconGrid" class="icon-grid iconpicker-surface-bg rounded-3 p-1"></div>

                                        <div class="d-flex justify-content-between align-items-center mt-3 iconpicker-surface-bg py-2 px-2 rounded-3">
                                            <div class="btn-group" id="iconPager"></div>
                                            <div class="d-flex align-items-center gap-2">
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="firstIcons" title="[% text:page_alternate %]"></button>
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="prevIcons" title="[% text:previous %]"></button>
                                                <div class="small d-flex align-items-center gap-1">
                                                    <span id="pageNow">1</span>/<span id="pageTotal">1</span>
                                                </div>
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="nextIcons" title="[% text:next_alternate %]"></button>
                                                <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="lastIcons" title="[% text:latest_page %]"></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </span>
                        </div>
                    </div>

                    [% script "Scripts/Pages/main.themes.php" bundle="search_primary" %]

                    <div class="mb-3">
                        <label for="menu_type" class="form-label">[% text:footer_menus_update_message_secondary %]</label>
                        <select id="menu_type" name="menu_type" class="form-select">
                            <option value="link" selected>[% text:footer_menus_update_message_tertiary %]</option>
                            <option value="modal">[% _("Modal") %]</option>
                        </select>
                    </div>
                    <div class="mb-3" id="modalTypeContainer" style="display:none;">
                        <label for="modal_type" class="form-label">[% text:content_additional %]</label>
                        <select id="modal_type" name="modal_type" class="form-select">
                            <option value="\">[% text:select %]</option>
                            <option value="text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                            <option value="buttons">[% text:footer_menus_update_message_extended %]</option>
                        </select>
                    </div>
                    <div class="mb-3" id="modalTextContainer" style="display:none;">
                        <label for="modal_text" class="form-label">[% text:footer_menus_update_message_variant %]</label>
                        <textarea name="modal_text" id="modal_text" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="mb-3" id="buttonTableContainer" style="display:none;">
                        <label class="form-label">[% text:footer_menus_update_message_extended %]</label>
                        <table class="table align-middle" id="buttonsTable">
                            <thead>
                                <tr>
                                    <th>[% text:title_other %]</th>
                                    <th>[% text:url_alternate %]</th>
                                    <th>[% text:footer_menus_update_message_other %]</th>
                                    <th>[% text:delete %]</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-secondary" id="addButtonRow">[% text:footer_menus_update_message_fallback %] [% text:add %]</button>
                    </div>
                    <div class="mb-3" id="menuLinkWrapper">
                        <label for="menu_link" class="form-label">[% text:link_url %]</label>
                        <input type="text" name="link" id="menu_link" class="form-control">
                    </div>
                    <div class="mb-3" id="menuLinkWrapper2">
                        <label for="menu_target" class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                        <select name="target" id="menu_target" class="form-select">
                            <option value="_self">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                            <option value="_blank">[% text:open_in_new_tab %]</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="menu_description" class="form-label">[% text:sub_optional_linked %]</label>
                        <textarea name="description" id="menu_description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="parent_menu" class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                        <select name="parent_id" id="parent_menu" class="form-select">
                            <option value="">[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]</option>

                            [% server:prepare_menus %]
                            <option value="

                                [% server:run_admin_main_themes_primary %]
                                ">

                                [% server:run_admin_main_themes_secondary %]
                            </option>

                        [% server:end_loop_admin_main_themes_fallback %]
                    </select>
                </div>
                <div class="fv-row mt-6">
                    <div class="form-check form-check-custom form-check-solid d-flex align-items-center gap-3 user-select-none">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="rgb"
                            name="rgb"
                            value="0" />
                        <label
                            class="form-check-label mb-0"
                            for="rgb"
                            style="cursor:pointer;-webkit-user-select:none;-moz-user-select:none;user-select:none;">
                            [% text:menus_update_message %]
                        </label>
                    </div>
                </div>

            </div>
            <div class="card-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

                [% server:prepare_csrf_additional %]
                <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
            </div>
        </div>
    </div>
</form>
<form id="footerMenusForm" action="" method="post" enctype="multipart/form-data" data-savebar-ignore="true" data-page-builder-owned="1">
    <div id="drawer_footer_menus_add" class="bg-white drawer drawer-end" data-zonely-drawer="true" data-zonely-drawer-activate="true" data-zonely-drawer-toggle="#drawer_footer_menus_add_button" data-zonely-drawer-close="#drawer_footer_menus_add_close" data-zonely-drawer-overlay="true" data-zonely-drawer-width="{default:'350px', 'md': '800px'}">
        <div class="card rounded-0 w-100">
            <div class="card-header pe-5">
                <div class="card-title">
                    <div class="d-flex justify-content-center flex-column me-3">
                        <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:admin_main_themes_add %]</a>
                    </div>
                </div>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_footer_menus_add_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                        <span class="svg-icon svg-icon-2">

                            [% icon "close" %]
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body hover-scroll-overlay-y">
                <div class="mb-3">
                    <label for="menu_title_footer" class="form-label">[% text:title_variant %]</label>
                    <input type="text" name="title" id="menu_title_footer" class="form-control" required>
                </div>
                <div class="mb-3" id="featherPickerWrap_footer">
                    <label for="menu_icon_footer" class="form-label">[% _("Icon") %] [% text:footer_menus_update_message %]</label>

                    <div class="input-group">
                        <input type="text" name="icon" id="menu_icon_footer" class="form-control iconpicker-input"
                            placeholder="[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]" autocomplete="off">

                        <span class="input-group-text p-0">
                            <div class="dropdown">
                                <button
                                    type="button"
                                    class="btn btn-secondary dropdown-toggle"
                                    id="iconpickerBtn_footer"
                                    data-bs-toggle="dropdown"
                                    data-bs-auto-close="outside"
                                    data-json="/Files/Assets/js/icon_picker/icons.json"
                                    aria-expanded="false">
                                    <span id="iconpickerPreview_footer"></span>
                                </button>

                                <div class="dropdown-menu dropdown-menu-end p-3 iconpicker-menu"
                                    style="width: 560px; max-height: 520px; overflow: auto;">
                                    <div class="d-flex gap-2 mb-3">
                                        <input type="text" class="form-control form-control-sm iconpicker-input-bg" id="iconSearch_footer"
                                            placeholder="[% text:search_loading %]">
                                        <button type="button" class="btn btn-light btn-sm iconpicker-btn-bg" id="iconSearchClear_footer">
                                            [% text:footer_menus_update_message_alternate %]
                                        </button>
                                    </div>

                                    <div id="iconGrid_footer" class="icon-grid iconpicker-surface-bg rounded-3 p-1"></div>

                                    <div class="d-flex justify-content-between align-items-center mt-3 iconpicker-surface-bg py-2 px-2 rounded-3">
                                        <div class="btn-group" id="iconPager_footer"></div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="firstIcons_footer" title="[% text:page_alternate %]"></button>
                                            <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="prevIcons_footer" title="[% text:previous %]"></button>
                                            <div class="small d-flex align-items-center gap-1">
                                                <span id="pageNow_footer">1</span>/<span id="pageTotal_footer">1</span>
                                            </div>
                                            <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="nextIcons_footer" title="[% text:next_alternate %]"></button>
                                            <button class="btn btn-sm btn-light iconpicker-btn-bg" type="button" id="lastIcons_footer" title="[% text:latest_page %]"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </span>
                    </div>
                </div>

                [% script "Scripts/Pages/main.themes.php" bundle="search_secondary" %]

                <div class="mb-3">
                    <label for="menu_type_footer" class="form-label">[% text:footer_menus_update_message_secondary %]</label>
                    <select id="menu_type_footer" name="menu_type" class="form-select">
                        <option value="link" selected>[% text:footer_menus_update_message_tertiary %]</option>
                        <option value="modal">[% _("Modal") %]</option>
                    </select>
                </div>
                <div class="mb-3" id="modalTypeContainer_footer" style="display:none;">
                    <label for="modal_type_footer" class="form-label">[% text:content_additional %]</label>
                    <select id="modal_type_footer" name="modal_type" class="form-select">
                        <option value="\">[% text:select %]</option>
                        <option value="text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                        <option value="buttons">[% text:footer_menus_update_message_extended %]</option>
                    </select>
                </div>
                <div class="mb-3" id="modalTextContainer_footer" style="display:none;">
                    <label for="modal_text_footer" class="form-label">[% text:footer_menus_update_message_variant %]</label>
                    <textarea name="modal_text" id="modal_text_footer" class="form-control" rows="4"></textarea>
                </div>
                <div class="mb-3" id="buttonTableContainer_footer" style="display:none;">
                    <label class="form-label">[% text:footer_menus_update_message_extended %]</label>
                    <table class="table align-middle" id="buttonsTable_footer">
                        <thead>
                            <tr>
                                <th>[% text:title_other %]</th>
                                <th>[% text:url_alternate %]</th>
                                <th>[% text:footer_menus_update_message_other %]</th>
                                <th>[% text:delete %]</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-sm btn-secondary" id="addButtonRow_footer">[% text:footer_menus_update_message_fallback %] [% text:add %]</button>
                </div>
                <div class="mb-3" id="menuLinkWrapper_footer">
                    <label for="menu_link_footer" class="form-label">[% text:link_url %]</label>
                    <input type="text" name="link" id="menu_link_footer" class="form-control">
                </div>
                <div class="mb-3" id="menuLinkWrapper2_footer">
                    <label for="menu_target_footer" class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                    <select name="target" id="menu_target_footer" class="form-select">
                        <option value="_self">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</option>
                        <option value="_blank">[% text:open_in_new_tab %]</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="menu_description_footer" class="form-label">[% text:sub_optional_linked %]</label>
                    <textarea name="description" id="menu_description_footer" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label for="parent_menu_footer" class="form-label">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</label>
                    <select name="parent_id" id="parent_menu_footer" class="form-select">
                        <option value="">[% text:footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_footer_menus_update_message %]</option>

                        [% server:prepare_menus_primary %]
                        <option value="

                            [% server:run_admin_main_themes_alternate %]
                            ">

                            [% server:run_admin_main_themes_additional %]
                        </option>

                    [% server:end_loop_admin_main_themes_final %]
                </select>
            </div>

        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>

            [% server:prepare_csrf_extended %]
            <button type="submit" class="btn btn-light-primary">[% text:admin_main_appeals_message %]</button>
        </div>
    </div>
</div>
</form>
<div id="menu-container"></div>

[% script "Scripts/Pages/main.themes.php" bundle="search_alternate" %]

[% script "Scripts/Pages/main.themes.php" bundle="drawer_runtime_primary" %]

<div id="floatingSaveBar" class="floating-save-bar" data-page-builder-owned="1" style="opacity:0; visibility:hidden; transition:all .28s ease;">
    <div class="floating-bar-content">
        <span class="floating-bar-text">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</span>
        <button type="button" id="revertChangesBtn" class="btn btn-revert">[% text:undo %]</button>
        <button type="button" id="btnResetThemeForm" class="btn btn-revert">[% text:admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_admin_main_themes_message %]</button>
        <button type="button" id="saveChangesBtn" class="btn btn-save">[% text:save_other %]</button>
    </div>
</div>

[% script "Scripts/Pages/main.themes.php" bundle="form_submit_alternate" %]

[% script "Scripts/Pages/main.themes.php" bundle="runtime_extended" %]

[% script "Scripts/Pages/main.themes.php" bundle="initialize" %]

[% script "Scripts/Pages/main.themes.php" bundle="initialize_primary" %]

[% script "Scripts/Pages/main.themes.php" bundle="drawer_runtime_secondary" %]

[% script "Scripts/Pages/main.themes.php" bundle="drawer_runtime_alternate" %]

[% script "Scripts/Pages/main.themes.php" bundle="initialize_secondary" %]

