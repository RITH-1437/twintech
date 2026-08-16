<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CartItemController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\CouponRedemptionController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\InventoryItemController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\InvoiceLineController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderItemController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PaywayBatchController;
use App\Http\Controllers\Api\PaywayWebhookController;
use App\Http\Controllers\Api\PlanController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\ProductReviewController;
use App\Http\Controllers\Api\ProductSpecController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PurchaseOrderController;
use App\Http\Controllers\Api\RepairEventController;
use App\Http\Controllers\Api\RepairJobController;
use App\Http\Controllers\Api\RepairPartController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\StockMovementController;
use App\Http\Controllers\Api\StockUnitController;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\SupportTicketController;
use App\Http\Controllers\Api\TicketMessageController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\WarrantyClaimController;
use App\Http\Controllers\Api\WarrantyController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::prefix('profiles')->middleware('auth:api')->group(function () {
    Route::get('me', [ProfileController::class, 'me']);
    Route::put('me', [ProfileController::class, 'updateMe']);
    Route::post('me/avatar', [ProfileController::class, 'uploadAvatar']);
    Route::delete('me/avatar', [ProfileController::class, 'removeAvatar']);
    Route::get('{id}', [ProfileController::class, 'show']);
    Route::put('{id}', [ProfileController::class, 'update'])->middleware('role:owner,manager');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:owner,manager')->group(function () {
        Route::get('user-roles', [UserRoleController::class, 'index']);
        Route::delete('user-roles/{id}', [UserRoleController::class, 'destroy']);
        Route::get('users/{userId}/roles', [UserRoleController::class, 'rolesOfUser']);
        Route::post('users/{userId}/roles', [UserRoleController::class, 'assign']);
    });

    Route::get('roles/available', [UserRoleController::class, 'available'])->middleware('role:owner,manager');
});

// ============================================================
// Phase 2: Master Data
// ============================================================

Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/tree', [CategoryController::class, 'tree']);
Route::get('categories/{id}', [CategoryController::class, 'show']);
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:owner')->group(function () {
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{id}', [CategoryController::class, 'update']);
        Route::delete('categories/{id}', [CategoryController::class, 'destroy']);
    });
});

Route::get('stores', [StoreController::class, 'index']);
Route::get('stores/{id}', [StoreController::class, 'show']);
Route::middleware('auth:api')->group(function () {
    Route::get('stores/{id}/employees', [StoreController::class, 'employees'])->middleware('role:manager,owner');
    Route::middleware('role:owner')->group(function () {
        Route::post('stores', [StoreController::class, 'store']);
        Route::put('stores/{id}', [StoreController::class, 'update']);
        Route::delete('stores/{id}', [StoreController::class, 'destroy']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,owner')->group(function () {
        Route::get('employees', [EmployeeController::class, 'index']);
        Route::get('employees/technicians', [EmployeeController::class, 'technicians']);
        Route::get('employees/{id}', [EmployeeController::class, 'show']);
        Route::get('employees/{id}/performance', [EmployeeController::class, 'performance']);
        Route::put('employees/{id}', [EmployeeController::class, 'update']);
        Route::put('employees/{id}/status', [EmployeeController::class, 'updateStatus']);
    });
    Route::post('employees', [EmployeeController::class, 'store'])->middleware('role:owner');
    Route::delete('employees/{id}', [EmployeeController::class, 'destroy'])->middleware('role:owner');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('customers', [CustomerController::class, 'index']);
        Route::get('customers/{id}', [CustomerController::class, 'show']);
        Route::get('customers/{id}/loyalty-points', [CustomerController::class, 'loyaltyPoints']);
        Route::post('customers', [CustomerController::class, 'store']);
        Route::put('customers/{id}', [CustomerController::class, 'update']);
    });
    Route::delete('customers/{id}', [CustomerController::class, 'destroy'])->middleware('role:owner');
    Route::put('customers/{id}/tier', [CustomerController::class, 'updateTier'])->middleware('role:manager,owner');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('warehouses', [WarehouseController::class, 'index']);
        Route::get('warehouses/{id}', [WarehouseController::class, 'show']);
    });
    Route::post('warehouses', [WarehouseController::class, 'store'])->middleware('role:owner');
    Route::put('warehouses/{id}', [WarehouseController::class, 'update'])->middleware('role:manager,owner');
    Route::delete('warehouses/{id}', [WarehouseController::class, 'destroy'])->middleware('role:owner');
});

Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('suppliers', [SupplierController::class, 'index']);
        Route::get('suppliers/{id}', [SupplierController::class, 'show']);
    });
    Route::post('suppliers', [SupplierController::class, 'store'])->middleware('role:manager,owner');
    Route::put('suppliers/{id}', [SupplierController::class, 'update'])->middleware('role:manager,owner');
    Route::put('suppliers/{id}/status', [SupplierController::class, 'updateStatus'])->middleware('role:manager,owner');
    Route::delete('suppliers/{id}', [SupplierController::class, 'destroy'])->middleware('role:owner');
});

