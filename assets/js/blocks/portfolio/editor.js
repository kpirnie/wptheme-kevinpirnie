(function (blocks, element, blockEditor, components, i18n, serverSideRender) {

    const el = element.createElement;
    const { InspectorControls, useBlockProps } = blockEditor;
    const { PanelBody, Placeholder, SelectControl, TextareaControl } = components;
    const { __ } = i18n;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    const imageSizes = [
        ['portfolio-featured', __('Portfolio Featured (800×850)', 'kpt')],
        ['portfolio-grid', __('Portfolio Grid (400×275)', 'kpt')],
        ['hero', __('Hero (1920×350)', 'kpt')],
        ['articlehead', __('Article Head (963×385)', 'kpt')],
        ['articlelist', __('Article List (520×193)', 'kpt')],
        ['innerpage', __('Inner Page (482×397)', 'kpt')],
        ['full', __('Full Size', 'kpt')],
        ['large', __('Large', 'kpt')],
        ['medium_large', __('Medium Large', 'kpt')],
        ['medium', __('Medium', 'kpt')],
        ['thumbnail', __('Thumbnail', 'kpt')],
    ].map(([value, label]) => ({ value, label }));

    blocks.registerBlockType('kpt/portfolio-block', {
        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps();

            return el(
                'div',
                blockProps,
                el(InspectorControls, null,
                    el(PanelBody, { title: __('Image Settings', 'kpt') },
                        el(TextareaControl, {
                            label: __('Section Description', 'kpt'),
                            value: attributes.sectionDescription,
                            onChange: (sectionDescription) => setAttributes({ sectionDescription }),
                        }),
                        el(SelectControl, {
                            label: __('Featured Image Size', 'kpt'),
                            value: attributes.imageSize || attributes.featuredImageSize,
                            options: imageSizes,
                            onChange: (featuredImageSize) => setAttributes({ featuredImageSize, gridImageSize: attributes.imageSize || attributes.gridImageSize, imageSize: undefined }),
                        }),
                        el(SelectControl, {
                            label: __('Grid Image Size', 'kpt'),
                            value: attributes.imageSize || attributes.gridImageSize,
                            options: imageSizes,
                            onChange: (gridImageSize) => setAttributes({ gridImageSize, featuredImageSize: attributes.imageSize || attributes.featuredImageSize, imageSize: undefined }),
                        }),
                    )
                ),
                el(ServerSideRender, {
                    block: 'kpt/portfolio-block',
                    attributes,
                    EmptyResponsePlaceholder: () => el(Placeholder, {
                        label: __('Portfolio', 'kpt'),
                        instructions: __('Publish a portfolio item to preview it here.', 'kpt'),
                    }),
                })
            );
        },

        save: function () {
            return null;
        },
    });

})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, window.wp.serverSideRender);
