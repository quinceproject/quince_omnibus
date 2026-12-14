# Changelog

All notable changes to this module are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the versioning follows
[Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.1.9] - 2026-12-14

### Added

- **Latvian and Estonian translations.** The module now ships in Polish and eleven more
  languages.

### Fixed

- **Admin menu tab names follow the shop languages.** The tab now has a translatable
  name, and the upgrade re-translates tab names in every installed language.
- **Screen titles are translated.** The title passed to the panel was plain English text.
- **Price log tab translated.**
- **Label tooltip**: no longer shows text typed for another language; the label itself falls
  back to its translated default.

## [0.1.8] - 2026-12-10

### Added

- **Translations in nine languages**: French, Spanish, Italian, German, Czech, Portuguese
  (Portugal), Ukrainian, Lithuanian and Slovak, in `translations/<locale>/`.

## [0.1.7] - 2026-12-09

### Security

- **No price history where the shop hides the price**: the price chart address and the
  "lowest price" note return nothing in catalog mode, for a customer group that does not
  see prices, and for a product with "Show price" turned off. Before, the chart address
  returned 30 days of prices for any active, visible product, so a hidden price could be
  read from it. The customer group is taken the same way the core takes it for prices
  (`Group::getCurrent`).

## [0.1.6] - 2026-11-23

### Added

- Hook `actionQuincePriceDropped` for other modules: called when the module records a
  price lower than the previous one, with the product, the variant, the shop and both
  prices (for the default customer group). Quince Notifuse uses it to tell customers
  that a product from their favourites or cart got cheaper. Recording prices works as
  before.

## [0.1.5] - 2026-11-16

### Changed

- New module logo: the letter Q in the project gradient.
- Files in `src/` stop when opened directly instead of through PrestaShop.

## [0.1.4] - 2026-11-15

### Security

- The price history chart returns nothing for a product that is inactive or hidden.
- The CSV export neutralises cells a spreadsheet would read as formulas.
- Front controllers refuse to run when opened directly.

## [0.1.3] - 2026-11-15

### Security

- Every back-office screen of the module checks the employee's permissions. Before,
  any logged-in employee, whatever their profile, could open the module's screens,
  import price history and delete it. The screens now belong to the module's own menu
  tab (`AdminQuinceOmnibus`): grant it to a profile under **Advanced Parameters → Team →
  Permissions**. SuperAdmin needs nothing. A profile that had access through the hidden
  `AdminQuince` tab needs access to this tab now.

## [0.1.2] - 2026-11-10

### Changed

- An empty value in a table shows a hyphen instead of a long dash.

## [0.1.1] - 2026-11-10

### Added

- Polish translation of every text the module shows, in the back office and in the shop.

### Changed

- Texts no longer use long dashes.

## [0.1.0] - 2026-11-10

First public release.

### Added

- Price log: every price change of a product and its variants is recorded, either at
  the moment it happens or from a daily schedule address.
- Lowest price note on the product page and on product cards in lists, for a period
  of 30 to 365 days, gross or net, on discounted products only or on every product.
- Optional additions to the note: the difference in percent, an explanation on hover
  and a price history chart in a window over the page.
- Categories excluded from recording and from the note.
- Log screen with filters, CSV export and import, recording all current prices at
  once, deleting selected entries and clearing out entries past the retention period.
- Declared dependency on Quince Engine.
