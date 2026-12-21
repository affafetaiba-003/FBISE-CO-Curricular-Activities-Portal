<?php

namespace App\Http\Controllers;

use App\Models\InvitationAttachment;
use App\Models\Invitation;
use App\Models\Player;
use App\Models\ReplyDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Serves private files only to users allowed to see them.
 * Institutes can only open files belonging to their own invitations, replies and players.
 */
class FileController extends Controller
{
    public function letter(Request $request, Invitation $invitation)
    {
        $this->authorizeInvitation($request, $invitation);
        abort_unless($invitation->letter_path && Storage::disk('local')->exists($invitation->letter_path), 404);

        return Storage::disk('local')->download($invitation->letter_path, $invitation->letter_name ?? 'letter.pdf');
    }

    public function attachment(Request $request, InvitationAttachment $attachment)
    {
        $this->authorizeInvitation($request, $attachment->invitation);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    public function replyDocument(Request $request, ReplyDocument $document)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $document->reply->institute_id === $user->institute?->id, 403);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    public function playerPhoto(Request $request, Player $player)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $player->institute_id === $user->institute?->id, 403);
        abort_unless($player->photo_path && Storage::disk('local')->exists($player->photo_path), 404);

        return Storage::disk('local')->response($player->photo_path);
    }

    protected function authorizeInvitation(Request $request, Invitation $invitation): void
    {
        $user = $request->user();
        if ($user->isAdmin()) {
            return;
        }
        abort_unless(
            $invitation->isPublished() && $invitation->recipients()->where('institute_id', $user->institute?->id)->exists(),
            403
        );
    }
}
