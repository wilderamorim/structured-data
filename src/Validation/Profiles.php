<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use InvalidArgumentException;

/**
 * A set of rule profiles, indexed by name.
 */
final class Profiles
{
    private static ?self $bundled = null;

    /** @var array<string, Profile> */
    private array $profiles = [];

    public function __construct(Profile ...$profiles)
    {
        foreach ($profiles as $profile) {
            $this->profiles[$profile->name] = $profile;
        }
    }

    /**
     * The profiles shipped with the package.
     */
    public static function bundled(): self
    {
        return self::$bundled ??= self::fromDirectory(__DIR__ . '/Rules');
    }

    /**
     * Each PHP file returns one definition; the file name is the profile name.
     *
     * @throws InvalidArgumentException for a file that is not a well formed profile
     */
    public static function fromDirectory(string $directory): self
    {
        $profiles = [];

        foreach (glob($directory . '/*.php') ?: [] as $file) {
            $name = basename($file, '.php');
            $definition = require $file;

            $profiles[] = Profile::fromArray($name, is_array($definition) ? $definition : []);
        }

        return new self(...$profiles);
    }

    public function get(string $name): ?Profile
    {
        return $this->profiles[$name] ?? null;
    }

    /**
     * @return array<string, Profile>
     */
    public function all(): array
    {
        return $this->profiles;
    }
}
