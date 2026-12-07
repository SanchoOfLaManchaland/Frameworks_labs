<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'clients')]
class Client
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $firstName = '';

    #[ORM\Column(length: 255)]
    private string $lastName = '';

    #[ORM\Column(length: 255, unique: true)]
    private string $email = '';

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $birthDate = null;

    #[ORM\OneToMany(targetEntity: Account::class, mappedBy: 'client')]
    private Collection $accounts;

    #[ORM\OneToMany(targetEntity: Loan::class, mappedBy: 'client')]
    private Collection $loans;

    public function __construct()
    {
        $this->accounts = new ArrayCollection();
        $this->loans = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function fill(array $d): static
    {
        if (isset($d['first_name'])) $this->firstName = $d['first_name'];
        if (isset($d['last_name'])) $this->lastName = $d['last_name'];
        if (isset($d['email'])) $this->email = $d['email'];
        if (array_key_exists('phone', $d)) $this->phone = $d['phone'];
        if (array_key_exists('birth_date', $d)) {
            $this->birthDate = $d['birth_date'] ? new \DateTime($d['birth_date']) : null;
        }

        return $this;
    }

    public function toArray(bool $full = false): array
    {
        $data = [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'birth_date' => $this->birthDate?->format('Y-m-d'),
        ];

        if ($full) {
            $data['accounts'] = array_map(fn (Account $a) => $a->toArray(), $this->accounts->toArray());
            $data['loans'] = array_map(fn (Loan $l) => $l->toArray(), $this->loans->toArray());
        }

        return $data;
    }
}
