<?php
/**
 * Quince
 *
 * @author    Quince Project <quinceproject@proton.me>
 * @copyright Since 2026 Marcin Gajewski
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */

declare(strict_types=1);

namespace Quince\Omnibus\Model;

if (!defined('_PS_VERSION_')) {
    exit;
}

use Configuration;
use Db;
use Group;

/**
 * Czy odwiedzający może zobaczyć cenę produktu i według której grupy ją liczyć.
 *
 * Historia cen i nota „najniższa cena” pokazują ceny, więc obowiązują je te
 * same zasady, co cenę na stronie. Inaczej publiczny adres wykresu oddawałby
 * cenę, którą sklep ukrywa (tryb katalogowy, grupa bez cen, produkt
 * z wyłączonym „Pokaż cenę”).
 */
final class PriceVisibility
{
    /**
     * Grupa, według której rdzeń liczy ceny bieżącemu odwiedzającemu.
     *
     * Ta sama funkcja, której rdzeń używa przy cenach (`Group::getCurrent`).
     * Dla gościa daje grupę „Odwiedzający” (config.inc.php przestawia ją
     * nowemu `Customer`), dla zalogowanego jego grupę domyślną.
     */
    public static function groupId(): int
    {
        return (int) Group::getCurrent()->id;
    }

    /**
     * Czy sklep ukrywa cenę tego produktu przed bieżącym odwiedzającym.
     *
     * `isCatalogMode()` rdzenia obejmuje tryb katalogowy, grupę bez cen
     * i ograniczenie kraju. Do tego pole „Pokaż cenę” produktu w tym sklepie.
     */
    public static function hidden(int $idProduct, int $idShop): bool
    {
        if (Configuration::isCatalogMode()) {
            return true;
        }

        $pokaz = Db::getInstance()->getValue(
            'SELECT `show_price` FROM `' . _DB_PREFIX_ . 'product_shop`
              WHERE `id_product` = ' . (int) $idProduct . ' AND `id_shop` = ' . (int) $idShop
        );

        return $pokaz === false || !(int) $pokaz;
    }
}
