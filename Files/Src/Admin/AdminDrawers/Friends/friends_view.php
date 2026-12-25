[% server:run_friends_view %]

[% script "Scripts/Friends/friends_view.php" bundle="runtime" %]

<div id="drawer_friends_panel"
    class="bg-white drawer drawer-end"
    data-zonely-drawer="true"
    data-zonely-drawer-activate="true"
    data-zonely-drawer-overlay="true"
    data-zonely-drawer-width="{default:'360px','md':'1120px'}">

    <div class="card rounded-0 w-100 border-0">
        <div class="card-header pe-5">
            <div class="card-title d-flex flex-column">
                <a class="fs-4 fw-bolder text-gray-900 text-hover-primary me-1 lh-1">[% text:friends_panel %]</a>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" id="drawer_duets_edit_close" data-zonely-drawer-dismiss="true" aria-label="[% _("Kapat") %]">
                    <span class="svg-icon svg-icon-2">

                        [% icon "close_x" %]
                    </span>
                </button>
            </div>
        </div>

        <div class="card-body overflow-auto" style="max-height: calc(100vh - 150px);">
            <div>
                <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div class="nav nav-pills gap-2 me-auto" id="friendsTabs" role="tablist">
                        <button type="button" class="nav-link active d-flex align-items-center gap-2" data-friends-tab="friendsTabList">
                            <span>[% text:friends_list %]</span>
                            <span class="badge bg-white text-dark" id="friendsSummary">0</span>
                        </button>
                        <button type="button" class="nav-link d-flex align-items-center gap-2 bg-light text-dark" data-friends-tab="friendsTabRequests">
                            <span>[% text:incoming_requests %]</span>
                            <span class="badge bg-warning text-dark" id="friendsPendingCount">0</span>
                        </button>
                        <button type="button" class="nav-link d-flex align-items-center gap-2 bg-light text-dark" data-friends-tab="friendsTabOutgoing">
                            <span>[% text:outgoing_requests %]</span>
                            <span class="badge bg-info text-dark" id="friendsOutgoingCount">0</span>
                        </button>
                        <button type="button" class="nav-link d-flex align-items-center gap-2 bg-light text-dark" data-friends-tab="friendsTabChat">
                            <span>[% text:chat %]</span>
                            <span class="badge bg-secondary text-white" id="friendsChatCount">0</span>
                        </button>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary ms-auto" id="friendsOpenAddBtn">[% text:add_friend %]</button>
                </div>
                <div class="card-body">
                    <div id="friendsTabList">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="friendsTable">
                                <thead>
                                    <tr class="text-muted">
                                        <th>[% text:user %]</th>
                                        <th>[% text:status %]</th>
                                        <th>[% text:server %]</th>
                                        <th class="text-end">[% text:action %]</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="friendsTabRequests" class="d-none">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="friendsRequestsTable">
                                <thead>
                                    <tr class="text-muted">
                                        <th>[% text:user %]</th>
                                        <th class="text-end">[% text:action %]</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="friendsTabOutgoing" class="d-none">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" id="friendsOutgoingTable">
                                <thead>
                                    <tr class="text-muted">
                                        <th>[% text:user %]</th>
                                        <th>[% text:date %]</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <div id="friendsTabChat" class="d-none">
                        <div class="mb-3">
                            <div class="nav nav-pills gap-2" id="friendsChatSubTabs" role="tablist">
                                <button type="button" class="nav-link active" data-friends-chat-tab="friendsChatSubGlobal">[% text:general_chat %]</button>
                                <button type="button" class="nav-link bg-light text-dark" data-friends-chat-tab="friendsChatSubPrivate">[% text:chat_secondary %]</button>
                            </div>
                        </div>

                        <div id="friendsChatSubGlobal">
                            <div class="card border mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0">[% text:general_chat %]</h6>
                                </div>
                                <div class="card-body">
                                    <div id="friendsGlobalMessages" class="border rounded bg-white p-3 mb-3" style="height:220px; overflow:auto;"></div>
                                    <div class="d-flex gap-2">
                                        <textarea id="friendsGlobalInput" class="form-control" rows="2" maxlength="256" placeholder="[% text:general_chat_write %]"></textarea>
                                        <button type="button" class="btn btn-success" id="friendsGlobalSendBtn">[% text:send %]</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="friendsChatSubPrivate" class="d-none">
                            <div class="card border">
                                <div class="card-header py-3">
                                    <h6 class="m-0">[% text:chat_secondary %]</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row g-4">
                                        <div class="col-md-4">
                                            <div class="border rounded p-2 bg-light">
                                                <div class="fw-semibold px-2 py-1">[% text:friends %]</div>
                                                <div id="friendsChatUsers" class="list-group list-group-flush" style="max-height: 470px; overflow:auto;"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-8 d-flex flex-column">
                                            <div id="friendsChatHeader" class="border rounded p-3 bg-light mb-3 fw-semibold">
                                                [% text:chat_for_left_a_friend_select %]
                                            </div>
                                            <div id="friendsChatMessages" class="border rounded bg-white p-3 mb-3" style="height:360px; overflow:auto;"></div>
                                            <div class="d-flex gap-2">
                                                <textarea id="friendsChatInput" class="form-control" rows="2" maxlength="256" placeholder="[% text:write_message %]"></textarea>
                                                <button type="button" class="btn btn-primary" id="friendsChatSendBtn">[% text:send %]</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            [% script "Scripts/Friends/friends_view.php" bundle="data_table" %]

        </div>
        <div class="card-footer d-flex justify-content-between">
            <button type="button" class="btn btn-light-danger" data-zonely-drawer-dismiss="true">[% text:close %]</button>
        </div>
    </div>
</div>