// ============================================================
// Phase 3: Product Catalog
// ============================================================

// Products (public endpoints)
Route::get('products', [ProductController::class, 'index']);
Route::get('products/featured', [ProductController::class, 'featured']);
Route::get('products/search', [ProductController::class, 'search']);
Route::get('products/{id}', [ProductController::class, 'show']);
Route::get('products/slug/{slug}', [ProductController::class, 'showBySlug']);
Route::get('products/{id}/availability', [ProductController::class, 'availability']);

// Products (protected endpoints)
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,owner')->group(function () {
        Route::post('products', [ProductController::class, 'store']);
        Route::put('products/{id}', [ProductController::class, 'update']);
        Route::put('products/{id}/publish', [ProductController::class, 'publish']);
        Route::put('products/{id}/unpublish', [ProductController::class, 'unpublish']);
    });
    Route::delete('products/{id}', [ProductController::class, 'destroy'])->middleware('role:owner');
});

// Product Specs
Route::get('products/{productId}/specs', [ProductSpecController::class, 'index']);
Route::middleware('auth:api')->middleware('role:manager,owner')->group(function () {
    Route::post('products/{productId}/specs', [ProductSpecController::class, 'store']);
    Route::post('products/{productId}/specs/batch', [ProductSpecController::class, 'batch']);
    Route::put('product-specs/{id}', [ProductSpecController::class, 'update']);
    Route::delete('product-specs/{id}', [ProductSpecController::class, 'destroy']);
});

// Product Images
Route::get('products/{productId}/images', [ProductImageController::class, 'index']);
Route::middleware('auth:api')->middleware('role:manager,owner')->group(function () {
    Route::post('products/{productId}/images', [ProductImageController::class, 'store']);
    Route::put('product-images/{id}', [ProductImageController::class, 'update']);
    Route::delete('product-images/{id}', [ProductImageController::class, 'destroy']);
    Route::put('product-images/{id}/primary', [ProductImageController::class, 'setPrimary']);
});

// Product Reviews (public endpoints)
Route::get('products/{productId}/reviews', [ProductReviewController::class, 'index']);

// Product Reviews (customer endpoints)
Route::middleware('auth:api')->group(function () {
    Route::post('products/{productId}/reviews', [ProductReviewController::class, 'store']);
    Route::put('product-reviews/{id}', [ProductReviewController::class, 'update']);
    Route::delete('product-reviews/{id}', [ProductReviewController::class, 'destroy']);
});

// Product Reviews (moderation endpoints)
Route::middleware('auth:api')->middleware('role:manager,owner')->group(function () {
    Route::get('reviews/pending', [ProductReviewController::class, 'pending']);
    Route::put('product-reviews/{id}/approve', [ProductReviewController::class, 'approve']);
    Route::put('product-reviews/{id}/reject', [ProductReviewController::class, 'reject']);
});

