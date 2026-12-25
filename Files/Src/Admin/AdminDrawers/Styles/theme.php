/*@@ZONELY_ASSET:Styles/Appeals/appeal_object_view.php@@*/
@media (min-width: 576px) {
    .modal-dialog {
        max-width: 700px;
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Store/product_all_discounts.php@@*/
#drawer_products_alldiscounts {
    --bulk-label-width: 148px;
    max-width: 100vw !important;
    color: var(--sq-text-main, var(--bs-body-color));
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

#drawer_products_alldiscounts > .card {
    display: flex !important;
    height: 100dvh !important;
    max-height: 100dvh !important;
    min-width: 0;
    flex-direction: column;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

#drawer_products_alldiscounts .bulk-discount-body {
    flex: 1 1 auto;
    min-height: 0;
    padding: 22px 24px 28px !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    scrollbar-gutter: stable;
}

#drawer_products_alldiscounts .bulk-discount-intro {
    display: grid;
    grid-template-columns: 42px minmax(0, 1fr);
    gap: 13px;
    align-items: center;
    margin-bottom: 22px;
    padding: 14px 16px;
    border: 1px solid color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 24%, var(--sq-border, var(--bs-border-color)));
    border-radius: 13px;
    background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 7%, var(--sq-bg-soft, var(--bs-tertiary-bg)));
}

#drawer_products_alldiscounts .bulk-discount-intro-icon {
    display: inline-flex;
    width: 42px;
    height: 42px;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    color: var(--sq-primary, var(--bs-primary));
    background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 16%, transparent);
}

#drawer_products_alldiscounts .bulk-discount-intro-icon svg,
#drawer_products_alldiscounts .input-group-text svg {
    width: 18px;
    height: 18px;
}

#drawer_products_alldiscounts .bulk-discount-intro strong,
#drawer_products_alldiscounts .bulk-discount-intro span:not(.bulk-discount-intro-icon),
#drawer_products_alldiscounts .bulk-discount-product-picker-header strong,
#drawer_products_alldiscounts .bulk-discount-product-picker-header span {
    display: block;
}

#drawer_products_alldiscounts .bulk-discount-intro strong,
#drawer_products_alldiscounts .bulk-discount-product-picker-header strong {
    margin-bottom: 3px;
    color: var(--sq-text-main, var(--bs-body-color));
    font-size: 13px;
    font-weight: 800;
}

#drawer_products_alldiscounts .bulk-discount-intro span:not(.bulk-discount-intro-icon),
#drawer_products_alldiscounts .bulk-discount-product-picker-header span,
#drawer_products_alldiscounts .bulk-discount-help {
    color: var(--sq-text-muted, var(--bs-secondary-color));
    font-size: 11.5px;
    line-height: 1.45;
}

#drawer_products_alldiscounts .bulk-discount-field {
    display: grid;
    grid-template-columns: var(--bulk-label-width) minmax(0, 1fr);
    gap: 8px 18px;
    align-items: start;
    min-width: 0;
    margin: 0 0 17px !important;
}

#drawer_products_alldiscounts .bulk-discount-field > .form-label {
    min-width: 0;
    margin: 0;
    padding: 12px 0 0;
    color: var(--sq-text-main, var(--bs-body-color));
    font-size: 13px;
    font-weight: 500;
    line-height: 1.35;
}

#drawer_products_alldiscounts .bulk-discount-control,
#drawer_products_alldiscounts .bulk-discount-control > :is(.input-group, .form-control, .form-select) {
    width: 100% !important;
    min-width: 0 !important;
    max-width: none !important;
}

#drawer_products_alldiscounts :is(.form-control, .form-select) {
    min-height: 46px !important;
    border-radius: 11px !important;
}

#drawer_products_alldiscounts .input-group > :is(.form-control, .form-select) {
    border-top-right-radius: 0 !important;
    border-bottom-right-radius: 0 !important;
}

#drawer_products_alldiscounts .input-group > .input-group-text {
    display: inline-flex;
    width: 48px;
    min-height: 46px !important;
    align-items: center;
    justify-content: center;
    padding: 0 !important;
    border-top-right-radius: 11px !important;
    border-bottom-right-radius: 11px !important;
}

#drawer_products_alldiscounts .bulk-discount-unit {
    font-size: 17px;
    font-weight: 500;
}

#drawer_products_alldiscounts .bulk-discount-help {
    display: block;
    margin-top: 6px;
}

#drawer_products_alldiscounts .bulk-discount-settings,
#drawer_products_alldiscounts .bulk-discount-control {
    min-width: 0;
}

#drawer_products_alldiscounts .bulk-discount-product-picker {
    overflow: hidden;
    border: 1px solid var(--sq-border, var(--bs-border-color));
    border-radius: 13px;
    background: color-mix(in srgb, var(--sq-bg-soft, var(--bs-tertiary-bg)) 68%, transparent);
}

#drawer_products_alldiscounts .bulk-discount-product-picker-header {
    padding: 13px 14px 11px;
    border-bottom: 1px solid var(--sq-border, var(--bs-border-color));
}

#drawer_products_alldiscounts .bulk-discount-search {
    padding: 12px 12px 0;
}

#drawer_products_alldiscounts .bulk-discount-tree {
    min-height: 180px;
    max-height: 300px;
    margin: 10px 12px 12px;
    padding: 9px 8px;
    overflow: auto;
    border: 1px solid color-mix(in srgb, var(--sq-border, var(--bs-border-color)) 82%, transparent);
    border-radius: 10px;
    background: var(--sq-input-bg, var(--bs-body-bg));
}

#drawer_products_alldiscounts .bulk-discount-tree .jstree-anchor {
    min-height: 32px;
    padding: 4px 7px 4px 2px;
    color: var(--sq-text-main, var(--bs-body-color)) !important;
    line-height: 24px;
    border-radius: 7px;
}

#drawer_products_alldiscounts .bulk-discount-tree .jstree-wholerow {
    height: 32px;
    border-radius: 7px;
}

#drawer_products_alldiscounts .bulk-discount-tree .jstree-wholerow-hovered {
    background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 9%, transparent) !important;
}

#drawer_products_alldiscounts .bulk-discount-tree .jstree-wholerow-clicked {
    background: color-mix(in srgb, var(--sq-primary, var(--bs-primary)) 16%, transparent) !important;
}

#drawer_products_alldiscounts .bulk-discount-footer {
    flex: 0 0 auto;
    gap: 12px;
    padding: 14px 24px !important;
    border-top: 1px solid var(--sq-border, var(--bs-border-color)) !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

@media (max-width: 575.98px) {
    #drawer_products_alldiscounts .bulk-discount-body {
        padding: 18px 16px 24px !important;
    }

    #drawer_products_alldiscounts .bulk-discount-field {
        grid-template-columns: minmax(0, 1fr);
        gap: 7px;
        margin-bottom: 16px !important;
    }

    #drawer_products_alldiscounts .bulk-discount-field > .form-label {
        padding-top: 0;
    }

    #drawer_products_alldiscounts .bulk-discount-field-spacer {
        display: none;
    }

    #drawer_products_alldiscounts .bulk-discount-footer {
        padding: 12px 16px !important;
    }
}
                                                                               
html body #drawer_products_alldiscounts .bulk-discount-field > .form-label,
html body #drawer_products_alldiscounts .ze-admin-field > label {
    font-weight: 500 !important;
}
html body #drawer_products_alldiscounts :is(.form-control,.form-select,.select2-selection__rendered,.bulk-discount-help) {
    font-weight: 400 !important;
}
html body #drawer_products_alldiscounts :is(.bulk-discount-intro strong,.bulk-discount-product-picker-header strong,.card-title a) {
    font-weight: 600 !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Broadcasts/broadcast_categories.php@@*/
.category-row td {
    padding-left: calc(30px * var(--depth, 0)) !important;
}

.category-hover-target {
    outline: 2px dashed limegreen;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Carts/cart_view.php@@*/
#drawer_carts_view {
    --zc-bg: var(--variant-bg, var(--bs-body-bg, #ffffff));
    --zc-text: #000;
    --zc-muted: var(--bs-secondary-color, #7e8299);
    --zc-panel: color-mix(in srgb, var(--zc-bg) 96%, var(--zc-text) 4%);
    --zc-field: color-mix(in srgb, var(--zc-bg) 93%, var(--zc-text) 7%);
    --zc-field-hover: color-mix(in srgb, var(--zc-bg) 88%, var(--zc-text) 12%);
    --zc-border: color-mix(in srgb, var(--zc-bg) 89%, var(--zc-text) 11%);
    --zc-divider: color-mix(in srgb, var(--zc-bg) 93%, var(--zc-text) 7%);
    --zc-soft: rgba(var(--bs-primary-rgb, 127, 86, 245), .12);
    --zc-danger-soft: rgba(var(--bs-danger-rgb, 241, 65, 108), .12);
    --zc-success-soft: rgba(var(--bs-success-rgb, 80, 205, 137), .12);
    --zc-radius: 14px;
    position: fixed !important;
    top: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: min(980px, 100vw) !important;
    max-width: 100vw !important;
    height: 100vh !important;
    height: 100dvh !important;
    min-height: 100vh !important;
    min-height: 100dvh !important;
    max-height: 100dvh !important;
    overflow: hidden !important;
    background: var(--zc-bg) !important;
    color: var(--zc-text) !important;
    border-left: 1px solid var(--zc-border) !important;
    box-shadow: -12px 0 34px rgba(0, 0, 0, .12);
}

[data-bs-theme="dark"] #drawer_carts_view,
[data-theme="dark"] #drawer_carts_view,
html.dark #drawer_carts_view,
body.dark #drawer_carts_view,
body.dark-mode #drawer_carts_view,
.dark-mode #drawer_carts_view {
    --zc-bg: var(--variant-bg, var(--bs-body-bg, #151521));
    --zc-text: #fff;
    --zc-muted: var(--bs-secondary-color, #92929f);
    --zc-panel: color-mix(in srgb, var(--zc-bg) 94%, white 6%);
    --zc-field: color-mix(in srgb, var(--zc-bg) 90%, white 10%);
    --zc-field-hover: color-mix(in srgb, var(--zc-bg) 85%, white 15%);
    --zc-border: color-mix(in srgb, var(--zc-bg) 86%, white 14%);
    --zc-divider: color-mix(in srgb, var(--zc-bg) 92%, white 8%);
}

#drawer_carts_view,
#drawer_carts_view * {
    box-sizing: border-box;
}

#drawer_carts_view .zc-shell {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) 370px;
    grid-template-rows: auto minmax(0, 1fr);
    width: 100% !important;
    max-width: 100% !important;
    height: 100% !important;
    min-width: 0 !important;
    min-height: 0 !important;
    overflow: hidden !important;
    background: var(--zc-bg) !important;
}

#drawer_carts_view .zc-head,
#drawer_carts_view .zc-body,
#drawer_carts_view .zc-footer {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    color: var(--zc-text) !important;
    background: var(--zc-bg) !important;
    border-color: var(--zc-divider) !important;
}

#drawer_carts_view .zc-head {
    grid-column: 1 / -1;
    grid-row: 1;
    position: relative;
    z-index: 3;
}

#drawer_carts_view .zc-body {
    grid-column: 1;
    grid-row: 2;
    min-width: 0 !important;
    min-height: 0 !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    scrollbar-gutter: stable;
    border-right: 1px solid var(--zc-divider);
}

#drawer_carts_view .zc-footer {
    grid-column: 2;
    grid-row: 2;
    min-width: 0 !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    padding-bottom: max(1rem, env(safe-area-inset-bottom)) !important;
    border-top: 0 !important;
    box-shadow: none !important;
}

#drawer_carts_view .zc-count {
    min-width: 25px;
    height: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    color: var(--bs-primary) !important;
    background-color: var(--zc-field-hover) !important;
}

#drawer_carts_view #drawer_carts_view_close {
    width: 42px;
    height: 42px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    appearance: none;
    border: 1px solid var(--zc-border) !important;
    border-radius: 11px;
    color: var(--zc-text) !important;
    background-color: var(--zc-field) !important;
    background-image: none !important;
    box-shadow: none !important;
}

#drawer_carts_view #drawer_carts_view_close svg {
    width: 20px;
    height: 20px;
    stroke: currentColor !important;
}

#drawer_carts_view #drawer_carts_view_close:hover {
    color: var(--bs-primary) !important;
    background: var(--zc-soft) !important;
}

@media (min-width: 861px) {
    #drawer_carts_view .zc-body {
        padding: 24px !important;
    }
    #drawer_carts_view .zc-footer {
        padding: 24px !important;
    }
    #drawer_carts_view .zc-item {
        grid-template-columns: 58px minmax(0, 1fr) 34px;
        padding: 14px;
    }
    #drawer_carts_view .zc-sales-panel {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
    }
    #drawer_carts_view .zc-sales-panel > .zc-sales-error,
    #drawer_carts_view .zc-sales-panel > .zc-sales-preview,
    #drawer_carts_view .zc-sales-panel > .zc-sales-save {
        grid-column: 1 / -1;
    }
    #drawer_carts_view .zc-sales-group {
        align-content: start;
    }
    #drawer_carts_view .zc-selected-summary {
        margin-top: 10px;
    }
}

#drawer_carts_view .zc-item {
    display: grid;
    grid-template-columns: 46px minmax(0, 1fr) auto;
    gap: 12px;
    align-items: center;
    width: 100%;
    padding: 13px;
    margin-bottom: 10px;
    border: 1px solid var(--zc-border) !important;
    border-radius: var(--zc-radius);
    color: var(--zc-text) !important;
    background-color: var(--zc-panel) !important;
    background-image: none !important;
    transition: opacity .18s ease, transform .18s ease;
}

#drawer_carts_view .zc-image {
    width: 46px;
    height: 46px;
    border-radius: 11px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bs-primary);
    background: var(--zc-soft);
    flex: 0 0 46px;
}

#drawer_carts_view .zc-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

#drawer_carts_view .zc-name {
    color: var(--zc-text);
    font-size: .9rem;
    font-weight: 700;
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

#drawer_carts_view .zc-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 5px;
}

#drawer_carts_view .zc-options {
    display: grid;
    gap: 4px;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid var(--zc-divider);
}

#drawer_carts_view .zc-option-line {
    display: flex;
    align-items: flex-start;
    gap: 5px;
    min-width: 0;
    color: var(--zc-muted);
    font-size: 10px;
    line-height: 1.35;
}

#drawer_carts_view .zc-option-line strong {
    flex: 0 0 auto;
    color: var(--zc-text);
    font-weight: 700;
}

#drawer_carts_view .zc-option-line span {
    min-width: 0;
    overflow-wrap: anywhere;
}

#drawer_carts_view .zc-option-error {
    color: var(--bs-danger) !important;
}

#drawer_carts_view .zc-sales-wrap {
    grid-column: 1 / -1;
    width: 100%;
    margin-top: 2px;
    padding-top: 10px;
    border-top: 1px solid var(--zc-divider);
}

#drawer_carts_view .zc-sales-toggle {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 32px;
    padding: 6px 10px;
    border: 1px solid var(--zc-border) !important;
    border-radius: 9px;
    color: var(--zc-text) !important;
    background: var(--zc-field) !important;
    font-size: 11px;
    font-weight: 800;
}

#drawer_carts_view .zc-sales-toggle.is-required {
    color: var(--bs-danger) !important;
    border-color: color-mix(in srgb, var(--bs-danger) 35%, var(--zc-border)) !important;
    background: color-mix(in srgb, var(--bs-danger) 8%, var(--zc-field)) !important;
}

#drawer_carts_view .zc-sales-panel {
    display: grid;
    gap: 11px;
    margin-top: 10px;
    padding: 12px;
    border: 1px solid var(--zc-border);
    border-radius: 11px;
    background: var(--zc-soft);
}

#drawer_carts_view .zc-sales-panel.d-none {
    display: none !important;
}

#drawer_carts_view .zc-sales-group {
    display: grid;
    gap: 8px;
}

#drawer_carts_view .zc-sales-group-title {
    color: var(--zc-text);
    font-size: 11px;
    font-weight: 900;
}

#drawer_carts_view .zc-sales-field {
    display: grid;
    gap: 5px;
}

#drawer_carts_view .zc-sales-field > label,
#drawer_carts_view .zc-sales-label {
    margin: 0;
    color: var(--zc-text);
    font-size: 11px;
    font-weight: 750;
}

#drawer_carts_view .zc-sales-field small {
    color: var(--zc-muted);
    font-size: 10px;
}

#drawer_carts_view .zc-sales-field .form-control,
#drawer_carts_view .zc-sales-field .form-select {
    min-height: 37px;
    border-color: var(--zc-border) !important;
    border-radius: 9px !important;
    color: var(--zc-text) !important;
    background: var(--zc-field) !important;
    box-shadow: none !important;
    font-size: 12px;
}

#drawer_carts_view .zc-sales-field textarea.form-control {
    min-height: 72px;
    resize: vertical;
}

#drawer_carts_view .zc-sales-check {
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

#drawer_carts_view .zc-sales-check input {
    margin-top: 2px;
}

#drawer_carts_view .zc-sales-extra-price {
    color: var(--bs-primary);
    font-size: 10px;
    font-weight: 800;
}

#drawer_carts_view .zc-sales-error {
    color: var(--bs-danger);
    font-size: 11px;
    font-weight: 700;
}

#drawer_carts_view .zc-sales-file-name {
    color: var(--zc-muted);
    font-size: 10px;
}

#drawer_carts_view .zc-sales-save {
    justify-self: end;
    min-height: 34px;
    border-radius: 9px !important;
    font-size: 11px;
    font-weight: 800;
}

#drawer_carts_view .zc-selected-summary {
    display: grid;
    gap: 8px;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid var(--zc-divider);
}

#drawer_carts_view .zc-selected-summary-title,
#drawer_carts_view .zc-sales-preview-title {
    color: var(--zc-text);
    font-size: 11px;
    font-weight: 900;
}

#drawer_carts_view .zc-selected-summary-list,
#drawer_carts_view .zc-sales-preview-list {
    display: grid;
    gap: 7px;
}

#drawer_carts_view .zc-selected-item,
#drawer_carts_view .zc-sales-preview-item {
    display: grid;
    gap: 3px;
    padding: 8px 10px;
    border: 1px solid var(--zc-border);
    border-radius: 10px;
    background: color-mix(in srgb, var(--zc-soft) 88%, transparent);
}

#drawer_carts_view .zc-selected-item-head,
#drawer_carts_view .zc-sales-preview-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

#drawer_carts_view .zc-selected-item-name,
#drawer_carts_view .zc-sales-preview-name {
    color: var(--zc-text);
    font-size: 11px;
    font-weight: 800;
    min-width: 0;
}

#drawer_carts_view .zc-selected-item-price,
#drawer_carts_view .zc-sales-preview-price {
    color: var(--bs-primary);
    font-size: 10px;
    font-weight: 900;
    white-space: nowrap;
}

#drawer_carts_view .zc-selected-item-line,
#drawer_carts_view .zc-sales-preview-line {
    color: var(--zc-muted);
    font-size: 10px;
    line-height: 1.35;
    word-break: break-word;
}

#drawer_carts_view .zc-sales-preview {
    display: grid;
    gap: 8px;
    margin-top: 2px;
    padding: 10px;
    border: 1px dashed var(--zc-border);
    border-radius: 10px;
    background: color-mix(in srgb, var(--zc-field) 92%, transparent);
}

#drawer_carts_view .zc-sales-preview-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    color: var(--zc-text);
    font-size: 11px;
    font-weight: 800;
}

#drawer_carts_view .zc-chip {
    display: inline-flex;
    align-items: center;
    min-height: 20px;
    padding: 2px 7px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 700;
    color: var(--bs-primary);
    background-color: var(--zc-field-hover) !important;
}

#drawer_carts_view .zc-chip-stock {
    color: var(--bs-success);
    background: var(--zc-success-soft);
}

#drawer_carts_view .zc-chip-auction {
    color: var(--bs-warning, #ffc700) !important;
    background: color-mix(in srgb, var(--bs-warning, #ffc700) 12%, transparent) !important;
    border-color: color-mix(in srgb, var(--bs-warning, #ffc700) 28%, transparent) !important;
}

#drawer_carts_view .zc-item-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 9px;
}

#drawer_carts_view .zc-qty {
    display: inline-grid;
    grid-template-columns: 28px 34px 28px;
    align-items: center;
    overflow: hidden;
    border: 1px solid var(--zc-border) !important;
    border-radius: 9px;
    color: var(--zc-text) !important;
    background-color: var(--zc-field) !important;
    background-image: none !important;
}

#drawer_carts_view .zc-qty button,
#drawer_carts_view .zc-remove {
    border: 0 !important;
    box-shadow: none !important;
}

#drawer_carts_view .zc-qty button {
    width: 28px;
    height: 28px;
    padding: 0;
    appearance: none;
    color: var(--zc-text) !important;
    background-color: transparent !important;
    background-image: none !important;
}

#drawer_carts_view .zc-qty button svg {
    stroke: currentColor !important;
}

#drawer_carts_view .zc-qty button:hover {
    color: var(--bs-primary);
    background: var(--zc-soft);
}

#drawer_carts_view .zc-qty input {
    width: 34px;
    height: 28px;
    padding: 0;
    appearance: none;
    border: 0 !important;
    outline: 0 !important;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
    color: var(--zc-text) !important;
    -webkit-text-fill-color: var(--zc-text) !important;
    background-color: transparent !important;
    background-image: none !important;
    box-shadow: none !important;
}

#drawer_carts_view .zc-price {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    line-height: 1.25;
}

#drawer_carts_view .zc-old {
    font-size: 10px;
    color: var(--zc-muted);
    text-decoration: line-through;
}

#drawer_carts_view .zc-new {
    color: var(--zc-text);
    font-size: 13px;
    font-weight: 800;
}

#drawer_carts_view .zc-remove {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    color: var(--bs-danger) !important;
    background-color: var(--zc-danger-soft) !important;
    background-image: none !important;
}

#drawer_carts_view .zc-box {
    width: 100%;
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid var(--zc-border) !important;
    border-radius: 12px;
    color: var(--zc-text) !important;
    background-color: var(--zc-panel) !important;
    background-image: none !important;
}

#drawer_carts_view .zc-coupon-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto auto;
    gap: 7px;
}

#drawer_carts_view .zc-input {
    width: 100%;
    min-height: 38px;
    padding: 8px 11px;
    appearance: none;
    border: 1px solid var(--zc-border) !important;
    border-radius: 9px;
    outline: 0 !important;
    color: var(--zc-text) !important;
    -webkit-text-fill-color: var(--zc-text) !important;
    caret-color: var(--zc-text);
    background-color: var(--zc-field) !important;
    background-image: none !important;
    box-shadow: none !important;
}

#drawer_carts_view .zc-input:hover {
    border-color: color-mix(in srgb, var(--zc-border) 70%, var(--bs-primary) 30%) !important;
}

#drawer_carts_view .zc-input:focus {
    border-color: var(--bs-primary) !important;
    background-color: var(--zc-field-hover) !important;
    box-shadow: 0 0 0 3px var(--zc-soft) !important;
}

#drawer_carts_view .zc-input:-webkit-autofill,
#drawer_carts_view .zc-input:-webkit-autofill:hover,
#drawer_carts_view .zc-input:-webkit-autofill:focus {
    -webkit-text-fill-color: var(--zc-text) !important;
    -webkit-box-shadow: 0 0 0 1000px var(--zc-field) inset !important;
    transition: background-color 9999s ease-out 0s;
}

#drawer_carts_view .zc-input::placeholder {
    color: var(--zc-muted) !important;
    -webkit-text-fill-color: var(--zc-muted) !important;
    opacity: .78;
}

#drawer_carts_view #btn-coupon,
#drawer_carts_view #btn-coupon-remove {
    border-color: transparent !important;
    box-shadow: none !important;
}

#drawer_carts_view #btn-coupon {
    color: var(--bs-primary-inverse, #fff) !important;
    background-color: var(--bs-primary) !important;
    background-image: none !important;
}

#drawer_carts_view #btn-coupon-remove {
    color: var(--bs-danger) !important;
    background-color: var(--zc-danger-soft) !important;
    background-image: none !important;
}

#drawer_carts_view #btn-coupon-remove svg,
#drawer_carts_view .zc-remove svg {
    stroke: currentColor !important;
}

#drawer_carts_view .zc-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 5px 0;
    font-size: 12px;
    color: var(--zc-muted);
}

#drawer_carts_view .zc-summary-row strong {
    color: var(--zc-text);
    font-weight: 700;
}

#drawer_carts_view .zc-summary-row.is-minus strong {
    color: var(--bs-success);
}

#drawer_carts_view .zc-summary-row.is-plus strong {
    color: var(--bs-warning);
}

#drawer_carts_view .zc-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding-top: 12px;
    margin-top: 8px;
    border-top: 1px solid var(--zc-divider);
}

#drawer_carts_view .zc-total span {
    color: var(--zc-text);
}

