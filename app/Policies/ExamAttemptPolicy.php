<?php

namespace App\Policies;

use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExamAttemptPolicy
{
    public function view(User $user, ExamAttempt $examAttempt): Response
    {
        return $this->owns($user, $examAttempt);
    }

    public function update(User $user, ExamAttempt $examAttempt): Response
    {
        if (! $user->isStudent() || $examAttempt->user_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return $examAttempt->isInProgress()
            ? Response::allow()
            : Response::deny('Тестот е веќе предаден.');
    }

    public function review(User $user, ExamAttempt $examAttempt): Response
    {
        $ownership = $this->owns($user, $examAttempt);

        if ($ownership->denied()) {
            return $ownership;
        }

        if (! $examAttempt->isSubmitted() || ! $examAttempt->allow_review) {
            return Response::deny('Прегледот на одговорите не е достапен.');
        }

        return Response::allow();
    }

    private function owns(User $user, ExamAttempt $examAttempt): Response
    {
        if (! $user->isStudent() || $examAttempt->user_id !== $user->id) {
            return Response::denyAsNotFound();
        }

        return Response::allow();
    }
}
