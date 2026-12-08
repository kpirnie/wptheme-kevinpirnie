(function (blocks, element, blockEditor, components, data, htmlEntities, i18n, serverSideRender) {

    const el = element.createElement;
    const { InspectorControls, useBlockProps } = blockEditor;
    const { ComboboxControl, PanelBody, Placeholder } = components;
    const { useSelect } = data;
    const { decodeEntities } = htmlEntities;
    const { __ } = i18n;
    const ServerSideRender = serverSideRender.ServerSideRender || serverSideRender.default || serverSideRender;

    blocks.registerBlockType('kpt/cta-block', {
        edit: function ({ attributes, setAttributes }) {
            const blockProps = useBlockProps();
            const [ search, setSearch ] = element.useState('');
            const { records, selected, loading } = useSelect((select) => {
                const store = select('core');
                const args = { status: 'publish', orderby: 'title', order: 'asc', per_page: 30, search };
                const records = store.getEntityRecords('postType', 'kpt_cta', args);
                const selected = attributes.ctaId ? store.getEntityRecord('postType', 'kpt_cta', attributes.ctaId) : null;

                return {
                    records,
                    selected,
                    loading: !store.hasFinishedResolution('getEntityRecords', ['postType', 'kpt_cta', args]),
                };
            }, [search, attributes.ctaId]);

            // keep the selected CTA in the list while searching for another
            const ctas = (records || []).slice();
            if (selected?.status === 'publish' && !ctas.some((cta) => cta.id === selected.id)) {
                ctas.unshift(selected);
            }
            const options = ctas.map((cta) => ({
                value: String(cta.id),
                label: decodeEntities(cta.title.rendered) || __('Untitled CTA', 'kpt'),
            }));

            return el(
                'div',
                blockProps,
                el(InspectorControls, null,
                    el(PanelBody, { title: __('Call to Action Settings', 'kpt') },
                        el(ComboboxControl, {
                            label: __('Select a published CTA', 'kpt'),
                            value: attributes.ctaId ? String(attributes.ctaId) : null,
                            options,
                            isLoading: loading,
                            onFilterValueChange: setSearch,
                            onChange: (value) => setAttributes({ ctaId: Number(value) || 0 }),
                        }),
                    )
                ),
                attributes.ctaId
                    ? el(ServerSideRender, {
                        block: 'kpt/cta-block',
                        attributes,
                        EmptyResponsePlaceholder: () => el(Placeholder, {
                            label: __('CTA Display', 'kpt'),
                            instructions: __('The selected CTA is unavailable. Choose a published CTA in the block settings.', 'kpt'),
                        }),
                    })
                    : el(Placeholder, {
                        label: __('CTA Display', 'kpt'),
                        instructions: __('Choose a published CTA in the block settings.', 'kpt'),
                    })
            );
        },

        save: function () {
            return null;
        },
    });

})(window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.data, window.wp.htmlEntities, window.wp.i18n, window.wp.serverSideRender);