#drawer_carts_view .zc-total strong {
    font-size: 1.15rem;
    color: var(--bs-primary);
}

#drawer_carts_view .zc-checkout {
    min-height: 44px;
    border: 0 !important;
    border-radius: 11px;
    color: var(--bs-primary-inverse, #fff) !important;
    background-color: var(--bs-primary) !important;
    background-image: none !important;
    box-shadow: none !important;
}

#drawer_carts_view .zc-empty {
    min-height: 290px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: var(--zc-text);
}

#drawer_carts_view .zc-empty .text-muted {
    color: var(--zc-muted) !important;
}

#drawer_carts_view .zc-empty-icon {
    width: 68px;
    height: 68px;
    margin-bottom: 14px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--bs-primary);
    background: var(--zc-soft);
}

#drawer_carts_view .zc-skeleton {
    height: 72px;
    margin-bottom: 10px;
    border-radius: 12px;
    background: linear-gradient(90deg, var(--zc-panel), var(--zc-soft), var(--zc-panel));
    background-size: 200% 100%;
    animation: zcCartPulse 1.2s linear infinite;
}

@keyframes zcCartPulse {
    to { background-position: -200% 0; }
}

@media (max-width: 767.98px) {
    #drawer_carts_view {
        width: min(100vw, 430px) !important;
    }
    #drawer_carts_view .zc-head,
    #drawer_carts_view .zc-body,
    #drawer_carts_view .zc-footer {
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }
    #drawer_carts_view .zc-footer {
        max-height: 62dvh !important;
    }
}

@media (max-width: 575.98px) {
    #drawer_carts_view {
        width: 100vw !important;
        border-left: 0 !important;
    }
    #drawer_carts_view .zc-item {
        grid-template-columns: 42px minmax(0, 1fr) auto;
        padding: 11px;
    }
    #drawer_carts_view .zc-image {
        width: 42px;
        height: 42px;
    }
    #drawer_carts_view .zc-coupon-row {
        grid-template-columns: minmax(0, 1fr) auto;
    }
    #drawer_carts_view #btn-coupon-remove {
        grid-column: 1 / -1;
        justify-self: end;
    }
}

@media (max-width: 860px) {
    #drawer_carts_view {
        width: min(510px, 100vw) !important;
    }
    #drawer_carts_view .zc-shell {
        display: flex !important;
        flex-direction: column !important;
    }
    #drawer_carts_view .zc-head {
        flex: 0 0 auto !important;
    }
    #drawer_carts_view .zc-body {
        flex: 1 1 auto !important;
        border-right: 0 !important;
    }
    #drawer_carts_view .zc-footer {
        flex: 0 0 auto !important;
        max-height: min(58dvh, 560px) !important;
        border-top: 1px solid var(--zc-divider) !important;
        box-shadow: 0 -10px 28px rgba(0, 0, 0, .06) !important;
    }
    #drawer_carts_view .zc-sales-panel {
        grid-template-columns: 1fr;
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Duets/duet_refresh_user.php@@*/
#drawer_duets_edit {
    --zl-renew-bg: #ffffff;
    --zl-renew-panel: #ffffff;
    --zl-renew-soft: #f4f4f5;
    --zl-renew-total: #eceef1;
    --zl-renew-text: #111111;
    --zl-renew-muted: #666a73;
    --zl-renew-border: #cfd2d8;
    --zl-renew-success: #157347;
    --zl-renew-danger: #c92a36;
    --zl-renew-button-bg: #111111;
    --zl-renew-button-text: #ffffff;
    background: var(--zl-renew-bg) !important;
    color: var(--zl-renew-text) !important;
    color-scheme: light;
}

html[data-bs-theme="dark"] #drawer_duets_edit,
body[data-bs-theme="dark"] #drawer_duets_edit,
[data-bs-theme="dark"] #drawer_duets_edit,
html[data-theme="dark"] #drawer_duets_edit,
body[data-theme="dark"] #drawer_duets_edit,
[data-theme="dark"] #drawer_duets_edit,
html.dark #drawer_duets_edit,
body.dark #drawer_duets_edit,
body.dark-mode #drawer_duets_edit,
.dark-theme #drawer_duets_edit,
.theme-dark #drawer_duets_edit {
    --zl-renew-bg: #151419;
    --zl-renew-panel: #1b1a20;
    --zl-renew-soft: #242329;
    --zl-renew-total: #2c2b32;
    --zl-renew-text: #ffffff;
    --zl-renew-muted: #b8b6bf;
    --zl-renew-border: #4b4953;
    --zl-renew-success: #73d8a6;
    --zl-renew-danger: #ff8a92;
    --zl-renew-button-bg: #ffffff;
    --zl-renew-button-text: #111111;
    color-scheme: dark;
}

#drawer_duets_edit .card,
#drawer_duets_edit .card-header,
#drawer_duets_edit .card-body,
#drawer_duets_edit .card-footer {
    background: var(--zl-renew-panel) !important;
    color: var(--zl-renew-text) !important;
}

#drawer_duets_edit .card-header,
#drawer_duets_edit .card-footer {
    border-color: var(--zl-renew-border) !important;
}

#drawer_duets_edit .card-title,
#drawer_duets_edit .card-toolbar,
#drawer_duets_edit .btn-icon {
    color: var(--zl-renew-text) !important;
}

.zl-renew-head {
    display: flex;
    align-items: center;
    gap: .8rem;
    min-width: 0;
}

.zl-renew-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: var(--zl-renew-text);
    background: var(--zl-renew-soft);
    border: 1px solid var(--zl-renew-border);
}

.zl-renew-icon svg {
    width: 19px;
    height: 19px;
    color: inherit;
    stroke: currentColor;
}

.zl-renew-title {
    margin: 0;
    color: var(--zl-renew-text) !important;
    font-size: 1.05rem;
    line-height: 1.3;
    font-weight: 800;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.zl-renew-status {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .78rem .9rem;
    margin-bottom: .9rem;
    border: 1px solid var(--zl-renew-border);
    border-radius: 12px;
    background: var(--zl-renew-soft);
}

.zl-renew-status span {
    color: var(--zl-renew-muted) !important;
    font-size: .78rem;
}

.zl-renew-status strong {
    color: var(--zl-renew-text) !important;
    font-size: .82rem;
    text-align: right;
}

.zl-renew-summary {
    overflow: hidden;
    border: 1px solid var(--zl-renew-border);
    border-radius: 14px;
    background: var(--zl-renew-panel);
}

.zl-renew-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .76rem .88rem;
    border-bottom: 1px solid var(--zl-renew-border);
    background: var(--zl-renew-panel);
}

.zl-renew-row:last-child {
    border-bottom: 0;
}

.zl-renew-row > span {
    color: var(--zl-renew-muted) !important;
    font-size: .8rem;
}

.zl-renew-row strong,
.zl-renew-row strong span {
    color: var(--zl-renew-text) !important;
    font-size: .84rem;
    text-align: right;
}

.zl-renew-row small {
    display: block;
    margin-top: .15rem;
    color: var(--zl-renew-muted) !important;
    font-weight: 500;
}

.zl-renew-row.is-total {
    background: var(--zl-renew-total);
}

.zl-renew-row.is-total > span,
.zl-renew-row.is-total strong,
.zl-renew-row.is-total strong span {
    color: var(--zl-renew-text) !important;
}

.zl-renew-row.is-total strong {
    font-size: 1rem;
}

.zl-renew-row.is-discount strong,
.zl-renew-row.is-discount strong span,
#zlRenewCashbackRow strong,
#zlRenewCashbackRow strong span {
    color: var(--zl-renew-success) !important;
}

.zl-renew-row.is-tax strong,
.zl-renew-row.is-tax strong span {
    color: var(--zl-renew-danger) !important;
}

.zl-renew-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .6rem;
    min-height: 130px;
    color: var(--zl-renew-muted) !important;
}

#drawer_duets_edit .zl-renew-submit {
    background: var(--zl-renew-button-bg) !important;
    border-color: var(--zl-renew-button-bg) !important;
    color: var(--zl-renew-button-text) !important;
    font-weight: 700;
}

#drawer_duets_edit .zl-renew-submit:hover,
#drawer_duets_edit .zl-renew-submit:focus {
    opacity: .88;
}

#drawer_duets_edit .zl-renew-submit:disabled {
    opacity: .45;
    cursor: not-allowed;
}

#drawer_duets_edit .zl-renew-close-btn {
    background: transparent !important;
    border: 1px solid var(--zl-renew-border) !important;
    color: var(--zl-renew-text) !important;
    font-weight: 700;
}

#drawer_duets_edit .zl-renew-close-btn:hover,
#drawer_duets_edit .zl-renew-close-btn:focus {
    background: var(--zl-renew-soft) !important;
}

#drawer_duets_edit #zlRenewInvoiceRow strong small {display:block;margin-top:.2rem;color:var(--zl-renew-muted)!important;font-size:.7rem;font-weight:600}
#drawer_duets_edit .zl-renew-status.is-paid {border-color:var(--zl-renew-success)!important}
#drawer_duets_edit .zl-renew-status.is-paid strong {color:var(--zl-renew-success)!important}
@media print {#drawer_duets_edit .card-footer,#drawer_duets_edit .card-toolbar{display:none!important}}

body{font-family:Arial,sans-serif;color:#111;margin:42px}header{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #111;padding-bottom:20px;margin-bottom:24px}img{max-height:54px;max-width:180px}h1{font-size:24px;margin:0 0 7px}.muted{color:#666;font-size:13px}table{width:100%;border-collapse:collapse;margin-top:18px}td{padding:13px 10px;border-bottom:1px solid #ddd}td:last-child{text-align:right;font-weight:700}.total td{font-size:18px;border-top:2px solid #111;border-bottom:2px solid #111}footer{margin-top:30px;color:#666;font-size:12px}@media print{body{margin:20mm}}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Duets/duet_skin_refresh_user.php@@*/
#drawer_duets_edit {
    --zl-renew-bg: #ffffff;
    --zl-renew-panel: #ffffff;
    --zl-renew-soft: #f4f4f5;
    --zl-renew-total: #eceef1;
    --zl-renew-text: #111111;
    --zl-renew-muted: #666a73;
    --zl-renew-border: #cfd2d8;
    --zl-renew-success: #157347;
    --zl-renew-danger: #c92a36;
    --zl-renew-button-bg: #111111;
    --zl-renew-button-text: #ffffff;
    background: var(--zl-renew-bg) !important;
    color: var(--zl-renew-text) !important;
    color-scheme: light;
}

html[data-bs-theme="dark"] #drawer_duets_edit,
body[data-bs-theme="dark"] #drawer_duets_edit,
[data-bs-theme="dark"] #drawer_duets_edit,
html[data-theme="dark"] #drawer_duets_edit,
body[data-theme="dark"] #drawer_duets_edit,
[data-theme="dark"] #drawer_duets_edit,
html.dark #drawer_duets_edit,
body.dark #drawer_duets_edit,
body.dark-mode #drawer_duets_edit,
.dark-theme #drawer_duets_edit,
.theme-dark #drawer_duets_edit {
    --zl-renew-bg: #151419;
    --zl-renew-panel: #1b1a20;
    --zl-renew-soft: #242329;
    --zl-renew-total: #2c2b32;
    --zl-renew-text: #ffffff;
    --zl-renew-muted: #b8b6bf;
    --zl-renew-border: #4b4953;
    --zl-renew-success: #73d8a6;
    --zl-renew-danger: #ff8a92;
    --zl-renew-button-bg: #ffffff;
    --zl-renew-button-text: #111111;
    color-scheme: dark;
}

#drawer_duets_edit .card,
#drawer_duets_edit .card-header,
#drawer_duets_edit .card-body,
#drawer_duets_edit .card-footer {
    background: var(--zl-renew-panel) !important;
    color: var(--zl-renew-text) !important;
}

#drawer_duets_edit .card-header,
#drawer_duets_edit .card-footer {
    border-color: var(--zl-renew-border) !important;
}

#drawer_duets_edit .card-title,
#drawer_duets_edit .card-toolbar,
#drawer_duets_edit .btn-icon {
    color: var(--zl-renew-text) !important;
}

.zl-renew-head {
    display: flex;
    align-items: center;
    gap: .8rem;
    min-width: 0;
}

.zl-renew-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: var(--zl-renew-text);
    background: var(--zl-renew-soft);
    border: 1px solid var(--zl-renew-border);
}

.zl-renew-icon svg {
    width: 19px;
    height: 19px;
    color: inherit;
    stroke: currentColor;
}

.zl-renew-title {
    margin: 0;
    color: var(--zl-renew-text) !important;
    font-size: 1.05rem;
    line-height: 1.3;
    font-weight: 800;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.zl-renew-status {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .78rem .9rem;
    margin-bottom: .9rem;
    border: 1px solid var(--zl-renew-border);
    border-radius: 12px;
    background: var(--zl-renew-soft);
}

.zl-renew-status span {
    color: var(--zl-renew-muted) !important;
    font-size: .78rem;
}

.zl-renew-status strong {
    color: var(--zl-renew-text) !important;
    font-size: .82rem;
    text-align: right;
}

.zl-renew-summary {
    overflow: hidden;
    border: 1px solid var(--zl-renew-border);
    border-radius: 14px;
    background: var(--zl-renew-panel);
}

.zl-renew-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .76rem .88rem;
    border-bottom: 1px solid var(--zl-renew-border);
    background: var(--zl-renew-panel);
}

.zl-renew-row:last-child {
    border-bottom: 0;
}

.zl-renew-row > span {
    color: var(--zl-renew-muted) !important;
    font-size: .8rem;
}

.zl-renew-row strong,
.zl-renew-row strong span {
    color: var(--zl-renew-text) !important;
    font-size: .84rem;
    text-align: right;
}

.zl-renew-row small {
    display: block;
    margin-top: .15rem;
    color: var(--zl-renew-muted) !important;
    font-weight: 500;
}

.zl-renew-row.is-total {
    background: var(--zl-renew-total);
}

.zl-renew-row.is-total > span,
.zl-renew-row.is-total strong,
.zl-renew-row.is-total strong span {
    color: var(--zl-renew-text) !important;
}

.zl-renew-row.is-total strong {
    font-size: 1rem;
}

.zl-renew-row.is-discount strong,
.zl-renew-row.is-discount strong span,
#zlRenewCashbackRow strong,
#zlRenewCashbackRow strong span {
    color: var(--zl-renew-success) !important;
}

.zl-renew-row.is-tax strong,
.zl-renew-row.is-tax strong span {
    color: var(--zl-renew-danger) !important;
}

.zl-renew-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .6rem;
    min-height: 130px;
    color: var(--zl-renew-muted) !important;
}

#drawer_duets_edit .zl-renew-submit {
    background: var(--zl-renew-button-bg) !important;
    border-color: var(--zl-renew-button-bg) !important;
    color: var(--zl-renew-button-text) !important;
    font-weight: 700;
}

#drawer_duets_edit .zl-renew-submit:hover,
#drawer_duets_edit .zl-renew-submit:focus {
    opacity: .88;
}

#drawer_duets_edit .zl-renew-submit:disabled {
    opacity: .45;
    cursor: not-allowed;
}

#drawer_duets_edit .zl-renew-close-btn {
    background: transparent !important;
    border: 1px solid var(--zl-renew-border) !important;
    color: var(--zl-renew-text) !important;
    font-weight: 700;
}

#drawer_duets_edit .zl-renew-close-btn:hover,
#drawer_duets_edit .zl-renew-close-btn:focus {
    background: var(--zl-renew-soft) !important;
}

#drawer_duets_edit #zlRenewInvoiceRow strong small {display:block;margin-top:.2rem;color:var(--zl-renew-muted)!important;font-size:.7rem;font-weight:600}
#drawer_duets_edit .zl-renew-status.is-paid {border-color:var(--zl-renew-success)!important}
#drawer_duets_edit .zl-renew-status.is-paid strong {color:var(--zl-renew-success)!important}
@media print {#drawer_duets_edit .card-footer,#drawer_duets_edit .card-toolbar{display:none!important}}

body{font-family:Arial,sans-serif;color:#111;margin:42px}header{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #111;padding-bottom:20px;margin-bottom:24px}img{max-height:54px;max-width:180px}h1{font-size:24px;margin:0 0 7px}.muted{color:#666;font-size:13px}table{width:100%;border-collapse:collapse;margin-top:18px}td{padding:13px 10px;border-bottom:1px solid #ddd}td:last-child{text-align:right;font-weight:700}.total td{font-size:18px;border-top:2px solid #111;border-bottom:2px solid #111}footer{margin-top:30px;color:#666;font-size:12px}@media print{body{margin:20mm}}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Duets/duet_user_update.php@@*/
#drawer_duets_edit {
    --zl-renew-bg: #ffffff;
    --zl-renew-panel: #ffffff;
    --zl-renew-soft: #f4f4f5;
    --zl-renew-total: #eceef1;
    --zl-renew-text: #111111;
    --zl-renew-muted: #666a73;
    --zl-renew-border: #cfd2d8;
    --zl-renew-success: #157347;
    --zl-renew-danger: #c92a36;
    --zl-renew-button-bg: #111111;
    --zl-renew-button-text: #ffffff;
    background: var(--zl-renew-bg) !important;
    color: var(--zl-renew-text) !important;
    color-scheme: light;
}

html[data-bs-theme="dark"] #drawer_duets_edit,
body[data-bs-theme="dark"] #drawer_duets_edit,
[data-bs-theme="dark"] #drawer_duets_edit,
html[data-theme="dark"] #drawer_duets_edit,
body[data-theme="dark"] #drawer_duets_edit,
[data-theme="dark"] #drawer_duets_edit,
html.dark #drawer_duets_edit,
body.dark #drawer_duets_edit,
body.dark-mode #drawer_duets_edit,
.dark-theme #drawer_duets_edit,
.theme-dark #drawer_duets_edit {
    --zl-renew-bg: #151419;
    --zl-renew-panel: #1b1a20;
    --zl-renew-soft: #242329;
    --zl-renew-total: #2c2b32;
    --zl-renew-text: #ffffff;
    --zl-renew-muted: #b8b6bf;
    --zl-renew-border: #4b4953;
    --zl-renew-success: #73d8a6;
    --zl-renew-danger: #ff8a92;
    --zl-renew-button-bg: #ffffff;
    --zl-renew-button-text: #111111;
    color-scheme: dark;
}

#drawer_duets_edit .card,
#drawer_duets_edit .card-header,
#drawer_duets_edit .card-body,
#drawer_duets_edit .card-footer {
    background: var(--zl-renew-panel) !important;
    color: var(--zl-renew-text) !important;
}

#drawer_duets_edit .card-header,
#drawer_duets_edit .card-footer {
    border-color: var(--zl-renew-border) !important;
}

#drawer_duets_edit .card-title,
#drawer_duets_edit .card-toolbar,
#drawer_duets_edit .btn-icon {
    color: var(--zl-renew-text) !important;
}

.zl-renew-head {
    display: flex;
    align-items: center;
    gap: .8rem;
    min-width: 0;
}

.zl-renew-icon {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: var(--zl-renew-text);
    background: var(--zl-renew-soft);
    border: 1px solid var(--zl-renew-border);
}

.zl-renew-icon svg {
    width: 19px;
    height: 19px;
    color: inherit;
    stroke: currentColor;
}

.zl-renew-title {
    margin: 0;
    color: var(--zl-renew-text) !important;
    font-size: 1.05rem;
    line-height: 1.3;
    font-weight: 800;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.zl-renew-status {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .78rem .9rem;
    margin-bottom: .9rem;
    border: 1px solid var(--zl-renew-border);
    border-radius: 12px;
    background: var(--zl-renew-soft);
}

.zl-renew-status span {
    color: var(--zl-renew-muted) !important;
    font-size: .78rem;
}

.zl-renew-status strong {
    color: var(--zl-renew-text) !important;
    font-size: .82rem;
    text-align: right;
}

.zl-renew-summary {
    overflow: hidden;
    border: 1px solid var(--zl-renew-border);
    border-radius: 14px;
    background: var(--zl-renew-panel);
}

.zl-renew-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    padding: .76rem .88rem;
    border-bottom: 1px solid var(--zl-renew-border);
    background: var(--zl-renew-panel);
}

.zl-renew-row:last-child {
    border-bottom: 0;
}

.zl-renew-row > span {
    color: var(--zl-renew-muted) !important;
    font-size: .8rem;
}

.zl-renew-row strong,
.zl-renew-row strong span {
    color: var(--zl-renew-text) !important;
    font-size: .84rem;
    text-align: right;
}

.zl-renew-row small {
    display: block;
    margin-top: .15rem;
    color: var(--zl-renew-muted) !important;
    font-weight: 500;
}

.zl-renew-row.is-total {
    background: var(--zl-renew-total);
}

.zl-renew-row.is-total > span,
.zl-renew-row.is-total strong,
.zl-renew-row.is-total strong span {
    color: var(--zl-renew-text) !important;
}

.zl-renew-row.is-total strong {
    font-size: 1rem;
}

.zl-renew-row.is-discount strong,
.zl-renew-row.is-discount strong span,
#zlRenewCashbackRow strong,
#zlRenewCashbackRow strong span {
    color: var(--zl-renew-success) !important;
}

.zl-renew-row.is-tax strong,
.zl-renew-row.is-tax strong span {
    color: var(--zl-renew-danger) !important;
}

.zl-renew-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .6rem;
    min-height: 130px;
    color: var(--zl-renew-muted) !important;
}

#drawer_duets_edit .zl-renew-submit {
    background: var(--zl-renew-button-bg) !important;
    border-color: var(--zl-renew-button-bg) !important;
    color: var(--zl-renew-button-text) !important;
    font-weight: 700;
}

#drawer_duets_edit .zl-renew-submit:hover,
#drawer_duets_edit .zl-renew-submit:focus {
    opacity: .88;
}

#drawer_duets_edit .zl-renew-submit:disabled {
    opacity: .45;
    cursor: not-allowed;
}

#drawer_duets_edit .zl-renew-close-btn {
    background: transparent !important;
    border: 1px solid var(--zl-renew-border) !important;
    color: var(--zl-renew-text) !important;
    font-weight: 700;
}

#drawer_duets_edit .zl-renew-close-btn:hover,
#drawer_duets_edit .zl-renew-close-btn:focus {
    background: var(--zl-renew-soft) !important;
}

