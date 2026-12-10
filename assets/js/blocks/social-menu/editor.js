(function (blocks, element, blockEditor, components, i18n, serverSideRender) {
    const el = element.createElement;
    const { useBlockProps } = blockEditor;
    const { Placeholder } = components;
    const { __ } = i18n;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    blocks.registerBlockType('kpt/social-icon-menu', {
        edit: function () {
            return el('div', useBlockProps(), el(ServerSideRender, {
                block: 'kpt/social-icon-menu',
                EmptyResponsePlaceholder: () => el(Placeholder, {
                    label: __('Social Icon Menu', 'kpt'),
                    instructions: __('Assign a menu to the Social location to preview it here.', 'kpt'),
                }),
            }));
        },

        save: function () {
            return null;
        },
    });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender);
