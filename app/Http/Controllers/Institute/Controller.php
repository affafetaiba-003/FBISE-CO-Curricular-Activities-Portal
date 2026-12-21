<?php

namespace App\Http\Controllers\Institute;

use App\Http\Controllers\Controller as BaseController;
use App\Models\Institute;
use App\Models\Invitation;
use App\Models\InvitationRecipient;

/**
 * Base controller for the institute area.
 * All lookups go through the signed-in institute, so one institute can never
 * open another institute's records, even by changing an ID in the URL.
 */
abstract class Controller extends BaseController
{
    protected function institute(): Institute
    {
        return auth()->user()->institute;
    }

    protected function recipientFor(Invitation $invitation): InvitationRecipient
    {
        abort_unless($invitation->isPublished(), 404);

        return InvitationRecipient::where('invitation_id', $invitation->id)
            ->where('institute_id', $this->institute()->id)
            ->firstOr(fn () => abort(404));
    }
}
