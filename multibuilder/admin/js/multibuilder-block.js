(function() {
    const { registerBlockType } = wp.blocks;
    const { createElement: el, Fragment } = wp.element;
    const { InspectorControls, RichText } = wp.blockEditor || wp.editor;
    const { PanelBody, SelectControl, Button, TextareaControl } = wp.components;
    const { withSelect } = wp.data;
    const { __ } = wp.i18n;

    registerBlockType('multibuilder/editor-block', {
        title: __('MultiBuilder Editor', 'multibuilder'),
        description: __('Visual/Code editor for creating custom content', 'multibuilder'),
        icon: 'layout',
        category: 'multibuilder',
        keywords: [
            __('multibuilder', 'multibuilder'),
            __('editor', 'multibuilder'),
            __('visual', 'multibuilder'),
        ],
        attributes: {
            content: {
                type: 'string',
                default: '',
            },
            templateId: {
                type: 'string',
                default: '',
            },
            mode: {
                type: 'string',
                default: 'visual',
            },
        },
        supports: {
            html: false,
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const { content, templateId, mode } = attributes;

            const templates = [
                { value: '', label: __('Select Template', 'multibuilder') },
                { value: 'landing-page', label: __('Landing Page', 'multibuilder') },
                { value: 'contact-form', label: __('Contact Form', 'multibuilder') },
                { value: 'pricing-table', label: __('Pricing Table', 'multibuilder') },
                { value: 'team-section', label: __('Team Section', 'multibuilder') },
                { value: 'testimonials', label: __('Testimonials', 'multibuilder') },
            ];

            const openMultiBuilder = () => {
                const editorUrl = multibuilderBlock.pluginUrl + 'admin/admin.php?page=multibuilder';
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
                        el(SelectControl, {
                            label: __('Editor Mode', 'multibuilder'),
                            value: mode,
                            options: [
                                { value: 'visual', label: __('Visual Mode', 'multibuilder') },
                                { value: 'code', label: __('Code Mode', 'multibuilder') }
                            ],
                            onChange: function(value) {
                                setAttributes({ mode: value });
                            }
                        }),
                        el(Button, {
                            isPrimary: true,
                            onClick: openMultiBuilder
                        }, __('Open MultiBuilder Editor', 'multibuilder'))
                    )
                ),
                el('div', {
                    className: 'multibuilder-gutenberg-block'
                },
                    el('div', {
                        className: 'multibuilder-block-header'
                    },
                        el('h3', {}, __('MultiBuilder Content', 'multibuilder')),
                        el('p', {}, templateId ? 
                            __('Template: ', 'multibuilder') + templateId : 
                            __('No template selected', 'multibuilder')
                        )
                    ),
                    content ? 
                        el('div', {
                            className: 'multibuilder-block-preview',
                            dangerouslySetInnerHTML: { __html: content }
                        }) :
                        el('div', {
                            className: 'multibuilder-block-placeholder'
                        },
                            el('p', {}, __('Click "Open MultiBuilder Editor" to create content', 'multibuilder')),
                            el(Button, {
                                isPrimary: true,
                                onClick: openMultiBuilder
                            }, __('Open Editor', 'multibuilder'))
                        ),
                    el(TextareaControl, {
                        label: __('HTML Content', 'multibuilder'),
                        value: content,
                        onChange: function(value) {
                            setAttributes({ content: value });
                        },
                        rows: 6,
                        help: __('You can also paste HTML content directly here', 'multibuilder')
                    })
                )
            );
        },

        save: function(props) {
            const { attributes } = props;
            const { content } = attributes;
            
            return el('div', {
                className: 'multibuilder-content'
            }, content ? el('div', {
                dangerouslySetInnerHTML: { __html: content }
            }) : null);
        },
    });
})();

/**
 * FILE: admin/js/multibuilder-template-block.js
 * Gutenberg block for MultiBuilder Templates
 */