#drawer_duets_edit #zlRenewInvoiceRow strong small {display:block;margin-top:.2rem;color:var(--zl-renew-muted)!important;font-size:.7rem;font-weight:600}
#drawer_duets_edit .zl-renew-status.is-paid {border-color:var(--zl-renew-success)!important}
#drawer_duets_edit .zl-renew-status.is-paid strong {color:var(--zl-renew-success)!important}
@media print {#drawer_duets_edit .card-footer,#drawer_duets_edit .card-toolbar{display:none!important}}

body{font-family:Arial,sans-serif;color:#111;margin:42px}header{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #111;padding-bottom:20px;margin-bottom:24px}img{max-height:54px;max-width:180px}h1{font-size:24px;margin:0 0 7px}.muted{color:#666;font-size:13px}table{width:100%;border-collapse:collapse;margin-top:18px}td{padding:13px 10px;border-bottom:1px solid #ddd}td:last-child{text-align:right;font-weight:700}.total td{font-size:18px;border-top:2px solid #111;border-bottom:2px solid #111}footer{margin-top:30px;color:#666;font-size:12px}@media print{body{margin:20mm}}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Giveaway/giveaway_copy.php@@*/
#myCustomTable5_[% server:request_id %]2 tbody > tr:first-child:not(:only-child) {
    display: none !important;
}
.giveaway-discord-table tbody > tr.giveaway-empty-template:first-child:not(:only-child) {
    display: none !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Giveaway/giveaway_update.php@@*/
#myCustomTable5_[% server:request_id %]2 tbody > tr:first-child:not(:only-child) {
    display: none !important;
}
.giveaway-discord-table tbody > tr.giveaway-empty-template:first-child:not(:only-child) {
    display: none !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Invoice/invoice_view.php@@*/
.zl-a4{--paper:#fff;--ink:#121216;--muted:#6d6d76;--line:#dedee3;--soft:#f5f5f7;--strong:#111114;--success:#16794b;--warning:#9b6700;--danger:#b52a35;background:#fff!important;color:var(--ink)!important;box-sizing:border-box;width:794px;max-width:100%;min-height:1056px;padding:56px 58px 112px;border:1px solid var(--line);box-shadow:0 24px 70px rgba(0,0,0,.14);font-family:Inter,Arial,sans-serif;position:relative;isolation:isolate;color-scheme:light!important}
.zl-a4,.zl-a4 *{box-sizing:border-box}.zl-a4 *{font-family:inherit}.zl-a4 table,.zl-a4 thead,.zl-a4 tbody,.zl-a4 tr,.zl-a4 th,.zl-a4 td{background-color:#fff!important;background-image:none!important;box-shadow:none!important;color:var(--ink)!important}.zl-a4 button,.zl-a4 a{font-family:inherit}.zl-a4 input,.zl-a4 select,.zl-a4 textarea{color-scheme:light!important}.zl-a4 span:not(.zl-a4-status),.zl-a4 strong,.zl-a4 small,.zl-a4 b,.zl-a4 em,.zl-a4 i{background:transparent!important;background-image:none!important;box-shadow:none!important;-webkit-text-fill-color:currentColor!important;text-fill-color:currentColor!important;opacity:1!important}.zl-a4-head{display:flex;align-items:flex-start;justify-content:space-between;gap:34px;padding-bottom:30px;border-bottom:2px solid var(--strong)}.zl-a4-kicker{font-size:12px;font-weight:800;letter-spacing:.2em;color:var(--muted)!important;text-transform:uppercase;background:transparent!important}.zl-a4-title{margin:8px 0 5px;font-size:34px;line-height:1.05;font-weight:900;letter-spacing:-.04em;color:var(--ink)!important}.zl-a4-ref{font-size:13px;color:var(--muted)!important;background:transparent!important}.zl-a4-brand{text-align:right;max-width:250px}.zl-a4-logo{display:block;max-width:205px;max-height:68px;object-fit:contain;margin:0 0 12px auto}.zl-a4-team{font-size:17px;font-weight:900;color:var(--ink)!important;background:transparent!important}.zl-a4-site{font-size:12px;color:var(--muted)!important;margin-top:3px;background:transparent!important}.zl-a4-grid{display:grid;grid-template-columns:1fr 1fr;gap:34px;margin-top:34px}.zl-a4-section-label{font-size:11px;text-transform:uppercase;letter-spacing:.13em;font-weight:800;color:var(--muted)!important;margin-bottom:13px;background:transparent!important}.zl-a4-info{display:grid;gap:9px}.zl-a4-info-row{display:grid;grid-template-columns:112px 1fr;gap:12px;font-size:13px}.zl-a4-info-row>span{color:var(--muted)!important;background:transparent!important;background-image:none!important;-webkit-text-fill-color:var(--muted)!important;text-fill-color:var(--muted)!important}.zl-a4-info-row strong{color:var(--ink)!important;font-weight:750;word-break:break-word}.zl-a4-status{display:inline-flex;align-items:center;gap:7px;width:max-content;max-width:100%;padding:7px 10px;border:1px solid var(--line);border-radius:3px;font-size:11px;font-weight:850;background:var(--soft)!important}.zl-a4-status:before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}.zl-a4-status.success{color:var(--success)!important}.zl-a4-status.pending,.zl-a4-status.processing,.zl-a4-status.warning{color:var(--warning)!important}.zl-a4-status.failed,.zl-a4-status.refunded{color:var(--danger)!important}.zl-a4-status-text{margin-top:9px;color:var(--muted)!important;font-size:12px;line-height:1.55;background:transparent!important}.zl-a4-table{width:100%!important;border-collapse:collapse!important;border-spacing:0!important;margin-top:42px!important}.zl-a4-table,.zl-a4-table thead,.zl-a4-table tbody,.zl-a4-table tr{background-color:#fff!important;background-image:none!important;color:var(--ink)!important}.zl-a4-table th{background-color:#fff!important;background-image:none!important;padding:12px 0!important;border:0!important;border-bottom:1px solid var(--strong)!important;font-size:11px!important;letter-spacing:.11em;text-transform:uppercase;color:var(--muted)!important;text-align:left!important}.zl-a4-table th:last-child{text-align:right!important}.zl-a4-table td{background-color:#fff!important;background-image:none!important;padding:18px 0!important;border:0!important;border-bottom:1px solid var(--line)!important;vertical-align:top!important;color:var(--ink)!important}.zl-a4-table td:last-child{text-align:right!important;font-size:14px!important;font-weight:850!important;white-space:nowrap}.zl-a4-item-name{font-size:14px;font-weight:850;color:var(--ink)!important;background:transparent!important}.zl-a4-item-detail{margin-top:5px;color:var(--muted)!important;font-size:12px;background:transparent!important}.zl-a4-negative{color:var(--success)!important}.zl-a4-bottom{display:grid;grid-template-columns:1fr 285px;gap:38px;margin-top:32px}.zl-a4-note{font-size:12px;line-height:1.65;color:var(--muted)!important;padding-top:10px;background:transparent!important}.zl-a4-note strong{display:block;color:var(--ink)!important;font-size:13px;margin-bottom:5px}.zl-a4-totals{border-top:2px solid var(--strong)}.zl-a4-total-row{display:flex;justify-content:space-between;gap:20px;padding:12px 0;border-bottom:1px solid var(--line);font-size:13px}.zl-a4-total-row span:first-child{color:var(--muted)!important;background:transparent!important}.zl-a4-total-row strong{color:var(--ink)!important}.zl-a4-total-row.grand{padding-top:17px;border-bottom:0;font-size:18px;font-weight:900}.zl-a4-total-row.grand span:first-child{color:var(--ink)}.zl-a4-cashback{margin-top:12px;padding:11px 13px;border:1px dashed var(--line);border-radius:3px;color:var(--success)!important;font-size:12px;font-weight:800}.zl-a4-actions{margin-top:18px;padding-top:16px;border-top:1px solid var(--line)}.zl-a4-actions-copy{min-width:0;margin-bottom:13px}.zl-a4-actions-label{font-size:10px;text-transform:uppercase;letter-spacing:.13em;font-weight:800;color:var(--muted)!important;background:transparent!important}.zl-a4-actions-amount{margin-top:5px;font-size:21px;line-height:1.15;font-weight:900;color:var(--ink)!important;word-break:break-word}.zl-a4-actions-status{margin-top:6px;font-size:11px;color:var(--muted)!important;background:transparent!important}.zl-a4-actions-buttons{display:grid;grid-template-columns:1fr;gap:8px}.zl-a4-action{appearance:none;display:flex;align-items:center;justify-content:center;width:100%;min-height:40px;padding:0 15px;border:1px solid var(--strong)!important;border-radius:3px!important;background:#fff!important;color:var(--ink)!important;text-decoration:none!important;font-size:12px;font-weight:800;line-height:1;cursor:pointer;transition:opacity .16s ease,transform .16s ease}.zl-a4-action:hover{opacity:.78;transform:translateY(-1px)}.zl-a4-action.primary{background:var(--strong)!important;color:#fff!important}.zl-a4-footer{position:absolute;left:58px;right:58px;bottom:42px;display:flex;justify-content:space-between;gap:20px;padding-top:16px;border-top:1px solid var(--line);color:var(--muted)!important;font-size:10px;background:transparent!important}.zl-a4-footer strong{color:var(--ink)!important}

#invoice .zl-a4{background-color:#fff!important;background-image:none!important;color:#121216!important;color-scheme:light!important}
#invoice .zl-a4 .zl-a4-table,#invoice .zl-a4 .zl-a4-table thead,#invoice .zl-a4 .zl-a4-table tbody,#invoice .zl-a4 .zl-a4-table tr,#invoice .zl-a4 .zl-a4-table th,#invoice .zl-a4 .zl-a4-table td{background-color:#fff!important;background-image:none!important;color:#121216!important}
#invoice .zl-a4 .zl-a4-table th{color:#6d6d76!important}
#invoice .zl-a4 .zl-a4-item-detail{color:#6d6d76!important}
#invoice .zl-a4 .zl-a4-action{background-color:#fff!important;color:#121216!important;border-color:#111114!important}
#invoice .zl-a4 .zl-a4-action.primary{background-color:#111114!important;color:#fff!important}
@media(max-width:760px){.zl-a4{width:100%;min-height:auto;padding:30px 24px}.zl-a4-head,.zl-a4-grid{grid-template-columns:1fr;flex-direction:column}.zl-a4-brand{text-align:left}.zl-a4-logo{margin-left:0}.zl-a4-grid{display:grid;gap:24px}.zl-a4-bottom{grid-template-columns:1fr}.zl-a4-actions{margin-top:18px}.zl-a4-actions-buttons{grid-template-columns:1fr}.zl-a4-action{width:100%}.zl-a4-footer{position:static;margin-top:45px;flex-direction:column}.zl-a4-info-row{grid-template-columns:95px 1fr}}
@media print{.zl-a4{--paper:#fff!important;--ink:#111!important;--muted:#62626a!important;--line:#ddd!important;--soft:#f5f5f5!important;--strong:#111!important;width:210mm;min-height:297mm;padding:16mm 15mm 14mm;border:0;box-shadow:none}.zl-a4-actions{display:none!important}.zl-a4-footer{left:15mm;right:15mm;bottom:12mm}}

#invoice.zl-invoice-modal{--outside:#ececef;--close-bg:#fff;--close-line:#d8d8dd}
html[data-theme="dark"] #invoice.zl-invoice-modal,body[data-theme="dark"] #invoice.zl-invoice-modal,[data-theme="dark"] #invoice.zl-invoice-modal,html[data-bs-theme="dark"] #invoice.zl-invoice-modal,body[data-bs-theme="dark"] #invoice.zl-invoice-modal,[data-bs-theme="dark"] #invoice.zl-invoice-modal,body.dark #invoice.zl-invoice-modal,body.dark-mode #invoice.zl-invoice-modal,html.dark #invoice.zl-invoice-modal{--outside:#0d0d11;--close-bg:#1b1b21;--close-line:#3a3a43}
#invoice .modal-dialog{max-width:840px;width:calc(100% - 24px)}#invoice .modal-content{background:var(--outside)!important;border:0!important;box-shadow:none!important}#invoice .modal-body{padding:18px;background:var(--outside)!important;color-scheme:light}.zl-invoice-stage{display:flex;align-items:flex-start;justify-content:center;width:100%}#invoice .btn-close{position:fixed;right:18px;top:18px;z-index:10;background-color:var(--close-bg);border:1px solid var(--close-line);border-radius:4px;padding:10px;opacity:.95}@media(max-width:600px){#invoice .modal-dialog{width:100%;margin:0}#invoice .modal-body{padding:8px}.zl-invoice-stage{display:block}}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Invoice/order_view.php@@*/
#drawer_order_view .order-view-content {
    overflow-y: auto;
    overflow-x: hidden;
    min-width: 0;
}

#drawer_order_view .order-panel {
    min-width: 0;
    border-radius: 14px;
    border: 1px solid var(--sq-border,var(--bs-border-color,rgba(127,127,127,.18)));
    background: var(--sq-bg-soft,var(--bs-card-bg,var(--bs-body-bg)));
}

#drawer_order_view .order-panel .table-responsive {overflow-x:visible;min-width:0;}
#drawer_order_view .order-view-table {width:100%;table-layout:fixed;}

#drawer_order_view .order-choice-list {display:grid;gap:0;}
#drawer_order_view .order-choice-row {display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:9px 0;border-bottom:1px dashed rgba(127,127,127,.16);font-size:13px;}
#drawer_order_view .order-choice-row:last-child {border-bottom:0;}
#drawer_order_view .order-choice-row span {color:var(--bs-secondary-color,#7e8299);font-weight:700;}
#drawer_order_view .order-choice-row strong {max-width:62%;text-align:right;word-break:break-word;}
#drawer_order_view .order-answer-row strong {white-space:normal;}

#drawer_order_view .order-view-table th,
#drawer_order_view .order-view-table td {
    padding-top: 14px;
    padding-bottom: 14px;
    min-width: 0;
    white-space: normal;
    overflow-wrap: anywhere;
}

#drawer_order_view .avatar-stack {
    position: relative;
}

#drawer_order_view .avatar-frame-overlay {
    position: absolute;
    inset: -8px;
    width: calc(100% + 16px);
    height: calc(100% + 16px);
    object-fit: contain;
    pointer-events: none;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Invoice/payment_view.php@@*/
#drawer_payment_detail .payment-view-drawer-card{height:100%;overflow:hidden;display:flex;flex-direction:column}
#drawer_payment_detail .payment-view-head{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:68px;padding:15px 22px;border-bottom:1px solid var(--sq-border,var(--bs-border-color))}
#drawer_payment_detail .payment-view-title{font-size:18px;font-weight:800;;line-height:1.2}
#drawer_payment_detail .payment-view-sub{margin-top:3px;color:var(--sq-text-muted,var(--bs-secondary-color));font-size:12px;font-weight:600}
#drawer_payment_detail .payment-view-content{flex:1;min-width:0;overflow-y:auto;overflow-x:hidden;padding:16px 22px 18px}
#drawer_payment_detail .payment-view-footer{padding:14px 22px;border-top:1px solid var(--sq-border,var(--bs-border-color));display:flex;justify-content:flex-end}
#drawer_payment_detail .payment-summary-strip{display:flex;align-items:center;justify-content:space-between;gap:18px;padding:14px 0 16px;border-bottom:1px dashed var(--sq-border,var(--bs-border-color));margin-bottom:14px}
#drawer_payment_detail .payment-user-box{display:flex;align-items:center;gap:12px;min-width:0}
#drawer_payment_detail .payment-label{font-size:11px;font-weight:800;color:var(--sq-text-muted,var(--bs-secondary-color));text-transform:uppercase;letter-spacing:.04em;margin-bottom:2px}
#drawer_payment_detail .payment-value{font-size:14px;font-weight:800;;line-height:1.25}
#drawer_payment_detail .payment-muted{font-size:12px;color:var(--sq-text-muted,var(--bs-secondary-color));font-weight:600;margin-top:2px}
#drawer_payment_detail .payment-section{padding:14px 0;border-bottom:1px dashed var(--sq-border,var(--bs-border-color))}
#drawer_payment_detail .payment-section:last-child{border-bottom:0}
#drawer_payment_detail .payment-section-title{font-size:14px;font-weight:800;;margin-bottom:10px}
#drawer_payment_detail .payment-line{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:6px 0;font-size:13px}
#drawer_payment_detail .payment-line span{color:var(--sq-text-muted,var(--bs-secondary-color));font-weight:700}
#drawer_payment_detail .payment-line strong{min-width:0;font-weight:800;text-align:right;overflow-wrap:anywhere}
#drawer_payment_detail .payment-line-total{margin-top:6px;padding-top:10px;border-top:1px solid var(--sq-border,var(--bs-border-color));font-size:15px}
#drawer_payment_detail .payment-purchase-list{display:grid;gap:10px}
#drawer_payment_detail .payment-purchase-item{min-width:0;padding:12px;border:1px solid var(--sq-border,var(--bs-border-color));border-radius:10px;background:var(--sq-bg-soft,var(--bs-card-bg,var(--bs-body-bg)))}
#drawer_payment_detail .payment-purchase-head{display:flex;align-items:center;justify-content:space-between;gap:14px;padding-bottom:8px;margin-bottom:4px;border-bottom:1px dashed var(--sq-border,var(--bs-border-color))}
#drawer_payment_detail .payment-purchase-head>div{display:flex;align-items:center;gap:7px;min-width:0;overflow-wrap:anywhere}
#drawer_payment_detail .payment-purchase-head span{color:var(--sq-text-muted,var(--bs-secondary-color));font-size:12px;font-weight:700}
#drawer_payment_detail .payment-choice-row{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:5px 0;font-size:12px}
#drawer_payment_detail .payment-choice-row span{color:var(--sq-text-muted,var(--bs-secondary-color));font-weight:700}
#drawer_payment_detail .payment-choice-row strong{text-align:right;word-break:break-word}
#drawer_payment_detail .payment-answer-row strong{max-width:58%;white-space:normal}
#drawer_payment_detail .payment-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px 16px}
#drawer_payment_detail .payment-info-grid div{min-width:0}
#drawer_payment_detail .payment-info-grid span{display:block;color:var(--sq-text-muted,var(--bs-secondary-color));font-size:11px;font-weight:800;text-transform:uppercase;margin-bottom:2px}
#drawer_payment_detail .payment-info-grid strong{display:block;;font-size:13px;font-weight:800;word-break:break-word}
#drawer_payment_detail .payment-info-wide{grid-column:1 / -1}
#drawer_payment_detail .payment-manual-list{display:grid;gap:8px}
#drawer_payment_detail .payment-manual-box{border:1px solid var(--sq-border,var(--bs-border-color));border-radius:10px;padding:10px 12px;background:var(--sq-bg-soft,var(--bs-tertiary-bg,var(--bs-body-bg)))}
#drawer_payment_detail .white-space-pre-line{white-space:pre-line}
#drawer_payment_detail .payment-detail-avatar{position:relative;flex:0 0 auto}
#drawer_payment_detail .avatar-frame-overlay{position:absolute;inset:-7px;width:calc(100% + 14px);height:calc(100% + 14px);object-fit:contain;pointer-events:none}
@media(max-width:575.98px){#drawer_payment_detail .payment-summary-strip{align-items:flex-start;flex-direction:column}#drawer_payment_detail .payment-info-grid{grid-template-columns:1fr}#drawer_payment_detail .text-end{text-align:left!important}}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Menus/footer_menus_update.php@@*/
.icon-grid {
    display: grid;
    grid-template-columns: repeat(8, minmax(0, 1fr));
    gap: .6rem;
}

.icon-btn {
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    cursor: pointer;
}

.icon-btn svg {
    width: 32px;
    height: 32px;
    stroke-width: 2.4;
}

.icon-btn {
    color: var(--bs-black);
}

.iconpicker-menu,
.iconpicker-surface-bg,
.iconpicker-input-bg,
.iconpicker-btn-bg {
    background-color: var(--variant-bg, rgba(255, 255, 255, 0.85)) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
}

.iconpicker-menu {
    border-radius: .75rem;
}

.icon-btn.border-primary {
    box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
}

.icon-grid,
.icon-grid * {
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
}

.iconpicker-menu {
    width: min(560px, calc(100vw - 2rem)) !important;
    max-width: calc(100vw - 2rem) !important;
    max-height: min(520px, calc(100dvh - 5rem)) !important;
    overflow: auto !important;
    overscroll-behavior: contain;
    z-index: 1095;
}

.iconpicker-menu .icon-grid {
    min-height: 72px;
}

.iconpicker-empty {
    grid-column: 1 / -1;
    min-height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: .75rem;
    text-align: center;
}

.iconpicker-icon-fallback,
.iconpicker-preview-fallback {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.5rem;
    min-height: 1.5rem;
    font-size: .72rem;
    font-weight: 700;
    line-height: 1;
}

@media (max-width: 767.98px) {
    .iconpicker-menu {
        inset: 100% 0 auto auto !important;
        width: calc(100vw - 2rem) !important;
        max-width: 560px !important;
        transform: none !important;
    }

    .iconpicker-menu .icon-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Menus/menus_update.php@@*/
.icon-grid {
    display: grid;
    grid-template-columns: repeat(8, minmax(0, 1fr));
    gap: .6rem;
}

.icon-btn {
    height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    cursor: pointer;
}

.icon-btn svg {
    width: 32px;
    height: 32px;
    stroke-width: 2.4;
}

.icon-btn {
    color: var(--bs-black);
}

.iconpicker-menu,
.iconpicker-surface-bg,
.iconpicker-input-bg,
.iconpicker-btn-bg {
    background-color: var(--variant-bg, rgba(255, 255, 255, 0.85)) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
}

.iconpicker-menu {
    border-radius: .75rem;
}

.icon-btn.border-primary {
    box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .15);
}

.icon-grid,
.icon-grid * {
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
}

.iconpicker-menu {
    width: min(560px, calc(100vw - 2rem)) !important;
    max-width: calc(100vw - 2rem) !important;
    max-height: min(520px, calc(100dvh - 5rem)) !important;
    overflow: auto !important;
    overscroll-behavior: contain;
    z-index: 1095;
}

.iconpicker-menu .icon-grid {
    min-height: 72px;
}

.iconpicker-empty {
    grid-column: 1 / -1;
    min-height: 64px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: .75rem;
    text-align: center;
}

.iconpicker-icon-fallback,
.iconpicker-preview-fallback {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 1.5rem;
    min-height: 1.5rem;
    font-size: .72rem;
    font-weight: 700;
    line-height: 1;
}

@media (max-width: 767.98px) {
    .iconpicker-menu {
        inset: 100% 0 auto auto !important;
        width: calc(100vw - 2rem) !important;
        max-width: 560px !important;
        transform: none !important;
    }

    .iconpicker-menu .icon-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Pays/pays_update.php@@*/
#section2-zonelypay {
    display: none
}

#zp2-selected-head {
    display: none !important
}

.zp2-card {
    position: relative;
    cursor: pointer;
    border-radius: 14px;
    overflow: hidden;
    background: transparent;
    border: 1px solid rgba(255, 255, 255, .12);
    transition: transform .12s ease, box-shadow .12s ease;
}

.zp2-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, .22);
}

.zp2-card.selected::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, .45);
    z-index: 1;
    pointer-events: none;
}

.zp2-rate-ribbon {
    position: absolute;
    top: 8px;
    right: 8px;
    z-index: 3;
    background: var(--bs-light-info);
    color: var(--bs-black);
    padding: 4px 10px;
    font-weight: 700;
    font-size: 12px;
    border-radius: 8px;
}

.zp2-body {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 110px;
    padding: 14px
}

.zp2-imgwrap {
    position: relative;
    width: 100px;
    height: 100px;
}

.zp2-imgwrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background: transparent;
}

.zp2-check {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    opacity: 0;
    transition: opacity .15s ease;
}

.zp2-card.selected .zp2-check {
    opacity: 1;
}

#zp2-selected-list .zp2-selected {
    border-radius: 14px;
    padding: 10px 12px;
}

#zp2-selected-list .zp2-row {
    margin: 0;
    width: 100%;
}

#zp2-selected-list .drag-handle {
    font-size: 20px;
    line-height: 1;
    user-select: none;
    cursor: grab;
}

#zp2-selected-list .drag-handle:active {
    cursor: grabbing;
}

#zp2-selected-list img {
    width: 28px;
    height: 28px;
    object-fit: contain;
    border-radius: 6px;
    display: block;
}

#zp2-selected-list .zp2-email {
    width: 100%;
}

#zp2-selected-list .btn-remove {
    line-height: 1;
    padding: .25rem .5rem;
    font-size: 18px;
}

#section2-manuel {
    display: none;
}

#manual2-list .manual2-item {
    border-radius: 14px;
    padding: 12px;
}

#manual2-list textarea {
    min-height: 110px;
    resize: vertical;
}

#drawer_pays_edit > .card { min-width: 0; width: 100%; display: flex; flex-direction: column; }
#drawer_pays_edit > .card > .card-body { min-height: 0; }
#drawer_pays_edit .card-footer { flex-wrap: wrap; gap: 10px; }
#drawer_pays_edit .card-footer > .d-flex { flex-wrap: wrap; gap: 8px; }
#drawer_pays_edit #callbackUrl2 { min-width: 0; overflow-wrap: anywhere; user-select: all; }
#drawer_pays_edit .select2-container { max-width: 100%; }
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Perms/roles_copy.php@@*/
.af-picker {
    position: relative
}

.af-trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: .75rem 1rem;
    font-size: 1.1rem;
    font-weight: 500;
    line-height: 1.5;
    color: var(--bs-black);
    background-clip: padding-box;
    border: 1px solid var(--variant-support-menu);
    background-color: var(--variant-support-menu);
    appearance: none;
    border-radius: .65rem;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, .075);
    transition: border-color .15s, box-shadow .15s
}

.af-trigger img {
    width: 28px;
    height: 28px;
    object-fit: contain;
    border-radius: 6px
}

.af-trigger .af-label {
    font-size: 1.1rem
}

.af-panel {
    position: absolute;
    z-index: 50;
    inset: calc(100% + 6px) auto auto 0;
    max-height: 320px;
    overflow: auto;
    padding: 10px;
    border-radius: .6rem;
    border: 1px solid var(--variant-card-border, #ddd);
    background: var(--variant-bg);
    box-shadow: 0 10px 30px rgba(0, 0, 0, .18);
    display: none
}

.af-panel.open {
    display: block
}

.af-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px
}

.af-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: .6rem;
    border: 1px solid transparent;
    background: rgba(255, 255, 255, .04);
    cursor: pointer
}

.af-item:hover {
    border-color: var(--variant-card-border, #ccc);
    background: rgba(0, 0, 0, .04)
}

.af-item img {
    width: 40px;
    height: 40px;
    object-fit: contain;
    border-radius: 8px
}

.af-item .af-name {
    font-size: .86rem
}

.af-item.active {
    outline: 2px solid var(--bs-primary, #4dabf7)
}

.af-none {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px;
    border-radius: .5rem;
    margin-bottom: 8px;
    background: rgba(0, 0, 0, .04);
    cursor: pointer
}

#drawer_perms_add .live-left,
#drawer_perms_update .live-left {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    overflow: visible
}

#drawer_perms_add .live-left>img.rounded-circle.img-fluid.border.border-2.border-white,
#drawer_perms_update .live-left>img.rounded-circle.img-fluid.border.border-2.border-white {
    position: relative;
    z-index: 2
}

