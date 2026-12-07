<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'accounts')]
class Account
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'accounts')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Client $client = null;

    #[ORM\Column(length: 34, unique: true)]
    private string $accountNumber = '';

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private string $balance = '0.00';

    #[ORM\Column(length: 3)]
    private string $currency = 'UAH';

    #[ORM\OneToMany(targetEntity: Payment::class, mappedBy: 'account')]
    private Collection $payments;

    public function __construct()
    {
        $this->payments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setClient(Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function fill(array $d): static
    {
        if (isset($d['account_number'])) $this->accountNumber = $d['account_number'];
        if (isset($d['balance'])) $this->balance = (string) $d['balance'];
        if (isset($d['currency'])) $this->currency = $d['currency'];

        return $this;
    }

    public function toArray(bool $full = false): array
    {
        $data = [
            'id' => $this->id,
            'client_id' => $this->client?->getId(),
            'account_number' => $this->accountNumber,
            'balance' => $this->balance,
            'currency' => $this->currency,
        ];

        if ($full) {
            $data['payments'] = array_map(fn (Payment $p) => $p->toArray(), $this->payments->toArray());
        }

        return $data;
    }
}