(function() {
    const { registerBlockType } = wp.blocks;
    const { createElement: el, Fragment, useState, useEffect } = wp.element;
    const { InspectorControls } = wp.blockEditor || wp.editor;
    const { PanelBody, SelectControl, Spinner } = wp.components;
    const { __ } = wp.i18n;

    registerBlockType('multibuilder/template-block', {
        title: __('MultiBuilder Template', 'multibuilder'),
        description: __('Insert a saved MultiBuilder template', 'multibuilder'),
        icon: 'admin-page',
        category: 'multibuilder',
        keywords: [
            __('multibuilder', 'multibuilder'),
            __('template', 'multibuilder'),
            __('saved', 'multibuilder'),
        ],
        attributes: {
            templateId: {
                type: 'string',
                default: '',
            },
        },
        supports: {
            html: false,
        },

        edit: function(props) {
            const { attributes, setAttributes } = props;
            const { templateId } = attributes;
            const [templates, setTemplates] = useState([]);
            const [loading, setLoading] = useState(true);
            const [templateContent, setTemplateContent] = useState('');

            // Load templates on component mount
            useEffect(() => {
                loadTemplates();
            }, []);

            // Load template content when templateId changes
            useEffect(() => {
                if (templateId) {
                    loadTemplateContent(templateId);
                }
            }, [templateId]);

            const loadTemplates = () => {
                wp.apiFetch({
                    path: '/multibuilder/v1/templates',
                }).then((response) => {
                    const templateOptions = [
                        { value: '', label: __('Select Template', 'multibuilder') }
                    ];
                    
                    Object.keys(response).forEach(key => {
                        templateOptions.push({
                            value: key,
                            label: response[key].name
                        });
                    });
                    
                    setTemplates(templateOptions);
                    setLoading(false);
                }).catch(() => {
                    setLoading(false);
                });
            };

            const loadTemplateContent = (id) => {
                wp.apiFetch({
                    path: `/multibuilder/v1/templates/${id}`,
                }).then((response) => {
                    setTemplateContent(response.content || '');
                }).catch(() => {
                    setTemplateContent('');
                });
            };

            if (loading) {
                return el('div', {
                    className: 'multibuilder-template-loading'
                }, el(Spinner));
            }

            return el(Fragment, {},
                el(InspectorControls, {},
                    el(PanelBody, {
                        title: __('Template Settings', 'multibuilder'),
                        initialOpen: true
                    },
                        el(SelectControl, {
                            label: __('Select Template', 'multibuilder'),
                            value: templateId,
                            options: templates,
                            onChange: function(value) {
                                setAttributes({ templateId: value });
                            }
                        })
                    )
                ),
                el('div', {
                    className: 'multibuilder-template-block'
                },
                    !templateId ? 
                        el('div', {
                            className: 'multibuilder-template-placeholder'
                        },
                            el('h3', {}, __('MultiBuilder Template', 'multibuilder')),
                            el('p', {}, __('Please select a template from the sidebar.', 'multibuilder'))
                        ) :
                        el('div', {
                            className: 'multibuilder-template-content'
                        },
                            el('div', {
                                className: 'multibuilder-template-header'
                            },
                                el('h4', {}, __('Template: ', 'multibuilder') + 
                                    (templates.find(t => t.value === templateId)?.label || templateId))
                            ),
                            templateContent ? 
                                el('div', {
                                    className: 'multibuilder-template-preview',
                                    dangerouslySetInnerHTML: { __html: templateContent }
                                }) :
                                el('p', {}, __('Loading template content...', 'multibuilder'))
                        )
                )
            );
        },

        save: function(props) {
            const { attributes } = props;
            const { templateId } = attributes;
            
            return el('div', {
                className: 'multibuilder-template-content',
                'data-template-id': templateId
            }, 
                // Content will be rendered server-side
                templateId ? __('Template: ', 'multibuilder') + templateId : ''
            );
        },
    });
})();