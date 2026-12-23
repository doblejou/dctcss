<?php

declare(strict_types=1);

require __DIR__ . '/../validation/common.php';
require __DIR__ . '/../validation/css.php';
require __DIR__ . '/../validation/manifest.php';

$root = dirname(__DIR__, 2);
$temp = $argv[1] ?? throw new InvalidArgumentException('Temporary directory required.');
$version = trim(read_file("$root/VERSION"));
$manifest = validate_manifest("$root/src/dctcss-api.json", $version);

################################################
#
#  expect_metadata_error
#
#  Exige el diagnóstico previsto para evitar que otro error dé la prueba por buena.
#
################################################
function expect_metadata_error(string $message, callable $validate): void
{
    try
    {
        $validate();
    }
    catch (RuntimeException $error)
    {
        if ($error->getMessage() === $message) return;
        throw $error;
    }

    fail("Expected validation error: $message");
}

$snapshot = read_file("$root/benchmarks/framework-sizes.txt");
$invalidDate = preg_replace('/^# measured-at: .*/m', '# measured-at: 2026-02-30', $snapshot);
file_put_contents("$temp/invalid-date.txt", $invalidDate);
expect_metadata_error('Invalid benchmark measurement date.', fn() => read_benchmarks("$temp/invalid-date.txt"));

$invalid = $manifest['api'];
$invalid['classes'][0]['minWidth'] = null;
file_put_contents("$temp/invalid-api.json", json_encode($invalid, JSON_THROW_ON_ERROR));
expect_metadata_error('classes[0].minWidth is invalid.', fn() => validate_manifest("$temp/invalid-api.json", $version));

$manifest['tokens'][] = '--dct-test-additive-token';
validate_release_api($manifest, $version);
for ($index = 0; $index < 80; ++$index)
{
    $manifest['tokens'][] = "--dct-test-additive-token-$index";
}

validate_release_api($manifest, $version);
