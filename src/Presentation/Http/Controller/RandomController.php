<?php

declare(strict_types=1);

namespace Presentation\Http\Controller;

use Application\Random\DTO\CreateRandomInput;
use Application\Random\UseCase\GenerateRandomNumber;
use Application\Random\UseCase\GetRandomNumberById;
use Presentation\Http\Request\CreateRandomRequest;


final class RandomController
{
    public function __construct(
        private GenerateRandomNumber $generateUseCase,
        private GetRandomNumberById $getUseCase
    ) {
    }

    /**
     * POST /random
     */
    public function create(): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];
        $request = new CreateRandomRequest();
        try {
            $validated = $request->validate($data);
            $input = new CreateRandomInput(
                min: $validated['min'],
                max: $validated['max']
            );
            $result = $this->generateUseCase->execute($input);
        } catch (\InvalidArgumentException $e) {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['error' => $e->getMessage()]);
            return;
        }

        http_response_code(201);
        header('Content-Type: application/json');

        echo json_encode([
            'id' => $result->id,
            'value' => $result->value,
        ]);
    }

    /**
     * GET /random/{id}
     */
    public function show(string $id): void
    {
        $result = $this->getUseCase->execute((int)$id);

        if ($result === null) {
            http_response_code(404);
            echo json_encode(['error' => 'Not Found']);
            return;
        }

        header('Content-Type: application/json');

        echo json_encode([
            'id' => $result->id,
            'value' => $result->value,
        ]);
    }
}
