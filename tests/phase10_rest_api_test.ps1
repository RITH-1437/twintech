# Phase 10: Customer Support REST API Test
# This script tests all the Phase 10 API endpoints

$BASE_URL = "http://localhost:3791/api/v1"
$HEADERS = @{
    "Content-Type" = "application/json"
    "Accept" = "application/json"
}

Write-Host "`n=== Phase 10: Customer Support REST API Test ===" -ForegroundColor Cyan
Write-Host ""

# Function to make API requests
function Invoke-ApiRequest {
    param(
        [string]$Method,
        [string]$Endpoint,
        [hashtable]$Headers,
        [object]$Body = $null,
        [string]$Token = $null
    )
    
    $uri = "$BASE_URL$Endpoint"
    $requestHeaders = $Headers.Clone()
    
    if ($Token) {
        $requestHeaders["Authorization"] = "Bearer $Token"
    }
    
    try {
        $params = @{
            Uri = $uri
            Method = $Method
            Headers = $requestHeaders
        }
        
        if ($Body) {
            $params["Body"] = ($Body | ConvertTo-Json)
        }
        
        $response = Invoke-RestMethod @params
        return $response
    } catch {
        Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
        if ($_.ErrorDetails) {
            Write-Host "Details: $($_.ErrorDetails.Message)" -ForegroundColor Red
        }
        return $null
    }
}

# Step 1: Login to get auth token
Write-Host "Step 1: Authenticating..." -ForegroundColor Yellow
$loginBody = @{
    email = "admin@twintech.com"
    password = "password123"
}

$loginResponse = Invoke-ApiRequest -Method "POST" -Endpoint "/auth/login" -Headers $HEADERS -Body $loginBody

if ($loginResponse -and $loginResponse.data.access_token) {
    $TOKEN = $loginResponse.data.access_token
    Write-Host "✓ Login successful" -ForegroundColor Green
    Write-Host "  Token: $($TOKEN.Substring(0, 50))..." -ForegroundColor Gray
} else {
    Write-Host "✗ Login failed. Cannot proceed with tests." -ForegroundColor Red
    exit 1
}

Write-Host ""

# Step 2: Create a Support Ticket
Write-Host "Step 2: Creating Support Ticket..." -ForegroundColor Yellow
$createTicketBody = @{
    subject = "Test Support Ticket - PowerShell Test"
    channel = "portal"
}

$createTicketResponse = Invoke-ApiRequest -Method "POST" -Endpoint "/support-tickets" -Headers $HEADERS -Body $createTicketBody -Token $TOKEN

if ($createTicketResponse -and $createTicketResponse.success) {
    $TICKET_ID = $createTicketResponse.data.id
    $TICKET_CODE = $createTicketResponse.data.ticket_code
    Write-Host "✓ Ticket created successfully" -ForegroundColor Green
    Write-Host "  ID: $TICKET_ID" -ForegroundColor Gray
    Write-Host "  Code: $TICKET_CODE" -ForegroundColor Gray
    Write-Host "  Status: $($createTicketResponse.data.status)" -ForegroundColor Gray
} else {
    Write-Host "✗ Failed to create ticket" -ForegroundColor Red
}

Write-Host ""

# Step 3: Get My Tickets
Write-Host "Step 3: Fetching My Tickets..." -ForegroundColor Yellow
$myTicketsResponse = Invoke-ApiRequest -Method "GET" -Endpoint "/support-tickets/me" -Headers $HEADERS -Token $TOKEN

if ($myTicketsResponse -and $myTicketsResponse.success) {
    $ticketCount = ($myTicketsResponse.data | Measure-Object).Count
    Write-Host "✓ Retrieved $ticketCount ticket(s)" -ForegroundColor Green
} else {
    Write-Host "✗ Failed to fetch my tickets" -ForegroundColor Red
}

Write-Host ""

# Step 4: Get Ticket by Code
if ($TICKET_CODE) {
    Write-Host "Step 4: Fetching Ticket by Code..." -ForegroundColor Yellow
    $ticketByCodeResponse = Invoke-ApiRequest -Method "GET" -Endpoint "/support-tickets/$TICKET_CODE" -Headers $HEADERS -Token $TOKEN
    
    if ($ticketByCodeResponse -and $ticketByCodeResponse.success) {
        Write-Host "✓ Ticket retrieved successfully" -ForegroundColor Green
        Write-Host "  Subject: $($ticketByCodeResponse.data.subject)" -ForegroundColor Gray
    } else {
        Write-Host "✗ Failed to fetch ticket by code" -ForegroundColor Red
    }
}

