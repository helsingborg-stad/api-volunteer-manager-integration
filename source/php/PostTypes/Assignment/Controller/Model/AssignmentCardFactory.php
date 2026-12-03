<?php

declare(strict_types=1);

namespace APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model;

use Closure;
use Municipio\PostObject\PostObjectInterface;

/**
 * Creates the assignment card shown in the login and sign up modals.
 */
class AssignmentCardFactory
{
    /**
     * @param Closure $getEmployerName fn(PostObjectInterface $post): ?string
     * @param Closure $getImage fn(PostObjectInterface $post): array|false
     */
    public function __construct(
        private Closure $getEmployerName,
        private Closure $getImage
    ) {
    }

    public function create(PostObjectInterface $post): AssignmentCard
    {
        return new AssignmentCard(
            $post->getTitle(),
            ($this->getEmployerName)($post),
            ($this->getImage)($post),
        );
    }
}
