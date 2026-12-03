<?php

namespace APIVolunteerManagerIntegration\Tests\PostTypes\Assignment\Controller\Model;

use APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model\ContactInfo;
use Brain\Monkey;
use Brain\Monkey\Functions;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\TestCase;

/**
 * Brain Monkey loads Patchwork, which breaks Prophecy in tests that run after it in the same process.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class ContactInfoTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private const NAME = 'Jane Doe';
    private const EMAIL = 'jane@example.com';
    private const PHONE = '0701234567';

    protected function setUp(): void
    {
        parent::setUp();
        Monkey\setUp();

        Functions\stubTranslationFunctions();
        Functions\when('get_queried_object_id')->justReturn(1);
        Functions\when('maybe_unserialize')->returnArg();
    }

    protected function tearDown(): void
    {
        Monkey\tearDown();
        parent::tearDown();
    }

    /**
     * @testdox lists the name, email and phone of the first contact
     */
    public function testListsNameEmailAndPhoneOfFirstContact(): void
    {
        $this->givenContacts(['name' => self::NAME, 'email' => self::EMAIL, 'phone' => self::PHONE]);

        $this->assertSame([
            ['value' => self::NAME, 'icon' => 'person'],
            ['value' => self::EMAIL, 'link' => 'mailto:'.self::EMAIL, 'icon' => 'email'],
            ['value' => '070-123 45 67', 'link' => 'tel:+46-70-123-45-67', 'icon' => 'phone'],
        ], array_values((new ContactInfo())->data()['contact']));
    }

    /**
     * @testdox lists only the details a contact has
     * @dataProvider contactsWithMissingDetails
     */
    public function testListsOnlyDetailsContactHas(array $contact, array $expectedIcons): void
    {
        $this->givenContacts($contact);

        $data = (new ContactInfo())->data();

        $this->assertSame($expectedIcons, array_column(array_values($data['contact'] ?? []), 'icon'));
    }

    public static function contactsWithMissingDetails(): array
    {
        return [
            'without name'      => [['email' => self::EMAIL, 'phone' => self::PHONE], ['email', 'phone']],
            'without email'     => [['name' => self::NAME, 'phone' => self::PHONE], ['person', 'phone']],
            'without phone'     => [['name' => self::NAME, 'email' => self::EMAIL], ['person', 'email']],
            'with a null phone' => [['name' => self::NAME, 'email' => self::EMAIL, 'phone' => null], ['person', 'email']],
        ];
    }

    /**
     * @testdox shows no contact info when the contact has no details
     */
    public function testShowsNoContactInfoWhenContactHasNoDetails(): void
    {
        $this->givenContacts([]);

        $this->assertSame([], (new ContactInfo())->data());
    }

    private function givenContacts(array ...$contacts): void
    {
        Functions\when('get_post_meta')->justReturn(['employer_contacts' => [$contacts]]);
    }
}