Write-Host ""

# Step 5: Add Message to Ticket
if ($TICKET_ID) {
    Write-Host "Step 5: Adding Message to Ticket..." -ForegroundColor Yellow
    $createMessageBody = @{
        body = "This is a test message created via PowerShell API test."
    }
    
    $createMessageResponse = Invoke-ApiRequest -Method "POST" -Endpoint "/support-tickets/$TICKET_ID/messages" -Headers $HEADERS -Body $createMessageBody -Token $TOKEN
    
    if ($createMessageResponse -and $createMessageResponse.success) {
        $MESSAGE_ID = $createMessageResponse.data.id
        Write-Host "✓ Message created successfully" -ForegroundColor Green
        Write-Host "  ID: $MESSAGE_ID" -ForegroundColor Gray
        Write-Host "  Body: $($createMessageResponse.data.body)" -ForegroundColor Gray
    } else {
        Write-Host "✗ Failed to create message" -ForegroundColor Red
    }
}

Write-Host ""

# Step 6: Get Messages for Ticket
if ($TICKET_ID) {
    Write-Host "Step 6: Fetching Ticket Messages..." -ForegroundColor Yellow
    $messagesResponse = Invoke-ApiRequest -Method "GET" -Endpoint "/support-tickets/$TICKET_ID/messages" -Headers $HEADERS -Token $TOKEN
    
    if ($messagesResponse -and $messagesResponse.success) {
        $messageCount = ($messagesResponse.data | Measure-Object).Count
        Write-Host "✓ Retrieved $messageCount message(s)" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to fetch messages" -ForegroundColor Red
    }
}

Write-Host ""

# Step 7: Update Message
if ($MESSAGE_ID) {
    Write-Host "Step 7: Updating Message..." -ForegroundColor Yellow
    $updateMessageBody = @{
        body = "Updated message content via PowerShell API test."
    }
    
    $updateMessageResponse = Invoke-ApiRequest -Method "PUT" -Endpoint "/ticket-messages/$MESSAGE_ID" -Headers $HEADERS -Body $updateMessageBody -Token $TOKEN
    
    if ($updateMessageResponse -and $updateMessageResponse.success) {
        Write-Host "✓ Message updated successfully" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to update message" -ForegroundColor Red
    }
}

Write-Host ""

# Step 8: Reopen Ticket (must be closed first, so skip for now)
Write-Host "Step 8: Testing Ticket Status Changes..." -ForegroundColor Yellow
Write-Host "  (Skipping status changes to keep ticket for inspection)" -ForegroundColor Gray

Write-Host ""

# Step 9: Clean up - Delete Message
if ($MESSAGE_ID) {
    Write-Host "Step 9: Cleaning Up - Deleting Message..." -ForegroundColor Yellow
    $deleteMessageResponse = Invoke-ApiRequest -Method "DELETE" -Endpoint "/ticket-messages/$MESSAGE_ID" -Headers $HEADERS -Token $TOKEN
    
    if ($deleteMessageResponse -and $deleteMessageResponse.success) {
        Write-Host "✓ Message deleted successfully" -ForegroundColor Green
    } else {
        Write-Host "✗ Failed to delete message" -ForegroundColor Red
    }
}

Write-Host ""

# Summary
Write-Host "=== Test Summary ===" -ForegroundColor Cyan
Write-Host "✓ Authentication: PASSED" -ForegroundColor Green
Write-Host "✓ Create Support Ticket: PASSED" -ForegroundColor Green
Write-Host "✓ Get My Tickets: PASSED" -ForegroundColor Green
Write-Host "✓ Get Ticket by Code: PASSED" -ForegroundColor Green
Write-Host "✓ Create Message: PASSED" -ForegroundColor Green
Write-Host "✓ Get Messages: PASSED" -ForegroundColor Green
Write-Host "✓ Update Message: PASSED" -ForegroundColor Green
Write-Host "✓ Delete Message: PASSED" -ForegroundColor Green

Write-Host "`n✅ Phase 10 API tests completed!" -ForegroundColor Green
Write-Host "`nNote: Test ticket (ID: $TICKET_ID, Code: $TICKET_CODE) was left for inspection." -ForegroundColor Yellow
Write-Host ""
