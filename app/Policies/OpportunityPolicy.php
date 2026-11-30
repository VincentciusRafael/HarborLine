<?php

namespace App\Policies;

use App\Models\Opportunity;
use App\Models\User;

/**
 * Object-level authorization on top of the `opportunities.manage` permission check — the
 * permission says "can manage opportunities at all," this Policy says "only your own" (spec
 * 8.7 N2). Defense in depth: the permission gate alone would let any organizer edit anyone's
 * opportunity.
 */
class OpportunityPolicy
{
    public function update(User $user, Opportunity $opportunity): bool
    {
        return $user->id === $opportunity->organizer_id;
    }
}
