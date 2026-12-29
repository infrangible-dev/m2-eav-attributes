/**
 * Shows the fields of the attribute form that fit to the input type.
 *
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'uiRegistry',
    'domReady!'
], function ($, registry) {
    'use strict';

    // the field with the default value of each input type; options have their default value in the list
    const defaultValueFields = {
            text: 'default_value_text',
            price: 'default_value_text',
            weight: 'default_value_text',
            textarea: 'default_value_textarea',
            texteditor: 'default_value_textarea',
            date: 'default_value_date',
            datetime: 'default_value_datetime',
            boolean: 'default_value_yesno'
        },
        optionTypes = ['select', 'multiselect'],
        htmlTypes = ['text', 'textarea', 'texteditor', 'select', 'multiselect'];

    /**
     * Shows or hides the row of a field, if the form has it.
     *
     * @param {String} fieldId
     * @param {Boolean} isVisible
     */
    function toggleField(fieldId, isVisible) {
        $('#' + fieldId).closest('.admin__field').toggle(isVisible);
    }

    /**
     * Shows or hides the list of the options.
     *
     * @param {Boolean} isVisible
     */
    function toggleOptions(isVisible) {
        const panel = $('#manage-options-panel');

        panel.closest('.fieldset').toggle(isVisible);
        panel.toggleClass('selected-type-options', isVisible);

        if (isVisible) {
            registry.get('manage-options-panel', function () {
                panel.trigger('render');
            });
        }
    }

    return function () {
        const inputTypeField = $('#frontend_input'),
            validationField = $('#frontend_class'),
            isValidationLocked = validationField.prop('disabled');

        /** Shows the fields of the selected input type. */
        function update() {
            const inputType = String(inputTypeField.val()),
                isImage = inputType === 'media_image';

            toggleOptions(optionTypes.includes(inputType));

            new Set(Object.values(defaultValueFields)).forEach(function (fieldId) {
                toggleField(fieldId, defaultValueFields[inputType] === fieldId);
            });

            ['is_required', 'is_unique', 'frontend_class'].forEach(function (fieldId) {
                toggleField(fieldId, !isImage);
            });

            toggleField('is_global', inputType !== 'price');
            toggleField('is_html_allowed_on_front', htmlTypes.includes(inputType));
            toggleField('is_wysiwyg_enabled', inputType === 'textarea');

            if (!isValidationLocked) {
                validationField.prop('disabled', inputType !== 'text');

                if (inputType !== 'text') {
                    validationField.val('');
                }
            }
        }

        inputTypeField.on('change', update);
        update();
    };
});
