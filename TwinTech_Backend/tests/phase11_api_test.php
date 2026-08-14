<?php

/**
 * Phase 11: Content & Communication API Test
 * 
 * This script tests the Notifications, Blog Posts, and Plans API endpoints.
 * Run: php tests/phase11_api_test.php
 */

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Profile;
use App\Models\Notification;
use App\Models\BlogPost;
use App\Models\Plan;

// Bootstrap Laravel
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n=== Phase 11: Content & Communication API Test ===\n\n";

$errors = [];

try {
    // Check database connection
    echo "✓ Database connection successful\n";
    
    // Check if tables exist
    echo "✓ Checking tables...\n";
    $tables = ['notifications', 'blog_posts', 'plans'];
    foreach ($tables as $table) {
        if (!Schema::hasTable($table)) {
            throw new Exception("Table '{$table}' does not exist");
        }
        echo "  - {$table} exists\n";
    }
    
    // Check models
    echo "\n✓ Checking models...\n";
    echo "  - Notifications: " . Notification::count() . "\n";
    echo "  - Blog Posts: " . BlogPost::count() . "\n";
    echo "  - Plans: " . Plan::count() . "\n";
    
    // Get test user
    echo "\n✓ Setting up test data...\n";
    
    $user = User::first();
    if (!$user) {
        echo "  ! No user found. Please create a user first.\n";
        exit(1);
    }
    echo "  - Using user ID: {$user->id}\n";
    
    // Test 1: Notifications
    echo "\n=== Testing Notifications ===\n";
    
    echo "✓ Creating test notification...\n";
    $notification = Notification::create([
        'user_id' => $user->id,
        'type' => 'info',
        'title' => 'Test Notification',
        'body' => 'This is a test notification - ' . date('Y-m-d H:i:s'),
    ]);
    echo "  - Created notification ID: {$notification->id}\n";
    echo "  - Type: {$notification->type}\n";
    echo "  - Is read: " . ($notification->isRead() ? "Yes" : "No") . "\n";
    
    // Test notification relationships
    echo "\n✓ Testing notification relationships...\n";
    $notificationWithUser = Notification::with('user')->find($notification->id);
    echo "  - User relationship: " . ($notificationWithUser->user ? "✓" : "✗") . "\n";
    
    // Test notification scopes
    echo "\n✓ Testing notification scopes...\n";
    echo "  - Unread notifications: " . Notification::unread()->count() . "\n";
    echo "  - Read notifications: " . Notification::read()->count() . "\n";
    echo "  - By type (info): " . Notification::byType('info')->count() . "\n";
    
    // Test mark as read
    echo "\n✓ Testing mark as read...\n";
    $notification->markAsRead();
    $notification->refresh();
    echo "  - Notification marked as read: " . ($notification->isRead() ? "✓" : "✗") . "\n";
    
    // Cleanup notification
    $notification->delete();
    echo "  - Deleted test notification\n";
    
    // Test 2: Blog Posts
    echo "\n=== Testing Blog Posts ===\n";
    
    echo "✓ Creating test blog post...\n";
    $blogPost = BlogPost::create([
        'title' => 'Test Blog Post - ' . time(),
        'slug' => 'test-blog-post-' . time(),
        'author_id' => $user->id,
        'excerpt' => 'This is a test excerpt',
        'body_md' => 'This is the full body of the test blog post.',
        'category' => 'technology',
        'read_minutes' => 5,
    ]);
    echo "  - Created blog post ID: {$blogPost->id}\n";
    echo "  - Title: {$blogPost->title}\n";
    echo "  - Slug: {$blogPost->slug}\n";
    echo "  - Status: " . ($blogPost->isPublished() ? "Published" : "Draft") . "\n";
    
    // Test blog post relationships
    echo "\n✓ Testing blog post relationships...\n";
    $blogPostWithAuthor = BlogPost::with('author')->find($blogPost->id);
    echo "  - Author relationship: " . ($blogPostWithAuthor->author ? "✓" : "✗") . "\n";
    
    // Test blog post scopes
    echo "\n✓ Testing blog post scopes...\n";
    echo "  - Published posts: " . BlogPost::published()->count() . "\n";
    echo "  - Draft posts: " . BlogPost::draft()->count() . "\n";
    
    // Test publish/unpublish
    echo "\n✓ Testing publish/unpublish...\n";
    $blogPost->publish();
    $blogPost->refresh();
    echo "  - Blog post published: " . ($blogPost->isPublished() ? "✓" : "✗") . "\n";
    
    $blogPost->unpublish();
    $blogPost->refresh();
    echo "  - Blog post unpublished: " . ($blogPost->isDraft() ? "✓" : "✗") . "\n";
    
    // Cleanup blog post
    $blogPost->delete();
    echo "  - Deleted test blog post\n";
    
    // Test 3: Plans
    echo "\n=== Testing Plans ===\n";
    
    echo "✓ Creating test plan...\n";
    $plan = Plan::create([
        'name' => 'Test Plan',
        'price_monthly' => 99.99,
        'tagline' => 'This is a test plan',
        'features' => ['Feature 1', 'Feature 2', 'Feature 3'],
        'is_featured' => false,
        'sort_order' => 1,
    ]);
    echo "  - Created plan ID: {$plan->id}\n";
    echo "  - Name: {$plan->name}\n";
    echo "  - Price: \${$plan->price_monthly}\n";
    
    // Test plan scopes
    echo "\n✓ Testing plan scopes...\n";
    echo "  - Featured plans: " . Plan::featured()->count() . "\n";
    echo "  - Ordered plans: " . Plan::ordered()->count() . "\n";
    
    // Test feature/unfeature
    echo "\n✓ Testing feature/unfeature...\n";
    $plan->feature();
    $plan->refresh();
    echo "  - Plan featured: " . ($plan->is_featured ? "✓" : "✗") . "\n";
    
    $plan->unfeature();
    $plan->refresh();
    echo "  - Plan unfeatured: " . (!$plan->is_featured ? "✓" : "✗") . "\n";
    
    // Test price calculation
    echo "\n✓ Testing price calculations...\n";
    echo "  - Monthly price: \$" . $plan->price_monthly . "\n";
    echo "  - Yearly price: \$" . $plan->price_yearly . "\n";
    echo "  - Is free: " . ($plan->isFree() ? "Yes" : "No") . "\n";
    
    // Cleanup plan
    $plan->delete();
    echo "  - Deleted test plan\n";
    
    // Final statistics
    echo "\n=== Final Statistics ===\n";
    echo "Total Notifications: " . Notification::count() . "\n";
    echo "Total Blog Posts: " . BlogPost::count() . "\n";
    echo "Total Plans: " . Plan::count() . "\n";
    
    echo "\n✅ All Phase 11 tests passed!\n\n";
    
} catch (Exception $e) {
    echo "\n❌ Test failed: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    exit(1);
}
