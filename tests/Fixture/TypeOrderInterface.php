<?php
declare(strict_types=1);

namespace StarInterop\Stardoc\Fixture;

interface TypeOrderInterface
{
    public const null|int|string MIXED_CONST = null;

    public null|int|string $unionProp { get; }

    public ?Thing $nullableProp { get; }

    /**
     * Property documented with a @var annotation.
     *
     * @var string|int|null
     */
    public null|int|string $annotatedProp { get; }

    /**
     * @param array<int, mixed>|string $b
     */
    public function unionArgs(
        null|bool|Thing $a,
        string|array $b,
    ) : null|int|string;

    public function intersection(Thing&Other $c) : Thing&Other;

    /**
     * @param SEEK_CUR|SEEK_SET|SEEK_END $whence
     */
    public function withGlobalConstDefault(
        int $offset,
        int $whence = SEEK_SET,
    ) : void;

    public function withClassConstDefault(
        null|int|string $value = self::MIXED_CONST,
    ) : void;

    public function byRef(int &$x) : void;

    /**
     * @param array<int, mixed> $items
     */
    public function withLiteralDefaults(
        int $n = 5,
        string $s = 'foo',
        bool $b = true,
        ?Thing $t = null,
        array $items = [],
    ) : void;

    /**
     * @template T of object
     * @param class-string<T>|string $name
     * @return ($name is class-string<T> ? T : object)
     */
    public function conditionalReturn(string $name) : object;
}
