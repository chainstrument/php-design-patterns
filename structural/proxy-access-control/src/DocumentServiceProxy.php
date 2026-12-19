<?php 

namespace App;

use App\RealDocumentService;
use App\DocumentServiceInterface;

class DocumentServiceProxy implements DocumentServiceInterface {
    private RealDocumentService $realService;

    public function __construct() {
        $this->realService = new RealDocumentService();
    }

    public function viewDocument(string $userRole, int $docId): string {
        if ($userRole !== 'admin') {
            return "⛔ Accès refusé au document #$docId pour le rôle '$userRole'";
        }

        // Accès autorisé, on délègue au vrai service
        return $this->realService->viewDocument($userRole, $docId);
    }
}