// ============================================================
// Phase 4: Inventory Management
// ============================================================

// Inventory Items
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('inventory', [InventoryItemController::class, 'index']);
        Route::get('inventory/low-stock', [InventoryItemController::class, 'lowStock']);
        Route::get('inventory/out-of-stock', [InventoryItemController::class, 'outOfStock']);
        Route::get('inventory/{id}', [InventoryItemController::class, 'show']);
        Route::get('inventory/{id}/movements', [InventoryItemController::class, 'movements']);
    });
    Route::post('inventory', [InventoryItemController::class, 'store'])->middleware('role:manager,owner');
    Route::put('inventory/{id}', [InventoryItemController::class, 'update'])->middleware('role:manager,owner');
    Route::post('inventory/{id}/adjust', [InventoryItemController::class, 'adjust'])->middleware('role:manager,owner');
});

// Stock Units
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('stock-units', [StockUnitController::class, 'index']);
        Route::get('stock-units/{id}', [StockUnitController::class, 'show']);
        Route::get('stock-units/serial/{serial}', [StockUnitController::class, 'findBySerial']);
        Route::post('stock-units', [StockUnitController::class, 'store']);
        Route::put('stock-units/{id}', [StockUnitController::class, 'update']);
        Route::put('stock-units/{id}/state', [StockUnitController::class, 'updateState']);
    });
});

// Stock Movements
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('stock-movements', [StockMovementController::class, 'index']);
        Route::get('stock-movements/recent', [StockMovementController::class, 'recent']);
        Route::get('stock-movements/{id}', [StockMovementController::class, 'show']);
        Route::post('stock-movements', [StockMovementController::class, 'store']);
    });
});

// Purchase Orders
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('purchase-orders', [PurchaseOrderController::class, 'index']);
        Route::get('purchase-orders/{id}', [PurchaseOrderController::class, 'show']);
        Route::get('purchase-orders/{id}/lines', [PurchaseOrderController::class, 'lines']);
    });
    Route::middleware('role:manager,owner')->group(function () {
        Route::post('purchase-orders', [PurchaseOrderController::class, 'store']);
        Route::put('purchase-orders/{id}', [PurchaseOrderController::class, 'update']);
        Route::delete('purchase-orders/{id}', [PurchaseOrderController::class, 'destroy']);
        Route::put('purchase-orders/{id}/submit', [PurchaseOrderController::class, 'submit']);
        Route::put('purchase-orders/{id}/receive', [PurchaseOrderController::class, 'receive']);
        Route::post('purchase-orders/{id}/lines', [PurchaseOrderController::class, 'addLine']);
        Route::put('purchase-order-lines/{lineId}', [PurchaseOrderController::class, 'updateLine']);
        Route::delete('purchase-order-lines/{lineId}', [PurchaseOrderController::class, 'deleteLine']);
    });
    Route::middleware('role:owner')->group(function () {
        Route::put('purchase-orders/{id}/approve', [PurchaseOrderController::class, 'approve']);
        Route::put('purchase-orders/{id}/complete', [PurchaseOrderController::class, 'complete']);
        Route::put('purchase-orders/{id}/cancel', [PurchaseOrderController::class, 'cancel']);
    });
});


// ============================================================
// Phase 5: E-commerce Flow
// ============================================================

// Carts
Route::middleware('auth:api')->group(function () {
    Route::get('carts/me', [CartController::class, 'me']);
    Route::get('carts/{id}/summary', [CartController::class, 'summary']);
    Route::delete('carts/{id}/clear', [CartController::class, 'clear']);
    Route::delete('carts/{id}', [CartController::class, 'destroy']);
});

