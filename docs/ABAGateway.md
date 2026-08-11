# ABA PayWay Integration Documentation

> Complete guide for integrating ABA PayWay payment gateway into TwinTech Laravel backend

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Prerequisites](#prerequisites)
3. [Architecture](#architecture)
4. [Database Schema](#database-schema)
5. [Environment Configuration](#environment-configuration)
6. [Implementation Structure](#implementation-structure)
7. [Code Implementation](#code-implementation)
8. [API Endpoints](#api-endpoints)
9. [Payment Flow](#payment-flow)
10. [Security & Best Practices](#security--best-practices)
11. [Testing](#testing)
12. [Troubleshooting](#troubleshooting)
13. [Resources](#resources)

---

## 📖 Overview

**ABA PayWay** is Cambodia's leading payment gateway service provided by Advanced Bank of Asia (ABA Bank). This integration enables TwinTech to accept online payments for:

- Asset purchases
- Repair service fees
- Maintenance fees
- Subscription fees
- Other services

### Supported Payment Methods
- ABA PAY (Mobile Banking)
- Visa
- Mastercard
- UnionPay

### Key Features
- ✅ Real-time payment processing
- ✅ Secure payment gateway
- ✅ Webhook notifications
- ✅ Transaction verification
- ✅ Refund support
- ✅ Multi-currency (USD, KHR)
- ✅ Sandbox environment for testing

---

## 🔑 Prerequisites

### 1. ABA Bank Merchant Account

Contact ABA Bank to register as a merchant:
- **Website**: https://www.ababank.com
- **Email**: merchants@ababank.com
- **Phone**: +855 23 225 333

### 2. Required Credentials

You will receive:
```
□ Merchant ID
□ API Key / Public Key
□ API Secret / Private Key
□ Sandbox Credentials
□ API Documentation
□ Webhook Secret
```

### 3. Technical Requirements
- Laravel 10+
- PHP 8.3+
- PostgreSQL
- HTTPS endpoint for production webhooks
- Valid SSL certificate

---

## 🏗️ Architecture

### Integration Flow

```
┌──────────┐
│ Customer │
└────┬─────┘
     │ 1. Initiate Payment
     ▼
┌─────────────────┐
│ React Frontend  │
└────┬────────────┘
     │ 2. POST /api/v1/payments
     ▼
┌─────────────────────────┐
│ Laravel Backend         │
│                         │
│ PaymentController       │
│      ↓                  │
│ PaymentService          │
│      ↓                  │
│ AbaPaywayService        │
│      ↓                  │
│ PaymentRepository       │
│      ↓                  │
│ PostgreSQL              │
└────┬────────────────────┘
     │ 3. Create Payment Request
     ▼
┌─────────────────┐
│ ABA PayWay API  │
└────┬────────────┘
     │ 4. Checkout URL
     ▼
┌──────────┐
│ Customer │ 5. Complete Payment
└────┬─────┘
     │
     ├─────────────────────────┐
     │                         │
     │ 6. Webhook              │ 7. Return URL
     ▼                         ▼
┌─────────────────┐      ┌──────────┐
│ Laravel Backend │      │ Frontend │
│ (Update Status) │      │ Success  │
└─────────────────┘      └──────────┘
```

### Layered Architecture

Following TwinTech's backend architecture:

```
Request Flow:
Route → Middleware → Controller → Request DTO → Service → Repository → Model → Database

Response Flow:
Database → Model → Repository → Service → Response DTO → Controller → JSON Response
```

---

## 🗄️ Database Schema

### Payments Table Migration



**File**: `database/migrations/YYYY_MM_DD_create_payments_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_reference')->unique(); // Your internal order reference
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD'); // USD or KHR
            $table->string('payment_method')->nullable(); // cards, abapay
            $table->string('status')->default('pending'); // pending, success, failed, refunded
            $table->string('transaction_id')->unique()->nullable(); // Your transaction ID
            $table->string('aba_transaction_id')->nullable(); // ABA's transaction ID
            $table->text('description')->nullable();
            $table->json('items')->nullable(); // Payment items
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->json('webhook_payload')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_option')->nullable(); // abapay, cards
            $table->string('aba_status')->nullable(); // ABA's status code
            $table->timestamps();
            
            $table->index('status');
            $table->index('aba_transaction_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
```

### Payment Logs Table (Optional - for audit trail)

**File**: `database/migrations/YYYY_MM_DD_create_payment_logs_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->string('event_type'); // request, response, webhook, error
            $table->json('payload');
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};
```

---

## ⚙️ Environment Configuration

### Laravel Environment Variables

Add to `TwinTech_Backend/.env`:

```env
# ABA PayWay Configuration
ABA_MERCHANT_ID=your_merchant_id_here
ABA_API_KEY=your_api_key_here
ABA_API_SECRET=your_api_secret_here
ABA_BASE_URL=https://checkout.payway.com.kh/api
ABA_CHECKOUT_URL=https://checkout.payway.com.kh

# Webhook Configuration
ABA_WEBHOOK_SECRET=your_webhook_secret_here
ABA_WEBHOOK_URL="${APP_URL}/api/v1/payments/aba/webhook"

# Return URLs
ABA_RETURN_URL="${FRONTEND_URL}/payment/return"
ABA_CONTINUE_SUCCESS_URL="${FRONTEND_URL}/payment/success"
ABA_CANCEL_URL="${FRONTEND_URL}/payment/cancelled"

# Environment
ABA_SANDBOX_MODE=true

# Supported Currencies
ABA_DEFAULT_CURRENCY=USD
ABA_SUPPORTED_CURRENCIES=USD,KHR

# Transaction Settings
ABA_TRANSACTION_TIMEOUT=1800 # 30 minutes in seconds
```

### Add to `.env.example`

```env
# ABA PayWay Configuration
ABA_MERCHANT_ID=
ABA_API_KEY=
ABA_API_SECRET=
ABA_BASE_URL=https://checkout.payway.com.kh/api
ABA_CHECKOUT_URL=https://checkout.payway.com.kh
ABA_WEBHOOK_SECRET=
ABA_WEBHOOK_URL="${APP_URL}/api/v1/payments/aba/webhook"
ABA_RETURN_URL="${FRONTEND_URL}/payment/return"
ABA_CONTINUE_SUCCESS_URL="${FRONTEND_URL}/payment/success"
ABA_CANCEL_URL="${FRONTEND_URL}/payment/cancelled"
ABA_SANDBOX_MODE=true
ABA_DEFAULT_CURRENCY=USD
ABA_SUPPORTED_CURRENCIES=USD,KHR
ABA_TRANSACTION_TIMEOUT=1800
```

### Configuration File

Create `config/aba.php`:

```php
<?php

return [
    'merchant_id' => env('ABA_MERCHANT_ID'),
    'api_key' => env('ABA_API_KEY'),
    'api_secret' => env('ABA_API_SECRET'),
    'base_url' => env('ABA_BASE_URL', 'https://checkout.payway.com.kh/api'),
    'checkout_url' => env('ABA_CHECKOUT_URL', 'https://checkout.payway.com.kh'),
    'webhook_secret' => env('ABA_WEBHOOK_SECRET'),
    'webhook_url' => env('ABA_WEBHOOK_URL'),
    'return_url' => env('ABA_RETURN_URL'),
    'continue_success_url' => env('ABA_CONTINUE_SUCCESS_URL'),
    'cancel_url' => env('ABA_CANCEL_URL'),
    'sandbox_mode' => env('ABA_SANDBOX_MODE', true),
    'default_currency' => env('ABA_DEFAULT_CURRENCY', 'USD'),
    'supported_currencies' => explode(',', env('ABA_SUPPORTED_CURRENCIES', 'USD,KHR')),
    'transaction_timeout' => env('ABA_TRANSACTION_TIMEOUT', 1800),
];
```

---

## 📁 Implementation Structure

Following TwinTech's layered architecture:

```
app/
├── Models/
│   ├── Payment.php
│   └── PaymentLog.php
│
├── Repositories/
│   ├── PaymentRepository.php
│   └── PaymentLogRepository.php
│
├── Services/
│   └── Payment/
│       ├── AbaPaywayService.php
│       ├── PaymentService.php
│       └── PaymentVerificationService.php
│
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── V1/
│   │           └── PaymentController.php
│   │
│   ├── Requests/
│   │   └── Payment/
│   │       ├── CreatePaymentRequest.php
│   │       └── VerifyPaymentRequest.php
│   │
│   └── Resources/
│       └── Payment/
│           ├── PaymentResource.php
│           └── PaymentCollection.php
│
├── DTOs/
│   └── Payment/
│       ├── CreatePaymentDTO.php
│       ├── PaymentResponseDTO.php
│       └── AbaWebhookDTO.php
│
├── Enums/
│   ├── PaymentStatus.php
│   ├── PaymentMethod.php
│   └── Currency.php
│
├── Exceptions/
│   ├── PaymentException.php
│   └── AbaPaywayException.php
│
└── Utilities/
    └── Payment/
        ├── PaymentHashGenerator.php
        └── PaymentSignatureValidator.php
```

---


## 💻 Code Implementation

### 1. Enums

#### PaymentStatus.php

**File**: `app/Enums/PaymentStatus.php`

```php
<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending';
    case SUCCESS = 'success';
    case FAILED = 'failed';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
    case EXPIRED = 'expired';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::SUCCESS => 'Success',
            self::FAILED => 'Failed',
            self::CANCELLED => 'Cancelled',
            self::REFUNDED => 'Refunded',
            self::EXPIRED => 'Expired',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [
            self::SUCCESS,
            self::FAILED,
            self::CANCELLED,
            self::REFUNDED,
            self::EXPIRED
        ]);
    }
}
```

#### PaymentMethod.php

**File**: `app/Enums/PaymentMethod.php`

```php
<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case ABA_PAY = 'abapay';
    case CARDS = 'cards';
    case VISA = 'visa';
    case MASTERCARD = 'mastercard';
    case UNIONPAY = 'unionpay';

    public function label(): string
    {
        return match($this) {
            self::ABA_PAY => 'ABA PAY',
            self::CARDS => 'Credit/Debit Card',
            self::VISA => 'Visa',
            self::MASTERCARD => 'Mastercard',
            self::UNIONPAY => 'UnionPay',
        };
    }
}
```

#### Currency.php

**File**: `app/Enums/Currency.php`

```php
<?php

namespace App\Enums;

enum Currency: string
{
    case USD = 'USD';
    case KHR = 'KHR';

    public function symbol(): string
    {
        return match($this) {
            self::USD => '$',
            self::KHR => '៛',
        };
    }

    public function label(): string
    {
        return match($this) {
            self::USD => 'US Dollar',
            self::KHR => 'Cambodian Riel',
        };
    }
}
```

---

### 2. Models

#### Payment.php

**File**: `app/Models/Payment.php`

```php
<?php

namespace App\Models;

use App\Enums\Currency;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_reference',
        'amount',
        'currency',
        'payment_method',
        'status',
        'transaction_id',
        'aba_transaction_id',
        'description',
        'items',
        'request_payload',
        'response_payload',
        'webhook_payload',
        'customer_name',
        'customer_email',
        'customer_phone',
        'paid_at',
        'payment_option',
        'aba_status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'items' => 'array',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'webhook_payload' => 'array',
        'paid_at' => 'datetime',
        'status' => PaymentStatus::class,
        'currency' => Currency::class,
        'payment_method' => PaymentMethod::class,
    ];

    protected $hidden = [
        'request_payload',
        'response_payload',
        'webhook_payload',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PaymentLog::class);
    }

    // Scopes
    public function scopeSuccessful($query)
    {
        return $query->where('status', PaymentStatus::SUCCESS);
    }

    public function scopePending($query)
    {
        return $query->where('status', PaymentStatus::PENDING);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', PaymentStatus::FAILED);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Helper Methods
    public function isSuccessful(): bool
    {
        return $this->status === PaymentStatus::SUCCESS;
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::PENDING;
    }

    public function isFailed(): bool
    {
        return $this->status === PaymentStatus::FAILED;
    }

    public function markAsSuccess(array $data = []): void
    {
        $this->update([
            'status' => PaymentStatus::SUCCESS,
            'paid_at' => now(),
            'webhook_payload' => $data,
        ]);
    }

    public function markAsFailed(array $data = []): void
    {
        $this->update([
            'status' => PaymentStatus::FAILED,
            'webhook_payload' => $data,
        ]);
    }

    public function getFormattedAmountAttribute(): string
    {
        return $this->currency->symbol() . ' ' . number_format($this->amount, 2);
    }
}
```

#### PaymentLog.php

**File**: `app/Models/PaymentLog.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'event_type',
        'payload',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}
```

---


### 3. DTOs (Data Transfer Objects)

#### CreatePaymentDTO.php

**File**: `app/DTOs/Payment/CreatePaymentDTO.php`

```php
<?php

namespace App\DTOs\Payment;

class CreatePaymentDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $orderReference,
        public readonly ?string $description = null,
        public readonly ?array $items = null,
        public readonly ?string $customerName = null,
        public readonly ?string $customerEmail = null,
        public readonly ?string $customerPhone = null,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            amount: (float) $data['amount'],
            currency: $data['currency'] ?? 'USD',
            orderReference: $data['order_reference'] ?? self::generateOrderReference(),
            description: $data['description'] ?? null,
            items: $data['items'] ?? null,
            customerName: $data['customer_name'] ?? null,
            customerEmail: $data['customer_email'] ?? null,
            customerPhone: $data['customer_phone'] ?? null,
        );
    }

    private static function generateOrderReference(): string
    {
        return 'ORD-' . strtoupper(uniqid());
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'order_reference' => $this->orderReference,
            'description' => $this->description,
            'items' => $this->items,
            'customer_name' => $this->customerName,
            'customer_email' => $this->customerEmail,
            'customer_phone' => $this->customerPhone,
        ];
    }
}
```

#### PaymentResponseDTO.php

**File**: `app/DTOs/Payment/PaymentResponseDTO.php`

```php
<?php

namespace App\DTOs\Payment;

use App\Models\Payment;

class PaymentResponseDTO
{
    public function __construct(
        public readonly int $id,
        public readonly string $transactionId,
        public readonly string $orderReference,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $status,
        public readonly ?string $checkoutUrl = null,
        public readonly ?string $abaTransactionId = null,
        public readonly ?string $message = null,
    ) {}

    public static function fromPayment(Payment $payment, ?string $checkoutUrl = null): self
    {
        return new self(
            id: $payment->id,
            transactionId: $payment->transaction_id,
            orderReference: $payment->order_reference,
            amount: $payment->amount,
            currency: $payment->currency->value,
            status: $payment->status->value,
            checkoutUrl: $checkoutUrl,
            abaTransactionId: $payment->aba_transaction_id,
            message: self::getStatusMessage($payment->status->value),
        );
    }

    private static function getStatusMessage(string $status): string
    {
        return match($status) {
            'pending' => 'Payment initiated. Please complete the payment.',
            'success' => 'Payment successful.',
            'failed' => 'Payment failed.',
            'cancelled' => 'Payment cancelled.',
            default => 'Unknown status.',
        };
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'transaction_id' => $this->transactionId,
            'order_reference' => $this->orderReference,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'checkout_url' => $this->checkoutUrl,
            'aba_transaction_id' => $this->abaTransactionId,
            'message' => $this->message,
        ];
    }
}
```

#### AbaWebhookDTO.php

**File**: `app/DTOs/Payment/AbaWebhookDTO.php`

```php
<?php

namespace App\DTOs\Payment;

class AbaWebhookDTO
{
    public function __construct(
        public readonly string $transactionId,
        public readonly string $status,
        public readonly float $amount,
        public readonly string $currency,
        public readonly ?string $abaTransactionId = null,
        public readonly ?string $paymentOption = null,
        public readonly ?array $rawData = null,
    ) {}

    public static function fromWebhookData(array $data): self
    {
        return new self(
            transactionId: $data['tran_id'] ?? $data['transaction_id'],
            status: $data['status'],
            amount: (float) ($data['amount'] ?? 0),
            currency: $data['currency'] ?? 'USD',
            abaTransactionId: $data['aba_tran_id'] ?? null,
            paymentOption: $data['payment_option'] ?? null,
            rawData: $data,
        );
    }

    public function isSuccessful(): bool
    {
        return strtolower($this->status) === 'success' || $this->status === '0';
    }

    public function toArray(): array
    {
        return [
            'transaction_id' => $this->transactionId,
            'status' => $this->status,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'aba_transaction_id' => $this->abaTransactionId,
            'payment_option' => $this->paymentOption,
        ];
    }
}
```

---

### 4. Repositories

#### PaymentRepository.php

**File**: `app/Repositories/PaymentRepository.php`

```php
<?php

namespace App\Repositories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PaymentRepository
{
    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function findById(int $id): ?Payment
    {
        return Payment::find($id);
    }

    public function findByTransactionId(string $transactionId): ?Payment
    {
        return Payment::where('transaction_id', $transactionId)->first();
    }

    public function findByAbaTransactionId(string $abaTransactionId): ?Payment
    {
        return Payment::where('aba_transaction_id', $abaTransactionId)->first();
    }

    public function findByOrderReference(string $orderReference): ?Payment
    {
        return Payment::where('order_reference', $orderReference)->first();
    }

    public function update(Payment $payment, array $data): Payment
    {
        $payment->update($data);
        return $payment->fresh();
    }

    public function delete(Payment $payment): bool
    {
        return $payment->delete();
    }

    public function getUserPayments(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return Payment::byUser($userId)
            ->with('logs')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getSuccessfulPayments(int $userId): Collection
    {
        return Payment::byUser($userId)
            ->successful()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getPendingPayments(): Collection
    {
        return Payment::pending()
            ->where('created_at', '>=', now()->subHours(24))
            ->get();
    }

    public function getTotalAmountByUser(int $userId, string $status = 'success'): float
    {
        return Payment::byUser($userId)
            ->where('status', $status)
            ->sum('amount');
    }

    public function getPaymentStats(): array
    {
        return [
            'total' => Payment::count(),
            'successful' => Payment::successful()->count(),
            'pending' => Payment::pending()->count(),
            'failed' => Payment::failed()->count(),
            'total_amount' => Payment::successful()->sum('amount'),
        ];
    }
}
```

#### PaymentLogRepository.php

**File**: `app/Repositories/PaymentLogRepository.php`

```php
<?php

namespace App\Repositories;

use App\Models\PaymentLog;

class PaymentLogRepository
{
    public function create(array $data): PaymentLog
    {
        return PaymentLog::create($data);
    }

    public function logEvent(
        int $paymentId,
        string $eventType,
        array $payload,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): PaymentLog {
        return $this->create([
            'payment_id' => $paymentId,
            'event_type' => $eventType,
            'payload' => $payload,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    public function getPaymentLogs(int $paymentId)
    {
        return PaymentLog::where('payment_id', $paymentId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
```

---


### 5. Services

#### AbaPaywayService.php

**File**: `app/Services/Payment/AbaPaywayService.php`

```php
<?php

namespace App\Services\Payment;

use App\Exceptions\AbaPaywayException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AbaPaywayService
{
    private string $merchantId;
    private string $apiKey;
    private string $apiSecret;
    private string $baseUrl;
    private string $checkoutUrl;
    private bool $sandboxMode;

    public function __construct()
    {
        $this->merchantId = config('aba.merchant_id');
        $this->apiKey = config('aba.api_key');
        $this->apiSecret = config('aba.api_secret');
        $this->baseUrl = config('aba.base_url');
        $this->checkoutUrl = config('aba.checkout_url');
        $this->sandboxMode = config('aba.sandbox_mode', true);
    }

    /**
     * Create a payment request to ABA PayWay
     */
    public function createPaymentRequest(array $paymentData): array
    {
        try {
            $requestData = $this->preparePaymentRequest($paymentData);
            
            Log::info('ABA Payment Request', [
                'transaction_id' => $paymentData['transaction_id'],
                'amount' => $paymentData['amount'],
            ]);

            // Generate checkout URL
            $checkoutUrl = $this->generateCheckoutUrl($requestData);

            return [
                'success' => true,
                'checkout_url' => $checkoutUrl,
                'transaction_id' => $paymentData['transaction_id'],
                'request_data' => $requestData,
            ];

        } catch (\Exception $e) {
            Log::error('ABA Payment Request Failed', [
                'error' => $e->getMessage(),
                'transaction_id' => $paymentData['transaction_id'] ?? null,
            ]);

            throw new AbaPaywayException(
                'Failed to create payment request: ' . $e->getMessage()
            );
        }
    }

    /**
     * Prepare payment request data
     */
    private function preparePaymentRequest(array $paymentData): array
    {
        $transactionId = $paymentData['transaction_id'];
        $amount = number_format($paymentData['amount'], 2, '.', '');
        $items = $paymentData['items'] ?? [];

        $data = [
            'merchant_id' => $this->merchantId,
            'req_time' => now()->format('YmdHis'),
            'tran_id' => $transactionId,
            'amount' => $amount,
            'currency' => $paymentData['currency'] ?? 'USD',
            'payment_option' => 'abapay', // or 'cards'
            'return_url' => config('aba.return_url'),
            'continue_success_url' => config('aba.continue_success_url'),
            'cancel_url' => config('aba.cancel_url'),
        ];

        // Add optional fields
        if (isset($paymentData['customer_name'])) {
            $data['firstname'] = $paymentData['customer_name'];
        }
        if (isset($paymentData['customer_email'])) {
            $data['email'] = $paymentData['customer_email'];
        }
        if (isset($paymentData['customer_phone'])) {
            $data['phone'] = $paymentData['customer_phone'];
        }

        // Add items if provided
        if (!empty($items)) {
            $data['items'] = base64_encode(json_encode($items));
        }

        // Generate hash/signature
        $data['hash'] = $this->generateHash($data);

        return $data;
    }

    /**
     * Generate payment hash/signature
     * 
     * NOTE: Update this method based on ABA's actual signature algorithm
     * This is a placeholder implementation
     */
    private function generateHash(array $data): string
    {
        // Common fields used in hash generation
        $hashString = implode('', [
            $data['req_time'],
            $data['merchant_id'],
            $data['tran_id'],
            $data['amount'],
        ]);

        // Generate HMAC-SHA512 hash with API secret
        return hash_hmac('sha512', $hashString, $this->apiSecret);
    }

    /**
     * Generate checkout URL
     */
    private function generateCheckoutUrl(array $requestData): string
    {
        $queryString = http_build_query($requestData);
        return $this->checkoutUrl . '?' . $queryString;
    }

    /**
     * Verify payment transaction
     */
    public function verifyTransaction(string $transactionId): array
    {
        try {
            // Prepare verification request
            $requestData = [
                'merchant_id' => $this->merchantId,
                'tran_id' => $transactionId,
                'req_time' => now()->format('YmdHis'),
            ];

            $requestData['hash'] = $this->generateVerificationHash($requestData);

            // Make API call to ABA
            $response = Http::timeout(30)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($this->baseUrl . '/check-transaction', $requestData);

            if (!$response->successful()) {
                throw new \Exception('API request failed: ' . $response->body());
            }

            $data = $response->json();

            Log::info('ABA Transaction Verification', [
                'transaction_id' => $transactionId,
                'status' => $data['status'] ?? 'unknown',
            ]);

            return [
                'success' => true,
                'data' => $data,
            ];

        } catch (\Exception $e) {
            Log::error('ABA Transaction Verification Failed', [
                'error' => $e->getMessage(),
                'transaction_id' => $transactionId,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate verification hash
     */
    private function generateVerificationHash(array $data): string
    {
        $hashString = implode('', [
            $data['req_time'],
            $data['merchant_id'],
            $data['tran_id'],
        ]);

        return hash_hmac('sha512', $hashString, $this->apiSecret);
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature(array $payload, string $signature): bool
    {
        try {
            $expectedSignature = $this->generateWebhookSignature($payload);
            return hash_equals($expectedSignature, $signature);
        } catch (\Exception $e) {
            Log::error('Webhook Signature Verification Failed', [
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Generate webhook signature
     */
    private function generateWebhookSignature(array $payload): string
    {
        // NOTE: Update based on ABA's webhook signature algorithm
        $dataString = json_encode($payload);
        return hash_hmac('sha256', $dataString, config('aba.webhook_secret'));
    }

    /**
     * Check transaction status
     */
    public function getTransactionStatus(string $transactionId): ?string
    {
        $result = $this->verifyTransaction($transactionId);
        
        if ($result['success']) {
            return $result['data']['status'] ?? null;
        }

        return null;
    }

    /**
     * Request refund (if supported by ABA)
     */
    public function requestRefund(string $transactionId, float $amount): array
    {
        try {
            $requestData = [
                'merchant_id' => $this->merchantId,
                'tran_id' => $transactionId,
                'amount' => number_format($amount, 2, '.', ''),
                'req_time' => now()->format('YmdHis'),
            ];

            $requestData['hash'] = $this->generateRefundHash($requestData);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($this->baseUrl . '/refund', $requestData);

            if (!$response->successful()) {
                throw new \Exception('Refund request failed: ' . $response->body());
            }

            return [
                'success' => true,
                'data' => $response->json(),
            ];

        } catch (\Exception $e) {
            Log::error('ABA Refund Request Failed', [
                'error' => $e->getMessage(),
                'transaction_id' => $transactionId,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate refund hash
     */
    private function generateRefundHash(array $data): string
    {
        $hashString = implode('', [
            $data['req_time'],
            $data['merchant_id'],
            $data['tran_id'],
            $data['amount'],
        ]);

        return hash_hmac('sha512', $hashString, $this->apiSecret);
    }
}
```

---


#### PaymentService.php

**File**: `app/Services/Payment/PaymentService.php`

```php
<?php

namespace App\Services\Payment;

use App\DTOs\Payment\CreatePaymentDTO;
use App\DTOs\Payment\PaymentResponseDTO;
use App\DTOs\Payment\AbaWebhookDTO;
use App\Enums\PaymentStatus;
use App\Exceptions\PaymentException;
use App\Models\Payment;
use App\Repositories\PaymentRepository;
use App\Repositories\PaymentLogRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function __construct(
        private readonly PaymentRepository $paymentRepository,
        private readonly PaymentLogRepository $logRepository,
        private readonly AbaPaywayService $abaService,
    ) {}

    /**
     * Create a new payment
     */
    public function createPayment(CreatePaymentDTO $dto): PaymentResponseDTO
    {
        try {
            DB::beginTransaction();

            // Generate unique transaction ID
            $transactionId = $this->generateTransactionId();

            // Create payment record
            $payment = $this->paymentRepository->create([
                'user_id' => $dto->userId,
                'order_reference' => $dto->orderReference,
                'amount' => $dto->amount,
                'currency' => $dto->currency,
                'status' => PaymentStatus::PENDING,
                'transaction_id' => $transactionId,
                'description' => $dto->description,
                'items' => $dto->items,
                'customer_name' => $dto->customerName,
                'customer_email' => $dto->customerEmail,
                'customer_phone' => $dto->customerPhone,
            ]);

            // Request payment from ABA
            $abaResponse = $this->abaService->createPaymentRequest([
                'transaction_id' => $transactionId,
                'amount' => $dto->amount,
                'currency' => $dto->currency,
                'items' => $dto->items,
                'customer_name' => $dto->customerName,
                'customer_email' => $dto->customerEmail,
                'customer_phone' => $dto->customerPhone,
            ]);

            // Update payment with ABA response
            $this->paymentRepository->update($payment, [
                'request_payload' => $abaResponse['request_data'],
            ]);

            // Log the request
            $this->logRepository->logEvent(
                $payment->id,
                'payment_request',
                $abaResponse['request_data']
            );

            DB::commit();

            Log::info('Payment Created', [
                'payment_id' => $payment->id,
                'transaction_id' => $transactionId,
            ]);

            return PaymentResponseDTO::fromPayment(
                $payment->fresh(),
                $abaResponse['checkout_url']
            );

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Payment Creation Failed', [
                'error' => $e->getMessage(),
                'user_id' => $dto->userId,
            ]);

            throw new PaymentException(
                'Failed to create payment: ' . $e->getMessage()
            );
        }
    }

    /**
     * Handle ABA webhook notification
     */
    public function handleWebhook(AbaWebhookDTO $webhookDTO, array $rawPayload): bool
    {
        try {
            DB::beginTransaction();

            // Find payment by transaction ID
            $payment = $this->paymentRepository->findByTransactionId(
                $webhookDTO->transactionId
            );

            if (!$payment) {
                Log::warning('Payment not found for webhook', [
                    'transaction_id' => $webhookDTO->transactionId,
                ]);
                return false;
            }

            // Check if already processed
            if ($payment->status->isFinal()) {
                Log::info('Payment already processed', [
                    'payment_id' => $payment->id,
                    'status' => $payment->status->value,
                ]);
                return true;
            }

            // Update payment status
            if ($webhookDTO->isSuccessful()) {
                $this->paymentRepository->update($payment, [
                    'status' => PaymentStatus::SUCCESS,
                    'aba_transaction_id' => $webhookDTO->abaTransactionId,
                    'payment_option' => $webhookDTO->paymentOption,
                    'aba_status' => $webhookDTO->status,
                    'webhook_payload' => $rawPayload,
                    'paid_at' => now(),
                ]);

                Log::info('Payment marked as successful', [
                    'payment_id' => $payment->id,
                ]);
            } else {
                $this->paymentRepository->update($payment, [
                    'status' => PaymentStatus::FAILED,
                    'aba_status' => $webhookDTO->status,
                    'webhook_payload' => $rawPayload,
                ]);

                Log::warning('Payment marked as failed', [
                    'payment_id' => $payment->id,
                ]);
            }

            // Log webhook
            $this->logRepository->logEvent(
                $payment->id,
                'webhook_received',
                $rawPayload
            );

            DB::commit();

            return true;

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Webhook handling failed', [
                'error' => $e->getMessage(),
                'transaction_id' => $webhookDTO->transactionId,
            ]);

            return false;
        }
    }

    /**
     * Verify payment status
     */
    public function verifyPayment(string $transactionId): ?Payment
    {
        $payment = $this->paymentRepository->findByTransactionId($transactionId);

        if (!$payment) {
            return null;
        }

        // If already final, return as-is
        if ($payment->status->isFinal()) {
            return $payment;
        }

        // Query ABA for status
        $abaResult = $this->abaService->verifyTransaction($transactionId);

        if ($abaResult['success'] && isset($abaResult['data']['status'])) {
            $status = $abaResult['data']['status'];

            if (strtolower($status) === 'success' || $status === '0') {
                $this->paymentRepository->update($payment, [
                    'status' => PaymentStatus::SUCCESS,
                    'response_payload' => $abaResult['data'],
                    'paid_at' => now(),
                ]);
            } elseif (strtolower($status) === 'failed') {
                $this->paymentRepository->update($payment, [
                    'status' => PaymentStatus::FAILED,
                    'response_payload' => $abaResult['data'],
                ]);
            }
        }

        return $payment->fresh();
    }

    /**
     * Get payment by ID
     */
    public function getPayment(int $id): ?Payment
    {
        return $this->paymentRepository->findById($id);
    }

    /**
     * Get user payments
     */
    public function getUserPayments(int $userId, int $perPage = 15)
    {
        return $this->paymentRepository->getUserPayments($userId, $perPage);
    }

    /**
     * Generate unique transaction ID
     */
    private function generateTransactionId(): string
    {
        return 'TXN-' . strtoupper(Str::random(16)) . '-' . time();
    }
}
```

---

### 6. HTTP Layer

#### CreatePaymentRequest.php

**File**: `app/Http/Requests/Payment/CreatePaymentRequest.php`

```php
<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class CreatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust based on your auth logic
    }

    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
            'currency' => ['required', 'string', 'in:USD,KHR'],
            'order_reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'items' => ['nullable', 'array'],
            'items.*.name' => ['required_with:items', 'string'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.price' => ['required_with:items', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'customer_email' => ['nullable', 'email', 'max:100'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.required' => 'Payment amount is required',
            'amount.min' => 'Payment amount must be at least 0.01',
            'currency.in' => 'Currency must be either USD or KHR',
        ];
    }
}
```

#### PaymentResource.php

**File**: `app/Http/Resources/Payment/PaymentResource.php`

```php
<?php

namespace App\Http\Resources\Payment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transaction_id' => $this->transaction_id,
            'order_reference' => $this->order_reference,
            'amount' => $this->amount,
            'currency' => $this->currency->value,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'payment_method' => $this->payment_method?->value,
            'aba_transaction_id' => $this->aba_transaction_id,
            'description' => $this->description,
            'items' => $this->items,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'paid_at' => $this->paid_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'formatted_amount' => $this->formatted_amount,
        ];
    }
}
```

---


#### PaymentController.php

**File**: `app/Http/Controllers/Api/V1/PaymentController.php`

```php
<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Payment\CreatePaymentDTO;
use App\DTOs\Payment\AbaWebhookDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\CreatePaymentRequest;
use App\Http\Resources\Payment\PaymentResource;
use App\Services\Payment\PaymentService;
use App\Services\Payment\AbaPaywayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly AbaPaywayService $abaService,
    ) {}

    /**
     * Create a new payment
     */
    public function create(CreatePaymentRequest $request): JsonResponse
    {
        try {
            $dto = CreatePaymentDTO::fromRequest([
                ...$request->validated(),
                'user_id' => auth()->id() ?? 1, // Adjust based on your auth
            ]);

            $response = $this->paymentService->createPayment($dto);

            return response()->json([
                'success' => true,
                'message' => 'Payment created successfully',
                'data' => $response->toArray(),
            ], 201);

        } catch (\Exception $e) {
            Log::error('Payment creation failed in controller', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get payment details
     */
    public function show(int $id): JsonResponse
    {
        try {
            $payment = $this->paymentService->getPayment($id);

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new PaymentResource($payment),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify payment status
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'transaction_id' => 'required|string',
        ]);

        try {
            $payment = $this->paymentService->verifyPayment(
                $request->input('transaction_id')
            );

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => new PaymentResource($payment),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle ABA webhook
     */
    public function abaWebhook(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();
            
            Log::info('ABA Webhook Received', [
                'payload' => $payload,
                'ip' => $request->ip(),
            ]);

            // Verify webhook signature
            $signature = $request->header('X-ABA-Signature') ?? $request->input('hash');
            
            if ($signature && !$this->abaService->verifyWebhookSignature($payload, $signature)) {
                Log::warning('Invalid webhook signature', [
                    'ip' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid signature',
                ], 403);
            }

            // Process webhook
            $webhookDTO = AbaWebhookDTO::fromWebhookData($payload);
            $result = $this->paymentService->handleWebhook($webhookDTO, $payload);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Webhook processed successfully',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Webhook processing failed',
            ], 400);

        } catch (\Exception $e) {
            Log::error('Webhook processing error', [
                'error' => $e->getMessage(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Webhook processing failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get user payment history
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $userId = auth()->id() ?? 1; // Adjust based on your auth
            $perPage = $request->input('per_page', 15);

            $payments = $this->paymentService->getUserPayments($userId, $perPage);

            return response()->json([
                'success' => true,
                'data' => PaymentResource::collection($payments),
                'meta' => [
                    'current_page' => $payments->currentPage(),
                    'total' => $payments->total(),
                    'per_page' => $payments->perPage(),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve payments',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
```

---

### 7. Exceptions

#### PaymentException.php

**File**: `app/Exceptions/PaymentException.php`

```php
<?php

namespace App\Exceptions;

use Exception;

class PaymentException extends Exception
{
    public function __construct(string $message = "Payment processing failed", int $code = 500)
    {
        parent::__construct($message, $code);
    }

    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'error_code' => $this->getCode(),
        ], $this->getCode());
    }
}
```

#### AbaPaywayException.php

**File**: `app/Exceptions/AbaPaywayException.php`

```php
<?php

namespace App\Exceptions;

use Exception;

class AbaPaywayException extends Exception
{
    public function __construct(string $message = "ABA PayWay error", int $code = 500)
    {
        parent::__construct($message, $code);
    }

    public function render()
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'provider' => 'ABA PayWay',
        ], $this->getCode());
    }
}
```

---

## 🛣️ API Endpoints

### Routes Configuration

**File**: `routes/api.php`

```php
<?php

use App\Http\Controllers\Api\V1\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    
    // Payment routes
    Route::prefix('payments')->group(function () {
        
        // Authenticated routes
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/', [PaymentController::class, 'index']);
            Route::post('/', [PaymentController::class, 'create']);
            Route::get('/{id}', [PaymentController::class, 'show']);
            Route::post('/verify', [PaymentController::class, 'verify']);
        });

        // Public webhook endpoint (no auth required)
        Route::post('/aba/webhook', [PaymentController::class, 'abaWebhook'])
            ->name('payments.aba.webhook');
    });
});
```

### API Endpoint Summary

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/api/v1/payments` | Create new payment | Yes |
| GET | `/api/v1/payments` | Get user payment history | Yes |
| GET | `/api/v1/payments/{id}` | Get payment details | Yes |
| POST | `/api/v1/payments/verify` | Verify payment status | Yes |
| POST | `/api/v1/payments/aba/webhook` | ABA webhook callback | No |

---

## 🔄 Payment Flow

### Complete Payment Flow Diagram

```
1. Customer initiates payment
   ↓
2. Frontend calls POST /api/v1/payments
   {
     "amount": 100.00,
     "currency": "USD",
     "description": "Repair service fee"
   }
   ↓
3. Laravel creates Payment record (status: pending)
   ↓
4. Laravel calls AbaPaywayService
   ↓
5. Generate checkout URL with payment data
   ↓
6. Return checkout_url to frontend
   {
     "checkout_url": "https://checkout.payway.com.kh?...",
     "transaction_id": "TXN-ABC123"
   }
   ↓
7. Frontend redirects user to checkout_url
   ↓
8. Customer completes payment on ABA page
   ↓
9. ABA sends webhook to /api/v1/payments/aba/webhook
   {
     "tran_id": "TXN-ABC123",
     "status": "success",
     "amount": "100.00"
   }
   ↓
10. Laravel verifies webhook signature
    ↓
11. Laravel updates Payment status to "success"
    ↓
12. ABA redirects customer to continue_success_url
    ↓
13. Frontend calls GET /api/v1/payments/{id} to confirm
    ↓
14. Display success message to customer
```

### Frontend Integration Example

**Create Payment:**

```typescript
async function createPayment(amount: number, currency: string) {
  const response = await fetch('http://localhost:3791/api/v1/payments', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`,
    },
    body: JSON.stringify({
      amount,
      currency,
      description: 'Asset purchase',
    }),
  });

  const data = await response.json();
  
  if (data.success) {
    // Redirect to ABA checkout
    window.location.href = data.data.checkout_url;
  }
}
```

**Verify Payment:**

```typescript
async function verifyPayment(transactionId: string) {
  const response = await fetch('http://localhost:3791/api/v1/payments/verify', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`,
    },
    body: JSON.stringify({
      transaction_id: transactionId,
    }),
  });

  const data = await response.json();
  return data;
}
```

---


## 🔒 Security & Best Practices

### 1. Environment Security

**Never commit these files:**
- `.env` (contains real credentials)
- Any file with API keys or secrets

**Always commit:**
- `.env.example` (with placeholder values)

### 2. Webhook Security

**Verify all webhook requests:**

```php
// Always verify signature
if (!$this->abaService->verifyWebhookSignature($payload, $signature)) {
    return response()->json(['error' => 'Invalid signature'], 403);
}
```

**Check webhook source:**
- Whitelist ABA's IP addresses if possible
- Log all webhook attempts
- Implement rate limiting

### 3. Idempotency

**Prevent duplicate processing:**

```php
// Check if payment already processed
if ($payment->status->isFinal()) {
    return true; // Already processed
}
```

### 4. Data Validation

**Always validate:**
- Amount must be positive
- Currency must be supported
- Transaction IDs must be unique
- Webhook data must match expected format

### 5. Logging

**Log everything:**
- Payment requests
- Webhook notifications
- Verification attempts
- Errors and exceptions

**What to log:**
```php
Log::info('Payment Created', [
    'payment_id' => $payment->id,
    'amount' => $payment->amount,
    'user_id' => $payment->user_id,
]);
```

**What NOT to log:**
- API secrets
- Full card numbers
- Customer passwords

### 6. HTTPS Requirements

**Production requirements:**
- All endpoints must use HTTPS
- Valid SSL certificate required
- Webhook URLs must be HTTPS

**Local development:**
- Use ngrok for webhook testing
- Never use production credentials locally

### 7. Database Security

**Encrypt sensitive data:**
```php
protected $casts = [
    'request_payload' => 'encrypted:array',
    'response_payload' => 'encrypted:array',
];
```

### 8. Error Handling

**Don't expose internal errors to users:**

```php
// ❌ Bad
return response()->json(['error' => $exception->getMessage()]);

// ✅ Good
Log::error('Payment failed', ['error' => $exception->getMessage()]);
return response()->json(['error' => 'Payment processing failed']);
```

---

## 🧪 Testing

### 1. Local Development Setup

**Use ngrok for webhook testing:**

```bash
# Start ngrok
ngrok http 3791

# Update .env with ngrok URL
ABA_WEBHOOK_URL=https://abc123.ngrok.io/api/v1/payments/aba/webhook
```

### 2. Sandbox Testing

**Test credentials from ABA:**
```env
ABA_SANDBOX_MODE=true
ABA_MERCHANT_ID=sandbox_merchant_id
ABA_API_KEY=sandbox_api_key
ABA_API_SECRET=sandbox_api_secret
```

### 3. Test Payment Flow

**Create test payment:**

```bash
curl -X POST http://localhost:3791/api/v1/payments \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "amount": 10.00,
    "currency": "USD",
    "description": "Test payment"
  }'
```

### 4. Simulate Webhook

**Test webhook endpoint:**

```bash
curl -X POST http://localhost:3791/api/v1/payments/aba/webhook \
  -H "Content-Type: application/json" \
  -d '{
    "tran_id": "TXN-TEST123",
    "status": "success",
    "amount": "10.00",
    "currency": "USD",
    "aba_tran_id": "ABA123456"
  }'
```

### 5. Unit Tests

**Example test:**

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Payment;

class PaymentTest extends TestCase
{
    public function test_can_create_payment()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/payments', [
                'amount' => 100.00,
                'currency' => 'USD',
                'description' => 'Test payment',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'transaction_id',
                    'checkout_url',
                    'status',
                ],
            ]);

        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'amount' => 100.00,
            'status' => 'pending',
        ]);
    }

    public function test_webhook_updates_payment_status()
    {
        $payment = Payment::factory()->create([
            'status' => 'pending',
            'transaction_id' => 'TXN-TEST123',
        ]);

        $webhookData = [
            'tran_id' => 'TXN-TEST123',
            'status' => 'success',
            'amount' => $payment->amount,
            'currency' => 'USD',
        ];

        $response = $this->postJson('/api/v1/payments/aba/webhook', $webhookData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('payments', [
            'transaction_id' => 'TXN-TEST123',
            'status' => 'success',
        ]);
    }
}
```

### 6. Test Scenarios

**Test these scenarios:**

✅ Successful payment
✅ Failed payment
✅ Cancelled payment
✅ Duplicate webhook
✅ Invalid signature
✅ Payment timeout
✅ Amount mismatch
✅ Currency validation
✅ Transaction verification
✅ Payment history retrieval

---

## 🐛 Troubleshooting

### Common Issues

#### 1. Webhook Not Received

**Problem:** Payment completes but status not updated

**Solutions:**
- Check webhook URL is accessible (use ngrok for local)
- Verify webhook URL in ABA merchant dashboard
- Check Laravel logs: `storage/logs/laravel.log`
- Ensure webhook endpoint doesn't require authentication
- Check firewall/security groups

**Debug:**
```bash
# Check if webhook endpoint is accessible
curl http://localhost:3791/api/v1/payments/aba/webhook

# Check Laravel logs
tail -f storage/logs/laravel.log
```

#### 2. Invalid Signature Error

**Problem:** Webhook signature verification fails

**Solutions:**
- Verify `ABA_WEBHOOK_SECRET` matches ABA's configuration
- Check signature generation algorithm matches ABA's specification
- Ensure payload format matches exactly
- Test with ABA's sandbox environment first

**Debug:**
```php
Log::info('Webhook Signature Debug', [
    'received_signature' => $signature,
    'expected_signature' => $expectedSignature,
    'payload' => $payload,
]);
```

#### 3. Payment Status Not Updating

**Problem:** Payment stuck in "pending" status

**Solutions:**
- Manually verify transaction status via ABA API
- Check if webhook was received (check logs)
- Run payment verification manually

**Manual verification:**
```bash
curl -X POST http://localhost:3791/api/v1/payments/verify \
  -H "Authorization: Bearer TOKEN" \
  -d '{"transaction_id": "TXN-ABC123"}'
```

#### 4. Hash Generation Error

**Problem:** Payment request fails due to invalid hash

**Solutions:**
- Verify hash algorithm matches ABA documentation
- Check field order in hash generation
- Ensure all required fields are included
- Verify API secret is correct

**Debug:**
```php
Log::info('Hash Generation Debug', [
    'hash_string' => $hashString,
    'generated_hash' => $hash,
    'api_secret' => substr($apiSecret, 0, 4) . '...',
]);
```

#### 5. Database Connection Error

**Problem:** Cannot store payment records

**Solutions:**
- Check database connection in `.env`
- Verify migrations are run
- Check PostgreSQL is running

**Fix:**
```bash
# Run migrations
php artisan migrate

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

#### 6. Checkout URL Not Working

**Problem:** Customer redirected to blank page

**Solutions:**
- Verify ABA checkout URL configuration
- Check all required parameters are included
- Test with ABA sandbox first
- Verify merchant ID is correct

**Debug:**
```php
Log::info('Checkout URL Generated', [
    'url' => $checkoutUrl,
    'merchant_id' => $merchantId,
    'transaction_id' => $transactionId,
]);
```

### Debugging Commands

```bash
# View routes
php artisan route:list

# Clear cache
php artisan cache:clear
php artisan config:clear

# Check logs
tail -f storage/logs/laravel.log

# Test database connection
php artisan db:show

# Run specific test
php artisan test --filter PaymentTest
```

---

## 📚 Resources

### Official Documentation

- **ABA PayWay API**: Contact ABA Bank for official API documentation
- **ABA Bank**: https://www.ababank.com
- **Laravel Documentation**: https://laravel.com/docs

### Support Contacts

- **ABA PayWay Support**: merchants@ababank.com
- **ABA Hotline**: +855 23 225 333

### Useful Links

- [Laravel HTTP Client](https://laravel.com/docs/http-client)
- [Laravel Database](https://laravel.com/docs/database)
- [Laravel Enums](https://laravel.com/docs/eloquent#enums)
- [ngrok](https://ngrok.com) - For webhook testing

---

## 📋 Implementation Checklist

### Phase 1: Setup
- [ ] Contact ABA Bank for merchant account
- [ ] Obtain sandbox credentials
- [ ] Review ABA API documentation
- [ ] Setup development environment

### Phase 2: Database
- [ ] Create migrations
- [ ] Run migrations
- [ ] Test database connections

### Phase 3: Backend Implementation
- [ ] Create Enums
- [ ] Create Models
- [ ] Create DTOs
- [ ] Create Repositories
- [ ] Implement AbaPaywayService
- [ ] Implement PaymentService
- [ ] Create Controllers
- [ ] Define Routes
- [ ] Create Exceptions

### Phase 4: Configuration
- [ ] Add configuration to `.env`
- [ ] Create `config/aba.php`
- [ ] Update `.env.example`

### Phase 5: Testing
- [ ] Test payment creation
- [ ] Test webhook handling
- [ ] Test payment verification
- [ ] Test error scenarios
- [ ] Write unit tests

### Phase 6: Security
- [ ] Implement signature verification
- [ ] Add request logging
- [ ] Setup HTTPS for production
- [ ] Configure webhook IP whitelist
- [ ] Add rate limiting

### Phase 7: Production
- [ ] Obtain production credentials
- [ ] Update production `.env`
- [ ] Configure production webhook URL
- [ ] Test in production
- [ ] Monitor logs

---

## 🎯 Next Steps

Once ABA provides the actual API documentation, update:

1. **Hash generation algorithm** in `AbaPaywayService::generateHash()`
2. **API endpoints** in `AbaPaywayService` methods
3. **Request/response formats** based on actual API specification
4. **Webhook signature verification** algorithm
5. **Field mappings** in DTOs

---

## 📝 Notes

> **Important:** This documentation provides a complete framework for ABA PayWay integration. The actual implementation may need adjustments based on ABA's official API documentation, especially:
> - Hash/signature generation algorithms
> - Exact API endpoint URLs
> - Request/response field names
> - Webhook payload format
> - Error codes and handling

Always refer to ABA PayWay's official API documentation for the most accurate and up-to-date information.

---

**Document Version:** 1.0  
**Last Updated:** 2026-08-11  
**Author:** TwinTech Development Team

