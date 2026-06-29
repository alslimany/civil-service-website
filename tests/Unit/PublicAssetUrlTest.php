<?php

namespace Tests\Unit;

use App\Support\PublicAssetUrl;
use PHPUnit\Framework\TestCase;

class PublicAssetUrlTest extends TestCase
{
    public function test_it_converts_absolute_storage_urls_to_relative_paths(): void
    {
        $url = PublicAssetUrl::normalize('http://127.0.0.1:8000/storage/media/1/icon.png');

        $this->assertSame('/storage/media/1/icon.png', $url);
    }

    public function test_it_keeps_relative_storage_paths_unchanged(): void
    {
        $url = PublicAssetUrl::normalize('/storage/media/1/icon.png');

        $this->assertSame('/storage/media/1/icon.png', $url);
    }

    public function test_it_keeps_external_urls_unchanged(): void
    {
        $url = PublicAssetUrl::normalize('https://example.com/image.jpg');

        $this->assertSame('https://example.com/image.jpg', $url);
    }

    public function test_it_builds_relative_storage_paths(): void
    {
        $url = PublicAssetUrl::forStoragePath('editor/posts/example.jpg');

        $this->assertSame('/storage/editor/posts/example.jpg', $url);
    }
}
