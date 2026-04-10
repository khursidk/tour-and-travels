<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $latestServices = \App\Models\Service::where('is_active', true)->orderBy('created_at', 'desc')->take(3)->get();
        $services = \App\Models\Service::where('is_active', true)->get();
        return view('frontend.index', compact('latestServices', 'services'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function services()
    {
        $services = \App\Models\Service::where('is_active', true)->orderBy('created_at', 'desc')->get();
        return view('frontend.services', compact('services'));
    }

    public function serviceDetails($slug)
    {
        $service = \App\Models\Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('frontend.service-details', compact('service'));
    }

    public function gallery()
    {
        $galleries = \App\Models\Gallery::latest()->get();
        return view('frontend.gallery', compact('galleries'));
    }

    public function blog()
    {
        $blogs = \App\Models\Blog::where('status', 'published')
                                 ->orderBy('published_at', 'desc')
                                 ->paginate(9);
        return view('frontend.blog', compact('blogs'));
    }

    public function blogDetails($slug)
    {
        $blog = \App\Models\Blog::where('slug', $slug)
                                ->where('status', 'published')
                                ->firstOrFail();
        return view('frontend.blog-details', compact('blog'));
    }

    public function carRental()
    {
        $cars = \App\Models\Car::where('availability_status', 'Available')->latest()->get();
        return view('frontend.car-rental', compact('cars'));
    }

    public function carRentalDetails($slug)
    {
        $car = \App\Models\Car::where('car_slug', $slug)->firstOrFail();
        return view('frontend.car-rental-details', compact('car'));
    }

    public function submitCarBooking(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'pickup_date' => 'required|date|after_or_equal:today',
            'dropoff_date' => 'required|date|after_or_equal:pickup_date',
            'pickup_location' => 'nullable|string|max:255',
            'dropoff_location' => 'nullable|string|max:255',
            'special_request' => 'nullable|string'
        ]);

        $car = \App\Models\Car::findOrFail($validated['car_id']);
        
        $pickup = \Carbon\Carbon::parse($validated['pickup_date']);
        $dropoff = \Carbon\Carbon::parse($validated['dropoff_date']);
        
        // Calculate inclusive days (e.g., 10th to 12th = 3 days)
        $totalDays = $pickup->diffInDays($dropoff) + 1;

        $validated['total_days'] = $totalDays;
        $validated['price_per_day'] = $car->price_per_day;
        $validated['total_amount'] = $totalDays * $car->price_per_day;

        \App\Models\CarBooking::create($validated);

        $totalFormatted = number_format($validated['total_amount'], 0);
        $startDate = $pickup->format('M d, Y');
        $endDate = $dropoff->format('M d, Y');
        
        $successMessage = "Your booking for {$car->car_name} has been received! \n" .
                         "Summary: ₹{$totalFormatted} for {$totalDays} days ({$startDate} to {$endDate}). \n" .
                         "Our team will contact you shortly to confirm.";

        return redirect()->back()->with('success', $successMessage);
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'service_interest' => 'nullable|string|max:255',
            'message' => 'required|string'
        ]);

        \App\Models\ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'Your message has been sent our curators will reach out shortly.');
    }

    public function submitChatbotLead(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string'
        ]);

        \App\Models\ChatbotLead::create($validated);

        return response()->json(['success' => true, 'message' => 'Lead captured successfully']);
    }

    public function booking($slug = null)
    {
        $selectedService = null;
        if ($slug) {
            $selectedService = \App\Models\Service::where('slug', $slug)->first();
        }
        $services = \App\Models\Service::where('is_active', true)->get();
        return view('frontend.booking', compact('services', 'selectedService'));
    }

    public function submitBooking(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        \App\Models\Booking::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your booking request has been submitted. Our team will contact you shortly to confirm.');
    }
    public function submitInquiry(\Illuminate\Http\Request $request)
    {
        // Treat 'other' selection as no specific service
        if ($request->service_id === 'other' || $request->service_id === '') {
            $request->merge(['service_id' => null]);
        }

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'service_id' => 'nullable|exists:services,id',
            'message'    => 'nullable|string'
        ]);

        \App\Models\Inquiry::create($validated);

        return redirect()->back()->with('success', 'Your inquiry has been submitted. Our team will contact you shortly.');
    }
}
