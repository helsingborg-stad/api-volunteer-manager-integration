<?php

declare(strict_types=1);

namespace APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model;

/**
 * The assignment shown as a card at the top of the login and sign up modals.
 */
class AssignmentCard
{
    /**
     * @param array|false $image Featured image attachment data, or false when there is none.
     */
    public function __construct(
        public string $title,
        public ?string $employer,
        public array|false $image
    ) {
    }
}
