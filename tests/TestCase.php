<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Every test writes uploads and seeded demo images to throwaway disks,
        // never to the real storage/app folders used by the local site.
        Storage::fake('public');
        Storage::fake('local');
    }
}
