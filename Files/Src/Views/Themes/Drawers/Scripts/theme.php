/*@@ZONELY_ASSET:Scripts/Auctions/auction_user_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_auctions_edit");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;

    $('#auctionsEditForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();

        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }

        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
            url: '[% server:controller_url_auctions_auctions_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    toastr.success(data.message);
                    KTDrawer.createInstances();
                    var drawerElement = document.querySelector("#drawer_auctions_edit");
                    var drawer = KTDrawer.getInstance(drawerElement);
                    drawer.hide();
                    loadPage('/products');
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Carts/cart_view.php@@*/
// [% bundle:runtime %]
(function($) {
    const API_URL = "[% server:controller_url_carts_cart_view %]";
    const API_USER = "[% server:controller_url_carts_carts_user_list %]";
    const CREDIT_NAME = [% server:value_credit_name %];
    const ACTIVE_CURRENCY_CODE = [% server:value_active_currency_code %];
    const PRICE_DECIMALS = [% server:value_price_decimals %];
    const HIDE_CURRENCY_SYMBOL = [% server:value_hide_currency_symbol %] === 1;
    const INITIAL_CURRENCY_SYMBOL = [% server:value_display_currency_symbol %];
    const DIRECT_PURCHASE_ENABLED = [% server:value_settings_direct_purchase_status %];
    const DIRECT_CHECKOUT_STORAGE_KEY = 'zonely_direct_checkout';
    const DIRECT_CART_KEY = [% server:value_direct_cart_key %];
    const $loader = $("#cart-loader");
    const $empty = $("#cart-empty");
    const $items = $("#cart-items");
    const $footer = $("#cart-footer");
    const $required = $("#required-inputs");
    let currencySymbol = INITIAL_CURRENCY_SYMBOL;
    let lastCartData = null;

    function iconRefresh() {
        if (window.feather && typeof window.feather.replace === "function") {
            window.feather.replace();
        }
    }

    function escapeHtml(value) {
        return String(value || "").replace(/[&<>"']/g, function(char) {
        return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[char];
    });
}

function notify(type, message) {
    if (window.toastr && typeof window.toastr[type] === "function") {
        window.toastr[type](message);
        return;
    }
    if (window.Swal) {
        Swal.fire({ icon: type === "success" ? "success" : "error", text: message });
    }
}

function parseResponse(res) {
    if (typeof res === "object") return res;
    try { return JSON.parse(String(res)); } catch (e) { return null; }
}

function getCookie(name) {
    const parts = ("; " + document.cookie).split("; " + name + "=");
    return parts.length === 2 ? parts.pop().split(";").shift() : null;
}

function money(value) {
    const amount = Number(value) || 0;
    const formatted = new Intl.NumberFormat("tr-TR", {
        minimumFractionDigits: PRICE_DECIMALS,
        maximumFractionDigits: PRICE_DECIMALS
    }).format(amount);

    return formatted + (HIDE_CURRENCY_SYMBOL || !currencySymbol ? "" : " " + currencySymbol) + " " + CREDIT_NAME;
}

function loadCurrency() {
    const code = String(getCookie("active_currency") || ACTIVE_CURRENCY_CODE || "TRY")
    .trim()
    .toUpperCase();
    const symbols = {
        TRY: "₺",
        USD: "$",
        EUR: "€",
        GBP: "£",
        JPY: "¥",
        CNY: "¥",
        RUB: "₽",
        AZN: "₼",
        SAR: "﷼",
        AED: "د.إ",
        CHF: "CHF",
        CAD: "C$",
        AUD: "A$"
    };

    currencySymbol = symbols[code] || code || INITIAL_CURRENCY_SYMBOL;
}

function updateGlobalCount(count) {
    count = Number(count) || 0;
    $("#header-count").text(count);
    const symbol = document.getElementById("shopping-cart-symbol");
    const number = document.getElementById("shopping-cart-number");
    if (symbol?.hasAttribute('data-zonely-cart-count') && window.ZonelyUIComponents?.setCartCount) {
        window.ZonelyUIComponents.setCartCount(count);
    } else if (symbol) {
        symbol.innerHTML = count > 0
        ? '<span class="symbol-badge badge badge-circle bg-primary start-0">' + count + '</span>'
        : "";
    }
    if (number) number.textContent = String(count);
}

window.fetchGlobalCart = function() {
    fetch(API_USER)
    .then(function(r) { return r.json(); })
    .then(function(data) {
        updateGlobalCount(data && data.status === "success"
        ? (data.items ? data.items.length : data.message)
        : 0);
    })
    .catch(function() { updateGlobalCount(0); });
};

function attrs(item) {
    let value = item.cart_id ? ' data-cart-id="' + item.cart_id + '"' : "";
    if (item.selection_key) value += ' data-selection-key="' + escapeHtml(item.selection_key) + '"';
    if (item.id) value += ' data-product-id="' + item.id + '"';
    if (item.packets_id) value += ' data-packets-id="' + item.packets_id + '"';
    if (item.auctions_id) value += ' data-auctions-id="' + item.auctions_id + '"';
    if (item.skinaffiliationid) value += ' data-skinaffiliation-id="' + item.skinaffiliationid + '"';
    if (item.skinid) value += ' data-skin-id="' + item.skinid + '"';
    if (item.cosmeticid) value += ' data-cosmetic-id="' + item.cosmeticid + '"';
    if (item.orderid !== null && item.orderid !== undefined) value += ' data-order-id="' + item.orderid + '"';
    return value;
}

function actionUrl(action, $element, quantity) {
    let url = API_URL + "&action=" + encodeURIComponent(action);
    const map = {
        "cart-id": "cart_id",
        "selection-key": "selection_key",
        "product-id": "productid",
        "packets-id": "packets_id",
        "auctions-id": "auctions_id",
        "skinaffiliation-id": "skinaffiliation_id",
        "skin-id": "skin_id",
        "cosmetic-id": "cosmetic_id",
        "order-id": "orderid"
    };
    Object.keys(map).forEach(function(key) {
        const value = $element.attr("data-" + key);
        if (value !== undefined && value !== "") {
            url += "&" + map[key] + "=" + encodeURIComponent(value);
        }
    });
    if (quantity !== undefined) url += "&quantity=" + encodeURIComponent(quantity);
    return url;
}

function sourceLabel(source) {
    if (source === "product") return "%product_discount%";
    if (source === "%global_lowercase%") return "%other_discounts%";
    if (source === "campaign") return "%campaign%";
    return "";
}

function optionPriceLabel(price) {
    price = Number(price) || 0;
    if (!price) return "";
    return " (" + (price > 0 ? "+" : "") + money(price) + ")";
}

function salesValueMap(rows, keyName) {
    const map = {};
    (Array.isArray(rows) ? rows : []).forEach(function(row) {
        if (!row || row[keyName] === undefined) return;
        map[String(row[keyName])] = row;
    });
    return map;
}

function renderSalesEditor(item) {
    const form = item && item.sales_form ? item.sales_form : null;
    if (!form || !form.has_options) return "";

    const required = !!item.sales_options_error;
    const panelClass = required ? "zc-sales-panel" : "zc-sales-panel d-none";
    const variants = Array.isArray(form.variants) ? form.variants : [];
    const questions = Array.isArray(form.questions) ? form.questions : [];
    const extras = Array.isArray(form.extras) ? form.extras : [];

    let html = '<div class="zc-sales-wrap">';
    html += '<button type="button" class="zc-sales-toggle' + (required ? ' is-required' : '') + '">';
    html += required
    ? '%complete_selections%'
    : '%edit_selections%';
    html += '</button>';
    html += '<div class="' + panelClass + '">';

    if (required) {
        html += '<div class="zc-sales-error">' + escapeHtml(item.sales_options_error) + '</div>';
    } else {
        html += '<div class="zc-sales-error d-none"></div>';
    }

    if (variants.length) {
        html += '<div class="zc-sales-group">';
        html += '<div class="zc-sales-group-title">%variants%</div>';

        variants.forEach(function(variant) {
            const id = Number(variant.id) || 0;
            const type = String(variant.type || 'text');
            html += '<div class="zc-sales-field zc-sales-variant" data-variant-id="' + id + '" data-variant-type="' + escapeHtml(type) + '">';
            html += '<label>' + escapeHtml(variant.name || '%variant%') + ' <span class="text-danger">*</span></label>';

            if (type === 'dropdown') {
                html += '<select class="form-select zc-sales-control">';
                html += '<option value="">%select%</option>';
                (Array.isArray(variant.options) ? variant.options : []).forEach(function(option) {
                    const selected = Number(variant.option_id) === Number(option.id) ? ' selected' : '';
                    html += '<option value="' + Number(option.id || 0) + '"'
                    + ' data-option-value="' + escapeHtml(option.value || '') + '"'
                    + ' data-option-price="' + Number(option.price || 0) + '"'
                    + selected + '>'
                    + escapeHtml(option.name || '') + escapeHtml(optionPriceLabel(option.price))
                    + '</option>';
                });
                html += '</select>';
            } else {
                const inputType = type === 'number' ? 'number' : 'text';
                html += '<input type="' + inputType + '" class="form-control zc-sales-control" value="'
                + escapeHtml(variant.value || '') + '"'
                + (type === 'number' ? ' step="any"' : ' maxlength="500"')
                + '>';
            }

            html += '</div>';
        });

        html += '</div>';
    }

    if (questions.length) {
        html += '<div class="zc-sales-group">';
        html += '<div class="zc-sales-group-title">%questions%</div>';

        questions.forEach(function(question) {
            const index = Number(question.index) || 0;
            const type = String(question.type || 'text');
            const requiredMark = question.required ? ' <span class="text-danger">*</span>' : '';
            const answer = question.answer === null || question.answer === undefined ? '' : question.answer;

            html += '<div class="zc-sales-field zc-sales-question" data-question-index="' + index + '" data-question-type="' + escapeHtml(type) + '" data-required="' + (question.required ? '1' : '0') + '">';
            html += '<label>' + escapeHtml(question.question || '%question%') + requiredMark + '</label>';

            if (type === 'textarea') {
                html += '<textarea class="form-control zc-sales-control" maxlength="5000">' + escapeHtml(answer) + '</textarea>';
            } else if (type === 'select') {
                html += '<select class="form-select zc-sales-control">';
                html += '<option value="">%select%</option>';
                (Array.isArray(question.options) ? question.options : []).forEach(function(option) {
                    const selected = String(answer) === String(option) ? ' selected' : '';
                    html += '<option value="' + escapeHtml(option) + '"' + selected + '>' + escapeHtml(option) + '</option>';
                });
                html += '</select>';
            } else if (type === 'checkbox') {
                html += '<label class="zc-sales-check"><input type="checkbox" class="form-check-input zc-sales-control"'
                + (answer === true || String(answer) === '1' ? ' checked' : '')
                + '><span>%i_agree%</span></label>';
            } else if (type === 'file') {
                html += '<input type="file" class="form-control zc-sales-control" accept=".jpg,.jpeg,.png,.webp,.pdf,.txt,.zip">';
                html += '<span class="zc-sales-file-name">'
                + escapeHtml(question.file_name || '%file_not_selected%')
                + '</span>';
            } else {
                const inputType = type === 'number' ? 'number' : (type === 'date' ? 'date' : 'text');
                html += '<input type="' + inputType + '" class="form-control zc-sales-control" value="'
                + escapeHtml(answer) + '"'
                + (type === 'number' ? ' step="any"' : '')
                + '>';
            }

            html += '</div>';
        });

        html += '</div>';
    }

    if (extras.length) {
        html += '<div class="zc-sales-group">';
        html += '<div class="zc-sales-group-title">%extra_services%</div>';

        extras.forEach(function(extra) {
            const index = Number(extra.index) || 0;
            const mode = String(extra.mode || 'single');
            html += '<div class="zc-sales-field zc-sales-extra" data-extra-index="' + index + '" data-extra-mode="' + escapeHtml(mode) + '" data-required="' + (extra.required ? '1' : '0') + '" data-extra-price="' + Number(extra.price || 0) + '">';
            html += '<label>' + escapeHtml(extra.name || '%extra_service%')
            + (extra.required ? ' <span class="text-danger">*</span>' : '')
            + '</label>';

            if (extra.description) {
                html += '<small>' + escapeHtml(extra.description) + '</small>';
            }

            if (mode === 'quantity') {
                html += '<input type="number" class="form-control zc-sales-control" min="'
                + (extra.required ? '1' : '0') + '" max="' + Number(extra.max_quantity || 1)
                + '" value="' + Number(extra.quantity || 0) + '">';
            } else {
                html += '<label class="zc-sales-check"><input type="checkbox" class="form-check-input zc-sales-control"'
                + (Number(extra.quantity || 0) > 0 ? ' checked' : '')
                + '><span>%add%</span></label>';
            }

            if (Number(extra.price || 0) > 0) {
                html += '<span class="zc-sales-extra-price">+' + escapeHtml(money(extra.price)) + '</span>';
            }

            html += '</div>';
        });

        html += '</div>';
    }

    html += '<div class="zc-sales-preview">';
    html += '<div class="zc-sales-preview-title">%selected_secondary%</div>';
    html += '<div class="zc-sales-preview-list"></div>';
    html += '<div class="zc-sales-preview-total d-none"><span>%extra_selection_amount%</span><strong></strong></div>';
    html += '</div>';
    html += '<button type="button" class="btn btn-primary btn-sm zc-sales-save">%save_selections%</button>';
    html += '</div></div>';
    return html;
}

function truncateText(value, length) {
    value = String(value || "").trim();
    if (value.length <= length) return value;
    return value.substring(0, Math.max(0, length - 1)) + "…";
}

function snapshotModifierTotal(item) {
    const snapshot = item && item.sales_options ? item.sales_options : {};
    const unit = Number(snapshot.modifier_unit || 0) || 0;
    const qty = Math.max(1, Number(item && item.quantity ? item.quantity : 1) || 1);
    return unit * qty;
}

function renderSelectedSummary(data) {
    const $box = $("#cart-selected-summary");
    const $list = $("#cart-selected-summary-list");
    const $row = $("#row-selected-options-total");
    const $value = $("#val-selected-options-total");

    $list.empty();
    let total = 0;
    let hasAny = false;

    (Array.isArray(data && data.items ? data.items : []) ? data.items : []).forEach(function(item) {
        const summary = Array.isArray(item.options_summary) ? item.options_summary : [];
        if (!summary.length) return;

        hasAny = true;
        const modifier = snapshotModifierTotal(item);
        total += modifier;

        const lines = summary.map(function(entry) {
            const label = escapeHtml(entry && entry.label ? entry.label : "");
            const value = escapeHtml(entry && entry.value ? truncateText(entry.value, 64) : "");
            return '<div class="zc-selected-item-line">' +
            (label ? '<strong>' + label + ':</strong> ' : '') +
            value +
            '</div>';
        }).join("");

        $list.append(
        '<div class="zc-selected-item">' +
        '<div class="zc-selected-item-head">' +
        '<div class="zc-selected-item-name">' + escapeHtml(item.name || "%product%") + '</div>' +
        (modifier > 0 ? '<div class="zc-selected-item-price">+' + escapeHtml(money(modifier)) + '</div>' : '') +
        '</div>' +
        lines +
        '</div>'
        );
    });

    if (hasAny) {
        $box.removeClass("d-none");
    } else {
        $box.addClass("d-none");
    }

    if (total > 0) {
        $row.removeClass("d-none");
        $value.text("+" + money(total));
    } else {
        $row.addClass("d-none");
    }
}

function renderSalesPreview($wrap) {
    const $panel = $wrap.find(".zc-sales-panel").first();
    const $list = $panel.find(".zc-sales-preview-list").first();
    const $total = $panel.find(".zc-sales-preview-total").first();
    const $totalValue = $total.find("strong").first();

    if (!$list.length) return;

    const lines = [];
    let extraTotal = 0;

    $panel.find(".zc-sales-variant").each(function() {
        const $row = $(this);
        const name = $.trim($row.find("label").first().text().replace(/\*/g, ""));
        const type = String($row.attr("data-variant-type") || "text");
        const $control = $row.find(".zc-sales-control").first();

        if (type === "dropdown") {
            const $selected = $control.find("option:selected");
            const value = $.trim(String($selected.attr("data-option-value") || $selected.text() || ""));
            const price = Number($selected.attr("data-option-price") || 0) || 0;
            if (value) {
                lines.push({
                    name: name,
                    value: value,
                    price: price
                });
                extraTotal += price;
            }
            return;
        }

        const value = $.trim(String($control.val() == null ? "" : $control.val()));
        if (value) {
            lines.push({
                name: name,
                value: truncateText(value, 64),
                price: 0
            });
        }
    });

    $panel.find(".zc-sales-question").each(function() {
        const $row = $(this);
        const name = $.trim($row.find("label").first().text().replace(/\*/g, ""));
        const type = String($row.attr("data-question-type") || "text");
        const $control = $row.find(".zc-sales-control").first();
        let value = "";

        if (type === "checkbox") {
            value = $control.is(":checked") ? "%yes%" : "";
        } else if (type === "file") {
            const stored = $control.data("zc-file-answer");
            const fileName = $.trim(String((stored && stored.name) || ""));
            value = fileName || $.trim(String($row.find(".zc-sales-file-name").text() || ""));
            if (value === "%file_not_selected%" || value === "%file_could_not_read%" || value === "%file_preparing%") {
                value = "";
            }
        } else {
            value = $.trim(String($control.val() == null ? "" : $control.val()));
        }

        if (value) {
            lines.push({
                name: name,
                value: truncateText(value, 64),
                price: 0
            });
        }
    });

    $panel.find(".zc-sales-extra").each(function() {
        const $row = $(this);
        const name = $.trim($row.find("label").first().text().replace(/\*/g, ""));
        const mode = String($row.attr("data-extra-mode") || "single");
        const unitPrice = Number($row.attr("data-extra-price") || 0) || 0;
        const $control = $row.find(".zc-sales-control").first();
        let quantity = 0;

        if (mode === "quantity") {
            quantity = Math.max(0, Number($control.val()) || 0);
        } else {
            quantity = $control.is(":checked") ? 1 : 0;
        }

        if (quantity > 0) {
            const linePrice = unitPrice * quantity;
            extraTotal += linePrice;
            lines.push({
                name: name,
                value: quantity > 1 ? "%x_lowercase%" + quantity : "%selected_alternate%",
                price: linePrice
            });
        }
    });

    if (!lines.length) {
        $list.html('<div class="zc-sales-preview-line">%yet_selection_not_made%</div>');
        $total.addClass("d-none");
        return;
    }

    $list.html(lines.map(function(line) {
        return '<div class="zc-sales-preview-item">' +
        '<div class="zc-sales-preview-head">' +
        '<div class="zc-sales-preview-name">' + escapeHtml(line.name) + '</div>' +
        (line.price > 0 ? '<div class="zc-sales-preview-price">+' + escapeHtml(money(line.price)) + '</div>' : '') +
        '</div>' +
        '<div class="zc-sales-preview-line">' + escapeHtml(line.value) + '</div>' +
        '</div>';
    }).join(""));

    if (extraTotal > 0) {
        $total.removeClass("d-none");
        $totalValue.text("+" + money(extraTotal));
    } else {
        $total.addClass("d-none");
    }
}

function renderOptions(item) {
    const lines = [];
    (Array.isArray(item.options_summary) ? item.options_summary : []).forEach(function(option) {
        const label = escapeHtml(option && option.label ? option.label : "");
        const value = escapeHtml(option && option.value ? option.value : "");
        if (!label && !value) return;
        lines.push(
        '<div class="zc-option-line">' +
        (label ? '<strong>' + label + ':</strong>' : '') +
        (value ? '<span>' + value + '</span>' : '') +
        '</div>'
        );
    });

    if (item.sales_options_error) {
        lines.push(
        '<div class="zc-option-line zc-option-error">' +
        '<strong>%selections%:</strong>' +
        '<span>' + escapeHtml(item.sales_options_error) + '</span>' +
        '</div>'
        );
    }

    return lines.length ? '<div class="zc-options">' + lines.join("") + '</div>' : "";
}

function renderItems(data) {
    $items.empty();
    data.items.forEach(function(item) {
        const locked = !!item.auctions_id;
        const stock = Number(item.stock);
        const hasDiscount = Number(item.line_list_total) > Number(item.line_total);
        const source = sourceLabel(item.discount_source);
        const image = item.image
        ? '<img src="' + String(item.image).replace(/"/g, "&quot;") + '" alt="">'
        : '<i data-feather="package"></i>';
        const chips = [
        item.auctions_id ? '<span class="zc-chip zc-chip-auction">%auction%</span>' : "",
        source ? '<span class="zc-chip">' + source + '</span>' : "",
        !item.auctions_id && stock !== -1 ? '<span class="zc-chip zc-chip-stock">%stock%: ' + stock + '</span>' : ""
        ].join("");
        const price = (hasDiscount
        ? '<span class="zc-old">' + money(item.line_list_total) + '</span>'
        : "") + '<span class="zc-new">' + money(item.line_total) + '</span>';
        const options = renderOptions(item);

        $items.append(
        '<div class="zc-item"' + attrs(item) + '>' +
        '<div class="zc-image">' + image + '</div>' +
        '<div class="min-w-0">' +
        '<div class="zc-name">' + escapeHtml(item.name) + '</div>' +
        '<div class="zc-meta">' + chips + '</div>' +
        options +
        '<div class="zc-item-bottom">' +
        '<div class="zc-qty">' +
        '<button type="button" class="zc-dec"' + (locked ? " disabled" : "") + '><i data-feather="minus"></i></button>' +
        '<input type="text" value="' + item.quantity + '" readonly>' +
        '<button type="button" class="zc-inc"' + (locked ? " disabled" : "") + '><i data-feather="plus"></i></button>' +
        '</div>' +
        '<div class="zc-price">' + price + '</div>' +
        '</div>' +
        '</div>' +
        '<button type="button" class="zc-remove"><i data-feather="trash-2"></i></button>' +
        renderSalesEditor(item) +
        '</div>'
        );
    });
    iconRefresh();
    $("#drawer_carts_view .zc-sales-wrap").each(function() {
        renderSalesPreview($(this));
    });
}

function toggleMoneyRow(row, valueId, amount, prefix) {
    const value = Number(amount) || 0;
    const $row = $(row);
    if (value > 0) {
        $row.removeClass("d-none");
        $(valueId).text((prefix || "") + money(value));
    } else {
        $row.addClass("d-none");
    }
}

function renderSummary(data) {
    const summary = data.summary || {};
    const sources = summary.sources || {};
    $("#val-original").text(money(summary.original_subtotal));
    toggleMoneyRow("#row-product-discount", "#val-product-discount", sources.product, "-");
    toggleMoneyRow("#row-global-discount", "#val-global-discount", sources.global, "-");
    toggleMoneyRow("#row-campaign-discount", "#val-campaign-discount", sources.campaign, "-");
    toggleMoneyRow("#row-coupon-discount", "#val-coupon-discount", summary.coupon_discount, "-");
    toggleMoneyRow("#row-tax", "#val-tax", summary.tax, "+");
    toggleMoneyRow("#row-savings", "#val-savings", summary.savings, "-");
    $("#val-total").text(money(summary.total));
    renderSelectedSummary(data);
}

function resetCoupon() {
    $("#input-coupon").val("").prop("readonly", false);
    $("#btn-coupon").removeClass("d-none");
    $("#btn-coupon-remove").addClass("d-none");
    $("#coupon-message").empty();
}

function render(data) {
    $loader.hide();
    lastCartData = data && data.status === "success" ? data : null;
    if (!data || data.status !== "success") {
        $items.html('<div class="alert alert-danger mb-0">%cart_could_not_load%</div>');
        return;
    }

    const count = data.items ? data.items.length : 0;
    const hasInvalidOptions = !!(data.items || []).some(function(item) {
        return !!item.sales_options_error;
    });
    updateGlobalCount(document.querySelector('[data-zonely-cart-count]')
        ? (data.items || []).reduce((total, item) => total + (Number(item.quantity) || 0), 0)
        : count);
    $("#btn-checkout").prop("disabled", hasInvalidOptions);

    if (!count) {
        $items.empty();
        $empty.removeClass("d-none");
        $footer.addClass("d-none");
        iconRefresh();
        return;
    }

    $empty.addClass("d-none");
    $footer.removeClass("d-none");
    renderItems(data);
    renderSummary(data);

    const requires = data.requires || {};
    if (requires.license || requires.smm) $required.removeClass("d-none");
    else $required.addClass("d-none");

    if (data.coupon) {
        $("#input-coupon").val(data.coupon).prop("readonly", true);
        $("#btn-coupon").addClass("d-none");
        $("#btn-coupon-remove").removeClass("d-none");
        $("#coupon-message").html('<span class="text-success">%applied%</span>');
    } else {
        resetCoupon();
    }
    iconRefresh();
}

function loadCart() {
    $loader.show();
    $empty.addClass("d-none");
    $footer.addClass("d-none");
    return $.ajax({ url: API_URL, type: "POST" })
    .then(function(res) {
        const data = parseResponse(res);
        loadCurrency();
        render(data);
        return data;
    }, function() {
        $loader.hide();
        $items.html('<div class="alert alert-danger mb-0">%cart_could_not_load%</div>');
    });
}

function errorMessage(token) {
    token = String(token || "").trim();
    if (token.indexOf("danger_stock") !== -1) return "%stock_insufficient%";
    if (token.indexOf("danger_auction_unavailable") !== -1) return "%auction_item_another_a_user_by_purchase_purchased_or_sale_removed%";
    if (token.indexOf("already_added") !== -1) return "%auction_item_already_in_cart%";
    if (token.indexOf("danger_product") !== -1) return "%product_not_found_alternate%";
    if (token.indexOf("danger_credit") !== -1) return "%insufficient_balance_period%";
    if (token.indexOf("danger_empty") !== -1) return "%cart_empty%";
    if (token.indexOf("danger_login") !== -1) return "%login_required_alternate%";
    if (token.indexOf("license-error") !== -1) return "%required_information_fill%";
    if (token.indexOf("danger_cart_sales_columns") !== -1) return "%cart_selection_fields_ready_insufficient%";
    if (token.indexOf("danger_cart_sales_columns") !== -1) return "%cart_selection_fields_ready_insufficient%";
    if (token.indexOf("danger_cart_purchase_options_table") !== -1) return "%purchase_selection_ready_insufficient%";
    if (token.indexOf("danger_sales_options|") !== -1) return token.split("|").slice(1).join("|") || "%product_selections_invalid%";
    return token || "%a_error_occurred_secondary%";
}

function salesQuestionAnswer($row) {
    const type = String($row.attr("data-question-type") || "text");
    const $control = $row.find(".zc-sales-control").first();

    if (type === "checkbox") {
        return $control.is(":checked");
    }
    if (type === "file") {
        return $control.data("zc-file-answer") || null;
    }
    return $.trim(String($control.val() == null ? "" : $control.val()));
}

function collectSalesOptions($item) {
    const variants = [];
    const questions = [];
    const extras = [];

    $item.find(".zc-sales-variant").each(function() {
        const $row = $(this);
        const $control = $row.find(".zc-sales-control").first();
        const type = String($row.attr("data-variant-type") || "text");
        const entry = {
            variant_id: Number($row.attr("data-variant-id")) || 0,
            type: type
        };

        if (type === "dropdown") {
            const $selected = $control.find("option:selected");
            entry.option_id = Number($control.val()) || 0;
            entry.value = String($selected.attr("data-option-value") || "");
        } else {
            entry.value = $.trim(String($control.val() == null ? "" : $control.val()));
        }
        variants.push(entry);
    });

    $item.find(".zc-sales-question").each(function() {
        const $row = $(this);
        questions.push({
            index: Number($row.attr("data-question-index")) || 0,
            answer: salesQuestionAnswer($row)
        });
    });

    $item.find(".zc-sales-extra").each(function() {
        const $row = $(this);
        const $control = $row.find(".zc-sales-control").first();
        const mode = String($row.attr("data-extra-mode") || "single");
        extras.push({
            index: Number($row.attr("data-extra-index")) || 0,
            quantity: mode === "quantity"
            ? Math.max(0, Number($control.val()) || 0)
            : ($control.is(":checked") ? 1 : 0)
        });
    });

    return {
        selectedVariants: JSON.stringify(variants),
        questionAnswers: JSON.stringify(questions),
        selectedExtras: JSON.stringify(extras)
    };
}

$(document)
.off("click.zcSalesToggle", "#drawer_carts_view .zc-sales-toggle")
.on("click.zcSalesToggle", "#drawer_carts_view .zc-sales-toggle", function() {
    $(this).closest(".zc-sales-wrap").find(".zc-sales-panel").first().toggleClass("d-none");
})
.off("input.zcSales change.zcSales", "#drawer_carts_view .zc-sales-control")
.on("input.zcSales change.zcSales", "#drawer_carts_view .zc-sales-control", function() {
    const $panel = $(this).closest(".zc-sales-panel");
    $panel.find(".zc-sales-error").addClass("d-none").text("");
    renderSalesPreview($(this).closest(".zc-sales-wrap"));
})
.off("change.zcSalesFile", "#drawer_carts_view .zc-sales-question[data-question-type='file'] input[type='file']")
.on("change.zcSalesFile", "#drawer_carts_view .zc-sales-question[data-question-type='file'] input[type='file']", function() {
    const input = this;
    const file = input.files && input.files[0] ? input.files[0] : null;
    const $input = $(input);
    const $name = $input.closest(".zc-sales-question").find(".zc-sales-file-name");

    if (!file) {
        $input.removeData("zc-file-answer");
        $name.text("%file_not_selected%");
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        input.value = "";
        $input.removeData("zc-file-answer");
        $name.text("%file_not_selected%");
        notify("error", "%file_mb_limit_exceeds%");
        return;
    }

    const reader = new FileReader();
    $input.data("zc-file-pending", true);
    $name.text("%file_preparing%");

    reader.onload = function(event) {
        $input.data("zc-file-answer", {
            name: file.name,
            type: file.type || "application/octet-stream",
            size: file.size,
            data: String(event.target && event.target.result ? event.target.result : "")
        });
        $input.removeData("zc-file-pending");
        $name.text(file.name);
        renderSalesPreview($input.closest(".zc-sales-wrap"));
    };
    reader.onerror = function() {
        $input.removeData("zc-file-pending");
        $input.removeData("zc-file-answer");
        $name.text("%file_could_not_read%");
        renderSalesPreview($input.closest(".zc-sales-wrap"));
    };
    reader.readAsDataURL(file);
})
.off("click.zcSalesSave", "#drawer_carts_view .zc-sales-save")
.on("click.zcSalesSave", "#drawer_carts_view .zc-sales-save", function() {
    const $button = $(this);
    const $item = $button.closest(".zc-item");
    const $error = $item.find(".zc-sales-error").first();

    let pending = false;
    $item.find("input[type='file']").each(function() {
        if ($(this).data("zc-file-pending")) pending = true;
    });
    if (pending) {
        notify("error", "%preparation_please_wait%");
        return;
    }

    const payload = collectSalesOptions($item);
    const original = $button.html();
    $button.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.ajax({
        type: "POST",
        url: actionUrl("saveOptions", $item),
        data: payload,
        dataType: "text"
    }).done(function(res) {
        const token = String(res || "").trim();
        if (token === "success") {
            notify("success", "%product_selections%");
            loadCart();
            return;
        }

        const message = errorMessage(token);
        $error.removeClass("d-none").text(message);
        notify("error", message);
    }).fail(function(xhr) {
        const message = errorMessage(xhr && xhr.responseText ? xhr.responseText : "");
        $error.removeClass("d-none").text(message);
        notify("error", message);
    }).always(function() {
        $button.prop("disabled", false).html(original);
    });
});

$(document)
.off("click.zcCart", "#drawer_carts_view .zc-inc, #drawer_carts_view .zc-dec")
.on("click.zcCart", "#drawer_carts_view .zc-inc, #drawer_carts_view .zc-dec", function() {
    const $button = $(this);
    const $item = $button.closest(".zc-item");
    const $input = $item.find(".zc-qty input");
    let quantity = Number($input.val()) || 1;
    quantity += $button.hasClass("zc-inc") ? 1 : -1;
    if (quantity < 1) return;

    $button.prop("disabled", true);
    $.get(actionUrl("update", $item, quantity), function(res) {
        const data = parseResponse(res);
        if (!data) {
            notify("error", errorMessage(res));
            return;
        }
        render(data);
    }).always(function() {
        $button.prop("disabled", false);
    });
})
.off("click.zcCart", "#drawer_carts_view .zc-remove")
.on("click.zcCart", "#drawer_carts_view .zc-remove", function() {
    const $item = $(this).closest(".zc-item");
    $item.css({ opacity: 0, transform: "translateX(12px)" });
    $.get(actionUrl("remove", $item), function(res) {
        const data = parseResponse(res);
        if (data) render(data);
        else loadCart();
    });
});

$("#btn-coupon").off("click.zcCart").on("click.zcCart", function() {
    const code = $.trim($("#input-coupon").val());
    if (!code) return;
    const $button = $(this).prop("disabled", true);
    $.post(API_URL + "&action=setCoupon&coupon=" + encodeURIComponent(code), function(res) {
        const token = String(res).trim();
        if (token.indexOf("success_coupon") !== -1) {
            notify("success", "%applied%");
            loadCart();
            return;
        }
        if (token.indexOf("danger_coupon_min_payment") !== -1) {
            const min = token.split("|")[1] || "";
            $("#coupon-message").html('<span class="text-danger">%minimum_cart_amount%: ' + min + '</span>');
            return;
        }
        const messages = {
            danger_coupon_not_found: "%not_found%",
            danger_coupon_limit: "%limit_reached%",
            danger_coupon_used: "%coupon_before_previously_used%",
            danger_coupon_no_product: "%cart_products_cannot_apply%"
        };
        let message = "%invalid%";
        Object.keys(messages).some(function(key) {
            if (token.indexOf(key) !== -1) {
                message = messages[key];
                return true;
            }
            return false;
        });
        $("#coupon-message").html('<span class="text-danger">' + message + '</span>');
    }).always(function() {
        $button.prop("disabled", false);
    });
});

$("#btn-coupon-remove").off("click.zcCart").on("click.zcCart", function() {
    $.post(API_URL + "&action=removeCoupon", function() {
        resetCoupon();
        loadCart();
    });
});

function openDirectCartCheckout(domain, license) {
    if (!lastCartData || !Array.isArray(lastCartData.items) || !lastCartData.items.length) {
        notify("error", "%cart_information_not_received%");
        return false;
    }

    const summary = lastCartData.summary || {};
    const context = {
        version: 2,
        created_at: Date.now(),
        mode: 'cart',
        title: '%your_cart%',
        image: '',
        quantity: lastCartData.items.reduce(function(total, item) {
            return total + Math.max(1, Number(item.quantity) || 1);
        }, 0),
        amount: Math.max(0, Number(summary.total) || 0),
        currency: CREDIT_NAME,
        items: lastCartData.items.map(function(item) {
            return {
                name: String(item.name || ''),
                image: String(item.image || ''),
                quantity: Math.max(1, Number(item.quantity) || 1),
                total: Math.max(0, Number(item.line_total) || 0),
                auction: !!item.auctions_id,
                options: Array.isArray(item.options_summary) ? item.options_summary : []
            };
        }),
        cart_ip: DIRECT_CART_KEY,
        domain: String(domain || ''),
        license: String(license || ''),
        pay_url: API_URL + '&action=pay&domain=' + encodeURIComponent(domain || '') + '&license=' + encodeURIComponent(license || ''),
        return_url: '/products'
    };

    try {
        window.sessionStorage.setItem(DIRECT_CHECKOUT_STORAGE_KEY, JSON.stringify(context));
    } catch (error) {
        notify("error", "%purchase_information_could_not_save%");
        return false;
    }

    const drawer = document.querySelector("#drawer_carts_view");
    if (drawer && window.KTDrawer) {
        const instance = KTDrawer.getInstance(drawer);
        if (instance) instance.hide();
    }

    window.location.assign('/credit/load?direct=1');
    return true;
}

$("#btn-checkout").off("click.zcCart").on("click.zcCart", function() {
    const $button = $(this);
    const original = $button.html();
    const domain = $.trim($("#input-domain").val() || "");
    const license = $.trim($("#input-license").val() || "");

    if (DIRECT_PURCHASE_ENABLED) {
        openDirectCartCheckout(domain, license);
        return;
    }

    $button.prop("disabled", true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.post(
    API_URL + "&action=pay&domain=" + encodeURIComponent(domain) + "&license=" + encodeURIComponent(license),
    function(res) {
        const token = String(res).trim();
        if (token === "success" || token.indexOf("success_cashback|") === 0) {
            let successMessage = "%purchase_completed%";
            if (token.indexOf("success_cashback|") === 0) {
                const cashbackAmount = token.split("|")[1] || "0";
                successMessage += " " + cashbackAmount + " " +
                [% server:value_settings_cash_name %] +
                "%cashback_secondary%";
            }
            notify("success", successMessage);
            const drawer = document.querySelector("#drawer_carts_view");
            if (drawer && window.KTDrawer) {
                const instance = KTDrawer.getInstance(drawer);
                if (instance) instance.hide();
            }
            setTimeout(function() {
                if (typeof loadPage === "function") loadPage("/products");
                else window.location.href = "/products";
            }, 350);
            return;
        }

        if (token.indexOf("danger_credit") !== -1) {
            Swal.fire({
                icon: "error",
                title: "%insufficient_balance_secondary%",
                text: "%purchase_for_balance_sufficient_insufficient%",
                confirmButtonText: "%credit_upload%",
                showCancelButton: true,
                cancelButtonText: "%close%"
            }).then(function(result) {
                if (result.isConfirmed) {
                    if (typeof loadPage === "function") loadPage("/credit/load");
                    else window.location.href = "/credit/load";
                }
            });
            return;
        }

        Swal.fire({
            icon: "error",
            title: "%operation%",
            text: errorMessage(token)
        });
    }
    ).fail(function() {
        notify("error", "%unreachable_alternate%");
    }).always(function() {
        $button.prop("disabled", false).html(original);
        iconRefresh();
    });
});

if (window.KTDrawer) {
    KTDrawer.createInstances();
    const element = document.querySelector("#drawer_carts_view");
    const instance = element ? KTDrawer.getInstance(element) : null;
    if (instance) instance.show();
}

loadCart();
window.fetchGlobalCart();
iconRefresh();
})(jQuery);
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Consultations/consultation_create.php@@*/
// [% bundle:open_modal %]
$('#category_edit').modal('show');

// [% endbundle %]

// [% bundle:submit_runtime %]
(function (window, $) {
    if (!$ || window.zonelyBindCommunityCreate) return;
    
    window.zonelyBindCommunityCreate = function (url) {
        var modal = $('#category_edit[data-zonely-community-create]');
        var form = modal.find('#categoryEditForm');
        form.off('submit.zonelyCommunityCreate').on('submit.zonelyCommunityCreate', function (event) {
            event.preventDefault();
            if (this.getAttribute('aria-busy') === 'true') return;

            var fields = new FormData(this);
            var button = form.find('button[type="submit"]');
            var label = button.html();
            form.attr('aria-busy', 'true');
            button.prop('disabled', true).html('<span class="d-inline-flex align-items-center gap-2"><span class="spinner-border spinner-border-sm" aria-hidden="true"></span> %loading_detail%</span>');
            window.NProgress?.start?.();

            function finish() {
                form.removeAttr('aria-busy');
                button.prop('disabled', false).html(label);
                window.NProgress?.done?.();
            }

            function showError() {
                window.toastr?.error('%error_occurred_retry%');
            }

            try {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: fields,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    timeout: 20000
                })
                .always(finish)
                .done(function (data) {
                    if (data?.status === 'success') {
                        window.toastr?.success(data.message);
                        modal.modal('hide');
                    } else if (typeof data?.message === 'string' && data.message) {
                        window.toastr?.error(data.message);
                    } else {
                        showError();
                    }
                })
                .fail(showError);
            } catch (_) {
                finish();
                showError();
            }
        });
    };
})(window, window.jQuery);
// [% endbundle %]

