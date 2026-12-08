<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use App\Models\CheckoutLead;
use App\Models\SolitaireProduct;
use App\Services\WatchPriceCalculator;


class CartController extends Controller
{
    private function cartContextKey(int $productId, ?string $size): string
    {
        return $productId . '_' . ($size ?: 'default');
    }

    private function cartUsesStorefront(int $productId, ?string $size): bool
    {
        return (bool) data_get(session('cart_store_context', []), $this->cartContextKey($productId, $size), false);
    }

    private function setCartStorefront(int $productId, ?string $size, bool $forStore): void
    {
        $contexts = session('cart_store_context', []);
        $contexts[$this->cartContextKey($productId, $size)] = $forStore;
        session(['cart_store_context' => $contexts]);
    }

    // Show cart page
    public function index()
    {
        $userId = Auth::check() ? Auth::id() : null;
        $sessionId = !$userId ? session()->getId() : null;

        $cartItems = Cart::with([
            'product.category',
            'product.subcategory.watchPricingSetting',
            'solitaireProduct',
        ])
            ->when($userId, function($query) use ($userId) {
                return $query->where('user_id', $userId);
            })
            ->when($sessionId, function($query) use ($sessionId) {
                return $query->where('session_id', $sessionId);
            })
            ->get();

        $cartItems->each->applySolitaireDefaults();

        return view('public.cart', compact('cartItems'));
    }

    // Update cart quantities
    public function update(Request $request)
    {
        $userId = \Auth::check() ? \Auth::id() : null;
        $sessionId = !$userId ? session()->getId() : null;
        $id = $request->input('id');

        $cartItem = \App\Models\Cart::where('id', $id)
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();

        if ($cartItem) {
            if (!$request->has('quantity') && !$request->has('size')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No cart changes were provided.',
                ], 422);
            }

            if ($request->has('quantity')) {
                $validatedQuantity = $request->validate([
                    'quantity' => 'required|integer|min:1',
                ]);
                $cartItem->quantity = $validatedQuantity['quantity'];
            }

