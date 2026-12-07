<?php

declare(strict_types=1);

namespace App\Rules;

use App\Enums\ServiceType;
use Illuminate\Support\Facades\Validator as ValidatorFacade;
use Illuminate\Validation\Validator as IlluminateValidator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\ValidatorAwareRule;

class ValidServiceMetadata implements ValidationRule, ValidatorAwareRule
{
    protected IlluminateValidator $validator;

    public function setValidator(IlluminateValidator $validator): static
    {
        $this->validator = $validator;

        return $this;
    }

    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (! is_array($value)) {
            return;
        }

        foreach ($value as $index => $serviceData) {
            if (! is_array($serviceData)) {
                continue;
            }

            $serviceType = ServiceType::tryFrom((string) ($serviceData['type'] ?? ''));

            if (! $serviceType) {
                continue;
            }

            $metadataRules = $serviceType->getMetadataRules();

            if (empty($metadataRules)) {
                continue;
            }

            $metadata = is_array($serviceData['metadata'] ?? null) ? $serviceData['metadata'] : [];

            $metadataValidator = ValidatorFacade::make($metadata, $metadataRules);

            if ($metadataValidator->fails()) {
                foreach ($metadataValidator->errors()->messages() as $field => $messages) {
                    foreach ($messages as $message) {
                        $this->validator->errors()->add("{$attribute}.{$index}.metadata.{$field}", $message);
                    }
                }
            }
        }
    }
}
