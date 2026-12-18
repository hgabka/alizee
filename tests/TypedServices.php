<?php

namespace App\Tests;

use Symfony\Component\HttpFoundation\Response;

/**
 * Typed access to the services of the test container and to the body of a response: the container returns
 * "object" and a response "string|false", the tests need the real types.
 */
trait TypedServices
{
    /**
     * @template T of object
     *
     * @param class-string<T> $type
     * @param null|string     $id   the service id, when it is not the class name
     *
     * @return T
     */
    private static function service(string $type, ?string $id = null): object
    {
        $service = self::getContainer()->get($id ?? $type);
        self::assertInstanceOf($type, $service);

        return $service;
    }

    private static function body(Response $response): string
    {
        $content = $response->getContent();
        self::assertIsString($content);

        return $content;
    }
}
