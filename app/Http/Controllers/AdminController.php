<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\CarBooking;
use App\Models\Service;
use App\Models\Car;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\ContactMessage;
use App\Models\ChatbotLead;
use App\Models\Inquiry;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_bookings' => Booking::count() + CarBooking::count(),
            'total_services' => Service::count(),
            'total_cars' => Car::count(),
            'total_blogs' => Blog::count(),
            'total_galleries' => Gallery::count(),
            'total_contacts' => ContactMessage::count(),
            'total_chatbot_leads' => ChatbotLead::count(),
            'total_inquiries' => Inquiry::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function profile()
    {
        $admin = \Illuminate\Support\Facades\Auth::user();
        return view('admin.profile', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = \Illuminate\Support\Facades\Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
