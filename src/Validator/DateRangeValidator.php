<?php

namespace App\Validator;

use App\Entity\Mission;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class DateRangeValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof DateRange) {
            throw new UnexpectedTypeException($constraint, DateRange::class);
        }

        if (!$value instanceof Mission) {
            return;
        }

        $dateDebut = $value->getDateDebut();
        $dateFin = $value->getDateFin();

        if ($dateDebut === null || $dateFin === null) {
            return;
        }

        if ($dateFin < $dateDebut) {
            $this->context->buildViolation($constraint->message)
                ->atPath('dateFin')
                ->addViolation();
        }
    }
}