// [% bundle:form_submit %]
window.zonelyBindCommunityCreate('[% server:controller_url_consultations_user_create_controller %]');
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Consultations/consultation_user_messages_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_consultations_update");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {

    var isProcessing = false;
    $('#consultationsReportForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        var formData = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_consultations_messages_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = typeof response === 'string' ? JSON.parse(response) : response;
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (data.status == 'success') {
                    toastr.success(data.message);
                    if (typeof window.zonelyCloseConsultationDrawer === "function") {
                        window.zonelyCloseConsultationDrawer();
                    } else {
                        KTDrawer.getInstance(document.querySelector("#drawer_consultations_update"))?.hide();
                    }
                    loadPage(window.location.pathname);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Consultations/consultation_user_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_consultations_edit");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {

    var isProcessing = false;
    $('#consultationsEditForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        var formData = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_consultations_consultations_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = typeof response === 'string' ? JSON.parse(response) : response;
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (data.status == 'success') {
                    toastr.success(data.message);
                    if (typeof window.zonelyCloseConsultationDrawer === "function") {
                        window.zonelyCloseConsultationDrawer();
                    } else {
                        KTDrawer.getInstance(document.querySelector("#drawer_consultations_edit"))?.hide();
                    }
                    loadPage(window.location.pathname);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Duets/duet_refresh_user.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var zlRenewDrawerElement = document.querySelector("#drawer_duets_edit");
var zlRenewDrawer = zlRenewDrawerElement ? KTDrawer.getInstance(zlRenewDrawerElement) : null;
if (zlRenewDrawer) zlRenewDrawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
(function() {
    var formSelector = '#playRenewForm';
    var apiUrl = [% server:controller_url_duets_play_user_add_controller %];
    var currentBalance = [% server:value_account_credit %];
    var expiryTimestamp = Number([% server:value_expiry_at %] || 0);
    var quoteReady = false;
    var pricingSnapshot = {};
    var invoiceSnapshot = null;
    var isProcessing = false;
    var timerHandle = null;
    var logoUrl = [% server:value_settings_logo %];

    function parseResponse(response) {
        if (typeof response === 'object' && response !== null) return response;
        try { return JSON.parse(String(response)); }
        catch (e) { return {status:'error', message:'[% server:value_duet_refresh_user %]'}; }
    }

    function money(value, cashName) {
        var number = Number(value || 0);
        return new Intl.NumberFormat('tr-TR', {minimumFractionDigits:2, maximumFractionDigits:2}).format(number) + ' ' + (cashName || '');
    }

    function escapeHtml(value) {
        return $('<div>').text(String(value == null ? '' : value)).html();
    }

    function updateTimer() {
        var $timer = $('#zlRenewTimer');
        var $status = $('#zlRenewStatus');
        if (!$timer.length) return;
        var distance = expiryTimestamp - Date.now();
        if (!expiryTimestamp || distance <= 0) {
            $timer.text('[% server:value_duet_refresh_user_primary %]');
            $status.removeClass('is-active is-paid').addClass('is-expired');
            return;
        }
        var totalSeconds = Math.max(0, Math.floor(distance / 1000));
        var days = Math.floor(totalSeconds / 86400);
        var hours = Math.floor((totalSeconds % 86400) / 3600);
        var minutes = Math.floor((totalSeconds % 3600) / 60);
        var seconds = totalSeconds % 60;
        $timer.text([days, '[% server:value_duet_refresh_user_secondary %]', hours, '[% server:value_duet_refresh_user_tertiary %]', minutes, '[% server:value_duet_refresh_user_alternate %]', seconds, '[% server:value_duet_refresh_user_additional %]'].join(' '));
        $status.removeClass('is-expired').addClass('is-active');
    }

    function startTimer() {
        if (timerHandle) clearInterval(timerHandle);
        updateTimer();
        timerHandle = setInterval(updateTimer, 1000);
    }

    function renderPricing(data) {
        var p = data.pricing || {};
        pricingSnapshot = p;
        var cash = p.cash_name || '';
        if (data.remaining_balance !== undefined) currentBalance = Number(data.remaining_balance || 0);
        else if (data.balance !== undefined) currentBalance = Number(data.balance || 0);

        $('#zlRenewProduct').text(p.display_name || p.product_name || '-');
        $('#zlRenewBase').text(money(p.base_price, cash));
        $('#zlRenewNet').text(money(p.net_price, cash));
        $('#zlRenewTotal').text(money(p.total_price, cash));
        $('#zlRenewBalance').text(money(currentBalance, cash));

        var discount = Number(p.discount_amount || 0);
        $('#zlRenewDiscountRow').toggleClass('d-none', discount <= 0);
        $('#zlRenewDiscount').text('-' + money(discount, cash));
        $('#zlRenewDiscountSource').text(p.discount_source_label || '');

        var tax = Number(p.tax_amount || 0);
        $('#zlRenewTaxRow').toggleClass('d-none', tax <= 0);
        $('#zlRenewTaxLabel').text('[% server:value_duet_refresh_user_extended %]' + (Number(p.tax_rate || 0) > 0 ? ' (%' + p.tax_rate + ')' : ''));
        $('#zlRenewTax').text('+' + money(tax, cash));

        var cashback = Number(p.cashback_amount || 0);
        $('#zlRenewCashbackRow').toggleClass('d-none', cashback <= 0);
        $('#zlRenewCashbackLabel').text('[% server:value_duet_refresh_user_fallback %]' + (Number(p.cashback_rate || 0) > 0 ? ' (%' + p.cashback_rate + ')' : ''));
        $('#zlRenewCashback').text('+' + money(cashback, cash));

        var after = currentBalance - Number(p.total_price || 0) + cashback;
        if (data.remaining_balance !== undefined) after = Number(data.remaining_balance || 0);
        $('#zlRenewAfter').text(money(after, cash));

        var duration = Number(p.duration_days || 0);
        $('#zlRenewDurationRow').toggleClass('d-none', duration <= 0);
        $('#zlRenewDuration').text(duration + ' [% server:value_duet_refresh_user_final %]');

        $('#zlRenewLoading').addClass('d-none');
        $('#zlRenewSummary').removeClass('d-none');
        quoteReady = true;

        var insufficient = currentBalance < Number(p.total_price || 0);
        $('#zlRenewSubmit').toggleClass('d-none', insufficient).prop('disabled', insufficient || isProcessing);
        $('#zlRenewLoadCredit').toggleClass('d-none', !insufficient).prop('disabled', isProcessing);
        if (typeof feather !== 'undefined') feather.replace();
    }

    function renderInvoice(data) {
        invoiceSnapshot = data.invoice || null;
        if (!invoiceSnapshot) return;
        $('#zlRenewInvoiceRow').removeClass('d-none');
        $('#zlRenewInvoiceReference').text(invoiceSnapshot.reference || ('#' + (invoiceSnapshot.id || '')));
        $('#zlRenewInvoiceStatus').text(invoiceSnapshot.status_label || '[% server:value_duet_refresh_user_current %]');
    }

    function showPaidInvoice(data) {
        if (data.pricing) renderPricing(data);
        renderInvoice(data);
        if (data.expiry_at) {
            var parsed = Date.parse(String(data.expiry_at).replace(' ', 'T'));
            if (!isNaN(parsed)) expiryTimestamp = parsed;
            startTimer();
        }
        $('#zlRenewStatus').removeClass('is-expired').addClass('is-paid');
        $('#zlRenewSubmit,#zlRenewLoadCredit').addClass('d-none').prop('disabled', true);
        quoteReady = false;
    }

    function loadQuote() {
        var form = $(formSelector)[0];
        if (!form) return;
        var formData = new FormData(form);
        formData.append('quote', '1');
        $.ajax({url:apiUrl,type:'POST',data:formData,processData:false,contentType:false})
        .done(function(response) {
            var data = parseResponse(response);
            if (data.status === 'success') renderPricing(data);
            else {
                $('#zlRenewLoading').html('<span class="text-danger">' + escapeHtml(data.message || '[% server:value_duet_refresh_user_next %]') + '</span>');
                toastr.error(data.message || '[% server:value_duet_refresh_user_previous %]');
            }
        })
        .fail(function(xhr) {
            var data = parseResponse(xhr.responseText || '');
            $('#zlRenewLoading').html('<span class="text-danger">[% server:value_duet_refresh_user_base %]</span>');
            toastr.error(data.message || '[% server:value_duet_refresh_user_detail %]');
        });
    }

    function openCreditCheckout(data) {
        var context = data.checkout_context || {};
        if (!context || !data.direct_purchase_token) {
            toastr.error(data.message || '[% server:value_duet_refresh_user_summary %]');
            return;
        }
        context.direct_purchase_token = data.direct_purchase_token;
        context.created_at = Number(context.created_at || Date.now());
        try { sessionStorage.setItem('zonely_direct_checkout', JSON.stringify(context)); } catch (e) {}

        var redirectForm = document.createElement('form');
        redirectForm.method = 'POST';
        redirectForm.action = '/credit/load?direct=1';
        redirectForm.style.display = 'none';
        [
        ['direct','1'],
        ['directPurchase','1'],
        ['directPurchaseData',JSON.stringify(context)]
        ].forEach(function(pair) {
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = pair[0]; input.value = pair[1];
            redirectForm.appendChild(input);
        });
        document.body.appendChild(redirectForm);
        redirectForm.submit();
    }

    function submitRenewal() {
        if (!quoteReady || isProcessing) return;
        var form = $(formSelector)[0];
        if (!form) return;
        isProcessing = true;
        var $buttons = $('#zlRenewSubmit,#zlRenewLoadCredit');
        $buttons.prop('disabled', true);
        var oldPay = $('#zlRenewSubmit').html();
        var oldLoad = $('#zlRenewLoadCredit').html();
        var $active = currentBalance < Number(pricingSnapshot.total_price || 0) ? $('#zlRenewLoadCredit') : $('#zlRenewSubmit');
        $active.html('<span class="spinner-border spinner-border-sm me-2"></span>[% server:value_duet_refresh_user_display %]');
        NProgress.start();

        $.ajax({url:apiUrl,type:'POST',data:new FormData(form),processData:false,contentType:false})
        .done(function(response) {
            var data = parseResponse(response);
            if (data.status === 'success') {
                toastr.success(data.message || '[% server:value_duet_refresh_user_raw %]');
                showPaidInvoice(data);
                return;
            }
            if (data.status === 'unsuccessful' && data.checkout_context) {
                renderInvoice(data);
                openCreditCheckout(data);
                return;
            }
            toastr.error(data.message || '[% server:value_duet_refresh_user_formatted %]');
        })
        .fail(function(xhr) {
            var data = parseResponse(xhr.responseText || '');
            toastr.error(data.message || '[% server:value_duet_refresh_user_original %]');
        })
        .always(function() {
            isProcessing = false;
            $('#zlRenewSubmit').html(oldPay);
            $('#zlRenewLoadCredit').html(oldLoad);
            if (quoteReady) renderPricing({pricing:pricingSnapshot,balance:currentBalance});
            NProgress.done();
        });
    }

    $(document).off('submit.zlRenew', formSelector).on('submit.zlRenew', formSelector, function(e) {e.preventDefault();submitRenewal();});
    $(document).off('click.zlRenewLoad', '#zlRenewLoadCredit').on('click.zlRenewLoad', '#zlRenewLoadCredit', submitRenewal);
    $(document).off('click.zlRenewClose', '.zl-renew-close').on('click.zlRenewClose', '.zl-renew-close', function() {
        if (invoiceSnapshot && invoiceSnapshot.state === 'success') loadPage('/products');
    });

    startTimer();
    loadQuote();
    if (typeof feather !== 'undefined') feather.replace();
})();
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Duets/duet_skin_refresh_user.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var zlRenewDrawerElement = document.querySelector("#drawer_duets_edit");
var zlRenewDrawer = zlRenewDrawerElement ? KTDrawer.getInstance(zlRenewDrawerElement) : null;
if (zlRenewDrawer) zlRenewDrawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
(function() {
    var formSelector = '#skinRenewForm';
    var apiUrl = [% server:controller_url_duets_play_skin_user_add_controller %];
    var currentBalance = [% server:value_account_credit %];
    var expiryTimestamp = Number([% server:value_expiry_at %] || 0);
    var quoteReady = false;
    var pricingSnapshot = {};
    var invoiceSnapshot = null;
    var isProcessing = false;
    var timerHandle = null;
    var logoUrl = [% server:value_settings_logo %];

    function parseResponse(response) {
        if (typeof response === 'object' && response !== null) return response;
        try { return JSON.parse(String(response)); }
        catch (e) { return {status:'error', message:'[% server:value_duet_skin_refresh_user %]'}; }
    }

    function money(value, cashName) {
        var number = Number(value || 0);
        return new Intl.NumberFormat('tr-TR', {minimumFractionDigits:2, maximumFractionDigits:2}).format(number) + ' ' + (cashName || '');
    }

    function escapeHtml(value) {
        return $('<div>').text(String(value == null ? '' : value)).html();
    }

    function updateTimer() {
        var $timer = $('#zlRenewTimer');
        var $status = $('#zlRenewStatus');
        if (!$timer.length) return;
        var distance = expiryTimestamp - Date.now();
        if (!expiryTimestamp || distance <= 0) {
            $timer.text('[% server:value_duet_skin_refresh_user_primary %]');
            $status.removeClass('is-active is-paid').addClass('is-expired');
            return;
        }
        var totalSeconds = Math.max(0, Math.floor(distance / 1000));
        var days = Math.floor(totalSeconds / 86400);
        var hours = Math.floor((totalSeconds % 86400) / 3600);
        var minutes = Math.floor((totalSeconds % 3600) / 60);
        var seconds = totalSeconds % 60;
        $timer.text([days, '[% server:value_duet_skin_refresh_user_secondary %]', hours, '[% server:value_duet_skin_refresh_user_tertiary %]', minutes, '[% server:value_duet_skin_refresh_user_alternate %]', seconds, '[% server:value_duet_skin_refresh_user_additional %]'].join(' '));
        $status.removeClass('is-expired').addClass('is-active');
    }

    function startTimer() {
        if (timerHandle) clearInterval(timerHandle);
        updateTimer();
        timerHandle = setInterval(updateTimer, 1000);
    }

    function renderPricing(data) {
        var p = data.pricing || {};
        pricingSnapshot = p;
        var cash = p.cash_name || '';
        if (data.remaining_balance !== undefined) currentBalance = Number(data.remaining_balance || 0);
        else if (data.balance !== undefined) currentBalance = Number(data.balance || 0);

        $('#zlRenewProduct').text(p.display_name || p.product_name || '-');
        $('#zlRenewBase').text(money(p.base_price, cash));
        $('#zlRenewNet').text(money(p.net_price, cash));
        $('#zlRenewTotal').text(money(p.total_price, cash));
        $('#zlRenewBalance').text(money(currentBalance, cash));

        var discount = Number(p.discount_amount || 0);
        $('#zlRenewDiscountRow').toggleClass('d-none', discount <= 0);
        $('#zlRenewDiscount').text('-' + money(discount, cash));
        $('#zlRenewDiscountSource').text(p.discount_source_label || '');

        var tax = Number(p.tax_amount || 0);
        $('#zlRenewTaxRow').toggleClass('d-none', tax <= 0);
        $('#zlRenewTaxLabel').text('[% server:value_duet_skin_refresh_user_extended %]' + (Number(p.tax_rate || 0) > 0 ? ' (%' + p.tax_rate + ')' : ''));
        $('#zlRenewTax').text('+' + money(tax, cash));

        var cashback = Number(p.cashback_amount || 0);
        $('#zlRenewCashbackRow').toggleClass('d-none', cashback <= 0);
        $('#zlRenewCashbackLabel').text('[% server:value_duet_skin_refresh_user_fallback %]' + (Number(p.cashback_rate || 0) > 0 ? ' (%' + p.cashback_rate + ')' : ''));
        $('#zlRenewCashback').text('+' + money(cashback, cash));

        var after = currentBalance - Number(p.total_price || 0) + cashback;
        if (data.remaining_balance !== undefined) after = Number(data.remaining_balance || 0);
        $('#zlRenewAfter').text(money(after, cash));

        var duration = Number(p.duration_days || 0);
        $('#zlRenewDurationRow').toggleClass('d-none', duration <= 0);
        $('#zlRenewDuration').text(duration + ' [% server:value_duet_skin_refresh_user_final %]');

        $('#zlRenewLoading').addClass('d-none');
        $('#zlRenewSummary').removeClass('d-none');
        quoteReady = true;

        var insufficient = currentBalance < Number(p.total_price || 0);
        $('#zlRenewSubmit').toggleClass('d-none', insufficient).prop('disabled', insufficient || isProcessing);
        $('#zlRenewLoadCredit').toggleClass('d-none', !insufficient).prop('disabled', isProcessing);
        if (typeof feather !== 'undefined') feather.replace();
    }

    function renderInvoice(data) {
        invoiceSnapshot = data.invoice || null;
        if (!invoiceSnapshot) return;
        $('#zlRenewInvoiceRow').removeClass('d-none');
        $('#zlRenewInvoiceReference').text(invoiceSnapshot.reference || ('#' + (invoiceSnapshot.id || '')));
        $('#zlRenewInvoiceStatus').text(invoiceSnapshot.status_label || '[% server:value_duet_skin_refresh_user_current %]');
    }

    function showPaidInvoice(data) {
        if (data.pricing) renderPricing(data);
        renderInvoice(data);
        if (data.expiry_at) {
            var parsed = Date.parse(String(data.expiry_at).replace(' ', 'T'));
            if (!isNaN(parsed)) expiryTimestamp = parsed;
            startTimer();
        }
        $('#zlRenewStatus').removeClass('is-expired').addClass('is-paid');
        $('#zlRenewSubmit,#zlRenewLoadCredit').addClass('d-none').prop('disabled', true);
        quoteReady = false;
    }

    function loadQuote() {
        var form = $(formSelector)[0];
        if (!form) return;
        var formData = new FormData(form);
        formData.append('quote', '1');
        $.ajax({url:apiUrl,type:'POST',data:formData,processData:false,contentType:false})
        .done(function(response) {
            var data = parseResponse(response);
            if (data.status === 'success') renderPricing(data);
            else {
                $('#zlRenewLoading').html('<span class="text-danger">' + escapeHtml(data.message || '[% server:value_duet_skin_refresh_user_next %]') + '</span>');
                toastr.error(data.message || '[% server:value_duet_skin_refresh_user_previous %]');
            }
        })
        .fail(function(xhr) {
            var data = parseResponse(xhr.responseText || '');
            $('#zlRenewLoading').html('<span class="text-danger">[% server:value_duet_skin_refresh_user_base %]</span>');
            toastr.error(data.message || '[% server:value_duet_skin_refresh_user_detail %]');
        });
    }

    function openCreditCheckout(data) {
        var context = data.checkout_context || {};
        if (!context || !data.direct_purchase_token) {
            toastr.error(data.message || '[% server:value_duet_skin_refresh_user_summary %]');
            return;
        }
        context.direct_purchase_token = data.direct_purchase_token;
        context.created_at = Number(context.created_at || Date.now());
        try { sessionStorage.setItem('zonely_direct_checkout', JSON.stringify(context)); } catch (e) {}

        var redirectForm = document.createElement('form');
        redirectForm.method = 'POST';
        redirectForm.action = '/credit/load?direct=1';
        redirectForm.style.display = 'none';
        [
        ['direct','1'],
        ['directPurchase','1'],
        ['directPurchaseData',JSON.stringify(context)]
        ].forEach(function(pair) {
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = pair[0]; input.value = pair[1];
            redirectForm.appendChild(input);
        });
        document.body.appendChild(redirectForm);
        redirectForm.submit();
    }

    function submitRenewal() {
        if (!quoteReady || isProcessing) return;
        var form = $(formSelector)[0];
        if (!form) return;
        isProcessing = true;
        var $buttons = $('#zlRenewSubmit,#zlRenewLoadCredit');
        $buttons.prop('disabled', true);
        var oldPay = $('#zlRenewSubmit').html();
        var oldLoad = $('#zlRenewLoadCredit').html();
        var $active = currentBalance < Number(pricingSnapshot.total_price || 0) ? $('#zlRenewLoadCredit') : $('#zlRenewSubmit');
        $active.html('<span class="spinner-border spinner-border-sm me-2"></span>[% server:value_duet_skin_refresh_user_display %]');
        NProgress.start();

        $.ajax({url:apiUrl,type:'POST',data:new FormData(form),processData:false,contentType:false})
        .done(function(response) {
            var data = parseResponse(response);
            if (data.status === 'success') {
                toastr.success(data.message || '[% server:value_duet_skin_refresh_user_raw %]');
                showPaidInvoice(data);
                return;
            }
            if (data.status === 'unsuccessful' && data.checkout_context) {
                renderInvoice(data);
                openCreditCheckout(data);
                return;
            }
            toastr.error(data.message || '[% server:value_duet_skin_refresh_user_formatted %]');
        })
        .fail(function(xhr) {
            var data = parseResponse(xhr.responseText || '');
            toastr.error(data.message || '[% server:value_duet_skin_refresh_user_original %]');
        })
        .always(function() {
            isProcessing = false;
            $('#zlRenewSubmit').html(oldPay);
            $('#zlRenewLoadCredit').html(oldLoad);
            if (quoteReady) renderPricing({pricing:pricingSnapshot,balance:currentBalance});
            NProgress.done();
        });
    }

    $(document).off('submit.zlRenew', formSelector).on('submit.zlRenew', formSelector, function(e) {e.preventDefault();submitRenewal();});
    $(document).off('click.zlRenewLoad', '#zlRenewLoadCredit').on('click.zlRenewLoad', '#zlRenewLoadCredit', submitRenewal);
    $(document).off('click.zlRenewClose', '.zl-renew-close').on('click.zlRenewClose', '.zl-renew-close', function() {
        if (invoiceSnapshot && invoiceSnapshot.state === 'success') loadPage('/products');
    });

    startTimer();
    loadQuote();
    if (typeof feather !== 'undefined') feather.replace();
})();
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Duets/duet_user_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var zlRenewDrawerElement = document.querySelector("#drawer_duets_edit");
var zlRenewDrawer = zlRenewDrawerElement ? KTDrawer.getInstance(zlRenewDrawerElement) : null;
if (zlRenewDrawer) zlRenewDrawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
(function() {
    var formSelector = '#duesPaymentForm';
    var apiUrl = [% server:controller_url_duets_duets_user_add_controller %];
    var currentBalance = [% server:value_account_credit %];
    var expiryTimestamp = Number([% server:value_expiry_at %] || 0);
    var quoteReady = false;
    var pricingSnapshot = {};
    var invoiceSnapshot = null;
    var isProcessing = false;
    var timerHandle = null;
    var logoUrl = [% server:value_settings_logo %];

    function parseResponse(response) {
        if (typeof response === 'object' && response !== null) return response;
        try { return JSON.parse(String(response)); }
        catch (e) { return {status:'error', message:'[% server:value_duet_user_update %]'}; }
    }

    function money(value, cashName) {
        var number = Number(value || 0);
        return new Intl.NumberFormat('tr-TR', {minimumFractionDigits:2, maximumFractionDigits:2}).format(number) + ' ' + (cashName || '');
    }

    function escapeHtml(value) {
        return $('<div>').text(String(value == null ? '' : value)).html();
    }

    function updateTimer() {
        var $timer = $('#zlRenewTimer');
        var $status = $('#zlRenewStatus');
        if (!$timer.length) return;
        var distance = expiryTimestamp - Date.now();
        if (!expiryTimestamp || distance <= 0) {
            $timer.text('[% server:value_duet_user_update_primary %]');
            $status.removeClass('is-active is-paid').addClass('is-expired');
            return;
        }
        var totalSeconds = Math.max(0, Math.floor(distance / 1000));
        var days = Math.floor(totalSeconds / 86400);
        var hours = Math.floor((totalSeconds % 86400) / 3600);
        var minutes = Math.floor((totalSeconds % 3600) / 60);
        var seconds = totalSeconds % 60;
        $timer.text([days, '[% server:value_duet_user_update_secondary %]', hours, '[% server:value_duet_user_update_tertiary %]', minutes, '[% server:value_duet_user_update_alternate %]', seconds, '[% server:value_duet_user_update_additional %]'].join(' '));
        $status.removeClass('is-expired').addClass('is-active');
    }

    function startTimer() {
        if (timerHandle) clearInterval(timerHandle);
        updateTimer();
        timerHandle = setInterval(updateTimer, 1000);
    }

    function renderPricing(data) {
        var p = data.pricing || {};
        pricingSnapshot = p;
        var cash = p.cash_name || '';
        if (data.remaining_balance !== undefined) currentBalance = Number(data.remaining_balance || 0);
        else if (data.balance !== undefined) currentBalance = Number(data.balance || 0);

        $('#zlRenewProduct').text(p.display_name || p.product_name || '-');
        $('#zlRenewBase').text(money(p.base_price, cash));
        $('#zlRenewNet').text(money(p.net_price, cash));
        $('#zlRenewTotal').text(money(p.total_price, cash));
        $('#zlRenewBalance').text(money(currentBalance, cash));

        var discount = Number(p.discount_amount || 0);
        $('#zlRenewDiscountRow').toggleClass('d-none', discount <= 0);
        $('#zlRenewDiscount').text('-' + money(discount, cash));
        $('#zlRenewDiscountSource').text(p.discount_source_label || '');

        var tax = Number(p.tax_amount || 0);
        $('#zlRenewTaxRow').toggleClass('d-none', tax <= 0);
        $('#zlRenewTaxLabel').text('[% server:value_duet_user_update_extended %]' + (Number(p.tax_rate || 0) > 0 ? ' (%' + p.tax_rate + ')' : ''));
        $('#zlRenewTax').text('+' + money(tax, cash));

        var cashback = Number(p.cashback_amount || 0);
        $('#zlRenewCashbackRow').toggleClass('d-none', cashback <= 0);
        $('#zlRenewCashbackLabel').text('[% server:value_duet_user_update_fallback %]' + (Number(p.cashback_rate || 0) > 0 ? ' (%' + p.cashback_rate + ')' : ''));
        $('#zlRenewCashback').text('+' + money(cashback, cash));

        var after = currentBalance - Number(p.total_price || 0) + cashback;
        if (data.remaining_balance !== undefined) after = Number(data.remaining_balance || 0);
        $('#zlRenewAfter').text(money(after, cash));

        var duration = Number(p.duration_days || 0);
        $('#zlRenewDurationRow').toggleClass('d-none', duration <= 0);
        $('#zlRenewDuration').text(duration + ' [% server:value_duet_user_update_final %]');

        $('#zlRenewLoading').addClass('d-none');
        $('#zlRenewSummary').removeClass('d-none');
        quoteReady = true;

        var insufficient = currentBalance < Number(p.total_price || 0);
        $('#zlRenewSubmit').toggleClass('d-none', insufficient).prop('disabled', insufficient || isProcessing);
        $('#zlRenewLoadCredit').toggleClass('d-none', !insufficient).prop('disabled', isProcessing);
        if (typeof feather !== 'undefined') feather.replace();
    }

    function renderInvoice(data) {
        invoiceSnapshot = data.invoice || null;
        if (!invoiceSnapshot) return;
        $('#zlRenewInvoiceRow').removeClass('d-none');
        $('#zlRenewInvoiceReference').text(invoiceSnapshot.reference || ('#' + (invoiceSnapshot.id || '')));
        $('#zlRenewInvoiceStatus').text(invoiceSnapshot.status_label || '[% server:value_duet_user_update_current %]');
    }

    function showPaidInvoice(data) {
        if (data.pricing) renderPricing(data);
        renderInvoice(data);
        if (data.expiry_at) {
            var parsed = Date.parse(String(data.expiry_at).replace(' ', 'T'));
            if (!isNaN(parsed)) expiryTimestamp = parsed;
            startTimer();
        }
        $('#zlRenewStatus').removeClass('is-expired').addClass('is-paid');
        $('#zlRenewSubmit,#zlRenewLoadCredit').addClass('d-none').prop('disabled', true);
        quoteReady = false;
    }

    function loadQuote() {
        var form = $(formSelector)[0];
        if (!form) return;
        var formData = new FormData(form);
        formData.append('quote', '1');
        $.ajax({url:apiUrl,type:'POST',data:formData,processData:false,contentType:false})
        .done(function(response) {
            var data = parseResponse(response);
            if (data.status === 'success') renderPricing(data);
            else {
                $('#zlRenewLoading').html('<span class="text-danger">' + escapeHtml(data.message || '[% server:value_duet_user_update_next %]') + '</span>');
                toastr.error(data.message || '[% server:value_duet_user_update_previous %]');
            }
        })
        .fail(function(xhr) {
            var data = parseResponse(xhr.responseText || '');
            $('#zlRenewLoading').html('<span class="text-danger">[% server:value_duet_user_update_base %]</span>');
            toastr.error(data.message || '[% server:value_duet_user_update_detail %]');
        });
    }

    function openCreditCheckout(data) {
        var context = data.checkout_context || {};
        if (!context || !data.direct_purchase_token) {
            toastr.error(data.message || '[% server:value_duet_user_update_summary %]');
            return;
        }
        context.direct_purchase_token = data.direct_purchase_token;
        context.created_at = Number(context.created_at || Date.now());
        try { sessionStorage.setItem('zonely_direct_checkout', JSON.stringify(context)); } catch (e) {}

        var redirectForm = document.createElement('form');
        redirectForm.method = 'POST';
        redirectForm.action = '/credit/load?direct=1';
        redirectForm.style.display = 'none';
        [
        ['direct','1'],
        ['directPurchase','1'],
        ['directPurchaseData',JSON.stringify(context)]
        ].forEach(function(pair) {
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = pair[0]; input.value = pair[1];
            redirectForm.appendChild(input);
        });
        document.body.appendChild(redirectForm);
        redirectForm.submit();
    }

    function submitRenewal() {
        if (!quoteReady || isProcessing) return;
        var form = $(formSelector)[0];
        if (!form) return;
        isProcessing = true;
        var $buttons = $('#zlRenewSubmit,#zlRenewLoadCredit');
        $buttons.prop('disabled', true);
        var oldPay = $('#zlRenewSubmit').html();
        var oldLoad = $('#zlRenewLoadCredit').html();
        var $active = currentBalance < Number(pricingSnapshot.total_price || 0) ? $('#zlRenewLoadCredit') : $('#zlRenewSubmit');
        $active.html('<span class="spinner-border spinner-border-sm me-2"></span>[% server:value_duet_user_update_display %]');
        NProgress.start();

        $.ajax({url:apiUrl,type:'POST',data:new FormData(form),processData:false,contentType:false})
        .done(function(response) {
            var data = parseResponse(response);
            if (data.status === 'success') {
                toastr.success(data.message || '[% server:value_duet_user_update_raw %]');
                showPaidInvoice(data);
                return;
            }
            if (data.status === 'unsuccessful' && data.checkout_context) {
                renderInvoice(data);
                openCreditCheckout(data);
                return;
            }
            toastr.error(data.message || '[% server:value_duet_user_update_formatted %]');
        })
        .fail(function(xhr) {
            var data = parseResponse(xhr.responseText || '');
            toastr.error(data.message || '[% server:value_duet_user_update_original %]');
        })
        .always(function() {
            isProcessing = false;
            $('#zlRenewSubmit').html(oldPay);
            $('#zlRenewLoadCredit').html(oldLoad);
            if (quoteReady) renderPricing({pricing:pricingSnapshot,balance:currentBalance});
            NProgress.done();
        });
    }

    $(document).off('submit.zlRenew', formSelector).on('submit.zlRenew', formSelector, function(e) {e.preventDefault();submitRenewal();});
    $(document).off('click.zlRenewLoad', '#zlRenewLoadCredit').on('click.zlRenewLoad', '#zlRenewLoadCredit', submitRenewal);
    $(document).off('click.zlRenewClose', '.zl-renew-close').on('click.zlRenewClose', '.zl-renew-close', function() {
        if (invoiceSnapshot && invoiceSnapshot.state === 'success') loadPage('/products');
    });

    startTimer();
    loadQuote();
    if (typeof feather !== 'undefined') feather.replace();
})();
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Friends/friends_view.php@@*/
// [% bundle:runtime %]
(function() {
    if (!window.KTDrawer || typeof window.KTDrawer.createInstances !== 'function') {
        return;
    }

    var el = document.querySelector('#drawer_friends_panel');
    if (!el || typeof window.KTDrawer.getInstance !== 'function') return;
    window.KTDrawer.createInstances(el);
    window.requestAnimationFrame(function() {
        var drawer = window.KTDrawer.getInstance(el);
        if (drawer && typeof drawer.show === 'function') drawer.show();
    });
})();
// [% endbundle %]

// [% bundle:data_table %]
(function() {
    function getDrawerInstance() {
        if (!window.KTDrawer || typeof window.KTDrawer.getInstance !== 'function') {
            return null;
        }
        var el = document.querySelector('#drawer_friends_panel');
        return el ? window.KTDrawer.getInstance(el) : null;
    }

    function normalizeApiUrl(rawUrl) {
        var raw = String(rawUrl || '').trim();
        if (!raw) return '';
        if (/^https?:\/\//i.test(raw)) return raw;
        if (raw.charAt(0) === '/') return raw;
        return '/' + raw.replace(/^\/+/, '');
    }

    function withQuery(url, params) {
        var qs = new URLSearchParams(params || {}).toString();
        if (!qs) return url;
        return url + (url.indexOf('?') === -1 ? '?' : '&') + qs;
    }

    var API = {
        list: normalizeApiUrl('[% server:controller_url_friends_friends_list_controller %]'),
        requests: normalizeApiUrl('[% server:controller_url_friends_friends_requests_list_controller %]'),
        outgoing: normalizeApiUrl('[% server:controller_url_friends_friends_outgoing_requests_list_controller %]'),
        conversation: normalizeApiUrl('[% server:controller_url_friends_friends_conversation_controller %]'),
        send: normalizeApiUrl('[% server:controller_url_friends_friends_send_request_controller %]'),
        respond: normalizeApiUrl('[% server:controller_url_friends_friends_respond_request_controller %]'),
        remove: normalizeApiUrl('[% server:controller_url_friends_friends_remove_controller %]'),
        message: normalizeApiUrl('[% server:controller_url_friends_friends_message_controller %]'),
        globalList: normalizeApiUrl('[% server:controller_url_friends_friends_global_chat_list_controller %]'),
        globalSend: normalizeApiUrl('[% server:controller_url_friends_friends_global_chat_send_controller %]')
    };

    var chatState = {
        selectedUserId: 0,
        selectedName: ''
    };
    var friendsTableApiSupported = true;
    var friendsCache = [];
    var friendsListTable = null;
    var friendsRequestsTable = null;
    var friendsOutgoingTable = null;
    var chatUiState = {
        subTab: 'friendsChatSubGlobal'
    };

    function toast(type, text) {
        if (window.toastr && toastr[type]) {
            toastr[type](text);
            return;
        }
        alert(text);
    }

    function htmlEscape(text) {
        return (text === null || text === undefined) ?
        '' :
        String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function plainText(raw) {
        var value = String(raw || '').trim();
        if (!value) return '';
        if (value.indexOf('<') === -1 && value.indexOf('&') === -1) {
            return value;
        }
        var holder = document.createElement('div');
        holder.innerHTML = value;
        return String(holder.textContent || holder.innerText || '').replace(/\s+/g, ' ').trim();
    }

    function getErrorMessage(error, fallbackText) {
        if (error && error.message) {
            return String(error.message).trim();
        }
        return fallbackText;
    }

    function isSilentIdentityError(message) {
        return String(message || '').toLowerCase().indexOf('%minecraft_alternate%') !== -1;
    }

    function safeUrl(raw) {
        var value = String(raw || '').trim();
        if (!value) return '#';
        if (value.indexOf('//') === 0) return 'https:' + value;
        if (/^https?:\/\//i.test(value)) return value;
        if (value.charAt(0) === '/') return value;
        return '#';
    }

    function profileUrlFor(user) {
        var userId = Number(user && (user.user_id || user.id || user.requester_user_id || user.target_user_id || user.sender_user_id) || 0);
        if (userId > 0) {
            return normalizeApiUrl('/view/profile/' + encodeURIComponent(String(userId)));
        }
        return safeUrl(user && user.profile_link ? user.profile_link : '#');
    }

    function formatDate(value) {
        var number = Number(value || 0);
        if (!number) return '-';
        var ms = number > 1000000000000 ? number : number * 1000;
        return new Date(ms).toLocaleString();
    }

    function parseJsonResponse(res) {
        return res.text().then(function(text) {
            var raw = String(text || '').trim();
            if (!raw) {
                if (res.ok) return {
                    status: 'success'
                };
                throw new Error('%server_empty_response_returned%');
            }
            try {
                return JSON.parse(raw);
            } catch (error) {
                var compact = raw.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim().slice(0, 220);
                throw new Error(compact || '%json_response_could_not_parse%');
            }
        });
    }

    function fetchJson(url) {
        return fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        }).then(parseJsonResponse);
    }

    function postForm(url, data) {
        var body = new URLSearchParams(data);
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: body
        }).then(parseJsonResponse);
    }

    function postRespondRequest(url, requestId, action) {
        var idNum = parseInt(String(requestId || '0'), 10);
        if (!Number.isFinite(idNum) || idNum <= 0) {
            return Promise.reject(new Error('%valid_a_request_number_not_found%'));
        }
        var safeAction = action === 'accept' ? 'accept' : (action === 'reject' ? 'reject' : '');
        if (!safeAction) {
            return Promise.reject(new Error('%invalid_operation%'));
        }

        var body = new URLSearchParams();
        body.set('request_id', String(idNum));
        body.set('action', safeAction);

        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: body
        }).then(parseJsonResponse);
    }

    function closeDrawer() {
        var drawer = getDrawerInstance();
        if (drawer && typeof drawer.hide === 'function') drawer.hide();
    }

    function setStat(id, value) {
        var el = document.getElementById(id);
        if (el) el.textContent = String(value || 0);
    }

    function renderEmptyRow(tbody, colspan, message) {
        tbody.innerHTML = '<tr><td colspan="' + colspan + '" class="text-center text-muted py-5">' + htmlEscape(message) + '</td></tr>';
    }

    function canUseDataTables() {
        return friendsTableApiSupported && !!(window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable);
    }

    function destroyTableBySelector(selector) {
        if (!canUseDataTables()) return;
        if (window.jQuery.fn.DataTable.isDataTable(selector)) {
            window.jQuery(selector).DataTable().clear().destroy();
        }
    }

    function renderTableError(selector, colspan, message) {
        destroyTableBySelector(selector);
        var tbody = document.querySelector(selector + ' tbody');
        if (tbody) {
            renderEmptyRow(tbody, colspan, message);
        }
    }

    function renderStatusBadge(isOnline, label) {
        var text = label || (isOnline ? '%active%' : '%inactive%');
        return '<span class="badge ' + (isOnline ? 'bg-success' : 'bg-secondary') + '">' + htmlEscape(text) + '</span>';
    }

    function mapSearchUser(user) {
        var userId = Number(user && (user.id || user.user_id) || 0);
        var rawName = user && (user.clean_name || user.player_name || user.name || user.nick || user.username || user.text);
        var name = plainText(rawName);
        return {
            id: userId > 0 ? String(userId) : String((user && (user.uuid || name)) || ''),
            user_id: userId,
            uuid: String((user && user.uuid) || '').trim(),
            text: name,
            avatar: String((user && user.avatar) || '').trim(),
            is_online: !!(user && (user.is_online || user.online))
        };
    }

    function optionFormat(item) {
        if (!item.id) return item.text;
        var imgUrl = item.avatar || 'https://mc-heads.net/avatar/Steve/64';
        var statusText = item.is_online ? '%active%' : '%inactive%';
        return $(
        '<div class="d-flex align-items-center gap-3 py-1">' +
        '<img src="' + htmlEscape(imgUrl) + '" alt="" class="rounded" style="width:34px;height:34px;object-fit:cover;">' +
        '<span class="fw-semibold text-dark">' + htmlEscape(item.text || '-') + '</span>' +
        '<span class="badge ms-auto ' + (item.is_online ? 'bg-success' : 'bg-secondary') + '">' + statusText + '</span>' +
        '</div>'
        );
    }

    function selectionFormat(item) {
        if (!item.id) return item.text;
        var imgUrl = item.avatar || 'https://mc-heads.net/avatar/Steve/64';
        return $(
        '<div class="d-flex align-items-center gap-2">' +
        '<img src="' + htmlEscape(imgUrl) + '" alt="" class="rounded" style="width:28px;height:28px;object-fit:cover;">' +
        '<span class="fw-semibold text-dark">' + htmlEscape(item.text || '-') + '</span>' +
        '</div>'
        );
    }

    function initUserSearch($select, $dropdownParent, onSelect, onClear) {
        if (!window.jQuery || !$select || !$select.length || typeof $.fn.select2 !== 'function') {
            toast('error', '%user_search_field_not_found%');
            return null;
        }

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.select2({
            dropdownParent: $dropdownParent,
            width: '100%',
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                url: '%endpoint:user_search%',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term || ''
                    };
                },
                processResults: function(data) {
                    var results = [];
                    var users = [];
                    if (data && Array.isArray(data.users)) users = data.users;
                    else if (data && Array.isArray(data.data)) users = data.data;

                    $.each(users, function(index, user) {
                        results.push(mapSearchUser({
                            id: user.id || user.user_id || 0,
                            user_id: user.user_id || user.id || 0,
                            uuid: user.uuid || '',
                            clean_name: user.clean_name || '',
                            player_name: user.player_name || '',
                            name: user.name || '',
                            nick: user.nick || '',
                            username: user.username || '',
                            text: user.text || '',
                            avatar: user.avatar || '',
                            is_online: user.is_online,
                            online: user.online
                        }));
                    });
                    return {
                        results: results
                    };
                },
                cache: true
            },
            templateSelection: selectionFormat,
            templateResult: optionFormat,
            placeholder: "%user_search%",
            escapeMarkup: function(markup) {
                return markup;
            }
        });

        if (typeof onSelect === 'function') {
            $select.on('select2:select', function(event) {
                onSelect(mapSearchUser(event.params && event.params.data ? event.params.data : {}));
            });
        }
        if (typeof onClear === 'function') {
            $select.on('select2:clear', function() {
                onClear();
            });
        }
        return $select;
    }

    function openAddFriendModal() {
        if (!window.Swal || typeof window.Swal.fire !== 'function') {
            toast('error', (""+(window.ZonelyI18n?.t("ui_ba8c0be26356902d")??"SweetAlert bulunamadı.")+""));
            return;
        }

        var selectedUser = null;
        var submitting = false;
        var $select = null;

        window.Swal.fire({
            title: (""+(window.ZonelyI18n?.t("ui_90dd5e667017698c")??"Arkadaş Ekle")+""),
            width: 620,
            html: '' +
            '<div class="text-start">' +
            '%mb_user%' +
            '  <select id="friendsAddUserSelectSwal" class="form-select"></select>' +
            ("  <div class=\"small text-muted mt-2\">"+(window.ZonelyI18n?.h("ui_0245503106f6259f")??"En az 2 karakter yazın.")+"</div>") +
            '</div>',
            showCancelButton: true,
            confirmButtonText: (""+(window.ZonelyI18n?.t("ui_99294dbca20b5655")??"İstek Gönder")+""),
            cancelButtonText: (""+(window.ZonelyI18n?.t("ui_d988b7cc890e500e")??"Vazgeç")+""),
            focusConfirm: false,
            showLoaderOnConfirm: true,
            allowOutsideClick: function() {
                return !window.Swal.isLoading();
            },
            didOpen: function(popup) {
                if (!window.jQuery) {
                    toast('error', (""+(window.ZonelyI18n?.t("ui_6548898f57950f3c")??"jQuery bulunamadı.")+""));
                    return;
                }

                $select = window.jQuery(popup).find('#friendsAddUserSelectSwal');
                if ($select && $select.length) {
                    initUserSearch(
                    $select,
                    window.jQuery(popup),
                    function(user) {
                        selectedUser = user;
                    },
                    function() {
                        selectedUser = null;
                    }
                    );
                }
            },
            preConfirm: function() {
                if (submitting) return false;
                if (!selectedUser || Number(selectedUser.user_id || 0) <= 0) {
                    window.Swal.showValidationMessage((""+(window.ZonelyI18n?.t("ui_72fe60e077471f8a")??"Önce bir kullanıcı seçin.")+""));
                    return false;
                }

                submitting = true;
                return sendFriendRequest(selectedUser)
                .then(function() {
                    return true;
                })
                .catch(function(error) {
                    submitting = false;
                    window.Swal.showValidationMessage(getErrorMessage(error, (""+(window.ZonelyI18n?.t("ui_e1c588e250cbc88a")??"İstek gönderilemedi.")+"")));
                    return false;
                });
            },
            willClose: function() {
                try {
                    if ($select && $select.length && $select.hasClass('select2-hidden-accessible')) {
                        $select.select2('destroy');
                    }
                } catch (ignored) {}
            }
        });
    }

    function setChatSubTab(tabId) {
        var targetId = (tabId === 'friendsChatSubPrivate') ? 'friendsChatSubPrivate' : 'friendsChatSubGlobal';
        chatUiState.subTab = targetId;

        document.querySelectorAll('#friendsChatSubTabs [data-friends-chat-tab]').forEach(function(button) {
            var active = button.getAttribute('data-friends-chat-tab') === targetId;
            button.classList.toggle('active', active);
            button.classList.toggle('bg-light', !active);
            button.classList.toggle('text-dark', !active);
        });

        var globalPane = document.getElementById('friendsChatSubGlobal');
        var privatePane = document.getElementById('friendsChatSubPrivate');
        if (globalPane) globalPane.classList.toggle('d-none', targetId !== 'friendsChatSubGlobal');
        if (privatePane) privatePane.classList.toggle('d-none', targetId !== 'friendsChatSubPrivate');
    }

    function setActiveTab(tabId) {
        document.querySelectorAll('#friendsTabs [data-friends-tab]').forEach(function(button) {
            var active = button.getAttribute('data-friends-tab') === tabId;
            button.classList.toggle('active', active);
            button.classList.toggle('bg-light', !active);
            button.classList.toggle('text-dark', !active);
        });

        document.getElementById('friendsTabList').classList.toggle('d-none', tabId !== 'friendsTabList');
        document.getElementById('friendsTabRequests').classList.toggle('d-none', tabId !== 'friendsTabRequests');
        document.getElementById('friendsTabOutgoing').classList.toggle('d-none', tabId !== 'friendsTabOutgoing');
        document.getElementById('friendsTabChat').classList.toggle('d-none', tabId !== 'friendsTabChat');

        if (canUseDataTables()) {
            setTimeout(function() {
                ['#friendsTable', '#friendsRequestsTable', '#friendsOutgoingTable'].forEach(function(sel) {
                    if (window.jQuery.fn.DataTable.isDataTable(sel)) {
                        window.jQuery(sel).DataTable().columns.adjust();
                    }
                });
            }, 0);
        }
    }

    function sendFriendRequest(user) {
        return postForm(API.send, {
            target_user_id: String(user.user_id || user.id || '')
        }).then(function(res) {
            if (!res || res.status !== 'success') {
                throw new Error(res && res.message ? res.message : '%request_could_not_send%');
            }
            toast('success', res.message || '%request%');
            return reloadAll();
        });
    }

    function dataTableLanguage() {
        return {
            emptyTable: '%registration_not_found%',
            zeroRecords: '%no_matching_records%',
            search: '%search_alternate%:',
            info: '_TOTAL_ %friends_view_message%',
            infoEmpty: '0 %friends_view_message%',
            paginate: {
                first: '<<',
                last: '>>',
                next: '>',
                previous: '<'
            }
        };
    }

    function friendTableOrFallback(table) {
        if (!table || (table.rows && typeof table.rows.add === 'function')) return table;
        if (typeof table.destroy === 'function') table.destroy();
        friendsListTable = friendsRequestsTable = friendsOutgoingTable = null;
        friendsTableApiSupported = false;
        return null;
    }

    function ensureFriendsListTable() {
        if (friendsListTable) return friendTableOrFallback(friendsListTable);
        if (!canUseDataTables()) return null;
        if (window.jQuery.fn.DataTable.isDataTable('#friendsTable')) {
            friendsListTable = window.jQuery('#friendsTable').DataTable();
            return friendTableOrFallback(friendsListTable);
        }
        friendsListTable = window.jQuery('#friendsTable').DataTable({
            processing: false,
            serverSide: false,
            responsive: false,
            autoWidth: false,
            pageLength: 10,
            lengthChange: false,
            order: [[0, 'asc']],
            language: dataTableLanguage(),
            columns: [{
                data: null,
                render: function(data, type, row) {
                    var profileUrl = safeUrl(profileUrlFor(row));
                    return '' +
                    '<div class="d-flex align-items-center gap-3">' +
                    '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">' +
                    '<a href="' + htmlEscape(profileUrl) + '" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">' + htmlEscape(row.name || '-') + '</a>' +
                    '</div>';
                }
            },
            {
                data: null,
                render: function(data, type, row) {
                    return renderStatusBadge(!!row.online, row.status_label || '');
                }
            },
            {
                data: 'server',
                render: function(data) {
                    return htmlEscape(data || '-');
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-end',
                render: function(data, type, row) {
                    return '' +
                    '<div class="d-inline-flex gap-2 flex-wrap justify-content-end">' +
                    '<button class="btn btn-sm btn-outline-primary friend-chat" data-user-id="' + htmlEscape(row.user_id || 0) + '" data-name="' + htmlEscape(row.name || '') + '">' + '%chat%' + '</button>' +
                    '<button class="btn btn-sm btn-outline-danger friend-remove" data-target="' + htmlEscape(row.uuid || '') + '" data-user-id="' + htmlEscape(row.user_id || 0) + '" data-name="' + htmlEscape(row.name || '') + '">' + '%remove_title%' + '</button>' +
                    '</div>';
                }
            }
            ]
        });
        return friendTableOrFallback(friendsListTable);
    }

    function ensureFriendsRequestsTable() {
        if (friendsRequestsTable) return friendTableOrFallback(friendsRequestsTable);
        if (!canUseDataTables()) return null;
        if (window.jQuery.fn.DataTable.isDataTable('#friendsRequestsTable')) {
            friendsRequestsTable = window.jQuery('#friendsRequestsTable').DataTable();
            return friendTableOrFallback(friendsRequestsTable);
        }
        friendsRequestsTable = window.jQuery('#friendsRequestsTable').DataTable({
            processing: false,
            serverSide: false,
            responsive: false,
            autoWidth: false,
            pageLength: 10,
            lengthChange: false,
            order: [[0, 'desc']],
            language: dataTableLanguage(),
            columns: [{
                data: null,
                render: function(data, type, row) {
                    var profileUrl = safeUrl(profileUrlFor({
                        user_id: row.requester_user_id || 0,
                        profile_link: row.profile_link || ''
                    }));
                    return '' +
                    '<div class="d-flex align-items-center gap-3">' +
                    '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">' +
                    '<div><a href="' + htmlEscape(profileUrl) + '" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">' + htmlEscape(row.requester_name || '-') + '</a>' +
                    '<div class="small text-muted">' + htmlEscape(formatDate(row.created_at || 0)) + '</div></div></div>';
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-end',
                render: function(data, type, row) {
                    return '' +
                    '<div class="d-inline-flex gap-2 flex-wrap justify-content-end">' +
                    '<button class="btn btn-sm btn-success req-accept" data-id="' + htmlEscape(row.id || 0) + '">' + '%accept%' + '</button>' +
                    '<button class="btn btn-sm btn-danger req-reject" data-id="' + htmlEscape(row.id || 0) + '">' + '%reject%' + '</button>' +
                    '</div>';
                }
            }
            ]
        });
        return friendTableOrFallback(friendsRequestsTable);
    }

    function ensureFriendsOutgoingTable() {
        if (friendsOutgoingTable) return friendTableOrFallback(friendsOutgoingTable);
        if (!canUseDataTables()) return null;
        if (window.jQuery.fn.DataTable.isDataTable('#friendsOutgoingTable')) {
            friendsOutgoingTable = window.jQuery('#friendsOutgoingTable').DataTable();
            return friendTableOrFallback(friendsOutgoingTable);
        }
        friendsOutgoingTable = window.jQuery('#friendsOutgoingTable').DataTable({
            processing: false,
            serverSide: false,
            responsive: false,
            autoWidth: false,
            pageLength: 10,
            lengthChange: false,
            order: [[1, 'desc']],
            language: dataTableLanguage(),
            columns: [{
                data: null,
                render: function(data, type, row) {
                    var profileUrl = safeUrl(profileUrlFor({
                        user_id: row.target_user_id || 0,
                        profile_link: row.profile_link || ''
                    }));
                    return '' +
                    '<div class="d-flex align-items-center gap-3">' +
                    '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">' +
                    '<a href="' + htmlEscape(profileUrl) + '" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">' + htmlEscape(row.target_name || '-') + '</a>' +
                    '</div>';
                }
            },
            {
                data: null,
                render: function(data, type, row) {
                    return htmlEscape(formatDate(row.created_at || 0));
                }
            }
            ]
        });
        return friendTableOrFallback(friendsOutgoingTable);
    }

    function renderFriendList(rows) {
        var list = Array.isArray(rows) ? rows : [];
        var dt = ensureFriendsListTable();
        if (dt && dt.rows && typeof dt.rows.add === 'function') {
            dt.clear();
            if (list.length) dt.rows.add(list);
            dt.draw();
            return;
        }

        var tbody = document.querySelector('#friendsTable tbody');
        tbody.innerHTML = '';
        if (!list.length) {
            renderEmptyRow(tbody, 4, '%yet_friend_in_list_user_none%');
            return;
        }

        list.forEach(function(row) {
            var profileUrl = safeUrl(profileUrlFor(row));
            var tr = document.createElement('tr');
            tr.innerHTML = '' +
            '<td><div class="d-flex align-items-center gap-3">' +
            '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">' +
            '<a href="' + htmlEscape(profileUrl) + '" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">' + htmlEscape(row.name || '-') + '</a>' +
            '</div></td>' +
            '<td>' + renderStatusBadge(!!row.online, row.status_label || '') + '</td>' +
            '<td>' + htmlEscape(row.server || '-') + '</td>' +
            '<td class="text-end"><div class="d-inline-flex gap-2 flex-wrap justify-content-end">' +
            '<button class="btn btn-sm btn-outline-primary friend-chat" data-user-id="' + htmlEscape(row.user_id || 0) + '" data-name="' + htmlEscape(row.name || '') + '">' + '%chat%' + '</button>' +
            '<button class="btn btn-sm btn-outline-danger friend-remove" data-target="' + htmlEscape(row.uuid || '') + '" data-user-id="' + htmlEscape(row.user_id || 0) + '" data-name="' + htmlEscape(row.name || '') + '">' + '%remove_title%' + '</button>' +
            '</div></td>';
            tbody.appendChild(tr);
        });
    }

    function renderRequests(rows) {
        var list = Array.isArray(rows) ? rows : [];
        var dt = ensureFriendsRequestsTable();
        if (dt && dt.rows && typeof dt.rows.add === 'function') {
            dt.clear();
            if (list.length) dt.rows.add(list);
            dt.draw();
            return;
        }

        var tbody = document.querySelector('#friendsRequestsTable tbody');
        tbody.innerHTML = '';
        if (!list.length) {
            renderEmptyRow(tbody, 2, '%pending_request_none%');
            return;
        }

        list.forEach(function(row) {
            var profileUrl = safeUrl(profileUrlFor({
                user_id: row.requester_user_id || 0,
                profile_link: row.profile_link || ''
            }));
            var tr = document.createElement('tr');
            tr.innerHTML = '' +
            '<td><div class="d-flex align-items-center gap-3">' +
            '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">' +
            '<div><a href="' + htmlEscape(profileUrl) + '" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">' + htmlEscape(row.requester_name || '-') + '</a>' +
            '<div class="small text-muted">' + htmlEscape(formatDate(row.created_at || 0)) + '</div></div></div></td>' +
            '<td class="text-end"><div class="d-inline-flex gap-2 flex-wrap justify-content-end">' +
            '<button class="btn btn-sm btn-success req-accept" data-id="' + htmlEscape(row.id || 0) + '">' + '%accept%' + '</button>' +
            '<button class="btn btn-sm btn-danger req-reject" data-id="' + htmlEscape(row.id || 0) + '">' + '%reject%' + '</button>' +
            '</div></td>';
            tbody.appendChild(tr);
        });
    }

    function renderOutgoingRequests(rows) {
        var list = Array.isArray(rows) ? rows : [];
        var dt = ensureFriendsOutgoingTable();
        if (dt && dt.rows && typeof dt.rows.add === 'function') {
            dt.clear();
            if (list.length) dt.rows.add(list);
            dt.draw();
            return;
        }

        var tbody = document.querySelector('#friendsOutgoingTable tbody');
        tbody.innerHTML = '';
        if (!list.length) {
            renderEmptyRow(tbody, 2, '%outgoing_request_none%');
            return;
        }

        list.forEach(function(row) {
            var profileUrl = safeUrl(profileUrlFor({
                user_id: row.target_user_id || 0,
                profile_link: row.profile_link || ''
            }));
            var tr = document.createElement('tr');
            tr.innerHTML = '' +
            '<td><div class="d-flex align-items-center gap-3">' +
            '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">' +
            '<a href="' + htmlEscape(profileUrl) + '" target="_blank" rel="noopener" class="fw-semibold text-dark text-decoration-none">' + htmlEscape(row.target_name || '-') + '</a>' +
            '</div></td>' +
            '<td>' + htmlEscape(formatDate(row.created_at || 0)) + '</td>';
            tbody.appendChild(tr);
        });
    }

    function renderChatUsers(rows) {
        var box = document.getElementById('friendsChatUsers');
        box.innerHTML = '';
        if (!rows || !rows.length) {
            box.innerHTML = '<div class="text-muted small p-3">%chat_for_friend_not_found%</div>';
            chatState.selectedUserId = 0;
            chatState.selectedName = '';
            return;
        }
        rows.forEach(function(row) {
            var selected = Number(row.user_id || 0) === Number(chatState.selectedUserId || 0);
            var item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action d-flex align-items-center gap-2 chat-user-item' + (selected ? ' active' : '');
            item.setAttribute('data-user-id', String(row.user_id || 0));
            item.setAttribute('data-name', String(row.name || ''));
            item.innerHTML = '' +
            '<img src="' + htmlEscape(row.avatar || '') + '" alt="" class="rounded" style="width:28px;height:28px;object-fit:cover;">' +
            '<span class="fw-semibold">' + htmlEscape(row.name || '-') + '</span>';
            box.appendChild(item);
        });
    }

    function renderConversation(rows) {
        var box = document.getElementById('friendsChatMessages');
        box.innerHTML = '';
        if (!rows || !rows.length) {
            box.innerHTML = '<div class="text-muted">%yet_message_none%</div>';
            setStat('friendsChatCount', 0);
            return;
        }

        rows.forEach(function(row) {
            var mine = !!row.is_mine;
            var wrapper = document.createElement('div');
            wrapper.className = 'd-flex mb-3 ' + (mine ? 'justify-content-end' : 'justify-content-start');
            wrapper.innerHTML = '' +
            '<div class="px-3 py-2 rounded ' + (mine ? 'bg-primary text-white' : 'bg-light border text-dark') + '" style="max-width:80%;">' +
            '<div class="small">' + htmlEscape(row.message || '-') + '</div>' +
            '<div class="small mt-1 ' + (mine ? 'text-white-50' : 'text-muted') + '">' + htmlEscape(formatDate(row.created_at || 0)) + '</div>' +
            '</div>';
            box.appendChild(wrapper);
        });
        box.scrollTop = box.scrollHeight;
        setStat('friendsChatCount', rows.length);
    }

    function renderGlobalMessages(rows) {
        var box = document.getElementById('friendsGlobalMessages');
        if (!box) return;
        box.innerHTML = '';
        if (!rows || !rows.length) {
            box.innerHTML = '<div class="text-muted">%yet_general_message_none%</div>';
            return;
        }

        rows.forEach(function(row) {
            var mine = !!row.is_mine;
            var wrapper = document.createElement('div');
            wrapper.className = 'd-flex mb-3 ' + (mine ? 'justify-content-end' : 'justify-content-start');
            wrapper.innerHTML = '' +
            '<div class="px-3 py-2 rounded ' + (mine ? 'bg-success text-white' : 'bg-light border text-dark') + '" style="max-width:85%;">' +
            '<div class="small fw-semibold mb-1">' + htmlEscape(row.sender_name || '-') + '</div>' +
            '<div class="small">' + htmlEscape(row.message || '-') + '</div>' +
            '<div class="small mt-1 ' + (mine ? 'text-white-50' : 'text-muted') + '">' + htmlEscape(formatDate(row.created_at || 0)) + '</div>' +
            '</div>';
            box.appendChild(wrapper);
        });
        box.scrollTop = box.scrollHeight;
    }

    function loadGlobalMessages() {
        return fetchJson(API.globalList)
        .then(function(res) {
            if (!res || res.status !== 'success') {
                throw new Error(res && res.message ? res.message : '%general_chat_could_not_load%');
            }
            renderGlobalMessages(Array.isArray(res.data) ? res.data : []);
        })
        .catch(function(error) {
            renderGlobalMessages([]);
            toast('error', getErrorMessage(error, '%general_chat_could_not_load%'));
        });
    }

    function selectChatUser(userId, name) {
        chatState.selectedUserId = Number(userId || 0);
        chatState.selectedName = String(name || '').trim();
        var header = document.getElementById('friendsChatHeader');
        header.textContent = chatState.selectedName ?
        ('%chat_alternate% ' + chatState.selectedName) :
        '%chat_for_left_a_friend_select%';
        renderChatUsers(friendsCache);
        if (chatState.selectedUserId > 0) {
            loadConversation();
        } else {
            renderConversation([]);
        }
    }

    function loadFriends() {
        return fetchJson(API.list)
        .then(function(res) {
            if (!res || res.status !== 'success') {
                throw new Error(res && res.message ? res.message : '%friend_list_could_not_load%');
            }
            var rows = Array.isArray(res.data) ? res.data : [];
            var summary = res.summary || {};
            friendsCache = rows;
            renderFriendList(rows);
            renderChatUsers(rows);
            setStat('friendsSummary', summary.total || rows.length || 0);

            if (chatState.selectedUserId > 0) {
                var exists = rows.some(function(x) {
                    return Number(x.user_id || 0) === Number(chatState.selectedUserId);
                });
                if (!exists) selectChatUser(0, '');
            }
        })
        .catch(function(error) {
            var message = getErrorMessage(error, '%friend_list_could_not_load%');
            var silent = isSilentIdentityError(message);
            friendsListTable = null;
            renderTableError('#friendsTable', 4, silent ? '%minecraft_account_linked_not_friend_data_not_shown%' : message);
            renderChatUsers([]);
            setStat('friendsSummary', 0);
            if (!silent) toast('error', message);
        });
    }

    function loadRequests() {
        return fetchJson(API.requests)
        .then(function(res) {
            if (!res || res.status !== 'success') {
                throw new Error(res && res.message ? res.message : '%could_not_load%');
            }
            var rows = Array.isArray(res.data) ? res.data : [];
            renderRequests(rows);
            setStat('friendsPendingCount', rows.length);
        })
        .catch(function(error) {
            var message = getErrorMessage(error, '%could_not_load%');
            var silent = isSilentIdentityError(message);
            friendsRequestsTable = null;
            renderTableError('#friendsRequestsTable', 2, silent ? '%pending_view_for_minecraft_account_required%' : message);
            setStat('friendsPendingCount', 0);
            if (!silent) toast('error', message);
        });
    }

    function loadOutgoing() {
        return fetchJson(API.outgoing)
        .then(function(res) {
            if (!res || res.status !== 'success') {
                throw new Error(res && res.message ? res.message : '%outgoing_could_not_load%');
            }
            var rows = Array.isArray(res.data) ? res.data : [];
            renderOutgoingRequests(rows);
            setStat('friendsOutgoingCount', rows.length);
        })
        .catch(function(error) {
            var message = getErrorMessage(error, '%outgoing_could_not_load%');
            var silent = isSilentIdentityError(message);
            friendsOutgoingTable = null;
            renderTableError('#friendsOutgoingTable', 2, silent ? '%outgoing_for_minecraft_account_required%' : message);
            setStat('friendsOutgoingCount', 0);
            if (!silent) toast('error', message);
        });
    }

    function loadConversation() {
        if (!chatState.selectedUserId) {
            renderConversation([]);
            return Promise.resolve();
        }
        return fetchJson(withQuery(API.conversation, {
            target_user_id: String(chatState.selectedUserId)
        }))
        .then(function(res) {
            if (!res || res.status !== 'success') {
                throw new Error(res && res.message ? res.message : '%chat_could_not_load%');
            }
            renderConversation(Array.isArray(res.data) ? res.data : []);
        })
        .catch(function(error) {
            renderConversation([]);
            toast('error', getErrorMessage(error, '%chat_could_not_load%'));
        });
    }

    function reloadAll() {
        return Promise.all([loadFriends(), loadRequests(), loadOutgoing(), loadGlobalMessages()]).then(function() {
            if (chatState.selectedUserId > 0) {
                return loadConversation();
            }
        });
    }

    var $ = window.jQuery;

    var closeBtn = document.getElementById('drawer_friends_close');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeDrawer);
    }

    var closeFooterBtn = document.getElementById('drawer_friends_close_footer');
    if (closeFooterBtn) {
        closeFooterBtn.addEventListener('click', closeDrawer);
    }

    var openAddBtn = document.getElementById('friendsOpenAddBtn');
    if (openAddBtn) {
        openAddBtn.addEventListener('click', function() {
            if (typeof openAddFriendModal === 'function') {
                openAddFriendModal();
            } else {
                toast('error', '%friend_window%');
            }
        });
    }

    var tabsEl = document.getElementById('friendsTabs');
    if (tabsEl) {
        tabsEl.addEventListener('click', function(event) {
            var button = event.target.closest('[data-friends-tab]');
            if (!button) return;
            setActiveTab(button.getAttribute('data-friends-tab'));
        });
    }
    var chatSubTabs = document.getElementById('friendsChatSubTabs');
    if (chatSubTabs) {
        chatSubTabs.addEventListener('click', function(event) {
            var button = event.target.closest('[data-friends-chat-tab]');
            if (!button) return;
            setChatSubTab(button.getAttribute('data-friends-chat-tab'));
        });
    }

    var removeConfirmSuffix = (" "+(window.ZonelyI18n?.t("ui_ccda7aad0c8780e2")??"arkadaş listesinden kaldırılsın mı?")+"");
    if (window.__friendsDrawerDocClickHandler) {
        document.removeEventListener('click', window.__friendsDrawerDocClickHandler);
    }
    window.__friendsDrawerDocClickHandler = function(event) {
        var acceptBtn = event.target.closest('.req-accept');
        var rejectBtn = event.target.closest('.req-reject');
        var removeBtn = event.target.closest('.friend-remove');
        var chatBtn = event.target.closest('.friend-chat');
        var chatUserBtn = event.target.closest('.chat-user-item');

        if (acceptBtn || rejectBtn) {
            var action = acceptBtn ? 'accept' : 'reject';
            var requestId = (acceptBtn || rejectBtn).dataset.id || '0';
            postRespondRequest(API.respond, requestId, action)
            .then(function(res) {
                if (!res || res.status !== 'success') {
                    throw new Error(res && res.message ? res.message : '%action_failed_secondary%');
                }
                toast('success', res.message || '%operation_successful%');
                return reloadAll();
            })
            .catch(function(error) {
                toast('error', getErrorMessage(error, '%action_failed_secondary%'));
            });
            return;
        }

        if (removeBtn) {
            var removeName = removeBtn.dataset.name || '%user_alternate%';
            if (!window.confirm(removeName + removeConfirmSuffix)) {
                return;
            }
            postForm(API.remove, {
                target_user_id: String(removeBtn.dataset.userId || ''),
                target: String(removeBtn.dataset.target || '')
            }).then(function(res) {
                if (!res || res.status !== 'success') {
                    throw new Error(res && res.message ? res.message : '%removal_failed%');
                }
                toast('success', res.message || '%friend%');
                return reloadAll();
            }).catch(function(error) {
                toast('error', getErrorMessage(error, '%removal_failed%'));
            });
            return;
        }

        if (chatBtn) {
            setActiveTab('friendsTabChat');
            setChatSubTab('friendsChatSubPrivate');
            selectChatUser(chatBtn.dataset.userId || '0', chatBtn.dataset.name || '');
            return;
        }

        if (chatUserBtn) {
            setChatSubTab('friendsChatSubPrivate');
            selectChatUser(chatUserBtn.dataset.userId || '0', chatUserBtn.dataset.name || '');
            return;
        }
    };
    document.addEventListener('click', window.__friendsDrawerDocClickHandler);

    if (window.__friendsDrawerRefreshHandler) {
        document.removeEventListener('zonely:friends:refresh', window.__friendsDrawerRefreshHandler);
    }
    window.__friendsDrawerRefreshHandler = function() {
        reloadAll();
    };
    document.addEventListener('zonely:friends:refresh', window.__friendsDrawerRefreshHandler);

    var privateSendBtn = document.getElementById('friendsChatSendBtn');
    if (privateSendBtn) {
        privateSendBtn.addEventListener('click', function() {
            var message = String(document.getElementById('friendsChatInput').value || '').trim();
            if (!chatState.selectedUserId) {
                toast('warning', '%previously_a_friend_select%');
                return;
            }
            if (!message) {
                toast('warning', '%main_user_search_primary_message_tertiary%');
                return;
            }

            postForm(API.message, {
                target_user_id: String(chatState.selectedUserId),
                message: message
            }).then(function(res) {
                if (!res || res.status !== 'success') {
                    throw new Error(res && res.message ? res.message : '%message_could_not_send%');
                }
                document.getElementById('friendsChatInput').value = '';
                return loadConversation();
            }).catch(function(error) {
                toast('error', getErrorMessage(error, '%message_could_not_send%'));
            });
        });
    }

    var globalSendBtn = document.getElementById('friendsGlobalSendBtn');
    if (globalSendBtn) {
        globalSendBtn.addEventListener('click', function() {
            var message = String(document.getElementById('friendsGlobalInput').value || '').trim();
            if (!message) {
                toast('warning', '%main_user_search_primary_message_tertiary%');
                return;
            }

            postForm(API.globalSend, {
                message: message
            })
            .then(function(res) {
                if (!res || res.status !== 'success') {
                    throw new Error(res && res.message ? res.message : '%general_message_could_not_send%');
                }
                document.getElementById('friendsGlobalInput').value = '';
                return loadGlobalMessages();
            })
            .catch(function(error) {
                toast('error', getErrorMessage(error, '%general_message_could_not_send%'));
            });
        });
    }
    setChatSubTab('friendsChatSubGlobal');
    setActiveTab('friendsTabList');
    reloadAll();
})();
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Invoice/invoice_view.php@@*/
// [% bundle:runtime %]
window.addEventListener("load",function(){window.print();});
// [% endbundle %]

