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
}