            if ($request->has('size')) {
                $validatedSize = $request->validate([
                    'size' => 'required|integer|between:4,27',
                ]);

                $cartItem->loadMissing('product.tags');
                if (!$cartItem->product || !$cartItem->product->requiresAsianRingSize()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'A ring size cannot be applied to this product.',
                    ], 422);
                }

                $oldSize = $cartItem->size;
                $newSize = (string) $validatedSize['size'];
                $oldContextKey = $this->cartContextKey((int) $cartItem->product_id, $oldSize);
                $newContextKey = $this->cartContextKey((int) $cartItem->product_id, $newSize);
                $contexts = session('cart_store_context', []);

                if ($oldContextKey !== $newContextKey && array_key_exists($oldContextKey, $contexts)) {
                    $contexts[$newContextKey] = $contexts[$oldContextKey];
                    unset($contexts[$oldContextKey]);
                    session(['cart_store_context' => $contexts]);
                }

                $cartItem->size = $newSize;
            }

            $cartItem->save();
            return response()->json([
                'success' => true,
                'size' => $cartItem->size,
                'quantity' => $cartItem->quantity,
            ]);
        }

        return response()->json(['success' => false]);
    }

    // Remove item from cart
    public function remove($id)
    {
        $userId = \Auth::check() ? \Auth::id() : null;
        $sessionId = !$userId ? session()->getId() : null;

        $cartItem = \App\Models\Cart::where('id', $id)
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();

        if ($cartItem) {
            $cartItem->delete();
            return response()->json(['success' => true, 'message' => 'Item removed successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Item not found'], 404);
    }

    // Clear entire cart
    public function clearCart()
    {
        $userId = \Auth::check() ? \Auth::id() : null;
        $sessionId = !$userId ? session()->getId() : null;

        $deletedCount = \App\Models\Cart::where(function($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->delete();

        if ($deletedCount > 0) {
            return response()->json(['success' => true, 'message' => 'Cart cleared successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Cart is already empty'], 404);
    }

    // Checkout page (simple placeholder)
    public function checkout()
    {
        // Check if user has items in cart
        $userId = Auth::check() ? Auth::id() : null;
        $sessionId = !$userId ? session()->getId() : null;
        
        $cartItems = Cart::with([
            'product.category',
            'product.subcategory.watchPricingSetting',
            'solitaireProduct',
        ])
            ->when($userId, function($query) use ($userId) {
                return $query->where('user_id', $userId);
            })
            ->when($sessionId, function($query) use ($sessionId) {
                return $query->where('session_id', $sessionId);
            })
            ->get();

        $cartItems->each->applySolitaireDefaults();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty. Please add items before checkout.');
        }
        
        return view('public.checkout');
    }
public function processCheckout(Request $request)
{
    Log::info('Checkout process started');

    try {
        /*
        |--------------------------------------------------------------------------
        | 1. Manual Validation
        |--------------------------------------------------------------------------
        */
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'firstName' => 'required|string|max:255',
            'lastName'  => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => 'required|string|max:20|regex:/^[0-9+\-\s()]+$/',
            'address1'  => 'required|string|max:500',
            'address2'  => 'nullable|string|max:500',
            'city'      => 'required|string|max:255',
            'state'     => 'required|string|max:255',
            'zipCode'   => 'required|string|max:20',
            'deliveryOption' => 'required|string|in:ship',
            'orderNotes' => 'nullable|string|max:1000',
            'paymentMethod' => 'required|string|in:bank_transfer,bank_alfalah,contact',
            'transactionTypeId' => 'required_if:paymentMethod,bank_alfalah|nullable|string|in:1,2,3',
        ]);

        if ($validator->fails()) {
            Log::warning('Checkout validation failed', $validator->errors()->toArray());

            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        if (Products::currentMarket() === 'uae' && ($validated['paymentMethod'] ?? '') === 'bank_alfalah') {
            return response()->json([
                'success' => false,
                'message' => 'Bank Alfalah is not available for UAE orders. Please contact us to complete your order.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. User / Session
        |--------------------------------------------------------------------------
        */
        $userId = Auth::check() ? Auth::id() : null;
        $sessionId = !$userId ? session()->getId() : null;

        Log::info('Checkout user/session resolved', [
            'user_id' => $userId,
            'session_id' => $sessionId,
        ]);

        DB::beginTransaction();

        /*
        |--------------------------------------------------------------------------
        | 3. Fetch and lock the exact cart being ordered
        |--------------------------------------------------------------------------
        */
        $cartItems = Cart::with([
            'product.tags',
            'product.category',
            'product.subcategory.watchPricingSetting',
            'solitaireProduct',
        ])
            ->when($userId, function ($query) use ($userId) {
                return $query->where('user_id', $userId);
            })
            ->when(!$userId, function ($query) use ($sessionId) {
                return $query->where('session_id', $sessionId);
            })
            ->lockForUpdate()
            ->get()
            ->filter(function ($item) {
                $isSolitaire = (($item->cart_type ?? 'normal') === 'solitaire')
                    || !empty($item->solitaire_product_id);

                if ($isSolitaire) {
                    return $item->solitaireProduct !== null;
                }

                return $item->product !== null;
            })
            ->values();

        $cartItems->each->applySolitaireDefaults();

        Log::info('Cart fetched', [
            'items_count' => $cartItems->count(),
        ]);

        if ($cartItems->isEmpty()) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 422);
        }

        $cartItemMissingSize = $cartItems->first(function ($item) {
            $isSolitaire = (($item->cart_type ?? 'normal') === 'solitaire')
                || !empty($item->solitaire_product_id);

            if ($isSolitaire || !$item->product || !$item->product->requiresAsianRingSize()) {
                return false;
            }

            return !in_array((string) $item->size, array_map('strval', range(4, 27)), true);
        });

        if ($cartItemMissingSize) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Please select an Asian ring size for every eligible product.',
            ], 422);
        }

        $cartItemMissingRingSize = $cartItems->first(function ($item) {
            $isSolitaire = (($item->cart_type ?? 'normal') === 'solitaire')
                || !empty($item->solitaire_product_id);

            return $isSolitaire && !filled($item->solitaire_ring_size);
        });

        if ($cartItemMissingRingSize) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Please select a ring size.',
            ], 422);
        }

        $orderedCartIds = $cartItems->pluck('id')->all();

        /*
        |--------------------------------------------------------------------------
        | 4. Normal Product Price Calculator (store-aware + discount breakdown)
        |--------------------------------------------------------------------------
        */
        $calcNormalProductPrice = function ($product, bool $forStore = false): array {
            if (!$product) {
                return [
                    'unit_price' => 0,
                    'original_price' => 0,
                    'discount_amount' => 0,
                    'discount_type' => null,
                    'discount_percentage' => 0,
                ];
            }

            $watchBreakdown = $product->isWatchProduct()
                ? WatchPriceCalculator::calculateBreakdownForProduct($product)
                : null;
            $usesWatchPricing = $watchBreakdown !== null;
            $isWatchSale = $usesWatchPricing && !empty($watchBreakdown['is_sale']);

            if ($usesWatchPricing) {
                $unitPrice = (float) $watchBreakdown['final_price'];
                $originalPrice = $isWatchSale
                    ? (float) $watchBreakdown['regular_price']
                    : $unitPrice;
                $discountAmount = $isWatchSale
                    ? max(0, $originalPrice - $unitPrice)
                    : 0;
                $discountType = $isWatchSale ? 'watch_sale' : null;
                $discountPercentage = $isWatchSale
                    ? (float) $watchBreakdown['sale_discount_percent']
                    : 0;
            } else {
                $originalPrice = (float) $product->displayPrice($forStore);
                $unitPrice = $originalPrice;
                $discountType = $product->discount_type ?? null;
                $discountPercentage = (float) ($product->discount_percentage ?? 0);
                $discountAmount = 0;
            }

            if (!$usesWatchPricing && (int) ($discountType ?? 0) === 2 && $discountPercentage > 0) {
                $discountAmount = $originalPrice * $discountPercentage / 100;
                $unitPrice = $originalPrice - $discountAmount;
            } elseif (!$usesWatchPricing && (int) ($discountType ?? 0) === 3 && (float) ($product->discounted_price ?? 0) > 0) {
                $unitPrice = (float) $product->discounted_price;
                $discountAmount = max(0, $originalPrice - $unitPrice);
            }

            $roundedUnitPrice = (int) max(0, Products::roundDisplayPrice($unitPrice));
            $roundedOriginalPrice = (int) max(0, Products::roundDisplayPrice($originalPrice));
            $roundedDiscountAmount = $isWatchSale
                ? max(0, $roundedOriginalPrice - $roundedUnitPrice)
                : (int) max(0, round($discountAmount));

            return [
                'unit_price' => $roundedUnitPrice,
                'original_price' => $roundedOriginalPrice,
                'discount_amount' => $roundedDiscountAmount,
                'discount_type' => $discountType,
                'discount_percentage' => $discountPercentage,
            ];
        };

        /*
        |--------------------------------------------------------------------------
        | 5. Calculate Totals
        |--------------------------------------------------------------------------
        */
        $subtotal = 0;

        foreach ($cartItems as $item) {
            $isSolitaire = (($item->cart_type ?? 'normal') === 'solitaire')
                || !empty($item->solitaire_product_id);

            if ($isSolitaire) {
                $unitPrice = (int) max(0, Products::roundDisplayPrice((float) ($item->variant_price ?? 0)));
            } else {
                $forStore = $this->cartUsesStorefront((int) $item->product->id, $item->size);
                $priceData = $calcNormalProductPrice($item->product, $forStore);
                $unitPrice = $priceData['unit_price'];
            }

            $subtotal += $unitPrice * (int) $item->quantity;
        }

        $shipping = 0;
        $total = $subtotal + $shipping;

        /*
        |--------------------------------------------------------------------------
        | 6. Create Order
        |--------------------------------------------------------------------------
        */
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper((string) Str::ulid()),
            'status' => 'pending',
            'payment_status' => 'pending',
            'user_id' => $userId,
            'session_id' => $sessionId,
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastName'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address1' => $validated['address1'],
            'address2' => $validated['address2'] ?? null,
            'city' => $validated['city'],
            'state' => $validated['state'],
            'zip_code' => $validated['zipCode'],
            'delivery_option' => $validated['deliveryOption'],
            'order_notes' => $validated['orderNotes'] ?? null,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'total_amount' => $total,
            'payment_method' => $validated['paymentMethod'],
            'currency' => Products::currentMarket() === 'uae' ? 'AED' : 'PKR',
        ]);

        /*
        |--------------------------------------------------------------------------
        | 7. Create Order Items
        |--------------------------------------------------------------------------
        */
        foreach ($cartItems as $item) {
            $isSolitaire = (($item->cart_type ?? 'normal') === 'solitaire')
                || !empty($item->solitaire_product_id);

            if ($isSolitaire) {
                $product = $item->solitaireProduct;

                $unitPrice = (int) max(0, Products::roundDisplayPrice((float) ($item->variant_price ?? 0)));
                $originalPrice = (int) max(0, round((float) ($item->old_price ?? $unitPrice)));
                $discountAmount = max(0, $originalPrice - $unitPrice);
                $qty = (int) $item->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => null,

                    'product_name' => $product->name ?? $product->title ?? 'Solitaire Ring',
                    'product_image' => $item->selected_image ?? $product->image ?? null,

                    'item_options' => [
                        'cart_type' => 'solitaire',
                        'solitaire_product_id' => $item->solitaire_product_id,
                        'metal_code' => $item->metal_code,
                        'metal_name' => $item->metal_name,
                        'diamond_carat' => $item->diamond_carat,
                        'diamond_color' => $item->diamond_color,
                        'diamond_clarity' => $item->diamond_clarity,
                        'solitaire_shape' => $item->solitaire_shape,
                        'solitaire_ring_size' => $item->solitaire_ring_size,
                        'inscription_text' => $item->inscription_text,
                        'selected_image' => $item->selected_image,
                        'variant_price' => $item->variant_price,
                        'old_price' => $item->old_price,
                        'discount_percent' => $item->discount_percent,
                    ],

                    'unit_price' => $unitPrice,
                    'original_price' => $originalPrice,
                    'discount_amount' => $discountAmount,
                    'discount_type' => $item->discount_percent ? 'percentage' : null,
                    'discount_percentage' => $item->discount_percent ?? 0,
                    'quantity' => $qty,
                    'total_price' => $unitPrice * $qty,
                ]);
            } else {
                $product = $item->product;
                $forStore = $this->cartUsesStorefront((int) $product->id, $item->size);
                $priceData = $calcNormalProductPrice($product, $forStore);

                $unitPrice = $priceData['unit_price'];
                $originalPrice = $priceData['original_price'];
                $discountAmount = $priceData['discount_amount'];
                $qty = (int) $item->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,

                    'product_name' => $product->displayName($forStore),
                    'product_image' => $product->image ?? null,

                    'item_options' => [
                        'cart_type' => 'normal',
                        'size' => $item->size ?? null,
                        'for_store' => $forStore,
                    ],

                    'unit_price' => $unitPrice,
                    'original_price' => $originalPrice,
                    'discount_amount' => $discountAmount,
                    'discount_type' => $priceData['discount_type'],
                    'discount_percentage' => $priceData['discount_percentage'],
                    'quantity' => $qty,
                    'total_price' => $unitPrice * $qty,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Update Lead
        |--------------------------------------------------------------------------
        */
        CheckoutLead::where('session_id', session()->getId())
            ->update([
                'is_converted' => true,
                'order_id' => $order->id,
                'last_activity_at' => now(),
                'last_reason' => 'converted_to_order',
            ]);

        /*
        |--------------------------------------------------------------------------
        | 9. Clear Cart
        |--------------------------------------------------------------------------
        */
        Cart::whereIn('id', $orderedCartIds)
            ->when($userId, function ($query) use ($userId) {
                return $query->where('user_id', $userId);
            })
            ->when(!$userId, function ($query) use ($sessionId) {
                return $query->where('session_id', $sessionId);
            })
            ->delete();

        $redirect = route('index');

        if ($validated['paymentMethod'] === 'bank_alfalah') {
            $redirect = URL::temporarySignedRoute(
                'bank-alfalah.start',
                now()->addMinutes(15),
                [
                    'order' => $order->id,
                    'transaction_type' => $validated['transactionTypeId'],
                ]
            );
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'redirect' => $redirect,
            'order_number' => $order->order_number,
            'order_total' => $order->total_amount,
        ]);

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        Log::error('Checkout error', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}
    // // Process checkout form submission
    // public function processCheckout(Request $request)
    // {
    //     try {
    //         // Validate request
    //         $request->validate([
    //             'firstName' => 'required|string|max:255',
    //             'lastName' => 'required|string|max:255',
    //             'email' => 'required|email|max:255',
    //             'phone' => 'required|string|max:20',
    //             'address1' => 'required|string|max:500',
    //             'city' => 'required|string|max:255',
    //             'state' => 'required|string|max:255',
    //             'zipCode' => 'required|string|max:20',
    //             'address2' => 'nullable|string|max:500',
    //             'title' => 'nullable|string|max:10',
    //             'deliveryOption' => 'required|string',
    //             'paymentMethod' => 'required|string',
    //             'orderNotes' => 'nullable|string|max:1000',
    //             'paymentReceipt' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB max
    //         ]);
            
    //         // Get cart items
    //         $userId = Auth::check() ? Auth::id() : null;
    //         $sessionId = !$userId ? session()->getId() : null;
            
    //         $cartItems = Cart::with('product')
    //             ->when($userId, function($query) use ($userId) {
    //                 return $query->where('user_id', $userId);
    //             })
    //             ->when($sessionId, function($query) use ($sessionId) {
    //                 return $query->where('session_id', $sessionId);
    //             })
    //             ->get();
            
    //         if ($cartItems->isEmpty()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Your cart is empty. Please add items before checkout.'
    //             ], 400);
    //         }
            
    //         // Calculate totals
    //         $subtotal = 0;
    //         $orderItems = [];
    //         foreach($cartItems as $item) {
    //             // Calculate final price based on discount_option
    //             $price = $item->product->price;
                
    //             if ($item->product->discount_option == 2 && $item->product->discount_percentage > 0) {
    //                 // Percentage discount
    //                 $price = $item->product->price - ($item->product->price * $item->product->discount_percentage / 100);
    //             } elseif ($item->product->discount_option == 3 && $item->product->discounted_price > 0) {
    //                 // Fixed amount discount
    //                 $price = $item->product->discounted_price;
    //             }
                
    //             $price = max(0, $price); // Ensure price doesn't go below 0
    //             $subtotal += $price * $item->quantity;
                
    //             $orderItems[] = [
    //                 'product_id' => $item->product_id,
    //                 'product_name' => $item->product->name,
    //                 'quantity' => $item->quantity,
    //                 'unit_price' => $price,
    //                 'total_price' => $price * $item->quantity
    //             ];
    //         }
            
    //         $shipping = 0; // Free shipping
    //         $total = $subtotal + $shipping;
            
    //         // Handle file upload
    //         $receiptPath = null;
    //         if ($request->hasFile('paymentReceipt')) {
    //             $file = $request->file('paymentReceipt');
    //             $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    //             $receiptPath = 'uploads/payments/' . $fileName;
    //             $file->move(public_path('uploads/payments'), $fileName);
    //         }
            
    //         // Create order in database
    //         $order = Order::create([
    //             'order_number' => Order::generateOrderNumber(),
    //             'status' => 'pending',
    //             'user_id' => $userId,
    //             'session_id' => $sessionId,
    //             'title' => $request->title,
    //             'first_name' => $request->firstName,
    //             'last_name' => $request->lastName,
    //             'email' => $request->email,
    //             'phone' => $request->phone,
    //             'address1' => $request->address1,
    //             'address2' => $request->address2,
    //             'city' => $request->city,
    //             'state' => $request->state,
    //             'zip_code' => $request->zipCode,
    //             'delivery_option' => $request->deliveryOption,
    //             'payment_method' => $request->paymentMethod,
    //             'payment_receipt' => $receiptPath,
    //             'payment_status' => 'pending',
    //             'order_notes' => $request->orderNotes,
    //             'subtotal' => $subtotal,
    //             'shipping_cost' => $shipping,
    //             'total_amount' => $total,
    //         ]);
            
    //         // Create order items
    //         foreach($cartItems as $item) {
    //             $product = $item->product;
                
    //             // Calculate pricing details
    //             $originalPrice = $product->price;
    //             $unitPrice = $product->price;
    //             $discountAmount = 0;
    //             $discountType = null;
    //             $discountPercentage = null;
                
    //             if ($product->discount_option == 2 && $product->discount_percentage > 0) {
    //                 // Percentage discount
    //                 $unitPrice = $product->price - ($product->price * $product->discount_percentage / 100);
    //                 $discountAmount = $product->price - $unitPrice;
    //                 $discountType = 'percentage';
    //                 $discountPercentage = $product->discount_percentage;
    //             } elseif ($product->discount_option == 3 && $product->discounted_price > 0) {
    //                 // Fixed amount discount
    //                 $unitPrice = $product->discounted_price;
    //                 $discountAmount = $product->price - $product->discounted_price;
    //                 $discountType = 'fixed';
    //             }
                
    //             $unitPrice = max(0, $unitPrice);
    //             $totalPrice = $unitPrice * $item->quantity;
                
    //             OrderItem::create([
    //                 'order_id' => $order->id,
    //                 'product_id' => $item->product_id,
    //                 'product_name' => $product->name,
    //                 'product_image' => $product->image,
    //                 'unit_price' => $unitPrice,
    //                 'original_price' => $originalPrice,
    //                 'discount_amount' => $discountAmount,
    //                 'discount_type' => $discountType,
    //                 'discount_percentage' => $discountPercentage,
    //                 'quantity' => $item->quantity,
    //                 'total_price' => $totalPrice,
    //             ]);
    //         }
            
    //         // Clear the cart
    //         Cart::where('user_id', $userId)
    //             ->orWhere('session_id', $sessionId)
    //             ->delete();
            
    //         // Store order success in session for display
    //         session()->flash('order_success', [
    //             'order_number' => $order->order_number,
    //             'total' => $order->total_amount,
    //             'order_id' => $order->id
    //         ]);
            
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Order placed successfully! We will verify your payment and process your order.',
    //             'redirect' => route('index'),
    //             'order_total' => $order->total_amount,
    //             'order_number' => $order->order_number
    //         ]);
            
    //     } catch (ValidationException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Please check your form data and try again.',
    //             'errors' => $e->errors()
    //         ], 422);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occurred while processing your order. Please try again.'
    //         ], 500);
    //     }
    // }

