[% server:if_headers_sent_setcookie_zonely_ai_chats_v1_time_3600_get_merged_pe %]

[% style "Styles/Pages/main.enjector.php" %]

<div class="ai-layout">
    <button type="button" class="ai-history-toggle" id="aiHistoryToggle" aria-label="[% _("Sohbet geçmişini aç/kapat") %]" aria-expanded="true">
        <i data-feather="sidebar"></i>
    </button>
    <aside class="ai-history">
        <div class="ai-history-header">
            <div class="ai-history-title">[% _("Zonely AI") %]</div>
        </div>
        <button id="aiNewChat" class="btn btn-light-info text-start" type="button">[% _("Yeni Sohbet") %]</button>
        <div class="ai-history-list" id="aiChatList">
            <div class="ai-history-empty">[% text:yet_chat_none %]</div>
        </div>

    </aside>
    <div class="card shadow-sm ai-panel">
        <div class="card-body p-0">
            <div class="ai-shell2 ai-empty" id="aiShell">
                <div class="ai-hero" id="aiHero">
                    <div id="aiAvatarOrb" class="ai-hero-avatar" aria-hidden="true"></div>
                    <div class="ai-hero-text">[% text:admin_main_enjector_message_secondary %]</div>
                </div>
                <div class="ai-messages" id="aiMessages"></div>
                <div class="ai-input">
                    <div class="ai-input-inner">
                        <input type="hidden" id="aiModelSelect" value="veronica:1">
                        <textarea id="aiPrompt" class="form-control form-control-solid" placeholder="[% text:admin_main_enjector_enter %]" rows="1"></textarea>
                        <div class="ai-input-buttons">
                            <div>
                                <button class="ai-icon-btn" id="aiAttachBtn" title="[% _("Ekle") %]">
                                    <i data-feather="plus"></i>
                                </button>
                            </div>
                            <div class="ai-input-buttons-right">
                                <div class="ai-model-switch" id="aiModelSwitch" role="group" aria-label="[% text:ai_model %]">
                                    <button type="button" class="ai-model-btn is-active" data-model="veronica:1" aria-pressed="true">[% _("Veronica 1.5") %]</button>
                                    <button type="button" class="ai-model-btn" data-model="betty:1" aria-pressed="false">[% _("Betty 1.0") %]</button>
                                </div>
                                <button class="ai-icon-btn" id="aiVoiceBtn" title="[% text:admin_main_enjector_message %]">
                                    <i data-feather="mic"></i>
                                </button>
                                <button class="ai-icon-btn" id="aiSend" aria-label="[% text:send %]">
                                    <i data-feather="send"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ai-voice-modal" id="aiVoiceModal" aria-hidden="true">
    <div class="ai-voice-card">
        <div class="ai-voice-header">
            <strong>[% text:voice_message %]</strong>
            <button class="ai-icon-btn" id="aiVoiceClose" title="[% _("Kapat") %]">
                <i data-feather="x"></i>
            </button>
        </div>
        <div class="ai-voice-meter">
            <span></span>
        </div>
        <div class="ai-voice-text" id="aiVoiceText">[% text:record_for %]</div>
        <div class="ai-voice-actions">
            <button class="ai-icon-btn" id="aiVoiceToggle" title="[% text:admin_main_enjector_message_alternate %]">
                <i data-feather="play"></i>
            </button>
            <button class="ai-icon-btn" id="aiVoiceSend" title="[% text:send %]">
                <i data-feather="send"></i>
            </button>
        </div>
    </div>
</div>

[% script "Scripts/Pages/main.enjector.php" bundle="search" %]
