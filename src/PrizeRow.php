<?php
declare(strict_types=1);

namespace CertApp;

class PrizeRow
{
    public int    $sequenceNumber = 0; // set later by Orchestrator

    public function __construct(
        public readonly Attendee $attendee,
        public readonly string   $entryId,
        public readonly string   $prize,       // e.g. "Gold"
        public readonly string   $category,    // winnerCategory
        public readonly string   $subCategory, // winnerSubCategory
        public readonly string   $title,       // entry title
        public readonly string   $discipline,
        public readonly string   $organization,
        public readonly string   $director,    // lead designer / receiver
        public readonly string   $year,
        public readonly string   $templateType, // resolved from CERTIFICATE_TEMPLATES
        public readonly int      $prizeRank,    // 0 = highest
    ) {}
}
