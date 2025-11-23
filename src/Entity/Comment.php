<?php

namespace App\Entity;

use App\Repository\CommentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommentRepository::class)]
class Comment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'comments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Post $blog = null;

    #[ORM\Column]
    private ?\DateTime $datetime = null;

    #[ORM\ManyToOne(inversedBy: 'comments')]
    private ?User $author = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBlog(): ?Post
    {
        return $this->blog;
    }

    public function setBlog(?Post $blog): static
    {
        $this->blog = $blog;

        return $this;
    }

    public function getDatetime(): ?\DateTime
    {
        return $this->datetime;
    }

    public function setDatetime(\DateTime $datetime): static
    {
        $this->datetime = $datetime;

        return $this;
    }

    public function getAuthor(): ?User
    {
        return $this->author;
    }

    public function setAuthor(?User $author): static
    {
        $this->author = $author;

        return $this;
    }
}
