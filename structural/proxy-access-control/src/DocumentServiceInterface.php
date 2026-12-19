<?php 

namespace App;

interface DocumentServiceInterface {
    public function viewDocument(string $userRole, int $docId): string;
}
