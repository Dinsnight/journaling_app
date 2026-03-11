<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\StudentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['student:read']],
    denormalizationContext: ['groups' => ['student:write']],
)]

#[Groups(['student:read', 'student:write'])]
class Student
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups("classroom:read")]
    private ?string $name = null;

    #[ORM\ManyToOne(inversedBy: "students")]
    #[ORM\JoinColumn(nullable: false)]
    private ?ClassRoom $classRoom = null;

    #[ORM\OneToMany(targetEntity: Grade::class, mappedBy: "student")]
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

    public function getClassRoom(): ?ClassRoom
    {
        return $this->classRoom;
    }

    public function setClassRoom(?ClassRoom $classRoom): static
    {
        $this->classRoom = $classRoom;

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
