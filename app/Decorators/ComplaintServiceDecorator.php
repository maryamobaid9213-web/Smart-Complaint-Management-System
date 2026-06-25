<?php
// Developed by Maryam

namespace App\Decorators;

use App\Contracts\ComplaintServiceInterface;
use App\Models\Complaint;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class ComplaintServiceDecorator implements ComplaintServiceInterface
{
    protected ComplaintServiceInterface $service;

    public function __construct(ComplaintServiceInterface $service)
    {
        $this->service = $service;
    }

    public function createComplaint(array $data): Complaint
    {
        return $this->service->createComplaint($data);
    }

    public function getStudentComplaints(string $studentId, array $filters = []): LengthAwarePaginator
    {
        return $this->service->getStudentComplaints($studentId, $filters);
    }

    public function getPublicComplaints(array $filters = []): LengthAwarePaginator
    {
        return $this->service->getPublicComplaints($filters);
    }

    public function updateComplaintStatus(string $complaintId, string $status, string $resolution = null): Complaint
    {
        return $this->service->updateComplaintStatus($complaintId, $status, $resolution);
    }

    public function getComplaintStatistics(string $studentId = null): array
    {
        return $this->service->getComplaintStatistics($studentId);
    }

    public function validateComplaintData(array $data): array
    {
        return $this->service->validateComplaintData($data);
    }

    public function getComplaintById(string $complaintId): Complaint
    {
        return $this->service->getComplaintById($complaintId);
    }

    public function deleteComplaint(string $complaintId): bool
    {
        return $this->service->deleteComplaint($complaintId);
    }

    public function getComplaintsByCategory(string $category, array $filters = []): LengthAwarePaginator
    {
        return $this->service->getComplaintsByCategory($category, $filters);
    }

    public function getComplaintsByPriority(string $priority, array $filters = []): LengthAwarePaginator
    {
        return $this->service->getComplaintsByPriority($priority, $filters);
    }
}