#drawer_perms_add .live-left>img.avatar-frame-overlay,
#drawer_perms_update .live-left>img.avatar-frame-overlay {
    position: absolute;
    left: 0;
    top: 0;
    width: 0;
    height: 0;
    pointer-events: none;
    display: block;
    object-fit: contain;
    z-index: 3;
    border-radius: 0
}

                                               
#drawer_perms_update #roleUIRoot {
    --ze-role-surface: var(--ze-drawer-soft, var(--sq-bg-soft, var(--bs-card-bg, var(--bs-body-bg, #111113))));
    --ze-role-input: var(--sq-input-bg, var(--ze-drawer-bg, var(--bs-body-bg, #18181b)));
    --ze-role-border: var(--ze-drawer-border, var(--sq-border, var(--bs-border-color, #27272a)));
    --ze-role-text: var(--ze-drawer-text, var(--sq-text-main, var(--bs-body-color, #f4f4f5)));
    --ze-role-muted: var(--ze-drawer-muted, var(--sq-text-muted, var(--bs-secondary-color, #a1a1aa)));
    --ze-role-accent: var(--ze-drawer-accent, var(--sq-primary, var(--bs-primary, #cceb22)));
    min-width: 0 !important;
    overflow-x: hidden !important;
}

#drawer_perms_update #roleUIRoot > .px-1 {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 16px !important;
    margin: 14px 0 0 !important;
    padding: 0 !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .live-bar {
    grid-column: 1 / -1 !important;
    min-height: 76px !important;
    margin: 0 !important;
    padding: 14px 16px !important;
    border: 1px solid color-mix(in srgb, var(--ze-role-accent) 34%, var(--ze-role-border)) !important;
    border-radius: 14px !important;
    background: var(--ze-role-surface) !important;
    box-shadow: 0 10px 28px rgba(0,0,0,.14) !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6,
#drawer_perms_update #roleUIRoot > .px-1 > .mt-6.mb-6.col-12 {
    min-width: 0 !important;
    min-height: 238px !important;
    margin: 0 !important;
    padding: 18px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 14px !important;
    background: var(--ze-role-surface) !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.10) !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6 > .row { margin: 0 !important; }
#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6 > .row > [class*="col-"] {
    width: 100% !important;
    max-width: none !important;
    padding: 0 !important;
}

#drawer_perms_update #roleUIRoot .kt-style-switch {
    display: grid !important;
    width: 100% !important;
    gap: 6px !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6 .kt-style-switch {
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    margin-top: 14px !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .mt-6.mb-6.col-12 .kt-style-switch {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    margin: 0 0 14px !important;
}

#drawer_perms_update #roleUIRoot .kt-style-switch .btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 38px !important;
    margin: 0 !important;
    padding: 7px 8px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 9px !important;
    background: var(--ze-role-input) !important;
    color: var(--ze-role-muted) !important;
}

#drawer_perms_update #roleUIRoot .kt-style-switch .btn-check:checked + .btn {
    border-color: color-mix(in srgb, var(--ze-role-accent) 58%, var(--ze-role-border)) !important;
    background: color-mix(in srgb, var(--ze-role-accent) 13%, var(--ze-role-input)) !important;
    color: var(--ze-role-accent) !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .form-group.row.mb-6 {
    grid-column: 1 / -1 !important;
    display: block !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 18px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 14px !important;
    background: var(--ze-role-surface) !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.10) !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .form-group.row.mb-6 > .col-sm-10 {
    width: 100% !important;
    max-width: none !important;
    padding: 0 !important;
}

#drawer_perms_update #roleUIRoot .badge-row {
    display: grid !important;
    grid-template-columns: 148px minmax(0, 1fr) !important;
    gap: 20px !important;
    align-items: stretch !important;
    width: 100% !important;
}

#drawer_perms_update #roleUIRoot .badge-card {
    width: 148px !important;
    max-width: 148px !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
    zoom: 1 !important;
}

#drawer_perms_update #roleUIRoot .badge-card .preview {
    --badge-size: 148px !important;
    width: 148px !important;
    height: 148px !important;
    border-radius: 14px !important;
    background: var(--ze-role-input) !important;
}

#drawer_perms_update #roleUIRoot .badge-side {
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    min-width: 0 !important;
    padding: 14px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 12px !important;
    background: var(--ze-role-input) !important;
}

#drawer_perms_update #roleUIRoot > .px-4 {
    display: grid !important;
    grid-template-columns: minmax(0,1fr) minmax(170px,230px) !important;
    gap: 14px !important;
    margin: 16px 0 0 !important;
    padding: 0 !important;
}

#drawer_perms_update #roleUIRoot > .px-4 > .form-group.row.mb-6,
#drawer_perms_update #roleUIRoot > .px-4 > .col-md-12,
#drawer_perms_update #roleUIRoot > .px-4 > .card-body {
    min-width: 0 !important;
    margin: 0 !important;
    padding: 15px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 13px !important;
    background: var(--ze-role-surface) !important;
}

#drawer_perms_update #roleUIRoot > .px-4 > .form-group.row.mb-6 { grid-column: 1 !important; }
#drawer_perms_update #roleUIRoot > .px-4 > .col-md-12 { grid-column: 2 !important; }
#drawer_perms_update #roleUIRoot > .px-4 > .card-body { grid-column: 1 / -1 !important; }

@media (max-width: 899.98px) {
    #drawer_perms_update #roleUIRoot > .px-1 { grid-template-columns: minmax(0,1fr) !important; }
    #drawer_perms_update #roleUIRoot > .px-1 > :is(.live-bar,.col-12.mb-6,.mt-6.mb-6.col-12,.form-group.row.mb-6) { grid-column: 1 !important; }
    #drawer_perms_update #roleUIRoot > .px-1 > :is(.col-12.mb-6,.mt-6.mb-6.col-12) { min-height: 0 !important; }
}

@media (max-width: 575.98px) {
    #drawer_perms_update #roleUIRoot .badge-row,
    #drawer_perms_update #roleUIRoot > .px-4 { grid-template-columns: minmax(0,1fr) !important; }
    #drawer_perms_update #roleUIRoot > .px-4 > :is(.form-group.row.mb-6,.col-md-12,.card-body) { grid-column: 1 !important; }
}
                                                                                
html body .drawer.ze-role-drawer {
    --ze-role-panel: var(--ze-drawer-soft, var(--sq-bg-soft, var(--bs-tertiary-bg)));
    --ze-role-field: var(--sq-input-bg, var(--ze-drawer-bg, var(--bs-body-bg)));
    --ze-role-line: var(--ze-drawer-border, var(--sq-border, var(--bs-border-color)));
    --ze-role-ink: var(--ze-drawer-text, var(--sq-text-main, var(--bs-body-color)));
    --ze-role-dim: var(--ze-drawer-muted, var(--sq-text-muted, var(--bs-secondary-color)));
    --ze-role-primary: var(--ze-drawer-accent, var(--sq-primary, var(--bs-primary)));
}

html body .drawer.ze-role-drawer > .card > .card-body > .card {
    padding: 14px !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

html body :is(#drawer_perms_add,#drawer_perms_update) > .card > .card-body > .card > .tab-content {
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    align-self: stretch !important;
}

html body :is(#drawer_perms_add,#drawer_perms_update) > .card > .card-body > .card > .tab-content > .tab-pane {
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) {
    position: static !important;
    display: grid !important;
    grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
    gap: 5px !important;
    width: 100% !important;
    margin: 0 0 14px !important;
    padding: 5px !important;
    overflow: visible !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 12px !important;
    background: var(--ze-role-panel) !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-item {
    min-width: 0 !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 38px !important;
    margin: 0 !important;
    padding: 7px 8px !important;
    border: 1px solid transparent !important;
    border-radius: 8px !important;
    background: transparent !important;
    color: var(--ze-role-dim) !important;
    font-size: 12px !important;
    font-weight: 750 !important;
    white-space: nowrap !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-link:hover {
    color: var(--ze-role-ink) !important;
    background: color-mix(in srgb, var(--ze-role-field) 82%, transparent) !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-link.active {
    border-color: color-mix(in srgb, var(--ze-role-primary) 42%, var(--ze-role-line)) !important;
    background: color-mix(in srgb, var(--ze-role-primary) 11%, var(--ze-role-field)) !important;
    color: var(--ze-role-primary) !important;
}

html body .drawer.ze-role-drawer .tab-content > .tab-pane:not([id^="genel-permissions"]) {
    min-width: 0 !important;
    padding: 16px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 13px !important;
    background: var(--ze-role-panel) !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permissions-field {
    display: block !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-search-wrap {
    width: 100% !important;
    margin: 0 0 12px !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-search-wrap :is(.form-control,.ze-search-input) {
    width: 100% !important;
    min-height: 44px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid {
    margin: 0 -5px !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-12:first-child {
    padding: 5px !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-12:first-child > .form-check {
    min-height: 50px !important;
    padding: 11px 13px !important;
    border: 1px solid color-mix(in srgb, var(--ze-role-primary) 28%, var(--ze-role-line)) !important;
    border-radius: 10px !important;
    background: color-mix(in srgb, var(--ze-role-primary) 7%, var(--ze-role-field)) !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-sm-6 {
    padding: 5px !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-sm-6 > .form-check {
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    width: 100% !important;
    min-height: 52px !important;
    margin: 0 !important;
    padding: 10px 12px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    transition: border-color .15s ease, background-color .15s ease !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-sm-6 > .form-check:hover {
    border-color: color-mix(in srgb, var(--ze-role-primary) 28%, var(--ze-role-line)) !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .form-check-label {
    color: var(--ze-role-ink) !important;
    font-size: 12.5px !important;
    line-height: 1.35 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) {
    width: 100% !important;
    max-width: none !important;
}

html body #drawer_perms_add #fiyat-permissions,
html body #drawer_perms_update #fiyat-permissions2 {
    width: 100% !important;
    max-width: none !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row {
    display: grid !important;
    grid-template-columns: 150px minmax(0, 1fr) !important;
    align-items: center !important;
    gap: 12px !important;
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 14px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 11px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row + .form-group.row {
    margin-top: 10px !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row > .col-form-label {
    width: auto !important;
    padding: 0 !important;
    color: var(--ze-role-ink) !important;
    font-size: 12.5px !important;
    font-weight: 800 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row > [class*="col-sm-"] {
    grid-column: 2 !important;
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) :is(.form-control:not(.select2-hidden-accessible),.form-select:not(.select2-hidden-accessible),.input-group) {
    width: 100% !important;
    min-width: 0 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) :is(.form-control,.form-select,.input-group-text) {
    min-height: 44px !important;
    border-color: var(--ze-role-line) !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
    color: var(--ze-role-ink) !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2,#discord-permissions,#discord-permissions2) select.select2-hidden-accessible {
    position: absolute !important;
    width: 1px !important;
    min-width: 1px !important;
    max-width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row {
    margin: -5px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row > .col-md-6 {
    margin: 0 !important;
    padding: 5px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row > .col-md-6 > .form-label {
    display: block !important;
    margin: 0 0 7px !important;
    color: var(--ze-role-dim) !important;
    font-size: 11px !important;
    font-weight: 750 !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row > .col-md-6 > .form-control {
    min-height: 44px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .mc-preview-wrap {
    margin: 5px 5px 0 !important;
    padding: 13px 14px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .d-flex.align-items-center.justify-content-between.py-3 {
    margin: 8px 5px 3px !important;
    padding: 8px 0 !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) [id^="permRows"] {
    gap: 8px !important;
    padding: 0 5px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) [id^="permRows"] > .perm-card {
    width: 100% !important;
    margin: 0 !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row {
    display: grid !important;
    grid-template-columns: 38px minmax(0, 1.35fr) minmax(120px, .65fr) auto !important;
    gap: 8px !important;
    align-items: center !important;
    padding: 8px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row .drag-handle {
    width: 38px !important;
    height: 38px !important;
    min-width: 38px !important;
    padding: 0 !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 9px !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
    color: var(--ze-role-dim) !important;
    cursor: grab !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row :is(.form-control,.form-select) {
    width: 100% !important;
    min-width: 0 !important;
    min-height: 38px !important;
    border-color: var(--ze-role-line) !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
    color: var(--ze-role-ink) !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row .btn-delete {
    min-height: 38px !important;
    margin: 0 !important;
    border-radius: 9px !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) > .row {
    margin: -5px !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) > .row > [class*="col-"] {
    padding: 5px !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) > .row > .col-12:not(:first-child) {
    padding: 14px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 11px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .form-label {
    margin-bottom: 7px !important;
    color: var(--ze-role-ink) !important;
    font-size: 12px !important;
    font-weight: 800 !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) :is(.form-select,.select2-container .select2-selection) {
    min-height: 44px !important;
    border-color: var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .col-md-6 > .form-check {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    min-height: 70px !important;
    margin: 0 !important;
    padding: 13px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 11px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .form-switch .form-check-input {
    flex: 0 0 auto !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .form-check-label {
    margin: 0 !important;
    color: var(--ze-role-ink) !important;
    font-size: 12.5px !important;
    line-height: 1.35 !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) > .card-body {
    display: grid !important;
    gap: 12px !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .live-bar {
    min-height: 68px !important;
    margin: 0 !important;
    padding: 11px 13px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .live-left {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .live-left > img:not(.avatar-frame-overlay) {
    width: 44px !important;
    height: 44px !important;
    max-width: 44px !important;
    max-height: 44px !important;
    border-radius: 50% !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .d-flex.align-items-center.justify-content-between.mb-3 {
    margin: 0 0 8px !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) #htmlCode {
    min-height: 300px !important;
    resize: vertical !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
    line-height: 1.65 !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) #htmlCode:focus,
html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .form-control:focus,
html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) .form-control:focus {
    border-color: var(--ze-role-primary) !important;
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--ze-role-primary) 10%, transparent) !important;
}

@media (max-width: 767.98px) {
    html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }

    html body .drawer.ze-role-drawer .tab-content > .tab-pane:not([id^="genel-permissions"]) {
        padding: 12px !important;
    }

    html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row,
    html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row > [class*="col-sm-"] {
        grid-column: 1 !important;
    }

    html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row .drag-handle {
        width: 100% !important;
    }
}

/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Perms/roles_update.php@@*/
.af-picker {
    position: relative
}

.af-trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: .75rem 1rem;
    font-size: 1.1rem;
    font-weight: 500;
    line-height: 1.5;
    color: var(--bs-black);
    background-clip: padding-box;
    border: 1px solid var(--variant-support-menu);
    background-color: var(--variant-support-menu);
    appearance: none;
    border-radius: .65rem;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, .075);
    transition: border-color .15s, box-shadow .15s
}

.af-trigger img {
    width: 28px;
    height: 28px;
    object-fit: contain;
    border-radius: 6px
}

.af-trigger .af-label {
    font-size: 1.1rem
}

.af-panel {
    position: absolute;
    z-index: 50;
    inset: calc(100% + 6px) auto auto 0;
    max-height: 320px;
    overflow: auto;
    padding: 10px;
    border-radius: .6rem;
    border: 1px solid var(--variant-card-border, #ddd);
    background: var(--variant-bg);
    box-shadow: 0 10px 30px rgba(0, 0, 0, .18);
    display: none
}

.af-panel.open {
    display: block
}

.af-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px
}

.af-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    border-radius: .6rem;
    border: 1px solid transparent;
    background: rgba(255, 255, 255, .04);
    cursor: pointer
}

.af-item:hover {
    border-color: var(--variant-card-border, #ccc);
    background: rgba(0, 0, 0, .04)
}

.af-item img {
    width: 40px;
    height: 40px;
    object-fit: contain;
    border-radius: 8px
}

.af-item .af-name {
    font-size: .86rem
}

.af-item.active {
    outline: 2px solid var(--bs-primary, #4dabf7)
}

.af-none {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px;
    border-radius: .5rem;
    margin-bottom: 8px;
    background: rgba(0, 0, 0, .04);
    cursor: pointer
}

#drawer_perms_add .live-left,
#drawer_perms_update .live-left {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    overflow: visible
}

#drawer_perms_add .live-left>img.rounded-circle.img-fluid.border.border-2.border-white,
#drawer_perms_update .live-left>img.rounded-circle.img-fluid.border.border-2.border-white {
    position: relative;
    z-index: 2
}

#drawer_perms_add .live-left>img.avatar-frame-overlay,
#drawer_perms_update .live-left>img.avatar-frame-overlay {
    position: absolute;
    left: 0;
    top: 0;
    width: 0;
    height: 0;
    pointer-events: none;
    display: block;
    object-fit: contain;
    z-index: 3;
    border-radius: 0
}

                                                 
#drawer_perms_update #roleUIRoot {
    --ze-role-surface: var(--ze-drawer-soft, var(--sq-bg-soft, var(--bs-card-bg, var(--bs-body-bg, #111113))));
    --ze-role-input: var(--sq-input-bg, var(--ze-drawer-bg, var(--bs-body-bg, #18181b)));
    --ze-role-border: var(--ze-drawer-border, var(--sq-border, var(--bs-border-color, #27272a)));
    --ze-role-accent: var(--ze-drawer-accent, var(--sq-primary, var(--bs-primary, #cceb22)));
    min-width: 0 !important;
    overflow-x: hidden !important;
}

#drawer_perms_update #roleUIRoot > .px-1 {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 16px !important;
    margin: 14px 0 0 !important;
    padding: 0 !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .live-bar,
#drawer_perms_update #roleUIRoot > .px-1 > .form-group.row.mb-6 {
    grid-column: 1 / -1 !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .live-bar,
#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6,
#drawer_perms_update #roleUIRoot > .px-1 > .mt-6.mb-6.col-12,
#drawer_perms_update #roleUIRoot > .px-1 > .form-group.row.mb-6 {
    min-width: 0 !important;
    margin: 0 !important;
    padding: 18px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 14px !important;
    background: var(--ze-role-surface) !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.10) !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6,
#drawer_perms_update #roleUIRoot > .px-1 > .mt-6.mb-6.col-12 {
    min-height: 238px !important;
}

#drawer_perms_update #roleUIRoot > .px-1 > .form-group.row.mb-6 > .col-sm-10,
#drawer_perms_update #roleUIRoot > .px-1 > .col-12.mb-6 > .row > [class*="col-"] {
    width: 100% !important;
    max-width: none !important;
    padding-left: 0 !important;
    padding-right: 0 !important;
}

#drawer_perms_update #roleUIRoot .badge-row {
    display: grid !important;
    grid-template-columns: 148px minmax(0, 1fr) !important;
    gap: 20px !important;
    width: 100% !important;
}

#drawer_perms_update #roleUIRoot .badge-card,
#drawer_perms_update #roleUIRoot .badge-card .preview {
    width: 148px !important;
    max-width: 148px !important;
    height: 148px !important;
}

#drawer_perms_update #roleUIRoot .badge-side {
    min-width: 0 !important;
    padding: 14px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 12px !important;
    background: var(--ze-role-input) !important;
}

#drawer_perms_update #roleUIRoot > .px-4 {
    display: grid !important;
    grid-template-columns: minmax(0,1fr) minmax(170px,230px) !important;
    gap: 14px !important;
    margin: 16px 0 0 !important;
    padding: 0 !important;
}

#drawer_perms_update #roleUIRoot > .px-4 > .form-group.row.mb-6,
#drawer_perms_update #roleUIRoot > .px-4 > .col-md-12,
#drawer_perms_update #roleUIRoot > .px-4 > .card-body {
    min-width: 0 !important;
    margin: 0 !important;
    padding: 15px !important;
    border: 1px solid var(--ze-role-border) !important;
    border-radius: 13px !important;
    background: var(--ze-role-surface) !important;
}

#drawer_perms_update #roleUIRoot > .px-4 > .form-group.row.mb-6 { grid-column: 1 !important; }
#drawer_perms_update #roleUIRoot > .px-4 > .col-md-12 { grid-column: 2 !important; }
#drawer_perms_update #roleUIRoot > .px-4 > .card-body { grid-column: 1 / -1 !important; }

@media (max-width: 899.98px) {
    #drawer_perms_update #roleUIRoot > .px-1,
    #drawer_perms_update #roleUIRoot > .px-4 { grid-template-columns: minmax(0,1fr) !important; }
    #drawer_perms_update #roleUIRoot > .px-1 > :is(.live-bar,.col-12.mb-6,.mt-6.mb-6.col-12,.form-group.row.mb-6),
    #drawer_perms_update #roleUIRoot > .px-4 > :is(.form-group.row.mb-6,.col-md-12,.card-body) { grid-column: 1 !important; }
    #drawer_perms_update #roleUIRoot > .px-1 > :is(.col-12.mb-6,.mt-6.mb-6.col-12) { min-height: 0 !important; }
}
                                                                                
html body .drawer.ze-role-drawer {
    --ze-role-panel: var(--ze-drawer-soft, var(--sq-bg-soft, var(--bs-tertiary-bg)));
    --ze-role-field: var(--sq-input-bg, var(--ze-drawer-bg, var(--bs-body-bg)));
    --ze-role-line: var(--ze-drawer-border, var(--sq-border, var(--bs-border-color)));
    --ze-role-ink: var(--ze-drawer-text, var(--sq-text-main, var(--bs-body-color)));
    --ze-role-dim: var(--ze-drawer-muted, var(--sq-text-muted, var(--bs-secondary-color)));
    --ze-role-primary: var(--ze-drawer-accent, var(--sq-primary, var(--bs-primary)));
}

html body .drawer.ze-role-drawer > .card > .card-body > .card {
    padding: 14px !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

html body :is(#drawer_perms_add,#drawer_perms_update) > .card > .card-body > .card > .tab-content {
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    align-self: stretch !important;
}

html body :is(#drawer_perms_add,#drawer_perms_update) > .card > .card-body > .card > .tab-content > .tab-pane {
    width: 100% !important;
    max-width: none !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) {
    position: static !important;
    display: grid !important;
    grid-template-columns: repeat(6, minmax(0, 1fr)) !important;
    gap: 5px !important;
    width: 100% !important;
    margin: 0 0 14px !important;
    padding: 5px !important;
    overflow: visible !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 12px !important;
    background: var(--ze-role-panel) !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-item {
    min-width: 0 !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 38px !important;
    margin: 0 !important;
    padding: 7px 8px !important;
    border: 1px solid transparent !important;
    border-radius: 8px !important;
    background: transparent !important;
    color: var(--ze-role-dim) !important;
    font-size: 12px !important;
    font-weight: 750 !important;
    white-space: nowrap !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-link:hover {
    color: var(--ze-role-ink) !important;
    background: color-mix(in srgb, var(--ze-role-field) 82%, transparent) !important;
}

html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) .nav-link.active {
    border-color: color-mix(in srgb, var(--ze-role-primary) 42%, var(--ze-role-line)) !important;
    background: color-mix(in srgb, var(--ze-role-primary) 11%, var(--ze-role-field)) !important;
    color: var(--ze-role-primary) !important;
}

html body .drawer.ze-role-drawer .tab-content > .tab-pane:not([id^="genel-permissions"]) {
    min-width: 0 !important;
    padding: 16px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 13px !important;
    background: var(--ze-role-panel) !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permissions-field {
    display: block !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-search-wrap {
    width: 100% !important;
    margin: 0 0 12px !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-search-wrap :is(.form-control,.ze-search-input) {
    width: 100% !important;
    min-height: 44px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid {
    margin: 0 -5px !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-12:first-child {
    padding: 5px !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-12:first-child > .form-check {
    min-height: 50px !important;
    padding: 11px 13px !important;
    border: 1px solid color-mix(in srgb, var(--ze-role-primary) 28%, var(--ze-role-line)) !important;
    border-radius: 10px !important;
    background: color-mix(in srgb, var(--ze-role-primary) 7%, var(--ze-role-field)) !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-sm-6 {
    padding: 5px !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-sm-6 > .form-check {
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    width: 100% !important;
    min-height: 52px !important;
    margin: 0 !important;
    padding: 10px 12px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    transition: border-color .15s ease, background-color .15s ease !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .ze-permission-grid > .col-sm-6 > .form-check:hover {
    border-color: color-mix(in srgb, var(--ze-role-primary) 28%, var(--ze-role-line)) !important;
}

html body .drawer.ze-role-drawer :is(#izinler-permissions,#izinler-permissions2) .form-check-label {
    color: var(--ze-role-ink) !important;
    font-size: 12.5px !important;
    line-height: 1.35 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) {
    width: 100% !important;
    max-width: none !important;
}

html body #drawer_perms_add #fiyat-permissions,
html body #drawer_perms_update #fiyat-permissions2 {
    width: 100% !important;
    max-width: none !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row {
    display: grid !important;
    grid-template-columns: 150px minmax(0, 1fr) !important;
    align-items: center !important;
    gap: 12px !important;
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 14px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 11px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row + .form-group.row {
    margin-top: 10px !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row > .col-form-label {
    width: auto !important;
    padding: 0 !important;
    color: var(--ze-role-ink) !important;
    font-size: 12.5px !important;
    font-weight: 800 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row > [class*="col-sm-"] {
    grid-column: 2 !important;
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) :is(.form-control:not(.select2-hidden-accessible),.form-select:not(.select2-hidden-accessible),.input-group) {
    width: 100% !important;
    min-width: 0 !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) :is(.form-control,.form-select,.input-group-text) {
    min-height: 44px !important;
    border-color: var(--ze-role-line) !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
    color: var(--ze-role-ink) !important;
}

html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2,#discord-permissions,#discord-permissions2) select.select2-hidden-accessible {
    position: absolute !important;
    width: 1px !important;
    min-width: 1px !important;
    max-width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row {
    margin: -5px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row > .col-md-6 {
    margin: 0 !important;
    padding: 5px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row > .col-md-6 > .form-label {
    display: block !important;
    margin: 0 0 7px !important;
    color: var(--ze-role-dim) !important;
    font-size: 11px !important;
    font-weight: 750 !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) > .row > .col-md-6 > .form-control {
    min-height: 44px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .mc-preview-wrap {
    margin: 5px 5px 0 !important;
    padding: 13px 14px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .d-flex.align-items-center.justify-content-between.py-3 {
    margin: 8px 5px 3px !important;
    padding: 8px 0 !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) [id^="permRows"] {
    gap: 8px !important;
    padding: 0 5px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) [id^="permRows"] > .perm-card {
    width: 100% !important;
    margin: 0 !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row {
    display: grid !important;
    grid-template-columns: 38px minmax(0, 1.35fr) minmax(120px, .65fr) auto !important;
    gap: 8px !important;
    align-items: center !important;
    padding: 8px !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row .drag-handle {
    width: 38px !important;
    height: 38px !important;
    min-width: 38px !important;
    padding: 0 !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 9px !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
    color: var(--ze-role-dim) !important;
    cursor: grab !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row :is(.form-control,.form-select) {
    width: 100% !important;
    min-width: 0 !important;
    min-height: 38px !important;
    border-color: var(--ze-role-line) !important;
    background: var(--ze-drawer-bg, var(--sq-drawer-bg, var(--bs-body-bg))) !important;
    color: var(--ze-role-ink) !important;
}

html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row .btn-delete {
    min-height: 38px !important;
    margin: 0 !important;
    border-radius: 9px !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) > .row {
    margin: -5px !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) > .row > [class*="col-"] {
    padding: 5px !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) > .row > .col-12:not(:first-child) {
    padding: 14px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 11px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .form-label {
    margin-bottom: 7px !important;
    color: var(--ze-role-ink) !important;
    font-size: 12px !important;
    font-weight: 800 !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) :is(.form-select,.select2-container .select2-selection) {
    min-height: 44px !important;
    border-color: var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .col-md-6 > .form-check {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    min-height: 70px !important;
    margin: 0 !important;
    padding: 13px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 11px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .form-switch .form-check-input {
    flex: 0 0 auto !important;
    margin: 0 !important;
}

html body .drawer.ze-role-drawer :is(#discord-permissions,#discord-permissions2) .form-check-label {
    margin: 0 !important;
    color: var(--ze-role-ink) !important;
    font-size: 12.5px !important;
    line-height: 1.35 !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) > .card-body {
    display: grid !important;
    gap: 12px !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .live-bar {
    min-height: 68px !important;
    margin: 0 !important;
    padding: 11px 13px !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .live-left {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .live-left > img:not(.avatar-frame-overlay) {
    width: 44px !important;
    height: 44px !important;
    max-width: 44px !important;
    max-height: 44px !important;
    border-radius: 50% !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) .d-flex.align-items-center.justify-content-between.mb-3 {
    margin: 0 0 8px !important;
    padding: 0 !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) #htmlCode {
    min-height: 300px !important;
    resize: vertical !important;
    border: 1px solid var(--ze-role-line) !important;
    border-radius: 10px !important;
    background: var(--ze-role-field) !important;
    color: var(--ze-role-ink) !important;
    line-height: 1.65 !important;
    box-shadow: none !important;
}

html body .drawer.ze-role-drawer :is(#html-permissions,#html-permissions2) #htmlCode:focus,
html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .form-control:focus,
html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) .form-control:focus {
    border-color: var(--ze-role-primary) !important;
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--ze-role-primary) 10%, transparent) !important;
}

@media (max-width: 767.98px) {
    html body .drawer.ze-role-drawer :is(#productTabs-permissions,#productTabs-permissions2) {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    }

    html body .drawer.ze-role-drawer .tab-content > .tab-pane:not([id^="genel-permissions"]) {
        padding: 12px !important;
    }

    html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row,
    html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    html body .drawer.ze-role-drawer :is(#fiyat-permissions,#fiyat-permissions2) > .form-group.row > [class*="col-sm-"] {
        grid-column: 1 !important;
    }

    html body .drawer.ze-role-drawer :is(#game-permissions,#game-permissions2) .perm-row .drag-handle {
        width: 100% !important;
    }
}

/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Recovers/two_factor_recover.php@@*/
.qr-card {
    max-width: 300px;
    margin: 30px auto;
    background: linear-gradient(135deg, #f9f9f9, #e0e0e0);
    border: 2px dashed #bbb;
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

.qr-card img {
    width: 140px;
    height: auto;
    margin-bottom: 15px;
}

.qr-card h3 {
    margin: 0 0 12px;
    font-size: 1.2rem;
    color: #333;
}

.qr-card p {
    margin: 0;
    font-size: 0.95rem;
    color: #555;
}

.qr-card .secret-key {
    display: block;
    margin-top: 8px;
    font-weight: bold;
    letter-spacing: 1px;
    font-size: 1rem;
    word-break: break-all;
    color: #222;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Recovers/two_factor_view.php@@*/
.qr-card {
    max-width: 300px;
    margin: 30px auto;
    background: linear-gradient(135deg, #f9f9f9, #e0e0e0);
    border: 2px dashed #bbb;
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

.qr-card img {
    width: 140px;
    height: auto;
    margin-bottom: 15px;
}

.qr-card h3 {
    margin: 0 0 12px;
    font-size: 1.2rem;
    color: #333;
}

.qr-card p {
    margin: 0;
    font-size: 0.95rem;
    color: #555;
}

.qr-card .secret-key {
    display: block;
    margin-top: 8px;
    font-weight: bold;
    letter-spacing: 1px;
    font-size: 1rem;
    word-break: break-all;
    color: #222;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Report/report_update.php@@*/
#drawer_report_panel #reportDrawerContent .card {
    min-height: 0 !important;
    height: auto !important;
}
#drawer_report_panel .rp-card-title { font-size: 1.1rem; font-weight: 700; }
#drawer_report_panel .rp-label { font-size: 12px; color: #8f98a8 !important; }
#drawer_report_panel .rp-value { font-size: 15px; color: #f1f5fb !important; font-weight: 600; }
#drawer_report_panel .rp-small { font-size: 13px; color: #e2e7f0 !important; }
#drawer_report_panel .rp-table th { font-size: 12px; color: #a6afbf !important; }
#drawer_report_panel .rp-table td { color: #e4eaf3 !important; font-size: 13px; }
#drawer_report_panel .rp-action-bar .btn { min-width: 110px; }
#drawer_report_panel .rp-resolved-box {
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 10px;
    padding: 12px 14px;
    background: rgba(11, 11, 11, 0.02);
}

#drawer_report_panel .rp-replay-frame {
    border-radius: 14px;
    overflow: hidden;
    background: #151515;
    height: 540px;
}

#drawer_report_panel .rp-replay-unavailable {
    margin-top: 12px;
}

.swal2-popup.rp-swal-popup {
    width: min(760px, 92vw) !important;
    border-radius: 16px !important;
    padding: 20px 22px 18px !important;
}

.swal2-title.rp-swal-title {
    font-size: 1.35rem !important;
    font-weight: 700 !important;
    margin-bottom: 10px !important;
}

.swal2-html-container.rp-swal-html {
    margin: 0 !important;
    padding: 0 !important;
}

.rp-swal-field {
    text-align: left;
    margin-bottom: 12px;
}

.rp-swal-label {
    display: block;
    font-size: 12px;
    margin: 0 0 6px;
    font-weight: 600;
    letter-spacing: .2px;
}

.rp-swal-select,
.rp-swal-textarea {
    width: 100%;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,.16);
    background: rgba(255,255,255,.04);
    color: #f3f7ff;
    outline: none;
    box-shadow: none;
    padding: 10px 12px;
    font-size: 14px;
}

.rp-swal-select {
    min-height: 44px;
}

.rp-swal-select option {
    color: #111827;
}

.rp-swal-textarea {
    min-height: 130px;
    resize: vertical;
}

.swal2-actions .rp-swal-confirm,
.swal2-actions .rp-swal-cancel {
    min-width: 120px;
    border-radius: 10px !important;
    font-weight: 600 !important;
    padding: 10px 16px !important;
    border: 0 !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Schedules/schedules_update.php@@*/
#[% server:value_schedule_form_id %] .schedule-section { display: none; width: 100%; }
.schedule-webhook-image-input .image-input-wrapper {
    min-height: 250px;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
}

.schedule-popup-image-input .image-input-wrapper {
    min-height: 200px;
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Store/product_categories.php@@*/
#drawer_category_list .card-title a { text-decoration: none; font-size: 17px; font-weight: 600; }
#drawer_category_list .ze-category-tree-list { list-style: none; padding: 0; margin: 0; }
#drawer_category_list .ze-category-tree-list .ze-category-tree-list { margin-left: 22px; padding-left: 12px; border-left: 1px solid var(--bs-border-color); }
#drawer_category_list .ze-category-tree-list:empty { min-height: 6px; }
#drawer_category_list .ze-category-tree-row { display: flex; align-items: center; gap: 12px; margin: 8px 0; padding: 12px; border: 1px solid var(--bs-border-color); border-radius: 12px; background: var(--sq-bg-soft, var(--bs-body-bg)); }
#drawer_category_list .ze-category-tree-main { display: flex; flex: 1; min-width: 0; flex-direction: column; gap: 3px; }
#drawer_category_list .ze-category-tree-main strong { font-size: 14px; font-weight: 500; overflow-wrap: anywhere; }
#drawer_category_list .ze-category-tree-main small { font-size: 12px; color: var(--bs-secondary-color); }
#drawer_category_list .ze-category-tree-grip { display: grid; place-items: center; width: 32px; height: 36px; flex: 0 0 32px; padding: 0; border: 0; border-radius: 8px; color: var(--bs-secondary-color); background: transparent; cursor: grab; touch-action: none; }
#drawer_category_list .ze-category-tree-actions { display: flex; flex: 0 0 auto; gap: 6px; }
#drawer_category_list .ze-category-tree-actions .btn { width: 34px; height: 34px; padding: 7px; }
#drawer_category_list .ze-category-tree-row svg { width: 18px; height: 18px; }
#drawer_category_list .ze-category-tree-item.is-dragging { opacity: .45; }
#drawer_category_list .ze-category-tree-empty { padding: 24px; text-align: center; color: var(--bs-secondary-color); }
@media (max-width: 575.98px) {
    #drawer_category_list .card-body { padding: 12px; }
    #drawer_category_list .ze-category-tree-row { padding: 8px; gap: 6px; }
    #drawer_category_list .ze-category-tree-list .ze-category-tree-list { margin-left: 10px; padding-left: 6px; }
}
.category-row td {
    padding-left: calc(30px * var(--depth, 0)) !important;
}

.category-hover-target {
    outline: 2px dashed limegreen;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Store/product_copy.php@@*/
.product-price-modern-card {
    border: 1px solid rgba(100, 116, 139, .18);
    border-radius: 14px;
    padding: 14px;
    background: rgba(255,255,255,.035);
}

.product-price-help {
    font-size: 12px;
    opacity: .7;
    margin-top: 6px;
}

.product-price-preview {
    display: inline-flex;
    gap: 8px;
    align-items: center;
    border-radius: 10px;
    padding: 7px 10px;
    background: rgba(76, 215, 167, .10);
    border: 1px solid rgba(76, 215, 167, .20);
    font-weight: 800;
    margin-top: 8px;
}

.product-price-preview .old {
    text-decoration: line-through;
    opacity: .65;
}

.product-price-preview .current {
    font-weight: 900;
}

.zonely-comparison-wrapper {
    --zl-compare-line: var(--bs-border-color, rgba(127, 127, 127, .22));
    --zl-compare-text: var(--bs-body-color);
    --zl-compare-muted: var(--bs-secondary-color, var(--bs-gray-600));
    display: block !important;
    flex: 0 0 auto !important;
    width: 100%;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    margin-top: 1.5rem !important;
    margin-bottom: 1.5rem !important;
    padding: 0 !important;
    overflow: visible !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}

.zonely-comparison-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 44px;
    padding: 0 0 10px;
    border-bottom: 1px solid var(--zl-compare-line);
    background: transparent !important;
}

.zonely-comparison-title {
    color: var(--zl-compare-text);
    font-size: 14px;
    font-weight: 800;
}

.zonely-comparison-toolbar .btn {
    margin: 0 !important;
}

.zonely-comparison-body,
.zonely-comparison-content {
    display: block !important;
    width: 100%;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    padding: 0 !important;
    overflow: visible !important;
    background: transparent !important;
}

.zonely-comparison-scroll {
    display: block;
    width: 100%;
    max-width: 100%;
    height: auto !important;
    min-height: 0 !important;
    margin: 0;
    padding: 12px 0 8px;
    overflow-x: auto;
    overflow-y: hidden;
    overscroll-behavior-inline: contain;
    scrollbar-width: thin;
    scrollbar-color: rgba(var(--bs-primary-rgb, 114, 57, 234), .48) transparent;
}

.zonely-comparison-scroll::-webkit-scrollbar {
    height: 7px;
}

.zonely-comparison-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.zonely-comparison-scroll::-webkit-scrollbar-thumb {
    border-radius: 999px;
    background: rgba(var(--bs-primary-rgb, 114, 57, 234), .42);
}

.zonely-comparison-grid {
    --comparison-products: 2;
    display: flex;
    flex-direction: column;
    width: max-content;
    min-width: 100%;
    height: auto !important;
    min-height: 0 !important;
    gap: 0;
}

.zonely-comparison-row {
    display: grid;
    grid-template-columns: 220px repeat(var(--comparison-products), minmax(190px, 1fr)) 54px;
    width: max-content;
    min-width: 100%;
    height: auto !important;
    min-height: 0 !important;
    align-items: stretch;
}

.zonely-comparison-feature-cell,
.zonely-comparison-product-cell,
.zonely-comparison-actions-cell {
    min-width: 0;
    padding: 10px 12px;
    border: 0;
    border-bottom: 1px solid var(--zl-compare-line);
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}

.zonely-comparison-product-cell,
.zonely-comparison-actions-cell {
    border-left: 1px solid var(--zl-compare-line);
}

.zonely-comparison-feature-cell {
    position: sticky;
    left: 0;
    z-index: 4;
    background: var(--variant-body-bg, var(--bs-body-bg)) !important;
}

.zonely-comparison-actions-cell {
    position: sticky;
    right: 0;
    z-index: 4;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: var(--variant-body-bg, var(--bs-body-bg)) !important;
}

.zonely-comparison-feature-head,
.zonely-comparison-actions-head,
.zonely-comparison-product-head {
    min-height: 72px;
    border-top: 1px solid var(--zl-compare-line);
}

.zonely-comparison-feature-head {
    display: flex;
    align-items: center;
    color: var(--zl-compare-text);
    font-size: 13px;
    font-weight: 800;
}

.zonely-comparison-product-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.zonely-comparison-product-name {
    width: 100%;
    overflow: hidden;
    color: var(--zl-compare-text);
    font-size: 12px;
    font-weight: 800;
    line-height: 1.3;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.zonely-comparison-product-price {
    margin-top: 4px;
    color: var(--bs-primary);
    font-size: 15px;
    font-weight: 900;
    line-height: 1.15;
}

.zonely-comparison-feature-row .zonely-comparison-feature-cell,
.zonely-comparison-feature-row .zonely-comparison-product-cell,
.zonely-comparison-feature-row .zonely-comparison-actions-cell {
    min-height: 54px;
}

.zonely-comparison-product-cell {
    display: flex;
    align-items: center;
}

.zonely-comparison-product-cell .feature-value,
.zonely-comparison-feature-cell .feature-name,
.zonely-comparison-feature-cell .feature-description {
    width: 100%;
    border-color: var(--zl-compare-line) !important;
    background: var(--variant-bg, transparent) !important;
    color: var(--zl-compare-text) !important;
    box-shadow: none !important;
}

.zonely-comparison-product-cell .feature-value {
    min-height: 36px;
}

.zonely-comparison-feature-cell .feature-description {
    min-height: 66px;
    resize: vertical;
}

.zonely-comparison-product-cell .feature-value::placeholder,
.zonely-comparison-feature-cell .feature-name::placeholder,
.zonely-comparison-feature-cell .feature-description::placeholder {
    color: var(--zl-compare-muted) !important;
    opacity: .8;
}

.zonely-comparison-description-toggle {
    display: inline-flex;
    margin-top: 6px;
    padding: 0 !important;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
}

.zonely-comparison-action-btn {
    width: 30px;
    height: 30px;
    min-width: 30px;
    padding: 0 !important;
    border-radius: 7px !important;
    background: transparent !important;
}

.zonely-comparison-wrapper + #minecraftProductContainer,
.zonely-comparison-wrapper + #minecraftProductContainer2 {
    height: auto !important;
    min-height: 0 !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
}

#sortableProducts,
#sortableProducts2 {
    height: auto !important;
    min-height: 0 !important;
    align-items: flex-start !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

@media (max-width: 991.98px) {
    .zonely-comparison-row {
        grid-template-columns: 180px repeat(var(--comparison-products), minmax(170px, 1fr)) 48px;
    }

    .zonely-comparison-feature-cell,
    .zonely-comparison-product-cell,
    .zonely-comparison-actions-cell {
        padding: 8px 9px;
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Store/product_search.php@@*/
.card-footer {
    position: static !important;
    top: auto !important;
    bottom: auto !important;
}

.modal-backdrop {
    z-index: 107 !important;
}

.modal {

    z-index: 109 !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Store/product_update.php@@*/
.product-price-modern-card {
    border: 1px solid rgba(100, 116, 139, .18);
    border-radius: 14px;
    padding: 14px;
    background: rgba(255,255,255,.035);
}

.product-price-help {
    font-size: 12px;
    opacity: .7;
    margin-top: 6px;
}

.product-price-preview {
    display: inline-flex;
    gap: 8px;
    align-items: center;
    border-radius: 10px;
    padding: 7px 10px;
    background: rgba(76, 215, 167, .10);
    border: 1px solid rgba(76, 215, 167, .20);
    font-weight: 800;
    margin-top: 8px;
}

.product-price-preview .old {
    text-decoration: line-through;
    opacity: .65;
}

.product-price-preview .current {
    font-weight: 900;
}

.zonely-comparison-wrapper {
    --zl-compare-line: var(--bs-border-color, rgba(127, 127, 127, .22));
    --zl-compare-text: var(--bs-body-color);
    --zl-compare-muted: var(--bs-secondary-color, var(--bs-gray-600));
    display: block !important;
    flex: 0 0 auto !important;
    width: 100%;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    margin-top: 1.5rem !important;
    margin-bottom: 1.5rem !important;
    padding: 0 !important;
    overflow: visible !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}

.zonely-comparison-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 44px;
    padding: 0 0 10px;
    border-bottom: 1px solid var(--zl-compare-line);
    background: transparent !important;
}

.zonely-comparison-title {
    color: var(--zl-compare-text);
    font-size: 14px;
    font-weight: 800;
}

.zonely-comparison-toolbar .btn {
    margin: 0 !important;
}

.zonely-comparison-body,
.zonely-comparison-content {
    display: block !important;
    width: 100%;
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    padding: 0 !important;
    overflow: visible !important;
    background: transparent !important;
}

.zonely-comparison-scroll {
    display: block;
    width: 100%;
    max-width: 100%;
    height: auto !important;
    min-height: 0 !important;
    margin: 0;
    padding: 12px 0 8px;
    overflow-x: auto;
    overflow-y: hidden;
    overscroll-behavior-inline: contain;
    scrollbar-width: thin;
    scrollbar-color: rgba(var(--bs-primary-rgb, 114, 57, 234), .48) transparent;
}

.zonely-comparison-scroll::-webkit-scrollbar {
    height: 7px;
}

.zonely-comparison-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.zonely-comparison-scroll::-webkit-scrollbar-thumb {
    border-radius: 999px;
    background: rgba(var(--bs-primary-rgb, 114, 57, 234), .42);
}

.zonely-comparison-grid {
    --comparison-products: 2;
    display: flex;
    flex-direction: column;
    width: max-content;
    min-width: 100%;
    height: auto !important;
    min-height: 0 !important;
    gap: 0;
}

.zonely-comparison-row {
    display: grid;
    grid-template-columns: 220px repeat(var(--comparison-products), minmax(190px, 1fr)) 54px;
    width: max-content;
    min-width: 100%;
    height: auto !important;
    min-height: 0 !important;
    align-items: stretch;
}

.zonely-comparison-feature-cell,
.zonely-comparison-product-cell,
.zonely-comparison-actions-cell {
    min-width: 0;
    padding: 10px 12px;
    border: 0;
    border-bottom: 1px solid var(--zl-compare-line);
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}

.zonely-comparison-product-cell,
.zonely-comparison-actions-cell {
    border-left: 1px solid var(--zl-compare-line);
}

.zonely-comparison-feature-cell {
    position: sticky;
    left: 0;
    z-index: 4;
    background: var(--variant-body-bg, var(--bs-body-bg)) !important;
}

.zonely-comparison-actions-cell {
    position: sticky;
    right: 0;
    z-index: 4;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: var(--variant-body-bg, var(--bs-body-bg)) !important;
}

.zonely-comparison-feature-head,
.zonely-comparison-actions-head,
.zonely-comparison-product-head {
    min-height: 72px;
    border-top: 1px solid var(--zl-compare-line);
}

.zonely-comparison-feature-head {
    display: flex;
    align-items: center;
    color: var(--zl-compare-text);
    font-size: 13px;
    font-weight: 800;
}

.zonely-comparison-product-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.zonely-comparison-product-name {
    width: 100%;
    overflow: hidden;
    color: var(--zl-compare-text);
    font-size: 12px;
    font-weight: 800;
    line-height: 1.3;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.zonely-comparison-product-price {
    margin-top: 4px;
    color: var(--bs-primary);
    font-size: 15px;
    font-weight: 900;
    line-height: 1.15;
}

.zonely-comparison-feature-row .zonely-comparison-feature-cell,
.zonely-comparison-feature-row .zonely-comparison-product-cell,
.zonely-comparison-feature-row .zonely-comparison-actions-cell {
    min-height: 54px;
}

.zonely-comparison-product-cell {
    display: flex;
    align-items: center;
}

.zonely-comparison-product-cell .feature-value,
.zonely-comparison-feature-cell .feature-name,
.zonely-comparison-feature-cell .feature-description {
    width: 100%;
    border-color: var(--zl-compare-line) !important;
    background: var(--variant-bg, transparent) !important;
    color: var(--zl-compare-text) !important;
    box-shadow: none !important;
}

.zonely-comparison-product-cell .feature-value {
    min-height: 36px;
}

.zonely-comparison-feature-cell .feature-description {
    min-height: 66px;
    resize: vertical;
}

.zonely-comparison-product-cell .feature-value::placeholder,
.zonely-comparison-feature-cell .feature-name::placeholder,
.zonely-comparison-feature-cell .feature-description::placeholder {
    color: var(--zl-compare-muted) !important;
    opacity: .8;
}

.zonely-comparison-description-toggle {
    display: inline-flex;
    margin-top: 6px;
    padding: 0 !important;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none !important;
}

.zonely-comparison-action-btn {
    width: 30px;
    height: 30px;
    min-width: 30px;
    padding: 0 !important;
    border-radius: 7px !important;
    background: transparent !important;
}

.zonely-comparison-wrapper + #minecraftProductContainer,
.zonely-comparison-wrapper + #minecraftProductContainer2 {
    height: auto !important;
    min-height: 0 !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
}

#sortableProducts,
#sortableProducts2 {
    height: auto !important;
    min-height: 0 !important;
    align-items: flex-start !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
}

@media (max-width: 991.98px) {
    .zonely-comparison-row {
        grid-template-columns: 180px repeat(var(--comparison-products), minmax(170px, 1fr)) 48px;
    }

    .zonely-comparison-feature-cell,
    .zonely-comparison-product-cell,
    .zonely-comparison-actions-cell {
        padding: 8px 9px;
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Store/product_view_unified.php@@*/
.zonely-shop-swal-popup {
    width: min(1060px, calc(100vw - 30px)) !important;
    max-width: 1060px !important;
}

.zonely-shop-swal-card {
    --zl-shop-bg: #ffffff;
    --zl-shop-soft: #f5f8fa;
    --zl-shop-line: rgba(24, 28, 50, .12);
    --zl-shop-text: #181c32;
    --zl-shop-muted: #7e8299;
    width: 100% !important;
    max-width: 1060px !important;
    color: var(--zl-shop-text) !important;
}

.zonely-shop-swal-scroll {
    position: relative;
    z-index: 1;
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) 390px;
    align-items: start;
    gap: 20px 24px;
    padding: 22px 24px 26px !important;
    background: #ffffff !important;
}

.zonely-shop-swal-scroll > * {
    grid-column: 1;
    min-width: 0;
}

.zonely-shop-swal-card[data-sales-options="0"] .zonely-shop-swal-scroll {
    grid-template-columns: minmax(0, 1fr);
}

.zonely-shop-product-overview {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
    align-content: start;
}

.zonely-shop-product-media {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    width: min(280px, 100%);
    min-height: 220px;
    overflow: visible;
    border: 0;
    border-radius: 0;
    background: transparent;
}

.zonely-shop-product-media img {
    display: block;
    width: 100%;
    height: auto;
    min-height: 0;
    max-height: 280px;
    object-fit: contain;
    object-position: left center;
    padding: 0;
    border: 0;
    border-radius: 0;
    background: transparent;
}

.zonely-shop-product-media-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 84px;
    height: 84px;
    border-radius: 0;
    color: var(--zl-shop-primary, #7239ea);
    background: transparent;
}

.zonely-shop-product-meta {
    display: grid;
    gap: 12px;
    width: min(560px, 100%);
}

.zonely-shop-product-title {
    color: var(--zl-shop-text, #181c32) !important;
    font-size: clamp(24px, 2.4vw, 34px);
    line-height: 1.08;
    font-weight: 900;
    word-break: break-word;
}

.zonely-shop-product-description {
    display: block;
    min-height: 0;
    margin: 0 !important;
    padding: 16px 18px !important;
}

.zonely-shop-sales-options-section {
    grid-column: 1 !important;
    grid-row: auto;
    display: grid;
    gap: 14px;
    margin: 0 !important;
    padding: 8px 0 0;
    border: 0;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

.zonely-shop-purchase-panel {
    grid-column: 2 !important;
    grid-row: 1 / span 40;
    position: sticky;
    top: 0;
    display: grid;
    align-content: start;
    gap: 14px;
    min-width: 0;
    margin: 0;
    padding: 0 0 0 24px;
    border: 0;
    border-left: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

.zonely-shop-close-floating {
    position: absolute !important;
    top: 16px;
    right: 16px;
    z-index: 25;
}

.zonely-shop-purchase-panel-head {
    display: none !important;
}

.zonely-shop-sales-options-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.zonely-shop-sales-options-kicker {
    display: block;
    margin-bottom: 3px;
    color: var(--zl-shop-primary, #7239ea);
    font-size: 10px;
    font-weight: 900;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.zonely-shop-sales-options-title {
    color: var(--zl-shop-text, #181c32);
    font-size: 16px;
    font-weight: 900;
}

.zonely-shop-sales-options-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 30px;
    width: 30px;
    height: 30px;
    border-radius: 10px;
    color: var(--zl-shop-primary, #7239ea);
    background: color-mix(in srgb, var(--zl-shop-primary, #7239ea) 12%, transparent);
    font-size: 12px;
    font-weight: 900;
}

.zonely-shop-sales-options-note {
    padding: 9px 11px;
    border-radius: 10px;
    color: var(--zl-shop-muted, #7e8299);
    background: var(--zl-shop-bg, #fff);
    font-size: 11px;
    line-height: 1.45;
}

.zonely-shop-sales-options-section > .zonely-shop-section-title {
    position: relative;
    margin: 3px 0 0 !important;
    padding-top: 12px;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    color: var(--zl-shop-text, #181c32);
    font-size: 12px;
    font-weight: 900;
}

.zonely-shop-sales-options-section > .row {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr);
    gap: 9px !important;
    margin: 0 !important;
}

.zonely-shop-sales-options-section > .row > [class*="col-"] {
    width: 100% !important;
    max-width: none !important;
    padding: 0 !important;
}

[data-zonely-sales-variant],
[data-zonely-sales-question],
[data-zonely-sales-extra] {
    padding: 12px 0 !important;
    border: 0;
    border-bottom: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 0;
    background: transparent;
    transition: none;
}

[data-zonely-sales-variant]:focus-within,
[data-zonely-sales-question]:focus-within,
[data-zonely-sales-extra]:focus-within {
    border-color: var(--zl-shop-line, rgba(127,127,127,.16));
    box-shadow: none;
    transform: none;
}

.zonely-shop-sales-options-section .zonely-shop-field {
    gap: 7px !important;
}

.zonely-shop-sales-options-section .zonely-shop-field > span,
.zonely-shop-sales-options-section .form-label {
    color: var(--zl-shop-text, #181c32) !important;
    font-size: 11px !important;
    font-weight: 850 !important;
}

.zonely-shop-sales-options-section .form-control,
.zonely-shop-sales-options-section .form-select {
    min-height: 40px !important;
    border-color: var(--zl-shop-line, rgba(127,127,127,.16)) !important;
    border-radius: 10px !important;
    background: var(--zl-shop-soft, #f5f8fa) !important;
    color: var(--zl-shop-text, #181c32) !important;
    font-size: 12px !important;
    box-shadow: none !important;
}

.zonely-shop-sales-options-section textarea.form-control {
    min-height: 82px !important;
    resize: vertical;
}

[data-zonely-sales-extra] > .d-flex {
    flex-wrap: nowrap !important;
    align-items: center !important;
}

[data-zonely-sales-extra] > .d-flex > div:first-child {
    min-width: 0;
}

.zonely-sales-extra-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
    flex: 0 0 auto;
    min-width: 0;
    min-height: 0;
    margin: 0;
    padding: 0;
    border: 0;
    border-radius: 0;
    color: var(--zl-shop-text, #181c32);
    background: transparent;
    font-size: 11px;
    font-weight: 850;
    cursor: pointer;
}

.zonely-sales-extra-toggle:has(input:checked) {
    border-color: transparent;
    color: var(--zl-shop-primary, #7239ea);
    background: transparent;
}

.zonely-sales-extra-toggle .form-check-input {
    margin: 0 !important;
}

.zonely-sales-extra-quantity {
    flex: 0 0 92px;
    width: 92px !important;
    max-width: 92px !important;
}

.zonely-sales-extra-card {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 14px;
    padding: 0;
    border: 0;
    background: transparent;
}

.zonely-sales-extra-content {
    display: grid;
    gap: 4px;
    min-width: 0;
}

.zonely-sales-extra-name {
    margin: 0 !important;
    color: var(--zl-shop-text, #181c32);
    font-size: 13px !important;
    font-weight: 900 !important;
}

.zonely-sales-extra-description {
    color: var(--zl-shop-muted, #7e8299);
    font-size: 11px;
    line-height: 1.45;
    word-break: break-word;
}

.zonely-sales-extra-price {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    padding: 0;
    border-radius: 0;
    color: var(--zl-shop-primary, #7239ea);
    background: transparent;
    font-size: 11px;
    font-weight: 900;
}

.zonely-sales-extra-action {
    flex: 0 0 auto;
}

.zonely-shop-sales-options-section {
    align-content: start;
}

.zonely-shop-side-actions {
    position: static;
    z-index: 4;
    display: grid;
    gap: 12px;
    margin-top: 4px;
    padding-top: 14px;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    background: var(--zl-shop-soft, #f5f8fa);
}

.zonely-shop-side-label {
    display: block;
    margin-bottom: 7px;
    color: var(--zl-shop-text, #181c32);
    font-size: 11px;
    font-weight: 900;
}

.zonely-shop-side-coupon {
    display: grid;
    gap: 6px;
    padding: 12px 0 0;
    border: 0;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 0;
    background: transparent;
}

.zonely-shop-side-coupon .zonely-shop-coupon-control {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) auto;
    gap: 8px !important;
    align-items: stretch;
}

.zonely-shop-side-coupon .zonely-shop-coupon-input {
    min-width: 0;
    min-height: 40px;
    border-radius: 10px !important;
}

.zonely-shop-side-coupon .zonely-shop-coupon-apply,
.zonely-shop-side-coupon .zonely-shop-coupon-remove {
    min-width: 78px;
    min-height: 40px;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    font-size: 11px;
    font-weight: 900;
}

.zonely-shop-side-coupon .zonely-shop-coupon-message {
    font-size: 10px;
    line-height: 1.4;
}

.zonely-shop-side-actions-buttons {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
    width: 100%;
}

.zonely-shop-side-actions-buttons .btn {
    width: 100% !important;
    min-width: 0 !important;
    min-height: 46px;
    margin: 0 !important;
    padding: 10px 12px !important;
    border-radius: 12px !important;
    font-size: 12px;
    font-weight: 900;
    white-space: nowrap;
}

.zonely-shop-side-actions-buttons .zonely-shop-buy-button:only-child {
    grid-column: 1 / -1;
}

.zonely-shop-side-actions-only {
    align-content: start;
}

.zonely-shop-side-actions-only .zonely-shop-side-actions {
    margin-top: 8px;
}

.zonely-shop-swal-footer {
    display: none !important;
}

.zonely-shop-quantity-section,
.zonely-shop-price-card,
.zonely-shop-fields-section {
    margin-top: 0 !important;
}

.zonely-shop-purchase-panel .zonely-shop-quantity-section,
.zonely-shop-purchase-panel .zonely-shop-price-card,
.zonely-shop-purchase-panel .zonely-shop-side-actions {
    width: 100%;
    min-width: 0;
}

.zonely-shop-purchase-panel .zonely-shop-quantity-section {
    padding: 0 0 14px;
    border: 0;
    border-bottom: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 0;
    background: transparent;
}

.zonely-shop-quantity-before-actions {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    width: 100%;
    margin: 0 !important;
    padding: 12px 0 !important;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16)) !important;
    border-bottom: 0 !important;
}

.zonely-shop-quantity-before-actions .zonely-shop-section-title {
    margin: 0 !important;
    font-size: 12px;
    font-weight: 900;
}

.zonely-shop-quantity-before-actions .zonely-shop-quantity {
    flex: 0 0 142px;
    width: 142px !important;
    margin: 0 !important;
}

.zonely-shop-purchase-panel .zonely-shop-price-card {
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

.zonely-shop-purchase-panel .zonely-shop-side-actions {
    padding-top: 14px;
    background: transparent;
}

.zonely-shop-price-card {
    overflow: hidden;
}

.zonely-shop-cashback-box {
    display: grid;
    grid-template-columns: 34px minmax(0, 1fr) auto;
    align-items: center;
    gap: 10px;
    margin: 10px 0 0;
    padding: 12px 0 0;
    border: 0;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 0;
    background: transparent;
}

.zonely-shop-cashback-icon {
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    width: 34px;
    height: 34px;
    border-radius: 0;
    color: #169b6b;
    background: transparent;
    font-size: 18px;
    font-weight: 900;
}

.zonely-shop-cashback-copy {
    min-width: 0;
}

.zonely-shop-cashback-title {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    color: var(--zl-shop-text, #181c32);
    font-size: 11px;
    font-weight: 900;
}

.zonely-shop-cashback-title span {
    display: inline-flex;
    align-items: center;
    min-height: 21px;
    padding: 2px 7px;
    border-radius: 999px;
    color: #169b6b;
    background: color-mix(in srgb, #17a673 12%, transparent);
    font-size: 10px;
    font-weight: 900;
}

.zonely-shop-cashback-copy small {
    display: block;
    margin-top: 3px;
    color: var(--zl-shop-muted, #7e8299);
    font-size: 9px;
    line-height: 1.35;
}

.zonely-shop-cashback-amount {
    color: #169b6b;
    font-size: 12px;
    font-weight: 900;
    white-space: nowrap;
}

@media (max-width: 900px) {
    .zonely-shop-swal-popup {
        width: min(720px, calc(100vw - 24px)) !important;
        max-width: 720px !important;
    }

    .zonely-shop-swal-scroll {
        grid-template-columns: minmax(0, 1fr);
    }

    .zonely-shop-sales-options-section,
    .zonely-shop-purchase-panel {
        grid-column: 1 !important;
        grid-row: auto;
    }

    .zonely-shop-purchase-panel {
        position: static;
        padding-left: 0;
        border-left: 0;
        border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
        padding-top: 18px;
    }

    .zonely-shop-side-actions {
        position: static;
    }
}

@media (max-width: 575.98px) {
    .zonely-shop-product-overview {
        grid-template-columns: minmax(0, 1fr);
    }

    .zonely-shop-product-media,
    .zonely-shop-product-media img {
        min-height: 170px;
    }

    .zonely-shop-product-meta {
        width: 100%;
    }

    .zonely-sales-extra-card {
        grid-template-columns: minmax(0, 1fr);
        align-items: stretch;
    }

    .zonely-sales-extra-toggle,
    .zonely-sales-extra-quantity {
        width: 100% !important;
        max-width: none !important;
    }

    .zonely-shop-side-actions-buttons {
        grid-template-columns: minmax(0, 1fr);
    }

    .zonely-shop-quantity-before-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .zonely-shop-quantity-before-actions .zonely-shop-quantity {
        width: 100% !important;
        max-width: none !important;
        flex-basis: auto;
    }

    .zonely-shop-cashback-box {
        grid-template-columns: 30px minmax(0, 1fr);
    }

    .zonely-shop-cashback-amount {
        grid-column: 2;
        justify-self: start;
    }

    .zonely-shop-side-coupon .zonely-shop-coupon-control {
        grid-template-columns: minmax(0, 1fr);
    }

    .zonely-shop-side-coupon .zonely-shop-coupon-apply,
    .zonely-shop-side-coupon .zonely-shop-coupon-remove {
        width: 100%;
    }
}

.zonely-shop-swal-card {
    --zl-shop-bg: #fff;
    --zl-shop-soft: #f5f7fb;
    --zl-shop-line: rgba(24, 28, 50, .12);
    --zl-shop-text: #181c32;
    --zl-shop-muted: #697386;
    background: var(--zl-shop-bg) !important;
    color: var(--zl-shop-text) !important;
}

.zonely-shop-swal-header,
.zonely-shop-swal-footer,
.zonely-shop-close-button,
.zonely-shop-price-card,
.zonely-shop-description,
.zonely-shop-quantity-section,
.zonely-shop-field .form-control,
.zonely-shop-field .form-select,
.zonely-shop-coupon-input,
.zonely-shop-price-total {
    border-color: var(--zl-shop-line) !important;
    color: var(--zl-shop-text) !important;
}

.zonely-shop-field .form-control,
.zonely-shop-field .form-select,
.zonely-shop-coupon-input {
    background: var(--zl-shop-soft) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card,
[data-bs-theme="dark"] .zonely-shop-swal-card,
body.dark-mode .zonely-shop-swal-card,
body.dark .zonely-shop-swal-card {
    --zl-shop-bg: #15171c !important;
    --zl-shop-soft: #1d2027 !important;
    --zl-shop-line: rgba(255, 255, 255, .09) !important;
    --zl-shop-text: #f4f6fb !important;
    --zl-shop-muted: #9298a6 !important;
    color-scheme: dark;
    background: #15171c !important;
    color: #f4f6fb !important;
    border-color: rgba(255, 255, 255, .09) !important;
}

html.dark-theme .zonely-shop-swal-card,
body.dark-theme .zonely-shop-swal-card {
    --zl-shop-bg: #11141b !important;
    --zl-shop-soft: #1a1f29 !important;
    --zl-shop-line: rgba(255,255,255,.11) !important;
    --zl-shop-text: #f5f7fb !important;
    --zl-shop-muted: #a4adbd !important;
    color-scheme: dark;
    background: var(--zl-shop-bg) !important;
    color: var(--zl-shop-text) !important;
}

html.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,
html.dark-theme .zonely-shop-swal-card .zonely-shop-price-card,
html.dark-theme .zonely-shop-swal-card .zonely-shop-description,
html.dark-theme .zonely-shop-swal-card .zonely-shop-quantity-section,
body.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark-theme .zonely-shop-swal-card .zonely-shop-price-card,
body.dark-theme .zonely-shop-swal-card .zonely-shop-description,
body.dark-theme .zonely-shop-swal-card .zonely-shop-quantity-section {
    background: var(--zl-shop-bg) !important;
    color: var(--zl-shop-text) !important;
    border-color: var(--zl-shop-line) !important;
}

html.dark-theme .zonely-shop-swal-card .zonely-shop-price-total,
body.dark-theme .zonely-shop-swal-card .zonely-shop-price-total {
    background: #1d2430 !important;
    color: var(--zl-shop-text) !important;
}

html.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,
html.dark-theme .zonely-shop-swal-card .zonely-shop-section-title,
html.dark-theme .zonely-shop-swal-card .zonely-shop-side-label,
html.dark-theme .zonely-shop-swal-card .zonely-shop-price-row,
body.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,
body.dark-theme .zonely-shop-swal-card .zonely-shop-section-title,
body.dark-theme .zonely-shop-swal-card .zonely-shop-side-label,
body.dark-theme .zonely-shop-swal-card .zonely-shop-price-row {
    color: var(--zl-shop-text) !important;
}

html.dark-theme .zonely-shop-swal-card .form-control,
html.dark-theme .zonely-shop-swal-card .form-select,
body.dark-theme .zonely-shop-swal-card .form-control,
body.dark-theme .zonely-shop-swal-card .form-select {
    background: var(--zl-shop-soft) !important;
    color: var(--zl-shop-text) !important;
    border-color: var(--zl-shop-line) !important;
    -webkit-text-fill-color: var(--zl-shop-text) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-header,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-header,
body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-header,
body.dark .zonely-shop-swal-card .zonely-shop-swal-header {
    background: linear-gradient(135deg, #211c32 0%, #17191f 72%) !important;
    border-color: rgba(255, 255, 255, .09) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-scroll,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-footer,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-scroll,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-footer,
body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-footer,
body.dark .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark .zonely-shop-swal-card .zonely-shop-swal-footer {
    background: #15171c !important;
    color: #f4f6fb !important;
    border-color: rgba(255, 255, 255, .09) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-description,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-quantity-section,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-packet-list li,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-description,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-quantity-section,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-packet-list li,
body.dark-mode .zonely-shop-swal-card .zonely-shop-description,
body.dark-mode .zonely-shop-swal-card .zonely-shop-quantity-section,
body.dark-mode .zonely-shop-swal-card .zonely-shop-packet-list li,
body.dark .zonely-shop-swal-card .zonely-shop-description,
body.dark .zonely-shop-swal-card .zonely-shop-quantity-section,
body.dark .zonely-shop-swal-card .zonely-shop-packet-list li {
    background: #1d2027 !important;
    color: #c8cdd8 !important;
    border-color: rgba(255, 255, 255, .09) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-card,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-card,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-card,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-row,
body.dark .zonely-shop-swal-card .zonely-shop-price-card,
body.dark .zonely-shop-swal-card .zonely-shop-price-row {
    background: #17191f !important;
    color: #f4f6fb !important;
    border-color: rgba(255, 255, 255, .09) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-total,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-total,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-total,
body.dark .zonely-shop-swal-card .zonely-shop-price-total {
    background: #211c32 !important;
    color: #f4f6fb !important;
    border-color: rgba(255, 255, 255, .09) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .form-control,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-coupon-input,
[data-bs-theme="dark"] .zonely-shop-swal-card .form-control,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-coupon-input,
body.dark-mode .zonely-shop-swal-card .form-control,
body.dark-mode .zonely-shop-swal-card .zonely-shop-coupon-input,
body.dark .zonely-shop-swal-card .form-control,
body.dark .zonely-shop-swal-card .zonely-shop-coupon-input {
    background: #111318 !important;
    color: #f4f6fb !important;
    border-color: rgba(255, 255, 255, .12) !important;
    -webkit-text-fill-color: #f4f6fb !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .form-control::placeholder,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-coupon-input::placeholder,
[data-bs-theme="dark"] .zonely-shop-swal-card .form-control::placeholder,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-coupon-input::placeholder,
body.dark-mode .zonely-shop-swal-card .form-control::placeholder,
body.dark-mode .zonely-shop-swal-card .zonely-shop-coupon-input::placeholder,
body.dark .zonely-shop-swal-card .form-control::placeholder,
body.dark .zonely-shop-swal-card .zonely-shop-coupon-input::placeholder {
    color: #747b89 !important;
    opacity: 1 !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-title,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-section-title,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row strong,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-total,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-title,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-section-title,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row strong,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-total,
body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-title,
body.dark-mode .zonely-shop-swal-card .zonely-shop-section-title,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-row strong,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-total,
body.dark .zonely-shop-swal-card .zonely-shop-swal-title,
body.dark .zonely-shop-swal-card .zonely-shop-section-title,
body.dark .zonely-shop-swal-card .zonely-shop-price-row strong,
body.dark .zonely-shop-swal-card .zonely-shop-price-total {
    color: #f4f6fb !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row > span,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row small,
html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-description,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row > span,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-row small,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-description,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-row > span,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-row small,
body.dark-mode .zonely-shop-swal-card .zonely-shop-description,
body.dark .zonely-shop-swal-card .zonely-shop-price-row > span,
body.dark .zonely-shop-swal-card .zonely-shop-price-row small,
body.dark .zonely-shop-swal-card .zonely-shop-description {
    color: #9298a6 !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-close-button,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-close-button,
body.dark-mode .zonely-shop-swal-card .zonely-shop-close-button,
body.dark .zonely-shop-swal-card .zonely-shop-close-button {
    background: #1d2027 !important;
    color: #cbd1dc !important;
    border-color: rgba(255, 255, 255, .1) !important;
}

html[data-theme="dark"] .zonely-shop-sales-options-section,
html[data-theme="dark"] .zonely-shop-purchase-panel,
html[data-theme="dark"] .zonely-shop-product-media,
html[data-theme="dark"] .zonely-shop-side-actions,
[data-bs-theme="dark"] .zonely-shop-side-actions,
body.dark-mode .zonely-shop-side-actions,
body.dark .zonely-shop-side-actions,
[data-bs-theme="dark"] .zonely-shop-sales-options-section,
[data-bs-theme="dark"] .zonely-shop-purchase-panel,
[data-bs-theme="dark"] .zonely-shop-product-media,
body.dark-mode .zonely-shop-sales-options-section,
body.dark-mode .zonely-shop-purchase-panel,
body.dark-mode .zonely-shop-product-media,
body.dark .zonely-shop-sales-options-section,
body.dark .zonely-shop-purchase-panel,
body.dark .zonely-shop-product-media {
    background: #1d2027 !important;
    border-color: rgba(255,255,255,.09) !important;
}

html[data-theme="dark"] [data-zonely-sales-variant],
html[data-theme="dark"] [data-zonely-sales-question],
html[data-theme="dark"] [data-zonely-sales-extra],
html[data-theme="dark"] .zonely-shop-sales-options-note,
html[data-theme="dark"] .zonely-shop-side-coupon,
[data-bs-theme="dark"] [data-zonely-sales-variant],
[data-bs-theme="dark"] [data-zonely-sales-question],
[data-bs-theme="dark"] [data-zonely-sales-extra],
[data-bs-theme="dark"] .zonely-shop-sales-options-note,
[data-bs-theme="dark"] .zonely-shop-side-coupon,
body.dark-mode [data-zonely-sales-variant],
body.dark-mode [data-zonely-sales-question],
body.dark-mode [data-zonely-sales-extra],
body.dark-mode .zonely-shop-sales-options-note,
body.dark-mode .zonely-shop-side-coupon,
body.dark [data-zonely-sales-variant],
body.dark [data-zonely-sales-question],
body.dark [data-zonely-sales-extra],
body.dark .zonely-shop-sales-options-note,
body.dark .zonely-shop-side-coupon {
    background: #15171c !important;
    border-color: rgba(255,255,255,.09) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-close-button:hover,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-close-button:hover,
body.dark-mode .zonely-shop-swal-card .zonely-shop-close-button:hover,
body.dark .zonely-shop-swal-card .zonely-shop-close-button:hover {
    background: #252933 !important;
    color: #ffffff !important;
}

html[data-theme="dark"] .zonely-shop-sales-options-section,
html[data-theme="dark"] .zonely-shop-purchase-panel,
html[data-theme="dark"] .zonely-shop-product-media,
html[data-theme="dark"] .zonely-shop-side-actions,
[data-bs-theme="dark"] .zonely-shop-sales-options-section,
[data-bs-theme="dark"] .zonely-shop-purchase-panel,
[data-bs-theme="dark"] .zonely-shop-product-media,
[data-bs-theme="dark"] .zonely-shop-side-actions,
body.dark-mode .zonely-shop-sales-options-section,
body.dark-mode .zonely-shop-purchase-panel,
body.dark-mode .zonely-shop-product-media,
body.dark-mode .zonely-shop-side-actions,
body.dark .zonely-shop-sales-options-section,
body.dark .zonely-shop-purchase-panel,
body.dark .zonely-shop-product-media,
body.dark .zonely-shop-side-actions {
    background: transparent !important;
    box-shadow: none !important;
}

html[data-theme="dark"] [data-zonely-sales-variant],
html[data-theme="dark"] [data-zonely-sales-question],
html[data-theme="dark"] [data-zonely-sales-extra],
html[data-theme="dark"] .zonely-shop-side-coupon,
[data-bs-theme="dark"] [data-zonely-sales-variant],
[data-bs-theme="dark"] [data-zonely-sales-question],
[data-bs-theme="dark"] [data-zonely-sales-extra],
[data-bs-theme="dark"] .zonely-shop-side-coupon,
body.dark-mode [data-zonely-sales-variant],
body.dark-mode [data-zonely-sales-question],
body.dark-mode [data-zonely-sales-extra],
body.dark-mode .zonely-shop-side-coupon,
body.dark [data-zonely-sales-variant],
body.dark [data-zonely-sales-question],
body.dark [data-zonely-sales-extra],
body.dark .zonely-shop-side-coupon {
    background: transparent !important;
    box-shadow: none !important;
}

.zonely-shop-swal-popup,
.zonely-shop-swal-html {
    overflow: visible !important;
}

.zonely-shop-swal-card {
    position: relative !important;
    isolation: isolate;
    overflow: visible !important;
}

.zonely-shop-swal-scroll {
    position: relative;
    z-index: 1;
    background: #ffffff !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-scroll,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-scroll,
html.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark .zonely-shop-swal-card .zonely-shop-swal-scroll {
    background: var(--zl-shop-bg, #15171c) !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-product-title,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-product-title,
html.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,
body.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,
body.dark-mode .zonely-shop-swal-card .zonely-shop-product-title,
body.dark .zonely-shop-swal-card .zonely-shop-product-title {
    color: var(--zl-shop-text, #f4f6fb) !important;
}

.zonely-shop-close-floating {
    box-sizing: border-box !important;
    position: absolute !important;
    top: 14px !important;
    right: 14px !important;
    left: auto !important;
    bottom: auto !important;
    z-index: 2147483647 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 40px !important;
    height: 40px !important;
    min-width: 40px !important;
    min-height: 40px !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 1px solid var(--zl-shop-line, rgba(127,127,127,.18)) !important;
    border-radius: 12px !important;
    background: var(--zl-shop-bg, #fff) !important;
    color: var(--zl-shop-text, #181c32) !important;
    box-shadow: 0 8px 24px rgba(0,0,0,.14) !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translateZ(0) !important;
}

.zonely-shop-close-floating > span {
    display: block;
    margin: -2px 0 0 !important;
    font-size: 27px !important;
    font-weight: 400 !important;
    line-height: 1 !important;
}

.zonely-shop-close-floating:hover {
    transform: translateY(-1px) translateZ(0) !important;
}

html[data-theme="dark"] .zonely-shop-close-floating,
[data-bs-theme="dark"] .zonely-shop-close-floating,
body.dark-mode .zonely-shop-close-floating,
body.dark .zonely-shop-close-floating {
    background: #1d2027 !important;
    color: #fff !important;
    border-color: rgba(255,255,255,.12) !important;
}

@media (max-width: 575.98px) {
    .zonely-shop-close-floating {
        top: 10px !important;
        right: 10px !important;
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        min-height: 36px !important;
    }
}

.zonely-shop-swal-popup {
    position: relative !important;
    overflow: visible !important;
}

.zonely-shop-close-floating {
    top: -18px !important;
    right: -18px !important;
    left: auto !important;
    bottom: auto !important;
}

@media (max-width: 900px) {
    .zonely-shop-close-floating {
        top: -14px !important;
        right: -8px !important;
    }
}

@media (max-width: 575.98px) {
    .zonely-shop-close-floating {
        top: -10px !important;
        right: -4px !important;
    }
}

.zonely-sales-extra-toggle {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    min-width: 0 !important;
    min-height: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    cursor: pointer;
    user-select: none;
}

.zonely-sales-extra-toggle > input {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    opacity: 0 !important;
    pointer-events: none !important;
}

.zonely-sales-extra-toggle-ui {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-width: 92px;
    min-height: 36px;
    padding: 5px 11px 5px 6px;
    border: 1px solid var(--zl-shop-line, rgba(127,127,127,.18));
    border-radius: 999px;
    color: var(--zl-shop-muted, #7e8299);
    background: color-mix(in srgb, var(--zl-shop-soft, #f5f8fa) 88%, transparent);
    transition:
    background .18s ease,
    border-color .18s ease,
    color .18s ease,
    transform .18s ease;
}

.zonely-sales-extra-toggle-ui i {
    position: relative;
    display: block;
    width: 28px;
    height: 20px;
    flex: 0 0 28px;
    border-radius: 999px;
    background: color-mix(in srgb, var(--zl-shop-muted, #7e8299) 22%, transparent);
    transition: background .18s ease;
}

.zonely-sales-extra-toggle-ui i::after {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,.18);
    transition: transform .18s ease;
}

.zonely-sales-extra-toggle-ui b {
    font-size: 11px;
    font-weight: 900;
    line-height: 1;
}

.zonely-sales-extra-toggle:hover .zonely-sales-extra-toggle-ui {
    transform: translateY(-1px);
    border-color: color-mix(in srgb, var(--zl-shop-primary, #7239ea) 34%, var(--zl-shop-line, #ddd));
}

.zonely-sales-extra-toggle > input:checked + .zonely-sales-extra-toggle-ui {
    color: var(--zl-shop-primary, #7239ea);
    border-color: color-mix(in srgb, var(--zl-shop-primary, #7239ea) 48%, transparent);
    background: color-mix(in srgb, var(--zl-shop-primary, #7239ea) 10%, transparent);
}

.zonely-sales-extra-toggle > input:checked + .zonely-sales-extra-toggle-ui i {
    background: var(--zl-shop-primary, #7239ea);
}

.zonely-sales-extra-toggle > input:checked + .zonely-sales-extra-toggle-ui i::after {
    transform: translateX(8px);
}

.zonely-sales-extra-toggle > input:focus-visible + .zonely-sales-extra-toggle-ui {
    outline: 3px solid color-mix(in srgb, var(--zl-shop-primary, #7239ea) 18%, transparent);
    outline-offset: 2px;
}

html[data-theme="dark"] .zonely-sales-extra-toggle-ui,
[data-bs-theme="dark"] .zonely-sales-extra-toggle-ui,
body.dark-mode .zonely-sales-extra-toggle-ui,
body.dark .zonely-sales-extra-toggle-ui {
    background: transparent;
    border-color: rgba(255,255,255,.13);
}

@keyframes zonelyUnifiedLiveBootstrap {
    from { opacity: .999; }
    to { opacity: 1; }
}

.zonely-unified-live-code {
    display: none !important;
}

.zonely-unified-live-bootstrap {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    animation: zonelyUnifiedLiveBootstrap .001s linear 1;
}

.zonely-unified-live-bootstrap {
    position: absolute !important;
    left: -99999px !important;
    top: -99999px !important;
    display: block !important;
    width: 1px !important;
    height: 1px !important;
    border: 0 !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
}

.zonely-unified-inline-runner,
.zonely-unified-inline-bootstrap {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
}

@keyframes zonelyUnifiedLiveStart {
    from { opacity: .999; }
    to { opacity: 1; }
}

.zonely-unified-live-runner,
.zonely-unified-live-bootstrap,
.zonely-unified-live-image-bootstrap {
    position: absolute !important;
    left: -99999px !important;
    top: -99999px !important;
    width: 1px !important;
    height: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    visibility: hidden !important;
    border: 0 !important;
    pointer-events: none !important;
}

.zonely-unified-live-bootstrap {
    display: block !important;
    animation: zonelyUnifiedLiveStart .001s linear 1;
}



.zonely-shop-swal-card .zonely-shop-swal-scroll {
    position: relative;
    z-index: 1;
    background: #ffffff !important;
    color: #181c32 !important;
}

.zonely-shop-swal-card .zonely-shop-product-title {
    color: #181c32 !important;
}

html[data-theme="dark"] .zonely-shop-swal-card,
html[data-bs-theme="dark"] .zonely-shop-swal-card,
html.dark-theme .zonely-shop-swal-card,
body.dark-theme .zonely-shop-swal-card,
body.dark-mode .zonely-shop-swal-card,
body.dark .zonely-shop-swal-card {
    --zl-shop-bg: #11141b !important;
    --zl-shop-soft: #1a1f29 !important;
    --zl-shop-line: rgba(255, 255, 255, .10) !important;
    --zl-shop-text: #f5f7fb !important;
    --zl-shop-muted: #a4adbd !important;
    color-scheme: dark;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-scroll,
html[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-swal-scroll,
html.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark-theme .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark-mode .zonely-shop-swal-card .zonely-shop-swal-scroll,
body.dark .zonely-shop-swal-card .zonely-shop-swal-scroll {
    background: #11141b !important;
    color: #f5f7fb !important;
}

html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-product-title,
html[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-product-title,
html.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,
body.dark-theme .zonely-shop-swal-card .zonely-shop-product-title,
body.dark-mode .zonely-shop-swal-card .zonely-shop-product-title,
body.dark .zonely-shop-swal-card .zonely-shop-product-title {
    color: #f5f7fb !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Supports/support_update.php@@*/
.typing-wrap {
    display: none;
}

.typing-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    line-height: 1;
}

.typing-indicator .ti-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 0 rgba(0, 0, 0, .03) inset;
    flex: 0 0 26px;
}

.typing-indicator .feather {
    width: 16px;
    height: 16px;
    stroke: var(--bs-black);
    stroke-width: 2;
}

.typing-indicator .ti-text {
    display: inline-flex;
    align-items: center;
    font-weight: 600;
    color: var(--bs-black);
    letter-spacing: .1px;
    line-height: 1;
}

.typing-indicator .dots {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-left: 6px;
    line-height: 1;
    height: 1em;
}

.typing-indicator .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--bs-black);
    opacity: .35;
    animation: typingBlink 1.3s infinite;
    align-self: center;
}

.typing-indicator .dot:nth-child(2) {
    animation-delay: .15s;
}

.typing-indicator .dot:nth-child(3) {
    animation-delay: .3s;
}

.typing-avatars {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-right: 2px;
}

.typing-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    overflow: hidden;
    flex: 0 0 24px;
    border: 1px solid rgba(0, 0, 0, .12);
}

.typing-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

@keyframes typingBlink {

    0%,
    80%,
    100% {
        transform: translateY(0);
        opacity: .25;
    }

    40% {
        transform: translateY(-3px);
        opacity: 1;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(6px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.typing-indicator.fade-in {
    animation: fadeInUp .18s ease-out;
}

#supportsEditForm {
    height: 100%;
    min-height: 0;
}

#drawer_supports_edit {
    height: 100vh !important;
    height: 100dvh !important;
    max-height: 100vh !important;
    max-height: 100dvh !important;
    overflow: hidden !important;
}

#drawer_supports_edit .support-drawer-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 0;
    overflow: hidden;
}

#drawer_supports_edit .card-header,
#drawer_supports_edit .card-footer,
#drawer_supports_edit .support-typing-section {
    flex: 0 0 auto;
}

#zonely_drawer_chat_messenger_body {
    flex: 1 1 auto;
    min-height: 0 !important;
    height: auto !important;
    max-height: none !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
    scrollbar-gutter: stable;
    touch-action: pan-y;
}

.support-top-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}

.support-top-left {
    display: flex;
    align-items: center;
    gap: .5rem;
}

.support-top-right {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.support-top-right .group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.support-top-right .group .feather {
    width: 18px;
    height: 18px;
    stroke: var(--bs-black);
    stroke-width: 2;
}

.support-top-right .chips {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}


 
#drawer_supports_edit {
    --support-surface: var(--surface, var(--bs-body-bg, #fff));
    --support-soft: var(--surface-soft, var(--bs-light, #f5f7fb));
    --support-text: var(--text-main, var(--bs-body-color, #181c32));
    --support-muted: var(--text-soft, var(--bs-text-muted, #697386));
    --support-line: var(--surface-border, rgba(24, 28, 50, .12));
    background: var(--support-surface) !important;
    color: var(--support-text) !important;
}

#drawer_supports_edit .support-drawer-card,
#drawer_supports_edit .card-header,
#drawer_supports_edit .card-body,
#drawer_supports_edit .card-footer,
#drawer_supports_edit .support-typing-section {
    background: var(--support-surface) !important;
    color: var(--support-text) !important;
    border-color: var(--support-line) !important;
}

html[data-theme="dark"] #drawer_supports_edit,
html.dark-theme #drawer_supports_edit,
body.dark-theme #drawer_supports_edit,
body.dark-mode #drawer_supports_edit {
    --support-surface: #10141c;
    --support-soft: #181e28;
    --support-text: #f3f6fb;
    --support-muted: #a0a9b8;
    --support-line: rgba(255, 255, 255, .11);
    color-scheme: dark;
}

#drawer_supports_edit .text-dark,
#drawer_supports_edit .text-gray-900,
#drawer_supports_edit .user-span,
#drawer_supports_edit .fw-bolder,
#drawer_supports_edit .fw-bold {
    color: var(--support-text) !important;
}

#drawer_supports_edit .text-muted,
#drawer_supports_edit .text-gray-500,
#drawer_supports_edit .text-gray-600 {
    color: var(--support-muted) !important;
}

#firstMessageContainer2,
#messagesContainer2 {
    display: grid;
    gap: 18px;
    width: 100%;
}

#firstMessageContainer2 > .d-flex,
#messagesContainer2 > .d-flex {
    width: 100%;
    margin-bottom: 0 !important;
}

#firstMessageContainer2 > .d-flex > .d-flex.flex-column,
#messagesContainer2 > .d-flex > .d-flex.flex-column {
    align-items: stretch !important;
    width: min(100%, 620px);
    max-width: 84%;
    gap: 7px;
}

#firstMessageContainer2 .d-flex.align-items-center.mb-2,
#messagesContainer2 .d-flex.align-items-center.mb-2 {
    display: flex !important;
    align-items: center !important;
    width: 100%;
    min-width: 0;
    margin-bottom: 0 !important;
    gap: 10px;
}

#firstMessageContainer2 .d-flex.align-items-center.mb-2 > .d-flex,
#messagesContainer2 .d-flex.align-items-center.mb-2 > .d-flex {
    flex: 1 1 auto;
    min-width: 0;
    justify-content: space-between;
    gap: 12px;
}

#firstMessageContainer2 [data-zonely-element="message-text"],
#messagesContainer2 [data-zonely-element="message-text"] {
    width: 100%;
    max-width: 100% !important;
    min-width: 0;
    padding: 13px 15px !important;
    border: 1px solid var(--support-line);
    border-radius: 13px !important;
    background: var(--support-soft) !important;
    color: var(--support-text) !important;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

#firstMessageContainer2 .symbol,
#messagesContainer2 .symbol {
    position: relative;
    flex: 0 0 auto;
}

#firstMessageContainer2 .avatar-frame-overlay,
#messagesContainer2 .avatar-frame-overlay {
    position: absolute !important;
    inset: -5px !important;
    width: calc(100% + 10px) !important;
    height: calc(100% + 10px) !important;
    object-fit: contain !important;
    pointer-events: none;
}

#drawer_supports_edit .fr-box,
#drawer_supports_edit .fr-toolbar,
#drawer_supports_edit .fr-wrapper,
#drawer_supports_edit .fr-element,
#drawer_supports_edit .fr-second-toolbar,
#drawer_supports_edit .ai-ed-shell,
#drawer_supports_edit .ai-ed-bar {
    background: var(--support-soft) !important;
    color: var(--support-text) !important;
    border-color: var(--support-line) !important;
}

#drawer_supports_edit .fr-wrapper,
#drawer_supports_edit .fr-element.fr-view {
    min-height: 76px !important;
    max-height: 150px !important;
    overflow-y: auto !important;
}

#drawer_supports_edit .fr-placeholder {
    color: var(--support-muted) !important;
}

@media (max-width: 575.98px) {
    #firstMessageContainer2 > .d-flex > .d-flex.flex-column,
    #messagesContainer2 > .d-flex > .d-flex.flex-column {
        max-width: 94%;
    }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Supports/support_user_update.php@@*/
.typing-wrap {
    display: none;
}

.typing-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    line-height: 1;
}

.typing-indicator .ti-icon {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background-color: var(--variant-bg) !important;
    -webkit-backdrop-filter: blur(5px) !important;
    backdrop-filter: blur(5px) !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 0 rgba(0, 0, 0, .03) inset;
    flex: 0 0 26px;
}

.typing-indicator .feather {
    width: 16px;
    height: 16px;
    stroke: var(--bs-black);
    stroke-width: 2;
}

.typing-indicator .ti-text {
    display: inline-flex;
    align-items: center;
    font-weight: 600;
    color: var(--bs-black);
    letter-spacing: .1px;
    line-height: 1;
}

.typing-indicator .dots {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-left: 6px;
    line-height: 1;
    height: 1em;
}

.typing-indicator .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--bs-black);
    opacity: .35;
    animation: typingBlink 1.3s infinite;
    align-self: center;
}

.typing-indicator .dot:nth-child(2) {
    animation-delay: .15s;
}

.typing-indicator .dot:nth-child(3) {
    animation-delay: .3s;
}

.typing-avatars {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-right: 2px;
}

.typing-avatar {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    overflow: hidden;
    flex: 0 0 24px;
    border: 1px solid rgba(0, 0, 0, .12);
}

.typing-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

@keyframes typingBlink {

    0%,
    80%,
    100% {
        transform: translateY(0);
        opacity: .25;
    }

    40% {
        transform: translateY(-3px);
        opacity: 1;
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(6px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.typing-indicator.fade-in {
    animation: fadeInUp .18s ease-out;
}

#supportsEditForm {
    height: 100%;
    min-height: 0;
}

#drawer_supports_edit {
    height: 100vh !important;
    height: 100dvh !important;
    max-height: 100vh !important;
    max-height: 100dvh !important;
    overflow: hidden !important;
}

#drawer_supports_edit .support-drawer-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    min-height: 0;
    overflow: hidden;
}

#drawer_supports_edit .card-header,
#drawer_supports_edit .card-footer,
#drawer_supports_edit .support-typing-section {
    flex: 0 0 auto;
}

#zonely_drawer_chat_messenger_body {
    flex: 1 1 auto;
    min-height: 0 !important;
    height: auto !important;
    max-height: none !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain;
    -webkit-overflow-scrolling: touch;
    scrollbar-gutter: stable;
    touch-action: pan-y;
    padding: 20px 22px !important;
}

#drawer_supports_edit {
    --support-drawer-line: rgba(127, 127, 127, .14);
    --support-drawer-soft: rgba(127, 127, 127, .055);
}

#drawer_supports_edit .card-header {
    min-height: 62px !important;
    height: auto !important;
    padding: 10px 16px 10px 18px !important;
    border-bottom: 1px solid var(--support-drawer-line) !important;
    background: var(--bs-body-bg) !important;
}

#drawer_supports_edit .card-header .card-title {
    min-width: 0;
    margin: 0;
}

#drawer_supports_edit .card-header .card-title a {
    display: block;
    max-width: 330px;
    margin: 0 !important;
    overflow: hidden;
    color: var(--bs-gray-900) !important;
    font-size: 17px !important;
    font-weight: 750 !important;
    line-height: 1.25 !important;
    text-overflow: ellipsis;
    white-space: nowrap;
}

#drawer_supports_edit .card-toolbar {
    min-width: 0;
    gap: 7px !important;
    flex-wrap: nowrap !important;
}

#drawer_supports_edit .card-toolbar > span {
    display: inline-flex;
    align-items: center;
    min-height: 28px;
    max-width: 150px;
    padding: 5px 9px;
    overflow: hidden;
    border: 1px solid var(--support-drawer-line);
    border-radius: 999px;
    background: var(--support-drawer-soft);
    color: var(--bs-text-muted);
    font-size: 11px !important;
    font-weight: 700;
    line-height: 1;
    text-overflow: ellipsis;
    white-space: nowrap;
}

#drawer_supports_edit .card-toolbar > .btn {
    flex: 0 0 36px;
    width: 36px !important;
    height: 36px !important;
    border-radius: 10px !important;
}

#drawer_supports_edit .support-top-row {
    margin-bottom: 14px !important;
}

#drawer_supports_edit .support-top-left,
#drawer_supports_edit .support-top-right {
    font-size: 12px;
}

#drawer_supports_edit .separator {
    margin-top: 14px !important;
    margin-bottom: 14px !important;
}

#drawer_supports_edit .support-typing-section {
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 16px !important;
    background: var(--bs-body-bg);
}

#drawer_supports_edit .support-typing-section .typing-wrap {
    margin: 0 0 8px;
}

#drawer_supports_edit .card-footer.support-compose-footer {
    display: block !important;
    flex: 0 0 auto !important;
    width: 100%;
    padding: 10px 14px 12px !important;
    overflow: visible !important;
    border-top: 1px solid var(--support-drawer-line) !important;
    background: var(--bs-body-bg) !important;
}

#drawer_supports_edit .support-compose-editor {
    width: 100%;
    margin: 0 0 9px !important;
}

#drawer_supports_edit .support-compose-editor .ai-ed-shell {
    margin: 0 !important;
    padding: 7px !important;
    border-radius: 12px !important;
    box-shadow: none !important;
}

#drawer_supports_edit .support-compose-editor .fr-element.fr-view {
    padding: 10px 12px !important;
    font-size: 13px !important;
    line-height: 1.55 !important;
}

#drawer_supports_edit .support-compose-editor .ai-ed-bar-wrap {
    margin-top: 6px !important;
}

#drawer_supports_edit .support-compose-editor .ai-ed-bar {
    gap: 1px !important;
    padding: 5px 6px !important;
    border-radius: 10px !important;
}

#drawer_supports_edit .support-compose-editor .ai-ed-b {
    min-width: 28px !important;
    width: 28px !important;
    height: 28px !important;
    min-height: 28px !important;
}

#drawer_supports_edit .support-compose-editor .ai-ed-proof-row {
    margin-top: 6px !important;
    gap: 6px !important;
}

#drawer_supports_edit .support-compose-editor .ai-ed-proof-btn {
    min-height: 30px !important;
    padding: 5px 9px !important;
    font-size: 11px !important;
}

#drawer_supports_edit .support-compose-actions {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    min-height: 40px;
}

#drawer_supports_edit .support-compose-actions-left,
#drawer_supports_edit .support-compose-actions-right {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}

#drawer_supports_edit .support-compose-actions-right {
    margin-left: auto;
    justify-content: flex-end;
}

#drawer_supports_edit .support-compose-actions .btn {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 8px 13px !important;
    border-radius: 10px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    white-space: nowrap;
}

#drawer_supports_edit .support-submit-button {
    min-width: 118px;
}

#drawer_supports_edit .support-button-loading {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    white-space: nowrap;
}

#drawer_supports_edit .support-button-loading .spinner-border {
    width: 14px !important;
    height: 14px !important;
    border-width: 2px !important;
}

@media (max-width: 767.98px) {
    #drawer_supports_edit .card-header {
        padding-inline: 12px !important;
    }

    #drawer_supports_edit .card-header .card-title a {
        max-width: 210px;
        font-size: 15px !important;
    }

    #drawer_supports_edit .card-toolbar > span {
        display: none;
    }

    #zonely_drawer_chat_messenger_body {
        padding: 15px 13px !important;
    }

    #drawer_supports_edit .card-footer.support-compose-footer {
        padding: 9px 10px 10px !important;
    }

    #drawer_supports_edit .support-compose-actions {
        align-items: stretch;
    }

    #drawer_supports_edit .support-compose-actions-right {
        flex-wrap: wrap;
    }
}

.support-top-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 1.25rem;
}

.support-top-left {
    display: flex;
    align-items: center;
    gap: .5rem;
}

.support-top-right {
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.support-top-right .group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.support-top-right .group .feather {
    width: 18px;
    height: 18px;
    stroke: var(--bs-black);
    stroke-width: 2;
}

.support-top-right .chips {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}


 
#drawer_supports_edit {
    --support-surface: var(--surface, var(--bs-body-bg, #fff));
    --support-soft: var(--surface-soft, var(--bs-light, #f5f7fb));
    --support-text: var(--text-main, var(--bs-body-color, #181c32));
    --support-muted: var(--text-soft, var(--bs-text-muted, #697386));
    --support-line: var(--surface-border, rgba(24, 28, 50, .12));
    background: var(--support-surface) !important;
    color: var(--support-text) !important;
}

#drawer_supports_edit .support-drawer-card,
#drawer_supports_edit .card-header,
#drawer_supports_edit .card-body,
#drawer_supports_edit .card-footer,
#drawer_supports_edit .support-typing-section {
    background: var(--support-surface) !important;
    color: var(--support-text) !important;
    border-color: var(--support-line) !important;
}

html[data-theme="dark"] #drawer_supports_edit,
html.dark-theme #drawer_supports_edit,
body.dark-theme #drawer_supports_edit,
body.dark-mode #drawer_supports_edit {
    --support-surface: #10141c;
    --support-soft: #181e28;
    --support-text: #f3f6fb;
    --support-muted: #a0a9b8;
    --support-line: rgba(255, 255, 255, .11);
    color-scheme: dark;
}

#drawer_supports_edit .text-dark,
#drawer_supports_edit .text-gray-900,
#drawer_supports_edit .user-span,
#drawer_supports_edit .fw-bolder,
#drawer_supports_edit .fw-bold {
    color: var(--support-text) !important;
}

#drawer_supports_edit .text-muted,
#drawer_supports_edit .text-gray-500,
#drawer_supports_edit .text-gray-600 {
    color: var(--support-muted) !important;
}

#firstMessageContainer2,
#messagesContainer2 {
    display: grid;
    gap: 18px;
    width: 100%;
}

#firstMessageContainer2 > .d-flex,
#messagesContainer2 > .d-flex {
    width: 100%;
    margin-bottom: 0 !important;
}

#firstMessageContainer2 > .d-flex > .d-flex.flex-column,
#messagesContainer2 > .d-flex > .d-flex.flex-column {
    align-items: stretch !important;
    width: min(100%, 620px);
    max-width: 84%;
    gap: 7px;
}

#firstMessageContainer2 .d-flex.align-items-center.mb-2,
#messagesContainer2 .d-flex.align-items-center.mb-2 {
    display: flex !important;
    align-items: center !important;
    width: 100%;
    min-width: 0;
    margin-bottom: 0 !important;
    gap: 10px;
}

#firstMessageContainer2 .d-flex.align-items-center.mb-2 > .d-flex,
#messagesContainer2 .d-flex.align-items-center.mb-2 > .d-flex {
    flex: 1 1 auto;
    min-width: 0;
    justify-content: space-between;
    gap: 12px;
}

#firstMessageContainer2 [data-zonely-element="message-text"],
#messagesContainer2 [data-zonely-element="message-text"] {
    width: 100%;
    max-width: 100% !important;
    min-width: 0;
    padding: 13px 15px !important;
    border: 1px solid var(--support-line);
    border-radius: 13px !important;
    background: var(--support-soft) !important;
    color: var(--support-text) !important;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

#firstMessageContainer2 .symbol,
#messagesContainer2 .symbol {
    position: relative;
    flex: 0 0 auto;
}

#firstMessageContainer2 .avatar-frame-overlay,
#messagesContainer2 .avatar-frame-overlay {
    position: absolute !important;
    inset: -5px !important;
    width: calc(100% + 10px) !important;
    height: calc(100% + 10px) !important;
    object-fit: contain !important;
    pointer-events: none;
}

#drawer_supports_edit .fr-box,
#drawer_supports_edit .fr-toolbar,
#drawer_supports_edit .fr-wrapper,
#drawer_supports_edit .fr-element,
#drawer_supports_edit .fr-second-toolbar,
#drawer_supports_edit .ai-ed-shell,
#drawer_supports_edit .ai-ed-bar {
    background: var(--support-soft) !important;
    color: var(--support-text) !important;
    border-color: var(--support-line) !important;
}

#drawer_supports_edit .fr-wrapper,
#drawer_supports_edit .fr-element.fr-view {
    min-height: 76px !important;
    max-height: 150px !important;
    overflow-y: auto !important;
}

#drawer_supports_edit .fr-placeholder {
    color: var(--support-muted) !important;
}

@media (max-width: 575.98px) {
    #firstMessageContainer2 > .d-flex > .d-flex.flex-column,
    #messagesContainer2 > .d-flex > .d-flex.flex-column {
        max-width: 94%;
    }
}
                                                                              
#drawer_supports_edit .support-drawer-card > .card-header {
    gap: 12px;
}
#drawer_supports_edit .card-toolbar > .support-ticket-id {
    max-width: none;
    border-radius: 8px;
    font-variant-numeric: tabular-nums;
    color: var(--support-text) !important;
}
#drawer_supports_edit .support-top-row {
    align-items: stretch;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 12px !important;
}
#drawer_supports_edit .support-top-left {
    align-items: flex-start;
    flex-direction: column;
    gap: 7px;
    padding: 13px 16px;
    border: 1px solid var(--support-line);
    border-radius: 13px;
    background: var(--support-soft);
}
#drawer_supports_edit .support-top-left > .text-uppercase {
    font-size: 10px;
    letter-spacing: .09em;
    color: var(--support-muted) !important;
}
#drawer_supports_edit .support-top-left > .fw-bold {
    font-size: 15px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}
#drawer_supports_edit .support-top-right {
    gap: 8px 18px;
    padding: 0 3px;
}
#drawer_supports_edit .support-top-right .group {
    gap: 6px;
    font-size: 11px;
    color: var(--support-muted);
}
#drawer_supports_edit .separator {
    margin: 13px 0 16px !important;
    opacity: .6;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
#drawer_supports_edit #firstMessageContainer2 { margin-bottom: 12px; }
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) > .d-flex > .d-flex.flex-column {
    width: auto;
    max-width: min(84%, 590px);
    gap: 5px;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) > .d-flex.justify-content-start > .d-flex.flex-column {
    align-items: flex-start !important;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) > .d-flex.justify-content-end > .d-flex.flex-column {
    align-items: flex-end !important;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) .d-flex.align-items-center.mb-2 {
    gap: 8px;
    max-width: 100%;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) .d-flex.align-items-center.align-middle {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-start;
    gap: 4px 12px;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) .d-flex.align-items-center.align-middle > p.text-muted {
    flex: 0 0 auto;
    margin: 0 !important;
    font-size: 10px !important;
    font-variant-numeric: tabular-nums;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) .avatar-stack {
    width: 38px !important;
    height: 38px !important;
    margin-right: 0 !important;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) .avatar-stack > img:first-child {
    width: 100% !important;
    height: 100% !important;
    border-radius: 10px;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) [data-zonely-element="message-text"] {
    width: auto !important;
    max-width: 100% !important;
    min-width: min(110px, 100%);
    padding: 11px 14px !important;
    border-radius: 13px 13px 13px 4px !important;
    line-height: 1.5;
    text-align: left !important;
}
#drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) > .justify-content-end [data-zonely-element="message-text"] {
    border-radius: 13px 13px 4px 13px !important;
    background: color-mix(in srgb, var(--support-accent, var(--bs-primary)) 11%, var(--support-soft)) !important;
    border-color: color-mix(in srgb, var(--support-accent, var(--bs-primary)) 28%, var(--support-line)) !important;
}
#drawer_supports_edit [data-zonely-element="message-text"] > :first-child { margin-top: 0; }
#drawer_supports_edit [data-zonely-element="message-text"] > :last-child { margin-bottom: 0; }
#drawer_supports_edit .support-compose-editor textarea.form-control { min-height: 90px; }
@media (max-width: 767.98px) {
    #drawer_supports_edit .card-toolbar > .support-ticket-id { display: inline-flex; }
    #drawer_supports_edit :is(#firstMessageContainer2,#messagesContainer2) > .d-flex > .d-flex.flex-column { max-width: 92%; }
    #drawer_supports_edit .support-top-left { padding: 11px 12px; }
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Updates/product_update_view.php@@*/
.modal, .modal-content {
    position: absolute;
    width: 100% !important;
    background: var(--bs-gray-100) !important;
}

.modal-backdrop {
    z-index: 100 !important;
}
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Users/users_view.php@@*/
#drawer_users_view .admin-user-body {
    padding: 16px;
}

#drawer_users_view .admin-user-card,
#drawer_users_view .accordion-item {
    border: 1px solid var(--bs-border-color);
    border-radius: 14px;
    overflow: hidden;
}

#drawer_users_view .card-header,
#drawer_users_view .accordion-button,
#drawer_users_view .accordion-body,
#drawer_users_view .card-body {
    padding: 14px 16px;
}

#drawer_users_view .admin-table-wrap {
    overflow-x: auto;
}

#drawer_users_view .admin-table-wrap table {
    margin-bottom: 0 !important;
}

#drawer_users_view table.dataTable tbody th,
#drawer_users_view table.dataTable tbody td {
    padding: 10px 10px;
    vertical-align: middle;
}

#drawer_users_view .dataTables_wrapper .row {
    margin-left: 0;
    margin-right: 0;
    row-gap: 8px;
}

#drawer_users_view .dataTables_wrapper .dataTables_info,
#drawer_users_view .dataTables_wrapper .dataTables_paginate {
    padding-top: 10px;
}

#drawer_users_view .admin-profile-card {
    position: sticky;
    top: 0;
}

#drawer_users_view .admin-profile-hero {
    padding: 16px;
}

#drawer_users_view .admin-avatar-wrap {
    position: relative;
    width: 64px;
    height: 64px;
    flex: 0 0 64px;
}

#drawer_users_view .admin-avatar-ring,
#drawer_users_view .admin-avatar-ring img {
    width: 64px;
    height: 64px;
    border-radius: 14px;
    object-fit: cover;
}

#drawer_users_view .avatar-frame-overlay {
    position: absolute;
    inset: -8px;
    width: calc(100% + 16px);
    height: calc(100% + 16px);
    object-fit: contain;
    pointer-events: none;
}

#drawer_users_view .admin-mini-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-top: 14px;
}

#drawer_users_view .admin-mini-stat,
#drawer_users_view .admin-ip-card,
#drawer_users_view .admin-ip-map {
    border: 1px solid var(--bs-border-color);
    border-radius: 12px;
    padding: 10px 12px;
}

#drawer_users_view .admin-mini-stat span,
#drawer_users_view .admin-ip-row span,
#drawer_users_view .admin-ip-map small,
#drawer_users_view .admin-product-meta small {
    display: block;
    opacity: .72;
    font-size: 12px;
}

#drawer_users_view .admin-mini-stat strong,
#drawer_users_view .admin-ip-row strong {
    display: block;
    margin-top: 3px;
    word-break: break-word;
}

#drawer_users_view .admin-ip-card {
    margin-top: 8px;
}

#drawer_users_view .admin-ip-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
}

#drawer_users_view .admin-ip-map {
    min-height: 92px;
    display: flex;
    align-items: center;
    gap: 12px;
    background-image: radial-gradient(circle at 20% 20%, var(--bs-border-color) 1px, transparent 1px), radial-gradient(circle at 80% 70%, var(--bs-border-color) 1px, transparent 1px);
    background-size: 22px 22px, 28px 28px;
}

#drawer_users_view .admin-ip-map-pin {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 2px solid currentColor;
    position: relative;
    flex: 0 0 34px;
}

#drawer_users_view .admin-ip-map-pin:after {
    content: '';
    position: absolute;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: currentColor;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
}

#drawer_users_view .admin-product-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 190px;
}

#drawer_users_view .admin-product-thumb {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    border: 1px solid var(--bs-border-color);
    overflow: hidden;
    flex: 0 0 48px;
}

#drawer_users_view .admin-product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

#drawer_users_view .admin-product-meta strong {
    display: block;
    line-height: 1.15;
    word-break: break-word;
}

#drawer_users_view .admin-product-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    min-width: 170px;
}

#drawer_users_view .admin-product-actions .btn {
    margin: 0;
    white-space: nowrap;
}

#drawer_users_view .uv-purchase-cell {
    min-width: 190px;
    line-height: 1.25;
}

#drawer_users_view .uv-purchase-title {
    display: block;
    color: var(--bs-gray-900);
    font-weight: 800;
    word-break: break-word;
}

#drawer_users_view .uv-purchase-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    margin-top: 5px;
}

#drawer_users_view .uv-purchase-summary {
    display: block;
    max-width: 290px;
    margin-top: 5px;
    color: var(--bs-gray-500);
    font-size: 11px;
    white-space: normal;
    word-break: break-word;
}

[data-bs-theme="dark"] #drawer_users_view .uv-purchase-title,
[data-theme="dark"] #drawer_users_view .uv-purchase-title,
.dark-mode #drawer_users_view .uv-purchase-title {
    color: var(--bs-gray-100);
}

@media (max-width: 1199.98px) {
    #drawer_users_view .admin-profile-card {
        position: static;
    }
}

#drawer_users_view .admin-section-subtitle { display: none !important; }
#drawer_users_view .accordion-collapse,
#drawer_users_view .accordion-body { background: transparent !important; }
#drawer_users_view .accordion-item { background: transparent !important; overflow: hidden; }
#drawer_users_view .admin-product-cell-no-image { gap: 0 !important; }
#drawer_users_view .admin-product-cell-no-image .admin-product-meta { min-width: 0; }
#drawer_users_view .dataTables_wrapper { padding-bottom: 0 !important; margin-bottom: 0 !important; }
#drawer_users_view .dataTables_wrapper .row:last-child { margin-bottom: 0 !important; }
#drawer_users_view .admin-table-wrap { margin-bottom: 0 !important; }
#drawer_users_view .admin-orders-card .card-header { padding-bottom: 10px; }
#drawer_users_view .admin-orders-card .admin-orders-search,
#drawer_users_view .admin-orders-card .admin-orders-search .admin-search {
    width: 100%;
    max-width: none;
}
#drawer_users_view > .admin-user-shell > .admin-user-header > .d-flex {
    display: flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    width: 100% !important;
}
#drawer_users_view .admin-user-close {
    flex: 0 0 auto !important;
    margin-left: auto !important;
}

.drawer .card {
    min-height: unset !important;
}

#drawer_users_view.drawer .card,
#drawer_users_view .drawer .card,
.users-view-modal-content .drawer .card,
.users-view-modal-content [data-zonely-drawer="true"] .card {
    min-height: unset !important;
}

#drawer_users_view h2.accordion-header,
#drawer_users_view .accordion-header,
#drawer_users_view .accordion-header button,
#drawer_users_view .accordion-button,
#drawer_users_view .accordion-button:not(.collapsed) {
    background: transparent !important;
    color: inherit !important;
    box-shadow: none !important;
}

#drawer_users_view .accordion-button::after {
    filter: none !important;
}

#drawer_users_view .accordion-body {
    padding-top: 10px !important;
    padding-bottom: 10px !important;
}

.users-view-modal-content .drawer,
.users-view-modal-content [data-zonely-drawer="true"] { position: static !important; transform: none !important; width: 100% !important; max-width: none !important; visibility: visible !important; display: block !important; }

#drawer_users_view .drawer .card,
.drawer .card {
    min-height: unset !important;
}

#drawer_users_view .accordion-header,
#drawer_users_view .accordion-header h2,
#drawer_users_view h2.accordion-header,
#drawer_users_view .accordion-button,
#drawer_users_view .accordion-button:not(.collapsed),
#drawer_users_view .accordion-button:focus {
    background-color: transparent !important;
    background-image: none !important;
    color: var(--bs-body-color) !important;
    box-shadow: none !important;
}

#drawer_users_view .accordion-button::after {
    filter: none !important;
}

#drawer_users_view .accordion-item,
#drawer_users_view .accordion-collapse,
#drawer_users_view .accordion-body {
    background-color: transparent !important;
    border-color: var(--bs-border-color) !important;
}

#drawer_users_view .sq-dt-actions-toggle {
    border: 0;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

#drawer_users_view .sq-dt-actions-menu,
body > .sq-dt-actions-menu {
    min-width: 160px;
    padding: 6px;
}

#drawer_users_view .sq-dt-action-item,
body > .sq-dt-actions-menu .sq-dt-action-item {
    width: 100%;
    border: 0;
    border-radius: 8px;
    padding: 8px 10px;
    text-align: left;
    background: transparent;
    color: inherit;
    display: block;
}

.users-view-modal-content .card { border: 0 !important; box-shadow: none !important; }
.users-view-modal-content .card-header { display: none !important; }
.usersview-actions-dd .dropdown-menu { min-width: 160px; }
.usersview-actions-dd .dropdown-item { white-space: nowrap; }

#drawer_users_view .admin-actions-grid {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 8px !important;
}

#drawer_users_view .admin-user-action-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    min-height: 38px !important;
    border-radius: 10px !important;
    padding: 9px 13px !important;
    border: 1px solid var(--bs-border-color) !important;
    box-shadow: none !important;
    font-weight: 700 !important;
}

#drawer_users_view .uv-credit-type svg,
#drawer_users_view .sq-dt-actions-toggle svg {
    width: 17px;
    height: 17px;
    stroke-width: 2.2;
}

#drawer_users_view .admin-ip-map { display: none !important; }
#drawer_users_view .uv-credit-type {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
}

#drawer_users_view .dataTables_wrapper { padding-bottom: 0 !important; }
#drawer_users_view table.dataTable tbody tr:nth-child(even) td:nth-child(n+3) {
    background-color: var(--variant-header-search-input);
}

#drawer_users_view table.dataTable th:nth-child(n+3),
#drawer_users_view table.dataTable td:nth-child(n+3) {
    border-left: 1px dashed #3b3b3b;
    padding: 8px;
}

#drawer_users_view table.dataTable th,
#drawer_users_view table.dataTable td {
    border-top: none !important;
    border-right: none !important;
}

#drawer_users_view table.dataTable th.sq-dt-actions-th,
#drawer_users_view table.dataTable td.sq-dt-actions-cell,
#drawer_users_view table.dataTable th:last-child,
#drawer_users_view table.dataTable td:last-child {
    width: 72px !important;
    min-width: 72px !important;
    text-align: right !important;
    white-space: nowrap;
    overflow: visible !important;
}

#drawer_users_view .sq-dt-actions {
    position: relative;
    display: inline-flex;
    justify-content: flex-end;
}

#drawer_users_view .sq-dt-actions-toggle {
    width: 34px !important;
    height: 34px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: 8px !important;
    background: transparent !important;
    box-shadow: none !important;
    cursor: pointer;
}

#drawer_users_view .sq-dt-actions-menu,
body > .sq-dt-actions-menu {
    min-width: 150px !important;
    padding: 6px !important;
    border: 1px solid var(--bs-border-color) !important;
    border-radius: 10px !important;
    box-shadow: 0 18px 52px rgba(0, 0, 0, 0.34) !important;
    z-index: 1325 !important;
    max-width: min(240px, calc(100vw - 16px));
    max-height: min(360px, calc(100vh - 16px));
    overflow-y: auto;
}

#drawer_users_view .sq-dt-actions-source { display: none !important; }
#drawer_users_view .sq-dt-actions-menu.show,
body > .sq-dt-actions-menu.show {
    display: block !important;
    opacity: 1 !important;
    pointer-events: auto !important;
    animation: sqDtActionsMenuIn 170ms cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes sqDtActionsMenuIn {
    from { opacity: 0; transform: translateY(-7px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

#drawer_users_view .sq-dt-action-item,
#drawer_users_view .sq-dt-actions-menu .sq-dt-action-item.btn,
#drawer_users_view .sq-dt-actions-menu a.sq-dt-action-item,
#drawer_users_view .sq-dt-actions-menu button.sq-dt-action-item,
body > .sq-dt-actions-menu .sq-dt-action-item {
    width: 100% !important;
    min-height: 36px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    margin: 0 !important;
    padding: 0 10px !important;
    border: 0 !important;
    border-radius: 7px !important;
    background: transparent !important;
    box-shadow: none !important;
    text-align: left !important;
    text-decoration: none !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    line-height: 1.1 !important;
}

#drawer_users_view .sq-dt-action-label {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

#drawer_users_view .admin-roles-inline {
    display: flex !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 12px !important;
}

#drawer_users_view .admin-roles-title {
    flex: 0 0 auto !important;
    font-weight: 800 !important;
    line-height: 32px !important;
}

#drawer_users_view .admin-roles-list {
    flex: 1 1 auto !important;
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: flex-end !important;
    align-items: center !important;
    gap: 8px !important;
    min-width: 0 !important;
    margin: 0 !important;
}

#drawer_users_view .admin-role-chip {
    margin: 0 !important;
    max-width: 100% !important;
}

#drawer_users_view .admin-role-chip .remove-user-role {
    width: 22px !important;
    height: 22px !important;
    min-width: 22px !important;
    padding: 0 !important;
    border-radius: 7px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    line-height: 1 !important;
}

@media (max-width: 575.98px) {
    #drawer_users_view .admin-roles-inline {
        flex-direction: column !important;
        align-items: stretch !important;
    }
    #drawer_users_view .admin-roles-list {
        justify-content: flex-start !important;
    }
}

.admin-role-modal .usersview-modal-close-btn {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    border-radius: 10px !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border: 1px solid var(--bs-border-color) !important;
    background: transparent !important;
    box-shadow: none !important;
}

.admin-role-modal .usersview-modal-close-btn svg {
    width: 18px !important;
    height: 18px !important;
}

body > .sq-dt-actions-menu {
    position: fixed !important;
    display: none;
    opacity: 0;
    transform: translateY(-6px) scale(0.98);
    transform-origin: top center;
    pointer-events: none;
}

                                                                                        
html body .drawer.ze-admin-drawer table.table > :not(caption) > * > * {
    --bs-table-bg: transparent !important;
    --bs-table-accent-bg: transparent !important;
    --bs-table-striped-bg: transparent !important;
    --bs-table-active-bg: transparent !important;
    --bs-table-bg-state: transparent !important;
    --bs-table-bg-type: transparent !important;
    background: transparent !important;
    background-color: transparent !important;
    box-shadow: none !important;
}

html body #sortableProducts2.zonely-product-grid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 16px !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
}

html body .drawer.ze-admin-drawer .zonely-comparison-wrapper,
html body .drawer.ze-admin-drawer .zonely-comparison-body,
html body .drawer.ze-admin-drawer .zonely-comparison-content {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    overflow: hidden !important;
}

html body .drawer.ze-admin-drawer .zonely-comparison-scroll {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    overflow-x: auto !important;
    overflow-y: hidden !important;
}

@media (max-width: 991.98px) {
    html body #sortableProducts2.zonely-product-grid {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}

                                                                           
                                                                                
html body .modal.fade {
    position: fixed !important;
    inset: 0 !important;
    width: 100% !important;
    height: 100% !important;
}

html body .modal.fade .modal-content {
    position: relative !important;
}

html body #drawer_users_view .admin-accordion {
    display: grid !important;
    gap: 8px !important;
    min-width: 0 !important;
}

html body #drawer_users_view .admin-accordion .accordion-item {
    min-width: 0 !important;
    margin: 0 !important;
    overflow: hidden !important;
    border: 1px solid var(--sq-border, var(--bs-border-color)) !important;
    border-radius: 14px !important;
    background: transparent !important;
}

html body #drawer_users_view .admin-accordion .accordion-header {
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: inherit !important;
    line-height: 1 !important;
}

