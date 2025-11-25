<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $request->validate([
            'content' => 'required|string|min:1|max:1000',
            'is_internal' => 'sometimes|boolean'
        ]);

        Comment::create([
            'content' => $request->content,
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_internal' => $request->is_internal ?? false
        ]);

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Comment added successfully!');
    }

    public function update(Request $request, Comment $comment)
    {
        // Check if user owns the comment or is admin
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'content' => 'required|string|min:1|max:1000'
        ]);

        $comment->update([
            'content' => $request->content
        ]);

        return redirect()->route('tickets.show', $comment->ticket)
            ->with('success', 'Comment updated successfully!');
    }

    public function destroy(Comment $comment)
    {
        // Check if user owns the comment or is admin
        if ($comment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $ticket = $comment->ticket;
        $comment->delete();

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Comment deleted successfully!');
    }
}