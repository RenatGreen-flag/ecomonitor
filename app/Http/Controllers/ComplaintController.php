<?php

namespace App\Http\Controllers;

use App\Models\ComplaintTicket;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ComplaintController extends Controller
{
    public function index()
    {
        $tickets = ComplaintTicket::orderBy('created_at', 'desc')->get();
        return view('complaints', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'citizen_name' => 'required|string',
            'title' => 'required|string',
            'message' => 'required|string',
        ]);

        $ticketId = 'TKT-' . rand(10000, 99999);

        ComplaintTicket::create([
            'id' => $ticketId,
            'title' => $request->title,
            'citizen_name' => $request->citizen_name,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('complaints.index')
            ->with('success', 'Citizen complaint ticket successfully generated and stored into central operational console database!');
    }

    public function resolve($id)
    {
        $ticket = ComplaintTicket::findOrFail($id);
        $ticket->update(['status' => 'resolved']);

        return redirect()->route('complaints.index')
            ->with('success', "TICKET ARCHIVED: Resolved homeowner assistance ticket \"{$ticket->title}\".");
    }
}
