    [% script "Scripts/Global/head.php" bundle="page-runtime"  %]

    [% server:if_not_has_adminstatus_addons_visitorsupport_equal %]


    [% server:end_not_has_adminstatus_addons_visitorsupport_equal %]

    [% script "Scripts/Global/head.php" bundle="hero"  %]

    <div class="layout">

        [% server:prepare_mvcfragmentvars %]

        [% server:if_showsourcetracker %]
            <script src="[% endpoint:source_tracker_modal %]"></script>

            [% script "Scripts/Global/head.php" bundle="source-tracker"  %]

        [% server:end_showsourcetracker %]

        [% server:if_showhunt %]
            <script src="[% endpoint:hunt_view %]"></script>

        [% server:end_showhunt %]

        [% server:prepare_mvcfragmentvars_primary %]

        [% server:if_showcursor %]
            <script src="[% endpoint:cursor %]"></script>

        [% server:end_showcursor %]

        [% script "Scripts/Global/head.php" bundle="page-progress"  %]
