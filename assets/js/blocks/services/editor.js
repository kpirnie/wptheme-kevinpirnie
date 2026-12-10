(function (blocks, element, blockEditor, components, i18n, serverSideRender) {

    const el = element.createElement;
    const { InspectorControls, useBlockProps } = blockEditor;
    const { PanelBody, Placeholder, RangeControl, SelectControl, TextControl, TextareaControl } = components;
    const { __ } = i18n;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    blocks.registerBlockType('kpt/services-block', {
        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps();

            // preview the same published records as the frontend
            return el(
                'div',
                blockProps,
                el(InspectorControls, null,
                    el(PanelBody, { title: __('Services Settings', 'kpt') },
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
                        el(RangeControl, {
                            label: __('Number of services', 'kpt'),
                            value: attributes.count,
                            min: 1,
                            max: 24,
                            onChange: (count) => setAttributes({ count }),
                        }),
                        el(SelectControl, {
                            label: __('Order by', 'kpt'),
                            value: attributes.orderBy,
                            options: [
                                { label: __('Service order', 'kpt'), value: 'menu_order' },
                                { label: __('Newest first', 'kpt'), value: 'date' },
                            ],
                            onChange: (orderBy) => setAttributes({ orderBy }),
                        }),
                    )
                ),
                el(ServerSideRender, {
                    block: 'kpt/services-block',
                    attributes,
                    EmptyResponsePlaceholder: () => el(Placeholder, {
                        label: __('Services', 'kpt'),
                        instructions: __('Publish a service to preview it here.', 'kpt'),
                    }),
                })
            );
        },

        save: function () {
            return null;
        },
    });

})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender);
