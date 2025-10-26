<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Booking;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Display a listing of chats.
     */
    public function index(Request $request)
    {
        try {
            // Get filter parameters
            $status = $request->get('status', '');
            $driverId = $request->get('driver_id', '');
            $search = $request->get('search', '');

            // Get active drivers with their bookings
            $activeDrivers = Driver::where('is_active', true)->get();
            
            // Get conversations grouped by driver
            $driverConversations = [];
            
            foreach ($activeDrivers as $driver) {
                // Get bookings for this driver
                $bookings = Booking::where('driver_id', $driver->id)->get();
                
                $driverChats = [];
                foreach ($bookings as $booking) {
                    // Get last message for this booking
                    $lastMessage = Chat::where('booking_id', $booking->id)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    
                    // Get unread count for admin
                    $unreadCount = Chat::where('booking_id', $booking->id)
                        ->where('is_read', false)
                        ->where('receiver_type', 'admin')
                        ->count();

                    // Get message count
                    $messageCount = Chat::where('booking_id', $booking->id)->count();

                    // Apply filters
                    $includeBooking = true;
                    
                    // Filter by driver ID
                    if ($driverId && $driver->id != $driverId) {
                        $includeBooking = false;
                    }
                    
                    // Filter by search
                    if ($search && $includeBooking) {
                        $searchLower = strtolower($search);
                        $customerName = strtolower($booking->customer_name ?? '');
                        $customerPhone = strtolower($booking->customer_phone ?? '');
                        $pickupLocation = strtolower($booking->pickup_location ?? '');
                        
                        if (strpos($customerName, $searchLower) === false &&
                            strpos($customerPhone, $searchLower) === false &&
                            strpos($pickupLocation, $searchLower) === false) {
                            $includeBooking = false;
                        }
                    }
                    
                    if ($includeBooking) {
                        $driverChats[] = [
                            'booking' => $booking,
                            'last_message' => $lastMessage,
                            'message_count' => $messageCount,
                            'unread_count' => $unreadCount,
                            'last_message_at' => $lastMessage ? $lastMessage->created_at : $booking->created_at
                        ];
                    }
                }
                
                // Sort by last message time
                usort($driverChats, function($a, $b) {
                    return $b['last_message_at'] <=> $a['last_message_at'];
                });
                
                if (!empty($driverChats)) {
                    $driverConversations[] = [
                        'driver' => $driver,
                        'conversations' => $driverChats,
                        'total_unread' => collect($driverChats)->sum('unread_count'),
                        'last_activity' => collect($driverChats)->max('last_message_at')
                    ];
                }
            }

            // Sort drivers by last activity
            usort($driverConversations, function($a, $b) {
                return $b['last_activity'] <=> $a['last_activity'];
            });

            // Calculate stats
            $stats = [
                'total_drivers' => count($driverConversations),
                'unread_messages' => Chat::where('receiver_type', 'admin')->where('is_read', false)->count(),
                'active_chats' => Chat::where('created_at', '>=', now()->subHours(24))->distinct('booking_id')->count(),
                'total_messages' => Chat::count(),
                'driver_messages' => Chat::where('sender_type', 'driver')->count(),
                'admin_messages' => Chat::where('sender_type', 'admin')->count(),
            ];

            return view('admin.chat.index', compact('driverConversations', 'activeDrivers', 'stats', 'status', 'driverId', 'search'));
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('ChatController index error: ' . $e->getMessage());
            
            // Fallback data if there's an error
            $driverConversations = [];
            $activeDrivers = [];
            $stats = [
                'total_drivers' => 0,
                'unread_messages' => 0,
                'active_chats' => 0,
                'total_messages' => 0,
                'driver_messages' => 0,
                'admin_messages' => 0,
            ];
            
            return view('admin.chat.index', compact('driverConversations', 'activeDrivers', 'stats', 'status', 'driverId', 'search'))
                ->with('error', 'Terjadi kesalahan saat memuat data chat. Silakan coba lagi.');
        }
    }

    /**
     * Show chat messages for a specific booking.
     */
    public function show($bookingId)
    {
        try {
            $booking = Booking::findOrFail($bookingId);
            
            // Get all messages for this booking
            $messages = Chat::where('booking_id', $bookingId)
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark admin messages as read
            Chat::where('booking_id', $bookingId)
                ->where('receiver_type', 'admin')
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            return view('admin.chat.show', compact('booking', 'messages'));
        } catch (\Exception $e) {
            \Log::error('ChatController show error: ' . $e->getMessage());
            return redirect()->route('admin.chat.index')->with('error', 'Chat tidak ditemukan.');
        }
    }

    /**
     * Store a new chat message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'message_type' => 'sometimes|in:text,image,file,location',
            'driver_id' => 'sometimes|exists:drivers,id',
            'booking_id' => 'sometimes|exists:bookings,id'
        ]);

        try {
            $driverId = $request->driver_id;
            $bookingId = $request->booking_id;
            
            // If no booking_id provided, get the first booking for this driver
            if (!$bookingId && $driverId) {
                $booking = Booking::where('driver_id', $driverId)->first();
                if ($booking) {
                    $bookingId = $booking->id;
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Driver belum memiliki booking.'
                    ], 400);
                }
            }
            
            if (!$bookingId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking ID diperlukan.'
                ], 400);
            }
            
            $booking = Booking::findOrFail($bookingId);
            
            // Determine receiver - Admin can only chat with drivers
            if (!$booking->driver_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver belum ditugaskan untuk booking ini.'
                ], 400);
            }
            
            $chat = Chat::create([
                'booking_id' => $bookingId,
                'sender_id' => Auth::id(),
                'sender_type' => 'admin',
                'receiver_id' => $booking->driver_id,
                'receiver_type' => 'driver',
                'message' => $request->message,
                'message_type' => $request->message_type ?? 'text',
                'is_read' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim',
                'chat' => $chat
            ]);
        } catch (\Exception $e) {
            \Log::error('ChatController store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get messages for a specific driver (all bookings).
     */
    public function getDriverMessages($driverId)
    {
        try {
            $messages = Chat::whereHas('booking', function($query) use ($driverId) {
                $query->where('driver_id', $driverId);
            })
            ->where(function($query) {
                $query->where('sender_type', 'admin')
                      ->orWhere('sender_type', 'driver');
            })
            ->orderBy('created_at', 'asc')
            ->get();

            // Mark admin messages as read
            Chat::whereHas('booking', function($query) use ($driverId) {
                $query->where('driver_id', $driverId);
            })
            ->where('receiver_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            \Log::error('ChatController getDriverMessages error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil pesan driver'
            ], 500);
        }
    }

    /**
     * Get new messages for a booking (AJAX).
     */
    public function getMessages($bookingId, Request $request)
    {
        try {
            $lastMessageId = $request->get('last_message_id', 0);
            
            $messages = Chat::where('booking_id', $bookingId)
                ->where('id', '>', $lastMessageId)
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark admin messages as read
            Chat::where('booking_id', $bookingId)
                ->where('receiver_type', 'admin')
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            \Log::error('ChatController getMessages error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil pesan'
            ], 500);
        }
    }

    /**
     * Mark messages as read.
     */
    public function markAsRead(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id'
        ]);

        try {
            Chat::where('booking_id', $request->booking_id)
                ->where('receiver_type', 'admin')
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('ChatController markAsRead error: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Delete a chat message.
     */
    public function destroy($id)
    {
        try {
            $chat = Chat::findOrFail($id);
            
            // Only admin can delete their own messages
            if ($chat->sender_type === 'admin' && $chat->sender_id === Auth::id()) {
                $chat->delete();
                return response()->json(['success' => true, 'message' => 'Pesan berhasil dihapus']);
            }
            
            return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus pesan ini'], 403);
        } catch (\Exception $e) {
            \Log::error('ChatController destroy error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal menghapus pesan'], 500);
        }
    }

    /**
     * Get chat statistics.
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_conversations' => Chat::distinct('booking_id')->count(),
                'unread_messages' => Chat::where('receiver_type', 'admin')->where('is_read', false)->count(),
                'active_chats' => Chat::where('created_at', '>=', now()->subHours(24))->distinct('booking_id')->count(),
                'total_messages' => Chat::count(),
                'driver_messages' => Chat::where('sender_type', 'driver')->count(),
                'admin_messages' => Chat::where('sender_type', 'admin')->count(),
            ];

            return response()->json(['success' => true, 'stats' => $stats]);
        } catch (\Exception $e) {
            \Log::error('ChatController getStats error: ' . $e->getMessage());
            return response()->json(['success' => false, 'stats' => []]);
        }
    }
}