<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'payments')]
class Payment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Loan::class, inversedBy: 'payments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Loan $loan = null;

    #[ORM\ManyToOne(targetEntity: Account::class, inversedBy: 'payments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Account $account = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private string $amount = '0.00';

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $paidAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setLoan(Loan $loan): static
    {
        $this->loan = $loan;

        return $this;
    }

    public function setAccount(Account $account): static
    {
        $this->account = $account;

        return $this;
    }

    public function fill(array $d): static
    {
        if (isset($d['amount'])) $this->amount = (string) $d['amount'];
        if (isset($d['paid_at'])) $this->paidAt = new \DateTime($d['paid_at']);

        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'loan_id' => $this->loan?->getId(),
            'account_id' => $this->account?->getId(),
            'amount' => $this->amount,
            'paid_at' => $this->paidAt?->format('Y-m-d H:i:s'),
        ];
    }
}
