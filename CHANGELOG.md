# Changelog

## 2.1.0

### Added

- The form of the categories shows all visible attributes that have no field yet in the section "Additional
  Attributes", also attributes that were created by a setup script.

### Fixed

- Images could not be saved in category attributes with the input type "Media Image". The update also corrects existing
  attributes.

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-core` 5.0 and `infrangible/m2-foundation` 3.0.
- The controllers and blocks were restructured. Other code that extends them needs to be adjusted.

### Fixed

- The values of new category attributes were not saved, because the attributes did not belong to an attribute set. The
  update also corrects the category attributes that version 1 created.
- Customer and address attributes could not be saved without error if no form was selected, and the last form could not
  be deselected.
- Saving a customer or address attribute removed it from forms of other extensions.
- The default value "Yes" changed to "No" when an attribute was edited.
- "WYSIWYG Enabled" was not saved for text areas.
- The options of an attribute were not checked for duplicates and empty names.
- Codes that Magento needs itself were not rejected for all entities.
- The script of the form stopped with an error for customer and address attributes.
- After opening an attribute that does not exist, the admin showed the page "404 Error".
- `composer.json` did not require all used modules.

### Added

- Translations into 24 languages