public function add(Request $request)
{
    Log::info('Add to cart started', $request->all());

    $cartType = $request->input('cart_type', 'normal');
    $quantity = (int) $request->input('quantity', 1);

    if ($quantity < 1) {
        $quantity = 1;
    }

    $userId = Auth::check() ? Auth::id() : null;
    $sessionId = !$userId ? session()->getId() : null;

    /*
    |--------------------------------------------------------------------------
    | HELPER: Extract first image path from any image array/string format
    |--------------------------------------------------------------------------
    */
    $extractImagePath = function ($value) use (&$extractImagePath) {
        if (empty($value)) {
            return null;
        }

        if (is_string($value)) {
            return $value;
        }

        if (is_object($value)) {
            $value = (array) $value;
        }

        if (!is_array($value)) {
            return null;
        }

        foreach (['image', 'image_path', 'path', 'url', 'src', 'file'] as $key) {
            if (!empty($value[$key])) {
                if (is_string($value[$key])) {
                    return $value[$key];
                }

                if (is_array($value[$key])) {
                    $path = $extractImagePath($value[$key]);

                    if ($path) {
                        return $path;
                    }
                }
            }
        }

        foreach (['images', 'gallery', 'metal_images', 'metals_images'] as $key) {
            if (!empty($value[$key])) {
                $path = $extractImagePath($value[$key]);

                if ($path) {
                    return $path;
                }
            }
        }

        foreach ($value as $item) {
            $path = $extractImagePath($item);

            if ($path) {
                return $path;
            }
        }

        return null;
    };

    /*
    |--------------------------------------------------------------------------
    | HELPER: Fetch solitaire image from metal_images by metal_code
    |--------------------------------------------------------------------------
    */
    $getSolitaireMetalImage = function ($product, $metalCode, $selectedMetal, $requestSelectedImage = null) use ($extractImagePath) {
        if (!empty($requestSelectedImage)) {
            $requestSelectedImage = trim((string) $requestSelectedImage);

            if (str_starts_with($requestSelectedImage, 'http://') || str_starts_with($requestSelectedImage, 'https://')) {
                $parsedPath = parse_url($requestSelectedImage, PHP_URL_PATH);
                $requestSelectedImage = $parsedPath ? ltrim($parsedPath, '/') : $requestSelectedImage;
            }

            $requestSelectedImage = ltrim($requestSelectedImage, '/');

            if ($requestSelectedImage !== '' && !str_contains($requestSelectedImage, 'no-image')) {
                return $requestSelectedImage;
            }
        }

        $metalsImages = $product->metal_images ?? [];

        if (is_string($metalsImages)) {
            $decoded = json_decode($metalsImages, true);
            $metalsImages = is_array($decoded) ? $decoded : [];
        }

        if (is_object($metalsImages)) {
            $metalsImages = (array) $metalsImages;
        }

        if (is_array($metalsImages) && count($metalsImages) > 0) {

            // Format example:
            // metals_images = {
            //   "white_gold": ["image1.jpg", "image2.jpg"],
            //   "yellow_gold": ["image3.jpg"]
            // }
            if (isset($metalsImages[$metalCode])) {
                $path = $extractImagePath($metalsImages[$metalCode]);

                if ($path) {
                    return $path;
                }
            }

            // Case-insensitive key matching
            foreach ($metalsImages as $key => $value) {
                if (is_string($key) && strtolower(trim($key)) === strtolower(trim($metalCode))) {
                    $path = $extractImagePath($value);

                    if ($path) {
                        return $path;
                    }
                }
            }

            // Format example:
            // metals_images = [
            //   {"metal_code": "white_gold", "images": ["image1.jpg"]},
            //   {"metal_code": "yellow_gold", "images": ["image2.jpg"]}
            // ]
            foreach ($metalsImages as $row) {
                if (is_object($row)) {
                    $row = (array) $row;
                }

                if (!is_array($row)) {
                    continue;
                }

                $rowMetalCode = $row['metal_code']
                    ?? $row['code']
                    ?? $row['metal']
                    ?? $row['metalCode']
                    ?? null;

                if ($rowMetalCode && strtolower(trim((string) $rowMetalCode)) === strtolower(trim((string) $metalCode))) {
                    $path = $extractImagePath($row);

                    if ($path) {
                        return $path;
                    }
                }
            }
        }

        // Fallback if image exists inside selected metal array
        $metalImages = data_get($selectedMetal, 'images');
        $path = $extractImagePath($metalImages);

        if ($path) {
            return $path;
        }

        // Final fallback
        return $product->image ?? 'assets/f_assets/image/no-image.png';
    };

    /*
    |--------------------------------------------------------------------------
    | SOLITAIRE PRODUCT ADD TO CART
    |--------------------------------------------------------------------------
    */
    if ($cartType === 'solitaire') {

        $productId = $request->input('solitaire_product_id') ?? $request->input('product_id');
        $ringSize = $request->input('solitaire_ring_size');
        $requestSelectedImage = $request->input('selected_image');

        $inscriptionText = trim((string) $request->input('inscription_text', ''));

        if ($inscriptionText === '') {
            $inscriptionText = null;
        }

        if (!$productId) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        if (!$ringSize) {
            return response()->json([
                'success' => false,
                'message' => 'Please select a ring size.'
            ], 422);
        }

        if ($inscriptionText && strlen($inscriptionText) > 15) {
            return response()->json([
                'success' => false,
                'message' => 'Inscription must be maximum 15 characters.'
            ], 422);
        }

        $product = SolitaireProduct::where('status', 1)->find($productId);

        if (!$product) {
            Log::warning('Solitaire add to cart failed: Product not found', [
                'product_id' => $productId
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        $metals = collect($product->metals ?? []);
        $variants = collect($product->variants ?? []);

        $metalCode = trim((string) $request->input('metal_code', ''));
        if ($metalCode === '') {
            $metalCode = (string) ($product->default_metal_code ?: data_get($metals->first(), 'code', ''));
        }

        $diamondCarat = $request->input('diamond_carat');
        if (!filled($diamondCarat)) {
            $diamondCarat = $product->default_diamond_carat ?: data_get(collect($product->diamond_carats ?? [])->first(), 'value');
        }

        $selectedMetal = $metals->first(function ($metal) use ($metalCode) {
            return (data_get($metal, 'code') === $metalCode)
                || (data_get($metal, 'metal_code') === $metalCode);
        });

        if (!$selectedMetal) {
            return response()->json([
                'success' => false,
                'message' => 'Selected metal is not available.'
            ], 422);
        }

        $diamondCaratFormatted = number_format((float) $diamondCarat, 2, '.', '');

        $selectedVariant = $variants->first(function ($variant) use ($metalCode, $diamondCaratFormatted) {
            $status = data_get($variant, 'status');

            $isActive = !isset($status)
                || $status === true
                || $status === 1
                || $status === '1';

            return $isActive
                && (data_get($variant, 'metal_code') === $metalCode)
                && number_format((float) data_get($variant, 'diamond_carat', 0), 2, '.', '') === $diamondCaratFormatted;
        });

        $presentedVariant = $product->presentVariant($selectedVariant);

        if (!$presentedVariant || empty($presentedVariant['price'])) {
            return response()->json([
                'success' => false,
                'message' => 'Selected metal and carat price is unavailable.'
            ], 422);
        }

        $colorCodes = collect($product->diamondColorOptions())
            ->pluck('code')
            ->map(fn ($code) => strtoupper(trim((string) $code)))
            ->filter()
            ->values();
        $clarityCodes = collect($product->diamondClarityOptions())
            ->pluck('code')
            ->map(fn ($code) => strtoupper(trim((string) $code)))
            ->filter()
            ->values();

        $diamondColor = strtoupper(trim((string) $request->input('diamond_color', '')));
        $diamondClarity = strtoupper(trim((string) $request->input('diamond_clarity', '')));

        if ($diamondColor === '' || !$colorCodes->contains($diamondColor)) {
            $diamondColor = (string) ($colorCodes->first() ?? '');
        }

        if ($diamondClarity === '' || !$clarityCodes->contains($diamondClarity)) {
            $diamondClarity = (string) ($clarityCodes->first() ?? '');
        }

        $diamondColor = $diamondColor !== '' ? $diamondColor : null;
        $diamondClarity = $diamondClarity !== '' ? $diamondClarity : null;

        $shape = strtolower((string) ($product->shape ?: 'oval'));
        if (!array_key_exists($shape, SolitaireProduct::shapeOptions())) {
            $shape = 'oval';
        }

        $price = (float) $presentedVariant['price'];
        $oldPrice = !empty($presentedVariant['old_price']) ? (float) $presentedVariant['old_price'] : null;
        $discount = !empty(data_get($selectedVariant, 'discount_percent')) ? (float) data_get($selectedVariant, 'discount_percent') : null;

        $selectedImage = $getSolitaireMetalImage(
            $product,
            $metalCode,
            $selectedMetal,
            $requestSelectedImage
        );

        $cartItem = Cart::where('cart_type', 'solitaire')
            ->whereNull('product_id')
            ->where('solitaire_product_id', $product->id)
            ->where('metal_code', $metalCode)
            ->where('diamond_carat', $diamondCaratFormatted)
            ->when($diamondColor, function ($query) use ($diamondColor) {
                return $query->where('diamond_color', $diamondColor);
            }, function ($query) {
                return $query->whereNull('diamond_color');
            })
            ->when($diamondClarity, function ($query) use ($diamondClarity) {
                return $query->where('diamond_clarity', $diamondClarity);
            }, function ($query) {
                return $query->whereNull('diamond_clarity');
            })
            ->where('solitaire_ring_size', $ringSize)
            ->where('inscription_text', $inscriptionText)
            ->when($userId, function ($query) use ($userId) {
                return $query->where('user_id', $userId);
            })
            ->when(!$userId, function ($query) use ($sessionId) {
                return $query->where('session_id', $sessionId);
            })
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->variant_price = $price;
            $cartItem->old_price = $oldPrice;
            $cartItem->discount_percent = $discount;
            $cartItem->diamond_color = $diamondColor;
            $cartItem->diamond_clarity = $diamondClarity;
            $cartItem->solitaire_shape = $shape;
            $cartItem->selected_image = $selectedImage;
            $cartItem->save();

            Log::info('Solitaire cart updated', [
                'cart_id' => $cartItem->id,
                'quantity' => $cartItem->quantity,
                'selected_image' => $selectedImage
            ]);
        } else {
            Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId,

                'product_id' => null,
                'solitaire_product_id' => $product->id,

                'quantity' => $quantity,
                'size' => null,
                'solitaire_ring_size' => $ringSize,

                'metal_code' => $metalCode,
                'metal_name' => data_get($selectedMetal, 'name') ?? data_get($selectedMetal, 'metal_name') ?? $metalCode,
                'diamond_carat' => $diamondCaratFormatted,
                'diamond_color' => $diamondColor,
                'diamond_clarity' => $diamondClarity,
                'solitaire_shape' => $shape,
                'inscription_text' => $inscriptionText,

                'selected_image' => $selectedImage,

                'variant_price' => $price,
                'old_price' => $oldPrice,
                'discount_percent' => $discount,

                'cart_type' => 'solitaire',
            ]);

            Log::info('New solitaire cart item created', [
                'solitaire_product_id' => $product->id,
                'metal_code' => $metalCode,
                'diamond_carat' => $diamondCaratFormatted,
                'solitaire_ring_size' => $ringSize,
                'quantity' => $quantity,
                'selected_image' => $selectedImage
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Solitaire product added to cart!'
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | NORMAL PRODUCT ADD TO CART
    |--------------------------------------------------------------------------
    */
    $productId = $request->input('product_id');
    $size = $request->input('size');

    $product = Products::find($productId);

    if (!$product) {
        Log::warning('Add to cart failed: Product not found', [
            'product_id' => $productId
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Product not found.'
        ], 404);
    }

    if (
        $product->isWatchProduct()
        && $product->quantity !== null
        && (int) $product->quantity === 0
    ) {
        return response()->json([
            'success' => false,
            'message' => 'This product is currently out of stock.'
        ], 422);
    }

    $cartItem = Cart::where('cart_type', 'normal')
        ->where('product_id', $productId)
        ->where('size', $size)
        ->when($userId, function ($query) use ($userId) {
            return $query->where('user_id', $userId);
        })
        ->when(!$userId, function ($query) use ($sessionId) {
            return $query->where('session_id', $sessionId);
        })
        ->first();

    $this->setCartStorefront((int) $productId, $size, $request->boolean('store'));

    if ($cartItem) {
        $cartItem->quantity += $quantity;
        $cartItem->save();

        Log::info('Normal cart updated', [
            'cart_id' => $cartItem->id,
            'quantity' => $cartItem->quantity
        ]);
    } else {
        Cart::create([
            'user_id' => $userId,
            'session_id' => $sessionId,

            'product_id' => $productId,
            'solitaire_product_id' => null,

            'quantity' => $quantity,
            'size' => $size,
            'solitaire_ring_size' => null,

            'metal_code' => null,
            'metal_name' => null,
            'diamond_carat' => null,
            'inscription_text' => null,
            'selected_image' => null,
            'variant_price' => null,
            'old_price' => null,
            'discount_percent' => null,

            'cart_type' => 'normal',
        ]);

        Log::info('New normal cart item created', [
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }

    return response()->json([
        'success' => true,
        'message' => 'Product added to cart!'
    ]);
}
}
