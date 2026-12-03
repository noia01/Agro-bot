<?php

declare(strict_types=1);

require_once __DIR__ . '/../Requests/StoreGroupRequest.php';
require_once __DIR__ . '/../../Services/GroupService.php';

final class GroupController
{
    public function __construct(private readonly GroupService $groupService)
    {
    }

    public function store(array $payload): array
    {
        $request = new StoreGroupRequest($payload);
        $group = $this->groupService->createGroup($request->validated());

        return [
            'status' => 201,
            'data' => [
                'id' => $group->id,
                'name' => $group->name,
                'course' => $group->course,
                'specialty' => $group->specialty,
                'created_at' => $group->createdAt,
                'updated_at' => $group->updatedAt,
            ],
        ];
    }
}
