<?php
// app/Services/LeadPartyService.php

namespace App\Services;

use App\Models\Party;
use App\Models\Lead;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LeadPartyService
{
    /**
     * Create or update party and link with lead
     */
    public function handleLeadWithParty(array $leadData)
    {
        return DB::transaction(function () use ($leadData) {
            // 1. Check if party exists
            $party = $this->findOrCreateParty($leadData);
            
            // 2. Create lead record
            $lead = Lead::create([
                'party_id' => $party->id,
                'doc_code' => $this->generateDocCode(),
                'lead_name' => $leadData['lead_name'],
                'lead_source_id' => $leadData['lead_source_id'] ?? null,
                'lead_status_id' => $leadData['lead_status_id'] ?? null,
                'assigned_to' => $leadData['assigned_to'] ?? null,
                'created_by' => auth()->id(),
                'description' => $leadData['description'] ?? null,
                'expected_value' => $leadData['expected_value'] ?? null,
                'address' => $leadData['address'] ?? null,
                'city' => $leadData['city'] ?? null,
                'country' => $leadData['country'] ?? null,
            ]);
            
            // 3. Update party with lead_id
            $party->update(['lead_id' => $lead->id]);
            
            return $lead;
        });
    }
    
    /**
     * Update lead and associated party
     */
    public function updateLeadWithParty($leadId, array $leadData)
    {
        return DB::transaction(function () use ($leadId, $leadData) {
            $lead = Lead::findOrFail($leadId);
            
            // Update party if exists
            if ($lead->party) {
                $this->updateParty($lead->party, $leadData);
            } else {
                // Create party if not exists
                $party = $this->createParty($leadData);
                $lead->update(['party_id' => $party->id]);
                $party->update(['lead_id' => $lead->id]);
            }
            
            // Update lead data (excluding party fields)
            $lead->update([
                'lead_name' => $leadData['lead_name'],
                'lead_source_id' => $leadData['lead_source_id'] ?? null,
                'lead_status_id' => $leadData['lead_status_id'] ?? null,
                'assigned_to' => $leadData['assigned_to'] ?? null,
                'description' => $leadData['description'] ?? null,
                'expected_value' => $leadData['expected_value'] ?? null,
                'address' => $leadData['address'] ?? null,
                'city' => $leadData['city'] ?? null,
                'country' => $leadData['country'] ?? null,
            ]);
            
            return $lead;
        });
    }
    
    /**
     * Find or create party
     */
    private function findOrCreateParty(array $data): Party
    {
        $email = $data['email'] ?? null;
        $phone = $data['phone'] ?? null;
        
        // Try to find existing party
        $party = null;
        if ($email) {
            $party = Party::where('email', $email)->first();
        }
        if (!$party && $phone) {
            $party = Party::where('phone', $phone)->first();
        }
        
        if ($party) {
            // Update existing party
            return $this->updateParty($party, $data);
        }
        
        // Create new party
        return $this->createParty($data);
    }
    
    /**
     * Update existing party
     */
    private function updateParty(Party $party, array $data): Party
    {
        // Split lead_name into first/middle/last name
        $nameParts = $this->splitName($data['lead_name']);
        
        $party->update([
            'first_name' => $nameParts['first_name'],
            'middle_name' => $nameParts['middle_name'],
            'last_name' => $nameParts['last_name'],
            'company_name' => $data['company_name'] ?? $party->company_name,
            'email' => $data['email'] ?? $party->email,
            'phone' => $data['phone'] ?? $party->phone,
            'city' => $data['city'] ?? $party->city,
            'country' => $data['country'] ?? $party->country,
            'source' => 'lead_form',
            'status' => 1,
            'updated_by' => auth()->id(),
        ]);
        
        return $party;
    }
    
    /**
     * Create new party
     */
    private function createParty(array $data): Party
    {
        $nameParts = $this->splitName($data['lead_name']);
        
        // Generate document number
        $docNumber = $this->getNextDocumentNumber();
        
        return Party::create([
            'party_type' => 'contact',
            'first_name' => $nameParts['first_name'],
            'middle_name' => $nameParts['middle_name'],
            'last_name' => $nameParts['last_name'],
            'company_name' => $data['company_name'] ?? null,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $data['country'] ?? null,
            'source' => 'lead_form',
            'status' => 1,
            'document_number' => $docNumber['number'],
            'code' => $docNumber['formatted'],
            'created_by' => auth()->id(),
            'subscribed' => 1,
        ]);
    }
    
    /**
     * Split full name into parts
     */
    private function splitName(string $fullName): array
    {
        $parts = explode(' ', trim($fullName));
        
        return [
            'first_name' => $parts[0] ?? '',
            'middle_name' => isset($parts[2]) ? $parts[1] : '',
            'last_name' => $parts[count($parts) - 1] ?? '',
        ];
    }
    
    /**
     * Generate document number (similar to your existing logic)
     */
    private function getNextDocumentNumber(): array
    {
        // Your existing logic from PartyController
        $lastParty = Party::orderBy('document_number', 'desc')->first();
        $nextNumber = $lastParty ? $lastParty->document_number + 1 : 1;
        
        return [
            'number' => $nextNumber,
            'formatted' => 'LEAD-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT),
        ];
    }
    
    /**
     * Generate doc code for lead
     */
    private function generateDocCode(): string
    {
        $lastLead = Lead::orderBy('id', 'desc')->first();
        $nextNumber = $lastLead ? $lastLead->id + 1 : 1;
        
        return 'LD-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT) . '-' . date('Ym');
    }
}