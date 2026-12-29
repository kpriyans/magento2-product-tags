# Product Tags for Magento 2 (Hyva compatible)

Let logged-in customers organise products **their own way**: add personal
tags like `#office`, `#gift` or `#gym` on any product page, see all tags in
**My Account → My Product Tags**, and click a tag to browse every product
under it.

Built by [Priyanshu Kumar](https://github.com/kpriyans), Magento 2 / Adobe
Commerce developer.

## Features

- **Product page "My Tags" box** — add a tag, see your tags on that product,
  remove a tag, with autocomplete of your existing tags (`<datalist>`)
- **My Account → My Product Tags** — all your tags with product counts
- **Click a tag → product grid** — image, name, price, remove-from-tag
- **Private by design** — tags belong to one customer; every read/write is
  ownership-checked, another customer's tag ID returns "does not exist"
- **No duplicates** — `Office Wear`, `office wear` and `  OFFICE   WEAR `
  reuse one tag (normalized name + unique index); re-assigning is a no-op
- **Hyva-first frontend** — Tailwind classes + Alpine.js (`x-data`, `x-show`),
  no RequireJS/Knockout/jQuery; plain HTML forms, so it also works on Luma
- **Admin config** — enable/disable, max tags per product, max tag length,
  ACL-protected (**Stores → Configuration → Priyanshu → Product Tags**)
- **Service contract** — `ProductTagManagementInterface` for reuse in custom
  code, GraphQL/headless layers or themes
- **Clean uninstall data model** — declarative schema, FK cascade when a
  customer, product or tag is deleted
- Framework-independent `TagNormalizer` with unit tests

## How it works

| Step | Where |
| --- | --- |
| Customer opens a product | "My Tags" box under the buy area |
| Types `office`, clicks **Add Tag** | `POST producttags/tag/assign` (form-key protected) |
| Tag created/reused + product linked | `priyanshu_product_tag` + `priyanshu_product_tag_item` |
| My Account → My Product Tags | Tag chips with counts |
| Clicks `#office` | `producttags/tag/view/id/<id>` product grid |

Guests see a log-in prompt instead of the form.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.x
- PHP 8.1+
- Hyva theme recommended (works on Luma too, unstyled Tailwind classes)

## Installation

### Manual (app/code)

```bash
mkdir -p app/code/Priyanshu/ProductTags
# copy this repository's contents into that directory, then:
bin/magento module:enable Priyanshu_ProductTags
bin/magento setup:upgrade
bin/magento cache:flush
```

### Composer (once published to Packagist)

```bash
composer require priyanshu/module-product-tags
bin/magento module:enable Priyanshu_ProductTags
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

**Stores → Configuration → Priyanshu → Product Tags**

| Setting | Default | Description |
| --- | --- | --- |
| Enable Product Tags | Yes | Show/hide the whole feature |
| Max Tags Per Product | 10 | Per customer, stops tag spam |
| Max Tag Length | 32 | Characters |

## Usage in custom code

```php
use Priyanshu\ProductTags\Api\ProductTagManagementInterface;

class Example
{
    public function __construct(
        private readonly ProductTagManagementInterface $tagManagement
    ) {
    }

    public function tagProduct(int $customerId, int $productId): void
    {
        $this->tagManagement->assignTag($customerId, $productId, 'office');
        $tags = $this->tagManagement->getCustomerTagsWithCounts($customerId);
    }
}
```

## Database schema

- `priyanshu_product_tag` — `tag_id`, `customer_id` (FK → `customer_entity`,
  cascade), `name`, `normalized_name`, timestamps;
  unique (`customer_id`, `normalized_name`)
- `priyanshu_product_tag_item` — `item_id`, `tag_id` (FK, cascade),
  `product_id` (FK → `catalog_product_entity`, cascade), `created_at`;
  unique (`tag_id`, `product_id`)

## Security notes

- Login required for every tag page/action; guests are redirected to log in
- All mutations are POST + Magento form-key validation
- Tag names are validated (letters/numbers/space/dash/underscore) and escaped
  on output
- Ownership is checked server-side on view/remove/delete; tag IDs of other
  customers are indistinguishable from missing tags

## Tests

```bash
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist \
  app/code/Priyanshu/ProductTags/Test/Unit
```

## Screenshots

<!-- TODO: add real screenshots after installing on a Hyva demo store -->
| Product page | My Account tags | Tag products |
| --- | --- | --- |
| _Placeholder_ | _Placeholder_ | _Placeholder_ |

## Roadmap

- AJAX assign/remove without page reload (Hyva `fetch` + JSON controller)
- Category/listing page quick-tag button
- GraphQL queries/mutations for headless storefronts
- Admin grid of most-used tags (aggregated, privacy-safe)

## License

MIT