html body #drawer_users_view .admin-accordion .accordion-button,
html body #drawer_users_view .admin-accordion .accordion-button:not(.collapsed),
html body #drawer_users_view .admin-accordion .accordion-button:focus {
    min-height: 52px !important;
    margin: 0 !important;
    padding: 13px 46px 13px 16px !important;
    border: 0 !important;
    border-radius: 0 !important;
    outline: 0 !important;
    color: var(--sq-text-main, var(--bs-body-color)) !important;
    background: color-mix(in srgb, var(--sq-input-bg, var(--bs-body-bg)) 94%, var(--sq-primary, var(--bs-primary)) 6%) !important;
    box-shadow: none !important;
    font-family: var(--sq-font, inherit) !important;
    font-size: 15px !important;
    font-weight: 750 !important;
    line-height: 1.35 !important;
    text-align: left !important;
    text-decoration: none !important;
    white-space: normal !important;
}

html body #drawer_users_view .admin-accordion .accordion-button::after {
    position: absolute !important;
    right: 16px !important;
    width: 18px !important;
    height: 18px !important;
    margin: 0 !important;
    background-size: 18px !important;
}

html body #drawer_users_view .admin-accordion .accordion-collapse.show {
    border-top: 1px solid var(--sq-border, var(--bs-border-color)) !important;
}

