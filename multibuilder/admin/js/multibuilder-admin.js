(function($) {
    'use strict';

    // Main MultiBuilder Figma-Style Editor Class
    class MultiBuilderFigmaEditor {
        constructor() {
            this.currentView = 'blocks';
            this.currentDevice = 'desktop';
            this.zoom = 100;
            this.selectedElement = null;
            this.elements = [];
            this.elementCounter = 0;
            this.codeEditor = null;
            this.codeEditorMini = null;
            this.splitRatio = 50;
            
            this.init();
        }

        init() {
            this.setupViewSwitcher();
            this.setupDevicePreview();
            this.setupZoomControls();
            this.setupDragAndDrop();
            this.setupCodeEditor();
            this.setupSplitView();
            this.setupEventListeners();
            this.setupKeyboardShortcuts();
            
            // Initialize with blocks view
            this.switchView('blocks');
        }

        setupViewSwitcher() {
            $('.mb-view-btn').on('click', (e) => {
                const view = $(e.currentTarget).data('view');
                this.switchView(view);
            });
        }

        switchView(view) {
            this.currentView = view;
            
            // Update buttons
            $('.mb-view-btn').removeClass('active');
            $(`.mb-view-btn[data-view="${view}"]`).addClass('active');
            
            // Show/hide views
            $('.multibuilder-view').removeClass('active');
            $(`#mb-${view}-view`).addClass('active');
            
            // Special handling for each view
            switch(view) {
                case 'blocks':
                    this.handleBlocksView();
                    break;
                case 'code':
                    this.handleCodeView();
                    break;
                case 'split':
                    this.handleSplitView();
                    break;
            }
        }

        handleBlocksView() {
            // Refresh canvas
            this.updateCanvas();
        }

        handleCodeView() {
            // Initialize or refresh code editor
            this.initCodeEditor();
            this.updateCodeEditor();
        }

        handleSplitView() {
            // Initialize both mini editors
            this.initCodeEditorMini();
            this.updateSplitView();
        }

        setupDevicePreview() {
            $('.mb-preview-btn').on('click', (e) => {
                const device = $(e.currentTarget).data('device');
                this.switchDevice(device);
            });
        }

        switchDevice(device) {
            this.currentDevice = device;
            
            // Update buttons
            $('.mb-preview-btn').removeClass('active');
            $(`.mb-preview-btn[data-device="${device}"]`).addClass('active');
            
            // Update frame
            $('.multibuilder-device-frame').attr('data-device', device);
            
            // Animate transition
            $('.multibuilder-device-frame').addClass('fade-in');
            setTimeout(() => {
                $('.multibuilder-device-frame').removeClass('fade-in');
            }, 300);
        }

        setupZoomControls() {
            $('#mb-zoom-in').on('click', () => {
                this.zoom = Math.min(200, this.zoom + 25);
                this.updateZoom();
            });

            $('#mb-zoom-out').on('click', () => {
                this.zoom = Math.max(25, this.zoom - 25);
                this.updateZoom();
            });

            $('#mb-zoom-fit').on('click', () => {
                this.zoom = 100;
                this.updateZoom();
            });
        }

        updateZoom() {
            $('#mb-zoom-level').text(this.zoom + '%');
            $('.multibuilder-canvas').css('transform', `scale(${this.zoom / 100})`);
        }

        setupDragAndDrop() {
            // Make elements draggable
            $('.mb-element').attr('draggable', true);
            
            $('.mb-element').on('dragstart', (e) => {
                const elementType = $(e.currentTarget).data('type');
                e.originalEvent.dataTransfer.setData('text/plain', elementType);
                $(e.currentTarget).addClass('dragging');
            });

            $('.mb-element').on('dragend', (e) => {
                $(e.currentTarget).removeClass('dragging');
            });

            // Setup drop zones
            this.setupDropZones();
        }

        setupDropZones() {
            const canvas = $('#mb-canvas');
            
            canvas.on('dragover', (e) => {
                e.preventDefault();
                canvas.addClass('drag-over');
            });

            canvas.on('dragleave', (e) => {
                if (!canvas[0].contains(e.relatedTarget)) {
                    canvas.removeClass('drag-over');
                }
            });

            canvas.on('drop', (e) => {
                e.preventDefault();
                canvas.removeClass('drag-over');
                
                const elementType = e.originalEvent.dataTransfer.getData('text/plain');
                this.createElement(elementType);
            });
        }

        createElement(type) {
            this.elementCounter++;
            const elementId = `mb-element-${this.elementCounter}`;
            
            const elementData = {
                id: elementId,
                type: type,
                properties: this.getDefaultProperties(type)
            };

            const elementHTML = this.generateElementHTML(elementData);
            
            // Remove placeholder if exists
            $('.multibuilder-canvas-placeholder').remove();

            // Add to canvas
            $('#mb-canvas').append(elementHTML);
            
            this.elements.push(elementData);
            this.setupElementEvents(elementId);
            this.selectElement(elementId);
            this.updateCodeEditor();
        }

        getDefaultProperties(type) {
            const defaults = {
                container: {
                    width: '100%',
                    padding: '40px 20px',
                    margin: '0 0 20px 0',
                    backgroundColor: '#ffffff',
                    borderRadius: '8px',
                    boxShadow: '0 2px 10px rgba(0,0,0,0.1)'
                },
                text: {
                    content: 'This is sample text content. Click to edit.',
                    fontSize: '16px',
                    color: '#333333',
                    textAlign: 'left',
                    lineHeight: '1.6',
                    fontWeight: 'normal'
                },
                heading: {
                    content: 'Your Heading Here',
                    level: 'h2',
                    fontSize: '32px',
                    color: '#1d2327',
                    textAlign: 'left',
                    fontWeight: '600',
                    margin: '0 0 16px 0'
                },
                image: {
                    src: 'https://via.placeholder.com/800x400/667eea/ffffff?text=Your+Image',
                    alt: 'Sample Image',
                    width: '100%',
                    height: 'auto',
                    borderRadius: '8px'
                },
                button: {
                    text: 'Click Me',
                    url: '#',
                    backgroundColor: '#0073aa',
                    color: '#ffffff',
                    padding: '12px 24px',
                    borderRadius: '6px',
                    fontSize: '16px',
                    fontWeight: '500'
                },
                spacer: {
                    height: '40px',
                    backgroundColor: 'transparent'
                }
            };

            return defaults[type] || {};
        }

        generateElementHTML(elementData) {
            const { id, type, properties } = elementData;
            
            let content = '';
            switch (type) {
                case 'container':
                    content = `<div class="mb-container" style="width: ${properties.width}; padding: ${properties.padding}; margin: ${properties.margin}; background-color: ${properties.backgroundColor}; border-radius: ${properties.borderRadius}; box-shadow: ${properties.boxShadow};">
                        <div style="color: #999; text-align: center; padding: 20px; border: 2px dashed #ddd; border-radius: 4px;">
                            Drop elements here or click to add content
                        </div>
                    </div>`;
                    break;
                case 'text':
                    content = `<p style="font-size: ${properties.fontSize}; color: ${properties.color}; text-align: ${properties.textAlign}; line-height: ${properties.lineHeight}; font-weight: ${properties.fontWeight}; margin: 0;">${properties.content}</p>`;
                    break;
                case 'heading':
                    content = `<${properties.level} style="font-size: ${properties.fontSize}; color: ${properties.color}; text-align: ${properties.textAlign}; font-weight: ${properties.fontWeight}; margin: ${properties.margin};">${properties.content}</${properties.level}>`;
                    break;
                case 'image':
                    content = `<img src="${properties.src}" alt="${properties.alt}" style="width: ${properties.width}; height: ${properties.height}; border-radius: ${properties.borderRadius}; display: block;">`;
                    break;
                case 'button':
                    content = `<a href="${properties.url}" class="mb-button" style="display: inline-block; background-color: ${properties.backgroundColor}; color: ${properties.color}; padding: ${properties.padding}; border-radius: ${properties.borderRadius}; font-size: ${properties.fontSize}; font-weight: ${properties.fontWeight}; text-decoration: none; cursor: pointer;">${properties.text}</a>`;
                    break;
                case 'spacer':
                    content = `<div class="mb-spacer" style="height: ${properties.height}; background: ${properties.backgroundColor};"></div>`;
                    break;
            }

            return `
                <div class="mb-canvas-element" data-element-id="${id}" data-element-type="${type}">
                    <div class="mb-element-controls">
                        <button class="mb-element-control edit" onclick="multibuilderEditor.selectElement('${id}')">✏️</button>
                        <button class="mb-element-control copy" onclick="multibuilderEditor.copyElement('${id}')">📋</button>
                        <button class="mb-element-control delete" onclick="multibuilderEditor.deleteElement('${id}')">🗑️</button>
                    </div>
                    ${content}
                </div>
            `;
        }

        setupElementEvents(elementId) {
            const element = $(`.mb-canvas-element[data-element-id="${elementId}"]`);
            
            element.on('click', (e) => {
                e.stopPropagation();
                this.selectElement(elementId);
            });

            // Make element draggable within canvas
            element.attr('draggable', true);
            element.on('dragstart', (e) => {
                e.stopPropagation();
                e.originalEvent.dataTransfer.setData('text/plain', `move:${elementId}`);
            });
        }

        selectElement(elementId) {
            // Remove previous selection
            $('.mb-canvas-element.selected').removeClass('selected');

            // Select new element
            const element = $(`.mb-canvas-element[data-element-id="${elementId}"]`);
            if (element.length) {
                element.addClass('selected');
                this.selectedElement = elementId;
                this.updatePropertiesPanel(elementId);
            }
        }

        copyElement(elementId) {
            const elementData = this.elements.find(el => el.id === elementId);
            if (elementData) {
                const newElementData = JSON.parse(JSON.stringify(elementData));
                newElementData.id = `mb-element-${++this.elementCounter}`;
                
                const elementHTML = this.generateElementHTML(newElementData);
                $(`.mb-canvas-element[data-element-id="${elementId}"]`).after(elementHTML);
                
                this.elements.push(newElementData);
                this.setupElementEvents(newElementData.id);
                this.selectElement(newElementData.id);
                this.updateCodeEditor();
            }
        }

        deleteElement(elementId) {
            if (confirm('Are you sure you want to delete this element?')) {
                $(`.mb-canvas-element[data-element-id="${elementId}"]`).remove();
                this.elements = this.elements.filter(el => el.id !== elementId);
                
                if (this.selectedElement === elementId) {
                    this.selectedElement = null;
                    this.clearPropertiesPanel();
                }

                this.updateCodeEditor();
                
                // Show placeholder if no elements
                if (this.elements.length === 0) {
                    this.showCanvasPlaceholder();
                }
            }
        }

        showCanvasPlaceholder() {
            $('#mb-canvas').html(`
                <div class="multibuilder-canvas-placeholder">
                    <div class="mb-placeholder-icon">🎨</div>
                    <h3>Start Building</h3>
                    <p>Drag elements from the left panel or select a template to begin</p>
                </div>
            `);
        }

        updatePropertiesPanel(elementId) {
            const elementData = this.elements.find(el => el.id === elementId);
            if (!elementData) return;

            const propertiesHTML = this.generatePropertiesHTML(elementData);
            $('#mb-properties-content').html(propertiesHTML);
            $('#mb-properties-title').text(`${elementData.type.charAt(0).toUpperCase() + elementData.type.slice(1)} Properties`);
            
            this.setupPropertyListeners(elementId);
        }

        generatePropertiesHTML(elementData) {
            const { type, properties } = elementData;
            let html = `<div class="multibuilder-properties-form">`;
            
            Object.keys(properties).forEach(key => {
                const value = properties[key];
                const fieldType = this.getFieldType(key, value);
                
                html += `
                    <div class="mb-form-group">
                        <label for="prop-${key}">${this.formatLabel(key)}</label>
                        ${this.generateFieldHTML(key, value, fieldType)}
                    </div>
                `;
            });
            
            html += '</div>';
            return html;
        }

        getFieldType(key, value) {
            if (key.includes('color') || key.includes('Color')) return 'color';
            if (key.includes('url') || key.includes('src')) return 'url';
            if (key === 'level') return 'select';
            if (key === 'textAlign') return 'select';
            if (key === 'fontWeight') return 'select';
            if (key === 'content' && value.length > 50) return 'textarea';
            return 'text';
        }

        generateFieldHTML(key, value, type) {
            switch (type) {
                case 'color':
                    return `<input type="color" id="prop-${key}" value="${value}" data-property="${key}">`;
                case 'select':
                    return this.generateSelectField(key, value);
                case 'textarea':
                    return `<textarea id="prop-${key}" data-property="${key}" rows="3">${value}</textarea>`;
                default:
                    return `<input type="text" id="prop-${key}" value="${value}" data-property="${key}">`;
            }
        }

        generateSelectField(key, value) {
            let options = [];
            
            switch (key) {
                case 'level':
                    options = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
                    break;
                case 'textAlign':
                    options = ['left', 'center', 'right', 'justify'];
                    break;
                case 'fontWeight':
                    options = ['normal', 'bold', '100', '200', '300', '400', '500', '600', '700', '800', '900'];
                    break;
            }

            let html = `<select id="prop-${key}" data-property="${key}">`;
            options.forEach(option => {
                html += `<option value="${option}" ${option === value ? 'selected' : ''}>${option}</option>`;
            });
            html += '</select>';
            
            return html;
        }

        formatLabel(key) {
            return key.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase());
        }

        setupPropertyListeners(elementId) {
            const inputs = $('#mb-properties-content input, #mb-properties-content select, #mb-properties-content textarea');
            
            inputs.on('input change', (e) => {
                this.updateElementProperty(elementId, e.target.dataset.property, e.target.value);
            });
        }

        updateElementProperty(elementId, property, value) {
            const elementData = this.elements.find(el => el.id === elementId);
            if (elementData) {
                elementData.properties[property] = value;
                this.regenerateElement(elementId);
                this.updateCodeEditor();
            }
        }

        regenerateElement(elementId) {
            const elementData = this.elements.find(el => el.id === elementId);
            const element = $(`.mb-canvas-element[data-element-id="${elementId}"]`);
            
            if (elementData && element.length) {
                const newHTML = this.generateElementHTML(elementData);
                element.replaceWith(newHTML);
                this.setupElementEvents(elementId);
                this.selectElement(elementId);
            }
        }

        clearPropertiesPanel() {
            $('#mb-properties-content').html(`
                <div class="multibuilder-no-selection">
                    <div class="mb-no-selection-icon">👆</div>
                    <p>Select an element to edit its properties</p>
                </div>
            `);
            $('#mb-properties-title').text('Properties');
        }

        initCodeEditor() {
            const textarea = document.getElementById('mb-code-textarea');
            
            if (typeof CodeMirror !== 'undefined' && !this.codeEditor) {
                this.codeEditor = CodeMirror.fromTextArea(textarea, {
                    mode: 'htmlmixed',
                    theme: 'monokai',
                    lineNumbers: true,
                    lineWrapping: true,
                    autoCloseTags: true,
                    autoCloseBrackets: true,
                    indentUnit: 2,
                    tabSize: 2,
                    foldGutter: true,
                    gutters: ["CodeMirror-linenumbers", "CodeMirror-foldgutter"]
                });

                this.codeEditor.on('change', () => {
                    if (this.currentView === 'code') {
                        this.parseCodeToElements();
                    }
                });
            }
        }

        initCodeEditorMini() {
            const textarea = document.getElementById('mb-code-textarea-mini');
            
            if (typeof CodeMirror !== 'undefined' && !this.codeEditorMini) {
                this.codeEditorMini = CodeMirror.fromTextArea(textarea, {
                    mode: 'htmlmixed',
                    theme: 'monokai',
                    lineNumbers: false,
                    lineWrapping: true,
                    autoCloseTags: true,
                    autoCloseBrackets: true,
                    indentUnit: 2,
                    tabSize: 2
                });

                this.codeEditorMini.on('change', () => {
                    if (this.currentView === 'split') {
                        this.parseCodeToElements();
                    }
                });
            }
        }

        updateCodeEditor() {
            const canvas = $('#mb-canvas');
            let html = canvas.html();
            
            if (html) {
                // Clean up the HTML
                html = this.cleanHTML(html);
                
                if (this.codeEditor) {
                    this.codeEditor.setValue(html);
                }
                
                if (this.codeEditorMini) {
                    this.codeEditorMini.setValue(html);
                }
            }
        }

        cleanHTML(html) {
            // Remove MultiBuilder specific classes and attributes
            html = html.replace(/class="mb-canvas-element[^"]*"/g, '');
            html = html.replace(/data-element-[^=]*="[^"]*"/g, '');
            html = html.replace(/<div class="mb-element-controls">.*?<\/div>/gs, '');
            html = html.replace(/\s+/g, ' ').trim();
            
            // Format HTML properly
            return this.formatHTML(html);
        }

        formatHTML(html) {
            // Simple HTML formatter
            return html
                .replace(/></g, '>\n<')
                .replace(/\n\s*\n/g, '\n')
                .trim();
        }

        parseCodeToElements() {
            // Parse code back to visual elements
            const code = this.codeEditor ? this.codeEditor.getValue() : $('#mb-code-textarea-mini').val();
            
            if (code.trim()) {
                $('#mb-canvas').html(code);
                
                // Update mini canvas in split view
                if (this.currentView === 'split') {
                    $('#mb-canvas-mini').html(code);
                }
            }
        }

        setupSplitView() {
            // Setup resizable split
            let isResizing = false;
            
            $('.multibuilder-split-resize').on('mousedown', (e) => {
                isResizing = true;
                $('body').addClass('resizing');
                e.preventDefault();
            });

            $(document).on('mousemove', (e) => {
                if (!isResizing) return;
                
                const container = $('.multibuilder-split-container');
                const containerOffset = container.offset().left;
                const containerWidth = container.width();
                const mouseX = e.pageX - containerOffset;
                
                this.splitRatio = (mouseX / containerWidth) * 100;
                this.splitRatio = Math.max(20, Math.min(80, this.splitRatio));
                
                $('.multibuilder-split-left').css('flex', `0 0 ${this.splitRatio}%`);
                $('.multibuilder-split-right').css('flex', `0 0 ${100 - this.splitRatio}%`);
            });

            $(document).on('mouseup', () => {
                if (isResizing) {
                    isResizing = false;
                    $('body').removeClass('resizing');
                }
            });
        }

        updateSplitView() {
            // Sync canvas to mini canvas
            const canvasContent = $('#mb-canvas').html();
            $('#mb-canvas-mini').html(canvasContent);
            
            // Initialize mini code editor
            this.initCodeEditorMini();
            this.updateCodeEditor();
        }

        setupEventListeners() {
            // Save template
            $('#mb-save-template').on('click', () => {
                $('#mb-save-modal').show();
            });

            // Preview
            $('#mb-preview').on('click', () => {
                this.openPreview();
            });

            // Settings
            $('#mb-settings').on('click', () => {
                window.open(multibuilder_ajax.plugin_url + '../admin.php?page=multibuilder-settings', '_blank');
            });

            // Close modal
            $('.multibuilder-modal-close').on('click', () => {
                $('.multibuilder-modal').hide();
            });

            // Modal overlay click
            $('.multibuilder-modal-overlay').on('click', () => {
                $('.multibuilder-modal').hide();
            });

            // Save form submit
            $('#mb-save-form').on('submit', (e) => {
                e.preventDefault();
                this.saveTemplate();
            });

            // Load template from sidebar
            $('#mb-template-select-sidebar').on('change', (e) => {
                const templateId = e.target.value;
                if (templateId) {
                    this.loadTemplate(templateId);
                }
            });

            // Canvas click to deselect
            $('#mb-canvas').on('click', (e) => {
                if (e.target === e.currentTarget) {
                    this.selectedElement = null;
                    $('.mb-canvas-element.selected').removeClass('selected');
                    this.clearPropertiesPanel();
                }
            });

            // Code tabs
            $('.mb-code-tab').on('click', (e) => {
                const mode = $(e.currentTarget).data('mode');
                this.switchCodeMode(mode);
            });

            // Search elements
            $('#mb-search-elements').on('input', (e) => {
                this.filterElements(e.target.value);
            });
        }

        switchCodeMode(mode) {
            $('.mb-code-tab').removeClass('active');
            $(`.mb-code-tab[data-mode="${mode}"]`).addClass('active');
            
            // Switch CodeMirror mode
            if (this.codeEditor) {
                const cmMode = mode === 'css' ? 'css' : 'htmlmixed';
                this.codeEditor.setOption('mode', cmMode);
            }
        }

        filterElements(searchTerm) {
            const elements = $('.mb-element');
            
            elements.each(function() {
                const elementText = $(this).text().toLowerCase();
                const isMatch = elementText.includes(searchTerm.toLowerCase()) || searchTerm === '';
                $(this).toggle(isMatch);
            });
        }

        setupKeyboardShortcuts() {
            $(document).on('keydown', (e) => {
                // Ctrl/Cmd + S - Save
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    $('#mb-save-modal').show();
                }
                
                // Delete - Delete selected element
                if (e.key === 'Delete' && this.selectedElement) {
                    e.preventDefault();
                    this.deleteElement(this.selectedElement);
                }
                
                // Ctrl/Cmd + C - Copy element
                if ((e.ctrlKey || e.metaKey) && e.key === 'c' && this.selectedElement) {
                    e.preventDefault();
                    this.copyElement(this.selectedElement);
                }
                
                // Ctrl/Cmd + Z - Undo (placeholder)
                if ((e.ctrlKey || e.metaKey) && e.key === 'z') {
                    e.preventDefault();
                    // TODO: Implement undo functionality
                }
                
                // Escape - Deselect
                if (e.key === 'Escape') {
                    this.selectedElement = null;
                    $('.mb-canvas-element.selected').removeClass('selected');
                    this.clearPropertiesPanel();
                }
            });
        }

        saveTemplate() {
            const name = $('#mb-template-name').val();
            const description = $('#mb-template-description').val();
            
            if (!name.trim()) {
                alert(multibuilder_ajax.i18n.name_required);
                return;
            }

            const content = this.getCanvasHTML();
            
            if (!content.trim()) {
                alert(multibuilder_ajax.i18n.content_required);
                return;
            }

            $.ajax({
                url: multibuilder_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'multibuilder_save_template',
                    nonce: multibuilder_ajax.nonce,
                    name: name,
                    content: content,
                    description: description
                },
                success: (response) => {
                    if (response.success) {
                        alert(multibuilder_ajax.i18n.save_success);
                        $('#mb-save-modal').hide();
                        $('#mb-template-name').val('');
                        $('#mb-template-description').val('');
                        $('#current-template-name').text(name);
                        this.refreshTemplatesList();
                    } else {
                        alert(multibuilder_ajax.i18n.save_error);
                    }
                },
                error: () => {
                    alert(multibuilder_ajax.i18n.save_error);
                }
            });
        }

        loadTemplate(templateId) {
            $.ajax({
                url: multibuilder_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'multibuilder_load_template',
                    nonce: multibuilder_ajax.nonce,
                    template_name: templateId
                },
                success: (response) => {
                    if (response.success) {
                        const template = response.data;
                        this.loadTemplateContent(template.content);
                        $('#current-template-name').text(template.name);
                    } else {
                        alert(multibuilder_ajax.i18n.load_error);
                    }
                },
                error: () => {
                    alert(multibuilder_ajax.i18n.load_error);
                }
            });
        }

        loadTemplateContent(content) {
            // Clear current content
            this.elements = [];
            this.selectedElement = null;
            
            // Load into canvas
            $('#mb-canvas').html(content);
            
            // Update code editors
            this.updateCodeEditor();
            this.clearPropertiesPanel();
        }

        getCanvasHTML() {
            const canvas = $('#mb-canvas');
            return this.cleanHTML(canvas.html());
        }

        openPreview() {
            const content = this.getCanvasHTML();
            const previewWindow = window.open('', '_blank');
            
            previewWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>MultiBuilder Preview</title>
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <style>
                        body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
                        .mb-container { max-width: 1200px; margin: 0 auto; }
                        .mb-button { display: inline-block; text-decoration: none; cursor: pointer; }
                        img { max-width: 100%; height: auto; }
                    </style>
                </head>
                <body>
                    ${content}
                </body>
                </html>
            `);
        }

        refreshTemplatesList() {
            // Refresh the templates dropdown
            location.reload(); // Simple refresh for now
        }

        updateCanvas() {
            // Update canvas view
            if (this.elements.length === 0) {
                this.showCanvasPlaceholder();
            }
        }
    }

    // Initialize when document is ready
    $(document).ready(() => {
        // Only initialize on MultiBuilder admin pages
        if ($('#multibuilder-app').length) {
            window.multibuilderEditor = new MultiBuilderFigmaEditor();
        }
    });

})(jQuery);