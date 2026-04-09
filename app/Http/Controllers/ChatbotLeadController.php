<?php

namespace App\Http\Controllers;

use App\Models\ChatbotLead;
use Illuminate\Http\Request;

class ChatbotLeadController extends Controller
{
    public function index()
    {
        $leads = ChatbotLead::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.chatbot-leads.index', compact('leads'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,contacted'
        ]);

        $lead = ChatbotLead::findOrFail($id);
        $lead->status = $request->status;
        $lead->save();

        return redirect()->back()->with('success', 'Lead status updated successfully.');
    }

    public function destroy($id)
    {
        $lead = ChatbotLead::findOrFail($id);
        $lead->delete();

        return redirect()->back()->with('success', 'Chatbot lead deleted permanently.');
    }
}