// Cart Items
Route::middleware('auth:api')->group(function () {
    Route::get('carts/{cartId}/items', [CartItemController::class, 'index']);
    Route::post('carts/{cartId}/items', [CartItemController::class, 'store']);
    Route::put('cart-items/{id}/quantity', [CartItemController::class, 'updateQuantity']);
    Route::delete('cart-items/{id}', [CartItemController::class, 'destroy']);
    Route::delete('carts/{cartId}/items/clear', [CartItemController::class, 'clearAll']);
});

// Coupons
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::post('coupons/validate', [CouponController::class, 'validate']);
    
    // Manager endpoints
    Route::middleware('role:manager,owner')->group(function () {
        Route::get('coupons', [CouponController::class, 'index']);
        Route::get('coupons/active', [CouponController::class, 'active']);
        Route::get('coupons/{id}', [CouponController::class, 'show']);
        Route::post('coupons', [CouponController::class, 'store']);
        Route::put('coupons/{id}', [CouponController::class, 'update']);
    });

    // Owner endpoints
    Route::delete('coupons/{id}', [CouponController::class, 'destroy'])->middleware('role:owner');
});

// Wishlists
Route::middleware('auth:api')->group(function () {
    Route::get('wishlists/me', [WishlistController::class, 'me']);
    Route::post('wishlists', [WishlistController::class, 'store']);
    Route::delete('wishlists/{id}', [WishlistController::class, 'destroy']);
    Route::delete('wishlists/products/{productId}', [WishlistController::class, 'removeProduct']);
});

// Orders
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::get('orders/me', [OrderController::class, 'myOrders']);
    Route::post('orders/checkout', [OrderController::class, 'checkout']);
    
    // Customer + Staff endpoints
    Route::get('orders/{id}', [OrderController::class, 'show']);
    Route::get('orders/number/{orderNumber}', [OrderController::class, 'showByNumber']);
    Route::put('orders/{id}/cancel', [OrderController::class, 'cancel']);
    
    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('orders', [OrderController::class, 'index']);
        Route::put('orders/{id}/fulfill', [OrderController::class, 'fulfill']);
    });
    
    // Manager endpoints
    Route::put('orders/{id}/refund', [OrderController::class, 'refund'])->middleware('role:manager,owner');
});

// Order Items
Route::middleware('auth:api')->group(function () {
    Route::get('orders/{orderId}/items', [OrderItemController::class, 'index']);
    Route::get('order-items/{id}', [OrderItemController::class, 'show']);
});

// ============================================================
// Phase 6: Payment Processing
// ============================================================

// PayWay Webhooks (public endpoint - gateway callback)
Route::post('payway/webhooks', [PaywayWebhookController::class, 'handle']);

// PayWay Webhooks (admin endpoints)
Route::middleware('auth:api')->middleware('role:owner')->group(function () {
    Route::get('payway/webhooks', [PaywayWebhookController::class, 'index']);
    Route::get('payway/webhooks/{id}', [PaywayWebhookController::class, 'show']);
    Route::post('payway/webhooks/{id}/retry', [PaywayWebhookController::class, 'retry']);
});

// Payments
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('payments', [PaymentController::class, 'index']);
        Route::get('payments/{id}', [PaymentController::class, 'show']);
        Route::get('payments/order/{orderId}', [PaymentController::class, 'byOrder']);
    });
    Route::post('payments', [PaymentController::class, 'store']);
    Route::put('payments/{id}/confirm', [PaymentController::class, 'confirm'])->middleware('role:manager,technician,cashier,owner');
    Route::put('payments/{id}/refund', [PaymentController::class, 'refund'])->middleware('role:manager,owner');
});

// PayWay Batches
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,owner')->group(function () {
        Route::get('payway/batches', [PaywayBatchController::class, 'index']);
        Route::get('payway/batches/{id}', [PaywayBatchController::class, 'show']);
        Route::get('payway/batches/{id}/transactions', [PaywayBatchController::class, 'transactions']);
    });
    Route::post('payway/batches/settle', [PaywayBatchController::class, 'settle'])->middleware('role:owner');
});

