<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Booking;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DriverChatController extends Controller
{
    /**
     * Display driver chat interface.
     */
    public function index(Request $request)
    {
        try {
            // Get current driver
            $driver = Driver::where('user_id', Auth::id())->first();
            
            if (!$driver) {
                return redirect()->route('driver.login')->with('error', 'Driver tidak ditemukan.');
            }

            // Get filter parameters
            $search = $request->get('search', '');
            $type = $request->get('type', 'all'); // all, admin, customer

            // Get conversations grouped by type
            $conversations = [];
            
            // Get admin conversations
            $adminConversations = $this->getAdminConversations($driver->id, $search);
            
            // Get customer conversations (only paid bookings)
            $customerConversations = $this->getCustomerConversations($driver->id, $search);
            
            // Combine conversations
            if ($type === 'all' || $type === 'admin') {
                $conversations = array_merge($conversations, $adminConversations);
            }
            
            if ($type === 'all' || $type === 'customer') {
                $conversations = array_merge($conversations, $customerConversations);
            }

            // Sort by last message time
            usort($conversations, function($a, $b) {
                return $b['last_message_at'] <=> $a['last_message_at'];
            });

            // Calculate stats
            $stats = [
                'total_conversations' => count($conversations),
                'unread_messages' => Chat::where('receiver_type', 'driver')
                    ->where('receiver_id', $driver->id)
                    ->where('is_read', false)
                    ->count(),
                'admin_messages' => Chat::where('sender_type', 'admin')
                    ->where('receiver_id', $driver->id)
                    ->count(),
                'customer_messages' => Chat::where('sender_type', 'user')
                    ->where('receiver_id', $driver->id)
                    ->count(),
            ];

            return view('driver.chat.index', compact('conversations', 'driver', 'stats', 'search', 'type'));
        } catch (\Exception $e) {
            \Log::error('DriverChatController index error: ' . $e->getMessage());
            
            return view('driver.chat.index', [
                'conversations' => [],
                'driver' => null,
                'stats' => [
                    'total_conversations' => 0,
                    'unread_messages' => 0,
                    'admin_messages' => 0,
                    'customer_messages' => 0,
                ],
                'search' => '',
                'type' => 'all'
            ])->with('error', 'Terjadi kesalahan saat memuat data chat.');
        }
    }

    /**
     * Get admin conversations.
     */
    private function getAdminConversations($driverId, $search = '')
    {
        $conversations = [];
        
        // Get bookings for this driver
        $bookings = Booking::where('driver_id', $driverId)->get();
        
        foreach ($bookings as $booking) {
            // Get last message for this booking with admin
            $lastMessage = Chat::where('booking_id', $booking->id)
                ->where(function($query) {
                    $query->where('sender_type', 'admin')
                          ->orWhere('sender_type', 'driver');
                })
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($lastMessage) {
                // Apply search filter
                if ($search) {
                    $searchLower = strtolower($search);
                    $customerName = strtolower($booking->customer_name ?? '');
                    $customerPhone = strtolower($booking->customer_phone ?? '');
                    $pickupLocation = strtolower($booking->pickup_location ?? '');
                    
                    if (strpos($customerName, $searchLower) === false &&
                        strpos($customerPhone, $searchLower) === false &&
                        strpos($pickupLocation, $searchLower) === false) {
                        continue;
                    }
                }
                
                // Get unread count for driver
                $unreadCount = Chat::where('booking_id', $booking->id)
                    ->where('receiver_type', 'driver')
                    ->where('receiver_id', $driverId)
                    ->where('is_read', false)
                    ->count();

                // Get message count
                $messageCount = Chat::where('booking_id', $booking->id)
                    ->where(function($query) {
                        $query->where('sender_type', 'admin')
                              ->orWhere('sender_type', 'driver');
                    })
                    ->count();

                $conversations[] = [
                    'type' => 'admin',
                    'booking' => $booking,
                    'last_message' => $lastMessage,
                    'message_count' => $messageCount,
                    'unread_count' => $unreadCount,
                    'last_message_at' => $lastMessage->created_at,
                    'contact_name' => 'Admin',
                    'contact_type' => 'admin'
                ];
            }
        }
        
        return $conversations;
    }

    /**
     * Get customer conversations (only paid bookings).
     */
    private function getCustomerConversations($driverId, $search = '')
    {
        $conversations = [];
        
        // Get paid bookings for this driver
        $bookings = Booking::where('driver_id', $driverId)
            ->whereHas('payment', function($query) {
                $query->whereIn('payment_status', ['success', 'paid']);
            })
            ->get();
        
        foreach ($bookings as $booking) {
            // Get last message for this booking with customer
            $lastMessage = Chat::where('booking_id', $booking->id)
                ->where(function($query) {
                    $query->where('sender_type', 'user')
                          ->orWhere('sender_type', 'driver');
                })
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($lastMessage) {
                // Apply search filter
                if ($search) {
                    $searchLower = strtolower($search);
                    $customerName = strtolower($booking->customer_name ?? '');
                    $customerPhone = strtolower($booking->customer_phone ?? '');
                    $pickupLocation = strtolower($booking->pickup_location ?? '');
                    
                    if (strpos($customerName, $searchLower) === false &&
                        strpos($customerPhone, $searchLower) === false &&
                        strpos($pickupLocation, $searchLower) === false) {
                        continue;
                    }
                }
                
                // Get unread count for driver
                $unreadCount = Chat::where('booking_id', $booking->id)
                    ->where('receiver_type', 'driver')
                    ->where('receiver_id', $driverId)
                    ->where('is_read', false)
                    ->count();

                // Get message count
                $messageCount = Chat::where('booking_id', $booking->id)
                    ->where(function($query) {
                        $query->where('sender_type', 'user')
                              ->orWhere('sender_type', 'driver');
                    })
                    ->count();

                $conversations[] = [
                    'type' => 'customer',
                    'booking' => $booking,
                    'last_message' => $lastMessage,
                    'message_count' => $messageCount,
                    'unread_count' => $unreadCount,
                    'last_message_at' => $lastMessage->created_at,
                    'contact_name' => $booking->customer_name,
                    'contact_type' => 'customer'
                ];
            }
        }
        
        return $conversations;
    }

    /**
     * Show chat messages for a specific booking.
     */
    public function show($bookingId)
    {
        try {
            $driver = Driver::where('user_id', Auth::id())->first();
            
            if (!$driver) {
                return redirect()->route('driver.login')->with('error', 'Driver tidak ditemukan.');
            }

            $booking = Booking::with(['car', 'user', 'payment'])->findOrFail($bookingId);
            
            // Check if driver is assigned to this booking
            if ($booking->driver_id !== $driver->id) {
                return redirect()->route('driver.chat.index')->with('error', 'Anda tidak memiliki akses ke booking ini.');
            }
            
            // Get all messages for this booking
            $chats = Chat::where('booking_id', $bookingId)
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark driver messages as read
            Chat::where('booking_id', $bookingId)
                ->where('receiver_type', 'driver')
                ->where('receiver_id', $driver->id)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            return view('driver.chat.show', compact('booking', 'chats', 'driver'));
        } catch (\Exception $e) {
            \Log::error('DriverChatController show error: ' . $e->getMessage());
            return redirect()->route('driver.chat.index')->with('error', 'Chat tidak ditemukan.');
        }
    }

    /**
     * Store a new chat message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'message' => 'required|string|max:1000',
            'message_type' => 'sometimes|in:text,image,file,location'
        ]);

        try {
            $driver = Driver::where('user_id', Auth::id())->first();
            
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver tidak ditemukan.'
                ], 400);
            }

            $booking = Booking::findOrFail($request->booking_id);
            
            // Check if driver is assigned to this booking
            if ($booking->driver_id !== $driver->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke booking ini.'
                ], 403);
            }
            
            // Determine receiver based on last message or booking context
            $receiverType = 'admin'; // Default to admin
            $receiverId = null;
            
            // Check if customer has paid (can chat with customer)
            if ($booking->payment && in_array($booking->payment->payment_status, ['success', 'paid'])) {
                // Driver can chat with customer
                $receiverType = 'user';
                $receiverId = $booking->user_id;
            } else {
                // Driver can only chat with admin
                $receiverType = 'admin';
                $receiverId = 1; // Assuming admin user ID is 1
            }
            
            $chat = Chat::create([
                'booking_id' => $request->booking_id,
                'sender_id' => $driver->id,
                'sender_type' => 'driver',
                'receiver_id' => $receiverId,
                'receiver_type' => $receiverType,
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
            \Log::error('DriverChatController store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get new messages for a booking (AJAX).
     */
    public function getMessages($bookingId, Request $request)
    {
        try {
            $driver = Driver::where('user_id', Auth::id())->first();
            
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver tidak ditemukan.'
                ], 400);
            }

            // Get all messages for this booking
            $messages = Chat::where('booking_id', $bookingId)
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark driver messages as read
            Chat::where('booking_id', $bookingId)
                ->where('receiver_type', 'driver')
                ->where('receiver_id', $driver->id)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            return response()->json([
                'success' => true,
                'messages' => $messages
            ]);
        } catch (\Exception $e) {
            \Log::error('DriverChatController getMessages error: ' . $e->getMessage());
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
            'booking_id' => 'required'
        ]);

        try {
            $driver = Driver::where('user_id', Auth::id())->first();
            
            if (!$driver) {
                return response()->json(['success' => false], 400);
            }

            if ($request->booking_id === 'all') {
                // Mark all messages as read for this driver
                Chat::where('receiver_type', 'driver')
                    ->where('receiver_id', $driver->id)
                    ->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            } else {
                // Mark messages for specific booking as read
                Chat::where('booking_id', $request->booking_id)
                    ->where('receiver_type', 'driver')
                    ->where('receiver_id', $driver->id)
                    ->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('DriverChatController markAsRead error: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}
