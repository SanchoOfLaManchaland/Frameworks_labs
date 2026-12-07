<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'loans')]
class Loan
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'loans')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Client $client = null;

    #[ORM\ManyToOne(targetEntity: LoanType::class, inversedBy: 'loans')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?LoanType $loanType = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private string $amount = '0.00';

    #[ORM\Column(type: Types::SMALLINT, options: ['unsigned' => true])]
    private int $termMonths = 0;

    #[ORM\Column(length: 255)]
    private string $status = 'pending';

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $issuedAt = null;

    #[ORM\OneToMany(targetEntity: Payment::class, mappedBy: 'loan')]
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

    public function setLoanType(LoanType $loanType): static
    {
        $this->loanType = $loanType;

        return $this;
    }

    public function fill(array $d): static
    {
        if (isset($d['amount'])) $this->amount = (string) $d['amount'];
        if (isset($d['term_months'])) $this->termMonths = (int) $d['term_months'];
        if (isset($d['status'])) $this->status = $d['status'];
        if (array_key_exists('issued_at', $d)) {
            $this->issuedAt = $d['issued_at'] ? new \DateTime($d['issued_at']) : null;
        }

        return $this;
    }

    public function toArray(bool $full = false): array
    {
        $data = [
            'id' => $this->id,
            'client_id' => $this->client?->getId(),
            'loan_type_id' => $this->loanType?->getId(),
            'amount' => $this->amount,
            'term_months' => $this->termMonths,
            'status' => $this->status,
            'issued_at' => $this->issuedAt?->format('Y-m-d'),
        ];

        if ($full) {
            $data['payments'] = array_map(fn (Payment $p) => $p->toArray(), $this->payments->toArray());
        }

        return $data;
    }
}
