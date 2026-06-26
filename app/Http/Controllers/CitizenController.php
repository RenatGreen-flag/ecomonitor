<?php

namespace App\Http\Controllers;

use App\Models\Citizen;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CitizenController extends Controller
{
    public function index(Request $request)
    {
        $searchQuery = $request->get('search', '');
        
        $query = Citizen::query();
        if (!empty($searchQuery)) {
            $query->where('name', 'like', "%{$searchQuery}%")
                  ->orWhere('id', 'like', "%{$searchQuery}%")
                  ->orWhere('address', 'like', "%{$searchQuery}%");
        }
        
        $citizens = $query->get();
        
        $selectedId = $request->get('selected_id', $citizens->first()?->id ?? '');
        $selectedCitizen = Citizen::find($selectedId) ?? $citizens->first();
        
        $chats = ChatMessage::all();
        $currentConversation = [];
        if ($selectedCitizen) {
            $currentConversation = ChatMessage::where('citizen_id', $selectedCitizen->id)
                ->orderBy('created_at', 'asc')
                ->get();
                
            // Mark as read
            ChatMessage::where('citizen_id', $selectedCitizen->id)
                ->where('sender', 'citizen')
                ->update(['status' => 'read']);
        }
        
        return view('citizens', compact('citizens', 'selectedCitizen', 'chats', 'currentConversation', 'searchQuery'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|string|unique:citizens,id',
            'name' => 'required|string',
            'address' => 'required|string',
            'contact' => 'required|string',
            'status' => 'required|in:Active,Flagged',
        ]);

        // Generate mock footprints
        $weekly = [];
        $monthly = [];
        for ($i = 0; $i < 7; $i++) {
            $weekly[] = round(5 + rand(0, 30) + (rand(0, 9) / 10), 1);
        }
        for ($i = 0; $i < 4; $i++) {
            $monthly[] = rand(30, 120);
        }

        Citizen::create([
            'id' => $request->id,
            'name' => $request->name,
            'address' => $request->address,
            'contact' => $request->contact,
            'status' => $request->status,
            'weekly_footprint' => $weekly,
            'monthly_footprint' => $monthly,
        ]);

        return redirect()->route('citizens.index', ['selected_id' => $request->id])
            ->with('success', 'Resident successfully registered.');
    }

    public function update(Request $request, $id)
    {
        $citizen = Citizen::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'address' => 'required|string',
            'contact' => 'required|string',
            'status' => 'required|in:Active,Flagged',
        ]);

        $citizen->update([
            'name' => $request->name,
            'address' => $request->address,
            'contact' => $request->contact,
            'status' => $request->status,
        ]);

        return redirect()->route('citizens.index', ['selected_id' => $id])
            ->with('success', 'Resident successfully updated.');
    }

    public function destroy($id)
    {
        $citizen = Citizen::findOrFail($id);
        $citizen->delete();

        return redirect()->route('citizens.index')
            ->with('success', 'Resident registration revoked.');
    }

    public function sendMessage(Request $request, $id)
    {
        $citizen = Citizen::findOrFail($id);
        $request->validate([
            'text' => 'required|string',
        ]);

        // Save Admin message
        ChatMessage::create([
            'id' => 'MSG-' . rand(1000, 9999),
            'citizen_id' => $citizen->id,
            'sender' => 'admin',
            'sender_name' => 'Julian Verdant',
            'text' => $request->text,
            'status' => 'read',
            'created_at' => Carbon::now(),
        ]);

        // Auto reply simulation helper
        ChatMessage::create([
            'id' => 'MSG-' . rand(1000, 9999),
            'citizen_id' => $citizen->id,
            'sender' => 'citizen',
            'sender_name' => $citizen->name,
            'text' => 'Baik terima kasih atas respon super cepatnya! Sangat membantu program kebersihan rumah kami.',
            'status' => 'unread',
            'created_at' => Carbon::now()->addSeconds(2),
        ]);

        return redirect()->route('citizens.index', ['selected_id' => $id]);
    }
}
