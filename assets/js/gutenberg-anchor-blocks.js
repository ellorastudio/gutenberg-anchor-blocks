(function() {
    'use strict';

        try {
        // Check if wp is available
        if (typeof wp === 'undefined') {
            return;
        }

        // Check if required dependencies are available
        if (!wp.hooks || !wp.compose || !wp.element || !wp.blockEditor || !wp.components || !wp.data) {
            return;
        }

    const { addFilter } = wp.hooks;
    const { createHigherOrderComponent } = wp.compose;
    const { Fragment, useState, useEffect, createElement } = wp.element;
    const { InspectorControls } = wp.blockEditor;
    const { PanelBody, TextControl, Button, ToggleControl } = wp.components;
    const { select, dispatch } = wp.data;

    // Add anchor option to HTML element dropdown
    function addAnchorToHTMLElement(settings, name) {
        // Only apply to specific block types (Group, Row, Column, etc.)
        const targetBlocks = [
            'core/group',
            'core/columns',
            'core/column',
            'core/row',
            'core/stack'
        ];

        if (!targetBlocks.includes(name)) {
            return settings;
        }

        // Extend the block settings
        const newSettings = {
            ...settings,
            attributes: {
                ...settings.attributes,
                anchorUrl: {
                    type: 'string',
                    default: ''
                },
                anchorTarget: {
                    type: 'string',
                    default: '_self'
                },
                usePostUrl: {
                    type: 'boolean',
                    default: false
                }
            }
        };

        return newSettings;
    }

    // Add anchor controls to block inspector
    const withAnchorControls = createHigherOrderComponent((BlockEdit) => {
        return (props) => {
            const { attributes, setAttributes, name, clientId } = props;
            
            // Only show for target blocks
            const targetBlocks = [
                'core/group',
                'core/columns',
                'core/column',
                'core/row',
                'core/stack'
            ];

            if (!targetBlocks.includes(name)) {
                return createElement(BlockEdit, props);
            }

                    const [url, setUrl] = useState(attributes.anchorUrl || '');
        const [target, setTarget] = useState(attributes.anchorTarget || '_self');
        const [isAnchor, setIsAnchor] = useState(attributes.tagName === 'a');
        const [usePostUrl, setUsePostUrl] = useState(attributes.usePostUrl || false);

            // Check if current HTML element is anchor
            useEffect(() => {
                const currentElement = attributes.tagName || 'div';
                setIsAnchor(currentElement === 'a');
            }, [attributes.tagName]);

            // Handle URL change
            const handleUrlChange = (newUrl) => {
                setUrl(newUrl);
                setAttributes({ anchorUrl: newUrl });
            };

            // Handle target change
            const handleTargetChange = (newTarget) => {
                setTarget(newTarget);
                setAttributes({ anchorTarget: newTarget });
            };

            // Handle toggle change
            const handleToggleChange = (checked) => {
                if (checked) {
                    setIsAnchor(true);
                    setAttributes({ tagName: 'a' });
                } else {
                    setIsAnchor(false);
                    setAttributes({ tagName: 'div' });
                }
            };

            // Handle use post URL toggle change
            const handleUsePostUrlChange = (checked) => {
                setUsePostUrl(checked);
                setAttributes({ usePostUrl: checked });
            };

            return createElement(Fragment, null,
                createElement(BlockEdit, props),
                createElement(InspectorControls, null,
                    createElement(PanelBody, {
                        title: "Link Settings",
                        initialOpen: false
                    },
                        createElement(ToggleControl, {
                            label: "Turn block into link",
                            checked: isAnchor,
                            onChange: handleToggleChange,
                            help: "Nested links inside this block will not work."
                        }),
                        isAnchor && createElement('div', { className: "gab-anchor-settings" },
                            !usePostUrl && createElement(TextControl, {
                                label: "URL",
                                value: url,
                                onChange: handleUrlChange,
                                placeholder: "https://example.com",
                                help: "Enter the URL this block should link to"
                            }),
                            createElement(ToggleControl, {
                                label: "Set to Post URL",
                                checked: usePostUrl,
                                onChange: handleUsePostUrlChange,
                                help: "Dynamically link to the current post's URL (useful for archive loops)"
                            }),
                            createElement('div', { className: "gab-target-selector" },
                                createElement('label', null, "Open in:"),
                                createElement('select', {
                                    value: target,
                                    onChange: (e) => handleTargetChange(e.target.value)
                                },
                                    createElement('option', { value: "_self" }, "Same window"),
                                    createElement('option', { value: "_blank" }, "New window"),
                                    createElement('option', { value: "_parent" }, "Parent frame"),
                                    createElement('option', { value: "_top" }, "Top frame")
                                )
                            )
                        )
                    )
                )
            );
        };
    }, 'withAnchorControls');

    // Apply the filters
    addFilter(
        'blocks.registerBlockType',
        'gutenberg-anchor-blocks/add-anchor-support',
        addAnchorToHTMLElement
    );

    addFilter(
        'editor.BlockEdit',
        'gutenberg-anchor-blocks/with-anchor-controls',
        withAnchorControls
    );


    } catch (error) {
        // Silent error handling for production
    }

})();
