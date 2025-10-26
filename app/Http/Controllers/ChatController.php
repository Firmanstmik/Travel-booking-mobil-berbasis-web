<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $bookings = $user->bookings()
                        ->where('payment_status', 'paid')
                        ->with(['car', 'driver', 'chats' => function($query) {
                            $query->latest()->limit(1);
                        }])
                        ->get();

        return view('chat.index', compact('bookings'));
    }

    /**
     * Show chat interface for specific booking.
     */
    public function show($bookingId)
    {
        $booking = Booking::with(['car', 'driver', 'user', 'chats.sender'])
                          ->findOrFail($bookingId);

        // Check if user has access to this chat
        if (Auth::user()->id !== $booking->user_id) {
            abort(403, 'Unauthorized access to chat.');
        }

        // Check if booking is paid
        if ($booking->payment_status !== 'paid') {
            return redirect()->route('chat.index')
                           ->with('error', 'Chat hanya tersedia untuk booking yang sudah dibayar.');
        }

        $chats = $booking->chats()
                         ->with(['sender', 'receiver'])
                         ->orderBy('created_at', 'asc')
                         ->get();

        return view('chat.show', compact('booking', 'chats'));
    }

    /**
     * Store a newly created chat message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'message' => 'required|string|max:1000',
            'message_type' => 'nullable|in:text,image,file,location',
            'file' => 'nullable|file|max:10240' // 10MB max
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);

        // Check if user has access to this booking
        if (Auth::user()->id !== $booking->user_id) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        // Determine receiver (driver or admin)
        $receiverId = $booking->driver_id ?? 1; // Default to admin if no driver
        $receiverType = $booking->driver_id ? 'driver' : 'admin';

        $chatData = [
            'booking_id' => $booking->id,
            'sender_id' => Auth::id(),
            'sender_type' => 'user',
            'receiver_id' => $receiverId,
            'receiver_type' => $receiverType,
            'message' => $validated['message'],
            'message_type' => $validated['message_type'] ?? 'text'
        ];

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('chat/files', $fileName, 'public');
            $chatData['file_path'] = $filePath;
            $chatData['message_type'] = 'file';
        }

        $chat = Chat::create($chatData);

        // Load relationships for response
        $chat->load(['sender', 'receiver']);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim!',
            'chat' => $chat
        ]);
    }

    /**
     * Get chat messages for a booking.
     */
    public function getMessages($bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        // Check if user has access to this booking
        if (Auth::user()->id !== $booking->user_id) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        $chats = $booking->chats()
                         ->with(['sender', 'receiver'])
                         ->orderBy('created_at', 'asc')
                         ->get();

        return response()->json($chats);
    }

    /**
     * Mark messages as read.
     */
    public function markAsRead(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:chats,id'
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);

        // Check if user has access to this booking
        if (Auth::user()->id !== $booking->user_id) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        Chat::whereIn('id', $validated['message_ids'])
            ->where('receiver_id', Auth::id())
            ->where('receiver_type', 'user')
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json(['success' => true]);
    }

    /**
     * Driver chat interface.
     */
    public function driverChat()
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        
        if (!$driver) {
            return redirect()->route('login')
                           ->with('error', 'Driver not found!');
        }

        $bookings = $driver->bookings()
                          ->where('payment_status', 'paid')
                          ->with(['car', 'user', 'chats' => function($query) {
                              $query->latest()->limit(1);
                          }])
                          ->get();

        return view('driver.chat.index', compact('bookings'));
    }

    /**
     * Driver chat for specific booking.
     */
    public function driverChatShow($bookingId)
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        
        if (!$driver) {
            return redirect()->route('login')
                           ->with('error', 'Driver not found!');
        }

        $booking = Booking::with(['car', 'user', 'chats.sender'])
                          ->findOrFail($bookingId);

        // Check if driver has access to this booking
        if ($booking->driver_id !== $driver->id) {
            abort(403, 'Unauthorized access to chat.');
        }

        $chats = $booking->chats()
                         ->with(['sender', 'receiver'])
                         ->orderBy('created_at', 'asc')
                         ->get();

        return view('driver.chat.show', compact('booking', 'chats'));
    }

    /**
     * Driver send message.
     */
    public function driverSendMessage(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'message' => 'required|string|max:1000',
            'message_type' => 'nullable|in:text,image,file,location',
            'file' => 'nullable|file|max:10240'
        ]);

        $driver = Driver::where('user_id', Auth::id())->first();
        
        if (!$driver) {
            return response()->json(['error' => 'Driver not found'], 404);
        }

        $booking = Booking::findOrFail($validated['booking_id']);

        // Check if driver has access to this booking
        if ($booking->driver_id !== $driver->id) {
            return response()->json(['error' => 'Unauthorized access'], 403);
        }

        $chatData = [
            'booking_id' => $booking->id,
            'sender_id' => $driver->id,
            'sender_type' => 'driver',
            'receiver_id' => $booking->user_id,
            'receiver_type' => 'user',
            'message' => $validated['message'],
            'message_type' => $validated['message_type'] ?? 'text'
        ];

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('chat/files', $fileName, 'public');
            $chatData['file_path'] = $filePath;
            $chatData['message_type'] = 'file';
        }

        $chat = Chat::create($chatData);

        // Load relationships for response
        $chat->load(['sender', 'receiver']);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim!',
            'chat' => $chat
        ]);
    }

    /**
     * Get unread message count for user.
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        
        $unreadCount = Chat::where('receiver_id', $user->id)
                          ->where('receiver_type', 'user')
                          ->where('is_read', false)
                          ->count();

        return response()->json(['unread_count' => $unreadCount]);
    }

    /**
     * Get unread message count for driver.
     */
    public function getDriverUnreadCount()
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        
        if (!$driver) {
            return response()->json(['unread_count' => 0]);
        }

        $unreadCount = Chat::where('receiver_id', $driver->id)
                          ->where('receiver_type', 'driver')
                          ->where('is_read', false)
                          ->count();

        return response()->json(['unread_count' => $unreadCount]);
    }
}