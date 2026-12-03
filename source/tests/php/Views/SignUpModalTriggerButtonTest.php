<?php

namespace APIVolunteerManagerIntegration\Tests\Views;

use APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model\AssignmentCard;
use APIVolunteerManagerIntegration\Tests\_TestUtils\RendersViews;
use PHPUnit\Framework\TestCase;

class SignUpModalTriggerButtonTest extends TestCase
{
    use RendersViews;

    private const HEADING = 'Volunteer login';

    /**
     * @testdox labels the button that opens the sign up modal with the modal heading
     */
    public function testLabelsTriggerButtonWithModalHeading(): void
    {
        $button = $this->findElement($this->renderSignUpModal(), 'js-show-assignment-sign-up-dialog');

        $this->assertSame(self::HEADING, trim($button->textContent));
        $this->assertSame(self::HEADING, $button->getAttribute('aria-label'));
    }

    /**
     * @testdox keeps the button that opens the sign up modal hidden
     */
    public function testKeepsTriggerButtonHidden(): void
    {
        $button = $this->findElement($this->renderSignUpModal(), 'js-show-assignment-sign-up-dialog');

        $this->assertContains('u-display--none', explode(' ', $button->getAttribute('class')));
    }

    private function renderSignUpModal(): \DOMXPath
    {
        return $this->renderView('source/views', 'volunteer-assignment.modal.sign-up', [
            'viewModel' => (object) [
                'id'                 => 'assignment-sign-up-modal-1',
                'heading'            => self::HEADING,
                'closeButtonText'    => 'Close',
                'assignment'         => new AssignmentCard('Beach cleanup', null, false),
                'labels'             => [],
                'volunteerApiUri'    => 'https://example.com/api',
                'volunteerAppSecret' => 'secret',
                'signOutUrl'         => 'https://example.com/sign-out',
                'registrationUrl'    => 'https://example.com/register',
            ],
        ]);
    }
}
