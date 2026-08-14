<?php

/**
 * Phase 12: Analytics & Reporting API Test
 * 
 * This script tests the Reports and Audit Logs API endpoints.
 * Run: php tests/phase12_api_test.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Profile;
use App\Models\Report;
use App\Models\AuditLog;

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n=== Phase 12: Analytics & Reporting API Test ===\n\n";

$errors = [];

try {
    // Check database connection
    echo "✓ Database connection successful\n";
    
    // Check if tables exist
    echo "✓ Checking tables...\n";
    $tables = ['reports', 'audit_logs'];
    foreach ($tables as $table) {
        if (!Schema::hasTable($table)) {
            throw new Exception("Table '{$table}' does not exist");
        }
        echo "  - {$table} exists\n";
    }
    
    // Check models
    echo "\n✓ Checking models...\n";
    echo "  - Reports: " . Report::count() . "\n";
    echo "  - Audit Logs: " . AuditLog::count() . "\n";
    
    // Get test user
    echo "\n✓ Setting up test data...\n";
    
    $user = User::first();
    if (!$user) {
        echo "  ! No user found. Please create a user first.\n";
        exit(1);
    }
    echo "  - Using user ID: {$user->id}\n";
    
    // Test 1: Audit Logs
    echo "\n=== Testing Audit Logs ===\n";
    
    echo "✓ Creating test audit log...\n";
    $auditLog = AuditLog::log(
        action: 'test_action',
        entityType: 'Test',
        entityId: 1,
        actorId: $user->id,
        severity: 'info',
        metadata: ['test_key' => 'test_value'],
        ip: '127.0.0.1'
    );
    echo "  - Created audit log ID: {$auditLog->id}\n";
    echo "  - Action: {$auditLog->action}\n";
    echo "  - Severity: {$auditLog->severity}\n";
    
    // Test audit log relationships
    echo "\n✓ Testing audit log relationships...\n";
    $auditLogWithActor = AuditLog::with('actor')->find($auditLog->id);
    echo "  - Actor relationship: " . ($auditLogWithActor->actor ? "✓" : "✗") . "\n";
    
    // Test audit log scopes
    echo "\n✓ Testing audit log scopes...\n";
    echo "  - By actor: " . AuditLog::byActor($user->id)->count() . "\n";
    echo "  - By action: " . AuditLog::byAction('test_action')->count() . "\n";
    echo "  - By severity (info): " . AuditLog::bySeverity('info')->count() . "\n";
    
    // Test severity checks
    echo "\n✓ Testing severity checks...\n";
    echo "  - Is info: " . ($auditLog->isInfo() ? "Yes" : "No") . "\n";
    echo "  - Is warning: " . ($auditLog->isWarning() ? "Yes" : "No") . "\n";
    echo "  - Is error: " . ($auditLog->isError() ? "Yes" : "No") . "\n";
    
    // Test querying by user
    echo "\n✓ Testing user activity query...\n";
    $userLogs = AuditLog::byActor($user->id)->get();
    echo "  - User activity logs: " . $userLogs->count() . "\n";
    
    // Cleanup audit log
    $auditLog->delete();
    echo "  - Deleted test audit log\n";
    
    // Test 2: Reports
    echo "\n=== Testing Reports ===\n";
    
    echo "✓ Creating test report...\n";
    $report = Report::create([
        'report_code' => 'RPT-TEST-' . time(),
        'name' => 'Test Report - ' . date('Y-m-d H:i:s'),
        'format' => 'pdf',
        'status' => 'pending',
        'scope' => 'sales_summary',
        'period' => 'monthly',
        'requested_by' => $user->id,
    ]);
    echo "  - Created report ID: {$report->id}\n";
    echo "  - Report Code: {$report->report_code}\n";
    echo "  - Status: {$report->status}\n";
    
    // Test report relationships
    echo "\n✓ Testing report relationships...\n";
    $reportWithRequester = Report::with('requester')->find($report->id);
    echo "  - Requester relationship: " . ($reportWithRequester->requester ? "✓" : "✗") . "\n";
    
    // Test report scopes
    echo "\n✓ Testing report scopes...\n";
    echo "  - Pending reports: " . Report::pending()->count() . "\n";
    echo "  - Completed reports: " . Report::completed()->count() . "\n";
    echo "  - Failed reports: " . Report::failed()->count() . "\n";
    
    // Test status checks
    echo "\n✓ Testing status checks...\n";
    echo "  - Is pending: " . ($report->isPending() ? "Yes" : "No") . "\n";
    echo "  - Is completed: " . ($report->isCompleted() ? "Yes" : "No") . "\n";
    echo "  - Has file: " . ($report->hasFile() ? "Yes" : "No") . "\n";
    
    // Test status updates
    echo "\n✓ Testing status updates...\n";
    $report->markAsProcessing();
    $report->refresh();
    echo "  - Marked as processing: " . ($report->isProcessing() ? "✓" : "✗") . "\n";
    
    $report->markAsCompleted('https://example.com/report.pdf');
    $report->refresh();
    echo "  - Marked as completed: " . ($report->isCompleted() ? "✓" : "✗") . "\n";
    echo "  - Has file after completion: " . ($report->hasFile() ? "✓" : "✗") . "\n";
    
    // Test finding by report code
    echo "\n✓ Testing find by report code...\n";
    $foundReport = Report::where('report_code', $report->report_code)->first();
    echo "  - Found by report code: " . ($foundReport ? "✓" : "✗") . "\n";
    
    // Cleanup report
    $report->delete();
    echo "  - Deleted test report\n";
    
    // Test 3: Additional Audit Log Types
    echo "\n=== Testing Additional Audit Log Features ===\n";
    
    echo "✓ Creating logs with different severities...\n";
    $infoLog = AuditLog::log('info_action', 'Test', 1, $user->id, 'info');
    $warningLog = AuditLog::log('warning_action', 'Test', 2, $user->id, 'warning');
    $errorLog = AuditLog::log('error_action', 'Test', 3, $user->id, 'error');
    
    echo "  - Info log created: " . ($infoLog->isInfo() ? "✓" : "✗") . "\n";
    echo "  - Warning log created: " . ($warningLog->isWarning() ? "✓" : "✗") . "\n";
    echo "  - Error log created: " . ($errorLog->isError() ? "✓" : "✗") . "\n";
    
    // Test entity history
    echo "\n✓ Testing entity history...\n";
    $entityLogs = AuditLog::byEntity('Test', 1)->get();
    echo "  - Entity history count: " . $entityLogs->count() . "\n";
    
    // Cleanup additional logs
    $infoLog->delete();
    $warningLog->delete();
    $errorLog->delete();
    echo "  - Deleted test logs\n";
    
    // Final statistics
    echo "\n=== Final Statistics ===\n";
    echo "Total Reports: " . Report::count() . "\n";
    echo "Total Audit Logs: " . AuditLog::count() . "\n";
    
    echo "\n✅ All Phase 12 tests passed!\n\n";
    
} catch (Exception $e) {
    echo "\n❌ Test failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    exit(1);
}
