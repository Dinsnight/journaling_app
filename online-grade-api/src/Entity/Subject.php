<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\SubjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: SubjectRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['subject:read']],
    denormalizationContext: ['groups' => ['subject:write']],
)]
#[Groups(['subject:read', 'subject:write'])]
class Subject
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups('student:read')]
    private ?string $name = null;

    #[ORM\OneToMany(targetEntity: Grade::class, mappedBy: "subject")]
    private Collection $grades;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }
    public function __construct()
    {
        $this->grades = new ArrayCollection();
    }

    public function getGrades(): Collection
    {
        return $this->grades;
    }
}