// [% bundle:open_modal %]
$(function () {
    var modalElement = document.getElementById('invoice');
    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalElement).show();
    } else if (window.jQuery && typeof $('#invoice').modal === 'function') {
        $('#invoice').modal('show');
    }
});
// [% endbundle %]

// [% bundle:form_submit %]
(function () {
    var invoiceId = [% server:value_invoice_id %];
    var isRenewal = [% server:value_is_renewal %];
    var renewalContext = [% server:value_context %];
    var renewalToken = [% server:value_invoice_direct_purchase_token %];

    function postTo(url, fields) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.style.display = 'none';
        Object.keys(fields).forEach(function (key) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        });
        document.body.appendChild(form);
        form.submit();
    }

    $('#invoicePayButton').off('click.zlInvoice').on('click.zlInvoice', function () {
        if (isRenewal) {
            renewalContext.direct_purchase_token = renewalToken;
            try {
                sessionStorage.setItem('zonely_direct_checkout', JSON.stringify(renewalContext));
            } catch (e) {}
            postTo('/credit/load?direct=1', {
                direct: '1',
                directPurchase: '1',
                directPurchaseData: JSON.stringify(renewalContext)
            });
            return;
        }

        try {
            sessionStorage.setItem('zonely_retry_payment_id', String(invoiceId));
        } catch (e) {}
        postTo('/credit/load', {retry_payment_id: String(invoiceId)});
    });
})();
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Invoice/order_view.php@@*/
// [% bundle:initialize %]
(function() {
    function openOrderViewDrawer() {
        var drawerElement = document.querySelector('#drawer_order_view');
        if (!drawerElement) return;

        if (typeof KTDrawer !== 'undefined') {
            KTDrawer.createInstances();
            var drawer = KTDrawer.getInstance(drawerElement);
            if (!drawer && typeof KTDrawer === 'function') {
                drawer = new KTDrawer(drawerElement);
            }
            if (drawer && typeof drawer.show === 'function') {
                drawer.show();
                return;
            }
        }

        drawerElement.classList.add('drawer-on');
        drawerElement.style.display = 'block';
        drawerElement.style.transform = 'none';
        drawerElement.style.right = '0';
        drawerElement.style.visibility = 'visible';
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', openOrderViewDrawer);
    } else {
        openOrderViewDrawer();
    }
})();
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Licenses/license_skin_user_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_licenses_edit");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
KTImageInput.createInstances();
var imageInputElement = document.querySelector("#image_input");
var imageInput = KTImageInput.getInstance(imageInputElement);
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;

    $('#licensesEditForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();

        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }

        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
            url: '[% server:controller_url_licenses_licenses_skin_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    toastr.success(data.message);
                    KTDrawer.createInstances();
                    var drawerElement = document.querySelector("#drawer_licenses_edit");
                    var drawer = KTDrawer.getInstance(drawerElement);
                    drawer.hide();

                    reloadLozad();
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]