// Coupon Redemptions
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,owner')->group(function () {
        Route::get('coupon-redemptions', [CouponRedemptionController::class, 'index']);
        Route::get('coupon-redemptions/{id}', [CouponRedemptionController::class, 'show']);
        Route::get('coupons/{couponId}/redemptions', [CouponRedemptionController::class, 'byCoupon']);
    });
    Route::get('customers/{customerId}/redemptions', [CouponRedemptionController::class, 'byCustomer'])->middleware('role:manager,technician,cashier,owner');
});

// ============================================================
// Phase 7: Invoicing
// ============================================================

// Invoices
Route::middleware('auth:api')->group(function () {
    // Customer + Staff endpoints
    Route::get('invoices/{id}', [InvoiceController::class, 'show']);
    Route::get('invoices/{id}/pdf', [InvoiceController::class, 'pdf']);
    Route::get('invoices/{invoiceId}/lines', [InvoiceLineController::class, 'index']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('invoices', [InvoiceController::class, 'index']);
        Route::post('invoices', [InvoiceController::class, 'store']);
        Route::put('invoices/{id}', [InvoiceController::class, 'update']);
        Route::put('invoices/{id}/mark-paid', [InvoiceController::class, 'markPaid']);
        Route::post('invoices/{id}/send-email', [InvoiceController::class, 'sendEmail']);
        Route::post('invoices/{invoiceId}/lines', [InvoiceLineController::class, 'store']);
        Route::put('invoice-lines/{id}', [InvoiceLineController::class, 'update']);
        Route::delete('invoice-lines/{id}', [InvoiceLineController::class, 'destroy']);
    });
    Route::put('invoices/{id}/void', [InvoiceController::class, 'void'])->middleware('role:manager,owner');
});

// ============================================================
// Phase 8: Repair Services
// ============================================================

// Services (public catalog)
Route::get('services', [ServiceController::class, 'index']);
Route::get('services/{slug}', [ServiceController::class, 'showBySlug']);

// Services (management)
Route::middleware('auth:api')->group(function () {
    Route::post('services', [ServiceController::class, 'store'])->middleware('role:manager,owner');
    Route::put('services/{id}', [ServiceController::class, 'update'])->middleware('role:manager,owner');
    Route::put('services/{id}/activate', [ServiceController::class, 'activate'])->middleware('role:manager,owner');
    Route::put('services/{id}/deactivate', [ServiceController::class, 'deactivate'])->middleware('role:manager,owner');
    Route::delete('services/{id}', [ServiceController::class, 'destroy'])->middleware('role:owner');
});

// Appointments
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::get('appointments/me', [AppointmentController::class, 'myAppointments']);
    Route::get('appointments/available-slots', [AppointmentController::class, 'availableSlots']);
    Route::post('appointments', [AppointmentController::class, 'store']);
    Route::put('appointments/{id}/cancel', [AppointmentController::class, 'cancel']);

    // Customer + Staff endpoints
    Route::get('appointments/{id}', [AppointmentController::class, 'show']);
    Route::put('appointments/{id}', [AppointmentController::class, 'update']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('appointments', [AppointmentController::class, 'index']);
        Route::put('appointments/{id}/confirm', [AppointmentController::class, 'confirm']);
    });
});

// Repair Jobs
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::get('repair-jobs/me', [RepairJobController::class, 'myRepairJobs']);
    Route::put('repair-jobs/{id}/approve-quote', [RepairJobController::class, 'approveQuote']);

    // Customer + Staff endpoints
    Route::get('repair-jobs/{jobNumber}', [RepairJobController::class, 'showByJobNumber']);
    Route::get('repair-jobs/{id}/timeline', [RepairJobController::class, 'timeline']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('repair-jobs', [RepairJobController::class, 'index']);
        Route::post('repair-jobs', [RepairJobController::class, 'store']);
        Route::put('repair-jobs/{id}', [RepairJobController::class, 'update']);
    });

    // Technician endpoints
    Route::middleware('role:technician,manager,owner')->group(function () {
        Route::put('repair-jobs/{id}/quote', [RepairJobController::class, 'submitQuote']);
        Route::put('repair-jobs/{id}/status', [RepairJobController::class, 'updateStatus']);
        Route::put('repair-jobs/{id}/complete', [RepairJobController::class, 'complete']);
    });

    // Manager endpoints
    Route::put('repair-jobs/{id}/assign', [RepairJobController::class, 'assign'])->middleware('role:manager,owner');
});

