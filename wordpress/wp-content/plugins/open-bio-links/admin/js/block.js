(function (blocks, element, blockEditor, i18n) {
    var el = element.createElement;
    var __ = i18n.__;

    blocks.registerBlockType('open-bio-links/page', {
        apiVersion: 3,
        title: __('Bio Links', 'open-bio-links'),
        icon: 'admin-links',
        category: 'widgets',
        edit: function () {
            return el(
                'div',
                blockEditor.useBlockProps({ className: 'obl-block-editor' }),
                el('strong', null, __('Bio Links', 'open-bio-links')),
                el('p', null, __('The organization bio page will appear here.', 'open-bio-links'))
            );
        },
        save: function () {
            return null;
        }
    });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.i18n);
