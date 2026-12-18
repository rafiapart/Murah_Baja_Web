<?php

$files = [
    'vendor/laravel/framework/src/Illuminate/Session/ArraySessionHandler.php',
    'vendor/laravel/framework/src/Illuminate/Session/CacheBasedSessionHandler.php',
    'vendor/laravel/framework/src/Illuminate/Session/CookieSessionHandler.php',
    'vendor/laravel/framework/src/Illuminate/Session/DatabaseSessionHandler.php',
    'vendor/laravel/framework/src/Illuminate/Session/FileSessionHandler.php',
    'vendor/laravel/framework/src/Illuminate/Session/NullSessionHandler.php',
];

$method = <<<'PHP'

    /**
     * Create a new session ID.
     */
    public function create_sid(): string
    {
        return session_create_id() ?: throw new \RuntimeException('Unable to create a session ID.');
    }

    public function validateId(string $sessionId): bool
    {
        return $this->read($sessionId) !== '';
    }

    public function updateTimestamp(string $sessionId, string $data): bool
    {
        return $this->write($sessionId, $data);
    }

PHP;

foreach ($files as $file) {
    $path = dirname(__DIR__).DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $file);
    if (! is_file($path)) {
        continue;
    }

    $contents = file_get_contents($path);
    if (! str_contains($contents, 'use SessionUpdateTimestampHandlerInterface;')) {
        $contents = str_replace('use SessionHandlerInterface;', "use SessionHandlerInterface;\nuse SessionUpdateTimestampHandlerInterface;", $contents);
    }

    $contents = preg_replace_callback(
        '/(class \w+ implements [^\{]+)/',
        fn ($matches) => str_contains($matches[1], 'SessionUpdateTimestampHandlerInterface')
            ? $matches[1]
            : rtrim($matches[1]).', SessionUpdateTimestampHandlerInterface',
        $contents,
        1
    );

    $closingBrace = strrpos($contents, '}');
    if ($closingBrace === false) {
        continue;
    }

    if (! str_contains($contents, 'function create_sid')) {
        $contents = substr($contents, 0, $closingBrace).rtrim($method)."\n}\n";
    } elseif (! str_contains($contents, 'function validateId') || ! str_contains($contents, 'function updateTimestamp')) {
        $timestampMethods = <<<'PHP'

    public function validateId(string $sessionId): bool
    {
        return $this->read($sessionId) !== '';
    }

    public function updateTimestamp(string $sessionId, string $data): bool
    {
        return $this->write($sessionId, $data);
    }
PHP;
        $contents = substr($contents, 0, $closingBrace).rtrim($timestampMethods)."\n}\n";
    }
    file_put_contents($path, $contents);
}

$objectHashFiles = [
    'vendor/laravel/framework/src/Illuminate/Container/Container.php',
    'vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasGlobalScopes.php',
    'vendor/laravel/framework/src/Illuminate/Support/Onceable.php',
];

foreach ($objectHashFiles as $file) {
    $path = dirname(__DIR__).DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $file);
    if (! is_file($path)) {
        continue;
    }

    $contents = file_get_contents($path);
    file_put_contents($path, str_replace('spl_object_hash(', 'spl_object_id(', $contents));
}