// Repair Events
Route::middleware('auth:api')->group(function () {
    // Customer + Staff endpoints
    Route::get('repair-jobs/{jobId}/events', [RepairEventController::class, 'index']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::post('repair-jobs/{jobId}/events', [RepairEventController::class, 'store']);
        Route::put('repair-events/{id}', [RepairEventController::class, 'update']);
    });

    // Manager endpoints
    Route::delete('repair-events/{id}', [RepairEventController::class, 'destroy'])->middleware('role:manager,owner');
});

// Repair Parts
Route::middleware('auth:api')->group(function () {
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('repair-jobs/{jobId}/parts', [RepairPartController::class, 'index']);
    });

    Route::middleware('role:technician,manager,owner')->group(function () {
        Route::post('repair-jobs/{jobId}/parts', [RepairPartController::class, 'store']);
        Route::put('repair-parts/{id}', [RepairPartController::class, 'update']);
        Route::delete('repair-parts/{id}', [RepairPartController::class, 'destroy']);
    });
});

// ============================================================
// Phase 9: Warranty Management
// ============================================================

// Warranties
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::get('warranties/me', [WarrantyController::class, 'myWarranties']);
    Route::get('warranties/check', [WarrantyController::class, 'check']);

    // Customer + Staff endpoints
    Route::get('warranties/{id}', [WarrantyController::class, 'show']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('warranties', [WarrantyController::class, 'index']);
        Route::post('warranties', [WarrantyController::class, 'store']);
        Route::put('warranties/{id}', [WarrantyController::class, 'update']);
    });

    // Manager endpoints
    Route::put('warranties/{id}/void', [WarrantyController::class, 'void'])->middleware('role:manager,owner');
});

// Warranty Claims
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::get('warranty-claims/me', [WarrantyClaimController::class, 'myClaims']);
    Route::post('warranty-claims', [WarrantyClaimController::class, 'store']);

    // Customer + Staff endpoints
    Route::get('warranty-claims/{claimCode}', [WarrantyClaimController::class, 'showByClaimCode']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('warranty-claims', [WarrantyClaimController::class, 'index']);
        Route::put('warranty-claims/{id}', [WarrantyClaimController::class, 'update']);
        Route::put('warranty-claims/{id}/close', [WarrantyClaimController::class, 'close']);
    });

    // Manager endpoints
    Route::middleware('role:manager,owner')->group(function () {
        Route::put('warranty-claims/{id}/approve', [WarrantyClaimController::class, 'approve']);
        Route::put('warranty-claims/{id}/reject', [WarrantyClaimController::class, 'reject']);
    });
});

// ============================================================
// Phase 10: Customer Support
// ============================================================

// Support Tickets
Route::middleware('auth:api')->group(function () {
    // Customer endpoints
    Route::get('support-tickets/me', [SupportTicketController::class, 'myTickets']);
    Route::post('support-tickets', [SupportTicketController::class, 'store']);

    // Customer + Staff endpoints
    Route::get('support-tickets/{ticketCode}', [SupportTicketController::class, 'showByCode']);
    Route::put('support-tickets/{id}/reopen', [SupportTicketController::class, 'reopen']);

    // Staff endpoints
    Route::middleware('role:manager,technician,cashier,owner')->group(function () {
        Route::get('support-tickets', [SupportTicketController::class, 'index']);
        Route::put('support-tickets/{id}', [SupportTicketController::class, 'update']);
        Route::put('support-tickets/{id}/resolve', [SupportTicketController::class, 'resolve']);
        Route::put('support-tickets/{id}/close', [SupportTicketController::class, 'close']);
    });

    // Manager endpoints
    Route::put('support-tickets/{id}/assign', [SupportTicketController::class, 'assign'])->middleware('role:manager,owner');
});

