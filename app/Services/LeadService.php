<?php

namespace App\Services;

use App\Models\Lead;
use App\Interfaces\LeadRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LeadService
{
    protected LeadRepositoryInterface $leadRepository;

    public function __construct(LeadRepositoryInterface $leadRepository)
    {
        $this->leadRepository = $leadRepository;
    }

    public function getAllLeads(?string $search = null): LengthAwarePaginator
    {
        return $this->leadRepository->getAll($search);
    }

    public function createLead(array $data): Lead
    {
        return $this->leadRepository->create($data);
    }

    public function updateLead(Lead $lead, array $data): Lead
    {
        return $this->leadRepository->update($lead, $data);
    }

    public function deleteLead(Lead $lead): bool
    {
        return $this->leadRepository->delete($lead);
    }
}
