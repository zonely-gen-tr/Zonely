[% server:prepare_mvcfragmentvars %]
<title data-zonely-title-marquee="[% value marqueeEnabled %]" data-zonely-title-speed="[% value globalControlsRow.title_marquee_speed %]" data-zonely-title-separator="[% value globalControlsRow.title_marquee_separator %]">[% server:value_seotitle %]</title>
<meta name="description" content="[% server:value_sepayscription %]">
[% server:if_seoauthor_not_equal %]
    <meta name="author" content="[% server:value_seoauthor %]">
[% server:end_seoauthor_not_equal %]
[% server:if_keywords_not_equal %]
    <meta name="keywords" content="[% server:value_keywords %]">
[% server:end_keywords_not_equal %]
<meta name="robots" content="[% server:value_robots %]">
<meta name="theme-color" content="[% server:value_themecolor %]">
<link rel="canonical" href="[% server:value_canonicalabs_url %]">
[% server:if_rssenabled %]
    <link rel="alternate" type="application/rss+xml" title="[% server:value_sitetitle_title %] RSS" href="[% server:value_rssurl_url %]">
[% server:end_rssenabled %]
[% server:if_faviconabs_not_equal %]
    <link rel="icon" type="[% server:value_faviconmime %]" href="[% server:value_faviconabs_url %]">
    <link rel="shortcut icon" type="[% server:value_faviconmime_primary %]" href="[% server:value_faviconabs %]">
[% server:end_faviconabs_not_equal %]
<meta property="og:locale" content="[% server:value_seolocale %]">
<meta property="og:type" content="website">
<meta property="og:site_name" content="[% server:value_sitetitle_primary %]">
<meta property="og:url" content="[% server:value_canonicalabs %]">
<meta property="og:title" content="[% server:value_seotitle_primary %]">
<meta property="og:description" content="[% server:value_sepayscription_primary %]">
<meta property="og:image" content="[% server:value_seoimageabs %]">
<meta property="og:image:secure_url" content="[% server:value_seoimageabs_primary %]">
[% server:prepare_seoimagepath_seoimageext_seoimagemime %]
[% server:if_seoimagemime_not_equal %]
    <meta property="og:image:type" content="[% server:value_seoimagemime %]">
[% server:end_seoimagemime_not_equal %]
[% server:if_strpos_seoimagepath_files_assets_img_seo_og %]
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
[% server:end_strpos_seoimagepath_files_assets_img_seo_og %]
[% server:if_embedlogoabs_not_equal %]
    <meta property="og:logo" content="[% server:value_embedlogoabs %]">
[% server:end_embedlogoabs_not_equal %]
<meta name="twitter:card" content="[% server:value_seocardtype %]">
<meta name="twitter:title" content="[% server:value_seotitle_tertiary %]">
<meta name="twitter:description" content="[% server:value_sepayscription_tertiary %]">
<meta name="twitter:image" content="[% server:value_seoimageabs_tertiary %]">

    [% script "Scripts/Global/titles.php" bundle="notifications" config="navigations_titles_notifications"  %]
