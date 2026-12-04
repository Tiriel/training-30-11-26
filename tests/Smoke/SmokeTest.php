<?php

namespace App\Smoke;

use App\Factory\UserFactory;
use App\Repository\UserRepository;
use App\Story\LibraryCatalogStory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouterInterface;
use Zenstruck\Foundry\Attribute\ResetDatabase;

#[ResetDatabase]
class SmokeTest extends WebTestCase
{
    private static KernelBrowser $client;

    public static function setUpBeforeClass(): void
    {
        static::$client = static::createClient();
        LibraryCatalogStory::load();
        $user = UserFactory::find(['email' => 'admin@library.local']);

        static::$client->loginUser($user);
    }

    #[DataProvider('provideMethodAndStaticUrl')]
    #[Test]
    public function testPublicUrlIsSuccessful(string $method, string $url): void
    {
        static::$client->request($method, $url);
        if (\in_array(static::$client->getResponse()->getStatusCode(), [301, 302, 307, 308])) {
            static::$client->followRedirect();
        }

        $this->assertSame(200, static::$client->getResponse()->getStatusCode());
    }

    public static function provideMethodAndStaticUrl(): \Generator
    {
        /** @var RouterInterface $router */
        $router = static::getContainer()->get(RouterInterface::class);
        $collection = $router->getRouteCollection();
        static::ensureKernelShutdown();

        foreach ($collection as $routeName => $route) {
            /** @var Route $route */
            $variable = $route->compile()->getVariables();
            if (count(array_diff($variable, array_keys($route->getDefaults()))) > 0) {
                continue;
            }
            if ([] === $methods = $route->getMethods()) {
                $methods[] = 'GET';
            }

            foreach ($methods as $method) {
                yield "$method $routeName" => [$method, $router->generate($routeName)];
            }
        }
    }
}
