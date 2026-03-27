<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class BanWordValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        /* @var BanWord $constraint */

        if (null === $value || '' === $value) {
            return;
        }

        $value = strtolower($value);
        foreach ($constraint->banwords as $banword) {
            if (str_contains($value, $banword)) {
                // TODO: implement the validation here
                $this->context->buildViolation($constraint->message)
                    ->setParameter('{{ banword }}', $banword)
                    ->addViolation()
                ;
            }
        }
    }
}
