/*@@ZONELY_ASSET:Styles/Global/developer.php@@*/
/* THEME TOKENS AND COMPONENTS
   The panel supplies the accent through --bs-primary. Derive interactive states
   from that value. Keep page, panel, raised, and border colors in THEME PALETTE.
   Use component variables for buttons, inputs, tables, editors, and drawers.
   Search for SLIDER to find the home carousel. Keep data-zonely-carousel and
   Bootstrap targets in the template when changing its appearance. */

/*!
 * Bootstrap  v5.3.3 (https://getbootstrap.com/)
 * Copyright 2011-2024 The Bootstrap Authors
 * Licensed under MIT (https://github.com/twbs/bootstrap/blob/main/LICENSE)
 */:root,[data-bs-theme=light]{--bs-blue:#0d6efd;--bs-indigo:#6610f2;--bs-purple:#6f42c1;--bs-pink:#d63384;--bs-red:#dc3545;--bs-orange:#fd7e14;--bs-yellow:#ffc107;--bs-green:#198754;--bs-teal:#20c997;--bs-cyan:#0dcaf0;--bs-black:#000;--bs-white:#fff;--bs-gray:#6c757d;--bs-gray-dark:#343a40;--bs-gray-100:#f8f9fa;--bs-gray-200:#e9ecef;--bs-gray-300:#dee2e6;--bs-gray-400:#ced4da;--bs-gray-500:#adb5bd;--bs-gray-600:#6c757d;--bs-gray-700:#495057;--bs-gray-800:#343a40;--bs-gray-900:#212529;--bs-primary:#0d6efd;--bs-secondary:#6c757d;--bs-success:#198754;--bs-info:#0dcaf0;--bs-warning:#ffc107;--bs-danger:#dc3545;--bs-light:#f8f9fa;--bs-dark:#212529;--bs-primary-rgb:13,110,253;--bs-secondary-rgb:108,117,125;--bs-success-rgb:25,135,84;--bs-info-rgb:13,202,240;--bs-warning-rgb:255,193,7;--bs-danger-rgb:220,53,69;--bs-light-rgb:248,249,250;--bs-dark-rgb:33,37,41;--bs-primary-text-emphasis:#052c65;--bs-secondary-text-emphasis:#2b2f32;--bs-success-text-emphasis:#0a3622;--bs-info-text-emphasis:#055160;--bs-warning-text-emphasis:#664d03;--bs-danger-text-emphasis:#58151c;--bs-light-text-emphasis:#495057;--bs-dark-text-emphasis:#495057;--bs-primary-bg-subtle:#cfe2ff;--bs-secondary-bg-subtle:#e2e3e5;--bs-success-bg-subtle:#d1e7dd;--bs-info-bg-subtle:#cff4fc;--bs-warning-bg-subtle:#fff3cd;--bs-danger-bg-subtle:#f8d7da;--bs-light-bg-subtle:#fcfcfd;--bs-dark-bg-subtle:#ced4da;--bs-primary-border-subtle:#9ec5fe;--bs-secondary-border-subtle:#c4c8cb;--bs-success-border-subtle:#a3cfbb;--bs-info-border-subtle:#9eeaf9;--bs-warning-border-subtle:#ffe69c;--bs-danger-border-subtle:#f1aeb5;--bs-light-border-subtle:#e9ecef;--bs-dark-border-subtle:#adb5bd;--bs-white-rgb:255,255,255;--bs-black-rgb:0,0,0;--bs-font-sans-serif:system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue","Noto Sans","Liberation Sans",Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";--bs-font-monospace:SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;--bs-gradient:linear-gradient(180deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0));--bs-body-font-family:var(--bs-font-sans-serif);--bs-body-font-size:1rem;--bs-body-font-weight:400;--bs-body-line-height:1.5;--bs-body-color:#212529;--bs-body-color-rgb:33,37,41;--bs-body-bg:#fff;--bs-body-bg-rgb:255,255,255;--bs-emphasis-color:#000;--bs-emphasis-color-rgb:0,0,0;--bs-secondary-color:rgba(33, 37, 41, 0.75);--bs-secondary-color-rgb:33,37,41;--bs-secondary-bg:#e9ecef;--bs-secondary-bg-rgb:233,236,239;--bs-tertiary-color:rgba(33, 37, 41, 0.5);--bs-tertiary-color-rgb:33,37,41;--bs-tertiary-bg:#f8f9fa;--bs-tertiary-bg-rgb:248,249,250;--bs-heading-color:inherit;--bs-link-color:#0d6efd;--bs-link-color-rgb:13,110,253;--bs-link-decoration:underline;--bs-link-hover-color:#0a58ca;--bs-link-hover-color-rgb:10,88,202;--bs-code-color:#d63384;--bs-highlight-color:#212529;--bs-highlight-bg:#fff3cd;--bs-border-width:1px;--bs-border-style:solid;--bs-border-color:#dee2e6;--bs-border-color-translucent:rgba(0, 0, 0, 0.175);--bs-border-radius:0.375rem;--bs-border-radius-sm:0.25rem;--bs-border-radius-lg:0.5rem;--bs-border-radius-xl:1rem;--bs-border-radius-xxl:2rem;--bs-border-radius-2xl:var(--bs-border-radius-xxl);--bs-border-radius-pill:50rem;--bs-box-shadow:0 0.5rem 1rem rgba(0, 0, 0, 0.15);--bs-box-shadow-sm:0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);--bs-box-shadow-lg:0 1rem 3rem rgba(0, 0, 0, 0.175);--bs-box-shadow-inset:inset 0 1px 2px rgba(0, 0, 0, 0.075);--bs-focus-ring-width:0.25rem;--bs-focus-ring-opacity:0.25;--bs-focus-ring-color:rgba(13, 110, 253, 0.25);--bs-form-valid-color:#198754;--bs-form-valid-border-color:#198754;--bs-form-invalid-color:#dc3545;--bs-form-invalid-border-color:#dc3545}[data-bs-theme=dark]{color-scheme:dark;--bs-body-color:#dee2e6;--bs-body-color-rgb:222,226,230;--bs-body-bg:#212529;--bs-body-bg-rgb:33,37,41;--bs-emphasis-color:#fff;--bs-emphasis-color-rgb:255,255,255;--bs-secondary-color:rgba(222, 226, 230, 0.75);--bs-secondary-color-rgb:222,226,230;--bs-secondary-bg:#343a40;--bs-secondary-bg-rgb:52,58,64;--bs-tertiary-color:rgba(222, 226, 230, 0.5);--bs-tertiary-color-rgb:222,226,230;--bs-tertiary-bg:#2b3035;--bs-tertiary-bg-rgb:43,48,53;--bs-primary-text-emphasis:#6ea8fe;--bs-secondary-text-emphasis:#a7acb1;--bs-success-text-emphasis:#75b798;--bs-info-text-emphasis:#6edff6;--bs-warning-text-emphasis:#ffda6a;--bs-danger-text-emphasis:#ea868f;--bs-light-text-emphasis:#f8f9fa;--bs-dark-text-emphasis:#dee2e6;--bs-primary-bg-subtle:#031633;--bs-secondary-bg-subtle:#161719;--bs-success-bg-subtle:#051b11;--bs-info-bg-subtle:#032830;--bs-warning-bg-subtle:#332701;--bs-danger-bg-subtle:#2c0b0e;--bs-light-bg-subtle:#343a40;--bs-dark-bg-subtle:#1a1d20;--bs-primary-border-subtle:#084298;--bs-secondary-border-subtle:#41464b;--bs-success-border-subtle:#0f5132;--bs-info-border-subtle:#087990;--bs-warning-border-subtle:#997404;--bs-danger-border-subtle:#842029;--bs-light-border-subtle:#495057;--bs-dark-border-subtle:#343a40;--bs-heading-color:inherit;--bs-link-color:#6ea8fe;--bs-link-hover-color:#8bb9fe;--bs-link-color-rgb:110,168,254;--bs-link-hover-color-rgb:139,185,254;--bs-code-color:#e685b5;--bs-highlight-color:#dee2e6;--bs-highlight-bg:#664d03;--bs-border-color:#495057;--bs-border-color-translucent:rgba(255, 255, 255, 0.15);--bs-form-valid-color:#75b798;--bs-form-valid-border-color:#75b798;--bs-form-invalid-color:#ea868f;--bs-form-invalid-border-color:#ea868f}*,::after,::before{box-sizing:border-box}@media (prefers-reduced-motion:no-preference){:root{scroll-behavior:smooth}}body{margin:0;font-family:var(--bs-body-font-family);font-size:var(--bs-body-font-size);font-weight:var(--bs-body-font-weight);line-height:var(--bs-body-line-height);color:var(--bs-body-color);text-align:var(--bs-body-text-align);background-color:var(--bs-body-bg);-webkit-text-size-adjust:100%;-webkit-tap-highlight-color:transparent}hr{margin:1rem 0;color:inherit;border:0;border-top:var(--bs-border-width) solid;opacity:.25}.h1,.h2,.h3,.h4,.h5,.h6,h1,h2,h3,h4,h5,h6{margin-top:0;margin-bottom:.5rem;font-weight:500;line-height:1.2;color:var(--bs-heading-color)}.h1,h1{font-size:calc(1.375rem + 1.5vw)}@media (min-width:1200px){.h1,h1{font-size:2.5rem}}.h2,h2{font-size:calc(1.325rem + .9vw)}@media (min-width:1200px){.h2,h2{font-size:2rem}}.h3,h3{font-size:calc(1.3rem + .6vw)}@media (min-width:1200px){.h3,h3{font-size:1.75rem}}.h4,h4{font-size:calc(1.275rem + .3vw)}@media (min-width:1200px){.h4,h4{font-size:1.5rem}}.h5,h5{font-size:1.25rem}.h6,h6{font-size:1rem}p{margin-top:0;margin-bottom:1rem}abbr[title]{-webkit-text-decoration:underline dotted;text-decoration:underline dotted;cursor:help;-webkit-text-decoration-skip-ink:none;text-decoration-skip-ink:none}address{margin-bottom:1rem;font-style:normal;line-height:inherit}ol,ul{padding-left:2rem}dl,ol,ul{margin-top:0;margin-bottom:1rem}ol ol,ol ul,ul ol,ul ul{margin-bottom:0}dt{font-weight:700}dd{margin-bottom:.5rem;margin-left:0}blockquote{margin:0 0 1rem}b,strong{font-weight:bolder}.small,small{font-size:.875em}.mark,mark{padding:.1875em;color:var(--bs-highlight-color);background-color:var(--bs-highlight-bg)}sub,sup{position:relative;font-size:.75em;line-height:0;vertical-align:baseline}sub{bottom:-.25em}sup{top:-.5em}a{color:rgba(var(--bs-link-color-rgb),var(--bs-link-opacity,1));text-decoration:underline}a:hover{--bs-link-color-rgb:var(--bs-link-hover-color-rgb)}a:not([href]):not([class]),a:not([href]):not([class]):hover{color:inherit;text-decoration:none}code,kbd,pre,samp{font-family:var(--bs-font-monospace);font-size:1em}pre{display:block;margin-top:0;margin-bottom:1rem;overflow:auto;font-size:.875em}pre code{font-size:inherit;color:inherit;word-break:normal}code{font-size:.875em;color:var(--bs-code-color);word-wrap:break-word}a>code{color:inherit}kbd{padding:.1875rem .375rem;font-size:.875em;color:var(--bs-body-bg);background-color:var(--bs-body-color);border-radius:.25rem}kbd kbd{padding:0;font-size:1em}figure{margin:0 0 1rem}img,svg{vertical-align:middle}table{caption-side:bottom;border-collapse:collapse}caption{padding-top:.5rem;padding-bottom:.5rem;color:var(--bs-secondary-color);text-align:left}th{text-align:inherit;text-align:-webkit-match-parent}tbody,td,tfoot,th,thead,tr{border-color:inherit;border-style:solid;border-width:0}label{display:inline-block}button{border-radius:0}button:focus:not(:focus-visible){outline:0}button,input,optgroup,select,textarea{margin:0;font-family:inherit;font-size:inherit;line-height:inherit}button,select{text-transform:none}[role=button]{cursor:pointer}select{word-wrap:normal}select:disabled{opacity:1}[list]:not([type=date]):not([type=datetime-local]):not([type=month]):not([type=week]):not([type=time])::-webkit-calendar-picker-indicator{display:none!important}[type=button],[type=reset],[type=submit],button{-webkit-appearance:button}[type=button]:not(:disabled),[type=reset]:not(:disabled),[type=submit]:not(:disabled),button:not(:disabled){cursor:pointer}::-moz-focus-inner{padding:0;border-style:none}textarea{resize:vertical}fieldset{min-width:0;padding:0;margin:0;border:0}legend{float:left;width:100%;padding:0;margin-bottom:.5rem;font-size:calc(1.275rem + .3vw);line-height:inherit}@media (min-width:1200px){legend{font-size:1.5rem}}legend+*{clear:left}::-webkit-datetime-edit-day-field,::-webkit-datetime-edit-fields-wrapper,::-webkit-datetime-edit-hour-field,::-webkit-datetime-edit-minute,::-webkit-datetime-edit-month-field,::-webkit-datetime-edit-text,::-webkit-datetime-edit-year-field{padding:0}::-webkit-inner-spin-button{height:auto}[type=search]{-webkit-appearance:textfield;outline-offset:-2px}::-webkit-search-decoration{-webkit-appearance:none}::-webkit-color-swatch-wrapper{padding:0}::-webkit-file-upload-button{font:inherit;-webkit-appearance:button}::file-selector-button{font:inherit;-webkit-appearance:button}output{display:inline-block}iframe{border:0}summary{display:list-item;cursor:pointer}progress{vertical-align:baseline}[hidden]{display:none!important}.lead{font-size:1.25rem;font-weight:300}.display-1{font-size:calc(1.625rem + 4.5vw);font-weight:300;line-height:1.2}@media (min-width:1200px){.display-1{font-size:5rem}}.display-2{font-size:calc(1.575rem + 3.9vw);font-weight:300;line-height:1.2}@media (min-width:1200px){.display-2{font-size:4.5rem}}.display-3{font-size:calc(1.525rem + 3.3vw);font-weight:300;line-height:1.2}@media (min-width:1200px){.display-3{font-size:4rem}}.display-4{font-size:calc(1.475rem + 2.7vw);font-weight:300;line-height:1.2}@media (min-width:1200px){.display-4{font-size:3.5rem}}.display-5{font-size:calc(1.425rem + 2.1vw);font-weight:300;line-height:1.2}@media (min-width:1200px){.display-5{font-size:3rem}}.display-6{font-size:calc(1.375rem + 1.5vw);font-weight:300;line-height:1.2}@media (min-width:1200px){.display-6{font-size:2.5rem}}.list-unstyled{padding-left:0;list-style:none}.list-inline{padding-left:0;list-style:none}.list-inline-item{display:inline-block}.list-inline-item:not(:last-child){margin-right:.5rem}.initialism{font-size:.875em;text-transform:uppercase}.blockquote{margin-bottom:1rem;font-size:1.25rem}.blockquote>:last-child{margin-bottom:0}.blockquote-footer{margin-top:-1rem;margin-bottom:1rem;font-size:.875em;color:#6c757d}.blockquote-footer::before{content:"— "}.img-fluid{max-width:100%;height:auto}.img-thumbnail{padding:.25rem;background-color:var(--bs-body-bg);border:var(--bs-border-width) solid var(--bs-border-color);border-radius:var(--bs-border-radius);max-width:100%;height:auto}.figure{display:inline-block}.figure-img{margin-bottom:.5rem;line-height:1}.figure-caption{font-size:.875em;color:var(--bs-secondary-color)}.container,.container-fluid,.container-lg,.container-md,.container-sm,.container-xl,.container-xxl{--bs-gutter-x:1.5rem;--bs-gutter-y:0;width:100%;padding-right:calc(var(--bs-gutter-x) * .5);padding-left:calc(var(--bs-gutter-x) * .5);margin-right:auto;margin-left:auto}@media (min-width:576px){.container,.container-sm{max-width:540px}}@media (min-width:768px){.container,.container-md,.container-sm{max-width:720px}}@media (min-width:992px){.container,.container-lg,.container-md,.container-sm{max-width:960px}}@media (min-width:1200px){.container,.container-lg,.container-md,.container-sm,.container-xl{max-width:1140px}}@media (min-width:1400px){.container,.container-lg,.container-md,.container-sm,.container-xl,.container-xxl{max-width:1320px}}:root{--bs-breakpoint-xs:0;--bs-breakpoint-sm:576px;--bs-breakpoint-md:768px;--bs-breakpoint-lg:992px;--bs-breakpoint-xl:1200px;--bs-breakpoint-xxl:1400px}.row{--bs-gutter-x:1.5rem;--bs-gutter-y:0;display:flex;flex-wrap:wrap;margin-top:calc(-1 * var(--bs-gutter-y));margin-right:calc(-.5 * var(--bs-gutter-x));margin-left:calc(-.5 * var(--bs-gutter-x))}.row>*{flex-shrink:0;width:100%;max-width:100%;padding-right:calc(var(--bs-gutter-x) * .5);padding-left:calc(var(--bs-gutter-x) * .5);margin-top:var(--bs-gutter-y)}.col{flex:1 0 0%}.row-cols-auto>*{flex:0 0 auto;width:auto}.row-cols-1>*{flex:0 0 auto;width:100%}.row-cols-2>*{flex:0 0 auto;width:50%}.row-cols-3>*{flex:0 0 auto;width:33.33333333%}.row-cols-4>*{flex:0 0 auto;width:25%}.row-cols-5>*{flex:0 0 auto;width:20%}.row-cols-6>*{flex:0 0 auto;width:16.66666667%}.col-auto{flex:0 0 auto;width:auto}.col-1{flex:0 0 auto;width:8.33333333%}.col-2{flex:0 0 auto;width:16.66666667%}.col-3{flex:0 0 auto;width:25%}.col-4{flex:0 0 auto;width:33.33333333%}.col-5{flex:0 0 auto;width:41.66666667%}.col-6{flex:0 0 auto;width:50%}.col-7{flex:0 0 auto;width:58.33333333%}.col-8{flex:0 0 auto;width:66.66666667%}.col-9{flex:0 0 auto;width:75%}.col-10{flex:0 0 auto;width:83.33333333%}.col-11{flex:0 0 auto;width:91.66666667%}.col-12{flex:0 0 auto;width:100%}.offset-1{margin-left:8.33333333%}.offset-2{margin-left:16.66666667%}.offset-3{margin-left:25%}.offset-4{margin-left:33.33333333%}.offset-5{margin-left:41.66666667%}.offset-6{margin-left:50%}.offset-7{margin-left:58.33333333%}.offset-8{margin-left:66.66666667%}.offset-9{margin-left:75%}.offset-10{margin-left:83.33333333%}.offset-11{margin-left:91.66666667%}.g-0,.gx-0{--bs-gutter-x:0}.g-0,.gy-0{--bs-gutter-y:0}.g-1,.gx-1{--bs-gutter-x:0.25rem}.g-1,.gy-1{--bs-gutter-y:0.25rem}.g-2,.gx-2{--bs-gutter-x:0.5rem}.g-2,.gy-2{--bs-gutter-y:0.5rem}.g-3,.gx-3{--bs-gutter-x:1rem}.g-3,.gy-3{--bs-gutter-y:1rem}.g-4,.gx-4{--bs-gutter-x:1.5rem}.g-4,.gy-4{--bs-gutter-y:1.5rem}.g-5,.gx-5{--bs-gutter-x:3rem}.g-5,.gy-5{--bs-gutter-y:3rem}@media (min-width:576px){.col-sm{flex:1 0 0%}.row-cols-sm-auto>*{flex:0 0 auto;width:auto}.row-cols-sm-1>*{flex:0 0 auto;width:100%}.row-cols-sm-2>*{flex:0 0 auto;width:50%}.row-cols-sm-3>*{flex:0 0 auto;width:33.33333333%}.row-cols-sm-4>*{flex:0 0 auto;width:25%}.row-cols-sm-5>*{flex:0 0 auto;width:20%}.row-cols-sm-6>*{flex:0 0 auto;width:16.66666667%}.col-sm-auto{flex:0 0 auto;width:auto}.col-sm-1{flex:0 0 auto;width:8.33333333%}.col-sm-2{flex:0 0 auto;width:16.66666667%}.col-sm-3{flex:0 0 auto;width:25%}.col-sm-4{flex:0 0 auto;width:33.33333333%}.col-sm-5{flex:0 0 auto;width:41.66666667%}.col-sm-6{flex:0 0 auto;width:50%}.col-sm-7{flex:0 0 auto;width:58.33333333%}.col-sm-8{flex:0 0 auto;width:66.66666667%}.col-sm-9{flex:0 0 auto;width:75%}.col-sm-10{flex:0 0 auto;width:83.33333333%}.col-sm-11{flex:0 0 auto;width:91.66666667%}.col-sm-12{flex:0 0 auto;width:100%}.offset-sm-0{margin-left:0}.offset-sm-1{margin-left:8.33333333%}.offset-sm-2{margin-left:16.66666667%}.offset-sm-3{margin-left:25%}.offset-sm-4{margin-left:33.33333333%}.offset-sm-5{margin-left:41.66666667%}.offset-sm-6{margin-left:50%}.offset-sm-7{margin-left:58.33333333%}.offset-sm-8{margin-left:66.66666667%}.offset-sm-9{margin-left:75%}.offset-sm-10{margin-left:83.33333333%}.offset-sm-11{margin-left:91.66666667%}.g-sm-0,.gx-sm-0{--bs-gutter-x:0}.g-sm-0,.gy-sm-0{--bs-gutter-y:0}.g-sm-1,.gx-sm-1{--bs-gutter-x:0.25rem}.g-sm-1,.gy-sm-1{--bs-gutter-y:0.25rem}.g-sm-2,.gx-sm-2{--bs-gutter-x:0.5rem}.g-sm-2,.gy-sm-2{--bs-gutter-y:0.5rem}.g-sm-3,.gx-sm-3{--bs-gutter-x:1rem}.g-sm-3,.gy-sm-3{--bs-gutter-y:1rem}.g-sm-4,.gx-sm-4{--bs-gutter-x:1.5rem}.g-sm-4,.gy-sm-4{--bs-gutter-y:1.5rem}.g-sm-5,.gx-sm-5{--bs-gutter-x:3rem}.g-sm-5,.gy-sm-5{--bs-gutter-y:3rem}}@media (min-width:768px){.col-md{flex:1 0 0%}.row-cols-md-auto>*{flex:0 0 auto;width:auto}.row-cols-md-1>*{flex:0 0 auto;width:100%}.row-cols-md-2>*{flex:0 0 auto;width:50%}.row-cols-md-3>*{flex:0 0 auto;width:33.33333333%}.row-cols-md-4>*{flex:0 0 auto;width:25%}.row-cols-md-5>*{flex:0 0 auto;width:20%}.row-cols-md-6>*{flex:0 0 auto;width:16.66666667%}.col-md-auto{flex:0 0 auto;width:auto}.col-md-1{flex:0 0 auto;width:8.33333333%}.col-md-2{flex:0 0 auto;width:16.66666667%}.col-md-3{flex:0 0 auto;width:25%}.col-md-4{flex:0 0 auto;width:33.33333333%}.col-md-5{flex:0 0 auto;width:41.66666667%}.col-md-6{flex:0 0 auto;width:50%}.col-md-7{flex:0 0 auto;width:58.33333333%}.col-md-8{flex:0 0 auto;width:66.66666667%}.col-md-9{flex:0 0 auto;width:75%}.col-md-10{flex:0 0 auto;width:83.33333333%}.col-md-11{flex:0 0 auto;width:91.66666667%}.col-md-12{flex:0 0 auto;width:100%}.offset-md-0{margin-left:0}.offset-md-1{margin-left:8.33333333%}.offset-md-2{margin-left:16.66666667%}.offset-md-3{margin-left:25%}.offset-md-4{margin-left:33.33333333%}.offset-md-5{margin-left:41.66666667%}.offset-md-6{margin-left:50%}.offset-md-7{margin-left:58.33333333%}.offset-md-8{margin-left:66.66666667%}.offset-md-9{margin-left:75%}.offset-md-10{margin-left:83.33333333%}.offset-md-11{margin-left:91.66666667%}.g-md-0,.gx-md-0{--bs-gutter-x:0}.g-md-0,.gy-md-0{--bs-gutter-y:0}.g-md-1,.gx-md-1{--bs-gutter-x:0.25rem}.g-md-1,.gy-md-1{--bs-gutter-y:0.25rem}.g-md-2,.gx-md-2{--bs-gutter-x:0.5rem}.g-md-2,.gy-md-2{--bs-gutter-y:0.5rem}.g-md-3,.gx-md-3{--bs-gutter-x:1rem}.g-md-3,.gy-md-3{--bs-gutter-y:1rem}.g-md-4,.gx-md-4{--bs-gutter-x:1.5rem}.g-md-4,.gy-md-4{--bs-gutter-y:1.5rem}.g-md-5,.gx-md-5{--bs-gutter-x:3rem}.g-md-5,.gy-md-5{--bs-gutter-y:3rem}}@media (min-width:992px){.col-lg{flex:1 0 0%}.row-cols-lg-auto>*{flex:0 0 auto;width:auto}.row-cols-lg-1>*{flex:0 0 auto;width:100%}.row-cols-lg-2>*{flex:0 0 auto;width:50%}.row-cols-lg-3>*{flex:0 0 auto;width:33.33333333%}.row-cols-lg-4>*{flex:0 0 auto;width:25%}.row-cols-lg-5>*{flex:0 0 auto;width:20%}.row-cols-lg-6>*{flex:0 0 auto;width:16.66666667%}.col-lg-auto{flex:0 0 auto;width:auto}.col-lg-1{flex:0 0 auto;width:8.33333333%}.col-lg-2{flex:0 0 auto;width:16.66666667%}.col-lg-3{flex:0 0 auto;width:25%}.col-lg-4{flex:0 0 auto;width:33.33333333%}.col-lg-5{flex:0 0 auto;width:41.66666667%}.col-lg-6{flex:0 0 auto;width:50%}.col-lg-7{flex:0 0 auto;width:58.33333333%}.col-lg-8{flex:0 0 auto;width:66.66666667%}.col-lg-9{flex:0 0 auto;width:75%}.col-lg-10{flex:0 0 auto;width:83.33333333%}.col-lg-11{flex:0 0 auto;width:91.66666667%}.col-lg-12{flex:0 0 auto;width:100%}.offset-lg-0{margin-left:0}.offset-lg-1{margin-left:8.33333333%}.offset-lg-2{margin-left:16.66666667%}.offset-lg-3{margin-left:25%}.offset-lg-4{margin-left:33.33333333%}.offset-lg-5{margin-left:41.66666667%}.offset-lg-6{margin-left:50%}.offset-lg-7{margin-left:58.33333333%}.offset-lg-8{margin-left:66.66666667%}.offset-lg-9{margin-left:75%}.offset-lg-10{margin-left:83.33333333%}.offset-lg-11{margin-left:91.66666667%}.g-lg-0,.gx-lg-0{--bs-gutter-x:0}.g-lg-0,.gy-lg-0{--bs-gutter-y:0}.g-lg-1,.gx-lg-1{--bs-gutter-x:0.25rem}.g-lg-1,.gy-lg-1{--bs-gutter-y:0.25rem}.g-lg-2,.gx-lg-2{--bs-gutter-x:0.5rem}.g-lg-2,.gy-lg-2{--bs-gutter-y:0.5rem}.g-lg-3,.gx-lg-3{--bs-gutter-x:1rem}.g-lg-3,.gy-lg-3{--bs-gutter-y:1rem}.g-lg-4,.gx-lg-4{--bs-gutter-x:1.5rem}.g-lg-4,.gy-lg-4{--bs-gutter-y:1.5rem}.g-lg-5,.gx-lg-5{--bs-gutter-x:3rem}.g-lg-5,.gy-lg-5{--bs-gutter-y:3rem}}@media (min-width:1200px){.col-xl{flex:1 0 0%}.row-cols-xl-auto>*{flex:0 0 auto;width:auto}.row-cols-xl-1>*{flex:0 0 auto;width:100%}.row-cols-xl-2>*{flex:0 0 auto;width:50%}.row-cols-xl-3>*{flex:0 0 auto;width:33.33333333%}.row-cols-xl-4>*{flex:0 0 auto;width:25%}.row-cols-xl-5>*{flex:0 0 auto;width:20%}.row-cols-xl-6>*{flex:0 0 auto;width:16.66666667%}.col-xl-auto{flex:0 0 auto;width:auto}.col-xl-1{flex:0 0 auto;width:8.33333333%}.col-xl-2{flex:0 0 auto;width:16.66666667%}.col-xl-3{flex:0 0 auto;width:25%}.col-xl-4{flex:0 0 auto;width:33.33333333%}.col-xl-5{flex:0 0 auto;width:41.66666667%}.col-xl-6{flex:0 0 auto;width:50%}.col-xl-7{flex:0 0 auto;width:58.33333333%}.col-xl-8{flex:0 0 auto;width:66.66666667%}.col-xl-9{flex:0 0 auto;width:75%}.col-xl-10{flex:0 0 auto;width:83.33333333%}.col-xl-11{flex:0 0 auto;width:91.66666667%}.col-xl-12{flex:0 0 auto;width:100%}.offset-xl-0{margin-left:0}.offset-xl-1{margin-left:8.33333333%}.offset-xl-2{margin-left:16.66666667%}.offset-xl-3{margin-left:25%}.offset-xl-4{margin-left:33.33333333%}.offset-xl-5{margin-left:41.66666667%}.offset-xl-6{margin-left:50%}.offset-xl-7{margin-left:58.33333333%}.offset-xl-8{margin-left:66.66666667%}.offset-xl-9{margin-left:75%}.offset-xl-10{margin-left:83.33333333%}.offset-xl-11{margin-left:91.66666667%}.g-xl-0,.gx-xl-0{--bs-gutter-x:0}.g-xl-0,.gy-xl-0{--bs-gutter-y:0}.g-xl-1,.gx-xl-1{--bs-gutter-x:0.25rem}.g-xl-1,.gy-xl-1{--bs-gutter-y:0.25rem}.g-xl-2,.gx-xl-2{--bs-gutter-x:0.5rem}.g-xl-2,.gy-xl-2{--bs-gutter-y:0.5rem}.g-xl-3,.gx-xl-3{--bs-gutter-x:1rem}.g-xl-3,.gy-xl-3{--bs-gutter-y:1rem}.g-xl-4,.gx-xl-4{--bs-gutter-x:1.5rem}.g-xl-4,.gy-xl-4{--bs-gutter-y:1.5rem}.g-xl-5,.gx-xl-5{--bs-gutter-x:3rem}.g-xl-5,.gy-xl-5{--bs-gutter-y:3rem}}@media (min-width:1400px){.col-xxl{flex:1 0 0%}.row-cols-xxl-auto>*{flex:0 0 auto;width:auto}.row-cols-xxl-1>*{flex:0 0 auto;width:100%}.row-cols-xxl-2>*{flex:0 0 auto;width:50%}.row-cols-xxl-3>*{flex:0 0 auto;width:33.33333333%}.row-cols-xxl-4>*{flex:0 0 auto;width:25%}.row-cols-xxl-5>*{flex:0 0 auto;width:20%}.row-cols-xxl-6>*{flex:0 0 auto;width:16.66666667%}.col-xxl-auto{flex:0 0 auto;width:auto}.col-xxl-1{flex:0 0 auto;width:8.33333333%}.col-xxl-2{flex:0 0 auto;width:16.66666667%}.col-xxl-3{flex:0 0 auto;width:25%}.col-xxl-4{flex:0 0 auto;width:33.33333333%}.col-xxl-5{flex:0 0 auto;width:41.66666667%}.col-xxl-6{flex:0 0 auto;width:50%}.col-xxl-7{flex:0 0 auto;width:58.33333333%}.col-xxl-8{flex:0 0 auto;width:66.66666667%}.col-xxl-9{flex:0 0 auto;width:75%}.col-xxl-10{flex:0 0 auto;width:83.33333333%}.col-xxl-11{flex:0 0 auto;width:91.66666667%}.col-xxl-12{flex:0 0 auto;width:100%}.offset-xxl-0{margin-left:0}.offset-xxl-1{margin-left:8.33333333%}.offset-xxl-2{margin-left:16.66666667%}.offset-xxl-3{margin-left:25%}.offset-xxl-4{margin-left:33.33333333%}.offset-xxl-5{margin-left:41.66666667%}.offset-xxl-6{margin-left:50%}.offset-xxl-7{margin-left:58.33333333%}.offset-xxl-8{margin-left:66.66666667%}.offset-xxl-9{margin-left:75%}.offset-xxl-10{margin-left:83.33333333%}.offset-xxl-11{margin-left:91.66666667%}.g-xxl-0,.gx-xxl-0{--bs-gutter-x:0}.g-xxl-0,.gy-xxl-0{--bs-gutter-y:0}.g-xxl-1,.gx-xxl-1{--bs-gutter-x:0.25rem}.g-xxl-1,.gy-xxl-1{--bs-gutter-y:0.25rem}.g-xxl-2,.gx-xxl-2{--bs-gutter-x:0.5rem}.g-xxl-2,.gy-xxl-2{--bs-gutter-y:0.5rem}.g-xxl-3,.gx-xxl-3{--bs-gutter-x:1rem}.g-xxl-3,.gy-xxl-3{--bs-gutter-y:1rem}.g-xxl-4,.gx-xxl-4{--bs-gutter-x:1.5rem}.g-xxl-4,.gy-xxl-4{--bs-gutter-y:1.5rem}.g-xxl-5,.gx-xxl-5{--bs-gutter-x:3rem}.g-xxl-5,.gy-xxl-5{--bs-gutter-y:3rem}}.table{--bs-table-color-type:initial;--bs-table-bg-type:initial;--bs-table-color-state:initial;--bs-table-bg-state:initial;--bs-table-color:var(--bs-emphasis-color);--bs-table-bg:var(--bs-body-bg);--bs-table-border-color:var(--bs-border-color);--bs-table-accent-bg:transparent;--bs-table-striped-color:var(--bs-emphasis-color);--bs-table-striped-bg:rgba(var(--bs-emphasis-color-rgb), 0.05);--bs-table-active-color:var(--bs-emphasis-color);--bs-table-active-bg:rgba(var(--bs-emphasis-color-rgb), 0.1);--bs-table-hover-color:var(--bs-emphasis-color);--bs-table-hover-bg:rgba(var(--bs-emphasis-color-rgb), 0.075);width:100%;margin-bottom:1rem;vertical-align:top;border-color:var(--bs-table-border-color)}.table>:not(caption)>*>*{padding:.5rem .5rem;color:var(--bs-table-color-state,var(--bs-table-color-type,var(--bs-table-color)));background-color:var(--bs-table-bg);border-bottom-width:var(--bs-border-width);box-shadow:inset 0 0 0 9999px var(--bs-table-bg-state,var(--bs-table-bg-type,var(--bs-table-accent-bg)))}.table>tbody{vertical-align:inherit}.table>thead{vertical-align:bottom}.table-group-divider{border-top:calc(var(--bs-border-width) * 2) solid currentcolor}.caption-top{caption-side:top}.table-sm>:not(caption)>*>*{padding:.25rem .25rem}.table-bordered>:not(caption)>*{border-width:var(--bs-border-width) 0}.table-bordered>:not(caption)>*>*{border-width:0 var(--bs-border-width)}.table-borderless>:not(caption)>*>*{border-bottom-width:0}.table-borderless>:not(:first-child){border-top-width:0}.table-striped>tbody>tr:nth-of-type(odd)>*{--bs-table-color-type:var(--bs-table-striped-color);--bs-table-bg-type:var(--bs-table-striped-bg)}.table-striped-columns>:not(caption)>tr>:nth-child(2n){--bs-table-color-type:var(--bs-table-striped-color);--bs-table-bg-type:var(--bs-table-striped-bg)}.table-active{--bs-table-color-state:var(--bs-table-active-color);--bs-table-bg-state:var(--bs-table-active-bg)}.table-hover>tbody>tr:hover>*{--bs-table-color-state:var(--bs-table-hover-color);--bs-table-bg-state:var(--bs-table-hover-bg)}.table-primary{--bs-table-color:#000;--bs-table-bg:#cfe2ff;--bs-table-border-color:#a6b5cc;--bs-table-striped-bg:#c5d7f2;--bs-table-striped-color:#000;--bs-table-active-bg:#bacbe6;--bs-table-active-color:#000;--bs-table-hover-bg:#bfd1ec;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-secondary{--bs-table-color:#000;--bs-table-bg:#e2e3e5;--bs-table-border-color:#b5b6b7;--bs-table-striped-bg:#d7d8da;--bs-table-striped-color:#000;--bs-table-active-bg:#cbccce;--bs-table-active-color:#000;--bs-table-hover-bg:#d1d2d4;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-success{--bs-table-color:#000;--bs-table-bg:#d1e7dd;--bs-table-border-color:#a7b9b1;--bs-table-striped-bg:#c7dbd2;--bs-table-striped-color:#000;--bs-table-active-bg:#bcd0c7;--bs-table-active-color:#000;--bs-table-hover-bg:#c1d6cc;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-info{--bs-table-color:#000;--bs-table-bg:#cff4fc;--bs-table-border-color:#a6c3ca;--bs-table-striped-bg:#c5e8ef;--bs-table-striped-color:#000;--bs-table-active-bg:#badce3;--bs-table-active-color:#000;--bs-table-hover-bg:#bfe2e9;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-warning{--bs-table-color:#000;--bs-table-bg:#fff3cd;--bs-table-border-color:#ccc2a4;--bs-table-striped-bg:#f2e7c3;--bs-table-striped-color:#000;--bs-table-active-bg:#e6dbb9;--bs-table-active-color:#000;--bs-table-hover-bg:#ece1be;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-danger{--bs-table-color:#000;--bs-table-bg:#f8d7da;--bs-table-border-color:#c6acae;--bs-table-striped-bg:#eccccf;--bs-table-striped-color:#000;--bs-table-active-bg:#dfc2c4;--bs-table-active-color:#000;--bs-table-hover-bg:#e5c7ca;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-light{--bs-table-color:#000;--bs-table-bg:#f8f9fa;--bs-table-border-color:#c6c7c8;--bs-table-striped-bg:#ecedee;--bs-table-striped-color:#000;--bs-table-active-bg:#dfe0e1;--bs-table-active-color:#000;--bs-table-hover-bg:#e5e6e7;--bs-table-hover-color:#000;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-dark{--bs-table-color:#fff;--bs-table-bg:#212529;--bs-table-border-color:#4d5154;--bs-table-striped-bg:#2c3034;--bs-table-striped-color:#fff;--bs-table-active-bg:#373b3e;--bs-table-active-color:#fff;--bs-table-hover-bg:#323539;--bs-table-hover-color:#fff;color:var(--bs-table-color);border-color:var(--bs-table-border-color)}.table-responsive{overflow-x:auto;-webkit-overflow-scrolling:touch}@media (max-width:575.98px){.table-responsive-sm{overflow-x:auto;-webkit-overflow-scrolling:touch}}@media (max-width:767.98px){.table-responsive-md{overflow-x:auto;-webkit-overflow-scrolling:touch}}@media (max-width:991.98px){.table-responsive-lg{overflow-x:auto;-webkit-overflow-scrolling:touch}}@media (max-width:1199.98px){.table-responsive-xl{overflow-x:auto;-webkit-overflow-scrolling:touch}}@media (max-width:1399.98px){.table-responsive-xxl{overflow-x:auto;-webkit-overflow-scrolling:touch}}.form-label{margin-bottom:.5rem}.col-form-label{padding-top:calc(.375rem + var(--bs-border-width));padding-bottom:calc(.375rem + var(--bs-border-width));margin-bottom:0;font-size:inherit;line-height:1.5}.col-form-label-lg{padding-top:calc(.5rem + var(--bs-border-width));padding-bottom:calc(.5rem + var(--bs-border-width));font-size:1.25rem}.col-form-label-sm{padding-top:calc(.25rem + var(--bs-border-width));padding-bottom:calc(.25rem + var(--bs-border-width));font-size:.875rem}.form-text{margin-top:.25rem;font-size:.875em;color:var(--bs-secondary-color)}.form-control{display:block;width:100%;padding:.375rem .75rem;font-size:1rem;font-weight:400;line-height:1.5;color:var(--bs-body-color);-webkit-appearance:none;-moz-appearance:none;appearance:none;background-color:var(--bs-body-bg);background-clip:padding-box;border:var(--bs-border-width) solid var(--bs-border-color);border-radius:var(--bs-border-radius);transition:border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.form-control{transition:none}}.form-control[type=file]{overflow:hidden}.form-control[type=file]:not(:disabled):not([readonly]){cursor:pointer}.form-control:focus{color:var(--bs-body-color);background-color:var(--bs-body-bg);border-color:#86b7fe;outline:0;box-shadow:0 0 0 .25rem rgba(13,110,253,.25)}.form-control::-webkit-date-and-time-value{min-width:85px;height:1.5em;margin:0}.form-control::-webkit-datetime-edit{display:block;padding:0}.form-control::-moz-placeholder{color:var(--bs-secondary-color);opacity:1}.form-control::placeholder{color:var(--bs-secondary-color);opacity:1}.form-control:disabled{background-color:var(--bs-secondary-bg);opacity:1}.form-control::-webkit-file-upload-button{padding:.375rem .75rem;margin:-.375rem -.75rem;-webkit-margin-end:.75rem;margin-inline-end:.75rem;color:var(--bs-body-color);background-color:var(--bs-tertiary-bg);pointer-events:none;border-color:inherit;border-style:solid;border-width:0;border-inline-end-width:var(--bs-border-width);border-radius:0;-webkit-transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}.form-control::file-selector-button{padding:.375rem .75rem;margin:-.375rem -.75rem;-webkit-margin-end:.75rem;margin-inline-end:.75rem;color:var(--bs-body-color);background-color:var(--bs-tertiary-bg);pointer-events:none;border-color:inherit;border-style:solid;border-width:0;border-inline-end-width:var(--bs-border-width);border-radius:0;transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.form-control::-webkit-file-upload-button{-webkit-transition:none;transition:none}.form-control::file-selector-button{transition:none}}.form-control:hover:not(:disabled):not([readonly])::-webkit-file-upload-button{background-color:var(--bs-secondary-bg)}.form-control:hover:not(:disabled):not([readonly])::file-selector-button{background-color:var(--bs-secondary-bg)}.form-control-plaintext{display:block;width:100%;padding:.375rem 0;margin-bottom:0;line-height:1.5;color:var(--bs-body-color);background-color:transparent;border:solid transparent;border-width:var(--bs-border-width) 0}.form-control-plaintext:focus{outline:0}.form-control-plaintext.form-control-lg,.form-control-plaintext.form-control-sm{padding-right:0;padding-left:0}.form-control-sm{min-height:calc(1.5em + .5rem + calc(var(--bs-border-width) * 2));padding:.25rem .5rem;font-size:.875rem;border-radius:var(--bs-border-radius-sm)}.form-control-sm::-webkit-file-upload-button{padding:.25rem .5rem;margin:-.25rem -.5rem;-webkit-margin-end:.5rem;margin-inline-end:.5rem}.form-control-sm::file-selector-button{padding:.25rem .5rem;margin:-.25rem -.5rem;-webkit-margin-end:.5rem;margin-inline-end:.5rem}.form-control-lg{min-height:calc(1.5em + 1rem + calc(var(--bs-border-width) * 2));padding:.5rem 1rem;font-size:1.25rem;border-radius:var(--bs-border-radius-lg)}.form-control-lg::-webkit-file-upload-button{padding:.5rem 1rem;margin:-.5rem -1rem;-webkit-margin-end:1rem;margin-inline-end:1rem}.form-control-lg::file-selector-button{padding:.5rem 1rem;margin:-.5rem -1rem;-webkit-margin-end:1rem;margin-inline-end:1rem}textarea.form-control{min-height:calc(1.5em + .75rem + calc(var(--bs-border-width) * 2))}textarea.form-control-sm{min-height:calc(1.5em + .5rem + calc(var(--bs-border-width) * 2))}textarea.form-control-lg{min-height:calc(1.5em + 1rem + calc(var(--bs-border-width) * 2))}.form-control-color{width:3rem;height:calc(1.5em + .75rem + calc(var(--bs-border-width) * 2));padding:.375rem}.form-control-color:not(:disabled):not([readonly]){cursor:pointer}.form-control-color::-moz-color-swatch{border:0!important;border-radius:var(--bs-border-radius)}.form-control-color::-webkit-color-swatch{border:0!important;border-radius:var(--bs-border-radius)}.form-control-color.form-control-sm{height:calc(1.5em + .5rem + calc(var(--bs-border-width) * 2))}.form-control-color.form-control-lg{height:calc(1.5em + 1rem + calc(var(--bs-border-width) * 2))}.form-select{--bs-form-select-bg-img:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");display:block;width:100%;padding:.375rem 2.25rem .375rem .75rem;font-size:1rem;font-weight:400;line-height:1.5;color:var(--bs-body-color);-webkit-appearance:none;-moz-appearance:none;appearance:none;background-color:var(--bs-body-bg);background-image:var(--bs-form-select-bg-img),var(--bs-form-select-bg-icon,none);background-repeat:no-repeat;background-position:right .75rem center;background-size:16px 12px;border:var(--bs-border-width) solid var(--bs-border-color);border-radius:var(--bs-border-radius);transition:border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.form-select{transition:none}}.form-select:focus{border-color:#86b7fe;outline:0;box-shadow:0 0 0 .25rem rgba(13,110,253,.25)}.form-select[multiple],.form-select[size]:not([size="1"]){padding-right:.75rem;background-image:none}.form-select:disabled{background-color:var(--bs-secondary-bg)}.form-select:-moz-focusring{color:transparent;text-shadow:0 0 0 var(--bs-body-color)}.form-select-sm{padding-top:.25rem;padding-bottom:.25rem;padding-left:.5rem;font-size:.875rem;border-radius:var(--bs-border-radius-sm)}.form-select-lg{padding-top:.5rem;padding-bottom:.5rem;padding-left:1rem;font-size:1.25rem;border-radius:var(--bs-border-radius-lg)}[data-bs-theme=dark] .form-select{--bs-form-select-bg-img:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23dee2e6' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e")}.form-check{display:block;min-height:1.5rem;padding-left:1.5em;margin-bottom:.125rem}.form-check .form-check-input{float:left;margin-left:-1.5em}.form-check-reverse{padding-right:1.5em;padding-left:0;text-align:right}.form-check-reverse .form-check-input{float:right;margin-right:-1.5em;margin-left:0}.form-check-input{--bs-form-check-bg:var(--bs-body-bg);flex-shrink:0;width:1em;height:1em;margin-top:.25em;vertical-align:top;-webkit-appearance:none;-moz-appearance:none;appearance:none;background-color:var(--bs-form-check-bg);background-image:var(--bs-form-check-bg-image);background-repeat:no-repeat;background-position:center;background-size:contain;border:var(--bs-border-width) solid var(--bs-border-color);-webkit-print-color-adjust:exact;color-adjust:exact;print-color-adjust:exact}.form-check-input[type=checkbox]{border-radius:.25em}.form-check-input[type=radio]{border-radius:50%}.form-check-input:active{filter:brightness(90%)}.form-check-input:focus{border-color:#86b7fe;outline:0;box-shadow:0 0 0 .25rem rgba(13,110,253,.25)}.form-check-input:checked{background-color:#0d6efd;border-color:#0d6efd}.form-check-input:checked[type=checkbox]{--bs-form-check-bg-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='m6 10 3 3 6-6'/%3e%3c/svg%3e")}.form-check-input:checked[type=radio]{--bs-form-check-bg-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='2' fill='%23fff'/%3e%3c/svg%3e")}.form-check-input[type=checkbox]:indeterminate{background-color:#0d6efd;border-color:#0d6efd;--bs-form-check-bg-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M6 10h8'/%3e%3c/svg%3e")}.form-check-input:disabled{pointer-events:none;filter:none;opacity:.5}.form-check-input:disabled~.form-check-label,.form-check-input[disabled]~.form-check-label{cursor:default;opacity:.5}.form-switch{padding-left:2.5em}.form-switch .form-check-input{--bs-form-switch-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='rgba%280, 0, 0, 0.25%29'/%3e%3c/svg%3e");width:2em;margin-left:-2.5em;background-image:var(--bs-form-switch-bg);background-position:left center;border-radius:2em;transition:background-position .15s ease-in-out}@media (prefers-reduced-motion:reduce){.form-switch .form-check-input{transition:none}}.form-switch .form-check-input:focus{--bs-form-switch-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%2386b7fe'/%3e%3c/svg%3e")}.form-switch .form-check-input:checked{background-position:right center;--bs-form-switch-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e")}.form-switch.form-check-reverse{padding-right:2.5em;padding-left:0}.form-switch.form-check-reverse .form-check-input{margin-right:-2.5em;margin-left:0}.form-check-inline{display:inline-block;margin-right:1rem}.btn-check{position:absolute;clip:rect(0,0,0,0);pointer-events:none}.btn-check:disabled+.btn,.btn-check[disabled]+.btn{pointer-events:none;filter:none;opacity:.65}[data-bs-theme=dark] .form-switch .form-check-input:not(:checked):not(:focus){--bs-form-switch-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='rgba%28255, 255, 255, 0.25%29'/%3e%3c/svg%3e")}.form-range{width:100%;height:1.5rem;padding:0;-webkit-appearance:none;-moz-appearance:none;appearance:none;background-color:transparent}.form-range:focus{outline:0}.form-range:focus::-webkit-slider-thumb{box-shadow:0 0 0 1px #fff,0 0 0 .25rem rgba(13,110,253,.25)}.form-range:focus::-moz-range-thumb{box-shadow:0 0 0 1px #fff,0 0 0 .25rem rgba(13,110,253,.25)}.form-range::-moz-focus-outer{border:0}.form-range::-webkit-slider-thumb{width:1rem;height:1rem;margin-top:-.25rem;-webkit-appearance:none;appearance:none;background-color:#0d6efd;border:0;border-radius:1rem;-webkit-transition:background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;transition:background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.form-range::-webkit-slider-thumb{-webkit-transition:none;transition:none}}.form-range::-webkit-slider-thumb:active{background-color:#b6d4fe}.form-range::-webkit-slider-runnable-track{width:100%;height:.5rem;color:transparent;cursor:pointer;background-color:var(--bs-secondary-bg);border-color:transparent;border-radius:1rem}.form-range::-moz-range-thumb{width:1rem;height:1rem;-moz-appearance:none;appearance:none;background-color:#0d6efd;border:0;border-radius:1rem;-moz-transition:background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;transition:background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.form-range::-moz-range-thumb{-moz-transition:none;transition:none}}.form-range::-moz-range-thumb:active{background-color:#b6d4fe}.form-range::-moz-range-track{width:100%;height:.5rem;color:transparent;cursor:pointer;background-color:var(--bs-secondary-bg);border-color:transparent;border-radius:1rem}.form-range:disabled{pointer-events:none}.form-range:disabled::-webkit-slider-thumb{background-color:var(--bs-secondary-color)}.form-range:disabled::-moz-range-thumb{background-color:var(--bs-secondary-color)}.form-floating{position:relative}.form-floating>.form-control,.form-floating>.form-control-plaintext,.form-floating>.form-select{height:calc(3.5rem + calc(var(--bs-border-width) * 2));min-height:calc(3.5rem + calc(var(--bs-border-width) * 2));line-height:1.25}.form-floating>label{position:absolute;top:0;left:0;z-index:2;height:100%;padding:1rem .75rem;overflow:hidden;text-align:start;text-overflow:ellipsis;white-space:nowrap;pointer-events:none;border:var(--bs-border-width) solid transparent;transform-origin:0 0;transition:opacity .1s ease-in-out,transform .1s ease-in-out}@media (prefers-reduced-motion:reduce){.form-floating>label{transition:none}}.form-floating>.form-control,.form-floating>.form-control-plaintext{padding:1rem .75rem}.form-floating>.form-control-plaintext::-moz-placeholder,.form-floating>.form-control::-moz-placeholder{color:transparent}.form-floating>.form-control-plaintext::placeholder,.form-floating>.form-control::placeholder{color:transparent}.form-floating>.form-control-plaintext:not(:-moz-placeholder-shown),.form-floating>.form-control:not(:-moz-placeholder-shown){padding-top:1.625rem;padding-bottom:.625rem}.form-floating>.form-control-plaintext:focus,.form-floating>.form-control-plaintext:not(:placeholder-shown),.form-floating>.form-control:focus,.form-floating>.form-control:not(:placeholder-shown){padding-top:1.625rem;padding-bottom:.625rem}.form-floating>.form-control-plaintext:-webkit-autofill,.form-floating>.form-control:-webkit-autofill{padding-top:1.625rem;padding-bottom:.625rem}.form-floating>.form-select{padding-top:1.625rem;padding-bottom:.625rem}.form-floating>.form-control:not(:-moz-placeholder-shown)~label{color:rgba(var(--bs-body-color-rgb),.65);transform:scale(.85) translateY(-.5rem) translateX(.15rem)}.form-floating>.form-control-plaintext~label,.form-floating>.form-control:focus~label,.form-floating>.form-control:not(:placeholder-shown)~label,.form-floating>.form-select~label{color:rgba(var(--bs-body-color-rgb),.65);transform:scale(.85) translateY(-.5rem) translateX(.15rem)}.form-floating>.form-control:not(:-moz-placeholder-shown)~label::after{position:absolute;inset:1rem 0.375rem;z-index:-1;height:1.5em;content:"";background-color:var(--bs-body-bg);border-radius:var(--bs-border-radius)}.form-floating>.form-control-plaintext~label::after,.form-floating>.form-control:focus~label::after,.form-floating>.form-control:not(:placeholder-shown)~label::after,.form-floating>.form-select~label::after{position:absolute;inset:1rem 0.375rem;z-index:-1;height:1.5em;content:"";background-color:var(--bs-body-bg);border-radius:var(--bs-border-radius)}.form-floating>.form-control:-webkit-autofill~label{color:rgba(var(--bs-body-color-rgb),.65);transform:scale(.85) translateY(-.5rem) translateX(.15rem)}.form-floating>.form-control-plaintext~label{border-width:var(--bs-border-width) 0}.form-floating>.form-control:disabled~label,.form-floating>:disabled~label{color:#6c757d}.form-floating>.form-control:disabled~label::after,.form-floating>:disabled~label::after{background-color:var(--bs-secondary-bg)}.input-group{position:relative;display:flex;flex-wrap:wrap;align-items:stretch;width:100%}.input-group>.form-control,.input-group>.form-floating,.input-group>.form-select{position:relative;flex:1 1 auto;width:1%;min-width:0}.input-group>.form-control:focus,.input-group>.form-floating:focus-within,.input-group>.form-select:focus{z-index:5}.input-group .btn{position:relative;z-index:2}.input-group .btn:focus{z-index:5}.input-group-text{display:flex;align-items:center;padding:.375rem .75rem;font-size:1rem;font-weight:400;line-height:1.5;color:var(--bs-body-color);text-align:center;white-space:nowrap;background-color:var(--bs-tertiary-bg);border:var(--bs-border-width) solid var(--bs-border-color);border-radius:var(--bs-border-radius)}.input-group-lg>.btn,.input-group-lg>.form-control,.input-group-lg>.form-select,.input-group-lg>.input-group-text{padding:.5rem 1rem;font-size:1.25rem;border-radius:var(--bs-border-radius-lg)}.input-group-sm>.btn,.input-group-sm>.form-control,.input-group-sm>.form-select,.input-group-sm>.input-group-text{padding:.25rem .5rem;font-size:.875rem;border-radius:var(--bs-border-radius-sm)}.input-group-lg>.form-select,.input-group-sm>.form-select{padding-right:3rem}.input-group:not(.has-validation)>.dropdown-toggle:nth-last-child(n+3),.input-group:not(.has-validation)>.form-floating:not(:last-child)>.form-control,.input-group:not(.has-validation)>.form-floating:not(:last-child)>.form-select,.input-group:not(.has-validation)>:not(:last-child):not(.dropdown-toggle):not(.dropdown-menu):not(.form-floating){border-top-right-radius:0;border-bottom-right-radius:0}.input-group.has-validation>.dropdown-toggle:nth-last-child(n+4),.input-group.has-validation>.form-floating:nth-last-child(n+3)>.form-control,.input-group.has-validation>.form-floating:nth-last-child(n+3)>.form-select,.input-group.has-validation>:nth-last-child(n+3):not(.dropdown-toggle):not(.dropdown-menu):not(.form-floating){border-top-right-radius:0;border-bottom-right-radius:0}.input-group>:not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(.invalid-tooltip):not(.invalid-feedback){margin-left:calc(var(--bs-border-width) * -1);border-top-left-radius:0;border-bottom-left-radius:0}.input-group>.form-floating:not(:first-child)>.form-control,.input-group>.form-floating:not(:first-child)>.form-select{border-top-left-radius:0;border-bottom-left-radius:0}.valid-feedback{display:none;width:100%;margin-top:.25rem;font-size:.875em;color:var(--bs-form-valid-color)}.valid-tooltip{position:absolute;top:100%;z-index:5;display:none;max-width:100%;padding:.25rem .5rem;margin-top:.1rem;font-size:.875rem;color:#fff;background-color:var(--bs-success);border-radius:var(--bs-border-radius)}.is-valid~.valid-feedback,.is-valid~.valid-tooltip,.was-validated :valid~.valid-feedback,.was-validated :valid~.valid-tooltip{display:block}.form-control.is-valid,.was-validated .form-control:valid{border-color:var(--bs-form-valid-border-color);padding-right:calc(1.5em + .75rem);background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:right calc(.375em + .1875rem) center;background-size:calc(.75em + .375rem) calc(.75em + .375rem)}.form-control.is-valid:focus,.was-validated .form-control:valid:focus{border-color:var(--bs-form-valid-border-color);box-shadow:0 0 0 .25rem rgba(var(--bs-success-rgb),.25)}.was-validated textarea.form-control:valid,textarea.form-control.is-valid{padding-right:calc(1.5em + .75rem);background-position:top calc(.375em + .1875rem) right calc(.375em + .1875rem)}.form-select.is-valid,.was-validated .form-select:valid{border-color:var(--bs-form-valid-border-color)}.form-select.is-valid:not([multiple]):not([size]),.form-select.is-valid:not([multiple])[size="1"],.was-validated .form-select:valid:not([multiple]):not([size]),.was-validated .form-select:valid:not([multiple])[size="1"]{--bs-form-select-bg-icon:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");padding-right:4.125rem;background-position:right .75rem center,center right 2.25rem;background-size:16px 12px,calc(.75em + .375rem) calc(.75em + .375rem)}.form-select.is-valid:focus,.was-validated .form-select:valid:focus{border-color:var(--bs-form-valid-border-color);box-shadow:0 0 0 .25rem rgba(var(--bs-success-rgb),.25)}.form-control-color.is-valid,.was-validated .form-control-color:valid{width:calc(3rem + calc(1.5em + .75rem))}.form-check-input.is-valid,.was-validated .form-check-input:valid{border-color:var(--bs-form-valid-border-color)}.form-check-input.is-valid:checked,.was-validated .form-check-input:valid:checked{background-color:var(--bs-form-valid-color)}.form-check-input.is-valid:focus,.was-validated .form-check-input:valid:focus{box-shadow:0 0 0 .25rem rgba(var(--bs-success-rgb),.25)}.form-check-input.is-valid~.form-check-label,.was-validated .form-check-input:valid~.form-check-label{color:var(--bs-form-valid-color)}.form-check-inline .form-check-input~.valid-feedback{margin-left:.5em}.input-group>.form-control:not(:focus).is-valid,.input-group>.form-floating:not(:focus-within).is-valid,.input-group>.form-select:not(:focus).is-valid,.was-validated .input-group>.form-control:not(:focus):valid,.was-validated .input-group>.form-floating:not(:focus-within):valid,.was-validated .input-group>.form-select:not(:focus):valid{z-index:3}.invalid-feedback{display:none;width:100%;margin-top:.25rem;font-size:.875em;color:var(--bs-form-invalid-color)}.invalid-tooltip{position:absolute;top:100%;z-index:5;display:none;max-width:100%;padding:.25rem .5rem;margin-top:.1rem;font-size:.875rem;color:#fff;background-color:var(--bs-danger);border-radius:var(--bs-border-radius)}.is-invalid~.invalid-feedback,.is-invalid~.invalid-tooltip,.was-validated :invalid~.invalid-feedback,.was-validated :invalid~.invalid-tooltip{display:block}.form-control.is-invalid,.was-validated .form-control:invalid{border-color:var(--bs-form-invalid-border-color);padding-right:calc(1.5em + .75rem);background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:right calc(.375em + .1875rem) center;background-size:calc(.75em + .375rem) calc(.75em + .375rem)}.form-control.is-invalid:focus,.was-validated .form-control:invalid:focus{border-color:var(--bs-form-invalid-border-color);box-shadow:0 0 0 .25rem rgba(var(--bs-danger-rgb),.25)}.was-validated textarea.form-control:invalid,textarea.form-control.is-invalid{padding-right:calc(1.5em + .75rem);background-position:top calc(.375em + .1875rem) right calc(.375em + .1875rem)}.form-select.is-invalid,.was-validated .form-select:invalid{border-color:var(--bs-form-invalid-border-color)}.form-select.is-invalid:not([multiple]):not([size]),.form-select.is-invalid:not([multiple])[size="1"],.was-validated .form-select:invalid:not([multiple]):not([size]),.was-validated .form-select:invalid:not([multiple])[size="1"]{--bs-form-select-bg-icon:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");padding-right:4.125rem;background-position:right .75rem center,center right 2.25rem;background-size:16px 12px,calc(.75em + .375rem) calc(.75em + .375rem)}.form-select.is-invalid:focus,.was-validated .form-select:invalid:focus{border-color:var(--bs-form-invalid-border-color);box-shadow:0 0 0 .25rem rgba(var(--bs-danger-rgb),.25)}.form-control-color.is-invalid,.was-validated .form-control-color:invalid{width:calc(3rem + calc(1.5em + .75rem))}.form-check-input.is-invalid,.was-validated .form-check-input:invalid{border-color:var(--bs-form-invalid-border-color)}.form-check-input.is-invalid:checked,.was-validated .form-check-input:invalid:checked{background-color:var(--bs-form-invalid-color)}.form-check-input.is-invalid:focus,.was-validated .form-check-input:invalid:focus{box-shadow:0 0 0 .25rem rgba(var(--bs-danger-rgb),.25)}.form-check-input.is-invalid~.form-check-label,.was-validated .form-check-input:invalid~.form-check-label{color:var(--bs-form-invalid-color)}.form-check-inline .form-check-input~.invalid-feedback{margin-left:.5em}.input-group>.form-control:not(:focus).is-invalid,.input-group>.form-floating:not(:focus-within).is-invalid,.input-group>.form-select:not(:focus).is-invalid,.was-validated .input-group>.form-control:not(:focus):invalid,.was-validated .input-group>.form-floating:not(:focus-within):invalid,.was-validated .input-group>.form-select:not(:focus):invalid{z-index:4}.btn{--bs-btn-padding-x:0.75rem;--bs-btn-padding-y:0.375rem;--bs-btn-font-family: ;--bs-btn-font-size:1rem;--bs-btn-font-weight:400;--bs-btn-line-height:1.5;--bs-btn-color:var(--bs-body-color);--bs-btn-bg:transparent;--bs-btn-border-width:var(--bs-border-width);--bs-btn-border-color:transparent;--bs-btn-border-radius:var(--bs-border-radius);--bs-btn-hover-border-color:transparent;--bs-btn-box-shadow:inset 0 1px 0 rgba(255, 255, 255, 0.15),0 1px 1px rgba(0, 0, 0, 0.075);--bs-btn-disabled-opacity:0.65;--bs-btn-focus-box-shadow:0 0 0 0.25rem rgba(var(--bs-btn-focus-shadow-rgb), .5);display:inline-block;padding:var(--bs-btn-padding-y) var(--bs-btn-padding-x);font-family:var(--bs-btn-font-family);font-size:var(--bs-btn-font-size);font-weight:var(--bs-btn-font-weight);line-height:var(--bs-btn-line-height);color:var(--bs-btn-color);text-align:center;text-decoration:none;vertical-align:middle;cursor:pointer;-webkit-user-select:none;-moz-user-select:none;user-select:none;border:var(--bs-btn-border-width) solid var(--bs-btn-border-color);border-radius:var(--bs-btn-border-radius);background-color:var(--bs-btn-bg);transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.btn{transition:none}}.btn:hover{color:var(--bs-btn-hover-color);background-color:var(--bs-btn-hover-bg);border-color:var(--bs-btn-hover-border-color)}.btn-check+.btn:hover{color:var(--bs-btn-color);background-color:var(--bs-btn-bg);border-color:var(--bs-btn-border-color)}.btn:focus-visible{color:var(--bs-btn-hover-color);background-color:var(--bs-btn-hover-bg);border-color:var(--bs-btn-hover-border-color);outline:0;box-shadow:var(--bs-btn-focus-box-shadow)}.btn-check:focus-visible+.btn{border-color:var(--bs-btn-hover-border-color);outline:0;box-shadow:var(--bs-btn-focus-box-shadow)}.btn-check:checked+.btn,.btn.active,.btn.show,.btn:first-child:active,:not(.btn-check)+.btn:active{color:var(--bs-btn-active-color);background-color:var(--bs-btn-active-bg);border-color:var(--bs-btn-active-border-color)}.btn-check:checked+.btn:focus-visible,.btn.active:focus-visible,.btn.show:focus-visible,.btn:first-child:active:focus-visible,:not(.btn-check)+.btn:active:focus-visible{box-shadow:var(--bs-btn-focus-box-shadow)}.btn-check:checked:focus-visible+.btn{box-shadow:var(--bs-btn-focus-box-shadow)}.btn.disabled,.btn:disabled,fieldset:disabled .btn{color:var(--bs-btn-disabled-color);pointer-events:none;background-color:var(--bs-btn-disabled-bg);border-color:var(--bs-btn-disabled-border-color);opacity:var(--bs-btn-disabled-opacity)}.btn-primary{--bs-btn-color:#fff;--bs-btn-bg:#0d6efd;--bs-btn-border-color:#0d6efd;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#0b5ed7;--bs-btn-hover-border-color:#0a58ca;--bs-btn-focus-shadow-rgb:49,132,253;--bs-btn-active-color:#fff;--bs-btn-active-bg:#0a58ca;--bs-btn-active-border-color:#0a53be;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#fff;--bs-btn-disabled-bg:#0d6efd;--bs-btn-disabled-border-color:#0d6efd}.btn-secondary{--bs-btn-color:#fff;--bs-btn-bg:#6c757d;--bs-btn-border-color:#6c757d;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#5c636a;--bs-btn-hover-border-color:#565e64;--bs-btn-focus-shadow-rgb:130,138,145;--bs-btn-active-color:#fff;--bs-btn-active-bg:#565e64;--bs-btn-active-border-color:#51585e;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#fff;--bs-btn-disabled-bg:#6c757d;--bs-btn-disabled-border-color:#6c757d}.btn-success{--bs-btn-color:#fff;--bs-btn-bg:#198754;--bs-btn-border-color:#198754;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#157347;--bs-btn-hover-border-color:#146c43;--bs-btn-focus-shadow-rgb:60,153,110;--bs-btn-active-color:#fff;--bs-btn-active-bg:#146c43;--bs-btn-active-border-color:#13653f;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#fff;--bs-btn-disabled-bg:#198754;--bs-btn-disabled-border-color:#198754}.btn-info{--bs-btn-color:#000;--bs-btn-bg:#0dcaf0;--bs-btn-border-color:#0dcaf0;--bs-btn-hover-color:#000;--bs-btn-hover-bg:#31d2f2;--bs-btn-hover-border-color:#25cff2;--bs-btn-focus-shadow-rgb:11,172,204;--bs-btn-active-color:#000;--bs-btn-active-bg:#3dd5f3;--bs-btn-active-border-color:#25cff2;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#000;--bs-btn-disabled-bg:#0dcaf0;--bs-btn-disabled-border-color:#0dcaf0}.btn-warning{--bs-btn-color:#000;--bs-btn-bg:#ffc107;--bs-btn-border-color:#ffc107;--bs-btn-hover-color:#000;--bs-btn-hover-bg:#ffca2c;--bs-btn-hover-border-color:#ffc720;--bs-btn-focus-shadow-rgb:217,164,6;--bs-btn-active-color:#000;--bs-btn-active-bg:#ffcd39;--bs-btn-active-border-color:#ffc720;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#000;--bs-btn-disabled-bg:#ffc107;--bs-btn-disabled-border-color:#ffc107}.btn-danger{--bs-btn-color:#fff;--bs-btn-bg:#dc3545;--bs-btn-border-color:#dc3545;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#bb2d3b;--bs-btn-hover-border-color:#b02a37;--bs-btn-focus-shadow-rgb:225,83,97;--bs-btn-active-color:#fff;--bs-btn-active-bg:#b02a37;--bs-btn-active-border-color:#a52834;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#fff;--bs-btn-disabled-bg:#dc3545;--bs-btn-disabled-border-color:#dc3545}.btn-light{--bs-btn-color:#000;--bs-btn-bg:#f8f9fa;--bs-btn-border-color:#f8f9fa;--bs-btn-hover-color:#000;--bs-btn-hover-bg:#d3d4d5;--bs-btn-hover-border-color:#c6c7c8;--bs-btn-focus-shadow-rgb:211,212,213;--bs-btn-active-color:#000;--bs-btn-active-bg:#c6c7c8;--bs-btn-active-border-color:#babbbc;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#000;--bs-btn-disabled-bg:#f8f9fa;--bs-btn-disabled-border-color:#f8f9fa}.btn-dark{--bs-btn-color:#fff;--bs-btn-bg:#212529;--bs-btn-border-color:#212529;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#424649;--bs-btn-hover-border-color:#373b3e;--bs-btn-focus-shadow-rgb:66,70,73;--bs-btn-active-color:#fff;--bs-btn-active-bg:#4d5154;--bs-btn-active-border-color:#373b3e;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#fff;--bs-btn-disabled-bg:#212529;--bs-btn-disabled-border-color:#212529}.btn-outline-primary{--bs-btn-color:#0d6efd;--bs-btn-border-color:#0d6efd;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#0d6efd;--bs-btn-hover-border-color:#0d6efd;--bs-btn-focus-shadow-rgb:13,110,253;--bs-btn-active-color:#fff;--bs-btn-active-bg:#0d6efd;--bs-btn-active-border-color:#0d6efd;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#0d6efd;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#0d6efd;--bs-gradient:none}.btn-outline-secondary{--bs-btn-color:#6c757d;--bs-btn-border-color:#6c757d;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#6c757d;--bs-btn-hover-border-color:#6c757d;--bs-btn-focus-shadow-rgb:108,117,125;--bs-btn-active-color:#fff;--bs-btn-active-bg:#6c757d;--bs-btn-active-border-color:#6c757d;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#6c757d;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#6c757d;--bs-gradient:none}.btn-outline-success{--bs-btn-color:#198754;--bs-btn-border-color:#198754;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#198754;--bs-btn-hover-border-color:#198754;--bs-btn-focus-shadow-rgb:25,135,84;--bs-btn-active-color:#fff;--bs-btn-active-bg:#198754;--bs-btn-active-border-color:#198754;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#198754;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#198754;--bs-gradient:none}.btn-outline-info{--bs-btn-color:#0dcaf0;--bs-btn-border-color:#0dcaf0;--bs-btn-hover-color:#000;--bs-btn-hover-bg:#0dcaf0;--bs-btn-hover-border-color:#0dcaf0;--bs-btn-focus-shadow-rgb:13,202,240;--bs-btn-active-color:#000;--bs-btn-active-bg:#0dcaf0;--bs-btn-active-border-color:#0dcaf0;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#0dcaf0;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#0dcaf0;--bs-gradient:none}.btn-outline-warning{--bs-btn-color:#ffc107;--bs-btn-border-color:#ffc107;--bs-btn-hover-color:#000;--bs-btn-hover-bg:#ffc107;--bs-btn-hover-border-color:#ffc107;--bs-btn-focus-shadow-rgb:255,193,7;--bs-btn-active-color:#000;--bs-btn-active-bg:#ffc107;--bs-btn-active-border-color:#ffc107;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#ffc107;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#ffc107;--bs-gradient:none}.btn-outline-danger{--bs-btn-color:#dc3545;--bs-btn-border-color:#dc3545;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#dc3545;--bs-btn-hover-border-color:#dc3545;--bs-btn-focus-shadow-rgb:220,53,69;--bs-btn-active-color:#fff;--bs-btn-active-bg:#dc3545;--bs-btn-active-border-color:#dc3545;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#dc3545;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#dc3545;--bs-gradient:none}.btn-outline-light{--bs-btn-color:#f8f9fa;--bs-btn-border-color:#f8f9fa;--bs-btn-hover-color:#000;--bs-btn-hover-bg:#f8f9fa;--bs-btn-hover-border-color:#f8f9fa;--bs-btn-focus-shadow-rgb:248,249,250;--bs-btn-active-color:#000;--bs-btn-active-bg:#f8f9fa;--bs-btn-active-border-color:#f8f9fa;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#f8f9fa;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#f8f9fa;--bs-gradient:none}.btn-outline-dark{--bs-btn-color:#212529;--bs-btn-border-color:#212529;--bs-btn-hover-color:#fff;--bs-btn-hover-bg:#212529;--bs-btn-hover-border-color:#212529;--bs-btn-focus-shadow-rgb:33,37,41;--bs-btn-active-color:#fff;--bs-btn-active-bg:#212529;--bs-btn-active-border-color:#212529;--bs-btn-active-shadow:inset 0 3px 5px rgba(0, 0, 0, 0.125);--bs-btn-disabled-color:#212529;--bs-btn-disabled-bg:transparent;--bs-btn-disabled-border-color:#212529;--bs-gradient:none}.btn-link{--bs-btn-font-weight:400;--bs-btn-color:var(--bs-link-color);--bs-btn-bg:transparent;--bs-btn-border-color:transparent;--bs-btn-hover-color:var(--bs-link-hover-color);--bs-btn-hover-border-color:transparent;--bs-btn-active-color:var(--bs-link-hover-color);--bs-btn-active-border-color:transparent;--bs-btn-disabled-color:#6c757d;--bs-btn-disabled-border-color:transparent;--bs-btn-box-shadow:0 0 0 #000;--bs-btn-focus-shadow-rgb:49,132,253;text-decoration:underline}.btn-link:focus-visible{color:var(--bs-btn-color)}.btn-link:hover{color:var(--bs-btn-hover-color)}.btn-group-lg>.btn,.btn-lg{--bs-btn-padding-y:0.5rem;--bs-btn-padding-x:1rem;--bs-btn-font-size:1.25rem;--bs-btn-border-radius:var(--bs-border-radius-lg)}.btn-group-sm>.btn,.btn-sm{--bs-btn-padding-y:0.25rem;--bs-btn-padding-x:0.5rem;--bs-btn-font-size:0.875rem;--bs-btn-border-radius:var(--bs-border-radius-sm)}.fade{transition:opacity .15s linear}@media (prefers-reduced-motion:reduce){.fade{transition:none}}.fade:not(.show){opacity:0}.collapse:not(.show){display:none}.collapsing{height:0;overflow:hidden;transition:height .35s ease}@media (prefers-reduced-motion:reduce){.collapsing{transition:none}}.collapsing.collapse-horizontal{width:0;height:auto;transition:width .35s ease}@media (prefers-reduced-motion:reduce){.collapsing.collapse-horizontal{transition:none}}.dropdown,.dropdown-center,.dropend,.dropstart,.dropup,.dropup-center{position:relative}.dropdown-toggle{white-space:nowrap}.dropdown-toggle::after{display:inline-block;margin-left:.255em;vertical-align:.255em;content:"";border-top:.3em solid;border-right:.3em solid transparent;border-bottom:0;border-left:.3em solid transparent}.dropdown-toggle:empty::after{margin-left:0}.dropdown-menu{--bs-dropdown-zindex:1000;--bs-dropdown-min-width:10rem;--bs-dropdown-padding-x:0;--bs-dropdown-padding-y:0.5rem;--bs-dropdown-spacer:0.125rem;--bs-dropdown-font-size:1rem;--bs-dropdown-color:var(--bs-body-color);--bs-dropdown-bg:var(--bs-body-bg);--bs-dropdown-border-color:var(--bs-border-color-translucent);--bs-dropdown-border-radius:var(--bs-border-radius);--bs-dropdown-border-width:var(--bs-border-width);--bs-dropdown-inner-border-radius:calc(var(--bs-border-radius) - var(--bs-border-width));--bs-dropdown-divider-bg:var(--bs-border-color-translucent);--bs-dropdown-divider-margin-y:0.5rem;--bs-dropdown-box-shadow:var(--bs-box-shadow);--bs-dropdown-link-color:var(--bs-body-color);--bs-dropdown-link-hover-color:var(--bs-body-color);--bs-dropdown-link-hover-bg:var(--bs-tertiary-bg);--bs-dropdown-link-active-color:#fff;--bs-dropdown-link-active-bg:#0d6efd;--bs-dropdown-link-disabled-color:var(--bs-tertiary-color);--bs-dropdown-item-padding-x:1rem;--bs-dropdown-item-padding-y:0.25rem;--bs-dropdown-header-color:#6c757d;--bs-dropdown-header-padding-x:1rem;--bs-dropdown-header-padding-y:0.5rem;position:absolute;z-index:var(--bs-dropdown-zindex);display:none;min-width:var(--bs-dropdown-min-width);padding:var(--bs-dropdown-padding-y) var(--bs-dropdown-padding-x);margin:0;font-size:var(--bs-dropdown-font-size);color:var(--bs-dropdown-color);text-align:left;list-style:none;background-color:var(--bs-dropdown-bg);background-clip:padding-box;border:var(--bs-dropdown-border-width) solid var(--bs-dropdown-border-color);border-radius:var(--bs-dropdown-border-radius)}.dropdown-menu[data-bs-popper]{top:100%;left:0;margin-top:var(--bs-dropdown-spacer)}.dropdown-menu-start{--bs-position:start}.dropdown-menu-start[data-bs-popper]{right:auto;left:0}.dropdown-menu-end{--bs-position:end}.dropdown-menu-end[data-bs-popper]{right:0;left:auto}@media (min-width:576px){.dropdown-menu-sm-start{--bs-position:start}.dropdown-menu-sm-start[data-bs-popper]{right:auto;left:0}.dropdown-menu-sm-end{--bs-position:end}.dropdown-menu-sm-end[data-bs-popper]{right:0;left:auto}}@media (min-width:768px){.dropdown-menu-md-start{--bs-position:start}.dropdown-menu-md-start[data-bs-popper]{right:auto;left:0}.dropdown-menu-md-end{--bs-position:end}.dropdown-menu-md-end[data-bs-popper]{right:0;left:auto}}@media (min-width:992px){.dropdown-menu-lg-start{--bs-position:start}.dropdown-menu-lg-start[data-bs-popper]{right:auto;left:0}.dropdown-menu-lg-end{--bs-position:end}.dropdown-menu-lg-end[data-bs-popper]{right:0;left:auto}}@media (min-width:1200px){.dropdown-menu-xl-start{--bs-position:start}.dropdown-menu-xl-start[data-bs-popper]{right:auto;left:0}.dropdown-menu-xl-end{--bs-position:end}.dropdown-menu-xl-end[data-bs-popper]{right:0;left:auto}}@media (min-width:1400px){.dropdown-menu-xxl-start{--bs-position:start}.dropdown-menu-xxl-start[data-bs-popper]{right:auto;left:0}.dropdown-menu-xxl-end{--bs-position:end}.dropdown-menu-xxl-end[data-bs-popper]{right:0;left:auto}}.dropup .dropdown-menu[data-bs-popper]{top:auto;bottom:100%;margin-top:0;margin-bottom:var(--bs-dropdown-spacer)}.dropup .dropdown-toggle::after{display:inline-block;margin-left:.255em;vertical-align:.255em;content:"";border-top:0;border-right:.3em solid transparent;border-bottom:.3em solid;border-left:.3em solid transparent}.dropup .dropdown-toggle:empty::after{margin-left:0}.dropend .dropdown-menu[data-bs-popper]{top:0;right:auto;left:100%;margin-top:0;margin-left:var(--bs-dropdown-spacer)}.dropend .dropdown-toggle::after{display:inline-block;margin-left:.255em;vertical-align:.255em;content:"";border-top:.3em solid transparent;border-right:0;border-bottom:.3em solid transparent;border-left:.3em solid}.dropend .dropdown-toggle:empty::after{margin-left:0}.dropend .dropdown-toggle::after{vertical-align:0}.dropstart .dropdown-menu[data-bs-popper]{top:0;right:100%;left:auto;margin-top:0;margin-right:var(--bs-dropdown-spacer)}.dropstart .dropdown-toggle::after{display:inline-block;margin-left:.255em;vertical-align:.255em;content:""}.dropstart .dropdown-toggle::after{display:none}.dropstart .dropdown-toggle::before{display:inline-block;margin-right:.255em;vertical-align:.255em;content:"";border-top:.3em solid transparent;border-right:.3em solid;border-bottom:.3em solid transparent}.dropstart .dropdown-toggle:empty::after{margin-left:0}.dropstart .dropdown-toggle::before{vertical-align:0}.dropdown-divider{height:0;margin:var(--bs-dropdown-divider-margin-y) 0;overflow:hidden;border-top:1px solid var(--bs-dropdown-divider-bg);opacity:1}.dropdown-item{display:block;width:100%;padding:var(--bs-dropdown-item-padding-y) var(--bs-dropdown-item-padding-x);clear:both;font-weight:400;color:var(--bs-dropdown-link-color);text-align:inherit;text-decoration:none;white-space:nowrap;background-color:transparent;border:0;border-radius:var(--bs-dropdown-item-border-radius,0)}.dropdown-item:focus,.dropdown-item:hover{color:var(--bs-dropdown-link-hover-color);background-color:var(--bs-dropdown-link-hover-bg)}.dropdown-item.active,.dropdown-item:active{color:var(--bs-dropdown-link-active-color);text-decoration:none;background-color:var(--bs-dropdown-link-active-bg)}.dropdown-item.disabled,.dropdown-item:disabled{color:var(--bs-dropdown-link-disabled-color);pointer-events:none;background-color:transparent}.dropdown-menu.show{display:block}.dropdown-header{display:block;padding:var(--bs-dropdown-header-padding-y) var(--bs-dropdown-header-padding-x);margin-bottom:0;font-size:.875rem;color:var(--bs-dropdown-header-color);white-space:nowrap}.dropdown-item-text{display:block;padding:var(--bs-dropdown-item-padding-y) var(--bs-dropdown-item-padding-x);color:var(--bs-dropdown-link-color)}.dropdown-menu-dark{--bs-dropdown-color:#dee2e6;--bs-dropdown-bg:#343a40;--bs-dropdown-border-color:var(--bs-border-color-translucent);--bs-dropdown-box-shadow: ;--bs-dropdown-link-color:#dee2e6;--bs-dropdown-link-hover-color:#fff;--bs-dropdown-divider-bg:var(--bs-border-color-translucent);--bs-dropdown-link-hover-bg:rgba(255, 255, 255, 0.15);--bs-dropdown-link-active-color:#fff;--bs-dropdown-link-active-bg:#0d6efd;--bs-dropdown-link-disabled-color:#adb5bd;--bs-dropdown-header-color:#adb5bd}.btn-group,.btn-group-vertical{position:relative;display:inline-flex;vertical-align:middle}.btn-group-vertical>.btn,.btn-group>.btn{position:relative;flex:1 1 auto}.btn-group-vertical>.btn-check:checked+.btn,.btn-group-vertical>.btn-check:focus+.btn,.btn-group-vertical>.btn.active,.btn-group-vertical>.btn:active,.btn-group-vertical>.btn:focus,.btn-group-vertical>.btn:hover,.btn-group>.btn-check:checked+.btn,.btn-group>.btn-check:focus+.btn,.btn-group>.btn.active,.btn-group>.btn:active,.btn-group>.btn:focus,.btn-group>.btn:hover{z-index:1}.btn-toolbar{display:flex;flex-wrap:wrap;justify-content:flex-start}.btn-toolbar .input-group{width:auto}.btn-group{border-radius:var(--bs-border-radius)}.btn-group>.btn-group:not(:first-child),.btn-group>:not(.btn-check:first-child)+.btn{margin-left:calc(var(--bs-border-width) * -1)}.btn-group>.btn-group:not(:last-child)>.btn,.btn-group>.btn.dropdown-toggle-split:first-child,.btn-group>.btn:not(:last-child):not(.dropdown-toggle){border-top-right-radius:0;border-bottom-right-radius:0}.btn-group>.btn-group:not(:first-child)>.btn,.btn-group>.btn:nth-child(n+3),.btn-group>:not(.btn-check)+.btn{border-top-left-radius:0;border-bottom-left-radius:0}.dropdown-toggle-split{padding-right:.5625rem;padding-left:.5625rem}.dropdown-toggle-split::after,.dropend .dropdown-toggle-split::after,.dropup .dropdown-toggle-split::after{margin-left:0}.dropstart .dropdown-toggle-split::before{margin-right:0}.btn-group-sm>.btn+.dropdown-toggle-split,.btn-sm+.dropdown-toggle-split{padding-right:.375rem;padding-left:.375rem}.btn-group-lg>.btn+.dropdown-toggle-split,.btn-lg+.dropdown-toggle-split{padding-right:.75rem;padding-left:.75rem}.btn-group-vertical{flex-direction:column;align-items:flex-start;justify-content:center}.btn-group-vertical>.btn,.btn-group-vertical>.btn-group{width:100%}.btn-group-vertical>.btn-group:not(:first-child),.btn-group-vertical>.btn:not(:first-child){margin-top:calc(var(--bs-border-width) * -1)}.btn-group-vertical>.btn-group:not(:last-child)>.btn,.btn-group-vertical>.btn:not(:last-child):not(.dropdown-toggle){border-bottom-right-radius:0;border-bottom-left-radius:0}.btn-group-vertical>.btn-group:not(:first-child)>.btn,.btn-group-vertical>.btn~.btn{border-top-left-radius:0;border-top-right-radius:0}.nav{--bs-nav-link-padding-x:1rem;--bs-nav-link-padding-y:0.5rem;--bs-nav-link-font-weight: ;--bs-nav-link-color:var(--bs-link-color);--bs-nav-link-hover-color:var(--bs-link-hover-color);--bs-nav-link-disabled-color:var(--bs-secondary-color);display:flex;flex-wrap:wrap;padding-left:0;margin-bottom:0;list-style:none}.nav-link{display:block;padding:var(--bs-nav-link-padding-y) var(--bs-nav-link-padding-x);font-size:var(--bs-nav-link-font-size);font-weight:var(--bs-nav-link-font-weight);color:var(--bs-nav-link-color);text-decoration:none;background:0 0;border:0;transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out}@media (prefers-reduced-motion:reduce){.nav-link{transition:none}}.nav-link:focus,.nav-link:hover{color:var(--bs-nav-link-hover-color)}.nav-link:focus-visible{outline:0;box-shadow:0 0 0 .25rem rgba(13,110,253,.25)}.nav-link.disabled,.nav-link:disabled{color:var(--bs-nav-link-disabled-color);pointer-events:none;cursor:default}.nav-tabs{--bs-nav-tabs-border-width:var(--bs-border-width);--bs-nav-tabs-border-color:var(--bs-border-color);--bs-nav-tabs-border-radius:var(--bs-border-radius);--bs-nav-tabs-link-hover-border-color:var(--bs-secondary-bg) var(--bs-secondary-bg) var(--bs-border-color);--bs-nav-tabs-link-active-color:var(--bs-emphasis-color);--bs-nav-tabs-link-active-bg:var(--bs-body-bg);--bs-nav-tabs-link-active-border-color:var(--bs-border-color) var(--bs-border-color) var(--bs-body-bg);border-bottom:var(--bs-nav-tabs-border-width) solid var(--bs-nav-tabs-border-color)}.nav-tabs .nav-link{margin-bottom:calc(-1 * var(--bs-nav-tabs-border-width));border:var(--bs-nav-tabs-border-width) solid transparent;border-top-left-radius:var(--bs-nav-tabs-border-radius);border-top-right-radius:var(--bs-nav-tabs-border-radius)}.nav-tabs .nav-link:focus,.nav-tabs .nav-link:hover{isolation:isolate;border-color:var(--bs-nav-tabs-link-hover-border-color)}.nav-tabs .nav-item.show .nav-link,.nav-tabs .nav-link.active{color:var(--bs-nav-tabs-link-active-color);background-color:var(--bs-nav-tabs-link-active-bg);border-color:var(--bs-nav-tabs-link-active-border-color)}.nav-tabs .dropdown-menu{margin-top:calc(-1 * var(--bs-nav-tabs-border-width));border-top-left-radius:0;border-top-right-radius:0}.nav-pills{--bs-nav-pills-border-radius:var(--bs-border-radius);--bs-nav-pills-link-active-color:#fff;--bs-nav-pills-link-active-bg:#0d6efd}.nav-pills .nav-link{border-radius:var(--bs-nav-pills-border-radius)}.nav-pills .nav-link.active,.nav-pills .show>.nav-link{color:var(--bs-nav-pills-link-active-color);background-color:var(--bs-nav-pills-link-active-bg)}.nav-underline{--bs-nav-underline-gap:1rem;--bs-nav-underline-border-width:0.125rem;--bs-nav-underline-link-active-color:var(--bs-emphasis-color);gap:var(--bs-nav-underline-gap)}.nav-underline .nav-link{padding-right:0;padding-left:0;border-bottom:var(--bs-nav-underline-border-width) solid transparent}.nav-underline .nav-link:focus,.nav-underline .nav-link:hover{border-bottom-color:currentcolor}.nav-underline .nav-link.active,.nav-underline .show>.nav-link{font-weight:700;color:var(--bs-nav-underline-link-active-color);border-bottom-color:currentcolor}.nav-fill .nav-item,.nav-fill>.nav-link{flex:1 1 auto;text-align:center}.nav-justified .nav-item,.nav-justified>.nav-link{flex-basis:0;flex-grow:1;text-align:center}.nav-fill .nav-item .nav-link,.nav-justified .nav-item .nav-link{width:100%}.tab-content>.tab-pane{display:none}.tab-content>.active{display:block}.navbar{--bs-navbar-padding-x:0;--bs-navbar-padding-y:0.5rem;--bs-navbar-color:rgba(var(--bs-emphasis-color-rgb), 0.65);--bs-navbar-hover-color:rgba(var(--bs-emphasis-color-rgb), 0.8);--bs-navbar-disabled-color:rgba(var(--bs-emphasis-color-rgb), 0.3);--bs-navbar-active-color:rgba(var(--bs-emphasis-color-rgb), 1);--bs-navbar-brand-padding-y:0.3125rem;--bs-navbar-brand-margin-end:1rem;--bs-navbar-brand-font-size:1.25rem;--bs-navbar-brand-color:rgba(var(--bs-emphasis-color-rgb), 1);--bs-navbar-brand-hover-color:rgba(var(--bs-emphasis-color-rgb), 1);--bs-navbar-nav-link-padding-x:0.5rem;--bs-navbar-toggler-padding-y:0.25rem;--bs-navbar-toggler-padding-x:0.75rem;--bs-navbar-toggler-font-size:1.25rem;--bs-navbar-toggler-icon-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2833, 37, 41, 0.75%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");--bs-navbar-toggler-border-color:rgba(var(--bs-emphasis-color-rgb), 0.15);--bs-navbar-toggler-border-radius:var(--bs-border-radius);--bs-navbar-toggler-focus-width:0.25rem;--bs-navbar-toggler-transition:box-shadow 0.15s ease-in-out;position:relative;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;padding:var(--bs-navbar-padding-y) var(--bs-navbar-padding-x)}.navbar>.container,.navbar>.container-fluid,.navbar>.container-lg,.navbar>.container-md,.navbar>.container-sm,.navbar>.container-xl,.navbar>.container-xxl{display:flex;flex-wrap:inherit;align-items:center;justify-content:space-between}.navbar-brand{padding-top:var(--bs-navbar-brand-padding-y);padding-bottom:var(--bs-navbar-brand-padding-y);margin-right:var(--bs-navbar-brand-margin-end);font-size:var(--bs-navbar-brand-font-size);color:var(--bs-navbar-brand-color);text-decoration:none;white-space:nowrap}.navbar-brand:focus,.navbar-brand:hover{color:var(--bs-navbar-brand-hover-color)}.navbar-nav{--bs-nav-link-padding-x:0;--bs-nav-link-padding-y:0.5rem;--bs-nav-link-font-weight: ;--bs-nav-link-color:var(--bs-navbar-color);--bs-nav-link-hover-color:var(--bs-navbar-hover-color);--bs-nav-link-disabled-color:var(--bs-navbar-disabled-color);display:flex;flex-direction:column;padding-left:0;margin-bottom:0;list-style:none}.navbar-nav .nav-link.active,.navbar-nav .nav-link.show{color:var(--bs-navbar-active-color)}.navbar-nav .dropdown-menu{position:static}.navbar-text{padding-top:.5rem;padding-bottom:.5rem;color:var(--bs-navbar-color)}.navbar-text a,.navbar-text a:focus,.navbar-text a:hover{color:var(--bs-navbar-active-color)}.navbar-collapse{flex-basis:100%;flex-grow:1;align-items:center}.navbar-toggler{padding:var(--bs-navbar-toggler-padding-y) var(--bs-navbar-toggler-padding-x);font-size:var(--bs-navbar-toggler-font-size);line-height:1;color:var(--bs-navbar-color);background-color:transparent;border:var(--bs-border-width) solid var(--bs-navbar-toggler-border-color);border-radius:var(--bs-navbar-toggler-border-radius);transition:var(--bs-navbar-toggler-transition)}@media (prefers-reduced-motion:reduce){.navbar-toggler{transition:none}}.navbar-toggler:hover{text-decoration:none}.navbar-toggler:focus{text-decoration:none;outline:0;box-shadow:0 0 0 var(--bs-navbar-toggler-focus-width)}.navbar-toggler-icon{display:inline-block;width:1.5em;height:1.5em;vertical-align:middle;background-image:var(--bs-navbar-toggler-icon-bg);background-repeat:no-repeat;background-position:center;background-size:100%}.navbar-nav-scroll{max-height:var(--bs-scroll-height,75vh);overflow-y:auto}@media (min-width:576px){.navbar-expand-sm{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-sm .navbar-nav{flex-direction:row}.navbar-expand-sm .navbar-nav .dropdown-menu{position:absolute}.navbar-expand-sm .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand-sm .navbar-nav-scroll{overflow:visible}.navbar-expand-sm .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-sm .navbar-toggler{display:none}.navbar-expand-sm .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand-sm .offcanvas .offcanvas-header{display:none}.navbar-expand-sm .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}}@media (min-width:768px){.navbar-expand-md{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-md .navbar-nav{flex-direction:row}.navbar-expand-md .navbar-nav .dropdown-menu{position:absolute}.navbar-expand-md .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand-md .navbar-nav-scroll{overflow:visible}.navbar-expand-md .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-md .navbar-toggler{display:none}.navbar-expand-md .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand-md .offcanvas .offcanvas-header{display:none}.navbar-expand-md .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}}@media (min-width:992px){.navbar-expand-lg{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-lg .navbar-nav{flex-direction:row}.navbar-expand-lg .navbar-nav .dropdown-menu{position:absolute}.navbar-expand-lg .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand-lg .navbar-nav-scroll{overflow:visible}.navbar-expand-lg .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-lg .navbar-toggler{display:none}.navbar-expand-lg .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand-lg .offcanvas .offcanvas-header{display:none}.navbar-expand-lg .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}}@media (min-width:1200px){.navbar-expand-xl{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-xl .navbar-nav{flex-direction:row}.navbar-expand-xl .navbar-nav .dropdown-menu{position:absolute}.navbar-expand-xl .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand-xl .navbar-nav-scroll{overflow:visible}.navbar-expand-xl .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-xl .navbar-toggler{display:none}.navbar-expand-xl .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand-xl .offcanvas .offcanvas-header{display:none}.navbar-expand-xl .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}}@media (min-width:1400px){.navbar-expand-xxl{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand-xxl .navbar-nav{flex-direction:row}.navbar-expand-xxl .navbar-nav .dropdown-menu{position:absolute}.navbar-expand-xxl .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand-xxl .navbar-nav-scroll{overflow:visible}.navbar-expand-xxl .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand-xxl .navbar-toggler{display:none}.navbar-expand-xxl .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand-xxl .offcanvas .offcanvas-header{display:none}.navbar-expand-xxl .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}}.navbar-expand{flex-wrap:nowrap;justify-content:flex-start}.navbar-expand .navbar-nav{flex-direction:row}.navbar-expand .navbar-nav .dropdown-menu{position:absolute}.navbar-expand .navbar-nav .nav-link{padding-right:var(--bs-navbar-nav-link-padding-x);padding-left:var(--bs-navbar-nav-link-padding-x)}.navbar-expand .navbar-nav-scroll{overflow:visible}.navbar-expand .navbar-collapse{display:flex!important;flex-basis:auto}.navbar-expand .navbar-toggler{display:none}.navbar-expand .offcanvas{position:static;z-index:auto;flex-grow:1;width:auto!important;height:auto!important;visibility:visible!important;background-color:transparent!important;border:0!important;transform:none!important;transition:none}.navbar-expand .offcanvas .offcanvas-header{display:none}.navbar-expand .offcanvas .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible}.navbar-dark,.navbar[data-bs-theme=dark]{--bs-navbar-color:rgba(255, 255, 255, 0.55);--bs-navbar-hover-color:rgba(255, 255, 255, 0.75);--bs-navbar-disabled-color:rgba(255, 255, 255, 0.25);--bs-navbar-active-color:#fff;--bs-navbar-brand-color:#fff;--bs-navbar-brand-hover-color:#fff;--bs-navbar-toggler-border-color:rgba(255, 255, 255, 0.1);--bs-navbar-toggler-icon-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.55%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")}[data-bs-theme=dark] .navbar-toggler-icon{--bs-navbar-toggler-icon-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.55%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e")}.card{--bs-card-spacer-y:1rem;--bs-card-spacer-x:1rem;--bs-card-title-spacer-y:0.5rem;--bs-card-title-color: ;--bs-card-subtitle-color: ;--bs-card-border-width:var(--bs-border-width);--bs-card-border-color:var(--bs-border-color-translucent);--bs-card-border-radius:var(--bs-border-radius);--bs-card-box-shadow: ;--bs-card-inner-border-radius:calc(var(--bs-border-radius) - (var(--bs-border-width)));--bs-card-cap-padding-y:0.5rem;--bs-card-cap-padding-x:1rem;--bs-card-cap-bg:rgba(var(--bs-body-color-rgb), 0.03);--bs-card-cap-color: ;--bs-card-height: ;--bs-card-color: ;--bs-card-bg:var(--bs-body-bg);--bs-card-img-overlay-padding:1rem;--bs-card-group-margin:0.75rem;position:relative;display:flex;flex-direction:column;min-width:0;height:var(--bs-card-height);color:var(--bs-body-color);word-wrap:break-word;background-color:var(--bs-card-bg);background-clip:border-box;border:var(--bs-card-border-width) solid var(--bs-card-border-color);border-radius:var(--bs-card-border-radius)}.card>hr{margin-right:0;margin-left:0}.card>.list-group{border-top:inherit;border-bottom:inherit}.card>.list-group:first-child{border-top-width:0;border-top-left-radius:var(--bs-card-inner-border-radius);border-top-right-radius:var(--bs-card-inner-border-radius)}.card>.list-group:last-child{border-bottom-width:0;border-bottom-right-radius:var(--bs-card-inner-border-radius);border-bottom-left-radius:var(--bs-card-inner-border-radius)}.card>.card-header+.list-group,.card>.list-group+.card-footer{border-top:0}.card-body{flex:1 1 auto;padding:var(--bs-card-spacer-y) var(--bs-card-spacer-x);color:var(--bs-card-color)}.card-title{margin-bottom:var(--bs-card-title-spacer-y);color:var(--bs-card-title-color)}.card-subtitle{margin-top:calc(-.5 * var(--bs-card-title-spacer-y));margin-bottom:0;color:var(--bs-card-subtitle-color)}.card-text:last-child{margin-bottom:0}.card-link+.card-link{margin-left:var(--bs-card-spacer-x)}.card-header{padding:var(--bs-card-cap-padding-y) var(--bs-card-cap-padding-x);margin-bottom:0;color:var(--bs-card-cap-color);background-color:var(--bs-card-cap-bg);border-bottom:var(--bs-card-border-width) solid var(--bs-card-border-color)}.card-header:first-child{border-radius:var(--bs-card-inner-border-radius) var(--bs-card-inner-border-radius) 0 0}.card-footer{padding:var(--bs-card-cap-padding-y) var(--bs-card-cap-padding-x);color:var(--bs-card-cap-color);background-color:var(--bs-card-cap-bg);border-top:var(--bs-card-border-width) solid var(--bs-card-border-color)}.card-footer:last-child{border-radius:0 0 var(--bs-card-inner-border-radius) var(--bs-card-inner-border-radius)}.card-header-tabs{margin-right:calc(-.5 * var(--bs-card-cap-padding-x));margin-bottom:calc(-1 * var(--bs-card-cap-padding-y));margin-left:calc(-.5 * var(--bs-card-cap-padding-x));border-bottom:0}.card-header-tabs .nav-link.active{background-color:var(--bs-card-bg);border-bottom-color:var(--bs-card-bg)}.card-header-pills{margin-right:calc(-.5 * var(--bs-card-cap-padding-x));margin-left:calc(-.5 * var(--bs-card-cap-padding-x))}.card-img-overlay{position:absolute;top:0;right:0;bottom:0;left:0;padding:var(--bs-card-img-overlay-padding);border-radius:var(--bs-card-inner-border-radius)}.card-img,.card-img-bottom,.card-img-top{width:100%}.card-img,.card-img-top{border-top-left-radius:var(--bs-card-inner-border-radius);border-top-right-radius:var(--bs-card-inner-border-radius)}.card-img,.card-img-bottom{border-bottom-right-radius:var(--bs-card-inner-border-radius);border-bottom-left-radius:var(--bs-card-inner-border-radius)}.card-group>.card{margin-bottom:var(--bs-card-group-margin)}@media (min-width:576px){.card-group{display:flex;flex-flow:row wrap}.card-group>.card{flex:1 0 0%;margin-bottom:0}.card-group>.card+.card{margin-left:0;border-left:0}.card-group>.card:not(:last-child){border-top-right-radius:0;border-bottom-right-radius:0}.card-group>.card:not(:last-child) .card-header,.card-group>.card:not(:last-child) .card-img-top{border-top-right-radius:0}.card-group>.card:not(:last-child) .card-footer,.card-group>.card:not(:last-child) .card-img-bottom{border-bottom-right-radius:0}.card-group>.card:not(:first-child){border-top-left-radius:0;border-bottom-left-radius:0}.card-group>.card:not(:first-child) .card-header,.card-group>.card:not(:first-child) .card-img-top{border-top-left-radius:0}.card-group>.card:not(:first-child) .card-footer,.card-group>.card:not(:first-child) .card-img-bottom{border-bottom-left-radius:0}}.accordion{--bs-accordion-color:var(--bs-body-color);--bs-accordion-bg:var(--bs-body-bg);--bs-accordion-transition:color 0.15s ease-in-out,background-color 0.15s ease-in-out,border-color 0.15s ease-in-out,box-shadow 0.15s ease-in-out,border-radius 0.15s ease;--bs-accordion-border-color:var(--bs-border-color);--bs-accordion-border-width:var(--bs-border-width);--bs-accordion-border-radius:var(--bs-border-radius);--bs-accordion-inner-border-radius:calc(var(--bs-border-radius) - (var(--bs-border-width)));--bs-accordion-btn-padding-x:1.25rem;--bs-accordion-btn-padding-y:1rem;--bs-accordion-btn-color:var(--bs-body-color);--bs-accordion-btn-bg:var(--bs-accordion-bg);--bs-accordion-btn-icon:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='%23212529' stroke-linecap='round' stroke-linejoin='round'%3e%3cpath d='M2 5L8 11L14 5'/%3e%3c/svg%3e");--bs-accordion-btn-icon-width:1.25rem;--bs-accordion-btn-icon-transform:rotate(-180deg);--bs-accordion-btn-icon-transition:transform 0.2s ease-in-out;--bs-accordion-btn-active-icon:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='%23052c65' stroke-linecap='round' stroke-linejoin='round'%3e%3cpath d='M2 5L8 11L14 5'/%3e%3c/svg%3e");--bs-accordion-btn-focus-box-shadow:0 0 0 0.25rem rgba(13, 110, 253, 0.25);--bs-accordion-body-padding-x:1.25rem;--bs-accordion-body-padding-y:1rem;--bs-accordion-active-color:var(--bs-primary-text-emphasis);--bs-accordion-active-bg:var(--bs-primary-bg-subtle)}.accordion-button{position:relative;display:flex;align-items:center;width:100%;padding:var(--bs-accordion-btn-padding-y) var(--bs-accordion-btn-padding-x);font-size:1rem;color:var(--bs-accordion-btn-color);text-align:left;background-color:var(--bs-accordion-btn-bg);border:0;border-radius:0;overflow-anchor:none;transition:var(--bs-accordion-transition)}@media (prefers-reduced-motion:reduce){.accordion-button{transition:none}}.accordion-button:not(.collapsed){color:var(--bs-accordion-active-color);background-color:var(--bs-accordion-active-bg);box-shadow:inset 0 calc(-1 * var(--bs-accordion-border-width)) 0 var(--bs-accordion-border-color)}.accordion-button:not(.collapsed)::after{background-image:var(--bs-accordion-btn-active-icon);transform:var(--bs-accordion-btn-icon-transform)}.accordion-button::after{flex-shrink:0;width:var(--bs-accordion-btn-icon-width);height:var(--bs-accordion-btn-icon-width);margin-left:auto;content:"";background-image:var(--bs-accordion-btn-icon);background-repeat:no-repeat;background-size:var(--bs-accordion-btn-icon-width);transition:var(--bs-accordion-btn-icon-transition)}@media (prefers-reduced-motion:reduce){.accordion-button::after{transition:none}}.accordion-button:hover{z-index:2}.accordion-button:focus{z-index:3;outline:0;box-shadow:var(--bs-accordion-btn-focus-box-shadow)}.accordion-header{margin-bottom:0}.accordion-item{color:var(--bs-accordion-color);background-color:var(--bs-accordion-bg);border:var(--bs-accordion-border-width) solid var(--bs-accordion-border-color)}.accordion-item:first-of-type{border-top-left-radius:var(--bs-accordion-border-radius);border-top-right-radius:var(--bs-accordion-border-radius)}.accordion-item:first-of-type>.accordion-header .accordion-button{border-top-left-radius:var(--bs-accordion-inner-border-radius);border-top-right-radius:var(--bs-accordion-inner-border-radius)}.accordion-item:not(:first-of-type){border-top:0}.accordion-item:last-of-type{border-bottom-right-radius:var(--bs-accordion-border-radius);border-bottom-left-radius:var(--bs-accordion-border-radius)}.accordion-item:last-of-type>.accordion-header .accordion-button.collapsed{border-bottom-right-radius:var(--bs-accordion-inner-border-radius);border-bottom-left-radius:var(--bs-accordion-inner-border-radius)}.accordion-item:last-of-type>.accordion-collapse{border-bottom-right-radius:var(--bs-accordion-border-radius);border-bottom-left-radius:var(--bs-accordion-border-radius)}.accordion-body{padding:var(--bs-accordion-body-padding-y) var(--bs-accordion-body-padding-x)}.accordion-flush>.accordion-item{border-right:0;border-left:0;border-radius:0}.accordion-flush>.accordion-item:first-child{border-top:0}.accordion-flush>.accordion-item:last-child{border-bottom:0}.accordion-flush>.accordion-item>.accordion-header .accordion-button,.accordion-flush>.accordion-item>.accordion-header .accordion-button.collapsed{border-radius:0}.accordion-flush>.accordion-item>.accordion-collapse{border-radius:0}[data-bs-theme=dark] .accordion-button::after{--bs-accordion-btn-icon:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236ea8fe'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");--bs-accordion-btn-active-icon:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236ea8fe'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e")}.breadcrumb{--bs-breadcrumb-padding-x:0;--bs-breadcrumb-padding-y:0;--bs-breadcrumb-margin-bottom:1rem;--bs-breadcrumb-bg: ;--bs-breadcrumb-border-radius: ;--bs-breadcrumb-divider-color:var(--bs-secondary-color);--bs-breadcrumb-item-padding-x:0.5rem;--bs-breadcrumb-item-active-color:var(--bs-secondary-color);display:flex;flex-wrap:wrap;padding:var(--bs-breadcrumb-padding-y) var(--bs-breadcrumb-padding-x);margin-bottom:var(--bs-breadcrumb-margin-bottom);font-size:var(--bs-breadcrumb-font-size);list-style:none;background-color:var(--bs-breadcrumb-bg);border-radius:var(--bs-breadcrumb-border-radius)}.breadcrumb-item+.breadcrumb-item{padding-left:var(--bs-breadcrumb-item-padding-x)}.breadcrumb-item+.breadcrumb-item::before{float:left;padding-right:var(--bs-breadcrumb-item-padding-x);color:var(--bs-breadcrumb-divider-color);content:var(--bs-breadcrumb-divider, "/")}.breadcrumb-item.active{color:var(--bs-breadcrumb-item-active-color)}.pagination{--bs-pagination-padding-x:0.75rem;--bs-pagination-padding-y:0.375rem;--bs-pagination-font-size:1rem;--bs-pagination-color:var(--bs-link-color);--bs-pagination-bg:var(--bs-body-bg);--bs-pagination-border-width:var(--bs-border-width);--bs-pagination-border-color:var(--bs-border-color);--bs-pagination-border-radius:var(--bs-border-radius);--bs-pagination-hover-color:var(--bs-link-hover-color);--bs-pagination-hover-bg:var(--bs-tertiary-bg);--bs-pagination-hover-border-color:var(--bs-border-color);--bs-pagination-focus-color:var(--bs-link-hover-color);--bs-pagination-focus-bg:var(--bs-secondary-bg);--bs-pagination-focus-box-shadow:0 0 0 0.25rem rgba(13, 110, 253, 0.25);--bs-pagination-active-color:#fff;--bs-pagination-active-bg:#0d6efd;--bs-pagination-active-border-color:#0d6efd;--bs-pagination-disabled-color:var(--bs-secondary-color);--bs-pagination-disabled-bg:var(--bs-secondary-bg);--bs-pagination-disabled-border-color:var(--bs-border-color);display:flex;padding-left:0;list-style:none}.page-link{position:relative;display:block;padding:var(--bs-pagination-padding-y) var(--bs-pagination-padding-x);font-size:var(--bs-pagination-font-size);color:var(--bs-pagination-color);text-decoration:none;background-color:var(--bs-pagination-bg);border:var(--bs-pagination-border-width) solid var(--bs-pagination-border-color);transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}@media (prefers-reduced-motion:reduce){.page-link{transition:none}}.page-link:hover{z-index:2;color:var(--bs-pagination-hover-color);background-color:var(--bs-pagination-hover-bg);border-color:var(--bs-pagination-hover-border-color)}.page-link:focus{z-index:3;color:var(--bs-pagination-focus-color);background-color:var(--bs-pagination-focus-bg);outline:0;box-shadow:var(--bs-pagination-focus-box-shadow)}.active>.page-link,.page-link.active{z-index:3;color:var(--bs-pagination-active-color);background-color:var(--bs-pagination-active-bg);border-color:var(--bs-pagination-active-border-color)}.disabled>.page-link,.page-link.disabled{color:var(--bs-pagination-disabled-color);pointer-events:none;background-color:var(--bs-pagination-disabled-bg);border-color:var(--bs-pagination-disabled-border-color)}.page-item:not(:first-child) .page-link{margin-left:calc(var(--bs-border-width) * -1)}.page-item:first-child .page-link{border-top-left-radius:var(--bs-pagination-border-radius);border-bottom-left-radius:var(--bs-pagination-border-radius)}.page-item:last-child .page-link{border-top-right-radius:var(--bs-pagination-border-radius);border-bottom-right-radius:var(--bs-pagination-border-radius)}.pagination-lg{--bs-pagination-padding-x:1.5rem;--bs-pagination-padding-y:0.75rem;--bs-pagination-font-size:1.25rem;--bs-pagination-border-radius:var(--bs-border-radius-lg)}.pagination-sm{--bs-pagination-padding-x:0.5rem;--bs-pagination-padding-y:0.25rem;--bs-pagination-font-size:0.875rem;--bs-pagination-border-radius:var(--bs-border-radius-sm)}.badge{--bs-badge-padding-x:0.65em;--bs-badge-padding-y:0.35em;--bs-badge-font-size:0.75em;--bs-badge-font-weight:700;--bs-badge-color:#fff;--bs-badge-border-radius:var(--bs-border-radius);display:inline-block;padding:var(--bs-badge-padding-y) var(--bs-badge-padding-x);font-size:var(--bs-badge-font-size);font-weight:var(--bs-badge-font-weight);line-height:1;color:var(--bs-badge-color);text-align:center;white-space:nowrap;vertical-align:baseline;border-radius:var(--bs-badge-border-radius)}.badge:empty{display:none}.btn .badge{position:relative;top:-1px}.alert{--bs-alert-bg:transparent;--bs-alert-padding-x:1rem;--bs-alert-padding-y:1rem;--bs-alert-margin-bottom:1rem;--bs-alert-color:inherit;--bs-alert-border-color:transparent;--bs-alert-border:var(--bs-border-width) solid var(--bs-alert-border-color);--bs-alert-border-radius:var(--bs-border-radius);--bs-alert-link-color:inherit;position:relative;padding:var(--bs-alert-padding-y) var(--bs-alert-padding-x);margin-bottom:var(--bs-alert-margin-bottom);color:var(--bs-alert-color);background-color:var(--bs-alert-bg);border:var(--bs-alert-border);border-radius:var(--bs-alert-border-radius)}.alert-heading{color:inherit}.alert-link{font-weight:700;color:var(--bs-alert-link-color)}.alert-dismissible{padding-right:3rem}.alert-dismissible .btn-close{position:absolute;top:0;right:0;z-index:2;padding:1.25rem 1rem}.alert-primary{--bs-alert-color:var(--bs-primary-text-emphasis);--bs-alert-bg:var(--bs-primary-bg-subtle);--bs-alert-border-color:var(--bs-primary-border-subtle);--bs-alert-link-color:var(--bs-primary-text-emphasis)}.alert-secondary{--bs-alert-color:var(--bs-secondary-text-emphasis);--bs-alert-bg:var(--bs-secondary-bg-subtle);--bs-alert-border-color:var(--bs-secondary-border-subtle);--bs-alert-link-color:var(--bs-secondary-text-emphasis)}.alert-success{--bs-alert-color:var(--bs-success-text-emphasis);--bs-alert-bg:var(--bs-success-bg-subtle);--bs-alert-border-color:var(--bs-success-border-subtle);--bs-alert-link-color:var(--bs-success-text-emphasis)}.alert-info{--bs-alert-color:var(--bs-info-text-emphasis);--bs-alert-bg:var(--bs-info-bg-subtle);--bs-alert-border-color:var(--bs-info-border-subtle);--bs-alert-link-color:var(--bs-info-text-emphasis)}.alert-warning{--bs-alert-color:var(--bs-warning-text-emphasis);--bs-alert-bg:var(--bs-warning-bg-subtle);--bs-alert-border-color:var(--bs-warning-border-subtle);--bs-alert-link-color:var(--bs-warning-text-emphasis)}.alert-danger{--bs-alert-color:var(--bs-danger-text-emphasis);--bs-alert-bg:var(--bs-danger-bg-subtle);--bs-alert-border-color:var(--bs-danger-border-subtle);--bs-alert-link-color:var(--bs-danger-text-emphasis)}.alert-light{--bs-alert-color:var(--bs-light-text-emphasis);--bs-alert-bg:var(--bs-light-bg-subtle);--bs-alert-border-color:var(--bs-light-border-subtle);--bs-alert-link-color:var(--bs-light-text-emphasis)}.alert-dark{--bs-alert-color:var(--bs-dark-text-emphasis);--bs-alert-bg:var(--bs-dark-bg-subtle);--bs-alert-border-color:var(--bs-dark-border-subtle);--bs-alert-link-color:var(--bs-dark-text-emphasis)}@keyframes progress-bar-stripes{0%{background-position-x:1rem}}.progress,.progress-stacked{--bs-progress-height:1rem;--bs-progress-font-size:0.75rem;--bs-progress-bg:var(--bs-secondary-bg);--bs-progress-border-radius:var(--bs-border-radius);--bs-progress-box-shadow:var(--bs-box-shadow-inset);--bs-progress-bar-color:#fff;--bs-progress-bar-bg:#0d6efd;--bs-progress-bar-transition:width 0.6s ease;display:flex;height:var(--bs-progress-height);overflow:hidden;font-size:var(--bs-progress-font-size);background-color:var(--bs-progress-bg);border-radius:var(--bs-progress-border-radius)}.progress-bar{display:flex;flex-direction:column;justify-content:center;overflow:hidden;color:var(--bs-progress-bar-color);text-align:center;white-space:nowrap;background-color:var(--bs-progress-bar-bg);transition:var(--bs-progress-bar-transition)}@media (prefers-reduced-motion:reduce){.progress-bar{transition:none}}.progress-bar-striped{background-image:linear-gradient(45deg,rgba(255,255,255,.15) 25%,transparent 25%,transparent 50%,rgba(255,255,255,.15) 50%,rgba(255,255,255,.15) 75%,transparent 75%,transparent);background-size:var(--bs-progress-height) var(--bs-progress-height)}.progress-stacked>.progress{overflow:visible}.progress-stacked>.progress>.progress-bar{width:100%}.progress-bar-animated{animation:1s linear infinite progress-bar-stripes}@media (prefers-reduced-motion:reduce){.progress-bar-animated{animation:none}}.list-group{--bs-list-group-color:var(--bs-body-color);--bs-list-group-bg:var(--bs-body-bg);--bs-list-group-border-color:var(--bs-border-color);--bs-list-group-border-width:var(--bs-border-width);--bs-list-group-border-radius:var(--bs-border-radius);--bs-list-group-item-padding-x:1rem;--bs-list-group-item-padding-y:0.5rem;--bs-list-group-action-color:var(--bs-secondary-color);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-tertiary-bg);--bs-list-group-action-active-color:var(--bs-body-color);--bs-list-group-action-active-bg:var(--bs-secondary-bg);--bs-list-group-disabled-color:var(--bs-secondary-color);--bs-list-group-disabled-bg:var(--bs-body-bg);--bs-list-group-active-color:#fff;--bs-list-group-active-bg:#0d6efd;--bs-list-group-active-border-color:#0d6efd;display:flex;flex-direction:column;padding-left:0;margin-bottom:0;border-radius:var(--bs-list-group-border-radius)}.list-group-numbered{list-style-type:none;counter-reset:section}.list-group-numbered>.list-group-item::before{content:counters(section, ".") ". ";counter-increment:section}.list-group-item-action{width:100%;color:var(--bs-list-group-action-color);text-align:inherit}.list-group-item-action:focus,.list-group-item-action:hover{z-index:1;color:var(--bs-list-group-action-hover-color);text-decoration:none;background-color:var(--bs-list-group-action-hover-bg)}.list-group-item-action:active{color:var(--bs-list-group-action-active-color);background-color:var(--bs-list-group-action-active-bg)}.list-group-item{position:relative;display:block;padding:var(--bs-list-group-item-padding-y) var(--bs-list-group-item-padding-x);color:var(--bs-list-group-color);text-decoration:none;background-color:var(--bs-list-group-bg);border:var(--bs-list-group-border-width) solid var(--bs-list-group-border-color)}.list-group-item:first-child{border-top-left-radius:inherit;border-top-right-radius:inherit}.list-group-item:last-child{border-bottom-right-radius:inherit;border-bottom-left-radius:inherit}.list-group-item.disabled,.list-group-item:disabled{color:var(--bs-list-group-disabled-color);pointer-events:none;background-color:var(--bs-list-group-disabled-bg)}.list-group-item.active{z-index:2;color:var(--bs-list-group-active-color);background-color:var(--bs-list-group-active-bg);border-color:var(--bs-list-group-active-border-color)}.list-group-item+.list-group-item{border-top-width:0}.list-group-item+.list-group-item.active{margin-top:calc(-1 * var(--bs-list-group-border-width));border-top-width:var(--bs-list-group-border-width)}.list-group-horizontal{flex-direction:row}.list-group-horizontal>.list-group-item:first-child:not(:last-child){border-bottom-left-radius:var(--bs-list-group-border-radius);border-top-right-radius:0}.list-group-horizontal>.list-group-item:last-child:not(:first-child){border-top-right-radius:var(--bs-list-group-border-radius);border-bottom-left-radius:0}.list-group-horizontal>.list-group-item.active{margin-top:0}.list-group-horizontal>.list-group-item+.list-group-item{border-top-width:var(--bs-list-group-border-width);border-left-width:0}.list-group-horizontal>.list-group-item+.list-group-item.active{margin-left:calc(-1 * var(--bs-list-group-border-width));border-left-width:var(--bs-list-group-border-width)}@media (min-width:576px){.list-group-horizontal-sm{flex-direction:row}.list-group-horizontal-sm>.list-group-item:first-child:not(:last-child){border-bottom-left-radius:var(--bs-list-group-border-radius);border-top-right-radius:0}.list-group-horizontal-sm>.list-group-item:last-child:not(:first-child){border-top-right-radius:var(--bs-list-group-border-radius);border-bottom-left-radius:0}.list-group-horizontal-sm>.list-group-item.active{margin-top:0}.list-group-horizontal-sm>.list-group-item+.list-group-item{border-top-width:var(--bs-list-group-border-width);border-left-width:0}.list-group-horizontal-sm>.list-group-item+.list-group-item.active{margin-left:calc(-1 * var(--bs-list-group-border-width));border-left-width:var(--bs-list-group-border-width)}}@media (min-width:768px){.list-group-horizontal-md{flex-direction:row}.list-group-horizontal-md>.list-group-item:first-child:not(:last-child){border-bottom-left-radius:var(--bs-list-group-border-radius);border-top-right-radius:0}.list-group-horizontal-md>.list-group-item:last-child:not(:first-child){border-top-right-radius:var(--bs-list-group-border-radius);border-bottom-left-radius:0}.list-group-horizontal-md>.list-group-item.active{margin-top:0}.list-group-horizontal-md>.list-group-item+.list-group-item{border-top-width:var(--bs-list-group-border-width);border-left-width:0}.list-group-horizontal-md>.list-group-item+.list-group-item.active{margin-left:calc(-1 * var(--bs-list-group-border-width));border-left-width:var(--bs-list-group-border-width)}}@media (min-width:992px){.list-group-horizontal-lg{flex-direction:row}.list-group-horizontal-lg>.list-group-item:first-child:not(:last-child){border-bottom-left-radius:var(--bs-list-group-border-radius);border-top-right-radius:0}.list-group-horizontal-lg>.list-group-item:last-child:not(:first-child){border-top-right-radius:var(--bs-list-group-border-radius);border-bottom-left-radius:0}.list-group-horizontal-lg>.list-group-item.active{margin-top:0}.list-group-horizontal-lg>.list-group-item+.list-group-item{border-top-width:var(--bs-list-group-border-width);border-left-width:0}.list-group-horizontal-lg>.list-group-item+.list-group-item.active{margin-left:calc(-1 * var(--bs-list-group-border-width));border-left-width:var(--bs-list-group-border-width)}}@media (min-width:1200px){.list-group-horizontal-xl{flex-direction:row}.list-group-horizontal-xl>.list-group-item:first-child:not(:last-child){border-bottom-left-radius:var(--bs-list-group-border-radius);border-top-right-radius:0}.list-group-horizontal-xl>.list-group-item:last-child:not(:first-child){border-top-right-radius:var(--bs-list-group-border-radius);border-bottom-left-radius:0}.list-group-horizontal-xl>.list-group-item.active{margin-top:0}.list-group-horizontal-xl>.list-group-item+.list-group-item{border-top-width:var(--bs-list-group-border-width);border-left-width:0}.list-group-horizontal-xl>.list-group-item+.list-group-item.active{margin-left:calc(-1 * var(--bs-list-group-border-width));border-left-width:var(--bs-list-group-border-width)}}@media (min-width:1400px){.list-group-horizontal-xxl{flex-direction:row}.list-group-horizontal-xxl>.list-group-item:first-child:not(:last-child){border-bottom-left-radius:var(--bs-list-group-border-radius);border-top-right-radius:0}.list-group-horizontal-xxl>.list-group-item:last-child:not(:first-child){border-top-right-radius:var(--bs-list-group-border-radius);border-bottom-left-radius:0}.list-group-horizontal-xxl>.list-group-item.active{margin-top:0}.list-group-horizontal-xxl>.list-group-item+.list-group-item{border-top-width:var(--bs-list-group-border-width);border-left-width:0}.list-group-horizontal-xxl>.list-group-item+.list-group-item.active{margin-left:calc(-1 * var(--bs-list-group-border-width));border-left-width:var(--bs-list-group-border-width)}}.list-group-flush{border-radius:0}.list-group-flush>.list-group-item{border-width:0 0 var(--bs-list-group-border-width)}.list-group-flush>.list-group-item:last-child{border-bottom-width:0}.list-group-item-primary{--bs-list-group-color:var(--bs-primary-text-emphasis);--bs-list-group-bg:var(--bs-primary-bg-subtle);--bs-list-group-border-color:var(--bs-primary-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-primary-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-primary-border-subtle);--bs-list-group-active-color:var(--bs-primary-bg-subtle);--bs-list-group-active-bg:var(--bs-primary-text-emphasis);--bs-list-group-active-border-color:var(--bs-primary-text-emphasis)}.list-group-item-secondary{--bs-list-group-color:var(--bs-secondary-text-emphasis);--bs-list-group-bg:var(--bs-secondary-bg-subtle);--bs-list-group-border-color:var(--bs-secondary-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-secondary-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-secondary-border-subtle);--bs-list-group-active-color:var(--bs-secondary-bg-subtle);--bs-list-group-active-bg:var(--bs-secondary-text-emphasis);--bs-list-group-active-border-color:var(--bs-secondary-text-emphasis)}.list-group-item-success{--bs-list-group-color:var(--bs-success-text-emphasis);--bs-list-group-bg:var(--bs-success-bg-subtle);--bs-list-group-border-color:var(--bs-success-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-success-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-success-border-subtle);--bs-list-group-active-color:var(--bs-success-bg-subtle);--bs-list-group-active-bg:var(--bs-success-text-emphasis);--bs-list-group-active-border-color:var(--bs-success-text-emphasis)}.list-group-item-info{--bs-list-group-color:var(--bs-info-text-emphasis);--bs-list-group-bg:var(--bs-info-bg-subtle);--bs-list-group-border-color:var(--bs-info-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-info-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-info-border-subtle);--bs-list-group-active-color:var(--bs-info-bg-subtle);--bs-list-group-active-bg:var(--bs-info-text-emphasis);--bs-list-group-active-border-color:var(--bs-info-text-emphasis)}.list-group-item-warning{--bs-list-group-color:var(--bs-warning-text-emphasis);--bs-list-group-bg:var(--bs-warning-bg-subtle);--bs-list-group-border-color:var(--bs-warning-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-warning-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-warning-border-subtle);--bs-list-group-active-color:var(--bs-warning-bg-subtle);--bs-list-group-active-bg:var(--bs-warning-text-emphasis);--bs-list-group-active-border-color:var(--bs-warning-text-emphasis)}.list-group-item-danger{--bs-list-group-color:var(--bs-danger-text-emphasis);--bs-list-group-bg:var(--bs-danger-bg-subtle);--bs-list-group-border-color:var(--bs-danger-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-danger-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-danger-border-subtle);--bs-list-group-active-color:var(--bs-danger-bg-subtle);--bs-list-group-active-bg:var(--bs-danger-text-emphasis);--bs-list-group-active-border-color:var(--bs-danger-text-emphasis)}.list-group-item-light{--bs-list-group-color:var(--bs-light-text-emphasis);--bs-list-group-bg:var(--bs-light-bg-subtle);--bs-list-group-border-color:var(--bs-light-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-light-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-light-border-subtle);--bs-list-group-active-color:var(--bs-light-bg-subtle);--bs-list-group-active-bg:var(--bs-light-text-emphasis);--bs-list-group-active-border-color:var(--bs-light-text-emphasis)}.list-group-item-dark{--bs-list-group-color:var(--bs-dark-text-emphasis);--bs-list-group-bg:var(--bs-dark-bg-subtle);--bs-list-group-border-color:var(--bs-dark-border-subtle);--bs-list-group-action-hover-color:var(--bs-emphasis-color);--bs-list-group-action-hover-bg:var(--bs-dark-border-subtle);--bs-list-group-action-active-color:var(--bs-emphasis-color);--bs-list-group-action-active-bg:var(--bs-dark-border-subtle);--bs-list-group-active-color:var(--bs-dark-bg-subtle);--bs-list-group-active-bg:var(--bs-dark-text-emphasis);--bs-list-group-active-border-color:var(--bs-dark-text-emphasis)}.btn-close{--bs-btn-close-color:#000;--bs-btn-close-bg:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e");--bs-btn-close-opacity:0.5;--bs-btn-close-hover-opacity:0.75;--bs-btn-close-focus-shadow:0 0 0 0.25rem rgba(13, 110, 253, 0.25);--bs-btn-close-focus-opacity:1;--bs-btn-close-disabled-opacity:0.25;--bs-btn-close-white-filter:invert(1) grayscale(100%) brightness(200%);box-sizing:content-box;width:1em;height:1em;padding:.25em .25em;color:var(--bs-btn-close-color);background:transparent var(--bs-btn-close-bg) center/1em auto no-repeat;border:0;border-radius:.375rem;opacity:var(--bs-btn-close-opacity)}.btn-close:hover{color:var(--bs-btn-close-color);text-decoration:none;opacity:var(--bs-btn-close-hover-opacity)}.btn-close:focus{outline:0;box-shadow:var(--bs-btn-close-focus-shadow);opacity:var(--bs-btn-close-focus-opacity)}.btn-close.disabled,.btn-close:disabled{pointer-events:none;-webkit-user-select:none;-moz-user-select:none;user-select:none;opacity:var(--bs-btn-close-disabled-opacity)}.btn-close-white{filter:var(--bs-btn-close-white-filter)}[data-bs-theme=dark] .btn-close{filter:var(--bs-btn-close-white-filter)}.toast{--bs-toast-zindex:1090;--bs-toast-padding-x:0.75rem;--bs-toast-padding-y:0.5rem;--bs-toast-spacing:1.5rem;--bs-toast-max-width:350px;--bs-toast-font-size:0.875rem;--bs-toast-color: ;--bs-toast-bg:rgba(var(--bs-body-bg-rgb), 0.85);--bs-toast-border-width:var(--bs-border-width);--bs-toast-border-color:var(--bs-border-color-translucent);--bs-toast-border-radius:var(--bs-border-radius);--bs-toast-box-shadow:var(--bs-box-shadow);--bs-toast-header-color:var(--bs-secondary-color);--bs-toast-header-bg:rgba(var(--bs-body-bg-rgb), 0.85);--bs-toast-header-border-color:var(--bs-border-color-translucent);width:var(--bs-toast-max-width);max-width:100%;font-size:var(--bs-toast-font-size);color:var(--bs-toast-color);pointer-events:auto;background-color:var(--bs-toast-bg);background-clip:padding-box;border:var(--bs-toast-border-width) solid var(--bs-toast-border-color);box-shadow:var(--bs-toast-box-shadow);border-radius:var(--bs-toast-border-radius)}.toast.showing{opacity:0}.toast:not(.show){display:none}.toast-container{--bs-toast-zindex:1090;position:absolute;z-index:var(--bs-toast-zindex);width:-webkit-max-content;width:-moz-max-content;width:max-content;max-width:100%;pointer-events:none}.toast-container>:not(:last-child){margin-bottom:var(--bs-toast-spacing)}.toast-header{display:flex;align-items:center;padding:var(--bs-toast-padding-y) var(--bs-toast-padding-x);color:var(--bs-toast-header-color);background-color:var(--bs-toast-header-bg);background-clip:padding-box;border-bottom:var(--bs-toast-border-width) solid var(--bs-toast-header-border-color);border-top-left-radius:calc(var(--bs-toast-border-radius) - var(--bs-toast-border-width));border-top-right-radius:calc(var(--bs-toast-border-radius) - var(--bs-toast-border-width))}.toast-header .btn-close{margin-right:calc(-.5 * var(--bs-toast-padding-x));margin-left:var(--bs-toast-padding-x)}.toast-body{padding:var(--bs-toast-padding-x);word-wrap:break-word}.modal{--bs-modal-zindex:1055;--bs-modal-width:500px;--bs-modal-padding:1rem;--bs-modal-margin:0.5rem;--bs-modal-color: ;--bs-modal-bg:var(--bs-body-bg);--bs-modal-border-color:var(--bs-border-color-translucent);--bs-modal-border-width:var(--bs-border-width);--bs-modal-border-radius:var(--bs-border-radius-lg);--bs-modal-box-shadow:var(--bs-box-shadow-sm);--bs-modal-inner-border-radius:calc(var(--bs-border-radius-lg) - (var(--bs-border-width)));--bs-modal-header-padding-x:1rem;--bs-modal-header-padding-y:1rem;--bs-modal-header-padding:1rem 1rem;--bs-modal-header-border-color:var(--bs-border-color);--bs-modal-header-border-width:var(--bs-border-width);--bs-modal-title-line-height:1.5;--bs-modal-footer-gap:0.5rem;--bs-modal-footer-bg: ;--bs-modal-footer-border-color:var(--bs-border-color);--bs-modal-footer-border-width:var(--bs-border-width);position:fixed;top:0;left:0;z-index:var(--bs-modal-zindex);display:none;width:100%;height:100%;overflow-x:hidden;overflow-y:auto;outline:0}.modal-dialog{position:relative;width:auto;margin:var(--bs-modal-margin);pointer-events:none}.modal.fade .modal-dialog{transition:transform .3s ease-out;transform:translate(0,-50px)}@media (prefers-reduced-motion:reduce){.modal.fade .modal-dialog{transition:none}}.modal.show .modal-dialog{transform:none}.modal.modal-static .modal-dialog{transform:scale(1.02)}.modal-dialog-scrollable{height:calc(100% - var(--bs-modal-margin) * 2)}.modal-dialog-scrollable .modal-content{max-height:100%;overflow:hidden}.modal-dialog-scrollable .modal-body{overflow-y:auto}.modal-dialog-centered{display:flex;align-items:center;min-height:calc(100% - var(--bs-modal-margin) * 2)}.modal-content{position:relative;display:flex;flex-direction:column;width:100%;color:var(--bs-modal-color);pointer-events:auto;background-color:var(--bs-modal-bg);background-clip:padding-box;border:var(--bs-modal-border-width) solid var(--bs-modal-border-color);border-radius:var(--bs-modal-border-radius);outline:0}.modal-backdrop{--bs-backdrop-zindex:1050;--bs-backdrop-bg:#000;--bs-backdrop-opacity:0.5;position:fixed;top:0;left:0;z-index:var(--bs-backdrop-zindex);width:100vw;height:100vh;background-color:var(--bs-backdrop-bg)}.modal-backdrop.fade{opacity:0}.modal-backdrop.show{opacity:var(--bs-backdrop-opacity)}.modal-header{display:flex;flex-shrink:0;align-items:center;padding:var(--bs-modal-header-padding);border-bottom:var(--bs-modal-header-border-width) solid var(--bs-modal-header-border-color);border-top-left-radius:var(--bs-modal-inner-border-radius);border-top-right-radius:var(--bs-modal-inner-border-radius)}.modal-header .btn-close{padding:calc(var(--bs-modal-header-padding-y) * .5) calc(var(--bs-modal-header-padding-x) * .5);margin:calc(-.5 * var(--bs-modal-header-padding-y)) calc(-.5 * var(--bs-modal-header-padding-x)) calc(-.5 * var(--bs-modal-header-padding-y)) auto}.modal-title{margin-bottom:0;line-height:var(--bs-modal-title-line-height)}.modal-body{position:relative;flex:1 1 auto;padding:var(--bs-modal-padding)}.modal-footer{display:flex;flex-shrink:0;flex-wrap:wrap;align-items:center;justify-content:flex-end;padding:calc(var(--bs-modal-padding) - var(--bs-modal-footer-gap) * .5);background-color:var(--bs-modal-footer-bg);border-top:var(--bs-modal-footer-border-width) solid var(--bs-modal-footer-border-color);border-bottom-right-radius:var(--bs-modal-inner-border-radius);border-bottom-left-radius:var(--bs-modal-inner-border-radius)}.modal-footer>*{margin:calc(var(--bs-modal-footer-gap) * .5)}@media (min-width:576px){.modal{--bs-modal-margin:1.75rem;--bs-modal-box-shadow:var(--bs-box-shadow)}.modal-dialog{max-width:var(--bs-modal-width);margin-right:auto;margin-left:auto}.modal-sm{--bs-modal-width:300px}}@media (min-width:992px){.modal-lg,.modal-xl{--bs-modal-width:800px}}@media (min-width:1200px){.modal-xl{--bs-modal-width:1140px}}.modal-fullscreen{width:100vw;max-width:none;height:100%;margin:0}.modal-fullscreen .modal-content{height:100%;border:0;border-radius:0}.modal-fullscreen .modal-footer,.modal-fullscreen .modal-header{border-radius:0}.modal-fullscreen .modal-body{overflow-y:auto}@media (max-width:575.98px){.modal-fullscreen-sm-down{width:100vw;max-width:none;height:100%;margin:0}.modal-fullscreen-sm-down .modal-content{height:100%;border:0;border-radius:0}.modal-fullscreen-sm-down .modal-footer,.modal-fullscreen-sm-down .modal-header{border-radius:0}.modal-fullscreen-sm-down .modal-body{overflow-y:auto}}@media (max-width:767.98px){.modal-fullscreen-md-down{width:100vw;max-width:none;height:100%;margin:0}.modal-fullscreen-md-down .modal-content{height:100%;border:0;border-radius:0}.modal-fullscreen-md-down .modal-footer,.modal-fullscreen-md-down .modal-header{border-radius:0}.modal-fullscreen-md-down .modal-body{overflow-y:auto}}@media (max-width:991.98px){.modal-fullscreen-lg-down{width:100vw;max-width:none;height:100%;margin:0}.modal-fullscreen-lg-down .modal-content{height:100%;border:0;border-radius:0}.modal-fullscreen-lg-down .modal-footer,.modal-fullscreen-lg-down .modal-header{border-radius:0}.modal-fullscreen-lg-down .modal-body{overflow-y:auto}}@media (max-width:1199.98px){.modal-fullscreen-xl-down{width:100vw;max-width:none;height:100%;margin:0}.modal-fullscreen-xl-down .modal-content{height:100%;border:0;border-radius:0}.modal-fullscreen-xl-down .modal-footer,.modal-fullscreen-xl-down .modal-header{border-radius:0}.modal-fullscreen-xl-down .modal-body{overflow-y:auto}}@media (max-width:1399.98px){.modal-fullscreen-xxl-down{width:100vw;max-width:none;height:100%;margin:0}.modal-fullscreen-xxl-down .modal-content{height:100%;border:0;border-radius:0}.modal-fullscreen-xxl-down .modal-footer,.modal-fullscreen-xxl-down .modal-header{border-radius:0}.modal-fullscreen-xxl-down .modal-body{overflow-y:auto}}.tooltip{--bs-tooltip-zindex:1080;--bs-tooltip-max-width:200px;--bs-tooltip-padding-x:0.5rem;--bs-tooltip-padding-y:0.25rem;--bs-tooltip-margin: ;--bs-tooltip-font-size:0.875rem;--bs-tooltip-color:var(--bs-body-bg);--bs-tooltip-bg:var(--bs-emphasis-color);--bs-tooltip-border-radius:var(--bs-border-radius);--bs-tooltip-opacity:0.9;--bs-tooltip-arrow-width:0.8rem;--bs-tooltip-arrow-height:0.4rem;z-index:var(--bs-tooltip-zindex);display:block;margin:var(--bs-tooltip-margin);font-family:var(--bs-font-sans-serif);font-style:normal;font-weight:400;line-height:1.5;text-align:left;text-align:start;text-decoration:none;text-shadow:none;text-transform:none;letter-spacing:normal;word-break:normal;white-space:normal;word-spacing:normal;line-break:auto;font-size:var(--bs-tooltip-font-size);word-wrap:break-word;opacity:0}.tooltip.show{opacity:var(--bs-tooltip-opacity)}.tooltip .tooltip-arrow{display:block;width:var(--bs-tooltip-arrow-width);height:var(--bs-tooltip-arrow-height)}.tooltip .tooltip-arrow::before{position:absolute;content:"";border-color:transparent;border-style:solid}.bs-tooltip-auto[data-popper-placement^=top] .tooltip-arrow,.bs-tooltip-top .tooltip-arrow{bottom:calc(-1 * var(--bs-tooltip-arrow-height))}.bs-tooltip-auto[data-popper-placement^=top] .tooltip-arrow::before,.bs-tooltip-top .tooltip-arrow::before{top:-1px;border-width:var(--bs-tooltip-arrow-height) calc(var(--bs-tooltip-arrow-width) * .5) 0;border-top-color:var(--bs-tooltip-bg)}.bs-tooltip-auto[data-popper-placement^=right] .tooltip-arrow,.bs-tooltip-end .tooltip-arrow{left:calc(-1 * var(--bs-tooltip-arrow-height));width:var(--bs-tooltip-arrow-height);height:var(--bs-tooltip-arrow-width)}.bs-tooltip-auto[data-popper-placement^=right] .tooltip-arrow::before,.bs-tooltip-end .tooltip-arrow::before{right:-1px;border-width:calc(var(--bs-tooltip-arrow-width) * .5) var(--bs-tooltip-arrow-height) calc(var(--bs-tooltip-arrow-width) * .5) 0;border-right-color:var(--bs-tooltip-bg)}.bs-tooltip-auto[data-popper-placement^=bottom] .tooltip-arrow,.bs-tooltip-bottom .tooltip-arrow{top:calc(-1 * var(--bs-tooltip-arrow-height))}.bs-tooltip-auto[data-popper-placement^=bottom] .tooltip-arrow::before,.bs-tooltip-bottom .tooltip-arrow::before{bottom:-1px;border-width:0 calc(var(--bs-tooltip-arrow-width) * .5) var(--bs-tooltip-arrow-height);border-bottom-color:var(--bs-tooltip-bg)}.bs-tooltip-auto[data-popper-placement^=left] .tooltip-arrow,.bs-tooltip-start .tooltip-arrow{right:calc(-1 * var(--bs-tooltip-arrow-height));width:var(--bs-tooltip-arrow-height);height:var(--bs-tooltip-arrow-width)}.bs-tooltip-auto[data-popper-placement^=left] .tooltip-arrow::before,.bs-tooltip-start .tooltip-arrow::before{left:-1px;border-width:calc(var(--bs-tooltip-arrow-width) * .5) 0 calc(var(--bs-tooltip-arrow-width) * .5) var(--bs-tooltip-arrow-height);border-left-color:var(--bs-tooltip-bg)}.tooltip-inner{max-width:var(--bs-tooltip-max-width);padding:var(--bs-tooltip-padding-y) var(--bs-tooltip-padding-x);color:var(--bs-tooltip-color);text-align:center;background-color:var(--bs-tooltip-bg);border-radius:var(--bs-tooltip-border-radius)}.popover{--bs-popover-zindex:1070;--bs-popover-max-width:276px;--bs-popover-font-size:0.875rem;--bs-popover-bg:var(--bs-body-bg);--bs-popover-border-width:var(--bs-border-width);--bs-popover-border-color:var(--bs-border-color-translucent);--bs-popover-border-radius:var(--bs-border-radius-lg);--bs-popover-inner-border-radius:calc(var(--bs-border-radius-lg) - var(--bs-border-width));--bs-popover-box-shadow:var(--bs-box-shadow);--bs-popover-header-padding-x:1rem;--bs-popover-header-padding-y:0.5rem;--bs-popover-header-font-size:1rem;--bs-popover-header-color:inherit;--bs-popover-header-bg:var(--bs-secondary-bg);--bs-popover-body-padding-x:1rem;--bs-popover-body-padding-y:1rem;--bs-popover-body-color:var(--bs-body-color);--bs-popover-arrow-width:1rem;--bs-popover-arrow-height:0.5rem;--bs-popover-arrow-border:var(--bs-popover-border-color);z-index:var(--bs-popover-zindex);display:block;max-width:var(--bs-popover-max-width);font-family:var(--bs-font-sans-serif);font-style:normal;font-weight:400;line-height:1.5;text-align:left;text-align:start;text-decoration:none;text-shadow:none;text-transform:none;letter-spacing:normal;word-break:normal;white-space:normal;word-spacing:normal;line-break:auto;font-size:var(--bs-popover-font-size);word-wrap:break-word;background-color:var(--bs-popover-bg);background-clip:padding-box;border:var(--bs-popover-border-width) solid var(--bs-popover-border-color);border-radius:var(--bs-popover-border-radius)}.popover .popover-arrow{display:block;width:var(--bs-popover-arrow-width);height:var(--bs-popover-arrow-height)}.popover .popover-arrow::after,.popover .popover-arrow::before{position:absolute;display:block;content:"";border-color:transparent;border-style:solid;border-width:0}.bs-popover-auto[data-popper-placement^=top]>.popover-arrow,.bs-popover-top>.popover-arrow{bottom:calc(-1 * (var(--bs-popover-arrow-height)) - var(--bs-popover-border-width))}.bs-popover-auto[data-popper-placement^=top]>.popover-arrow::after,.bs-popover-auto[data-popper-placement^=top]>.popover-arrow::before,.bs-popover-top>.popover-arrow::after,.bs-popover-top>.popover-arrow::before{border-width:var(--bs-popover-arrow-height) calc(var(--bs-popover-arrow-width) * .5) 0}.bs-popover-auto[data-popper-placement^=top]>.popover-arrow::before,.bs-popover-top>.popover-arrow::before{bottom:0;border-top-color:var(--bs-popover-arrow-border)}.bs-popover-auto[data-popper-placement^=top]>.popover-arrow::after,.bs-popover-top>.popover-arrow::after{bottom:var(--bs-popover-border-width);border-top-color:var(--bs-popover-bg)}.bs-popover-auto[data-popper-placement^=right]>.popover-arrow,.bs-popover-end>.popover-arrow{left:calc(-1 * (var(--bs-popover-arrow-height)) - var(--bs-popover-border-width));width:var(--bs-popover-arrow-height);height:var(--bs-popover-arrow-width)}.bs-popover-auto[data-popper-placement^=right]>.popover-arrow::after,.bs-popover-auto[data-popper-placement^=right]>.popover-arrow::before,.bs-popover-end>.popover-arrow::after,.bs-popover-end>.popover-arrow::before{border-width:calc(var(--bs-popover-arrow-width) * .5) var(--bs-popover-arrow-height) calc(var(--bs-popover-arrow-width) * .5) 0}.bs-popover-auto[data-popper-placement^=right]>.popover-arrow::before,.bs-popover-end>.popover-arrow::before{left:0;border-right-color:var(--bs-popover-arrow-border)}.bs-popover-auto[data-popper-placement^=right]>.popover-arrow::after,.bs-popover-end>.popover-arrow::after{left:var(--bs-popover-border-width);border-right-color:var(--bs-popover-bg)}.bs-popover-auto[data-popper-placement^=bottom]>.popover-arrow,.bs-popover-bottom>.popover-arrow{top:calc(-1 * (var(--bs-popover-arrow-height)) - var(--bs-popover-border-width))}.bs-popover-auto[data-popper-placement^=bottom]>.popover-arrow::after,.bs-popover-auto[data-popper-placement^=bottom]>.popover-arrow::before,.bs-popover-bottom>.popover-arrow::after,.bs-popover-bottom>.popover-arrow::before{border-width:0 calc(var(--bs-popover-arrow-width) * .5) var(--bs-popover-arrow-height)}.bs-popover-auto[data-popper-placement^=bottom]>.popover-arrow::before,.bs-popover-bottom>.popover-arrow::before{top:0;border-bottom-color:var(--bs-popover-arrow-border)}.bs-popover-auto[data-popper-placement^=bottom]>.popover-arrow::after,.bs-popover-bottom>.popover-arrow::after{top:var(--bs-popover-border-width);border-bottom-color:var(--bs-popover-bg)}.bs-popover-auto[data-popper-placement^=bottom] .popover-header::before,.bs-popover-bottom .popover-header::before{position:absolute;top:0;left:50%;display:block;width:var(--bs-popover-arrow-width);margin-left:calc(-.5 * var(--bs-popover-arrow-width));content:"";border-bottom:var(--bs-popover-border-width) solid var(--bs-popover-header-bg)}.bs-popover-auto[data-popper-placement^=left]>.popover-arrow,.bs-popover-start>.popover-arrow{right:calc(-1 * (var(--bs-popover-arrow-height)) - var(--bs-popover-border-width));width:var(--bs-popover-arrow-height);height:var(--bs-popover-arrow-width)}.bs-popover-auto[data-popper-placement^=left]>.popover-arrow::after,.bs-popover-auto[data-popper-placement^=left]>.popover-arrow::before,.bs-popover-start>.popover-arrow::after,.bs-popover-start>.popover-arrow::before{border-width:calc(var(--bs-popover-arrow-width) * .5) 0 calc(var(--bs-popover-arrow-width) * .5) var(--bs-popover-arrow-height)}.bs-popover-auto[data-popper-placement^=left]>.popover-arrow::before,.bs-popover-start>.popover-arrow::before{right:0;border-left-color:var(--bs-popover-arrow-border)}.bs-popover-auto[data-popper-placement^=left]>.popover-arrow::after,.bs-popover-start>.popover-arrow::after{right:var(--bs-popover-border-width);border-left-color:var(--bs-popover-bg)}.popover-header{padding:var(--bs-popover-header-padding-y) var(--bs-popover-header-padding-x);margin-bottom:0;font-size:var(--bs-popover-header-font-size);color:var(--bs-popover-header-color);background-color:var(--bs-popover-header-bg);border-bottom:var(--bs-popover-border-width) solid var(--bs-popover-border-color);border-top-left-radius:var(--bs-popover-inner-border-radius);border-top-right-radius:var(--bs-popover-inner-border-radius)}.popover-header:empty{display:none}.popover-body{padding:var(--bs-popover-body-padding-y) var(--bs-popover-body-padding-x);color:var(--bs-popover-body-color)}.carousel{position:relative}.carousel.pointer-event{touch-action:pan-y}.carousel-inner{position:relative;width:100%;overflow:hidden}.carousel-inner::after{display:block;clear:both;content:""}.carousel-item{position:relative;display:none;float:left;width:100%;margin-right:-100%;-webkit-backface-visibility:hidden;backface-visibility:hidden;transition:transform .6s ease-in-out}@media (prefers-reduced-motion:reduce){.carousel-item{transition:none}}.carousel-item-next,.carousel-item-prev,.carousel-item.active{display:block}.active.carousel-item-end,.carousel-item-next:not(.carousel-item-start){transform:translateX(100%)}.active.carousel-item-start,.carousel-item-prev:not(.carousel-item-end){transform:translateX(-100%)}.carousel-fade .carousel-item{opacity:0;transition-property:opacity;transform:none}.carousel-fade .carousel-item-next.carousel-item-start,.carousel-fade .carousel-item-prev.carousel-item-end,.carousel-fade .carousel-item.active{z-index:1;opacity:1}.carousel-fade .active.carousel-item-end,.carousel-fade .active.carousel-item-start{z-index:0;opacity:0;transition:opacity 0s .6s}@media (prefers-reduced-motion:reduce){.carousel-fade .active.carousel-item-end,.carousel-fade .active.carousel-item-start{transition:none}}.carousel-control-next,.carousel-control-prev{position:absolute;top:0;bottom:0;z-index:1;display:flex;align-items:center;justify-content:center;width:15%;padding:0;color:#fff;text-align:center;background:0 0;border:0;opacity:.5;transition:opacity .15s ease}@media (prefers-reduced-motion:reduce){.carousel-control-next,.carousel-control-prev{transition:none}}.carousel-control-next:focus,.carousel-control-next:hover,.carousel-control-prev:focus,.carousel-control-prev:hover{color:#fff;text-decoration:none;outline:0;opacity:.9}.carousel-control-prev{left:0}.carousel-control-next{right:0}.carousel-control-next-icon,.carousel-control-prev-icon{display:inline-block;width:2rem;height:2rem;background-repeat:no-repeat;background-position:50%;background-size:100% 100%}.carousel-control-prev-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z'/%3e%3c/svg%3e")}.carousel-control-next-icon{background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e")}.carousel-indicators{position:absolute;right:0;bottom:0;left:0;z-index:2;display:flex;justify-content:center;padding:0;margin-right:15%;margin-bottom:1rem;margin-left:15%}.carousel-indicators [data-bs-target]{box-sizing:content-box;flex:0 1 auto;width:30px;height:3px;padding:0;margin-right:3px;margin-left:3px;text-indent:-999px;cursor:pointer;background-color:#fff;background-clip:padding-box;border:0;border-top:10px solid transparent;border-bottom:10px solid transparent;opacity:.5;transition:opacity .6s ease}@media (prefers-reduced-motion:reduce){.carousel-indicators [data-bs-target]{transition:none}}.carousel-indicators .active{opacity:1}.carousel-caption{position:absolute;right:15%;bottom:1.25rem;left:15%;padding-top:1.25rem;padding-bottom:1.25rem;color:#fff;text-align:center}.carousel-dark .carousel-control-next-icon,.carousel-dark .carousel-control-prev-icon{filter:invert(1) grayscale(100)}.carousel-dark .carousel-indicators [data-bs-target]{background-color:#000}.carousel-dark .carousel-caption{color:#000}[data-bs-theme=dark] .carousel .carousel-control-next-icon,[data-bs-theme=dark] .carousel .carousel-control-prev-icon,[data-bs-theme=dark].carousel .carousel-control-next-icon,[data-bs-theme=dark].carousel .carousel-control-prev-icon{filter:invert(1) grayscale(100)}[data-bs-theme=dark] .carousel .carousel-indicators [data-bs-target],[data-bs-theme=dark].carousel .carousel-indicators [data-bs-target]{background-color:#000}[data-bs-theme=dark] .carousel .carousel-caption,[data-bs-theme=dark].carousel .carousel-caption{color:#000}.spinner-border,.spinner-grow{display:inline-block;width:var(--bs-spinner-width);height:var(--bs-spinner-height);vertical-align:var(--bs-spinner-vertical-align);border-radius:50%;animation:var(--bs-spinner-animation-speed) linear infinite var(--bs-spinner-animation-name)}@keyframes spinner-border{to{transform:rotate(360deg)}}.spinner-border{--bs-spinner-width:2rem;--bs-spinner-height:2rem;--bs-spinner-vertical-align:-0.125em;--bs-spinner-border-width:0.25em;--bs-spinner-animation-speed:0.75s;--bs-spinner-animation-name:spinner-border;border:var(--bs-spinner-border-width) solid currentcolor;border-right-color:transparent}.spinner-border-sm{--bs-spinner-width:1rem;--bs-spinner-height:1rem;--bs-spinner-border-width:0.2em}@keyframes spinner-grow{0%{transform:scale(0)}50%{opacity:1;transform:none}}.spinner-grow{--bs-spinner-width:2rem;--bs-spinner-height:2rem;--bs-spinner-vertical-align:-0.125em;--bs-spinner-animation-speed:0.75s;--bs-spinner-animation-name:spinner-grow;background-color:currentcolor;opacity:0}.spinner-grow-sm{--bs-spinner-width:1rem;--bs-spinner-height:1rem}@media (prefers-reduced-motion:reduce){.spinner-border,.spinner-grow{--bs-spinner-animation-speed:1.5s}}.offcanvas,.offcanvas-lg,.offcanvas-md,.offcanvas-sm,.offcanvas-xl,.offcanvas-xxl{--bs-offcanvas-zindex:1045;--bs-offcanvas-width:400px;--bs-offcanvas-height:30vh;--bs-offcanvas-padding-x:1rem;--bs-offcanvas-padding-y:1rem;--bs-offcanvas-color:var(--bs-body-color);--bs-offcanvas-bg:var(--bs-body-bg);--bs-offcanvas-border-width:var(--bs-border-width);--bs-offcanvas-border-color:var(--bs-border-color-translucent);--bs-offcanvas-box-shadow:var(--bs-box-shadow-sm);--bs-offcanvas-transition:transform 0.3s ease-in-out;--bs-offcanvas-title-line-height:1.5}@media (max-width:575.98px){.offcanvas-sm{position:fixed;bottom:0;z-index:var(--bs-offcanvas-zindex);display:flex;flex-direction:column;max-width:100%;color:var(--bs-offcanvas-color);visibility:hidden;background-color:var(--bs-offcanvas-bg);background-clip:padding-box;outline:0;transition:var(--bs-offcanvas-transition)}}@media (max-width:575.98px) and (prefers-reduced-motion:reduce){.offcanvas-sm{transition:none}}@media (max-width:575.98px){.offcanvas-sm.offcanvas-start{top:0;left:0;width:var(--bs-offcanvas-width);border-right:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(-100%)}.offcanvas-sm.offcanvas-end{top:0;right:0;width:var(--bs-offcanvas-width);border-left:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(100%)}.offcanvas-sm.offcanvas-top{top:0;right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-bottom:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(-100%)}.offcanvas-sm.offcanvas-bottom{right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-top:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(100%)}.offcanvas-sm.show:not(.hiding),.offcanvas-sm.showing{transform:none}.offcanvas-sm.hiding,.offcanvas-sm.show,.offcanvas-sm.showing{visibility:visible}}@media (min-width:576px){.offcanvas-sm{--bs-offcanvas-height:auto;--bs-offcanvas-border-width:0;background-color:transparent!important}.offcanvas-sm .offcanvas-header{display:none}.offcanvas-sm .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible;background-color:transparent!important}}@media (max-width:767.98px){.offcanvas-md{position:fixed;bottom:0;z-index:var(--bs-offcanvas-zindex);display:flex;flex-direction:column;max-width:100%;color:var(--bs-offcanvas-color);visibility:hidden;background-color:var(--bs-offcanvas-bg);background-clip:padding-box;outline:0;transition:var(--bs-offcanvas-transition)}}@media (max-width:767.98px) and (prefers-reduced-motion:reduce){.offcanvas-md{transition:none}}@media (max-width:767.98px){.offcanvas-md.offcanvas-start{top:0;left:0;width:var(--bs-offcanvas-width);border-right:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(-100%)}.offcanvas-md.offcanvas-end{top:0;right:0;width:var(--bs-offcanvas-width);border-left:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(100%)}.offcanvas-md.offcanvas-top{top:0;right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-bottom:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(-100%)}.offcanvas-md.offcanvas-bottom{right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-top:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(100%)}.offcanvas-md.show:not(.hiding),.offcanvas-md.showing{transform:none}.offcanvas-md.hiding,.offcanvas-md.show,.offcanvas-md.showing{visibility:visible}}@media (min-width:768px){.offcanvas-md{--bs-offcanvas-height:auto;--bs-offcanvas-border-width:0;background-color:transparent!important}.offcanvas-md .offcanvas-header{display:none}.offcanvas-md .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible;background-color:transparent!important}}@media (max-width:991.98px){.offcanvas-lg{position:fixed;bottom:0;z-index:var(--bs-offcanvas-zindex);display:flex;flex-direction:column;max-width:100%;color:var(--bs-offcanvas-color);visibility:hidden;background-color:var(--bs-offcanvas-bg);background-clip:padding-box;outline:0;transition:var(--bs-offcanvas-transition)}}@media (max-width:991.98px) and (prefers-reduced-motion:reduce){.offcanvas-lg{transition:none}}@media (max-width:991.98px){.offcanvas-lg.offcanvas-start{top:0;left:0;width:var(--bs-offcanvas-width);border-right:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(-100%)}.offcanvas-lg.offcanvas-end{top:0;right:0;width:var(--bs-offcanvas-width);border-left:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(100%)}.offcanvas-lg.offcanvas-top{top:0;right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-bottom:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(-100%)}.offcanvas-lg.offcanvas-bottom{right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-top:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(100%)}.offcanvas-lg.show:not(.hiding),.offcanvas-lg.showing{transform:none}.offcanvas-lg.hiding,.offcanvas-lg.show,.offcanvas-lg.showing{visibility:visible}}@media (min-width:992px){.offcanvas-lg{--bs-offcanvas-height:auto;--bs-offcanvas-border-width:0;background-color:transparent!important}.offcanvas-lg .offcanvas-header{display:none}.offcanvas-lg .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible;background-color:transparent!important}}@media (max-width:1199.98px){.offcanvas-xl{position:fixed;bottom:0;z-index:var(--bs-offcanvas-zindex);display:flex;flex-direction:column;max-width:100%;color:var(--bs-offcanvas-color);visibility:hidden;background-color:var(--bs-offcanvas-bg);background-clip:padding-box;outline:0;transition:var(--bs-offcanvas-transition)}}@media (max-width:1199.98px) and (prefers-reduced-motion:reduce){.offcanvas-xl{transition:none}}@media (max-width:1199.98px){.offcanvas-xl.offcanvas-start{top:0;left:0;width:var(--bs-offcanvas-width);border-right:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(-100%)}.offcanvas-xl.offcanvas-end{top:0;right:0;width:var(--bs-offcanvas-width);border-left:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(100%)}.offcanvas-xl.offcanvas-top{top:0;right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-bottom:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(-100%)}.offcanvas-xl.offcanvas-bottom{right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-top:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(100%)}.offcanvas-xl.show:not(.hiding),.offcanvas-xl.showing{transform:none}.offcanvas-xl.hiding,.offcanvas-xl.show,.offcanvas-xl.showing{visibility:visible}}@media (min-width:1200px){.offcanvas-xl{--bs-offcanvas-height:auto;--bs-offcanvas-border-width:0;background-color:transparent!important}.offcanvas-xl .offcanvas-header{display:none}.offcanvas-xl .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible;background-color:transparent!important}}@media (max-width:1399.98px){.offcanvas-xxl{position:fixed;bottom:0;z-index:var(--bs-offcanvas-zindex);display:flex;flex-direction:column;max-width:100%;color:var(--bs-offcanvas-color);visibility:hidden;background-color:var(--bs-offcanvas-bg);background-clip:padding-box;outline:0;transition:var(--bs-offcanvas-transition)}}@media (max-width:1399.98px) and (prefers-reduced-motion:reduce){.offcanvas-xxl{transition:none}}@media (max-width:1399.98px){.offcanvas-xxl.offcanvas-start{top:0;left:0;width:var(--bs-offcanvas-width);border-right:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(-100%)}.offcanvas-xxl.offcanvas-end{top:0;right:0;width:var(--bs-offcanvas-width);border-left:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(100%)}.offcanvas-xxl.offcanvas-top{top:0;right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-bottom:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(-100%)}.offcanvas-xxl.offcanvas-bottom{right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-top:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(100%)}.offcanvas-xxl.show:not(.hiding),.offcanvas-xxl.showing{transform:none}.offcanvas-xxl.hiding,.offcanvas-xxl.show,.offcanvas-xxl.showing{visibility:visible}}@media (min-width:1400px){.offcanvas-xxl{--bs-offcanvas-height:auto;--bs-offcanvas-border-width:0;background-color:transparent!important}.offcanvas-xxl .offcanvas-header{display:none}.offcanvas-xxl .offcanvas-body{display:flex;flex-grow:0;padding:0;overflow-y:visible;background-color:transparent!important}}.offcanvas{position:fixed;bottom:0;z-index:var(--bs-offcanvas-zindex);display:flex;flex-direction:column;max-width:100%;color:var(--bs-offcanvas-color);visibility:hidden;background-color:var(--bs-offcanvas-bg);background-clip:padding-box;outline:0;transition:var(--bs-offcanvas-transition)}@media (prefers-reduced-motion:reduce){.offcanvas{transition:none}}.offcanvas.offcanvas-start{top:0;left:0;width:var(--bs-offcanvas-width);border-right:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(-100%)}.offcanvas.offcanvas-end{top:0;right:0;width:var(--bs-offcanvas-width);border-left:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateX(100%)}.offcanvas.offcanvas-top{top:0;right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-bottom:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(-100%)}.offcanvas.offcanvas-bottom{right:0;left:0;height:var(--bs-offcanvas-height);max-height:100%;border-top:var(--bs-offcanvas-border-width) solid var(--bs-offcanvas-border-color);transform:translateY(100%)}.offcanvas.show:not(.hiding),.offcanvas.showing{transform:none}.offcanvas.hiding,.offcanvas.show,.offcanvas.showing{visibility:visible}.offcanvas-backdrop{position:fixed;top:0;left:0;z-index:1040;width:100vw;height:100vh;background-color:#000}.offcanvas-backdrop.fade{opacity:0}.offcanvas-backdrop.show{opacity:.5}.offcanvas-header{display:flex;align-items:center;padding:var(--bs-offcanvas-padding-y) var(--bs-offcanvas-padding-x)}.offcanvas-header .btn-close{padding:calc(var(--bs-offcanvas-padding-y) * .5) calc(var(--bs-offcanvas-padding-x) * .5);margin:calc(-.5 * var(--bs-offcanvas-padding-y)) calc(-.5 * var(--bs-offcanvas-padding-x)) calc(-.5 * var(--bs-offcanvas-padding-y)) auto}.offcanvas-title{margin-bottom:0;line-height:var(--bs-offcanvas-title-line-height)}.offcanvas-body{flex-grow:1;padding:var(--bs-offcanvas-padding-y) var(--bs-offcanvas-padding-x);overflow-y:auto}.placeholder{display:inline-block;min-height:1em;vertical-align:middle;cursor:wait;background-color:currentcolor;opacity:.5}.placeholder.btn::before{display:inline-block;content:""}.placeholder-xs{min-height:.6em}.placeholder-sm{min-height:.8em}.placeholder-lg{min-height:1.2em}.placeholder-glow .placeholder{animation:placeholder-glow 2s ease-in-out infinite}@keyframes placeholder-glow{50%{opacity:.2}}.placeholder-wave{-webkit-mask-image:linear-gradient(130deg,#000 55%,rgba(0,0,0,0.8) 75%,#000 95%);mask-image:linear-gradient(130deg,#000 55%,rgba(0,0,0,0.8) 75%,#000 95%);-webkit-mask-size:200% 100%;mask-size:200% 100%;animation:placeholder-wave 2s linear infinite}@keyframes placeholder-wave{100%{-webkit-mask-position:-200% 0%;mask-position:-200% 0%}}.clearfix::after{display:block;clear:both;content:""}.text-bg-primary{color:#fff!important;background-color:RGBA(var(--bs-primary-rgb),var(--bs-bg-opacity,1))!important}.text-bg-secondary{color:#fff!important;background-color:RGBA(var(--bs-secondary-rgb),var(--bs-bg-opacity,1))!important}.text-bg-success{color:#fff!important;background-color:RGBA(var(--bs-success-rgb),var(--bs-bg-opacity,1))!important}.text-bg-info{color:#000!important;background-color:RGBA(var(--bs-info-rgb),var(--bs-bg-opacity,1))!important}.text-bg-warning{color:#000!important;background-color:RGBA(var(--bs-warning-rgb),var(--bs-bg-opacity,1))!important}.text-bg-danger{color:#fff!important;background-color:RGBA(var(--bs-danger-rgb),var(--bs-bg-opacity,1))!important}.text-bg-light{color:#000!important;background-color:RGBA(var(--bs-light-rgb),var(--bs-bg-opacity,1))!important}.text-bg-dark{color:#fff!important;background-color:RGBA(var(--bs-dark-rgb),var(--bs-bg-opacity,1))!important}.link-primary{color:RGBA(var(--bs-primary-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-primary-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-primary-rgb),var(--bs-link-underline-opacity,1))!important}.link-primary:focus,.link-primary:hover{color:RGBA(10,88,202,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(10,88,202,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(10,88,202,var(--bs-link-underline-opacity,1))!important}.link-secondary{color:RGBA(var(--bs-secondary-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-secondary-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-secondary-rgb),var(--bs-link-underline-opacity,1))!important}.link-secondary:focus,.link-secondary:hover{color:RGBA(86,94,100,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(86,94,100,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(86,94,100,var(--bs-link-underline-opacity,1))!important}.link-success{color:RGBA(var(--bs-success-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-success-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-success-rgb),var(--bs-link-underline-opacity,1))!important}.link-success:focus,.link-success:hover{color:RGBA(20,108,67,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(20,108,67,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(20,108,67,var(--bs-link-underline-opacity,1))!important}.link-info{color:RGBA(var(--bs-info-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-info-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-info-rgb),var(--bs-link-underline-opacity,1))!important}.link-info:focus,.link-info:hover{color:RGBA(61,213,243,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(61,213,243,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(61,213,243,var(--bs-link-underline-opacity,1))!important}.link-warning{color:RGBA(var(--bs-warning-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-warning-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-warning-rgb),var(--bs-link-underline-opacity,1))!important}.link-warning:focus,.link-warning:hover{color:RGBA(255,205,57,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(255,205,57,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(255,205,57,var(--bs-link-underline-opacity,1))!important}.link-danger{color:RGBA(var(--bs-danger-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-danger-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-danger-rgb),var(--bs-link-underline-opacity,1))!important}.link-danger:focus,.link-danger:hover{color:RGBA(176,42,55,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(176,42,55,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(176,42,55,var(--bs-link-underline-opacity,1))!important}.link-light{color:RGBA(var(--bs-light-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-light-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-light-rgb),var(--bs-link-underline-opacity,1))!important}.link-light:focus,.link-light:hover{color:RGBA(249,250,251,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(249,250,251,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(249,250,251,var(--bs-link-underline-opacity,1))!important}.link-dark{color:RGBA(var(--bs-dark-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-dark-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-dark-rgb),var(--bs-link-underline-opacity,1))!important}.link-dark:focus,.link-dark:hover{color:RGBA(26,30,33,var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(26,30,33,var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(26,30,33,var(--bs-link-underline-opacity,1))!important}.link-body-emphasis{color:RGBA(var(--bs-emphasis-color-rgb),var(--bs-link-opacity,1))!important;-webkit-text-decoration-color:RGBA(var(--bs-emphasis-color-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:RGBA(var(--bs-emphasis-color-rgb),var(--bs-link-underline-opacity,1))!important}.link-body-emphasis:focus,.link-body-emphasis:hover{color:RGBA(var(--bs-emphasis-color-rgb),var(--bs-link-opacity,.75))!important;-webkit-text-decoration-color:RGBA(var(--bs-emphasis-color-rgb),var(--bs-link-underline-opacity,0.75))!important;text-decoration-color:RGBA(var(--bs-emphasis-color-rgb),var(--bs-link-underline-opacity,0.75))!important}.focus-ring:focus{outline:0;box-shadow:var(--bs-focus-ring-x,0) var(--bs-focus-ring-y,0) var(--bs-focus-ring-blur,0) var(--bs-focus-ring-width) var(--bs-focus-ring-color)}.icon-link{display:inline-flex;gap:.375rem;align-items:center;-webkit-text-decoration-color:rgba(var(--bs-link-color-rgb),var(--bs-link-opacity,0.5));text-decoration-color:rgba(var(--bs-link-color-rgb),var(--bs-link-opacity,0.5));text-underline-offset:0.25em;-webkit-backface-visibility:hidden;backface-visibility:hidden}.icon-link>.bi{flex-shrink:0;width:1em;height:1em;fill:currentcolor;transition:.2s ease-in-out transform}@media (prefers-reduced-motion:reduce){.icon-link>.bi{transition:none}}.icon-link-hover:focus-visible>.bi,.icon-link-hover:hover>.bi{transform:var(--bs-icon-link-transform,translate3d(.25em,0,0))}.ratio{position:relative;width:100%}.ratio::before{display:block;padding-top:var(--bs-aspect-ratio);content:""}.ratio>*{position:absolute;top:0;left:0;width:100%;height:100%}.ratio-1x1{--bs-aspect-ratio:100%}.ratio-4x3{--bs-aspect-ratio:75%}.ratio-16x9{--bs-aspect-ratio:56.25%}.ratio-21x9{--bs-aspect-ratio:42.8571428571%}.fixed-top{position:fixed;top:0;right:0;left:0;z-index:1030}.fixed-bottom{position:fixed;right:0;bottom:0;left:0;z-index:1030}.sticky-top{position:-webkit-sticky;position:sticky;top:0;z-index:1020}.sticky-bottom{position:-webkit-sticky;position:sticky;bottom:0;z-index:1020}@media (min-width:576px){.sticky-sm-top{position:-webkit-sticky;position:sticky;top:0;z-index:1020}.sticky-sm-bottom{position:-webkit-sticky;position:sticky;bottom:0;z-index:1020}}@media (min-width:768px){.sticky-md-top{position:-webkit-sticky;position:sticky;top:0;z-index:1020}.sticky-md-bottom{position:-webkit-sticky;position:sticky;bottom:0;z-index:1020}}@media (min-width:992px){.sticky-lg-top{position:-webkit-sticky;position:sticky;top:0;z-index:1020}.sticky-lg-bottom{position:-webkit-sticky;position:sticky;bottom:0;z-index:1020}}@media (min-width:1200px){.sticky-xl-top{position:-webkit-sticky;position:sticky;top:0;z-index:1020}.sticky-xl-bottom{position:-webkit-sticky;position:sticky;bottom:0;z-index:1020}}@media (min-width:1400px){.sticky-xxl-top{position:-webkit-sticky;position:sticky;top:0;z-index:1020}.sticky-xxl-bottom{position:-webkit-sticky;position:sticky;bottom:0;z-index:1020}}.hstack{display:flex;flex-direction:row;align-items:center;align-self:stretch}.vstack{display:flex;flex:1 1 auto;flex-direction:column;align-self:stretch}.visually-hidden,.visually-hidden-focusable:not(:focus):not(:focus-within){width:1px!important;height:1px!important;padding:0!important;margin:-1px!important;overflow:hidden!important;clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important}.visually-hidden-focusable:not(:focus):not(:focus-within):not(caption),.visually-hidden:not(caption){position:absolute!important}.stretched-link::after{position:absolute;top:0;right:0;bottom:0;left:0;z-index:1;content:""}.text-truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.vr{display:inline-block;align-self:stretch;width:var(--bs-border-width);min-height:1em;background-color:currentcolor;opacity:.25}.align-baseline{vertical-align:baseline!important}.align-top{vertical-align:top!important}.align-middle{vertical-align:middle!important}.align-bottom{vertical-align:bottom!important}.align-text-bottom{vertical-align:text-bottom!important}.align-text-top{vertical-align:text-top!important}.float-start{float:left!important}.float-end{float:right!important}.float-none{float:none!important}.object-fit-contain{-o-object-fit:contain!important;object-fit:contain!important}.object-fit-cover{-o-object-fit:cover!important;object-fit:cover!important}.object-fit-fill{-o-object-fit:fill!important;object-fit:fill!important}.object-fit-scale{-o-object-fit:scale-down!important;object-fit:scale-down!important}.object-fit-none{-o-object-fit:none!important;object-fit:none!important}.opacity-0{opacity:0!important}.opacity-25{opacity:.25!important}.opacity-50{opacity:.5!important}.opacity-75{opacity:.75!important}.opacity-100{opacity:1!important}.overflow-auto{overflow:auto!important}.overflow-hidden{overflow:hidden!important}.overflow-visible{overflow:visible!important}.overflow-scroll{overflow:scroll!important}.overflow-x-auto{overflow-x:auto!important}.overflow-x-hidden{overflow-x:hidden!important}.overflow-x-visible{overflow-x:visible!important}.overflow-x-scroll{overflow-x:scroll!important}.overflow-y-auto{overflow-y:auto!important}.overflow-y-hidden{overflow-y:hidden!important}.overflow-y-visible{overflow-y:visible!important}.overflow-y-scroll{overflow-y:scroll!important}.d-inline{display:inline!important}.d-inline-block{display:inline-block!important}.d-block{display:block!important}.d-grid{display:grid!important}.d-inline-grid{display:inline-grid!important}.d-table{display:table!important}.d-table-row{display:table-row!important}.d-table-cell{display:table-cell!important}.d-flex{display:flex!important}.d-inline-flex{display:inline-flex!important}.d-none{display:none!important}.shadow{box-shadow:var(--bs-box-shadow)!important}.shadow-sm{box-shadow:var(--bs-box-shadow-sm)!important}.shadow-lg{box-shadow:var(--bs-box-shadow-lg)!important}.shadow-none{box-shadow:none!important}.focus-ring-primary{--bs-focus-ring-color:rgba(var(--bs-primary-rgb), var(--bs-focus-ring-opacity))}.focus-ring-secondary{--bs-focus-ring-color:rgba(var(--bs-secondary-rgb), var(--bs-focus-ring-opacity))}.focus-ring-success{--bs-focus-ring-color:rgba(var(--bs-success-rgb), var(--bs-focus-ring-opacity))}.focus-ring-info{--bs-focus-ring-color:rgba(var(--bs-info-rgb), var(--bs-focus-ring-opacity))}.focus-ring-warning{--bs-focus-ring-color:rgba(var(--bs-warning-rgb), var(--bs-focus-ring-opacity))}.focus-ring-danger{--bs-focus-ring-color:rgba(var(--bs-danger-rgb), var(--bs-focus-ring-opacity))}.focus-ring-light{--bs-focus-ring-color:rgba(var(--bs-light-rgb), var(--bs-focus-ring-opacity))}.focus-ring-dark{--bs-focus-ring-color:rgba(var(--bs-dark-rgb), var(--bs-focus-ring-opacity))}.position-static{position:static!important}.position-relative{position:relative!important}.position-absolute{position:absolute!important}.position-fixed{position:fixed!important}.position-sticky{position:-webkit-sticky!important;position:sticky!important}.top-0{top:0!important}.top-50{top:50%!important}.top-100{top:100%!important}.bottom-0{bottom:0!important}.bottom-50{bottom:50%!important}.bottom-100{bottom:100%!important}.start-0{left:0!important}.start-50{left:50%!important}.start-100{left:100%!important}.end-0{right:0!important}.end-50{right:50%!important}.end-100{right:100%!important}.translate-middle{transform:translate(-50%,-50%)!important}.translate-middle-x{transform:translateX(-50%)!important}.translate-middle-y{transform:translateY(-50%)!important}.border{border:var(--bs-border-width) var(--bs-border-style) var(--bs-border-color)!important}.border-0{border:0!important}.border-top{border-top:var(--bs-border-width) var(--bs-border-style) var(--bs-border-color)!important}.border-top-0{border-top:0!important}.border-end{border-right:var(--bs-border-width) var(--bs-border-style) var(--bs-border-color)!important}.border-end-0{border-right:0!important}.border-bottom{border-bottom:var(--bs-border-width) var(--bs-border-style) var(--bs-border-color)!important}.border-bottom-0{border-bottom:0!important}.border-start{border-left:var(--bs-border-width) var(--bs-border-style) var(--bs-border-color)!important}.border-start-0{border-left:0!important}.border-primary{--bs-border-opacity:1;border-color:rgba(var(--bs-primary-rgb),var(--bs-border-opacity))!important}.border-secondary{--bs-border-opacity:1;border-color:rgba(var(--bs-secondary-rgb),var(--bs-border-opacity))!important}.border-success{--bs-border-opacity:1;border-color:rgba(var(--bs-success-rgb),var(--bs-border-opacity))!important}.border-info{--bs-border-opacity:1;border-color:rgba(var(--bs-info-rgb),var(--bs-border-opacity))!important}.border-warning{--bs-border-opacity:1;border-color:rgba(var(--bs-warning-rgb),var(--bs-border-opacity))!important}.border-danger{--bs-border-opacity:1;border-color:rgba(var(--bs-danger-rgb),var(--bs-border-opacity))!important}.border-light{--bs-border-opacity:1;border-color:rgba(var(--bs-light-rgb),var(--bs-border-opacity))!important}.border-dark{--bs-border-opacity:1;border-color:rgba(var(--bs-dark-rgb),var(--bs-border-opacity))!important}.border-black{--bs-border-opacity:1;border-color:rgba(var(--bs-black-rgb),var(--bs-border-opacity))!important}.border-white{--bs-border-opacity:1;border-color:rgba(var(--bs-white-rgb),var(--bs-border-opacity))!important}.border-primary-subtle{border-color:var(--bs-primary-border-subtle)!important}.border-secondary-subtle{border-color:var(--bs-secondary-border-subtle)!important}.border-success-subtle{border-color:var(--bs-success-border-subtle)!important}.border-info-subtle{border-color:var(--bs-info-border-subtle)!important}.border-warning-subtle{border-color:var(--bs-warning-border-subtle)!important}.border-danger-subtle{border-color:var(--bs-danger-border-subtle)!important}.border-light-subtle{border-color:var(--bs-light-border-subtle)!important}.border-dark-subtle{border-color:var(--bs-dark-border-subtle)!important}.border-1{border-width:1px!important}.border-2{border-width:2px!important}.border-3{border-width:3px!important}.border-4{border-width:4px!important}.border-5{border-width:5px!important}.border-opacity-10{--bs-border-opacity:0.1}.border-opacity-25{--bs-border-opacity:0.25}.border-opacity-50{--bs-border-opacity:0.5}.border-opacity-75{--bs-border-opacity:0.75}.border-opacity-100{--bs-border-opacity:1}.w-25{width:25%!important}.w-50{width:50%!important}.w-75{width:75%!important}.w-100{width:100%!important}.w-auto{width:auto!important}.mw-100{max-width:100%!important}.vw-100{width:100vw!important}.min-vw-100{min-width:100vw!important}.h-25{height:25%!important}.h-50{height:50%!important}.h-75{height:75%!important}.h-100{height:100%!important}.h-auto{height:auto!important}.mh-100{max-height:100%!important}.vh-100{height:100vh!important}.min-vh-100{min-height:100vh!important}.flex-fill{flex:1 1 auto!important}.flex-row{flex-direction:row!important}.flex-column{flex-direction:column!important}.flex-row-reverse{flex-direction:row-reverse!important}.flex-column-reverse{flex-direction:column-reverse!important}.flex-grow-0{flex-grow:0!important}.flex-grow-1{flex-grow:1!important}.flex-shrink-0{flex-shrink:0!important}.flex-shrink-1{flex-shrink:1!important}.flex-wrap{flex-wrap:wrap!important}.flex-nowrap{flex-wrap:nowrap!important}.flex-wrap-reverse{flex-wrap:wrap-reverse!important}.justify-content-start{justify-content:flex-start!important}.justify-content-end{justify-content:flex-end!important}.justify-content-center{justify-content:center!important}.justify-content-between{justify-content:space-between!important}.justify-content-around{justify-content:space-around!important}.justify-content-evenly{justify-content:space-evenly!important}.align-items-start{align-items:flex-start!important}.align-items-end{align-items:flex-end!important}.align-items-center{align-items:center!important}.align-items-baseline{align-items:baseline!important}.align-items-stretch{align-items:stretch!important}.align-content-start{align-content:flex-start!important}.align-content-end{align-content:flex-end!important}.align-content-center{align-content:center!important}.align-content-between{align-content:space-between!important}.align-content-around{align-content:space-around!important}.align-content-stretch{align-content:stretch!important}.align-self-auto{align-self:auto!important}.align-self-start{align-self:flex-start!important}.align-self-end{align-self:flex-end!important}.align-self-center{align-self:center!important}.align-self-baseline{align-self:baseline!important}.align-self-stretch{align-self:stretch!important}.order-first{order:-1!important}.order-0{order:0!important}.order-1{order:1!important}.order-2{order:2!important}.order-3{order:3!important}.order-4{order:4!important}.order-5{order:5!important}.order-last{order:6!important}.m-0{margin:0!important}.m-1{margin:.25rem!important}.m-2{margin:.5rem!important}.m-3{margin:1rem!important}.m-4{margin:1.5rem!important}.m-5{margin:3rem!important}.m-auto{margin:auto!important}.mx-0{margin-right:0!important;margin-left:0!important}.mx-1{margin-right:.25rem!important;margin-left:.25rem!important}.mx-2{margin-right:.5rem!important;margin-left:.5rem!important}.mx-3{margin-right:1rem!important;margin-left:1rem!important}.mx-4{margin-right:1.5rem!important;margin-left:1.5rem!important}.mx-5{margin-right:3rem!important;margin-left:3rem!important}.mx-auto{margin-right:auto!important;margin-left:auto!important}.my-0{margin-top:0!important;margin-bottom:0!important}.my-1{margin-top:.25rem!important;margin-bottom:.25rem!important}.my-2{margin-top:.5rem!important;margin-bottom:.5rem!important}.my-3{margin-top:1rem!important;margin-bottom:1rem!important}.my-4{margin-top:1.5rem!important;margin-bottom:1.5rem!important}.my-5{margin-top:3rem!important;margin-bottom:3rem!important}.my-auto{margin-top:auto!important;margin-bottom:auto!important}.mt-0{margin-top:0!important}.mt-1{margin-top:.25rem!important}.mt-2{margin-top:.5rem!important}.mt-3{margin-top:1rem!important}.mt-4{margin-top:1.5rem!important}.mt-5{margin-top:3rem!important}.mt-auto{margin-top:auto!important}.me-0{margin-right:0!important}.me-1{margin-right:.25rem!important}.me-2{margin-right:.5rem!important}.me-3{margin-right:1rem!important}.me-4{margin-right:1.5rem!important}.me-5{margin-right:3rem!important}.me-auto{margin-right:auto!important}.mb-0{margin-bottom:0!important}.mb-1{margin-bottom:.25rem!important}.mb-2{margin-bottom:.5rem!important}.mb-3{margin-bottom:1rem!important}.mb-4{margin-bottom:1.5rem!important}.mb-5{margin-bottom:3rem!important}.mb-auto{margin-bottom:auto!important}.ms-0{margin-left:0!important}.ms-1{margin-left:.25rem!important}.ms-2{margin-left:.5rem!important}.ms-3{margin-left:1rem!important}.ms-4{margin-left:1.5rem!important}.ms-5{margin-left:3rem!important}.ms-auto{margin-left:auto!important}.p-0{padding:0!important}.p-1{padding:.25rem!important}.p-2{padding:.5rem!important}.p-3{padding:1rem!important}.p-4{padding:1.5rem!important}.p-5{padding:3rem!important}.px-0{padding-right:0!important;padding-left:0!important}.px-1{padding-right:.25rem!important;padding-left:.25rem!important}.px-2{padding-right:.5rem!important;padding-left:.5rem!important}.px-3{padding-right:1rem!important;padding-left:1rem!important}.px-4{padding-right:1.5rem!important;padding-left:1.5rem!important}.px-5{padding-right:3rem!important;padding-left:3rem!important}.py-0{padding-top:0!important;padding-bottom:0!important}.py-1{padding-top:.25rem!important;padding-bottom:.25rem!important}.py-2{padding-top:.5rem!important;padding-bottom:.5rem!important}.py-3{padding-top:1rem!important;padding-bottom:1rem!important}.py-4{padding-top:1.5rem!important;padding-bottom:1.5rem!important}.py-5{padding-top:3rem!important;padding-bottom:3rem!important}.pt-0{padding-top:0!important}.pt-1{padding-top:.25rem!important}.pt-2{padding-top:.5rem!important}.pt-3{padding-top:1rem!important}.pt-4{padding-top:1.5rem!important}.pt-5{padding-top:3rem!important}.pe-0{padding-right:0!important}.pe-1{padding-right:.25rem!important}.pe-2{padding-right:.5rem!important}.pe-3{padding-right:1rem!important}.pe-4{padding-right:1.5rem!important}.pe-5{padding-right:3rem!important}.pb-0{padding-bottom:0!important}.pb-1{padding-bottom:.25rem!important}.pb-2{padding-bottom:.5rem!important}.pb-3{padding-bottom:1rem!important}.pb-4{padding-bottom:1.5rem!important}.pb-5{padding-bottom:3rem!important}.ps-0{padding-left:0!important}.ps-1{padding-left:.25rem!important}.ps-2{padding-left:.5rem!important}.ps-3{padding-left:1rem!important}.ps-4{padding-left:1.5rem!important}.ps-5{padding-left:3rem!important}.gap-0{gap:0!important}.gap-1{gap:.25rem!important}.gap-2{gap:.5rem!important}.gap-3{gap:1rem!important}.gap-4{gap:1.5rem!important}.gap-5{gap:3rem!important}.row-gap-0{row-gap:0!important}.row-gap-1{row-gap:.25rem!important}.row-gap-2{row-gap:.5rem!important}.row-gap-3{row-gap:1rem!important}.row-gap-4{row-gap:1.5rem!important}.row-gap-5{row-gap:3rem!important}.column-gap-0{-moz-column-gap:0!important;column-gap:0!important}.column-gap-1{-moz-column-gap:0.25rem!important;column-gap:.25rem!important}.column-gap-2{-moz-column-gap:0.5rem!important;column-gap:.5rem!important}.column-gap-3{-moz-column-gap:1rem!important;column-gap:1rem!important}.column-gap-4{-moz-column-gap:1.5rem!important;column-gap:1.5rem!important}.column-gap-5{-moz-column-gap:3rem!important;column-gap:3rem!important}.font-monospace{font-family:var(--bs-font-monospace)!important}.fs-1{font-size:calc(1.375rem + 1.5vw)!important}.fs-2{font-size:calc(1.325rem + .9vw)!important}.fs-3{font-size:calc(1.3rem + .6vw)!important}.fs-4{font-size:calc(1.275rem + .3vw)!important}.fs-5{font-size:1.25rem!important}.fs-6{font-size:1rem!important}.fst-italic{font-style:italic!important}.fst-normal{font-style:normal!important}.fw-lighter{font-weight:lighter!important}.fw-light{font-weight:300!important}.fw-normal{font-weight:400!important}.fw-medium{font-weight:500!important}.fw-semibold{font-weight:600!important}.fw-bold{font-weight:700!important}.fw-bolder{font-weight:bolder!important}.lh-1{line-height:1!important}.lh-sm{line-height:1.25!important}.lh-base{line-height:1.5!important}.lh-lg{line-height:2!important}.text-start{text-align:left!important}.text-end{text-align:right!important}.text-center{text-align:center!important}.text-decoration-none{text-decoration:none!important}.text-decoration-underline{text-decoration:underline!important}.text-decoration-line-through{text-decoration:line-through!important}.text-lowercase{text-transform:lowercase!important}.text-uppercase{text-transform:uppercase!important}.text-capitalize{text-transform:capitalize!important}.text-wrap{white-space:normal!important}.text-nowrap{white-space:nowrap!important}.text-break{word-wrap:break-word!important;word-break:break-word!important}.text-primary{--bs-text-opacity:1;color:rgba(var(--bs-primary-rgb),var(--bs-text-opacity))!important}.text-secondary{--bs-text-opacity:1;color:rgba(var(--bs-secondary-rgb),var(--bs-text-opacity))!important}.text-success{--bs-text-opacity:1;color:rgba(var(--bs-success-rgb),var(--bs-text-opacity))!important}.text-info{--bs-text-opacity:1;color:rgba(var(--bs-info-rgb),var(--bs-text-opacity))!important}.text-warning{--bs-text-opacity:1;color:rgba(var(--bs-warning-rgb),var(--bs-text-opacity))!important}.text-danger{--bs-text-opacity:1;color:rgba(var(--bs-danger-rgb),var(--bs-text-opacity))!important}.text-light{--bs-text-opacity:1;color:rgba(var(--bs-light-rgb),var(--bs-text-opacity))!important}.text-dark{--bs-text-opacity:1;color:rgba(var(--bs-dark-rgb),var(--bs-text-opacity))!important}.text-black{--bs-text-opacity:1;color:rgba(var(--bs-black-rgb),var(--bs-text-opacity))!important}.text-white{--bs-text-opacity:1;color:rgba(var(--bs-white-rgb),var(--bs-text-opacity))!important}.text-body{--bs-text-opacity:1;color:rgba(var(--bs-body-color-rgb),var(--bs-text-opacity))!important}.text-muted{--bs-text-opacity:1;color:var(--bs-secondary-color)!important}.text-black-50{--bs-text-opacity:1;color:rgba(0,0,0,.5)!important}.text-white-50{--bs-text-opacity:1;color:rgba(255,255,255,.5)!important}.text-body-secondary{--bs-text-opacity:1;color:var(--bs-secondary-color)!important}.text-body-tertiary{--bs-text-opacity:1;color:var(--bs-tertiary-color)!important}.text-body-emphasis{--bs-text-opacity:1;color:var(--bs-emphasis-color)!important}.text-reset{--bs-text-opacity:1;color:inherit!important}.text-opacity-25{--bs-text-opacity:0.25}.text-opacity-50{--bs-text-opacity:0.5}.text-opacity-75{--bs-text-opacity:0.75}.text-opacity-100{--bs-text-opacity:1}.text-primary-emphasis{color:var(--bs-primary-text-emphasis)!important}.text-secondary-emphasis{color:var(--bs-secondary-text-emphasis)!important}.text-success-emphasis{color:var(--bs-success-text-emphasis)!important}.text-info-emphasis{color:var(--bs-info-text-emphasis)!important}.text-warning-emphasis{color:var(--bs-warning-text-emphasis)!important}.text-danger-emphasis{color:var(--bs-danger-text-emphasis)!important}.text-light-emphasis{color:var(--bs-light-text-emphasis)!important}.text-dark-emphasis{color:var(--bs-dark-text-emphasis)!important}.link-opacity-10{--bs-link-opacity:0.1}.link-opacity-10-hover:hover{--bs-link-opacity:0.1}.link-opacity-25{--bs-link-opacity:0.25}.link-opacity-25-hover:hover{--bs-link-opacity:0.25}.link-opacity-50{--bs-link-opacity:0.5}.link-opacity-50-hover:hover{--bs-link-opacity:0.5}.link-opacity-75{--bs-link-opacity:0.75}.link-opacity-75-hover:hover{--bs-link-opacity:0.75}.link-opacity-100{--bs-link-opacity:1}.link-opacity-100-hover:hover{--bs-link-opacity:1}.link-offset-1{text-underline-offset:0.125em!important}.link-offset-1-hover:hover{text-underline-offset:0.125em!important}.link-offset-2{text-underline-offset:0.25em!important}.link-offset-2-hover:hover{text-underline-offset:0.25em!important}.link-offset-3{text-underline-offset:0.375em!important}.link-offset-3-hover:hover{text-underline-offset:0.375em!important}.link-underline-primary{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-primary-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-primary-rgb),var(--bs-link-underline-opacity))!important}.link-underline-secondary{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-secondary-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-secondary-rgb),var(--bs-link-underline-opacity))!important}.link-underline-success{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-success-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-success-rgb),var(--bs-link-underline-opacity))!important}.link-underline-info{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-info-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-info-rgb),var(--bs-link-underline-opacity))!important}.link-underline-warning{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-warning-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-warning-rgb),var(--bs-link-underline-opacity))!important}.link-underline-danger{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-danger-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-danger-rgb),var(--bs-link-underline-opacity))!important}.link-underline-light{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-light-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-light-rgb),var(--bs-link-underline-opacity))!important}.link-underline-dark{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-dark-rgb),var(--bs-link-underline-opacity))!important;text-decoration-color:rgba(var(--bs-dark-rgb),var(--bs-link-underline-opacity))!important}.link-underline{--bs-link-underline-opacity:1;-webkit-text-decoration-color:rgba(var(--bs-link-color-rgb),var(--bs-link-underline-opacity,1))!important;text-decoration-color:rgba(var(--bs-link-color-rgb),var(--bs-link-underline-opacity,1))!important}.link-underline-opacity-0{--bs-link-underline-opacity:0}.link-underline-opacity-0-hover:hover{--bs-link-underline-opacity:0}.link-underline-opacity-10{--bs-link-underline-opacity:0.1}.link-underline-opacity-10-hover:hover{--bs-link-underline-opacity:0.1}.link-underline-opacity-25{--bs-link-underline-opacity:0.25}.link-underline-opacity-25-hover:hover{--bs-link-underline-opacity:0.25}.link-underline-opacity-50{--bs-link-underline-opacity:0.5}.link-underline-opacity-50-hover:hover{--bs-link-underline-opacity:0.5}.link-underline-opacity-75{--bs-link-underline-opacity:0.75}.link-underline-opacity-75-hover:hover{--bs-link-underline-opacity:0.75}.link-underline-opacity-100{--bs-link-underline-opacity:1}.link-underline-opacity-100-hover:hover{--bs-link-underline-opacity:1}.bg-primary{--bs-bg-opacity:1;background-color:rgba(var(--bs-primary-rgb),var(--bs-bg-opacity))!important}.bg-secondary{--bs-bg-opacity:1;background-color:rgba(var(--bs-secondary-rgb),var(--bs-bg-opacity))!important}.bg-success{--bs-bg-opacity:1;background-color:rgba(var(--bs-success-rgb),var(--bs-bg-opacity))!important}.bg-info{--bs-bg-opacity:1;background-color:rgba(var(--bs-info-rgb),var(--bs-bg-opacity))!important}.bg-warning{--bs-bg-opacity:1;background-color:rgba(var(--bs-warning-rgb),var(--bs-bg-opacity))!important}.bg-danger{--bs-bg-opacity:1;background-color:rgba(var(--bs-danger-rgb),var(--bs-bg-opacity))!important}.bg-light{--bs-bg-opacity:1;background-color:rgba(var(--bs-light-rgb),var(--bs-bg-opacity))!important}.bg-dark{--bs-bg-opacity:1;background-color:rgba(var(--bs-dark-rgb),var(--bs-bg-opacity))!important}.bg-black{--bs-bg-opacity:1;background-color:rgba(var(--bs-black-rgb),var(--bs-bg-opacity))!important}.bg-white{--bs-bg-opacity:1;background-color:rgba(var(--bs-white-rgb),var(--bs-bg-opacity))!important}.bg-body{--bs-bg-opacity:1;background-color:rgba(var(--bs-body-bg-rgb),var(--bs-bg-opacity))!important}.bg-transparent{--bs-bg-opacity:1;background-color:transparent!important}.bg-body-secondary{--bs-bg-opacity:1;background-color:rgba(var(--bs-secondary-bg-rgb),var(--bs-bg-opacity))!important}.bg-body-tertiary{--bs-bg-opacity:1;background-color:rgba(var(--bs-tertiary-bg-rgb),var(--bs-bg-opacity))!important}.bg-opacity-10{--bs-bg-opacity:0.1}.bg-opacity-25{--bs-bg-opacity:0.25}.bg-opacity-50{--bs-bg-opacity:0.5}.bg-opacity-75{--bs-bg-opacity:0.75}.bg-opacity-100{--bs-bg-opacity:1}.bg-primary-subtle{background-color:var(--bs-primary-bg-subtle)!important}.bg-secondary-subtle{background-color:var(--bs-secondary-bg-subtle)!important}.bg-success-subtle{background-color:var(--bs-success-bg-subtle)!important}.bg-info-subtle{background-color:var(--bs-info-bg-subtle)!important}.bg-warning-subtle{background-color:var(--bs-warning-bg-subtle)!important}.bg-danger-subtle{background-color:var(--bs-danger-bg-subtle)!important}.bg-light-subtle{background-color:var(--bs-light-bg-subtle)!important}.bg-dark-subtle{background-color:var(--bs-dark-bg-subtle)!important}.bg-gradient{background-image:var(--bs-gradient)!important}.user-select-all{-webkit-user-select:all!important;-moz-user-select:all!important;user-select:all!important}.user-select-auto{-webkit-user-select:auto!important;-moz-user-select:auto!important;user-select:auto!important}.user-select-none{-webkit-user-select:none!important;-moz-user-select:none!important;user-select:none!important}.pe-none{pointer-events:none!important}.pe-auto{pointer-events:auto!important}.rounded{border-radius:var(--bs-border-radius)!important}.rounded-0{border-radius:0!important}.rounded-1{border-radius:var(--bs-border-radius-sm)!important}.rounded-2{border-radius:var(--bs-border-radius)!important}.rounded-3{border-radius:var(--bs-border-radius-lg)!important}.rounded-4{border-radius:var(--bs-border-radius-xl)!important}.rounded-5{border-radius:var(--bs-border-radius-xxl)!important}.rounded-circle{border-radius:50%!important}.rounded-pill{border-radius:var(--bs-border-radius-pill)!important}.rounded-top{border-top-left-radius:var(--bs-border-radius)!important;border-top-right-radius:var(--bs-border-radius)!important}.rounded-top-0{border-top-left-radius:0!important;border-top-right-radius:0!important}.rounded-top-1{border-top-left-radius:var(--bs-border-radius-sm)!important;border-top-right-radius:var(--bs-border-radius-sm)!important}.rounded-top-2{border-top-left-radius:var(--bs-border-radius)!important;border-top-right-radius:var(--bs-border-radius)!important}.rounded-top-3{border-top-left-radius:var(--bs-border-radius-lg)!important;border-top-right-radius:var(--bs-border-radius-lg)!important}.rounded-top-4{border-top-left-radius:var(--bs-border-radius-xl)!important;border-top-right-radius:var(--bs-border-radius-xl)!important}.rounded-top-5{border-top-left-radius:var(--bs-border-radius-xxl)!important;border-top-right-radius:var(--bs-border-radius-xxl)!important}.rounded-top-circle{border-top-left-radius:50%!important;border-top-right-radius:50%!important}.rounded-top-pill{border-top-left-radius:var(--bs-border-radius-pill)!important;border-top-right-radius:var(--bs-border-radius-pill)!important}.rounded-end{border-top-right-radius:var(--bs-border-radius)!important;border-bottom-right-radius:var(--bs-border-radius)!important}.rounded-end-0{border-top-right-radius:0!important;border-bottom-right-radius:0!important}.rounded-end-1{border-top-right-radius:var(--bs-border-radius-sm)!important;border-bottom-right-radius:var(--bs-border-radius-sm)!important}.rounded-end-2{border-top-right-radius:var(--bs-border-radius)!important;border-bottom-right-radius:var(--bs-border-radius)!important}.rounded-end-3{border-top-right-radius:var(--bs-border-radius-lg)!important;border-bottom-right-radius:var(--bs-border-radius-lg)!important}.rounded-end-4{border-top-right-radius:var(--bs-border-radius-xl)!important;border-bottom-right-radius:var(--bs-border-radius-xl)!important}.rounded-end-5{border-top-right-radius:var(--bs-border-radius-xxl)!important;border-bottom-right-radius:var(--bs-border-radius-xxl)!important}.rounded-end-circle{border-top-right-radius:50%!important;border-bottom-right-radius:50%!important}.rounded-end-pill{border-top-right-radius:var(--bs-border-radius-pill)!important;border-bottom-right-radius:var(--bs-border-radius-pill)!important}.rounded-bottom{border-bottom-right-radius:var(--bs-border-radius)!important;border-bottom-left-radius:var(--bs-border-radius)!important}.rounded-bottom-0{border-bottom-right-radius:0!important;border-bottom-left-radius:0!important}.rounded-bottom-1{border-bottom-right-radius:var(--bs-border-radius-sm)!important;border-bottom-left-radius:var(--bs-border-radius-sm)!important}.rounded-bottom-2{border-bottom-right-radius:var(--bs-border-radius)!important;border-bottom-left-radius:var(--bs-border-radius)!important}.rounded-bottom-3{border-bottom-right-radius:var(--bs-border-radius-lg)!important;border-bottom-left-radius:var(--bs-border-radius-lg)!important}.rounded-bottom-4{border-bottom-right-radius:var(--bs-border-radius-xl)!important;border-bottom-left-radius:var(--bs-border-radius-xl)!important}.rounded-bottom-5{border-bottom-right-radius:var(--bs-border-radius-xxl)!important;border-bottom-left-radius:var(--bs-border-radius-xxl)!important}.rounded-bottom-circle{border-bottom-right-radius:50%!important;border-bottom-left-radius:50%!important}.rounded-bottom-pill{border-bottom-right-radius:var(--bs-border-radius-pill)!important;border-bottom-left-radius:var(--bs-border-radius-pill)!important}.rounded-start{border-bottom-left-radius:var(--bs-border-radius)!important;border-top-left-radius:var(--bs-border-radius)!important}.rounded-start-0{border-bottom-left-radius:0!important;border-top-left-radius:0!important}.rounded-start-1{border-bottom-left-radius:var(--bs-border-radius-sm)!important;border-top-left-radius:var(--bs-border-radius-sm)!important}.rounded-start-2{border-bottom-left-radius:var(--bs-border-radius)!important;border-top-left-radius:var(--bs-border-radius)!important}.rounded-start-3{border-bottom-left-radius:var(--bs-border-radius-lg)!important;border-top-left-radius:var(--bs-border-radius-lg)!important}.rounded-start-4{border-bottom-left-radius:var(--bs-border-radius-xl)!important;border-top-left-radius:var(--bs-border-radius-xl)!important}.rounded-start-5{border-bottom-left-radius:var(--bs-border-radius-xxl)!important;border-top-left-radius:var(--bs-border-radius-xxl)!important}.rounded-start-circle{border-bottom-left-radius:50%!important;border-top-left-radius:50%!important}.rounded-start-pill{border-bottom-left-radius:var(--bs-border-radius-pill)!important;border-top-left-radius:var(--bs-border-radius-pill)!important}.visible{visibility:visible!important}.invisible{visibility:hidden!important}.z-n1{z-index:-1!important}.z-0{z-index:0!important}.z-1{z-index:1!important}.z-2{z-index:2!important}.z-3{z-index:3!important}@media (min-width:576px){.float-sm-start{float:left!important}.float-sm-end{float:right!important}.float-sm-none{float:none!important}.object-fit-sm-contain{-o-object-fit:contain!important;object-fit:contain!important}.object-fit-sm-cover{-o-object-fit:cover!important;object-fit:cover!important}.object-fit-sm-fill{-o-object-fit:fill!important;object-fit:fill!important}.object-fit-sm-scale{-o-object-fit:scale-down!important;object-fit:scale-down!important}.object-fit-sm-none{-o-object-fit:none!important;object-fit:none!important}.d-sm-inline{display:inline!important}.d-sm-inline-block{display:inline-block!important}.d-sm-block{display:block!important}.d-sm-grid{display:grid!important}.d-sm-inline-grid{display:inline-grid!important}.d-sm-table{display:table!important}.d-sm-table-row{display:table-row!important}.d-sm-table-cell{display:table-cell!important}.d-sm-flex{display:flex!important}.d-sm-inline-flex{display:inline-flex!important}.d-sm-none{display:none!important}.flex-sm-fill{flex:1 1 auto!important}.flex-sm-row{flex-direction:row!important}.flex-sm-column{flex-direction:column!important}.flex-sm-row-reverse{flex-direction:row-reverse!important}.flex-sm-column-reverse{flex-direction:column-reverse!important}.flex-sm-grow-0{flex-grow:0!important}.flex-sm-grow-1{flex-grow:1!important}.flex-sm-shrink-0{flex-shrink:0!important}.flex-sm-shrink-1{flex-shrink:1!important}.flex-sm-wrap{flex-wrap:wrap!important}.flex-sm-nowrap{flex-wrap:nowrap!important}.flex-sm-wrap-reverse{flex-wrap:wrap-reverse!important}.justify-content-sm-start{justify-content:flex-start!important}.justify-content-sm-end{justify-content:flex-end!important}.justify-content-sm-center{justify-content:center!important}.justify-content-sm-between{justify-content:space-between!important}.justify-content-sm-around{justify-content:space-around!important}.justify-content-sm-evenly{justify-content:space-evenly!important}.align-items-sm-start{align-items:flex-start!important}.align-items-sm-end{align-items:flex-end!important}.align-items-sm-center{align-items:center!important}.align-items-sm-baseline{align-items:baseline!important}.align-items-sm-stretch{align-items:stretch!important}.align-content-sm-start{align-content:flex-start!important}.align-content-sm-end{align-content:flex-end!important}.align-content-sm-center{align-content:center!important}.align-content-sm-between{align-content:space-between!important}.align-content-sm-around{align-content:space-around!important}.align-content-sm-stretch{align-content:stretch!important}.align-self-sm-auto{align-self:auto!important}.align-self-sm-start{align-self:flex-start!important}.align-self-sm-end{align-self:flex-end!important}.align-self-sm-center{align-self:center!important}.align-self-sm-baseline{align-self:baseline!important}.align-self-sm-stretch{align-self:stretch!important}.order-sm-first{order:-1!important}.order-sm-0{order:0!important}.order-sm-1{order:1!important}.order-sm-2{order:2!important}.order-sm-3{order:3!important}.order-sm-4{order:4!important}.order-sm-5{order:5!important}.order-sm-last{order:6!important}.m-sm-0{margin:0!important}.m-sm-1{margin:.25rem!important}.m-sm-2{margin:.5rem!important}.m-sm-3{margin:1rem!important}.m-sm-4{margin:1.5rem!important}.m-sm-5{margin:3rem!important}.m-sm-auto{margin:auto!important}.mx-sm-0{margin-right:0!important;margin-left:0!important}.mx-sm-1{margin-right:.25rem!important;margin-left:.25rem!important}.mx-sm-2{margin-right:.5rem!important;margin-left:.5rem!important}.mx-sm-3{margin-right:1rem!important;margin-left:1rem!important}.mx-sm-4{margin-right:1.5rem!important;margin-left:1.5rem!important}.mx-sm-5{margin-right:3rem!important;margin-left:3rem!important}.mx-sm-auto{margin-right:auto!important;margin-left:auto!important}.my-sm-0{margin-top:0!important;margin-bottom:0!important}.my-sm-1{margin-top:.25rem!important;margin-bottom:.25rem!important}.my-sm-2{margin-top:.5rem!important;margin-bottom:.5rem!important}.my-sm-3{margin-top:1rem!important;margin-bottom:1rem!important}.my-sm-4{margin-top:1.5rem!important;margin-bottom:1.5rem!important}.my-sm-5{margin-top:3rem!important;margin-bottom:3rem!important}.my-sm-auto{margin-top:auto!important;margin-bottom:auto!important}.mt-sm-0{margin-top:0!important}.mt-sm-1{margin-top:.25rem!important}.mt-sm-2{margin-top:.5rem!important}.mt-sm-3{margin-top:1rem!important}.mt-sm-4{margin-top:1.5rem!important}.mt-sm-5{margin-top:3rem!important}.mt-sm-auto{margin-top:auto!important}.me-sm-0{margin-right:0!important}.me-sm-1{margin-right:.25rem!important}.me-sm-2{margin-right:.5rem!important}.me-sm-3{margin-right:1rem!important}.me-sm-4{margin-right:1.5rem!important}.me-sm-5{margin-right:3rem!important}.me-sm-auto{margin-right:auto!important}.mb-sm-0{margin-bottom:0!important}.mb-sm-1{margin-bottom:.25rem!important}.mb-sm-2{margin-bottom:.5rem!important}.mb-sm-3{margin-bottom:1rem!important}.mb-sm-4{margin-bottom:1.5rem!important}.mb-sm-5{margin-bottom:3rem!important}.mb-sm-auto{margin-bottom:auto!important}.ms-sm-0{margin-left:0!important}.ms-sm-1{margin-left:.25rem!important}.ms-sm-2{margin-left:.5rem!important}.ms-sm-3{margin-left:1rem!important}.ms-sm-4{margin-left:1.5rem!important}.ms-sm-5{margin-left:3rem!important}.ms-sm-auto{margin-left:auto!important}.p-sm-0{padding:0!important}.p-sm-1{padding:.25rem!important}.p-sm-2{padding:.5rem!important}.p-sm-3{padding:1rem!important}.p-sm-4{padding:1.5rem!important}.p-sm-5{padding:3rem!important}.px-sm-0{padding-right:0!important;padding-left:0!important}.px-sm-1{padding-right:.25rem!important;padding-left:.25rem!important}.px-sm-2{padding-right:.5rem!important;padding-left:.5rem!important}.px-sm-3{padding-right:1rem!important;padding-left:1rem!important}.px-sm-4{padding-right:1.5rem!important;padding-left:1.5rem!important}.px-sm-5{padding-right:3rem!important;padding-left:3rem!important}.py-sm-0{padding-top:0!important;padding-bottom:0!important}.py-sm-1{padding-top:.25rem!important;padding-bottom:.25rem!important}.py-sm-2{padding-top:.5rem!important;padding-bottom:.5rem!important}.py-sm-3{padding-top:1rem!important;padding-bottom:1rem!important}.py-sm-4{padding-top:1.5rem!important;padding-bottom:1.5rem!important}.py-sm-5{padding-top:3rem!important;padding-bottom:3rem!important}.pt-sm-0{padding-top:0!important}.pt-sm-1{padding-top:.25rem!important}.pt-sm-2{padding-top:.5rem!important}.pt-sm-3{padding-top:1rem!important}.pt-sm-4{padding-top:1.5rem!important}.pt-sm-5{padding-top:3rem!important}.pe-sm-0{padding-right:0!important}.pe-sm-1{padding-right:.25rem!important}.pe-sm-2{padding-right:.5rem!important}.pe-sm-3{padding-right:1rem!important}.pe-sm-4{padding-right:1.5rem!important}.pe-sm-5{padding-right:3rem!important}.pb-sm-0{padding-bottom:0!important}.pb-sm-1{padding-bottom:.25rem!important}.pb-sm-2{padding-bottom:.5rem!important}.pb-sm-3{padding-bottom:1rem!important}.pb-sm-4{padding-bottom:1.5rem!important}.pb-sm-5{padding-bottom:3rem!important}.ps-sm-0{padding-left:0!important}.ps-sm-1{padding-left:.25rem!important}.ps-sm-2{padding-left:.5rem!important}.ps-sm-3{padding-left:1rem!important}.ps-sm-4{padding-left:1.5rem!important}.ps-sm-5{padding-left:3rem!important}.gap-sm-0{gap:0!important}.gap-sm-1{gap:.25rem!important}.gap-sm-2{gap:.5rem!important}.gap-sm-3{gap:1rem!important}.gap-sm-4{gap:1.5rem!important}.gap-sm-5{gap:3rem!important}.row-gap-sm-0{row-gap:0!important}.row-gap-sm-1{row-gap:.25rem!important}.row-gap-sm-2{row-gap:.5rem!important}.row-gap-sm-3{row-gap:1rem!important}.row-gap-sm-4{row-gap:1.5rem!important}.row-gap-sm-5{row-gap:3rem!important}.column-gap-sm-0{-moz-column-gap:0!important;column-gap:0!important}.column-gap-sm-1{-moz-column-gap:0.25rem!important;column-gap:.25rem!important}.column-gap-sm-2{-moz-column-gap:0.5rem!important;column-gap:.5rem!important}.column-gap-sm-3{-moz-column-gap:1rem!important;column-gap:1rem!important}.column-gap-sm-4{-moz-column-gap:1.5rem!important;column-gap:1.5rem!important}.column-gap-sm-5{-moz-column-gap:3rem!important;column-gap:3rem!important}.text-sm-start{text-align:left!important}.text-sm-end{text-align:right!important}.text-sm-center{text-align:center!important}}@media (min-width:768px){.float-md-start{float:left!important}.float-md-end{float:right!important}.float-md-none{float:none!important}.object-fit-md-contain{-o-object-fit:contain!important;object-fit:contain!important}.object-fit-md-cover{-o-object-fit:cover!important;object-fit:cover!important}.object-fit-md-fill{-o-object-fit:fill!important;object-fit:fill!important}.object-fit-md-scale{-o-object-fit:scale-down!important;object-fit:scale-down!important}.object-fit-md-none{-o-object-fit:none!important;object-fit:none!important}.d-md-inline{display:inline!important}.d-md-inline-block{display:inline-block!important}.d-md-block{display:block!important}.d-md-grid{display:grid!important}.d-md-inline-grid{display:inline-grid!important}.d-md-table{display:table!important}.d-md-table-row{display:table-row!important}.d-md-table-cell{display:table-cell!important}.d-md-flex{display:flex!important}.d-md-inline-flex{display:inline-flex!important}.d-md-none{display:none!important}.flex-md-fill{flex:1 1 auto!important}.flex-md-row{flex-direction:row!important}.flex-md-column{flex-direction:column!important}.flex-md-row-reverse{flex-direction:row-reverse!important}.flex-md-column-reverse{flex-direction:column-reverse!important}.flex-md-grow-0{flex-grow:0!important}.flex-md-grow-1{flex-grow:1!important}.flex-md-shrink-0{flex-shrink:0!important}.flex-md-shrink-1{flex-shrink:1!important}.flex-md-wrap{flex-wrap:wrap!important}.flex-md-nowrap{flex-wrap:nowrap!important}.flex-md-wrap-reverse{flex-wrap:wrap-reverse!important}.justify-content-md-start{justify-content:flex-start!important}.justify-content-md-end{justify-content:flex-end!important}.justify-content-md-center{justify-content:center!important}.justify-content-md-between{justify-content:space-between!important}.justify-content-md-around{justify-content:space-around!important}.justify-content-md-evenly{justify-content:space-evenly!important}.align-items-md-start{align-items:flex-start!important}.align-items-md-end{align-items:flex-end!important}.align-items-md-center{align-items:center!important}.align-items-md-baseline{align-items:baseline!important}.align-items-md-stretch{align-items:stretch!important}.align-content-md-start{align-content:flex-start!important}.align-content-md-end{align-content:flex-end!important}.align-content-md-center{align-content:center!important}.align-content-md-between{align-content:space-between!important}.align-content-md-around{align-content:space-around!important}.align-content-md-stretch{align-content:stretch!important}.align-self-md-auto{align-self:auto!important}.align-self-md-start{align-self:flex-start!important}.align-self-md-end{align-self:flex-end!important}.align-self-md-center{align-self:center!important}.align-self-md-baseline{align-self:baseline!important}.align-self-md-stretch{align-self:stretch!important}.order-md-first{order:-1!important}.order-md-0{order:0!important}.order-md-1{order:1!important}.order-md-2{order:2!important}.order-md-3{order:3!important}.order-md-4{order:4!important}.order-md-5{order:5!important}.order-md-last{order:6!important}.m-md-0{margin:0!important}.m-md-1{margin:.25rem!important}.m-md-2{margin:.5rem!important}.m-md-3{margin:1rem!important}.m-md-4{margin:1.5rem!important}.m-md-5{margin:3rem!important}.m-md-auto{margin:auto!important}.mx-md-0{margin-right:0!important;margin-left:0!important}.mx-md-1{margin-right:.25rem!important;margin-left:.25rem!important}.mx-md-2{margin-right:.5rem!important;margin-left:.5rem!important}.mx-md-3{margin-right:1rem!important;margin-left:1rem!important}.mx-md-4{margin-right:1.5rem!important;margin-left:1.5rem!important}.mx-md-5{margin-right:3rem!important;margin-left:3rem!important}.mx-md-auto{margin-right:auto!important;margin-left:auto!important}.my-md-0{margin-top:0!important;margin-bottom:0!important}.my-md-1{margin-top:.25rem!important;margin-bottom:.25rem!important}.my-md-2{margin-top:.5rem!important;margin-bottom:.5rem!important}.my-md-3{margin-top:1rem!important;margin-bottom:1rem!important}.my-md-4{margin-top:1.5rem!important;margin-bottom:1.5rem!important}.my-md-5{margin-top:3rem!important;margin-bottom:3rem!important}.my-md-auto{margin-top:auto!important;margin-bottom:auto!important}.mt-md-0{margin-top:0!important}.mt-md-1{margin-top:.25rem!important}.mt-md-2{margin-top:.5rem!important}.mt-md-3{margin-top:1rem!important}.mt-md-4{margin-top:1.5rem!important}.mt-md-5{margin-top:3rem!important}.mt-md-auto{margin-top:auto!important}.me-md-0{margin-right:0!important}.me-md-1{margin-right:.25rem!important}.me-md-2{margin-right:.5rem!important}.me-md-3{margin-right:1rem!important}.me-md-4{margin-right:1.5rem!important}.me-md-5{margin-right:3rem!important}.me-md-auto{margin-right:auto!important}.mb-md-0{margin-bottom:0!important}.mb-md-1{margin-bottom:.25rem!important}.mb-md-2{margin-bottom:.5rem!important}.mb-md-3{margin-bottom:1rem!important}.mb-md-4{margin-bottom:1.5rem!important}.mb-md-5{margin-bottom:3rem!important}.mb-md-auto{margin-bottom:auto!important}.ms-md-0{margin-left:0!important}.ms-md-1{margin-left:.25rem!important}.ms-md-2{margin-left:.5rem!important}.ms-md-3{margin-left:1rem!important}.ms-md-4{margin-left:1.5rem!important}.ms-md-5{margin-left:3rem!important}.ms-md-auto{margin-left:auto!important}.p-md-0{padding:0!important}.p-md-1{padding:.25rem!important}.p-md-2{padding:.5rem!important}.p-md-3{padding:1rem!important}.p-md-4{padding:1.5rem!important}.p-md-5{padding:3rem!important}.px-md-0{padding-right:0!important;padding-left:0!important}.px-md-1{padding-right:.25rem!important;padding-left:.25rem!important}.px-md-2{padding-right:.5rem!important;padding-left:.5rem!important}.px-md-3{padding-right:1rem!important;padding-left:1rem!important}.px-md-4{padding-right:1.5rem!important;padding-left:1.5rem!important}.px-md-5{padding-right:3rem!important;padding-left:3rem!important}.py-md-0{padding-top:0!important;padding-bottom:0!important}.py-md-1{padding-top:.25rem!important;padding-bottom:.25rem!important}.py-md-2{padding-top:.5rem!important;padding-bottom:.5rem!important}.py-md-3{padding-top:1rem!important;padding-bottom:1rem!important}.py-md-4{padding-top:1.5rem!important;padding-bottom:1.5rem!important}.py-md-5{padding-top:3rem!important;padding-bottom:3rem!important}.pt-md-0{padding-top:0!important}.pt-md-1{padding-top:.25rem!important}.pt-md-2{padding-top:.5rem!important}.pt-md-3{padding-top:1rem!important}.pt-md-4{padding-top:1.5rem!important}.pt-md-5{padding-top:3rem!important}.pe-md-0{padding-right:0!important}.pe-md-1{padding-right:.25rem!important}.pe-md-2{padding-right:.5rem!important}.pe-md-3{padding-right:1rem!important}.pe-md-4{padding-right:1.5rem!important}.pe-md-5{padding-right:3rem!important}.pb-md-0{padding-bottom:0!important}.pb-md-1{padding-bottom:.25rem!important}.pb-md-2{padding-bottom:.5rem!important}.pb-md-3{padding-bottom:1rem!important}.pb-md-4{padding-bottom:1.5rem!important}.pb-md-5{padding-bottom:3rem!important}.ps-md-0{padding-left:0!important}.ps-md-1{padding-left:.25rem!important}.ps-md-2{padding-left:.5rem!important}.ps-md-3{padding-left:1rem!important}.ps-md-4{padding-left:1.5rem!important}.ps-md-5{padding-left:3rem!important}.gap-md-0{gap:0!important}.gap-md-1{gap:.25rem!important}.gap-md-2{gap:.5rem!important}.gap-md-3{gap:1rem!important}.gap-md-4{gap:1.5rem!important}.gap-md-5{gap:3rem!important}.row-gap-md-0{row-gap:0!important}.row-gap-md-1{row-gap:.25rem!important}.row-gap-md-2{row-gap:.5rem!important}.row-gap-md-3{row-gap:1rem!important}.row-gap-md-4{row-gap:1.5rem!important}.row-gap-md-5{row-gap:3rem!important}.column-gap-md-0{-moz-column-gap:0!important;column-gap:0!important}.column-gap-md-1{-moz-column-gap:0.25rem!important;column-gap:.25rem!important}.column-gap-md-2{-moz-column-gap:0.5rem!important;column-gap:.5rem!important}.column-gap-md-3{-moz-column-gap:1rem!important;column-gap:1rem!important}.column-gap-md-4{-moz-column-gap:1.5rem!important;column-gap:1.5rem!important}.column-gap-md-5{-moz-column-gap:3rem!important;column-gap:3rem!important}.text-md-start{text-align:left!important}.text-md-end{text-align:right!important}.text-md-center{text-align:center!important}}@media (min-width:992px){.float-lg-start{float:left!important}.float-lg-end{float:right!important}.float-lg-none{float:none!important}.object-fit-lg-contain{-o-object-fit:contain!important;object-fit:contain!important}.object-fit-lg-cover{-o-object-fit:cover!important;object-fit:cover!important}.object-fit-lg-fill{-o-object-fit:fill!important;object-fit:fill!important}.object-fit-lg-scale{-o-object-fit:scale-down!important;object-fit:scale-down!important}.object-fit-lg-none{-o-object-fit:none!important;object-fit:none!important}.d-lg-inline{display:inline!important}.d-lg-inline-block{display:inline-block!important}.d-lg-block{display:block!important}.d-lg-grid{display:grid!important}.d-lg-inline-grid{display:inline-grid!important}.d-lg-table{display:table!important}.d-lg-table-row{display:table-row!important}.d-lg-table-cell{display:table-cell!important}.d-lg-flex{display:flex!important}.d-lg-inline-flex{display:inline-flex!important}.d-lg-none{display:none!important}.flex-lg-fill{flex:1 1 auto!important}.flex-lg-row{flex-direction:row!important}.flex-lg-column{flex-direction:column!important}.flex-lg-row-reverse{flex-direction:row-reverse!important}.flex-lg-column-reverse{flex-direction:column-reverse!important}.flex-lg-grow-0{flex-grow:0!important}.flex-lg-grow-1{flex-grow:1!important}.flex-lg-shrink-0{flex-shrink:0!important}.flex-lg-shrink-1{flex-shrink:1!important}.flex-lg-wrap{flex-wrap:wrap!important}.flex-lg-nowrap{flex-wrap:nowrap!important}.flex-lg-wrap-reverse{flex-wrap:wrap-reverse!important}.justify-content-lg-start{justify-content:flex-start!important}.justify-content-lg-end{justify-content:flex-end!important}.justify-content-lg-center{justify-content:center!important}.justify-content-lg-between{justify-content:space-between!important}.justify-content-lg-around{justify-content:space-around!important}.justify-content-lg-evenly{justify-content:space-evenly!important}.align-items-lg-start{align-items:flex-start!important}.align-items-lg-end{align-items:flex-end!important}.align-items-lg-center{align-items:center!important}.align-items-lg-baseline{align-items:baseline!important}.align-items-lg-stretch{align-items:stretch!important}.align-content-lg-start{align-content:flex-start!important}.align-content-lg-end{align-content:flex-end!important}.align-content-lg-center{align-content:center!important}.align-content-lg-between{align-content:space-between!important}.align-content-lg-around{align-content:space-around!important}.align-content-lg-stretch{align-content:stretch!important}.align-self-lg-auto{align-self:auto!important}.align-self-lg-start{align-self:flex-start!important}.align-self-lg-end{align-self:flex-end!important}.align-self-lg-center{align-self:center!important}.align-self-lg-baseline{align-self:baseline!important}.align-self-lg-stretch{align-self:stretch!important}.order-lg-first{order:-1!important}.order-lg-0{order:0!important}.order-lg-1{order:1!important}.order-lg-2{order:2!important}.order-lg-3{order:3!important}.order-lg-4{order:4!important}.order-lg-5{order:5!important}.order-lg-last{order:6!important}.m-lg-0{margin:0!important}.m-lg-1{margin:.25rem!important}.m-lg-2{margin:.5rem!important}.m-lg-3{margin:1rem!important}.m-lg-4{margin:1.5rem!important}.m-lg-5{margin:3rem!important}.m-lg-auto{margin:auto!important}.mx-lg-0{margin-right:0!important;margin-left:0!important}.mx-lg-1{margin-right:.25rem!important;margin-left:.25rem!important}.mx-lg-2{margin-right:.5rem!important;margin-left:.5rem!important}.mx-lg-3{margin-right:1rem!important;margin-left:1rem!important}.mx-lg-4{margin-right:1.5rem!important;margin-left:1.5rem!important}.mx-lg-5{margin-right:3rem!important;margin-left:3rem!important}.mx-lg-auto{margin-right:auto!important;margin-left:auto!important}.my-lg-0{margin-top:0!important;margin-bottom:0!important}.my-lg-1{margin-top:.25rem!important;margin-bottom:.25rem!important}.my-lg-2{margin-top:.5rem!important;margin-bottom:.5rem!important}.my-lg-3{margin-top:1rem!important;margin-bottom:1rem!important}.my-lg-4{margin-top:1.5rem!important;margin-bottom:1.5rem!important}.my-lg-5{margin-top:3rem!important;margin-bottom:3rem!important}.my-lg-auto{margin-top:auto!important;margin-bottom:auto!important}.mt-lg-0{margin-top:0!important}.mt-lg-1{margin-top:.25rem!important}.mt-lg-2{margin-top:.5rem!important}.mt-lg-3{margin-top:1rem!important}.mt-lg-4{margin-top:1.5rem!important}.mt-lg-5{margin-top:3rem!important}.mt-lg-auto{margin-top:auto!important}.me-lg-0{margin-right:0!important}.me-lg-1{margin-right:.25rem!important}.me-lg-2{margin-right:.5rem!important}.me-lg-3{margin-right:1rem!important}.me-lg-4{margin-right:1.5rem!important}.me-lg-5{margin-right:3rem!important}.me-lg-auto{margin-right:auto!important}.mb-lg-0{margin-bottom:0!important}.mb-lg-1{margin-bottom:.25rem!important}.mb-lg-2{margin-bottom:.5rem!important}.mb-lg-3{margin-bottom:1rem!important}.mb-lg-4{margin-bottom:1.5rem!important}.mb-lg-5{margin-bottom:3rem!important}.mb-lg-auto{margin-bottom:auto!important}.ms-lg-0{margin-left:0!important}.ms-lg-1{margin-left:.25rem!important}.ms-lg-2{margin-left:.5rem!important}.ms-lg-3{margin-left:1rem!important}.ms-lg-4{margin-left:1.5rem!important}.ms-lg-5{margin-left:3rem!important}.ms-lg-auto{margin-left:auto!important}.p-lg-0{padding:0!important}.p-lg-1{padding:.25rem!important}.p-lg-2{padding:.5rem!important}.p-lg-3{padding:1rem!important}.p-lg-4{padding:1.5rem!important}.p-lg-5{padding:3rem!important}.px-lg-0{padding-right:0!important;padding-left:0!important}.px-lg-1{padding-right:.25rem!important;padding-left:.25rem!important}.px-lg-2{padding-right:.5rem!important;padding-left:.5rem!important}.px-lg-3{padding-right:1rem!important;padding-left:1rem!important}.px-lg-4{padding-right:1.5rem!important;padding-left:1.5rem!important}.px-lg-5{padding-right:3rem!important;padding-left:3rem!important}.py-lg-0{padding-top:0!important;padding-bottom:0!important}.py-lg-1{padding-top:.25rem!important;padding-bottom:.25rem!important}.py-lg-2{padding-top:.5rem!important;padding-bottom:.5rem!important}.py-lg-3{padding-top:1rem!important;padding-bottom:1rem!important}.py-lg-4{padding-top:1.5rem!important;padding-bottom:1.5rem!important}.py-lg-5{padding-top:3rem!important;padding-bottom:3rem!important}.pt-lg-0{padding-top:0!important}.pt-lg-1{padding-top:.25rem!important}.pt-lg-2{padding-top:.5rem!important}.pt-lg-3{padding-top:1rem!important}.pt-lg-4{padding-top:1.5rem!important}.pt-lg-5{padding-top:3rem!important}.pe-lg-0{padding-right:0!important}.pe-lg-1{padding-right:.25rem!important}.pe-lg-2{padding-right:.5rem!important}.pe-lg-3{padding-right:1rem!important}.pe-lg-4{padding-right:1.5rem!important}.pe-lg-5{padding-right:3rem!important}.pb-lg-0{padding-bottom:0!important}.pb-lg-1{padding-bottom:.25rem!important}.pb-lg-2{padding-bottom:.5rem!important}.pb-lg-3{padding-bottom:1rem!important}.pb-lg-4{padding-bottom:1.5rem!important}.pb-lg-5{padding-bottom:3rem!important}.ps-lg-0{padding-left:0!important}.ps-lg-1{padding-left:.25rem!important}.ps-lg-2{padding-left:.5rem!important}.ps-lg-3{padding-left:1rem!important}.ps-lg-4{padding-left:1.5rem!important}.ps-lg-5{padding-left:3rem!important}.gap-lg-0{gap:0!important}.gap-lg-1{gap:.25rem!important}.gap-lg-2{gap:.5rem!important}.gap-lg-3{gap:1rem!important}.gap-lg-4{gap:1.5rem!important}.gap-lg-5{gap:3rem!important}.row-gap-lg-0{row-gap:0!important}.row-gap-lg-1{row-gap:.25rem!important}.row-gap-lg-2{row-gap:.5rem!important}.row-gap-lg-3{row-gap:1rem!important}.row-gap-lg-4{row-gap:1.5rem!important}.row-gap-lg-5{row-gap:3rem!important}.column-gap-lg-0{-moz-column-gap:0!important;column-gap:0!important}.column-gap-lg-1{-moz-column-gap:0.25rem!important;column-gap:.25rem!important}.column-gap-lg-2{-moz-column-gap:0.5rem!important;column-gap:.5rem!important}.column-gap-lg-3{-moz-column-gap:1rem!important;column-gap:1rem!important}.column-gap-lg-4{-moz-column-gap:1.5rem!important;column-gap:1.5rem!important}.column-gap-lg-5{-moz-column-gap:3rem!important;column-gap:3rem!important}.text-lg-start{text-align:left!important}.text-lg-end{text-align:right!important}.text-lg-center{text-align:center!important}}@media (min-width:1200px){.float-xl-start{float:left!important}.float-xl-end{float:right!important}.float-xl-none{float:none!important}.object-fit-xl-contain{-o-object-fit:contain!important;object-fit:contain!important}.object-fit-xl-cover{-o-object-fit:cover!important;object-fit:cover!important}.object-fit-xl-fill{-o-object-fit:fill!important;object-fit:fill!important}.object-fit-xl-scale{-o-object-fit:scale-down!important;object-fit:scale-down!important}.object-fit-xl-none{-o-object-fit:none!important;object-fit:none!important}.d-xl-inline{display:inline!important}.d-xl-inline-block{display:inline-block!important}.d-xl-block{display:block!important}.d-xl-grid{display:grid!important}.d-xl-inline-grid{display:inline-grid!important}.d-xl-table{display:table!important}.d-xl-table-row{display:table-row!important}.d-xl-table-cell{display:table-cell!important}.d-xl-flex{display:flex!important}.d-xl-inline-flex{display:inline-flex!important}.d-xl-none{display:none!important}.flex-xl-fill{flex:1 1 auto!important}.flex-xl-row{flex-direction:row!important}.flex-xl-column{flex-direction:column!important}.flex-xl-row-reverse{flex-direction:row-reverse!important}.flex-xl-column-reverse{flex-direction:column-reverse!important}.flex-xl-grow-0{flex-grow:0!important}.flex-xl-grow-1{flex-grow:1!important}.flex-xl-shrink-0{flex-shrink:0!important}.flex-xl-shrink-1{flex-shrink:1!important}.flex-xl-wrap{flex-wrap:wrap!important}.flex-xl-nowrap{flex-wrap:nowrap!important}.flex-xl-wrap-reverse{flex-wrap:wrap-reverse!important}.justify-content-xl-start{justify-content:flex-start!important}.justify-content-xl-end{justify-content:flex-end!important}.justify-content-xl-center{justify-content:center!important}.justify-content-xl-between{justify-content:space-between!important}.justify-content-xl-around{justify-content:space-around!important}.justify-content-xl-evenly{justify-content:space-evenly!important}.align-items-xl-start{align-items:flex-start!important}.align-items-xl-end{align-items:flex-end!important}.align-items-xl-center{align-items:center!important}.align-items-xl-baseline{align-items:baseline!important}.align-items-xl-stretch{align-items:stretch!important}.align-content-xl-start{align-content:flex-start!important}.align-content-xl-end{align-content:flex-end!important}.align-content-xl-center{align-content:center!important}.align-content-xl-between{align-content:space-between!important}.align-content-xl-around{align-content:space-around!important}.align-content-xl-stretch{align-content:stretch!important}.align-self-xl-auto{align-self:auto!important}.align-self-xl-start{align-self:flex-start!important}.align-self-xl-end{align-self:flex-end!important}.align-self-xl-center{align-self:center!important}.align-self-xl-baseline{align-self:baseline!important}.align-self-xl-stretch{align-self:stretch!important}.order-xl-first{order:-1!important}.order-xl-0{order:0!important}.order-xl-1{order:1!important}.order-xl-2{order:2!important}.order-xl-3{order:3!important}.order-xl-4{order:4!important}.order-xl-5{order:5!important}.order-xl-last{order:6!important}.m-xl-0{margin:0!important}.m-xl-1{margin:.25rem!important}.m-xl-2{margin:.5rem!important}.m-xl-3{margin:1rem!important}.m-xl-4{margin:1.5rem!important}.m-xl-5{margin:3rem!important}.m-xl-auto{margin:auto!important}.mx-xl-0{margin-right:0!important;margin-left:0!important}.mx-xl-1{margin-right:.25rem!important;margin-left:.25rem!important}.mx-xl-2{margin-right:.5rem!important;margin-left:.5rem!important}.mx-xl-3{margin-right:1rem!important;margin-left:1rem!important}.mx-xl-4{margin-right:1.5rem!important;margin-left:1.5rem!important}.mx-xl-5{margin-right:3rem!important;margin-left:3rem!important}.mx-xl-auto{margin-right:auto!important;margin-left:auto!important}.my-xl-0{margin-top:0!important;margin-bottom:0!important}.my-xl-1{margin-top:.25rem!important;margin-bottom:.25rem!important}.my-xl-2{margin-top:.5rem!important;margin-bottom:.5rem!important}.my-xl-3{margin-top:1rem!important;margin-bottom:1rem!important}.my-xl-4{margin-top:1.5rem!important;margin-bottom:1.5rem!important}.my-xl-5{margin-top:3rem!important;margin-bottom:3rem!important}.my-xl-auto{margin-top:auto!important;margin-bottom:auto!important}.mt-xl-0{margin-top:0!important}.mt-xl-1{margin-top:.25rem!important}.mt-xl-2{margin-top:.5rem!important}.mt-xl-3{margin-top:1rem!important}.mt-xl-4{margin-top:1.5rem!important}.mt-xl-5{margin-top:3rem!important}.mt-xl-auto{margin-top:auto!important}.me-xl-0{margin-right:0!important}.me-xl-1{margin-right:.25rem!important}.me-xl-2{margin-right:.5rem!important}.me-xl-3{margin-right:1rem!important}.me-xl-4{margin-right:1.5rem!important}.me-xl-5{margin-right:3rem!important}.me-xl-auto{margin-right:auto!important}.mb-xl-0{margin-bottom:0!important}.mb-xl-1{margin-bottom:.25rem!important}.mb-xl-2{margin-bottom:.5rem!important}.mb-xl-3{margin-bottom:1rem!important}.mb-xl-4{margin-bottom:1.5rem!important}.mb-xl-5{margin-bottom:3rem!important}.mb-xl-auto{margin-bottom:auto!important}.ms-xl-0{margin-left:0!important}.ms-xl-1{margin-left:.25rem!important}.ms-xl-2{margin-left:.5rem!important}.ms-xl-3{margin-left:1rem!important}.ms-xl-4{margin-left:1.5rem!important}.ms-xl-5{margin-left:3rem!important}.ms-xl-auto{margin-left:auto!important}.p-xl-0{padding:0!important}.p-xl-1{padding:.25rem!important}.p-xl-2{padding:.5rem!important}.p-xl-3{padding:1rem!important}.p-xl-4{padding:1.5rem!important}.p-xl-5{padding:3rem!important}.px-xl-0{padding-right:0!important;padding-left:0!important}.px-xl-1{padding-right:.25rem!important;padding-left:.25rem!important}.px-xl-2{padding-right:.5rem!important;padding-left:.5rem!important}.px-xl-3{padding-right:1rem!important;padding-left:1rem!important}.px-xl-4{padding-right:1.5rem!important;padding-left:1.5rem!important}.px-xl-5{padding-right:3rem!important;padding-left:3rem!important}.py-xl-0{padding-top:0!important;padding-bottom:0!important}.py-xl-1{padding-top:.25rem!important;padding-bottom:.25rem!important}.py-xl-2{padding-top:.5rem!important;padding-bottom:.5rem!important}.py-xl-3{padding-top:1rem!important;padding-bottom:1rem!important}.py-xl-4{padding-top:1.5rem!important;padding-bottom:1.5rem!important}.py-xl-5{padding-top:3rem!important;padding-bottom:3rem!important}.pt-xl-0{padding-top:0!important}.pt-xl-1{padding-top:.25rem!important}.pt-xl-2{padding-top:.5rem!important}.pt-xl-3{padding-top:1rem!important}.pt-xl-4{padding-top:1.5rem!important}.pt-xl-5{padding-top:3rem!important}.pe-xl-0{padding-right:0!important}.pe-xl-1{padding-right:.25rem!important}.pe-xl-2{padding-right:.5rem!important}.pe-xl-3{padding-right:1rem!important}.pe-xl-4{padding-right:1.5rem!important}.pe-xl-5{padding-right:3rem!important}.pb-xl-0{padding-bottom:0!important}.pb-xl-1{padding-bottom:.25rem!important}.pb-xl-2{padding-bottom:.5rem!important}.pb-xl-3{padding-bottom:1rem!important}.pb-xl-4{padding-bottom:1.5rem!important}.pb-xl-5{padding-bottom:3rem!important}.ps-xl-0{padding-left:0!important}.ps-xl-1{padding-left:.25rem!important}.ps-xl-2{padding-left:.5rem!important}.ps-xl-3{padding-left:1rem!important}.ps-xl-4{padding-left:1.5rem!important}.ps-xl-5{padding-left:3rem!important}.gap-xl-0{gap:0!important}.gap-xl-1{gap:.25rem!important}.gap-xl-2{gap:.5rem!important}.gap-xl-3{gap:1rem!important}.gap-xl-4{gap:1.5rem!important}.gap-xl-5{gap:3rem!important}.row-gap-xl-0{row-gap:0!important}.row-gap-xl-1{row-gap:.25rem!important}.row-gap-xl-2{row-gap:.5rem!important}.row-gap-xl-3{row-gap:1rem!important}.row-gap-xl-4{row-gap:1.5rem!important}.row-gap-xl-5{row-gap:3rem!important}.column-gap-xl-0{-moz-column-gap:0!important;column-gap:0!important}.column-gap-xl-1{-moz-column-gap:0.25rem!important;column-gap:.25rem!important}.column-gap-xl-2{-moz-column-gap:0.5rem!important;column-gap:.5rem!important}.column-gap-xl-3{-moz-column-gap:1rem!important;column-gap:1rem!important}.column-gap-xl-4{-moz-column-gap:1.5rem!important;column-gap:1.5rem!important}.column-gap-xl-5{-moz-column-gap:3rem!important;column-gap:3rem!important}.text-xl-start{text-align:left!important}.text-xl-end{text-align:right!important}.text-xl-center{text-align:center!important}}@media (min-width:1400px){.float-xxl-start{float:left!important}.float-xxl-end{float:right!important}.float-xxl-none{float:none!important}.object-fit-xxl-contain{-o-object-fit:contain!important;object-fit:contain!important}.object-fit-xxl-cover{-o-object-fit:cover!important;object-fit:cover!important}.object-fit-xxl-fill{-o-object-fit:fill!important;object-fit:fill!important}.object-fit-xxl-scale{-o-object-fit:scale-down!important;object-fit:scale-down!important}.object-fit-xxl-none{-o-object-fit:none!important;object-fit:none!important}.d-xxl-inline{display:inline!important}.d-xxl-inline-block{display:inline-block!important}.d-xxl-block{display:block!important}.d-xxl-grid{display:grid!important}.d-xxl-inline-grid{display:inline-grid!important}.d-xxl-table{display:table!important}.d-xxl-table-row{display:table-row!important}.d-xxl-table-cell{display:table-cell!important}.d-xxl-flex{display:flex!important}.d-xxl-inline-flex{display:inline-flex!important}.d-xxl-none{display:none!important}.flex-xxl-fill{flex:1 1 auto!important}.flex-xxl-row{flex-direction:row!important}.flex-xxl-column{flex-direction:column!important}.flex-xxl-row-reverse{flex-direction:row-reverse!important}.flex-xxl-column-reverse{flex-direction:column-reverse!important}.flex-xxl-grow-0{flex-grow:0!important}.flex-xxl-grow-1{flex-grow:1!important}.flex-xxl-shrink-0{flex-shrink:0!important}.flex-xxl-shrink-1{flex-shrink:1!important}.flex-xxl-wrap{flex-wrap:wrap!important}.flex-xxl-nowrap{flex-wrap:nowrap!important}.flex-xxl-wrap-reverse{flex-wrap:wrap-reverse!important}.justify-content-xxl-start{justify-content:flex-start!important}.justify-content-xxl-end{justify-content:flex-end!important}.justify-content-xxl-center{justify-content:center!important}.justify-content-xxl-between{justify-content:space-between!important}.justify-content-xxl-around{justify-content:space-around!important}.justify-content-xxl-evenly{justify-content:space-evenly!important}.align-items-xxl-start{align-items:flex-start!important}.align-items-xxl-end{align-items:flex-end!important}.align-items-xxl-center{align-items:center!important}.align-items-xxl-baseline{align-items:baseline!important}.align-items-xxl-stretch{align-items:stretch!important}.align-content-xxl-start{align-content:flex-start!important}.align-content-xxl-end{align-content:flex-end!important}.align-content-xxl-center{align-content:center!important}.align-content-xxl-between{align-content:space-between!important}.align-content-xxl-around{align-content:space-around!important}.align-content-xxl-stretch{align-content:stretch!important}.align-self-xxl-auto{align-self:auto!important}.align-self-xxl-start{align-self:flex-start!important}.align-self-xxl-end{align-self:flex-end!important}.align-self-xxl-center{align-self:center!important}.align-self-xxl-baseline{align-self:baseline!important}.align-self-xxl-stretch{align-self:stretch!important}.order-xxl-first{order:-1!important}.order-xxl-0{order:0!important}.order-xxl-1{order:1!important}.order-xxl-2{order:2!important}.order-xxl-3{order:3!important}.order-xxl-4{order:4!important}.order-xxl-5{order:5!important}.order-xxl-last{order:6!important}.m-xxl-0{margin:0!important}.m-xxl-1{margin:.25rem!important}.m-xxl-2{margin:.5rem!important}.m-xxl-3{margin:1rem!important}.m-xxl-4{margin:1.5rem!important}.m-xxl-5{margin:3rem!important}.m-xxl-auto{margin:auto!important}.mx-xxl-0{margin-right:0!important;margin-left:0!important}.mx-xxl-1{margin-right:.25rem!important;margin-left:.25rem!important}.mx-xxl-2{margin-right:.5rem!important;margin-left:.5rem!important}.mx-xxl-3{margin-right:1rem!important;margin-left:1rem!important}.mx-xxl-4{margin-right:1.5rem!important;margin-left:1.5rem!important}.mx-xxl-5{margin-right:3rem!important;margin-left:3rem!important}.mx-xxl-auto{margin-right:auto!important;margin-left:auto!important}.my-xxl-0{margin-top:0!important;margin-bottom:0!important}.my-xxl-1{margin-top:.25rem!important;margin-bottom:.25rem!important}.my-xxl-2{margin-top:.5rem!important;margin-bottom:.5rem!important}.my-xxl-3{margin-top:1rem!important;margin-bottom:1rem!important}.my-xxl-4{margin-top:1.5rem!important;margin-bottom:1.5rem!important}.my-xxl-5{margin-top:3rem!important;margin-bottom:3rem!important}.my-xxl-auto{margin-top:auto!important;margin-bottom:auto!important}.mt-xxl-0{margin-top:0!important}.mt-xxl-1{margin-top:.25rem!important}.mt-xxl-2{margin-top:.5rem!important}.mt-xxl-3{margin-top:1rem!important}.mt-xxl-4{margin-top:1.5rem!important}.mt-xxl-5{margin-top:3rem!important}.mt-xxl-auto{margin-top:auto!important}.me-xxl-0{margin-right:0!important}.me-xxl-1{margin-right:.25rem!important}.me-xxl-2{margin-right:.5rem!important}.me-xxl-3{margin-right:1rem!important}.me-xxl-4{margin-right:1.5rem!important}.me-xxl-5{margin-right:3rem!important}.me-xxl-auto{margin-right:auto!important}.mb-xxl-0{margin-bottom:0!important}.mb-xxl-1{margin-bottom:.25rem!important}.mb-xxl-2{margin-bottom:.5rem!important}.mb-xxl-3{margin-bottom:1rem!important}.mb-xxl-4{margin-bottom:1.5rem!important}.mb-xxl-5{margin-bottom:3rem!important}.mb-xxl-auto{margin-bottom:auto!important}.ms-xxl-0{margin-left:0!important}.ms-xxl-1{margin-left:.25rem!important}.ms-xxl-2{margin-left:.5rem!important}.ms-xxl-3{margin-left:1rem!important}.ms-xxl-4{margin-left:1.5rem!important}.ms-xxl-5{margin-left:3rem!important}.ms-xxl-auto{margin-left:auto!important}.p-xxl-0{padding:0!important}.p-xxl-1{padding:.25rem!important}.p-xxl-2{padding:.5rem!important}.p-xxl-3{padding:1rem!important}.p-xxl-4{padding:1.5rem!important}.p-xxl-5{padding:3rem!important}.px-xxl-0{padding-right:0!important;padding-left:0!important}.px-xxl-1{padding-right:.25rem!important;padding-left:.25rem!important}.px-xxl-2{padding-right:.5rem!important;padding-left:.5rem!important}.px-xxl-3{padding-right:1rem!important;padding-left:1rem!important}.px-xxl-4{padding-right:1.5rem!important;padding-left:1.5rem!important}.px-xxl-5{padding-right:3rem!important;padding-left:3rem!important}.py-xxl-0{padding-top:0!important;padding-bottom:0!important}.py-xxl-1{padding-top:.25rem!important;padding-bottom:.25rem!important}.py-xxl-2{padding-top:.5rem!important;padding-bottom:.5rem!important}.py-xxl-3{padding-top:1rem!important;padding-bottom:1rem!important}.py-xxl-4{padding-top:1.5rem!important;padding-bottom:1.5rem!important}.py-xxl-5{padding-top:3rem!important;padding-bottom:3rem!important}.pt-xxl-0{padding-top:0!important}.pt-xxl-1{padding-top:.25rem!important}.pt-xxl-2{padding-top:.5rem!important}.pt-xxl-3{padding-top:1rem!important}.pt-xxl-4{padding-top:1.5rem!important}.pt-xxl-5{padding-top:3rem!important}.pe-xxl-0{padding-right:0!important}.pe-xxl-1{padding-right:.25rem!important}.pe-xxl-2{padding-right:.5rem!important}.pe-xxl-3{padding-right:1rem!important}.pe-xxl-4{padding-right:1.5rem!important}.pe-xxl-5{padding-right:3rem!important}.pb-xxl-0{padding-bottom:0!important}.pb-xxl-1{padding-bottom:.25rem!important}.pb-xxl-2{padding-bottom:.5rem!important}.pb-xxl-3{padding-bottom:1rem!important}.pb-xxl-4{padding-bottom:1.5rem!important}.pb-xxl-5{padding-bottom:3rem!important}.ps-xxl-0{padding-left:0!important}.ps-xxl-1{padding-left:.25rem!important}.ps-xxl-2{padding-left:.5rem!important}.ps-xxl-3{padding-left:1rem!important}.ps-xxl-4{padding-left:1.5rem!important}.ps-xxl-5{padding-left:3rem!important}.gap-xxl-0{gap:0!important}.gap-xxl-1{gap:.25rem!important}.gap-xxl-2{gap:.5rem!important}.gap-xxl-3{gap:1rem!important}.gap-xxl-4{gap:1.5rem!important}.gap-xxl-5{gap:3rem!important}.row-gap-xxl-0{row-gap:0!important}.row-gap-xxl-1{row-gap:.25rem!important}.row-gap-xxl-2{row-gap:.5rem!important}.row-gap-xxl-3{row-gap:1rem!important}.row-gap-xxl-4{row-gap:1.5rem!important}.row-gap-xxl-5{row-gap:3rem!important}.column-gap-xxl-0{-moz-column-gap:0!important;column-gap:0!important}.column-gap-xxl-1{-moz-column-gap:0.25rem!important;column-gap:.25rem!important}.column-gap-xxl-2{-moz-column-gap:0.5rem!important;column-gap:.5rem!important}.column-gap-xxl-3{-moz-column-gap:1rem!important;column-gap:1rem!important}.column-gap-xxl-4{-moz-column-gap:1.5rem!important;column-gap:1.5rem!important}.column-gap-xxl-5{-moz-column-gap:3rem!important;column-gap:3rem!important}.text-xxl-start{text-align:left!important}.text-xxl-end{text-align:right!important}.text-xxl-center{text-align:center!important}}@media (min-width:1200px){.fs-1{font-size:2.5rem!important}.fs-2{font-size:2rem!important}.fs-3{font-size:1.75rem!important}.fs-4{font-size:1.5rem!important}}@media print{.d-print-inline{display:inline!important}.d-print-inline-block{display:inline-block!important}.d-print-block{display:block!important}.d-print-grid{display:grid!important}.d-print-inline-grid{display:inline-grid!important}.d-print-table{display:table!important}.d-print-table-row{display:table-row!important}.d-print-table-cell{display:table-cell!important}.d-print-flex{display:flex!important}.d-print-inline-flex{display:inline-flex!important}.d-print-none{display:none!important}}


.swal2-popup.swal2-toast {
  box-sizing: border-box;
  grid-column: 1/4 !important;
  grid-row: 1/4 !important;
  grid-template-columns: 1fr 99fr 1fr;
  padding: 1em;
  overflow-y: hidden;
  background: #fff;
  box-shadow: 0 0 1px rgba(0, 0, 0, 0.075), 0 1px 2px rgba(0, 0, 0, 0.075),
    1px 2px 4px rgba(0, 0, 0, 0.075), 1px 3px 8px rgba(0, 0, 0, 0.075),
    2px 4px 16px rgba(0, 0, 0, 0.075);
  pointer-events: all;
}
.swal2-popup.swal2-toast > * {
  grid-column: 2;
}
.swal2-popup.swal2-toast .swal2-title {
  margin: 0.5em 1em;
  padding: 0;
  font-size: 1em;
  text-align: initial;
}
.swal2-popup.swal2-toast .swal2-loading {
  justify-content: center;
}
.swal2-popup.swal2-toast .swal2-input {
  height: 2em;
  margin: 0.5em;
  font-size: 1em;
}
.swal2-popup.swal2-toast .swal2-validation-message {
  font-size: 1em;
}
.swal2-popup.swal2-toast .swal2-footer {
  margin: 0.5em 0 0;
  padding: 0.5em 0 0;
  font-size: 0.8em;
}
.swal2-popup.swal2-toast .swal2-close {
  grid-column: 3/3;
  grid-row: 1/99;
  align-self: center;
  width: 0.8em;
  height: 0.8em;
  margin: 0;
  font-size: 2em;
}
.swal2-popup.swal2-toast .swal2-html-container {
  margin: 0.5em 1em;
  padding: 0;
  font-size: 1em;
  text-align: initial;
}
.swal2-popup.swal2-toast .swal2-html-container:empty {
  padding: 0;
}
.swal2-popup.swal2-toast .swal2-loader {
  grid-column: 1;
  grid-row: 1/99;
  align-self: center;
  width: 2em;
  height: 2em;
  margin: 0.25em;
}
.swal2-popup.swal2-toast .swal2-icon {
  grid-column: 1;
  grid-row: 1/99;
  align-self: center;
  width: 2em;
  min-width: 2em;
  height: 2em;
  margin: 0 0.5em 0 0;
}
.swal2-popup.swal2-toast .swal2-icon .swal2-icon-content {
  display: flex;
  align-items: center;
  font-size: 1.8em;
  font-weight: 700;
}
.swal2-popup.swal2-toast .swal2-icon.swal2-success .swal2-success-ring {
  width: 2em;
  height: 2em;
}
.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^="swal2-x-mark-line"] {
  top: 0.875em;
  width: 1.375em;
}
.swal2-popup.swal2-toast
  .swal2-icon.swal2-error
  [class^="swal2-x-mark-line"][class$="left"] {
  left: 0.3125em;
}
.swal2-popup.swal2-toast
  .swal2-icon.swal2-error
  [class^="swal2-x-mark-line"][class$="right"] {
  right: 0.3125em;
}
.swal2-popup.swal2-toast .swal2-actions {
  justify-content: flex-start;
  height: auto;
  margin: 0;
  margin-top: 0.5em;
  padding: 0 0.5em;
}
.swal2-popup.swal2-toast .swal2-styled {
  margin: 0.25em 0.5em;
  padding: 0.4em 0.6em;
  font-size: 1em;
}
.swal2-popup.swal2-toast .swal2-success {
  border-color: #a5dc86;
}
.swal2-popup.swal2-toast .swal2-success [class^="swal2-success-circular-line"] {
  position: absolute;
  width: 1.6em;
  height: 3em;
  transform: rotate(45deg);
  border-radius: 50%;
}
.swal2-popup.swal2-toast
  .swal2-success
  [class^="swal2-success-circular-line"][class$="left"] {
  top: -0.8em;
  left: -0.5em;
  transform: rotate(-45deg);
  transform-origin: 2em 2em;
  border-radius: 4em 0 0 4em;
}
.swal2-popup.swal2-toast
  .swal2-success
  [class^="swal2-success-circular-line"][class$="right"] {
  top: -0.25em;
  left: 0.9375em;
  transform-origin: 0 1.5em;
  border-radius: 0 4em 4em 0;
}
.swal2-popup.swal2-toast .swal2-success .swal2-success-ring {
  width: 2em;
  height: 2em;
}
.swal2-popup.swal2-toast .swal2-success .swal2-success-fix {
  top: 0;
  left: 0.4375em;
  width: 0.4375em;
  height: 2.6875em;
}
.swal2-popup.swal2-toast .swal2-success [class^="swal2-success-line"] {
  height: 0.3125em;
}
.swal2-popup.swal2-toast
  .swal2-success
  [class^="swal2-success-line"][class$="tip"] {
  top: 1.125em;
  left: 0.1875em;
  width: 0.75em;
}
.swal2-popup.swal2-toast
  .swal2-success
  [class^="swal2-success-line"][class$="long"] {
  top: 0.9375em;
  right: 0.1875em;
  width: 1.375em;
}
.swal2-popup.swal2-toast
  .swal2-success.swal2-icon-show
  .swal2-success-line-tip {
  -webkit-animation: swal2-toast-animate-success-line-tip 0.75s;
  animation: swal2-toast-animate-success-line-tip 0.75s;
}
.swal2-popup.swal2-toast
  .swal2-success.swal2-icon-show
  .swal2-success-line-long {
  -webkit-animation: swal2-toast-animate-success-line-long 0.75s;
  animation: swal2-toast-animate-success-line-long 0.75s;
}
.swal2-popup.swal2-toast.swal2-show {
  -webkit-animation: swal2-toast-show 0.5s;
  animation: swal2-toast-show 0.5s;
}
.swal2-popup.swal2-toast.swal2-hide {
  -webkit-animation: swal2-toast-hide 0.1s forwards;
  animation: swal2-toast-hide 0.1s forwards;
}
.swal2-container {
  display: grid;
  position: fixed;
  z-index: 1060;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  box-sizing: border-box;
  grid-template-areas: "top-start     top            top-end" "center-start  center         center-end" "bottom-start  bottom-center  bottom-end";
  grid-template-rows: minmax(-webkit-min-content, auto) minmax(
      -webkit-min-content,
      auto
    ) minmax(-webkit-min-content, auto);
  grid-template-rows: minmax(min-content, auto) minmax(min-content, auto) minmax(
      min-content,
      auto
    );
  height: 100%;
  padding: 0.625em;
  overflow-x: hidden;
  transition: background-color 0.1s;
  -webkit-overflow-scrolling: touch;
}
.swal2-container.swal2-backdrop-show,
.swal2-container.swal2-noanimation {
  background: rgba(0, 0, 0, 0.4);
}
.swal2-container.swal2-backdrop-hide {
  background: 0 0 !important;
}
.swal2-container.swal2-bottom-start,
.swal2-container.swal2-center-start,
.swal2-container.swal2-top-start {
  grid-template-columns: minmax(0, 1fr) auto auto;
}
.swal2-container.swal2-bottom,
.swal2-container.swal2-center,
.swal2-container.swal2-top {
  grid-template-columns: auto minmax(0, 1fr) auto;
}
.swal2-container.swal2-bottom-end,
.swal2-container.swal2-center-end,
.swal2-container.swal2-top-end {
  grid-template-columns: auto auto minmax(0, 1fr);
}
.swal2-container.swal2-top-start > .swal2-popup {
  align-self: start;
}
.swal2-container.swal2-top > .swal2-popup {
  grid-column: 2;
  align-self: start;
  justify-self: center;
}
.swal2-container.swal2-top-end > .swal2-popup,
.swal2-container.swal2-top-right > .swal2-popup {
  grid-column: 3;
  align-self: start;
  justify-self: end;
}
.swal2-container.swal2-center-left > .swal2-popup,
.swal2-container.swal2-center-start > .swal2-popup {
  grid-row: 2;
  align-self: center;
}
.swal2-container.swal2-center > .swal2-popup {
  grid-column: 2;
  grid-row: 2;
  align-self: center;
  justify-self: center;
}
.swal2-container.swal2-center-end > .swal2-popup,
.swal2-container.swal2-center-right > .swal2-popup {
  grid-column: 3;
  grid-row: 2;
  align-self: center;
  justify-self: end;
}
.swal2-container.swal2-bottom-left > .swal2-popup,
.swal2-container.swal2-bottom-start > .swal2-popup {
  grid-column: 1;
  grid-row: 3;
  align-self: end;
}
.swal2-container.swal2-bottom > .swal2-popup {
  grid-column: 2;
  grid-row: 3;
  justify-self: center;
  align-self: end;
}
.swal2-container.swal2-bottom-end > .swal2-popup,
.swal2-container.swal2-bottom-right > .swal2-popup {
  grid-column: 3;
  grid-row: 3;
  align-self: end;
  justify-self: end;
}
.swal2-container.swal2-grow-fullscreen > .swal2-popup,
.swal2-container.swal2-grow-row > .swal2-popup {
  grid-column: 1/4;
  width: 100%;
}
.swal2-container.swal2-grow-column > .swal2-popup,
.swal2-container.swal2-grow-fullscreen > .swal2-popup {
  grid-row: 1/4;
  align-self: stretch;
}
.swal2-container.swal2-no-transition {
  transition: none !important;
}
.swal2-popup {
  display: none;
  position: relative;
  box-sizing: border-box;
  grid-template-columns: minmax(0, 100%);
  width: 32em;
  max-width: 100%;
  padding: 0 0 1.25em;
  border: none;
  border-radius: 5px;
  background: #fff;
  color: #545454;
  font-family: inherit;
  font-size: 1rem;
}
.swal2-popup:focus {
  outline: 0;
}
.swal2-popup.swal2-loading {
  overflow-y: hidden;
}
.swal2-title {
  position: relative;
  max-width: 100%;
  margin: 0;
  padding: 0.8em 1em 0;
  color: #595959;
  font-size: 1.875em;
  font-weight: 600;
  text-align: center;
  text-transform: none;
  word-wrap: break-word;
}
.swal2-actions {
  display: flex;
  z-index: 1;
  box-sizing: border-box;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  width: auto;
  margin: 1.25em auto 0;
  padding: 0;
}
.swal2-actions:not(.swal2-loading) .swal2-styled[disabled] {
  opacity: 0.4;
}
.swal2-actions:not(.swal2-loading) .swal2-styled:hover {
  background-image: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.1));
}
.swal2-actions:not(.swal2-loading) .swal2-styled:active {
  background-image: linear-gradient(rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2));
}
.swal2-loader {
  display: none;
  align-items: center;
  justify-content: center;
  width: 2.2em;
  height: 2.2em;
  margin: 0 1.875em;
  -webkit-animation: swal2-rotate-loading 1.5s linear 0s infinite normal;
  animation: swal2-rotate-loading 1.5s linear 0s infinite normal;
  border-width: 0.25em;
  border-style: solid;
  border-radius: 100%;
  border-color: #2778c4 transparent #2778c4 transparent;
}
.swal2-styled {
  margin: 0.3125em;
  padding: 0.625em 1.1em;
  transition: box-shadow 0.1s;
  box-shadow: 0 0 0 3px transparent;
  font-weight: 500;
}
.swal2-styled:not([disabled]) {
  cursor: pointer;
}
.swal2-styled.swal2-confirm {
  border: 0;
  border-radius: 0.25em;
  background: initial;
  background-color: #7367f0;
  color: #fff;
  font-size: 1em;
}
.swal2-styled.swal2-confirm:focus {
  box-shadow: 0 0 0 3px rgba(115, 103, 240, 0.5);
}
.swal2-styled.swal2-deny {
  border: 0;
  border-radius: 0.25em;
  background: initial;
  background-color: #ea5455;
  color: #fff;
  font-size: 1em;
}
.swal2-styled.swal2-deny:focus {
  box-shadow: 0 0 0 3px rgba(234, 84, 85, 0.5);
}
.swal2-styled.swal2-cancel {
  border: 0;
  border-radius: 0.25em;
  background: initial;
  background-color: #6e7d88;
  color: #fff;
  font-size: 1em;
}
.swal2-styled.swal2-cancel:focus {
  box-shadow: 0 0 0 3px rgba(110, 125, 136, 0.5);
}
.swal2-styled.swal2-default-outline:focus {
  box-shadow: 0 0 0 3px rgba(100, 150, 200, 0.5);
}
.swal2-styled:focus {
  outline: 0;
}
.swal2-styled::-moz-focus-inner {
  border: 0;
}
.swal2-footer {
  justify-content: center;
  margin: 1em 0 0;
  padding: 1em 1em 0;
  border-top: 1px solid #eee;
  color: #545454;
  font-size: 1em;
}
.swal2-timer-progress-bar-container {
  position: absolute;
  right: 0;
  bottom: 0;
  left: 0;
  grid-column: auto !important;
  height: 0.25em;
  overflow: hidden;
  border-bottom-right-radius: 5px;
  border-bottom-left-radius: 5px;
}
.swal2-timer-progress-bar {
  width: 100%;
  height: 0.25em;
  background: rgba(0, 0, 0, 0.2);
}
.swal2-image {
  max-width: 100%;
  margin: 2em auto 1em;
}
.swal2-close {
  z-index: 2;
  align-items: center;
  justify-content: center;
  width: 1.2em;
  height: 1.2em;
  margin-top: 0;
  margin-right: 0;
  margin-bottom: -1.2em;
  padding: 0;
  overflow: hidden;
  transition: color 0.1s, box-shadow 0.1s;
  border: none;
  border-radius: 5px;
  background: 0 0;
  color: #ccc;
  font-family: serif;
  font-family: monospace;
  font-size: 2.5em;
  cursor: pointer;
  justify-self: end;
}
.swal2-close:hover {
  transform: none;
  background: 0 0;
  color: #f27474;
}
.swal2-close:focus {
  outline: 0;
  box-shadow: inset 0 0 0 3px rgba(100, 150, 200, 0.5);
}
.swal2-close::-moz-focus-inner {
  border: 0;
}
.swal2-html-container {
  z-index: 1;
  justify-content: center;
  margin: 1em 1.6em 0.3em;
  padding: 0;
  overflow: auto;
  color: #545454;
  font-size: 1.125em;
  font-weight: 400;
  line-height: normal;
  text-align: center;
  word-wrap: break-word;
  word-break: break-word;
}
.swal2-checkbox,
.swal2-file,
.swal2-input,
.swal2-radio,
.swal2-select,
.swal2-textarea {
  margin: 1em 2em 0;
}
.swal2-file,
.swal2-input,
.swal2-textarea {
  box-sizing: border-box;
  width: auto;
  transition: border-color 0.1s, box-shadow 0.1s;
  border: 1px solid #d9d9d9;
  border-radius: 0.1875em;
  background: inherit;
  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.06), 0 0 0 3px transparent;
  color: inherit;
  font-size: 1.125em;
}
.swal2-file.swal2-inputerror,
.swal2-input.swal2-inputerror,
.swal2-textarea.swal2-inputerror {
  border-color: #f27474 !important;
  box-shadow: 0 0 2px #f27474 !important;
}
.swal2-file:focus,
.swal2-input:focus,
.swal2-textarea:focus {
  border: 1px solid #b4dbed;
  outline: 0;
  box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.06),
    0 0 0 3px rgba(100, 150, 200, 0.5);
}
.swal2-file::-moz-placeholder,
.swal2-input::-moz-placeholder,
.swal2-textarea::-moz-placeholder {
  color: #ccc;
}
.swal2-file:-ms-input-placeholder,
.swal2-input:-ms-input-placeholder,
.swal2-textarea:-ms-input-placeholder {
  color: #ccc;
}
.swal2-file::placeholder,
.swal2-input::placeholder,
.swal2-textarea::placeholder {
  color: #ccc;
}
.swal2-range {
  margin: 1em 2em 0;
  background: #fff;
}
.swal2-range input {
  width: 80%;
}
.swal2-range output {
  width: 20%;
  color: inherit;
  font-weight: 600;
  text-align: center;
}
.swal2-range input,
.swal2-range output {
  height: 2.625em;
  padding: 0;
  font-size: 1.125em;
  line-height: 2.625em;
}
.swal2-input {
  height: 2.625em;
  padding: 0 0.75em;
}
.swal2-file {
  width: 75%;
  margin-right: auto;
  margin-left: auto;
  background: inherit;
  font-size: 1.125em;
}
.swal2-textarea {
  height: 6.75em;
  padding: 0.75em;
}
.swal2-select {
  min-width: 50%;
  max-width: 100%;
  padding: 0.375em 0.625em;
  background: inherit;
  color: inherit;
  font-size: 1.125em;
}
.swal2-checkbox,
.swal2-radio {
  align-items: center;
  justify-content: center;
  background: #fff;
  color: inherit;
}
.swal2-checkbox label,
.swal2-radio label {
  margin: 0 0.6em;
  font-size: 1.125em;
}
.swal2-checkbox input,
.swal2-radio input {
  flex-shrink: 0;
  margin: 0 0.4em;
}
.swal2-input-label {
  display: flex;
  justify-content: center;
  margin: 1em auto 0;
}
.swal2-validation-message {
  align-items: center;
  justify-content: center;
  margin: 1em 0 0;
  padding: 0.625em;
  overflow: hidden;
  background: #f0f0f0;
  color: #666;
  font-size: 1em;
  font-weight: 300;
}
.swal2-validation-message::before {
  content: "!";
  display: inline-block;
  width: 1.5em;
  min-width: 1.5em;
  height: 1.5em;
  margin: 0 0.625em;
  border-radius: 50%;
  background-color: #f27474;
  color: #fff;
  font-weight: 600;
  line-height: 1.5em;
  text-align: center;
}
.swal2-icon {
  position: relative;
  box-sizing: content-box;
  justify-content: center;
  width: 5em;
  height: 5em;
  margin: 2.5em auto 0.6em;
  border: 0.25em solid transparent;
  border-radius: 50%;
  border-color: #000;
  font-family: inherit;
  line-height: 5em;
  cursor: default;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
.swal2-icon .swal2-icon-content {
  display: flex;
  align-items: center;
  font-size: 3.75em;
}
.swal2-icon.swal2-error {
  border-color: #f27474;
  color: #f27474;
}
.swal2-icon.swal2-error .swal2-x-mark {
  position: relative;
  flex-grow: 1;
}
.swal2-icon.swal2-error [class^="swal2-x-mark-line"] {
  display: block;
  position: absolute;
  top: 2.3125em;
  width: 2.9375em;
  height: 0.3125em;
  border-radius: 0.125em;
  background-color: #f27474;
}
.swal2-icon.swal2-error [class^="swal2-x-mark-line"][class$="left"] {
  left: 1.0625em;
  transform: rotate(45deg);
}
.swal2-icon.swal2-error [class^="swal2-x-mark-line"][class$="right"] {
  right: 1em;
  transform: rotate(-45deg);
}
.swal2-icon.swal2-error.swal2-icon-show {
  -webkit-animation: swal2-animate-error-icon 0.5s;
  animation: swal2-animate-error-icon 0.5s;
}
.swal2-icon.swal2-error.swal2-icon-show .swal2-x-mark {
  -webkit-animation: swal2-animate-error-x-mark 0.5s;
  animation: swal2-animate-error-x-mark 0.5s;
}
.swal2-icon.swal2-warning {
  border-color: #facea8;
  color: #f8bb86;
}
.swal2-icon.swal2-info {
  border-color: #9de0f6;
  color: #3fc3ee;
}
.swal2-icon.swal2-question {
  border-color: #c9dae1;
  color: #87adbd;
}
.swal2-icon.swal2-success {
  border-color: #a5dc86;
  color: #a5dc86;
}
.swal2-icon.swal2-success [class^="swal2-success-circular-line"] {
  position: absolute;
  width: 3.75em;
  height: 7.5em;
  transform: rotate(45deg);
  border-radius: 50%;
}
.swal2-icon.swal2-success
  [class^="swal2-success-circular-line"][class$="left"] {
  top: -0.4375em;
  left: -2.0635em;
  transform: rotate(-45deg);
  transform-origin: 3.75em 3.75em;
  border-radius: 7.5em 0 0 7.5em;
}
.swal2-icon.swal2-success
  [class^="swal2-success-circular-line"][class$="right"] {
  top: -0.6875em;
  left: 1.875em;
  transform: rotate(-45deg);
  transform-origin: 0 3.75em;
  border-radius: 0 7.5em 7.5em 0;
}
.swal2-icon.swal2-success .swal2-success-ring {
  position: absolute;
  z-index: 2;
  top: -0.25em;
  left: -0.25em;
  box-sizing: content-box;
  width: 100%;
  height: 100%;
  border: 0.25em solid rgba(165, 220, 134, 0.3);
  border-radius: 50%;
}
.swal2-icon.swal2-success .swal2-success-fix {
  position: absolute;
  z-index: 1;
  top: 0.5em;
  left: 1.625em;
  width: 0.4375em;
  height: 5.625em;
  transform: rotate(-45deg);
}
.swal2-icon.swal2-success [class^="swal2-success-line"] {
  display: block;
  position: absolute;
  z-index: 2;
  height: 0.3125em;
  border-radius: 0.125em;
  background-color: #a5dc86;
}
.swal2-icon.swal2-success [class^="swal2-success-line"][class$="tip"] {
  top: 2.875em;
  left: 0.8125em;
  width: 1.5625em;
  transform: rotate(45deg);
}
.swal2-icon.swal2-success [class^="swal2-success-line"][class$="long"] {
  top: 2.375em;
  right: 0.5em;
  width: 2.9375em;
  transform: rotate(-45deg);
}
.swal2-icon.swal2-success.swal2-icon-show .swal2-success-line-tip {
  -webkit-animation: swal2-animate-success-line-tip 0.75s;
  animation: swal2-animate-success-line-tip 0.75s;
}
.swal2-icon.swal2-success.swal2-icon-show .swal2-success-line-long {
  -webkit-animation: swal2-animate-success-line-long 0.75s;
  animation: swal2-animate-success-line-long 0.75s;
}
.swal2-icon.swal2-success.swal2-icon-show .swal2-success-circular-line-right {
  -webkit-animation: swal2-rotate-success-circular-line 4.25s ease-in;
  animation: swal2-rotate-success-circular-line 4.25s ease-in;
}
.swal2-progress-steps {
  flex-wrap: wrap;
  align-items: center;
  max-width: 100%;
  margin: 1.25em auto;
  padding: 0;
  background: inherit;
  font-weight: 600;
}
.swal2-progress-steps li {
  display: inline-block;
  position: relative;
}
.swal2-progress-steps .swal2-progress-step {
  z-index: 20;
  flex-shrink: 0;
  width: 2em;
  height: 2em;
  border-radius: 2em;
  background: #2778c4;
  color: #fff;
  line-height: 2em;
  text-align: center;
}
.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step {
  background: #2778c4;
}
.swal2-progress-steps
  .swal2-progress-step.swal2-active-progress-step
  ~ .swal2-progress-step {
  background: #add8e6;
  color: #fff;
}
.swal2-progress-steps
  .swal2-progress-step.swal2-active-progress-step
  ~ .swal2-progress-step-line {
  background: #add8e6;
}
.swal2-progress-steps .swal2-progress-step-line {
  z-index: 10;
  flex-shrink: 0;
  width: 2.5em;
  height: 0.4em;
  margin: 0 -1px;
  background: #2778c4;
}
[class^="swal2"] {
  -webkit-tap-highlight-color: transparent;
}
.swal2-show {
  -webkit-animation: swal2-show 0.3s;
  animation: swal2-show 0.3s;
}
.swal2-hide {
  -webkit-animation: swal2-hide 0.15s forwards;
  animation: swal2-hide 0.15s forwards;
}
.swal2-noanimation {
  transition: none;
}
.swal2-scrollbar-measure {
  position: absolute;
  top: -9999px;
  width: 50px;
  height: 50px;
  overflow: scroll;
}
.swal2-rtl .swal2-close {
  margin-right: initial;
  margin-left: 0;
}
.swal2-rtl .swal2-timer-progress-bar {
  right: 0;
  left: auto;
}
@-webkit-keyframes swal2-toast-show {
  0% {
    transform: translateY(-0.625em) rotateZ(2deg);
  }
  33% {
    transform: translateY(0) rotateZ(-2deg);
  }
  66% {
    transform: translateY(0.3125em) rotateZ(2deg);
  }
  100% {
    transform: translateY(0) rotateZ(0);
  }
}
@keyframes swal2-toast-show {
  0% {
    transform: translateY(-0.625em) rotateZ(2deg);
  }
  33% {
    transform: translateY(0) rotateZ(-2deg);
  }
  66% {
    transform: translateY(0.3125em) rotateZ(2deg);
  }
  100% {
    transform: translateY(0) rotateZ(0);
  }
}
@-webkit-keyframes swal2-toast-hide {
  100% {
    transform: rotateZ(1deg);
    opacity: 0;
  }
}
@keyframes swal2-toast-hide {
  100% {
    transform: rotateZ(1deg);
    opacity: 0;
  }
}
@-webkit-keyframes swal2-toast-animate-success-line-tip {
  0% {
    top: 0.5625em;
    left: 0.0625em;
    width: 0;
  }
  54% {
    top: 0.125em;
    left: 0.125em;
    width: 0;
  }
  70% {
    top: 0.625em;
    left: -0.25em;
    width: 1.625em;
  }
  84% {
    top: 1.0625em;
    left: 0.75em;
    width: 0.5em;
  }
  100% {
    top: 1.125em;
    left: 0.1875em;
    width: 0.75em;
  }
}
@keyframes swal2-toast-animate-success-line-tip {
  0% {
    top: 0.5625em;
    left: 0.0625em;
    width: 0;
  }
  54% {
    top: 0.125em;
    left: 0.125em;
    width: 0;
  }
  70% {
    top: 0.625em;
    left: -0.25em;
    width: 1.625em;
  }
  84% {
    top: 1.0625em;
    left: 0.75em;
    width: 0.5em;
  }
  100% {
    top: 1.125em;
    left: 0.1875em;
    width: 0.75em;
  }
}
@-webkit-keyframes swal2-toast-animate-success-line-long {
  0% {
    top: 1.625em;
    right: 1.375em;
    width: 0;
  }
  65% {
    top: 1.25em;
    right: 0.9375em;
    width: 0;
  }
  84% {
    top: 0.9375em;
    right: 0;
    width: 1.125em;
  }
  100% {
    top: 0.9375em;
    right: 0.1875em;
    width: 1.375em;
  }
}
@keyframes swal2-toast-animate-success-line-long {
  0% {
    top: 1.625em;
    right: 1.375em;
    width: 0;
  }
  65% {
    top: 1.25em;
    right: 0.9375em;
    width: 0;
  }
  84% {
    top: 0.9375em;
    right: 0;
    width: 1.125em;
  }
  100% {
    top: 0.9375em;
    right: 0.1875em;
    width: 1.375em;
  }
}
@-webkit-keyframes swal2-show {
  0% {
    transform: scale(0.7);
  }
  45% {
    transform: scale(1.05);
  }
  80% {
    transform: scale(0.95);
  }
  100% {
    transform: scale(1);
  }
}
@keyframes swal2-show {
  0% {
    transform: scale(0.7);
  }
  45% {
    transform: scale(1.05);
  }
  80% {
    transform: scale(0.95);
  }
  100% {
    transform: scale(1);
  }
}
@-webkit-keyframes swal2-hide {
  0% {
    transform: scale(1);
    opacity: 1;
  }
  100% {
    transform: scale(0.5);
    opacity: 0;
  }
}
@keyframes swal2-hide {
  0% {
    transform: scale(1);
    opacity: 1;
  }
  100% {
    transform: scale(0.5);
    opacity: 0;
  }
}
@-webkit-keyframes swal2-animate-success-line-tip {
  0% {
    top: 1.1875em;
    left: 0.0625em;
    width: 0;
  }
  54% {
    top: 1.0625em;
    left: 0.125em;
    width: 0;
  }
  70% {
    top: 2.1875em;
    left: -0.375em;
    width: 3.125em;
  }
  84% {
    top: 3em;
    left: 1.3125em;
    width: 1.0625em;
  }
  100% {
    top: 2.8125em;
    left: 0.8125em;
    width: 1.5625em;
  }
}
@keyframes swal2-animate-success-line-tip {
  0% {
    top: 1.1875em;
    left: 0.0625em;
    width: 0;
  }
  54% {
    top: 1.0625em;
    left: 0.125em;
    width: 0;
  }
  70% {
    top: 2.1875em;
    left: -0.375em;
    width: 3.125em;
  }
  84% {
    top: 3em;
    left: 1.3125em;
    width: 1.0625em;
  }
  100% {
    top: 2.8125em;
    left: 0.8125em;
    width: 1.5625em;
  }
}
@-webkit-keyframes swal2-animate-success-line-long {
  0% {
    top: 3.375em;
    right: 2.875em;
    width: 0;
  }
  65% {
    top: 3.375em;
    right: 2.875em;
    width: 0;
  }
  84% {
    top: 2.1875em;
    right: 0;
    width: 3.4375em;
  }
  100% {
    top: 2.375em;
    right: 0.5em;
    width: 2.9375em;
  }
}
@keyframes swal2-animate-success-line-long {
  0% {
    top: 3.375em;
    right: 2.875em;
    width: 0;
  }
  65% {
    top: 3.375em;
    right: 2.875em;
    width: 0;
  }
  84% {
    top: 2.1875em;
    right: 0;
    width: 3.4375em;
  }
  100% {
    top: 2.375em;
    right: 0.5em;
    width: 2.9375em;
  }
}
@-webkit-keyframes swal2-rotate-success-circular-line {
  0% {
    transform: rotate(-45deg);
  }
  5% {
    transform: rotate(-45deg);
  }
  12% {
    transform: rotate(-405deg);
  }
  100% {
    transform: rotate(-405deg);
  }
}
@keyframes swal2-rotate-success-circular-line {
  0% {
    transform: rotate(-45deg);
  }
  5% {
    transform: rotate(-45deg);
  }
  12% {
    transform: rotate(-405deg);
  }
  100% {
    transform: rotate(-405deg);
  }
}
@-webkit-keyframes swal2-animate-error-x-mark {
  0% {
    margin-top: 1.625em;
    transform: scale(0.4);
    opacity: 0;
  }
  50% {
    margin-top: 1.625em;
    transform: scale(0.4);
    opacity: 0;
  }
  80% {
    margin-top: -0.375em;
    transform: scale(1.15);
  }
  100% {
    margin-top: 0;
    transform: scale(1);
    opacity: 1;
  }
}
@keyframes swal2-animate-error-x-mark {
  0% {
    margin-top: 1.625em;
    transform: scale(0.4);
    opacity: 0;
  }
  50% {
    margin-top: 1.625em;
    transform: scale(0.4);
    opacity: 0;
  }
  80% {
    margin-top: -0.375em;
    transform: scale(1.15);
  }
  100% {
    margin-top: 0;
    transform: scale(1);
    opacity: 1;
  }
}
@-webkit-keyframes swal2-animate-error-icon {
  0% {
    transform: rotateX(100deg);
    opacity: 0;
  }
  100% {
    transform: rotateX(0);
    opacity: 1;
  }
}
@keyframes swal2-animate-error-icon {
  0% {
    transform: rotateX(100deg);
    opacity: 0;
  }
  100% {
    transform: rotateX(0);
    opacity: 1;
  }
}
@-webkit-keyframes swal2-rotate-loading {
  0% {
    transform: rotate(0);
  }
  100% {
    transform: rotate(360deg);
  }
}
@keyframes swal2-rotate-loading {
  0% {
    transform: rotate(0);
  }
  100% {
    transform: rotate(360deg);
  }
}
body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown) {
  overflow: hidden;
}
body.swal2-height-auto {
  height: auto !important;
}
body.swal2-no-backdrop .swal2-container {
  background-color: transparent !important;
  pointer-events: none;
}
body.swal2-no-backdrop .swal2-container .swal2-popup {
  pointer-events: all;
}
body.swal2-no-backdrop .swal2-container .swal2-modal {
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.4);
}
@media print {
  body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown) {
    overflow-y: scroll !important;
  }
  body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown)
    > [aria-hidden="true"] {
    display: none;
  }
  body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown)
    .swal2-container {
    position: static !important;
  }
}
body.swal2-toast-shown .swal2-container {
  box-sizing: border-box;
  width: 360px;
  max-width: 100%;
  background-color: transparent;
  pointer-events: none;
}
body.swal2-toast-shown .swal2-container.swal2-top {
  top: 0;
  right: auto;
  bottom: auto;
  left: 50%;
  transform: translateX(-50%);
}
body.swal2-toast-shown .swal2-container.swal2-top-end,
body.swal2-toast-shown .swal2-container.swal2-top-right {
  top: 0;
  right: 0;
  bottom: auto;
  left: auto;
}
body.swal2-toast-shown .swal2-container.swal2-top-left,
body.swal2-toast-shown .swal2-container.swal2-top-start {
  top: 0;
  right: auto;
  bottom: auto;
  left: 0;
}
body.swal2-toast-shown .swal2-container.swal2-center-left,
body.swal2-toast-shown .swal2-container.swal2-center-start {
  top: 50%;
  right: auto;
  bottom: auto;
  left: 0;
  transform: translateY(-50%);
}
body.swal2-toast-shown .swal2-container.swal2-center {
  top: 50%;
  right: auto;
  bottom: auto;
  left: 50%;
  transform: translate(-50%, -50%);
}
body.swal2-toast-shown .swal2-container.swal2-center-end,
body.swal2-toast-shown .swal2-container.swal2-center-right {
  top: 50%;
  right: 0;
  bottom: auto;
  left: auto;
  transform: translateY(-50%);
}
body.swal2-toast-shown .swal2-container.swal2-bottom-left,
body.swal2-toast-shown .swal2-container.swal2-bottom-start {
  top: auto;
  right: auto;
  bottom: 0;
  left: 0;
}
body.swal2-toast-shown .swal2-container.swal2-bottom {
  top: auto;
  right: auto;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
}
body.swal2-toast-shown .swal2-container.swal2-bottom-end,
body.swal2-toast-shown .swal2-container.swal2-bottom-right {
  top: auto;
  right: 0;
  bottom: 0;
  left: auto;
}
/* ==========================================================================
   GLOBAL COLORS, TEXT SIZE, AND BUTTON STYLES
   Set the base text size and content width here. Links, menus, pagination,
   and buttons derive their colors from the Bootstrap light and dark palettes.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] {
    font-size: 110%;
    --developer-container-width: 82.5rem;
    --bs-link-color: var(--bs-primary);
    --bs-link-color-rgb: var(--bs-primary-rgb);
    --bs-link-hover-color: color-mix(in srgb, var(--bs-primary) 80%, var(--bs-body-color));
    --bs-link-hover-color-rgb: var(--bs-primary-rgb);
    --bs-primary-text-emphasis: color-mix(in srgb, var(--bs-primary) 70%, var(--bs-body-color));
    --bs-primary-bg-subtle: color-mix(in srgb, var(--bs-primary) 12%, var(--bs-body-bg));
    --bs-primary-border-subtle: color-mix(in srgb, var(--bs-primary) 55%, var(--bs-border-color));
    --zn-account-text: var(--bs-body-color);
    --zn-account-muted: var(--bs-secondary-color);
    --zn-account-surface: var(--bs-body-bg);
    --zn-account-surface-soft: var(--bs-tertiary-bg);
    --zn-account-border: var(--bs-border-color);
    --zn-account-accent: var(--bs-primary-text-emphasis);
    --developer-menu-hover: color-mix(in srgb, var(--bs-body-color) 8%, var(--bs-body-bg));
    --developer-menu-current: color-mix(in srgb, var(--bs-body-color) 11%, var(--bs-body-bg));
}
html[data-zonely-ui="bootstrap"] a:not(.btn,.nav-link,.dropdown-item):hover { color: var(--bs-link-hover-color); }
html[data-zonely-ui="bootstrap"] .nav-pills {
    --bs-nav-pills-link-active-color: var(--bs-link-color);
    --bs-nav-pills-link-active-bg: var(--developer-menu-current);
}
html[data-zonely-ui="bootstrap"] .pagination {
    --bs-pagination-active-color: var(--bs-primary-text-emphasis);
    --bs-pagination-active-bg: var(--bs-primary-bg-subtle);
    --bs-pagination-active-border-color: var(--bs-primary-border-subtle);
}
html[data-zonely-ui="bootstrap"] .btn-primary {
    --bs-btn-color: var(--bs-primary-text-emphasis);
    --bs-btn-bg: var(--bs-primary-bg-subtle);
    --bs-btn-border-color: var(--bs-primary-border-subtle);
    --bs-btn-hover-color: var(--bs-primary-text-emphasis);
    --bs-btn-hover-bg: color-mix(in srgb, var(--bs-primary) 20%, var(--bs-body-bg));
    --bs-btn-hover-border-color: var(--bs-primary);
    --bs-btn-active-color: var(--bs-btn-hover-color);
    --bs-btn-active-bg: var(--bs-btn-hover-bg);
    --bs-btn-active-border-color: var(--bs-btn-hover-border-color);
    --bs-btn-disabled-color: var(--bs-btn-color);
    --bs-btn-disabled-bg: var(--bs-btn-bg);
    --bs-btn-disabled-border-color: var(--bs-btn-border-color);
    --bs-btn-focus-shadow-rgb: var(--bs-primary-rgb);
}
html[data-zonely-ui="bootstrap"] .btn-outline-primary {
    --bs-btn-color: var(--bs-link-color);
    --bs-btn-border-color: var(--bs-primary-border-subtle);
    --bs-btn-hover-color: var(--bs-primary-text-emphasis);
    --bs-btn-hover-bg: var(--bs-primary-bg-subtle);
    --bs-btn-hover-border-color: var(--bs-primary);
    --bs-btn-active-color: var(--bs-btn-hover-color);
    --bs-btn-active-bg: var(--bs-btn-hover-bg);
    --bs-btn-active-border-color: var(--bs-btn-hover-border-color);
    --bs-btn-disabled-color: var(--bs-btn-color);
    --bs-btn-disabled-border-color: var(--bs-btn-border-color);
    --bs-btn-focus-shadow-rgb: var(--bs-primary-rgb);
}

/* ==========================================================================
   PAGE CONTAINERS AND GRID
   Use Bootstrap container, row, column, and gap utilities in templates.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body {
    background: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
    font-family: system-ui, sans-serif !important;
    font-size: 1rem;
    line-height: 1.5;
}
html[data-zonely-ui="bootstrap"] body :is(.container-xxl, #zonely_content) {
    --bs-gutter-x: 1.5rem;
}
html[data-zonely-ui="bootstrap"] body #zonely_content {
    min-width: 0;
    width: 100%;
    max-width: var(--developer-container-width);
    margin-inline: auto;
    padding-inline: .75rem;
}
html[data-zonely-ui="bootstrap"] body .layout { min-height: 60vh; }

/* ==========================================================================
   SCROLLING
   The shared scroll runtime controls the custom indicator.
   ========================================================================== */
html[data-zonely-ui="bootstrap"]:is([data-zonely-scrollbar="hidden"],[data-zonely-scrollbar="auto-hide"]) {
    scrollbar-width: none;
}
html[data-zonely-ui="bootstrap"]:is([data-zonely-scrollbar="hidden"],[data-zonely-scrollbar="auto-hide"])::-webkit-scrollbar {
    display: none;
}
html[data-zonely-ui="bootstrap"] .zonely-scroll-indicator {
    position: fixed;
    z-index: 1040;
    inset-block: 8px;
    inset-inline-end: max(3px, env(safe-area-inset-right));
    width: 12px;
    opacity: 0;
    pointer-events: none;
    transition: opacity .18s ease;
}
html[data-zonely-ui="bootstrap"][data-zonely-scrollbar="auto-hide"] .zonely-scroll-indicator:is(.is-scrolling,.is-dragging) { opacity: 1; }
html[data-zonely-ui="bootstrap"] .zonely-scroll-thumb {
    --thumb-size: max(1.5rem, var(--zonely-scroll-thumb-size, 0%));
    position: absolute;
    inset-inline: 0;
    inset-block-start: calc((100% - var(--thumb-size)) * var(--zonely-scroll-progress, 0));
    block-size: var(--thumb-size);
    cursor: grab;
    touch-action: none;
}
html[data-zonely-ui="bootstrap"] .zonely-scroll-indicator:is(.is-scrolling,.is-dragging) .zonely-scroll-thumb { pointer-events: auto; }
html[data-zonely-ui="bootstrap"] .zonely-scroll-indicator.is-dragging .zonely-scroll-thumb { cursor: grabbing; }
html[data-zonely-ui="bootstrap"] .zonely-scroll-thumb::before {
    content: "";
    position: absolute;
    inset-block: 0;
    inset-inline-end: 0;
    width: 5px;
    border-radius: 1rem;
    background: color-mix(in srgb, var(--bs-body-color) 58%, transparent);
}
@media (prefers-reduced-motion: reduce) {
    html[data-zonely-ui="bootstrap"] .zonely-scroll-indicator { transition: none; }
}
html[data-zonely-ui="bootstrap"] body #zonely_content :is(main, section, article, aside, .row > *, .card) {
    min-width: 0;
}
html[data-zonely-ui="bootstrap"] img { max-width: 100%; }
html[data-zonely-ui="bootstrap"] :is(.feather, .zn-db-feather-icon-wrap svg) {
    inline-size: 1em;
    block-size: 1em;
    vertical-align: -.1em;
    flex-shrink: 0;
}

/* ==========================================================================
   HEADER AND NAVIGATION
   Preserve shared menu, account, and cart hooks.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body :is(.zn-header, .zn-navbar, .zn-footer, .community-ribbon) {
    background: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
    box-shadow: none !important;
}
html[data-zonely-ui="bootstrap"] body :is(.zn-header .header-bg, .zn-header > video, .zn-header .zigzag-group, .zn-auth-wave, .zn-auth-backdrop) {
    display: none !important;
}
html[data-zonely-ui="bootstrap"] body .zn-header {
    min-height: 0 !important;
    padding: 0 !important;
    border-bottom: var(--bs-border-width) solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] body .zn-header[data-header-background] {
    background-image: linear-gradient(
        color-mix(in srgb, var(--bs-body-bg) 25%, transparent),
        color-mix(in srgb, var(--bs-body-bg) 60%, transparent)
    ), var(--zn-header-image) !important;
    background-position: center !important;
    background-size: cover !important;
}
html[data-zonely-ui="bootstrap"] .default-global-discount {
    padding: .55rem .75rem;
    border-bottom: 1px solid var(--bs-primary-border-subtle);
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    text-align: center;
    font-size: .9rem;
}
html[data-zonely-ui="bootstrap"] body :is(.zn-navbar > .container-xxl, .zn-header .header-stage, .zn-footer .container-xxl) {
    max-width: var(--developer-container-width);
    width: 100%;
}
html[data-zonely-ui="bootstrap"] body .zn-header .header-stage {
    min-height: 0 !important;
    height: auto !important;
    margin: 0 auto !important;
    padding-block: 1rem !important;
}
html[data-zonely-ui="bootstrap"] body .header-composition {
    min-height: 0 !important;
    padding: 0 !important;
    grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
}
html[data-zonely-ui="bootstrap"] body .header-composition > * {
    position: static !important;
    transform: none !important;
    margin: 0;
}
html[data-zonely-ui="bootstrap"] body .header-logo-wrap {
    display: grid;
    place-items: center;
    min-width: 0;
}
html[data-zonely-ui="bootstrap"] body :is(.header-logo, .footer-logo img, .zn-auth-logo img) {
    width: auto !important;
    max-width: 9rem !important;
    height: 2.75rem !important;
    object-fit: contain;
}
html[data-zonely-ui="bootstrap"] body .header-logo-wrap .header-logo { max-width: 10.5rem !important; height: 3rem !important; }
html[data-zonely-ui="bootstrap"] body .header-status {
    display: flex;
    align-items: center;
    gap: .65rem;
    width: min(100%, 16.5rem);
    min-width: 0;
    align-self: stretch;
    text-decoration: none;
    border-radius: var(--bs-border-radius);
    padding: .65rem .75rem !important;
    background: var(--bs-tertiary-bg) !important;
    color: var(--bs-body-color) !important;
    border: var(--bs-border-width) solid var(--bs-border-color) !important;
    box-shadow: none !important;
}
html[data-zonely-ui="bootstrap"] body .header-status.right { justify-self: end; }
html[data-zonely-ui="bootstrap"] body .header-status:is(:hover,:focus-visible) { background: var(--developer-menu-hover) !important; }
html[data-zonely-ui="bootstrap"] body .header-status > span:nth-child(2) { flex: 1; min-width: 0; }
html[data-zonely-ui="bootstrap"] body .header-status :is(.status-label,.status-sub) {
    display: block;
    font-size: .78rem;
    line-height: 1.3;
    color: var(--bs-secondary-color) !important;
}
html[data-zonely-ui="bootstrap"] body .header-status .status-sub {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
html[data-zonely-ui="bootstrap"] body .header-status svg { width: 1.4rem; height: 1.4rem; }
html[data-zonely-ui="bootstrap"] body .header-status .status-title {
    display: block;
    margin-block: .15rem;
    font-size: .875rem !important;
    font-weight: 650;
    line-height: 1.3;
    color: inherit !important;
}
html[data-zonely-ui="bootstrap"] .header-status .status-title:has([data-zn-players-unavailable]) .status-unit { display: none; }
html[data-zonely-ui="bootstrap"] body :is(.zn-navbar, .zn-footer) a {
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .zn-navbar :is(.nav-link, .nav-icon) { min-height: 2.25rem; }
html[data-zonely-ui="bootstrap"] #zonely_header { position: sticky; inset-block-start: 0; z-index: 1020; }
html[data-zonely-ui="bootstrap"] .zn-navbar .zn-nav-link {
    position: relative;
    padding-inline: .4rem;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .zn-nav-link:is([aria-current="page"],[data-zonely-current-section]) {
    color: var(--bs-link-color);
    font-weight: 600;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .zn-nav-link:is([aria-current="page"],[data-zonely-current-section])::after {
    content: "";
    position: absolute;
    inset-inline: .4rem;
    inset-block-end: 0;
    height: 2px;
    border-radius: 2px;
    background: currentColor;
}
@media (min-width: 1200px) {
    html[data-zonely-ui="bootstrap"] .zn-navbar { --bs-navbar-padding-y: 0; }
    html[data-zonely-ui="bootstrap"] .zn-navbar :is(.zn-nav-link, .pages-mega) { align-self: stretch; }
    html[data-zonely-ui="bootstrap"] .zn-navbar .zn-nav-link { padding-block: .625rem; height: 100%; }
    html[data-zonely-ui="bootstrap"] .zn-navbar .zn-nav-link:is([aria-current="page"],[data-zonely-current-section])::after {
        inset-block-end: -1px;
    }
}
html[data-zonely-ui="bootstrap"] .header-status .status-icon {
    display: grid;
    place-items: center;
    flex: 0 0 2rem;
    height: 2rem;
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
}
html[data-zonely-ui="bootstrap"] .header-status .status-icon svg { width: 1rem; height: 1rem; }
html[data-zonely-ui="bootstrap"] .header-status .status-discord-link {
    width: .85rem;
    height: .85rem;
    flex: 0 0 .85rem;
    opacity: .65;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-icon { display: inline-flex; align-items: center; gap: .3rem; padding: .35rem .55rem; }
html[data-zonely-ui="bootstrap"] .cartCreate { position: relative; }
html[data-zonely-ui="bootstrap"] [data-zonely-cart-count] {
    position: absolute;
    inset-block-start: -.4rem;
    inset-inline-end: -.35rem;
    pointer-events: none;
}
html[data-zonely-ui="bootstrap"] .zonely-cart-count-badge {
    display: grid;
    place-items: center;
    min-width: 1.16rem;
    min-height: 1.16rem;
    padding: .1rem .23rem;
    border: 1px solid var(--bs-primary-border-subtle);
    border-radius: 50rem;
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    font-size: .65rem;
    font-variant-numeric: tabular-nums;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .theme-toggle {
    display: inline-grid;
    place-items: center;
    inline-size: 2.25rem;
    block-size: 2.25rem;
    padding: 0;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .theme-toggle > span { display: grid; }
html[data-zonely-ui="bootstrap"][data-bs-theme="dark"] .zn-navbar .theme-toggle > .theme-icon-light,
html[data-zonely-ui="bootstrap"]:not([data-bs-theme="dark"]) .zn-navbar .theme-toggle > .theme-icon-dark { display: none; }
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-action { position: relative; }
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-popover {
    display: none;
    position: absolute;
    z-index: 1030;
    inset-inline-end: 0;
    inset-block-start: 100%;
    width: min(22rem,85vw);
    padding: 1rem;
    border: var(--bs-border-width) solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
}
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-action.open > .nav-popover,
html[data-zonely-ui="bootstrap"] .zn-navbar .pages-mega:is(.open,.hover-open,.is-open) > .mega-menu { display: block; }
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-profile {
    align-items: center;
    gap: .45rem;
    background: var(--bs-tertiary-bg);
    border: 1px solid var(--bs-border-color);
    color: var(--bs-body-color);
    padding: .25rem .55rem .25rem .3rem;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-profile:hover { background: var(--developer-menu-hover); }
html[data-zonely-ui="bootstrap"] .nav-profile .profile-avatar { width: 1.6rem; height: 1.6rem; flex-basis: 1.6rem; }
html[data-zonely-ui="bootstrap"] .nav-profile .profile-name { max-width: 9rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
html[data-zonely-ui="bootstrap"] .profile-popover .profile-popover-head {
    display: flex;
    align-items: center;
    gap: .65rem;
    min-width: 0;
    margin-bottom: .8rem;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .profile-popover .developer-account-balance:not([hidden]) {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    margin-bottom: .75rem;
    padding: .65rem;
    border-radius: var(--bs-border-radius);
    background: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-account-balance strong { display: block; }
html[data-zonely-ui="bootstrap"] body .zn-navbar .developer-account-balance a { color: var(--bs-btn-color); }
html[data-zonely-ui="bootstrap"] .profile-popover .zn-account-links { display: grid; gap: .15rem; }
html[data-zonely-ui="bootstrap"] .profile-popover .zn-profile-link {
    display: grid;
    grid-template-columns: 1.1rem minmax(0,1fr) auto;
    align-items: center;
    gap: .55rem;
    padding: .48rem .5rem;
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .profile-popover .zn-profile-link:is(:hover,:focus-visible) { background: var(--developer-menu-hover); }
html[data-zonely-ui="bootstrap"] .profile-popover .zn-profile-link-icon { display: flex; }
html[data-zonely-ui="bootstrap"] .profile-popover .zn-profile-link-icon svg { width: 1.1rem; height: 1.1rem; }
html[data-zonely-ui="bootstrap"] .profile-popover .zn-profile-link-arrow { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .zn-navbar .developer-unread-toggle {
    position: relative;
    justify-content: center;
    width: 2.25rem;
    height: 2.25rem;
    border: 0;
    border-radius: var(--bs-border-radius);
    background: transparent;
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .zn-navbar .developer-unread-toggle:is(:hover,:focus-visible) { background: var(--developer-menu-hover); }
html[data-zonely-ui="bootstrap"] .zonely-unread-badge {
    position: absolute;
    inset-block-start: 0;
    inset-inline-end: 0;
    min-width: 1rem;
    padding: .13rem .19rem;
    border-radius: var(--bs-border-radius-pill);
    background: var(--bs-danger-bg-subtle);
    color: var(--bs-danger-text-emphasis);
    text-align: center;
    font-size: .62rem;
    font-weight: 700;
    line-height: 1;
    pointer-events: none;
}
html[data-zonely-ui="bootstrap"] .zn-navbar :is(.developer-unread-toggle, .cartCreate, .theme-toggle) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    inline-size: 2.25rem;
    block-size: 2.25rem;
    padding: 0;
    border: 1px solid var(--bs-border-color);
    color: var(--bs-body-color);
    background: transparent;
    box-shadow: none;
}
html[data-zonely-ui="bootstrap"] .zn-navbar :is(.developer-unread-toggle, .cartCreate, .theme-toggle):is(:hover, [aria-expanded="true"]) {
    background: var(--developer-menu-hover);
    color: var(--bs-emphasis-color);
}
html[data-zonely-ui="bootstrap"] .zn-navbar :is(.developer-unread-toggle, .cartCreate, .theme-toggle):focus-visible {
    outline: 2px solid var(--bs-link-color);
    outline-offset: 2px;
}
html[data-zonely-ui="bootstrap"] .zn-navbar :is(.developer-unread-toggle, .cartCreate, .theme-toggle) svg {
    display: block;
    width: 1.02rem;
    height: 1.02rem;
    stroke-width: 1.8;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-badge-slot {
    position: absolute;
    inset-block-start: -.35rem;
    inset-inline-end: -.3rem;
    pointer-events: none;
}
html[data-zonely-ui="bootstrap"] .zn-navbar .nav-badge-slot .zonely-unread-badge { position: static; }
html[data-zonely-ui="bootstrap"] .zn-navbar .popover-title { font-weight: 650; margin-bottom: .65rem; }
html[data-zonely-ui="bootstrap"] .zn-navbar .popover-footer-link { display: block; margin-top: .65rem; color: var(--bs-link-color); }
@media (max-width: 575.98px) {
    html[data-zonely-ui="bootstrap"] .zn-navbar .nav-profile .profile-name { display: none; }
    html[data-zonely-ui="bootstrap"] .zn-navbar .nav-profile { padding: .25rem; }
    html[data-zonely-ui="bootstrap"] .zn-navbar .nav-action:has(> .nav-popover) { position: static; }
    html[data-zonely-ui="bootstrap"] .zn-navbar .nav-popover { inset-inline-end: .75rem; }
}
html[data-zonely-ui="bootstrap"] .zn-navbar .mega-menu {
    width: min(33rem, calc(100vw - 2rem));
    max-height: min(70vh, 32rem);
    overflow: auto;
    border-color: var(--bs-border-color);
    box-shadow: var(--bs-box-shadow);
}
@media (max-width: 1199.98px) {
    html[data-zonely-ui="bootstrap"] .zn-navbar .mega-menu {
        position: static;
        transform: none !important;
        width: 100%;
        margin-bottom: .5rem;
    }
}
html[data-zonely-ui="bootstrap"] .mega-menu .mega-link {
    height: 100%;
    min-height: 3rem;
    padding: .65rem;
    border-radius: var(--bs-border-radius);
    background: var(--bs-tertiary-bg);
    white-space: normal;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zl-catmenu__link:is(:hover,:focus-visible) {
    background: var(--developer-menu-hover);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zl-catmenu__link[data-shop-current="is-active"] {
    background: var(--developer-menu-current);
    color: var(--bs-body-color);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .mega-link small { display: block; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .mega-link .mega-icon { flex: 0 0 1.25rem; display: grid; place-items: center; }
html[data-zonely-ui="bootstrap"] .footer-main :is(ul,.footer-links) { padding: 0; list-style: none; }
html[data-zonely-ui="bootstrap"] :is(.profile-avatar,.community-avatar,.zn-xf-avatar,.avatar-stack) {
    display: inline-flex;
    position: relative;
    inline-size: 2rem;
    block-size: 2rem;
    flex: 0 0 2rem;
}
html[data-zonely-ui="bootstrap"] .avatar-stack img { width: 100%; height: 100%; object-fit: cover; border-radius: var(--bs-border-radius); }
html[data-zonely-ui="bootstrap"] :is(.avatar-frame-overlay,.gp-avatar-frame) {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: contain !important;
    border-radius: 0 !important;
    pointer-events: none;
    z-index: 1;
}

/* ==========================================================================
   LINKS AND ICONS
   Keep accessible focus and labels for icon-only actions.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body a:any-link,
html[data-zonely-ui="bootstrap"] body a:any-link:hover {
    text-decoration: none !important;
}
html[data-zonely-ui="bootstrap"] body a:any-link:focus-visible {
    outline: 2px solid var(--bs-link-color);
    outline-offset: 2px;
}
html[data-zonely-ui="bootstrap"] :is(#zonely_content, .zn-auth-layout) :is([data-feather],svg.feather):not([data-zonely-home-stat],[data-developer-forum-stat],[data-developer-count],[data-developer-action-icon],:where(.ai-ed-bar-wrap *, .ai-ed-proof-row *)) { display: none !important; }
html[data-zonely-ui="bootstrap"] #zonely_content :is(.btn-icon, .btn-like, .btn-dislike, button[aria-label], button[data-afk-chat-send], a[aria-label]):not(.btn-close,:where(.ai-ed-bar-wrap *, .ai-ed-proof-row *)):has(> :is([data-feather],svg.feather):not([data-developer-action-icon]):only-child)::before {
    content: var(--developer-action-glyph, "⋯");
    font-size: 1.05rem;
    line-height: 1;
}
html[data-zonely-ui="bootstrap"] #zonely_content :has(> :is([data-feather="x"],.feather-x)) { --developer-action-glyph: "×"; }
html[data-zonely-ui="bootstrap"] #zonely_content :has(> :is([data-feather="plus"],.feather-plus)) { --developer-action-glyph: "+"; }
html[data-zonely-ui="bootstrap"] #zonely_content :has(> :is([data-feather="send"],.feather-send,.feather-arrow-right)) { --developer-action-glyph: "→"; }
html[data-zonely-ui="bootstrap"] #zonely_content :has(> :is([data-feather="arrow-left"],.feather-arrow-left,.feather-chevron-left)) { --developer-action-glyph: "←"; }
html[data-zonely-ui="bootstrap"] #zonely_content :has(> :is([data-feather="chevron-right"],.feather-chevron-right)) { --developer-action-glyph: "›"; }

/* ==========================================================================
   FOOTER AND REGIONAL PREFERENCES
   The shared language menu supplies behavior.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body .zn-footer { background: var(--bs-tertiary-bg) !important; }
html[data-zonely-ui="bootstrap"] body .zn-footer .community-ribbon {
    background: transparent !important;
    border-bottom: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .community-ribbon-copy small,
html[data-zonely-ui="bootstrap"] .footer-copy,
html[data-zonely-ui="bootstrap"] .footer-bottom { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .community-users {
    flex-direction: row-reverse;
    margin-inline-start: auto;
}
html[data-zonely-ui="bootstrap"] .community-user {
    background: var(--bs-body-bg);
    border-radius: var(--bs-border-radius);
    padding: .3rem .55rem .3rem .3rem;
    font-size: .875rem;
}
html[data-zonely-theme="Default"] :is(.community-avatar,.zn-user-quick-profile__avatar.avatar-stack) {
    border-radius: var(--bs-border-radius-sm);
    background: var(--bs-tertiary-bg) url("/Files/Src/Views/Themes/Default/Assets/fallback-user.svg") center/70% no-repeat;
}
html[data-zonely-ui="bootstrap"] .footer-bottom { border-top: 1px solid var(--bs-border-color); font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .software-badge img { width: auto; height: 1.25rem; object-fit: contain; }
html[data-zonely-ui="bootstrap"] .footer-socials .social-link {
    display: grid;
    place-items: center;
    width: 2rem;
    height: 2rem;
    background: var(--bs-body-bg);
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .zn-footer .footer-link:hover { color: var(--bs-link-color); }
html[data-zonely-ui="bootstrap"] .footer-language-menu { position: relative; z-index: 20; }
html[data-zonely-ui="bootstrap"] :is(.footer-language-trigger,.footer-language-option) {
    display: flex;
    align-items: center;
    gap: .5rem;
    background-color: var(--bs-body-bg);
    color: var(--bs-body-color);
    font: inherit;
    font-size: .875rem;
}
html[data-zonely-ui="bootstrap"] .footer-language-trigger.form-select-sm {
    min-height: calc(1.5em + .5rem + 2px);
    padding: .25rem 2.25rem .25rem .5rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-sm);
    text-align: start;
}
html[data-zonely-ui="bootstrap"] .footer-country-flag { flex: 0 0 20px; }
html[data-zonely-ui="bootstrap"] .footer-country-flag .flag { display: block; border-radius: .15rem; }
html[data-zonely-ui="bootstrap"] .footer-language-list {
    position: absolute;
    inset-block-end: calc(100% + .375rem);
    inset-inline-start: 0;
    min-width: 10rem;
    width: max-content;
    max-width: min(17rem, calc(100vw - 2rem));
    max-height: 16rem;
    overflow: auto;
    overscroll-behavior-y: contain;
    padding: .25rem;
    background: var(--bs-body-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    box-shadow: var(--bs-box-shadow-sm);
}
html[data-zonely-ui="bootstrap"] .footer-language-option { border: 0; width: 100%; padding: .45rem .6rem; border-radius: var(--bs-border-radius-sm); }
html[data-zonely-ui="bootstrap"] .footer-language-option:is(:hover,:focus-visible,[aria-current="true"]) { background: var(--bs-primary-bg-subtle); }

/* ==========================================================================
   PROFILE PREVIEW AND DRAWERS
   Bootstrap tokens style the shared overlay components.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body .user-menu[data-zonely-menu="true"] {
    max-height: min(28rem, 75vh);
    overflow: auto;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    box-shadow: var(--bs-box-shadow);
}
html[data-zonely-ui="bootstrap"] body .zn-user-quick-profile {
    --zn-uqp-bg: var(--bs-body-bg);
    --zn-uqp-soft: var(--bs-tertiary-bg);
    --zn-uqp-border: var(--bs-border-color);
    --zn-uqp-text: var(--bs-body-color);
    --zn-uqp-muted: var(--bs-secondary-color);
    --zn-uqp-primary: var(--bs-link-color);
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile--loading,
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__retry { padding: 1rem; }
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__hero {
    display: flex;
    align-items: center;
    gap: .65rem;
    padding: .85rem;
    background-color: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__avatar.avatar-stack {
    width: 2.75rem;
    height: 2.75rem;
    flex-basis: 2.75rem;
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__avatar > .avatar-stack,
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__avatar img {
    margin: 0 !important;
    width: 100% !important;
    height: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__avatar { flex: 0 0 2.75rem; }
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__identity { min-width: 0; }
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__name,
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__name .role-name {
    font-size: 1rem;
    font-weight: 600;
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__meta {
    display: flex;
    flex-wrap: wrap;
    gap: .25rem;
    margin-top: .3rem;
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__presence {
    margin-top: .3rem;
    font-size: .8rem;
    font-weight: 400;
}
html[data-zonely-ui="bootstrap"] .developer-demo-animated-name {
    animation: developer-demo-name-color 3s ease-in-out infinite alternate;
}
@keyframes developer-demo-name-color {
    from { color: var(--bs-primary-text-emphasis); }
    to { color: var(--bs-danger-text-emphasis); }
}
@media (prefers-reduced-motion: reduce) {
    html[data-zonely-ui="bootstrap"] .developer-demo-animated-name { animation: none; }
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__actions { padding: .4rem; }
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__action {
    display: block;
    padding: .55rem;
    border-radius: var(--bs-border-radius-sm);
    font-weight: 500;
}
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__action-text { font-weight: 500; }
html[data-zonely-ui="bootstrap"] .zn-user-quick-profile__action:is(:hover,:focus-visible) { background: var(--bs-primary-bg-subtle); }
@media (max-width: 1199.98px) {
    html[data-zonely-ui="bootstrap"] #mobileNavbarMenu {
        --bs-offcanvas-width: min(22rem, 90vw);
        z-index: var(--bs-offcanvas-zindex);
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
    }
    html[data-zonely-ui="bootstrap"] #mobileNavbarMenu .offcanvas-header { border-bottom: 1px solid var(--bs-border-color); }
    html[data-zonely-ui="bootstrap"] #mobileNavbarMenu .nav-link { padding: .75rem; border-radius: var(--bs-border-radius); }
    html[data-zonely-ui="bootstrap"] #mobileNavbarMenu .nav-link[aria-current="page"] {
        color: var(--bs-link-color);
        background: var(--bs-primary-bg-subtle);
    }
    html[data-zonely-ui="bootstrap"] #mobileNavbarMenu .mega-menu {
        position: static !important;
        transform: none !important;
        width: 100%;
    }
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) {
    --bs-offcanvas-bg: var(--bs-body-bg);
    --bs-offcanvas-color: var(--bs-body-color);
    --bs-offcanvas-border-color: var(--bs-border-color);
    max-width: 100%;
    min-width: 0;
    color: var(--bs-body-color);
    background: var(--bs-body-bg) !important;
    box-shadow: var(--bs-box-shadow);
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.card-header,.card-footer,.offcanvas-header,.offcanvas-footer) {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .6rem;
    min-height: 0;
    padding: .85rem 1rem;
    background: var(--bs-tertiary-bg);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .drawer[data-zonely-drawer="true"] :is(.card-title,.card-body) { min-width: 0; }
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.card-body,.offcanvas-body) {
    min-height: 0;
    overflow-y: auto;
    overscroll-behavior-y: contain;
}
html[data-zonely-ui="bootstrap"] #drawer_friends_panel { max-width: min(100%, 58rem); }
html[data-zonely-ui="bootstrap"] #drawer_friends_panel > .card > .card-body {
    flex: 1 1 0;
    max-height: none !important;
}
html[data-zonely-ui="bootstrap"] #drawer_friends_panel > .card > :is(.card-header,.card-footer) { flex: 0 0 auto; }
html[data-zonely-ui="bootstrap"] #drawer_friends_panel > .card > .card-body > div > .card-body { padding: .75rem 0 0; }
html[data-zonely-ui="bootstrap"] #drawer_friends_panel .zn-dt-is-empty .zn-dt-pagination { display: none; }
html[data-zonely-ui="bootstrap"] body #drawer_friends_panel [data-friends-tab].active {
    background: var(--bs-primary-bg-subtle) !important;
    color: var(--bs-primary-text-emphasis) !important;
    border-color: var(--bs-primary-border-subtle);
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.card-title,.offcanvas-title) {
    color: var(--bs-emphasis-color);
    margin-bottom: 0;
}
html[data-zonely-ui="bootstrap"] .drawer[data-zonely-drawer="true"] .card-title a:not([href]) {
    color: inherit !important;
    text-decoration: none !important;
    cursor: default;
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.card,.bg-white) {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color);
    border-color: var(--bs-border-color) !important;
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.bg-light,.bg-body-tertiary) {
    background-color: var(--bs-tertiary-bg) !important;
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.text-dark,.text-gray-700,.text-gray-800,.text-gray-900) {
    color: var(--bs-body-color) !important;
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.text-muted,.text-gray-400,.text-gray-600) {
    color: var(--bs-secondary-color) !important;
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) .badge-light-primary {
    background-color: var(--bs-primary-bg-subtle) !important;
    color: var(--bs-primary-text-emphasis) !important;
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) .btn-light {
    --bs-btn-color: var(--bs-body-color);
    --bs-btn-bg: var(--bs-tertiary-bg);
    --bs-btn-border-color: var(--bs-border-color);
    --bs-btn-hover-color: var(--bs-emphasis-color);
    --bs-btn-hover-bg: var(--developer-menu-hover);
    --bs-btn-hover-border-color: var(--bs-border-color);
    --bs-btn-active-color: var(--bs-emphasis-color);
    --bs-btn-active-bg: var(--developer-menu-current);
    --bs-btn-active-border-color: var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) .btn-light-primary {
    --developer-drawer-btn-bg: var(--bs-primary-bg-subtle);
    --developer-drawer-btn-color: var(--bs-primary-text-emphasis);
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) .btn-light-danger {
    --developer-drawer-btn-bg: var(--bs-danger-bg-subtle);
    --developer-drawer-btn-color: var(--bs-danger-text-emphasis);
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) .btn-light-success {
    --developer-drawer-btn-bg: var(--bs-success-bg-subtle);
    --developer-drawer-btn-color: var(--bs-success-text-emphasis);
}
html[data-zonely-ui="bootstrap"] :is(.drawer[data-zonely-drawer="true"],.offcanvas) .btn-light-warning {
    --developer-drawer-btn-bg: var(--bs-warning-bg-subtle);
    --developer-drawer-btn-color: var(--bs-warning-text-emphasis);
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.btn-light-primary,.btn-light-danger,.btn-light-success,.btn-light-warning) {
    color: var(--developer-drawer-btn-color) !important;
    background-color: var(--developer-drawer-btn-bg) !important;
}
html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"],.offcanvas) :is(.btn-light-primary,.btn-light-danger,.btn-light-success,.btn-light-warning):is(:hover,:focus-visible) {
    border-color: var(--developer-drawer-btn-color);
}
html[data-zonely-ui="bootstrap"] select.select2-hidden-accessible {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    margin: -1px !important;
    padding: 0 !important;
    border: 0 !important;
    overflow: hidden !important;
    clip-path: inset(50%);
    white-space: nowrap;
}
html[data-zonely-ui="bootstrap"] .select2-container {
    position: relative;
    display: inline-block;
    max-width: 100%;
    vertical-align: middle;
}
html[data-zonely-ui="bootstrap"] :is(.select2-selection,.select2-dropdown,.select2-search--dropdown,.select2-results) {
    display: block;
}
html[data-zonely-ui="bootstrap"] :is(.select2-selection,.select2-dropdown,.select2-search__field) {
    border: var(--bs-border-width) solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .select2-container .select2-selection--single {
    min-height: calc(1.5em + .75rem + 2px);
    display: flex;
    align-items: center;
    position: relative;
    cursor: pointer;
}
html[data-zonely-ui="bootstrap"] .select2-selection--single .select2-selection__rendered {
    color: var(--bs-body-color);
    min-width: 0;
    padding: .375rem 2.75rem .375rem .75rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
html[data-zonely-ui="bootstrap"] .select2-selection--single .select2-selection__clear {
    position: absolute;
    inset-inline-end: 1.9rem;
    inset-block-start: 50%;
    transform: translateY(-50%);
    border: 0;
    background: transparent;
    color: var(--bs-secondary-color);
}
html[data-zonely-ui="bootstrap"] .select2-selection--single .select2-selection__arrow {
    position: absolute;
    inset-inline-end: .85rem;
    top: 50%;
    width: .5rem;
    height: .5rem;
    border: solid var(--bs-secondary-color);
    border-width: 0 1.5px 1.5px 0;
    transform: translateY(-75%) rotate(45deg);
    pointer-events: none;
}
html[data-zonely-ui="bootstrap"] .select2-selection__arrow b { display: none; }
html[data-zonely-ui="bootstrap"] .select2-dropdown {
    overflow: hidden;
    box-shadow: var(--bs-box-shadow);
}
html[data-zonely-ui="bootstrap"] .select2-search--dropdown { padding: .5rem; }
html[data-zonely-ui="bootstrap"] .select2-search--hide { display: none; }
html[data-zonely-ui="bootstrap"] .select2-search__field {
    width: 100%;
    margin: 0;
    padding: .375rem .625rem;
}
html[data-zonely-ui="bootstrap"] .select2-results__options {
    max-height: 13rem;
    overflow-y: auto;
    overscroll-behavior: contain;
    margin: 0;
    padding: 0;
    list-style: none;
}
html[data-zonely-ui="bootstrap"] .select2-results__option { padding: .55rem .75rem; }
html[data-zonely-ui="bootstrap"] .select2-results__option[role="option"]:not([aria-disabled="true"]) { cursor: pointer; }
html[data-zonely-ui="bootstrap"] :is(.select2-results__option--highlighted,.select2-results__option[aria-selected="true"],.select2-results__option[role="option"]:not([aria-disabled="true"]):hover) {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-emphasis-color);
}
html[data-zonely-ui="bootstrap"] .select2-container :is(.select2-results__option,.select2-selection__rendered) .text-dark {
    color: var(--bs-emphasis-color) !important;
}
html[data-zonely-ui="bootstrap"] body .swal2-container .swal2-popup {
    display: grid;
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .swal2-container :is(.swal2-title,.swal2-html-container) { color: inherit; }
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) .swal2-icon:is(.swal2-warning,.swal2-error) {
    box-sizing: border-box;
    width: 4rem;
    height: 4rem;
    align-items: center;
    border: 2px solid currentColor;
    background: var(--alert-icon-bg);
    color: var(--alert-icon-color);
    line-height: 1;
}
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) .swal2-icon.swal2-warning {
    --alert-icon-bg: var(--bs-warning-bg-subtle);
    --alert-icon-color: var(--bs-warning-text-emphasis);
}
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) .swal2-icon.swal2-error {
    --alert-icon-bg: var(--bs-danger-bg-subtle);
    --alert-icon-color: var(--bs-danger-text-emphasis);
}
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) .swal2-warning .swal2-icon-content {
    position: absolute;
    inset: 0;
    justify-content: center;
    font-size: 2rem;
    font-weight: 650;
    line-height: 1;
}
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) .swal2-error .swal2-x-mark {
    position: absolute;
    inset: 0;
    display: grid;
    place-items: center;
    animation: none;
}
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) .swal2-error [class^="swal2-x-mark-line"] {
    position: static;
    grid-area: 1 / 1;
    width: 1.7rem;
    height: .18rem;
    background: currentColor;
}
html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) :is(.swal2-warning,.swal2-error).swal2-icon-show {
    animation: developer-alert-icon-in .24s ease-out both;
}
@keyframes developer-alert-icon-in {
    from { opacity: 0; transform: scale(.82); }
    to { opacity: 1; transform: scale(1); }
}
@media (prefers-reduced-motion: reduce) {
    html[data-zonely-ui="bootstrap"] .swal2-popup:not(.swal2-toast) :is(.swal2-warning,.swal2-error).swal2-icon-show { animation: none; }
}
html[data-zonely-ui="bootstrap"] body .modal-backdrop { z-index: var(--zonely-backdrop-z, 12995) !important; }
html[data-zonely-ui="bootstrap"] body .modal { z-index: var(--zonely-modal-z, 13000) !important; }
html[data-zonely-ui="bootstrap"] body .swal2-container { z-index: 14000 !important; }
html[data-zonely-ui="bootstrap"] .swal2-container.zn-copy-ip-backdrop { z-index: 2000000; }
html[data-zonely-ui="bootstrap"] .swal2-container .zn-copy-ip-swal.swal2-popup {
    width: min(23rem, 100%);
    padding: 0 1.25rem 1.65rem;
    border-radius: var(--bs-border-radius-lg);
    box-shadow: var(--bs-box-shadow-lg);
}
html[data-zonely-ui="bootstrap"] .zn-copy-ip-swal .swal2-title {
    padding: .8rem 0 0;
    font-size: 1.2rem;
}
html[data-zonely-ui="bootstrap"] .zn-copy-ip-swal .swal2-html-container {
    margin: .45rem 0 0;
    padding: 0;
    color: var(--bs-secondary-color);
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .zn-copy-ip-enter { animation: zonely-copy-show .32s cubic-bezier(.22, 1, .36, 1) both; }
html[data-zonely-ui="bootstrap"] .zn-copy-ip-exit { animation: zonely-copy-show .14s ease-in reverse both; }
@keyframes zonely-copy-show {
    from { opacity: 0; transform: translateY(10px) scale(.96); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
/* ==========================================================================
   SPA PROGRESS
   The shared navigation runtime updates progress.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] #zonelyProgress {
    position: fixed;
    z-index: 13990;
    inset: 0 0 auto;
    height: 2px;
    pointer-events: none;
    opacity: 0;
    transition: opacity .16s ease;
}
html[data-zonely-ui="bootstrap"] #zonelyProgress.show { opacity: 1; }
html[data-zonely-ui="bootstrap"] #zonelyProgressBar {
    height: 100%;
    width: 0;
    background: color-mix(in srgb, var(--zn-system-primary, var(--bs-primary)) 66%, var(--bs-secondary-color));
    transition: width 12s linear;
}
html[data-zonely-ui="bootstrap"] #nprogress .bar { height: 2px !important; box-shadow: none !important; }
html[data-zonely-ui="bootstrap"] #nprogress :is(.peg,.spinner) { display: none; }

html[data-zonely-ui="bootstrap"] :is(button, .btn) .spinner-border {
    width: .875rem !important;
    height: .875rem !important;
    border-width: .1rem;
    color: currentColor !important;
    flex: 0 0 .875rem;
    vertical-align: -.1em;
}
html[data-zonely-ui="bootstrap"] :is(button, .btn) > .d-flex:has(> .spinner-border:first-child) {
    display: grid !important;
    grid-template-columns: minmax(.875rem, 1fr) auto minmax(.875rem, 1fr);
    align-items: center;
    gap: .45rem !important;
    text-align: center;
}
html[data-zonely-ui="bootstrap"] :is(button, .btn) > .d-flex > .spinner-border:first-child {
    justify-self: end;
    margin: 0 !important;
}

/* ==========================================================================
   TOAST NOTIFICATIONS
   The shared component manages timing and dismissal.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] .zonely-toast {
    --toast-accent: var(--bs-info-text-emphasis);
    position: fixed;
    z-index: 2147483647;
    inset-block-start: 0;
    inset-inline: 0;
    display: grid;
    grid-template-columns: 1fr minmax(0,76rem) 1fr;
    align-items: center;
    gap: .75rem;
    min-height: 3.5rem;
    padding: max(.65rem, env(safe-area-inset-top)) .75rem .65rem;
    background: color-mix(in srgb, var(--toast-accent) 9%, var(--bs-body-bg));
    color: var(--bs-body-color);
    border-bottom: 2px solid var(--toast-accent);
    box-shadow: var(--bs-box-shadow-sm);
    text-align: center;
    animation: zonely-toast-slide-in .46s cubic-bezier(.22, 1, .36, 1) both;
}
html[data-zonely-ui="bootstrap"] .zonely-toast > div { grid-column: 2; }
@keyframes zonely-toast-slide-in { from { transform: translateY(-100%); } to { transform: translateY(0); } }
@media (prefers-reduced-motion: reduce) {
    html[data-zonely-ui="bootstrap"] :is(.zonely-toast, .zn-copy-ip-enter, .zn-copy-ip-exit) { animation: none; }
}
html[data-zonely-ui="bootstrap"] .zonely-toast[data-type="success"] { --toast-accent: var(--bs-success-text-emphasis); }
html[data-zonely-ui="bootstrap"] .zonely-toast[data-type="error"] { --toast-accent: var(--bs-danger-text-emphasis); }
html[data-zonely-ui="bootstrap"] .zonely-toast[data-type="warning"] { --toast-accent: var(--bs-warning-text-emphasis); }
html[data-zonely-ui="bootstrap"] .zonely-toast-message { white-space: pre-line; overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] .zonely-toast-close {
    display: grid;
    place-items: center;
    grid-column: 3;
    justify-self: end;
    width: 1.6rem;
    height: 1.6rem;
    padding: 0;
    border: 0;
    border-radius: var(--bs-border-radius-sm);
    color: var(--bs-secondary-color);
    background: transparent;
    font-size: 1.2rem;
    line-height: 1;
}
@media (max-width: 80rem) {
    html[data-zonely-ui="bootstrap"] .zonely-toast { grid-template-columns: 1.6rem minmax(0,1fr) 1.6rem; }
}
html[data-zonely-ui="bootstrap"] .zonely-toast-close:hover { background: var(--bs-tertiary-bg); }

/* ==========================================================================
   HOME HERO CAROUSEL
   Bootstrap Carousel manages slide state and controls.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body #zonely_content .developer-hero-section,
html[data-zonely-ui="bootstrap"] body #zonely_content .zn-main {
    padding-block: 1rem !important;
    margin-block: 0 !important;
    background: none !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content :is(.developer-hero-section,.zn-main) > .container-xxl {
    max-width: none;
    padding-inline: 0;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .developer-hero-section::before,
html[data-zonely-ui="bootstrap"] body #zonely_content .developer-hero-slide::before {
    display: none !important;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .developer-hero-slide {
    display: grid;
    grid-template-columns: minmax(0,1fr) minmax(0,1fr);
    align-items: stretch;
    overflow: hidden;
    min-height: clamp(12rem,20vw,16rem);
}
html[data-zonely-ui="bootstrap"] .developer-hero-carousel { border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius-lg); overflow: hidden; background: var(--bs-tertiary-bg); }
html[data-zonely-ui="bootstrap"] .zn-slide-bg { display: block; width: 100%; height: 100%; min-height: 0; max-height: 16rem; object-fit: cover; }
html[data-zonely-ui="bootstrap"] .developer-hero-caption { display: flex; flex-direction: column; justify-content: center; padding: clamp(1rem,3vw,2rem); overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] .developer-hero-caption :is(h1,h2,h3) { margin-bottom: .6rem; font-size: clamp(1.3rem,2.4vw,2rem); }
html[data-zonely-ui="bootstrap"] .developer-hero-description { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-hero-description > :last-child { margin-bottom: 0; }
html[data-zonely-ui="bootstrap"] .developer-hero-controls { padding: .4rem .6rem; border-top: 1px solid var(--bs-border-color); background: var(--bs-body-bg); }
html[data-zonely-ui="bootstrap"] .developer-hero-controls .carousel-indicators { position: static; order: 0; margin: 0; }
html[data-zonely-ui="bootstrap"] .developer-hero-controls .carousel-indicators button { width: 1.2rem; height: .28rem; background: var(--bs-secondary-color); border-radius: 1rem; background-clip: padding-box; }
html[data-zonely-ui="bootstrap"] .developer-hero-controls .carousel-indicators button.active { background-color: var(--bs-link-color); }
html[data-zonely-ui="bootstrap"] .developer-hero-controls :is(.carousel-control-prev,.carousel-control-next) {
    position: static;
    width: 2rem;
    height: 2rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    opacity: 1;
}
html[data-zonely-ui="bootstrap"] .developer-hero-controls .carousel-control-prev { order: -1; }
html[data-zonely-ui="bootstrap"] .developer-hero-controls .carousel-control-next { order: 1; }
html[data-zonely-ui="bootstrap"] .developer-hero-controls :is(.carousel-control-prev-icon,.carousel-control-next-icon) { width: 1rem; height: 1rem; filter: invert(1); }
html[data-zonely-ui="bootstrap"][data-bs-theme="dark"] .developer-hero-controls :is(.carousel-control-prev-icon,.carousel-control-next-icon) { filter: none; }
html[data-zonely-ui="bootstrap"] .announcement-image { display: block; position: relative; }
html[data-zonely-ui="bootstrap"] .announcement-image img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    background: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .announcement-badge {
    position: absolute;
    inset-block-start: .5rem;
    inset-inline-start: .5rem;
    max-inline-size: calc(100% - 1rem);
    padding: .2rem .5rem;
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
    font-size: .8rem;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .announcement-meta { color: var(--bs-secondary-color); font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .announcement-stats svg { width: 1rem; height: 1rem; }
html[data-zonely-ui="bootstrap"] .announcement-pagination-wrap:not([hidden]) { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .75rem; margin-top: 1rem; }
html[data-zonely-ui="bootstrap"] .announcement-pagination { flex-wrap: wrap; }
html[data-zonely-ui="bootstrap"] .announcement-pagination-count { color: var(--bs-secondary-color); font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .announcement-text { color: var(--bs-secondary-color); margin-bottom: 0; }
html[data-zonely-ui="bootstrap"] .announcement-title,
html[data-zonely-ui="bootstrap"] .side-head :is(h2,h3) { font-size: 1.1rem; }
html[data-zonely-ui="bootstrap"] .side-head { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
html[data-zonely-ui="bootstrap"] .zn-sidebar-table-wrap { overflow-x: auto; }
html[data-zonely-ui="bootstrap"] .zn-sidebar-table-wrap table { width: 100%; }
html[data-zonely-ui="bootstrap"] .zn-sidebar-table-wrap :is(th,td) { padding: .45rem .65rem; }
html[data-zonely-ui="bootstrap"] .developer-credit-leader {
    padding: .65rem;
    background: var(--bs-tertiary-bg);
    border-bottom: var(--bs-border-width) solid var(--bs-border-color);
}

/* ==========================================================================
   SHARED SURFACES, FORMS, AND TABLES
   Use Bootstrap component classes as the base.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body :is(#zonely_content, .zn-auth-layout, .offcanvas, .modal-content) .card {
    background: var(--bs-body-bg) !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: var(--bs-border-radius) !important;
    box-shadow: none !important;
}
html[data-zonely-ui="bootstrap"] body :is(#zonely_content, .zn-auth-layout, .drawer[data-zonely-drawer="true"], .offcanvas, .modal-content) :is(.form-control, .form-select) {
    background-color: var(--bs-body-bg);
    border-color: var(--bs-border-color);
    color: var(--bs-body-color);
    border-radius: var(--bs-border-radius);
    min-width: 0;
}
html[data-zonely-ui="bootstrap"] body :is(.offcanvas, .modal-content, .swal2-popup) {
    color: var(--bs-body-color);
    background: var(--bs-body-bg);
}
html[data-zonely-ui="bootstrap"] body .offcanvas { max-width: 100%; }
html[data-zonely-ui="bootstrap"] body .table-responsive { max-width: 100%; overflow-x: auto; }
html[data-zonely-ui="bootstrap"] .zn-dt > :is(.zn-dt-toolbar, .zn-dt-footer) {
    margin: 0;
    padding: .75rem 1rem;
    gap: .5rem 1rem;
}
html[data-zonely-ui="bootstrap"] .zn-dt > .zn-dt-toolbar:not(:has(.dataTables_filter)) { display: none; }
html[data-zonely-ui="bootstrap"] .zn-dt > .zn-dt-toolbar > :only-child {
    width: auto;
    margin-inline-start: auto;
    padding: 0;
}
html[data-zonely-ui="bootstrap"] [data-developer-table-search] .zn-dt > .zn-dt-toolbar { display: none; }
html[data-zonely-ui="bootstrap"] .zn-dt > .zn-dt-footer {
    align-items: center;
    border-top: var(--bs-border-width) solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .zn-dt > .zn-dt-footer > * {
    width: auto;
    margin: 0;
    padding: 0;
}
html[data-zonely-ui="bootstrap"] .zn-dt-footer .zn-dt-length { min-width: 4rem; }
html[data-zonely-ui="bootstrap"] .zn-dt-footer :has(> .zn-dt-pagination) { margin-inline-start: auto; }
html[data-zonely-ui="bootstrap"] .zn-dt-footer .pagination { margin: 0; }
html[data-zonely-ui="bootstrap"] :is(.zn-game-media,.help-topic-media) img { width: 100%; aspect-ratio: 16/9; object-fit: cover; }
html[data-zonely-ui="bootstrap"] .zn-profile-aside .menu-link.active { background-color: var(--bs-primary-bg-subtle); }
html[data-zonely-ui="bootstrap"] .zn-profile-aside .menu-content { color: var(--bs-secondary-color) !important; }
html[data-zonely-ui="bootstrap"] .zn-profile-aside { width: 16rem; flex: 0 0 16rem; }
html[data-zonely-ui="bootstrap"] #zonely_content:has(> #zonely_aside) {
    display: grid;
    grid-template-columns: 16rem minmax(0,1fr);
    align-items: start;
    gap: 1rem;
}
html[data-zonely-ui="bootstrap"] .gp-avatar-wrapper { width: 4rem; height: 4rem; position: relative; }
html[data-zonely-ui="bootstrap"] .gp-avatar img { width: 4rem; height: 4rem; object-fit: cover; border-radius: var(--bs-border-radius); }
html[data-zonely-ui="bootstrap"] .gp-avatar-frame { position: absolute; inset: 0; }
html[data-zonely-ui="bootstrap"] .gp-record-tab { border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius); background: var(--bs-body-bg); color: var(--bs-body-color); padding: .35rem .65rem; }
html[data-zonely-ui="bootstrap"] .gp-record-panel:not(.active):not(.show) { display: none; }
html[data-zonely-ui="bootstrap"] .zn-xf-index :is(.zn-xf-node,.zn-xf-recent,.zn-xf-member-row) { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; padding: .75rem; }
html[data-zonely-ui="bootstrap"] .zn-xf-index :is(.zn-xf-node-main,.zn-xf-latest-link) { display: flex; align-items: center; gap: .75rem; flex: 1 1 12rem; }
html[data-zonely-ui="bootstrap"] .zn-xf-index :is(.zn-xf-node-copy,.zn-xf-latest-copy,.zn-xf-recent-copy) { display: grid; gap: .25rem; }
html[data-zonely-ui="bootstrap"] .zn-xf-index :is(.zn-xf-node-stats,.zn-xf-recent-metrics,.zn-xf-recent-meta) { display: flex; flex-wrap: wrap; gap: .5rem; }
html[data-zonely-ui="bootstrap"] .zn-xf-node-icon img { width: 2rem; height: 2rem; object-fit: contain; }

/* ==========================================================================
   ACCOUNT AND AUTHENTICATION
   Shared form styles apply across entry and account views.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] .zn-auth-layout {
    --entry-inset: clamp(1.15rem, 4vw, 2.25rem);
    display: grid;
    place-items: center;
    min-block-size: 100svh;
    padding-block: clamp(1.25rem, 4vw, 3.25rem);
}
html[data-zonely-ui="bootstrap"] .developer-entry-frame {
    width: min(100%, 55rem);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-lg);
    background: var(--bs-body-bg);
}
html[data-zonely-ui="bootstrap"] :is(.developer-entry-header, .developer-entry-footer) {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: .5rem 1rem;
    padding: .95rem var(--entry-inset);
}
html[data-zonely-ui="bootstrap"] .developer-entry-header { border-bottom: 1px solid var(--bs-border-color); }
html[data-zonely-ui="bootstrap"] .developer-entry-footer {
    border-top: 1px solid var(--bs-border-color);
    font-size: .85rem;
}
html[data-zonely-ui="bootstrap"] .developer-entry-frame :is(.developer-entry-home, .zn-auth-links a, .zn-auth-powered) {
    color: var(--bs-secondary-color);
}
html[data-zonely-ui="bootstrap"] .developer-entry-frame :is(.developer-entry-home, .zn-auth-links a, .zn-auth-powered):hover {
    color: var(--bs-link-color);
}
html[data-zonely-ui="bootstrap"] .developer-entry-home { font-size: .9rem; text-align: end; }
html[data-zonely-ui="bootstrap"] .developer-entry-frame .zn-auth-logo img {
    display: block;
    height: 2.25rem !important;
    max-width: 8rem !important;
}
html[data-zonely-ui="bootstrap"] .developer-entry-frame .zn-auth-links { display: flex; flex-wrap: wrap; gap: .35rem 1rem; }
html[data-zonely-ui="bootstrap"] .developer-entry-main { display: grid; grid-template-columns: minmax(0, .84fr) minmax(0, 1.16fr); }
html[data-zonely-ui="bootstrap"] .developer-entry-intro {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
    padding: var(--entry-inset);
    border-inline-end: 1px solid var(--bs-border-color);
    background: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-entry-intro h1 {
    margin-bottom: .65rem;
    font-size: clamp(1.55rem, 3.2vw, 2.35rem);
    font-weight: 650;
    line-height: 1.15;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-entry-intro p { margin-bottom: .75rem; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-entry-action { font-weight: 600; }
html[data-zonely-ui="bootstrap"] .developer-entry-form {
    display: grid;
    align-content: start;
    gap: 1rem;
    min-width: 0;
    padding: var(--entry-inset);
}
html[data-zonely-ui="bootstrap"] :is(.developer-entry-form .form-label, .developer-entry-custom-field) { display: block; }
html[data-zonely-ui="bootstrap"] .developer-entry-form .form-label { margin-bottom: .35rem; font-size: .9rem; font-weight: 600; }
html[data-zonely-ui="bootstrap"] .developer-entry-form .form-control { min-height: 2.75rem; }
html[data-zonely-ui="bootstrap"] .developer-entry-form .form-control:focus { border-color: var(--bs-link-color); }
html[data-zonely-ui="bootstrap"] .developer-entry-form .form-check-label { font-size: .9rem; }
html[data-zonely-ui="bootstrap"] .developer-entry-options {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: .4rem 1rem;
    font-size: .9rem;
}
html[data-zonely-ui="bootstrap"] .developer-entry-options .form-check { margin-inline-end: auto; }
html[data-zonely-ui="bootstrap"] .developer-entry-form :is(.developer-entry-submit, .social-btn) { min-height: 2.75rem; font-weight: 600; }
html[data-zonely-ui="bootstrap"] .developer-entry-form .developer-entry-submit { width: 100%; }
html[data-zonely-ui="bootstrap"] .developer-entry-providers:has(> button) {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 8rem), 1fr));
    gap: .55rem;
}
html[data-zonely-ui="bootstrap"] .developer-entry-providers:not(:has(> button)) { display: none; }
html[data-zonely-ui="bootstrap"] .developer-entry-providers .social-btn {
    --bs-btn-color: var(--bs-body-color);
    --bs-btn-border-color: var(--bs-border-color);
    --bs-btn-hover-color: var(--bs-body-color);
    --bs-btn-hover-bg: var(--developer-menu-hover);
    --bs-btn-hover-border-color: var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-entry-fields-pair {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 10rem), 1fr));
    gap: .8rem;
}
html[data-zonely-ui="bootstrap"] .developer-entry-form .developer-entry-password {
    position: relative;
    display: grid;
    place-items: center;
    min-inline-size: 2.75rem;
    padding: 0;
    border-color: var(--bs-border-color);
    color: var(--bs-secondary-color);
}
html[data-zonely-ui="bootstrap"] .developer-entry-form .password-toggle .form-control {
    border-start-end-radius: 0;
    border-end-end-radius: 0;
}
html[data-zonely-ui="bootstrap"] .developer-entry-form .developer-entry-password > span { display: none !important; }
html[data-zonely-ui="bootstrap"] .developer-entry-form .developer-entry-password:hover {
    background: var(--developer-menu-hover);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .developer-entry-password::before {
    content: "";
    inline-size: .95rem;
    block-size: .95rem;
    border: 1px solid currentColor;
    border-radius: 75% 0;
    background: radial-gradient(circle, currentColor 20%, transparent 23%);
    transform: rotate(45deg);
}
html[data-zonely-ui="bootstrap"] .developer-entry-password[aria-pressed="false"]::after {
    content: "";
    position: absolute;
    inline-size: 1.2rem;
    block-size: 1px;
    background: currentColor;
    transform: rotate(42deg);
}
html[data-zonely-ui="bootstrap"] .developer-entry-meter {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: .2rem;
    margin-top: .4rem;
}
html[data-zonely-ui="bootstrap"] .developer-entry-meter .bar {
    height: .2rem;
    border-radius: 1rem;
    background: var(--bs-secondary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-entry-meter .bar.active { background: var(--bs-primary); }
html[data-zonely-ui="bootstrap"] .developer-entry-field.is-mismatch .form-control { border-color: var(--bs-danger); }
html[data-zonely-ui="bootstrap"] .developer-entry-field.is-match .form-control { border-color: var(--bs-success); }
@media (max-width: 680px) {
    html[data-zonely-ui="bootstrap"] .zn-auth-layout { place-items: start center; }
    html[data-zonely-ui="bootstrap"] .developer-entry-main { grid-template-columns: minmax(0, 1fr); }
    html[data-zonely-ui="bootstrap"] .developer-entry-intro {
        border-inline-end: 0;
        border-bottom: 1px solid var(--bs-border-color);
    }
}

/* ==========================================================================
   STORE CATALOG AND CATEGORY FILTERS
   ========================================================================== */
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category-grid {
    display: grid !important;
    grid-template-columns: repeat(auto-fit,minmax(min(100%,13rem),1fr));
    align-content: start;
    min-width: min(100%,15rem);
    margin-inline: 0;
    gap: 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-shop-goals:empty,
html[data-zonely-ui="bootstrap"] .zl-shop-v2:not(:has(> *)) { display: none; }
html[data-zonely-ui="bootstrap"] .zl-shop-goal-card .zl-shop-goal-values {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem 1.25rem;
    justify-content: space-between;
}
html[data-zonely-ui="bootstrap"] .zl-shop-goal-values span { display: block; color: var(--bs-secondary-color); font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .zl-shop-goal-values > :last-child { text-align: end; margin-inline-start: auto; }
html[data-zonely-ui="bootstrap"] .developer-shop-goal-progress {
    display: block;
    appearance: none;
    height: .65rem;
    border: 0;
    border-radius: 1rem;
    overflow: hidden;
    background: var(--bs-secondary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-shop-goal-progress::-webkit-progress-bar { background: var(--bs-secondary-bg); }
html[data-zonely-ui="bootstrap"] .developer-shop-goal-progress::-webkit-progress-value { background: var(--zn-system-primary, var(--bs-primary)); }
html[data-zonely-ui="bootstrap"] .developer-shop-goal-progress::-moz-progress-bar { background: var(--zn-system-primary, var(--bs-primary)); }
html[data-zonely-ui="bootstrap"] #zonely_content .zl-shop-page-shell :is(.zl-shop-v2, .row:has(> .developer-shop-results)) {
    --bs-gutter-x: 0;
    gap: 1rem;
    align-items: start;
}
html[data-zonely-ui="bootstrap"] #zonely_content .developer-shop-results { flex: 1 1 30rem; min-width: 0; }
html[data-zonely-ui="bootstrap"] #zonely_content .zl-shop-page-shell :is(.zl-shop-listing-sidebar, .zl-shop-filter-panel) {
    flex: 0 1 15rem;
    max-width: 100%;
    width: 100%;
    margin-top: 0;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zl-catmenu__link {
    display: block;
    padding: .5rem .65rem;
    border-radius: var(--bs-border-radius);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zl-catmenu__item { min-width: 0; }
html[data-zonely-ui="bootstrap"] #zonely_content .zl-shop-page-shell :is(.znx-products-grid, .row:has(> .zl-shop-product-column)) {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 14rem), 1fr));
    gap: 1rem;
    margin: 0;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zl-shop-page-shell :is(.zl-shop-product-column, .znx-products-grid > *) {
    width: auto !important;
    min-width: 0;
    max-width: none;
    padding: 0;
    margin: 0;
}
html[data-zonely-ui="bootstrap"] .zl-shop-product-column > .symbol { height: 100%; }
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category {
    display: flex;
    gap: 0;
    padding: .75rem;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category .cat-title { padding-block: .55rem .15rem; color: var(--bs-body-color); text-decoration: none; font-weight: 600; }
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category .cat-img-wrap {
    order: -1;
    display: grid !important;
    place-items: center;
    height: 7rem !important;
    min-height: 0 !important;
    background: var(--bs-tertiary-bg) !important;
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category .cat-img:not(.zl-shop-media-backdrop) {
    position: static !important;
    width: 4.5rem !important;
    height: 4.5rem !important;
    object-fit: contain;
    transform: none !important;
    filter: drop-shadow(0 1px 1px rgba(0,0,0,.45));
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-product .zl-shop-media-backdrop,
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category .zl-shop-media-backdrop {
    display: none !important;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-product .overlay-wrapper {
    display: grid !important;
    place-items: center;
    height: 8rem;
    min-height: 0 !important;
    background: var(--bs-tertiary-bg) !important;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-product .overlay-wrapper > img {
    max-width: 6rem;
    height: 6rem;
    padding: 0 !important;
    object-fit: contain;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-card-title { font-size: 1.1rem !important; }
html[data-zonely-ui="bootstrap"] .zl-shop-product .card-body > .text-center { flex: 1; margin-top: .25rem !important; text-align: start !important; }
html[data-zonely-ui="bootstrap"] .zl-shop-product .card-body > .text-center > span:empty { display: none; }
html[data-zonely-ui="bootstrap"] .zl-shop-product .card-body > .text-center > span.p-3 { padding: 0 !important; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .zl-shop-product .card-body :is(.mb-5,.my-5) { margin-block-end: .75rem !important; }
html[data-zonely-ui="bootstrap"] .zl-shop-product .zl-shop-card-title { color: var(--bs-body-color); text-decoration: none; }
html[data-zonely-ui="bootstrap"] .zl-shop-product .zl-shop-price__values { display: flex; gap: .5rem; font-variant-numeric: tabular-nums; }
html[data-zonely-ui="bootstrap"] .zl-shop-product .zl-shop-price__original { color: var(--bs-secondary-color); text-decoration: line-through; }
html[data-zonely-ui="bootstrap"] .zonely-product-page-toolbar { padding-block: .75rem; }
html[data-zonely-ui="bootstrap"] .zonely-shop-card-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 6rem), 1fr));
    gap: .5rem;
    margin-block-start: .5rem;
}
html[data-zonely-ui="bootstrap"] .zl-shop-product .zonely-shop-purchase-block { margin-block-start: auto; }
html[data-zonely-ui="bootstrap"] .zl-shop-product__meta:has(> div:not(:empty)) {
    padding: .65rem 1rem;
    border-top: 1px solid var(--bs-border-color);
    color: var(--bs-secondary-color);
    font-size: .825rem;
}
html[data-zonely-ui="bootstrap"] .zonely-shop-quantity-stock {
    display: flex;
    flex-wrap: wrap;
    gap: .25rem;
    margin-block-start: .35rem;
    color: var(--bs-secondary-color);
    font-size: .85rem;
}
html[data-zonely-ui="bootstrap"] .zonely-shop-quantity-stock.is-empty { color: var(--bs-danger-text-emphasis); }
html[data-zonely-ui="bootstrap"] :is(.zonely-shop-card-action,.zonely-product-page-back,.btn-zonely) {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: .4rem;
    border: var(--bs-border-width) solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    padding: .45rem .8rem;
    text-decoration: none;
}
html[data-zonely-theme="Default"] .btn-zonely {
    background: color-mix(in srgb, var(--bs-primary) 58%, #202124);
    color: #fff;
    border-color: transparent;
}
html[data-zonely-ui="bootstrap"] .zonely-shop-card-action-buy { background: var(--bs-primary); color: #fff; border-color: var(--bs-primary); }
html[data-zonely-ui="bootstrap"][data-bs-theme="dark"] .zonely-shop-card-action-buy { color: var(--bs-body-bg); }
html[data-zonely-ui="bootstrap"] .zonely-shop-card-action { min-height: 2.5rem; padding-inline: .5rem; text-align: center; }
html[data-zonely-ui="bootstrap"] :is(.zonely-shop-quantity.input-group, .zonely-shop-quantity > .input-group) {
    display: grid;
    grid-template-columns: 2.65rem minmax(0, 1fr) 2.65rem;
    gap: 0;
    width: 100%;
    max-width: 100%;
    margin: 0;
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity :is(.zonely-shop-quantity-minus,.zonely-shop-quantity-plus,.zonely-shop-quantity-input) {
    display: grid;
    place-items: center;
    width: 100%;
    min-width: 0;
    height: 2.65rem;
    margin: 0 !important;
    padding: 0;
    border: var(--bs-border-width) solid var(--bs-border-color);
    border-radius: 0;
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    text-align: center;
    box-shadow: none;
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity :is(.zonely-shop-quantity-minus, .zonely-shop-quantity-plus) {
    background: var(--bs-tertiary-bg);
    font-size: 1.15rem;
    line-height: 1;
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity .zonely-shop-quantity-minus {
    border-start-start-radius: var(--bs-border-radius);
    border-end-start-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity .zonely-shop-quantity-plus {
    border-start-end-radius: var(--bs-border-radius);
    border-end-end-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity .zonely-shop-quantity-input {
    border-inline: 0;
    font-size: .95rem;
    font-variant-numeric: tabular-nums;
    appearance: textfield;
}
html[data-zonely-ui="bootstrap"] .zonely-shop-quantity-input::-webkit-inner-spin-button,
html[data-zonely-ui="bootstrap"] .zonely-shop-quantity-input::-webkit-outer-spin-button { appearance: none; margin: 0; }
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity button:disabled {
    color: var(--bs-secondary-color);
    opacity: .7;
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity button:enabled:is(:hover, :focus-visible) {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
}
html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity button:focus-visible { outline: 2px solid var(--bs-link-color); outline-offset: -2px; }
html[data-zonely-ui="bootstrap"] .developer-shop-gold .row > .col-xl-9 { flex: 1 1 38rem; min-width: 0; }
html[data-zonely-ui="bootstrap"] .developer-shop-gold .row > .col-xl-3 { flex: 1 1 14rem; min-width: 0; }
html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category-grid > * {
    width: 100% !important;
    max-width: 100%;
    margin: 0 !important;
    padding: 0;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zonely-shop-unified-comparison-scroll {
    max-width: 100%;
    overflow-x: auto;
}
html[data-zonely-ui="bootstrap"] body #zonely_content .zonely-shop-unified-variant-media img {
    width: min(100%,5rem);
    height: 5rem;
    object-fit: contain;
}

/* ==========================================================================
   PRODUCT DETAILS AND COMPARISON
   ========================================================================== */
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-swal-card {
    --zl-shop-primary: var(--bs-link-color) !important;
    --zl-shop-bg: var(--bs-body-bg) !important;
    --zl-shop-soft: var(--bs-tertiary-bg) !important;
    --zl-shop-line: var(--bs-border-color) !important;
    --zl-shop-text: var(--bs-body-color) !important;
    --zl-shop-muted: var(--bs-secondary-color) !important;
    max-width: none !important;
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-swal-scroll {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(17rem, .58fr);
    align-items: start;
    gap: 1rem;
    padding: 0 !important;
    background: transparent !important;
    color: var(--bs-body-color) !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-swal-scroll:not(:has(> .zonely-shop-purchase-panel)) {
    grid-template-columns: minmax(0, 1fr);
}
html[data-zonely-ui="bootstrap"] .developer-shop-product-details { display: grid; gap: 1rem; min-width: 0; }
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-shop-product-overview,.zonely-shop-section,.zonely-shop-purchase-panel) {
    padding: 1rem;
    border: var(--bs-border-width) solid var(--bs-border-color) !important;
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg) !important;
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-product-overview {
    display: grid;
    grid-template-columns: minmax(7rem, 11rem) minmax(0, 1fr);
    gap: 1rem;
    align-items: center;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-product-media {
    display: grid;
    place-items: center;
    width: 100%;
    min-height: 0;
    justify-content: center;
    padding: .75rem;
    background: var(--bs-tertiary-bg) !important;
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-product-media img {
    width: 100%;
    max-height: 10rem;
    min-height: 0;
    object-position: center;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-product-title {
    font-size: clamp(1.3rem, 2.5vw, 1.8rem);
    font-weight: 700;
    color: var(--bs-body-color) !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-purchase-panel {
    position: static;
    grid-row: 1;
    grid-column: 2;
    font-variant-numeric: tabular-nums;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-shop-price-row,.zonely-shop-price-total) {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .25rem .75rem;
    padding: .4rem 0;
    color: var(--bs-body-color);
    background: transparent !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-price-total {
    margin-top: .4rem;
    padding-top: .7rem;
    border-top: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-shop-side-actions, .zonely-shop-purchase-panel .zonely-shop-price-card) {
    background: transparent !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-purchase-panel .zonely-shop-quantity-before-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .65rem;
    padding-top: .8rem;
    padding-inline: 0;
    border: 0 !important;
    border-top: 1px solid var(--bs-border-color) !important;
    border-radius: 0;
    background: transparent !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-quantity-before-actions .zonely-shop-section-title { margin: 0 !important; }
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-side-actions-buttons {
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 8rem), 1fr));
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-field :is(.form-control, .form-select) { width: 100%; }
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-coupon-message { display: block; margin-top: .35rem; font-size: .875rem; }
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-coupon-apply {
    border-start-end-radius: var(--bs-border-radius);
    border-end-end-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-shop-swal-footer,.zonely-sales-extra-toggle-ui i) { display: none; }
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-quantity-before-actions .zonely-shop-quantity {
    flex-basis: 9.25rem;
    width: 9.25rem !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-shop-section-title, .zonely-shop-side-label, .zonely-shop-sales-options-title) {
    font-size: .95rem;
    font-weight: 600;
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.form-control,.form-select) {
    background: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
    border-color: var(--bs-border-color) !important;
    -webkit-text-fill-color: currentColor !important;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-sales-question, .zonely-sales-extra-card) label {
    font-size: .9rem;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-side-actions-buttons .btn {
    border-radius: var(--bs-border-radius) !important;
    font-size: .9rem;
    font-weight: 600;
    white-space: normal;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-side-actions-buttons .zonely-add-to-cart {
    border: 1px solid var(--bs-border-color);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page :is(.zonely-shop-unified-comparison-scroll, .zonely-shop-product-description) {
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-unified-comparison :is(.zonely-shop-unified-variant-card, .zonely-shop-unified-comparison-grid > *) {
    font-size: .875rem;
}
html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-unified-variant-card :is(a, button) {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    font-size: .875rem;
}
html[data-zonely-ui="bootstrap"] .developer-shop-comparison :is(th,td) { min-width: 7.5rem; padding: .75rem; }
html[data-zonely-ui="bootstrap"] .developer-shop-comparison .table-primary {
    --bs-table-bg: var(--bs-primary-bg-subtle);
    --bs-table-color: var(--bs-primary-text-emphasis);
    --bs-table-border-color: var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-shop-comparison thead th:first-child { width: 28%; }
html[data-zonely-ui="bootstrap"] .developer-shop-comparison .zonely-shop-unified-variant-media {
    display: grid;
    place-items: center;
    min-height: 4rem;
}
html[data-zonely-ui="bootstrap"] .developer-shop-comparison .zonely-shop-unified-variant-price { font-size: .875rem; }
html[data-zonely-ui="bootstrap"] :is(.form-switch, .zc-sales-extra[data-extra-mode="single"] .zc-sales-check) {
    --bs-form-switch-bg: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23838a92'/%3e%3c/svg%3e");
}
html[data-zonely-ui="bootstrap"] :is(.form-switch, .zc-sales-extra[data-extra-mode="single"] .zc-sales-check) .form-check-input[type="checkbox"] {
    width: 2.35rem;
    height: 1.25rem;
    cursor: pointer;
    border-color: var(--bs-border-color);
    background-color: var(--bs-secondary-bg);
    background-image: var(--bs-form-switch-bg);
    background-position: left center;
    background-repeat: no-repeat;
    background-size: contain;
    border-radius: 100vmax;
    flex-shrink: 0;
    box-shadow: none;
}
html[data-zonely-ui="bootstrap"] :is(.form-switch, .zc-sales-extra[data-extra-mode="single"] .zc-sales-check) .form-check-input[type="checkbox"]:checked {
    --bs-form-switch-bg: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='white'/%3e%3c/svg%3e");
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    background-position: right center;
}
html[data-zonely-ui="bootstrap"] :is(.form-switch, .zc-sales-extra[data-extra-mode="single"] .zc-sales-check) .form-check-input[type="checkbox"]:focus-visible { outline: 2px solid var(--bs-link-color); outline-offset: 3px; }
html[data-zonely-ui="bootstrap"] :is(.developer-inline-switch, .zonely-sales-extra-toggle.form-switch) { padding-inline-start: 0; margin: 0; }
html[data-zonely-ui="bootstrap"] :is(.developer-inline-switch, .zonely-sales-extra-toggle.form-switch, .zc-sales-check) .form-check-input { float: none; margin: 0; }

/* ==========================================================================
   CART DRAWER
   Adjust control sizes around the shared cart template.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-item { padding: .875rem; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-name { font-size: 1rem; white-space: normal; overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-item-bottom { flex-wrap: wrap; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-price { margin-inline-start: auto; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-new { font-size: 1rem; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-qty {
    flex: 0 0 auto;
    grid-template-columns: repeat(3, 2.75rem);
    border-color: var(--bs-border-color) !important;
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-qty > :is(button,input) { width: 100%; height: 2.75rem; font-size: 1rem; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-qty button:hover:not(:disabled) { background-color: var(--bs-secondary-bg) !important; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view :is(.zc-close,.zc-remove) { min-width: 2.75rem; min-height: 2.75rem; }
html[data-zonely-ui="bootstrap"] #drawer_carts_view .zc-qty button:focus-visible { outline: 2px solid var(--bs-link-color); outline-offset: -2px; }

html[data-zonely-ui="bootstrap"] #zonely_content .zl-digital-page { padding-inline: 0; }
html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-hero,.zl-digital-layout,.zl-digital-sidebar) {
    display: grid;
    gap: 1rem;
    align-items: start;
}
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-hero {
    grid-template-columns: minmax(8rem, .65fr) minmax(0, 1fr) minmax(12rem, .65fr);
    align-items: center;
    margin-bottom: 1rem;
}
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-layout { grid-template-columns: minmax(0, 1fr) minmax(14rem, .4fr); }
html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-hero,.zl-digital-panel,.zl-digital-side-card) {
    padding: 1rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
    min-width: 0;
}
html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-actions,.zl-digital-badges,.zl-digital-meta,.zl-digital-spec-grid) {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem 1rem;
}
html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-meta,.zl-digital-actions,.zl-digital-tab-content) { margin-top: 1rem; }
html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-stat,.zl-digital-spec) span { display: block; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-title { font-size: clamp(1.4rem, 3vw, 2rem); overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-side-title { font-size: 1.1rem; }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-buy-card { padding: .85rem; background: var(--bs-tertiary-bg); border-radius: var(--bs-border-radius); }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-price-current { font-size: 1.15rem; font-weight: 650; }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-price-old { color: var(--bs-secondary-color); text-decoration: line-through; margin-inline-end: .5rem; }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-cart-btn { border: 1px solid var(--bs-border-color); }
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-related img,
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-developer img { width: 2.5rem; height: 2.5rem; object-fit: contain; }
html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-info-row,.zl-digital-performance-head) {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: .25rem .75rem;
    align-items: baseline;
}
html[data-zonely-ui="bootstrap"] .zl-digital-page .zl-digital-progress {
    height: .35rem;
    margin-block: .35rem .7rem;
    border-radius: 1rem;
    background: linear-gradient(to right, var(--bs-primary) var(--progress, 0%), var(--bs-secondary-bg) 0);
}
.zl-digital-about-slider { margin-block-end: 1rem; }
.zl-digital-about-slider__viewport {
    aspect-ratio: 16 / 9;
    position: relative;
    overflow: hidden;
    border-radius: var(--bs-border-radius);
    background: var(--bs-tertiary-bg);
    touch-action: pan-y;
}
.zl-digital-about-slider__track,
.zl-digital-about-slider__slide { height: 100%; }
.zl-digital-about-slider__slide { display: none; }
.zl-digital-about-slider__slide.is-active,
.zl-digital-about-slider__slide img { display: block; }
.zl-digital-about-slider__slide img { width: 100%; height: 100%; object-fit: contain; }
.zl-digital-about-slider__button {
    position: absolute;
    top: 50%;
    translate: 0 -50%;
    display: grid;
    place-items: center;
    width: 2.5rem;
    height: 2.5rem;
    padding: 0;
    color: var(--bs-body-color);
    background: var(--bs-body-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
}
.zl-digital-about-slider__button--prev { inset-inline-start: .5rem; }
.zl-digital-about-slider__button--next { inset-inline-end: .5rem; }
.zl-digital-about-slider__button:hover { background: var(--bs-secondary-bg); }
.zl-digital-about-slider__footer,
.zl-digital-about-slider__dots { display: flex; align-items: center; gap: .375rem; }
.zl-digital-about-slider__footer {
    justify-content: center;
    padding-top: .375rem;
    color: var(--bs-secondary-color);
    font-size: .875rem;
}
.zl-digital-about-slider__dot {
    padding: .25rem;
    background: transparent;
    border: 0;
}
.zl-digital-about-slider__dot::before {
    content: "";
    display: block;
    width: .5rem;
    height: .5rem;
    border-radius: 50%;
    background: var(--bs-secondary-color);
}
.zl-digital-about-slider__dot.is-active::before { background: var(--bs-primary); }
.zl-digital-about-slider[data-single="1"] .zl-digital-about-slider__footer { display: none; }
@media (max-width: 900px) {
    html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-swal-scroll { grid-template-columns: minmax(0, 1fr); }
    html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-purchase-panel {
        grid-column: 1 !important;
        grid-row: auto;
    }
}
@media (max-width: 767.98px) {
    html[data-zonely-ui="bootstrap"] #zonely_content .zl-shop-page-shell :is(.zl-shop-listing-sidebar, .zl-shop-filter-panel) { flex-basis: 100%; }
    html[data-zonely-ui="bootstrap"] #zonely_content .zl-shop-listing-sidebar .zl-catmenu { display: flex !important; flex-wrap: wrap; }
    html[data-zonely-ui="bootstrap"] .zl-digital-page :is(.zl-digital-hero,.zl-digital-layout) { grid-template-columns: minmax(0, 1fr); }
}
@media (max-width: 480px) {
    html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page .zonely-shop-product-overview {
        grid-template-columns: minmax(0, 1fr);
    }
}

/* ==========================================================================
   RESPONSIVE HEADER AND PAGE GUTTERS
   ========================================================================== */
@media (max-width: 767.98px) {
    html[data-zonely-ui="bootstrap"] body .header-composition {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: .65rem !important;
    }
    html[data-zonely-ui="bootstrap"] body .header-logo-wrap {
        grid-column: 1 / -1;
        grid-row: 1;
        margin-bottom: .25rem;
    }
    html[data-zonely-ui="bootstrap"] body .header-composition > .header-status {
        width: 100%;
        padding-inline: .5rem !important;
        gap: .45rem;
        overflow-wrap: anywhere;
    }
    html[data-zonely-ui="bootstrap"] body .header-status .status-icon { flex-basis: 1.75rem; height: 1.75rem; }
    html[data-zonely-ui="bootstrap"] body #zonely_content .zl-shop-category-grid {
        flex: 0 0 100%;
    }
    html[data-zonely-ui="bootstrap"] #zonely_content:has(> #zonely_aside) { grid-template-columns: minmax(0,1fr); }
    html[data-zonely-ui="bootstrap"] .zn-profile-aside { width: 100%; }
    html[data-zonely-ui="bootstrap"] .zn-profile-aside .menu-sub {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 0 .4rem;
    }
    html[data-zonely-ui="bootstrap"] .zn-profile-aside .menu-link { padding-inline: .4rem !important; }
    html[data-zonely-ui="bootstrap"] .zn-profile-aside .menu-title { padding-inline: .4rem !important; }
    html[data-zonely-ui="bootstrap"] body #zonely_content .developer-hero-slide { grid-template-columns: minmax(0,1fr); }
    html[data-zonely-ui="bootstrap"] .zn-slide-bg { height: auto; aspect-ratio: 16 / 9; max-height: 12rem; }
}

.animated.infinite {
    animation-iteration-count: infinite !important;
}

.animated {
    animation-duration: 2.5s !important;
    animation-fill-mode: both !important;
}

.pulse {
    animation-name: pulse-zoom !important;
}

@keyframes pulse-zoom {
    0% {
        transform: scale(1);
        opacity: 1;
    }

    40% {
        transform: scale(1.15);
        opacity: .95;
    }

    60% {
        transform: scale(1.15);
        opacity: .95;
    }

    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.anim-preset {
    opacity: 0 !important;
}

.a-soluklas {
    transform: none !important;
}

.a-yukari-kay {
    transform: translateY(28px) !important;
}

.a-asagi-kay {
    transform: translateY(-28px) !important;
}

.a-saga-kay {
    transform: translateX(-28px) !important;
}

.a-sola-kay {
    transform: translateX(28px) !important;
}

.a-yakinas {
    transform: scale(.85) !important;
}

.a-uzaklas {
    transform: scale(1.15) !important;
}

.a-ters-cevir-x {
    transform: rotateX(90deg) !important;
}

.a-ters-cevir-y {
    transform: rotateY(90deg) !important;
}

.a-egriltme {
    transform: skew(8deg, 0) !important;
}

.a-clip-acilimi {
    clip-path: inset(0 0 100% 0 round 6px) !important;
}

.a-bulanik-giris {
    filter: blur(12px) !important;
    transform: translateY(10px) !important;
}

.a-saturasyon {
    filter: saturate(0) contrast(1.6) !important;
}

@keyframes ziplama {

    0%,
    20%,
    53%,
    80%,
    100% {
        transform: translateY(0);
    }

    40%,
    43% {
        transform: translateY(-16px);
    }

    70% {
        transform: translateY(-8px);
    }

    90% {
        transform: translateY(-4px);
    }
}

@keyframes sallanma {
    20% {
        transform: rotate(12deg);
    }

    40% {
        transform: rotate(-10deg);
    }

    60% {
        transform: rotate(6deg);
    }

    80% {
        transform: rotate(-4deg);
    }

    100% {
        transform: rotate(0);
    }
}

@keyframes titreme {

    10%,
    90% {
        transform: translateX(-1px);
    }

    20%,
    80% {
        transform: translateX(2px);
    }

    30%,
    50%,
    70% {
        transform: translateX(-4px);
    }

    40%,
    60% {
        transform: translateX(4px);
    }
}

@keyframes lastik {
    0% {
        transform: scale3d(1, 1, 1);
    }

    30% {
        transform: scale3d(1.25, .75, 1);
    }

    40% {
        transform: scale3d(.75, 1.25, 1);
    }

    50% {
        transform: scale3d(1.15, .85, 1);
    }

    65% {
        transform: scale3d(.95, 1.05, 1);
    }

    75% {
        transform: scale3d(1.05, .95, 1);
    }

    100% {
        transform: scale3d(1, 1, 1);
    }
}

@keyframes girdap {
    0% {
        opacity: 0;
        transform: scale(.6) rotate(-540deg);
    }

    100% {
        opacity: 1;
        transform: scale(1) rotate(0);
    }
}

@keyframes donsel {
    0% {
        opacity: 0;
        transform: rotate(-180deg) scale(.8);
    }

    100% {
        opacity: 1;
        transform: rotate(0) scale(1);
    }
}

@keyframes glitch-a {
    0% {
        clip-path: inset(0 0 0 0);
    }

    10% {
        clip-path: inset(10% 0 0 0);
    }

    20% {
        clip-path: inset(0 0 15% 0);
    }

    30% {
        clip-path: inset(5% 0 5% 0);
    }

    40% {
        clip-path: inset(0 0 0 0);
    }

    100% {
        clip-path: inset(0 0 0 0);
    }
}

@keyframes glitch-b {
    0% {
        transform: translate(0, 0);
    }

    10% {
        transform: translate(-2px, 2px);
    }

    20% {
        transform: translate(2px, -2px);
    }

    30% {
        transform: translate(-1px, 1px);
    }

    40% {
        transform: translate(0, 0);
    }

    100% {
        transform: translate(0, 0);
    }
}

@keyframes serit {
    0% {
        mask-position: -200% 0;
    }

    100% {
        mask-position: 200% 0;
    }
}

.kf-ziplama {
    animation: ziplama var(--dur) both !important;
}

.kf-sallanma {
    animation: sallanma var(--dur) both !important;
}

.kf-titreme {
    animation: titreme calc(var(--dur)*.55) ease-in-out both !important;
}

.kf-lastik {
    animation: lastik var(--dur) both !important;
}

.kf-girdap {
    animation: girdap var(--dur) both !important;
}

.kf-donsel {
    animation: donsel var(--dur) both !important;
}

.kf-glitch {
    animation: glitch-a calc(var(--dur)*.7) steps(10, end) both,
    glitch-b calc(var(--dur)*.7) steps(10, end) both !important;
}

.kf-serit-paril {
    -webkit-mask-image: linear-gradient(110deg, transparent 20%, #000 50%, transparent 80%) !important;
    -webkit-mask-size: 200% 100% !important;
    mask-image: linear-gradient(110deg, transparent 20%, #000 50%, transparent 80%) !important;
    mask-size: 200% 100% !important;
    animation: serit calc(var(--dur)*1.2) ease-out both !important;
}

body [data-zonely-consultation-drawer="1"] textarea.form-control[data-toggle="textEditor"][data-zonely-froala-id][data-zonely-froala-ready="1"],
body [data-zonely-consultation-drawer="1"] textarea[data-toggle="textEditor"][data-zonely-froala-source-hidden="1"] {
    display: none !important;
    visibility: hidden !important;
}

.fr-box.fr-basic[data-zonely-custom-editor-pending="1"] {
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

.fr-box.fr-basic[data-zonely-custom-editor-ready="1"],
.ai-ed-shell .fr-box.fr-basic {
    visibility: visible !important;
    opacity: 1 !important;
    pointer-events: auto !important;
}

.ai-ed-shell .fr-toolbar,
.ai-ed-shell .fr-second-toolbar,
.ai-ed-shell .fr-quick-insert,
.ai-ed-shell .fr-qi-helper,
.ai-ed-shell .fr-tooltip,
.ai-ed-shell .fr-popup,
.ai-ed-shell .fr-modal {
    display: none !important;
    visibility: hidden !important;
    pointer-events: none !important;
}

.fr-box.fr-basic,
.fr-box.fr-basic .fr-wrapper,
.fr-box.fr-basic .fr-element {
    border: none !important;
    box-shadow: none !important;
}

.fr-box.fr-basic .fr-wrapper {
    background: transparent !important;
}

.ai-ed-shell .fr-box.fr-basic,
.ai-ed-shell .fr-box.fr-basic .fr-wrapper,
.ai-ed-shell .fr-box.fr-basic .fr-element {
    background-color: transparent !important;
    background: transparent !important;
}

.ai-ed-shell {
    position: relative;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    border-radius: var(--ed-radius);
    padding: 10px;
    box-shadow: 0 16px 50px rgba(0, 0, 0, .4);
    margin-bottom: 18px;
    overflow: visible;
}

.ai-ed-content {
    position: relative;
    min-height: 180px;
    height: auto;
    max-height: none;
    padding: 4px 6px 4px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    box-sizing: border-box;
}

.ai-ed-shell .fr-element.fr-view {
    background: transparent !important;
    color: var(--ed-text) !important;
    padding: 14px 10px 10px !important;
    line-height: 1.75;
    font-size: 15px;
}

.ai-ed-content>.fr-box.fr-basic {
    flex: 1 1 auto;
    min-height: 0;
    display: flex;
    flex-direction: column;
}

.ai-ed-content>.fr-box.fr-basic>.fr-wrapper {
    flex: 1 1 auto;
    min-height: 0;
    display: flex;
    flex-direction: column;
}

.ai-ed-content>.fr-box.fr-basic .fr-element.fr-view {
    flex: 1 1 auto;
    min-height: 160px !important;
    height: auto !important;
    max-height: none !important;
    overflow-y: visible;
}

.ai-ed-shell .fr-wrapper {
    position: relative !important;
}

.ai-ed-shell .fr-placeholder {
    position: absolute !important;
    top: 14px !important;
    left: 10px !important;
    right: 10px !important;
    margin: 0 !important;
    padding: 0 !important;
    color: var(--ed-muted) !important;
    pointer-events: none !important;
    z-index: 2 !important;
}

.ai-ed-shell .fr-box[data-zonely-editor-has-content="1"] .fr-placeholder {
    display: none !important;
}

.ai-ed-bar-wrap {
    position: relative;
    width: 100%;
    display: flex;
    justify-content: center;
    pointer-events: auto;
    flex: 0 0 auto;
    z-index: 50;
    margin-top: 0;
}

.ai-ed-bar {
    pointer-events: auto;
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 2px;
    padding: 4px 6px;
    border-radius: 14px;
    background: var(--ed-bar-bg);
    color: var(--ed-bar-text);
    box-shadow: 0 8px 30px rgba(0, 0, 0, .25);
    position: relative;
}

.ai-ed-b {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 7px;
    background: transparent;
    color: var(--ed-bar-text);
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    transition: .12s;
    position: relative;
    flex-shrink: 0;
    padding: 0;
}

.ai-ed-b:hover {
    background: var(--ed-bar-hover);
}

.ai-ed-b.is-on {
    background: var(--ed-bar-active);
    color: var(--bs-body-color);
}

.ai-ed-b svg {
    width: 14px;
    height: 14px;
    stroke-width: 2;
}

.ai-ed-b[data-has-dd]::after {
    content: "";
    position: absolute;
    right: 1px;
    bottom: 2px;
    width: 0;
    height: 0;
    border-left: 2.5px solid transparent;
    border-right: 2.5px solid transparent;
    border-top: 2.5px solid currentColor;
    opacity: .5;
}

.ai-ed-sep {
    width: 1px;
    height: 18px;
    background: var(--ed-bar-divider);
    margin: 0 1px;
    flex-shrink: 0;
}

.ai-ed-dd {
    position: absolute;
    bottom: calc(100% + 8px);
    left: 0;
    transform: translateY(6px);
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 12px;
    padding: 6px;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    min-width: 140px;
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    backdrop-filter: blur(12px);
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
}

.ai-ed-dd.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-dd::after {
    content: "";
    position: absolute;
    bottom: -6px;
    left: 50%;
    transform: translateX(-50%);
    border-left: 6px solid transparent;
    border-right: 6px solid transparent;
    border-top: 6px solid var(--ed-pop-bg);
}

.ai-ed-dd-item {
    display: block;
    width: 100%;
    padding: 7px 12px;
    border: none;
    border-radius: 8px;
    background: transparent;
    color: var(--bs-body-color);
    font-size: 13px;
    text-align: left;
    cursor: pointer;
    transition: .1s;
    white-space: nowrap;
}

.ai-ed-dd-item:hover {
    background: color-mix(in srgb, var(--bs-emphasis-color) 10%, transparent);
}

.ai-ed-dd-title {
    padding: 4px 12px 6px;
    font-size: 11px;
    color: var(--bs-secondary-color);
    text-transform: uppercase;
    letter-spacing: .5px;
    pointer-events: none;
}

.ai-ed-emoji-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 14px;
    padding: 0;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    backdrop-filter: blur(12px);
    width: min(320px, calc(100vw - 16px));
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
    transform: translateY(6px);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.ai-ed-emoji-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-emoji-tabs {
    display: flex;
    border-bottom: 1px solid var(--bs-border-color);
    padding: 6px 6px 0;
    gap: 2px;
    flex-shrink: 0;
}

.ai-ed-emoji-tab {
    flex: 1;
    padding: 6px 2px;
    border: none;
    border-radius: 8px 8px 0 0;
    background: transparent;
    color: var(--bs-secondary-color);
    font-size: 16px;
    cursor: pointer;
    transition: .12s;
    text-align: center;
}

.ai-ed-emoji-tab:hover {
    background: color-mix(in srgb, var(--bs-emphasis-color) 6%, transparent);
}

.ai-ed-emoji-tab.active {
    background: color-mix(in srgb, var(--bs-emphasis-color) 10%, transparent);
    color: var(--bs-body-color);
}

.ai-ed-emoji-scroll {
    max-height: 220px;
    overflow-y: auto;
    padding: 8px;
    scrollbar-width: thin;
    scrollbar-color: color-mix(in srgb, var(--bs-emphasis-color) 15%, transparent) transparent;
}

.ai-ed-emoji-scroll::-webkit-scrollbar {
    width: 5px;
}

.ai-ed-emoji-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.ai-ed-emoji-scroll::-webkit-scrollbar-thumb {
    background: color-mix(in srgb, var(--bs-emphasis-color) 15%, transparent);
    border-radius: 4px;
}

.ai-ed-emoji-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 4px;
}

.ai-ed-emoji-btn {
    width: 34px;
    height: 34px;
    border: none;
    border-radius: 8px;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    color: var(--bs-body-color);
    cursor: pointer;
    font-size: 17px;
    transition: .12s;
}

.ai-ed-emoji-btn:hover {
    background: color-mix(in srgb, var(--bs-emphasis-color) 15%, transparent);
    transform: scale(1.12);
}

.ai-ed-tbl-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    right: 0;
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    backdrop-filter: blur(12px);
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
    transform: translateY(6px);
}

.ai-ed-tbl-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-tbl-label {
    text-align: center;
    font-size: 12px;
    color: var(--bs-secondary-color);
    margin-bottom: 8px;
    min-width: 160px;
}

.ai-ed-tbl-grid {
    display: grid;
    grid-template-columns: repeat(10, 1fr);
    gap: 3px;
}

.ai-ed-tbl-cell {
    width: 16px;
    height: 16px;
    border: 1px solid var(--bs-border-color);
    border-radius: 3px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 4%, transparent);
    cursor: pointer;
    transition: .1s;
}

.ai-ed-tbl-cell.hl {
    background: var(--ed-accent);
    border-color: var(--ed-accent);
}

.ai-ed-img-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    backdrop-filter: blur(12px);
    min-width: min(280px, calc(100vw - 16px));
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
    transform: translateY(6px);
}

.ai-ed-img-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-img-tabs {
    display: flex;
    gap: 4px;
    margin-bottom: 10px;
}

.ai-ed-img-tab {
    flex: 1;
    padding: 6px;
    border: none;
    border-radius: 8px;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    color: var(--bs-secondary-color);
    font-size: 12px;
    cursor: pointer;
    text-align: center;
}

.ai-ed-img-tab.active {
    background: var(--ed-accent);
    color: var(--bs-body-color);
}

.ai-ed-img-panel {
    display: none;
}

.ai-ed-img-panel.active {
    display: block;
}

.ai-ed-img-drop {
    border: 2px dashed var(--bs-border-color);
    border-radius: 10px;
    padding: 24px 12px;
    text-align: center;
    color: var(--bs-secondary-color);
    font-size: 12px;
    cursor: pointer;
    position: relative;
}

.ai-ed-img-drop.drag-over {
    border-color: var(--ed-accent);
    background: rgba(88, 166, 255, .08);
}

.ai-ed-img-drop input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}

.ai-ed-img-url-row {
    display: flex;
    gap: 6px;
}

.ai-ed-img-url-input {
    flex: 1;
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;

    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    color: var(--bs-body-color);
    font-size: 12px;
    outline: none;
}

.ai-ed-img-url-btn {
    height: 34px;
    padding: 0 14px;
    border: none;
    border-radius: 8px;
    background: var(--ed-accent);
    color: var(--bs-body-color);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.ai-ed-img-progress {
    margin-top: 8px;
    height: 4px;
    border-radius: 4px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 8%, transparent);
    overflow: hidden;
    display: none;
}

.ai-ed-img-progress.active {
    display: block;
}

.ai-ed-img-progress-bar {
    height: 100%;
    width: 0;
    border-radius: 4px;
    background: linear-gradient(90deg, var(--ed-accent), var(--bs-primary));
    transition: width .3s;
}

.ai-ed-shell.drag-active {
    outline: 2px dashed var(--ed-accent);
    outline-offset: -4px;
}

.ai-ed-link-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    backdrop-filter: blur(12px);
    min-width: min(260px, calc(100vw - 16px));
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
    transform: translateY(6px);
}

.ai-ed-link-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-link-pop label {
    display: block;
    font-size: 11px;
    color: var(--bs-secondary-color);
    margin-bottom: 4px;
    margin-top: 8px;
}

.ai-ed-link-pop label:first-child {
    margin-top: 0;
}

.ai-ed-link-pop input[type="text"] {
    width: 100%;
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;

    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    color: var(--bs-body-color);
    font-size: 12px;
    outline: none;
    box-sizing: border-box;
}

.ai-ed-link-pop .ai-ed-link-submit {
    margin-top: 10px;
    width: 100%;
    height: 34px;
    border: none;
    border-radius: 8px;
    background: var(--ed-accent);
    color: var(--bs-body-color);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.ai-ed-link-pop .ai-ed-link-submit:hover {
    background: var(--bs-primary);
}

.ai-ed-color-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    backdrop-filter: blur(12px);
    min-width: min(220px, calc(100vw - 16px));
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
    transform: translateY(6px);
}

.ai-ed-color-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-color-pop-body {
    display: flex;
    gap: 10px;
    align-items: flex-start;
}

.ai-ed-color-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 4px;
    flex: 1;
}

.ai-ed-color-cell {
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: 2px solid transparent;
    cursor: pointer;
    transition: .12s;
}

.ai-ed-color-cell:hover {
    transform: scale(1.15);
}

.ai-ed-color-cell.active {
    border-color: var(--bs-body-color);
}

.ai-ed-color-right {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
}

.ai-ed-color-preview {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    border: 2px solid var(--bs-border-color);
    cursor: pointer;
    transition: .12s;
}

.ai-ed-color-preview:hover {
    border-color: var(--ed-accent);
}

.ai-ed-color-label {
    font-size: 9px;
    color: var(--bs-secondary-color);
    text-align: center;
}

.ai-ed-color-input {
    position: absolute;
    bottom: -40px;
    left: 50%;
    transform: translateX(-50%);
    opacity: 0;
    width: 36px;
    height: 36px;
    cursor: pointer;
    z-index: -1;
}

.ai-ed-color-erase {
    margin-top: 8px;
    width: 100%;
    height: 30px;
    border: none;
    border-radius: 8px;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    color: var(--bs-body-color);
    font-size: 11px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}

.ai-ed-color-erase:hover {
    background: rgba(255, 82, 82, .15);
    color: #ff5252;
}

.ai-ed-color-wrap {
    position: relative;
    display: inline-flex;
}

.ai-ed-color-swatch {
    position: absolute;
    bottom: 2px;
    left: 50%;
    transform: translateX(-50%);
    width: 12px;
    height: 3px;
    border-radius: 2px;
    pointer-events: none;
}

.ai-ed-vid-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);

    border-radius: 14px;
    padding: 12px;
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    backdrop-filter: blur(12px);
    min-width: min(280px, calc(100vw - 16px));
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
    transform: translateY(6px);
}

.ai-ed-vid-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-vid-pop label {
    display: block;
    font-size: 11px;
    color: var(--bs-secondary-color);
    margin-bottom: 4px;
}

.ai-ed-vid-pop input[type="text"] {
    width: 100%;
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;

    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    color: var(--bs-body-color);
    font-size: 12px;
    outline: none;
    box-sizing: border-box;
}

.ai-ed-vid-pop .ai-ed-vid-submit {
    margin-top: 10px;
    width: 100%;
    height: 34px;
    border: none;
    border-radius: 8px;
    background: var(--ed-accent);
    color: var(--bs-body-color);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.ai-ed-vid-pop .ai-ed-vid-submit:hover {
    background: var(--bs-primary);
}

.ai-ed-upload-wrap {
    position: relative;
    display: inline-block;
    max-width: 100%;
    margin: 8px 0;
}

.ai-ed-upload-wrap img {
    display: block;
    max-width: 100%;
    border-radius: 8px;
    filter: brightness(.4);
}

.ai-ed-upload-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
}

.ai-ed-upload-spinner {
    width: 32px;
    height: 32px;
    border: 3px solid var(--bs-border-color);
    border-top-color: var(--ed-accent);
    border-radius: 50%;
    animation: ai-spin .8s linear infinite;
}

@keyframes ai-spin {
    to {
        transform: rotate(360deg);
    }
}

.ai-ed-upload-pct {
    margin-top: 6px;
    font-size: 13px;
    font-weight: 700;
    color: var(--bs-body-color);
    text-shadow: 0 1px 4px rgba(0, 0, 0, .6);
}

.ai-ed-upload-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 4px;
    background: var(--ed-accent);
    border-radius: 0 0 8px 8px;
    transition: width .2s;
}

.clr-picker {
    z-index: 99999 !important;
}

.ai-ed-shell table {
    width: 100%;
    border-collapse: collapse;
    margin: 14px 0;
}

.ai-ed-shell table td,
.ai-ed-shell table th {
    border: 1px solid var(--bs-border-color);
    padding: 10px 12px;
}

.ai-ed-codeview .CodeMirror {
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid var(--bs-border-color);
}

.ai-ed-proof-row {
    --ai-proof-text: var(--bs-body-color, #242936);
    --ai-proof-muted: var(--bs-secondary-color, #6f7787);
    --ai-proof-bg: rgba(18, 24, 38, .045);
    --ai-proof-bg-hover: rgba(18, 24, 38, .085);
    --ai-proof-border: rgba(18, 24, 38, .10);
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    padding: 0 2px;
    box-sizing: border-box;
    color: var(--ai-proof-text);
}

body.dark-mode .ai-ed-proof-row,
body.dark .ai-ed-proof-row,
[data-bs-theme="dark"] .ai-ed-proof-row,
html[data-theme="dark"] .ai-ed-proof-row {
    --ai-proof-text: rgba(255, 255, 255, .82);
    --ai-proof-muted: rgba(255, 255, 255, .62);
    --ai-proof-bg: rgba(255, 255, 255, .055);
    --ai-proof-bg-hover: rgba(255, 255, 255, .10);
    --ai-proof-border: var(--bs-border-color);
}

.ai-ed-proof-status {
    display: none !important;
}

.ai-ed-proof-btn {
    min-height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    margin: 0;
    padding: 0 9px;
    border: 1px solid var(--ai-proof-border);
    border-radius: 7px;
    outline: 0;
    background: var(--ai-proof-bg);
    color: var(--ai-proof-text);
    cursor: pointer;
    font: inherit;
    font-size: 11px;
    font-weight: 600;
    line-height: 1;
    white-space: nowrap;
    box-shadow: none;
    opacity: 1;
    appearance: none;
    -webkit-appearance: none;
    transition: background-color .12s ease, border-color .12s ease, color .12s ease, opacity .12s ease;
}

.ai-ed-proof-btn:hover,
.ai-ed-proof-btn:focus-visible {
    background: var(--ai-proof-bg-hover);
    border-color: color-mix(in srgb, var(--ai-proof-text) 18%, transparent);
    color: var(--ai-proof-text);
}

.ai-ed-proof-btn:focus-visible {
    box-shadow: 0 0 0 2px color-mix(in srgb, var(--ed-accent) 22%, transparent);
}

.ai-ed-proof-btn--fast,
.ai-ed-proof-btn--full {
    background: var(--ai-proof-bg);
}

.ai-ed-proof-btn:disabled {
    opacity: .45;
    cursor: wait;
}

.ai-ed-proof-btn svg {
    width: 12px;
    height: 12px;
    flex: 0 0 auto;
    color: currentColor;
    stroke: currentColor;
}

.ai-ed-proof-btn span {
    color: inherit;
}

@media(max-width:768px) {
    .ai-ed-bar-wrap {
        width: 100%;
        margin-top: 0;
    }

    .ai-ed-bar {
        width: 100%;
        border-radius: 12px;
        gap: 1px;
        padding: 3px 4px;
    }

    .ai-ed-b {
        width: 26px;
        height: 26px;
    }

    .ai-ed-b svg {
        width: 12px;
        height: 12px;
    }

    .ai-ed-emoji-grid {
        grid-template-columns: repeat(6, 1fr);
    }

    .ai-ed-tbl-grid {
        grid-template-columns: repeat(8, 1fr);
    }

    .ai-ed-proof-row {
        flex-wrap: wrap;
        padding-inline: 0;
    }

    .ai-ed-proof-btn {
        min-height: 27px;
        padding-inline: 8px;
    }
}

.swal2-container.ai-swal-container {
    z-index: 2147483646 !important;
}

.swal2-container.ai-swal-container.swal2-backdrop-show {
    z-index: 2147483646 !important;
}

.swal2-popup.ai-swal {
    position: relative;
    z-index: 1;
    border-radius: 16px;
    background: var(--bs-body-bg);
}

.ai-ed-b[data-tip]:hover::before {
    content: attr(data-tip);
    position: absolute;
    bottom: calc(100% + 6px);
    left: 50%;
    transform: translateX(-50%);
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    font-size: 11px;
    font-weight: 500;
    padding: 4px 8px;
    border-radius: 6px;
    white-space: nowrap;
    pointer-events: none;
    z-index: 99999;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .35);
    letter-spacing: .2px;
}

.ai-ed-b[data-tip]:hover::after {
    content: "";
    position: absolute;
    bottom: calc(100% + 2px);
    left: 50%;
    transform: translateX(-50%);
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-top: 4px solid var(--bs-body-bg);
    pointer-events: none;
    z-index: 99999;
}

body.ai-ed-body-fullscreen {
    overflow: hidden !important;
}

.swal2-container.ai-editor-fullscreen-container {
    z-index: 2147482000 !important;
    padding: 20px !important;
    box-sizing: border-box !important;
    align-items: center !important;
    justify-content: center !important;
}

.swal2-popup.ai-editor-fullscreen-popup {
    width: calc(100vw - 40px) !important;
    max-width: none !important;
    height: calc(100vh - 40px) !important;
    max-height: none !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: 18px !important;
    background: var(--bs-body-bg) !important;
    box-shadow: 0 24px 90px rgba(0, 0, 0, .62) !important;
    overflow: hidden !important;
}

.swal2-html-container.ai-editor-fullscreen-html,
.swal2-popup.ai-editor-fullscreen-popup>.swal2-html-container,
.swal2-popup.ai-editor-fullscreen-popup>.swal2-content {
    width: 100% !important;
    height: 100% !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
}

.ai-editor-fullscreen-host {
    width: 100%;
    height: 100%;
    min-height: 0;
    padding: 12px;
    display: flex;
    box-sizing: border-box;
}

.ai-editor-fullscreen-host>.ai-ed-shell,
.ai-ed-shell.ai-ed-fullscreen {
    position: relative !important;
    inset: auto !important;
    z-index: 1 !important;
    width: 100% !important;
    height: 100% !important;
    min-height: 0 !important;
    margin: 0 !important;
    border-radius: 14px !important;
    padding: 10px !important;
    display: flex !important;
    flex-direction: column !important;
    box-sizing: border-box !important;
    background: var(--bs-body-bg) !important;
    overflow: hidden !important;
}

.ai-ed-shell.ai-ed-fullscreen .ai-ed-content {
    flex: 1 1 auto !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    padding: 8px 6px 4px !important;
    overflow: hidden !important;
}

.ai-ed-shell.ai-ed-fullscreen .ai-ed-content>.fr-box.fr-basic {
    flex: 1 1 0 !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
}

.ai-ed-shell.ai-ed-fullscreen .fr-box.fr-basic>.fr-wrapper {
    flex: 1 1 0 !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    display: flex !important;
    flex-direction: column !important;
    overflow: hidden !important;
}

.ai-ed-shell.ai-ed-fullscreen .fr-element.fr-view {
    flex: 1 1 0 !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    padding-top: 18px !important;
    padding-right: 46px !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    box-sizing: border-box !important;
}

.ai-ed-shell.ai-ed-fullscreen .ai-ed-bbcode-area {
    flex: 1 1 0 !important;
    height: auto !important;
    min-height: 0 !important;
    resize: none !important;
    overflow: auto !important;
}

.swal2-popup.ai-editor-fullscreen-popup .swal2-close {
    position: absolute !important;
    top: 10px !important;
    right: 10px !important;
    z-index: 2147483645 !important;
    width: 36px !important;
    height: 36px !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: 10px !important;
    color: var(--bs-body-color) !important;
    background: color-mix(in srgb, var(--bs-emphasis-color) 7.000000000000001%, transparent) !important;
    box-shadow: none !important;
}

.swal2-popup.ai-editor-fullscreen-popup .swal2-close:hover {
    background: color-mix(in srgb, var(--bs-emphasis-color) 13%, transparent) !important;
}

.ai-ed-global-pop {
    position: fixed !important;
    z-index: 2147483646 !important;
    right: auto;
    bottom: auto;
    margin: 0 !important;
    max-height: calc(100vh - 16px) !important;
    transform: none !important;
}

.ai-ed-global-pop::after {
    display: none !important;
}

.ai-ed-shell,
.ai-ed-content,
.ai-ed-bar-wrap,
.ai-ed-bar {
    overflow: visible !important;
}

.ai-ed-shell.ai-ed-fullscreen,
.ai-ed-shell.ai-ed-fullscreen .ai-ed-content {
    overflow: hidden !important;
}

.ai-ed-bar-wrap {
    z-index: 2147481000 !important;
}

.swal2-popup.ai-swal.ai-spoiler-swal {
    width: min(560px, calc(100vw - 28px)) !important;
    padding: 22px !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: 16px !important;
    background: var(--bs-body-bg) !important;
    color: var(--ed-text) !important;
    box-shadow: 0 24px 80px rgba(0, 0, 0, .58) !important;
}

.swal2-popup.ai-spoiler-swal .swal2-title {
    margin: 0 0 16px !important;
    padding: 0 !important;
    color: var(--bs-body-color) !important;
    font-size: 19px !important;
    font-weight: 700 !important;
    text-align: left !important;
}

.swal2-popup.ai-spoiler-swal .swal2-html-container {
    margin: 0 !important;
    padding: 0 !important;
    overflow: visible !important;
}

.ai-ed-spoiler-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    text-align: left;
}

.ai-ed-spoiler-field label {
    display: block;
    margin: 0 0 6px;
    color: var(--bs-secondary-color);
    font-size: 11px;
    font-weight: 700;
}

.ai-ed-spoiler-input,
.ai-ed-spoiler-textarea {
    width: 100%;
    border: 0;
    outline: 0;
    border-radius: 10px;
    box-sizing: border-box;
    background: color-mix(in srgb, var(--bs-emphasis-color) 6.5%, transparent);
    color: var(--bs-body-color);
    font: inherit;
    transition: background-color .12s ease, box-shadow .12s ease;
}

.ai-ed-spoiler-input {
    height: 42px;
    padding: 0 12px;
    font-size: 13px;
}

.ai-ed-spoiler-textarea {
    min-height: 170px;
    max-height: 42vh;
    padding: 11px 12px;
    resize: vertical;
    font-size: 13px;
    line-height: 1.55;
}

.ai-ed-spoiler-input:focus,
.ai-ed-spoiler-textarea:focus {
    background: color-mix(in srgb, var(--bs-emphasis-color) 9%, transparent);
    box-shadow: 0 0 0 2px var(--bs-primary-border-subtle);
}

.ai-ed-spoiler-help {
    margin-top: -2px;
    color: var(--ed-muted);
    font-size: 10px;
    line-height: 1.5;
}

.ai-ed-spoiler-help code {
    padding: 2px 5px;
    border-radius: 5px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 6%, transparent);
    color: var(--bs-body-color);
}

.swal2-popup.ai-spoiler-swal .swal2-actions {
    width: 100% !important;
    margin: 16px 0 0 !important;
    justify-content: flex-end !important;
    gap: 7px !important;
}

.ai-ed-swal-confirm,
.ai-ed-swal-cancel {
    min-width: 92px;
    height: 36px;
    border: 0;
    border-radius: 9px;
    padding: 0 14px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
}

.ai-ed-swal-confirm {
    background: var(--ed-accent);
    color: var(--bs-body-color);
}

.ai-ed-swal-cancel {
    background: color-mix(in srgb, var(--bs-emphasis-color) 7.000000000000001%, transparent);
    color: var(--bs-body-color);
}

@media (max-width: 768px) {
    .swal2-container.ai-editor-fullscreen-container {
        padding: 8px !important;
    }

    .swal2-popup.ai-editor-fullscreen-popup {
        width: calc(100vw - 16px) !important;
        height: calc(100vh - 16px) !important;
        border-radius: 14px !important;
    }

    .ai-editor-fullscreen-host {
        padding: 7px !important;
    }

    .ai-ed-shell.ai-ed-fullscreen {
        padding: 7px !important;
    }

    .swal2-popup.ai-swal.ai-spoiler-swal {
        padding: 16px !important;
    }

    .ai-ed-spoiler-textarea {
        min-height: 140px;
    }
}

.ai-ed-bbcode-area {
    display: none;
    width: 100%;
    min-height: 240px;
    flex: 1 1 auto;
    resize: vertical;
    border: 0;
    border-radius: 12px;
    outline: none;
    box-sizing: border-box;
    padding: 14px;
    background: var(--bs-tertiary-bg);
    color: var(--ed-text);
    font: 13px/1.65 Consolas, Monaco, "Courier New", monospace;
    tab-size: 2;
}

.ai-ed-shell.ai-ed-bbcode-mode .ai-ed-bbcode-area {
    display: block;
}

.ai-ed-feature-pop {
    position: absolute;
    bottom: calc(100% + 8px);
    left: 0;
    transform: translateY(6px);
    border-radius: 14px;
    padding: 10px;
    background: var(--ed-pop-bg);
    color: var(--bs-body-color);
    box-shadow: 0 -12px 40px rgba(0, 0, 0, .45);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 9999;
    max-width: calc(100vw - 16px);
    box-sizing: border-box;
    backdrop-filter: blur(12px);
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
}

.ai-ed-feature-pop.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.ai-ed-feature-search {
    display: flex;
    gap: 6px;
    margin-bottom: 8px;
}

.ai-ed-feature-input {
    width: 100%;
    height: 34px;
    border: 0;
    border-radius: 8px;
    outline: none;
    padding: 0 10px;
    box-sizing: border-box;
    background: color-mix(in srgb, var(--bs-emphasis-color) 7.000000000000001%, transparent);
    color: var(--bs-body-color);
    font-size: 12px;
}

.ai-ed-feature-btn {
    min-width: 64px;
    height: 34px;
    border: 0;
    border-radius: 8px;
    padding: 0 12px;
    background: var(--ed-accent);
    color: var(--bs-body-color);
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
}

.ai-ed-klipy-pop {
    width: min(420px, calc(100vw - 16px));
}

.ai-ed-klipy-tabs {
    display: flex;
    gap: 5px;
    margin-bottom: 8px;
}

.ai-ed-klipy-tab {
    min-height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    flex: 1 1 0;
    border: 0;
    border-radius: 8px;
    padding: 0 10px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 5.5%, transparent);
    color: var(--ed-muted);
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
}

.ai-ed-klipy-tab.active {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-body-color);
}

.ai-ed-klipy-count {
    min-width: 17px;
    height: 17px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    padding: 0 4px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 9%, transparent);
    font-size: 9px;
}

.ai-ed-klipy-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 6px;
    max-height: 300px;
    overflow-y: auto;
    scrollbar-width: thin;
}

.ai-ed-klipy-item {
    position: relative;
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    border: 0;
    border-radius: 8px;
    padding: 0;
    overflow: hidden;
    cursor: pointer;
    background: color-mix(in srgb, var(--bs-emphasis-color) 5%, transparent);
}

.ai-ed-klipy-item img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.ai-ed-klipy-favorite {
    position: absolute;
    top: 5px;
    right: 5px;
    z-index: 3;
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 8px;
    padding: 0;
    color: var(--bs-body-color);
    background: rgba(8, 10, 14, .72);
    box-shadow: 0 3px 12px rgba(0, 0, 0, .28);
    cursor: pointer;
}

.ai-ed-klipy-favorite svg {
    width: 14px;
    height: 14px;
}

.ai-ed-klipy-favorite.is-favorite {
    color: #ffd166;
    background: rgba(8, 10, 14, .86);
}

.ai-ed-klipy-status,
.ai-ed-klipy-credit {
    color: var(--ed-muted);
    font-size: 11px;
    text-align: center;
}

.ai-ed-klipy-status {
    padding: 20px 8px;
}

.ai-ed-klipy-credit {
    padding-top: 8px;
}

.ai-ed-fa-pop {
    width: min(350px, calc(100vw - 16px));
}

.ai-ed-fa-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 5px;
    max-height: 250px;
    overflow-y: auto;
}

.ai-ed-fa-item {
    width: 38px;
    height: 38px;
    border: 0;
    border-radius: 8px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 5.5%, transparent);
    color: var(--bs-body-color);
    cursor: pointer;
    font-size: 15px;
}

.ai-ed-fa-item:hover {
    background: color-mix(in srgb, var(--bs-emphasis-color) 13%, transparent);
}

.ai-ed-music-pop {
    width: min(310px, calc(100vw - 16px));
}

.ai-ed-feature-label {
    display: block;
    margin: 7px 0 4px;
    color: var(--ed-muted);
    font-size: 11px;
}

.ai-ed-spoiler {
    margin: 10px 0;
    border-radius: 10px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 5.5%, transparent);
    overflow: hidden;
}

.ai-ed-spoiler>summary {
    padding: 10px 12px;
    cursor: pointer;
    font-weight: 700;
    color: var(--ed-text);
    background: color-mix(in srgb, var(--bs-emphasis-color) 4.5%, transparent);
}

.ai-ed-spoiler-body {
    padding: 12px;
}

.ai-ed-inline-spoiler {
    display: inline-block;
    padding: 0 4px;
    border-radius: 4px;
    color: transparent !important;
    background: color-mix(in srgb, var(--bs-emphasis-color) 18%, transparent);
    text-shadow: 0 0 8px rgba(255, 255, 255, .7);
    cursor: pointer;
    user-select: none;
}

.ai-ed-inline-spoiler:hover,
.ai-ed-inline-spoiler.is-revealed {
    color: inherit !important;
    text-shadow: none;
    user-select: text;
}

.ai-ed-audio {
    margin: 10px 0;
    padding: 10px;
    border-radius: 10px;
    background: color-mix(in srgb, var(--bs-emphasis-color) 5.5%, transparent);
}

.ai-ed-audio figcaption {
    margin-bottom: 7px;
    color: var(--ed-text);
    font-size: 12px;
    font-weight: 700;
}

.ai-ed-audio audio {
    display: block;
    width: 100%;
}

.ai-ed-discord-subtext {
    color: var(--ed-muted);
    font-size: .82em;
}

@media(max-width: 600px) {
    .ai-ed-klipy-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ai-ed-fa-grid {
        grid-template-columns: repeat(6, 1fr);
    }
}

.swal2-popup.ai-editor-fullscreen-popup {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    justify-content: stretch !important;
    min-height: calc(100vh - 40px) !important;
}

.swal2-popup.ai-editor-fullscreen-popup>.swal2-html-container,
.swal2-popup.ai-editor-fullscreen-popup>.swal2-content,
.swal2-html-container.ai-editor-fullscreen-html {
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
}

.ai-editor-fullscreen-host {
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
}

.ai-editor-fullscreen-host>.ai-ed-shell,
.ai-ed-shell.ai-ed-fullscreen {
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
}

.ai-ed-shell.ai-ed-fullscreen .ai-ed-content {
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
    box-sizing: border-box !important;
}

.ai-ed-shell.ai-ed-fullscreen .ai-ed-content>.fr-box.fr-basic {
    position: relative !important;
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
}

.ai-ed-shell.ai-ed-fullscreen .fr-box.fr-basic>.fr-wrapper {
    flex: 1 1 0 !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: hidden !important;
}

.ai-ed-shell.ai-ed-fullscreen .fr-element.fr-view {
    flex: 1 1 0 !important;
    width: 100% !important;
    height: 100% !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    scrollbar-gutter: stable;
    box-sizing: border-box !important;
}

.ai-ed-shell.ai-ed-fullscreen.ai-ed-bbcode-mode .ai-ed-bbcode-area,
.ai-ed-shell.ai-ed-fullscreen .ai-ed-bbcode-area {
    flex: 1 1 0 !important;
    width: 100% !important;
    height: 100% !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow: auto !important;
    box-sizing: border-box !important;
}

.ai-ed-shell.ai-ed-fullscreen .ai-ed-bar-wrap,
.ai-ed-shell.ai-ed-fullscreen .ai-ed-proof-row {
    flex: 0 0 auto !important;
}

@media (max-width: 768px) {
    .swal2-popup.ai-editor-fullscreen-popup {
        min-height: calc(100vh - 16px) !important;
    }
}


/* ==========================================================================
   INTERIOR PAGE LAYOUTS
   Bootstrap provides the grid, forms, and tables. These rules set theme-specific layout and spacing.
   ========================================================================== */
html[data-zonely-ui="bootstrap"] {
    --developer-page-gutter: clamp(.9rem, 2vw, 1.5rem);
}
html[data-zonely-ui="bootstrap"] .developer-page {
    min-width: 0;
    width: 100%;
    padding-block: clamp(1rem, 2.5vw, 2.2rem);
}
html[data-zonely-ui="bootstrap"] .developer-page-body { min-width: 0; width: 100%; }
html[data-zonely-ui="bootstrap"][data-bs-theme="dark"] .developer-page
    :is(.text-dark,.text-black):not(.bg-light,.bg-white,.bg-light *,.bg-white *) {
    color: var(--bs-body-color) !important;
}
@font-face {
    font-family: developer-bootstrap-icons;
    src: url("/Files/Assets/plugins/global/fonts/bootstrap-icons/bootstrap-iconsd862.woff2") format("woff2");
    font-display: block;
}
html[data-zonely-ui="bootstrap"] .developer-page [data-developer-icon] {
    display: inline-grid;
    place-items: center;
    flex: 0 0 auto;
    min-inline-size: 1em;
    min-block-size: 1em;
    color: inherit;
    font-size: 1.125rem;
    line-height: 1;
}
html[data-zonely-ui="bootstrap"] .developer-page [data-developer-icon]::before {
    font: normal 1em/1 developer-bootstrap-icons;
}
html[data-zonely-ui="bootstrap"] .developer-page :is(.btn-icon, .btn-like, .btn-dislike):has(> [data-developer-icon]) {
    min-inline-size: 2.5rem;
    min-block-size: 2.5rem;
}
html[data-zonely-ui="bootstrap"] .developer-page-title {
    margin: 0 0 1rem;
    font-size: clamp(1.4rem, 2.6vw, 2rem);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .developer-page :is(.card-header,.card-footer) {
    padding: .85rem var(--developer-page-gutter);
    background: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-page .card-header :is(h2,h3,h4,.card-title) {
    margin-block: 0;
    font-size: clamp(1rem, 1.4vw, 1.15rem);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .developer-page .card-body:not(.p-0) { padding: var(--developer-page-gutter); }
html[data-zonely-ui="bootstrap"] .developer-section-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .75rem 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-page :is(.form-control,.form-select):not(.form-control-sm,.form-select-sm) { min-height: 2.55rem; }
html[data-zonely-ui="bootstrap"] .developer-page .form-label { font-weight: 600; }
html[data-zonely-ui="bootstrap"] .developer-page :is(.form-control,.form-select):focus { border-color: var(--bs-link-color); }
html[data-zonely-ui="bootstrap"] :is(.table-responsive,.dataTables_scrollBody,.dt-scroll-body,.season-ranking-table) {
    max-width: 100%; scrollbar-width: none; overscroll-behavior-inline: contain;
}
html[data-zonely-ui="bootstrap"] :is(.table-responsive,.dataTables_scrollBody,.dt-scroll-body,.season-ranking-table)::-webkit-scrollbar { display: none; }
html[data-zonely-ui="bootstrap"] .developer-page .table { margin-bottom: 0; }
html[data-zonely-ui="bootstrap"] .developer-page .table thead th {
    --bs-table-bg: var(--bs-tertiary-bg);
    color: var(--bs-secondary-color);
    font-weight: 650;
    line-height: 1.35;
    text-transform: none;
}
html[data-zonely-ui="bootstrap"] .developer-page .table :is(th,td) { padding: .7rem .8rem; }
html[data-zonely-ui="bootstrap"] .developer-page :is(.menu-link,.list-group-item-action):is(:hover,:focus-visible) {
    background-color: var(--developer-menu-hover);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .developer-page :is(.menu-link,.list-group-item-action):is(.active,[aria-current="page"]) {
    background-color: var(--developer-menu-current);
    color: var(--bs-body-color);
    border-color: var(--bs-border-color);
}

/* ==========================================================================
   ANNOUNCEMENTS AND DOCUMENT CONTENT
   ========================================================================== */
html[data-zonely-ui="bootstrap"] .developer-news-card .card-img-top {
    display: block;
    width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    background: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-reading { width: min(100%, 58rem); margin-inline: auto; }
html[data-zonely-ui="bootstrap"] .developer-reading-header { margin-bottom: 1.1rem; }
html[data-zonely-ui="bootstrap"] .developer-reading :is(.developer-announcement-cover img,.developer-custom-page-content img) { max-width: 100%; height: auto; }
html[data-zonely-ui="bootstrap"] .developer-reading .developer-announcement-cover img { aspect-ratio: 16 / 7; object-fit: cover; }
html[data-zonely-ui="bootstrap"] :is(.developer-reading-content,.zn-agreement-card .card-body) {
    line-height: 1.75;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-reading-content :is(h2,h3,h4) { scroll-margin-top: 1.5rem; margin-block: 1.6em .55em; }
html[data-zonely-ui="bootstrap"] .developer-reading-content :is(pre,table,iframe) { max-width: 100%; }
html[data-zonely-ui="bootstrap"] .developer-reading-content pre {
    padding: .9rem;
    background: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius);
    white-space: pre-wrap;
}
html[data-zonely-ui="bootstrap"] .developer-page--page-terms .zn-agreement-card { width: min(100%, 58rem); margin-inline: auto; }

/* ==========================================================================
   COMMUNITY, CATALOG, AND GAMES
   ========================================================================== */
html[data-zonely-ui="bootstrap"] .developer-page--community :is(.zn-xf-sidebar-card,.zn-suggestions-create) { margin-bottom: .85rem; }
html[data-zonely-ui="bootstrap"] .developer-page--consultations > .container-xxl { padding: 0 !important; }
html[data-zonely-ui="bootstrap"] .developer-page--consultations .container-xxl { max-width: none; }
html[data-zonely-ui="bootstrap"] .developer-forum-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-toolbar h1 { margin: 0; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-sidebar-card .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-empty { display: grid; gap: .25rem; padding: .9rem 1rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-empty span { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 8rem minmax(0, .66fr);
    align-items: center;
    gap: .75rem 1rem;
    padding: .95rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-icon {
    display: inline-grid;
    place-items: center;
    flex: 0 0 2.75rem;
    inline-size: 2.75rem;
    block-size: 2.75rem;
    background-color: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-icon img {
    inline-size: 2.125rem;
    block-size: 2.125rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns :is(.zn-xf-latest-link, .zn-xf-node-main) { align-items: flex-start; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns :is(.zn-xf-latest-copy, .zn-xf-recent-copy) {
    min-width: 0;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns :is(.zn-xf-latest-copy small, .zn-xf-recent-meta) {
    display: flex;
    flex-wrap: wrap;
    gap: .2rem .45rem;
    color: var(--bs-secondary-color);
    font-size: .875rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-recent {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    align-items: start;
    gap: .45rem .65rem;
    padding: .9rem 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-recent-activity {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .35rem .6rem;
    color: var(--bs-secondary-color);
    font-size: .85rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-recent-metrics { margin-inline-start: auto; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-recent-metrics > span {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-recent-metrics svg { width: 1rem; height: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-copy { min-width: 0; overflow-wrap: anywhere; gap: .2rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-copy small { color: var(--bs-secondary-color); font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: .4rem; font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-stats > div { display: grid; text-align: center; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-stats span { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    text-align: center;
}
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-stats-grid > div { display: grid; gap: .25rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-stats-grid strong { font-size: 1.2rem; }
html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-stats-grid span { overflow-wrap: anywhere; color: var(--bs-secondary-color); font-size: .875rem; }
@media (max-width: 1199.98px) {
    html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node {
        grid-template-columns: minmax(0, 1fr);
        align-items: start;
    }
    html[data-zonely-ui="bootstrap"] .developer-forum-columns :is(.zn-xf-node-stats, .zn-xf-node-latest) { padding-inline-start: 3.5rem; }
    html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-stats { display: flex; gap: 1rem; }
    html[data-zonely-ui="bootstrap"] .developer-forum-columns .zn-xf-node-stats > div { display: flex; gap: .25rem; }
}
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-shell { margin-top: 0 !important; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-heading { margin-bottom: 1rem !important; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-heading .card-header { justify-content: space-between; gap: .75rem; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail :is(.zn-thread-stream-body,.zn-thread-content-card > .card-body) {
    padding: clamp(.9rem, 2vw, 1.35rem) !important;
}
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-content-card { margin-bottom: 0 !important; background: var(--bs-tertiary-bg); }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-post { --bs-gutter-y: .85rem; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-author :is(.full-role-prefix, .user-span:has(> .role-badge)) {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .375rem;
    max-width: 100%;
    padding-inline: 0 !important;
}
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-author :is(.role-badge,.role-prefix) { margin-inline: 0 !important; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-author .role-badge img {
    display: block;
    max-width: 100%;
    height: auto;
    object-fit: contain;
}
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-author .avatar-stack { overflow: visible; isolation: isolate; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-meta { margin-bottom: .6rem; }
html[data-zonely-ui="bootstrap"] .developer-detail-metrics {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .625rem 1rem;
    color: var(--bs-secondary-color);
    font-size: .9375rem;
    line-height: 1.25;
    font-variant-numeric: tabular-nums;
}
html[data-zonely-ui="bootstrap"] .developer-detail-metrics > span {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
}
html[data-zonely-ui="bootstrap"] .developer-detail-metrics > span > svg {
    display: block;
    flex: none;
    width: 1rem;
    height: 1rem;
}
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-message { overflow-wrap: anywhere; line-height: 1.65; }
html[data-zonely-ui="bootstrap"] .zn-forum-detail .zn-thread-notice { margin-top: .9rem; }
html[data-zonely-ui="bootstrap"] :is(.zn-forum-detail .zn-thread-notice .alert, .developer-article-notice) {
    margin: 0 !important;
    padding: .65rem .9rem !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: var(--bs-border-radius) !important;
    background: var(--bs-tertiary-bg) !important;
    color: var(--bs-body-color) !important;
    font-size: .9375rem;
    line-height: 1.5;
}
html[data-zonely-ui="bootstrap"] :is(.zn-forum-detail .zn-thread-notice .alert, .developer-article-notice) :is(h4,h5,p) {
    margin-bottom: .15rem !important;
    font-size: inherit;
}
html[data-zonely-ui="bootstrap"] .zn-forum-category .zn-forum-category-main > .card { border: 1px solid var(--bs-border-color) !important; }
html[data-zonely-ui="bootstrap"] .zn-forum-category .zn-sections-list .list-group-item { padding-block: .65rem; }
html[data-zonely-ui="bootstrap"] .developer-suggestions-board { display: grid; gap: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-toolbar,
html[data-zonely-ui="bootstrap"] .developer-suggestion-categories {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .5rem;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-toolbar {
    justify-content: space-between;
    padding-block: 0 .85rem;
    border-bottom: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-toolbar > button { order: 1; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-categories .btn { color: var(--bs-body-color); }
html[data-zonely-ui="bootstrap"] .developer-suggestion-categories .btn.active {
    background: var(--developer-menu-current);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading { max-width: 58rem; margin-inline: auto; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-heading { margin-bottom: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-stream { padding: clamp(.8rem, 2vw, 1.5rem); }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-post {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: .8rem;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-post + .zn-thread-post { border-top: 1px solid var(--bs-border-color); padding-top: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading :is(.zn-thread-author,.zn-thread-content) { width: 100%; margin: 0 !important; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-author {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .4rem .65rem;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-author > div:nth-child(-n+2) {
    padding: 0 !important;
    justify-content: flex-start !important;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-author > .row {
    flex: 1 0 100%;
    margin: 0 !important;
    padding: .35rem 0 !important;
    color: var(--bs-secondary-color);
    font-size: .875rem;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-author .avatar-stack {
    width: 2.5rem;
    height: 2.5rem;
    flex: 0 0 2.5rem;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-content > .card {
    margin-bottom: 0 !important;
    background-color: var(--bs-tertiary-bg);
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .ribbon-label {
    display: inline-flex;
    margin: 0 .65rem .65rem 0 !important;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .ribbon-label > div {
    color: var(--bs-secondary-color) !important;
    font-size: .875rem !important;
}
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-content .fullView { line-height: 1.65; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .zn-thread-content .fullView:empty { display: none; }
html[data-zonely-ui="bootstrap"] .developer-suggestion-reading .alert { padding: .65rem .9rem !important; margin: .85rem 0 0 !important; }
html[data-zonely-ui="bootstrap"] .developer-page--suggestions .zn-suggestion-table td { overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] .developer-page:has(.developer-table-search) :is(.dt-search,.dataTables_filter) { display: none; }
html[data-zonely-ui="bootstrap"] .developer-page .developer-table-search { width: min(100%, 15rem); }
html[data-zonely-ui="bootstrap"] .developer-page .developer-table-search .input-group-text { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-page--suggestions .menu-link {
    display: flex;
    align-items: center;
    gap: .5rem;
    border-radius: var(--bs-border-radius);
    color: var(--bs-body-color) !important;
}
html[data-zonely-ui="bootstrap"] .developer-page--auctions .developer-auction-server-image {
    flex: 0 0 3.25rem;
    width: 3.25rem;
    height: 3.25rem;
    padding: .35rem;
    object-fit: contain;
    background: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .developer-page--auctions .zl-auction-server-card:hover { border-color: var(--bs-link-color) !important; }
html[data-zonely-ui="bootstrap"] .developer-page--user :is(.community-profile-heading,.headerina) { border-bottom: 1px solid var(--bs-border-color); margin-bottom: 1.25rem; }
/* ==========================================================================
   PUBLIC PROFILE COVER AND IDENTITY
   ========================================================================== */
.developer-public-identity { padding-inline: 0; }
.developer-public-cover {
    min-height: clamp(3rem, 10vw, 8rem);
    background: var(--bs-tertiary-bg) center / cover no-repeat;
}
html[data-zonely-ui="bootstrap"] .developer-public-avatar.avatar-stack {
    position: relative;
    inline-size: clamp(4.5rem, 10vw, 6rem);
    block-size: clamp(4.5rem, 10vw, 6rem);
    flex: none;
}
.developer-public-avatar .avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: var(--bs-border-radius);
}
.developer-public-composer-avatar {
    width: 2.375rem;
    height: 2.375rem;
    object-fit: cover;
}
.developer-public-facts {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: .75rem;
}
.developer-public-facts dd {
    margin: 0;
    text-align: end;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-page--votepage .zn-votes-heading,
html[data-zonely-ui="bootstrap"] .developer-page--staffs .developer-staff-heading,
html[data-zonely-ui="bootstrap"] .developer-page--videos .zn-videos-heading { margin-bottom: 1.25rem; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .zn-game-media img { aspect-ratio: 16 / 8; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .game-card:hover { border-color: var(--bs-link-color) !important; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .zn-game-overlay { min-height: 3.4rem; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .zn-game-name { font-size: 1.05rem; }
html[data-zonely-ui="bootstrap"] .developer-page--catalog :is(.card-img-top, .zn-fork-card img) { object-fit: cover; }
html[data-zonely-ui="bootstrap"] .developer-page--event :is(.season-discovery-grid,[data-mystery-grid],.rg-layout) { gap: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-page--event :is(.season-board-toolbar,.rg-toolbar) { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; }
html[data-zonely-ui="bootstrap"] .developer-page--event .season-ranking-table { max-width: 100%; overflow-x: auto; }
html[data-zonely-ui="bootstrap"] .developer-page--giveaways .developer-giveaway-stats { background-color: var(--bs-tertiary-bg) !important; }
html[data-zonely-ui="bootstrap"] .developer-page--votepage .zn-vote-stat-card,
html[data-zonely-ui="bootstrap"] .developer-page--giveaways .developer-giveaway-stat {
    padding: .75rem 1rem;
    min-width: 0;
}
html[data-zonely-ui="bootstrap"] .developer-page--votepage .zn-vote-stat-value,
html[data-zonely-ui="bootstrap"] .developer-page--giveaways .developer-giveaway-stat-value {
    font-size: 1.3rem;
    font-variant-numeric: tabular-nums;
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .developer-page--event .community-polls-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 21rem), 1fr));
    gap: 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-page--event .season-discovery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 18rem), 1fr));
    margin: 0;
}
html[data-zonely-ui="bootstrap"] .developer-page .season-discovery-grid > * {
    width: auto; min-width: 0; padding: 0; margin: 0;
}
.developer-page .season-discovery-card { display: flex; flex-direction: column; }
.developer-page .season-card-content { flex: 1; background: var(--bs-tertiary-bg); border: 0; }
.developer-page .season-card-content h3 { font-size: 1.25rem; }
.developer-page .season-card-cover { aspect-ratio: 16/6; object-fit: cover; }
.developer-page .season-card-button { margin-top: auto; }
.developer-page [data-community-seasons] { padding: 0 !important; }
.developer-page .season-board-toolbar { padding: .75rem; border-radius: var(--bs-border-radius); background: var(--bs-tertiary-bg); }
.developer-page [data-season-detail] { min-width: 0; }
.developer-page [data-community-podium] img { width: 3rem; height: 3rem; object-fit: cover; }
.developer-page .season-podium-scene:has([data-community-podium]:empty) { display: none; }
.developer-page .season-ranking-table:has([data-community-search]) :is(.dt-search,.dataTables_filter) { display: none; }
.developer-page [data-developer-table-search] :is(.dt-search,.dataTables_filter) { display: none; }
[data-developer-page-row][hidden] { display: none !important; }
[data-developer-paged] { scroll-margin-top: 5rem; }

.developer-login-history #sonlog_wrapper .zn-dt-toolbar { display: none; }
.developer-login-history .developer-log-controls {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr) auto;
    align-items: center;
    gap: .75rem 1rem;
    padding: .875rem 1rem;
    margin: 0;
}
.developer-login-history .developer-log-controls > * { width: auto; padding: 0; margin: 0; }
.developer-login-history .developer-log-controls .dataTables_length label { display: flex; align-items: center; gap: .5rem; }
.developer-login-history .developer-log-controls select { width: auto; min-width: 4rem; }
.developer-login-history .developer-log-controls .pagination { margin: 0; }
.developer-login-history .developer-session-avatar {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
}
.developer-login-history .developer-session-avatar img {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: .375rem;
    object-fit: cover;
}
.developer-login-history .developer-session-avatar-id { color: var(--bs-secondary-color); font-size: .875rem; }
@media (max-width: 767.98px) {
    .developer-login-history .developer-log-controls { grid-template-columns: 1fr auto; }
    .developer-login-history .developer-log-controls > :nth-child(2) { grid-row: 2; grid-column: 1 / -1; }
}

.developer-skin-stage {
    position: relative;
    display: grid;
    place-items: center;
    min-height: 13rem;
    background: var(--bs-tertiary-bg) !important;
}
.developer-skin-stage .badge-text {
    position: absolute;
    top: .75rem;
    right: .75rem;
    background: var(--bs-body-bg);
    color: var(--bs-secondary-color);
}
.developer-skin-stage .badge-light-success { color: var(--bs-success-text-emphasis); }
.developer-page .skin-container { min-height: 12rem; }
.developer-page .skin-container canvas { display: block; max-width: 100%; }
.zonely-product-page .developer-shop-skin:has(canvas) { display: grid; place-items: center; }
.zonely-product-page .developer-shop-skin:not(:has(canvas)),
.zonely-product-page .zonely-shop-product-media:has(.developer-shop-skin canvas) > :not(.developer-shop-skin) { display: none; }
.zonely-product-page .developer-shop-skin canvas { max-width: 100%; }

.developer-afk-console .afkbot-avatar { width: 2.25rem; height: 2.25rem; border-radius: .375rem; object-fit: cover; }
.developer-afk-console .afkbot-avatar:not([src]) { display: none; }
.developer-bot-row > [data-afk-select] { min-width: 0; }
.developer-afk-console .afkbot-terminal-wrap { position: relative; }
.developer-afk-console .afkbot-terminal {
    min-height: 15rem;
    max-height: 23rem;
    overflow: auto;
    background: #151a20;
    color: #edf1f5;
    font: .9rem/1.6 var(--bs-font-monospace);
    overflow-wrap: anywhere;
    padding-inline-end: 3.25rem !important;
}
.developer-afk-console .afkbot-terminal-clean { position: absolute; inset-block-start: .5rem; inset-inline-end: .5rem; }
.developer-afk-console .developer-terminal-empty { color: #b4bfcb; }
.developer-afk-console .afkbot-detail-nav .nav-link { display: flex; align-items: center; gap: .375rem; }
.developer-afk-console .afkbot-console-commands { display: flex; flex-wrap: wrap; gap: .5rem; }
.developer-afk-console .afkbot-console-commands .input-group { flex: 1 1 12rem; }
.developer-afk-console [data-afk-bulk-toggle]:disabled {
    color: var(--bs-secondary-color);
    border-color: var(--bs-border-color);
    background: var(--bs-tertiary-bg);
    opacity: 1;
}
.developer-afk-console .developer-bot-delete {
    display: inline-grid;
    place-items: center;
    width: 2.25rem;
    height: 2.25rem;
    flex: 0 0 auto;
}

.developer-advertising .developer-ad-preview {
    display: grid;
    min-height: 6rem;
    align-items: center;
    padding: .75rem;
    background: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius);
    overflow: hidden;
}
.developer-advertising .adv-category-pill { white-space: normal; }
.developer-advertising .btn-outline-secondary { color: var(--bs-body-color); }
.developer-advertising .btn-outline-secondary:hover { color: var(--bs-white); }
.developer-advertising .adv-creative-preview { color: var(--adv-preview-text); }
.developer-advertising .adv-creative-inner {
    display: flex;
    min-height: 3.5rem;
    align-items: center;
    gap: .75rem;
    padding: .75rem;
    border-radius: var(--bs-border-radius);
    background-position: center;
    background-size: cover;
}
.developer-advertising .adv-creative-logo { width: 2rem; height: 2rem; object-fit: contain; }
.developer-advertising .adv-stat-line { display: flex; flex-wrap: wrap; gap: .25rem .75rem; font-size: .875rem; }
.developer-advertising .adv-stat-chart:not(:has(.adv-stat-day)) { display: none; }
.developer-advertising .developer-ad-status {
    display: inline-block;
    padding: .35rem .55rem;
    border: 1px solid currentColor;
    font-size: .8125rem;
}
html[data-zonely-ui="bootstrap"] .card:has(> :is(.card-header,.developer-section-header) [data-developer-search-field])
    :is(.dt-search,.dataTables_filter) { display: none; }
.developer-season-podium > [data-community-podium] {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: minmax(0, 1fr);
    align-items: end;
    gap: clamp(.35rem, 2vw, 1rem);
    max-width: 49rem;
    margin: 1rem auto;
}
.developer-season-podium .season-podium-player {
    display: grid;
    align-content: end;
    min-width: 0;
    text-align: center;
}
.developer-season-podium [data-rank="1"] { order: 2; --podium-height: 4.2rem; --podium-bg: var(--bs-warning-bg-subtle); --podium-color: var(--bs-warning-text-emphasis); }
.developer-season-podium [data-rank="2"] { order: 1; --podium-height: 3rem; }
.developer-season-podium [data-rank="3"] { order: 3; --podium-height: 2.25rem; }
.developer-season-podium .season-podium-person {
    display: grid;
    justify-items: center;
    gap: .45rem;
    overflow-wrap: anywhere;
    padding: .5rem .15rem;
}
.developer-season-podium .season-player-avatar {
    width: clamp(2.25rem, 7vw, 3.5rem);
    height: auto;
    aspect-ratio: 1;
    object-fit: cover;
    border-radius: var(--bs-border-radius);
}
.developer-season-podium .season-winner-icon { display: none; }
.developer-season-podium .season-player-score { color: var(--bs-secondary-color); font-size: .875rem; }
.developer-season-podium .season-podium-shape { display: none; }
.developer-season-podium .season-podium-step {
    display: grid;
    place-items: center;
    min-height: var(--podium-height, 2.5rem);
    border-radius: var(--bs-border-radius) var(--bs-border-radius) 0 0;
    background: var(--podium-bg, var(--bs-tertiary-bg));
    color: var(--podium-color, var(--bs-body-color));
    font-weight: 700;
}
.developer-season-podium .season-empty-podium {
    padding: .75rem;
    color: var(--bs-secondary-color);
    text-align: center;
}
.developer-giveaway-detail .developer-giveaway-cover { max-height: 17rem; }
.developer-giveaway-detail .nav-pills .nav-link.active {
    border-color: transparent;
    border-radius: var(--bs-border-radius);
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    box-shadow: none;
}
.developer-giveaway-detail :is(.zn-prize-media img, .developer-giveaway-winner-avatar) {
    width: 3rem;
    height: 3rem;
    object-fit: contain;
}
.developer-giveaway-detail .developer-giveaway-winner-avatar { display: inline-block; position: relative; }
.developer-giveaway-detail .zn-prize-media { flex: 0 0 3rem; }
.developer-page .season-table-toolbar h3 { margin: 0; font-size: 1.25rem; }
.developer-page .season-end-rewards h3 { font-size: 1.25rem; }
.developer-setup-layout { display: grid; gap: clamp(1rem, 3vw, 2.5rem); align-items: start; }
.developer-setup-layout .stepper-wrapper {
    display: flex; align-items: center; gap: .7rem; padding: .65rem;
    border-radius: var(--bs-border-radius); background: var(--bs-tertiary-bg);
}
.developer-setup-layout .stepper-item.current .stepper-wrapper { background: var(--developer-menu-current); font-weight: 650; }
.developer-setup-layout .stepper-icon { min-width: 1.5rem; text-align: center; }
.developer-setup-layout .stepper-check, .developer-setup-layout .stepper-item.completed .stepper-number { display: none; }
.developer-setup-layout .stepper-item.completed .stepper-check { display: inline; }
.developer-setup-layout .stepper-title { font-size: 1rem; margin: 0; }
.developer-setup-layout .stepper-desc { color: var(--bs-secondary-color); font-size: .875rem; }
.developer-setup-layout [data-zonely-stepper-element="content"]:not(.current) { display: none; }
@media (min-width: 992px) {
    .developer-setup-layout { grid-template-columns: minmax(12rem, 1fr) minmax(0, 2.8fr); }
}
.developer-page .ze-mbox-artbox { max-width: 16rem; margin-inline: auto; }
.developer-page .ze-mbox-artbox > svg { width: 100%; height: auto; display: block; }
html[data-zonely-ui="bootstrap"] .developer-page--event .season-table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: .75rem;
    margin-block: 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-page--season-pass .season-pass-picker { max-width: 28rem; margin-bottom: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-page--season-pass .community-reward-track { max-width: 100%; overflow-x: auto; }
html[data-zonely-ui="bootstrap"] .developer-page--event .rg-layout { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, .65fr); }
html[data-zonely-ui="bootstrap"] .developer-page--event :is(.rg-game-card,.rg-ranking-card) {
    min-width: 0;
    padding: .9rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
}
html[data-zonely-ui="bootstrap"] .developer-page--event .rg-ranking-table { overflow: auto; max-width: 100%; }
html[data-zonely-ui="bootstrap"] .developer-page--catalog :is(.developer-staff-heading,.zn-videos-heading,h1) { overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] .developer-page--videos .zn-video-card { display: grid; overflow: hidden; border-radius: var(--bs-border-radius); }
html[data-zonely-ui="bootstrap"] .developer-page--videos .zn-video-card img { width: 100%; aspect-ratio: 16 / 9; object-fit: cover; }
html[data-zonely-ui="bootstrap"] .developer-page--campaigns .campaign-heading { padding: .75rem; font-size: 1.25rem; text-transform: none !important; }
html[data-zonely-ui="bootstrap"] .developer-page--punishments .zn-punishment-menu-card { display: flex; align-items: center; gap: .6rem; min-height: 3rem; padding: .75rem; }

/* ==========================================================================
   ACCOUNT, PAYMENTS, AND ACTIVITY
   ========================================================================== */
html[data-zonely-ui="bootstrap"] .developer-page--account :is(.gp-container .container-xxl,.gp-container + .content .container-xxl) { padding-inline: 0; }
html[data-zonely-ui="bootstrap"] #zonely_content:has(> #zonely_aside) {
    padding-block: clamp(1rem, 2.5vw, 2.2rem);
}
html[data-zonely-ui="bootstrap"] #zonely_content:has(> #zonely_aside) .developer-page { padding-block: 0; }

/* Keep account pages aligned regardless of their content width. */
html[data-zonely-theme="Default"] body #zonely_content:has(> .zn-profile-aside) {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
}

@media (min-width: 992px) {
    html[data-zonely-theme="Default"] body #zonely_content:has(> .zn-profile-aside) {
        grid-template-columns: 16rem minmax(0, 1fr) !important;
    }
}

html[data-zonely-theme="Default"] body #zonely_content:has(> .zn-profile-aside) > #zonely_wrapper {
    min-inline-size: 0;
    inline-size: 100%;
}

@layer zonely-profile-layout {
    html[data-zonely-theme="Default"] #zonely_content .developer-page--home
    :is(.gp-container, .gp-container + .content > .container-xxl) {
        padding-inline: 0 !important;
    }
}

html[data-zonely-ui="bootstrap"] .zn-profile-aside .menu-link.active {
    background: var(--developer-menu-current);
    
}
html[data-zonely-ui="bootstrap"] .developer-profile-summary {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    align-items: center;
    gap: .9rem 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-profile-summary .gp-avatar-wrapper {
    position: relative;
    width: 3.5rem;
    height: 3.5rem;
}
html[data-zonely-ui="bootstrap"] .developer-profile-summary .gp-avatar-wrapper img {
    width: 3.5rem;
    height: 3.5rem;
    border-radius: var(--bs-border-radius);
    object-fit: cover;
}
html[data-zonely-ui="bootstrap"] .developer-profile-summary .gp-avatar-frame { position: absolute; inset: 0; }
html[data-zonely-ui="bootstrap"] .developer-profile-summary .gp-username { font-size: 1.5rem; margin-bottom: .25rem; overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] :is(.developer-public-identity,.developer-profile-summary,.developer-page--home .gp-container) :is(h1,.gp-username):has(.role-badge) {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .35rem;
}
html[data-zonely-ui="bootstrap"] :is(.developer-public-identity,.developer-profile-summary,.developer-page--home .gp-container) .role-badge {
    margin-inline: 0 !important;
    flex: 0 0 auto;
}
html[data-zonely-ui="bootstrap"] .developer-public-identity h1 .user-span {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .35rem;
}
html[data-zonely-ui="bootstrap"] .developer-public-identity h1 .role-badge.badge {
    display: inline-flex;
    align-items: center;
    padding: .2rem .3rem;
    font-size: .7rem;
    line-height: 1;
}
html[data-zonely-ui="bootstrap"] :is(.developer-public-identity,.developer-profile-summary,.developer-page--home .gp-container) .role-badge img {
    width: auto;
    height: auto;
    max-height: 1.2rem;
    max-width: 3.75rem;
    object-fit: contain;
}
@keyframes role-flow { to { background-position: 200% 50%; } }
@media (prefers-reduced-motion: reduce) {
    html[data-zonely-ui="bootstrap"] .role-name { animation: none !important; }
}
html[data-zonely-ui="bootstrap"] .developer-profile-meta {
    grid-column: 1 / -1;
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(min(100%,9rem),1fr));
    gap: .65rem;
    padding-top: .85rem;
    border-top: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-profile-meta .gp-profile-meta-item {
    display: grid;
    min-width: 0;
    padding: .6rem .75rem;
    background: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius);
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-profile-meta .gp-profile-meta-item span { font-size: .82rem; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-page--home .gp-record-tab.active { background: var(--developer-menu-current); border-color: var(--bs-link-color); }
html[data-zonely-ui="bootstrap"] .developer-page--account :is(.zn-password-card,.zn-mail-required-card) { width: min(100%, 42rem); }
html[data-zonely-ui="bootstrap"] .developer-page--account :is(.developer-password-field,.zn-settings-row,.zn-social-row) {
    margin-bottom: 0;
    row-gap: .35rem;
    padding-block: .35rem;
}
html[data-zonely-ui="bootstrap"] .developer-page--logs .zn-current-session { padding: 1rem; margin-bottom: 1rem; border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius); }
html[data-zonely-ui="bootstrap"] .developer-page--payment .developer-credit-row { margin-bottom: .9rem; }
html[data-zonely-ui="bootstrap"] .zn-credit-load-page :is(.zl-credit-main-card .card-header,.zl-balance-banner) {
    display: flex;
    align-items: center;
    gap: .75rem;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-balance-banner {
    justify-content: space-between;
    padding: .8rem 1rem;
    background: var(--bs-tertiary-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-balance-banner small { display: block; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-invoice-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 1rem;
    align-items: start;
}
@media (min-width: 1200px) {
    html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-invoice-grid {
        grid-template-columns: minmax(0, 1.45fr) minmax(16rem, 1fr);
    }
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-invoice-column {
    min-width: 0;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-invoice-column-head {
    padding: .75rem 1rem;
    border-bottom: 1px solid var(--bs-border-color);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-invoice-column-body {
    display: grid;
    gap: 1rem;
    padding: 1rem;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-credit-field {
    --bs-gutter-x: 0;
    --bs-gutter-y: 0;
    display: grid;
    gap: .4rem;
    margin: 0 !important;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-credit-field > * { width: 100%; }
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-credit-contact {
    padding-top: 1rem;
    border-top: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-credit-contact-head { font-weight: 650; margin-bottom: .75rem; }
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-purchase-agreement {
    display: flex;
    align-items: flex-start;
    gap: .5rem;
    line-height: 1.45;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-purchase-agreement input { margin: .25rem 0 0; }
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-invoice-column-body .card-footer {
    padding: .85rem 0 0;
    gap: .5rem;
    border-top: 1px solid var(--bs-border-color);
    background: transparent;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page .zl-credit-live-summary > div {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: .3rem .7rem;
}
html[data-zonely-ui="bootstrap"] .zn-credit-load-page input[type="checkbox"] { margin-inline-end: .4rem; }
html[data-zonely-ui="bootstrap"] .developer-page--payment :is(.zn-credit-card-header,.zl-credit-live-summary) {
    background: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius);
    padding: .85rem;
}
html[data-zonely-ui="bootstrap"] .developer-page--payment .zn-credit-amount { font-size: 1.4rem; font-weight: 650; }
html[data-zonely-ui="bootstrap"] .developer-page--payment .zl-credit-presets {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: .45rem;
}
html[data-zonely-ui="bootstrap"] .developer-page--payment .zl-credit-preset {
    min-width: 0;
    min-height: 2.5rem;
    padding: .45rem .6rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    font-variant-numeric: tabular-nums;
}
html[data-zonely-ui="bootstrap"] .developer-page--payment .zl-credit-preset:is(:hover,:focus-visible,.active,.is-active) { background: var(--developer-menu-current); }
html[data-zonely-ui="bootstrap"] .developer-page--payment .zl-credit-amount-input { position: relative; }
html[data-zonely-ui="bootstrap"] .developer-page--payment .zl-credit-amount-input input { padding-inline-end: 3.8rem; }
html[data-zonely-ui="bootstrap"] .developer-page--payment .zl-credit-currency { position: absolute; inset-inline-end: .9rem; inset-block-start: 50%; transform: translateY(-50%); }
html[data-zonely-ui="bootstrap"] .developer-page--credit-give .zn-credit-card { width: min(100%, 45rem); }
html[data-zonely-ui="bootstrap"] .developer-page--myproducts .zn-product-license-grid { row-gap: .9rem; }
html[data-zonely-ui="bootstrap"] .developer-page--myproducts .zn-product-license-media img { width: min(100%,7rem); aspect-ratio: 1; object-fit: contain; }
html[data-zonely-ui="bootstrap"] .developer-page--utility .developer-utility-panel {
    width: min(100%, 40rem);
    margin: 2rem auto;
    padding: clamp(1.25rem,4vw,2rem);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-lg);
}
html[data-zonely-ui="bootstrap"] .developer-page--status .zn-status-summary {  margin-bottom: .9rem; background: var(--bs-tertiary-bg); }
html[data-zonely-ui="bootstrap"] .developer-page--status .zn-status-summary h1 { font-size: 1.45rem; }
html[data-zonely-ui="bootstrap"] .developer-page--status .zn-status-summary p { margin-bottom: 0; color: var(--bs-secondary-color); }

/* ==========================================================================
   HELP CENTER
   ========================================================================== */
html[data-zonely-ui="bootstrap"]:has([data-developer-help]) :is(.zn-header,.zn-navbar,.community-ribbon,.zn-footer,#footer,#breadcrumbsLoad,#pre-menu,.ovrix-masthead,.velux-header-stack,.veyra-hero,.kestrel-hero) {
    display: none !important;
}
html[data-zonely-ui="bootstrap"] .developer-docs { padding-block: clamp(1.15rem,4vw,2.5rem); }
html[data-zonely-ui="bootstrap"] .developer-docs-tools {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: .75rem 1rem;
    padding-bottom: 1rem;
    margin-bottom: 1.35rem;
    border-bottom: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-docs-tools nav { display: flex; flex-wrap: wrap; gap: .5rem; font-size: .875rem; }
html[data-zonely-ui="bootstrap"] .developer-docs-tools nav span { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-docs-search { width: min(100%, 25rem); }
html[data-zonely-ui="bootstrap"] .developer-docs-grid {
    display: grid;
    grid-template-columns: minmax(12rem, 15rem) minmax(0, 1fr);
    align-items: start;
    gap: clamp(1rem, 3vw, 2rem);
}
html[data-zonely-ui="bootstrap"] .developer-docs-article-grid:has(.developer-docs-toc:not([hidden])) {
    grid-template-columns: minmax(11rem, 14rem) minmax(0, 1fr) minmax(8rem, 13rem);
}
html[data-zonely-ui="bootstrap"] .developer-docs-sidebar {
    position: sticky;
    top: 1rem;
    min-width: 0;
    padding-inline-end: .9rem;
    border-inline-end: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-docs-sidebar h2 {
    margin-bottom: .65rem;
    font-size: .9rem;
    color: var(--bs-secondary-color);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .developer-docs-content { min-width: 0; width: min(100%, 53rem); }
html[data-zonely-ui="bootstrap"] .developer-docs :is(.developer-docs-content,.developer-docs-view) > h1 {
    margin: 0 0 .8rem;
    font-size: clamp(1.55rem, 3vw, 2.25rem);
    font-weight: 650;
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-docs-content > h2 { margin: 1.3rem 0 .6rem; font-size: 1.15rem; font-weight: 600; }
html[data-zonely-ui="bootstrap"] .developer-docs-links { display: grid; gap: .3rem; }
html[data-zonely-ui="bootstrap"] .developer-docs-result {
    display: grid;
    gap: .15rem;
    padding: .6rem .7rem;
    border-radius: var(--bs-border-radius);
    color: var(--bs-body-color);
    overflow-wrap: anywhere;
}
html[data-zonely-ui="bootstrap"] .developer-docs-content .developer-docs-result { border: 1px solid var(--bs-border-color); }
html[data-zonely-ui="bootstrap"] .developer-docs-result:is(:hover,:focus-visible,[aria-current="page"]) { background: var(--developer-menu-hover); }
html[data-zonely-ui="bootstrap"] .developer-docs-result[aria-current="page"] {  font-weight: 650; }
html[data-zonely-ui="bootstrap"] .developer-docs-result small { display: block; color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-docs-category { grid-template-columns: auto minmax(0,1fr); align-items: start; gap: .5rem; }
html[data-zonely-ui="bootstrap"] .developer-docs-category img { width: 1.6rem; height: 1.6rem; object-fit: contain; }
html[data-zonely-ui="bootstrap"] .developer-docs-topic { display: inline-block; font-weight: 600; margin-bottom: .9rem; }
html[data-zonely-ui="bootstrap"] .developer-docs-breadcrumb { display: inline-block; margin-bottom: .3rem; font-size: .9rem; }
html[data-zonely-ui="bootstrap"] :is(.developer-docs-byline,.developer-docs-support,.developer-docs-feedback) {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: .55rem .9rem;
}
html[data-zonely-ui="bootstrap"] .developer-docs-byline { margin-bottom: 1.4rem; color: var(--bs-secondary-color); font-size: .85rem; }
html[data-zonely-ui="bootstrap"] :is(.developer-docs-support,.developer-docs-feedback) {
    margin-top: 1.5rem;
    padding-top: .9rem;
    border-top: 1px solid var(--bs-border-color);
}
html[data-zonely-ui="bootstrap"] .developer-docs-feedback:not(:has(#help-vote)) { display: none; }
html[data-zonely-ui="bootstrap"] .developer-docs-feedback #help-vote { display: flex; gap: .35rem; }
html[data-zonely-ui="bootstrap"] .developer-docs-feedback #help-vote button[aria-pressed="true"] {
    opacity: 1;
    color: var(--bs-body-color);
    border-color: var(--bs-link-color);
    background: var(--developer-menu-current);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .developer-docs-feedback [data-help-vote-status] { color: var(--bs-secondary-color); }
html[data-zonely-ui="bootstrap"] .developer-docs-toc:not([hidden]) {
    position: sticky;
    top: 1rem;
    display: grid;
    gap: .4rem;
    padding-inline-start: .85rem;
    border-inline-start: 1px solid var(--bs-border-color);
    font-size: .85rem;
}
html[data-zonely-ui="bootstrap"] .developer-docs-toc a { color: var(--bs-secondary-color); overflow-wrap: anywhere; }
html[data-zonely-ui="bootstrap"] .developer-docs-toc a:is(:hover,:focus-visible) { color: var(--bs-link-color); }
html[data-zonely-ui="bootstrap"] .developer-docs-toc .is-subsection { padding-inline-start: .6rem; }
@media (max-width: 1000px) {
    html[data-zonely-ui="bootstrap"] .developer-docs-article-grid:has(.developer-docs-toc:not([hidden])) { grid-template-columns: minmax(11rem, 14rem) minmax(0, 1fr); }
    html[data-zonely-ui="bootstrap"] .developer-docs-toc:not([hidden]) { display: none; }
}
@media (max-width: 680px) {
    html[data-zonely-ui="bootstrap"] :is(.developer-docs-grid,.developer-docs-article-grid:has(.developer-docs-toc:not([hidden]))) { grid-template-columns: minmax(0,1fr); }
    html[data-zonely-ui="bootstrap"] .developer-docs-sidebar { position: static; padding: 0 0 .7rem; border: 0; border-bottom: 1px solid var(--bs-border-color); }
    html[data-zonely-ui="bootstrap"] .developer-docs-article-grid .developer-docs-sidebar { grid-row: 2; border: 0; border-top: 1px solid var(--bs-border-color); padding-top: 1rem; }
    html[data-zonely-ui="bootstrap"] .developer-docs-article-grid .developer-docs-content { grid-row: 1; }
    html[data-zonely-ui="bootstrap"] .developer-page--event .rg-layout { grid-template-columns: minmax(0,1fr); }
}

/* ==========================================================================
   AVATARS, STATUS, AND BADGES
   ========================================================================== */
.developer-page :is(.symbol,.gp-avatar-wrapper,.avatar-stack):has(> :is(.symbol-badge,.gp-online-status)) {
    position: relative;
    overflow: visible;
    isolation: isolate;
}
.developer-page :is(.symbol,.gp-avatar-wrapper,.avatar-stack) > :is(.symbol-badge,.gp-online-status) {
    position: absolute !important;
    inset: auto 0 0 auto !important;
    transform: none !important;
    margin: 0 !important;
    z-index: 2;
    border: 2px solid var(--bs-body-bg) !important;
    border-radius: 1rem;
}
.developer-page :is(.symbol-badge:empty,.gp-online-status) {
    width: .8rem !important;
    height: .8rem !important;
    background-color: var(--bs-success) !important;
}
html[data-zonely-ui="bootstrap"] .developer-page .developer-inbox-avatar {
    display: inline-block;
    inline-size: 2.75rem;
    block-size: 2.75rem;
    vertical-align: middle;
}
.developer-page .developer-inbox-avatar > .symbol-badge {
    display: grid;
    place-items: center;
    min-width: 1.1rem;
    min-height: 1.1rem;
    padding: .1rem .2rem;
    font-size: .65rem;
    color: var(--bs-body-color);
    background: var(--bs-tertiary-bg) !important;
}

/* Verification card layout */
html body #zonely_content:has(.developer-page--verify) {
    display: block !important;
    grid-template-columns: minmax(0, 1fr) !important;
    width: 100%;
    min-width: 0;
    margin-inline: auto;
    padding-block: 0 !important;
}
html body #zonely_content:has(.developer-page--verify) > :is(#zonely_aside, .zn-profile-aside) {
    display: none !important;
}
html body #zonely_content:has(.developer-page--verify) > :is(#zonely_wrapper, :has(.developer-page--verify)) {
    width: 100% !important;
    max-width: none !important;
    min-width: 0;
    grid-column: 1 / -1;
    margin-inline: auto !important;
}
html body #zonely_content .developer-page--verify {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    place-items: center !important;
    min-height: max(26rem, calc(100svh - 10rem));
    width: 100%;
    min-width: 0;
    padding: clamp(1rem, 4vw, 3rem) .75rem !important;
    box-sizing: border-box;
}
html body #zonely_content .developer-page--verify .developer-required-verification {
    width: min(100%, 28rem) !important;
    min-width: 0;
    margin-inline: auto !important;
    justify-self: center;
    box-sizing: border-box;
    overflow-wrap: anywhere;
}
html body #zonely_content .developer-page--verify button[type="submit"] { width: 100%; }

.developer-page .fr-box.developer-theme:not([data-zonely-custom-editor-ready]) :is(.fr-toolbar,.fr-wrapper) {
    border: 1px solid var(--bs-border-color);
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    box-shadow: none;
}
.developer-page .fr-box.developer-theme:not([data-zonely-custom-editor-ready]) .fr-toolbar {
    border-radius: var(--bs-border-radius) var(--bs-border-radius) 0 0;
    background: var(--bs-tertiary-bg);
}
.developer-page .fr-box.developer-theme:not([data-zonely-custom-editor-ready]) .fr-wrapper {
    border-top: 0;
    border-radius: 0 0 var(--bs-border-radius) var(--bs-border-radius);
}
.developer-page .fr-box.developer-theme :is(.fr-command,.fr-element) { color: var(--bs-body-color); }
.developer-page .fr-box.developer-theme .fr-command:is(:hover,:focus-visible,.fr-active) {
    background: var(--bs-secondary-bg);
}
@font-face {
    font-family: "Developer Editor Icons";
    src: url("/Files/Assets/plugins/global/fonts/line-awesome/la-solid-900.woff2") format("woff2");
    font-display: block;
}
.developer-theme .fr-command .fa::before {
    font: 1.1rem "Developer Editor Icons";
    color: var(--bs-body-color);
}
.developer-theme .fa-bold::before { content: "\f032"; }
.developer-theme .fa-italic::before { content: "\f033"; }
.developer-theme .fa-underline::before { content: "\f0cd"; }
.developer-theme .fa-list-ul::before { content: "\f0ca"; }
.developer-theme .fa-list-ol::before { content: "\f0cb"; }
.developer-theme .fa-link::before { content: "\f0c1"; }
.developer-theme .fa-undo::before { content: "\f0e2"; }
.developer-theme :is(.fa-repeat,.fa-redo)::before { content: "\f01e"; }
.developer-page .fr-box.developer-theme .fr-command::after { border-top-color: var(--bs-secondary-color); }
.ai-ed-shell,
.ai-ed-global-pop,
.ai-swal {
    --variant-bg: var(--bs-body-bg);
    --ed-radius: var(--bs-border-radius);
    --ed-text: var(--bs-body-color);
    --ed-muted: var(--bs-secondary-color);
    --ed-bar-bg: var(--bs-tertiary-bg);
    --ed-bar-text: var(--bs-body-color);
    --ed-bar-hover: var(--bs-secondary-bg);
    --ed-bar-active: var(--bs-primary-bg-subtle);
    --ed-bar-divider: var(--bs-border-color);
    --ed-pop-bg: var(--bs-body-bg);
    --ed-accent: var(--bs-primary);
}
.ai-ed-shell {
    border: 1px solid var(--bs-border-color);
    box-shadow: none;
    backdrop-filter: none !important;
}
.ai-ed-shell .ai-ed-bar {
    border: 1px solid var(--bs-border-color);
    box-shadow: none;
}
.ai-ed-shell .ai-ed-bar-wrap { z-index: 2 !important; }
.ai-ed-shell .ai-ed-b { width: 2.125rem; height: 2.125rem; }
.ai-ed-shell .ai-ed-b svg { width: 1rem; height: 1rem; }
.ai-ed-shell .ai-ed-b.is-on { color: var(--bs-primary-text-emphasis); }
.ai-ed-shell .ai-ed-b:focus-visible { outline: 2px solid var(--bs-primary); }
.ai-ed-global-pop { color: var(--bs-body-color); }
.ai-ed-shell :is(.fr-view, .ai-ed-bbcode-area),
.ai-swal :is(.swal2-title, .swal2-html-container),
.ai-editor-fullscreen-popup { color: var(--bs-body-color); }
.ai-ed-shell .fr-box .fr-code {
    background: var(--bs-tertiary-bg) !important;
    color: var(--bs-body-color) !important;
}
:is(.ai-ed-shell, .ai-ed-global-pop, .ai-swal) :is(input, textarea, select):not([type="color"])::placeholder {
    color: var(--bs-secondary-color);
    opacity: 1;
}
:is(.ai-ed-shell, .ai-ed-global-pop, .ai-swal) :is(input, textarea, select):focus-visible {
    outline: 2px solid var(--bs-primary);
    outline-offset: 1px;
}
:is(.ai-ed-shell, .ai-ed-global-pop, .ai-swal) :is(.ai-ed-img-url-btn, .ai-ed-link-submit, .ai-ed-vid-submit, .ai-ed-feature-btn, .ai-ed-swal-confirm) {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
}
.ai-ed-shell .ai-ed-inline-spoiler { text-shadow: 0 0 8px var(--bs-secondary-color); }
.ai-ed-global-pop .ai-ed-klipy-favorite { color: #fff; }
.ai-ed-global-pop .ai-ed-klipy-favorite.is-favorite { color: #ffd166; }
.ai-ed-dd-item:focus-visible,
.ai-ed-global-pop button:focus-visible { outline: 2px solid var(--bs-primary); outline-offset: -2px; }

html[data-zonely-ui="bootstrap"] :is(.developer-article-detail,.developer-suggestion-detail) {
    width: 100%;
    max-width: none;
}
.developer-article-detail .developer-reading-content,
.developer-suggestion-detail .zn-thread-message { overflow-wrap: anywhere; }
.developer-article-detail .developer-announcement-cover img { display: block; }
.developer-suggestion-detail .zn-thread-stream-body { min-width: 0; }
.zn-forum-category #sonistisareler_wrapper .zn-dt-toolbar { display: none; }
.zn-forum-category .developer-log-controls {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding: .85rem 1rem;
    margin: 0;
}
.zn-forum-category .developer-log-controls > * { width: auto; padding: 0; }
.zn-forum-category .developer-log-controls .pagination { margin: 0; }
.zn-forum-category .developer-log-controls select { min-width: 4rem; }
.zn-forum-category .zn-suggestion-meta {
    display: flex;
    flex-wrap: wrap;
    gap: .15rem .65rem;
    color: var(--bs-secondary-color);
    font-size: .8125rem;
    font-weight: 400;
}
.zn-forum-category :is(.zn-suggestion-metric, .zn-suggestion-votes, .zn-suggestion-votes span, .zn-suggestion-author) {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
}
.zn-forum-category :is(.zn-suggestion-metric,.zn-suggestion-votes) svg {
    width: .95rem;
    height: .95rem;
    color: var(--bs-secondary-color);
}
.zn-forum-category .zn-suggestion-votes { gap: .75rem; }
.zn-forum-category .zn-suggestion-author { flex-wrap: wrap; justify-content: end; }
.zn-forum-category .zn-suggestion-author img { width: 2rem; height: 2rem; border-radius: .35rem; object-fit: cover; }
.developer-forum-section-link { position: relative; background: var(--bs-tertiary-bg); }
.developer-forum-section-link .menu-icon { order: 2; }

#latest_supports .developer-support-avatar {
    width: 2.75rem;
    height: 2.75rem;
    position: relative;
    display: inline-block;
    overflow: visible;
    margin: 0 .65rem .35rem 0;
}
#latest_supports .developer-support-avatar .avatar-img {
    width: 100%;
    height: 100%;
    border-radius: .45rem;
    object-fit: cover;
}
#latest_supports .developer-support-avatar .symbol-badge {
    position: absolute;
    inset: auto -.35rem -.3rem auto;
    translate: none;
    transform: none;
    z-index: 2;
    font-size: .7rem;
    border: 2px solid var(--bs-body-bg);
}
.developer-support-is-ticket :is([data-developer-table-search],#supportAddForm) { display: none; }
html[data-zonely-ui="bootstrap"] .developer-page--livesupports [data-developer-table-search] > .card-header {
    background: var(--bs-body-bg);
}
.developer-page--livesupports [data-developer-table-search] > .table-responsive { border-radius: 0 0 var(--bs-border-radius) var(--bs-border-radius); }
.developer-page--livesupports #support_create:not(.show):not(.showing):not(.hiding) { transform: none; }
html[data-zonely-ui="bootstrap"] #drawer_supports_edit.developer-support-ticket {
    width: 100% !important;
    position: static !important;
    inset: auto !important;
    transform: none !important;
    z-index: auto !important;
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
}
html[data-zonely-ui="bootstrap"] #drawer_supports_edit.developer-support-ticket .support-drawer-card {
    height: auto !important;
    overflow: visible !important;
}
html[data-zonely-ui="bootstrap"] #drawer_supports_edit.developer-support-ticket .support-compose-footer {
    max-height: none !important;
    overflow: visible !important;
}
html[data-zonely-ui="bootstrap"] #drawer_supports_edit.developer-support-ticket :is(.support-compose-editor,.support-messages-scroll) {
    overflow: visible !important;
    max-height: none !important;
}
.developer-support-ticket .card-header, .developer-support-ticket .support-compose-footer { background: var(--bs-tertiary-bg); }
.developer-support-ticket .card-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .45rem;
}
.developer-support-ticket .support-meta-pill {
    padding: .3rem .65rem;
    font-size: .82rem;
    font-weight: 600;
    color: var(--bs-body-color);
    background: var(--bs-body-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-pill);
}
.developer-support-ticket .support-status-pill:has(.badge) { padding: 0; border: 0; }
.developer-support-ticket .support-status-pill .badge { border-radius: var(--bs-border-radius-pill); font-size: .82rem; }
html[data-zonely-ui="bootstrap"] :is(.developer-page--livesupports,.drawer[data-zonely-drawer="true"],.offcanvas) .badge-light-success {
    background: var(--bs-success-bg-subtle) !important;
    color: var(--bs-success-text-emphasis) !important;
}
html[data-zonely-ui="bootstrap"] :is(.developer-page--livesupports,.drawer[data-zonely-drawer="true"],.offcanvas) .badge-light-secondary {
    background: var(--bs-secondary-bg-subtle) !important;
    color: var(--bs-secondary-text-emphasis) !important;
}
html[data-zonely-ui="bootstrap"] :is(.developer-page--livesupports,.drawer[data-zonely-drawer="true"],.offcanvas) .badge-light-warning {
    background: var(--bs-warning-bg-subtle) !important;
    color: var(--bs-warning-text-emphasis) !important;
}
.developer-support-ticket .support-top-left { margin-bottom: .75rem; }
.developer-ticket-columns { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1rem; padding: 1rem; }
.developer-ticket-sidebar { align-self: start; }
.developer-ticket-sidebar .group { display: grid; gap: .6rem; }
.developer-ticket-sidebar .chips { display: flex; flex-wrap: wrap; gap: .45rem; }
.developer-ticket-sidebar .chips:empty,
.developer-ticket-sidebar .chips:not(:empty) + .developer-ticket-staff-empty { display: none; }
.developer-ticket-staff-empty { color: var(--bs-secondary-color); font-size: .85rem; }
.developer-ticket-sidebar .chips > * {
    padding: .45rem .65rem;
    border-radius: var(--bs-border-radius-pill);
    background: var(--bs-success-bg-subtle);
    color: var(--bs-success-text-emphasis);
    margin: 0 !important;
}
.developer-ticket-sidebar .chips > .d-inline-flex {
    padding: .35rem .55rem !important;
    gap: .4rem !important;
}
.developer-ticket-sidebar .chips img { width: 1.4rem; height: 1.4rem; border-radius: var(--bs-border-radius-sm); }
.developer-support-is-ticket #update-container > section > header .btn { color: var(--bs-body-color); }
@media (min-width: 992px) {
    .developer-ticket-columns { grid-template-columns: minmax(0, 1fr) minmax(12rem, 26%); }
}
.developer-support-ticket [data-zonely-element="message-text"] {
    overflow-wrap: anywhere;
    background: var(--bs-tertiary-bg) !important;
    color: var(--bs-body-color) !important;
}
.developer-support-ticket .support-meta-pill { padding: .25rem .55rem; border-radius: 50rem; }
.developer-support-ticket .badge-light-success { background: var(--bs-success-bg-subtle); color: var(--bs-success-text-emphasis); }
.developer-support-ticket .badge-light-secondary { background: var(--bs-secondary-bg-subtle); color: var(--bs-secondary-text-emphasis); }
@media (min-width: 992px) {
    html[data-zonely-ui="bootstrap"] .developer-suggestion-detail .zn-thread-post {
        grid-template-columns: minmax(9rem, 13rem) minmax(0, 1fr);
        align-items: start;
        gap: 1.25rem;
    }
}

.developer-giveaway-tabs .nav-link { border: 1px solid var(--bs-border-color); }
.developer-giveaway-tabs .nav-link.active { border-color: var(--bs-primary); }
.developer-closed-giveaway-card .developer-closed-giveaway-image { aspect-ratio: 16 / 9; }
@media (min-width: 768px) {
    .developer-closed-giveaway-card .developer-closed-giveaway-image { height: 100%; aspect-ratio: auto; }
}
#zeBettingsPage :is(.ze-bet-card,.ze-bet-team,.ze-bet-odd-chip) {
    background-color: var(--bs-tertiary-bg);
    color: var(--bs-body-color);
}
#zeBettingsModal [data-bet-side-btn].active {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
}
:is(#zeCratePreviewModal,#zeCrateOpenModal) .modal-header .btn-close {
    order: 2;
    margin-inline-start: auto;
    flex-shrink: 0;
}
.developer-punishment-nav a:hover, .developer-punishment-nav a[aria-current="page"] {
    background: var(--bs-tertiary-bg);
}
.developer-service-status .developer-service-header, .developer-service-status .developer-service-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
    flex-wrap: wrap;
}
.developer-status-timeline {
    display: grid;
    grid-template-columns: repeat(90, minmax(0, 1fr));
    gap: clamp(1px, .25vw, 4px);
    margin-block: .8rem;
}
.developer-status-timeline .status-dot {
    min-width: 0;
    height: 1.4rem;
    border-radius: .2rem;
    background: var(--bs-secondary-bg);
}
.developer-status-timeline [data-status="up"] { background: var(--bs-success); }
.developer-status-timeline [data-status="down"] { background: var(--bs-danger); }
.developer-service-status .developer-service-name { font-weight: 600; }
.developer-service-status .developer-service-footer { font-size: .875rem; color: var(--bs-secondary-color); }
.developer-page--status .zn-status-tooltip {
    display: none;
    position: fixed;
    z-index: 1080;
    padding: .4rem .6rem;
    border-radius: .35rem;
    background: var(--bs-emphasis-color);
    color: var(--bs-body-bg);
    white-space: pre-line;
    pointer-events: none;
}
.developer-page--status .zn-status-tooltip.is-visible { display: block; }
body:has(:is(.developer-page--web-join,.developer-page--banned,.developer-page--page-error)) :is(#zonely_header,#footer) { display: none !important; }
body:has(:is(.developer-page--web-join,.developer-page--banned,.developer-page--page-error)) #zonely_content {
    width: 100%;
    max-width: none;
    padding: 0;
    margin: 0;
}
.developer-error-layout { display: grid; place-items: center; min-height: 100dvh; padding-inline: 1rem; }
#developer-banned-language-menu .footer-language-trigger {
    min-height: 2.5rem;
    color: var(--bs-body-color, CanvasText);
}
#sononeriler .avatar-stack { width: 2.5rem; height: 2.5rem; flex-basis: 2.5rem; }
#sononeriler .symbol-badge { font-size: .65rem; line-height: 1; padding: .15rem .25rem; }
#sononeriler [data-title] { overflow-wrap: anywhere; }
#sononeriler [title] { display: inline-flex; align-items: center; gap: .25rem; }
#sononeriler svg { flex: none; stroke-width: 1.75; }
#sononeriler [hidden] { display: none !important; }
.developer-page .developer-split-panel { display: grid; gap: 1rem; align-items: start; }
.developer-split-panel > *, .developer-workspace-tabs > * { min-width: 0; }
.developer-page .developer-split-panel > :is(.card-header,.zn-current-session,.zn-mail-required-head) {
    align-self: start;
    align-items: start;
    flex-direction: column;
    gap: .75rem;
    padding: 1.25rem;
}
@media (min-width: 992px) {
    html[data-zonely-ui="bootstrap"] .developer-page .developer-split-panel { grid-template-columns: minmax(12rem,1fr) minmax(0,2.7fr); }
    .developer-page .developer-workspace-tabs { display: grid; grid-template-columns: minmax(12rem,1fr) minmax(0,4fr); gap: 1rem; }
    .developer-workspace-tabs > :not(.cf-tabs,.tab-content) { grid-column: 1 / -1; }
    .developer-workspace-tabs > .cf-tabs { flex-direction: column; align-self: start; border-bottom: 0; }
}
/* ==========================================================================
   MODULE CARDS AND EMPTY STATES
   ========================================================================== */
.developer-page .developer-activity-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,18rem),1fr)); gap: 1rem; }
.developer-activity-grid > * { min-width: 0; width: auto !important; margin: 0; }
.developer-activity-grid > :is(.alert,.col-12:only-child,[role="status"]) { grid-column: 1 / -1; }
html[data-zonely-ui="bootstrap"] .developer-page .developer-game-ranking { grid-template-columns: minmax(0,.8fr) minmax(0,2fr); }
@media (max-width: 767.98px) {
    html[data-zonely-ui="bootstrap"] .developer-page .developer-game-ranking { grid-template-columns: minmax(0,1fr); }
    .developer-game-ranking > .rg-game-card { grid-row: 1; }
}
@media (min-width: 992px) {
    .developer-tournaments:has(> .ze-table-card) { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 1rem; align-items: start; }
    .developer-tournaments > .ze-hero-card { grid-column: 1 / -1; }
}
#sononeriler .avatar-stack { display: grid; place-items: center; border-radius: var(--bs-border-radius); background: var(--bs-tertiary-bg); }
#sononeriler .avatar-stack img { position: absolute; inset: 0; }
#sononeriler [data-initial] { font-weight: 650; }
.developer-page .developer-message-panel { max-width: 38rem; margin-inline: auto; gap: .75rem; padding: clamp(1rem, 3vw, 2.5rem); }
.developer-page--polls [data-polls-list], .developer-page--linked-accounts .card-body:has(> .zn-linked-account) {
    display: grid; grid-template-columns: repeat(auto-fit,minmax(min(100%,21rem),1fr)); gap: 1rem;
}
html[data-zonely-ui="bootstrap"] .developer-page--linked-accounts .zn-linked-account {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem; background: var(--bs-tertiary-bg); border-radius: var(--bs-border-radius);
}
.developer-page--linked-accounts [data-linked-accounts] { width: 100%; max-width: none; padding: 0 !important; }
.developer-page--linked-accounts [data-linked-accounts] > .card { border: 0; background: transparent; }
html[data-zonely-ui="bootstrap"] .developer-page--linked-accounts [data-linked-accounts] .card-header {
    padding: 0 0 1rem; border: 0; background: transparent;
}
html[data-zonely-ui="bootstrap"] .developer-page--linked-accounts [data-linked-accounts] .card-title {
    font-size: clamp(1.45rem,2.5vw,2rem);
}
html[data-zonely-ui="bootstrap"] .developer-page--linked-accounts [data-linked-provider] .card-footer {
    background: var(--bs-body-bg);
}
.developer-page--linked-accounts .developer-linked-account-icon { display: none; }
.developer-page--linked-accounts .developer-linked-account-name { display: block; color: var(--bs-secondary-color); overflow-wrap: anywhere; }
.developer-page--linked-accounts [data-linked-connect] {
    --bs-btn-bg: var(--bs-body-bg);
    --bs-btn-color: var(--bs-body-color);
    --bs-btn-hover-bg: var(--bs-secondary-bg);
    --bs-btn-hover-color: var(--bs-emphasis-color);
    --bs-btn-border-color: var(--bs-border-color);
    --bs-btn-hover-border-color: var(--bs-border-color);
}
.developer-page--season-pass .season-pass-picker { width: 100%; }

html[data-zonely-ui="bootstrap"] #zonely_content:has(> #zonely_aside) {
    grid-template-columns: minmax(11rem, 13rem) minmax(0,1fr);
    gap: clamp(1rem,3vw,2.5rem);
}
html[data-zonely-ui="bootstrap"] #zonely_aside { width: auto; min-width: 0; margin-top: 0; }
html[data-zonely-ui="bootstrap"] #zonely_aside_wordspace {
    padding: .85rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-lg);
    background: var(--bs-body-bg);
}
.developer-account-group + .developer-account-group { margin-top: 1.2rem; }
.developer-account-group:empty { display: none; }
.developer-account-label { margin: 0 0 .4rem; padding-inline: .75rem; font-size: .85rem; font-weight: 650; color: var(--bs-secondary-color); }
.developer-account-links { gap: .15rem; }
.developer-account-links :is(.nav-link,.menu-link) {
    display: block;
    width: 100%;
    padding: .45rem .75rem !important;
    border: 0;
    border-radius: var(--bs-border-radius);
    text-align: start;
    color: var(--bs-body-color);
}
.developer-account-links :is(.nav-link,.menu-link):is(:hover,:focus-visible) { background: var(--bs-tertiary-bg); }
.developer-account-links :is(.nav-link,.menu-link)[aria-current="page"] {
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    font-weight: 650;
}
html[data-zonely-ui="bootstrap"] .developer-page .developer-settings {
    width: 100%; max-width: none; border: 0; background: transparent;
}
.developer-settings-heading { margin-bottom: 1.1rem; }
.developer-settings-heading h1 { color: var(--bs-body-color) !important; font-size: clamp(1.45rem,2.5vw,2rem); }
html[data-zonely-ui="bootstrap"] .developer-page .developer-settings > .card-body {
    border: 0; border-radius: var(--bs-border-radius-lg); padding: clamp(1rem,3vw,2rem) !important;
}
.developer-settings > .card-body, .developer-form-surface { background: var(--bs-tertiary-bg); }
html[data-zonely-ui="bootstrap"] .zn-credit-load-page #creditSubmitFooter { border-top: 0; }
.developer-settings :is(.form-control,.form-select) { font-size: 1rem; }
html[data-zonely-ui="bootstrap"] .developer-page .gp-record-tabs { gap: .25rem .4rem; }
html[data-zonely-ui="bootstrap"] .developer-page .gp-record-tabs .gp-record-tab { margin: 0 0 -1px; background: transparent; border-color: transparent; padding: .55rem .75rem; }
html[data-zonely-ui="bootstrap"] .developer-page .gp-record-tabs .gp-record-tab.active { border-color: var(--bs-border-color) var(--bs-border-color) var(--bs-body-bg); color: var(--bs-body-color); font-weight: 650; }
html[data-zonely-ui="bootstrap"] .developer-page .gp-record-panels { border: 0; padding-inline: 0; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .developer-game-row { display: grid; grid-template-columns: minmax(5.5rem,32%) minmax(0,1fr); min-height: 6.25rem; cursor: pointer; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .developer-game-row .zn-game-media img { aspect-ratio: auto; height: 100%; min-height: 6.25rem; }
html[data-zonely-ui="bootstrap"] .developer-games-grid .developer-game-row .zn-game-overlay { position: static; background: none; color: var(--bs-body-color); }
html[data-zonely-ui="bootstrap"] .developer-games-grid .developer-game-row:hover { background: var(--bs-tertiary-bg); }
@media (max-width: 991.98px) {
    html[data-zonely-ui="bootstrap"] #zonely_content:has(> #zonely_aside) { grid-template-columns: minmax(0,1fr); gap: 1rem; }
    html[data-zonely-ui="bootstrap"] #zonely_aside_wordspace { margin-top: .5rem; }
    .developer-account-links { flex-direction: row !important; }
}
#developer-game-title:focus { outline: none; }

.developer-page--punishments :has(> .zn-punishment-table-card) { min-width: 0; }
.developer-page--punishments .nav-link { color: var(--bs-body-color); background: var(--bs-tertiary-bg); }
.zn-punishment-user { display: flex; align-items: center; gap: .65rem; }
.zn-punishment-user img { display: block; }
.zn-punishment-user .zn-punishment-id {
    position: absolute;
    inset-inline-end: -.2rem;
    inset-block-end: -.15rem;
    z-index: 2;
    padding: .12rem .3rem;
    border: 1px solid var(--bs-body-bg);
    font-size: .625rem;
}
.developer-page--punishments:has([data-punishment-category="bans"]) a[href="/punishments/bans"],
.developer-page--punishments:has([data-punishment-category="mutes"]) a[href="/punishments/mutes"],
.developer-page--punishments:has([data-punishment-category="warnings"]) a[href="/punishments/warnings"] {
    color: var(--bs-emphasis-color); box-shadow: inset 0 -2px var(--bs-link-color);
}
.developer-page .developer-staff-card .avatar-stack { width: 3rem; height: 3rem; }
.developer-staff-card header > div:last-child { min-width: 0; overflow-wrap: anywhere; }
.developer-staff-name { font-weight: 650; }
.developer-staff-role { color: var(--bs-secondary-color); }
.developer-staff-stat-label { display: flex; align-items: center; gap: .4rem; color: var(--bs-secondary-color); }
.developer-staff-stat-value { font-size: 1.125rem; font-weight: 650; }
.developer-staff-actions { margin-top: 1rem; }
.developer-staff-page:has(.developer-staff-card) .developer-team-empty { display: none; }
.zn-video-card .zn-video-play {
    position: absolute; inset: 50% auto auto 50%; transform: translate(-50%,-50%);
    display: grid; place-items: center; width: 3rem; height: 3rem;
    background: var(--bs-body-bg); color: var(--bs-emphasis-color); border-radius: 50%;
}
.zn-video-card .zn-video-index {
    position: absolute; inset: auto .75rem .75rem auto; border-radius: var(--bs-border-radius);
    padding: .25rem .5rem; background: var(--bs-body-bg); color: var(--bs-body-color);
}

html[data-zonely-ui="bootstrap"] .developer-page .developer-giveaway-entry {
    display: grid; grid-template-columns: minmax(0,1fr);
    color: var(--bs-body-color);
}
.developer-giveaway-entry .zn-giveaway-media img { width: 100%; height: 100%; max-height: 13rem; object-fit: cover; display: block; }
.developer-giveaway-meta .developer-giveaway-status {
    display: inline-flex; gap: .35rem; align-items: center; padding: .25rem .5rem;
    border-radius: var(--bs-border-radius); background: var(--bs-tertiary-bg); color: var(--bs-body-color); font-size: .875rem;
}
.developer-giveaway-entry:hover { background: var(--bs-tertiary-bg); }
.zn-fork-card .zn-fork-media img { display: block; width: 100%; aspect-ratio: 16/7; object-fit: cover; }
.zn-fork-download-count { display: inline-flex; align-items: center; gap: .35rem; }
@media (min-width: 768px) {
    html[data-zonely-ui="bootstrap"] .developer-page .developer-giveaway-entry { grid-template-columns: minmax(8rem,32%) minmax(0,1fr); }
    .developer-giveaway-entry .zn-giveaway-media img { max-height: none; }
}

/* ==========================================================================
   REWARD GAME STAGE
   ========================================================================== */
.developer-game-ranking { align-items: start; }
.developer-game-ranking .rg-toolbar { flex-wrap: nowrap !important; }
.developer-game-ranking .rg-toolbar .form-select { min-width: 0; flex: 1; }
.developer-game-ranking .rg-balance { white-space: nowrap; font-variant-numeric: tabular-nums; }
.developer-game-ranking .rg-empty { margin-top: .9rem; color: var(--bs-secondary-color); }
.developer-game-ranking .rg-stage { display: grid; justify-items: center; padding: clamp(1rem,4vw,2rem) .25rem; }
.developer-game-ranking .rg-wheel-wrap { position: relative; width: min(100%,19rem); aspect-ratio: 1; }
.developer-game-ranking .rg-wheel, .developer-game-ranking .rg-wheel > svg { display: block; width: 100%; height: 100%; }
.developer-game-ranking .rg-wheel { transition: transform 1.4s cubic-bezier(.15,.8,.2,1); }
.developer-game-ranking .rg-wheel-pointer {
    position: absolute; top: -.2rem; left: calc(50% - .6rem); width: 1.2rem; height: 1.3rem;
    background: var(--bs-emphasis-color); clip-path: polygon(0 0,100% 0,50% 100%); z-index: 1;
}
.developer-game-ranking .rg-wheel-hub {
    position: absolute; inset: 50% auto auto 50%; transform: translate(-50%,-50%);
    display: grid; place-items: center; width: 3.6rem; aspect-ratio: 1; border-radius: 50%;
    background: var(--bs-body-bg); color: var(--bs-emphasis-color); font-size: .75rem; font-weight: 650;
}
.developer-game-ranking .rg-picks { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); width: min(100%,27rem); gap: .6rem; }
.developer-game-ranking .rg-picks button {
    display: grid; place-items: center; align-content: center; gap: .3rem; aspect-ratio: .8;
    border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius);
    color: var(--bs-body-color); background: var(--bs-tertiary-bg);
}
.developer-game-ranking .rg-picks button:is(:hover:not(:disabled),.is-revealed) { border-color: var(--bs-link-color); }
.developer-game-ranking .rg-picks svg { width: 1.25rem; height: 1.25rem; }
.developer-game-ranking .rg-controls { text-align: center; }
.developer-game-ranking .rg-controls p { margin-block: .6rem; }
.developer-game-ranking .rg-prizes ul { list-style: none; padding: 0; margin: .75rem 0 0; }
.developer-game-ranking .rg-prizes li { display: flex; justify-content: space-between; gap: .5rem; }
.developer-game-ranking [hidden] { display: none !important; }
@media (prefers-reduced-motion: reduce) {
    .developer-game-ranking .rg-wheel { transition: none; }
}

/* ==========================================================================
   GAME PANELS AND INTERACTIONS
   ========================================================================== */
html[data-zonely-theme="Default"] .ze-crate-reel-window {
    position: relative; overflow: hidden; min-height: 8rem; border-radius: var(--bs-border-radius);
    background: var(--bs-tertiary-bg);
}
html[data-zonely-theme="Default"] .ze-crate-reel-strip { display: flex; width: max-content; gap: .65rem; padding-block: .75rem; }
html[data-zonely-theme="Default"] .ze-crate-reel-item {
    display: grid; flex: 0 0 8rem; width: 8rem; gap: .25rem; place-items: center; padding: .55rem;
    border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius);
    background: var(--bs-body-bg); text-align: center; overflow-wrap: anywhere;
}
html[data-zonely-theme="Default"] .ze-crate-reel-item:is(.is-selected,.is-winning) { border-color: var(--ze-reward-accent,var(--bs-link-color)); }
html[data-zonely-theme="Default"] .ze-crate-reel-media { display: grid; place-items: center; width: 3rem; height: 3rem; }
html[data-zonely-theme="Default"] .ze-crate-reel-media :is(img,svg) { max-width: 100%; max-height: 100%; object-fit: contain; }
html[data-zonely-theme="Default"] .ze-crate-reel-pointer {
    position: absolute; inset: 0 auto 0 50%; width: 2px; transform: translateX(-50%);
    background: var(--bs-link-color); pointer-events: none;
}
html[data-zonely-theme="Default"] .ze-scratch-board { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: .65rem; }
html[data-zonely-theme="Default"] .ze-scratch-cell {
    position: relative; min-width: 0; min-height: 5.5rem; text-align: center; overflow: hidden;
    background: var(--bs-tertiary-bg); border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius);
}
html[data-zonely-theme="Default"] .ze-scratch-cell-canvas { position: absolute; inset: 0; width: 100%; height: 100%; touch-action: none; }
html[data-zonely-theme="Default"] .ze-scratch-cell.is-revealed .ze-scratch-cell-canvas { pointer-events: none; }
html[data-zonely-theme="Default"] .zn-daily-stage {
    display: grid; justify-items: center; padding: 1.25rem; background: var(--bs-tertiary-bg);
    border-radius: var(--bs-border-radius); text-align: center;
}
html[data-zonely-theme="Default"] #chestIcon { max-width: 9rem; object-fit: contain; }
html[data-zonely-theme="Default"] .ze-mbox-board { display: grid; gap: .6rem; }
html[data-zonely-theme="Default"] .ze-mbox-cell {
    display: grid; place-items: center; min-width: 0; min-height: 5.5rem; padding: .35rem;
    border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius);
    background: var(--bs-tertiary-bg); color: var(--bs-body-color); overflow-wrap: anywhere;
}
html[data-zonely-theme="Default"] .ze-mbox-cell:is(:hover:not(:disabled),.is-revealed) { border-color: var(--bs-link-color); }
html[data-zonely-theme="Default"] .ze-mbox-cell-title { color: var(--bs-emphasis-color) !important; font-weight: 650; }
html[data-zonely-theme="Default"] .ze-mbox-cell-subtitle { color: var(--bs-secondary-color); font-size: .875rem; }
html[data-zonely-theme="Default"] .ze-mbox-icon {
    width: 1.2rem; aspect-ratio: 1; border: 1px solid currentColor; border-radius: .2rem;
    background: linear-gradient(transparent 31%,currentColor 32% 38%,transparent 39%); color: var(--bs-secondary-color);
}
@media (max-width: 575.98px) {
    html[data-zonely-theme="Default"] .ze-scratch-board { grid-template-columns: repeat(2,minmax(0,1fr)); }
    html[data-zonely-theme="Default"] .ze-mbox-board { grid-template-columns: repeat(2,minmax(0,1fr)) !important; }
}

.developer-page--broadcasts-view .broadcast-bootstrap-page { width: 100%; }
.developer-page .developer-news-columns > * { min-width: 0; }
.developer-page .developer-related-announcements-grid { display: grid; gap: .85rem; }
.developer-page .developer-related-announcement-media img { display: block; width: 100%; aspect-ratio: 16/7; object-fit: cover; }
.developer-page .developer-related-announcement-card:hover { background: var(--bs-tertiary-bg); }
@media (min-width: 992px) {
    .developer-page .developer-news-columns:has(.developer-related-announcements) { display: grid; grid-template-columns: minmax(0,2.5fr) minmax(14rem,1fr); }
    .developer-page .developer-news-columns:has(.developer-related-announcements) > * { padding: 0; margin: 0; }
    .developer-page .developer-news-columns:has(.developer-related-announcements) { margin: 0; gap: var(--bs-gutter-x); }
}

.developer-video-dialog {
    width: min(calc(100% - 2rem), 62rem); padding: 0; background: var(--bs-body-bg);
    color: var(--bs-body-color); border: 1px solid var(--bs-border-color); border-radius: var(--bs-border-radius-lg);
}
.developer-video-dialog::backdrop { background: rgba(0,0,0,.72); }
.developer-video-dialog :is(iframe, video) { width: 100%; aspect-ratio: 16/9; max-height: 75dvh; border: 0; display: block; background: #000; }

html[data-zonely-ui="bootstrap"] #zonely_content .zonely-product-page.developer-auction-detail {
    width: min(100%, 66rem); margin-inline: auto;
}
html[data-zonely-ui="bootstrap"] #zonely_content .developer-auction-detail .developer-shop-product-details {
    align-self: start;
}
html[data-zonely-ui="bootstrap"] #zonely_content .developer-auction-detail .zonely-shop-product-overview {
    min-height: 0; height: auto; align-self: start; grid-template-columns: minmax(4rem,7rem) minmax(0,1fr);
}
html[data-zonely-ui="bootstrap"] #zonely_content .developer-auction-detail .zonely-shop-product-media { min-height: 5.5rem; }
.developer-page .campaign-showcase-row > * { position: relative; }
.developer-page .campaign-showcase-row .symbol { height: 100%; }
.developer-page .campaign-discount-badge { position: absolute; z-index: 1; inset: .75rem auto auto 1.25rem; }
.developer-page .campaign-product-card .overlay { background: var(--bs-tertiary-bg); }
.developer-page .campaign-product-card .overlay-layer { display: flex; flex-wrap: wrap; gap: .45rem; padding: .55rem; background: transparent !important; }
.developer-page .campaign-product-card .zl-shop-card-content { display: grid; gap: .35rem; text-align: start !important; }
.developer-page .campaign-product-card .zl-shop-card-content > span { padding: 0 !important; color: var(--bs-secondary-color); }
.developer-page .campaign-product-card .rating { display: inline-flex; align-items: center; gap: .15rem; }
.developer-page .campaign-product-card .rating svg { width: 1rem; height: 1rem; }
.developer-page .campaign-product-card .rating-label.checked { color: var(--bs-warning-text-emphasis); }
.developer-page .campaign-product-card .card-body { position: relative; }
.developer-page .campaign-card-image { max-width: min(100%, 9rem); max-height: 8rem; object-fit: contain; }
.developer-campaign-clock { font-variant-numeric: tabular-nums; }
.developer-page .zn-product-license-media :is(.overlay,.zn-product-license-image) { min-height: 0; }
.developer-page .zn-product-actions { padding-inline: var(--developer-page-gutter); padding-bottom: var(--developer-page-gutter); }

.developer-order-status .badge {
    font-size: .8rem !important; line-height: 1.3; margin: .15rem 0 !important; white-space: normal;
    background: var(--bs-tertiary-bg); color: var(--bs-body-color) !important;
}
.developer-page .zn-product-actions > .btn {
    display: inline-flex; align-items: center; gap: .35rem; margin: 0 !important;
}
.developer-page .zn-product-actions svg { width: 1rem; height: 1rem; }

.developer-market-card { overflow: hidden; }
.developer-market-media {
    display: grid; place-items: center; min-height: 9rem; padding: 1rem;
    background: var(--bs-tertiary-bg);
}
.developer-market-media > .overlay-wrapper { padding: 0 !important; }
.developer-market-media img:not(.auto-blur-glow) { width: auto; max-width: 100%; max-height: 7rem; object-fit: contain; }
.developer-market-media [hidden] { display: none !important; }
.developer-market-fallback { color: var(--bs-secondary-color); }
.developer-market-fallback svg { width: 2.25rem; height: 2.25rem; }
.developer-market-card footer .addToCartButton { position: static; }
.developer-market-card footer .addToCartButton svg { width: 1rem; height: 1rem; }
.developer-market-card footer .btn { margin: 0 !important; padding: .45rem .75rem !important; font-size: .875rem !important; }
.developer-market-price .ribbon-label { width: auto !important; }
.developer-market-price .zl-shop-price-old { color: var(--bs-secondary-color) !important; }
.developer-order-entry {
    display: grid; grid-template-columns: minmax(0,1fr); gap: .8rem; padding: 1rem;
    background: var(--bs-body-bg);
}
.developer-order-identity { display: grid; grid-template-columns: 2.75rem minmax(0,1fr); gap: .75rem; align-items: center; }
.developer-order-identity .zn-product-license-img { display: block; width: 2.75rem; height: 2.75rem; object-fit: contain; }
.developer-order-identity h2 { overflow-wrap: anywhere; }
.developer-order-thumbnail { display: grid; place-items: center; width: 2.75rem; height: 2.75rem; border-radius: var(--bs-border-radius); background: var(--bs-tertiary-bg); }
.developer-order-description { min-width: 0; overflow-wrap: anywhere; }
.developer-order-entry .zn-product-actions { display: flex; flex-wrap: wrap; gap: .4rem; padding: 0; }
.developer-order-entry .zn-product-actions .btn { --bs-btn-color: var(--bs-body-color); }
@media (min-width: 1200px) {
    .developer-order-entry { grid-template-columns: minmax(11rem,1fr) minmax(0,1fr) minmax(10rem,.7fr); align-items: center; }
    .developer-order-entry .zn-product-actions { justify-content: flex-end; }
}

.developer-page [data-developer-icon="arrow-right-circle"]::before { content: "\f134"; }
.developer-page [data-developer-icon="award"]::before { content: "\f154"; }
.developer-page [data-developer-icon="box-arrow-in-right"]::before { content: "\f1be"; }
.developer-page [data-developer-icon="box-seam"]::before { content: "\f1c7"; }
.developer-page [data-developer-icon="chat"]::before { content: "\f268"; }
.developer-page [data-developer-icon="chat-square"]::before { content: "\f265"; }
.developer-page [data-developer-icon="check2"]::before { content: "\f272"; }
.developer-page [data-developer-icon="chevron-right"]::before { content: "\f285"; }
.developer-page [data-developer-icon="credit-card"]::before { content: "\f2dc"; }
.developer-page [data-developer-icon="hand-thumbs-down"]::before { content: "\f405"; }
.developer-page [data-developer-icon="hand-thumbs-up"]::before { content: "\f407"; }
.developer-page [data-developer-icon="heart"]::before { content: "\f417"; }
.developer-page [data-developer-icon="info-circle"]::before { content: "\f431"; }
.developer-page [data-developer-icon="key"]::before { content: "\f44f"; }
.developer-page [data-developer-icon="lock"]::before { content: "\f47b"; }
.developer-page [data-developer-icon="pencil-square"]::before { content: "\f4ca"; }
.developer-page [data-developer-icon="people"]::before { content: "\f4d0"; }
.developer-page [data-developer-icon="person"]::before { content: "\f4e1"; }
.developer-page [data-developer-icon="play"]::before { content: "\f4f5"; }
.developer-page [data-developer-icon="search"]::before { content: "\f52a"; }
.developer-page [data-developer-icon="terminal"]::before { content: "\f5c3"; }
.developer-page [data-developer-icon="trash"]::before { content: "\f5de"; }
.developer-page [data-developer-icon="x-lg"]::before { content: "\f659"; }
/* SHARED COMPONENT PALETTE START */
/* THEME PALETTE
   These are the Default fallbacks. A derived theme can redefine these variables
   in its light and dark body rules. Place overrides after this shared block.
   SURFACE is the base for inputs, menus, tables and floating panels.
   RAISED is the secondary surface for headers and grouped controls.
   HOVER is a temporary highlight. SELECTED and SELECTED-INK style active items.
   BORDER separates controls. ACCENT handles focus, and INK and MUTED style text.
   Set these on body so dialogs, tooltips and detached menus inherit them too.
   For a full reskin, also set Bootstrap's body, secondary and tertiary
   backgrounds and their RGB variants on the theme root in both color modes.
   Bootstrap utilities read the RGB values directly. Keep the two forms in sync. */
html[data-zonely-ui="bootstrap"] body {
    --component-surface: var(--bs-body-bg);
    --component-raised: var(--bs-tertiary-bg);
    --component-hover: var(--bs-secondary-bg);
    --component-selected: var(--bs-primary-bg-subtle);
    --component-selected-ink: var(--bs-primary-text-emphasis);
    --component-border: var(--bs-border-color);
    --component-accent: var(--bs-link-color);
    --component-ink: var(--bs-body-color);
    --component-muted: var(--bs-secondary-color);
    --developer-menu-hover: var(--component-hover);
    --developer-menu-current: var(--component-selected);
}

/* ACCOUNT MENUS AND COLLAPSE CONTROLS */
html[data-zonely-ui="bootstrap"] body :is(#zonely_aside_wordspace, .developer-account-toggle) {
    background-color: var(--component-surface);
    color: var(--component-ink);
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body :is(.developer-account-toggle[aria-expanded="true"], .zn-profile-aside [aria-current="page"], .zn-profile-aside .menu-link.active) {
    background-color: var(--component-selected);
    color: var(--component-selected-ink);
}

html[data-zonely-ui="bootstrap"] body .developer-account-toggle:is(:hover, :focus-visible) {
    background-color: var(--component-hover);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body .zn-navbar .nav-profile {
    background-color: var(--component-raised);
    color: var(--component-ink);
    border-color: var(--component-border);
}

@media (max-width: 1199.98px) {
    html[data-zonely-ui="bootstrap"] body #mobileNavbarMenu {
        --bs-offcanvas-bg: var(--component-surface);
        --bs-offcanvas-color: var(--component-ink);
        --bs-offcanvas-border-color: var(--component-border);
        background-color: var(--component-surface);
    }

    html[data-zonely-ui="bootstrap"] body #mobileNavbarMenu .offcanvas-header {
        background: var(--component-raised);
        border-color: var(--component-border);
    }

    html[data-zonely-ui="bootstrap"] body #mobileNavbarMenu .zn-nav-link[aria-current="page"] {
        background-color: var(--component-selected);
        color: var(--component-selected-ink);
    }
}

/* DATATABLES AND PAGINATION */
html[data-zonely-ui="bootstrap"] body :is(.zn-dt, .dataTables_wrapper, .dt-container) {
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-dt, .dataTables_wrapper, .dt-container) .table {
    --bs-table-bg: var(--component-surface);
    --bs-table-color: var(--component-ink);
    --bs-table-border-color: var(--component-border);
    --bs-table-striped-bg: var(--component-raised);
    --bs-table-hover-bg: var(--component-hover);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-dt, .dataTables_wrapper, .dt-container) .table thead th {
    --bs-table-bg: var(--component-raised);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-dt, .dataTables_wrapper, .dt-container) :is(.zn-dt-footer, .zn-dt-toolbar, .form-control, .form-select) {
    background-color: var(--component-surface);
    color: var(--component-ink);
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-dt, .dataTables_wrapper, .dt-container) .pagination {
    --bs-pagination-bg: var(--component-surface);
    --bs-pagination-color: var(--component-ink);
    --bs-pagination-border-color: var(--component-border);
    --bs-pagination-hover-bg: var(--component-hover);
    --bs-pagination-hover-color: var(--component-ink);
    --bs-pagination-hover-border-color: var(--component-border);
    --bs-pagination-active-bg: var(--component-selected);
    --bs-pagination-active-color: var(--component-selected-ink);
    --bs-pagination-active-border-color: var(--component-border);
    --bs-pagination-disabled-bg: var(--component-raised);
    --bs-pagination-disabled-color: var(--component-muted);
    --bs-pagination-disabled-border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-dt, .dataTables_wrapper, .dt-container) .badge:is(.text-bg-secondary, .text-bg-warning, .text-bg-success, .text-bg-danger, .text-bg-info) {
    background: color-mix(in srgb, var(--table-status-bg) 72%, var(--component-surface)) !important;
    color: var(--table-status-ink) !important;
}

html[data-zonely-ui="bootstrap"] body .badge.text-bg-secondary { --table-status-bg: var(--component-selected); --table-status-ink: var(--component-selected-ink); }
html[data-zonely-ui="bootstrap"] body .badge.text-bg-warning { --table-status-bg: var(--bs-warning-bg-subtle); --table-status-ink: var(--bs-warning-text-emphasis); }
html[data-zonely-ui="bootstrap"] body .badge.text-bg-success { --table-status-bg: var(--bs-success-bg-subtle); --table-status-ink: var(--bs-success-text-emphasis); }
html[data-zonely-ui="bootstrap"] body .badge.text-bg-danger { --table-status-bg: var(--bs-danger-bg-subtle); --table-status-ink: var(--bs-danger-text-emphasis); }
html[data-zonely-ui="bootstrap"] body .badge.text-bg-info { --table-status-bg: var(--bs-info-bg-subtle); --table-status-ink: var(--bs-info-text-emphasis); }

/* FROALA EDITOR, TOOLBAR, AND DETACHED POPOVERS */
html[data-zonely-ui="bootstrap"] body :is(.ai-ed-shell, .ai-ed-global-pop, .ai-swal) {
    --variant-bg: var(--component-surface);
    --ed-text: var(--component-ink);
    --ed-muted: var(--component-muted);
    --ed-bar-bg: var(--component-raised);
    --ed-bar-text: var(--component-ink);
    --ed-bar-hover: var(--component-hover);
    --ed-bar-active: var(--component-selected);
    --ed-bar-divider: var(--component-border);
    --ed-pop-bg: var(--component-surface);
    --ed-accent: var(--component-accent);
}

html[data-zonely-ui="bootstrap"] body .ai-ed-shell,
html[data-zonely-ui="bootstrap"] body .ai-ed-shell .ai-ed-bar {
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body .developer-page .fr-box.developer-theme:not([data-zonely-custom-editor-ready]) :is(.fr-toolbar, .fr-wrapper) {
    background: var(--component-surface);
    border-color: var(--component-border);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body .developer-page .fr-box.developer-theme:not([data-zonely-custom-editor-ready]) .fr-toolbar,
html[data-zonely-ui="bootstrap"] body .ai-ed-shell .fr-box .fr-code {
    background: var(--component-raised) !important;
}

html[data-zonely-ui="bootstrap"] body .ai-ed-shell .ai-ed-b.is-on {
    color: var(--component-selected-ink);
}

html[data-zonely-ui="bootstrap"] body :is(.ai-ed-shell, .ai-ed-global-pop, .ai-swal) :is(input, textarea, select):not([type="color"]) {
    background-color: var(--component-surface);
    color: var(--component-ink);
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body :is(.ai-ed-shell, .ai-ed-global-pop, .ai-swal) :is(button, input, textarea, select):focus-visible {
    outline-color: var(--component-accent);
}

/* SELECT MENUS, DRAWERS, AND FEEDBACK */
html[data-zonely-ui="bootstrap"] body :is(.select2-selection, .select2-dropdown, .select2-search__field, .swal2-container .swal2-popup, .zonely-toast) {
    background-color: var(--component-surface);
    color: var(--component-ink);
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body :is(.select2-results__option--highlighted, .select2-results__option[aria-selected="true"], .select2-results__option[role="option"]:not([aria-disabled="true"]):hover) {
    background-color: var(--component-selected);
    color: var(--component-selected-ink);
}

html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"], .offcanvas) {
    --bs-offcanvas-bg: var(--component-surface);
    --bs-offcanvas-color: var(--component-ink);
    --bs-offcanvas-border-color: var(--component-border);
    background-color: var(--component-surface) !important;
    color: var(--component-ink);
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body :is(.drawer[data-zonely-drawer="true"], .offcanvas) :is(.card-header, .card-footer, .offcanvas-header, .offcanvas-footer) {
    background-color: var(--component-raised);
    color: var(--component-ink);
    border-color: var(--component-border);
}

/* QUANTITY CONTROLS AND SHOP FORMS */
@media (min-width: 768px) {
    html[data-zonely-ui="bootstrap"] .znx-products-grid:has(.zonely-shop-purchase-block > .zonely-shop-quantity-stock) {
        --shop-stock-line-height: 1.35rem;
    }

    html[data-zonely-ui="bootstrap"] .znx-products-grid .zonely-shop-purchase-block > .zonely-shop-quantity-stock {
        line-height: var(--shop-stock-line-height, 1.35rem);
    }

    html[data-zonely-ui="bootstrap"] .znx-products-grid:has(.zonely-shop-purchase-block > .zonely-shop-quantity-stock) .zonely-shop-purchase-block:has(> .zonely-shop-quantity):not(:has(> .zonely-shop-quantity-stock)) > .zonely-shop-card-actions {
        margin-block-start: calc(.85rem + var(--shop-stock-line-height));
    }
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity :is(.zonely-shop-quantity-minus, .zonely-shop-quantity-plus, .zonely-shop-quantity-input) {
    background-color: var(--component-surface);
    border-color: var(--component-border);
    color: var(--component-ink);
    border-radius: 0 !important;
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity .zonely-shop-quantity-minus {
    border-start-start-radius: .55rem !important;
    border-end-start-radius: .55rem !important;
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity .zonely-shop-quantity-plus {
    border-start-end-radius: .55rem !important;
    border-end-end-radius: .55rem !important;
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity .zonely-shop-quantity-input {
    border-inline-width: 0;
    line-height: 1;
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity button:disabled {
    color: var(--component-muted);
    opacity: 1;
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity button:enabled:is(:hover, :focus-visible) {
    background-color: var(--component-hover);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body .zonely-shop-quantity :is(button, input):focus-visible {
    outline: 2px solid var(--component-accent);
    outline-offset: -2px;
    z-index: 1;
}

html[data-zonely-ui="bootstrap"] body #zonely_content .zonely-product-page :is(.form-control, .form-select) {
    background-color: var(--component-surface) !important;
    border-color: var(--component-border) !important;
    color: var(--component-ink) !important;
}

/* FOOTER LANGUAGE AND CURRENCY CONTROLS */
html[data-zonely-ui="bootstrap"] body .zn-footer .footer-preferences :is(.footer-currency-pill, .footer-language-pill) {
    background: transparent;
}

html[data-zonely-ui="bootstrap"] body .zn-footer :is(#currencySwitcher, .footer-language-trigger) {
    block-size: 2.2rem;
    padding-block: .25rem;
    padding-inline: .65rem 2.1rem;
    font-size: .875rem;
    line-height: 1.25;
    border: 1px solid var(--component-border);
    border-radius: .55rem;
    background-color: var(--component-raised);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body .zn-footer :is(#currencySwitcher, .footer-language-trigger):is(:hover, :focus-visible, [aria-expanded="true"]) {
    background-color: var(--component-hover);
    border-color: var(--component-accent);
}

html[data-zonely-ui="bootstrap"] body .zn-footer :is(.footer-language-list, .footer-language-option),
html[data-zonely-ui="bootstrap"] body .zn-footer #currencySwitcher option {
    background-color: var(--component-surface);
    color: var(--component-ink);
    border-color: var(--component-border);
}

html[data-zonely-ui="bootstrap"] body .zn-footer .footer-language-option:is(:hover, :focus-visible, [aria-current="true"]) {
    background-color: var(--component-selected);
    color: var(--component-selected-ink);
}

html[data-zonely-ui="bootstrap"] body .zn-footer .footer-link:is(:hover, :focus-visible) {
    color: var(--component-accent);
}

/* PROFILE POPOVERS AND NAVIGATION HOVER */
html[data-zonely-ui="bootstrap"] body :is(.user-menu[data-zonely-menu="true"], .profile-popover, .mega-menu) {
    background-color: var(--component-surface);
    border-color: var(--component-border);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body .mega-menu {
    scrollbar-color: color-mix(in srgb, var(--component-muted) 48%, var(--component-border)) var(--component-surface);
}

html[data-zonely-ui="bootstrap"] body .mega-menu .mega-link {
    background-color: var(--component-raised);
}

html[data-zonely-ui="bootstrap"] body #zonely_content .zl-catmenu .zl-catmenu__link {
    --bs-list-group-bg: var(--component-surface);
    --bs-list-group-color: var(--component-ink);
    --bs-list-group-action-color: var(--component-ink);
    --bs-list-group-action-hover-bg: var(--component-hover);
    --bs-list-group-action-hover-color: var(--component-ink);
}

@media (max-width: 1199.98px) {
    html[data-zonely-ui="bootstrap"] body .zn-navbar {
        background-color: var(--component-surface) !important;
        border-color: var(--component-border) !important;
    }

    html[data-zonely-ui="bootstrap"] body .zn-header .header-status {
        background-color: var(--component-surface) !important;
        border-color: var(--component-border) !important;
        color: var(--component-ink) !important;
    }

    html[data-zonely-ui="bootstrap"] body .zn-header .header-status:is(:hover, :focus-visible) {
        background-color: var(--component-hover) !important;
    }

    html[data-zonely-ui="bootstrap"] body .zn-header .header-status .status-icon {
        background-color: var(--component-raised);
    }
}

html[data-zonely-ui="bootstrap"] body .zn-user-quick-profile {
    --zn-uqp-bg: var(--component-surface);
    --zn-uqp-soft: var(--component-raised);
    --zn-uqp-border: var(--component-border);
    --zn-uqp-text: var(--component-ink);
    --zn-uqp-muted: var(--component-muted);
    --zn-uqp-primary: var(--component-accent);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-user-quick-profile__hero, .profile-popover .developer-account-balance:not([hidden])) {
    background-color: var(--component-raised);
}

html[data-zonely-ui="bootstrap"] body :is(.zn-user-quick-profile__action, .profile-popover .zn-profile-link, #zonely_content .zl-catmenu__link):is(:hover, :focus-visible) {
    background-color: var(--component-hover);
    color: var(--component-ink);
}

html[data-zonely-ui="bootstrap"] body #zonely_content .zl-catmenu__link[data-shop-current="is-active"] {
    background-color: var(--component-selected);
    color: var(--component-selected-ink);
}
/* SHARED COMPONENT PALETTE END */

/* SUPPORT FORM — Keep the editor inside the visible offcanvas */
.zn-support-create-drawer:not(:is(.show,.showing,.hiding)) { display: none !important; }
[data-bs-target="#support_create"] { scroll-margin-block-start: 6rem; }

/* EDITOR POPOVERS — Only open panels participate in layout */
:is(.ai-ed-dd,.ai-ed-emoji-pop,.ai-ed-tbl-pop,.ai-ed-img-pop,.ai-ed-link-pop,.ai-ed-color-pop,.ai-ed-vid-pop,.ai-ed-feature-pop):not(.show) { display: none !important; }

/* Discussion authors and private conversation messages */
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author,.zn-chat-composer-author) .avatar-stack {
    --message-avatar-size: clamp(4.75rem, 9vw, 6.5rem);
    position: relative;
    isolation: isolate;
    flex: 0 0 var(--message-avatar-size) !important;
    width: var(--message-avatar-size) !important;
    height: var(--message-avatar-size) !important;
    overflow: visible;
}
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author,.zn-chat-composer-author) .avatar-stack > .avatar-img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author,.zn-chat-composer-author) .avatar-stack > .avatar-frame-overlay {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
    pointer-events: none;
}
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author) .avatar-stack > .symbol-badge {
    position: absolute;
    inset: auto -.125rem -.125rem auto !important;
    width: .875rem !important;
    height: .875rem !important;
    margin: 0 !important;
    border: 2px solid var(--bs-body-bg) !important;
    border-radius: 50%;
    z-index: 2;
}
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author) .full-role-prefix {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .375rem;
    max-width: 100%;
    padding-inline: 0 !important;
}
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author) .full-role-prefix :is(.role-badge,.role-prefix) {
    max-width: 100%;
    margin-inline: 0 !important;
}
html[data-zonely-ui="bootstrap"] :is(.zn-thread-author,.zn-chat-author) .full-role-prefix img {
    display: block;
    max-width: 100%;
    object-fit: contain;
}


/* The storefront fills short pages and grows with long widget lists. */
html[data-zonely-theme="Default"] #zonely_scrolls {
    height:auto !important;
    min-height:100vh;
}
html[data-zonely-theme="Default"] #zonely_scrolls > .zn-header { flex:none; }
html[data-zonely-theme="Default"] #zonely_content > main { min-width:0; }
html[data-zonely-theme="Default"] #zonely_scrolls:has([data-zl-shop-page-root],.zonely-product-page) {
    min-height:0;
}
html[data-zonely-theme="Default"] #zonely_content:has([data-zl-shop-page-root],.zonely-product-page) {
    display:block !important;
    min-width:0;
}
html[data-zonely-theme="Default"] #zonely_content:has([data-zl-shop-page-root],.zonely-product-page) :is(#zonely_wrapper,[data-zl-shop-page-root]) {
    width:100%;
    min-width:0;
    max-width:100%;
}
html[data-zonely-theme="Default"] .community-users,
html[data-zonely-theme="Default"] .community-user {
    min-width:0;
    max-width:100%;
}

/* DEFAULT HOME LAYOUT */
html[data-zonely-theme="Default"] #zonely_content:has(> [data-zonely-home-main]) {
    display: block !important;
    inline-size: 100%;
    min-inline-size: 0;
}
html[data-zonely-theme="Default"] #zonely_content > [data-zonely-home-main] { min-inline-size: 0; }
html[data-zonely-theme="Default"] body .header-logo-wrap .header-logo {
    max-inline-size: min(100%, 12rem) !important;
    height: clamp(3.35rem, 4.2vw, 3.75rem) !important;
}

/* DEFAULT NAVIGATION STATES */
html[data-zonely-theme="Default"] body {
    --default-nav-highlight: color-mix(in srgb, var(--bs-primary) 30%, var(--component-ink));
    --default-nav-hover: color-mix(in srgb, var(--component-ink) 8%, var(--component-surface));
    --default-mega-hover: color-mix(in srgb, var(--component-ink) 8%, var(--component-raised));
    --default-mega-current: color-mix(in srgb, var(--bs-primary) 15%, var(--component-raised));
    --default-mega-muted: color-mix(in srgb, var(--component-ink) 78%, var(--component-raised));
}

html[data-zonely-theme="Default"] body :is(.zn-navbar, #mobileNavbarMenu) .zn-nav-link {
    color: var(--component-ink);
}
html[data-zonely-theme="Default"] body :is(.zn-navbar, #mobileNavbarMenu) .zn-nav-link:is(:hover, :focus-visible, :active, [aria-expanded="true"]) {
    background-color: var(--default-nav-hover);
}
html[data-zonely-theme="Default"] body :is(.zn-navbar, #mobileNavbarMenu) .zn-nav-link:is([aria-current="page"], [data-zonely-current-section], [aria-expanded="true"]) {
    color: var(--default-nav-highlight);
}
html[data-zonely-theme="Default"] body .mega-menu .mega-link {
    background-color: var(--component-raised);
    color: var(--component-ink);
}
html[data-zonely-theme="Default"] body .mega-menu .mega-link:is(:hover, :focus-visible, :active) {
    background-color: var(--default-mega-hover);
    color: var(--component-ink);
}
html[data-zonely-theme="Default"] body .mega-menu .mega-link:is([aria-current="page"], .active) {
    background-color: var(--default-mega-current);
    color: var(--default-nav-highlight);
}
html[data-zonely-theme="Default"] body .mega-menu .mega-link small {
    color: var(--default-mega-muted) !important;
}
html[data-zonely-theme="Default"] body :is(.zn-nav-link, .mega-link):focus-visible {
    outline: 2px solid var(--default-nav-highlight);
    outline-offset: -2px;
}

/* Profile-link labels inherit the theme color. Role names keep their own styling. */
html[data-zonely-theme="Default"] body .user-span.text-dark { color: var(--component-ink) !important; }
html[data-zonely-theme="Default"] body .user-span.text-dark:is(:hover, :focus-visible, :active, [aria-expanded="true"]) {
    color: var(--default-nav-highlight) !important;
}

/* DEFAULT HOME CONTENT AND CAROUSEL */
html[data-zonely-theme="Default"] .developer-home-layout:not(:has(.developer-home-main :is([data-announcement-item],[data-social-widget],.community-widget), .developer-home-main > :not(#announcementGrid,.announcement-pagination-wrap,script,style,[hidden]))) > .developer-home-main {
    display: none;
}
html[data-zonely-theme="Default"] .developer-home-layout:not(:has(.developer-home-main :is([data-announcement-item],[data-social-widget],.community-widget), .developer-home-main > :not(#announcementGrid,.announcement-pagination-wrap,script,style,[hidden]))) > .developer-home-sidebar {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 22rem), 1fr));
    align-items: start;
    gap: 1rem;
    width: 100%;
}
html[data-zonely-theme="Default"] .developer-home-sidebar:not(:has(> :not(script,style,[hidden]))) { display: none !important; }
html[data-zonely-theme="Default"] .developer-home-layout:not(:has(.developer-home-sidebar > :not(script,style,[hidden]))) > .developer-home-main { width: 100%; }
html[data-zonely-theme="Default"] body .developer-hero-caption {
    background: var(--component-surface, var(--bs-body-bg));
    color: var(--component-ink, var(--bs-body-color));
}
html[data-zonely-theme="Default"] body .developer-hero-caption .zn-slide-title { color: inherit !important; }
html[data-zonely-theme="Default"] body .developer-hero-description,
html[data-zonely-theme="Default"] body .developer-hero-description :where(p,span,strong,em,b,i,li,font) {
    color: var(--component-ink, var(--bs-body-color)) !important;
}

/* Store cards keep their proportions when a row has only one or two items. */
html[data-zonely-theme] body #zonely_content .zl-shop-page-shell {
    --zl-category-card-width: 18rem;
    --zl-product-card-width: 17rem;
}
html:is([data-zonely-theme="Ovrix"], [data-zonely-theme="Veyra"], [data-zonely-theme="Velux"]) body #zonely_content .zl-shop-page-shell {
    --zl-category-card-width: 20rem;
    --zl-product-card-width: 18rem;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell
:is(.zl-shop-category-grid, [data-developer-paged]:has(> .zl-shop-product-column, > .zl-shop-category-column)) {
    display: flex !important;
    flex-wrap: wrap;
    justify-content: center;
    align-items: stretch;
    gap: 1rem;
    min-width: 0;
    margin-inline: 0;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell
:is(.zl-shop-category-grid, [data-developer-paged]) > :is(.zl-shop-category-column, .zl-shop-product-column) {
    flex: 0 1 min(100%, var(--zl-card-width));
    max-width: 100%;
    min-width: 0;
    margin: 0;
    padding: 0;
}
.zl-shop-page-shell .zl-shop-category-column { --zl-card-width: var(--zl-category-card-width); }
.zl-shop-page-shell .zl-shop-product-column { --zl-card-width: var(--zl-product-card-width); }
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-category {
    display: flex !important;
    flex-direction: column;
    align-items: stretch;
    width: 100%;
    text-align: center;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-category .cat-img-wrap {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: 8 / 5;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-category .cat-img:not(.zl-shop-media-backdrop) {
    width: 94% !important;
    height: 92% !important;
    max-width: 100%;
    object-fit: contain;
    object-position: center;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-product
:is(.overlay-wrapper, .zl-shop-variant-media) {
    height: clamp(9rem, 16vw, 12rem);
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-product
:is(.overlay-wrapper, .zl-shop-variant-media) > img:not(.zl-shop-media-backdrop) {
    width: 90% !important;
    height: 90% !important;
    max-height: 100%;
    padding: 0 !important;
    object-fit: contain;
    object-position: center;
}

html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-overview {
    grid-template-columns: minmax(0, 1fr);
    justify-items: center;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-media {
    width: min(100%, 20rem);
    height: auto;
    aspect-ratio: 1;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-media img {
    height: 100%;
    max-height: none;
    object-fit: contain;
    object-position: center;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-meta {
    width: min(100%, 44rem);
    min-width: 0;
}

/* Keep the original amount readable and mark it as superseded. */
.zl-shop-page-shell .zl-shop-product .zl-shop-price__old {
    color: var(--bs-secondary-color);
    text-decoration: line-through;
}
.zl-shop-page-shell .zl-shop-product .zl-shop-price__separator { display: none; }
.zl-shop-page-shell .zl-shop-product .zl-shop-price__values {
    flex-wrap: wrap;
    gap: .2rem .6rem;
}

/* Keep category art inside the media frame at any source aspect ratio. */
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-category .cat-img-wrap {
    position: relative;
    display: block !important;
    overflow: hidden;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zl-shop-page-shell .zl-shop-category .cat-img:not(.zl-shop-media-backdrop) {
    position: absolute !important;
    inset: 4% 3%;
    display: block;
    max-height: 92% !important;
    margin: 0 !important;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme="Default"] body #zonely_content .zl-shop-page-shell
.zl-shop-category-sidebar:not(:has(.zl-catmenu__link:not([data-shop-current="is-active"]))) {
    display: none !important;
}
@media (min-width: 1200px) {
    html[data-zonely-ui="bootstrap"][data-zonely-theme="Default"] body #zonely_content .zl-shop-page-shell
    [data-developer-paged] > .zl-shop-product-column {
        flex-basis: min(var(--zl-product-card-width), calc((100% - 3rem) / 4));
    }
}

html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-overview {
    grid-template-columns: minmax(0, 1fr);
    justify-items: stretch;
    align-items: start;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-media {
    width: 100%;
    padding: 0;
    background: transparent !important;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page .zonely-shop-product-meta { width: 100%; }
@media (min-width: 768px) {
    html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page
    .zonely-shop-product-overview:has(.zonely-shop-product-media img) {
        grid-template-columns: minmax(8rem, 15rem) minmax(0, 1fr);
    }
}

/* A product with no assigned cover has no media slot. */
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page
.zonely-shop-product-overview .zonely-shop-product-media:not(:has(img)) {
    display: none !important;
}

/* Align the product cover and its text in one column. */
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page
.zonely-shop-product-overview {
    align-self: start;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page
.zonely-shop-product-overview:has(.zonely-shop-product-media img) {
    grid-template-columns: minmax(0, 1fr);
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page
.zonely-shop-product-overview .zonely-shop-product-media {
    width: min(100%, 15rem);
    aspect-ratio: auto;
    justify-self: start;
}
html[data-zonely-ui="bootstrap"][data-zonely-theme] body #zonely_content .zonely-product-page
.zonely-shop-product-overview .zonely-shop-product-media img { height: auto; }

/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Global/developer-standalone.php@@*/
/* ==========================================================================
   STANDALONE WEB CLIENT AND SYSTEM SCREENS
   These routes do not load the standard theme layout.
   ========================================================================== */
:root {
    color-scheme: light dark;
    font-family: system-ui, sans-serif;
}

body { margin: 0; }
.ze-webclient-overlay {
    display: grid;
    place-items: center;
    min-height: 100dvh;
    box-sizing: border-box;
    padding: 1rem;
    background: Canvas;
    color: CanvasText;
}
.ze-webclient-shell {
    box-sizing: border-box;
    width: min(100%, 30rem);
    padding: clamp(1rem, 5vw, 2rem);
    border: 1px solid color-mix(in srgb, CanvasText 20%, Canvas);
    border-radius: .75rem;
}
.ze-webclient-hero { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1.25rem; }
.ze-webclient-logo { display: block; width: min(10rem, 100%); height: auto; }
.ze-webclient-title { margin: 0; font-size: clamp(1.35rem, 4vw, 1.75rem); }
.ze-webclient-loading { margin-top: 1.25rem; }
.ze-webclient-progress {
    margin-top: .65rem;
    height: .35rem;
    border-radius: 1rem;
    overflow: hidden;
    background: color-mix(in srgb, CanvasText 12%, Canvas);
}
.ze-webclient-progress-bar {
    height: 100%;
    width: 35%;
    background: LinkText;
    animation: web-client-progress 1.6s ease-in-out infinite alternate;
}
@keyframes web-client-progress { to { transform: translateX(185%); } }
@media (prefers-reduced-motion: reduce) {
    .ze-webclient-progress-bar { animation: none; }
}

/* BLOCKED ACCESS SCREEN */
.developer-page--banned {
    box-sizing: border-box;
    display: grid;
    align-items: center;
    min-height: 100dvh;
    padding: 1rem;
    background: Canvas;
    color: CanvasText;
}
.developer-page--banned .developer-message-panel {
    box-sizing: border-box;
    width: min(100%, 36rem);
    margin-inline: auto;
    padding: clamp(1rem, 5vw, 2rem);
    border: 1px solid color-mix(in srgb, CanvasText 20%, Canvas);
    border-radius: .75rem;
}
.developer-page--banned h1 { font-size: 1.5rem; margin-top: 0; }
.developer-page--banned form { display: flex; flex-wrap: wrap; gap: .5rem; margin-block: 1rem; }
.developer-page--banned .btn {
    display: inline-flex; align-items: center; gap: .4rem; padding: .4rem .75rem;
    border: 1px solid color-mix(in srgb, CanvasText 25%, Canvas); border-radius: .4rem;
    background: Canvas; color: CanvasText; font: inherit; cursor: pointer;
}
.developer-page--banned .btn svg { width: 1rem; height: 1rem; }

.developer-page--zonelypay {
    min-height: 100dvh;
    background: var(--bs-body-bg);
    color: var(--bs-body-color);
    font-family: var(--bs-body-font-family);
}
.developer-page--zonelypay .zn-zpay-main { min-width: 0; }
.developer-page--zonelypay .amount-bar { margin-bottom: 1rem; }
.developer-page--zonelypay .brand-logo { max-width: 8rem; height: auto; }
.developer-page--zonelypay .cc-preview {
    aspect-ratio: 1.6;
    display: grid;
    perspective: 700px;
}
.developer-page--zonelypay .cc-face {
    grid-area: 1 / 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-lg);
    background: var(--bs-tertiary-bg);
    backface-visibility: hidden;
    transition: transform .2s ease;
}
.developer-page--zonelypay .cc-back { transform: rotateY(-180deg); }
.developer-page--zonelypay .cc-preview:is(.flipped,.is-flipped) .cc-back { transform: rotateY(0); }
.developer-page--zonelypay .cc-preview:is(.flipped,.is-flipped) .cc-front { transform: rotateY(180deg); }
.developer-page--zonelypay .cc-row { display: flex; justify-content: space-between; gap: .75rem; }
.developer-page--zonelypay .cc-number { font-variant-numeric: tabular-nums; }
.developer-page--zonelypay .cc-face .label { display: block; color: var(--bs-secondary-color); font-size: .8125rem; }
.developer-page--zonelypay .cc-chip {
    width: 2rem;
    height: 1.4rem;
    border: 1px solid var(--bs-border-color);
    border-radius: var(--bs-border-radius-sm);
    background: var(--bs-secondary-bg);
}
.developer-page--zonelypay .cc-strip { height: 1.75rem; background: var(--bs-secondary-bg); }
@media (prefers-reduced-motion: reduce) {
    .developer-page--zonelypay .cc-face { transition: none; }
}

/* DEFAULT HOME LAYOUT */
html[data-zonely-theme="Default"] #zonely_content:has(> [data-zonely-home-main]) {
    display: block !important;
    inline-size: 100%;
    min-inline-size: 0;
}
html[data-zonely-theme="Default"] #zonely_content > [data-zonely-home-main] { min-inline-size: 0; }
html[data-zonely-theme="Default"] body .header-logo-wrap .header-logo {
    max-inline-size: min(100%, 12rem) !important;
    height: clamp(3.35rem, 4.2vw, 3.75rem) !important;
}

/*@@END_ZONELY_ASSET@@*/
