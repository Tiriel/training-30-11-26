<?php

namespace App\Entity;

use App\Repository\BookRepository;
use App\Serialization\Registry\AuthorRegistry;
use App\Serialization\Registry\BookRegistry;
use App\Serialization\Registry\UserRegistry;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BookRepository::class)]
class Book
{
    #[Groups([BookRegistry::LIST, BookRegistry::DETAILS, ])]
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Groups([BookRegistry::LIST, BookRegistry::DETAILS, BookRegistry::EXPORT, AuthorRegistry::DETAILS, UserRegistry::MEMBER_LOAN])]
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Title is required')]
    #[Assert\Length(min: 3, max: 255)]
    private ?string $title = null;

    #[Groups([BookRegistry::DETAILS, BookRegistry::EXPORT])]
    #[ORM\Column(length: 13, nullable: true)]
    #[Assert\Isbn(type: Assert\Isbn::ISBN_13, message: 'Not a valid ISBN-13')]
    private ?string $isbn = null;

    #[Groups([BookRegistry::DETAILS])]
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $summary = null;

    #[Groups([BookRegistry::LIST, BookRegistry::DETAILS, BookRegistry::EXPORT])]
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    #[Assert\LessThanOrEqual('today', message: 'Publication date cannot be in the future')]
    private ?\DateTimeImmutable $publicationDate = null;

    #[Groups([BookRegistry::LIST, BookRegistry::DETAILS, BookRegistry::EXPORT])]
    #[ORM\Column]
    private bool $available = true;

    #[ORM\Column(length: 2, nullable: true)]
    private ?string $language = null;

    #[Groups([BookRegistry::LIST, BookRegistry::DETAILS])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coverUrl = null;

    /**
     * @var Collection<int, Genre>
     */
    #[Groups([BookRegistry::DETAILS])]
    #[ORM\ManyToMany(targetEntity: Genre::class, inversedBy: 'books')]
    private Collection $genres;

    /**
     * @var Collection<int, Author>
     */
    #[Groups([BookRegistry::DETAILS])]
    #[ORM\ManyToMany(targetEntity: Author::class, inversedBy: 'books')]
    private Collection $authors;

    #[ORM\ManyToOne]
    private ?User $addedBy = null;

    #[Groups([BookRegistry::DETAILS, BookRegistry::LIST, AuthorRegistry::DETAILS])]
    #[ORM\Column(length: 255, unique: true, nullable: true)]
    private ?string $slug = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $indexedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $summaryCheckedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->genres = new ArrayCollection();
        $this->authors = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getIsbn(): ?string
    {
        return $this->isbn;
    }

    public function setIsbn(?string $isbn): static
    {
        $this->isbn = $isbn;

        return $this;
    }

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function setSummary(?string $summary): static
    {
        $this->summary = $summary;

        return $this;
    }

    public function getPublicationDate(): ?\DateTimeImmutable
    {
        return $this->publicationDate;
    }

    public function setPublicationDate(?\DateTimeImmutable $publicationDate): static
    {
        $this->publicationDate = $publicationDate;

        return $this;
    }

    public function isAvailable(): ?bool
    {
        return $this->available;
    }

    public function setAvailable(bool $available): static
    {
        $this->available = $available;

        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(?string $language): static
    {
        $this->language = $language;

        return $this;
    }

    public function getCoverUrl(): ?string
    {
        return $this->coverUrl;
    }

    public function setCoverUrl(?string $coverUrl): static
    {
        $this->coverUrl = $coverUrl;

        return $this;
    }

    /**
     * @return Collection<int, Genre>
     */
    public function getGenres(): Collection
    {
        return $this->genres;
    }

    public function addGenre(Genre $genre): static
    {
        if (!$this->genres->contains($genre)) {
            $this->genres->add($genre);
        }

        return $this;
    }

    public function removeGenre(Genre $genre): static
    {
        $this->genres->removeElement($genre);

        return $this;
    }

    /**
     * @return Collection<int, Author>
     */
    public function getAuthors(): Collection
    {
        return $this->authors;
    }

    public function addAuthor(Author $author): static
    {
        if (!$this->authors->contains($author)) {
            $this->authors->add($author);
        }

        return $this;
    }

    public function removeAuthor(Author $author): static
    {
        $this->authors->removeElement($author);

        return $this;
    }

    public function getAddedBy(): ?User
    {
        return $this->addedBy;
    }

    public function setAddedBy(?User $addedBy): static
    {
        $this->addedBy = $addedBy;

        return $this;
    }

    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(?string $slug): static { $this->slug = $slug; return $this; }

    public function getIndexedAt(): ?\DateTimeImmutable
    {
        return $this->indexedAt;
    }

    public function setIndexedAt(?\DateTimeImmutable $indexedAt): static
    {
        $this->indexedAt = $indexedAt;

        return $this;
    }

    public function getSummaryCheckedAt(): ?\DateTimeImmutable
    {
        return $this->summaryCheckedAt;
    }

    public function setSummaryCheckedAt(?\DateTimeImmutable $summaryCheckedAt): static
    {
        $this->summaryCheckedAt = $summaryCheckedAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
