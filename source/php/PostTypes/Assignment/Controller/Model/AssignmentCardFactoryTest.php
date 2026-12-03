<?php

declare(strict_types=1);

namespace APIVolunteerManagerIntegration\PostTypes\Assignment\Controller\Model;

use Closure;
use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class AssignmentCardFactoryTest extends TestCase
{
    #[TestDox('creates a card with the title of the assignment')]
    public function testCreatesCardWithTitleOfAssignment(): void
    {
        $card = $this->createFactory()->create($this->getPost());

        static::assertSame('Beach cleanup', $card->title);
    }

    #[TestDox('gives the card the employer name of the assignment')]
    public function testGivesCardEmployerNameOfAssignment(): void
    {
        $factory = $this->createFactory(
            getEmployerName: static fn(PostObjectInterface $post) => "Employer of {$post->getId()}"
        );

        static::assertSame('Employer of 7', $factory->create($this->getPost())->employer);
    }

    #[TestDox('gives the card no employer when the assignment has no employer name')]
    public function testGivesCardNoEmployerWithoutEmployerName(): void
    {
        $factory = $this->createFactory(getEmployerName: static fn() => null);

        static::assertNull($factory->create($this->getPost())->employer);
    }

    #[TestDox('gives the card the image of the assignment')]
    public function testGivesCardImageOfAssignment(): void
    {
        $factory = $this->createFactory(
            getImage: static fn(PostObjectInterface $post) => ['src' => "https://site.example/{$post->getId()}-large.jpg", 'alt' => 'Beach']
        );

        static::assertSame(
            ['src' => 'https://site.example/7-large.jpg', 'alt' => 'Beach'],
            $factory->create($this->getPost())->image
        );
    }

    #[TestDox('gives the card no image when the assignment has no featured image')]
    public function testGivesCardNoImageWithoutFeaturedImage(): void
    {
        $factory = $this->createFactory(getImage: static fn() => false);

        static::assertFalse($factory->create($this->getPost())->image);
    }

    private function createFactory(?Closure $getEmployerName = null, ?Closure $getImage = null): AssignmentCardFactory
    {
        return new AssignmentCardFactory(
            $getEmployerName ?? static fn() => null,
            $getImage ?? static fn() => false,
        );
    }

    private function getPost(): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getId')->willReturn(7);
        $post->method('getTitle')->willReturn('Beach cleanup');

        return $post;
    }
}