// Ticket Messages
Route::middleware('auth:api')->group(function () {
    // Customer + Staff endpoints
    Route::get('support-tickets/{ticketId}/messages', [TicketMessageController::class, 'index']);
    Route::post('support-tickets/{ticketId}/messages', [TicketMessageController::class, 'store']);

    // Author endpoints
    Route::put('ticket-messages/{id}', [TicketMessageController::class, 'update']);
    Route::delete('ticket-messages/{id}', [TicketMessageController::class, 'destroy']);
});

// ============================================================
// Phase 11: Content & Communication
// ============================================================

// Notifications
Route::middleware('auth:api')->group(function () {
    Route::get('notifications/me', [NotificationController::class, 'me']);
    Route::get('notifications/unread', [NotificationController::class, 'unread']);
    Route::put('notifications/read-all', [NotificationController::class, 'readAll']);
    Route::delete('notifications/clear', [NotificationController::class, 'clear']);
    Route::put('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);
});

// Blog Posts
Route::get('blog-posts', [BlogPostController::class, 'index']);
Route::get('blog-posts/drafts', [BlogPostController::class, 'drafts'])->middleware(['auth:api', 'role:manager,owner']);
Route::get('blog-posts/{slug}', [BlogPostController::class, 'showBySlug']);

Route::middleware(['auth:api', 'role:manager,owner'])->group(function () {
    Route::post('blog-posts', [BlogPostController::class, 'store']);
    Route::put('blog-posts/{id}', [BlogPostController::class, 'update']);
    Route::put('blog-posts/{id}/publish', [BlogPostController::class, 'publish']);
    Route::put('blog-posts/{id}/unpublish', [BlogPostController::class, 'unpublish']);
    Route::delete('blog-posts/{id}', [BlogPostController::class, 'destroy']);
});

// Plans
Route::get('plans', [PlanController::class, 'index']);
Route::get('plans/{id}', [PlanController::class, 'show']);

Route::middleware(['auth:api', 'role:manager,owner'])->group(function () {
    Route::post('plans', [PlanController::class, 'store']);
    Route::put('plans/{id}', [PlanController::class, 'update']);
    Route::delete('plans/{id}', [PlanController::class, 'destroy']);
    Route::put('plans/{id}/feature', [PlanController::class, 'toggleFeatured']);
});

// ============================================================
// Phase 12: Analytics & Reporting
// ============================================================

// Reports
Route::middleware(['auth:api', 'role:manager,owner'])->group(function () {
    Route::get('reports', [ReportController::class, 'index']);
    Route::get('reports/types', [ReportController::class, 'types']);
    Route::get('reports/{reportCode}', [ReportController::class, 'showByCode']);
    Route::post('reports', [ReportController::class, 'store']);
    Route::get('reports/{id}/download', [ReportController::class, 'download']);
    Route::delete('reports/{id}', [ReportController::class, 'destroy']);
});

// Audit Logs
Route::middleware(['auth:api', 'role:owner'])->group(function () {
    Route::get('audit-logs', [AuditLogController::class, 'index']);
    Route::get('audit-logs/{id}', [AuditLogController::class, 'show']);
    Route::get('audit-logs/user/{userId}', [AuditLogController::class, 'getUserActivity']);
    Route::get('audit-logs/entity/{type}/{id}', [AuditLogController::class, 'getEntityHistory']);
});

// Analytics
Route::middleware(['auth:api', 'role:manager,owner'])->group(function () {
    Route::get('analytics/summary', [AnalyticsController::class, 'summary']);
});
