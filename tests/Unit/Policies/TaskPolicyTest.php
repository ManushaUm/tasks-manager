<?php

use App\Models\Task;
use App\Models\User;
use App\Policies\TaskPolicy;

test('task policy allows owner to view, update, delete, and restore their task', function () {
    $policy = new TaskPolicy;
    $owner = new User;
    $owner->id = 1;
    $task = new Task(['user_id' => 1]);

    expect($policy->view($owner, $task))->toBeTrue();
    expect($policy->update($owner, $task))->toBeTrue();
    expect($policy->delete($owner, $task))->toBeTrue();
    expect($policy->restore($owner, $task))->toBeTrue();
});

test('task policy denies non-owner from viewing, updating, deleting, or restoring a task', function () {
    $policy = new TaskPolicy;
    $otherUser = new User;
    $otherUser->id = 2;
    $task = new Task(['user_id' => 1]);

    expect($policy->view($otherUser, $task))->toBeFalse();
    expect($policy->update($otherUser, $task))->toBeFalse();
    expect($policy->delete($otherUser, $task))->toBeFalse();
    expect($policy->restore($otherUser, $task))->toBeFalse();
});
