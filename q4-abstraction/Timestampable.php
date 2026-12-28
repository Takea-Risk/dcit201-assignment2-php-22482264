<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 | 
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
