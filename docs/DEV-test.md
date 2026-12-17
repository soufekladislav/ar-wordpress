# DEV test a mapování

## Co zůstává stejné
WordPress, WooCommerce a pluginy Fresh Event, Fresh Community, Fresh Advisor, Fresh Affiliate. Téma se přepíná až výslovným spuštěním Builderu. Beta.2 používá optimalizované lokální kopie loga a 19 vybraných vlastních fotografií z dodaných Elementor šablon / exportu WP; žádné hromadné kopírování uploads. Poppins, zelená #A0C527, růžová #E5175D, tmavá #111, světlá #F6F6F6. Další náhledy článků mohou používat původní URL; ověř před produkční migrací.

## Mapování existujících cest a shortcodů
| Stránka | Cesta | Napojení |
|---|---|---|
| Titulní | /homepage/ (front page) | 3 věty, Live, akce, komunita, Pája, výbava |
| Live | /ze-sveta-sportu/ | nativní články a rubriky + odkaz TV |
| TV | /live-tv/ | adrenaline_life_tv |
| Události | /udalosti/ | fresh_event_browser limit="100" |
| Přidat událost | /pridat-udalost/ | fresh_event_submit |
| Komunita | /app/ | ar_live |
| Premium | /premium/ | ar_live_premium |
| Nástroje | /jidelnicek/, /hory/, /zoo/, /energeticka-kalkulacka/ | ar_jidelnicek, ar_hory, ar_zoo, ar_kalkulacka |
| Pája | homepage, obchod, článek | fresh_advisor_button |
| Obchod | WooCommerce shop ID | nativní WooCommerce archivy, detail, košík, pokladna, účet |
| Partnerský program | /pro-partnery/ | prezentační odkaz na existující info; bez nového provizního systému |

Neaktivní shortcody mají výslovný fallback. Existence shortcodu sama nepotvrzuje funkčnost ani zabezpečení Premium. Pochod Bohemia není v navigaci a nic se nemaže. Žádné nové uživatelské role, newsletterové formuláře, affiliate výpočty ani nezávislé placené členství. Nativní WooCommerce detail není zatím ekvivalent specializovaných šablon BICI, fresh event gallery/registration, checkout fresh_shop_onepage, Sales Flow; aktivní integrace se na DEV musí jednotlivě prověřit. 

## Akceptace
- [ ] Čistý testovací WP: aktivace Builderu sama nic nepřepne.
- [ ] Instalace s WooCommerce vytvoří 5 produktů se SKU AR-DEV-* a 10 ukázek vlastních článků (krátký náhled s odkazem na původní plnou verzi); měna dle nastavení WooCommerce.
- [ ] Druhý běh bez duplikace, bez změny existujících stránek a produktů.
- [ ] Mobil 375 px a desktop 1440 px: navigace, titulka, fotky, čitelnost, klávesnice.
- [ ] Live, rubriky, vyhledávání, článek a komentáře.
- [ ] Kategorie, produkt, přidání do košíku, checkout pouze v testovacím režimu; žádná skutečná platba.
- [ ] Zapni stávající pluginy na DEV; zkontroluj všechny uvedené shortcody i přihlášeného a nepřihlášeného uživatele.
- [ ] Obnova přepne původní šablonu a její front-page volby; vytvořené DEV položky zůstanou.
- [ ] Na produkční doméně instalátor odmítne akci.
- [ ] Změř Lighthouse/Core Web Vitals před a po; nepředpokládej zrychlení bez měření.

## Výsledky kontroly
Beta.1 prošla CI kontrolou PHP syntaxe, JavaScriptu a balíčků i WordPress smoke testem. Beta.2 rozšiřuje smoke test o aktualizaci známé předchozí verze a zálohu. Automatizovaný WordPress smoke test v CI ověřuje čistou instalaci s WooCommerce, opakovaný import, zachování existující stránky, rollback a render titulky. Výsledek beta.2 ověř v Actions. Ani úspěšný smoke test nenahrazuje test skutečných Fresh integrací a mobilu na AR DEV.
