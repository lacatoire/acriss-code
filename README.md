# Acriss Code

> Decode and translate ACRISS vehicle classification codes in PHP.

[![CI](https://github.com/lacatoire/acriss-code/actions/workflows/phpunit.yml/badge.svg)](https://github.com/lacatoire/acriss-code/actions)
[![Latest Stable Version](https://poser.pugx.org/lacatoire/acriss-code/v)](https://packagist.org/packages/lacatoire/acriss-code)
[![License](https://poser.pugx.org/lacatoire/acriss-code/license)](LICENSE)

A PHP library to **parse**, **validate**, and **translate** [ACRISS codes](https://www.acriss.org/car-codes/) (used by rental companies to describe vehicles). Strongly-typed with PHP 8.2+ enums, multilingual (EN, FR, IT, DE), framework-agnostic.

## Installation

```bash
composer require lacatoire/acriss-code
```

Symfony Flex registers the bundle automatically.

## Usage

### Parse a code

```php
use Acriss\AcrissCodeParser;

$parser = new AcrissCodeParser();
$code = $parser->parse('CDMR');

echo $code->category->value;
```

### Translate a code

```php
use Acriss\AcrissTranslator;

$translator = new AcrissTranslator($symfonyTranslator);
$labels = $translator->translate($code, 'fr');

echo $labels->category;
echo $labels->fuelAirCon;
```

### Full details (parse + translate)

```php
use Acriss\AcrissCodeDetails;

$details = (new AcrissCodeDetails($parser, $translator))->get('CDMR', 'it');

echo $details->translated->transmission; // "Manuale"
```

## Standalone usage (without framework)

```php
use Symfony\Component\Translation\Translator;
use Symfony\Component\Translation\Loader\YamlFileLoader;
use Acriss\AcrissTranslator;

$translator = new Translator('fr');
$translator->addLoader('yaml', new YamlFileLoader());
$translator->addResource('yaml', __DIR__.'/translations/messages.fr.yaml', 'fr');

$acriss = new AcrissTranslator($translator);
```

## Supported locales

`en`, `fr`, `it`, `de` — PRs welcome to add more.

## Testing

```bash
composer install
./vendor/bin/phpunit
```

## License

MIT
