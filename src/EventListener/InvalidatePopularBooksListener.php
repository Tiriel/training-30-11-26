<?php

namespace App\EventListener;

use App\Event\LoanCreatedEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Contracts\Cache\TagAwareCacheInterface;

#[AsEventListener]
final class InvalidatePopularBooksListener
{
    public function __construct(private TagAwareCacheInterface $cache) {}

    public function __invoke(LoanCreatedEvent $event): void
    {
        // the ordering *may* have shifted — cheapest correct answer is to re-read
        $this->cache->invalidateTags(['popular-books']);
    }
}
