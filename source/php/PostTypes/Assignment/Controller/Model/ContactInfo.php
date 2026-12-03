<?php

namespace APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model;

use APIVolunteerManagerIntegration\Helper\PhoneNumber;
use APIVolunteerManagerIntegration\Helper\WP;

class ContactInfo
{
    public function data(): array
    {
        $contacts = WP::getPostMeta('employer_contacts', []);
        $details  = $this->details(is_array($contacts[0] ?? null) ? $contacts[0] : []);

        if (empty($details)) {
            return [];
        }

        return [
            'contact' => $details,
            'title'   => __('Contact', API_VOLUNTEER_MANAGER_INTEGRATION_TEXT_DOMAIN),
        ];
    }

    /**
     * The contact's name, email and phone, leaving out the ones the contact lacks.
     */
    private function details(array $contact): array
    {
        $name  = $this->text($contact, 'name');
        $email = $this->text($contact, 'email');
        $phone = new PhoneNumber($this->text($contact, 'phone'));

        return array_values(array_filter([
            ['value' => $name, 'icon' => 'person'],
            ['value' => $email, 'link' => "mailto:{$email}", 'icon' => 'email'],
            ['value' => $phone->toHumanReadable(), 'link' => $phone->toUri(), 'icon' => 'phone'],
        ], static fn(array $detail): bool => $detail['value'] !== ''));
    }

    private function text(array $contact, string $key): string
    {
        return is_scalar($contact[$key] ?? null) ? trim((string) $contact[$key]) : '';
    }
}
