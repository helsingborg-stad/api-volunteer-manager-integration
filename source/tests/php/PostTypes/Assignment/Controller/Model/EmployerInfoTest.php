<?php

namespace APIVolunteerManagerIntegration\Tests\PostTypes\Assignment\Controller\Model;

use APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model\EmployerInfo;
use Brain\Monkey;
use Brain\Monkey\Functions;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

/**
 * Brain Monkey loads Patchwork, which breaks Prophecy in tests that run after it in the same process.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class EmployerInfoTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    protected function setUp(): void
    {
        parent::setUp();
        Monkey\setUp();

        Functions\stubTranslationFunctions();
        Functions\stubEscapeFunctions();
        Functions\when('esc_url')->alias([self::class, 'escUrl']);
        Functions\when('get_queried_object_id')->justReturn(1);
        Functions\when('maybe_unserialize')->returnArg();
    }

    protected function tearDown(): void
    {
        Monkey\tearDown();
        parent::tearDown();
    }

    /**
     * @testdox links the employer website
     */
    public function testLinksEmployerWebsite(): void
    {
        $this->givenPostMeta(['employer_website' => 'https://example.com/about']);

        $links = $this->query($this->employerValue('link'), '//a');

        $this->assertCount(1, $links);
        $this->assertSame('https://example.com/about', $links[0]->getAttribute('href'));
        $this->assertSame('https://example.com/about', $links[0]->textContent);
    }

    /**
     * @testdox prints an employer name containing markup as text
     * @dataProvider maliciousEmployerNames
     */
    public function testPrintsEmployerNameAsText(string $name): void
    {
        $this->givenPostMeta(['employer_name' => $name]);

        $value = $this->employerValue('business');

        $this->assertSame([], $this->elementNames($value, '/root/*'), 'The employer name must not produce HTML elements.');
        $this->assertSame($name, $this->parse($value)->documentElement->textContent);
    }

    public static function maliciousEmployerNames(): array
    {
        return [
            'script tag'      => ['<script>alert(1)</script>'],
            'event attribute' => ['<img src=x onerror=alert(1)>'],
        ];
    }

    /**
     * @testdox keeps a malicious employer website inside the link's href
     * @dataProvider maliciousEmployerWebsites
     */
    public function testKeepsMaliciousEmployerWebsiteInsideHref(string $website): void
    {
        $this->givenPostMeta(['employer_website' => $website]);

        $value = $this->employerValue('link');

        $this->assertSame([], $this->elementNames($value, '/root//*[not(self::a)]'), 'Only a link element may be produced.');
        foreach ($this->query($value, '//a') as $link) {
            $this->assertSame(['href'], $this->attributeNames($link), 'The link must have no attribute but href.');
        }
    }

    public static function maliciousEmployerWebsites(): array
    {
        return [
            'breaks out with a script tag' => ["https://example.com/'><script>alert(1)</script>"],
            'breaks out with an attribute' => ["https://example.com/?q='onmouseover=alert(1)//"],
        ];
    }

    /**
     * @testdox does not link an employer website with a javascript: URL
     */
    public function testDoesNotLinkJavascriptUrl(): void
    {
        $this->givenPostMeta(['employer_website' => 'javascript://example.com/%0Aalert(1)']);

        foreach ($this->query($this->employerValue('link'), '//a') as $link) {
            $this->assertStringStartsNotWith('javascript:', strtolower(trim($link->getAttribute('href'))));
        }
    }

    /**
     * Approximates WordPress' esc_url(): a URL with a protocol other than http(s) becomes empty.
     */
    public static function escUrl(string $url): string
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true)
            ? htmlspecialchars($url, ENT_QUOTES, 'UTF-8')
            : '';
    }

    private function givenPostMeta(array $meta): void
    {
        Functions\when('get_post_meta')->justReturn(
            array_map(static fn($value): array => [$value], $meta)
        );
    }

    private function employerValue(string $icon): string
    {
        /** @var array<array{icon: string, value: string}> $employer */
        $employer = (new EmployerInfo())->data()['employer'] ?? [];
        $values   = [];
        foreach ($employer as $item) {
            if ($item['icon'] === $icon) {
                $values[] = $item['value'];
            }
        }

        $this->assertCount(1, $values, "Expected one employer item with the icon '{$icon}'.");

        return $values[0];
    }

    /**
     * @return string[]
     */
    private function elementNames(string $html, string $expression): array
    {
        return array_map(static fn(DOMElement $element): string => $element->nodeName, $this->query($html, $expression));
    }

    /**
     * @return DOMElement[]
     */
    private function query(string $html, string $expression): array
    {
        $elements = [];
        foreach ((new DOMXPath($this->parse($html)))->query($expression) ?: [] as $node) {
            if ($node instanceof DOMElement) {
                $elements[] = $node;
            }
        }

        return $elements;
    }

    /**
     * @return string[]
     */
    private function attributeNames(DOMElement $element): array
    {
        $names = [];
        foreach ($element->attributes ?? [] as $attribute) {
            $names[] = $attribute->nodeName;
        }

        return $names;
    }

    /**
     * Parses an HTML fragment the way a browser would and places it under a <root> element.
     */
    private function parse(string $html): DOMDocument
    {
        $fragment = new DOMDocument();
        @$fragment->loadHTML('<?xml encoding="utf-8"?><body>'.$html.'</body>');

        $document = new DOMDocument();
        $document->loadXML('<root/>');
        foreach ((new DOMXPath($fragment))->query('//body/node() | //head/node()') ?: [] as $node) {
            $document->documentElement->appendChild($document->importNode($node, true));
        }

        return $document;
    }
}
