<script>
                                                                                                           
(function(d,w){
    var header=d.getElementById('zonely_header2');
    var layout=d.currentScript&&d.currentScript.parentNode;
    if(!header||!layout||!layout.classList.contains('sq-layout-container'))return;
    if(!header.__sqHomeAnchor){
        header.__sqHomeAnchor=d.createComment('sq-header-home');
        header.parentNode.insertBefore(header.__sqHomeAnchor,header);
    }
    var mode=d.documentElement.getAttribute('data-sq-nav-layout')||'rail';
    if(w.innerWidth<992||mode==='top'){
        layout.insertBefore(header,layout.firstChild);
    }else{
        var observer=new MutationObserver(function(){
            var aside=layout.querySelector('#zonely_aside');
            var main=layout.querySelector('.sq-main-container');
            if(mode==='rail'&&main){
                main.insertBefore(header,main.firstChild);
                observer.disconnect();
            }else if(mode==='rail-compact'&&aside&&aside.nextElementSibling){
                layout.insertBefore(header,aside.nextSibling);
                observer.disconnect();
            }
        });
        observer.observe(layout,{childList:true});
    }
    if(w.feather&&typeof w.feather.replace==='function'){
        try{w.feather.replace({element:header,'stroke-width':1.8});}catch(e){}
    }
})(document,window);
</script>
<ul id="zonely_aside" role="tablist" aria-label="[% text:admin_sidebar_message %]" style="list-style: none;padding-left: 0; margin-bottom: 0;" class="aside sq-admin-aside" data-zonely-drawer="true" data-zonely-drawer-activate="{default: true, lg: false}" data-zonely-drawer-name="aside" data-zonely-drawer-overlay="true" data-zonely-drawer-direction="start" data-zonely-drawer-toggle="#zonely_aside_toggler, #zonely_mobile_aside_toggler">
    <div class="aside-primary d-flex flex-column align-items-center flex-row-auto">
        <div class="aside-primary d-flex flex-column align-items-center flex-row-auto">
            <script>(function(d,w){
                if(w.innerWidth<992||d.documentElement.getAttribute('data-sq-nav-layout')!=='rail-compact')return;
                var header=d.getElementById('zonely_header2'),aside=d.getElementById('zonely_aside');
                var actions=header&&header.querySelector('.sq-header-actions'),dock=aside&&aside.querySelector(':scope > .aside-primary');
                if(!actions||!dock)return;
                if(!actions.__sqCompactDockAnchor){
                    var anchor=d.createComment('sq-header-actions-home');
                    actions.parentNode.insertBefore(anchor,actions);
                    actions.__sqCompactDockAnchor=anchor;
                }
                dock.appendChild(actions);
                actions.classList.add('sq-compact-dock-actions');
            })(document,window);</script>
            <div class="aside-logo d-flex flex-column align-items-center flex-column-auto py-4 pt-lg-10 pb-lg-7" id="zonely_aside_logo">
                <a href="/">
                    <img alt="[% _("Logo") %]" data-zonely-nav-src="favicon" src="[% settings_asset:favicon %]" class="mh-50px">
                </a>
            </div>
            <div class="aside-nav d-flex flex-column align-items-center flex-column-fluid pt-0 pb-5" id="zonely_aside_nav">
                <button type="button" class="sq-aside-scroll-btn sq-aside-scroll-prev is-hidden" aria-label="[% text:admin_sidebar_message_alternate %]">
                    <i data-feather="chevron-left"></i>
                </button>
                <div id="sortable" data-zonely-scroll="true" data-zonely-scroll-height="auto" data-zonely-scroll-dependencies="#zonely_aside_logo, #zonely_aside_footer" data-zonely-scroll-wrappers="#zonely_aside_nav" data-zonely-scroll-offset="10px" style="height: 526px;">
                    <li class="nav-item mb-1" draggable="true" data-id="8" aria-label="[% text:settings_alternate %]">
                        <a href="/admin/settings/view" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_6" data-spa="1" onclick="loadPage('/admin/settings/view');" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="settings"></i>
                            <span class="sq-nav-label">[% text:settings_alternate %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="1" aria-label="[% text:cost %]">
                        <a id="link-graphics" onclick="loadPage('/admin/graphics');" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white active" data-sq-nav-icon>
                            <i data-feather="bar-chart-2"></i>
                            <span class="sq-nav-label">[% text:cost %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="9" aria-label="[% text:user_variant %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_0" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="users"></i>
                            <span class="sq-nav-label">[% text:user_variant %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="2" aria-label="[% text:store_tertiary %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_1" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="shopping-cart"></i>
                            <span class="sq-nav-label">[% text:store_tertiary %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="3" aria-label="[% text:support_additional %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_2" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="life-buoy"></i>
                            <span class="sq-nav-label">[% text:support_additional %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="28" aria-label="[% text:ai %]">
                        <a href="/admin/zonely-ai" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_623" onclick="loadPage('/admin/zonely-ai');" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="cpu"></i>
                            <span class="sq-nav-label">[% text:ai %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="4" aria-label="[% text:content_variant %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_3" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="edit-3"></i>
                            <span class="sq-nav-label">[% text:content_variant %]</span>
                        </a>
                    </li>

                    [% server:if_in_array_email_json_decode_get_merged_permissions_get_admin_id %]
                        <li class="nav-item mb-1" draggable="true" data-id="29" aria-label="[% text:email_tertiary %]">
                            <a id="noneaside"
                                href="/admin/mail"
                                data-spa="1"
                                onclick="loadPage('/admin/mail');"
                                class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white"
                                data-sq-nav-icon>
                                <i data-feather="mail"></i>
                                <span class="sq-nav-label">[% text:email_tertiary %]</span>
                            </a>
                        </li>

                    [% server:end_if_admin_sidebar_primary %]
                    <li class="nav-item mb-1" draggable="true" data-id="5" aria-label="[% text:admin_sidebar_message_secondary %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_4" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="file-text"></i>
                            <span class="sq-nav-label">[% text:admin_sidebar_message_secondary %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="6" aria-label="[% text:view_alternate %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_8" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="layout"></i>
                            <span class="sq-nav-label">[% text:view_alternate %]</span>
                        </a>
                    </li>
                    <li class="nav-item mb-1" draggable="true" data-id="7" aria-label="[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]">
                        <a href="#" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_7" role="tab" aria-selected="true" data-sq-nav-icon>
                            <i data-feather="grid"></i>
                            <span class="sq-nav-label">[% text:admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_admin_rightbar_message %]</span>
                        </a>
                    </li>
                </div>
                <button type="button" class="sq-aside-scroll-btn sq-aside-scroll-next is-hidden" aria-label="[% text:admin_sidebar_message_tertiary %]">
                    <i data-feather="chevron-right"></i>
                </button>
            </div>
        </div>
        <div class="aside-footer d-flex flex-column align-items-center flex-column-auto" id="zonely_aside_footer">
            <button class="btn btn-sm btn-icon btn-light position-absolute translate-middle start-100 end-0 bottom-0 shadow-sm d-none d-lg-flex" id="zonely_aside_toggle" data-zonely-toggle="true" data-zonely-toggle-state="active" data-zonely-toggle-target="body" data-zonely-toggle-name="aside-minimize">
                <i data-feather="chevron-left" class="rotate-180" aria-hidden="true"></i>
            </button>
            <div class="nav-item mb-7" aria-label="[% text:settings_alternate %]">
                <a href="/admin/settings/view" class="nav-link h-40px w-40px h-lg-50px w-lg-50px btn btn-custom btn-icon btn-color-white" data-bs-toggle="tab" data-bs-target="#zonely_aside_tab_6" data-spa="1" onclick="loadPage('/admin/settings/view');" role="tab" aria-selected="true" data-sq-nav-icon>
                    <i data-feather="settings"></i>
                </a>
            </div>

            [% server:prepare_sidebar_account_name %]
            <div class="sq-account-menu-wrap" data-sq-account-menu>
                <button type="button" id="zonely_header_user_menu_toggle" class="sq-account-trigger" data-sq-account-toggle data-sq-account-static="true" aria-label="[% _("Account menu") %]" aria-haspopup="true" aria-expanded="false" aria-controls="sq_sidebar_account_dropdown">
                    <span class="sq-account-avatar" data-zonely-nav-html="avatarOnlineHtml">
                        [% server:value_get_account %]
                    </span>
                    <span class="sq-account-copy">
                        <span class="sq-account-kicker">[% text:account %]</span>
                        <span class="sq-account-name" data-zonely-nav-text="accountName">
                            [% server:value_sidebar_account_name %]
                        </span>
                    </span>
                    <i class="sq-account-chevron" data-feather="chevron-down"></i>
                </button>
                <div id="sq_sidebar_account_dropdown" class="sq-account-dropdown" data-sq-account-dropdown aria-hidden="true" hidden>
                    <div class="menu-content fw-bold d-flex align-items-center bgi-no-repeat bgi-position-y-top rounded-top" style="background:var(--bs-light-info)">
                        <div class="symbol symbol-45px mx-5 py-5">

                            [% server:prepare_uid %]
                            <div class="symbol symbol-50px shadow avatar-stack" style="width:50px;height:50px;">
                                <img alt="[% _("Logo") %]" data-zonely-nav-src="avatarDisplay" data-src="
                                    [% server:value_avatar_display %]
                                    " class="avatar-img lozad">

                                [% server:if_empty_avatar_frame_url %]
                                    <img data-zonely-nav-src="avatarFrameUrl" data-zonely-nav-hide-empty="1" data-src="
                                        [% server:value_avatar_frame_url %]
                                        " class="avatar-frame-overlay lozad" alt="">

                                [% server:end_if_admin_sidebar_secondary %]
                            </div>
                        </div>

                        <div class="">
                            <span class="text-white fw-bolder fs-4">[% text:admin_sidebar_message_additional %],
                                <span data-zonely-nav-text="accountName">[% server:value_sidebar_account_name_primary %]</span>
                            </span>
                        </div>
                    </div>
                    <div class="row row-cols-2 g-0">
                        <button type="button" id="sq_profile_drawer_button" data-sq-profile-drawer class="border-bottom border-end text-center py-10 btn btn-active-color-primary rounded-0">
                            <span class="svg-icon svg-icon-3x me-n1 mb-6">
                                <i class="fa fas-solid fa-id-card" style="font-size:35px;"></i>
                            </span>
                            <span class="fw-bolder fs-6 d-block pt-6">[% text:profile %]</span>
                        </button>
                        <button type="button" id="logoutButton" data-sq-logout class="col text-center py-10 btn btn-active-color-primary rounded-0">
                            <span class="svg-icon svg-icon-3x me-n1 mb-6">
                                <i class="fa fas-solid fa-sign-out" style="font-size:35px;"></i>
                            </span>
                            <span class="fw-bolder fs-6 d-block pt-6">[% text:logout_do %]</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    [% admin_include "Navigations/rightbar.php" %]
    <script>
        (function(d,w){
            var aside=d.getElementById('zonely_aside');
            if(!aside)return;
            var path=String(w.location.pathname||'/').replace(/\/+$/,'')||'/';
            if(path==='/admin'||path==='/admin/graphics'||/^\/admin\/(?:zonely-ai|mail)(?:\/|$)/.test(path))return;

            var links=Array.from(aside.querySelectorAll('.aside-secondary a.menu-link[href]'));
            var active=links.find(function(link){return link.classList.contains('active');})||links.find(function(link){
                try{
                    var url=new URL(link.getAttribute('href')||'',w.location.origin);
                    var linkPath=String(url.pathname||'/').replace(/\/+$/,'')||'/';
                    return path===linkPath||path.indexOf(linkPath+'/')===0;
                }catch(e){return false;}
            });
            var pane=active&&active.closest('.tab-pane');
            if(!pane)return;

            aside.querySelectorAll('.tab-pane.active').forEach(function(item){item.classList.remove('active');});
            aside.querySelectorAll('.nav-link.active').forEach(function(item){item.classList.remove('active');});
            pane.classList.add('active','show');
            var target='#'+pane.id;
            var nav=aside.querySelector('.nav-link[data-bs-target="'+target+'"]');
            if(nav){
                nav.classList.add('active');
                nav.setAttribute('aria-selected','true');
            }
        })(document,window);
    </script>
</ul>

<script>
                                                                     
(function(d,w){
    if(w.feather&&typeof w.feather.replace==='function'){
        try{w.feather.replace({element:d.getElementById('zonely_aside'),'stroke-width':1.8});}catch(e){}
    }
})(document,window);
</script>

[% style "Styles/Navigations/sidebar.php" %]

[% script "Scripts/Navigations/sidebar.php" bundle="runtime" %]
