<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Read-only SEO checks for /sitemap.xml and /robots.txt.
 * These make no database writes (no RefreshDatabase), so they are safe to run
 * against any environment.
 */
class SeoSitemapRobotsTest extends TestCase
{
    public function test_robots_txt_is_public_plain_text_and_blocks_admin(): void
    {
        $res = $this->get('/robots.txt');

        $res->assertOk();
        $this->assertStringContainsString('text/plain', (string) $res->headers->get('Content-Type'));
        $res->assertSee('Disallow: /admin', false);
        $res->assertSee('Allow: /', false);
        $res->assertSee('Sitemap:', false);
    }

    public function test_sitemap_is_valid_xml_and_returns_200(): void
    {
        $res = $this->get('/sitemap.xml');

        $res->assertOk();
        $this->assertStringContainsString('xml', (string) $res->headers->get('Content-Type'));

        $body = $res->getContent();
        $this->assertStringContainsString('<urlset', $body);

        // Must be well-formed XML.
        $xml = @simplexml_load_string($body);
        $this->assertNotFalse($xml, 'Sitemap is not valid XML.');
    }

    public function test_sitemap_omits_changefreq_and_priority(): void
    {
        $body = $this->get('/sitemap.xml')->getContent();

        $this->assertStringNotContainsString('<changefreq>', $body);
        $this->assertStringNotContainsString('<priority>', $body);
    }

    public function test_sitemap_lists_homepage_and_never_admin_urls(): void
    {
        $body = $this->get('/sitemap.xml')->getContent();

        $this->assertStringContainsString('<loc>' . route('home'), $body);
        $this->assertStringNotContainsString('/admin', $body);
    }
}
