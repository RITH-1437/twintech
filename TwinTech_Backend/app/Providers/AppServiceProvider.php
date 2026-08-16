<?php

namespace App\Providers;

use App\Repositories\Contracts\CartItemRepositoryContract;
use App\Repositories\Contracts\CartRepositoryContract;
use App\Repositories\Contracts\BlogPostRepositoryContract;
use App\Repositories\Contracts\CategoryRepositoryContract;
use App\Repositories\Contracts\CouponRedemptionRepositoryContract;
use App\Repositories\Contracts\CouponRepositoryContract;
use App\Repositories\Contracts\CustomerRepositoryContract;
use App\Repositories\Contracts\EmployeeRepositoryContract;
use App\Repositories\Contracts\InventoryItemRepositoryContract;
use App\Repositories\Contracts\InvoiceLineRepositoryContract;
use App\Repositories\Contracts\InvoiceRepositoryContract;
use App\Repositories\Contracts\NotificationRepositoryContract;
use App\Repositories\Contracts\OrderItemRepositoryContract;
use App\Repositories\Contracts\OrderRepositoryContract;
use App\Repositories\Contracts\PaymentRepositoryContract;
use App\Repositories\Contracts\PaywayBatchRepositoryContract;
use App\Repositories\Contracts\PaywayWebhookRepositoryContract;
use App\Repositories\Contracts\PlanRepositoryContract;
use App\Repositories\Contracts\ProductImageRepositoryContract;
use App\Repositories\Contracts\ProductRepositoryContract;
use App\Repositories\Contracts\ProductReviewRepositoryContract;
use App\Repositories\Contracts\ProductSpecRepositoryContract;
use App\Repositories\Contracts\ProfileRepositoryContract;
use App\Repositories\Contracts\PurchaseOrderLineRepositoryContract;
use App\Repositories\Contracts\PurchaseOrderRepositoryContract;
use App\Repositories\Contracts\RepairEventRepositoryContract;
use App\Repositories\Contracts\RepairJobRepositoryContract;
use App\Repositories\Contracts\RepairPartRepositoryContract;
use App\Repositories\Contracts\ServiceRepositoryContract;
use App\Repositories\Contracts\AppointmentRepositoryContract;
use App\Repositories\Contracts\StockMovementRepositoryContract;
use App\Repositories\Contracts\StockUnitRepositoryContract;
use App\Repositories\Contracts\StoreRepositoryContract;
use App\Repositories\Contracts\SupplierRepositoryContract;
use App\Repositories\Contracts\SupportTicketRepositoryContract;
use App\Repositories\Contracts\TicketMessageRepositoryContract;
use App\Repositories\Contracts\UserRepositoryContract;
use App\Repositories\Contracts\UserRoleRepositoryContract;
use App\Repositories\Contracts\WarehouseRepositoryContract;
use App\Repositories\Contracts\WarrantyClaimRepositoryContract;
use App\Repositories\Contracts\WarrantyRepositoryContract;
use App\Repositories\Contracts\WishlistRepositoryContract;
use App\Repositories\Contracts\ReportRepositoryContract;
use App\Repositories\Contracts\AuditLogRepositoryContract;
use App\Repositories\Eloquent\CartItemRepository;
use App\Repositories\Eloquent\CartRepository;
use App\Repositories\Eloquent\BlogPostRepository;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Eloquent\CouponRedemptionRepository;
use App\Repositories\Eloquent\CouponRepository;
use App\Repositories\Eloquent\CustomerRepository;
use App\Repositories\Eloquent\EmployeeRepository;
use App\Repositories\Eloquent\InventoryItemRepository;
use App\Repositories\Eloquent\InvoiceLineRepository;
use App\Repositories\Eloquent\InvoiceRepository;
use App\Repositories\Eloquent\NotificationRepository;
use App\Repositories\Eloquent\OrderItemRepository;
use App\Repositories\Eloquent\OrderRepository;
use App\Repositories\Eloquent\PaymentRepository;
use App\Repositories\Eloquent\PaywayBatchRepository;
use App\Repositories\Eloquent\PaywayWebhookRepository;
use App\Repositories\Eloquent\PlanRepository;
use App\Repositories\Eloquent\ProductImageRepository;
use App\Repositories\Eloquent\ProductRepository;
use App\Repositories\Eloquent\ProductReviewRepository;
use App\Repositories\Eloquent\ProductSpecRepository;
use App\Repositories\Eloquent\ProfileRepository;
use App\Repositories\Eloquent\PurchaseOrderLineRepository;
use App\Repositories\Eloquent\PurchaseOrderRepository;
use App\Repositories\Eloquent\RepairEventRepository;
use App\Repositories\Eloquent\RepairJobRepository;
use App\Repositories\Eloquent\RepairPartRepository;
use App\Repositories\Eloquent\ServiceRepository;
use App\Repositories\Eloquent\AppointmentRepository;
use App\Repositories\Eloquent\StockMovementRepository;
use App\Repositories\Eloquent\StockUnitRepository;
use App\Repositories\Eloquent\StoreRepository;
use App\Repositories\Eloquent\SupplierRepository;
use App\Repositories\Eloquent\SupportTicketRepository;
use App\Repositories\Eloquent\TicketMessageRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\UserRoleRepository;
use App\Repositories\Eloquent\WarehouseRepository;
use App\Repositories\Eloquent\WarrantyClaimRepository;
use App\Repositories\Eloquent\WarrantyRepository;
use App\Repositories\Eloquent\WishlistRepository;
use App\Repositories\Eloquent\ReportRepository;
use App\Repositories\Eloquent\AuditLogRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryContract::class, UserRepository::class);
        $this->app->bind(ProfileRepositoryContract::class, ProfileRepository::class);
        $this->app->bind(UserRoleRepositoryContract::class, UserRoleRepository::class);
        $this->app->bind(StoreRepositoryContract::class, StoreRepository::class);
        $this->app->bind(EmployeeRepositoryContract::class, EmployeeRepository::class);
        $this->app->bind(CustomerRepositoryContract::class, CustomerRepository::class);
        $this->app->bind(CategoryRepositoryContract::class, CategoryRepository::class);
        $this->app->bind(WarehouseRepositoryContract::class, WarehouseRepository::class);
        $this->app->bind(SupplierRepositoryContract::class, SupplierRepository::class);
        $this->app->bind(ProductRepositoryContract::class, ProductRepository::class);
        $this->app->bind(ProductSpecRepositoryContract::class, ProductSpecRepository::class);
        $this->app->bind(ProductImageRepositoryContract::class, ProductImageRepository::class);
        $this->app->bind(ProductReviewRepositoryContract::class, ProductReviewRepository::class);
        $this->app->bind(InventoryItemRepositoryContract::class, InventoryItemRepository::class);
        $this->app->bind(StockUnitRepositoryContract::class, StockUnitRepository::class);
        $this->app->bind(StockMovementRepositoryContract::class, StockMovementRepository::class);
        $this->app->bind(PurchaseOrderRepositoryContract::class, PurchaseOrderRepository::class);
        $this->app->bind(PurchaseOrderLineRepositoryContract::class, PurchaseOrderLineRepository::class);
        
        // Phase 5: E-commerce Flow
        $this->app->bind(CartRepositoryContract::class, CartRepository::class);
        $this->app->bind(CartItemRepositoryContract::class, CartItemRepository::class);
        $this->app->bind(CouponRepositoryContract::class, CouponRepository::class);
        $this->app->bind(WishlistRepositoryContract::class, WishlistRepository::class);
        $this->app->bind(OrderRepositoryContract::class, OrderRepository::class);
        $this->app->bind(OrderItemRepositoryContract::class, OrderItemRepository::class);
        $this->app->bind(CouponRedemptionRepositoryContract::class, CouponRedemptionRepository::class);

        // Phase 6: Payment Processing
        $this->app->bind(PaymentRepositoryContract::class, PaymentRepository::class);
        $this->app->bind(PaywayBatchRepositoryContract::class, PaywayBatchRepository::class);
        $this->app->bind(PaywayWebhookRepositoryContract::class, PaywayWebhookRepository::class);

        // Phase 7: Invoicing
        $this->app->bind(InvoiceRepositoryContract::class, InvoiceRepository::class);
        $this->app->bind(InvoiceLineRepositoryContract::class, InvoiceLineRepository::class);

        // Phase 8: Repair Services
        $this->app->bind(ServiceRepositoryContract::class, ServiceRepository::class);
        $this->app->bind(AppointmentRepositoryContract::class, AppointmentRepository::class);
        $this->app->bind(RepairJobRepositoryContract::class, RepairJobRepository::class);
        $this->app->bind(RepairEventRepositoryContract::class, RepairEventRepository::class);
        $this->app->bind(RepairPartRepositoryContract::class, RepairPartRepository::class);

        // Phase 9: Warranty Management
        $this->app->bind(WarrantyRepositoryContract::class, WarrantyRepository::class);
        $this->app->bind(WarrantyClaimRepositoryContract::class, WarrantyClaimRepository::class);

        // Phase 10: Customer Support
        $this->app->bind(SupportTicketRepositoryContract::class, SupportTicketRepository::class);
        $this->app->bind(TicketMessageRepositoryContract::class, TicketMessageRepository::class);

        // Phase 11: Content & Communication
        $this->app->bind(NotificationRepositoryContract::class, NotificationRepository::class);
        $this->app->bind(BlogPostRepositoryContract::class, BlogPostRepository::class);
        $this->app->bind(PlanRepositoryContract::class, PlanRepository::class);
        $this->app->bind(ReportRepositoryContract::class, ReportRepository::class);
        $this->app->bind(AuditLogRepositoryContract::class, AuditLogRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
