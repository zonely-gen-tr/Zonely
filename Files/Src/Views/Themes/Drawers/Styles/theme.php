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
    --zl-renew-bg: var(--surface, var(--bs-body-bg, #ffffff));
    --zl-renew-panel: var(--surface, var(--bs-body-bg, #ffffff));
    --zl-renew-soft: var(--surface-soft, var(--bs-light, #f4f4f5));
    --zl-renew-total: var(--surface-soft, var(--bs-light, #eceef1));
    --zl-renew-text: var(--text-main, var(--bs-body-color, #111111));
    --zl-renew-muted: var(--text-soft, var(--bs-secondary-color, #666a73));
    --zl-renew-border: var(--surface-border, var(--bs-border-color, #cfd2d8));
    --zl-renew-success: var(--bs-success, #157347);
    --zl-renew-danger: var(--bs-danger, #c92a36);
    --zl-renew-button-bg: var(--zn-system-primary, var(--bs-primary, #4f8cff));
    --zl-renew-button-text: var(--bs-primary-inverse, #ffffff);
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
    --zl-renew-bg: var(--surface, var(--bs-body-bg, #151419));
    --zl-renew-panel: var(--surface, var(--bs-body-bg, #1b1a20));
    --zl-renew-soft: var(--surface-soft, var(--bs-light, #242329));
    --zl-renew-total: var(--surface-soft, var(--bs-light, #2c2b32));
    --zl-renew-text: var(--text-main, var(--bs-body-color, #ffffff));
    --zl-renew-muted: var(--text-soft, var(--bs-secondary-color, #b8b6bf));
    --zl-renew-border: var(--surface-border, var(--bs-border-color, #4b4953));
    --zl-renew-success: var(--bs-success, #73d8a6);
    --zl-renew-danger: var(--bs-danger, #ff8a92);
    --zl-renew-button-bg: var(--zn-system-primary, var(--bs-primary, #4f8cff));
    --zl-renew-button-text: var(--bs-primary-inverse, #ffffff);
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

#drawer_duets_edit .card-header,
.drawer:has(.zl-renew-head) .card-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    min-height: 70px !important;
}

#drawer_duets_edit .card-title,
.drawer:has(.zl-renew-head) .card-title {
    margin: 0 !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
}

#drawer_duets_edit .card-toolbar,
.drawer:has(.zl-renew-head) .card-toolbar {
    margin: 0 0 0 auto !important;
    flex: 0 0 auto !important;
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
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Duets/duet_skin_refresh_user.php@@*/
#drawer_duets_edit {
    --zl-renew-bg: var(--surface, var(--bs-body-bg, #ffffff));
    --zl-renew-panel: var(--surface, var(--bs-body-bg, #ffffff));
    --zl-renew-soft: var(--surface-soft, var(--bs-light, #f4f4f5));
    --zl-renew-total: var(--surface-soft, var(--bs-light, #eceef1));
    --zl-renew-text: var(--text-main, var(--bs-body-color, #111111));
    --zl-renew-muted: var(--text-soft, var(--bs-secondary-color, #666a73));
    --zl-renew-border: var(--surface-border, var(--bs-border-color, #cfd2d8));
    --zl-renew-success: var(--bs-success, #157347);
    --zl-renew-danger: var(--bs-danger, #c92a36);
    --zl-renew-button-bg: var(--zn-system-primary, var(--bs-primary, #4f8cff));
    --zl-renew-button-text: var(--bs-primary-inverse, #ffffff);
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
    --zl-renew-bg: var(--surface, var(--bs-body-bg, #151419));
    --zl-renew-panel: var(--surface, var(--bs-body-bg, #1b1a20));
    --zl-renew-soft: var(--surface-soft, var(--bs-light, #242329));
    --zl-renew-total: var(--surface-soft, var(--bs-light, #2c2b32));
    --zl-renew-text: var(--text-main, var(--bs-body-color, #ffffff));
    --zl-renew-muted: var(--text-soft, var(--bs-secondary-color, #b8b6bf));
    --zl-renew-border: var(--surface-border, var(--bs-border-color, #4b4953));
    --zl-renew-success: var(--bs-success, #73d8a6);
    --zl-renew-danger: var(--bs-danger, #ff8a92);
    --zl-renew-button-bg: var(--zn-system-primary, var(--bs-primary, #4f8cff));
    --zl-renew-button-text: var(--bs-primary-inverse, #ffffff);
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
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Styles/Duets/duet_user_update.php@@*/
#drawer_duets_edit {
    --zl-renew-bg: var(--surface, var(--bs-body-bg, #ffffff));
    --zl-renew-panel: var(--surface, var(--bs-body-bg, #ffffff));
    --zl-renew-soft: var(--surface-soft, var(--bs-light, #f4f4f5));
    --zl-renew-total: var(--surface-soft, var(--bs-light, #eceef1));
    --zl-renew-text: var(--text-main, var(--bs-body-color, #111111));
    --zl-renew-muted: var(--text-soft, var(--bs-secondary-color, #666a73));
    --zl-renew-border: var(--surface-border, var(--bs-border-color, #cfd2d8));
    --zl-renew-success: var(--bs-success, #157347);
    --zl-renew-danger: var(--bs-danger, #c92a36);
    --zl-renew-button-bg: var(--zn-system-primary, var(--bs-primary, #4f8cff));
    --zl-renew-button-text: var(--bs-primary-inverse, #ffffff);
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
    --zl-renew-bg: var(--surface, var(--bs-body-bg, #151419));
    --zl-renew-panel: var(--surface, var(--bs-body-bg, #1b1a20));
    --zl-renew-soft: var(--surface-soft, var(--bs-light, #242329));
    --zl-renew-total: var(--surface-soft, var(--bs-light, #2c2b32));
    --zl-renew-text: var(--text-main, var(--bs-body-color, #ffffff));
    --zl-renew-muted: var(--text-soft, var(--bs-secondary-color, #b8b6bf));
    --zl-renew-border: var(--surface-border, var(--bs-border-color, #4b4953));
    --zl-renew-success: var(--bs-success, #73d8a6);
    --zl-renew-danger: var(--bs-danger, #ff8a92);
    --zl-renew-button-bg: var(--zn-system-primary, var(--bs-primary, #4f8cff));
    --zl-renew-button-text: var(--bs-primary-inverse, #ffffff);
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
}

#drawer_order_view .order-panel {
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, .08);
}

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
/*@@ZONELY_ASSET:Styles/Store/product_view_unified.php@@*/
html body #toast-container { z-index: 2147483647 !important; }
.zonely-shop-price-card .zonely-shop-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .25rem;
    border: 1px solid color-mix(in srgb, var(--shop-badge-accent) 35%, transparent);
    border-radius: .5rem;
    background: color-mix(in srgb, var(--shop-badge-accent) 15%, transparent);
    color: color-mix(in srgb, var(--shop-badge-accent) 64%, var(--zl-shop-text, currentColor)) !important;
    padding: .25rem .55rem;
    font-size: .82rem;
    font-weight: 750;
    line-height: 1.25;
    text-align: center;
    font-variant-numeric: tabular-nums;
    --shop-badge-accent: #149060;
}
.zonely-shop-price-card .zonely-shop-badge.is-stock-unlimited { --shop-badge-accent: #287bd8; }
.zonely-shop-price-card .zonely-shop-badge.is-stock-limited { --shop-badge-accent: #a46a17; }
.zonely-shop-price-card .zonely-shop-badge.is-stock-empty { --shop-badge-accent: #c83b59; }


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

.zonely-shop-unified-comparison {
    display: grid;
    gap: 12px;
    width: 100%;
    min-width: 0;
    margin-top: 10px;
    padding-top: 16px;
    border-top: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
}

.zonely-shop-unified-comparison-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.zonely-shop-unified-comparison-head h3 {
    margin: 0;
    color: var(--zl-shop-text, #181c32);
    font-size: 15px;
    font-weight: 900;
}

.zonely-shop-unified-comparison-head span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 28px;
    padding: 0 8px;
    border-radius: 999px;
    color: var(--product-accent, var(--zl-shop-primary, #7239ea));
    background: color-mix(in srgb, var(--product-accent, var(--zl-shop-primary, #7239ea)) 12%, transparent);
    font-size: 11px;
    font-weight: 900;
}

.zonely-shop-unified-comparison-scroll {
    width: 100%;
    min-width: 0;
    overflow-x: auto;
    overscroll-behavior-inline: contain;
    padding-bottom: 4px;
}

.zonely-shop-unified-comparison-grid {
    display: grid;
    grid-template-columns: minmax(132px, 1.05fr) repeat(var(--zonely-comparison-columns), minmax(132px, 1fr));
    width: max(100%, calc(132px + (var(--zonely-comparison-columns) * 132px)));
    min-width: max-content;
    border: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-radius: 14px;
    overflow: hidden;
    background: var(--zl-shop-bg, #fff);
}

.zonely-shop-unified-comparison-corner,
.zonely-shop-unified-feature-name,
.zonely-shop-unified-feature-value,
.zonely-shop-unified-variant-card {
    min-width: 0;
    border-right: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
    border-bottom: 1px solid var(--zl-shop-line, rgba(127,127,127,.16));
}

.zonely-shop-unified-comparison-corner,
.zonely-shop-unified-feature-name {
    display: flex;
    align-items: center;
    padding: 12px;
    color: var(--zl-shop-text, #181c32);
    background: color-mix(in srgb, var(--product-accent, var(--zl-shop-primary, #7239ea)) 8%, var(--zl-shop-bg, #fff));
    font-size: 12px;
    font-weight: 900;
    overflow-wrap: anywhere;
}

.zonely-shop-unified-variant-card {
    display: grid;
    grid-template-rows: 92px auto auto auto;
    align-content: start;
    gap: 8px;
    padding: 12px;
    background: var(--zl-shop-bg, #fff);
    text-align: center;
}

.zonely-shop-unified-variant-card.is-current {
    background: color-mix(in srgb, var(--product-accent, var(--zl-shop-primary, #7239ea)) 7%, var(--zl-shop-bg, #fff));
    box-shadow: inset 0 3px 0 var(--product-accent, var(--zl-shop-primary, #7239ea));
}

.zonely-shop-unified-variant-media {
    display: grid;
    place-items: center;
    width: 100%;
    height: 92px;
    overflow: hidden;
    border-radius: 10px;
    background: var(--zl-shop-soft, #f5f8fa);
}

.zonely-shop-unified-variant-media img {
    display: block !important;
    width: auto !important;
    max-width: 82px !important;
    height: auto !important;
    max-height: 82px !important;
    object-fit: contain !important;
    opacity: 1 !important;
    visibility: visible !important;
}

.zonely-shop-unified-variant-media-empty {
    color: var(--zl-shop-muted, #7e8299);
    font-size: 30px;
}

.zonely-shop-unified-variant-title {
    color: var(--zl-shop-text, #181c32);
    font-size: 12px;
    font-weight: 900;
    line-height: 1.35;
    overflow-wrap: anywhere;
}

.zonely-shop-unified-variant-price {
    color: var(--product-accent, var(--zl-shop-primary, #7239ea));
    font-size: 12px;
    font-weight: 900;
}

.zonely-shop-unified-variant-card .zonely-shop-unified-variant-view {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    min-height: 38px !important;
    margin: 0 !important;
    padding: 8px 10px !important;
    border: 1px solid var(--product-accent, var(--zl-shop-primary, #7239ea)) !important;
    border-radius: 10px !important;
    background: var(--product-accent, var(--zl-shop-primary, #7239ea)) !important;
    color: #fff !important;
    font: inherit !important;
    font-size: 11px !important;
    font-weight: 900 !important;
    line-height: 1 !important;
    text-decoration: none !important;
    cursor: pointer !important;
    transition: transform .18s ease, filter .18s ease, box-shadow .18s ease !important;
}

.zonely-shop-unified-variant-card .zonely-shop-unified-variant-view:hover,
.zonely-shop-unified-variant-card .zonely-shop-unified-variant-view:focus-visible {
    transform: translateY(-1px) !important;
    filter: brightness(1.08) !important;
    box-shadow: 0 8px 20px color-mix(in srgb, var(--product-accent, var(--zl-shop-primary, #7239ea)) 24%, transparent) !important;
}

.zonely-shop-unified-feature-value {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 10px 12px;
    color: var(--zl-shop-muted, #7e8299);
    background: var(--zl-shop-bg, #fff);
    font-size: 12px;
    font-weight: 750;
    text-align: center;
    overflow-wrap: anywhere;
}

.zonely-shop-unified-feature-value.is-positive { color: #169b6b; font-size: 17px; }
.zonely-shop-unified-feature-value.is-negative { color: #dc3545; font-size: 17px; }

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
    background: linear-gradient(135deg, #1d2027 0%, #17191f 72%) !important;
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


html[data-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-total,
[data-bs-theme="dark"] .zonely-shop-swal-card .zonely-shop-price-total,
body.dark-mode .zonely-shop-swal-card .zonely-shop-price-total,
body.dark .zonely-shop-swal-card .zonely-shop-price-total {
    background: #1d2027 !important;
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
/* Product cover, title and description follow the same reading order. */
.zonely-shop-product-form .zonely-shop-product-overview {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    justify-items: center;
    gap: 1rem;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-media {
    width: min(100%, 20rem);
    height: auto;
    aspect-ratio: 1;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-media img {
    display: block;
    width: 100%;
    height: 100%;
    max-height: none;
    object-position: center;
    object-fit: contain;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-meta {
    width: min(100%, 44rem);
    min-width: 0;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-title { text-align: center; }
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-description {
    overflow-wrap: anywhere;
}

.zonely-shop-product-form .zonely-shop-product-overview {
    justify-items: stretch;
    align-items: start;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-meta { width: 100%; }
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-title { text-align: start; }
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-media {
    width: 100%;
    min-height: 0;
    justify-content: flex-start;
    padding: 0;
    border: 0 !important;
    background: transparent !important;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-media:not(:has(img)) { display: none !important; }
@media (min-width: 768px) {
    .zonely-shop-product-form .zonely-shop-product-overview:has(.zonely-shop-product-media img) {
        grid-template-columns: minmax(8rem, 15rem) minmax(0, 1fr);
    }
}

/* Align the dialog cover and text with the product page. */
.zonely-shop-product-form .zonely-shop-product-overview:has(.zonely-shop-product-media img) {
    grid-template-columns: minmax(0, 1fr);
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-media {
    width: min(100%, 15rem);
    aspect-ratio: auto;
    justify-self: start;
}
.zonely-shop-product-form .zonely-shop-product-overview .zonely-shop-product-media img { height: auto; }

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
    overscroll-behavior: contain !important;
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
    flex: 1 1 0 !important;
    min-height: 0 !important;
    height: auto !important;
    max-height: 100% !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain !important;
    -webkit-overflow-scrolling: touch;
    scrollbar-gutter: stable;
    touch-action: pan-y !important;
    pointer-events: auto !important;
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
    color: var(--support-muted, var(--bs-text-muted));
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

html.norix-theme #drawer_supports_edit {
    --support-surface: var(--norix-surface, var(--bs-body-bg, #fff));
    --support-soft: var(--norix-surface-soft, var(--bs-light, #f5f7fb));
    --support-text: var(--norix-text, var(--bs-body-color, #181c32));
    --support-muted: var(--norix-muted, var(--bs-text-muted, #697386));
    --support-line: var(--norix-line, rgba(24, 28, 50, .12));
    --support-drawer-line: var(--norix-line, rgba(127, 127, 127, .14));
    --support-drawer-soft: var(--norix-surface-soft, rgba(127, 127, 127, .055));
}

html.norix-theme #drawer_supports_edit .card-toolbar > span {
    border-color: var(--norix-line, rgba(127, 127, 127, .14)) !important;
    background: color-mix(in srgb, var(--norix-purple, #8b5cf6) 10%, transparent) !important;
    color: var(--norix-text, var(--bs-text-muted)) !important;
}

html.norix-theme #drawer_supports_edit .card-toolbar > .support-category-pill {
    background: color-mix(in srgb, #22d3ee 10%, transparent) !important;
    color: color-mix(in srgb, #22d3ee 72%, var(--norix-text, #fff)) !important;
}

html.norix-theme #drawer_supports_edit .card-toolbar > .support-date-pill {
    background: var(--norix-surface-soft, rgba(127, 127, 127, .08)) !important;
    color: var(--norix-muted, var(--bs-text-muted)) !important;
}

html.norix-theme #drawer_supports_edit .card-toolbar > .support-status-pill {
    background: color-mix(in srgb, var(--norix-purple, #8b5cf6) 13%, transparent) !important;
    color: color-mix(in srgb, var(--norix-purple, #8b5cf6) 78%, var(--norix-text, #fff)) !important;
}

html.norix-theme #drawer_supports_edit .support-meta-pill .badge {
    margin: -3px -6px !important;
    padding: 5px 8px !important;
    border: 0 !important;
    border-radius: 999px !important;
    background: transparent !important;
    color: inherit !important;
    font-size: inherit !important;
    line-height: 1 !important;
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
    --support-surface: var(--surface, var(--bs-body-bg, #10141c));
    --support-soft: var(--surface-soft, var(--bs-light, #181e28));
    --support-text: var(--text-main, var(--bs-body-color, #f3f6fb));
    --support-muted: var(--text-soft, var(--bs-text-muted, #a0a9b8));
    --support-line: var(--surface-border, rgba(255, 255, 255, .11));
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

#drawer_supports_edit :is(#firstMessageContainer2, #messagesContainer2) .avatar-stack {
    width: 50px !important;
    height: 50px !important;
    min-width: 50px !important;
    flex: 0 0 50px !important;
    overflow: visible !important;
}

#drawer_supports_edit :is(#firstMessageContainer2, #messagesContainer2) .avatar-stack > img {
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important;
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
    overscroll-behavior: contain !important;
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
    flex: 1 1 0 !important;
    min-height: 0 !important;
    height: auto !important;
    max-height: 100% !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    overscroll-behavior: contain !important;
    -webkit-overflow-scrolling: touch;
    scrollbar-gutter: stable;
    touch-action: pan-y !important;
    pointer-events: auto !important;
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

html.norix-theme #drawer_supports_edit {
    --support-surface: var(--norix-surface, var(--bs-body-bg, #fff));
    --support-soft: var(--norix-surface-soft, var(--bs-light, #f5f7fb));
    --support-text: var(--norix-text, var(--bs-body-color, #181c32));
    --support-muted: var(--norix-muted, var(--bs-text-muted, #697386));
    --support-line: var(--norix-line, rgba(24, 28, 50, .12));
    --support-drawer-line: var(--norix-line, rgba(127, 127, 127, .14));
    --support-drawer-soft: var(--norix-surface-soft, rgba(127, 127, 127, .055));
}
html.norix-theme #drawer_supports_edit .card-header {
    background: var(--norix-surface, var(--bs-body-bg)) !important;
}
html.norix-theme #drawer_supports_edit .card-toolbar > span {
    border-color: var(--norix-line, rgba(127, 127, 127, .14)) !important;
    background: color-mix(in srgb, var(--norix-purple, #8b5cf6) 10%, transparent) !important;
    color: var(--norix-text, var(--bs-text-muted)) !important;
}
html.norix-theme #drawer_supports_edit .card-toolbar > .support-category-pill {
    background: color-mix(in srgb, var(--norix-cyan, #22d3ee) 10%, transparent) !important;
    color: color-mix(in srgb, var(--norix-cyan, #22d3ee) 72%, var(--norix-text, #fff)) !important;
}
html.norix-theme #drawer_supports_edit .card-toolbar > .support-date-pill {
    background: var(--norix-surface-soft, rgba(127, 127, 127, .08)) !important;
    color: var(--norix-muted, var(--bs-text-muted)) !important;
}
html.norix-theme #drawer_supports_edit .card-toolbar > .support-status-pill {
    background: color-mix(in srgb, var(--norix-purple, #8b5cf6) 13%, transparent) !important;
    color: color-mix(in srgb, var(--norix-purple, #8b5cf6) 78%, var(--norix-text, #fff)) !important;
}
html.norix-theme #drawer_supports_edit .support-meta-pill .badge {
    margin: -3px -6px !important;
    padding: 5px 8px !important;
    border: 0 !important;
    border-radius: 999px !important;
    background: transparent !important;
    color: inherit !important;
    font-size: inherit !important;
    line-height: 1 !important;
}
html.norix-theme #drawer_supports_edit .card-toolbar > .btn {
    background: var(--norix-surface-soft, var(--bs-light)) !important;
    color: var(--norix-text) !important;
}
html.norix-theme #drawer_supports_edit .card-toolbar > .btn:hover {
    background: color-mix(in srgb, var(--norix-purple, #8b5cf6) 14%, transparent) !important;
    color: var(--norix-purple, #8b5cf6) !important;
}
html.norix-theme #drawer_supports_edit,
html.norix-theme #drawer_supports_edit .support-drawer-card,
html.norix-theme #drawer_supports_edit #zonely_drawer_chat_messenger_body,
html.norix-theme #drawer_supports_edit .support-typing-section,
html.norix-theme #drawer_supports_edit .card-footer.support-compose-footer {
    background: var(--norix-surface, var(--bs-body-bg)) !important;
    color: var(--norix-text, var(--bs-body-color)) !important;
}
html.norix-theme #drawer_supports_edit .support-top-row,
html.norix-theme #drawer_supports_edit .separator {
    border-color: var(--norix-line, rgba(127, 127, 127, .14)) !important;
}
html.norix-theme #drawer_supports_edit .support-top-left,
html.norix-theme #drawer_supports_edit .support-top-right,
html.norix-theme #drawer_supports_edit .support-top-left span,
html.norix-theme #drawer_supports_edit .support-top-right span {
    color: var(--norix-text, var(--bs-body-color)) !important;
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
    --support-surface: var(--surface, var(--bs-body-bg, #10141c));
    --support-soft: var(--surface-soft, var(--bs-light, #181e28));
    --support-text: var(--text-main, var(--bs-body-color, #f3f6fb));
    --support-muted: var(--text-soft, var(--bs-text-muted, #a0a9b8));
    --support-line: var(--surface-border, rgba(255, 255, 255, .11));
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

#drawer_supports_edit :is(#firstMessageContainer2, #messagesContainer2) .avatar-stack {
    width: 50px !important;
    height: 50px !important;
    min-width: 50px !important;
    flex: 0 0 50px !important;
    overflow: visible !important;
}

#drawer_supports_edit :is(#firstMessageContainer2, #messagesContainer2) .avatar-stack > img {
    width: 100% !important;
    height: 100% !important;
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important;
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

/*@@ZONELY_ASSET:Styles/Friends/friends_view.php@@*/
#drawer_friends_panel{color:var(--text-main,var(--bs-body-color,#18181b));background:var(--surface,var(--bs-body-bg,#fff))!important}
#drawer_friends_panel .nav-link{background:var(--surface-soft,var(--bs-tertiary-bg,#f4f4f5))!important;color:var(--text-main,var(--bs-body-color,#18181b))!important;border:1px solid var(--border,var(--bs-border-color,#d4d4d8))}
#drawer_friends_panel .nav-link.active{background:var(--bs-primary,#2563eb)!important;color:#fff!important}
#drawer_friends_panel .card,#drawer_friends_panel .card-body,#drawer_friends_panel #friendsGlobalMessages,#drawer_friends_panel #friendsChatMessages{background:var(--surface,var(--bs-body-bg,#fff))!important;color:var(--text-main,var(--bs-body-color,#18181b))!important}
#drawer_friends_panel .text-dark{color:var(--text-main,var(--bs-body-color,#18181b))!important}
/*@@END_ZONELY_ASSET@@*/
