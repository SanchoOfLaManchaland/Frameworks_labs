<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'loan_types')]
class LoanType
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name = '';

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private string $interestRate = '0.00';

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private string $maxAmount = '0.00';

    #[ORM\Column(type: Types::SMALLINT, options: ['unsigned' => true])]
    private int $maxTermMonths = 0;

    #[ORM\OneToMany(targetEntity: Loan::class, mappedBy: 'loanType')]
    private Collection $loans;

    public function __construct()
    {
        $this->loans = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function fill(array $d): static
    {
        if (isset($d['name'])) $this->name = $d['name'];
        if (isset($d['interest_rate'])) $this->interestRate = (string) $d['interest_rate'];
        if (isset($d['max_amount'])) $this->maxAmount = (string) $d['max_amount'];
        if (isset($d['max_term_months'])) $this->maxTermMonths = (int) $d['max_term_months'];

        return $this;
    }

    public function toArray(bool $full = false): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'interest_rate' => $this->interestRate,
            'max_amount' => $this->maxAmount,
            'max_term_months' => $this->maxTermMonths,
        ];

        if ($full) {
            $data['loans'] = array_map(fn (Loan $l) => $l->toArray(), $this->loans->toArray());
        }

        return $data;
    }
}
