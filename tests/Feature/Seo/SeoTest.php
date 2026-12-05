<?php

use App\Models\Page;
use App\Models\Product;
use App\Support\Site;
use Database\Seeders\DemoCatalogSeeder;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(DemoCatalogSeeder::class);
});

/** The structured data printed on a page. */
function schemaOf(string $html): array
{
    preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $match);

    return collect(json_decode($match[1] ?? '{}', true)['@graph'] ?? [])->keyBy('@type')->all();
}

it('lists visible pages in the sitemap and leaves out hidden ones', function () {
    [$shown, $hidden] = Product::published()->take(2)->get()->all();
    $hidden->update(['is_active' => false]);
    Page::create(['slug' => 'careers', 'title' => 'Careers', 'body' => 'Join us.', 'is_published' => true]);
    Page::create(['slug' => 'secret', 'title' => 'Secret', 'body' => 'Draft.', 'is_published' => false]);

    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('application/xml');
    expect(simplexml_load_string($response->getContent()))->not->toBeFalse();
    $response->assertSee('/product/'.$shown->slug.'<', false)->assertDontSee('/product/'.$hidden->slug.'<', false)
        ->assertSee('/page/careers', false)->assertDontSee('/page/secret', false)->assertDontSee('/cart', false);
});

it('keeps search engines out of copies that are not live', function () {
    $this->get('/robots.txt')->assertOk()->assertSee("Disallow: /\n", false);

    app()->detectEnvironment(fn () => 'production');

    $this->get('/robots.txt')->assertSee('Disallow: /admin')->assertSee('/sitemap.xml');
});

it('describes a product to search engines without made-up ratings', function () {
    $product = Product::published()->first();
    $product->update(['name' => 'Cable </script><script>alert(1)</script>', 'stock' => 0, 'is_preorder' => false]);

    $response = $this->get('/product/'.$product->slug)->assertOk()->assertDontSee('<script>alert(1)', false);
    $schema = schemaOf($response->getContent());

    expect($schema['Product']['name'])->toBe($product->name)
        ->and($schema['Product']['offers']['price'])->toBe($product->price)
        ->and($schema['Product']['offers']['priceCurrency'])->toBe('BDT')
        ->and($schema['Product']['offers']['availability'])->toBe('https://schema.org/OutOfStock')
        ->and($schema['Product'])->not->toHaveKey('aggregateRating')
        ->and($schema['BreadcrumbList']['itemListElement'])->toHaveCount(4);
});

it('uses the editable home page search text and verification code', function () {
    Site::save(['home_title' => 'Buy computers in Dhaka', 'home_description' => 'Our own words.', 'google_verification' => 'abc123']);

    $response = $this->get('/')->assertOk()
        ->assertSee('<title>Buy computers in Dhaka | Bestow Tech BD</title>', false)
        ->assertSee('content="Our own words."', false)
        ->assertSee('<meta name="google-site-verification" content="abc123">', false);

    expect(schemaOf($response->getContent()))->toHaveKeys(['ComputerStore', 'WebSite']);
});

it('gives each listing page its own address', function () {
    $this->get('/best-sellers?page=2')->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/best-sellers').'?page=2">', false)
        ->assertSee('(Page 2)');
    $this->get('/best-sellers?page=1')->assertSee('<link rel="canonical" href="'.url('/best-sellers').'">', false);
    $this->get('/campaign')->assertSee('<link rel="canonical" href="'.url('/campaign/winter').'">', false);
});

it('lets browsers reuse an unchanged catalog', function () {
    $etag = $this->get('/catalog.json')->assertOk()->assertHeader('X-Robots-Tag', 'noindex')->headers->get('ETag');

    expect($etag)->not->toBeEmpty();
    $this->get('/catalog.json', ['If-None-Match' => $etag])->assertStatus(304);

    Product::published()->first()->update(['price' => 12345]);

    $this->get('/catalog.json', ['If-None-Match' => $etag])->assertOk();
});

it('keeps demo reviews out of search results', function () {
    $this->get('/reviews')->assertSee('<meta name="robots" content="noindex, follow">', false);
});

it('still shows the not found page', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee('noindex', false);
});
