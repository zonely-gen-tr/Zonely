    function supportReplyResponse(response) {
        if (response && typeof response === 'object') return response;
        try { return JSON.parse(String(response || '')); }
        catch (_) { return { status: 'error', message: '%error_occurred_retry%' }; }
    }

    function supportReplyFormData(form) {
        var data = new FormData(form);
        var field = form.querySelector('textarea[name="message"]');
        var editor = field && $(field).data('froala.editor');
        if (field) data.set('message', editor && editor.html ? editor.html.get() : field.value);
        var token = form.querySelector('[name="csrf-token"], [name="csrf_token"]');
        if (token && token.value) { data.set('csrf-token', token.value); data.set('csrf_token', token.value); }
        if (data.has('id')) data.set('id', String(data.get('id')).trim());
        return data;
    }

    function supportReplyReloadLists() {
        if (!$.fn.dataTable || typeof $.fn.dataTable.isDataTable !== 'function') return;
        ['#supportsTable', '#latest_supports', '#sondestekler', '#sonpremiumdestekler'].forEach(function(selector) {
            var table = document.querySelector(selector);
            if (table && $.fn.dataTable.isDataTable(table)) {
                var api = $(table).DataTable();
                if (api && api.ajax) api.ajax.reload(null, false);
            }
        });
    }

    function supportReplyShowClosed() {
        supportRoot.dataset.supportClosed = '1';
        $(supportRoot).find('.support-compose-editor, button[type="submit"], input[type="submit"], [id^="closeButton_"], [id^="banButton_"]')
            .prop('hidden', true);
    }

    var $supportForm = $(supportRoot).closest('form');
    $supportForm.off('click.zonelySupportClose', '[id^="closeButton_"] button').on(
        'click.zonelySupportClose', '[id^="closeButton_"] button', function(event) {
            event.preventDefault();
            if (isProcessing || supportRoot.dataset.supportClosed === '1') return;
            var button = $(this);
            var data = supportReplyFormData(this.form);
            data.delete('message');
            isProcessing = true;
            button.prop('disabled', true).attr('aria-busy', 'true');
            $.ajax({
                url: '[% server:controller_url_supports_supports_close_controller %]',
                type: 'POST', data: data, dataType: 'json', processData: false, contentType: false, timeout: 20000,
                success: function(result) {
                    if (result.status !== 'success') {
                        toastr.error(result.message || '%error_occurred_retry%');
                        return;
                    }
                    supportReplyShowClosed();
                    loadMessages({ forceScroll: true });
                    toastr.success(result.message || '%successful%');
                    supportReplyReloadLists();
                },
                error: function(xhr) {
                    var result = supportReplyResponse(xhr.responseJSON || xhr.responseText);
                    toastr.error(result.message || '%error_occurred_retry%');
                },
                complete: function() {
                    isProcessing = false;
                    button.prop('disabled', false).removeAttr('aria-busy');
                }
            });
        }
    );

    $supportForm.off('submit.zonelySupportReply').on('submit.zonelySupportReply', function(event) {
        event.preventDefault();
        if (isProcessing || supportRoot.dataset.supportClosed === '1') return;
        var form = this;
        var data = supportReplyFormData(form);
        var button = $(form).find('button[type="submit"], input[type="submit"]').first();
        var original = button.is('input') ? button.val() : button.html();
        var finished = false;
        function finish() {
            if (finished) return;
            finished = true;
            isProcessing = false;
            button.prop('disabled', false).removeAttr('aria-busy').removeClass('disabled');
            if (button.is('input')) button.val(original); else button.html(original);
            if (window.NProgress) NProgress.done();
        }
        isProcessing = true;
        button.prop('disabled', true).attr('aria-busy', 'true');
        if (button.is('input')) button.val('%sending%'); else button.text('%sending%');
        if (window.NProgress) NProgress.start();
        $.ajax({
            url: '[% server:controller_url_supports_supports_update_controller %]',
            type: 'POST', data: data, dataType: 'json', processData: false, contentType: false, timeout: 20000,
            success: function(response) {
                finish();
                var result = supportReplyResponse(response);
                if (result.status !== 'success' && result.success !== true) { toastr.error(result.message || '%error_occurred_retry%'); return; }
                var field = form.querySelector('textarea[name="message"]');
                var editor = field && $(field).data('froala.editor');
                if (editor && editor.html) editor.html.set('');
                if (field) field.value = '';
                supportReplyReloadLists();
                forceScrollAfterNextLoad = true;
                userPinnedToBottom = true;
                loadMessages({ forceScroll: true });
                toastr.success(result.message || '%successful%');
            },
            error: function(xhr, status) {
                finish();
                if (status === 'abort') return;
                var result = supportReplyResponse(xhr.responseJSON || xhr.responseText);
                toastr.error(result.message || '%error_occurred_retry%');
            },
            complete: finish
        });
    });
