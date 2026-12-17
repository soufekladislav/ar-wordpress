# AR WordPress — Adrenaline Race

**0.1.0-beta.2 — druhá DEV maketa, nikoli produkční migrace.**

Samostatné AR Theme a instalační plugin AR WordPress (Builder) nad WordPressem. Odvozeno z Fresh WordPress 0.2.0-beta.1, s převzatým společným design-token CSS, mobilním menu a základem instalátoru. Elementor není potřeba.

## Nasazení na DEV

1. Připrav samostatný WordPress 6.4+ s PHP 7.4+ (doporučeno 8.3/8.4), záloha databáze a souborů. Nastav neveřejný DEV / staging, ideálně bez indexace a s omezeným přístupem.
2. Aktivuj WooCommerce (pro vzorové produkty); nastav českou měnu a testovací platební metody. Nepřipojuj DEV k ostrým platebním klíčům, dodavatelským feedům ani expedici.
3. **Pluginy → Instalace pluginů → Nahrát plugin**: `download/ar-wordpress-0.1.0-beta.2.zip`, aktivuj.
4. **Vzhled → AR WordPress**, zaškrtni vzorová data (pokud chceš), potvrď zálohu a spusť instalaci. Aktivuje AR Theme; pokud host zakazuje přímý zápis, nainstaluj samostatný `ar-theme-0.1.0-beta.2.zip` přes Vzhled → Šablony a opakuj.
5. Ověř web podle [testovacího scénáře](docs/DEV-test.md). Produkční web se nemění.

Na doméně adrenalinerace.eu i www.adrenalinerace.eu je instalátor blokován. Na jiných doménách vyžaduje WordPress environment local/development/staging, nebo jasně vývojový hostname (dev.*, staging.*, test.*, *.test, localhost). Instalace se nespouští automaticky při aktivaci pluginu.

## Struktura

- `themes/ar-theme/` — samostatná kanonická WordPress šablona.
- `plugins/ar-wordpress/` — Builder, struktura stránek a testovací data.
- `download/` — sestavené ZIPy a manifest s kontrolními součty.
- `scripts/build.py` — deterministické sestavení a zabalení šablony do Builderu.
- `tests/check_packages.py` a CI — kontrola obsahu, lint, testovací scénář.
- `docs/DEV-test.md` — postup ověření a hranice pilotu.

Při opakované instalaci Builder nepřepisuje existující stránky ani produkty. Zálohuje původní aktivní šablonu a nastavení titulní stránky; obnova neodstraňuje nově vytvořený obsah. Existující WordPress/WooCommerce systémové stránky používá beze změny. Produkční migrace bude zvláštní samostatný krok až po DEV ověření.

## Beta.2
Nová homepage s původními fotografiemi AR, lokálním Poppins, navigací a službami Adrenaline Live, Pája, Fresh Event, WooCommerce a Premium. Samostatnou offline maketu sestaví `python3 scripts/preview.py`. Při aktualizaci z beta.1 nahraj nový ZIP pluginu, potvrď nahrazení, otevři Vzhled → AR WordPress a opakuj instalaci (bez vzorových dat, pokud už je máš). Pokud má WP přímý zápis, nahradí známou beta.1 šablonu a starou uloží do wp-content/upgrade/ar-theme-backup-*. Jinak aktualizuj i samostatné téma ZIP.
