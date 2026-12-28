<?php
// Name: Emmanuel Essarkoh | Student ID: 22482264 | 
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