html body #drawer_users_view .admin-accordion .accordion-body {
    min-width: 0 !important;
    padding: 12px 14px !important;
    overflow-x: auto !important;
}

html body #drawer_users_view {
    height: 100vh !important;
    height: 100dvh !important;
    max-height: 100dvh !important;
    overflow: hidden !important;
}

html body #drawer_users_view > .admin-user-shell {
    display: flex !important;
    flex-direction: column !important;
    height: 100% !important;
    min-height: 0 !important;
    overflow: hidden !important;
}

html body #drawer_users_view > .admin-user-shell > .admin-user-header {
    flex: 0 0 auto !important;
}

html body #drawer_users_view > .admin-user-shell > .admin-user-body {
    flex: 1 1 auto !important;
    min-height: 0 !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain !important;
    scrollbar-gutter: stable !important;
}

html body #drawer_supports_edit.ze-support-drawer > .support-drawer-card > .card-header {
    position: static !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    min-height: 64px !important;
    padding: 12px 14px 12px 18px !important;
    gap: 12px !important;
    border-bottom: 1px solid var(--support-line, var(--bs-border-color)) !important;
}

html body #drawer_supports_edit.ze-support-drawer .card-header .card-title a {
    margin: 0 !important;
    padding: 0 !important;
    font-size: 16px !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    text-decoration: none !important;
}

html body #drawer_supports_edit.ze-support-drawer .support-messages-scroll {
    min-height: 0 !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain !important;
}

/*@@END_ZONELY_ASSET@@*/
