<?php
namespace Presentation\Http\Request;

final class CreateRandomRequest
{
    public function validate(array $data): array
    {
        if (!isset($data['min'], $data['max'])) {
            throw new \InvalidArgumentException('min and max required');
        }

        if (!is_numeric($data['min']) || !is_numeric($data['max'])) {
            throw new \InvalidArgumentException('min and max must be numeric');
        }

        return [
            'min' => (int)$data['min'],
            'max' => (int)$data['max'],
        ];
    }
}