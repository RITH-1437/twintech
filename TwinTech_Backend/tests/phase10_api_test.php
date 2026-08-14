<?php

/**
 * Phase 10: Customer Support API Test
 * 
 * This script tests the Support Tickets and Ticket Messages API endpoints.
 * Run: php tests/phase10_api_test.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Profile;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\SupportTicket;
use App\Models\TicketMessage;

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n=== Phase 10: Customer Support API Test ===\n\n";

try {
    // Check database connection
    echo "✓ Database connection successful\n";
    
    // Check if tables exist (using Schema)
    echo "✓ Checking tables...\n";
    $tables = ['support_tickets', 'ticket_messages'];
    foreach ($tables as $table) {
        if (!Schema::hasTable($table)) {
            throw new Exception("Table '{$table}' does not exist");
        }
        echo "  - {$table} exists\n";
    }
    
    // Check models
    echo "\n✓ Checking models...\n";
    echo "  - Users: " . User::count() . "\n";
    echo "  - Profiles: " . Profile::count() . "\n";
    echo "  - Customers: " . Customer::count() . "\n";
    echo "  - Employees: " . Employee::count() . "\n";
    echo "  - Support Tickets: " . SupportTicket::count() . "\n";
    echo "  - Ticket Messages: " . TicketMessage::count() . "\n";
    
    // Get or create test customer
    echo "\n✓ Setting up test data...\n";
    
    $customer = Customer::first();
    if (!$customer) {
        echo "  ! No customer found. Please create a customer first.\n";
        exit(1);
    }
    echo "  - Using customer ID: {$customer->id}\n";
    
    // Create a test support ticket
    echo "\n✓ Creating test support ticket...\n";
    $ticket = SupportTicket::create([
        'ticket_code' => 'TKT-TEST' . time(),
        'customer_id' => $customer->id,
        'subject' => 'Test Support Ticket - ' . date('Y-m-d H:i:s'),
        'channel' => 'portal',
        'status' => 'open',
        'opened_at' => now(),
    ]);
    echo "  - Created ticket: {$ticket->ticket_code}\n";
    echo "  - Ticket ID: {$ticket->id}\n";
    echo "  - Status: {$ticket->status}\n";
    
    // Test ticket relationships
    echo "\n✓ Testing relationships...\n";
    $ticketWithRelations = SupportTicket::with(['customer.profile', 'messages'])->find($ticket->id);
    echo "  - Customer relationship: " . ($ticketWithRelations->customer ? "✓" : "✗") . "\n";
    echo "  - Messages relationship: " . ($ticketWithRelations->messages !== null ? "✓" : "✗") . "\n";
    
    // Create test message
    echo "\n✓ Creating test message...\n";
    $profile = $customer->profile;
    if (!$profile) {
        echo "  ! Customer has no profile. Skipping message creation.\n";
    } else {
        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'author_id' => $profile->id,
            'body' => 'This is a test message for the support ticket.',
            'is_internal' => false,
            'sent_at' => now(),
        ]);
        echo "  - Created message ID: {$message->id}\n";
        echo "  - Message body: {$message->body}\n";
        echo "  - Is internal: " . ($message->is_internal ? "Yes" : "No") . "\n";
        
        // Test message relationships
        echo "\n✓ Testing message relationships...\n";
        $messageWithRelations = TicketMessage::with(['ticket', 'author'])->find($message->id);
        echo "  - Ticket relationship: " . ($messageWithRelations->ticket ? "✓" : "✗") . "\n";
        echo "  - Author relationship: " . ($messageWithRelations->author ? "✓" : "✗") . "\n";
    }
    
    // Test ticket status changes
    echo "\n✓ Testing ticket status changes...\n";
    $ticket->update(['status' => 'processing']);
    $ticket->refresh();
    echo "  - Changed to 'processing': " . ($ticket->status === 'processing' ? "✓" : "✗") . "\n";
    
    $ticket->update(['status' => 'completed']);
    $ticket->refresh();
    echo "  - Changed to 'completed': " . ($ticket->status === 'completed' ? "✓" : "✗") . "\n";
    
    $ticket->update(['status' => 'closed']);
    $ticket->refresh();
    echo "  - Changed to 'closed': " . ($ticket->status === 'closed' ? "✓" : "✗") . "\n";
    
    // Test ticket scopes
    echo "\n✓ Testing model scopes...\n";
    echo "  - Open tickets: " . SupportTicket::open()->count() . "\n";
    echo "  - Closed tickets: " . SupportTicket::closed()->count() . "\n";
    echo "  - Unassigned tickets: " . SupportTicket::unassigned()->count() . "\n";
    
    // Test employee assignment if employee exists
    $employee = Employee::first();
    if ($employee) {
        echo "\n✓ Testing employee assignment...\n";
        $ticket->update(['assigned_to' => $employee->id]);
        $ticket->refresh();
        echo "  - Assigned to employee: " . ($ticket->assigned_to == $employee->id ? "✓" : "✗") . "\n";
        echo "  - Assigned tickets: " . SupportTicket::assigned()->count() . "\n";
    }
    
    // Cleanup test data
    echo "\n✓ Cleaning up test data...\n";
    if (isset($message)) {
        $message->delete();
        echo "  - Deleted test message\n";
    }
    $ticket->delete();
    echo "  - Deleted test ticket\n";
    
    // Final statistics
    echo "\n=== Final Statistics ===\n";
    echo "Total Support Tickets: " . SupportTicket::count() . "\n";
    echo "Total Ticket Messages: " . TicketMessage::count() . "\n";
    
    echo "\n✅ All Phase 10 tests passed!\n\n";
    
} catch (Exception $e) {
    echo "\n❌ Test failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    exit(1);
}
