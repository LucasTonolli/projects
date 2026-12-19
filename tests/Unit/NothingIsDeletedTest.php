<?php

/*
 * hub-regras: "Nada é apagado". No Action deletes ideas, projects or anything else.
 */
test('actions never delete records', function () {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__, 2).'/app/Actions'));

    $offenders = collect(iterator_to_array($files))
        ->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'php')
        ->filter(fn (SplFileInfo $file): bool => preg_match('/->\s*(delete|forceDelete|forceDeleteQuietly|truncate)\s*\(/', file_get_contents($file->getPathname())) === 1)
        ->map(fn (SplFileInfo $file): string => $file->getFilename())
        ->values()
        ->all();

    expect($offenders)->toBe([]);
});
