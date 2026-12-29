# Infrangible EAV Attributes

Adds admin pages for the attributes of categories, customers and customer addresses. Standard Magento only has them for
products; all other attributes have to be added by a developer.

## Attributes

The pages are found under Stores > Attributes > Category, Customer and Address. They work like the ones for product
attributes: attributes can be created, edited and, if they are not part of Magento, deleted. Users need the permission
for product attributes (Stores > Attributes > Product).

All attributes have a label for each store view, an input type, a default value, "Values Required", "Unique Value" and
an input validation. Attributes with the input types "Dropdown" and "Multiple Select" have a list of options.

### Category attributes

- Scope: whether the value can differ for each store view or website
- Position, Use in Search, Allow HTML Tags on Storefront
- WYSIWYG Enabled: text areas get the editor of Magento. This is the same as the input type "Text Editor".
- Additional input types: Price and Media Image

The form of the categories (Catalog > Categories) shows the attributes in the section "Additional Attributes", sorted by
their position. This also applies to attributes that were created by a setup script. Not shown are

- attributes that already have a field in the form, from Magento or another module,
- the internal attributes of Magento, for example the path of the category,
- attributes that are not visible (`is_visible` is 0). A setup script can hide an attribute this way.
- attributes that do not belong to the attribute set of the categories, because Magento does not save their values.

### Customer and address attributes

- Customer Forms: the forms that contain the attribute. If no form is selected, the attribute is not shown anywhere.
  Assignments to forms of other extensions, which are not in the list, are kept.
- Sort Order, and Multiline Count for attributes with several lines
- Customer attributes only: whether the attribute is used and shown in the list of the customers in the admin, and
  whether customers can be filtered and searched by it

## Attribute codes

If no code is entered, it is created from the default label. Codes that Magento needs itself, for example names of
columns in the table of the customers, are rejected, because their values would be mixed up.

## Good to know

- In the admin, Magento shows customer attributes in the form of the customers by itself. The registration and account
  pages of the shop only contain a new attribute if the theme or another module adds the field. The same applies to the
  output of category attributes in the shop.
- New attributes are added to the default attribute set of their entity, because Magento does not save their values
  otherwise. When updating from version 1, this is done for the category attributes that were created with it.
- New category attributes do not create a field in the search index of the products.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-eav-attributes
bin/magento module:enable Infrangible_EavAttributes
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible EAV Attributes is licensed under the MIT License - see the LICENSE file for details.
