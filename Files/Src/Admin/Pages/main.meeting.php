[% server:prepare_csrf %]

[% style "Styles/Pages/main.meeting.php" %]

<div class="d-grid gap-4 ze-meeting-dashboard">
    <section class="card shadow-sm">
        <header class="d-flex align-items-center flex-wrap justify-content-between gap-3 p-4">
            <h2 class="card-title fs-4 fw-bold m-0">[% text:admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_admin_main_meeting_message %]</h2>
            <div class="d-flex align-items-center flex-wrap gap-2 ms-auto">
                <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#p2Connecttoplanti" aria-haspopup="dialog">LiveKit bağla</button>
                <button type="button" class="btn btn-sm btn-light-info" id="createMeetingBtn" disabled>[% text:create_tertiary %]</button>
            </div>
        </header>
        <div id="meetingListCard" class="border-top p-4">
            <div id="meetingServiceNotice" class="text-muted small mb-2 d-none" role="status"></div>
            <div id="meetingList" class="row gx-3 gy-0 m-0 gap-0"></div>
            <div id="meetingEmpty" class="text-center text-muted py-3 d-none">[% text:yet_a %]</div>
        </div>
    </section>
    <section class="card shadow-sm" id="recordingsCard">
        <header class="d-flex align-items-center flex-wrap gap-3 p-4">
            <h2 class="card-title fs-4 fw-bold m-0">[% text:records_additional %]</h2>
        </header>
        <div class="border-top p-4">
            <div id="recordingList" class="row gx-3 gy-0 m-0"></div>
            <div id="recordingEmpty" class="text-center text-muted py-3">[% text:registration_not_found %]</div>
        </div>
    </section>
</div>
<script src="/Files/Assets/vendor/livekit-2.16.1/livekit-client.umd.js"></script>

[% script "Scripts/Pages/main.meeting.php" bundle="drawer_runtime" %]

<div class="modal fade" id="p2Connecttoplanti" tabindex="-1" aria-labelledby="p2Titletoplanti" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h3 class="modal-title" id="p2Titletoplanti">LiveKit</h3>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button></div>
    <div class="modal-body" data-service-panel="toplanti">
      <div data-panel-body><div class="d-flex justify-content-center py-4" aria-hidden="true"><span class="spinner-border spinner-border-sm text-muted"></span></div></div>
      <div data-panel-status role="status" hidden></div>
    </div>
  </div></div>
</div>
