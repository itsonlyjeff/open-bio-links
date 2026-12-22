(function ($) {
    var activeIconItem = null;

    function reindexLinks() {
        $('#obl-link-list .obl-link-item').each(function (index) {
            $(this).find('[name]').each(function () {
                var name = $(this).attr('name');
                if (!name) {
                    return;
                }
                $(this).attr('name', name.replace(/obl_links\[\d+]/, 'obl_links[' + index + ']'));
            });
        });
    }

    function iconMarkup(icon) {
        if (!icon || icon === 'none') {
            return '<span class="obl-icon-button__placeholder">+</span>';
        }
        if (oblAdmin.icons[icon]) {
            return oblAdmin.icons[icon].svg;
        }
        return $('<span>').text(icon).html();
    }

    function setItemIcon($item, icon, manual) {
        $item.find('.obl-icon-input').val(icon || '');
        $item.find('.obl-icon-button').html(iconMarkup(icon));
        $item.attr('data-icon-manual', manual ? '1' : '0');
    }

    function detectSocialIcon(url) {
        var value = String(url || '').trim().toLowerCase();
        if (!value) {
            return '';
        }
        if (value.indexOf('mailto:') === 0) {
            return 'email';
        }
        if (value.indexOf('tel:') === 0) {
            return 'phone';
        }

        var host = '';
        try {
            host = new URL(value.indexOf('://') === -1 ? 'https://' + value : value).hostname;
        } catch (error) {
            return '';
        }

        host = host.replace(/^www\./, '');
        if (oblAdmin.socialHosts[host]) {
            return oblAdmin.socialHosts[host];
        }

        var match = '';
        Object.keys(oblAdmin.socialHosts).forEach(function (domain) {
            if (host === domain || host.slice(-(domain.length + 1)) === '.' + domain) {
                match = oblAdmin.socialHosts[domain];
            }
        });

        return match;
    }

    function maybeDetectIcon($item) {
        if ($item.attr('data-icon-manual') === '1') {
            return;
        }
        var detected = detectSocialIcon($item.find('.obl-link-url').val());
        if (detected) {
            setItemIcon($item, detected, false);
        }
    }

    function fillPicker() {
        var $picker = $('#obl-icon-picker');
        if (!$picker.length || $picker.data('ready')) {
            return;
        }

        Object.keys(oblAdmin.icons).forEach(function (key) {
            var icon = oblAdmin.icons[key];
            var $button = $('<button type="button" class="obl-icon-picker__item"></button>');
            $button.attr('data-icon', key);
            $button.attr('title', icon.label);
            $button.html(icon.svg + '<span>' + icon.label + '</span>');
            $picker.find('[data-group="' + icon.group + '"]').append($button);
        });

        $picker.data('ready', true);
    }

    function openPicker($item) {
        fillPicker();
        activeIconItem = $item;
        $('#obl-icon-picker').prop('hidden', false);
    }

    function closePicker() {
        $('#obl-icon-picker').prop('hidden', true);
        activeIconItem = null;
    }

    function bindLinkList() {
        var $list = $('#obl-link-list');
        if (!$list.length) {
            return;
        }

        $list.sortable({
            handle: '.obl-link-item__handle',
            update: reindexLinks
        });

        $list.find('.obl-link-item').each(function () {
            var $item = $(this);
            var icon = $item.find('.obl-icon-input').val();
            var detected = detectSocialIcon($item.find('.obl-link-url').val());
            if (icon && icon !== detected) {
                $item.attr('data-icon-manual', '1');
            }
        });

        $('#obl-add-link').on('click', function () {
            var template = document.getElementById('obl-link-template');
            if (!template) {
                return;
            }

            var node = template.content.firstElementChild.cloneNode(true);
            var index = $list.children().length;
            $(node).find('[data-name]').each(function () {
                var field = $(this).data('name');
                $(this).attr('name', 'obl_links[' + index + '][' + field + ']');
                $(this).removeAttr('data-name');
            });
            $list.append(node);
        });

        $list.on('click', '.obl-link-item__remove', function () {
            $(this).closest('.obl-link-item').remove();
            reindexLinks();
        });

        $list.on('click', '.obl-icon-button', function () {
            openPicker($(this).closest('.obl-link-item'));
        });

        $list.on('click', '.obl-thumb-button', function () {
            openThumbnailPicker($(this).closest('.obl-link-item'));
        });

        $list.on('click', '.obl-thumb-clear', function () {
            var $item = $(this).closest('.obl-link-item');
            $item.find('.obl-thumb-input').val('0');
            $item.find('.obl-thumb-button').html('<span class="obl-icon-button__placeholder">+</span>');
            $(this).prop('hidden', true);
        });

        $list.on('input change', '.obl-link-url', function () {
            maybeDetectIcon($(this).closest('.obl-link-item'));
        });

        $list.on('change', '.obl-link-featured', function () {
            if (!this.checked) {
                return;
            }
            $list.find('.obl-link-featured').not(this).prop('checked', false);
        });
    }

    function bindIconPicker() {
        var $picker = $('#obl-icon-picker');
        if (!$picker.length) {
            return;
        }

        $picker.on('click', function (event) {
            if (event.target === this) {
                closePicker();
            }
        });

        $picker.on('click', '.obl-icon-picker__close', closePicker);

        $picker.on('click', '.obl-icon-picker__item', function () {
            if (!activeIconItem) {
                return;
            }
            setItemIcon(activeIconItem, $(this).data('icon'), true);
            closePicker();
        });

        $picker.on('click', '.obl-icon-picker__clear', function () {
            if (!activeIconItem) {
                return;
            }
            setItemIcon(activeIconItem, 'none', true);
            closePicker();
        });

        $(document).on('keydown', function (event) {
            if (event.key === 'Escape') {
                closePicker();
            }
        });
    }

    function openThumbnailPicker($item) {
        var frame = wp.media({
            title: oblAdmin.chooseThumbnail,
            button: { text: oblAdmin.useThumbnail },
            multiple: false
        });

        frame.on('select', function () {
            var attachment = frame.state().get('selection').first().toJSON();
            var preview = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
            $item.find('.obl-thumb-input').val(attachment.id);
            $item.find('.obl-thumb-button').html('<img src="' + preview + '" alt="">');
            $item.find('.obl-thumb-clear').prop('hidden', false);
        });

        frame.open();
    }

    function bindLogoPicker() {
        var frame;
        $('#obl-choose-logo').on('click', function (event) {
            event.preventDefault();
            if (frame) {
                frame.open();
                return;
            }

            frame = wp.media({
                title: oblAdmin.chooseLogo,
                button: { text: oblAdmin.useLogo },
                multiple: false
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $('#obl-logo-id').val(attachment.id);
                $('#obl-logo-preview').html('<img src="' + attachment.url + '" alt="">');
            });

            frame.open();
        });

        $('#obl-remove-logo').on('click', function (event) {
            event.preventDefault();
            $('#obl-logo-id').val('0');
            $('#obl-logo-preview').empty();
        });
    }

    function contrastColor(background, theme) {
        if (theme === 'dark') {
            return '#ffffff';
        }
        var hex = String(background || '').replace('#', '');
        if (hex.length === 3) {
            hex = hex[0] + hex[0] + hex[1] + hex[1] + hex[2] + hex[2];
        }
        if (!/^[0-9a-fA-F]{6}$/.test(hex)) {
            return '#111827';
        }
        function linearize(channel) {
            var value = channel / 255;
            return value <= 0.04045 ? value / 12.92 : Math.pow((value + 0.055) / 1.055, 2.4);
        }
        var luminance = (0.2126 * linearize(parseInt(hex.slice(0, 2), 16)))
            + (0.7152 * linearize(parseInt(hex.slice(2, 4), 16)))
            + (0.0722 * linearize(parseInt(hex.slice(4, 6), 16)));
        return luminance < 0.55 ? '#ffffff' : '#111827';
    }

    function bindAppearancePreview() {
        var $frame = $('#obl-preview-frame');
        if (!$frame.length) {
            return;
        }

        function applyPreview() {
            var theme = $('input[name="theme"]:checked').val() || 'light';
            var accent = $('#obl-accent').val();
            var background = $('#obl-background').val();
            var pattern = $('input[name="background_pattern"]:checked').val() || 'none';
            $frame.attr('data-theme', theme);
            $frame.removeClass('obl-pattern-none obl-pattern-dots obl-pattern-grid obl-pattern-diagonal obl-pattern-waves obl-pattern-plus obl-pattern-morph');
            if (pattern !== 'none') {
                $frame.addClass('obl-pattern-' + pattern);
            }
            var fg = contrastColor(background, theme);
            var muted = fg === '#ffffff' ? 'rgba(255,255,255,0.92)' : 'rgba(17,24,39,0.72)';
            $frame.css({
                '--obl-accent': accent,
                '--obl-bg': background,
                '--obl-fg': fg,
                '--obl-muted': muted
            });
            $frame.find('.obl-page')
                .removeClass('obl-theme-light obl-theme-dark obl-theme-brand obl-theme-minimal obl-pattern-none obl-pattern-dots obl-pattern-grid obl-pattern-diagonal obl-pattern-waves obl-pattern-plus obl-pattern-morph')
                .addClass('obl-theme-' + theme + (pattern !== 'none' ? ' obl-pattern-' + pattern : ''))
                .attr('style', '--obl-accent:' + accent + ';--obl-bg:' + background + ';--obl-fg:' + fg + ';--obl-muted:' + muted + ';');
        }

        $('input[name="theme"], #obl-accent, #obl-background, input[name="background_pattern"]').on('input change', applyPreview);
        applyPreview();
    }

    function bindShortcodeCopy() {
        $('#obl-copy-shortcode').on('click', function () {
            var text = $('#obl-shortcode').text();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text);
            }
            $(this).text(oblAdmin.copied);
        });
    }

    $(function () {
        bindLinkList();
        bindIconPicker();
        bindLogoPicker();
        bindAppearancePreview();
        bindShortcodeCopy();
    });
})(jQuery);
