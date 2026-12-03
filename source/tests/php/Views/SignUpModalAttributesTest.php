<?php

namespace APIVolunteerManagerIntegration\Tests\Views;

use APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model\AssignmentCard;
use APIVolunteerManagerIntegration\Tests\_TestUtils\RendersViews;
use PHPUnit\Framework\TestCase;

class SignUpModalAttributesTest extends TestCase
{
    use RendersViews;

    private const URL = 'https://example.com/path';

    /**
     * @testdox keeps the sign out URL intact
     * @dataProvider urls
     */
    public function testKeepsSignOutUrlIntact(string $url): void
    {
        $form = $this->renderSignUpForm(['signOutUrl' => $url]);

        $this->assertSame($url, $form->getAttribute('data-sign-out-url'));
        $this->assertSame(self::URL, $form->getAttribute('data-registration-url'));
    }

    /**
     * @testdox keeps the registration URL intact
     * @dataProvider urls
     */
    public function testKeepsRegistrationUrlIntact(string $url): void
    {
        $form = $this->renderSignUpForm(['registrationUrl' => $url]);

        $this->assertSame($url, $form->getAttribute('data-registration-url'));
        $this->assertSame(self::URL, $form->getAttribute('data-sign-out-url'));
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

    private function renderSignUpForm(array $viewModel): \DOMElement
    {
        $html = $this->renderView('source/views', 'volunteer-assignment.modal.sign-up', [
            'viewModel' => (object) array_merge([
                'id'                 => 'assignment-sign-up-modal-1',
                'heading'            => 'Volunteer login',
                'closeButtonText'    => 'Close',
                'assignment'         => new AssignmentCard('Beach cleanup', null, false),
                'labels'             => [],
                'volunteerApiUri'    => self::URL,
                'volunteerAppSecret' => 'secret',
                'signOutUrl'         => self::URL,
                'registrationUrl'    => self::URL,
            ], $viewModel),
        ]);

        $form = $this->findElement($html, 'js-assignment-sign-up');
        $this->assertFalse($form->hasAttribute('onclick'), 'A URL must not add attributes to the sign up form.');

        return $form;
    }
}
