(function (blocks, element, blockEditor, components, i18n, serverSideRender) {

    const el = element.createElement;
    const { InspectorControls, useBlockProps } = blockEditor;
    const { PanelBody, Placeholder, TextControl, TextareaControl } = components;
    const { __ } = i18n;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    blocks.registerBlockType('kpt/latest-articles', {
        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps();

            return el(
                'div',
                blockProps,
                el(InspectorControls, null,
                    el(PanelBody, { title: __('Latest Articles Settings', 'kpt') },
                        el(TextareaControl, {
                            label: __('Section Description', 'kpt'),
                            value: attributes.sectionDescription,
                            onChange: (sectionDescription) => setAttributes({ sectionDescription }),
                        }),
                        el(TextControl, {
                            label: __('Heading', 'kpt'),
                            value: attributes.heading,
                            onChange: (heading) => setAttributes({ heading }),
                        }),
                        el(TextControl, {
                            label: __('Articles URL', 'kpt'),
                            help: __('Leave blank to use the WordPress posts page.', 'kpt'),
                            value: attributes.archiveUrl,
                            onChange: (archiveUrl) => setAttributes({ archiveUrl }),
                        }),
                    )
                ),
                el(ServerSideRender, {
                    block: 'kpt/latest-articles',
                    attributes,
                    EmptyResponsePlaceholder: () => el(Placeholder, {
                        label: __('Latest Articles', 'kpt'),
                        instructions: __('Publish an article to preview it here.', 'kpt'),
                    }),
                })
            );
        },

        save: function () {
            return null;
        },
    });

})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender);
