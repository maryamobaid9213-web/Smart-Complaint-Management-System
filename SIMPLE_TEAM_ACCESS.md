# Simple Internal Access Guide

**Developed by Maryam**

## Quick Setup for Team Members

Your team members can directly use your existing `ComplaintService` without any HTTP calls. Here's how:

### 1. Basic Setup (One Time)

```php
<?php
// Include Laravel autoloader
require_once 'path/to/your/vendor/autoload.php';

// Use your existing service
use App\Services\ComplaintService;

// Create service instance
$complaintService = new ComplaintService();
```

### 2. Common Operations

```php
// Get all public complaints
$complaints = $complaintService->getPublicComplaints();

// Get student's complaints
$studentComplaints = $complaintService->getStudentComplaints('2022-ag-xxxx');

// Get specific complaint
$complaint = $complaintService->getComplaintById('CMP-001');

// Create new complaint
$newComplaint = $complaintService->createComplaint([
    'student_id' => '2022-ag-xxxx',
    'title' => 'Network issue',
    'description' => 'Internet down in dormitory',
    'category' => 'facilities',
    'priority' => 'high'
]);

// Add comment
$comment = $complaintService->addComment('CMP-001', [
    'student_id' => '2023-ag-xxxx',
    'content' => 'Same issue here!'
]);

// Toggle upvote
$upvoteResult = $complaintService->toggleUpvote('CMP-001', '2023-ag-xxxx');

// Get statistics
$stats = $complaintService->getComplaintStatistics();

// Get trending complaints
$trending = $complaintService->getTrendingComplaints();
```

### 3. Simple Client Example

```php
<?php
class TeamMemberClient 
{
    private $complaintService;
    
    public function __construct() 
    {
        $this->complaintService = new ComplaintService();
    }
    
    public function getComplaints() 
    {
        return $this->complaintService->getPublicComplaints();
    }
    
    public function createComplaint($data) 
    {
        return $this->complaintService->createComplaint($data);
    }
    
    public function addComment($complaintId, $commentData) 
    {
        return $this->complaintService->addComment($complaintId, $commentData);
    }
}

// Usage
$client = new TeamMemberClient();
$complaints = $client->getComplaints();
```

That's it! No complex setup, just direct service calls.