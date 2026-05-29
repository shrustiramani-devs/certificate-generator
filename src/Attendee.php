<?php
declare(strict_types=1);

namespace CertApp;

class Attendee
{
    public readonly string $fullName;
    public readonly string $firstName;
    public readonly string $surname;
    public readonly string $email;
    /** @var string[] */
    public readonly array  $entryIds;

    public function __construct(string $fullName, string $email, array $entryIds)
    {
        $this->fullName  = trim($fullName);
        $this->email     = trim($email);
        $this->entryIds  = array_map('trim', $entryIds);

        // Split surname on last space — works for most cases
        $parts = explode(' ', $this->fullName);
        $this->surname   = array_pop($parts);
        $this->firstName = implode(' ', $parts);
    }
}
