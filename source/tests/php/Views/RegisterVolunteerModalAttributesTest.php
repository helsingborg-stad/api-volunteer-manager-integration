<?php

namespace APIVolunteerManagerIntegration\Tests\Views;

use APIVolunteerManagerIntegration\Tests\_TestUtils\RendersViews;
use PHPUnit\Framework\TestCase;

class RegisterVolunteerModalAttributesTest extends TestCase
{
    use RendersViews;

    private const URL = 'https://example.com/path';

    /**
     * @testdox keeps the volunteer API URI intact
     * @dataProvider urls
     */
    public function testKeepsVolunteerApiUriIntact(string $url): void
    {
        $form = $this->renderVolunteerForm(['volunteerApiUri' => $url]);

        $this->assertSame($url, $form->getAttribute('data-volunteer-api-uri'));
        $this->assertSame(self::URL, $form->getAttribute('data-sign-out-url'));
    }

    /**
     * @testdox keeps the sign out URL intact
     * @dataProvider urls
     */
    public function testKeepsSignOutUrlIntact(string $url): void
    {
        $form = $this->renderVolunteerForm(['signOutUrl' => $url]);

        $this->assertSame($url, $form->getAttribute('data-sign-out-url'));
        $this->assertSame(self::URL, $form->getAttribute('data-volunteer-api-uri'));
    }

    public static function urls(): array
    {
        return [
            'with a space'                  => ['https://example.com/sign out'],
            'with quotes'                   => ['https://example.com/?a="b"&c=\'d\''],
            'with a space and an attribute' => ['https://example.com/ onclick=alert(1)'],
            'empty'                         => [''],
        ];
    }

    private function renderVolunteerForm(array $registerVolunteerForm): \DOMElement
    {
        $html = $this->renderView('source/php/Modularity/VolunteerForm/views', 'modal.register-volunteer', [
            'viewModel' => (object) [
                'heading'               => 'Volunteer Registration',
                'id'                    => 'volunteer-registration-dialog',
                'registerVolunteerForm' => array_merge([
                    'labels'          => [],
                    'volunteerApiUri' => self::URL,
                    'signOutUrl'      => self::URL,
                ], $registerVolunteerForm),
            ],
        ]);

        $form = $this->findElement($html, 'js-volunteer-form');
        $this->assertFalse($form->hasAttribute('onclick'), 'A URL must not add attributes to the volunteer form.');

        return $form;
    }
}
