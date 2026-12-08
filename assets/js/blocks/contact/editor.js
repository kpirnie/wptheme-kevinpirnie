(function (blocks, element, blockEditor, serverSideRender) {

    const el = element.createElement;
    const { useBlockProps } = blockEditor;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    // both blocks preview the same form that is rendered on the frontend
    ['kpt/contact-form-block', 'kpt/mini-contact-form-block'].forEach((name) => {
        blocks.registerBlockType(name, {
            edit: function ({ attributes }) {
                return el('div', useBlockProps(), el(ServerSideRender, { block: name, attributes }));
            },

            save: function () {
                return null;
            },
        });
    });

})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.serverSideRender);