// [% bundle:runtime_primary %]
var defaultSkinUrl = [% server:value_skin_url %];
var defaultSkinName = [% server:value_area_value %];
// [% endbundle %]

// [% bundle:runtime_secondary %]
$(document).ready(function() {
    initSkinViewerModule(defaultSkinUrl, defaultSkinName);
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Licenses/license_user_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_licenses_edit");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;

    $('#licensesEditForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();

        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }

        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();

        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);

        $.ajax({
            url: '[% server:controller_url_licenses_licenses_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    toastr.success(data.message);
                    KTDrawer.createInstances();
                    var drawerElement = document.querySelector("#drawer_licenses_edit");
                    var drawer = KTDrawer.getInstance(drawerElement);
                    drawer.hide();
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Mails/mail_update.php@@*/
// [% bundle:open_modal %]
$('#category_edit').modal('show');
KTImageInput.createInstances();
var imageInputElement = document.querySelector("#image_input");
var imageInput = KTImageInput.getInstance(imageInputElement);
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;

    $('#mailUpdate').on('submit', function(e) {
        e.preventDefault();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;

        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var orig = $btn.html();

        $btn.html(
        '<div class="d-flex align-items-center gap-2">' +
        '<span class="spinner-border text-info fs-2" ' +
        'style="width:1.5rem;height:1.5rem;"></span> ' +
        '%loading%' +
        '</div>'
        );
        NProgress.start();

        var fd = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_email_email_update_controller %]',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                setTimeout(function() {
                    $btn.html(orig);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (res.status === 'success') {
                    toastr.success(res.message);
                    $('#category_edit').modal('hide');
                } else {
                    toastr.error(res.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    $btn.html(orig);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Recovers/two_factor_recover.php@@*/
// [% bundle:open_modal %]
$('#category_edit').modal('show');
KTImageInput.createInstances();
var imageInputElement = document.querySelector("#image_input");
var imageInput = KTImageInput.getInstance(imageInputElement);
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;

    $('#tfaForm').on('submit', function(e) {
        e.preventDefault();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;

        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var orig = $btn.html();

        $btn.html(
        '<div class="d-flex align-items-center gap-2">' +
        '<span class="spinner-border text-info fs-2" ' +
        'style="width:1.5rem;height:1.5rem;"></span> ' +
        '%loading%' +
        '</div>'
        );
        NProgress.start();

        var fd = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_2_fa_2_facontroller %]',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                setTimeout(function() {
                    $btn.html(orig);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (res.status === 'success') {
                    toastr.success(res.message);
                    $('#category_edit').modal('hide');
                    loadPage('/profile');
                    loadLoginUI();
                } else {
                    toastr.error(res.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    $btn.html(orig);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]

// [% bundle:form_submit_primary %]
$(function() {
    var busy1 = false;
    $('#tfaRecoverForm').submit(function(e) {
        e.preventDefault();
        if (busy1) {
            toastr.warning('%please_wait_alternate%');
            return;
        }
        busy1 = true;
        var $f = $(this),
        $b = $f.find('button'),
        orig = $b.html();
        $b.prop('disabled', true).text('%loading%');
        NProgress.start();
        var fd = new FormData(this);
        fd.append('id', $f.data('id'));
        fd.append('token', $f.data('token'));
        $.ajax({
            url: '[% server:controller_url_2_fa_2_farecover_controller %]',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            complete: function() {
                NProgress.done();
                $b.prop('disabled', false).html(orig);
                busy1 = false;
            },
            success: function(r) {
                if (r.status == 'success') {
                    toastr.success(r.message);
                    $('#category_edit').modal('hide');
                    loadPage('/profile');
                    loadLoginUI();
                } else toastr.error(r.message);
            },
            error: function() {
                toastr.error('%error_alternate%');
            }
        });
    });

    var busy2 = false;
    $('#sendTFAEmailForm').submit(function(e) {
        e.preventDefault();
        if (busy2) {
            toastr.warning('%please_wait_alternate%');
            return;
        }
        busy2 = true;
        var $f = $(this),
        $b = $f.find('button'),
        orig = $b.html();
        $b.prop('disabled', true).text('%loading%');
        NProgress.start();
        var fd = new FormData(this);
        $.ajax({
            url: '[% server:controller_url_2_fa_2_faemail_controller %]',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            complete: function() {
                NProgress.done();
                $b.prop('disabled', false).html(orig);
                busy2 = false;
            },
            success: function(r) {
                if (r.status == 'success') {
                    toastr.success(r.message);
                    $('#category_edit').modal('hide');
                    loadPage('/profile');
                    loadLoginUI();
                } else toastr.error(r.message);
            },
            error: function() {
                toastr.error('%error_alternate%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Recovers/two_factor_view.php@@*/
// [% bundle:open_modal %]
$('#category_edit').modal('show');
KTImageInput.createInstances();
var imageInputElement = document.querySelector("#image_input");
var imageInput = KTImageInput.getInstance(imageInputElement);
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;

    $('#tfaForm').on('submit', function(e) {
        e.preventDefault();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;

        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var orig = $btn.html();

        $btn.html(
        '<div class="d-flex align-items-center gap-2">' +
        '<span class="spinner-border text-info fs-2" ' +
        'style="width:1.5rem;height:1.5rem;"></span> ' +
        '%loading%' +
        '</div>'
        );
        NProgress.start();

        var fd = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_2_fa_2_facontroller %]',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                setTimeout(function() {
                    $btn.html(orig);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (res.status === 'success') {
                    toastr.success(res.message);
                    $('#category_edit').modal('hide');
                    loadPage('/profile');
                    loadLoginUI();
                } else {
                    toastr.error(res.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    $btn.html(orig);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Store/product_view_unified.php@@*/
// [% bundle:inline_events %]
(function(document, window) {
    if (window.__ZONELY_PRODUCT_DRAWER_EVENTS__) return;
    window.__ZONELY_PRODUCT_DRAWER_EVENTS__ = true;

    document.addEventListener('submit', function(event) {
        if (event.target && event.target.matches('.zonely-shop-product-form[data-zonely-prevent-submit="true"]')) {
            event.preventDefault();
        }
    });

    function run_addcouponbutton(target) {
        (function() {
            var f=this.form;
            [80,180,350,650].forEach(function(ms){
                setTimeout(function(){
                    var r=f.querySelector('.zonely-unified-inline-runner');
                    if(r)r.click();
                },ms);
            });
        }).call(target);
    }

    document.addEventListener('click', function(event) {
        var target = event.target && event.target.closest ? event.target.closest('#addCouponButton') : null;
        if (!target) return;
        run_addcouponbutton(target);
    });

    function run_deletecouponbutton(target) {
        (function() {
            var f=this.form;
            [50,150,300].forEach(function(ms){
                setTimeout(function(){
                    var r=f.querySelector('.zonely-unified-inline-runner');
                    if(r)r.click();
                },ms);
            });
        }).call(target);
    }

    document.addEventListener('click', function(event) {
        var target = event.target && event.target.closest ? event.target.closest('#deleteCouponButton') : null;
        if (!target) return;
        run_deletecouponbutton(target);
    });

    function run_zonely_unified_live_runner(target) {
        (function() {
            var m=this.closest('.zonely-shop-modal');
            if(!m)return;

            var n=function(v,d){
                v=parseFloat(String(v==null?'':v).replace(',','.'));

                if(isFinite(v)){
                    return v;
                }

                return arguments.length > 1 ? d : 0;
            };
            var fmt=function(v){
                if(typeof window.ZonelyFormatProductPrice==='function') return window.ZonelyFormatProductPrice(m,v);
                var payment=String(m.dataset.payment||'credit').trim();
                var creditName=String(m.dataset.currency||'').trim();
                var rawAmount=Math.max(0,n(v,0));
                var rate=payment==='gold' ? 1 : Math.max(0,n(m.dataset.displayCurrencyRate,1));
                if(!rate)rate=1;
                var symbol=String(
                payment==='gold'
                ? 'Gold'
                : (m.dataset.displayCurrencySymbol||'₺')
                ).trim();
                var position=String(
                payment==='gold'
                ? 'suffix'
                : (m.dataset.displayCurrencyPosition||'suffix')
                ).trim();
                var displayAmount=rawAmount*rate;
                var decimals=m.dataset.priceDecimals==='0'?0:2;
                var formatted;
                var creditFormatted;

                try{
                    formatted=new Intl.NumberFormat('tr-TR',{
                        minimumFractionDigits:decimals,
                        maximumFractionDigits:decimals
                    }).format(displayAmount);
                    creditFormatted=new Intl.NumberFormat('tr-TR',{
                        minimumFractionDigits:decimals,
                        maximumFractionDigits:decimals
                    }).format(rawAmount);
                }catch(e){
                    formatted=displayAmount.toFixed(decimals);
                    creditFormatted=rawAmount.toFixed(decimals);
                }

                var money=position==='prefix'
                ? (symbol?symbol+' ':'')+formatted
                : formatted+(symbol?' '+symbol:'');

                if(payment==='gold'){
                    return money;
                }

                return m.dataset.hideCurrencySymbol==='1' ? formatted+(creditName?' '+creditName:'') : money+' · '+creditFormatted+(creditName?' '+creditName:'');
            };
            var setText=function(selector,value){
                m.querySelectorAll(selector).forEach(function(node){
                    node.textContent=value;
                });
            };
            var rerun=function(){
                var r=m.querySelector('.zonely-unified-live-runner');
                if(r)r.click();
            };

            if(!m._zonelyUnifiedLiveBound){
                m.addEventListener('input',function(event){
                    if(event.target&&event.target.matches(
                    '.zonely-sales-variant-control,'+
                    '.zonely-sales-question-control:not([type=file]),'+
                    '.zonely-sales-extra-control'
                    )){
                        event.target.classList.remove('is-invalid');
                        rerun();
                    }
                });

                m.addEventListener('change',function(event){
                    if(event.target&&event.target.matches(
                    '.zonely-sales-variant-control,'+
                    '.zonely-sales-question-control,'+
                    '.zonely-sales-extra-control'
                    )){
                        event.target.classList.remove('is-invalid');
                        rerun();
                    }
                });

                if(
                window.ZonelyShopInteractionBridge
                && typeof window.ZonelyShopInteractionBridge.adjustQuantity==='function'
                && !window.__zonelyUnifiedLiveQuantityWrapped
                ){
                    var oldAdjust=window.ZonelyShopInteractionBridge.adjustQuantity;
                    window.ZonelyShopInteractionBridge.adjustQuantity=function(control,delta){
                        var result=oldAdjust.call(this,control,delta);
                        setTimeout(function(){
                            var modal=control&&control.closest
                            ? control.closest('.zonely-shop-modal')
                            : null;
                            var run=modal&&modal.querySelector
                            ? modal.querySelector('.zonely-unified-live-runner')
                            : null;
                            if(run)run.click();
                        },0);
                        return result;
                    };
                    window.__zonelyUnifiedLiveQuantityWrapped=true;
                }

                m._zonelyUnifiedLiveBound=true;
            }

            var qInput=m.querySelector('.zonely-shop-quantity-input');
            var qControl=qInput?qInput.closest('.zonely-shop-quantity'):null;
            var qMax=Math.max(
            1,
            parseInt(
            qControl&&qControl.dataset
            ? qControl.dataset.max
            : (m.dataset.quantityMax||'99'),
            10
            )||99
            );
            var qty=Math.max(
            1,
            Math.min(qMax,parseInt(qInput?qInput.value:'1',10)||1)
            );
            if(qInput)qInput.value=qty;

            var modifierNet=0;
            var variants=[];
            m.querySelectorAll('[data-zonely-sales-variant]').forEach(function(row){
                var control=row.querySelector('.zonely-sales-variant-control');
                var type=String(row.dataset.variantType||'text');
                var item={
                    variant_id:parseInt(row.dataset.variantId||'0',10)||0,
                    type:type
                };

                if(type==='dropdown'){
                    var option=control&&control.options
                    ? control.options[control.selectedIndex]
                    : null;
                    item.option_id=parseInt(control?control.value:'0',10)||0;
                    item.value=option?String(option.dataset.optionValue||''):'';
                    modifierNet+=n(option?option.dataset.price:'0',0);
                }else{
                    item.value=String(
                    control&&control.value!=null?control.value:''
                    ).trim();
                }

                variants.push(item);
            });

            var questions=[];
            m.querySelectorAll('[data-zonely-sales-question]').forEach(function(row){
                var control=row.querySelector('.zonely-sales-question-control');
                var type=String(row.dataset.questionType||'text');
                var answer='';

                if(type==='checkbox'){
                    answer=!!(control&&control.checked);
                }else if(type==='file'){
                    if(control&&control.files&&control.files[0]){
                        var file=control.files[0];

                        if(
                        control._zonelyFileAnswer
                        && control._zonelyFileAnswer.name===file.name
                        && control._zonelyFileAnswer.size===file.size
                        ){
                            answer=control._zonelyFileAnswer;
                        }else if(!control._zonelyReading){
                            if(file.size>2097152){
                                control.value='';
                                control.classList.add('is-invalid');
                            }else{
                                control._zonelyReading=true;
                                var reader=new FileReader();

                                reader.onload=function(loadEvent){
                                    control._zonelyReading=false;
                                    control._zonelyFileAnswer={
                                        name:file.name,
                                        type:file.type||'application/octet-stream',
                                        size:file.size,
                                        data:String(
                                        loadEvent&&loadEvent.target
                                        ? loadEvent.target.result
                                        : ''
                                        )
                                    };
                                    rerun();
                                };

                                reader.onerror=function(){
                                    control._zonelyReading=false;
                                    control._zonelyFileAnswer=null;
                                    control.classList.add('is-invalid');
                                };

                                reader.readAsDataURL(file);
                            }
                        }
                    }else{
                        answer=control&&control._zonelyFileAnswer
                        ? control._zonelyFileAnswer
                        : null;
                    }
                }else{
                    answer=String(
                    control&&control.value!=null?control.value:''
                    ).trim();
                }

                questions.push({
                    index:parseInt(row.dataset.questionIndex||'0',10)||0,
                    answer:answer
                });
            });

            var extras=[];
            m.querySelectorAll('[data-zonely-sales-extra]').forEach(function(row){
                var control=row.querySelector('.zonely-sales-extra-control');
                var mode=String(row.dataset.extraMode||'single');
                var max=Math.max(
                1,
                parseInt(row.dataset.extraMax||'1',10)||1
                );
                var quantity=0;

                if(mode==='quantity'){
                    quantity=Math.max(
                    0,
                    Math.min(max,parseInt(control?control.value:'0',10)||0)
                    );
                    if(control)control.value=quantity;
                }else{
                    quantity=control&&control.checked?1:0;
                }

                modifierNet+=n(row.dataset.extraPrice,0)*quantity;
                extras.push({
                    index:parseInt(row.dataset.extraIndex||'0',10)||0,
                    quantity:quantity
                });

                var toggleText=row.querySelector(
                '.zonely-sales-extra-toggle-ui b'
                );
                if(toggleText){
                    toggleText.textContent=quantity>0
                    ? (""+(window.ZonelyI18n?.t("ui_1b964db267887c64")??"Eklendi")+"")
                    : (""+(window.ZonelyI18n?.t("ui_c872023ae0b9bb09")??"Ekle")+"");
                }
            });

            modifierNet=Math.round(modifierNet*100)/100;

            var variantsHidden=m.querySelector(
            '.zonely-sales-selected-variants,'+
            '[data-zonely-buy-key=selectedVariants]'
            );
            var questionsHidden=m.querySelector(
            '.zonely-sales-question-answers,'+
            '[data-zonely-buy-key=questionAnswers]'
            );
            var extrasHidden=m.querySelector(
            '.zonely-sales-selected-extras,'+
            '[data-zonely-buy-key=selectedExtras]'
            );

            if(variantsHidden)variantsHidden.value=JSON.stringify(variants);
            if(questionsHidden)questionsHidden.value=JSON.stringify(questions);
            if(extrasHidden)extrasHidden.value=JSON.stringify(extras);

            var couponUnit=NaN;
            if(window.jQuery){
                var rawCouponUnit=window.jQuery(m).data('zonely-coupon-unit-amount');

                if(
                rawCouponUnit !== undefined
                && rawCouponUnit !== null
                && String(rawCouponUnit).trim() !== ''
                ){
                    couponUnit=n(rawCouponUnit,NaN);
                }
            }

            var productGross=isFinite(couponUnit)
            ? couponUnit
            : n(m.dataset.baseAmount,0);
            var originalGross=n(m.dataset.originalAmount,productGross);
            var taxRate=Math.max(0,n(m.dataset.taxRate,0));
            var productTax=n(m.dataset.taxAmount,0);
            var modifierTax=Math.round(
            (modifierNet*taxRate/100)*100
            )/100;
            var modifierGross=Math.round(
            (modifierNet+modifierTax)*100
            )/100;

            var finalUnit=Math.max(0,productGross+modifierGross);
            var originalUnit=Math.max(0,originalGross+modifierGross);
            var finalTotal=Math.round(finalUnit*qty*100)/100;
            var originalTotal=Math.round(originalUnit*qty*100)/100;
            var baseTotal=Math.round(
            n(m.dataset.originalNet,0)*qty*100
            )/100;
            var discountTotal=Math.round(
            n(m.dataset.discountAmount,0)*qty*100
            )/100;
            var taxTotal=Math.round(
            (productTax+modifierTax)*qty*100
            )/100;
            var modifierTotal=Math.round(modifierNet*qty*100)/100;
            var couponTotal=isFinite(couponUnit)
            ? Math.round(
            Math.max(0,n(m.dataset.baseAmount,0)-couponUnit)
            *qty*100
            )/100
            : 0;

            setText(
            '.zonely-shop-new-price,.zonely-shop-main-price',
            fmt(finalTotal)
            );

            m.querySelectorAll('.zonely-shop-old-price').forEach(function(node){
                if(originalTotal>finalTotal){
                    node.textContent=fmt(originalTotal);
                    node.style.display='';
                }else{
                    node.textContent='';
                    node.style.display='none';
                }
            });

            setText('.zonely-shop-base-amount',fmt(baseTotal));
            setText(
            '.zonely-shop-discount-amount',
            '-'+fmt(discountTotal)
            );
            setText('.zonely-shop-tax-amount','+'+fmt(taxTotal));

            var modifierRow=m.querySelector(
            '.zonely-shop-sales-modifier-row'
            );
            var modifierValue=m.querySelector(
            '.zonely-shop-sales-modifier-amount'
            );

            if(modifierRow&&modifierValue){
                if(modifierTotal!==0){
                    modifierValue.textContent=
                    (modifierTotal>0?'+':'')+fmt(modifierTotal);
                    modifierRow.style.display='';
                }else{
                    modifierValue.textContent='';
                    modifierRow.style.display='none';
                }
            }

            var couponRow=m.querySelector(
            '.zonely-shop-coupon-discount-row'
            );
            var couponValue=m.querySelector(
            '.zonely-shop-coupon-discount-amount'
            );

            if(couponRow&&couponValue){
                if(couponTotal>0){
                    couponValue.textContent='-'+fmt(couponTotal);
                    couponRow.style.display='';
                }else{
                    couponValue.textContent='';
                    couponRow.style.display='none';
                }
            }

            var cashbackNode=m.querySelector(
            '.zonely-shop-cashback-amount'
            );
            if(cashbackNode){
                var cashbackRate=Math.max(
                0,
                n(
                m.dataset.cashbackRate
                || cashbackNode.dataset.rate,
                0
                )
                );
                var cashback=Math.round(
                (Math.max(0,finalTotal)*cashbackRate/100)*100
                )/100;
                cashbackNode.textContent='+'+fmt(cashback);
            }

            m.dataset.currentQuantity=String(qty);
            m.dataset.currentTotal=finalTotal.toFixed(2);
            m.dataset.salesModifier=modifierNet.toFixed(2);
        }).call(target);
    }

    document.addEventListener('click', function(event) {
        var target = event.target && event.target.closest ? event.target.closest('.zonely-unified-live-runner') : null;
        if (!target) return;
        run_zonely_unified_live_runner(target);
    });

    function run_zonely_unified_live_image_bootstrap(target) {
        (function() {
            var m=this.closest('.zonely-shop-modal');
            var r=m&&m.querySelector('.zonely-unified-live-runner');
            if(r)setTimeout(function(){r.click();},0);
        }).call(target);
    }

    document.addEventListener('load', function(event) {
        var target = event.target;
        if (target && target.matches && target.matches('.zonely-unified-live-image-bootstrap')) run_zonely_unified_live_image_bootstrap(target);
    }, true);
    document.querySelectorAll('.zonely-unified-live-image-bootstrap').forEach(function(target) {
        if (target.complete) run_zonely_unified_live_image_bootstrap(target);
    });
})(document, window);
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Suggestions/suggestion_create.php@@*/
// [% bundle:open_modal %]
$('#category_edit').modal('show');

// [% endbundle %]

// [% bundle:form_submit %]
window.zonelyBindCommunityCreate('[% server:controller_url_suggestions_user_create_controller %]');
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Suggestions/suggestion_user_messages_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_consultations_update");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {

    var isProcessing = false;
    $('#consultationsReportForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        var formData = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_suggestions_messages_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = typeof response === 'string' ? JSON.parse(response) : response;
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (data.status == 'success') {
                    toastr.success(data.message);
                    if (typeof window.zonelyCloseConsultationDrawer === "function") {
                        window.zonelyCloseConsultationDrawer();
                    } else {
                        KTDrawer.getInstance(document.querySelector("#drawer_consultations_update"))?.hide();
                    }
                    loadPage(window.location.pathname);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Suggestions/suggestion_user_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_consultations_edit");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {

    var isProcessing = false;
    $('#consultationsEditForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        var formData = new FormData(this);

        $.ajax({
            url: '[% server:controller_url_suggestions_suggestions_user_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = typeof response === 'string' ? JSON.parse(response) : response;
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (data.status == 'success') {
                    toastr.success(data.message);
                    if (typeof window.zonelyCloseConsultationDrawer === "function") {
                        window.zonelyCloseConsultationDrawer();
                    } else {
                        KTDrawer.getInstance(document.querySelector("#drawer_consultations_edit"))?.hide();
                    }
                    loadPage(window.location.pathname);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Supports/support_update.php@@*/
// [% bundle:runtime %]
(function initSupportDrawer() {
    function bindWheelContainment(drawerElement) {
        if (!drawerElement || drawerElement.dataset.znWheelContainment === '1') return;
        drawerElement.dataset.znWheelContainment = '1';
        drawerElement.addEventListener('wheel', function(event) {
            var scroller = event.target.closest('.support-messages-scroll');
            if (!scroller || !drawerElement.contains(scroller)) {
                event.preventDefault();
                event.stopPropagation();
                return;
            }

            var maxScroll = Math.max(0, scroller.scrollHeight - scroller.clientHeight);
            var atTop = scroller.scrollTop <= 0;
            var atBottom = scroller.scrollTop >= maxScroll - 1;
            if ((event.deltaY < 0 && atTop) || (event.deltaY > 0 && atBottom)) {
                event.preventDefault();
            }
            event.stopPropagation();
        }, { passive: false });
    }

    function openDrawer() {
        var drawerElement = document.querySelector("#drawer_supports_edit");
        if (!drawerElement || !window.KTDrawer) return false;

        KTDrawer.createInstances();
        var drawer = KTDrawer.getInstance(drawerElement);
        if (!drawer) return false;

        bindWheelContainment(drawerElement);
        drawer.show();
        return true;
    }

    if (!openDrawer()) {
        setTimeout(openDrawer, 50);
    }
})();
// [% endbundle %]

// [% bundle:editor %]
document.addEventListener("change", function (e) {
    if (!e.target.id.startsWith("selectAnswer_")) return;

    const select = e.target;
    const id = select.id.replace("selectAnswer_", "");
    const textareaId = "textareaMessage_" + id;
    const content = select.value;

    const editor = $("#" + textareaId).data("froala.editor");
    if (editor) {
        editor.html.set(content || "");
    } else {
        document.getElementById(textareaId).value = content || "";
    }
});
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var support_id       = [% server:value_request_id %];
    var lastMessageId    = 0;
    var relayNoticeId    = '#discordRelayNotice_[% server:value_request_id_primary %]';
    var presenceInterval = null;
    var presenceFetchInterval = null;
    var typingDebounce   = null;
    var isProcessing     = false;

    var knownMessageIds  = new Set();
    var isLoadingMessages = false;
    var forceScrollAfterNextLoad = false;
    var initialMessagesLoaded = false;
    var userPinnedToBottom = true;
    var scrollResizeObserver = null;
    var scrollMutationObserver = null;
    var initialBottomLock = true;
    var initialBottomReleaseTimer = null;
    var $messageScroll = $('#zonely_drawer_chat_messenger_body');
    var messageScrollElement = $messageScroll.get(0);

    function registerExistingMessages() {
        $('#firstMessageContainer2 [data-message-id], #messagesContainer2 [data-message-id]').each(function() {
            var mid = $(this).data('message-id');
            if (mid || mid === 0) {
                knownMessageIds.add(String(mid));
                var num = parseInt(mid, 10);
                if (!isNaN(num) && num > lastMessageId) {
                    lastMessageId = num;
                }
            }
        });
    }
    registerExistingMessages();

    function updateDiscordRelayNotice(pending, count) {
        return;
    }

    function isMessageScrollNearBottom(tolerance) {
        if (!messageScrollElement) return true;

        tolerance = typeof tolerance === 'number' ? tolerance : 140;
        var remaining = messageScrollElement.scrollHeight
        - messageScrollElement.scrollTop
        - messageScrollElement.clientHeight;

        return remaining <= tolerance;
    }

    function setMessageScrollToBottom() {
        if (!messageScrollElement) return;

        messageScrollElement.scrollTop = messageScrollElement.scrollHeight;
        if (typeof messageScrollElement.scrollTo === 'function') {
            messageScrollElement.scrollTo({
                top: messageScrollElement.scrollHeight,
                behavior: 'auto'
            });
        }
    }

    function releaseInitialBottomLock() {
        initialBottomLock = false;
        if (initialBottomReleaseTimer) {
            clearTimeout(initialBottomReleaseTimer);
            initialBottomReleaseTimer = null;
        }
    }

    function runInitialBottomSequence() {
        if (!messageScrollElement) return;

        initialBottomLock = true;
        userPinnedToBottom = true;

        if (initialBottomReleaseTimer) {
            clearTimeout(initialBottomReleaseTimer);
        }

        [0, 40, 120, 260, 500, 900, 1400].forEach(function(delay) {
            setTimeout(function() {
                if (!initialBottomLock) return;

                requestAnimationFrame(function() {
                    setMessageScrollToBottom();
                });
            }, delay);
        });

        initialBottomReleaseTimer = setTimeout(function() {
            releaseInitialBottomLock();
        }, 1700);
    }

    function refreshMessageScroll(forceBottom) {
        if (!messageScrollElement) return;

        messageScrollElement.style.overflowY = 'auto';
        messageScrollElement.style.minHeight = '0';

        var shouldScroll = !!forceBottom || initialBottomLock || userPinnedToBottom;
        if (!shouldScroll) return;

        [0, 40, 120, 260, 500].forEach(function(delay) {
            setTimeout(function() {
                if (forceBottom || initialBottomLock || userPinnedToBottom) {
                    requestAnimationFrame(function() {
                        setMessageScrollToBottom();
                    });
                }
            }, delay);
        });
    }

    function bindReliableMessageScroll() {
        if (!messageScrollElement) return;

        $messageScroll.off('scroll.supportMessageScroll').on('scroll.supportMessageScroll', function() {
            userPinnedToBottom = isMessageScrollNearBottom(140);
        });

        $messageScroll
        .off('wheel.supportInitialBottom touchstart.supportInitialBottom pointerdown.supportInitialBottom')
        .on('wheel.supportInitialBottom touchstart.supportInitialBottom pointerdown.supportInitialBottom', function() {
            releaseInitialBottomLock();
        });

        $(window)
        .off('resize.supportMessageScroll')
        .on('resize.supportMessageScroll', function() {
            refreshMessageScroll(false);
        });

        if (window.ResizeObserver) {
            if (scrollResizeObserver) scrollResizeObserver.disconnect();

            scrollResizeObserver = new ResizeObserver(function() {
                refreshMessageScroll(initialBottomLock);
            });

            var firstContainer = document.getElementById('firstMessageContainer2');
            var messagesContainer = document.getElementById('messagesContainer2');
            if (firstContainer) scrollResizeObserver.observe(firstContainer);
            if (messagesContainer) scrollResizeObserver.observe(messagesContainer);
        } else if (window.MutationObserver) {
            if (scrollMutationObserver) scrollMutationObserver.disconnect();

            scrollMutationObserver = new MutationObserver(function() {
                refreshMessageScroll(initialBottomLock);
            });

            var messagesRoot = document.getElementById('messagesContainer2');
            if (messagesRoot) {
                scrollMutationObserver.observe(messagesRoot, {
                    childList: true,
                    subtree: true,
                    attributes: true
                });
            }
        }

        $messageScroll.off('load.supportMessageScroll', 'img').on('load.supportMessageScroll', 'img', function() {
            refreshMessageScroll(initialBottomLock);
        });

        runInitialBottomSequence();
    }

    function ensureFeather(cb) {
        if (window.feather && typeof feather.replace === 'function') {
            feather.replace();
            cb && cb();
            return;
        }
        var s = document.createElement('script');
        s.src = 'https://unpkg.com/feather-icons';
        s.onload = function() {
            if (window.feather) feather.replace();
            cb && cb();
        };
        document.head.appendChild(s);
    }

    function loadMessages(options) {
        options = options || {};

        if (options.forceScroll) {
            forceScrollAfterNextLoad = true;
            userPinnedToBottom = true;
        }

        if (isLoadingMessages) return;

        var shouldKeepAtBottom = forceScrollAfterNextLoad
        || !initialMessagesLoaded
        || isMessageScrollNearBottom(140);

        isLoadingMessages = true;

        $.ajax({
            url: '[% server:controller_url_supports_supports_nemessages_fetch %]',
            method: 'GET',
            data: {
                id: support_id,
                lastMessageId: lastMessageId
            },
            success: function(response) {
                var data;
                try {
                    data = (typeof response === 'string') ? JSON.parse(response) : response;
                } catch (e) {
                    return;
                }

                if (data.status == 'success') {
                    var isFirstSuccessfulLoad = !initialMessagesLoaded;

                    $('#supporttitle_[% server:value_request_id_secondary %]').html(data.supporttitle);
                    $('#categoryName_[% server:value_request_id_tertiary %]').html(data.categoryName);
                    $('#created_at_[% server:value_request_id_alternate %]').html(data.created_at);
                    $('#statusText_[% server:value_request_id_additional %]').html(data.statusText);
                    $('#closeButton_[% server:value_request_id_extended %]').html(data.closeButton);
                    $('#banButton_[% server:value_request_id_fallback %]').html(data.banButton);

                    updateDiscordRelayNotice(!!data.discordRelayPending, data.discordRelayPendingCount || 0);

                    if ($('#firstMessageContainer2').html().trim() == '') {
                        $('#firstMessageContainer2').html(data.firstMessageHtml || '');
                    }

                    if (data.messagesHtml && data.messagesHtml.trim() != '') {
                        var $temp    = $('<div>').html(data.messagesHtml);
                        var newMaxId = lastMessageId;

                        $temp.find('[data-message-id]').each(function() {
                            var $msg = $(this);
                            var mid  = $msg.data('message-id');

                            if (!mid && mid !== 0) return;
                            mid = String(mid);

                            var alreadyInDom =
                            $('#messagesContainer2 [data-message-id="' + mid + '"]').length > 0 ||
                            $('#firstMessageContainer2 [data-message-id="' + mid + '"]').length > 0;

                            if (alreadyInDom || knownMessageIds.has(mid)) {
                                knownMessageIds.add(mid);
                                return;
                            }

                            knownMessageIds.add(mid);
                            $('#messagesContainer2').append($msg);

                            var num = parseInt(mid, 10);
                            if (!isNaN(num) && num > newMaxId) {
                                newMaxId = num;
                            }
                        });

                        lastMessageId = newMaxId;
                    }

                    if (String(data.statusText).indexOf("%support_update_message%") !== -1) {
                        stopPresenceLoops();
                        $('#typingBarUser_[% server:value_request_id_final %]').html('');
                    } else {
                        setTimeout(attachTypingPing, 300);
                    }

                    registerExistingMessages();
                    initialMessagesLoaded = true;

                    var forceBottomNow = forceScrollAfterNextLoad || shouldKeepAtBottom;
                    forceScrollAfterNextLoad = false;
                    userPinnedToBottom = forceBottomNow ? true : userPinnedToBottom;

                    if (isFirstSuccessfulLoad) {
                        runInitialBottomSequence();
                    } else {
                        refreshMessageScroll(forceBottomNow);
                    }
                }
            },
            complete: function() {
                isLoadingMessages = false;
            }
        });
    }

    bindReliableMessageScroll();
    loadMessages({ forceScroll: true });
    setInterval(function() {
        loadMessages();
    }, 5000);

    function presenceBeacon(exitFlag) {
        $.ajax({
            url: '[% server:controller_url_supports_supports_presence_beacon %]',
            method: 'POST',
            data: {
                support_id: support_id,
                exit: exitFlag ? 1 : 0,
                force_agent: 1
            },
            cache: false
        });
    }

    function renderTypingAnimatedUser(rawHtml, avatarsHtml, avatarUrl) {
        var left = '';
        if (avatarsHtml && avatarsHtml.trim() !== '') {
            left = '<span class="typing-avatars">' + avatarsHtml + '</span>';
        } else if (avatarUrl) {
            left = '<span class="typing-avatars"><span class="typing-avatar"><img src="' + avatarUrl + '" alt=""></span></span>';
        } else {
            left = '<span class="ti-icon" aria-hidden="true"><i data-feather="edit-3"></i></span>';
        }
        return '' +
        '<div class="typing-indicator fade-in align-items-center">' +
        left +
        '<span class="ti-text align-items-center">' + rawHtml + '</span>' +
        '<span class="dots align-items-center"><span class="dot"></span><span class="dot"></span><span class="dot"></span></span>' +
        '</div>';
    }

    function showTypingBarUser(markup, avatarsHtml, avatarUrl) {
        var $wrap = $('#typingBarUser_[% server:value_request_id_current %]');
        if (!markup || markup.trim() === '') {
            hideTypingBarUser();
            return;
        }
        $wrap.stop(true, true).fadeOut(80, function() {
            $wrap.html(renderTypingAnimatedUser(markup, avatarsHtml, avatarUrl));
            ensureFeather(function() {
                $wrap.slideDown(120, function() {
                    refreshMessageScroll(false);
                });
            });
        });
    }

    function hideTypingBarUser() {
        $('#typingBarUser_[% server:value_request_id_next %]').stop(true, true).slideUp(120, function() {
            $(this).empty();
            refreshMessageScroll(false);
        });
    }

    function fetchPresence() {
        $.ajax({
            url: '[% server:controller_url_supports_supports_presence_fetch %]',
            method: 'GET',
            data: {
                support_id: support_id
            },
            success: function(res) {
                try {
                    var d = (typeof res === 'string') ? JSON.parse(res) : res;
                    if (d.status === 'success') {
                        if (typeof d.agentsHtml !== 'undefined') {
                            $('#activeAgents_[% server:value_request_id_previous %]').html(d.agentsHtml);
                        }
                        if (typeof d.usersHtml !== 'undefined') {
                            $('#activeUser_[% server:value_request_id_base %]').html(d.usersHtml);
                        }

                        var typingUserHtml    = (typeof d.typingUsersHtml !== 'undefined') ? d.typingUsersHtml : '';
                        var typingAvatarsHtml = (typeof d.typingUsersAvatarsHtml !== 'undefined') ? d.typingUsersAvatarsHtml : '';
                        var typingAvatarUrl   = '';
                        var typingUsersArr    = Array.isArray(d.typingUsers) ? d.typingUsers : [];

                        if (!typingAvatarsHtml && typingUsersArr.length > 0) {
                            var builtHtml = typingUsersArr.map(function(u) {
                                if (u && u.avatarHtml) return u.avatarHtml;
                                var uurl = (u && (u.avatar_url || u.avatar)) || '';
                                return uurl ? '<span class="typing-avatar"><img src="' + uurl + '" alt=""></span>' : '';
                            }).filter(Boolean).join('');
                            typingAvatarsHtml = builtHtml;
                        }
                        if (!typingAvatarUrl && typingUsersArr.length > 0) {
                            for (var i = 0; i < typingUsersArr.length; i++) {
                                var cand = typingUsersArr[i];
                                var url = (cand && (cand.avatar_url || cand.avatar)) || '';
                                if (url) {
                                    typingAvatarUrl = url;
                                    break;
                                }
                            }
                        }
                        if (typingUserHtml && typingUserHtml.trim() !== '') {
                            showTypingBarUser(typingUserHtml, typingAvatarsHtml, typingAvatarUrl);
                        } else {
                            hideTypingBarUser();
                        }
                    } else {
                        hideTypingBarUser();
                    }
                } catch (e) {
                    hideTypingBarUser();
                }
            },
            error: function() {
                hideTypingBarUser();
            }
        });
    }

    function startPresenceLoops() {
        presenceBeacon(false);
        clearInterval(presenceInterval);
        clearInterval(presenceFetchInterval);
        presenceInterval = setInterval(function() {
            presenceBeacon(false);
        }, 10000);
        presenceFetchInterval = setInterval(fetchPresence, 5000);
        fetchPresence();
    }

    function stopPresenceLoops() {
        clearInterval(presenceInterval);
        clearInterval(presenceFetchInterval);
        presenceInterval = null;
        presenceFetchInterval = null;
        presenceBeacon(true);
    }

    startPresenceLoops();
    $('body').on('click', '.drawer_supports_edit_close', function() {
        stopPresenceLoops();
    });
    window.addEventListener('beforeunload', function() {
        stopPresenceLoops();
    });

    function attachTypingPing() {
        var $el = $('#textareaMessage_[% server:value_request_id_detail %]');
        if (!$el.length) return;

        var ping = function() {
            $.post('[% server:controller_url_supports_supports_typing_ping %]', {
                support_id: support_id,
                force_agent: 1
            });
        };

        try {
            $el.off('.spTyping')
            .on('froalaEditor.keyup.spTyping froalaEditor.paste.after.spTyping froalaEditor.focus.spTyping keyup.spTyping input.spTyping',
            function() {
                if (typingDebounce) clearTimeout(typingDebounce);
                ping();
                typingDebounce = setTimeout(function() {}, 1500);
            });
        } catch (e) {
            $el.off('keyup.spTyping input.spTyping')
            .on('keyup.spTyping input.spTyping',
            function() {
                if (typingDebounce) clearTimeout(typingDebounce);
                ping();
                typingDebounce = setTimeout(function() {}, 1500);
            });
        }
    }

    $('#banButton_[% server:value_request_id_summary %]').click(function(e) {
        e.preventDefault();
        var formData  = new FormData($('#supportsEditForm')[0]);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton       = $(this);
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_banned_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable  = $('#sondestekler').DataTable();
                    var oTable2 = $('#sonpremiumdestekler').DataTable();
                    oTable.ajax.reload();
                    oTable2.ajax.reload();
                    loadMessages();
                    toastr.success(data.message);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

    $('#closeButton_[% server:value_request_id_display %]').click(function(e) {
        e.preventDefault();
        var formData  = new FormData($('#supportsEditForm')[0]);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton       = $(this);
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_close_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable  = $('#sondestekler').DataTable();
                    var oTable2 = $('#sonpremiumdestekler').DataTable();
                    oTable.ajax.reload();
                    oTable2.ajax.reload();
                    loadMessages();
                    toastr.success(data.message);
                    stopPresenceLoops();
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

    $('#supportsEditForm').submit(function(e) {
        e.preventDefault();
        var formData  = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton       = $(this).find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable  = $('#sondestekler').DataTable();
                    var oTable2 = $('#sonpremiumdestekler').DataTable();
                    oTable.ajax.reload();
                    oTable2.ajax.reload();
                    forceScrollAfterNextLoad = true;
                    userPinnedToBottom = true;
                    loadMessages({ forceScroll: true });

                    setTimeout(function() {
                        loadMessages({ forceScroll: true });
                    }, 250);

                    refreshMessageScroll(true);
                    toastr.success(data.message);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Supports/support_user_update.php@@*/
// [% bundle:runtime %]
(function initSupportDrawer() {
    function bindWheelContainment(drawerElement) {
        if (!drawerElement || drawerElement.dataset.znWheelContainment === '1') return;
        drawerElement.dataset.znWheelContainment = '1';
        drawerElement.addEventListener('wheel', function(event) {
            var scroller = event.target.closest('.support-messages-scroll');
            if (!scroller || !drawerElement.contains(scroller)) {
                event.preventDefault();
                event.stopPropagation();
                return;
            }

            var maxScroll = Math.max(0, scroller.scrollHeight - scroller.clientHeight);
            var atTop = scroller.scrollTop <= 0;
            var atBottom = scroller.scrollTop >= maxScroll - 1;
            if ((event.deltaY < 0 && atTop) || (event.deltaY > 0 && atBottom)) {
                event.preventDefault();
            }
            event.stopPropagation();
        }, { passive: false });
    }

    function openDrawer() {
        var drawerElement = document.querySelector("#drawer_supports_edit");
        if (!drawerElement || !window.KTDrawer) return false;

        KTDrawer.createInstances();
        var drawer = KTDrawer.getInstance(drawerElement);
        if (!drawer) return false;

        bindWheelContainment(drawerElement);
        drawer.show();
        return true;
    }

    if (!openDrawer()) {
        setTimeout(openDrawer, 50);
    }
})();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var support_id       = [% server:value_request_id %];
    var lastMessageId    = 0;
    var relayNoticeId    = '#discordRelayNotice_[% server:value_request_id_primary %]';
    var presenceInterval = null;
    var presenceFetchInterval = null;
    var typingDebounce   = null;
    var isProcessing     = false;

    function setSupportButtonLoading($button, loading, text) {
        if (!$button || !$button.length) return;

        if (loading) {
            if (typeof $button.data('supportOriginalHtml') === 'undefined') {
                $button.data('supportOriginalHtml', $button.html());
            }

            $button
            .prop('disabled', true)
            .attr('aria-busy', 'true')
            .addClass('disabled');

            $button.html(
            '<span class="support-button-loading">' +
            '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>' +
            '<span>' + (text || '%loading%') + '</span>' +
            '</span>'
            );
            return;
        }

        var original = $button.data('supportOriginalHtml');

        if (typeof original !== 'undefined') {
            $button.html(original);
        }

        $button
        .prop('disabled', false)
        .removeAttr('aria-busy')
        .removeClass('disabled');
    }

    function getSupportActionButton($source) {
        if (!$source || !$source.length) return $source;

        if ($source.is('button, input[type="submit"], a.btn')) {
            return $source;
        }

        var $inner = $source.find('button, a.btn, input[type="submit"]').first();
        return $inner.length ? $inner : $source;
    }

    var knownMessageIds  = new Set();
    var isLoadingMessages = false;
    var forceScrollAfterNextLoad = false;
    var initialMessagesLoaded = false;
    var userPinnedToBottom = true;
    var scrollResizeObserver = null;
    var scrollMutationObserver = null;
    var initialBottomLock = true;
    var initialBottomReleaseTimer = null;
    var $messageScroll = $('#zonely_drawer_chat_messenger_body');
    var messageScrollElement = $messageScroll.get(0);

    function registerExistingMessages() {
        $('#firstMessageContainer2 [data-message-id], #messagesContainer2 [data-message-id]').each(function() {
            var mid = $(this).data('message-id');
            if (mid || mid === 0) {
                knownMessageIds.add(String(mid));
                var num = parseInt(mid, 10);
                if (!isNaN(num) && num > lastMessageId) {
                    lastMessageId = num;
                }
            }
        });
    }
    registerExistingMessages();

    function updateDiscordRelayNotice(pending, count) {
        return;
    }

    function isMessageScrollNearBottom(tolerance) {
        if (!messageScrollElement) return true;

        tolerance = typeof tolerance === 'number' ? tolerance : 140;
        var remaining = messageScrollElement.scrollHeight
        - messageScrollElement.scrollTop
        - messageScrollElement.clientHeight;

        return remaining <= tolerance;
    }

    function setMessageScrollToBottom() {
        if (!messageScrollElement) return;

        messageScrollElement.scrollTop = messageScrollElement.scrollHeight;
        if (typeof messageScrollElement.scrollTo === 'function') {
            messageScrollElement.scrollTo({
                top: messageScrollElement.scrollHeight,
                behavior: 'auto'
            });
        }
    }

    function releaseInitialBottomLock() {
        initialBottomLock = false;
        if (initialBottomReleaseTimer) {
            clearTimeout(initialBottomReleaseTimer);
            initialBottomReleaseTimer = null;
        }
    }

    function runInitialBottomSequence() {
        if (!messageScrollElement) return;

        initialBottomLock = true;
        userPinnedToBottom = true;

        if (initialBottomReleaseTimer) {
            clearTimeout(initialBottomReleaseTimer);
        }

        [0, 40, 120, 260, 500, 900, 1400].forEach(function(delay) {
            setTimeout(function() {
                if (!initialBottomLock) return;

                requestAnimationFrame(function() {
                    setMessageScrollToBottom();
                });
            }, delay);
        });

        initialBottomReleaseTimer = setTimeout(function() {
            releaseInitialBottomLock();
        }, 1700);
    }

    function refreshMessageScroll(forceBottom) {
        if (!messageScrollElement) return;

        messageScrollElement.style.overflowY = 'auto';
        messageScrollElement.style.minHeight = '0';

        var shouldScroll = !!forceBottom || initialBottomLock || userPinnedToBottom;
        if (!shouldScroll) return;

        [0, 40, 120, 260, 500].forEach(function(delay) {
            setTimeout(function() {
                if (forceBottom || initialBottomLock || userPinnedToBottom) {
                    requestAnimationFrame(function() {
                        setMessageScrollToBottom();
                    });
                }
            }, delay);
        });
    }

    function bindReliableMessageScroll() {
        if (!messageScrollElement) return;

        $messageScroll.off('scroll.supportMessageScroll').on('scroll.supportMessageScroll', function() {
            userPinnedToBottom = isMessageScrollNearBottom(140);
        });

        $messageScroll
        .off('wheel.supportInitialBottom touchstart.supportInitialBottom pointerdown.supportInitialBottom')
        .on('wheel.supportInitialBottom touchstart.supportInitialBottom pointerdown.supportInitialBottom', function() {
            releaseInitialBottomLock();
        });

        $(window)
        .off('resize.supportMessageScroll')
        .on('resize.supportMessageScroll', function() {
            refreshMessageScroll(false);
        });

        if (window.ResizeObserver) {
            if (scrollResizeObserver) scrollResizeObserver.disconnect();

            scrollResizeObserver = new ResizeObserver(function() {
                refreshMessageScroll(initialBottomLock);
            });

            var firstContainer = document.getElementById('firstMessageContainer2');
            var messagesContainer = document.getElementById('messagesContainer2');
            if (firstContainer) scrollResizeObserver.observe(firstContainer);
            if (messagesContainer) scrollResizeObserver.observe(messagesContainer);
        } else if (window.MutationObserver) {
            if (scrollMutationObserver) scrollMutationObserver.disconnect();

            scrollMutationObserver = new MutationObserver(function() {
                refreshMessageScroll(initialBottomLock);
            });

            var messagesRoot = document.getElementById('messagesContainer2');
            if (messagesRoot) {
                scrollMutationObserver.observe(messagesRoot, {
                    childList: true,
                    subtree: true,
                    attributes: true
                });
            }
        }

        $messageScroll.off('load.supportMessageScroll', 'img').on('load.supportMessageScroll', 'img', function() {
            refreshMessageScroll(initialBottomLock);
        });

        runInitialBottomSequence();
    }

    function ensureFeather(cb) {
        if (window.feather && typeof feather.replace === 'function') {
            feather.replace();
            cb && cb();
            return;
        }
        var s = document.createElement('script');
        s.src = 'https://unpkg.com/feather-icons';
        s.onload = function() {
            if (window.feather) feather.replace();
            cb && cb();
        };
        document.head.appendChild(s);
    }

    function loadMessages(options) {
        options = options || {};

        if (options.forceScroll) {
            forceScrollAfterNextLoad = true;
            userPinnedToBottom = true;
        }

        if (isLoadingMessages) return;

        var shouldKeepAtBottom = forceScrollAfterNextLoad
        || !initialMessagesLoaded
        || isMessageScrollNearBottom(140);

        isLoadingMessages = true;

        $.ajax({
            url: '[% server:controller_url_supports_supports_nemessages_fetch %]',
            method: 'GET',
            data: {
                id: support_id,
                lastMessageId: lastMessageId
            },
            success: function(response) {
                var data;
                try {
                    data = (typeof response === 'string') ? JSON.parse(response) : response;
                } catch (e) {
                    return;
                }

                if (data.status == 'success') {
                    var isFirstSuccessfulLoad = !initialMessagesLoaded;

                    $('#supporttitle_[% server:value_request_id_secondary %]').html(data.supporttitle);
                    $('#categoryName_[% server:value_request_id_tertiary %]').html(data.categoryName);
                    $('#created_at_[% server:value_request_id_alternate %]').html(data.created_at);
                    $('#statusText_[% server:value_request_id_additional %]').html(data.statusText);
                    $('#closeButton_[% server:value_request_id_extended %]').html(data.closeButton);
                    $('#banButton_[% server:value_request_id_fallback %]').html(data.banButton);

                    updateDiscordRelayNotice(!!data.discordRelayPending, data.discordRelayPendingCount || 0);

                    if ($('#firstMessageContainer2').html().trim() == '') {
                        $('#firstMessageContainer2').html(data.firstMessageHtml || '');
                    }

                    if (data.messagesHtml && data.messagesHtml.trim() != '') {
                        var $temp    = $('<div>').html(data.messagesHtml);
                        var newMaxId = lastMessageId;

                        $temp.find('[data-message-id]').each(function() {
                            var $msg = $(this);
                            var mid  = $msg.data('message-id');

                            if (!mid && mid !== 0) return;
                            mid = String(mid);

                            var alreadyInDom =
                            $('#messagesContainer2 [data-message-id="' + mid + '"]').length > 0 ||
                            $('#firstMessageContainer2 [data-message-id="' + mid + '"]').length > 0;

                            if (alreadyInDom || knownMessageIds.has(mid)) {
                                knownMessageIds.add(mid);
                                return;
                            }

                            knownMessageIds.add(mid);
                            $('#messagesContainer2').append($msg);

                            var num = parseInt(mid, 10);
                            if (!isNaN(num) && num > newMaxId) {
                                newMaxId = num;
                            }
                        });

                        lastMessageId = newMaxId;
                    }

                    if (String(data.statusText).indexOf("%support_update_message%") !== -1) {
                        stopPresenceLoops();
                        $('#typingBarUser_[% server:value_request_id_final %]').html('');
                    } else {
                        setTimeout(attachTypingPing, 300);
                    }

                    registerExistingMessages();
                    initialMessagesLoaded = true;

                    var forceBottomNow = forceScrollAfterNextLoad || shouldKeepAtBottom;
                    forceScrollAfterNextLoad = false;
                    userPinnedToBottom = forceBottomNow ? true : userPinnedToBottom;

                    if (isFirstSuccessfulLoad) {
                        runInitialBottomSequence();
                    } else {
                        refreshMessageScroll(forceBottomNow);
                    }
                }
            },
            complete: function() {
                isLoadingMessages = false;
            }
        });
    }

    bindReliableMessageScroll();
    loadMessages({ forceScroll: true });
    setInterval(function() {
        loadMessages();
    }, 5000);

    function presenceBeacon(exitFlag) {
        $.ajax({
            url: '[% server:controller_url_supports_supports_presence_beacon %]',
            method: 'POST',
            data: {
                support_id: support_id,
                exit: exitFlag ? 1 : 0,
                force_agent: 1
            },
            cache: false
        });
    }

    function renderTypingAnimatedUser(rawHtml, avatarsHtml, avatarUrl) {
        var left = '';
        if (avatarsHtml && avatarsHtml.trim() !== '') {
            left = '<span class="typing-avatars">' + avatarsHtml + '</span>';
        } else if (avatarUrl) {
            left = '<span class="typing-avatars"><span class="typing-avatar"><img src="' + avatarUrl + '" alt=""></span></span>';
        } else {
            left = '<span class="ti-icon" aria-hidden="true"><i data-feather="edit-3"></i></span>';
        }
        return '' +
        '<div class="typing-indicator fade-in align-items-center">' +
        left +
        '<span class="ti-text align-items-center">' + rawHtml + '</span>' +
        '<span class="dots align-items-center"><span class="dot"></span><span class="dot"></span><span class="dot"></span></span>' +
        '</div>';
    }

    function showTypingBarUser(markup, avatarsHtml, avatarUrl) {
        var $wrap = $('#typingBarUser_[% server:value_request_id_current %]');
        if (!markup || markup.trim() === '') {
            hideTypingBarUser();
            return;
        }
        $wrap.stop(true, true).fadeOut(80, function() {
            $wrap.html(renderTypingAnimatedUser(markup, avatarsHtml, avatarUrl));
            ensureFeather(function() {
                $wrap.slideDown(120, function() {
                    refreshMessageScroll(false);
                });
            });
        });
    }

    function hideTypingBarUser() {
        $('#typingBarUser_[% server:value_request_id_next %]').stop(true, true).slideUp(120, function() {
            $(this).empty();
            refreshMessageScroll(false);
        });
    }

    function fetchPresence() {
        $.ajax({
            url: '[% server:controller_url_supports_supports_presence_fetch %]',
            method: 'GET',
            data: {
                support_id: support_id
            },
            success: function(res) {
                try {
                    var d = (typeof res === 'string') ? JSON.parse(res) : res;
                    if (d.status === 'success') {
                        if (typeof d.agentsHtml !== 'undefined') {
                            $('#activeAgents_[% server:value_request_id_previous %]').html(d.agentsHtml);
                        }
                        if (typeof d.usersHtml !== 'undefined') {
                            $('#activeUser_[% server:value_request_id_base %]').html(d.usersHtml);
                        }

                        var typingUserHtml    = (typeof d.typingUsersHtml !== 'undefined') ? d.typingUsersHtml : '';
                        var typingAvatarsHtml = (typeof d.typingUsersAvatarsHtml !== 'undefined') ? d.typingUsersAvatarsHtml : '';
                        var typingAvatarUrl   = '';
                        var typingUsersArr    = Array.isArray(d.typingUsers) ? d.typingUsers : [];

                        if (!typingAvatarsHtml && typingUsersArr.length > 0) {
                            var builtHtml = typingUsersArr.map(function(u) {
                                if (u && u.avatarHtml) return u.avatarHtml;
                                var uurl = (u && (u.avatar_url || u.avatar)) || '';
                                return uurl ? '<span class="typing-avatar"><img src="' + uurl + '" alt=""></span>' : '';
                            }).filter(Boolean).join('');
                            typingAvatarsHtml = builtHtml;
                        }
                        if (!typingAvatarUrl && typingUsersArr.length > 0) {
                            for (var i = 0; i < typingUsersArr.length; i++) {
                                var cand = typingUsersArr[i];
                                var url = (cand && (cand.avatar_url || cand.avatar)) || '';
                                if (url) {
                                    typingAvatarUrl = url;
                                    break;
                                }
                            }
                        }
                        if (typingUserHtml && typingUserHtml.trim() !== '') {
                            showTypingBarUser(typingUserHtml, typingAvatarsHtml, typingAvatarUrl);
                        } else {
                            hideTypingBarUser();
                        }
                    } else {
                        hideTypingBarUser();
                    }
                } catch (e) {
                    hideTypingBarUser();
                }
            },
            error: function() {
                hideTypingBarUser();
            }
        });
    }

    function startPresenceLoops() {
        presenceBeacon(false);
        clearInterval(presenceInterval);
        clearInterval(presenceFetchInterval);
        presenceInterval = setInterval(function() {
            presenceBeacon(false);
        }, 10000);
        presenceFetchInterval = setInterval(fetchPresence, 5000);
        fetchPresence();
    }

    function stopPresenceLoops() {
        clearInterval(presenceInterval);
        clearInterval(presenceFetchInterval);
        presenceInterval = null;
        presenceFetchInterval = null;
        presenceBeacon(true);
    }

    startPresenceLoops();
    $('body').on('click', '.drawer_supports_edit_close', function() {
        stopPresenceLoops();
    });
    window.addEventListener('beforeunload', function() {
        stopPresenceLoops();
    });

    function attachTypingPing() {
        var $el = $('#textareaMessage_[% server:value_request_id_detail %]');
        if (!$el.length) return;

        var ping = function() {
            $.post('[% server:controller_url_supports_supports_typing_ping %]', {
                support_id: support_id,
                force_agent: 1
            });
        };

        try {
            $el.off('.spTyping')
            .on('froalaEditor.keyup.spTyping froalaEditor.paste.after.spTyping froalaEditor.focus.spTyping keyup.spTyping input.spTyping',
            function() {
                if (typingDebounce) clearTimeout(typingDebounce);
                ping();
                typingDebounce = setTimeout(function() {}, 1500);
            });
        } catch (e) {
            $el.off('keyup.spTyping input.spTyping')
            .on('keyup.spTyping input.spTyping',
            function() {
                if (typingDebounce) clearTimeout(typingDebounce);
                ping();
                typingDebounce = setTimeout(function() {}, 1500);
            });
        }
    }

    $('#banButton_[% server:value_request_id_summary %]').click(function(e) {
        e.preventDefault();
        var formData  = new FormData($('#supportsEditForm')[0]);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton = getSupportActionButton($(this));
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        setSupportButtonLoading(submitButton, true, '%loading%');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_banned_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    setSupportButtonLoading(submitButton, false);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable  = $('#sondestekler').DataTable();
                    var oTable2 = $('#sonpremiumdestekler').DataTable();
                    oTable.ajax.reload();
                    oTable2.ajax.reload();
                    loadMessages();
                    toastr.success(data.message);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    setSupportButtonLoading(submitButton, false);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

    $('#closeButton_[% server:value_request_id_display %]').click(function(e) {
        e.preventDefault();
        var formData  = new FormData($('#supportsEditForm')[0]);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton = getSupportActionButton($(this));
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        setSupportButtonLoading(submitButton, true, '%loading%');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_close_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    setSupportButtonLoading(submitButton, false);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable  = $('#sondestekler').DataTable();
                    var oTable2 = $('#sonpremiumdestekler').DataTable();
                    oTable.ajax.reload();
                    oTable2.ajax.reload();
                    loadMessages();
                    toastr.success(data.message);
                    stopPresenceLoops();
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    setSupportButtonLoading(submitButton, false);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

    $('#supportsEditForm').submit(function(e) {
        e.preventDefault();
        var formData  = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton = $(this).find('button[type="submit"], input[type="submit"]').first();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        setSupportButtonLoading(submitButton, true, '%sending%');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    setSupportButtonLoading(submitButton, false);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable  = $('#sondestekler').DataTable();
                    var oTable2 = $('#sonpremiumdestekler').DataTable();
                    oTable.ajax.reload();
                    oTable2.ajax.reload();
                    forceScrollAfterNextLoad = true;
                    userPinnedToBottom = true;
                    loadMessages({ forceScroll: true });

                    setTimeout(function() {
                        loadMessages({ forceScroll: true });
                    }, 250);

                    refreshMessageScroll(true);
                    toastr.success(data.message);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    setSupportButtonLoading(submitButton, false);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Updates/product_update_view.php@@*/
// [% bundle:open_modal %]
$('#updates_edit').modal('show');
// [% endbundle %]

// [% bundle:runtime %]
function downloadFile() {
    var downloadUrl = "[% server:value_gremory_products_indirme_link %]";
    var a = document.createElement('a');
    a.href = downloadUrl;
    a.download = '';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var oTable = $('#songuncellemeler').DataTable();
    var isProcessing = false;
    $('#updatesEditForm').submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        var submitButton = $(this).find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        $.ajax({
            url: '[% server:controller_url_downloads_downloads_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                if (data.status == 'success') {
                    var oTable = $('#songuncellemeler').DataTable();
                    oTable.ajax.reload();
                    toastr.success(data.message);
                    $('#updates-download-container').html(data.content);
                    $('#updates_edit').modal('hide');
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Updates/product_updates_list.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_updates_list");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:data_table %]
$(document).ready(function() {
    var oTable = $('#songuncellemeler').DataTable({
        "processing": true,
        "serverSide": true,
        "responsive": false,
        "scrollX": false,
        "autoWidth": false,
        "ajax": {
            "url": "[% server:controller_url_updates_updates_product_list_controller %]",
            "type": "GET",
            "data": function(d) {
                d.start = d.start || 0;
                d.length = d.length || 10;
                d.search = $('#songuncellemeler_arama').val();
                d.productid = "[% server:value_labellastedbuys_id %]";
            },
            "dataSrc": function(json) {
                return json.data;
            }
        },
        "columns": [{
            "data": "%avatar_lowercase%",
            "render": function(data, type, row) {
                return '<div class="symbol symbol-50px align-middle avatar-stack">'
                +   '<img data-src="' + data + '" class="avatar-img lozad" alt="">'
                +   (row.frameExecutor || '')
                +   '<span class="symbol-badge badge badge-circle bg-dark top-100 start-100">' + row.id + '</span>'
                + '</div>';
            }
        },
        {
            "data": "profile_link",
            "render": function(data, type, row) {
                return '<div class="d-flex align-items-center align-middle"><span data-zonely-menu-trigger="click" data-zonely-menu-placement="bottom-end" data-user-id="' + row.userid + '" class="user-span text-dark text-hover-primary">' + data + '</span></div>';
            }
        },
        {
            "data": "product"
        },
        {
            "data": "downloads",
            "render": function(data, type, row) {
                return '<div class="d-flex align-items-center align-middle gap-3"><i class="fa fa-file"></i>' + data + '</div>';
            }
        },
        {
            "data": "created_at"
        },
        {
            "data": null,
            "render": function(data, type, row) {
                return '<a class="btn btn-icon btn-bg-light btn-color-muted btn-active-color-primary btn-sm mx-3 edit-updates" data-id="' + row.updateID + '"><span class="svg-icon svg-icon-muted svg-icon-2hx">%icon:auction_servers_edit%</span></a>';
            }
        }
        ],
        "paging": true,
        "pageLength": 10,
        "info": true,
        "searching": true,
    });
    $('#songuncellemeler tbody').on('click', '.edit-updates', function() {
        var updatesId = $(this).data('id');
        loadUpdatesData(updatesId);
    });

    function loadUpdatesData(updatesId) {
        $.ajax({
            url: '%endpoint:product_update_view%',
            type: 'GET',
            data: {
                id: updatesId
            },
            success: function(response) {
                $('#updates-content-container').html(response);
            },
            error: function(xhr, status, error) {
                toastr.error('%error_occurred_retry%');
            }
        });
    }
    var isReordered = false;
    let searchTimeout;
    oTable.on('draw', function() {
        const lozadImages = document.querySelectorAll('.lozad');
        const observer = lozad(lozadImages, {
            loaded: function(el) {}
        });
        observer.observe();
    });
    $('#songuncellemeler_arama').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            oTable.search(this.value).draw();
        }, 10);
    });
});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Users/user_chat_message_report.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_messages_report");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var isProcessing = false;
    $('#messagesReportForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        $.ajax({
            url: '[% server:controller_url_users_users_messages_report_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (data.status == 'success') {
                    toastr.success(data.message);
                    KTDrawer.createInstances();
                    var drawerElement = document.querySelector("#drawer_messages_report");
                    var drawer = KTDrawer.getInstance(drawerElement);
                    drawer.hide();
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/Users/user_chat_messages_update.php@@*/
// [% bundle:runtime %]
KTDrawer.createInstances();
var drawerElement = document.querySelector("#drawer_messages_update");
var drawer = KTDrawer.getInstance(drawerElement);
drawer.show();
// [% endbundle %]

// [% bundle:form_submit %]
$(document).ready(function() {
    var $options = {
        language: (window.ZonelyI18n?.editorLanguage?.()??String.fromCharCode(116,114)),
        theme: "dark",
        heightMin: 150,
        heightMax: 300,
        toolbarSticky: false,
        toolbarButtons: ['paragraphFormat', 'fontFamily', 'fontSize', 'color', 'bold', 'italic', 'underline', 'strikeThrough', '|', 'align', 'formatOL', 'formatUL', 'quote', 'insertLink', 'insertImage', 'insertVideo', 'embedly', 'insertTable', '|', 'emoticons', 'insertHR', 'clearFormatting', 'spellChecker', 'help', 'html', '|', 'undo', 'redo'],
        placeholderText: "%enter_content%",
        imageUploadURL: '%endpoint:froala_editor%?target=image&action=upload'
    };
    var updatedContent = $('#textareaContents2_[% server:value_request_id %]').froalaEditor($options);
    var isProcessing = false;
    $('#messagesEditForm').submit(function(e) {
        e.preventDefault();
        var form = $(this);
        var submitButton = form.find('button[type="submit"], input[type="submit"]');
        var originalButtonText = submitButton.html();
        if (isProcessing) {
            toastr.warning('%wait_before_using_again%');
            return;
        }
        isProcessing = true;
        submitButton.html('<div class="d-flex align-items-center gap-2"><span class="spinner-border text-info fs-2" style="width: 1.5rem; height: 1.5rem;"></span> %loading_detail%.</div>');
        NProgress.start();
        var formData = new FormData(this);
        var csrfToken = $('input[name="csrf_token"]').val();
        formData.append('csrf_token', csrfToken);
        $.ajax({
            url: '[% server:controller_url_users_users_messages_update_controller %]',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                var data = JSON.parse(response);
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);

                if (data.status == 'success') {
                    toastr.success(data.message);
                    KTDrawer.createInstances();
                    var drawerElement = document.querySelector("#drawer_messages_update");
                    var drawer = KTDrawer.getInstance(drawerElement);
                    drawer.hide();
                    loadPage(window.location.pathname);
                } else {
                    toastr.error(data.message);
                }
            },
            error: function() {
                setTimeout(function() {
                    submitButton.html(originalButtonText);
                    isProcessing = false;
                    NProgress.done();
                }, 500);
                toastr.error('%error_occurred_retry%');
            }
        });
    });

});
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
/*@@ZONELY_ASSET:Scripts/runtime-client.php@@*/
// [% bundle:runtime %]
(function (window) {
    if (window.ZonelyScript && typeof window.ZonelyScript.value === 'function') return;
    window.ZonelyScriptData = window.ZonelyScriptData || {};
    window.ZonelyScript = {
        value: function (group, key, fallback) {
            var data = window.ZonelyScriptData && window.ZonelyScriptData[group];
            if (!data || !Object.prototype.hasOwnProperty.call(data, key)) {
                return arguments.length >= 3 ? fallback : null;
            }
            return data[key];
        }
    };
})(window);
// [% endbundle %]
/*@@END_ZONELY_ASSET@@*/
