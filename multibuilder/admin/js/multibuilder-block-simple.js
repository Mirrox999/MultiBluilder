(function() {
    const { registerBlockType } = wp.blocks;
    const { createElement: el, Fragment } = wp.element;
    const { InspectorControls } = wp.blockEditor || wp.editor;
    const { PanelBody, SelectControl, Button, TextareaControl } = wp.components;
    const { __ } = wp.i18n;

    registerBlockType('multibuilder/simple-block', {
        title: __('MultiBuilder Content', 'multibuilder'),
        description: __('Insert MultiBuilder content', 'multibuilder'),
        icon: 'layout',
        category: 'common',
        keywords: [
            __('multibuilder', 'multibuilder'),
            __('content', 'multibuilder'),
            __('template', 'multibuilder'),
        ],
        attributes: {
            content: {
                type: 'string',
                default: '',
            },
            templateId: {
                type: 'string',
                default: '',
            }
        },
        supports: {
            html: false,
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const { content, templateId } = attributes;

            const templates = [
                { value: '', label: __('Select Template', 'multibuilder') },
                { value: 'landing-page', label: __('Landing Page', 'multibuilder') },
                { value: 'contact-form', label: __('Contact Form', 'multibuilder') },
                { value: 'pricing-table', label: __('Pricing Table', 'multibuilder') },
                { value: 'team-section', label: __('Team Section', 'multibuilder') },
                { value: 'testimonials', label: __('Testimonials', 'multibuilder') },
            ];

            const openMultiBuilder = () => {
                const editorUrl = ajaxurl.replace('/admin-ajax.php', '') + '/admin.php?page=multibuilder';
                window.open(editorUrl, '_blank');
            };

            return el(Fragment, {},
                el(InspectorControls, {},
                    el(PanelBody, {
                        title: __('MultiBuilder Settings', 'multibuilder'),
                        initialOpen: true
                    },
                        el(SelectControl, {
                            label: __('Template', 'multibuilder'),
                            value: templateId,
                            options: templates,
                            onChange: function(value) {
                                setAttributes({ templateId: value });
                            }
                        }),
                        el(Button, {
                            isPrimary: true,
                            onClick: openMultiBuilder
                        }, __('Open MultiBuilder Editor', 'multibuilder'))
                    )
                ),
                el('div', {
                    className: 'multibuilder-block-editor',
                    style: {
                        border: '2px dashed #ccc',
                        padding: '20px',
                        textAlign: 'center',
                        margin: '20px 0',
                        borderRadius: '8px'
                    }
                },
                    el('h3', {}, __('MultiBuilder Content', 'multibuilder')),
                    templateId ? 
                        el('p', {}, __('Template: ', 'multibuilder') + templateId) : 
                        el('p', {}, __('No template selected', 'multibuilder')),
                    el(TextareaControl, {
                        label: __('Custom Content', 'multibuilder'),
                        value: content,
                        onChange: function(value) {
                            setAttributes({ content: value });
                        },
                        rows: 6,
                        help: __('You can paste custom HTML here', 'multibuilder')
                    }),
                    el(Button, {
                        isSecondary: true,
                        onClick: openMultiBuilder
                    }, __('Edit in MultiBuilder', 'multibuilder'))
                )
            );
        },

        save: function(props) {
            const { attributes } = props;
            const { content, templateId } = attributes;
            
            if (templateId) {
                return el('div', {
                    className: 'multibuilder-content',
                    'data-template': templateId
                }, '[multibuilder template="' + templateId + '"]');
            }
            
            return el('div', {
                className: 'multibuilder-content',
                dangerouslySetInnerHTML: { __html: content || '' }
            });
        },
    });
})();
