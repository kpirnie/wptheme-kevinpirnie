(function (blocks, element, blockEditor, serverSideRender) {

    const el = element.createElement;
    const { useBlockProps } = blockEditor;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    blocks.registerBlockType('kpt/contact-form-block', {
        edit: function ({ attributes }) {
            return el('div', useBlockProps(), el(ServerSideRender, { block: 'kpt/contact-form-block', attributes }));
        },

        save: function () {
            return null;
        },
    });

    blocks.registerBlockType('kpt/mini-contact-form-block', {
        edit: function ({ attributes }) {
            return el('div', useBlockProps(), el(ServerSideRender, { block: 'kpt/mini-contact-form-block', attributes }));
        },

        save: function () {
            return null;
        },
    });

})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.serverSideRender);
